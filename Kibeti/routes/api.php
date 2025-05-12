<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/generate-referral-code', [AuthController::class, 'generateReferralCode']);
Route::middleware('auth:api')->group(function () {
    
    Route::get('/my-referral-code', [AuthController::class, 'getReferralCode']);

});