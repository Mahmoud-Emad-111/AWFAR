<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Resources\Api\v1\SuccessResource;
use App\Models\State;
use App\Models\StateData;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\Admin\StateResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use App\Http\Requests\Api\v1\Admin\State\StoreState;
use App\Http\Requests\Api\v1\Admin\State\UpdateState;
use App\Http\Resources\Api\v1\ErrorResource;
use PHPUnit\Framework\Error;
use function MongoDB\BSON\toRelaxedExtendedJSON;

class StateController extends Controller
{
    public function index($country_id)
    {
        if (Country::find($country_id)) {
            $states = State::with(["data" => fn($q) => $q->whereLang(app()->getLocale())])
                ->whereCountryId($country_id)->paginate(config("app.pagination"));
            return Count($states) > 0
                ? StateResource::collection($states)
                : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.states')]) ,200);
        }

        return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.country')]) ,200);
    }

    public function show(Request $request, $country_id, $id)
    {
        if (Country::find($country_id)) {
            $state = State::with(["data" => fn($q) => $q->whereLang(app()->getLocale())])
                ->whereCountryId($country_id)->find($id);
            return ($state)
                ? (($request->has("simple") && $request->simple === 'true')
                    ? new StateResource($state)
                    : new StateResource($state->load('cities:id,state_id')))
                : new SuccessResource(__('admin.not_found', ['attribute' => __('attributes.state')]) , 200);
        }

        return new SuccessResource(__('admin.not_found', ['attribute' => __('attributes.country')]) , 200);
    }

    public function store(StoreState $request, $country_id)
    {
        try {
            if (Country::find($country_id)) {
                DB::beginTransaction();
                $state = State::create(['country_id' => $country_id, 'is_available' => $request->is_available,]);
                $state->data()->create(["lang" => app()->getLocale(), "name" => $request->name,]);
                DB::commit();
                return new SuccessResource(__('admin.created_successfully', ['attribute' => __('attributes.state')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.country')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in StateController@store: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.created_failed', ['attribute' => __('attributes.state')]));
        }
    }

    public function update(UpdateState $request, $country_id, $id)
    {
        try {
            if (Country::find($country_id)) {
                if ($state = State::whereCountryId($country_id)->find($id)) {
                    if (!empty($request->safe()->all())) {
                        DB::beginTransaction();
                        $updateState = $state->update($request->safe()->except('name', 'lang'));
                        if ($request->has('name') && !is_null($request->name) && $updateState) {
                            $state->data()->whereLang($request->lang ?? app()->getLocale())->updateOrCreate(
                                ['lang' => $request->lang ?? app()->getLocale()],
                                ['name' => $request->name, 'lang' => $request->lang ?? app()->getLocale()]
                            );
                        }
                        DB::commit();
                        return new SuccessResource(__('admin.updated_successfully', ['attribute' => __('attributes.state')]));
                    }
                    return new ErrorResource(__('admin.must_enter_data', ['attribute' => __('attributes.state'), 'action' => __('admin.update')]));
                }
                return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.state')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.country')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in StateController@update: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.updated_failed', ['attribute' => __('attributes.state')]));
        }
    }

    public function destroy($country_id, $id)
    {
        try {
            if ($state = State::whereCountryId($country_id)->find($id)) {
                DB::beginTransaction();
                $state->delete();
                $state->data()->delete();
                $state->cities()->delete();
                $state->cities()->each(fn($city) => $city->data()->delete());
                DB::commit();
                return new SuccessResource(__('admin.deleted_successfully', ['attribute' => __('attributes.state')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.state')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in StateController@destroy: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.deleted_failed', ['attribute' => __('attributes.state')]));
        }
    }
}
