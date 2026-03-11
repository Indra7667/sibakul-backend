<?php

namespace App\Http\Controllers\ResourceController\Plut;

use App\Common\Sanitation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\Plut\PlutUserRole;
use App\Models\Plut\PlutMstRole;
use App\Models\User;

class UserRoleController extends Controller
{
    private string $thisFile = "ResourceController.Plut.UserRoleController";

    /**
     * Display a listing of the resource.
     */
    public function index(Request $raw)
    {
        $feature = "{$this->thisFile}.index";
        \abort(404);
        // try {
        //     $raw->validate([
        //         'search'    => ['nullable', 'string'],
        //         'show'      => ['nullable', 'numeric'],
        //         'paginate'  => ['nullable', 'boolean']
        //     ]);
        // } catch (ValidationException $th) {
        //     $this->api_response['data'] = $raw->query();
        //     $this->makeResponse(400, $th->getMessage());
        //     $this->log('error', $th->getMessage(), "{$feature}.validation");
        // }

        // if ($this->api_response['status'] === 100) {
        //     $this->checkUser($feature, "viewAny");
        // }

        // if ($this->api_response['status'] === 100) {
        //     try {
        //         $req = new Sanitation();
        //         $req->sanitate(name: 'search',  type: 'str', value: $raw->search, allowNull: true);
        //         $req->sanitate(name: 'show',    type: 'int', value: $raw->show, allowNull: true, defaultValue: 8);
        //         $req->sanitate(name: 'paginate', type: 'boolean', value: $raw->paginate, allowNull: false, defaultValue: true);
        //     } catch (\Throwable $th) {
        //         $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
        //         $this->log('error', $th->getMessage(), "{$feature}.sanitation");
        //     }
        // }

        // if ($this->api_response['status'] === 100) {
        //     try {
        //         $items_raw = PlutUserRole::select([
        //             'id',
        //             'plut_service_id',
        //             'name',
        //             'description',
        //             'created_at',
        //             'updated_at',
        //             'deleted_at'
        //         ])
        //             ->with('service');
        //         if (!empty($req->get('search'))) {
        //             $items_raw = $items_raw
        //                 ->where(function ($q) use ($req) {
        //                     $q->where('name', 'like', "%{$req->get('search')}%")
        //                         ->orWhere('description', 'like', "%{$req->get('search')}%")
        //                         ->orWhereHas('service', function ($q2) use ($req) {
        //                             $q2->where('name', 'like', "%{$req->get('search')}%")
        //                                 ->orWhere('description', 'like', "%{$req->get('search')}%");
        //                         });
        //                 });
        //         }
        //         $this->api_response['data'] = $req->get('paginate') ? $items_raw->paginate($req->get('show')) : $items_raw->get();
        //         $this->makeResponse(200, 'data fetch success');
        //     } catch (\Throwable $th) {
        //         $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
        //         $this->log('error', $th->getMessage(), "{$feature}.query");
        //     }
        // }
        // $res = $this->api_response;
        // return response($res);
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

        // try {
        //     $raw->validate([
        //         'name'          => ['required', 'string', 'max:64'],
        //         'description'   => ['nullable', 'string'],
        //         'id_layanan'    => ['required', 'numeric']
        //     ]);
        // } catch (ValidationException $th) {
        //     $this->api_response['query'] = $raw->query();
        //     $this->makeResponse(400, $th->getMessage());
        //     $this->log('error', $th->getMessage(), "{$feature}.validation");
        // }

        // if ($this->api_response['status'] === 100) {
        //     $this->checkUser($feature, "create");
        // }

        // if ($this->api_response['status'] === 100) {
        //     try {
        //         $req = new Sanitation();
        //         $req->sanitate(name: 'name',        type: 'str', value: $raw->name,         allowNull: false);
        //         $req->sanitate(name: 'description', type: 'str', value: $raw->description,  allowNull: true);
        //         $req->sanitate(name: 'id_layanan',  type: 'int', value: $raw->id_layanan,   allowNull: false);
        //         PlutService::findOrFail($req->get('id_layanan'));
        //     } catch (\Throwable $th) {
        //         $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
        //         $this->log('error', $th->getMessage(), "{$feature}.sanitation");
        //     }
        // }

        // if ($this->api_response['status'] === 100) {
        //     try {
        //         $newItem = PlutUserRole::create([
        //             "name" => $req->get('name'),
        //             "description" => $req->get('description'),
        //             "plut_service_id" => $req->get('id_layanan'),
        //             "created_by"    => Auth::user()->id
        //         ]);
        //         $this->api_response['data'] = $newItem;
        //         $this->makeResponse(200, 'data create success');
        //     } catch (\Throwable $th) {
        //         $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
        //         $this->log('error', $th->getMessage(), "{$feature}.query");
        //     }
        // }
        // $res = $this->api_response;
        // return response($res);
    }

