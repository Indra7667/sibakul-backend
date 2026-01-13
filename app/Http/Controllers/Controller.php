<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
    protected $api_response = [
        'status'    => 500,
        'toast'   => "error",
        'message'   => "unexpected error occured"
    ];

    protected function makeResponse(int $status = 500, string $message)
    {
        $this->api_response['status'] = $status;
        switch ($status) {
            case 200:
                $this->api_response['toast'] = "success";
                $this->api_response['toast'] = $message ?? "Success";
                break;
            case 400:
                $this->api_response['toast'] = "warning";
                $this->api_response['toast'] = $message ?? "unexpected error occured";
                break;
            case 500:
                #fallthrough
            default:
                $this->api_response['toast'] = "error";
                $this->api_response['toast'] = $message ?? "unexpected error occured";
                break;
        }
    }
}
