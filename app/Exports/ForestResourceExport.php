<?php

namespace App\Exports;

use App\Models\ForestResource;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ForestResourceExport implements FromView
{
    public function view(): View
    {
        $rows = ForestResource::orderByDesc('forest_area')->get();

        return view('exports.forest_resources_excel', [
            'rows' => $rows,
            'exportDate' => now()->format('d/m/Y H:i'),
        ]);
    }
}