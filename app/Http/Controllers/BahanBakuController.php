<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Validator;

class BahanBakuController extends Controller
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

        $data = BahanBaku::where('nama', 'LIKE', '%' . $search . '%');

        $data = $data->orderBy($sortBy, $sortDesc ? 'desc' : 'asc')->paginate($request->get('per_page', 10));

        if ($request->ajax()) {
            return ['data' => $data];
        }

        return view('pages.bahan-baku.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.bahan-baku.create');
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
            'nama' => 'required',
            'takaran' => 'required|int',
            'satuan_takaran' => 'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        $bahan_baku = BahanBaku::create([
            'nama' => $request->nama,
            'takaran' => $request->takaran,
            'satuan_takaran' => $request->satuan_takaran,
        ]);

        return redirect('/bahan-baku');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $bahan_baku = BahanBaku::find($id);

        return view('pages.bahan-baku.edit', [
            'bahan_baku' => $bahan_baku
        ]);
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
        $validator = Validator::make($request->all(), [
            'nama' => 'sometimes',
            'takaran' => 'sometimes|int',
            'satuan_takaran' => 'sometimes',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        $bahan_baku = BahanBaku::find($id);

        $bahan_baku->update([
            'nama' => $request->nama,
            'takaran' => $request->takaran,
            'satuan_takaran' => $request->satuan_takaran,
        ]);

        return redirect('/bahan-baku');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $bahan_baku = BahanBaku::find($id);
        $bahan_baku->delete();

        return response()->json($bahan_baku, 200);
    }

    public function getDataBahanBaku(Request $request)
    {
        $bahan_baku = BahanBaku::where('nama', 'LIKE', '%' . $request->search . '%')->get(['id', 'nama', 'satuan_takaran'])->take(10);

        return response()->json($bahan_baku);
    }
}
