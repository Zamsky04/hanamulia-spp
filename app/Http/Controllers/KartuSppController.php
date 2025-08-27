<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Tagihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KartuSppController extends Controller
{
    public function index(Request $request)
    {
        $siswa = Siswa::with('tagihan')->whereHas('tagihan', function ($search) {
            $search->where('jenis', 'spp');
        })->where('id', $request->siswa_id);

        if (Auth::user()->role == 'walimurid') {
            $siswa = $siswa->where('wali_id', Auth::id());
        }
        $siswa = $siswa->firstOrFail();

        $tahun = $request->tahun ?? date('Y');
        $bulanSekarang = date('n');
        if ($bulanSekarang < 7) {
            $tahun = $tahun - 1;
        }

        $arrayData = [];
        foreach (bulanSPP() as $bulan) {
            $tahunTagihan = $bulan < 7 ? $tahun + 1 : $tahun;

            $tagihan = $siswa->tagihan->filter(function ($value) use ($bulan, $tahunTagihan) {
                return $value->tanggal_tagihan->year == $tahunTagihan && $value->tanggal_tagihan->month == $bulan;
            })->first();

            $tanggalBayar = '';
            $paraf = null;
            $keterangan = 'Belum Dibayar';

            if ($tagihan != null && $tagihan->status != 'baru') {
                $tanggalBayar = $tagihan->pembayaran->first()->tanggal_bayar->translatedFormat('d F Y');
                $paraf = settings()->get('pj_ttd');

                // Cek apakah pembayaran full atau angsuran
                if ($tagihan->total_pembayaran >= $tagihan->total_tagihan) {
                    $keterangan = 'Sudah Lunas';
                } elseif ($tagihan->total_pembayaran > 0) {
                    $keterangan = 'Angsur';
                }
            }

            $arrayData[] = [
                'bulan' => ubahNamaBulan($bulan),
                'tahun' => $tahunTagihan,
                'total_tagihan' => $tagihan->total_tagihan ?? 0,
                'status_tagihan' => ($tagihan == null) ? false : true,
                'status_pembayaran' => ($tagihan == null) ? 'Belum Bayar' : $tagihan->status,
                'tanggal_bayar' => $tanggalBayar,
                'paraf' => $paraf,
                'keterangan' => $keterangan,
            ];
        }

        if ($request->output == 'pdf') {
            $pdf = Pdf::loadView('kartuspp_index', [
                'kartuSpp' => collect($arrayData),
                'siswa' => $siswa
            ]);
            $namaFile = "Kartu SPP " . $siswa->nama . ' tahun ajaran ' . $tahun . '-' . ($tahun + 1) . '.pdf';
            return $pdf->download($namaFile);
        }

        return view('kartuspp_index', [
            'kartuSpp' => collect($arrayData),
            'siswa' => $siswa,
            'tahunAjaran' => $tahun
        ]);
    }
}
