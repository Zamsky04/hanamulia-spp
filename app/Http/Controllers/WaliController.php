<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Models\User as Model;
use App\Models\User;

class WaliController extends Controller
{
    private $viewIndex = 'wali_index';
    private $viewCreate = 'user_create';
    private $viewEdit = 'user_create';
    private $viewShow = 'wali_show';
    private $routePrefix = 'wali';
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.wali.'  . $this->viewIndex, [
            'models' => Model::wali() //laravel scope -> user.php (lokasi scope)
                ->latest()
                ->paginate(settings()->get('app_pagination', '50')),
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Wali Murid'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'model' => new Model(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'Simpan',
            'title' => 'Form Data Wali Murid'
        ];

        return view('admin.user.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'name' => 'required',
            'nohp' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'nohp.required' => 'Nomor HP wajib diisi.',
            'nohp.unique' => 'Nomor HP sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password harus minimal 8 karakter.',
        ]);

        $requestData['password'] = bcrypt($requestData['password']);
        $requestData['email_verified_at'] = now('Asia/Jakarta');
        $requestData['nohp_verified_at'] = now('Asia/Jakarta');
        $requestData['role'] = 'walimurid';
        Model::create($requestData);
        return redirect('/wali')->with('success', 'Data Walimurid berhasil ditambahkan!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('admin.wali.' . $this->viewShow, [
            'siswa' => Siswa::where('status', 'aktif')
                ->whereNull('wali_id') // Hanya siswa yang belum memiliki wali
                ->get()
                ->mapWithKeys(function ($siswa) {
                    return [$siswa->id => "{$siswa->nama} ({$siswa->nisn})"];
                }),
            'model' => Model::with('siswa')->wali()->where('id', $id)->firstOrFail(),
            'title' => 'Detail Data Wali Murid'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = [
            'model' => Model::findOrFail($id),
            'method' => 'PUT',
            'route' => [$this->routePrefix . '.update', $id],
            'button' => 'Update',
            'title' => 'Edit Data Wali Murid'
        ];

        return view('admin.user.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $requestData = $request->validate([
            'name' => 'required',
            'nohp' => 'required|unique:users,nohp,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'nohp.required' => 'Nomor HP wajib diisi.',
            'nohp.unique' => 'Nomor HP sudah terdaftar oleh pengguna lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar oleh pengguna lain.',
            'password.min' => 'Password harus minimal 8 karakter jika diisi.',
        ]);

        $model = Model::findOrFail($id);
        if ($requestData['password'] == "") {
            unset($requestData['password']);
        } else {
            $requestData['password'] = bcrypt($requestData['password']);
        }
        $model->fill($requestData);
        $model->save();
        return redirect('/wali')->with('success', 'Data Walimurid berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Cari data berdasarkan ID dan pastikan data dengan role 'walimurid'
        $model = Model::where('role', 'walimurid')->where('id', $id)->firstOrFail();

        // Hapus data
        $model->delete();

        // Redirect kembali dengan pesan sukses
        return back()->with('success', 'Data User berhasil dihapus');
    }
}
