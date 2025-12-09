<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowController;

// Halaman Login (Tamu)
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
});

// Halaman Dashboard & Admin (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Menu Manajemen
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');

    // Fitur Peminjaman
    Route::get('/my-books', [BorrowController::class, 'index'])->name('borrow.index');
    Route::post('/borrow', [BorrowController::class, 'store'])->name('borrow.store');
    Route::post('/return/{id}', [BorrowController::class, 'returnBook'])->name('borrow.return');
});