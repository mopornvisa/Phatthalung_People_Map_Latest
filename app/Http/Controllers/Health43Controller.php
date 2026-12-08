<?php



namespace App\Http\Controllers;



use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;



class Health43Controller extends Controller

{

    /*

    |--------------------------------------------------------------------------

    | หน้ารายการหน่วยบริการ

    |--------------------------------------------------------------------------

    */

    public function index(Request $request)

    {

        $query = DB::connection('mysql_hdc')

            ->table('health_service_units');



        if ($request->filled('search')) {



            $search = trim($request->search);



            $query->where(function ($q) use ($search) {



                $q->where('name', 'like', "%{$search}%")

                    ->orWhere('code_5', 'like', "%{$search}%")

                    ->orWhere('code_9', 'like', "%{$search}%")

                    ->orWhere('district', 'like', "%{$search}%")

                    ->orWhere('subdistrict', 'like', "%{$search}%")

                    ->orWhere('usage_status', 'like', "%{$search}%");

            });

        }



        $hospitals = $query

            ->orderBy('district')

            ->orderBy('subdistrict')

            ->orderBy('name')

            ->paginate(12)

            ->withQueryString();



        return view(

            'hdc_43files.index',

            compact('hospitals')

        );

    }





    /*

    |--------------------------------------------------------------------------

    | หน้า 45 แฟ้ม

    |--------------------------------------------------------------------------

    */

    public function charat(

        Request $request,

        ?string $hospitalCode = null

    ) {

        $db = DB::connection('mysql_hdc');





        /*

        |--------------------------------------------------------------------------

        | รายการแฟ้ม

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





        /*

        |--------------------------------------------------------------------------

        | แฟ้มสะสม

        |--------------------------------------------------------------------------

        */

        $accumulateFiles = [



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



            'PRENATAL',

            'LABOR',

            'NEWBORN',



        ];





        /*

        |--------------------------------------------------------------------------

        | แฟ้มบริการกึ่งสำรวจ

        |--------------------------------------------------------------------------

        */

        $surveyFiles = [



            'REHABILITATION',

            'NCDSCREEN',

            'FP',

            'ANC',

            'POSTNATAL',

            'NEWBORNCARE',

            'EPI',

            'NUTRITION',

            'SPECIALPP',



        ];





        /*

        |--------------------------------------------------------------------------

        | รับรหัสหน่วยบริการ

        |--------------------------------------------------------------------------

        */



        if (!empty($hospitalCode)) {



            session([

                'hdc_hospital_code' => $hospitalCode

            ]);

        }





        /*

         * 09798 ใช้ชั่วคราวเพื่อให้เข้าหน้านี้ได้ก่อน

         * ตอนเชื่อม index.blade.php ค่อยเปลี่ยนให้ส่งรหัสจริง

         */

        $hospitalCode =

            $hospitalCode

            ?: $request->query('hospital_code')

            ?: session('hdc_hospital_code')

            ?: '09798';





        /*

        |--------------------------------------------------------------------------

        | ชื่อหน่วยบริการ

        |--------------------------------------------------------------------------

        */



        $hospital = $db

            ->table('health_service_units')



            ->where(function ($query) use ($hospitalCode) {



                $query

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

                    );

            })



            ->first();





        $hospitalName =

            $hospital->name

            ?? ('หน่วยบริการ ' . $hospitalCode);





        /*

        |--------------------------------------------------------------------------

        | ตารางทั้งหมดที่มีจริงใน hdc_43files

        |--------------------------------------------------------------------------

        */



        $existingTables = collect(

            $db->select('SHOW TABLES')

        )



            ->map(function ($table) {



                $tableName =

                    array_values(

                        (array) $table

                    )[0];



                return strtoupper(

                    $tableName

                );

            })



            ->all();





        /*

        |--------------------------------------------------------------------------

        | แสดงเฉพาะแฟ้มที่มี Table จริง

        |--------------------------------------------------------------------------

        */



        $files = collect($allowedFiles)



            ->filter(function ($code) use ($existingTables) {



                return in_array(

                    $code,

                    $existingTables,

                    true

                );

            })



            ->map(function ($code) use (

                $accumulateFiles,

                $surveyFiles

            ) {



                if (

                    in_array(

                        $code,

                        $accumulateFiles,

                        true

                    )

                ) {



                    $fileType =

                        'แฟ้มสะสม';



                } elseif (

                    in_array(

                        $code,

                        $surveyFiles,

                        true

                    )

                ) {



                    $fileType =

                        'แฟ้มบริการกึ่งสำรวจ';



                } else {



                    $fileType =

                        'แฟ้มบริการ';

                }





                return (object) [



                    'file_code'

                        => $code,



                    'file_name_th'

                        => $this->getFileNameThai(

                            $code

                        ),



                    'description'

                        => $this->getFileDescription(

                            $code

                        ),



                    'file_type'

                        => $fileType,



                ];

            })



            ->values();





        /*

        |--------------------------------------------------------------------------

        | จำนวนแฟ้มแต่ละประเภท

        |--------------------------------------------------------------------------

        */



        $accumulateCount = $files

            ->where(

                'file_type',

                'แฟ้มสะสม'

            )

            ->count();





        $serviceCount = $files

            ->where(

                'file_type',

                'แฟ้มบริการ'

            )

            ->count();





        $surveyCount = $files

            ->where(

                'file_type',

                'แฟ้มบริการกึ่งสำรวจ'

            )

            ->count();





        /*

        |--------------------------------------------------------------------------

        | ประวัติ Import / Delete / Rollback

        |--------------------------------------------------------------------------

        */



        $importBatches =

            collect();





        $allTables = collect(

            $db->select('SHOW TABLES')

        )



            ->map(function ($table) {



                return strtolower(

                    (string)

                    array_values(

                        (array) $table

                    )[0]

                );

            });





        /*

        |--------------------------------------------------------------------------

        | ถ้ามีตารางประวัติแล้ว ให้แสดงประวัติ

        |--------------------------------------------------------------------------

        */



        if (

            $allTables->contains(

                'hdc_import_batches'

            )

        ) {



            $importBatches = $db

                ->table(

                    'hdc_import_batches'

                )



                ->where(

                    'hospital_code',

                    $hospitalCode

                )



                ->orderByDesc(

                    'id'

                )



                ->limit(20)



                ->get();

        }





        $latestBatch =

            $importBatches

                ->first();





        /*

        |--------------------------------------------------------------------------

        | ส่งไปหน้า charat

        |--------------------------------------------------------------------------

        */



