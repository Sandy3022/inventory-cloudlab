<?php

use App\Http\Controllers\Concern\ConcernController;
use App\Http\Controllers\ItemManagement\PackageController;
use App\Http\Controllers\Orders\PaymentValidationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreManagement\StoreController;
use App\Http\Controllers\StoreManagement\StoreControllerOld;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post("franchise", [StoreController::class, 'franchise']);

Route::get("list", [StoreControllerOld::class, 'list']);


Route::post("paymentValidation", [PaymentValidationController::class, 'paymentValidation']);


Route::post("getKit", [PackageController::class, 'getKit']);
Route::post("getList", [PackageController::class, 'getList']);

Route::post("addConcern", [ConcernController::class, 'addConcern']);
Route::post("addPOS", [StoreControllerOld::class, 'addPOS']);


Route::post("gcashSuccess", [StoreControllerOld::class, 'gcashSuccess']);
