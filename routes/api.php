<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PaymentController;


Route::get('/allMenus', [MenuController::class, 'index']);
Route::post('/payment/create', [PaymentController::class, 'createPayment']);
Route::post('/midtrans/webhook', [PaymentController::class, 'webhook']);