<?php

use Illuminate\Support\Facades\Route;
// use Carbon\Carbon;
// use App\Models\User;

Route::get('/', function () {
    // return view('welcome');
    return response(null, 403);
});

// Route::get('test', function(){
//     DB::enableQueryLog();
//     $user = User::where('id', 1)
//                     ->whereNotNull(['pegawai_since','pegawai_until'])
//                     ->where('pegawai_since', '<=',Carbon::now()->format('Y-m-d H:i:s'))
//                     ->where('pegawai_until', '>', Carbon::now()->format('Y-m-d H:i:s'))
//                     ->first();
//     dd(DB::getQueryLog(), $user);
//     // dd($user->first()->toArray());

// });
