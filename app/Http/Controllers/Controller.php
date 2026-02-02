<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
    protected $api_response = [
        'status'    => 100, // 100 = continue
        'toast'     => "error",
        'data'      => null,
        'message'   => "unexpected error occured"
    ];

    protected function makeResponse(int $status = 500, string $message)
    {
        $maxlen = config('custom.error_max_length', 32);
        $message = \strlen($message) < $maxlen ?
            $message :
            substr($message, 0, $maxlen - 3) . "...";

        $this->api_response['status'] = $status;
        switch ($status) {
            case 200:
                $this->api_response['toast'] = "success";
                $this->api_response['message'] = $message ?? "Success";
                break;
            case 400:
                $this->api_response['toast'] = "warning";
                $this->api_response['message'] = $message ?? "unexpected error occured";
                break;
            case 500:
                $this->api_response['toast'] = "error";
                $this->api_response['message'] = $message ?? "unexpected error occured";
                break;
            default:
                $this->api_response['toast'] = "question";
                $this->api_response['message'] = $message ?? "unexpected error occured";
                break;
        }
    }

    protected function makeConfigurableResponse(int $status, string $toast, string $message)
    {
        $maxlen = config('custom.error_max_length', 32);
        $message = \strlen($message) < $maxlen ?
            $message :
            substr($message, 0, $maxlen - 3) . "...";

        $this->api_response['status'] = $status ?? 500;
        $this->api_response['toast'] = $toast ?? "error";
        $this->api_response['message'] = $message ?? "unexpected error occured";
    }
}
