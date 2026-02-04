<?php

namespace App\Http\Controllers\ResourceController\Blut;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blut\BlutEvent;
use App\Common\Sanitation;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use App\Models\Blut\BlutService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    private string $thisFile = "ResourceController.Blut.EventController";
    /**
     * Display a listing of the resource.
     */
    public function index(Request $raw)
    {
        $feature = "{$this->thisFile}.index";
        try {
            // if(Gate::forUser(request()->user())->denies('blutEvent-viewAny')){
            if (request()->user()->cannot('viewAny', BlutEvent::class)) {
                // abort(403);
                $this->makeConfigurableResponse(403, 'error', 'access denied');
                $this->log('alert', 'access denied', "{$feature}.gate");
            }
        } catch (ValidationException $th) {
            $this->api_response['query'] = $raw->query();
            $this->makeResponse(500, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.gate");
        }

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
                $events_raw = BlutEvent::select([
                    'id',
                    'blut_service_id',
                    'name',
                    'description',
                    'created_at',
                    'updated_at',
                    'deleted_at'
                ])
                    ->with('service');
                if (!empty($req->get('search'))) {
                    $events_raw = $events_raw
                        ->where(function ($q) use ($req) {
                            $q->where('name', 'like', $req->get('search'))
                                ->orWhere('description', 'like', $req->get('search'))
                                ->orWhereHas('service', function ($q2) use ($req) {
                                    $q2->where('name', 'like', $req->get('search'))
                                        ->orWhere('detail', 'like', $req->get('search'));
                                });
                        });
                }
                $this->api_response['data'] = $req->get('paginate') ? $events_raw->paginate($req->get('show')) : $events_raw->get();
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
     * Show the form for creating a new resource.
     * the results ARE included in the response
     */
    public function create(Request $raw)
    {
        $feature = "{$this->thisFile}.create";

        try {
            if (request()->user()->cannot('create', BlutEvent::class)) {
                $this->makeConfigurableResponse(403, 'error', 'access denied');
                $this->log('alert', 'access denied', "{$feature}.gate");
            }
        } catch (ValidationException $th) {
            $this->api_response['query'] = $raw->query();
            $this->makeResponse(500, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.gate");
        }

        try {
            $raw->validate([
                'name'          => ['required', 'string', 'max:64'],
                'description'   => ['nullable', 'string'],
                'service_id'    => ['required', 'numeric']
            ]);
        } catch (ValidationException $th) {
            $this->api_response['query'] = $raw->query();
            $this->makeResponse(400, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.validation");
        }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'name',        type: 'str', value: $raw->name,         allowNull: false);
                $req->sanitate(name: 'description', type: 'str', value: $raw->description,  allowNull: true);
                $req->sanitate(name: 'service_id',  type: 'int', value: $raw->service_id,   allowNull: false);
                BlutService::findOrFail($req->get('service_id'));
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        if ($this->api_response['status'] === 100 && !empty($raw->user->id)) {
            try {
                $newEvent = BlutEvent::create([
                    "id" => $req->get('id'),
                    "description" => $req->get('description'),
                    "service_id" => $req->get('service_id'),
                    "created_by"    => $raw->user->id
                ]);
                $this->api_response['data'] = $newEvent;
                $this->makeResponse(200, 'data create success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res);
    }

    /**
     * Store a newly created resource in storage.
     * the result ARE NOT included in the response
     */
    public function store(Request $raw)
    {
        $feature = "{$this->thisFile}.store";

        try {
            if (request()->user()->cannot('create', BlutEvent::class)) {
                $this->makeConfigurableResponse(403, 'error', 'access denied');
                $this->log('alert', 'access denied', "{$feature}.gate");
            }
        } catch (ValidationException $th) {
            $this->api_response['query'] = $raw->query();
            $this->makeResponse(500, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.gate");
        }

        try {
            $raw->validate([
                'name'          => ['required', 'string', 'max:64'],
                'description'   => ['nullable', 'string'],
                'service_id'    => ['required', 'numeric']
            ]);
        } catch (ValidationException $th) {
            $this->api_response['query'] = $raw->query();
            $this->makeResponse(400, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.validation");
        }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'name',        type: 'str', value: $raw->name,         allowNull: false);
                $req->sanitate(name: 'description', type: 'str', value: $raw->description,  allowNull: true);
                $req->sanitate(name: 'service_id',  type: 'int', value: $raw->service_id,   allowNull: false);
                BlutService::findOrFail($req->get('service_id'));
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        if ($this->api_response['status'] === 100 && !empty($raw->user->id)) {
            try {
                BlutEvent::insert([
                    "id" => $req->get('id'),
                    "description" => $req->get('description'),
                    "service_id" => $req->get('service_id'),
                    "created_by"    => $raw->user->id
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

        try {
            if (request()->user()->can('view', [BlutEvent::class, BlutEvent::findOrFail($req->get('id'))])) {
                $this->makeConfigurableResponse(403, 'error', 'access denied');
                $this->log('alert', 'access denied', "{$feature}.gate");
            }
        } catch (ValidationException $th) {
            $this->makeResponse(500, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.gate");
        }

        if ($this->api_response['status'] === 100 && !empty(Auth::user()->id)) {
            try {
                $result = BlutEvent::select('*')->firstOrFail($req->get('id'))->with('service');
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
     * Show the form for editing the specified resource.
     * does not include related service data
     * uses view and update policy
     */
    public function edit(string $id)
    {
        $feature = "{$this->thisFile}.edit";

        try {
            $req = new Sanitation();
            $req->sanitate(name: 'id', type: 'int', value: $id, allowNull: false);
        } catch (\Throwable $th) {
            $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
            $this->log('error', $th->getMessage(), "{$feature}.sanitation");
        }

        try {
            if (
                request()->user()->can('view', [BlutEvent::class, BlutEvent::findOrFail($req->get('id'))])
                &&
                request()->user()->can('update', [BlutEvent::class, BlutEvent::findOrFail($req->get('id'))])
            ) {
                $this->makeConfigurableResponse(403, 'error', 'access denied');
                $this->log('alert', 'access denied', "{$feature}.gate");
            }
        } catch (ValidationException $th) {
            $this->makeResponse(500, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.gate");
        }

        if ($this->api_response['status'] === 100 && !empty(Auth::user()->id)) {
            try {
                $result = BlutEvent::select('*')->firstOrFail($req->get('id'));
                $this->api_response['data'] = $result;
                $this->makeResponse(200, 'data fetch:edit success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $raw, string $id)
    {
        $feature = "{$this->thisFile}.update";

        try {
            $raw->validate([
                'name'          => ['required', 'string', 'max:64'],
                'description'   => ['nullable', 'string'],
                'service_id'    => ['required', 'numeric']
            ]);
        } catch (ValidationException $th) {
            $this->api_response['query'] = $raw->query();
            $this->makeResponse(400, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.validation");
        }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'id',          type: 'int', value: $id,                allowNull: false);
                $req->sanitate(name: 'name',        type: 'str', value: $raw->name,         allowNull: false);
                $req->sanitate(name: 'description', type: 'str', value: $raw->description,  allowNull: true);
                $req->sanitate(name: 'service_id',  type: 'int', value: $raw->service_id,   allowNull: false);
                BlutService::findOrFail($req->get('service_id'));
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.sanitation");
            }
        }

        try {
            if (request()->user()->cannot('update', [BlutEvent::class, BlutEvent::findOrFail($req->get('id'))])) {
                $this->makeConfigurableResponse(403, 'error', 'access denied');
                $this->log('alert', 'access denied', "{$feature}.gate");
            }
        } catch (ValidationException $th) {
            $this->api_response['query'] = $raw->query();
            $this->makeResponse(500, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.gate");
        }

        if ($this->api_response['status'] === 100 && !empty($raw->user->id)) {
            try {
                $newEvent = BlutEvent::findOrFail($req->get('id'))
                    ->update([
                        "description" => $req->get('description'),
                        "service_id" => $req->get('service_id'),
                    ]);
                $this->api_response['data'] = $newEvent;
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
        $feature = "{$this->thisFile}.show";

        try {
            $req = new Sanitation();
            $req->sanitate(name: 'id', type: 'int', value: $id, allowNull: false);
        } catch (\Throwable $th) {
            $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
            $this->log('error', $th->getMessage(), "{$feature}.sanitation");
        }

        try {
            if (request()->user()->can('view', [BlutEvent::class, BlutEvent::findOrFail($req->get('id'))])) {
                $this->makeConfigurableResponse(403, 'error', 'access denied');
                $this->log('alert', 'access denied', "{$feature}.gate");
            }
        } catch (ValidationException $th) {
            $this->makeResponse(500, $th->getMessage());
            $this->log('error', $th->getMessage(), "{$feature}.gate");
        }

        if ($this->api_response['status'] === 100 && !empty(Auth::user()->id)) {
            try {
                BlutEvent::findOrFail($req->get('id'))->delete();
                $this->makeResponse(200, 'data delete success');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log('error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res);
    }
}
