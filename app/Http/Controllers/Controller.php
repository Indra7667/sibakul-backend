<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    /**
     * default api response
     * @var array
     */
    protected $api_response = [
        'status'    => 100, // 100 = continue
        'toast'     => "error",
        'data'      => null,
        'query'     => null,
        'message'   => "unexpected error occured"
    ];

    /**
     * Change the response attribute of this class
     * Based on response status
     * @param int $status of the response, any number other than 200, 400, and 500 will return question mark
     * @param string $message of the response, make sure the message is clear for user and developers
     * @return void
     */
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
                $this->api_response['message'] = $message ?? "unexpected client error occured";
                break;
            case 500:
                $this->api_response['toast'] = "error";
                $this->api_response['message'] = $message ?? "unexpected server error occured";
                break;
            default:
                $this->api_response['toast'] = "question";
                $this->api_response['message'] = $message ?? "unexpected error occured";
                break;
        }
    }

    /**
     * Change the response attribute of this class
     * with configurable status, toast, and message
     * @param int $status of the response, accept any number
     * @param string $toast color of the response, usually primary, secondary, success, danger, error, info, warning
     * @param string $message of the response, any string
     * @return void
     */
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

    /**
     * logs anything to laravel's logfile
     * @link https://laravel.com/docs/12.x/logging#writing-log-messages
     * @param string $type of the log
     * @param string $message of the log, please avoid any personal data
     * @param string $position of the error, be it url, routename, or function
     * @return void
     */
    protected function log(string $type = 'error', string $message = "unexpected error occured", string $position = "unknown")
    {
        $write = "[{$position}] [user:" . (Auth::user()->id ?? 0) . "." . (Auth::user()->username ?? 'nousername') . "] {$message}";
        switch ($type) {
            case "info":
                log::info($write);
                break;
            case 'alert':
                Log::alert($write);
                break;
            case 'emergency':
                Log::emergency($write);
                break;
            case 'critical':
                Log::critical($write);
                break;
            case 'error':
                # fallthrough...
            default:
                # code...
                    Log::error($write);
                break;
        }
    }
}
