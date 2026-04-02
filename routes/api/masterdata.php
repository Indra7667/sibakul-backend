<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResourceController\MasterData\KemendagriCityController;
use App\Http\Controllers\ResourceController\MasterData\KemendagriProvinceController;
use App\Http\Controllers\ResourceController\MasterData\PrivilegeController;

Route::prefix('')->group(
    function () {
        // Route::softDeletableResources([
        //     // Route::resources([
        //     'Provinsi' => KemendagriProvinceController::class,
        //     'Kota' => KemendagriCityController::class
        // ]);

        // Route::get('events/schedules', [EventScheduleController::class, 'all']); // supplement
        Route::resource('provinsi', KemendagriProvinceController::class)->only('index', 'show');
        Route::resource('provinsi.kota', KemendagriCityController::class)->only('index', 'show')->shallow();
        Route::resource('privilege', PrivilegeController::class)->only('index', 'show');
    }
)->middleware('auth:sanctum');
