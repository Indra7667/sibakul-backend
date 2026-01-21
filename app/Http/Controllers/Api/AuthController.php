<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function getUser(Request $req){
        $user = $req->user()
        ->load('userRoles')
        ->load('userRoles.role')
        ->load('userRoles.userPrivilege')
        ->load('userRoles.userPrivilege.actions')
        ;
        // $privileges = $user->userPrivileges
        //                 ->load('actions')
        //                 ->load('privilege')
        //                 ->load('privilege.role')
        //                 ->groupBy('privilege.role.name');

        // $compact = compact('user', 'privileges');
        return $user;
        // return $compact;
    }

    public function logout(Request $req)
    {
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();
    }
}
