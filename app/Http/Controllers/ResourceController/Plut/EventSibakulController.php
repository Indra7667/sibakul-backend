<?php

namespace App\Http\Controllers\ResourceController\Plut;

use App\Common\Sanitation;
use App\Http\Controllers\Controller;
use App\Models\Plut\PlutEventSibakul;
use App\Models\Plut\PlutEventSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class EventSibakulController extends Controller
{
    private string $thisFile = "ResourceController.Plut.EventSibakulController";

    /**
     * Display a listing of the resource.
     */
    public function index(Request $raw)
    {
        $feature = "{$this->thisFile}.index";

        $res = $this->api_response;
        return response($res);
    }

    /**
     * Show *the form* for creating a new resource.
     * not needed for api
     * should return view
     */
    public function create(Request $raw)
    {
        $feature = "{$this->thisFile}.create";
        \abort(404);
    }

    /**
     * Store a newly created resource in database
     */
    public function store(Request $raw)
    {
        $feature = "{$this->thisFile}.store";

        $res = $this->api_response;
        return response($res);
    }

    /**
     * Display the specified resource.
     * includes related service data
     * uses view policy
     */
    public function show(string $id)
    {
        $feature = "{$this->thisFile}.show";

        $res = $this->api_response;
        return response($res);
    }

    /**
     * Show *the form* for editing the specified resource.
     * does not include related service data
     * uses update policy
     * not needed for api
     * should return view
     */
    public function edit(string $id)
    {
        $feature = "{$this->thisFile}.edit";

        \abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $raw, string $id)
    {
        $feature = "{$this->thisFile}.update";

        $res = $this->api_response;
        return response($res);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $feature = "{$this->thisFile}.destroy";

        $res = $this->api_response;
        return response($res);
    }

    private function checkUser(string $feature, string $policy, ?PlutEventSibakul $item = null)
    {
        try {
            $policyCheck = empty($item) ?
                PlutEventSibakul::class :
                [PlutEventSibakul::class, $item];

            if (empty(request()->user())) {
                $this->makeConfigurableResponse(401, 'error', "user not found, please make sure you're logged in");
                $this->log('alert', "guest access to $feature", "{$feature}.gate");
            } elseif (request()->user()->cannot($policy, $policyCheck)) {
                // abort(403);
                $this->makeConfigurableResponse(403, 'error', "access to $feature denied");
                $this->log('alert', "access to $feature denied", "{$feature}.gate");
            }
        } catch (\Throwable $th) {
            $this->makeResponse(500, "Server Error: {$th->getMessage()}");
            $this->log('error', $th->getMessage(), "{$feature}.gate");
        }
    }
}
