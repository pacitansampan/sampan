<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/login-uid', [AuthController::class, 'loginWithUid']);


