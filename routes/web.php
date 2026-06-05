<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/cabinet', [AuthController::class, 'cabinet'])->name('cabinet')->middleware('auth');

Route::get('/application/create', [ApplicationController::class, 'applicationForm'])->name('create')->middleware('auth');
Route::post('/application/create', [ApplicationController::class, 'application'])->name('store')->middleware('auth');
Route::post('/application/review/{application}', [ApplicationController::class, 'review'])->name('review')->middleware('auth');
Route::post('/application/status/{application}', [ApplicationController::class, 'status'])->name('status')->middleware('auth');
