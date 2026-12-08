<?php

namespace App\Exports;

use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;

class HealthExport
{
    private Writer $writer;
    private bool $closed = false;

    public function __construct(string $path)
    {
        $this->writer = new Writer();
        $this->writer->openToFile($path);

        $style = (new Style())
            ->setFontBold()
            ->setFontColor('FFFFFF')
            ->setBackgroundColor('0B7F6F');

        $this->writer->addRow(Row::fromValues([
            'ปีที่สำรวจ',
            'รหัสบ้าน',
            'คำนำหน้าชื่อ',
            'ชื่อ',
            'นามสกุล',
            'อายุ (ปี)',
            'เพศ',
            'สถานะสุขภาพ',
            'ระดับความเป็นอยู่',
            'อำเภอ',
            'ตำบล',
            'เลขประจำตัวประชาชน',
            'หมายเลขโทรศัพท์',
            'ละติจูด',
            'ลองจิจูด',
            'บ้านเลขที่',
            'หมู่ที่',
            'ชื่อหมู่บ้าน',
            'รหัสไปรษณีย์',
            'ที่อยู่ครัวเรือน'
        ], $style));
    }

    public function append(iterable $rows): void
    {
        $keys = [
            'survey_Year',
            'house_Id',
            'human_Member_title',
            'human_Member_fname',
            'human_Member_lname',
            'human_Age_y',
            'human_Sex',
            'human_Health',
            'poverty_level_label',
            'survey_District',
            'survey_Subdistrict',
            'human_Member_cid',
            'survey_Informer_phone',
            'latitude',
            'longitude',
            'house_Number',
            'village_No',
            'village_Name',
            'survey_Postcode',
            'api_address'
        ];

        foreach ($rows as $r) {

            $values = array_map(function ($key) use ($r) {

                $value = trim((string) (data_get($r, $key) ?? ''));

                // ตรวจสอบข้อมูลที่ไม่มีค่า
                $isEmpty = in_array(strtolower($value), [
                    '',
                    '-',
                    '—',
                    'null',
                    '__null__',
                    'ไม่มีข้อมูล',
                    'ไม่ระบุ'
                ], true);

                // สถานะสุขภาพ
                if ($key === 'human_Health') {
                    return $isEmpty ? 'ไม่ระบุ' : $value;
                }

                // คอลัมน์อื่น ๆ
                return $isEmpty ? 'ไม่มีข้อมูล' : $value;
 
            }, $keys);

            $this->writer->addRow(Row::fromValues($values));
        }
    }

    public function close(): void
    {
        if (!$this->closed) {
            $this->closed = true;
            $this->writer->close();
        }
    }
}