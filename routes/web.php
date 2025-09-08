<?php

use App\Http\Controllers\StoreManagement\CorporateStoreController;
use App\Http\Controllers\StoreManagement\CorporateStoreReportController;
use App\Http\Controllers\StoreManagement\FranchiseFormController;
use App\Http\Controllers\StoreManagement\OwnerController;
use App\Http\Controllers\StoreManagement\StoreController;
use App\Http\Controllers\StoreManagement\StoreReportController;
use App\Models\crews;
use App\Models\pettyCash;
use App\Models\EmpanadaTransaction;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('uploade', function () {
    return view('uploade');
});

Route::get('logout', 'App\Http\Controllers\Auth\LoginController@logout');


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



Route::prefix('inventory')->namespace('App\Http\Controllers\Inventory')->group(function () {
    Route::resource('device-profiling', 'DeviceProfilingController');
    Route::resource('device-indication', 'DeviceIndicationController');
    Route::resource('device-deployment', 'DeviceDeploymentController');
    Route::resource('device-transfer', 'DeviceTransferController');
    Route::resource('recalibration-parameter', 'RecalibrationParameterController');
    Route::resource('recalibration-request', 'RecalibrationRequestController');
});


Route::prefix('transaction')->namespace('App\Http\Controllers\Transaction')->group(function () {
    Route::resource('dispatch', 'DispatchController');
     Route::resource('return', 'ReturnController');
    Route::resource('billing', 'BillingController');
});

Route::prefix('payor')->namespace('App\Http\Controllers\Payor')->group(function () {
    Route::resource('payor-profiling', 'PayorProfilingController');
    Route::resource('service-rate-profiling', 'ServiceRateProfilingController');
});


Route::prefix('clinic')->namespace('App\Http\Controllers\Clinic')->group(function () {
    Route::resource('clinics', 'ClinicController');
    Route::resource('branches', 'BranchesController');
});

Route::prefix('profiling')->namespace('App\Http\Controllers\Profiling')->group(function () {
    Route::resource('user-profiling', 'UserProfilingController');
    Route::resource('bank-profiling', 'BankProfilingController');
});

Route::prefix('reports-monitoring')->namespace('App\Http\Controllers\ReportMonitoring')->group(function () {
    Route::resource('reports', 'ReportsController');
    Route::resource('device-monitoring', 'DeviceMonitoringController');
});


// Route::prefix('profile')->namespace('App\Http\Controllers\Profile')->group(function () {
//     Route::resource('my-profile', 'MyProfileController');
//     Route::resource('change-passowrd', 'ChangePasswordController');
// });

// Route::prefix('myaccounts')->namespace('App\Http\Controllers\Myaccount')->group(function () {
//     Route::resource('myprofile', 'MyprofileController');
// });

Route::prefix('myaccounts')->namespace('App\Http\Controllers\Myaccount')->group(function () {
    Route::resource('myprofile', 'MyprofileController');
});
// Route::get('/device-profiling', function () {
//     return view('inventory.index');
// });
