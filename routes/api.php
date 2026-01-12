<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\LoginController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('auth')
    ->group(function () {
        Route::prefix('login')
            ->controller(LoginController::class)
            ->group(function () {
                // Route::post('/',  'login');
                Route::post('pegawai',  'pegawai');
                Route::post('ukm',  'ukm');
            });
            Route::delete('logout', [AuthController::class, 'logout']);
    });

    // Route::get('debug', function(Request $req){dd($req);});
