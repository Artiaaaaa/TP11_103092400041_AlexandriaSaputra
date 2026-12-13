<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|string|max:20',
        ]);

        session([
            'nama' => $request->nama,
            'nim'  => $request->nim,
        ]);

        return redirect()->route('mahasiswa.tampil');
    }

    public function tampil()
    {
        $nama = session('nama');
        $nim  = session('nim');

        if (!$nama || !$nim) {
            return redirect()->route('mahasiswa.form');
        }

        return view('tampil', compact('nama', 'nim'));
    }
}