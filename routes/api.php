<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\LoginController;
use App\Http\Controllers\ResourceController\Blut\EventController;
use App\Http\Controllers\ResourceController\Blut\ServiceController;
use App\Http\Controllers\ResourceController\Blut\EventScheduleController;

/**
 * https://laravel.com/docs/12.x/controllers#resource-controllers
 * https://laravel.com/docs/12.x/controllers#restful-nested-resources
 * https://laravel.com/docs/12.x/controllers#restful-supplementing-resource-controllers
 */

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
        'schedules' => EventScheduleController::class,
    ]);

    // Route::get('events/schedules', [EventScheduleController::class, 'all']); // supplement
    // Route::resource('events.schedule', EventScheduleController::class)->shallow()->scoped()->withTrashed();
});
    // Route::get('debug', function(Request $req){dd($req);});
