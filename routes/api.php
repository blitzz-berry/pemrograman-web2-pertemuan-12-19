<?php

use App\Http\Controllers\Api\BukuApiController;
use App\Http\Controllers\Api\MahasiswaApiController;
use Illuminate\Support\Facades\Route;

// Pertemuan 15: endpoint CRUD RESTful untuk katalog buku.
Route::apiResource('buku', BukuApiController::class);
Route::apiResource('mahasiswa', MahasiswaApiController::class);
