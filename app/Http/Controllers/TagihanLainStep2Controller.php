<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class TagihanLainStep2Controller extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        if ($request->action == 'delete') {
            $siswaSession = session('data_siswa');
            $siswaData = $siswaSession->reject(function ($value) use ($request) {
                return $value->id == $request->id;
            });
            session(['data_siswa' => $siswaData]);
            return back()->with('success', 'Data sudah dihapus dari daftar pilihan');
        }

        if ($request->action == 'deleteall') {
            session()->forget('data_siswa');
            return back()->with('success', 'Semua data sudah dihapus dari daftar pilihan');
        }

        $siswaIdArray = $request->siswa_id;
        $siswa = Siswa::whereIn('id', $siswaIdArray)->get();
        session(['data_siswa' => $siswa]);
        return back();
    }
}
