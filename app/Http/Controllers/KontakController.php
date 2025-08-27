<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::first(); // Ambil data pertama, karena hanya satu data kontak
        return view('kontak_kami.kontak', compact('kontak'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'telepon' => 'required|string|max:15',
            'email' => 'required|email|max:255',
        ]);

        $kontak = Kontak::first();
        if (!$kontak) {
            $kontak = new Kontak();
        }

        $kontak->nama_sekolah = $request->nama_sekolah;
        $kontak->alamat = $request->alamat;
        $kontak->telepon = $request->telepon;
        $kontak->email = $request->email;
        $kontak->pesan = $request->pesan;
        $kontak->save();

        return redirect()->back()->with('success', 'Informasi kontak berhasil diperbarui.');
    }
}
