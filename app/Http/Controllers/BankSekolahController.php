<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBankSekolahRequest;
use App\Http\Requests\UpdateBankSekolahRequest;
use App\Models\Bank;
use Illuminate\Http\Request;
use App\Models\BankSekolah  as Model;
use Illuminate\Support\Facades\Storage;

class BankSekolahController extends Controller
{
    private $viewIndex = 'banksekolah_index';
    private $viewCreate = 'banksekolah_create';
    private $viewEdit = 'banksekolah_create';
    private $viewShow = 'banksekolah_show';
    private $routePrefix = 'banksekolah';
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $models = Model::paginate(settings()->get('app_psgination', '50'));

        return view('admin.banksekolah.'  . $this->viewIndex, [
            'models' => $models,
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Rekening Sekolah'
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
            'title' => 'Form Data Rekening Sekolah',
            'listBank' => Bank::pluck('nama_bank', 'id'),
        ];

        return view('admin.banksekolah.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBankSekolahRequest $request)
    {
        $requestData = $request->validated();
        $bank = Bank::find($request['bank_id']);
        unset($requestData['bank_id']);
        $requestData['nama_bank'] = $bank->nama_bank;
        $requestData['kode'] = $bank->sandi_bank;
        Model::create($requestData);
        return back()->with('success', 'Data Bank Sekolah berhasil ditambahkan!');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return view('admin.biaya.' . $this->viewShow, [
            'model' => $model = Model::findOrFail($id),
            'title' => 'Detail Biaya',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = [
            // Ambil data model berdasarkan ID
            'model' => Model::findOrFail($id),
            // Metode HTTP yang digunakan untuk form (PUT)
            'method' => 'PUT',
            // Route untuk update data
            'route' => [$this->routePrefix . '.update', $id],
            // Teks untuk tombol submit
            'button' => 'Update',
            // Judul halaman
            'title' => 'Edit Data Bank',
            // Daftar bank untuk dropdown
            'listBank' => Bank::pluck('nama_bank', 'id'),
        ];

        // Kembalikan view dengan data
        return view('admin.banksekolah.' . $this->viewEdit, $data);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBankSekolahRequest $request, $id)
    {
        $requestData = $request->validated();
        $bank = Bank::find($request['bank_id']);
        unset($requestData['bank_id']);
        $requestData['nama_bank'] = $bank->nama_bank;
        $requestData['kode'] = $bank->sandi_bank;
        $model = Model::findOrFail($id);
        $model->fill($requestData);
        $model->save();
        return redirect('/banksekolah')->with('success', 'Data Bank Sekolah berhasil diupdate !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $model = Model::firstOrFail();
        $model->delete();
        return back()->with('success', 'Data Bank Sekolah berhasil di hapus');
    }
}
