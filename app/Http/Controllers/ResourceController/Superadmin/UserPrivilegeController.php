<?php

namespace App\Http\Controllers\ResourceController\Superadmin;

use App\Common\Sanitation;
use App\Http\Controllers\Controller;
use App\Models\UserPrivilege;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class UserPrivilegeController extends Controller
{
    private string $thisFile = "ResourceController.Superadmin.UserPrivilegeController";

    /**
     * Display a listing of the resource.
     */
    public function index(Request $raw, $user)
    {
        $feature = "{$this->thisFile}.index";

        try {
            $raw->validate([
                'search'    => ['nullable', 'string'],
                'show'      => ['nullable', 'numeric'],
                'paginate'  => ['nullable', 'boolean'],
            ]);
        } catch (ValidationException $th) {
            $this->api_response['data'] = $raw->query();
            $this->makeResponse(400, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.validation");
        }

        if ($this->api_response['status'] === 100) {
            $this->checkUser($feature, "viewAny");
        }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'search',  type: 'str', value: $raw->search, allowNull: true);
                $req->sanitate(name: 'show',    type: 'int', value: $raw->show, allowNull: true, defaultValue: 8);
                $req->sanitate(name: 'paginate', type: 'boolean', value: $raw->paginate, allowNull: false, defaultValue: true);
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        if ($this->api_response['status'] === 100) {
            try {
                // $items_raw = UserPrivilege::whereHas('user')
                //     ->with('user', function ($q) {
                //         $q->select('id', 'name', 'created_at', 'updated_at');
                //     })
                //     ->with('city')
                //     ->with('city.province');
                $items_raw = User::select('id', 'name', 'created_at', 'updated_at')
                ->with('privileges');
                if(!empty($user)){
                    $items_raw = $items_raw->where('id', $user);
                }
                if (!empty($req->get('search'))) {
                    // $items_raw = $items_raw
                    //     ->where(function ($q) use ($req) {
                    //         $q->where('name', 'like', "%{$req->get('search')}%")
                    //             ->orWhere('description', 'like', "%{$req->get('search')}%")
                    //             ->orWhereHas('service', function ($q2) use ($req) {
                    //                 $q2->where('name', 'like', "%{$req->get('search')}%")
                    //                     ->orWhere('description', 'like', "%{$req->get('search')}%");
                    //             });
                    //     });
                }
                $this->api_response['data'] = $req->get('paginate') ? $items_raw->paginate($req->get('show')) : $items_raw->get();
                $this->makeResponse(200, 'data fetch success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res);
    }

    /**
     * Show *the form* for creating a new resource.
     * not needed for api
     * should return view
     */
    public function create(Request $raw, $user)
    {
        $feature = "{$this->thisFile}.create";
        \abort(404);
    }

    /**
     * Store a newly created resource in storage.
     * the result ARE NOT included in the response
     */
    public function store(Request $raw, $user)
    {
        $feature = "{$this->thisFile}.store";

        try {
            $raw->validate([
                'user'          => ['required', 'numeric'],
                'kota'          => ['required', 'numeric'],
                'sejak'         => ['required', 'date'],
                'sampai'        => ['required', 'date', 'after:waktu_mulai'],
                'akses_provinsi' => ['nullable', 'date'],
                'deskripsi'     => ['nullable', 'string']
            ]);
        } catch (ValidationException $th) {
            $this->api_response['query'] = $raw->query();
            $this->makeResponse(400, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.validation");
        }

        if ($this->api_response['status'] === 100) {
            $this->checkUser($feature, "create");
        }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'user_id',         type: 'int', value: $raw->user,         allowNull: false);
                $req->sanitate(name: 'city_id',         type: 'int', value: $raw->kota,         allowNull: false);
                $req->sanitate(name: 'since',           type: 'date', value: $raw->sejak,        allowNull: false);
                $req->sanitate(name: 'until',           type: 'date', value: $raw->sampai,       allowNull: false);
                $req->sanitate(name: 'is_province',     type: 'str', value: $raw->akses_provinsi, allowNull: true);
                $req->sanitate(name: 'description',     type: 'str', value: $raw->deskripsi,    allowNull: true);
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        if ($this->api_response['status'] === 100) {
            try {
                UserPrivilege::insert([
                    "user_id"           => $req->get('user_id'),
                    "city_id"           => $req->get('city_id'),
                    "since"             => $req->get('since'),
                    "until"             => $req->get('until'),
                    "is_province"       => $req->get('is_province'),
                    "description"       => $req->get('description'),
                    "created_by"        => Auth::user()->id
                ]);
                $this->makeResponse(200, 'data store success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res);
    }

    /**
     * Display the specified resource.
     * includes related service data
     * uses view policy
     */
    public function show($privilege)
    {
        $feature = "{$this->thisFile}.show";

        try {
            $req = new Sanitation();
            $req->sanitate(name: 'id', type: 'int', value: $privilege, allowNull: false);
        } catch (\Throwable $th) {
            $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
            $this->log('error', $th->getMessage(), "{$feature}.sanitation");
        }

        if ($this->api_response['status'] === 100) {
            $this->checkUser($feature, "view", UserPrivilege::findOrFail($req->get('id')));
        }

        if ($this->api_response['status'] === 100) {
            try {
                $result = UserPrivilege::select('*')->with('service')->firstOrFail($req->get('id'));
                $this->api_response['data'] = $result;
                $this->makeResponse(200, 'data fetch success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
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
    public function edit(string $privilege)
    {
        $feature = "{$this->thisFile}.edit";
        \abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $raw, $privilege)
    {
        $feature = "{$this->thisFile}.update";

        try {
            $raw->validate([
                'user'          => ['required', 'numeric'],
                'kota'          => ['required', 'numeric'],
                'sejak'         => ['required', 'date'],
                'sampai'        => ['required', 'date', 'after:waktu_mulai'],
                'akses_provinsi' => ['nullable', 'date'],
                'deskripsi'     => ['nullable', 'string']
            ]);
        } catch (ValidationException $th) {
            $this->api_response['query'] = $raw->query();
            $this->makeResponse(400, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.validation");
        }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'id',              type: 'int', value: $privilege,                allowNull: false);
                $req->sanitate(name: 'user_id',         type: 'int', value: $raw->user,         allowNull: false);
                $req->sanitate(name: 'city_id',         type: 'int', value: $raw->kota,         allowNull: false);
                $req->sanitate(name: 'since',           type: 'date', value: $raw->sejak,        allowNull: false);
                $req->sanitate(name: 'until',           type: 'date', value: $raw->sampai,       allowNull: false);
                $req->sanitate(name: 'is_province',     type: 'str', value: $raw->akses_provinsi, allowNull: true);
                $req->sanitate(name: 'description',     type: 'str', value: $raw->deskripsi,    allowNull: true);
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        if ($this->api_response['status'] === 100) {
            $this->checkUser($feature, "update", UserPrivilege::findOrFail($req->get('id')));
        }

        if ($this->api_response['status'] === 100 && !empty(Auth::user()->id)) {
            try {
                $newItem = UserPrivilege::findOrFail($req->get('id'))
                    ->update([
                        "user_id"           => $req->get('user_id'),
                        "city_id"           => $req->get('city_id'),
                        "since"             => $req->get('since'),
                        "until"             => $req->get('until'),
                        "is_province"       => $req->get('is_province'),
                        "description"       => $req->get('description'),
                        "created_by"        => Auth::user()->id
                    ]);
                $this->api_response['data'] = $newItem;
                $this->makeResponse(200, 'data update success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($privilege)
    {
        $feature = "{$this->thisFile}.destroy";

        try {
            $req = new Sanitation();
            $req->sanitate(name: 'id', type: 'int', value: $privilege, allowNull: false);
        } catch (\Throwable $th) {
            $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
            $this->log('error', $th->getMessage(), "{$feature}.sanitation");
        }

        if ($this->api_response['status'] === 100) {
            $this->checkUser($feature, "delete", UserPrivilege::findOrFail($req->get('id')));
        }

        if ($this->api_response['status'] === 100) {
            try {
                UserPrivilege::findOrFail($req->get('id'))->delete();
                $this->makeResponse(200, 'data delete success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res);
    }

    private function checkUser(string $feature, string $policy, ?UserPrivilege $item = null)
    {
        try {
            $policyCheck = empty($item) ?
                UserPrivilege::class :
                [UserPrivilege::class, $item];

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
