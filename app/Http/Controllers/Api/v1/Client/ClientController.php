<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Admin\Client\StoreClient;
use App\Http\Requests\Api\v1\Admin\Client\UpdateClient;
use App\Http\Resources\Api\v1\Admin\ClientResource;
use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::paginate(config('app.pagination'));
        return Count($clients) > 0
            ? ClientResource::collection($clients)
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.client')]) , 200);
    }

    public function store(StoreClient $request)
    {
        try {
            $result = DB::transaction(function () use ($request) {
                $client = Client::create(['name' => $request->name, 'email' => $request->email]);
                if ($client) {
                    $client->phone()->create($request->safe()->merge(["holder_name" => $client->name, "extension" => Str::random(10)])->all());
                }
                return $client;
            });
            return $result
                ? new SuccessResource(__('admin.created_successfully', ['attribute' => __('attributes.client')]))
                : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.client')]));
        } catch (\Exception $e) {
            return new ErrorResource(__('admin.created_failed', ['attribute' => __('attributes.client')]));
        }
    }

    public function show(Request $request, $id)
    {
        $client = Client::find($id);
        return $client
            ? $request->has('simple') && $request->simple === 'true'
                ? new ClientResource($client)
                : new ClientResource($client->load('serviceRequests', 'phone'))
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.client')]) , 200);
    }

    public function update(UpdateClient $request, $id)
    {
        try {
            DB::transaction(function () use ($request, $id) {
                $client = Client::find($id);
                if ($client) {
                    if (!empty($request->safe()->all())) {
                        $client->update($request->safe()->all());
                        if ($request->has('phone') && !is_null($request->phone)) {
                            $client->phone()->updateOrCreate(
                                ["phoneable_id" => $client->id, "phoneable_type" => get_class($client)],
                                $request->safe()->merge(["holder_name" => $client->name, "extension" => Str::random(10)])->all()
                            );
                        }
                        return new SuccessResource(__('admin.updated_successfully', ['attribute' => __('attributes.client')]));
                    }
                    return new ErrorResource(__('admin.must_enter_data', ['attribute' => __('attributes.client'), 'action' => __('admin.update')]));
                }
                return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.client')]));;
            });
        } catch (\Exception $e) {
            return new ErrorResource(__('admin.updated_failed', ['attribute' => __('attributes.client')]));
        }
    }

    public function destroy($id)
    {
        try {
            $result = DB::transaction(function () use ($id) {
                $client = Client::find($id);
                if ($client) {
                    $client->delete();
                    $client->phone()->delete();
                }
                return $client;
            });
            return $result
                ? new SuccessResource(__('admin.deleted_successfully', ['attribute' => __('attributes.client')]))
                : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.client')]));
        } catch (\Exception $e) {
            return new ErrorResource(__('admin.deleted_failed', ['attribute' => __('attributes.client')]));
        }
    }
}
