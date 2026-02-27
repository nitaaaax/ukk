<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.authsiswa');
})->name('login.user');

Route::get('/login-admin', function () {
    return view('auth.authadmin');
})->name('login.admin');

Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard-siswa', [SiswaDashboardController::class, 'index'])
        ->name('siswa.dashboard');
    Route::get('/dashboard-admin', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');
});


