<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\BankSekolah;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use App\Models\WaliBank;
use App\Notifications\PembayaranNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class WaliMuridPembayaranController extends Controller
{

    public function index()
    {
        $pembayaran = Pembayaran::where('wali_id', Auth::user()->id)
            ->latest()
            ->orderBy('tanggal_konfirmasi', 'desc')
            ->paginate(50);
        $data['models'] = $pembayaran;
        return view('wali.pembayaran_index', $data);
    }

    public function create(Request $request)
    {
        $data['listWaliBank'] = WaliBank::where('wali_id', Auth::user()->id)->get()->pluck('nama_bank_full', 'id');
        $data['tagihan'] = Tagihan::waliSiswa()->findOrFail($request->tagihan_id);
        // $data['bankSekolah'] = BankSekolah::findOrFail($request->bank_sekolah_id);
        $data['model'] = new Pembayaran();
        $data['method'] = 'POST';
        $data['route'] = 'wali.pembayaran.store';
        $data['listBankSekolah'] = BankSekolah::pluck('nama_bank', 'id');
        $data['listBank'] = Bank::pluck('nama_bank', 'id');
        if ($request->bank_sekolah_id != '') {
            $data['bankYangDipilih'] = BankSekolah::findOrFail($request->bank_sekolah_id);
        }
        $data['url'] = route('wali.pembayaran.create', [
            'tagihan_id' => $request->tagihan_id,
        ]);
        return view('wali.pembayaran_create', $data);
    }

    public function store(Request $request)
    {

        if ($request->wali_bank_id == '' && $request->nomor_rekening == '') {
            return back()->with('error', 'Silahkan pilih bank pengirim');
        }

        if ($request->nama_rekening != '' && $request->nomor_rekening != '') {
            // Wali membuat rekening baru
            $bankId = $request->bank_id;
            $bank = Bank::findOrFail($bankId);
            if ($request->filled('simpan_data_rekening')) {
                $requestDataBank = $request->validate([
                    'nama_rekening' => 'required',
                    'nomor_rekening' => 'required|numeric',
                ]);
                $waliBank = WaliBank::firstOrCreate(
                    $requestDataBank,
                    [
                        'nama_rekening' => $requestDataBank['nama_rekening'],
                        'wali_id' => Auth::user()->id,
                        'kode' => $bank->sandi_bank,
                        'nama_bank' => $bank->nama_bank,
                    ]
                );
            }
        } else {
            // ambil data wali bank
            $waliBankId = $request->wali_bank_id;
            $waliBank = WaliBank::findOrFail($waliBankId);
        }

        $jumlahBayar = str_replace('.', '', $request->jumlah_bayar);

        $validasiPembayaran = Pembayaran::where('jumlah_bayar', $jumlahBayar)
            ->where('tagihan_id', $request->tagihan_id)
            ->first();
        if ($validasiPembayaran != null) {
            return back()->with('error', 'Data Pembayaran ini sudah ada dan akan segera di konfirmasi oleh admin.');
        }

        $request->validate([
            'tanggal_bayar' => 'required',
            'jumlah_bayar' => 'required|numeric',
            'bukti_bayar' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $file = $request->file('bukti_bayar'); // Mendapatkan file yang diunggah
        $namaFile = $file->getClientOriginalName(); // Mendapatkan nama file asli
        $buktiBayar = $file->storeAs('public/bukti_bayar', $namaFile); // Menyimpan file dengan nama asli

        $dataPembayaran = [
            'bank_sekolah_id' => $request->bank_sekolah_id,
            'wali_bank_id' => $waliBank->id,
            'tagihan_id' => $request->tagihan_id,
            'wali_id' => auth()->user()->id,
            'tanggal_bayar' => $request->tanggal_bayar . ' ' . date('H:i:s'),
            'jumlah_bayar' => $jumlahBayar,
            'bukti_bayar' => $buktiBayar,
            'metode_pembayaran' => 'transfer',
            'user_id' => 0,
        ];
        // Validasi Pembayaran Lunas
        $tagihan = Tagihan::findOrFail($request->tagihan_id);
        if ($jumlahBayar >= $tagihan->total_tagihan) {
            DB::beginTransaction();
            try {
                // Buat pembayaran
                // $pembayaran = Pembayaran::create($dataPembayaran);

                $pembayaran = new Pembayaran();
                $pembayaran->fill($dataPembayaran);
                $pembayaran->saveQuietly();

                // Ambil admin user (atau beberapa admin)
                $userAdmin = User::where('role', 'admin')->first();
                // Kirim notifikasi
                Notification::send($userAdmin, new PembayaranNotification($pembayaran));
                DB::commit();
            } catch (\Throwable $th) {
                // Rollback transaksi jika ada error
                DB::rollBack();
                return back()->with('error', 'Gagal menyimpan data pembayaran. ' . $th->getMessage());
            }
        } else {
            return back()->with('error', 'Jumlah pembayaran tidak boleh kurang dari total tagihan');
        }
        return redirect()
            ->route('wali.pembayaran.show', $pembayaran->id)
            ->with('success', 'Pembayaran Berhasil disimpan dan akan segera dikonfirmasi oleh admin');
    }

    public function show(Pembayaran $pembayaran)
    {
        auth()->user()->unreadNotifications->where('id', request('id'))->first()?->markAsRead();
        return view('wali.pembayaran_show', [
            'model' => $pembayaran,
        ]);
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        if ($pembayaran->tanggal_konfirmasi != null) {
            return back()->with('error', 'Pembayaran ini sudah dikonfirmasi, tidak bisa dihapus');
        }
        // Hapus file bukti bayar
        if ($pembayaran->bukti_bayar) {
            Storage::delete($pembayaran->bukti_bayar); // Menghapus file dengan path relatif
        }
        $pembayaran->delete();
        return redirect()
            ->route('wali.pembayaran.index')
            ->with('success', 'Data Pembayaran Berhasil di hapus');
    }
}