    /**
     * Store a newly created resource in storage.
     * the result ARE NOT included in the response
     */
    public function store(Request $raw)
    {
        $feature = "{$this->thisFile}.store";


        try {
            $raw->validate([
                'user'      => ['required', 'numeric'],
                'tugas'     => ['required', 'numeric'],
                'tingkat'   => ['nullable', 'string'],
                'sejak'     => ['required', 'date'],
                'sampai'    => ['nullable', 'date', 'after:sejak'],
                'deskripsi' => ['nullable', 'string']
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
                $req->sanitate(name: 'user_id',         type: 'int', value: $raw->user,      allowNull: false);
                $req->sanitate(name: 'plut_mst_role_id', type: 'int', value: $raw->tugas,     allowNull: true);
                $req->sanitate(name: 'level',           type: 'str', value: $raw->tingkat,   allowNull: false);
                $req->sanitate(name: 'since',           type: 'str', value: $raw->sejak,   allowNull: false);
                $req->sanitate(name: 'until',           type: 'str', value: $raw->sampai,   allowNull: false);
                $req->sanitate(name: 'description',     type: 'int', value: $raw->deskripsi,   allowNull: false);
                User::findOrFail($req->get('user_id'));
                PlutMstRole::findOrFail($req->get('plut_mst_role_id'));
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        if ($this->api_response['status'] === 100) {
            try {
                PlutUserRole::insert([
                    "user_id" => $req->get('user_id'),
                    "plut_mst_role_id" => $req->get('plut_mst_role_id'),
                    "level" => $req->get('level'),
                    "since" => $req->get('since'),
                    "until" => $req->get('until'),
                    "description" => $req->get('description')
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

        if ($this->api_response['status'] === 100) {
            $this->checkUser($feature, "view", PlutUserRole::findOrFail($req->get('id')));
        }

        if ($this->api_response['status'] === 100) {
            try {
                $result = PlutUserRole::select('*')->with('service')->firstOrFail($req->get('id'));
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
    public function edit(string $id)
    {
        $feature = "{$this->thisFile}.edit";
        \abort(404);

        // try {
        //     $req = new Sanitation();
        //     $req->sanitate(name: 'id', type: 'int', value: $id, allowNull: false);
        // } catch (\Throwable $th) {
        //     $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
        //     $this->log('error', $th->getMessage(), "{$feature}.sanitation");
        // }

        // if ($this->api_response['status'] === 100) {
        //     $this->checkUser($feature, "update", PlutUserRole::findOrFail($req->get('id')));
        // }

        // if ($this->api_response['status'] === 100) {
        //     try {
        //         $result = PlutUserRole::select('*')->firstOrFail($req->get('id'));
        //         $this->api_response['data'] = $result;
        //         $this->makeResponse(200, 'data fetch:edit success');
        //     } catch (\Throwable $th) {
        //         $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
        //         $this->log('error', $th->getMessage(), "{$feature}.query");
        //     }
        // }
        // $res = $this->api_response;
        // return response($res);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $raw, string $id)
    {
        $feature = "{$this->thisFile}.update";

        try {
            $raw->validate([
                'user'      => ['required', 'numeric'],
                'tugas'     => ['required', 'numeric'],
                'tingkat'   => ['nullable', 'string'],
                'sejak'     => ['required', 'date'],
                'sampai'    => ['nullable', 'date', 'after:sejak'],
                'deskripsi' => ['nullable', 'string']
            ]);
        } catch (ValidationException $th) {
            $this->api_response['query'] = $raw->query();
            $this->makeResponse(400, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.validation");
        }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'user_id',         type: 'int', value: $raw->user,      allowNull: false);
                $req->sanitate(name: 'plut_mst_role_id', type: 'int', value: $raw->tugas,     allowNull: true);
                $req->sanitate(name: 'level',           type: 'str', value: $raw->tingkat,   allowNull: false);
                $req->sanitate(name: 'since',           type: 'str', value: $raw->sejak,   allowNull: false);
                $req->sanitate(name: 'until',           type: 'str', value: $raw->sampai,   allowNull: false);
                $req->sanitate(name: 'description',     type: 'int', value: $raw->deskripsi,   allowNull: false);
                User::findOrFail($req->get('plut_service_id'));
                PlutMstRole::findOrFail($req->get('plut_mst_role_id'));
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        if ($this->api_response['status'] === 100) {
            $this->checkUser($feature, "update", PlutUserRole::findOrFail($req->get('id')));
        }

        if ($this->api_response['status'] === 100 && !empty(Auth::user()->id)) {
            try {
                $newItem = PlutUserRole::findOrFail($req->get('id'))
                    ->update([
                        "user_id" => $req->get('user_id'),
                        "plut_mst_role_id" => $req->get('plut_mst_role_id'),
                        "level" => $req->get('level'),
                        "since" => $req->get('since'),
                        "until" => $req->get('until'),
                        "description" => $req->get('description')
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
    public function destroy(string $id)
    {
        $feature = "{$this->thisFile}.destroy";

        try {
            $req = new Sanitation();
            $req->sanitate(name: 'id', type: 'int', value: $id, allowNull: false);
        } catch (\Throwable $th) {
            $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
            $this->log('error', $th->getMessage(), "{$feature}.sanitation");
        }

        if ($this->api_response['status'] === 100) {
            $this->checkUser($feature, "delete", PlutUserRole::findOrFail($req->get('id')));
        }

        if ($this->api_response['status'] === 100) {
            try {
                PlutUserRole::findOrFail($req->get('id'))->delete();
                $this->makeResponse(200, 'data delete success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res);
    }

    private function checkUser(string $feature, string $policy, ?PlutUserRole $item = null)
    {
        try {
            $policyCheck = empty($item) ?
                PlutUserRole::class :
                [PlutUserRole::class, $item];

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
