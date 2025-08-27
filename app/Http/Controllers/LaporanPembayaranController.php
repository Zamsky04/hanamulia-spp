<?php

namespace App\Http\Controllers;

use App\Models\pembayaran;
use Illuminate\Http\Request;

class LaporanPembayaranController extends Controller
{

    public function index(Request $request)
    {
        $pembayaran = Pembayaran::query();
        $title = '';
        if ($request->filled('bulan')) {
            $pembayaran = $pembayaran->whereMonth('tanggal_bayar', $request->bulan);
            $title = "Bulan " . ubahNamaBulan($request->bulan);
        }

        if ($request->filled('tahun')) {
            $pembayaran = $pembayaran->whereYear('tanggal_bayar', $request->tahun);
            $title = $title . " " . $request->tahun;
        }
        if ($request->filled('status')) {
            $pembayaran = $pembayaran->where('status', $request->status);
            $title = $title . " Status pembayaran " . $request->status;
        }
        if ($request->filled('nama_kelas')) {
            $pembayaran = $pembayaran->whereHas('tagihan', function ($search) use ($request) {
                $search->whereHas('siswa', function ($search) use ($request) {
                    $search->where('nama_kelas', $request->nama_kelas);
                });
            });
            $title = $title . " Nama Kelas " . $request->nama_kelas;
        }
        if ($request->filled('kelas')) {
            $pembayaran = $pembayaran->whereHas('tagihan', function ($search) use ($request) {
                $search->whereHas('siswa', function ($search) use ($request) {
                    $search->where('kelas', $request->kelas);
                });
            });
            $title = $title . " Kelas " . $request->kelas;
        }
        $pembayaran = $pembayaran->get();
        return view('admin.laporan.laporanpembayaran_index', compact('pembayaran', 'title'));
    }
}
