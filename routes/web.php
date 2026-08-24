<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelatihanOnlineController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/pelatihan-publik', [PelatihanOnlineController::class, 'publicIndex'])->name('public.pelatihan');

Route::get('/pelatihan-publik/detail/{id}', [PelatihanOnlineController::class, 'showPublic'])->name('public.pelatihan.show');

Route::get('/about', function () {
    return view('public.about');
})->name('about');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    Route::resource('pelatihan', PelatihanOnlineController::class);

    Route::get('/pelatihan-pdf', [PelatihanOnlineController::class, 'exportPdf'])->name('pelatihan.pdf');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});