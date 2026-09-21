<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DeathSummaryImport;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class DeathSummaryManageController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | หน้าจัดการข้อมูล
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $conn = DB::connection('mysql_help');

        $query = $conn->table('death_summary');

        if ($request->filled('year_th')) {
            $query->where('year_th', $request->year_th);
        }

        if ($request->filled('month_no')) {
            $query->where('month_no', $request->month_no);
        }

        if ($request->filled('district_name_th')) {
            $query->where(
                'district_name_th',
                $request->district_name_th
            );
        }

        if ($request->filled('sex_name_th')) {
            $query->where(
                'sex_name_th',
                $request->sex_name_th
            );
        }

        if ($request->filled('cause_of_death')) {
            $query->where(
                'cause_of_death',
                'like',
                '%' . $request->cause_of_death . '%'
            );
        }

        $rows = $query
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $years = $conn->table('death_summary')
            ->select('year_th')
            ->whereNotNull('year_th')
            ->where('year_th', '>=', 2500)
            ->distinct()
            ->orderByDesc('year_th')
            ->pluck('year_th');

        $months = range(1, 12);

        $districts = collect([
            'เมืองพัทลุง',
            'กงหรา',
            'เขาชัยสน',
            'ตะโหมด',
            'ควนขนุน',
            'ปากพะยูน',
            'ศรีบรรพต',
            'ป่าบอน',
            'บางแก้ว',
            'ป่าพะยอม',
            'ศรีนครินทร์',
        ]);

        return view(
            'death_summary_manage.index',
            compact(
                'rows',
                'years',
                'months',
                'districts'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | เพิ่มข้อมูล
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        DB::connection('mysql_help')
            ->table('death_summary')
            ->insert([
                'year_th'          => $request->year_th,
                'month_no'         => $request->month_no,
                'province_name_th' => 'พัทลุง',
                'district_name_th' => $request->district_name_th,
                'sex_name_th'      => $request->sex_name_th,
                'age_group'        => $request->age_group,
                'cause_of_death'   => $request->cause_of_death,
                'death_total'      => $request->death_total ?? 0,
                'created_at'       => Carbon::now('Asia/Bangkok'),
                'updated_at'       => Carbon::now('Asia/Bangkok'),
            ]);

        return back()->with(
            'success',
            'เพิ่มข้อมูลเรียบร้อยแล้ว'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | แก้ไขข้อมูล
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        DB::connection('mysql_help')
            ->table('death_summary')
            ->where('id', $id)
            ->update([
                'year_th'          => $request->year_th,
                'month_no'         => $request->month_no,
                'province_name_th' => 'พัทลุง',
                'district_name_th' => $request->district_name_th,
                'sex_name_th'      => $request->sex_name_th,
                'age_group'        => $request->age_group,
                'cause_of_death'   => $request->cause_of_death,
                'death_total'      => $request->death_total ?? 0,
                'updated_at'       => Carbon::now('Asia/Bangkok'),
            ]);

        return back()->with(
            'success',
            'แก้ไขข้อมูลเรียบร้อยแล้ว'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ลบข้อมูล
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        DB::connection('mysql_help')
            ->table('death_summary')
            ->where('id', $id)
            ->delete();

        return back()->with(
            'success',
            'ลบข้อมูลเรียบร้อยแล้ว'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Import Excel
    |--------------------------------------------------------------------------
    */
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {

            Excel::import(
                new DeathSummaryImport,
                $request->file('excel_file')
            );

            return back()->with(
                'success',
                'นำเข้า Excel เรียบร้อยแล้ว'
            );

        } catch (ValidationException $e) {

            return back()->withErrors(
                $e->errors()
            );

        } catch (\Throwable $e) {

            return back()->withErrors([
                'excel_file' =>
                    'นำเข้าไม่สำเร็จ กรุณาตรวจสอบว่า “หัวตาราง” '
                    . 'ต้องตรงตามนี้เท่านั้น: '
                    . 'ปี, เดือน, ชื่อจังหวัด, ชื่ออำเภอ, '
                    . 'ชื่อเพศ, กลุ่มอายุ, สาเหตุการตาย, จำนวนผู้ตาย',
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | ดาวน์โหลดไฟล์ Template Excel
    |--------------------------------------------------------------------------
    */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('ข้อมูลการตาย');


        /*
        |--------------------------------------------------------------------------
        | หัวตาราง
        |--------------------------------------------------------------------------
        */
        $headers = [
            'ปี',
            'เดือน',
            'ชื่อจังหวัด',
            'ชื่ออำเภอ',
            'ชื่อเพศ',
            'กลุ่มอายุ',
            'สาเหตุการตาย',
            'จำนวนผู้ตาย',
        ];

        $sheet->fromArray(
            $headers,
            null,
            'A1'
        );



        /*
        |--------------------------------------------------------------------------
        | รูปแบบหัวตาราง
        |--------------------------------------------------------------------------
        */
        $sheet->getStyle('A1:H1')
            ->applyFromArray([

                'font' => [
                    'bold' => true,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                    'size' => 12,
                ],

                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => '0F766E',
                    ],
                ],

                'alignment' => [
                    'horizontal' =>
                        Alignment::HORIZONTAL_CENTER,

                    'vertical' =>
                        Alignment::VERTICAL_CENTER,
                ],

                'borders' => [
                    'allBorders' => [
                        'borderStyle' =>
                            Border::BORDER_THIN,

                        'color' => [
                            'rgb' => 'D1D5DB',
                        ],
                    ],
                ],
            ]);


        /*
        |--------------------------------------------------------------------------
        | รูปแบบพื้นที่กรอกข้อมูล
        |--------------------------------------------------------------------------
        */
        $sheet->getStyle('A2:H1000')
            ->applyFromArray([

                'alignment' => [
                    'vertical' =>
                        Alignment::VERTICAL_CENTER,
                ],

                'borders' => [
                    'allBorders' => [
                        'borderStyle' =>
                            Border::BORDER_THIN,

                        'color' => [
                            'rgb' => 'E5E7EB',
                        ],
                    ],
                ],
            ]);


        /*
        |--------------------------------------------------------------------------
        | จัดตำแหน่งข้อความ
        |--------------------------------------------------------------------------
        */
        $sheet->getStyle('A2:F1000')
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

        $sheet->getStyle('H2:H1000')
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );


        /*
        |--------------------------------------------------------------------------
        | สีแถวตัวอย่าง
        |--------------------------------------------------------------------------
        */
        $sheet->getStyle('A2:H2')
            ->getFill()
            ->setFillType(
                Fill::FILL_SOLID
            );

        $sheet->getStyle('A2:H2')
            ->getFill()
            ->getStartColor()
            ->setRGB('F0FDFA');


        /*
        |--------------------------------------------------------------------------
        | ความสูงแถว
        |--------------------------------------------------------------------------
        */
        $sheet->getRowDimension(1)
            ->setRowHeight(28);

        $sheet->getRowDimension(2)
            ->setRowHeight(24);


        /*
        |--------------------------------------------------------------------------
        | ความกว้างคอลัมน์
        |--------------------------------------------------------------------------
        */
        $sheet->getColumnDimension('A')
            ->setWidth(12);

        $sheet->getColumnDimension('B')
            ->setWidth(12);

        $sheet->getColumnDimension('C')
            ->setWidth(20);

        $sheet->getColumnDimension('D')
            ->setWidth(24);

        $sheet->getColumnDimension('E')
            ->setWidth(15);

        $sheet->getColumnDimension('F')
            ->setWidth(18);

        $sheet->getColumnDimension('G')
            ->setWidth(35);

        $sheet->getColumnDimension('H')
            ->setWidth(18);


        /*
        |--------------------------------------------------------------------------
        | Freeze หัวตาราง
        |--------------------------------------------------------------------------
        */
        $sheet->freezePane('A2');


        /*
        |--------------------------------------------------------------------------
        | Filter
        |--------------------------------------------------------------------------
        */
        $sheet->setAutoFilter('A1:H1');


        /*
        |--------------------------------------------------------------------------
        | Dropdown เดือน
        |--------------------------------------------------------------------------
        */
        for ($row = 2; $row <= 1000; $row++) {

            $validation =
                $sheet
                    ->getCell("B{$row}")
                    ->getDataValidation();

            $validation->setType(
                DataValidation::TYPE_LIST
            );

            $validation->setErrorStyle(
                DataValidation::STYLE_STOP
            );

            $validation->setAllowBlank(false);

            $validation->setShowErrorMessage(true);

            $validation->setShowDropDown(true);

            $validation->setErrorTitle(
                'ข้อมูลไม่ถูกต้อง'
            );

            $validation->setError(
                'กรุณาเลือกเดือน 1-12'
            );

            $validation->setPromptTitle(
                'เดือน'
            );

            $validation->setPrompt(
                'เลือกเดือนจากรายการ'
            );

            $validation->setFormula1(
                '"1,2,3,4,5,6,7,8,9,10,11,12"'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Dropdown จังหวัด
        |--------------------------------------------------------------------------
        */
        for ($row = 2; $row <= 1000; $row++) {

            $validation =
                $sheet
                    ->getCell("C{$row}")
                    ->getDataValidation();

            $validation->setType(
                DataValidation::TYPE_LIST
            );

            $validation->setAllowBlank(false);

            $validation->setShowErrorMessage(true);

            $validation->setShowDropDown(true);

            $validation->setFormula1(
                '"พัทลุง"'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Dropdown อำเภอ
        |--------------------------------------------------------------------------
        */
        $districts = implode(',', [
            'เมืองพัทลุง',
            'กงหรา',
            'เขาชัยสน',
            'ตะโหมด',
            'ควนขนุน',
            'ปากพะยูน',
            'ศรีบรรพต',
            'ป่าบอน',
            'บางแก้ว',
            'ป่าพะยอม',
            'ศรีนครินทร์',
        ]);

        for ($row = 2; $row <= 1000; $row++) {

            $validation =
                $sheet
                    ->getCell("D{$row}")
                    ->getDataValidation();

            $validation->setType(
                DataValidation::TYPE_LIST
            );

            $validation->setErrorStyle(
                DataValidation::STYLE_STOP
            );

            $validation->setAllowBlank(false);

            $validation->setShowErrorMessage(true);

            $validation->setShowDropDown(true);

            $validation->setFormula1(
                '"' . $districts . '"'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Dropdown เพศ
        |--------------------------------------------------------------------------
        */
        for ($row = 2; $row <= 1000; $row++) {

            $validation =
                $sheet
                    ->getCell("E{$row}")
                    ->getDataValidation();

            $validation->setType(
                DataValidation::TYPE_LIST
            );

            $validation->setAllowBlank(false);

            $validation->setShowErrorMessage(true);

            $validation->setShowDropDown(true);

            $validation->setFormula1(
                '"ชาย,หญิง"'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Dropdown กลุ่มอายุ
        |--------------------------------------------------------------------------
        */
        for ($row = 2; $row <= 1000; $row++) {

            $validation =
                $sheet
                    ->getCell("F{$row}")
                    ->getDataValidation();

            $validation->setType(
                DataValidation::TYPE_LIST
            );

            $validation->setAllowBlank(false);

            $validation->setShowErrorMessage(true);

            $validation->setShowDropDown(true);

            $validation->setFormula1(
                '"0-5,6-24,25-59,60+"'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | จำนวนผู้ตาย ต้องเป็นจำนวนเต็ม >= 0
        |--------------------------------------------------------------------------
        */
        for ($row = 2; $row <= 1000; $row++) {

            $validation =
                $sheet
                    ->getCell("H{$row}")
                    ->getDataValidation();

            $validation->setType(
                DataValidation::TYPE_WHOLE
            );

            $validation->setOperator(
                DataValidation::OPERATOR_GREATERTHANOREQUAL
            );

            $validation->setFormula1('0');

            $validation->setAllowBlank(false);

            $validation->setShowErrorMessage(true);

            $validation->setErrorTitle(
                'ข้อมูลไม่ถูกต้อง'
            );

            $validation->setError(
                'จำนวนผู้ตายต้องเป็นตัวเลขตั้งแต่ 0 ขึ้นไป'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | สร้างไฟล์
        |--------------------------------------------------------------------------
        */
        $fileName =
            'แบบฟอร์มนำเข้าข้อมูลการตาย.xlsx';

        $writer =
            new Xlsx($spreadsheet);

        $tempFile =
            tempnam(
                sys_get_temp_dir(),
                'death_template_'
            );

        $writer->save($tempFile);


        /*
        |--------------------------------------------------------------------------
        | ดาวน์โหลดไฟล์
        |--------------------------------------------------------------------------
        */
        return response()
            ->download(
                $tempFile,
                $fileName,
                [
                    'Content-Type' =>
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ]
            )
            ->deleteFileAfterSend(true);
    }


    /*
    |--------------------------------------------------------------------------
    | ลบหลายรายการ
    |--------------------------------------------------------------------------
    */
    public function bulkDestroy(Request $request)
    {
        $ids = collect(
            explode(',', $request->ids)
        )
            ->filter()
            ->map(
                fn ($id) => (int) $id
            )
            ->values();

        if ($ids->isEmpty()) {

            return back()->withErrors([
                'delete' =>
                    'กรุณาเลือกรายการที่ต้องการลบ',
            ]);
        }

        DB::connection('mysql_help')
            ->table('death_summary')
            ->whereIn('id', $ids)
            ->delete();

        return back()->with(
            'success',
            'ลบข้อมูลที่เลือกเรียบร้อยแล้ว'
        );
    }
}