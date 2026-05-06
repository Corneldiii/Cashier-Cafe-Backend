<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;


Route::get('/allMenus', [MenuController::class, 'index']);

// Order
Route::get('/countID',[OrderController::class,'index']);

// payyment and orders
Route::post('/payment/create', [PaymentController::class, 'createPayment']);
Route::post('/midtrans/webhook', [PaymentController::class, 'webhook']);
Route::post('/payment/addOrders', [PaymentController::class , 'addOrder']);