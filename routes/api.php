<?php

use App\Http\Controllers\AuthController;

Route::post('/send-otp', [AuthController::class, 'sendOtp']);

Route::post('/register', [AuthController::class, 'register']);

// login
Route::post('/login/send-otp', [AuthController::class, 'loginSendOtp']);
Route::post('/login/verify-otp', [AuthController::class, 'loginVerifyOtp']);
