<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SayurController;
use App\Http\Controllers\BuahController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/sayur/dashboard', [SayurController::class, 'dashboard']); // Buat User
Route::get('/sayur/listing', [SayurController::class, 'listing']);     // Buat Admin
Route::get('/sayur/tambah', [SayurController::class, 'create']);       // Form Input
Route::post('/sayur/simpan', [SayurController::class, 'store']);       // Aksi Simpan
Route::get('/sayur/hapus/{id}', [SayurController::class, 'destroy']);  // Aksi Hapus

Route::get('/buah/dashboard', [BuahController::class, 'dashboard']); // Buat User
Route::get('/buah/listing', [BuahController::class, 'listing']);     // Buat Admin
Route::get('/buah/tambah', [BuahController::class, 'create']);       // Form Input
Route::post('/buah/simpan', [BuahController::class, 'store']);       // Aksi Simpan
Route::get('/buah/hapus/{id}', [BuahController::class, 'destroy']);  // Aksi Hapus


