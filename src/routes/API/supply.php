<?php

use App\Http\Controllers\Supply\GetAllSuppliesForUserController;
use App\Http\Controllers\Supply\GetCUPSDataByMonthsController;
use App\Http\Controllers\Supply\GetCUPSDataCurrentWeekController;
use App\Http\Controllers\Supply\GetCUPSDataIntervalController;
use App\Http\Controllers\Supply\GetCUPSDataLastWeekController;
use App\Http\Controllers\Supply\GetCUPSDataSingleDayController;
use App\Http\Controllers\Supply\SetAsMainSupplyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| EDIS Routes
|--------------------------------------------------------------------------
*/

Route::get('/all', GetAllSuppliesForUserController::class);
Route::put('{supply}/main', SetAsMainSupplyController::class);


Route::get('/{supply}/data/{startDate}/{endDate}', GetCUPSDataIntervalController::class);
Route::get('/{supply}/data/{startDate}', GetCUPSDataSingleDayController::class);

Route::get('/{supply}/data/lastWeek/', GetCUPSDataLastWeekController::class);
Route::get('/{supply}/data/week/', GetCUPSDataCurrentWeekController::class);
Route::get('/{supply}/data/months/', GetCUPSDataByMonthsController::class);
Route::get('/{supply}/data/months/{year}', GetCUPSDataByMonthsController::class);

