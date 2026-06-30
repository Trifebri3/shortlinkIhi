<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortLinkController;

// 1. ROUTE PUBLIK (Bisa diakses siapa saja)
Route::get('/login', function () {
    // Jika sudah login, jangan kasih ke halaman login lagi, lempar ke dashboard
    if (session('authenticated')) {
        return redirect('/');
    }
    return view('login');
})->name('login');

Route::post('/login', [ShortLinkController::class, 'login'])->name('login.post');

// 2. ROUTE TERPROTEKSI (Harus Login)
Route::middleware([\App\Http\Middleware\CheckIhiAuth::class])->group(function () {
    Route::get('/', [ShortLinkController::class, 'index'])->name('dashboard');
    Route::post('/generate', [ShortLinkController::class, 'store'])->name('link.store');
    Route::post('/logout', [ShortLinkController::class, 'logout'])->name('logout');
    Route::get('/export/links', [ShortLinkController::class, 'exportLinks'])->name('export.links');
    Route::get('/export/logs', [ShortLinkController::class, 'exportLogs'])->name('export.logs');
});

// 3. ROUTE REDIRECT (Paling bawah agar tidak bentrok)
Route::get('/{brand}/{slug}', [ShortLinkController::class, 'show']);
Route::delete('/delete/{id}', [ShortLinkController::class, 'destroy'])->name('link.destroy');


Route::get('/{brand}/{slug}', [ShortLinkController::class, 'redirectWithPrefix']);
Route::get('/{slug}', [ShortLinkController::class, 'redirectDirect']);
