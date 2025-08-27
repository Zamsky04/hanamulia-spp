<?php

namespace App\Jobs;

use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TagihanDetail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Notification;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Notifications\TagihanNotification;
use Illuminate\Support\Carbon;
use Imtigger\LaravelJobStatus\Trackable;

class ProcessTagihanStore implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Trackable;

    /**
     * Create a new job instance.
     */
    private $requestData;
    public function __construct($requestData)
    {
        $this->requestData = $requestData;
        $this->prepareStatus();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $requestData = $this->requestData;
        $requestData['status'] = 'baru';
        // Ambil tanggal tagihan
        $tanggalTagihan = Carbon::parse($requestData['tanggal_tagihan']);
        $bulanTagihan = $tanggalTagihan->format('m');
        $tahunTagihan = $tanggalTagihan->format('Y');
        $siswa = Siswa::with('biaya', 'tagihan', 'tagihan.tagihanDetails')
            ->currentStatus('aktif');
        if (isset($requestData['siswa_id']) && $requestData['siswa_id'] != null) {
            $siswa = $siswa->where('id', $requestData['siswa_id']);
        }
        $siswa = $siswa->get();
        $this->setProgressMax($siswa->count());
        $i = 1;
        foreach ($siswa as $itemSiswa) {
            $this->setProgressNow($i);
            $i++;
            $requestData['siswa_id'] = $itemSiswa->id;
            $requestData['biaya_id'] = $itemSiswa->biaya_id;
            // Cek apakah sudah ada tagihan dengan bulan dan tahun yang sama
            $cekTagihan = $itemSiswa->tagihan->filter(function ($value) use ($bulanTagihan, $tahunTagihan) {
                return $value->tanggal_tagihan->year == $tahunTagihan && $value->tanggal_tagihan->month == $bulanTagihan;
            })->first();

            if ($cekTagihan == null) {
                // Membuat tagihan baru
                $tagihan = Tagihan::create($requestData);

                // Kirim notifikasi jika ada wali
                if ($tagihan->siswa->wali != null) {
                    Notification::send($tagihan->siswa->wali, new TagihanNotification($tagihan));
                }

                // Mendapatkan semua biaya yang terkait dengan siswa
                $biaya = $itemSiswa->biaya->children; // Pastikan hubungan ini benar

                // Tambahkan detail tagihan untuk setiap biaya
                foreach ($biaya as $itemBiaya) {
                    TagihanDetail::create([
                        'tagihan_id' => $tagihan->id,
                        'nama_biaya' => $itemBiaya->nama,
                        'jumlah_biaya' => $itemBiaya->jumlah,
                    ]);
                }
            } else {
                // Jika tagihan sudah ada, Anda bisa menambahkan logika lain di sini
                // Misalnya, menambahkan logika untuk memperbarui tagihan atau lainnya
            }
            sleep(1);
        }
        $this->setOutput(['message' => 'Tagihan Bulan ' . ubahNamaBulan($bulanTagihan) . ' ' . $tahunTagihan]);
    }
}
