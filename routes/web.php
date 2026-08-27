<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LatihanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;

Route::get('greeting', [LatihanController::class, 'greeting'])->name('greeting');

Route::get('penjumlahan', [LatihanController::class, 'penjumlahan'])->name('penjumlahan');
Route::post('action-penjumlahan', [LatihanController::class, 'actionPenjumlahan'])->name('action-penjumlahan');

Route::get('pengurangan', [LatihanController::class, 'pengurangan'])->name('pengurangan');
Route::post('action-pengurangan', [LatihanController::class, 'actionPengurangan'])->name('action-pengurangan');

Route::get('pembagian', [LatihanController::class, 'pembagian'])->name('pembagian');
Route::post('action-pembagian', [LatihanController::class, 'actionPembagian'])->name('action-pembagian');

Route::get('perkalian', [LatihanController::class, 'perkalian'])->name('perkalian');
Route::post('action-perkalian', [LatihanController::class, 'actionPerkalian'])->name('action-perkalian');

// METHOD GET, POST, PUT, DELETE
// GET: MEMBACA, MELIHAT
// POST: MENAMBAH, MEMBUAT
// PUT: MENGUBAH, MENGEDIT
// DELETE: MENGHAPUS

// Resource : get, post, put, delete

Route::get('login',  [LoginController::class, 'login'])->name('login');
Route::post('action-login', [LoginController::class, 'actionLogin'])->name('action-login');

// Proteksi user dengan midleqware
Route::middleware('auth')->group(function(){
    Route::resource('user', UserController::class);
    Route::get('logout', [LoginController::class, 'logout'])->name('logout');
});

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// require __DIR__.'/auth.php';
