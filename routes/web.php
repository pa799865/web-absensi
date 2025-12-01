<?php

use App\Models\User;
use App\Models\AbsensiBulanan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\KaryawanController;

Route::get('/', [AuthController::class,'showLoginForm'])->name('login');

Route::post('/postLogin', [AuthController::class,'login'])->name('postLogin');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/dashboard', function () {
    if (!session('user') || session('user')->role !== 'admin') {
        return redirect('/login');
    }
     $dataBulanan = AbsensiBulanan::with(['harian.detail.karyawan'])
                        ->orderBy('tahun', 'desc')
                        ->orderBy('bulan', 'desc')
                        ->get();

        $karyawan = User::where('role', 'karyawan')->get();

        $title = 'Admin Dashboard';

        return view('admin.dashboard', compact('dataBulanan', 'karyawan', 'title'));
})->name('admin.dashboard');

Route::post('/admin/buat-tabel/proses', [TableController::class,'generate'])->name('generate.table');

Route::get('/admin/user/create', [AuthController::class, 'create'])->name('user.create');

Route::post('/admin/user/store', [AuthController::class, 'store'])->name('user.store');

Route::delete('/admin/absensi/{id}', [TableController::class, 'destroy'])->name('absensi.destroy');

Route::get('/admin/buat-tabel',[TableController::class, 'index'])->name('create.table.index');

Route::get('/admin/data-user', [UserController::class, 'index'])->name('user.index');

Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('user.edit');

Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('user.destroy');

Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('user.update');

Route::get('/admin/absen/detail/{detail_id}', 
    [TableController::class, 'showDetail'])
    ->name('admin.absen.detail');

Route::get('/admin/absen/izin/{id}', [TableController::class, 'detailIzin'])
    ->name('admin.absen.izin.detail');

Route::get('/admin/absen/detail/sakit/{id}', [TableController::class, 'detailSakit'])
     ->name('admin.absen.detail.sakit');


Route::get('/karyawan/dashboard', function () {
    if (!session('user') || session('user')->role !== 'karyawan') {
        return redirect('/login');
    }
    $title = 'Karyawan Dashboard';
    $dataBulanan = AbsensiBulanan::with(['harian.detail.karyawan'])
                ->orderBy('tahun', 'desc')
                ->orderBy('bulan', 'desc')
                ->get();
                $karyawan = User::where('role', 'karyawan')->get();
    return view('karyawan.dashboard', compact('dataBulanan', 'title', 'karyawan'));
})->name('karyawan.dashboard');

// Hadir (jam datang)
Route::get('/karyawan/hadir/{detail_id}', [KaryawanController::class, 'formHadir'])->name('karyawan.hadir.form');
Route::post('/karyawan/hadir/{detail_id}', [KaryawanController::class, 'submitHadir'])->name('karyawan.hadir.submit');

// Izin
Route::get('/karyawan/izin/{detail_id}', [KaryawanController::class, 'formIzin'])->name('karyawan.izin.form');
Route::post('/karyawan/izin/{detail_id}', [KaryawanController::class, 'submitIzin'])->name('karyawan.izin.submit');

// Sakit
Route::get('/karyawan/sakit/{id}', [KaryawanController::class, 'formSakit'])->name('karyawan.sakit.form');
Route::post('/karyawan/sakit/{id}', [KaryawanController::class, 'submitSakit'])->name('karyawan.sakit.submit');

Route::get('/karyawan/pulang/{detail_id}', [KaryawanController::class, 'formPulang'])
     ->name('karyawan.pulang.form');

// Proses submit pulang
Route::post('/karyawan/pulang/{detail_id}', [KaryawanController::class, 'submitPulang'])
     ->name('karyawan.pulang.submit');

Route::get('/karyawan/profile', [KaryawanController::class, 'editProfile'])
    ->name('karyawan.profile');

    Route::post('/karyawan/profile/update', [KaryawanController::class, 'updateProfile'])
    ->name('karyawan.profile.update');