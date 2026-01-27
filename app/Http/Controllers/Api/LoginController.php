<?php

namespace App\Http\Controllers\Api;

use App\Common\Sanitation;
use App\Http\Controllers\Api\AuthController as Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class LoginController extends Controller
{
    // public function login(Request $req)
    // {
    //     try {
    //         $req->validate([
    //             'as' => ['required', 'in:pegawai,ukm']
    //         ]);
    //         switch ($req->as) {
    //             case 'admin':
    //                 $this->ukm($req);
    //                 break;
    //             case 'pegawai':
    //                 $this->pegawai($req);
    //                 break;

    //             default:
    //                 $this->makeResponse(400, 'error caught');
    //                 break;
    //         }
    //     } catch (\Throwable $th) {
    //         $this->makeResponse(400, $th->getMessage());
    //     }
    //     return $this->api_response;
    // }

    public function ukm(Request $req): Response
    {
        $req->validate([
            'id_sibakul'    => ['required', 'min:8', 'max:10'],
            'password'      => ['required'],
            'remember'      => ['nullable']
        ]);

        try {
            if (Auth::attempt([]) || Auth::viaRemember()) {
                $req->session()->regenerate();
                $this->makeResponse(200, 'login berhasil');
            } else {
                $this->makeConfigurableResponse(401, 'warning', 'username atau password tidak ditemukan');
            }
        } catch (\Throwable $th) {
            $this->makeResponse(500, $th->getMessage());
        }
        return response($this->api_response, $this->api_response['status']);
    }

    public function pegawai(Request $raw): Response
    {
        $raw->validate([
            'username'      => ['required'],
            'password'      => ['required']
        ]);

        $sanitation = new Sanitation();
        $sanitation->sanitate('username', 'string', $raw->username, 64, false);
        // $sanitation->sanitate('password', 'string', $raw->password, 64, false);
        $req = $sanitation->toObject();

        try {

            if (Auth::attempt([
                'username' => $req->username,
                'password' => $raw->password,
                fn (Builder $query) => $query
                    ->whereNotNull(['employee_since','employee_until'])
                    ->where('employee_since', '<=',Carbon::now()->format('Y-m-d H:i:s'))
                    ->where('employee_until', '>', Carbon::now()->format('Y-m-d H:i:s')),
                ])) {
                $raw->session()->regenerate();
                $this->makeResponse(200, 'login berhasil');
            } else {
                $this->makeConfigurableResponse(401, 'warning', 'username atau password tidak ditemukan');
            }
        } catch (\Throwable $th) {
            $this->makeResponse(500, $th->getMessage());
        }

        return response($this->api_response, $this->api_response['status']);
        // return $this->api_response;
    }
}
