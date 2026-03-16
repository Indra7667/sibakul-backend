<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\LoginController;

/**
 * https://laravel.com/docs/12.x/controllers#resource-controllers
 * https://laravel.com/docs/12.x/controllers#restful-nested-resources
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

Route::prefix('plut')->group(base_path('routes/api/plut.php'));
Route::prefix('masterdata')->group(base_path('routes/api/masterdata.php'));
Route::prefix('superadmin')->group(base_path('routes/api/superadmin.php'));

// Route::get('debug', function(Request $req){dd($req);});
