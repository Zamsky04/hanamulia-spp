<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class WaliSiswaController extends Controller
{

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'wali_id' => 'required|exists:users,id',
            'siswa_id' => 'required',
        ]);
        // $wali = Model::find($request->wali_id);
        $siswa = Siswa::find($request->siswa_id);
        $siswa->wali_id = $request->wali_id;
        $siswa->wali_status = 'ok';
        $siswa->save();
        return back()
            ->with('success', 'Data Murid berhasi ditambahkan!')
            ->with('error', 'This selected wali id is invalid.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->wali_id = null;
        $siswa->wali_status = null;
        $siswa->save();
        return back()
            ->with('success', 'Data Siswa berhasil dihapus!');
    }
}
