<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporanFormController extends Controller
{
    public function create()
    {
        return view('admin.laporan.laporanform_index');
    }
}
