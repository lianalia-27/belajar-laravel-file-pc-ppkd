<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BelajarController extends Controller
{
    public function index()
    {
        return view('belajar');
    }

    public function getSiswa()
    {
        $title = 'Data Siswa';
        $siswa = [
            [
                'nama' => 'Ardani',
                'nilai' => 85,
            ],
            [
                'nama' => 'Ari',
                'nilai' => 90,
            ],
            [
                'nama' => 'Dani',
                'nilai' => 78,
            ]
        ];

        return view('siswa', compact('title', 'siswa'));
    }

    public function create()
    {
        return view('tambah-siswa');
    }

    public function store(Request $request) 
    {
        $nama = $request->nama;
        $nilai = $request->nilai;
        
        $status = $nilai >= 75 ? 'Lulus' : 'Tidak Lulus';

        // Simpan data siswa ke database atau lakukan tindakan lainnya
        return "Siswa $nama dengan nilai $nilai dinyatakan $status";

    }
}
