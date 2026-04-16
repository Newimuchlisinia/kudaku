<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthControllers;
use App\Http\Controllers\HomeController;

Route::get('/register', [AuthControllers::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthControllers::class, 'register']);
Route::get('/login', [AuthControllers::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthControllers::class, 'login']);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/', function () {
    return view('welcome');
});

Route::group([], function () {
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    Route::get('/edit_profile', function () {
        return view('edit_profile');
    })->name('edit_profile');
    
    Route::get('/kuda', function () {
        return view('kuda');
    })->name('kuda');
    
    Route::get('/kuda/create', function () {
        return view('tambah_kuda');
    })->name('kuda.create');
    
    Route::get('/kuda_detail/{id}', function ($id) {
        return view('kuda_detail', ['kudaId' => $id]);
    })->name('kuda_detail');

    Route::get('/edit_kuda/{id}', function ($id) {
        return view('edit_kuda', ['id' => $id]);
    })->name('edit_kuda');

    Route::get('/kuda_pacu/create', function () {
        $kudaId = request('kuda_id');  // Ambil dari query parameter
        return view('kuda_tambah_riwayat_pacu', ['kudaId' => $kudaId]);
    })->name('kuda_pacu.create');

    Route::get('/kuda_pemeriksaan/create', function () {
        $kudaId = request('kuda_id');  // Ambil dari query parameter
        return view('kuda_tambah_riwayat_pemeriksaan', ['kudaId' => $kudaId]);
    })->name('kuda_pemeriksaan.create');

    Route::get('/jadwal_pacu', function () {
        return view('jadwal_pacu');
    })->name('jadwal_pacu');

    Route::get('/jadwal_pacu/create', function () {
        return view('tambah_jadwal_pacu');
    })->name('jadwal_pacu.create');

    Route::get('/edit_jadwal_pacu/{id}', function ($id) {
        return view('edit_jadwal_pacu', ['id' => $id]);
    })->name('edit_jadwal_pacu');

    Route::get('/jadwal_pemeriksaan', function () {
        return view('jadwal_pemeriksaan');
    })->name('jadwal_pemeriksaan');

    Route::get('/jadwal_pemeriksaan/create', function () {
        return view('tambah_jadwal_pemeriksaan');
    })->name('jadwal_pemeriksaan.create');

    Route::get('/edit_jadwal_pemeriksaan/{id}', function ($id) {
        return view('edit_jadwal_pemeriksaan', ['id' => $id]);
    })->name('edit_jadwal_pemeriksaan');

    Route::get('/petugas', function () {
        return view('petugas');
    })->name('petugas');

    Route::get('/petugas/create', function () {
        return view('tambah_petugas');
    })->name('petugas.create');

    Route::get('/edit_petugas/{id}', function ($id) {
        return view('edit_petugas', ['id' => $id]);
    })->name('edit_petugas');

    Route::get('/tambah_riwayat_pacu/{id?}', function ($id = null) {
        return view('tambah_riwayat_pacu', ['jadwalId' => $id]);
    })->name('tambah_riwayat_pacu');

    Route::get('/edit_riwayat_pacu/{id}', function ($id) {
        return view('edit_riwayat_pacu', ['id' => $id]);
    })->name('edit_riwayat_pacu');

    Route::get('/tambah_riwayat_pemeriksaan/{id}', function ($id) {
        return view('tambah_riwayat_pemeriksaan', ['id' => $id]);
    })->name('tambah_riwayat_pemeriksaan');

    Route::get('/edit_riwayat_pemeriksaan/{id}', function ($id) {
        return view('edit_riwayat_pemeriksaan', ['id' => $id]);
    })->name('edit_riwayat_pemeriksaan');

    Route::get('/asisten_kuda', function () {
        return view('asisten_kuda');
    })->name('asisten_kuda');
});