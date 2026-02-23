<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------|
| AUTH
|--------------------------------------------------------------------------|
*/
Route::get('/login', [AuthController::class, 'form']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------|
| ADMIN
|--------------------------------------------------------------------------|
*/
Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin/histori', [AdminController::class, 'histori']);

// Manajemen akun
Route::get('/admin/users', [AdminController::class, 'users']);
Route::get('/admin/users/create', [AdminController::class, 'createUser']);
Route::post('/admin/users', [AdminController::class, 'storeUser']);
Route::get('/admin/users/{id}/edit', [AdminController::class, 'editUser']);
Route::put('/admin/users/{id}', [AdminController::class, 'updateUser']);
Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser']);

// Aspirasi
Route::post('/admin/update-status/{id}', [AdminController::class, 'updateStatus']);
Route::post('/admin/komentar/{id}', [AdminController::class, 'komentarAdmin']);

/*
|--------------------------------------------------------------------------|
| SISWA
|--------------------------------------------------------------------------|
*/
Route::get('/siswa', [SiswaController::class, 'index']);
Route::get('/siswa/create', [SiswaController::class, 'create']);
Route::post('/siswa', [SiswaController::class, 'store']);
Route::post('/siswa/komentar/{id}', [SiswaController::class, 'komentarSiswa']);
