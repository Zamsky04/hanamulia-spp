<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pembayaran as Model;
use App\Http\Requests\StorePembayaranRequest;
use App\Http\Requests\UpdatePembayaranRequest;
use App\Models\Tagihan;
use App\Notifications\PembayaranKonfirmmasiNotification;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $models = Model::latest();
        if ($request->filled('bulan')) {
            $models = $models->whereMonth('tanggal_bayar', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $models = $models->whereYear('tanggal_bayar', $request->tahun);
        }
        if ($request->filled('status')) {
            if ($request->status == 'sudah-konfirmasi') {
                $models = $models->whereNotNull('tanggal_konfirmasi');
            }
            if ($request->status == 'belum-konfirmasi') {
                $models = $models->whereNull('tanggal_konfirmasi');
            }
        }

        if ($request->filled('search')) {
            $models = $models->whereHas('tagihan', function ($search) {
                $search->whereHas('siswa', function ($search) {
                    $search->where('nama', 'like',  '%' . request('search') . '%');
                });
            });
        }

        $data['models'] = $models->orderBy('tanggal_konfirmasi', 'desc')->paginate(50);
        $data['title'] = 'Data Pembayaran';
        return view('admin.pembayaran.pembayaran_index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePembayaranRequest $request)
    {
        $requestData = $request->validated();
        $requestData['tanggal_konfirmasi'] = now('Asia/Jakarta');
        $requestData['metode_pembayaran'] = 'manual';
        $tagihan = Tagihan::findOrFail($requestData['tagihan_id']);
        $requestData['wali_id'] = $tagihan->siswa->wali_id ?? 0;
        //Simpan Pembayaran
        $pembayaran = Pembayaran::create($requestData);
        //kirim notifikasi pembayran
        $wali = $pembayaran->wali;
        if ($wali != null) {
            $wali->notify(new PembayaranKonfirmmasiNotification($pembayaran));
        }
        $wali->notify(new PembayaranKonfirmmasiNotification($pembayaran));
        return back()->with('success', 'Pembayaran berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pembayaran $pembayaran)
    {
        auth()->user()->unreadNotifications->where('id', request('id'))->first()?->markAsRead();
        return view('admin.pembayaran.pembayaran_show', [
            'model' => $pembayaran,
            'route' => ['pembayaran.update', $pembayaran->id],
            'title' => 'Detail Pembayaran',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pembayaran $pembayaran)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pembayaran $pembayaran)
    {
        // $pembayaran->status_konfirmasi = 'sudah';
        $wali = $pembayaran->wali;
        $wali->notify(new PembayaranKonfirmmasiNotification($pembayaran));
        $pembayaran->tanggal_konfirmasi = now('Asia/Jakarta');
        $pembayaran->user_id = auth()->user()->id;
        $pembayaran->save();
        return back()->with('success', 'Data Pembayaran berhasil dikonfimasi');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return back()->with('success', 'Data pembayaran berhasil di hapus');
    }
}
