<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\LaporanTransaksi;
use App\Models\NotaPesanan;
use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;
use DB;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $sortBy = $request->get('sortBy', 'created_at');
        $sortDesc = $request->get('sortDesc', true);
        $status = $request->get('status', 'waiting');

        $data = LaporanTransaksi::where('nama_pelanggan', 'LIKE', '%' . $search . '%')
            ->where('status', $status);

        $data = $data->orderBy($sortBy, $sortDesc ? 'desc' : 'asc')->paginate($request->get('per_page', 10));

        if ($request->ajax()) {
            return ['data' => $data];
        }

        return view('pages.transaksi.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.transaksi.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pelanggan' => 'required',
            'no_meja' => 'required',
            'menu' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        DB::transaction(function () use ($request) {
            $transaksi_terakhir = LaporanTransaksi::orderBy('created_at', 'desc')->first();

            if (date("Ymd") == date("Y", strtotime($transaksi_terakhir->created_at))) {
                $number = substr($transaksi_terakhir->no_transaksi, -4);
                $add_number = (int) $number + 1;
                $no_transaksi = 'ST-' . date('YmdHis') . sprintf('%04d', $add_number);
            } else {
                $no_transaksi = 'ST-' . date('YmdHis') . '0001';
            }

            $total_harga = 0;
            foreach ($request->menu as $menu) {
                $total_harga += $menu['harga_pesanan'];
            }

            $history = [
                [
                    'nip' => Auth::user()->nip,
                    'status' => 'create',
                ]
            ];

            $transaksi = LaporanTransaksi::create([
                'no_transaksi' => $no_transaksi,
                'nip' => Auth::user()->nip,
                'nama_pelanggan' => $request->nama_pelanggan,
                'no_meja' => $request->no_meja,
                'harga_bayar' => 0,
                'harga_kembalian' => 0,
                'total_harga' => $total_harga,
                'status' => 'waiting',
                'history' => json_encode($history),
            ]);

            foreach ($request->menu as $menu) {
                $nota_pesanan = NotaPesanan::create([
                    'no_transaksi' => $no_transaksi,
                    'id_menu' => $menu['id'],
                    'jumlah_pesanan' => $menu['jumlah_pesanan'],
                    'harga_satuan' => $menu['harga_satuan'],
                    'harga_pesanan' => $menu['harga_pesanan'],
                ]);

                $resepData = Resep::where('id_menu', $menu['id'])->get();

                foreach ($resepData as $resep) {
                    $bahanBaku = BahanBaku::find($resep->id_bahan_baku);

                    $bahanBaku->update([
                        'takaran' => $bahanBaku->takaran - ($resep->takaran * $menu['jumlah_pesanan'])
                    ]);
                }
            }
        });

        return redirect('/transaksi');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($no_transaksi)
    {
        $transaksi = LaporanTransaksi::with(['menu'])->find($no_transaksi);

        return view('pages.transaksi.detail', [
            'data' => $transaksi
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function changeStatus($no_transaksi, $status)
    {
        if ($status == 'batal') {
            $status_transaksi = 'void';
        } elseif ($status == 'sedang-berjalan') {
            $status_transaksi = 'in progress';
        } elseif ($status == 'kembalikan') {
            $status_transaksi = 'waiting';
        }

        $transaksi = LaporanTransaksi::find($no_transaksi);

        $transaksi->update([
            'status' => $status_transaksi
        ]);

        return response()->json($transaksi);
    }

    public function bayarTransaksi($no_transaksi)
    {
        $transaksi = LaporanTransaksi::with(['menu'])->find($no_transaksi);

        return view('pages.transaksi.pay', [
            'data' => $transaksi
        ]);
    }

    public function prosesBayarTransaksi(Request $request, $no_transaksi)
    {
        $validator = Validator::make($request->all(), [
            'harga_bayar' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        $transaksi = LaporanTransaksi::find($no_transaksi);

        $harga_kembalian = $request->total_harga - $request->harga_bayar;

        $transaksi->update([
            'harga_bayar' => $request->harga_bayar,
            'harga_kembalian' => $harga_kembalian,
            'status' => 'paid',
        ]);

        return redirect('/transaksi');
    }

    public function print($no_transaksi)
    {
        $transaksi = LaporanTransaksi::with(['menu'])->find($no_transaksi);

        return view('pages.transaksi.print', [
            'transaksi' => $transaksi
        ]);
    }
}
