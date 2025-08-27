<?php

namespace App\Http\Controllers;

use App\Models\BankSekolah;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class WaliMuridTagihanController extends Controller
{
    public function index()
    {
        $tagihan = Tagihan::waliSiswa()->latest();
        if (request()->filled('search')) {
            $tagihan = $tagihan->search(request('search'));
        }
        $data['tagihan'] = $tagihan->get();
        return view('wali.tagihan_index', $data);
    }

    public function show($id)
    {
        $tagihan = Tagihan::waliSiswa()->findOrFail($id);
        // if ($tagihan->status == 'lunas') {
        //     $pembayaranId = $tagihan->pembayaran->last()->id;
        //     return redirect()->route('wali.pembayaran.show', $pembayaranId);
        // }
        $statusPembayaran = ''; // Inisialisasi status pembayaran

        // Pertama, cek apakah pembayaran sudah ada di database
        $pembayaran = Pembayaran::where('tagihan_id', $tagihan->id)->first();
        if ($pembayaran) {
            // Jika sudah ada data pembayaran di database, gunakan status tersebut
            $statusPembayaran = 'settlement'; // Misalnya, Anda menyimpan status 'lunas' sebagai 'settlement'
        } else {
            // Jika tidak ada data pembayaran, cek ke Midtrans API
            if (request('check')) {
                // Kirim permintaan ke Midtrans API
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode(env('MIDTRANS_SERVER_KEY') . ':')
                ])->get('https://api.sandbox.midtrans.com/v2/' . $tagihan->getNomorTagihan() . '/status');

                // Cek apakah permintaan berhasil
                if ($response->successful()) {
                    $responseJson = $response->json();

                    // Pastikan 'transaction_status' ada dalam respons
                    if (isset($responseJson['transaction_status'])) {
                        $statusPembayaran = $responseJson['transaction_status'];

                        // Jika status 'settlement', simpan pembayaran ke database
                        if ($statusPembayaran == 'settlement') {
                            $requestData['jumlah_bayar'] = $responseJson['gross_amount'];
                            $requestData['tagihan_id'] = $tagihan->id;
                            $requestData['metode_pembayaran'] = 'manual';
                            $requestData['wali_id'] = $tagihan->siswa->wali_id ?? 0;

                            // Simpan pembayaran di database
                            Pembayaran::firstOrCreate($requestData, [
                                'tanggal_bayar' => now('Asia/Jakarta'),
                                'tanggal_konfirmasi' => now('Asia/Jakarta'),
                            ]);
                        }
                    } else {
                        $statusPembayaran = 'Status Tidak Diketahui dalam Respons API';
                    }
                } else {
                    $statusPembayaran = 'Gagal Menghubungi API Midtrans';
                }
            }
        }

        // Tampilkan status pembayaran

        $data['bankSekolah'] = BankSekolah::all();
        $data['tagihan'] = $tagihan;
        $data['siswa'] = $tagihan->siswa;
        $data['statusPembayaran'] = $statusPembayaran;
        return view('wali.tagihan_show', $data);
    }
}
