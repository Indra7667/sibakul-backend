<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('test', function(){
//     DB::enableQueryLog();
//     $user = User::where('id', 1)->first();
//     dd(DB::getQueryLog());
//     // dd($user->first()->toArray());

// });
