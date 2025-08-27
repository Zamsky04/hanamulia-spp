<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use QCod\Settings\Setting\Setting;

class SettingController extends Controller
{
    public function create()
    {
        return view('admin.setting.setting_create');
    }

    public function store(Request $request)
    {
        // Validasi input dengan pesan error kustom
        $validatedData = $request->validate([
            'app_logo' => 'required|mimes:jpeg,png,jpg|max:5120|nullable',
            'app_name' => 'required|string|max:255',
            'app_email' => 'required|email|max:255',
            'app_phone' => 'required|string|max:20',
            'app_address' => 'required|string|max:500',
            'pj_nama' => 'required|string|max:255',
            'pj_jabatan' => 'required|string|max:255',
            'pj_ttd' => 'required|mimes:jpeg,png,jpg|max:5120|nullable',
            'app_pagination' => 'required|integer|min:1|max:100',
        ], [
            'app_logo.required' => 'Logo sekolah wajib diunggah!',
            'app_logo.mimes' => 'Logo sekolah harus dalam format: jpg, png.',
            'app_logo.max' => 'Ukuran logo maksimal 5MB.',
            'app_name.required' => 'Nama sekolah wajib diisi!',
            'app_email.required' => 'Email sekolah wajib diisi!',
            'app_email.email' => 'Format email tidak valid!',
            'app_phone.required' => 'Nomor resmi sekolah wajib diisi!',
            'app_address.required' => 'Alamat sekolah wajib diisi!',
            'pj_nama.required' => 'Nama penanggung jawab wajib diisi!',
            'pj_jabatan.required' => 'Jabatan penanggung jawab wajib diisi!',
            'pj_ttd.required' => 'Tanda tangan wajib diunggah!',
            'pj_ttd.mimes' => 'Tanda tangan harus dalam format: jpg, png.',
            'pj_ttd.max' => 'Ukuran tanda tangan maksimal 5MB.',
            'app_pagination.required' => 'Jumlah data per halaman wajib diisi!',
            'app_pagination.integer' => 'Jumlah data per halaman harus berupa angka!',
            'app_pagination.min' => 'Minimal 1 data per halaman!',
            'app_pagination.max' => 'Maksimal 100 data per halaman!',
        ]);

        $dataSettings = $request->except('_token');

        if ($request->hasFile('pj_ttd')) {
            $request->validate(['pj_ttd' => 'required|mimes:jpeg,png,jpg|max:2048']);

            $file = $request->file('pj_ttd');
            $filename = time() . '_' . $file->getClientOriginalName(); // Menambahkan timestamp untuk nama unik
            $dataSettings['pj_ttd'] = $file->storeAs('public', $filename); // Menyimpan di dalam direktori 'public/uploads'
        }

        if ($request->hasFile('app_logo')) {
            $request->validate(['app_logo' => 'required|mimes:jpeg,png,jpg|max:2048']);
            $dataSettings['app_logo'] = $request->file('app_logo')->store('public');
        }

        settings()->set($dataSettings);
        return back()->with('success', 'Data Setting Berhasil Disimpan');
    }
}
