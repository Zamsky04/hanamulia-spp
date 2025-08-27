<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function show($id)
    {
        if (Auth::user()->role == 'walimurid') {
            $tagihan = Tagihan::waliSiswa()->findOrFail($id);
        } else {
            $tagihan = Tagihan::findOrFail($id);
        }
        $title = 'Cetak Invoice Tagihan Bulan ' . $tagihan->tanggal_tagihan->translatedFormat('F Y');
        if (request('output') == 'pdf') {
            $pdf = Pdf::loadView('invoice', compact('tagihan', 'title'));
            $namaFile = "Invoice Tagihan " . $tagihan->siswa->nama . ' Bulan ' . $tagihan->tanggal_tagihan->translatedFormat('F Y') . '.pdf';
            return $pdf->download($namaFile);
        }
        return view('invoice', compact('tagihan', 'title'));
    }
}
