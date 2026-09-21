<?php

namespace App\Imports;

use App\Models\ForestResource;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ForestResourceImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        // ตรวจสอบกรณีไฟล์ว่าง
        if ($rows->isEmpty()) {
            session()->flash('import_errors', [
                'ไฟล์ไม่มีข้อมูล กรุณาตรวจสอบไฟล์ Excel'
            ]);
            session()->flash('import_success_count', 0);
            return;
        }

        $header = $rows->first();

        $expectedHeader = [
            'ชื่อป่า',
            'จำนวนป่า',
            'พื้นที่ป่าไม้',
        ];

        // ตรวจสอบหัวตาราง
        foreach ($expectedHeader as $index => $columnName) {
            $actual = trim((string) ($header[$index] ?? ''));

            if ($actual !== $columnName) {
                session()->flash('import_errors', [
                    "หัวตารางไม่ถูกต้อง: คอลัมน์ที่ " . ($index + 1) .
                    " ต้องเป็น '{$columnName}' แต่พบ '{$actual}'"
                ]);

                session()->flash('import_success_count', 0);
                return;
            }
        }

        // ลบแถวหัวตารางออก
        $rows->shift();

        $duplicates = [];
        $errors = [];
        $successCount = 0;

        foreach ($rows as $index => $row) {
            // แถวแรกหลังหัวตารางคือแถวที่ 2 ใน Excel
            $excelRow = $index + 2;

            $forestName  = trim((string) ($row[0] ?? ''));
            $forestCount = trim((string) ($row[1] ?? ''));
            $forestArea  = trim((string) ($row[2] ?? ''));

            // ข้ามแถวว่าง
            if ($forestName === '' && $forestCount === '' && $forestArea === '') {
                continue;
            }

            $rowErrors = [];

            if ($forestName === '') {
                $rowErrors[] = 'ไม่พบชื่อป่า';
            }

            if ($forestCount === '') {
                $rowErrors[] = 'ไม่พบจำนวนป่า';
            } elseif (!is_numeric(str_replace(',', '', $forestCount))) {
                $rowErrors[] = 'จำนวนป่าต้องเป็นตัวเลข';
            }

            if ($forestArea === '') {
                $rowErrors[] = 'ไม่พบพื้นที่ป่าไม้';
            } elseif (!is_numeric(str_replace(',', '', $forestArea))) {
                $rowErrors[] = 'พื้นที่ป่าไม้ต้องเป็นตัวเลข';
            }

            if (!empty($rowErrors)) {
                $errors[] = "แถวที่ {$excelRow}: " . implode(', ', $rowErrors);
                continue;
            }

            // ตรวจสอบชื่อป่าซ้ำ
            if (ForestResource::where('forest_name', $forestName)->exists()) {
                $duplicates[] = "แถวที่ {$excelRow}: {$forestName}";
                continue;
            }

            ForestResource::create([
                'forest_name'  => $forestName,
                'forest_count' => (int) str_replace(',', '', $forestCount),
                'forest_area'  => (float) str_replace(',', '', $forestArea),
            ]);

            $successCount++;
        }

        if (count($errors) > 0) {
            session()->flash('import_errors', $errors);
        }

        if (count($duplicates) > 0) {
            session()->flash('duplicate_forests', $duplicates);
        }

        session()->flash('import_success_count', $successCount);
    }
}