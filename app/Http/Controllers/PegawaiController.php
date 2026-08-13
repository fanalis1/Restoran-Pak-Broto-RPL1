<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Validator;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (Auth::user()->jabatan == 'pantry') {
            return redirect('/bahan-baku');
        } elseif (Auth::user()->jabatan == 'pelayan') {
            return redirect('/transaksi');
        } elseif (Auth::user()->jabatan == 'kasir') {
            return redirect('/transaksi');
        } elseif (Auth::user()->jabatan == 'koki') {
            return redirect('/menu');
        }
        
        $search = $request->search;
        $sortBy = $request->get('sortBy', 'created_at');
        $sortDesc = $request->get('sortDesc', true);

        $data = Pegawai::where('nama', 'LIKE', '%' . $search . '%');

        $data = $data->orderBy($sortBy, $sortDesc ? 'desc' : 'asc')->paginate($request->get('per_page', 10));

        if ($request->ajax()) {
            return ['data' => $data];
        }

        return view('pages.pegawai.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.pegawai.create');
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
            'nip' => 'required|min:8|max:8',
            'nama' => 'required',
            'no_telp' => 'required|max:14',
            'alamat' => 'required',
            'jabatan' => 'required',
            'email' => 'required|unique:pegawai',
            'password' => 'required|confirmed'
        ]);
        
        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        $pegawai = Pegawai::create([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/pegawai');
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
    public function edit($nip)
    {
        $pegawai = Pegawai::find($nip);

        return view('pages.pegawai.edit', [
            'pegawai' => $pegawai
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $nip)
    {
        $validator = Validator::make($request->all(), [
            'nip' => 'sometimes|min:8|max:8',
            'nama' => 'sometimes',
            'no_telp' => 'sometimes|max:14',
            'alamat' => 'sometimes',
            'jabatan' => 'sometimes',
            'email' => 'sometimes|unique:pegawai'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        $pegawai = Pegawai::find($nip);

        $pegawai->update([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
        ]);

        return redirect('/pegawai');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($nip)
    {
        $pegawai = Pegawai::find($nip);
        $pegawai->delete();

        return response()->json($pegawai, 200);
    }

    public function changePassword()
    {
        return view('pages.pegawai.change-password', [
            'user' => Auth::user()
        ]);
    }

    public function changePasswordPegawai($nip)
    {
        $user = Pegawai::find($nip);

        return view('pages.pegawai.change-password', [
            'user' => $user
        ]);
    }

    public function changePasswordSave($nip, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        $pegawai = Pegawai::find($nip);

        $pegawai->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect('/pegawai');
    }
}
