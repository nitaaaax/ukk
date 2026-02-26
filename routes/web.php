<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaDashboardController;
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
    return view('auth.loginuser');
})->name('login.user');

Route::get('/login-admin', function () {
    return view('auth.loginadmin');
})->name('login.admin');

Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard-siswa', [SiswaDashboardController::class, 'index'])
        ->name('dashboard.siswa');
});


