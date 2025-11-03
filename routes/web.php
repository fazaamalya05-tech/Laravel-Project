<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\http\Controllers\Beranda::class, 'index']) ->name('beranda');

//admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
});

Route::get('/datadiri', [App\http\Controllers\DataDiri::class, 'index']) ->name('datadiri');
Route::resource('aktivitas', App\http\Controllers\AktivitasController::class) ->names([
'index' => 'aktivitas',
'create' => 'aktivitas.create',
'store' => 'aktivitas.store',
'edit' => 'aktivitas.edit',
'update' => 'aktivitas.update',
'destroy' => 'aktivitas.destroy',
]);

Route::get('/kontak', [App\http\Controllers\Kontak::class, 'index']) ->name('kontak');
Route::get('/kontak/kirim', [App\http\Controllers\Kontak::class, 'kirim']) ->name('kontak.kirim');