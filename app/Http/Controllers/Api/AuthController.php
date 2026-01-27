<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Privilege\UserPrivilege;

class AuthController extends Controller
{
    public function getUser(Request $req){
        $user = $req->user()
            ->load('privileges')
            ->load('privileges.role');
        return $user;
    }

    public function logout(Request $req)
    {
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();
    }
}
