<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\SpdController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/spds', [SpdController::class, 'index'])->name('spds.index');
    Route::get('/spds/create', [SpdController::class, 'create'])->name('spds.create');
    Route::post('/spds', [SpdController::class, 'store'])->name('spds.store');
    Route::get('/spds/{spd}', [SpdController::class, 'show'])->name('spds.show');
    Route::get('/spds/{spd}/export', [SpdController::class, 'export'])->name('spds.export');

    Route::get('/qr', [QrCodeController::class, 'index'])->name('qr.index');
    Route::post('/qr/download', [QrCodeController::class, 'download'])->name('qr.download');
});

require __DIR__.'/auth.php';
