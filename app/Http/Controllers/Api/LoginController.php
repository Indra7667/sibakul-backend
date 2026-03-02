<?php

namespace App\Http\Controllers\Api;

use App\Common\Sanitation;
use App\Http\Controllers\Api\AuthController as Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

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
        try {
            $raw->validate([
                'username'      => ['required'],
                'password'      => ['required']
            ]);
        } catch (ValidationException $th) {
            $this->makeResponse(400, $th->getMessage());
            Log::error($th->getMessage());
        }

        if ($this->api_response['status'] === 100) {
            try {
                $sanitation = new Sanitation();
                $sanitation->sanitate('username', 'string', $raw->username, 64, false);
                // $sanitation->sanitate('password', 'string', $raw->password, 64, false);
                $req = $sanitation->toObject();
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                Log::error($th->getMessage());
            }
        }

        if ($this->api_response['status'] === 100) {
            try {
                if (Auth::attempt([
                    'username' => $req->username,
                    'password' => $raw->password,
                    fn(Builder $query) =>
                    $query->whereHas('employments', function ($q2) {
                        $q2
                            ->where('since', '<=', Carbon::now()->format('Y-m-d H:i:s'))
                            ->where('until', '>', Carbon::now()->format('Y-m-d H:i:s'));
                    })
                ])) {
                    $raw->session()->regenerate();
                    $this->makeResponse(200, 'login berhasil');
                } else {
                    $this->makeConfigurableResponse(401, 'warning', 'username atau password tidak ditemukan');
                }
            } catch (\Throwable $th) {
                $this->makeResponse(500, $th->getMessage());
            }
        }

        return response($this->api_response, $this->api_response['status']);
        // return $this->api_response;
    }
}
