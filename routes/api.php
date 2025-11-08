<?php

use App\Http\Controllers\Api\PasienApi;
use App\Http\Controllers\Api\SesiInfusApi;
use App\Http\Controllers\Api\UserApi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [UserApi::class, 'loginApi']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/data-pasien', [PasienApi::class, 'index']);
    Route::post('/sesi-infus', [SesiInfusApi::class, 'store']);
});