<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/', function () {
    return redirect()->route('student.dashboard');
});

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard Admin

Route::get('/admin/dashboard', fn() => view('pages.admin.dashboard.index'))->name('admin.dashboard');


// Dashboard User
Route::middleware(['auth:pelajar'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('student.dashboard');
});

Route::get('/user/dashboard', fn() => view('pages.user.dashboard.index'))->name('user.dashboard');
Route::get('/user/announcement', fn() => view('pages.user.announcement.index'))->name('user.pengumuman');
