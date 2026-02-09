<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\LoginController;
use App\Http\Controllers\ResourceController\Blut\EventController;
use App\Http\Controllers\ResourceController\Blut\ServiceController;
use App\Http\Controllers\ResourceController\Blut\EventScheduleController;

Route::get('/user', [AuthController::class, 'getUser'])->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::prefix('login')
        ->controller(LoginController::class)
        ->group(function () {
            // Route::post('/',  'login');
            Route::post('pegawai',  'pegawai');
            Route::post('ukm',  'ukm');
        });
    Route::delete('logout', [AuthController::class, 'logout']);
});

Route::prefix('blut')->group(function () {
    Route::softDeletableResources([
        'events' => EventController::class,
        'services' => ServiceController::class,
        'event-schedule' => EventScheduleController::class,
    ]);
});
    // Route::get('debug', function(Request $req){dd($req);});
