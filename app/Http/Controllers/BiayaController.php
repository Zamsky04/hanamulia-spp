<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBiayaRequest;
use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateBiayaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use Illuminate\Http\Request;
use App\Models\Biaya  as Model;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class BiayaController extends Controller
{
    private $viewIndex = 'biaya_index';
    private $viewCreate = 'biaya_create';
    private $viewEdit = 'biaya_create';
    private $viewShow = 'biaya_show';
    private $routePrefix = 'biaya';
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->filled('search')) {
            $models = Model::with('user')->whereNull('parent_id')->search($request->search)
                ->paginate(settings()->get('app_psgination', '50'));
        } else {
            $models = Model::with('user')->whereNull('parent_id')->latest()
                ->paginate(settings()->get('app_psgination', '50'));
        }

        return view('admin.biaya.'  . $this->viewIndex, [
            'models' => $models,
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Biaya'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $biaya = new Model();
        if ($request->filled('parent_id')) {
            $biaya = Model::with('children')->findOrFail($request->parent_id);
        }
        $data = [
            'parentData' => $biaya,
            'model' => new Model(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'Simpan',
            'title' => 'Form Data Biaya',
        ];

        return view('admin.biaya.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBiayaRequest $request)
    {
        Model::create($request->validated());
        return back()->with('success', 'Data Biaya berhasil ditambahkan!');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return view('admin.biaya.' . $this->viewShow, [
            'model' => $model = Model::findOrFail($id),
            'title' => 'Detail Biaya',
            'wali' => User::where('role', 'walimurid')->pluck('name', 'id')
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
            'title' => 'Edit Data Biaya',
        ];

        return view('admin.biaya.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBiayaRequest $request, $id)
    {
        $model = Model::findOrFail($id);
        $model->fill($request->validated());
        $model->save();
        return back()->with('success', 'Data Biaya berhasil diupdate !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $model = Model::findOrFail($id);
        //validasi ke relasi children
        if ($model->children()->count() >= 1) {
            return back()->with('error', 'Data Biaya ini tidak bisa di hapus karena masih memiliki item biaya. Hapus item biaya terlebih dahulu');
        }
        //validasi relasi ke tabel siswa
        if ($model->siswa->count() >= 1) {
            return back()->with('error', 'Data Biaya ini tidak bisa di hapus karena masih memiliki relasi ke data siswa');
        }
        $model->delete();
        return back()->with('success', 'Data Biaya berhasil di hapus');
    }

    public function deleteItem($id)
    {
        $model = Model::findOrFail($id);
        $model->delete();
        return back()->with('success', 'Data Biaya berhasil di hapus');
    }
}
