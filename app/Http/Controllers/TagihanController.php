<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessTagihanStore;
use App\Models\Pembayaran;
use App\Models\Tagihan as Model;
use App\Http\Requests\StoreTagihanRequest;
use App\Http\Requests\UpdateTagihanRequest;
use App\Models\Biaya;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TagihanDetail;
use App\Models\User;
use App\Notifications\TagihanNotification;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class TagihanController extends Controller
{
    use DispatchesJobs;
    private $viewIndex = 'tagihan_index';
    private $viewCreate = 'tagihan_create';
    private $viewEdit = 'tagihan_create';
    private $viewShow = 'tagihan_show';
    private $routePrefix = 'tagihan';
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $models = Model::latest()
            ->whereHas('siswa', function ($query) {
                $query->where('status', 'aktif'); // Hanya siswa aktif
            });

        if ($request->filled('bulan')) {
            $models = $models->whereMonth('tanggal_tagihan', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $models = $models->whereYear('tanggal_tagihan', $request->tahun);
        }

        if ($request->filled('status')) {
            $models = $models->where('status', $request->status);
        }

        if ($request->filled('nama_kelas')) {
            $models = $models->whereHas('siswa', function ($query) use ($request) {
                $query->where('nama_kelas', $request->nama_kelas);
            });
        }

        if ($request->filled('biaya_id')) {
            $models = $models->where('biaya_id', $request->biaya_id);
        }

        if ($request->filled('search')) {
            $models = $models->whereHas('siswa', function ($query) use ($request) {
                $query->where('status', 'aktif')
                    ->where(function ($subquery) use ($request) {
                        $subquery->where('nama', 'like', "%{$request->search}%")
                            ->orWhere('nisn', 'like', "%{$request->search}%");
                    });
            });
        }

        return view('admin.tagihan.' . $this->viewIndex, [
            'models' => $models->paginate(settings()->get('app_pagination', '50')),
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Tagihan',
            'biayaList' => Biaya::whereNull('parent_id')->pluck('nama', 'id'),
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
            'title' => 'Form Data Tagihan',
            'siswaList' => Siswa::pluck('nama', 'id'),
            // 'angkatan' => $siswa->pluck('angkatan', 'angkatan'),
            // 'kelas' => $siswa->pluck('kelas', 'kelas'),
            // 'biaya' => Biaya::get(), //kalo mau make checkbox cuma make get daong
        ];

        return view('admin.tagihan.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTagihanRequest $request)
    {

        //1.  Lakukan Validasi
        //2.  Ambil data biaya yang ditagihkan
        //3.  Ambil data siswa yang ditagihkan berdasarkan kelas atau berdasarkan angkatan
        //4.  Lakukan perulangan berdasarkan data siswa
        //5.  Didalam perulangan, simpan tagihan berdasarkan biaya dan siswa
        //6.  Simpan notifikasi database untuk tagihan
        //7.  Kirim pesan whatsapp
        //8.  Redirect back()
        $requestData = $request->validated();
        // Ambil hanya siswa dengan status aktif
        $siswa = Siswa::where('status', 'aktif')->get();

        foreach ($siswa as $itemSiswa) {
            $requestData['siswa_id'] = $itemSiswa->id;
            $requestData['status'] = 'baru';

            $tanggalTagihan = Carbon::parse($requestData['tanggal_tagihan']);
            $bulanTagihan = $tanggalTagihan->format('m');
            $tahunTagihan = $tanggalTagihan->format('Y');

            $cekTagihan = Model::where('siswa_id', $itemSiswa->id)
                ->whereMonth('tanggal_tagihan', $bulanTagihan)
                ->whereYear('tanggal_tagihan', $tahunTagihan)
                ->first();

            if ($cekTagihan == null) {
                $tagihan = Tagihan::create($requestData);

                if ($tagihan->siswa->wali != null) {
                    Notification::send($tagihan->siswa->wali, new TagihanNotification($tagihan));
                }

                $biaya = $itemSiswa->biaya->children;
                foreach ($biaya as $itemBiaya) {
                    TagihanDetail::create([
                        'tagihan_id' => $tagihan->id,
                        'nama_biaya' => $itemBiaya->nama,
                        'jumlah_biaya' => $itemBiaya->jumlah,
                    ]);
                }
            }
        }


        // return back()->with('success', 'Data Tagihan berhasil ditambahkan!');
        return redirect('/tagihan')->with('success', 'Data Tagihan berhasil diupdate !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $data = ['title' => 'Detail Tagihan'];
        $siswa = Siswa::findOrFail($request->siswa_id);
        $tahun = $request->tahun;
        $arrayData = [];
        foreach (bulanSPP() as $bulan) {
            if ($bulan == 1) {
                $tahun = $tahun + 1;
            }
            $tagihan = Tagihan::where('siswa_id', $request->siswa_id)
                ->whereYear('tanggal_tagihan', $tahun)
                ->whereMonth('tanggal_tagihan', $bulan)
                ->first();
            $tanggalBayar = '';
            if ($tagihan != null && $tagihan->status != 'baru') {
                $tanggalBayar = $tagihan->pembayaran->first()->tanggal_bayar->translatedFormat('d F Y');
            }
            $arrayData[] = [
                'bulan' => ubahNamaBulan($bulan),
                'tahun' => $tahun,
                'total_tagihan' => $tagihan->total_tagihan ?? 0,
                'status_tagihan' => ($tagihan == null) ? false : true,
                'status_pembayaran' => ($tagihan == null) ? 'Belum Bayar' : $tagihan->status,
                'tanggal_bayar' => $tanggalBayar,
            ];
        }
        $data['kartuSpp'] = collect($arrayData);
        $tagihan = Model::with('pembayaran')->findOrFail($id);
        $data['tagihan'] = $tagihan;
        $data['siswa'] = $tagihan->siswa;
        $data['periode'] = Carbon::parse($tagihan->tanggal_tagihan)->translatedFormat('F Y');
        $data['model'] = new Pembayaran();
        return view('admin.tagihan.' . $this->viewShow, $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Model $tagihan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTagihanRequest $request, Model $tagihan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tagihan = Tagihan::findOrFail($id);
        if ($tagihan->status == 'lunas') {
            return back()->with('error', 'Data Tagihan ini tidak bisa di hapus karena sudah lunas');
        }
        TagihanDetail::where('tagihan_id', $id)->delete();
        Tagihan::destroy($id);
        Pembayaran::where('tagihan_id', $id)->delete();
        return back()->with('success', 'Data Tagihan Berhasil di hapus');
    }
}
