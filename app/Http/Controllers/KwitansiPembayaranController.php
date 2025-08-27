<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KwitansiPembayaranController extends Controller
{
    function show($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $data['pembayaran'] = $pembayaran;
        $data['title'] = 'Kwitansi Pembayaran No #' . $pembayaran->id;
        if (request('output') == 'pdf') {
            $pdf = Pdf::loadView('kwitansi_pembayaran', $data);
            $namaFile = "Kwitansi Pembayaran SPP " . $pembayaran->tagihan->siswa->nama . ' Bulan ' . $pembayaran->tagihan->tanggal_tagihan->translatedFormat('F Y') . '.pdf';
            return $pdf->download($namaFile);
        }
        return view('kwitansi_pembayaran', $data);
    }
}
