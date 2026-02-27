<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ChatbotController;


Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/transaksi', function () {
    return view('transaksi');
})->name('transaksi');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi');

Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
Route::get('/chatbot/create', [ChatbotController::class, 'create'])->name('chatbot.create');
Route::post('/chatbot/store', [ChatbotController::class, 'store'])->name('chatbot.store');
Route::get('/chatbot/{id}/edit', [ChatbotController::class, 'edit'])->name('chatbot.edit');
Route::post('/chatbot/{id}/update', [ChatbotController::class, 'update'])->name('chatbot.update');
Route::get('/chatbot/{id}/delete', [ChatbotController::class, 'destroy'])->name('chatbot.delete');
Route::post('/api/chatbot/reply', [ChatbotController::class, 'reply']);

});

// Halaman Utama (Kasir & Riwayat)
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Halaman Khusus Produk
Route::get('/produk', function () {
    return view('produk.index');
})->name('produk.index');