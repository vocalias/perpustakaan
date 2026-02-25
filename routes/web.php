<?php

use App\Http\Controllers\admin\AdminTransaction;
use App\Http\Controllers\AnggotaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return redirect()->route('login');
});

// REGISTER
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// LOGIN
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');

// LOGOUT
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {


// =======================
// DASHBOARD
// =======================

// Dashboard ADMIN
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Dashboard SISWA
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])
        ->name('siswa.dashboard');
    //KELOLA BUKU
    Route::get('/admin/buku', [BukuController::class, 'index'])
        ->name('admin.buku.index');

    Route::get('/admin/buku/tambah', [BukuController::class, 'create'])
        ->name('admin.buku.create');

    Route::post('/admin/buku/simpan', [BukuController::class, 'store'])
        ->name('admin.buku.store');

    Route::get('/admin/buku/edit/{book}', [BukuController::class, 'edit'])
        ->name('admin.buku.edit');

    Route::put('/admin/buku/update/{book}', [BukuController::class, 'update'])
        ->name('admin.buku.update');

    Route::delete('/admin/buku/hapus/{book}', [BukuController::class, 'destroy'])
        ->name('admin.buku.destroy');

    Route::get('/admin/transaksi', [AdminTransaction::class, 'index'])
    ->name('admin.transaksi.index');

Route::get('/admin/transaction/{id}/edit', [AdminTransaction::class, 'edit'])
    ->name('admin.transaction.edit');

// Gunakan nama 'updateStatus' agar sesuai dengan fungsi di Controller Anda
Route::put('/admin/transaction/{id}', [AdminTransaction::class, 'updateStatus'])
    ->name('admin.transaction.updateStatus');

Route::delete('/admin/transaction/{id}', [AdminTransaction::class, 'destroy'])
    ->name('admin.transaction.destroy');

   Route::get('/siswa/peminjaman', [TransactionController::class, 'index'])
    ->name('siswa.peminjaman');

    Route::post('/siswa/peminjaman', [TransactionController::class, 'store'])
        ->name('siswa.peminjaman.store');

    Route::get('/siswa/pengembalian', [TransactionController::class, 'pengembalian'])
        ->name('siswa.pengembalian');

    Route::post('/siswa/pengembalian/{id}', [TransactionController::class,'returnBook'])
        ->name('siswa.return');

       Route::get('/siswa/history', [TransactionController::class,'history'])
     ->name('siswa.history');

     


    });

