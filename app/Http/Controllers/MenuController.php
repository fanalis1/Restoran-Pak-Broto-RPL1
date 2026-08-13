<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Http\Request;
use Validator;

class MenuController extends Controller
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

        $data = Menu::where('nama', 'LIKE', '%' . $search . '%');

        $data = $data->orderBy($sortBy, $sortDesc ? 'desc' : 'asc')->paginate($request->get('per_page', 10));

        if ($request->ajax()) {
            return ['data' => $data];
        }

        return view('pages.menu.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.menu.create');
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
            'harga' => 'required',
            'resep' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        $menu = Menu::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
        ]);

        $dataResep = [];
        foreach ($request->resep as $resep) {
            $dataResep[$resep['id']] = [
                'takaran' => $resep['takaran'],
                'satuan_takaran' => $resep['satuan_takaran'],
            ];
        }

        $menu->bahanBaku()->attach($dataResep);

        return redirect('/menu');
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
        $menu = Menu::with(['bahanBaku'])->find($id);

        $resep = [];
        foreach ($menu->bahanBaku as $bahanBaku) {
            $resep[] = [
                'id' => $bahanBaku->id,
                'nama' => [
                    'id' => $bahanBaku->id,
                    'nama' => $bahanBaku->nama,
                    'satuan_takaran' => $bahanBaku->satuan_takaran,
                ],
                'takaran' => $bahanBaku->pivot->takaran,
                'satuan_takaran' => $bahanBaku->pivot->satuan_takaran,
            ];
        }

        $data = [
            'id' => $menu->id,
            'nama' => $menu->nama,
            'harga' => $menu->harga,
            'resep' => $resep
        ];

        return view('pages.menu.edit', [
            'menu' => $data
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
            'harga' => 'sometimes',
            'resep' => 'sometimes',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        $menu = Menu::find($id);

        $menu->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
        ]);

        $listResep = [];
        foreach ($request->resep as $resep) {
            $listResep[$resep['id']] = [
                'takaran' => $resep['takaran'],
                'satuan_takaran' => $resep['satuan_takaran'],
            ];
        }

        $menu->bahanBaku()->sync($listResep);

        return redirect('/menu');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $menu = Menu::find($id);
        $menu->bahanBaku()->detach();
        $menu->delete();

        return response()->json($menu);
    }

    public function getDataMenu(Request $request)
    {
        $menu = Menu::where('nama', 'LIKE', '%' . $request->search . '%')->get(['id', 'nama', 'harga'])->take(10);

        return response()->json($menu);
    }
}