        return view(

            'hdc_43files.charat',

            compact(



                'files',



                'accumulateCount',



                'serviceCount',



                'surveyCount',



                'hospitalName',



                'hospitalCode',



                'importBatches',



                'latestBatch'



            )

        );

    }





    /*

    |--------------------------------------------------------------------------

    | ชื่อภาษาไทยแต่ละแฟ้ม

    |--------------------------------------------------------------------------

    */

    private function getFileNameThai($code)

    {

        $names = [



            'PERSON' =>

                'ข้อมูลบุคคล',



            'ADDRESS' =>

                'ข้อมูลที่อยู่',



            'DEATH' =>

                'ข้อมูลการเสียชีวิต',



            'CHRONIC' =>

                'ข้อมูลโรคเรื้อรัง',



            'CARD' =>

                'ข้อมูลสิทธิการรักษา',



            'HOME' =>

                'ข้อมูลบ้าน',



            'VILLAGE' =>

                'ข้อมูลหมู่บ้าน',



            'DISABILITY' =>

                'ข้อมูลผู้พิการ',



            'PROVIDER' =>

                'ข้อมูลผู้ให้บริการ',



            'WOMEN' =>

                'ข้อมูลหญิงวัยเจริญพันธุ์',



            'DRUGALLERGY' =>

                'ข้อมูลการแพ้ยา',



            'SERVICE' =>

                'ข้อมูลการรับบริการ',



            'DIAGNOSIS_OPD' =>

                'ข้อมูลวินิจฉัยผู้ป่วยนอก',



            'DRUG_OPD' =>

                'ข้อมูลยาผู้ป่วยนอก',



            'PROCEDURE_OPD' =>

                'ข้อมูลหัตถการผู้ป่วยนอก',



            'CHARGE_OPD' =>

                'ข้อมูลค่าใช้จ่ายผู้ป่วยนอก',



            'SURVEILLANCE' =>

                'ข้อมูลเฝ้าระวังโรค',



            'ACCIDENT' =>

                'ข้อมูลอุบัติเหตุ',



            'LABFU' =>

                'ข้อมูลผลตรวจทางห้องปฏิบัติการ',



            'CHRONICFU' =>

                'ข้อมูลติดตามผู้ป่วยโรคเรื้อรัง',



            'APPOINTMENT' =>

                'ข้อมูลนัดหมาย',



            'DENTAL' =>

                'ข้อมูลทันตกรรม',



            'REHABILITATION' =>

                'ข้อมูลฟื้นฟูสมรรถภาพ',



            'NCDSCREEN' =>

                'ข้อมูลคัดกรองโรคไม่ติดต่อเรื้อรัง',



            'FP' =>

                'ข้อมูลวางแผนครอบครัว',



            'PRENATAL' =>

                'ข้อมูลการตั้งครรภ์',



            'ANC' =>

                'ข้อมูลฝากครรภ์',



            'LABOR' =>

                'ข้อมูลการคลอด',



            'POSTNATAL' =>

                'ข้อมูลหลังคลอด',



            'NEWBORN' =>

                'ข้อมูลทารกแรกเกิด',



            'NEWBORNCARE' =>

                'ข้อมูลดูแลทารกแรกเกิด',



            'EPI' =>

                'ข้อมูลวัคซีน',



            'NUTRITION' =>

                'ข้อมูลโภชนาการ',



            'SPECIALPP' =>

                'ข้อมูลส่งเสริมป้องกันโรค',



            'COMMUNITY_ACTIVITY' =>

                'ข้อมูลกิจกรรมชุมชน',



            'COMMUNITY_SERVICE' =>

                'ข้อมูลบริการในชุมชน',



            'CARE_REFER' =>

                'ข้อมูลการดูแลจากการส่งต่อ',



            'CLINICAL_REFER' =>

                'ข้อมูลทางคลินิกจากการส่งต่อ',



            'DRUG_REFER' =>

                'ข้อมูลยาจากการส่งต่อ',



            'INVESTIGATION_REFER' =>

                'ข้อมูลการตรวจจากการส่งต่อ',



            'PROCEDURE_REFER' =>

                'ข้อมูลหัตถการจากการส่งต่อ',



            'REFER_HISTORY' =>

                'ประวัติการส่งต่อ',



            'REFER_RESULT' =>

                'ผลการส่งต่อ',



            'DATA_CORRECT' =>

                'ข้อมูลการแก้ไขข้อมูล',



            'POLICY' =>

                'ข้อมูลนโยบาย',



        ];





        return $names[$code]

            ?? $code;

    }





    /*

    |--------------------------------------------------------------------------

    | คำอธิบายแต่ละแฟ้ม

    |--------------------------------------------------------------------------

    */

    private function getFileDescription($code)

    {

        $descriptions = [



            'PERSON' =>

                'ข้อมูลทั่วไปของบุคคลในเขตรับผิดชอบและผู้ที่มารับบริการ',



            'ADDRESS' =>

                'ข้อมูลที่อยู่ของผู้ที่มารับบริการหรือประชาชนที่ทะเบียนบ้านไม่ตรงกับที่อยู่จริง',



            'DEATH' =>

                'ข้อมูลประวัติการเสียชีวิตของประชาชนและผู้ป่วยที่มารับบริการ',



            'CHRONIC' =>

                'ข้อมูลผู้ป่วยโรคเรื้อรังในเขตรับผิดชอบและผู้มารับบริการ',



            'CARD' =>

                'ข้อมูลประวัติการมีหลักประกันสุขภาพของประชาชน',



            'HOME' =>

                'ข้อมูลที่ตั้งและสุขาภิบาลของหลังคาเรือนในเขตรับผิดชอบ',



            'VILLAGE' =>

                'ข้อมูลทั่วไปและข้อมูลสุขภาพของชุมชนในเขตรับผิดชอบ',



            'DISABILITY' =>

                'ข้อมูลผู้พิการที่อาศัยอยู่ในเขตรับผิดชอบ',



            'PROVIDER' =>

                'ข้อมูลผู้ให้บริการของหน่วยบริการ',



            'WOMEN' =>

                'ข้อมูลหญิงวัยเจริญพันธุ์ที่อยู่กินกับสามีในเขตรับผิดชอบ',



            'DRUGALLERGY' =>

                'ข้อมูลประวัติการแพ้ยาของผู้ป่วยที่มารับบริการ',



            'SERVICE' =>

                'ข้อมูลประวัติการมารับบริการและการให้บริการนอกหน่วยบริการ',



            'DIAGNOSIS_OPD' =>

                'ข้อมูลการวินิจฉัยโรคของผู้ป่วยนอก',



            'DRUG_OPD' =>

                'ข้อมูลการจ่ายยาสำหรับผู้ป่วยนอกและผู้มารับบริการ',



            'PROCEDURE_OPD' =>

                'ข้อมูลการให้บริการหัตถการและผ่าตัดของผู้ป่วยนอก',



            'CHARGE_OPD' =>

                'ข้อมูลค่าใช้จ่ายของบริการแต่ละรายการสำหรับผู้ป่วยนอก',



            'SURVEILLANCE' =>

                'ข้อมูลการเฝ้าระวังโรคและเหตุการณ์ด้านสุขภาพ',



            'ACCIDENT' =>

                'ข้อมูลผู้รับบริการจากอุบัติเหตุ',



            'LABFU' =>

                'ข้อมูลผลตรวจทางห้องปฏิบัติการเพื่อติดตามผู้ป่วย',



            'CHRONICFU' =>

                'ข้อมูลการติดตามดูแลผู้ป่วยโรคเรื้อรัง',



            'APPOINTMENT' =>

                'ข้อมูลการนัดหมายเพื่อรับบริการ',



            'DENTAL' =>

                'ข้อมูลการตรวจและให้บริการทันตกรรม',



            'REHABILITATION' =>

                'ข้อมูลการให้บริการฟื้นฟูสมรรถภาพ',



            'NCDSCREEN' =>

                'ข้อมูลการคัดกรองความเสี่ยงโรคไม่ติดต่อเรื้อรัง',



            'FP' =>

                'ข้อมูลบริการวางแผนครอบครัว',



            'PRENATAL' =>

                'ข้อมูลประวัติการตั้งครรภ์',



            'ANC' =>

                'ข้อมูลการให้บริการฝากครรภ์',



            'LABOR' =>

                'ข้อมูลการคลอด',



            'POSTNATAL' =>

                'ข้อมูลการดูแลมารดาหลังคลอด',



            'NEWBORN' =>

                'ข้อมูลทารกแรกเกิด',



            'NEWBORNCARE' =>

                'ข้อมูลการดูแลทารกแรกเกิด',



            'EPI' =>

                'ข้อมูลการให้บริการสร้างเสริมภูมิคุ้มกันโรค',



            'NUTRITION' =>

                'ข้อมูลการประเมินและติดตามภาวะโภชนาการ',



            'SPECIALPP' =>

                'ข้อมูลบริการส่งเสริมสุขภาพและป้องกันโรค',



            'COMMUNITY_ACTIVITY' =>

                'ข้อมูลกิจกรรมด้านสุขภาพในชุมชน',



            'COMMUNITY_SERVICE' =>

                'ข้อมูลการให้บริการสุขภาพในชุมชน',



            'CARE_REFER' =>

                'ข้อมูลการดูแลและส่งต่อผู้ป่วย',



            'CLINICAL_REFER' =>

                'ข้อมูลทางคลินิกที่เกี่ยวข้องกับการส่งต่อ',



            'DRUG_REFER' =>

                'ข้อมูลยาที่เกี่ยวข้องกับการส่งต่อผู้ป่วย',



            'INVESTIGATION_REFER' =>

                'ข้อมูลผลตรวจที่เกี่ยวข้องกับการส่งต่อ',



            'PROCEDURE_REFER' =>

                'ข้อมูลหัตถการที่เกี่ยวข้องกับการส่งต่อ',



            'REFER_HISTORY' =>

                'ข้อมูลประวัติการรับและส่งต่อผู้ป่วย',



            'REFER_RESULT' =>

                'ข้อมูลผลลัพธ์ของการส่งต่อผู้ป่วย',



            'DATA_CORRECT' =>

                'ข้อมูลสำหรับตรวจสอบและแก้ไขความถูกต้องของข้อมูล',



            'POLICY' =>

                'ข้อมูลตามนโยบายด้านสุขภาพ',



        ];





        return $descriptions[$code]

            ?? 'ข้อมูลมาตรฐานสุขภาพแฟ้ม ' . $code;

    }





    /*

    |--------------------------------------------------------------------------

    | แฟ้ม PERSON

    |--------------------------------------------------------------------------

    */

    public function person(Request $request)

    {

        $db = DB::connection('mysql_hdc');





        /*

        |--------------------------------------------------------------------------

        | คำนำหน้าชื่อ

        |--------------------------------------------------------------------------

        */

        $prenameSub = $db

            ->table('prename')



            ->select(

                'code',

                'sex_code',



                DB::raw(

                    'GROUP_CONCAT(DISTINCT description SEPARATOR " / ") AS prename_name'

                )

            )



            ->groupBy(

                'code',

                'sex_code'

            );





        /*

        |--------------------------------------------------------------------------

        | เพศ

        |--------------------------------------------------------------------------

        */

        $sexSub = $db

            ->table('sex')



            ->select(

                'code',

                'description as sex_name'

            );





        /*

        |--------------------------------------------------------------------------

        | สถานภาพสมรส

        |--------------------------------------------------------------------------

        */

        $maritalStatusSub = $db

            ->table('marital_status')



            ->select(

                'code',

                'description as marital_status_name'

            );





        /*

        |--------------------------------------------------------------------------

        | สถานะในครอบครัว

        |--------------------------------------------------------------------------

        */

        $familyStatusSub = $db

            ->table('family_status')



            ->select(

                'code',

                'description as family_status_name'

            );





        /*

        |--------------------------------------------------------------------------

        | สถานะในชุมชน

        |--------------------------------------------------------------------------

        */

        $communityStatusSub = $db

            ->table('community_status')



            ->select(

                'code',

                'description as community_status_name'

            );





        /*

        |--------------------------------------------------------------------------

        | หมู่เลือด

        |--------------------------------------------------------------------------

        */

        $bloodGroupSub = $db

            ->table('blood_group')



            ->select(

                'code',

                'description as blood_group_name'

            );





        /*

        |--------------------------------------------------------------------------

        | ต่างด้าว

        |--------------------------------------------------------------------------

        */

        $alienStatusSub = $db

            ->table('alien_status')



            ->select(

                'code',

                'description as alien_status_name'

            );





        /*

        |--------------------------------------------------------------------------

        | TYPEAREA

        |--------------------------------------------------------------------------

        */

        $personStatusSub = $db

            ->table('person_status')



            ->select(

                'code',

                'description as person_status_name'

            );





        /*

        |--------------------------------------------------------------------------

        | อาชีพ

        |--------------------------------------------------------------------------

        */

        $occupationSub = $db

            ->table('occupation_new')



            ->select(

                'code',



                DB::raw(

                    'GROUP_CONCAT(DISTINCT description SEPARATOR " / ") AS occupation_new_name'

                )

            )



            ->groupBy('code');





        /*

        |--------------------------------------------------------------------------

        | เชื้อชาติ / สัญชาติ

        |--------------------------------------------------------------------------

        */

        $raceSub = $db

            ->table('race_nation')



            ->select(

                'code',



                DB::raw(

                    'GROUP_CONCAT(DISTINCT description SEPARATOR " / ") AS race_name'

                )

            )



            ->groupBy('code');





        /*

        |--------------------------------------------------------------------------

        | ศาสนา

        |--------------------------------------------------------------------------

        */

        $religionSub = $db

            ->table('religion')



            ->select(

                'code',

                'description as religion_name'

            );





        /*

        |--------------------------------------------------------------------------

        | การศึกษา

        |--------------------------------------------------------------------------

        */

        $educationSub = $db

            ->table('education')



            ->select(

                'code',

                'description as education_name'

            );





        /*

        |--------------------------------------------------------------------------

        | PERSON

        |--------------------------------------------------------------------------

        */

        $query = $db

            ->table('person as p')





            ->leftJoinSub(

                $prenameSub,

                'prename',



                function ($join) {



                    $join

                        ->on(

                            'p.PRENAME',

                            '=',

                            'prename.code'

                        )



                        ->on(

                            'p.SEX',

                            '=',

                            'prename.sex_code'

                        );

                }

            )





            ->leftJoinSub(

                $sexSub,

                'sex',



                function ($join) {



                    $join->on(

                        'p.SEX',

                        '=',

                        'sex.code'

                    );

                }

            )





            ->leftJoinSub(

                $maritalStatusSub,

                'marital',



                function ($join) {



                    $join->on(

                        'p.MSTATUS',

                        '=',

                        'marital.code'

                    );

                }

            )





            ->leftJoinSub(

                $familyStatusSub,

                'family',



                function ($join) {



                    $join->on(

                        'p.FSTATUS',

                        '=',

                        'family.code'

                    );

                }

            )





            ->leftJoinSub(

                $communityStatusSub,

                'community',



                function ($join) {



                    $join->on(

                        'p.VSTATUS',

                        '=',

                        'community.code'

                    );

                }

            )





            ->leftJoinSub(

                $bloodGroupSub,

                'blood',



                function ($join) {



                    $join->on(

                        'p.ABOGROUP',

                        '=',

                        'blood.code'

                    );

                }

            )





            ->leftJoinSub(

                $alienStatusSub,

                'alien',



                function ($join) {



                    $join->on(

                        'p.LABOR',

                        '=',

                        'alien.code'

                    );

                }

            )





            ->leftJoinSub(

                $personStatusSub,

                'person_status',



                function ($join) {



                    $join->on(

                        'p.TYPEAREA',

                        '=',

                        'person_status.code'

                    );

                }

            )





            ->leftJoinSub(

                $occupationSub,

                'occ',



                function ($join) {



                    $join->on(

                        'p.OCCUPATION_NEW',

                        '=',

                        'occ.code'

                    );

                }

            )





            ->leftJoinSub(

                $raceSub,

                'race',



                function ($join) {



                    $join->on(

                        'p.RACE',

                        '=',

                        'race.code'

                    );

                }

            )





            ->leftJoinSub(

                $raceSub,

                'nation',



                function ($join) {



                    $join->on(

                        'p.NATION',

                        '=',

                        'nation.code'

                    );

                }

            )





            ->leftJoinSub(

                $religionSub,

                'religion',



                function ($join) {



                    $join->on(

                        'p.RELIGION',

                        '=',

                        'religion.code'

                    );

                }

            )





            ->leftJoinSub(

                $educationSub,

                'education',



                function ($join) {



                    $join->on(

                        'p.EDUCATION',

                        '=',

                        'education.code'

                    );

                }

            )





            ->select(



                'p.*',



                'prename.prename_name',



                'sex.sex_name',



                'marital.marital_status_name',



                'family.family_status_name',



                'community.community_status_name',



                'blood.blood_group_name',



                'alien.alien_status_name',



                'person_status.person_status_name',



                'occ.occupation_new_name',



                'race.race_name',



                'nation.race_name as nation_name',



                'religion.religion_name',



                'education.education_name',





                DB::raw("

                    CASE p.DISCHARGE



                        WHEN '1'

                            THEN 'ตาย'



                        WHEN '2'

                            THEN 'ย้าย'



                        WHEN '3'

                            THEN 'สาบสูญ'



                        WHEN '9'

                            THEN 'ไม่จำหน่าย'



                        ELSE NULL



                    END AS discharge_name

                ")

            );





        /*

        |--------------------------------------------------------------------------

        | ค้นหา

        |--------------------------------------------------------------------------

        */

        if ($request->filled('search')) {



            $search =

                trim(

                    $request->search

                );





            $query->where(

                function ($q) use ($search) {



                    $q

                        ->where(

                            'p.CID',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'p.PID',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'p.HN',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'p.NAME',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'p.LNAME',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'prename.prename_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'sex.sex_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'marital.marital_status_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'family.family_status_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'community.community_status_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'blood.blood_group_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'alien.alien_status_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'person_status.person_status_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'occ.occupation_new_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'race.race_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'nation.race_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'religion.religion_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhere(

                            'education.education_name',

                            'like',

                            "%{$search}%"

                        )



                        ->orWhereRaw(

                            "

                            CASE p.DISCHARGE



                                WHEN '1' THEN 'ตาย'



                                WHEN '2' THEN 'ย้าย'



                                WHEN '3' THEN 'สาบสูญ'



                                WHEN '9' THEN 'ไม่จำหน่าย'



                                ELSE ''



                            END LIKE ?

                            ",

                            [

                                "%{$search}%"

                            ]

                        );

                }

            );

        }





        /*

        |--------------------------------------------------------------------------

        | กรองเพศ

        |--------------------------------------------------------------------------

        */

        if ($request->filled('sex')) {



            $query->where(

                'p.SEX',

                $request->sex

            );

        }





        /*

        |--------------------------------------------------------------------------

        | TYPEAREA

        |--------------------------------------------------------------------------

        */

        if ($request->filled('typearea')) {



            $query->where(

                'p.TYPEAREA',

                $request->typearea

            );

        }





        /*

        |--------------------------------------------------------------------------

        | จำนวนต่อหน้า

        |--------------------------------------------------------------------------

        */

        $perPage =

            (int) $request->get(

                'per_page',

                10

            );





        if (

            !in_array(

                $perPage,

                [10, 20, 50],

                true

            )

        ) {



            $perPage = 10;

        }





        /*

        |--------------------------------------------------------------------------

        | Pagination

        |--------------------------------------------------------------------------

        */

        $persons = $query



            ->orderBy(

                'p.NAME'

            )



            ->orderBy(

                'p.LNAME'

            )



            ->paginate(

                $perPage

            )



            ->withQueryString();





        /*

        |--------------------------------------------------------------------------

        | จำนวนทั้งหมด

        |--------------------------------------------------------------------------

        */

        $total = $db

            ->table('person')

            ->count();





        /*

        |--------------------------------------------------------------------------

        | ชาย

        |--------------------------------------------------------------------------

        */

        $male = $db

            ->table('person')



            ->where(

                'SEX',

                '1'

            )



            ->count();





        /*

        |--------------------------------------------------------------------------

        | หญิง

        |--------------------------------------------------------------------------

        */

        $female = $db

            ->table('person')



            ->where(

                'SEX',

                '2'

            )



            ->count();





        /*

        |--------------------------------------------------------------------------

        | ชื่อหน่วยบริการหน้า PERSON

        |--------------------------------------------------------------------------

        */



        $hospitalName =

            'รพ.สต.บ้านชะรัด';





        /*

        |--------------------------------------------------------------------------

        | ส่งไปหน้า PERSON

        |--------------------------------------------------------------------------

        */



        return view(

            'hdc_43files.person',



            compact(



                'persons',



                'total',



                'male',



                'female',



                'hospitalName'



            )

        );

    }



/*

|--------------------------------------------------------------------------

| แฟ้ม ADDRESS : ข้อมูลที่อยู่

|--------------------------------------------------------------------------

*/

public function address(Request $request)

{

    // ตรวจสอบสิทธิ์เข้าถึงข้อมูล ADDRESS

    $isAdmin = session('login_type') === 'admin'

        || session('user_role') === 'admin';



    $canViewPersonalData = $isAdmin

        || in_array(session('user_agency'), [

            'หน่วยงานภาครัฐอื่น ๆ',

            'ดูแลระบบ',

        ], true);



    abort_unless(

        $canViewPersonalData,

        403,

        'ไม่มีสิทธิ์เข้าถึงข้อมูล ADDRESS'

    );



    $db = DB::connection('mysql_hdc');

    // หน่วยบริการเดียวกับหน้า PERSON
    $hospitalCode = '09798';
    $hospitalName = 'รพ.สต.บ้านชะรัด';

    $hospital = $db->table('health_service_units')
        ->where('code_5', $hospitalCode)
        ->first();

    $hospitalCodes = $hospital
        ? array_values(array_filter(array_unique([
            $hospital->code_5 ?? null,
            $hospital->code_9 ?? null,
            $hospital->code_9_new ?? null,
        ])))
        : [$hospitalCode];




    /*

    |--------------------------------------------------------------------------

    | Query หลักของแฟ้ม ADDRESS

    |--------------------------------------------------------------------------

    | JOIN ตาราง address_type เพื่อดึงรายละเอียดประเภทที่อยู่

    | จากฐานข้อมูล hdc_43files โดยตรง

    */



 $baseQuery = $db->table('address as a')



    // ประเภทที่อยู่

    ->leftJoin(

        'address_type as at',

        'a.ADDRESSTYPE',

        '=',

        'at.code'

    )



    // ลักษณะที่อยู่

    ->leftJoin(

        'house_type as ht',

        'a.HOUSETYPE',

        '=',

        'ht.code'

    )



    // จังหวัด / อำเภอ / ตำบล

->leftJoin('thai_address_codes as tac', function ($join) {



    // จังหวัด

    $join->on(

        DB::raw("LPAD(a.CHANGWAT, 2, '0')"),

        '=',

        'tac.province_code'

    );



    // อำเภอ

    $join->on(

        DB::raw("LPAD(a.AMPUR, 2, '0')"),

        '=',

        'tac.district_code'

    );



    // ตำบล

    $join->on(

        DB::raw("LPAD(a.TAMBON, 2, '0')"),

        '=',

        'tac.subdistrict_code'

    );

})

    ->where(function ($query) use ($hospitalCodes) {

        $query->whereIn('a.HOSPCODE', $hospitalCodes)

            ->orWhereIn('a.HOSPCODE9', $hospitalCodes);

    });

    // จำนวนรายการทั้งหมด

    $total = (clone $baseQuery)->count();



    // จำนวนที่อยู่ตามทะเบียนบ้าน

    $registeredCount = (clone $baseQuery)

        ->where('a.ADDRESSTYPE', '1')

        ->count();



    // จำนวนที่อยู่ที่ติดต่อได้

    $contactCount = (clone $baseQuery)

        ->where('a.ADDRESSTYPE', '2')

        ->count();



    /*

    |--------------------------------------------------------------------------

    | เลือกข้อมูล ADDRESS พร้อมชื่อประเภทที่อยู่

    |--------------------------------------------------------------------------

    */



    $query = (clone $baseQuery)

    ->select(

        'a.*',

        'at.description as address_type_name',

        'ht.description as house_type_name',

        'tac.subdistrict_name as subdistrict_name',

        'tac.district_name as district_name',

        'tac.province_name as province_name'

    );

    /*

    |--------------------------------------------------------------------------

    | ค้นหา

    |--------------------------------------------------------------------------

    */



  if ($request->filled('search')) {



    $search = trim($request->search);



    $query->where(function ($q) use ($search) {



        $q->where('a.PID', 'like', "%{$search}%")

            ->orWhere('a.CID', 'like', "%{$search}%")

            ->orWhere('a.HOUSE_ID', 'like', "%{$search}%")

            ->orWhere('a.HOUSENO', 'like', "%{$search}%")

            ->orWhere('a.VILLAGE', 'like', "%{$search}%")

            ->orWhere('a.VILLANAME', 'like', "%{$search}%")

            ->orWhere('a.SOISUB', 'like', "%{$search}%")

            ->orWhere('a.SOIMAIN', 'like', "%{$search}%")

            ->orWhere('a.ROAD', 'like', "%{$search}%")



            // ประเภทที่อยู่

            ->orWhere('at.description', 'like', "%{$search}%")



            // ลักษณะที่อยู่

            ->orWhere('ht.description', 'like', "%{$search}%")



            // ตำบล / อำเภอ / จังหวัด

            ->orWhere('tac.subdistrict_name', 'like', "%{$search}%")

            ->orWhere('tac.district_name', 'like', "%{$search}%")

            ->orWhere('tac.province_name', 'like', "%{$search}%");

    });

}



    /*

    |--------------------------------------------------------------------------

    | กรองประเภทที่อยู่

    |--------------------------------------------------------------------------

    */



    if (

        $request->filled('address_type')

        && in_array(

            $request->input('address_type'),

            ['1', '2'],

            true

        )

    ) {

        $query->where(

            'a.ADDRESSTYPE',

            $request->input('address_type')

        );

    }



    /*

    |--------------------------------------------------------------------------

    | จำนวนรายการต่อหน้า

    |--------------------------------------------------------------------------

    */



    $perPage = (int) $request->input('per_page', 10);



    if (!in_array($perPage, [10, 20, 50], true)) {

        $perPage = 10;

    }



    /*

    |--------------------------------------------------------------------------

    | Pagination

    |--------------------------------------------------------------------------

    */



    $addresses = $query

    ->orderBy('a.PID')

    ->orderBy('a.ADDRESSTYPE')

    ->orderBy('a.HOSPCODE')

    ->paginate($perPage)

    ->withQueryString();





// ดึงประเภทที่อยู่สำหรับตัวกรอง

$addressTypes = $db->table('address_type')

    ->orderBy('code')

    ->get();





return view('hdc_43files.address', compact(

    'addresses',

    'addressTypes',

    'hospitalCode',

    'hospitalName',

    'total',

    'registeredCount',

    'contactCount'

));

}

/*

|--------------------------------------------------------------------------

| แฟ้ม DEATH : ข้อมูลการเสียชีวิต

|--------------------------------------------------------------------------

*/

public function death(Request $request)

{

    // ตรวจสอบสิทธิ์

    $isAdmin = session('login_type') === 'admin'

        || session('user_role') === 'admin';



    $canViewPersonalData = $isAdmin

        || in_array(session('user_agency'), [

            'หน่วยงานภาครัฐอื่น ๆ',

            'ดูแลระบบ',

        ], true);



    abort_unless(

        $canViewPersonalData,

        403,

        'ไม่มีสิทธิ์เข้าถึงข้อมูล DEATH'

    );



    $db = DB::connection('mysql_hdc');

    // หน่วยบริการเดียวกับหน้า PERSON
    $hospitalCode = '09798';
    $hospitalName = 'รพ.สต.บ้านชะรัด';

    $hospital = $db->table('health_service_units')
        ->where('code_5', $hospitalCode)
        ->first();

    $hospitalCodes = $hospital
        ? array_values(array_filter(array_unique([
            $hospital->code_5 ?? null,
            $hospital->code_9 ?? null,
            $hospital->code_9_new ?? null,
        ])))
        : [$hospitalCode];




    /*

    |--------------------------------------------------------------------------

    | Query หลัก DEATH

    |--------------------------------------------------------------------------

    |

    | PREGDEATH -> pregnancy_delivery_status

    | PDEATH    -> death_place

    |

    | CDEATH_A

    | CDEATH_B

    | CDEATH_C

    | CDEATH_D

    | ODISEASE

    | CDEATH

    |          -> icd10_tm

    |

    */



    $baseQuery = $db->table('death as d')



        /*

        |--------------------------------------------------------------------------

        | การตั้งครรภ์และการคลอด

        |--------------------------------------------------------------------------

        */



        ->leftJoin('pregnancy_delivery_status as pds', function ($join) {

            $join->on(

                DB::raw('d.PREGDEATH COLLATE utf8mb4_unicode_ci'),

                '=',

                DB::raw('pds.code COLLATE utf8mb4_unicode_ci')

            );

        })



        /*

        |--------------------------------------------------------------------------

        | สถานที่ตาย

        |--------------------------------------------------------------------------

        */



        ->leftJoin('death_place as dp', function ($join) {

            $join->on(

                DB::raw('d.PDEATH COLLATE utf8mb4_unicode_ci'),

                '=',

                DB::raw('dp.code COLLATE utf8mb4_unicode_ci')

            );

        })



        /*

        |--------------------------------------------------------------------------

        | ICD-10-TM : CDEATH_A

        |--------------------------------------------------------------------------

        */



        ->leftJoin('icd10_tm as icd_a', function ($join) {

            $join->on(

                DB::raw("REPLACE(d.CDEATH_A, '.', '') COLLATE utf8mb4_unicode_ci"),

                '=',

                DB::raw("icd_a.code COLLATE utf8mb4_unicode_ci")

            );

        })



        /*

        |--------------------------------------------------------------------------

        | ICD-10-TM : CDEATH_B

        |--------------------------------------------------------------------------

        */



        ->leftJoin('icd10_tm as icd_b', function ($join) {

            $join->on(

                DB::raw("REPLACE(d.CDEATH_B, '.', '') COLLATE utf8mb4_unicode_ci"),

                '=',

                DB::raw("icd_b.code COLLATE utf8mb4_unicode_ci")

            );

        })



        /*

        |--------------------------------------------------------------------------

        | ICD-10-TM : CDEATH_C

        |--------------------------------------------------------------------------

        */



        ->leftJoin('icd10_tm as icd_c', function ($join) {

            $join->on(

                DB::raw("REPLACE(d.CDEATH_C, '.', '') COLLATE utf8mb4_unicode_ci"),

                '=',

                DB::raw("icd_c.code COLLATE utf8mb4_unicode_ci")

            );

        })



        /*

        |--------------------------------------------------------------------------

        | ICD-10-TM : CDEATH_D

        |--------------------------------------------------------------------------

        */



        ->leftJoin('icd10_tm as icd_d', function ($join) {

            $join->on(

                DB::raw("REPLACE(d.CDEATH_D, '.', '') COLLATE utf8mb4_unicode_ci"),

                '=',

                DB::raw("icd_d.code COLLATE utf8mb4_unicode_ci")

            );

        })



        /*

        |--------------------------------------------------------------------------

        | ICD-10-TM : ODISEASE

        |--------------------------------------------------------------------------

        */



        ->leftJoin('icd10_tm as icd_o', function ($join) {

            $join->on(

                DB::raw("REPLACE(d.ODISEASE, '.', '') COLLATE utf8mb4_unicode_ci"),

                '=',

                DB::raw("icd_o.code COLLATE utf8mb4_unicode_ci")

            );

        })



        /*

        |--------------------------------------------------------------------------

        | ICD-10-TM : CDEATH

        |--------------------------------------------------------------------------

        */



        ->leftJoin('icd10_tm as icd_main', function ($join) {

            $join->on(

                DB::raw("REPLACE(d.CDEATH, '.', '') COLLATE utf8mb4_unicode_ci"),

                '=',

                DB::raw("icd_main.code COLLATE utf8mb4_unicode_ci")

            );

        })



        /*

        |--------------------------------------------------------------------------

        | กรองตามหน่วยบริการ

        |--------------------------------------------------------------------------

        */



        ->where(function ($query) use ($hospitalCodes) {

            $query->whereIn('d.HOSPCODE', $hospitalCodes)

                ->orWhereIn('d.HOSPCODE9', $hospitalCodes);

        });



    /*

    |--------------------------------------------------------------------------

    | จำนวนข้อมูลสรุป

    |--------------------------------------------------------------------------

    */



    $total = (clone $baseQuery)->count();



    $pregnancyDeathCount = (clone $baseQuery)

        ->whereNotNull('d.PREGDEATH')

        ->where('d.PREGDEATH', '<>', '')

        ->count();



    $inHospitalCount = (clone $baseQuery)

        ->where('d.PDEATH', '1')

        ->count();



    $outHospitalCount = (clone $baseQuery)

        ->where('d.PDEATH', '2')

        ->count();



    /*

    |--------------------------------------------------------------------------

    | Select

    |--------------------------------------------------------------------------

    */



    $query = (clone $baseQuery)

        ->select(



            // ข้อมูล DEATH ทั้งหมด

            'd.*',



            // การตั้งครรภ์และการคลอด

            'pds.description as pregnancy_delivery_name',



            // สถานที่ตาย

            'dp.description as death_place_name',



            /*

            |--------------------------------------------------------------------------

            | ICD-10-TM

            |--------------------------------------------------------------------------

            */



            // CDEATH_A

            'icd_a.diagtname as cdeath_a_name_th',

            'icd_a.diagename as cdeath_a_name_en',



            // CDEATH_B

            'icd_b.diagtname as cdeath_b_name_th',

            'icd_b.diagename as cdeath_b_name_en',



            // CDEATH_C

            'icd_c.diagtname as cdeath_c_name_th',

            'icd_c.diagename as cdeath_c_name_en',



            // CDEATH_D

            'icd_d.diagtname as cdeath_d_name_th',

            'icd_d.diagename as cdeath_d_name_en',



            // ODISEASE

            'icd_o.diagtname as odisease_name_th',

            'icd_o.diagename as odisease_name_en',



            // CDEATH

            'icd_main.diagtname as cdeath_name_th',

            'icd_main.diagename as cdeath_name_en'

        );



    /*

    |--------------------------------------------------------------------------

    | ค้นหา

    |--------------------------------------------------------------------------

    */



    if ($request->filled('search')) {



        $search = trim($request->search);



        $query->where(function ($q) use ($search) {



            $q->where('d.PID', 'like', "%{$search}%")

                ->orWhere('d.CID', 'like', "%{$search}%")

                ->orWhere('d.HOSPCODE', 'like', "%{$search}%")

                ->orWhere('d.HOSPDEATH', 'like', "%{$search}%")

                ->orWhere('d.AN', 'like', "%{$search}%")

                ->orWhere('d.SEQ', 'like', "%{$search}%")

                ->orWhere('d.DDEATH', 'like', "%{$search}%")



                // รหัสโรค

                ->orWhere('d.CDEATH_A', 'like', "%{$search}%")

                ->orWhere('d.CDEATH_B', 'like', "%{$search}%")

                ->orWhere('d.CDEATH_C', 'like', "%{$search}%")

                ->orWhere('d.CDEATH_D', 'like', "%{$search}%")

                ->orWhere('d.ODISEASE', 'like', "%{$search}%")

                ->orWhere('d.CDEATH', 'like', "%{$search}%")



                ->orWhere('d.PROVIDER', 'like', "%{$search}%")

                ->orWhere('d.HOSPCODE9', 'like', "%{$search}%")

                ->orWhere('d.HOSP9_DEATH', 'like', "%{$search}%")



                // Lookup เดิม

                ->orWhere('pds.description', 'like', "%{$search}%")

                ->orWhere('dp.description', 'like', "%{$search}%")



                // ค้นหาชื่อโรค CDEATH_A

                ->orWhere('icd_a.diagtname', 'like', "%{$search}%")

                ->orWhere('icd_a.diagename', 'like', "%{$search}%")



                // CDEATH_B

                ->orWhere('icd_b.diagtname', 'like', "%{$search}%")

                ->orWhere('icd_b.diagename', 'like', "%{$search}%")



                // CDEATH_C

                ->orWhere('icd_c.diagtname', 'like', "%{$search}%")

                ->orWhere('icd_c.diagename', 'like', "%{$search}%")



                // CDEATH_D

                ->orWhere('icd_d.diagtname', 'like', "%{$search}%")

                ->orWhere('icd_d.diagename', 'like', "%{$search}%")



                // ODISEASE

                ->orWhere('icd_o.diagtname', 'like', "%{$search}%")

                ->orWhere('icd_o.diagename', 'like', "%{$search}%")



                // CDEATH

                ->orWhere('icd_main.diagtname', 'like', "%{$search}%")

                ->orWhere('icd_main.diagename', 'like', "%{$search}%");

        });

    }



    /*

    |--------------------------------------------------------------------------

    | กรองสถานที่ตาย

    |--------------------------------------------------------------------------

    */



    if ($request->filled('death_place')) {



        $query->where(

            'd.PDEATH',

            $request->input('death_place')

        );

    }



    /*

    |--------------------------------------------------------------------------

    | กรองการตั้งครรภ์และการคลอด

    |--------------------------------------------------------------------------

    */



    if ($request->filled('pregdeath')) {



        $query->where(

            'd.PREGDEATH',

            $request->input('pregdeath')

        );

    }



    /*

    |--------------------------------------------------------------------------

    | จำนวนต่อหน้า

    |--------------------------------------------------------------------------

    */



    $perPage = (int) $request->input(

        'per_page',

        10

    );



    if (!in_array(

        $perPage,

        [10, 20, 50],

        true

    )) {

        $perPage = 10;

    }



    /*

    |--------------------------------------------------------------------------

    | Pagination

    |--------------------------------------------------------------------------

    */



    $deaths = $query

        ->orderByDesc('d.DDEATH')

        ->orderBy('d.PID')

        ->paginate($perPage)

        ->withQueryString();



    /*

    |--------------------------------------------------------------------------

    | Lookup สำหรับ Filter

    |--------------------------------------------------------------------------

    */



    $pregnancyDeliveryStatuses = $db

        ->table('pregnancy_delivery_status')

        ->orderBy('code')

        ->get();



    $deathPlaces = $db

        ->table('death_place')

        ->orderBy('code')

        ->get();



    /*

    |--------------------------------------------------------------------------

    | ส่งไปหน้า DEATH

    |--------------------------------------------------------------------------

    */



    return view(

        'hdc_43files.death',

        compact(

            'deaths',

            'pregnancyDeliveryStatuses',

            'deathPlaces',

            'hospitalCode',

            'hospitalName',

            'total',

            'pregnancyDeathCount',

            'inHospitalCount',

            'outHospitalCount'

        )

    );

}


/*
|--------------------------------------------------------------------------
| แฟ้ม CHRONIC : ข้อมูลผู้ป่วยโรคเรื้อรัง
|--------------------------------------------------------------------------
*/
public function chronic(Request $request)
{
    $isAdmin = session('login_type') === 'admin'
        || session('user_role') === 'admin';

    $canViewPersonalData = $isAdmin
        || in_array(session('user_agency'), [
            'หน่วยงานภาครัฐอื่น ๆ',
            'ดูแลระบบ',
        ], true);

    abort_unless(
        $canViewPersonalData,
        403,
        'ไม่มีสิทธิ์เข้าถึงข้อมูล CHRONIC'
    );

    $db = DB::connection('mysql_hdc');

    /*
    |--------------------------------------------------------------------------
    | หน่วยบริการ
    |--------------------------------------------------------------------------
    */
    $hospitalCode = '09798';
    $hospitalName = 'รพ.สต.บ้านชะรัด';

    $hospital = $db->table('health_service_units')
        ->where('code_5', $hospitalCode)
        ->first();

    $hospitalCodes = $hospital
        ? array_values(array_filter(array_unique([
            $hospital->code_5 ?? null,
            $hospital->code_9 ?? null,
            $hospital->code_9_new ?? null,
        ])))
        : [$hospitalCode];


    /*
    |--------------------------------------------------------------------------
    | ดึงสถานะจำหน่ายจากฐานข้อมูล
    |--------------------------------------------------------------------------
    */
    $dischargeStatuses = $db->table('discharge_status')
        ->orderBy('code', 'asc')
        ->get();


    /*
    |--------------------------------------------------------------------------
    | Query หลัก CHRONIC
    |--------------------------------------------------------------------------
    */
    $baseQuery = $db->table('chronic as c')
        ->where(function ($query) use ($hospitalCodes) {

            $query->whereIn('c.HOSPCODE', $hospitalCodes)
                ->orWhereIn('c.HOSPCODE9', $hospitalCodes);

        });


    /*
    |--------------------------------------------------------------------------
    | สรุปจำนวนข้อมูล
    |--------------------------------------------------------------------------
    */
    $total = (clone $baseQuery)->count();

    $activeCount = (clone $baseQuery)
        ->where('c.TYPEDISCH', '03')
        ->count();

    $diseaseCount = (clone $baseQuery)
        ->whereNotNull('c.CHRONIC')
        ->where('c.CHRONIC', '<>', '')
        ->distinct()
        ->count('c.CHRONIC');


    /*
    |--------------------------------------------------------------------------
    | เชื่อม ICD-10-TM + สถานะจำหน่าย
    |--------------------------------------------------------------------------
    */
    $query = (clone $baseQuery)

        ->leftJoin('icd10_tm as icd', function ($join) {

            $join->on(
                DB::raw(
                    "REPLACE(c.CHRONIC, '.', '') COLLATE utf8mb4_unicode_ci"
                ),
                '=',
                DB::raw(
                    "REPLACE(icd.code, '.', '') COLLATE utf8mb4_unicode_ci"
                )
            );

        })

        ->leftJoin('discharge_status as ds', function ($join) {

            $join->on('c.TYPEDISCH', '=', 'ds.code');

        })

        ->select(
            'c.*',

            // ICD-10-TM
            'icd.code as icd10_code',
            'icd.diagtname as chronic_name_th',
            'icd.diagename as chronic_name_en',

            // สถานะจำหน่าย
            'ds.description as discharge_status_name'
        );


    /*
    |--------------------------------------------------------------------------
    | ค้นหา
    |--------------------------------------------------------------------------
    */
    if ($request->filled('search')) {

        $search = trim($request->search);

        $query->where(function ($q) use ($search) {

            $q->where('c.PID', 'like', "%{$search}%")
                ->orWhere('c.CID', 'like', "%{$search}%")
                ->orWhere('c.HOSPCODE', 'like', "%{$search}%")
                ->orWhere('c.HOSPCODE9', 'like', "%{$search}%")
                ->orWhere('c.CHRONIC', 'like', "%{$search}%")
                ->orWhere('c.HOSP_DX', 'like', "%{$search}%")
                ->orWhere('c.HOSP_RX', 'like', "%{$search}%")
                ->orWhere('c.HOSP9_DX', 'like', "%{$search}%")
                ->orWhere('c.HOSP9_RX', 'like', "%{$search}%")

                // ค้นหาชื่อโรค
                ->orWhere('icd.diagtname', 'like', "%{$search}%")
                ->orWhere('icd.diagename', 'like', "%{$search}%")

                // ค้นหาชื่อสถานะจำหน่าย
                ->orWhere('ds.description', 'like', "%{$search}%");

        });
    }


    /*
    |--------------------------------------------------------------------------
    | กรองสถานะจำหน่าย
    |--------------------------------------------------------------------------
    */
    if ($request->filled('typedisch')) {

        $query->where(
            'c.TYPEDISCH',
            $request->input('typedisch')
        );

    }


    /*
    |--------------------------------------------------------------------------
    | จำนวนรายการต่อหน้า
    |--------------------------------------------------------------------------
    */
    $perPage = (int) $request->input('per_page', 10);

    if (!in_array($perPage, [10, 20, 50], true)) {
        $perPage = 10;
    }


    /*
    |--------------------------------------------------------------------------
    | ดึงข้อมูล
    |--------------------------------------------------------------------------
    */
    $chronics = $query
        ->orderByDesc('c.DATE_DIAG')
        ->orderBy('c.PID')
        ->paginate($perPage)
        ->withQueryString();


    /*
    |--------------------------------------------------------------------------
    | ส่งข้อมูลไปหน้า chronic.blade.php
    |--------------------------------------------------------------------------
    */
    return view('hdc_43files.chronic', compact(
        'chronics',
        'hospitalCode',
        'hospitalName',
        'total',
        'activeCount',
        'diseaseCount',
        'dischargeStatuses'
    ));
}
/*
|--------------------------------------------------------------------------
| แฟ้ม CARD : ข้อมูลสิทธิการรักษา
|--------------------------------------------------------------------------
*/
public function card(Request $request)
{
    $db = DB::connection('mysql_hdc');

    $hospitalCode = $request->query('hospital_code')
        ?: session('hdc_hospital_code')
        ?: '09798';

    $hospitalName = 'รพ.สต.บ้านชะรัด';

    $cards = $db->table('card')
        ->where('HOSPCODE', $hospitalCode)
        ->paginate(10)
        ->withQueryString();

    return view('hdc_43files.card', compact(
        'cards',
        'hospitalCode',
        'hospitalName'
    ));
}
}