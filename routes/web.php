<?php

use App\Http\Controllers\AdminProfilController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BankSekolahController;
use App\Http\Controllers\BiayaController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardOperatorController;
use App\Http\Controllers\DashboardWaliController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\JobStatusController;
use App\Http\Controllers\KartuSppController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\KwitansiPembayaranController;
use App\Http\Controllers\LaporanFormController;
use App\Http\Controllers\LaporanPembayaranController;
use App\Http\Controllers\LaporanRekapPembayaranController;
use App\Http\Controllers\LaporanTagihanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PanduanPembayaranController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PembayaranMidtransController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\TagihanBiayaLainController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\TagihanLainStep2Controller;
use App\Http\Controllers\TagihanLainStep4Controller;
use App\Http\Controllers\TagihanLainStepController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\WaliController;
use App\Http\Controllers\WaliMuridInvoiceController;
use App\Http\Controllers\WaliMuridPembayaranController;
use App\Http\Controllers\WaliMuridProfilController;
use App\Http\Controllers\WaliMuridSiswaController;
use App\Http\Controllers\WaliMuridTagihanController;
use App\Http\Controllers\WaliNotifikasiController;
use App\Http\Controllers\WaliSiswaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [AppController::class, 'index']);

Route::get('/berita', [AppController::class, 'berita']);

Route::get('/detail/{slug}', [AppController::class, 'detail']);

Route::get('/foto', [AppController::class, 'foto']);

Route::get('/profil-sekolah', [AppController::class, 'profil']);

Route::get('/kontak', [AppController::class, 'kontak']);

// Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
// Route::post('/kontak/update', [KontakController::class, 'update'])->name('kontak.update');

Route::get('/siswa', [SiswaController::class, 'siswa']);

Route::get('/logout', [AuthController::class, 'logout'])->name('dashboard.logout');
Route::post('/logout', [AuthController::class, 'logout'])->name('web.logout');

Route::get('panduan-pembayaran/{id}', [PanduanPembayaranController::class, 'index'])->name('panduan.pembayaran');
Route::resource('payment', PaymentController::class);

// Rute untuk memvalidasi dan menggunakan Signed URL
Route::get('login/login-url', [AuthController::class, 'loginUrl'])->name('login.url');
Route::resource('invoice', InvoiceController::class)->middleware('auth');
Route::get('/kwitansi-pembayaran/{id}', [KwitansiPembayaranController::class, 'show'])->name('kwitansipembayaran.show')->middleware('auth');
Route::get('/kartuspp', [KartuSppController::class, 'index'])->name('kartuspp.index')->middleware('auth');

Route::group(['middleware' => 'guest'], function () {

    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
    // Routes untuk lupa password
    Route::get('forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::group(['middleware' => ['auth', 'checkrole:admin']], function () {

    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/api/dashboard-data', [DashboardAdminController::class, 'getData'])->name('dashboard.data');
    Route::resource('/walisiswa', WaliSiswaController::class);
    Route::resource('/user', UserController::class);
    Route::resource('/banksekolah', BankSekolahController::class);
    Route::resource('/wali', WaliController::class);
    Route::resource('/blog', BlogController::class);
    Route::resource('/photo', PhotoController::class);
    Route::resource('/video', VideoController::class);
    Route::resource('/siswa', SiswaController::class);
    Route::resource('/biaya', BiayaController::class);
    Route::resource('setting', SettingController::class);
    Route::resource('/tagihan', TagihanController::class);
    Route::resource('/pembayaran', PembayaranController::class);
    Route::get('status/update', [StatusController::class, 'update'])->name('status.update');
    Route::resource('jobstatus', JobStatusController::class);
    Route::resource('tagihanlainstep', TagihanLainStepController::class);
    Route::post('tagihanlainstep2', TagihanLainStep2Controller::class)->name('tagihanlainstep2.store');
    Route::get('tagihanlainstep2', TagihanLainStep2Controller::class)->name('tagihanlainstep2.delete');
    Route::post('tagihanlainstep4', TagihanLainStep4Controller::class)->name('tagihanlainstep4.store');
    //laporan
    Route::get('laporanform/create', [LaporanFormController::class, 'create'])->name('laporanform.create');
    Route::get('laporantagihan', [LaporanTagihanController::class, 'index'])->name('laporantagihan.index');
    Route::get('laporanpembayaran', [LaporanPembayaranController::class, 'index'])->name('laporanpembayaran.index');
    Route::get('laporanrekappembayaran', [LaporanRekapPembayaranController::class, 'index'])->name('laporanrekappembayaran.index');
    // Route::get('/dashboard', [DashboardWaliController::class, 'index'])->name('wali.dashboard');
});

// Rouute untuk Notifikasi
Route::resource('notifikasi', NotifikasiController::class);

\Imtigger\LaravelJobStatus\ProgressController::routes();

Route::post('delete-biaya-item/{id}', [BiayaController::class, 'deleteItem'])->name('delete-biaya.item')->middleware('auth');

// Route untuk dashboard walimurid tanpa prefix 'wali'
Route::group(['middleware' => ['auth', 'checkrole:walimurid']], function () {
    Route::get('dashboard-wali', [DashboardWaliController::class, 'dashboard'])->name('wali.dashboard');
});

// Route untuk siswa dengan prefix 'wali'
Route::group(['middleware' => ['auth', 'checkrole:walimurid'], 'prefix' => 'walimurid', 'as' => 'wali.'], function () {
    Route::resource('siswa', WaliMuridSiswaController::class);
    Route::resource('tagihan', WaliMuridTagihanController::class);
    Route::resource('pembayaran', WaliMuridPembayaranController::class);
    Route::resource('profil', WaliMuridProfilController::class);
    Route::resource('notifikasi', WaliNotifikasiController::class);
    Route::resource('pembayaranmidtrans', PembayaranMidtransController::class);
});
