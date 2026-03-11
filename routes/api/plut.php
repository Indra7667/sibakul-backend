<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResourceController\Plut\EventController;
use App\Http\Controllers\ResourceController\Plut\ServiceController;
use App\Http\Controllers\ResourceController\Plut\EventScheduleController;
use App\Http\Controllers\ResourceController\Plut\RoleController;
use App\Http\Controllers\ResourceController\Plut\UserRoleController;

Route::prefix('')->group(
    function () {
        Route::softDeletableResources([
            // Route::resources([
            'events' => EventController::class,
            'services' => ServiceController::class,
            'schedules' => EventScheduleController::class,
            'user-role' => UserRoleController::class,
            'roles'     => RoleController::class
        ]);

        // Route::get('events/schedules', [EventScheduleController::class, 'all']); // supplement
        // Route::resource('events.schedule', EventScheduleController::class)->shallow()->scoped()->withTrashed();
    }
)->middleware('auth:sanctum');
