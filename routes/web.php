<?php

use Illuminate\Support\Facades\Route;
// use Carbon\Carbon;
// use App\Models\User;
use App\Models\Privilege\MstRole;

Route::get('/', function () {
    // return view('welcome');
    return response(null, 403);
});

// Route::get('test', function () {
//     DB::enableQueryLog();
//     $user = User::where('id', 1)
//         ->whereNotNull(['employee_since', 'employee_until'])
//         ->where('employee_since', '<=', Carbon::now()->format('Y-m-d H:i:s'))
//         ->where('employee_until', '>', Carbon::now()->format('Y-m-d H:i:s'))
//         ->with(['privileges','privileges.pivot.actions'])
//         ->first();
//     dd(DB::getQueryLog(), $user);
//     // dd($user->first()->toArray());
// });

// Route::get('test', function(){
//         $a = MstRole::select(['id', 'name'])->get();
//         $DEV = $a->where('name', '=', 'developer')->pluck('id')->first();
//         $SPA = $a->where('name', '=', 'superadmin')->pluck('id')->first();
//         $EXT = $a->where('name', '=', 'eksekutif')->pluck('id')->first();
//         $MKH = $a->where('name', '=', 'kurator markethub')->pluck('id')->first();
//         $PKG = $a->where('name', '=', 'kurator PKGYIA')->pluck('id')->first();
//         $KEX = $a->where('name', '=', 'Kurator Ekspor')->pluck('id')->first();
//         $AFO = $a->where('name', '=', 'Admin Free Ongkir')->pluck('id')->first();
//         $CSV = $a->where('name', '=', 'olah data umkm')->pluck('id')->first();
//         $BLT = $a->where('name', '=', 'BLUT')->pluck('id')->first();
//         $ADM = $a->where('name', '=', 'Administratif')->pluck('id')->first();
//         $FTP = $a->where('name', '=', 'Foto Produk')->pluck('id')->first();
//         dd(get_defined_vars());
// });
