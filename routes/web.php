<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Baris ini secara otomatis membuat SEMUA rute yang diperlukan 
// (index, create, store, edit, update, destroy) dengan nama yang benar.
Route::resource('books', BookController::class);

// Jadikan halaman utama langsung mengarah ke daftar buku.
Route::get('/', [BookController::class, 'index']);