<?php

use App\Http\Controllers\WebController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\RechargeController;
use Illuminate\Support\Facades\Route;

// Pages web
Route::get('/', function() { return redirect('/login'); });
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/transfer', [TransferController::class, 'showTransfer'])->name('transfer');
Route::get('/history', [HistoryController::class, 'index'])->name('history');
Route::get('/recharge', [RechargeController::class, 'index']);
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

// API Routes
Route::post('/api/register', [AuthController::class, 'register']);
Route::post('/api/login', [AuthController::class, 'login']);
Route::post('/api/balance', [WebController::class, 'getBalance']);
Route::post('/api/transfer', [WebController::class, 'transfer']);
Route::get('/api/history/{phone}', [WebController::class, 'history']);
Route::post('/api/change-pin', [ProfileController::class, 'changePin']);
Route::post('/api/recharge', [RechargeController::class, 'recharge']);
Route::post('/api/logout', [AuthController::class, 'logout']);