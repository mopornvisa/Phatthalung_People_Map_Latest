<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ForestResource;
use App\Models\SystemLog;
use App\Imports\ForestResourceImport;
use App\Exports\ForestResourceExport;
use Maatwebsite\Excel\Facades\Excel;

class ForestResourceController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->get('keyword', ''));

        $query = ForestResource::query();

        if ($keyword !== '') {
            $query->where('forest_name', 'like', '%' . $keyword . '%');
        }

        $rows = (clone $query)
            ->orderByDesc('forest_area')
            ->paginate(10)
            ->withQueryString();

        $allRows = (clone $query)
            ->orderByDesc('forest_area')
            ->get();

        $totalForestCount = (clone $query)->sum('forest_count');
        $totalForestArea  = (clone $query)->sum('forest_area');
        $totalForestTypes = (clone $query)->count();

        $avgForestArea = $totalForestTypes > 0
            ? $totalForestArea / $totalForestTypes
            : 0;

        $chartLabels = $allRows->pluck('forest_name')->values();
        $chartCounts = $allRows->pluck('forest_count')->values();
        $chartAreas  = $allRows->pluck('forest_area')->values();

        $topForests = $allRows->take(5);

        return view('forest_resources.index', compact(
            'rows',
            'keyword',
            'totalForestCount',
            'totalForestArea',
            'totalForestTypes',
            'avgForestArea',
            'chartLabels',
            'chartCounts',
            'chartAreas',
            'topForests'
        ));
    }

    public function manage(Request $request)
    {
        if (!$this->canManageData()) {
            return redirect()
                ->route('forest.resources.index')
                ->with('error', 'คุณไม่มีสิทธิ์จัดการข้อมูล');
        }

        $keyword = trim((string) $request->get('keyword', ''));

        $query = ForestResource::query();

        if ($keyword !== '') {
            $query->where('forest_name', 'like', '%' . $keyword . '%');
        }

        $rows = (clone $query)
            ->orderByDesc('forest_area')
            ->paginate(20)
            ->withQueryString();

        $totalForestCount = (clone $query)->sum('forest_count');
        $totalForestArea  = (clone $query)->sum('forest_area');

        return view('forest_resources.manage', compact(
            'rows',
            'keyword',
            'totalForestCount',
            'totalForestArea'
        ));
    }

    public function store(Request $request)
    {
        if (!$this->canManageData()) {
            return back()->with('error', 'คุณไม่มีสิทธิ์เพิ่มข้อมูล');
        }

        $request->validate([
            'forest_name'  => 'required|string|max:255',
            'forest_count' => 'required|numeric|min:0',
            'forest_area'  => 'required|numeric|min:0',
        ]);

        ForestResource::create([
            'forest_name'  => $request->forest_name,
            'forest_count' => $request->forest_count,
            'forest_area'  => $request->forest_area,
        ]);

        $this->logActivity(
            'เพิ่มข้อมูลป่าไม้',
            'เพิ่มข้อมูล: ' . $request->forest_name
        );

        return redirect()
            ->route('forest.resources.manage')
            ->with('success', 'บันทึกข้อมูลป่าไม้สำเร็จ');
    }

    public function import(Request $request)
    {
        if (!$this->canManageData()) {
            return back()->with('error', 'คุณไม่มีสิทธิ์นำเข้าข้อมูล');
        }

        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        Excel::import(
            new ForestResourceImport,
            $request->file('excel_file')
        );

        $this->logActivity(
            'Import ข้อมูลป่าไม้',
            'นำเข้าข้อมูลทรัพยากรป่าไม้จากไฟล์ Excel'
        );

        if (
            session()->has('import_errors') ||
            session()->has('duplicate_forests')
        ) {
            return redirect()
                ->route('forest.resources.manage');
        }

        return redirect()
            ->route('forest.resources.manage')
            ->with(
                'success',
                'นำเข้าข้อมูลสำเร็จ จำนวน '
                . session('import_success_count', 0)
                . ' รายการ'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ดาวน์โหลดไฟล์ Template สำหรับ Import
    |--------------------------------------------------------------------------
    */
    public function downloadTemplate()
    {
        if (!$this->canManageData()) {
            return back()->with('error', 'คุณไม่มีสิทธิ์ดาวน์โหลด Template');
        }

        $filePath = public_path('templates/forest_resource_template.xlsx');

        if (!file_exists($filePath)) {
            return back()->with(
                'error',
                'ไม่พบไฟล์ Template กรุณาตรวจสอบไฟล์ forest_resource_template.xlsx'
            );
        }

        $this->logActivity(
            'ดาวน์โหลด Template ข้อมูลป่าไม้',
            'ดาวน์โหลดไฟล์ forest_resource_template.xlsx'
        );

        return response()->download(
            $filePath,
            'แบบฟอร์มนำเข้าข้อมูลทรัพยากรป่าไม้.xlsx'
        );
    }

    public function update(Request $request, $id)
    {
        if (!$this->canManageData()) {
            return back()->with('error', 'คุณไม่มีสิทธิ์แก้ไขข้อมูล');
        }

        $request->validate([
            'forest_name'  => 'required|string|max:255',
            'forest_count' => 'required|numeric|min:0',
            'forest_area'  => 'required|numeric|min:0',
        ]);

        $row = ForestResource::findOrFail($id);

        $row->update([
            'forest_name'  => $request->forest_name,
            'forest_count' => $request->forest_count,
            'forest_area'  => $request->forest_area,
        ]);

        $this->logActivity(
            'แก้ไขข้อมูลป่าไม้',
            'แก้ไขข้อมูล: ' . $row->forest_name
        );

        return redirect()
            ->route('forest.resources.manage')
            ->with('success', 'แก้ไขข้อมูลสำเร็จ');
    }

    public function destroy($id)
    {
        if (!$this->canManageData()) {
            return back()->with('error', 'คุณไม่มีสิทธิ์ลบข้อมูล');
        }

        $row = ForestResource::findOrFail($id);

        $this->logActivity(
            'ลบข้อมูลป่าไม้',
            'ลบข้อมูล: ' . $row->forest_name
        );

        $row->delete();

        return redirect()
            ->route('forest.resources.manage')
            ->with('success', 'ลบข้อมูลสำเร็จ');
    }

    public function bulkDestroy(Request $request)
    {
        if (!$this->canManageData()) {
            return back()->with('error', 'คุณไม่มีสิทธิ์ลบข้อมูล');
        }

        $ids = collect(explode(',', $request->ids))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values();

        if ($ids->isEmpty()) {
            return back()->with(
                'error',
                'กรุณาเลือกรายการที่ต้องการลบ'
            );
        }

        ForestResource::whereIn('id', $ids)->delete();

        $this->logActivity(
            'ลบข้อมูลป่าไม้หลายรายการ',
            'ลบข้อมูลจำนวน ' . $ids->count() . ' รายการ'
        );

        return redirect()
            ->route('forest.resources.manage')
            ->with('success', 'ลบรายการที่เลือกสำเร็จ');
    }

    public function export(Request $request)
    {
        if (!$this->canManageData()) {
            return back()->with('error', 'คุณไม่มีสิทธิ์ส่งออกข้อมูล');
        }

        $this->logActivity(
            'Export ข้อมูลป่าไม้',
            'ส่งออกข้อมูลทรัพยากรป่าไม้เป็น Excel'
        );

        return Excel::download(
            new ForestResourceExport,
            'รายงานข้อมูลทรัพยากรป่าไม้.xlsx'
        );
    }

    private function canManageData()
    {
        $loginType = strtolower(trim((string) session('login_type', '')));
        $userRole  = strtolower(trim((string) session('user_role', '')));
        $agency    = trim((string) session('user_agency', ''));

        // ตัดช่องว่างทั้งหมด เพื่อรองรับทั้ง
        // "หน่วยงานภาครัฐอื่น ๆ" และ "หน่วยงานภาครัฐอื่นๆ"
        $agencyNormalized = preg_replace('/\s+/u', '', $agency);

        return $loginType === 'admin'
            || $userRole === 'admin'
            || in_array($agencyNormalized, [
                'องค์การบริหารส่วนจังหวัดพัทลุง',
                'สำนักงานสาธารณสุขจังหวัดพัทลุง',
                'มหาวิทยาลัยทักษิณ',
                'หน่วยงานภาครัฐอื่นๆ',
                'ดูแลระบบ',
            ], true);
    }

    private function logActivity($action, $detail = null)
    {
        SystemLog::create([
            'user_id'    => session('user_id'),
            'username'   => session('username') ?? session('login_user'),
            'role'       => session('user_role') ?? session('login_type'),
            'agency'     => session('user_agency'),
            'action'     => $action,
            'detail'     => $detail,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
