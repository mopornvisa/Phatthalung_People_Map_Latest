<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;
use Throwable;
use ZipArchive;

class Hdc43ImportService
{
    /*
    |--------------------------------------------------------------------------
    | รายชื่อแฟ้มที่ระบบอนุญาต
    |--------------------------------------------------------------------------
    */
    private array $allowedFiles = [
        'PERSON',
        'ADDRESS',
        'DEATH',
        'CHRONIC',
        'CARD',
        'HOME',
        'VILLAGE',
        'DISABILITY',
        'PROVIDER',
        'WOMEN',
        'DRUGALLERGY',

        'SERVICE',
        'DIAGNOSIS_OPD',
        'DRUG_OPD',
        'PROCEDURE_OPD',
        'CHARGE_OPD',
        'SURVEILLANCE',
        'ACCIDENT',
        'LABFU',
        'CHRONICFU',

        'APPOINTMENT',
        'DENTAL',
        'REHABILITATION',
        'NCDSCREEN',
        'FP',
        'PRENATAL',
        'ANC',
        'LABOR',
        'POSTNATAL',
        'NEWBORN',
        'NEWBORNCARE',
        'EPI',
        'NUTRITION',
        'SPECIALPP',
        'COMMUNITY_ACTIVITY',
        'COMMUNITY_SERVICE',

        'CARE_REFER',
        'CLINICAL_REFER',
        'DRUG_REFER',
        'INVESTIGATION_REFER',
        'PROCEDURE_REFER',
        'REFER_HISTORY',
        'REFER_RESULT',
        'DATA_CORRECT',
        'POLICY',
    ];

