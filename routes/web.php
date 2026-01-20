<?php

use App\Http\Controllers\LichHopController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\PhongHopController;
use App\Http\Controllers\ProfileController;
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

    Route::resource('phong-hop', PhongHopController::class)->parameters([
        'phong-hop' => 'phongHop'
    ]);
    Route::resource('lich-hop', LichHopController::class)->parameters([
        'lich-hop' => 'lichHop'
    ]);
    Route::resource('nhan-vien', NhanVienController::class)->parameters([
        'nhan-vien' => 'nhanVien'
    ]);
});



require __DIR__ . '/auth.php';
