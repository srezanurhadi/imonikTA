<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CameraController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\ControllingController;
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

Route::get('/auth', [AuthController::class, 'index'])->name('login');
Route::get('/login-act', [AuthController::class, 'loginAct']);

Route::get('monitoring/exportExcel', [MonitoringController::class, 'exportExcel']);
Route::get('/camera/exportExcel', [CameraController::class, 'exportExcel']);

Route::group(['middleware' => 'auth'], function () {
    // monitoring
    Route::get('/', [MonitoringController::class, 'index']);
    Route::get('/getLatestMonitoring', [MonitoringController::class, 'getLatestMonitoring']);
    Route::get('/chart/{type}', [MonitoringController::class, 'chart']);
    
    // camera
    Route::get('/camera', [CameraController::class, 'index']);
    Route::get('/getLatestCamera', [CameraController::class, 'getLatestCamera']);

    // auth
    Route::get('/logout', [AuthController::class, 'logout']);
});