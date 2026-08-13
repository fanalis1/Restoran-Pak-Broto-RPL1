<?php

namespace App\Http\Controllers;

use App\Models\LaporanTransaksi;
use Illuminate\Http\Request;
use PDF;

class LaporanTransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $orderBy = $request->get('orderBy', 'created_at');
        $orderDirection = $request->get('orderDirection', 'desc');
        $status = $request->get('status', 'harian');
        
        if ($status == 'harian' || $status == 'mingguan') {
            $startDate = $request->startDate == null ? date('Y-m-d') : date('Y-m-d', strtotime($request->startDate));
        } else {
            $startDate = date("Y-m-01", strtotime($request->startDate));
        }
        
        if ($status == 'harian') {
            $endDate = $startDate . " 23:59:59";
        } elseif ($status == 'mingguan') {
            $endDate = date('Y-m-d', strtotime($request->endDate));
        } elseif ($status == 'bulanan') {
            $endDate = date("Y-m-t", strtotime($request->startDate));
        }

        $data = LaporanTransaksi::with(['pegawai'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'paid');

        $data = $data->orderBy($orderBy, $orderDirection)->paginate($request->get('per_page', 10));

        if ($request->ajax()) {
            return ['data' => $data];
        }

        return view('pages.laporan-transaksi.index', ['data' => $data]);
    }

    public function downloadHarian(Request $request)
    {
        $startDate = date('Y-m-d', strtotime($request->startDate));
        $endDate = $startDate . " 23:59:59";

        $laporanTransaksi = LaporanTransaksi::with(['pegawai'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'paid')
            ->get();

        $pdf = PDF::loadView('pdf.laporan-transaksi.download-harian', [
            'startDate' => $startDate,
            'laporanTransaksi' => $laporanTransaksi
        ]);
        $pdf->setPaper('A4');

        return $pdf->download('laporan-transaksi-harian-' . $startDate . '.pdf');
    }

    public function downloadMingguan(Request $request)
    {
        $startDate = date('Y-m-d', strtotime($request->startDate));
        $endDate = date('Y-m-d', strtotime($request->endDate));

        $endDateTime = $endDate . " 23:59:59";

        $laporanTransaksi = LaporanTransaksi::with(['pegawai'])
            ->whereBetween('created_at', [$startDate, $endDateTime])
            ->where('status', 'paid')
            ->get();

        $pdf = PDF::loadView('pdf.laporan-transaksi.download-mingguan', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'laporanTransaksi' => $laporanTransaksi
        ]);
        $pdf->setPaper('A4');

        return $pdf->download('laporan-transaksi-mingguan-' . $startDate . '-' . $endDate . '.pdf');
    }

    public function downloadBulanan(Request $request)
    {
        $month = date("M Y", strtotime($request->startDate));
        $startDate = date('Y-m-01', strtotime($request->startDate));
        $endDate = date('Y-m-t', strtotime($request->startDate)) . " 23:59:59";

        $laporanTransaksi = LaporanTransaksi::with(['pegawai'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'paid')
            ->get();

        $pdf = PDF::loadView('pdf.laporan-transaksi.download-bulanan', [
            'month' => $month,
            'laporanTransaksi' => $laporanTransaksi
        ]);
        $pdf->setPaper('A4');

        return $pdf->download('laporan-transaksi-mingguan-' . $month . '.pdf');
    }
}
