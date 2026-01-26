<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return view('welcome');
    return response(null, 403);
});

// Route::get('test', function(){
//     DB::enableQueryLog();
//     $user = User::where('id', 1)->first();
//     dd(DB::getQueryLog());
//     // dd($user->first()->toArray());

// });
