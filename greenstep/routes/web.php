<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\MisiController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\HanyaAdmin;

Route::view('/', 'home');
Route::get('/about', function () {
    $ambil = fn ($jenis) => DB::table('artikel')
        ->join('kategori', 'kategori.id_kategori', '=', 'artikel.id_kategori')
        ->where('artikel.jenis', $jenis)
        ->orderByDesc('artikel.tanggal')
        ->select('artikel.*', 'kategori.nama_kategori')
        ->get();

    $artikel = $ambil('artikel');
    $berita  = $ambil('berita');
    return view('about', compact('artikel', 'berita'));
});
Route::view('/activities', 'activities');

// login dan register: satu halaman, dua tab
Route::get('/login', [AuthController::class, 'form']);
Route::get('/register', [AuthController::class, 'form']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

// profil
Route::get('/profile', [ProfilController::class, 'show']);
Route::post('/profile/foto', [ProfilController::class, 'foto']);
Route::delete('/profile/foto', [ProfilController::class, 'hapusFoto']);

// misi: simpan progres ke database (harus login)
Route::post('/misi/reset', [MisiController::class, 'reset']);
Route::post('/misi/{id}/selesai', [MisiController::class, 'selesai'])->whereNumber('id');

// admin: dashboard buku + CRUD berita/artikel/misi (semuanya lewat penjaga HanyaAdmin)
Route::middleware(HanyaAdmin::class)->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard']);
    Route::get('/pengguna', [AdminController::class, 'pengguna']);

    Route::post('/artikel', [AdminController::class, 'simpanKonten']);
    Route::put('/artikel/{id}', [AdminController::class, 'ubahKonten'])->whereNumber('id');
    Route::delete('/artikel/{id}', [AdminController::class, 'hapusKonten'])->whereNumber('id');

    Route::post('/misi', [AdminController::class, 'simpanMisi']);
    Route::put('/misi/{id}', [AdminController::class, 'ubahMisi'])->whereNumber('id');
    Route::delete('/misi/{id}', [AdminController::class, 'hapusMisi'])->whereNumber('id');
});