<?php

namespace App\Exports\MonitoringBahanBaku;

use App\Models\BahanBaku;
use Maatwebsite\Excel\Concerns\Exportable;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class MonitoringBahanBakuTemplateExport implements FromView
{
    use Exportable;

    public function view(): View
    {
        $bahanBaku = BahanBaku::all();

        return view('excel.monitoring-bahan-baku.export-template', [
            'bahanBaku' => $bahanBaku,
        ]);
    }
}
