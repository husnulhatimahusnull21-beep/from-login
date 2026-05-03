<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman Login Utama
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Mahasiswa (Proteksi COOKIE)
Route::get('/mhs/dashboard', function() {
    return view('mhs_dashboard');
})->middleware('check.mhs.cookie');

// Dashboard Admin (Proteksi SESSION)
Route::get('/admin/dashboard', function() {
    return view('admin_dashboard');
})->middleware('auth');

// Redirect otomatis jika buka halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});