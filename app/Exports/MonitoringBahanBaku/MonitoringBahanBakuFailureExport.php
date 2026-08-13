<?php

namespace App\Exports\MonitoringBahanBaku;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class MonitoringBahanBakuFailureExport implements FromView
{
    public function __construct($errors, $values) {
        $this->errors = $errors;
        $this->values = $values;
    }

    public function view(): View
    {
        // $failures = array(
        //     'errors' => $this->errors,
        //     'values' => $this->values
        // );

        // dd($this->errors[0]);

        return view('admin.monitoring-bahan-baku.export-excel-failure', [
            'errors' => $this->errors,
            'values' => $this->values
        ]);
    }
}