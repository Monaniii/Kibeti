<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;


// Public routes
Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require JWT authentication)
Route::middleware('auth:api')->group(function () {
    Route::post('/generate-referral-code', [AuthController::class, 'generateReferralCode']);
    Route::get('/my-referral-code', [AuthController::class, 'getReferralCode']);
    Route::get('/referrals', [ReferralController::class, 'index']);
    Route::post('/purchase', [PurchaseController::class, 'purchase']);
    Route::get('/report/earnings', [ReportController::class, 'generateEarningsReport']);
    Route::get('/wallet', [WalletController::class, 'index']);
});