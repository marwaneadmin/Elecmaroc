<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfosController;
use App\Http\Controllers\AhzabController;
use App\Http\Controllers\ResultsController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\AuthController;





Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/infos', [InfosController::class, 'index'])->name('infos');
Route::get('/ahzab', [AhzabController::class, 'index'])->name('ahzab');
Route::get('/results', [ResultsController::class, 'index'])->name('results');
Route::get('/guide', [GuideController::class, 'index'])->name('guide');




Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
