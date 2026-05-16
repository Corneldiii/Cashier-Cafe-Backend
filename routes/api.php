<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SellingController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\StorageController;


Route::post('/login', [AuthController::class, 'login']);

// Order

Route::middleware('auth:sanctum')->group(function () {
    // payyment and orders
    Route::middleware('role:owner,kasir')->group(function () {
        Route::get('/countID', [OrderController::class, 'index']);
        Route::get('/allMenus', [MenuController::class, 'index']);
        Route::post('/payment/create', [PaymentController::class, 'createPayment']);
        Route::post('/midtrans/webhook', [PaymentController::class, 'webhook']);
        Route::post('/payment/addOrders', [PaymentController::class, 'addOrder']);
        Route::post('/category', [MenuController::class, 'category']);

        // selling routes
        Route::get('/sellings/incomeDay', [SellingController::class, 'incomeDay']);
        Route::get('/sellings/totalOrder', [SellingController::class, 'totalOrder']);
        Route::get('/sellings/avgTrans', [SellingController::class, 'averageTrans']);
        Route::get('/sellings/trafficOrder', [SellingController::class, 'trafficOrder']);
        Route::get('/sellings/favMenu', [SellingController::class, 'FavMenu']);
    });

    Route::middleware('role:owner,kitchen,kasir')->group(function () {
        //Kitchen Routes
        Route::post('/kitchen/getorder', [KitchenController::class, 'searchOrder']);
        Route::get('/kitchen/getAllOrder', [KitchenController::class, 'index']);
        Route::patch('/kitchen/update /{orderCode}', [KitchenController::class, 'updateStatus']);
    });




    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::get('/storage/getAllData',[StorageController::class, 'getAllData']);
Route::get('/storage/totalItems',[StorageController::class, 'totalItems']);
Route::get('/storage/category',[StorageController::class, 'category']);
Route::get('/storage/restock',[StorageController::class, 'restockNeeded']);
Route::get('/storage/outStock',[StorageController::class, 'outOfStock']);
Route::post('/storage/{id}/add-stock', [StorageController::class, 'addStock']);
Route::post('/storage/{id}/use-stock', [StorageController::class, 'useStock']);
Route::get('/storage/{id}/history', [StorageController::class, 'history']);