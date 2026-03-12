<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PesertaPelatihanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesertaPelatihan = \App\Models\PesertaPelatihan::orderBy('id', 'DESC')->get();
        return view('peserta_pelatihan.index', compact('pesertaPelatihan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peserta_pelatihan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jurusan' => 'required',
            'nama_lengkap' => 'required',
            'nik' => 'required|numeric',
            'kartu_keluarga' => 'required|numeric',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'pendidikan_terakhir' => 'required',
            'nama_sekolah' => 'required',
            'kejuruan' => 'required',
            'no_hp' => 'required|numeric',
            'email' => 'required|email',
            'aktivitas_saat_ini' => 'required',
        ]);

        
        \App\Models\PesertaPelatihan::create($request->all());

        return redirect()->route('pesertapelatihan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peserta = \App\Models\PesertaPelatihan::find($id);
        return view('peserta_pelatihan.edit', compact('peserta'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi inputan
        $data = $request->validate([
            'jurusan' => 'required',
            'nama_lengkap' => 'required',
            'nik' => 'required|numeric',
            'kartu_keluarga' => 'required|numeric',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'pendidikan_terakhir' => 'required',
            'nama_sekolah' => 'required',
            'kejuruan' => 'required',
            'no_hp' => 'required|numeric',
            'email' => 'required|email',
            'aktivitas_saat_ini' => 'required',
        ]);

         \App\Models\PesertaPelatihan::find($id)->update($data);

        return redirect()->route('pesertapelatihan.index');

    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peserta = \App\Models\PesertaPelatihan::find($id);
        $peserta->delete();

        return redirect()->route('pesertapelatihan.index');
    }
}
