<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::post('/change-pin', [ProfileController::class, 'changePin']);