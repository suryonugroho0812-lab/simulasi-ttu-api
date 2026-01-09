<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TestController;
use App\Http\Controllers\Api\SimulasiTtuController;


Route::post('/simulasi-ttu', [SimulasiTtuController::class, 'hitung']);
Route::post('/simulasi-ttu/pencairan', [SimulasiTtuController::class, 'hitungPencairan']);