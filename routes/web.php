<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// Search buku
Route::get('/buku/search', [BukuController::class, 'search'])
     ->name('buku.search');

// Filter kategori
Route::get('/buku/kategori/{kategori}', [BukuController::class, 'filterKategori'])
     ->name('buku.kategori');

Route::post('/buku/bulk-delete', [BukuController::class, 'bulkDelete'])
     ->name('buku.bulk-delete');

Route::get('/buku/export', [BukuController::class, 'export'])
     ->name('buku.export');

// Resource route untuk Buku
Route::resource('buku', BukuController::class);

// Resource route untuk Anggota
Route::get('/anggota/export', [AnggotaController::class, 'export'])
    ->name('anggota.export');

Route::get('/anggota/search', [AnggotaController::class, 'search'])
    ->name('anggota.search');

Route::resource('anggota', AnggotaController::class);
