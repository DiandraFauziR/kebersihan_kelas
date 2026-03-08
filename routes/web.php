<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingPageController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTE (Guest)
|--------------------------------------------------------------------------
*/


Route::get('/', [LandingPageController::class, 'index']);

/*
|--------------------------------------------------------------------------
| AUTH ROUTE (Login Required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | ADMIN ONLY
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {
        Route::resource('admin', AdminController::class);
        Route::resource('kelas', KelasController::class);
        Route::resource('kriteria', KriteriaController::class);
    });


    /*
    |--------------------------------------------------------------------------
    | ADMIN + PENILAI
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,penilai')->group(function () {
        Route::resource('penilaian', PenilaianController::class);

        Route::get('/laporan/semua',
            [LaporanController::class, 'semua'])
            ->name('laporan.semua');

        Route::get('/laporan/kelas/{id}',
            [LaporanController::class, 'perKelas'])
            ->name('laporan.kelas');

        Route::get('/penilaian/{penilaian}',
            [PenilaianController::class, 'show'])
            ->name('penilaian.show');
    });


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';
