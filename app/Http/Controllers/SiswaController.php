<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Models\Biaya;
use Illuminate\Http\Request;
use App\Models\Siswa  as Model;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    private $viewIndex = 'siswa_index';
    private $viewCreate = 'siswa_create';
    private $viewEdit = 'siswa_create';
    private $viewShow = 'siswa_show';
    private $routePrefix = 'siswa';
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $models = Model::with('wali', 'user')->latest();
        if ($request->filled('search')) {
            $models = $models->search($request->search);
        }

        return view('admin.siswa.'  . $this->viewIndex, [
            'models' => $models->paginate(settings()->get('app_pagination', '50')),
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Siswa'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'listBiaya' => Biaya::has('children')->whereNull('parent_id')->pluck('nama', 'id'),
            'model' => new Model(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'Simpan',
            'title' => 'Form Data Siswa',
            'wali' => User::where('role', 'walimurid')->pluck('name', 'id')
        ];

        return view('admin.siswa.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSiswaRequest $request)
    {
        $requestData = $request->validated();
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = $file->getClientOriginalName();
            $requestData['foto'] = $file->storeAs('public/foto', $filename);
        }

        if ($request->filled('wali_id')) {
            $requestData['wali_status'] = 'ok';
        }

        Model::create($requestData);
        return back()->with('success', 'Data Siswa berhasil ditambahkan!');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return view('admin.siswa.' . $this->viewShow, [
            'model' => $model = Model::findOrFail($id),
            'title' => 'Detail Siswa',
            'wali' => User::where('role', 'walimurid')->pluck('name', 'id')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = [
            'listBiaya' => Biaya::has('children')->whereNull('parent_id')->pluck('nama', 'id'),
            'model' => Model::findOrFail($id),
            'method' => 'PUT',
            'route' => [$this->routePrefix . '.update', $id],
            'button' => 'Update',
            'title' => 'Edit Data Siswa',
            'wali' => User::where('role', 'walimurid')->pluck('name', 'id')
        ];

        return view('admin.siswa.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSiswaRequest $request, $id)
    {
        $requestData = $request->validated();
        $model = Model::findOrFail($id);
        if ($request->hasFile('foto')) {
            if ($model->foto != null && Storage::exists($model->foto)) {
                Storage::delete($model->foto);
            }
            $file = $request->file('foto');
            $filename = $file->getClientOriginalName();
            $requestData['foto'] = $file->storeAs('public/foto', $filename);
        }

        if ($request->filled('wali_id')) {
            $requestData['wali_status'] = 'ok';
        }

        $model->fill($requestData);
        $model->save();
        return redirect('/siswa')->with('success', 'Data Siswa berhasil diupdate !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $siswa = Model::findOrFail($id);
        if ($siswa->tagihan->count() >= 1) {
            return back()->with('error', 'Data tidak bisa dihapus karena masih relasi data tagihan');
        }
        $siswa->delete();
        return back()->with('success', 'Data Siswa berhasil di hapus');
    }
}
