<?php

namespace App\Http\Controllers\ResourceController\MasterData;
use App\Common\Sanitation;
use App\Http\Controllers\Controller;
use App\Models\masters\KemendagriDistrict;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class KemendagriDistrictController extends Controller
{
    private string $thisFile = "ResourceController.MasterData.KemendagriDistrictController";

    /**
     * Display a listing of the resource.
     */
    public function index(Request $raw, $provinsi)
    {
        $feature = "{$this->thisFile}.index";
        // return response($provinsi);

        try {
            $raw->validate([
                'search'    => ['nullable', 'string'],
                'show'      => ['nullable', 'numeric'],
                'paginate'  => ['nullable', 'boolean']
            ]);
        } catch (ValidationException $th) {
            $this->api_response['data'] = $raw->query();
            $this->makeResponse(400, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.validation");
        }

        // if ($this->api_response['status'] === 100) {
        //     $this->checkUser($feature, "viewAny");
        // }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'search',  type: 'str', value: $raw->search, allowNull: true);
                $req->sanitate(name: 'province',    type: 'int', value: $provinsi, allowNull: true);
                $req->sanitate(name: 'show',    type: 'int', value: $raw->show, allowNull: true, defaultValue: 8);
                $req->sanitate(name: 'paginate', type: 'boolean', value: $raw->paginate, allowNull: false, defaultValue: true);
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        if ($this->api_response['status'] === 100) {
            try {
                $items_raw = KemendagriDistrict::with('province');
                if (!empty($req->get('province'))) {
                    $items_raw = $items_raw->where('province_id', '=', $req->get('province'));
                }
                if (!empty($req->get('search'))) {
                    $items_raw = $items_raw->where('name', 'like', "%{$req->get('search')}%");
                }
                $this->api_response['data'] = $req->get('paginate') ? $items_raw->paginate($req->get('show')) : $items_raw->get();
                $this->makeResponse(200, 'data fetch success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res, $res['status']);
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
     * Store a newly created resource in storage.
     * the result ARE NOT included in the response
     */
    public function store(Request $raw)
    {
        $feature = "{$this->thisFile}.store";
        \abort(404);
    }

    /**
     * Display the specified resource.
     * includes related service data
     * uses view policy
     */
    public function show(string $id)
    {
        $feature = "{$this->thisFile}.show";

        try {
            $req = new Sanitation();
            $req->sanitate(name: 'id', type: 'int', value: $id, allowNull: false);
        } catch (\Throwable $th) {
            $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
            $this->log('error', $th->getMessage(), "{$feature}.sanitation");
        }

        // if ($this->api_response['status'] === 100) {
        //     $this->checkUser($feature, "view", KemendagriDistrict::findOrFail($req->get('id')));
        // }

        if ($this->api_response['status'] === 100) {
            try {
                $result = KemendagriDistrict::select('*')->with('province')->firstOrFail($req->get('id'));
                $this->api_response['data'] = $result;
                $this->makeResponse(200, 'data fetch success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res, $res['status']);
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
        \abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $feature = "{$this->thisFile}.destroy";
        \abort(404);
    }

    private function checkUser(string $feature, string $policy, ?KemendagriDistrict $item = null)
    {
        try {
            $policyCheck = empty($item) ?
                KemendagriDistrict::class :
                [KemendagriDistrict::class, $item];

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
