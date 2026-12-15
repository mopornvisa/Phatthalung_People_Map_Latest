<?php
namespace App\Exports;

use App\Http\Controllers\EducationDashboardController;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class EducationExport implements FromView, ShouldAutoSize
{
    protected $request;
    public function __construct($request) { $this->request = $request; }
    public function view(): View
    {
        $request = $this->request;
        $rows = EducationDashboardController::detailQuery(EducationDashboardController::filteredQuery($request))->get();
        return view('exports.education_excel', [
            'rows'=>$rows, 'survey_year'=>$request->survey_year ?? '',
            'district'=>$request->district ?? '', 'subdistrict'=>$request->subdistrict ?? '',
            'age_min'=>$request->age_min ?? '', 'age_max'=>$request->age_max ?? '',
        ]);
    }
}
