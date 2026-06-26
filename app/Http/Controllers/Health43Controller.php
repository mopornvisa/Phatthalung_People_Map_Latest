<?php

namespace App\Http\Controllers;

use App\Models\Health43File;

class Health43Controller extends Controller
{
    public function index()
    {
        $files = Health43File::where('is_active', 1)
                    ->orderBy('id')
                    ->get();

        $accumulateCount = $files
            ->where('file_type', 'แฟ้มสะสม')
            ->count();

        $serviceCount = $files
            ->where('file_type', 'แฟ้มบริการ')
            ->count();

        $surveyCount = $files
            ->where('file_type', 'แฟ้มบริการกึ่งสำรวจ')
            ->count();

        return view('health43.index', compact(
            'files',
            'accumulateCount',
            'serviceCount',
            'surveyCount'
        ));
    }
}