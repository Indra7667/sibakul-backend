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
            if ($raw->user()->cannot('viewAny', BlutEvent::class)) {
                // abort(403);
                $this->makeConfigurableResponse(403, 'error','access denied');
                $this->log($raw, 'alert', 'access denied', "{$feature}.gate");
            }
        } catch (ValidationException $th) {
            $this->api_response['data'] = $raw->query();
            $this->makeResponse(500, $th->getMessage());
            $this->log($raw, 'error', $th->getMessage(), "{$feature}.gate");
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
            $this->log($raw, 'error', $th->getMessage(), "{$feature}.validation");
        }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'search',  type: 'str', value: $raw->search, allowNull: true);
                $req->sanitate(name: 'show',    type: 'int', value: $raw->show, allowNull: true, defaultValue: 8);
                $req->sanitate(name: 'paginate', type: 'boolean', value: $raw->paginate, allowNull: false, defaultValue: true);
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log($raw, 'error', $th->getMessage(), "{$feature}.sanitation");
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
                $this->makeResponse(200, 'data fetched successfully');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log($raw, 'error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $raw)
    {
        $feature = "{$this->thisFile}.create";

        try {
            $raw->validate([
                'name'          => ['required', 'string', 'max:64'],
                'description'   => ['nullable', 'string'],
                'service_id'    => ['required', 'numeric']
            ]);
        } catch (ValidationException $th) {
            $this->api_response['data'] = $raw->query();
            $this->makeResponse(400, $th->getMessage());
            $this->log($raw, 'error', $th->getMessage(), "{$feature}.validation");
        }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'name',        type: 'str', value: $raw->name,         allowNull: false);
                $req->sanitate(name: 'description', type: 'str', value: $raw->description,  allowNull: true);
                $req->sanitate(name: 'service_id',  type: 'int', value: $raw->service_id,   allowNull: false);
                $blut_service = BlutService::where('id', '=', $req->get('service_id'))->firstOrFail();
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                $this->log($raw, 'error', $th->getMessage(), "{$feature}.sanitation");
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
                $this->makeResponse(200, 'data saved successfully');
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                $this->log($raw, 'error', $th->getMessage(), "{$feature}.query");
            }
        }
        $res = $this->api_response;
        return response($res);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