    /*
    |--------------------------------------------------------------------------
    | IMPORT
    |--------------------------------------------------------------------------
    */
    public function import(
        UploadedFile $upload,
        string $hospitalCode,
        string $mode = 'replace'
    ): array {
        $this->ensureHistoryTablesExist();

        $extension = strtolower(
            $upload->getClientOriginalExtension()
        );

        if (!in_array(
            $extension,
            ['zip', 'csv', 'txt', 'xlsx'],
            true
        )) {
            throw new RuntimeException(
                'รองรับเฉพาะ ZIP, CSV, TXT และ XLSX'
            );
        }

        if (!in_array(
            $mode,
            ['append', 'replace'],
            true
        )) {
            throw new RuntimeException(
                'โหมดนำเข้าไม่ถูกต้อง'
            );
        }

        $db = DB::connection('mysql_hdc');

        $batchCode =
            'IMP-' .
            now()->format('Ymd-His') .
            '-' .
            strtoupper(Str::random(4));

        $backupDir =
            "hdc43_backups/{$hospitalCode}/{$batchCode}";

        $tempDir = storage_path(
            "app/hdc43_tmp/{$batchCode}"
        );

        if (!is_dir($tempDir)) {
            mkdir(
                $tempDir,
                0755,
                true
            );
        }

        /*
        |--------------------------------------------------------------------------
        | สร้าง Batch
        |--------------------------------------------------------------------------
        */
        $batchId = $db
            ->table('hdc_import_batches')
            ->insertGetId([
                'batch_code' => $batchCode,
                'hospital_code' => $hospitalCode,
                'hospital_name' => $this->hospitalName(
                    $hospitalCode
                ),
                'action' => 'import',
                'status' => 'processing',
                'file_count' => 0,
                'total_rows' => 0,
                'backup_path' => $backupDir,
                'message' => null,
                'rolled_back_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        try {
            /*
            |--------------------------------------------------------------------------
            | เตรียมไฟล์
            |--------------------------------------------------------------------------
            */
            $paths = $this->prepareUploadedFiles(
                $upload->getRealPath(),
                $upload->getClientOriginalName(),
                $extension,
                $tempDir
            );

            if (empty($paths)) {
                throw new RuntimeException(
                    'ไม่พบไฟล์ CSV, TXT หรือ XLSX'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | ตรวจสอบทุกไฟล์ก่อน
            |
            | แฟ้มที่ไม่มีข้อมูล:
            | - ไม่ Error
            | - ไม่ Backup
            | - ไม่ Delete ข้อมูลเดิม
            | - ไม่ Import
            |--------------------------------------------------------------------------
            */
            $prepared = [];
            $skippedFiles = [];

            foreach ($paths as $path) {
                $item = $this->inspectFile(
                    $path,
                    $hospitalCode
                );

                if (
                    isset($item['empty'])
                    && $item['empty'] === true
                ) {
                    $skippedFiles[] = basename($path);
                    continue;
                }

                $prepared[] = $item;
            }

            /*
            |--------------------------------------------------------------------------
            | BACKUP
            |--------------------------------------------------------------------------
            */
            foreach ($prepared as $item) {
                $table = $item['table'];

                $backupFile =
                    "{$backupDir}/" .
                    strtoupper($table) .
                    '.ndjson.gz';

                $rowsBefore = $this->backupHospitalRows(
                    $table,
                    $hospitalCode,
                    $backupFile
                );

                $db
                    ->table('hdc_import_batch_files')
                    ->insert([
                        'batch_id' => $batchId,
                        'table_name' => $table,
                        'file_name' => basename(
                            $item['path']
                        ),
                        'rows_before' => $rowsBefore,
                        'rows_imported' => 0,
                        'rows_after' => $rowsBefore,
                        'backup_file' => $backupFile,
                        'status' => 'backed_up',
                        'message' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
            }

            $processed = 0;
            $totalImported = 0;

            /*
            |--------------------------------------------------------------------------
            | IMPORT
            |--------------------------------------------------------------------------
            */
            foreach ($prepared as $item) {
                $table = $item['table'];

                /*
                |--------------------------------------------------------------------------
                | Replace
                |
                | สำคัญ:
                | ตารางที่ไฟล์ว่างจะไม่เข้าลูปนี้
                | จึงไม่ลบข้อมูลเดิมของตารางนั้น
                |--------------------------------------------------------------------------
                */
                if ($mode === 'replace') {
                    $db
                        ->table($table)
                        ->where(
                            'HOSPCODE',
                            $hospitalCode
                        )
                        ->delete();
                }

                $imported = $this->importPreparedFile(
                    $item,
                    $hospitalCode
                );

                $rowsAfter = $db
                    ->table($table)
                    ->where(
                        'HOSPCODE',
                        $hospitalCode
                    )
                    ->count();

                $db
                    ->table('hdc_import_batch_files')
                    ->where(
                        'batch_id',
                        $batchId
                    )
                    ->where(
                        'table_name',
                        $table
                    )
                    ->update([
                        'rows_imported' => $imported,
                        'rows_after' => $rowsAfter,
                        'status' => 'success',
                        'updated_at' => now(),
                    ]);

                $processed++;
                $totalImported += $imported;
            }

            /*
            |--------------------------------------------------------------------------
            | ข้อความ Batch
            |--------------------------------------------------------------------------
            */
            $batchMessage =
                $mode === 'replace'
                    ? 'นำเข้าแบบแทนที่ข้อมูลเดิม'
                    : 'นำเข้าแบบเพิ่มข้อมูล';

            if (!empty($skippedFiles)) {
                $batchMessage .=
                    ' | ข้ามแฟ้มไม่มีข้อมูล: ' .
                    implode(', ', $skippedFiles);
            }

            /*
            |--------------------------------------------------------------------------
            | Batch สำเร็จ
            |--------------------------------------------------------------------------
            */
            $db
                ->table('hdc_import_batches')
                ->where(
                    'id',
                    $batchId
                )
                ->update([
                    'status' => 'success',
                    'file_count' => $processed,
                    'total_rows' => $totalImported,
                    'message' => $batchMessage,
                    'updated_at' => now(),
                ]);

            $this->removeDirectory(
                $tempDir
            );

            return [
                'batch_id' => $batchId,
                'batch_code' => $batchCode,
                'file_count' => $processed,
                'total_rows' => $totalImported,

                // รายชื่อไฟล์ว่างที่ข้าม
                'skipped_files' => $skippedFiles,

                // จำนวนไฟล์ว่าง
                'skipped_count' => count(
                    $skippedFiles
                ),
            ];

        } catch (Throwable $e) {
            /*
            |--------------------------------------------------------------------------
            | ถ้าเกิด Error ให้ Restore
            |--------------------------------------------------------------------------
            */
            try {
                $this->restoreBatchById(
                    $batchId
                );

            } catch (Throwable $restoreError) {
                $e = new RuntimeException(
                    $e->getMessage() .
                    ' | คืนค่าข้อมูลไม่สำเร็จ: ' .
                    $restoreError->getMessage()
                );
            }

            $db
                ->table('hdc_import_batches')
                ->where(
                    'id',
                    $batchId
                )
                ->update([
                    'status' => 'failed',
                    'message' => $e->getMessage(),
                    'updated_at' => now(),
                ]);

            $this->removeDirectory(
                $tempDir
            );

            throw $e;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ลบข้อมูลทั้งชุด
    |--------------------------------------------------------------------------
    */
    public function deleteAll(
        string $hospitalCode
    ): array {
        $this->ensureHistoryTablesExist();

        $db = DB::connection(
            'mysql_hdc'
        );

        $batchCode =
            'DEL-' .
            now()->format('Ymd-His') .
            '-' .
            strtoupper(Str::random(4));

        $backupDir =
            "hdc43_backups/{$hospitalCode}/{$batchCode}";

        $batchId = $db
            ->table('hdc_import_batches')
            ->insertGetId([
                'batch_code' => $batchCode,
                'hospital_code' => $hospitalCode,
                'hospital_name' => $this->hospitalName(
                    $hospitalCode
                ),
                'action' => 'delete',
                'status' => 'processing',
                'file_count' => 0,
                'total_rows' => 0,
                'backup_path' => $backupDir,
                'message' => null,
                'rolled_back_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        try {
            $fileCount = 0;
            $totalRows = 0;

            foreach (
                $this->existingAllowedTables()
                as $table
            ) {
                $columns = $this->tableColumns(
                    $table
                );

                if (!in_array(
                    'HOSPCODE',
                    $columns,
                    true
                )) {
                    continue;
                }

                $backupFile =
                    "{$backupDir}/" .
                    strtoupper($table) .
                    '.ndjson.gz';

                $rowsBefore =
                    $this->backupHospitalRows(
                        $table,
                        $hospitalCode,
                        $backupFile
                    );

                $db
                    ->table('hdc_import_batch_files')
                    ->insert([
                        'batch_id' => $batchId,
                        'table_name' => $table,
                        'file_name' => null,
                        'rows_before' => $rowsBefore,
                        'rows_imported' => 0,
                        'rows_after' => 0,
                        'backup_file' => $backupFile,
                        'status' => 'backed_up',
                        'message' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                $db
                    ->table($table)
                    ->where(
                        'HOSPCODE',
                        $hospitalCode
                    )
                    ->delete();

                $db
                    ->table('hdc_import_batch_files')
                    ->where(
                        'batch_id',
                        $batchId
                    )
                    ->where(
                        'table_name',
                        $table
                    )
                    ->update([
                        'status' => 'success',
                        'updated_at' => now(),
                    ]);

                $fileCount++;
                $totalRows += $rowsBefore;
            }

            $db
                ->table('hdc_import_batches')
                ->where(
                    'id',
                    $batchId
                )
                ->update([
                    'status' => 'success',
                    'file_count' => $fileCount,
                    'total_rows' => $totalRows,
                    'message' =>
                        'ลบข้อมูลและสำรองข้อมูลเรียบร้อย',
                    'updated_at' => now(),
                ]);

            return [
                'batch_id' => $batchId,
                'batch_code' => $batchCode,
                'file_count' => $fileCount,
                'total_rows' => $totalRows,
            ];

        } catch (Throwable $e) {
            try {
                $this->restoreBatchById(
                    $batchId
                );

            } catch (Throwable $restoreError) {
                $e = new RuntimeException(
                    $e->getMessage() .
                    ' | Restore ไม่สำเร็จ: ' .
                    $restoreError->getMessage()
                );
            }

            throw $e;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Rollback
    |--------------------------------------------------------------------------
    */
    public function rollback(
        int $batchId,
        string $hospitalCode
    ): void {
        $this->ensureHistoryTablesExist();

        $db = DB::connection(
            'mysql_hdc'
        );

        $batch = $db
            ->table('hdc_import_batches')
            ->where(
                'id',
                $batchId
            )
            ->where(
                'hospital_code',
                $hospitalCode
            )
            ->first();

        if (!$batch) {
            throw new RuntimeException(
                'ไม่พบ Batch'
            );
        }

        if ($batch->status !== 'success') {
            throw new RuntimeException(
                'Batch นี้ไม่สามารถย้อนกลับได้'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | ต้องเป็น Batch ล่าสุด
        |--------------------------------------------------------------------------
        */
        $latest = $db
            ->table('hdc_import_batches')
            ->where(
                'hospital_code',
                $hospitalCode
            )
            ->where(
                'status',
                'success'
            )
            ->orderByDesc('id')
            ->first();

        if (
            !$latest
            ||
            (int) $latest->id !== $batchId
        ) {
            throw new RuntimeException(
                'กรุณาย้อนกลับ Batch ล่าสุดก่อน'
            );
        }

        $this->restoreBatchById(
            $batchId
        );

        $db
            ->table('hdc_import_batches')
            ->where(
                'id',
                $batchId
            )
            ->update([
                'status' => 'rolled_back',
                'rolled_back_at' => now(),
                'message' =>
                    'ย้อนกลับข้อมูลเรียบร้อย',
                'updated_at' => now(),
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ตรวจไฟล์
    |--------------------------------------------------------------------------
    */
    private function inspectFile(
        string $path,
        string $hospitalCode
    ): array {
        $extension = strtolower(
            pathinfo(
                $path,
                PATHINFO_EXTENSION
            )
        );

        $tableCode = strtoupper(
            pathinfo(
                $path,
                PATHINFO_FILENAME
            )
        );

        if (!in_array(
            $tableCode,
            $this->allowedFiles,
            true
        )) {
            throw new RuntimeException(
                basename($path) .
                ' ชื่อไฟล์ไม่ตรงกับแฟ้มที่อนุญาต'
            );
        }

        $table = strtolower(
            $tableCode
        );

        if (!$this->tableExists($table)) {
            throw new RuntimeException(
                "ไม่พบตาราง {$table}"
            );
        }

        $columns = $this->tableColumns(
            $table
        );

        if (!in_array(
            'HOSPCODE',
            $columns,
            true
        )) {
            throw new RuntimeException(
                "{$table} ไม่มี HOSPCODE"
            );
        }

        $meta = $this->inspectRows(
            $path,
            $extension,
            $columns
        );

        /*
        |--------------------------------------------------------------------------
        | ไม่มีข้อมูล = ข้าม
        |--------------------------------------------------------------------------
        */
        if ($meta['row_count'] < 1) {
            return [
                'path' => $path,
                'extension' => $extension,
                'table' => $table,
                'columns' => $columns,
                'has_header' => $meta['has_header'],
                'delimiter' => $meta['delimiter'],
                'row_count' => 0,
                'empty' => true,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | ตรวจ HOSPCODE จากตัวอย่าง
        |--------------------------------------------------------------------------
        */
        foreach (
            $meta['sample_rows']
            as $row
        ) {
            $code = trim(
                (string)
                ($row['HOSPCODE'] ?? '')
            );

            if ($code !== $hospitalCode) {
                throw new RuntimeException(
                    basename($path) .
                    " พบ HOSPCODE {$code} " .
                    "ไม่ตรงกับ {$hospitalCode}"
                );
            }
        }

        return [
            'path' => $path,
            'extension' => $extension,
            'table' => $table,
            'columns' => $columns,
            'has_header' => $meta['has_header'],
            'delimiter' => $meta['delimiter'],
            'row_count' => $meta['row_count'],
            'empty' => false,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Import ไฟล์ที่ตรวจแล้ว
    |--------------------------------------------------------------------------
    */
    private function importPreparedFile(
    array $item,
    string $hospitalCode
): int {

    $db = DB::connection('mysql_hdc');

    $buffer = [];
    $imported = 0;

    foreach (
        $this->rowGenerator(
            $item['path'],
            $item['extension'],
            $item['columns'],
            $item['has_header'],
            $item['delimiter']
        ) as $row
    ) {

        $code = trim(
            (string) ($row['HOSPCODE'] ?? '')
        );

        if ($code !== $hospitalCode) {
            throw new RuntimeException(
                basename($item['path']) .
                " พบ HOSPCODE {$code} ไม่ตรงกับ {$hospitalCode}"
            );
        }

        // ช่องว่างให้เป็น NULL
        foreach ($row as $key => $value) {
            if ($value === '') {
                $row[$key] = null;
            }
        }

        $buffer[] = $row;

        // ครบ 500 แถว นำเข้า
        if (count($buffer) >= 500) {

            $inserted = $db
                ->table($item['table'])
                ->insertOrIgnore($buffer);

            $imported += $inserted;

            $buffer = [];
        }
    }

    // ข้อมูลที่เหลือน้อยกว่า 500 แถว
    if (!empty($buffer)) {

        $inserted = $db
            ->table($item['table'])
            ->insertOrIgnore($buffer);

        $imported += $inserted;
    }

    return $imported;
}

    /*
    |--------------------------------------------------------------------------
    | เตรียม Upload
    |--------------------------------------------------------------------------
    */
    private function prepareUploadedFiles(
        string $uploadedPath,
        string $originalName,
        string $extension,
        string $tempDir
    ): array {
        /*
        |--------------------------------------------------------------------------
        | ไม่ใช่ ZIP
        |--------------------------------------------------------------------------
        */
        if ($extension !== 'zip') {
            $safeName = basename(
                $originalName
            );

            $target =
                $tempDir .
                DIRECTORY_SEPARATOR .
                $safeName;

            if (!copy(
                $uploadedPath,
                $target
            )) {
                throw new RuntimeException(
                    'คัดลอกไฟล์ไม่สำเร็จ'
                );
            }

            return [$target];
        }

        /*
        |--------------------------------------------------------------------------
        | ZIP
        |--------------------------------------------------------------------------
        */
        $zip = new ZipArchive();

        if ($zip->open(
            $uploadedPath
        ) !== true) {
            throw new RuntimeException(
                'เปิด ZIP ไม่สำเร็จ'
            );
        }

        $files = [];

        for (
            $i = 0;
            $i < $zip->numFiles;
            $i++
        ) {
            $entry = $zip->getNameIndex(
                $i
            );

            if (
                $entry === false
                ||
                trim($entry) === ''
            ) {
                continue;
            }

            $normalizedEntry = str_replace(
                '\\',
                '/',
                $entry
            );

            /*
            |--------------------------------------------------------------------------
            | Zip Slip Protection
            |--------------------------------------------------------------------------
            */
            if (
                str_contains(
                    $normalizedEntry,
                    '../'
                )
                ||
                str_starts_with(
                    $normalizedEntry,
                    '/'
                )
            ) {
                $zip->close();

                throw new RuntimeException(
                    'ZIP มี path ไม่ปลอดภัย'
                );
            }

            if (str_ends_with(
                $normalizedEntry,
                '/'
            )) {
                continue;
            }

            $baseName = basename(
                $normalizedEntry
            );

            /*
            |--------------------------------------------------------------------------
            | ข้ามไฟล์ซ่อนของ macOS
            |--------------------------------------------------------------------------
            */
            if (
                str_starts_with(
                    $normalizedEntry,
                    '__MACOSX/'
                )
                ||
                str_contains(
                    $normalizedEntry,
                    '/__MACOSX/'
                )
                ||
                str_starts_with(
                    $baseName,
                    '._'
                )
                ||
                $baseName === '.DS_Store'
                ||
                str_starts_with(
                    $baseName,
                    '.'
                )
            ) {
                continue;
            }

            $entryExt = strtolower(
                pathinfo(
                    $baseName,
                    PATHINFO_EXTENSION
                )
            );

            if (!in_array(
                $entryExt,
                ['csv', 'txt', 'xlsx'],
                true
            )) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | ข้ามแฟ้มที่ระบบไม่รองรับ
            |--------------------------------------------------------------------------
            */
            $tableCode = strtoupper(
                pathinfo(
                    $baseName,
                    PATHINFO_FILENAME
                )
            );

            if (!in_array(
                $tableCode,
                $this->allowedFiles,
                true
            )) {
                continue;
            }

            $duplicateKey = strtolower(
                $baseName
            );

            if (isset(
                $files[$duplicateKey]
            )) {
                $zip->close();

                throw new RuntimeException(
                    "ชื่อไฟล์ซ้ำใน ZIP: {$baseName}"
                );
            }

            $target =
                $tempDir .
                DIRECTORY_SEPARATOR .
                $baseName;

            $stream = $zip->getStream(
                $entry
            );

            if (!$stream) {
                $zip->close();

                throw new RuntimeException(
                    "อ่าน {$entry} ไม่สำเร็จ"
                );
            }

            $out = fopen(
                $target,
                'wb'
            );

            if (!$out) {
                fclose($stream);
                $zip->close();

                throw new RuntimeException(
                    "สร้างไฟล์ชั่วคราว {$baseName} ไม่สำเร็จ"
                );
            }

            while (!feof($stream)) {
                $chunk = fread(
                    $stream,
                    8192
                );

                if ($chunk === false) {
                    fclose($out);
                    fclose($stream);
                    $zip->close();

                    throw new RuntimeException(
                        "อ่าน {$baseName} ไม่สำเร็จ"
                    );
                }

                fwrite(
                    $out,
                    $chunk
                );
            }

            fclose($out);
            fclose($stream);

            $files[$duplicateKey] =
                $target;
        }

        $zip->close();

        return array_values(
            $files
        );
    }

    /*
    |--------------------------------------------------------------------------
    | อ่านข้อมูลเพื่อตรวจสอบ
    |--------------------------------------------------------------------------
    */
    private function inspectRows(
        string $path,
        string $extension,
        array $columns
    ): array {
        if ($extension === 'xlsx') {
            return $this->inspectExcel(
                $path,
                $columns
            );
        }

        return $this->inspectText(
            $path,
            $extension,
            $columns
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ตรวจ Excel
    |--------------------------------------------------------------------------
    */
    private function inspectExcel(
        string $path,
        array $columns
    ): array {
        $spreadsheet = IOFactory::load(
            $path
        );

        $rows = $spreadsheet
            ->getActiveSheet()
            ->toArray(
                null,
                true,
                true,
                false
            );

        if (empty($rows)) {
            return [
                'row_count' => 0,
                'sample_rows' => [],
                'has_header' => false,
                'delimiter' => null,
            ];
        }

        $first = array_map(
            fn($value) =>
                trim((string) $value),
            $rows[0]
        );

        $hasHeader =
            $this->looksLikeHeader(
                $first,
                $columns
            );

        $header =
            $hasHeader
                ? $first
                : null;

        $start =
            $hasHeader
                ? 1
                : 0;

        $samples = [];
        $count = 0;

        for (
            $i = $start;
            $i < count($rows);
            $i++
        ) {
            if ($this->isEmptyRow(
                $rows[$i]
            )) {
                continue;
            }

            $row = $this->mapRawRow(
                $rows[$i],
                $columns,
                $header
            );

            $count++;

            if (count($samples) < 50) {
                $samples[] = $row;
            }
        }

        return [
            'row_count' => $count,
            'sample_rows' => $samples,
            'has_header' => $hasHeader,
            'delimiter' => null,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | ตรวจ TXT / CSV
    |--------------------------------------------------------------------------
    */
    private function inspectText(
        string $path,
        string $extension,
        array $columns
    ): array {
        $delimiter = $this->detectDelimiter(
            $path,
            $extension
        );

        $handle = fopen(
            $path,
            'rb'
        );

        if (!$handle) {
            throw new RuntimeException(
                'เปิดไฟล์ไม่สำเร็จ'
            );
        }

        $first = fgetcsv(
            $handle,
            0,
            $delimiter
        );

        if ($first === false) {
            fclose($handle);

            return [
                'row_count' => 0,
                'sample_rows' => [],
                'has_header' => false,
                'delimiter' => $delimiter,
            ];
        }

        $first =
            $this->cleanEncodingRow(
                $first
            );

        /*
        |--------------------------------------------------------------------------
        | กรณีบรรทัดแรกว่าง
        |--------------------------------------------------------------------------
        */
        if ($this->isEmptyRow($first)) {
            $firstDataRow = null;

            while (
                ($raw = fgetcsv(
                    $handle,
                    0,
                    $delimiter
                )) !== false
            ) {
                $raw =
                    $this->cleanEncodingRow(
                        $raw
                    );

                if (!$this->isEmptyRow($raw)) {
                    $firstDataRow = $raw;
                    break;
                }
            }

            if ($firstDataRow === null) {
                fclose($handle);

                return [
                    'row_count' => 0,
                    'sample_rows' => [],
                    'has_header' => false,
                    'delimiter' => $delimiter,
                ];
            }

            $first = $firstDataRow;
        }

        $hasHeader =
            $this->looksLikeHeader(
                $first,
                $columns
            );

        $header =
            $hasHeader
                ? $first
                : null;

        $samples = [];
        $count = 0;

        if (!$hasHeader) {
            $samples[] =
                $this->mapRawRow(
                    $first,
                    $columns,
                    null
                );

            $count++;
        }

        while (
            ($raw = fgetcsv(
                $handle,
                0,
                $delimiter
            )) !== false
        ) {
            $raw =
                $this->cleanEncodingRow(
                    $raw
                );

            if ($this->isEmptyRow($raw)) {
                continue;
            }

            $row =
                $this->mapRawRow(
                    $raw,
                    $columns,
                    $header
                );

            $count++;

            if (count($samples) < 50) {
                $samples[] = $row;
            }
        }

        fclose($handle);

        return [
            'row_count' => $count,
            'sample_rows' => $samples,
            'has_header' => $hasHeader,
            'delimiter' => $delimiter,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Generator
    |--------------------------------------------------------------------------
    */
    private function rowGenerator(
        string $path,
        string $extension,
        array $columns,
        bool $hasHeader,
        ?string $delimiter
    ): \Generator {
        if ($extension === 'xlsx') {
            $spreadsheet =
                IOFactory::load(
                    $path
                );

            $rows = $spreadsheet
                ->getActiveSheet()
                ->toArray(
                    null,
                    true,
                    true,
                    false
                );

            $header = null;
            $start = 0;

            if ($hasHeader) {
                $header =
                    array_map(
                        fn($value) =>
                            trim(
                                (string) $value
                            ),
                        $rows[0]
                    );

                $start = 1;
            }

            for (
                $i = $start;
                $i < count($rows);
                $i++
            ) {
                if ($this->isEmptyRow(
                    $rows[$i]
                )) {
                    continue;
                }

                yield $this->mapRawRow(
                    $rows[$i],
                    $columns,
                    $header
                );
            }

            return;
        }

        $handle = fopen(
            $path,
            'rb'
        );

        if (!$handle) {
            throw new RuntimeException(
                'เปิดไฟล์ไม่สำเร็จ'
            );
        }

        $header = null;
        $first = true;

        while (
            ($raw = fgetcsv(
                $handle,
                0,
                $delimiter ?? ','
            )) !== false
        ) {
            $raw =
                $this->cleanEncodingRow(
                    $raw
                );

            if ($this->isEmptyRow($raw)) {
                continue;
            }

            if (
                $first
                && $hasHeader
            ) {
                $header = $raw;
                $first = false;
                continue;
            }

            $first = false;

            yield $this->mapRawRow(
                $raw,
                $columns,
                $header
            );
        }

        fclose($handle);
    }

    /*
    |--------------------------------------------------------------------------
    | Mapping
    |--------------------------------------------------------------------------
    */
    private function mapRawRow(
        array $raw,
        array $columns,
        ?array $header
    ): array {
        $raw = array_values(
            $raw
        );

        if ($header !== null) {
            $header = array_map(
                fn($value) =>
                    strtoupper(
                        trim(
                            (string) $value
                        )
                    ),
                $header
            );

            $row = array_fill_keys(
                $columns,
                null
            );

            foreach (
                $header
                as $index => $field
            ) {
                if (!in_array(
                    $field,
                    $columns,
                    true
                )) {
                    continue;
                }

                $row[$field] =
                    $raw[$index] ?? null;
            }

            return $row;
        }

        if (
            count($raw)
            !==
            count($columns)
        ) {
            throw new RuntimeException(
                'จำนวนคอลัมน์ไม่ตรงกับตาราง: พบ ' .
                count($raw) .
                ' คอลัมน์ แต่ต้องมี ' .
                count($columns)
            );
        }

        return array_combine(
            $columns,
            $raw
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ตรวจ Header
    |--------------------------------------------------------------------------
    */
    private function looksLikeHeader(
        array $firstRow,
        array $columns
    ): bool {
        $normalized = array_map(
            fn($value) =>
                strtoupper(
                    trim(
                        (string) $value
                    )
                ),
            $firstRow
        );

        $matches = 0;

        foreach (
            $normalized
            as $value
        ) {
            if (in_array(
                $value,
                $columns,
                true
            )) {
                $matches++;
            }
        }

        return $matches >= max(
            1,
            min(
                3,
                count($columns)
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ตรวจ delimiter TXT / CSV
    |--------------------------------------------------------------------------
    */
    private function detectDelimiter(
        string $path,
        string $extension
    ): string {
        $candidates =
            $extension === 'txt'
                ? [
                    '|',
                    ',',
                    "\t",
                    ';'
                ]
                : [
                    ',',
                    '|',
                    "\t",
                    ';'
                ];

        $handle = fopen(
            $path,
            'rb'
        );

        $line =
            $handle
                ? (string) fgets($handle)
                : '';

        if ($handle) {
            fclose($handle);
        }

        $best = $candidates[0];
        $bestCount = -1;

        foreach (
            $candidates
            as $candidate
        ) {
            $count = substr_count(
                $line,
                $candidate
            );

            if ($count > $bestCount) {
                $best = $candidate;
                $bestCount = $count;
            }
        }

        return $best;
    }

    /*
    |--------------------------------------------------------------------------
    | Encoding
    |--------------------------------------------------------------------------
    */
    private function cleanEncodingRow(
        array $row
    ): array {
        return array_map(
            function ($value) {
                $value = (string) $value;

                /*
                |--------------------------------------------------------------------------
                | ลบ UTF-8 BOM
                |--------------------------------------------------------------------------
                */
                $value = preg_replace(
                    '/^\xEF\xBB\xBF/',
                    '',
                    $value
                );

                if (!mb_check_encoding(
                    $value,
                    'UTF-8'
                )) {
                    $converted =
                        @mb_convert_encoding(
                            $value,
                            'UTF-8',
                            [
                                'Windows-874',
                                'TIS-620',
                                'ISO-8859-11'
                            ]
                        );

                    if ($converted !== false) {
                        $value = $converted;
                    }
                }

                return trim($value);
            },
            $row
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ตรวจแถวว่าง
    |--------------------------------------------------------------------------
    */
    private function isEmptyRow(
        array $row
    ): bool {
        foreach (
            $row
            as $value
        ) {
            if (
                trim(
                    (string) $value
                ) !== ''
            ) {
                return false;
            }
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | BACKUP
    |--------------------------------------------------------------------------
    */
    private function backupHospitalRows(
        string $table,
        string $hospitalCode,
        string $backupRelativePath
    ): int {
        $fullPath = storage_path(
            'app/' .
            $backupRelativePath
        );

        if (!is_dir(
            dirname($fullPath)
        )) {
            mkdir(
                dirname($fullPath),
                0755,
                true
            );
        }

        $gz = gzopen(
            $fullPath,
            'wb9'
        );

        if (!$gz) {
            throw new RuntimeException(
                "สร้าง Backup {$table} ไม่สำเร็จ"
            );
        }

        $count = 0;

        foreach (
            DB::connection('mysql_hdc')
                ->table($table)
                ->where(
                    'HOSPCODE',
                    $hospitalCode
                )
                ->cursor()
            as $row
        ) {
            gzwrite(
                $gz,
                json_encode(
                    (array) $row,
                    JSON_UNESCAPED_UNICODE
                ) . "\n"
            );

            $count++;
        }

        gzclose($gz);

        return $count;
    }

    /*
    |--------------------------------------------------------------------------
    | Restore Backup
    |--------------------------------------------------------------------------
    */
    private function restoreBatchById(
        int $batchId
    ): void {
        $db = DB::connection(
            'mysql_hdc'
        );

        $batch = $db
            ->table('hdc_import_batches')
            ->where(
                'id',
                $batchId
            )
            ->first();

        if (!$batch) {
            throw new RuntimeException(
                'ไม่พบ Batch'
            );
        }

        $files = $db
            ->table('hdc_import_batch_files')
            ->where(
                'batch_id',
                $batchId
            )
            ->orderBy('id')
            ->get();

        foreach (
            $files
            as $file
        ) {
            $table =
                $file->table_name;

            $fullPath = storage_path(
                'app/' .
                $file->backup_file
            );

            /*
            |--------------------------------------------------------------------------
            | เช็ก Backup ก่อนลบข้อมูลปัจจุบัน
            |--------------------------------------------------------------------------
            */
            if (!is_file($fullPath)) {
                throw new RuntimeException(
                    "ไม่พบ Backup {$table}"
                );
            }

            $gz = gzopen(
                $fullPath,
                'rb'
            );

            if (!$gz) {
                throw new RuntimeException(
                    "เปิด Backup {$table} ไม่สำเร็จ"
                );
            }

            /*
            |--------------------------------------------------------------------------
            | ลบชุดปัจจุบันก่อน Restore
            |--------------------------------------------------------------------------
            */
            $db
                ->table($table)
                ->where(
                    'HOSPCODE',
                    $batch->hospital_code
                )
                ->delete();

            $buffer = [];

            while (!gzeof($gz)) {
                $line = gzgets(
                    $gz
                );

                if (
                    $line === false
                    ||
                    trim($line) === ''
                ) {
                    continue;
                }

                $row = json_decode(
                    $line,
                    true
                );

                if (!is_array($row)) {
                    gzclose($gz);

                    throw new RuntimeException(
                        "Backup {$table} ไม่ถูกต้อง"
                    );
                }

                $buffer[] = $row;

                if (count($buffer) >= 500) {
                    $db
                        ->table($table)
                        ->insert(
                            $buffer
                        );

                    $buffer = [];
                }
            }

            gzclose($gz);

            if (!empty($buffer)) {
                $db
                    ->table($table)
                    ->insert(
                        $buffer
                    );
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Helper: ตารางที่อยู่ใน allowedFiles และมีจริง
    |--------------------------------------------------------------------------
    */
    private function existingAllowedTables(): array
    {
        $existing = collect(
            DB::connection('mysql_hdc')
                ->select('SHOW TABLES')
        )
            ->map(function ($row) {
                return strtolower(
                    (string)
                    array_values(
                        (array) $row
                    )[0]
                );
            })
            ->all();

        return collect(
            $this->allowedFiles
        )
            ->map(
                fn($code) =>
                    strtolower($code)
            )
            ->filter(
                fn($table) =>
                    in_array(
                        $table,
                        $existing,
                        true
                    )
            )
            ->values()
            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | Helper: ตรวจว่ามีตารางไหม
    |--------------------------------------------------------------------------
    */
    private function tableExists(
        string $table
    ): bool {
        $tables = collect(
            DB::connection('mysql_hdc')
                ->select('SHOW TABLES')
        )
            ->map(function ($row) {
                return strtolower(
                    (string)
                    array_values(
                        (array) $row
                    )[0]
                );
            })
            ->all();

        return in_array(
            strtolower($table),
            $tables,
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Helper: Columns
    |--------------------------------------------------------------------------
    */
    private function tableColumns(
        string $table
    ): array {
        return collect(
            DB::connection('mysql_hdc')
                ->select(
                    "SHOW COLUMNS FROM `{$table}`"
                )
        )
            ->pluck('Field')
            ->map(
                fn($field) =>
                    strtoupper(
                        (string) $field
                    )
            )
            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | Helper: ชื่อหน่วยบริการ
    |--------------------------------------------------------------------------
    */
    private function hospitalName(
        string $hospitalCode
    ): ?string {
        $row = DB::connection(
            'mysql_hdc'
        )
            ->table(
                'health_service_units'
            )
            ->where(
                'code_5',
                $hospitalCode
            )
            ->orWhere(
                'code_9',
                $hospitalCode
            )
            ->orWhere(
                'code_9_new',
                $hospitalCode
            )
            ->first();

        return $row->name ?? null;
    }

    /*
    |--------------------------------------------------------------------------
    | Helper: ตรวจตารางประวัติ
    |--------------------------------------------------------------------------
    */
    private function ensureHistoryTablesExist(): void
    {
        $tables = collect(
            DB::connection('mysql_hdc')
                ->select('SHOW TABLES')
        )
            ->map(function ($row) {
                return strtolower(
                    (string)
                    array_values(
                        (array) $row
                    )[0]
                );
            })
            ->all();

        foreach (
            [
                'hdc_import_batches',
                'hdc_import_batch_files'
            ]
            as $table
        ) {
            if (!in_array(
                $table,
                $tables,
                true
            )) {
                throw new RuntimeException(
                    "ยังไม่มีตาราง {$table}"
                );
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Helper: ลบ Temp Directory
    |--------------------------------------------------------------------------
    */
    private function removeDirectory(
        string $dir
    ): void {
        if (!is_dir($dir)) {
            return;
        }

        foreach (
            array_diff(
                scandir($dir),
                ['.', '..']
            )
            as $item
        ) {
            $path =
                $dir .
                DIRECTORY_SEPARATOR .
                $item;

            if (is_dir($path)) {
                $this->removeDirectory(
                    $path
                );

            } else {
                @unlink($path);
            }
        }

        @rmdir($dir);
    }
}