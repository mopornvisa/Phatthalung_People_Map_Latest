<?php

namespace App\Imports;

use App\Models\ForestResource;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ForestResourceImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $header = $rows->first();

        $expectedHeader = [
            'ชื่อป่า',
            'จำนวนป่า',
            'พื้นที่ป่าไม้',
        ];

        foreach ($expectedHeader as $index => $columnName) {
            $actual = trim($header[$index] ?? '');

            if ($actual !== $columnName) {
                session()->flash('import_errors', [
                    "หัวตารางไม่ถูกต้อง: คอลัมน์ที่ " . ($index + 1) .
                    " ต้องเป็น '{$columnName}' แต่พบ '{$actual}'"
                ]);

                session()->flash('import_success_count', 0);
                return;
            }
        }

        $rows->shift();

        $duplicates = [];
        $errors = [];
        $successCount = 0;

        foreach ($rows as $index => $row) {
            $excelRow = $index + 1;

            $forestName  = trim($row[0] ?? '');
            $forestCount = trim($row[1] ?? '');
            $forestArea  = trim($row[2] ?? '');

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