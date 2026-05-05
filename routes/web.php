<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FileController;

Route::get('/', fn() => view('accueil'))->name('accueil');
Route::get('/propos', fn() => view('propos'))->name('propos');
Route::get('/dashboard', [FileController::class, 'index'] )->name('dashboard')->middleware('auth');
Route::get('/upload', [FileController::class, 'ShowUpload'])->name('upload')->middleware('auth');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.make');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.make');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('/upload', [FileController::class, 'storeFile'])->name('store.file')->middleware('auth');

