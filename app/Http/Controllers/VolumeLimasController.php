<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VolumeLimasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // SELECT * FROM limas;
        $limas = \App\Models\Limas::orderBy('id', 'DESC')->get();
        return view('limas.index', compact('limas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('limas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'luas_alas' => 'required|numeric|min:1',
            'tinggi' => 'required|numeric|min:1',
        ]);
        $luas_alas = $request->luas_alas;
        $tinggi = $request->tinggi;

        $hasil = 1 / 3 * $luas_alas * $tinggi;
        // INSERT INTO limas () VALUES ();
        // Simpan hasil ke database
        \App\Models\Limas::create([
            'luas_alas' => $luas_alas,
            'tinggi' => $tinggi,
            'hasil' => $hasil
        ]);

        return redirect()->route('volumelimas.index');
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
        // SELECT * FROM limas WHERE id=$id;
        $limas = \App\Models\Limas::find($id);
        return view('limas.edit', compact('limas'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $limas = \App\Models\Limas::find($id);
        $request->validate([
            'luas_alas' => 'required|numeric|min:1',
            'tinggi' => 'required|numeric|min:1',
        ]);
        $limas->luas_alas = $request->luas_alas;
        $limas->tinggi = $request->tinggi;
        $limas->hasil = 1 / 3 * $request->luas_alas * $request->tinggi;
        // UPDATE limas SET luas_alas=$luas_alas, tinggi=$tinggi, hasil=$hasil WHERE id=$id;
        \App\Models\Limas::find($id)->update([
            'luas_alas' => $limas->luas_alas,
            'tinggi' => $limas->tinggi,
            'hasil' => $limas->hasil
        ]);

        return redirect()->route('volumelimas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $limas = \App\Models\Limas::find($id);
        // DELETE FROM limas WHERE id=$id;
        $limas->delete();

        return redirect()->route('volumelimas.index');
    }
}
