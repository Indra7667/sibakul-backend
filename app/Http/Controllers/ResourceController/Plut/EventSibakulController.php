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

        try {
            $raw->validate([
                'search'    => ['nullable', 'string'],
                'show'      => ['nullable', 'numeric'],
                'paginate'  => ['nullable', 'boolean'],
                'schedule_id'  => ['nullable', 'numeric']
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
                $req->sanitate(name: 'schedule_id',    type: 'int', value: $raw->schedule_id, allowNull: true);
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        if ($this->api_response['status'] === 100) {
            try {
                $items_raw = PlutEventSibakul::select([
                    'id',
                    'pemilik_id',
                    'schedule_id',
                    'created_at',
                    'updated_at'
                ])
                    ->whereHas('schedule')
                    ->with('schedule')
                    ->with('schedule.event');
                if (!empty($req->get('schedule_id'))) {
                    $items_raw->where('schedule_id', '=', $req->get('schedule_id'));
                }
                if (!empty($req->get('search'))) {
                    // $items_raw = $items_raw
                    //     ->where(function ($q) use ($req) {
                    //         $q->where('name', 'like', $req->get('search'))
                    //             ->orWhere('description', 'like', $req->get('search'))
                    //             ->orWhereHas('service', function ($q2) use ($req) {
                    //                 $q2->where('name', 'like', $req->get('search'))
                    //                     ->orWhere('detail', 'like', $req->get('search'));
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

        try {
            $raw->validate([
                'id_sibakul'        => ['required', 'string', 'max:10'],
                'jadwal'            => ['required', 'numeric'],
                'peserta_cadangan'  => ['required', 'boolean']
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
                $req->sanitate(name: 'id_sibakul',  type: 'str', value: $raw->id_sibakul,   allowNull: false);
                $req->sanitate(name: 'schedule_id', type: 'int', value: $raw->jadwal,       allowNull: true);
                $req->sanitate(name: 'is_backup',   type: 'bool', value: $raw->peserta_cadangan,     allowNull: false);
                PlutEventSchedule::findOrFail($req->get('schedule_id'));
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        if ($this->api_response['status'] === 100) {
            try {
                PlutEventSibakul::insert([
                    "id_sibakul"  => $req->get('id_sibakul'),
                    "schedule_id" => $req->get('schedule_id'),
                    "is_backup"   => $req->get('is_backup')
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
            $this->checkUser($feature, "view", PlutEventSibakul::findOrFail($req->get('id')));
        }

        if ($this->api_response['status'] === 100) {
            try {
                $result = PlutEventSibakul::select('*')
                    ->with('schedule')
                    ->with('schedule.event')
                    ->with('schedule.event.service')
                    ->firstOrFail($req->get('id'));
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
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $raw, string $id)
    {
        $feature = "{$this->thisFile}.update";

        try {
            $raw->validate([
                'id_sibakul'        => ['required', 'string', 'max:10'],
                'jadwal'            => ['required', 'numeric'],
                'peserta_cadangan'  => ['required', 'boolean']
            ]);
        } catch (ValidationException $th) {
            $this->api_response['query'] = $raw->query();
            $this->makeResponse(400, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.validation");
        }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'id',              type: 'int', value: $id,                allowNull: false);
                $req->sanitate(name: 'id_sibakul',  type: 'str', value: $raw->id_sibakul,   allowNull: false);
                $req->sanitate(name: 'schedule_id', type: 'int', value: $raw->jadwal,       allowNull: true);
                $req->sanitate(name: 'is_backup',   type: 'bool', value: $raw->peserta_cadangan,     allowNull: false);
                PlutEventSchedule::findOrFail($req->get('schedule_id'));
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        if ($this->api_response['status'] === 100) {
            $this->checkUser($feature, "update", PlutEventSibakul::findOrFail($req->get('id')));
        }

        if ($this->api_response['status'] === 100 && !empty(Auth::user()->id)) {
            try {
                $newItem = PlutEventSibakul::findOrFail($req->get('id'))
                    ->update([
                        "id_sibakul"  => $req->get('id_sibakul'),
                        "schedule_id" => $req->get('schedule_id'),
                        "is_backup"   => $req->get('is_backup')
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
            $this->checkUser($feature, "delete", PlutEventSibakul::findOrFail($req->get('id')));
        }

        if ($this->api_response['status'] === 100) {
            try {
                PlutEventSibakul::findOrFail($req->get('id'))->delete();
                $this->makeResponse(200, 'data delete success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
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
