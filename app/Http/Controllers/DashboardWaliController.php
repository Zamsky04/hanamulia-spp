<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardWaliController extends Controller
{
    public function dashboard()
    {
        $siswa = Siswa::with('tagihan')->where('wali_id', Auth::id())
            ->whereHas('tagihan', function ($search) {
                $search->where('jenis', 'spp');
            })->orderBy('nama', 'asc')->get();
        //perulangan Data Siswa
        $dataRekap = [];
        foreach ($siswa as $itemSiswa) {
            $dataTagihan = [];
            $tahun = date('Y');
            //Perulangan berdasarkan bulan Tagihan
            foreach (bulanSPP() as $bulan) {
                //Jika bulan 1 maka tahun ditambah 1 karena Tagihan dari bulan Juli sampao Juni
                if ($bulan == 1) {
                    $tahun = $tahun + 1;
                }
                //Mencari Tagihan berdasarkan siswa, tahun dan bulan
                $tagihan = $itemSiswa->tagihan->filter(function ($value) use ($bulan, $tahun) {
                    return $value->tanggal_tagihan->year == $tahun && $value->tanggal_tagihan->month == $bulan;
                })->first();
                //Masukkan data ke array
                $statusBayarTeks = "baru";
                if ($tagihan == null) {
                    $statusBayarTeks = "";
                } else if ($tagihan->status != '') {
                    $statusBayarTeks = $tagihan->status;
                    $pembayaran = $tagihan->pembayaran->whereNull('tanggal_konfirmasi');
                    if ($pembayaran->count() >= 1) {
                        $statusBayarTeks = "elum dikonfirmasi";
                    }
                }
                $dataTagihan[] = [
                    'bulan' => ubahNamaBulan($bulan),
                    'tahun' => $tahun,
                    'tagihan' => $tagihan,
                    'tanggal_lunas' => $tagihan->tanggal_lunas ?? '-',
                    'status_bayar' => $tagihan?->status == 'baru' ? false : true,
                    'status_bayar_teks' => $statusBayarTeks,
                ];
            }
            $dataRekap[] = [
                'siswa' => $itemSiswa,
                'dataTagihan' => $dataTagihan
            ];
        }

        $data['header'] = bulanSPP();
        $data['dataRekap'] = $dataRekap;
        return view('wali.dashboard', $data);
    }
}
