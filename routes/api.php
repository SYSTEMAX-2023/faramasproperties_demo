<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ChartController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('json',[HomeController::class, 'json'])->name('json');
Route::post('custom',[HomeController::class, 'custom'])->name('json');


Route::POST('sales_chart',[ChartController::class, 'sales_chart'])->name('sales_chart');
Route::POST('charts',[ChartController::class, 'charts'])->name('charts');
Route::GET('charts',[ChartController::class, 'charts'])->name('charts-GET');
Route::GET('reminder',[HomeController::class, 'reminder'])->name('reminder');
Route::GET('cron_test',[HomeController::class, 'cron_test'])->name('cron_test');
