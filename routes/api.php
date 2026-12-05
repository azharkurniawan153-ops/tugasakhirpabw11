<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DestinasiController;
use App\Http\Controllers\Api\UlasanController;
use Illuminate\Support\Facades\Route;

// ---------- Publik (tanpa token) ----------
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/destinasi', [DestinasiController::class, 'index']);
Route::get('/destinasi/{id}', [DestinasiController::class, 'show']);
Route::get('/destinasi/{id}/gambar', [DestinasiController::class, 'gambar']);
Route::get('/destinasi/{id}/brosur', [DestinasiController::class, 'brosur']);
Route::get('/destinasi/{id}/ulasan', [UlasanController::class, 'index']);
Route::get('/ulasan/{id}', [UlasanController::class, 'show']);

// ---------- Wajib membawa token (auth:sanctum) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::post('/destinasi', [DestinasiController::class, 'store']);
    Route::patch('/destinasi/{id}', [DestinasiController::class, 'update']);
    Route::delete('/destinasi/{id}', [DestinasiController::class, 'destroy']);

    Route::post('/destinasi/{id}/ulasan', [UlasanController::class, 'store']);
    Route::patch('/ulasan/{id}', [UlasanController::class, 'update']);
    Route::delete('/ulasan/{id}', [UlasanController::class, 'destroy']);
});
