<?php

namespace App\Http\Controllers\ResourceController\Blut;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blut\BlutEvent;
use App\Common\Sanitation;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $raw)
    {

        try {
            $raw->validate([
                'search'    => ['nullable', 'string'],
                'show'      => ['nullable', 'numeric'],
                'paginate'  => ['nullable', 'boolean']
            ]);
        } catch (ValidationException $th) {
            $this->api_response['data'] = $raw->query();
            $this->makeResponse(400, $th->getMessage());
            Log::error($th->getMessage());
        }

        if ($this->api_response['status'] === 100) {
            try {
                $req = new Sanitation();
                $req->sanitate(name: 'search',  type: 'str', value: $raw->search, allowNull: true);
                $req->sanitate(name: 'show',    type: 'int', value: $raw->show, allowNull: true, defaultValue: 8);
                $req->sanitate(name: 'paginate', type: 'boolean', value: $raw->paginate, allowNull: false, defaultValue: true);
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, sanitation failed: {$th->getMessage()}");
                Log::error($th->getMessage());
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
                $this->makeResponse(200, 'data fetched successfully');
                $this->api_response['data'] = $req->get('paginate') ? $events_raw->paginate($req->get('show')) : $events_raw->get();
            } catch (\Throwable $th) {
                $this->makeResponse(500, "server error, query failed: {$th->getMessage()}");
                Log::error($th->getMessage());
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
        //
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
