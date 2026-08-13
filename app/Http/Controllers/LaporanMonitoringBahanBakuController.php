<?php

namespace App\Http\Controllers;

use App\Exports\MonitoringBahanBaku\MonitoringBahanBakuTemplateExport;
use App\Exports\MonitoringBahanBaku\MonitoringBahanBakuFailureExport;
use App\Imports\MonitoringBahanBaku\MonitoringBahanBakuImport;
use App\Models\LaporanMonitoringBahanBaku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class LaporanMonitoringBahanBakuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $orderBy = $request->get('orderBy', 'created_at');
        $orderDirection = $request->get('orderDirection', 'desc');

        $data = LaporanMonitoringBahanBaku::with(['pegawai']);

        $data = $data->orderBy($orderBy, $orderDirection)->paginate($request->get('per_page', 10));

        if ($request->ajax()) {
            return ['data' => $data];
        }

        return view('pages.laporan-monitoring-bahan-baku.index', ['data' => $data]);
    }

    public function exportExcel()
    {
        return Excel::download(new MonitoringBahanBakuTemplateExport(), 'monitoring-bahan-baku' . date('d-m-Y') . '.xlsx');
    }

    public function importExcel(Request $request)
    {
        $file = $request->file('file');

        $import = new MonitoringBahanBakuImport();
        $import->import($file);

        $destinationPath = "storage/monitoring-bahan-baku";
        $path = Storage::putFile(
            $destinationPath,
            $request->file('file'),
        );

        $stockOpname = LaporanMonitoringBahanBaku::create([
            'nip' => Auth::user()->nip,
            'file' => $path,
        ]);

        $values = [];
        $errors = [];
        foreach ($import->failures() as $failure) {
            array_push($values, $failure->values());
            array_push($errors, $failure->errors());
        }

        Session::put('errors', collect($errors));
        Session::put('values', collect($values));

        if(!empty($import->failures())) {
            return response()->json($import->failures());
        }
    }

    public function downloadExcelDetail($id)
    {
        $laporanMonitoringBahanBaku = LaporanMonitoringBahanBaku::find($id);

        return Storage::download($laporanMonitoringBahanBaku->file);
    }

    public function exportExcelFailure() {
        $errors = Session::get('errors');
        $values = Session::get('values');

        return Excel::download(new MonitoringBahanBakuFailureExport($errors, $values), 'monitoring-bahan-baku-failure.xlsx');

        Session::destroy('errors');
        Session::destroy('values');
    }
}
