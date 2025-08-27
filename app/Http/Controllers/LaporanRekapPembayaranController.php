<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class LaporanRekapPembayaranController extends Controller
{
    public function index(Request $request)
    {

        $siswa = Siswa::with('tagihan')->orderBy('nama', 'asc');

        // Tentukan title default
        $title = 'Laporan Rekap Tagihan';

        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $namaKelas = Siswa::where('kelas_id', $request->kelas_id)->value('kelas'); // Ambil nama kelas langsung
            $title = 'Laporan Rekap Tagihan Kelas ' . ($namaKelas ?? 'Tidak Diketahui');
            $siswa->where('kelas_id', $request->kelas_id);
        }

        // Filter berdasarkan tahun
        if ($request->filled('tahun')) {
            $title = 'Laporan Rekap Tagihan Tahun ' . $request->tahun;
        }

        // Dapatkan data siswa setelah filter
        $siswa = $siswa->get();

        // Perulangan Data Siswa
        $dataRekap = []; // Inisialisasi array rekap
        foreach ($siswa as $itemSiswa) {
            $dataTagihan = [];
            $tahun = $request->tahun;

            // Perulangan berdasarkan bulan Tagihan
            foreach (bulanSPP() as $bulan) {
                // Jika bulan 1 maka tahun ditambah 1 karena tagihan dari bulan Juli sampai Juni
                if ($bulan == 1) {
                    $tahun = $tahun + 1;
                }

                // Mencari tagihan berdasarkan siswa, tahun, dan bulan
                $tagihan = $itemSiswa->tagihan->filter(function ($value) use ($bulan, $tahun) {
                    return $value->tanggal_tagihan->year == $tahun && $value->tanggal_tagihan->month == $bulan;
                })->first();

                // Masukkan data ke array
                $dataTagihan[] = [
                    'bulan' => ubahNamaBulan($bulan),
                    'tahun' => $tahun,
                    'tanggal_lunas' => $tagihan->tanggal_lunas ?? '-',
                ];
            }

            $dataRekap[] = [
                'siswa' => $itemSiswa,
                'dataTagihan' => $dataTagihan
            ];
        }

        // Kirim data ke view
        $data['header'] = bulanSPP();
        $data['dataRekap'] = $dataRekap;
        $data['title'] = $title;
        $data['message'] = null;

        return view('admin.laporan.laporanrekappembayaran_index', $data);
    }
}
