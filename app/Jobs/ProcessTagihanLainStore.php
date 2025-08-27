<?php

namespace App\Jobs;

use App\Models\Biaya;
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

class ProcessTagihanLainStore implements ShouldQueue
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
        $requestData['jenis'] = 'lain-lain';
        // Ambil tanggal tagihan
        $tanggalTagihan = Carbon::parse($requestData['tanggal_tagihan']);
        $bulanTagihan = $tanggalTagihan->format('m');
        $tahunTagihan = $tanggalTagihan->format('Y');

        $siswa = Siswa::with('biaya', 'tagihan', 'tagihan.tagihanDetails')->currentStatus('aktif');

        // Cek apakah ada pilihan siswa
        if (isset($requestData['siswa_id']) && $requestData['siswa_id'] != null) {
            $siswa = $siswa->whereIn('id', $requestData['siswa_id']);
        }

        $siswa = $siswa->get();
        $biaya = Biaya::find($requestData['biaya_id']);
        // Mendapatkan semua biaya yang terkait dengan siswa
        $biayaChildren = $biaya->children();
        $this->setProgressMax($siswa->count());
        $i = 1;
        foreach ($siswa as $itemSiswa) {
            $this->setProgressNow($i);
            $i++;
            $requestData['siswa_id'] = $itemSiswa->id;
            // Membuat tagihan baru
            $tagihan = Tagihan::create($requestData);

            // Kirim notifikasi jika ada wali
            if ($tagihan->siswa->wali != null) {
                Notification::send($tagihan->siswa->wali, new TagihanNotification($tagihan));
            }
            // Tambahkan detail tagihan untuk setiap biaya
            foreach ($biayaChildren as $itemBiaya) {
                TagihanDetail::create([
                    'tagihan_id' => $tagihan->id,
                    'nama_biaya' => $itemBiaya->nama,
                    'jumlah_biaya' => $itemBiaya->jumlah,
                ]);
            }
            sleep(1);
        }

        $this->setOutput(['message' => 'Tagihan Biaya Lain ' . $biaya->nama . ' berhasil dibuat']);
    }
}
