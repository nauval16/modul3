<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function dataTamu() {
        $nama = 'Data masih kosong';
        $alamat = 'Data masih kosong';
        return view('dataTamu', compact('nama', 'alamat'));
    }
    public function tambahTamu() {
        return view('formTambahTamu');
    }

    public function prosesTambah(Request $request) {
        // dd($request);
        $nama = $request->input('nama');
        $alamat = $request->input('alamat');

        return view('dataTamu', compact('nama','alamat'));
    }
}
