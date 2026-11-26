
<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\SiswaController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route Login, Register, dan Logout
Auth::routes();

// Route yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Route Halaman Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [DashboardController::class, 'index'])->name('home');

    // Route Resource Master Data
    Route::resource('kelas', KelasController::class)
        ->except(['show'])
        ->parameters(['kelas' => 'kelas']);

    Route::resource('siswa', SiswaController::class);

    Route::resource('guru', GuruController::class)
        ->except(['show']);

    Route::resource('mapel', MapelController::class)
        ->except(['show']);

    Route::resource('nilai', NilaiController::class)
        ->except(['show']);

});
