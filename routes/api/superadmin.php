<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResourceController\Superadmin\UserEmploymentController;
use App\Http\Controllers\ResourceController\Superadmin\UserController;
use App\Http\Controllers\ResourceController\Superadmin\UserPrivilegeController;

Route::prefix('')->group(
    function () {
        Route::softDeletableResources([
            // Route::resources([
            'user'              => UserController::class,
            'user-employment'   => UserEmploymentController::class,
            // 'user-privilege'    => UserPrivilegeController::class
        ]);

        // Route::get('events/schedules', [EventScheduleController::class, 'all']); // supplement
        // Route::resource('events.schedule', EventScheduleController::class)->shallow()->scoped()->withTrashed();
        Route::resource('user.privilege', UserPrivilegeController::class)->shallow()->scoped()->withTrashed();
    }
)->middleware('auth:sanctum');
