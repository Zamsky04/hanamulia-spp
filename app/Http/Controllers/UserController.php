<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User as Model;

class UserController extends Controller
{
    private $viewIndex = 'user_index';
    private $viewCreate = 'user_create';
    private $viewEdit = 'user_create';
    private $viewShow = 'user_show';
    private $routePrefix = 'user';
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.user.'  . $this->viewIndex, [
            'models' => Model::where('role', '<>', 'walimurid')
                ->latest()
                ->paginate(settings()->get('app_psgination', '50')),
            'routePrefix' => $this->routePrefix,
            'title' => 'Data User'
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
            'title' => 'Form Data User'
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
            'role' => 'required|in:admin',
            'password' => 'required|min:8',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'nohp.required' => 'Nomor HP wajib diisi.',
            'nohp.unique' => 'Nomor HP sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'role.required' => 'Role wajib diisi.',
            'role.in' => 'Role harus admin.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password harus minimal 8 karakter.',
        ]);

        $requestData['password'] = bcrypt($requestData['password']);
        $requestData['email_verified_at'] = now('Asia/Jakarta');
        $requestData['nohp_verified_at'] = now('Asia/Jakarta');

        Model::create($requestData);

        // Redirect ke halaman index setelah berhasil
        return redirect('/user')->with('success', 'Data User berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
            'title' => 'Ubah Profil'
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
            'nohp.unique' => 'Nomor HP sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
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
        return back()->with('success', 'Data User berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $model = Model::findOrFail($id);
        if ($model->email == 'admin@gmail.com') {
            return back()->with('error', 'Data User ini tidak dapat di hapus');
        }
        $model->delete();
        return back()->with('success', 'Data User berhasil di hapus');
    }
}
