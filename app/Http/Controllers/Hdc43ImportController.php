<?php

namespace App\Http\Controllers;

use App\Services\Hdc43ImportService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Throwable;
use ZipArchive;

class Hdc43ImportController extends Controller
{
    public function __construct(
        private Hdc43ImportService $importService
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | นำเข้าข้อมูล
    |--------------------------------------------------------------------------
    */
    public function importAll(
        Request $request,
        string $hospitalCode
    ) {
        $request->validate([
            'all_files_zip' => [
                'required',
                'file',
                'max:512000',
            ],

            'import_mode' => [
                'required',
                'in:append,replace',
            ],
        ]);

        $cleanedZipPath = null;

        /*
        |--------------------------------------------------------------------------
        | ไฟล์ที่ถูกข้ามตั้งแต่ขั้นเตรียม ZIP
        | เช่น ADMISSION.txt
        |--------------------------------------------------------------------------
        */
        $unsupportedFiles = [];

        try {
            $upload = $request->file(
                'all_files_zip'
            );

            /*
            |--------------------------------------------------------------------------
            | เตรียม ZIP
            |--------------------------------------------------------------------------
            */
            [
                $uploadForImport,
                $cleanedZipPath,
                $unsupportedFiles
            ] = $this->prepareUploadForImport(
                $upload
            );

            /*
            |--------------------------------------------------------------------------
            | Import
            |--------------------------------------------------------------------------
            */
            $result = $this->importService->import(
                $uploadForImport,
                $hospitalCode,
                $request->input(
                    'import_mode',
                    'replace'
                )
            );

            /*
            |--------------------------------------------------------------------------
            | ข้อความสำเร็จ
            |--------------------------------------------------------------------------
            */
            $message =
                'นำเข้าสำเร็จ '
                . number_format(
                    $result['file_count'] ?? 0
                )
                . ' แฟ้ม จำนวน '
                . number_format(
                    $result['total_rows'] ?? 0
                )
                . ' รายการ';

            /*
            |--------------------------------------------------------------------------
            | แฟ้มว่างที่ Service ข้าม
            |--------------------------------------------------------------------------
            */
            $emptyFiles =
                $result['skipped_files']
                ?? [];

            if (!empty($emptyFiles)) {
                $message .=
                    ' | ข้ามแฟ้มไม่มีข้อมูล '
                    . number_format(
                        count($emptyFiles)
                    )
                    . ' แฟ้ม: '
                    . implode(
                        ', ',
                        $emptyFiles
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | ไฟล์ที่ไม่อยู่ในรายการแฟ้มที่ระบบรองรับ
            |--------------------------------------------------------------------------
            */
            if (!empty($unsupportedFiles)) {
                $message .=
                    ' | ข้ามไฟล์ที่ไม่รองรับ '
                    . number_format(
                        count($unsupportedFiles)
                    )
                    . ' ไฟล์: '
                    . implode(
                        ', ',
                        $unsupportedFiles
                    );
            }

            return back()->with(
                'success',
                $message
            );

        } catch (Throwable $e) {
            return back()->with(
                'error',
                'นำเข้าไม่สำเร็จ: '
                . $e->getMessage()
            );

        } finally {
            /*
            |--------------------------------------------------------------------------
            | ลบ ZIP ชั่วคราว
            |--------------------------------------------------------------------------
            */
            if (
                !empty($cleanedZipPath)
                &&
                is_file($cleanedZipPath)
            ) {
                @unlink(
                    $cleanedZipPath
                );
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | เตรียมไฟล์ก่อน Import
    |--------------------------------------------------------------------------
    */
    private function prepareUploadForImport(
        UploadedFile $upload
    ): array {
        $extension = strtolower(
            $upload->getClientOriginalExtension()
        );

        /*
        |--------------------------------------------------------------------------
        | ถ้าไม่ใช่ ZIP
        |--------------------------------------------------------------------------
        */
        if ($extension !== 'zip') {
            return [
                $upload,
                null,
                []
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | ตรวจ ZipArchive
        |--------------------------------------------------------------------------
        */
        if (!class_exists(
            ZipArchive::class
        )) {
            throw new RuntimeException(
                'PHP ยังไม่ได้เปิดใช้งาน ZipArchive'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | เปิด ZIP
        |--------------------------------------------------------------------------
        */
        $sourceZip =
            new ZipArchive();

        if (
            $sourceZip->open(
                $upload->getRealPath()
            ) !== true
        ) {
            throw new RuntimeException(
                'ไม่สามารถเปิดไฟล์ ZIP ที่อัปโหลดได้'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Folder ชั่วคราว
        |--------------------------------------------------------------------------
        */
        $tempDirectory =
            storage_path(
                'app/hdc43_clean_uploads'
            );

        if (
            !is_dir($tempDirectory)
            &&
            !mkdir(
                $tempDirectory,
                0775,
                true
            )
            &&
            !is_dir($tempDirectory)
        ) {
            $sourceZip->close();

            throw new RuntimeException(
                'ไม่สามารถสร้างโฟลเดอร์ ZIP ชั่วคราวได้'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | ZIP ใหม่
        |--------------------------------------------------------------------------
        */
        $cleanedZipPath =
            $tempDirectory
            . DIRECTORY_SEPARATOR
            . 'hdc43_'
            . date('Ymd_His')
            . '_'
            . bin2hex(
                random_bytes(4)
            )
            . '.zip';

        $cleanZip =
            new ZipArchive();

        if (
            $cleanZip->open(
                $cleanedZipPath,
                ZipArchive::CREATE
                |
                ZipArchive::OVERWRITE
            ) !== true
        ) {
            $sourceZip->close();

            throw new RuntimeException(
                'ไม่สามารถสร้าง ZIP ชั่วคราวได้'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | รายชื่อแฟ้มที่ระบบรองรับ
        |--------------------------------------------------------------------------
        */
        $allowedFiles = [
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

        $addedFiles = [];

        /*
        |--------------------------------------------------------------------------
        | ไฟล์ที่ไม่รองรับ
        |--------------------------------------------------------------------------
        */
        $unsupportedFiles = [];

        /*
        |--------------------------------------------------------------------------
        | วนอ่านไฟล์ใน ZIP
        |--------------------------------------------------------------------------
        */
        for (
            $i = 0;
            $i < $sourceZip->numFiles;
            $i++
        ) {
            $entryName =
                $sourceZip->getNameIndex(
                    $i
                );

            if (
                $entryName === false
                ||
                trim($entryName) === ''
            ) {
                continue;
            }

            $normalizedEntry =
                str_replace(
                    '\\',
                    '/',
                    $entryName
                );

            /*
            |--------------------------------------------------------------------------
            | ข้าม Directory
            |--------------------------------------------------------------------------
            */
            if (
                str_ends_with(
                    $normalizedEntry,
                    '/'
                )
            ) {
                continue;
            }

            $baseName =
                basename(
                    $normalizedEntry
                );

            /*
            |--------------------------------------------------------------------------
            | ข้ามไฟล์ระบบ macOS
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

            /*
            |--------------------------------------------------------------------------
            | รับเฉพาะ CSV / TXT / XLSX
            |--------------------------------------------------------------------------
            */
            $fileExtension =
                strtolower(
                    pathinfo(
                        $baseName,
                        PATHINFO_EXTENSION
                    )
                );

            if (
                !in_array(
                    $fileExtension,
                    [
                        'csv',
                        'txt',
                        'xlsx'
                    ],
                    true
                )
            ) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | ตรวจชื่อแฟ้ม
            |--------------------------------------------------------------------------
            */
            $tableName =
                strtoupper(
                    pathinfo(
                        $baseName,
                        PATHINFO_FILENAME
                    )
                );

            /*
            |--------------------------------------------------------------------------
            | ไม่อยู่ใน 45 แฟ้ม = ข้าม
            |--------------------------------------------------------------------------
            */
            if (
                !in_array(
                    $tableName,
                    $allowedFiles,
                    true
                )
            ) {
                $unsupportedFiles[] =
                    $baseName;

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | ป้องกันไฟล์ชื่อซ้ำ
            |--------------------------------------------------------------------------
            */
            $duplicateKey =
                strtolower(
                    $baseName
                );

            if (
                isset(
                    $addedFiles[
                        $duplicateKey
                    ]
                )
            ) {
                $cleanZip->close();
                $sourceZip->close();

                @unlink(
                    $cleanedZipPath
                );

                throw new RuntimeException(
                    'พบชื่อไฟล์ซ้ำใน ZIP: '
                    . $baseName
                );
            }

            /*
            |--------------------------------------------------------------------------
            | อ่านไฟล์จริง
            |--------------------------------------------------------------------------
            */
            $fileContents =
                $sourceZip->getFromIndex(
                    $i
                );

            if (
                $fileContents === false
            ) {
                $cleanZip->close();
                $sourceZip->close();

                @unlink(
                    $cleanedZipPath
                );

                throw new RuntimeException(
                    'ไม่สามารถอ่านไฟล์ '
                    . $baseName
                    . ' ภายใน ZIP ได้'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | เพิ่มลง ZIP ใหม่
            |--------------------------------------------------------------------------
            */
            if (
                !$cleanZip->addFromString(
                    $baseName,
                    $fileContents
                )
            ) {
                $cleanZip->close();
                $sourceZip->close();

                @unlink(
                    $cleanedZipPath
                );

                throw new RuntimeException(
                    'ไม่สามารถเตรียมไฟล์ '
                    . $baseName
                    . ' ได้'
                );
            }

            $addedFiles[
                $duplicateKey
            ] = true;
        }

        $cleanZip->close();
        $sourceZip->close();

        /*
        |--------------------------------------------------------------------------
        | ไม่เหลือไฟล์ที่จะ Import
        |--------------------------------------------------------------------------
        */
        if (
            count($addedFiles) === 0
        ) {
            @unlink(
                $cleanedZipPath
            );

            throw new RuntimeException(
                'ไม่พบไฟล์ CSV, TXT หรือ XLSX ที่อยู่ในรายการแฟ้มที่อนุญาต'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | UploadedFile ใหม่
        |--------------------------------------------------------------------------
        */
        $cleanedUpload =
            new UploadedFile(
                $cleanedZipPath,
                $upload->getClientOriginalName(),
                'application/zip',
                null,
                true
            );

        return [
            $cleanedUpload,
            $cleanedZipPath,
            array_values(
                array_unique(
                    $unsupportedFiles
                )
            )
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | ลบข้อมูลทั้งชุด
    |--------------------------------------------------------------------------
    */
    public function deleteAll(
        Request $request,
        string $hospitalCode
    ) {
        $request->validate([
            'delete_confirm' => [
                'required',
                'in:ลบข้อมูล',
            ],
        ]);

        try {
            $result =
                $this->importService
                    ->deleteAll(
                        $hospitalCode
                    );

            return back()->with(
                'success',
                'ลบข้อมูลเรียบร้อย '
                . number_format(
                    $result['file_count']
                )
                . ' แฟ้ม และสำรองข้อมูลไว้สำหรับย้อนกลับแล้ว'
            );

        } catch (Throwable $e) {
            return back()->with(
                'error',
                'ลบข้อมูลไม่สำเร็จ: '
                . $e->getMessage()
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ย้อนกลับข้อมูล
    |--------------------------------------------------------------------------
    */
    public function rollback(
        Request $request,
        string $hospitalCode,
        int $batchId
    ) {
        try {
            $this->importService->rollback(
                $batchId,
                $hospitalCode
            );

            return back()->with(
                'success',
                'ย้อนกลับข้อมูลเรียบร้อยแล้ว'
            );

        } catch (Throwable $e) {
            return back()->with(
                'error',
                'ย้อนกลับข้อมูลไม่สำเร็จ: '
                . $e->getMessage()
            );
        }
    }
}