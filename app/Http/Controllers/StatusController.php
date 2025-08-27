<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'model' => 'required|string',
            'id' => 'required|integer',
            'status' => 'required|string|in:aktif,lulus,mengundurkan diri',
        ]);

        if ($request->model == 'siswa') {
            $model = Siswa::findOrFail($request->id);
            $model->setStatus($request->status);
            $model->update(['status' => $request->status]); // Simpan perubahan ke database
            return back()->with('success', 'Status Berhasil Diubah');
        }

        return back()->with('error', 'Model tidak valid');
    }
}
