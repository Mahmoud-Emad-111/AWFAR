<?php

namespace App\Http\Controllers\Api\v1\Client;

use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use App\Http\Resources\Api\v1\Client\CountryResource;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::paginate(config("app.pagination"));
        return Count($countries) > 0
            ? CountryResource::collection($countries)
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.country')]) , 200);
    }

    public function store(StoreCountry $request)
    {
        try {
            DB::beginTransaction();
            if ($country = Country::create($request->safe()->except('name', 'lang'))) {
                $country->data()->create(["name" => $request->name, "lang" => app()->getLocale()]);
                DB::commit();
                return new SuccessResource(__('admin.created_successfully', ['attribute' => __('attributes.country')]));
            }
            return new ErrorResource(__('admin.created_failed', ['attribute' => __('attributes.country')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in CountryController@store: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.created_failed', ['attribute' => __('attributes.country')]));
        }
    }

    public function show(Request $request, $id)
    {
        $country = Country::with(["data" => fn($q) => $q->whereLang(app()->getLocale())])->find($id);
        return $country
            ? ($request->has("simple") && $request->simple === 'true')
                ? new CountryResource($country)
                : new CountryResource($country->load(['states:id,country_id', 'states.cities:id,state_id']))
            : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.country')]) , 200);
    }

    public function update(UpdateCountry $request, $id)
    {
        try {
            if ($country = Country::find($id)) {
                if (!empty($request->safe()->all())) {
                    DB::beginTransaction();
                    $country->update($request->safe()->except('name', 'lang'));
                    if ($request->has('name') && !is_null($request->name)) {
                        $country->data()->whereLang($request->lang ?? app()->getLocale())->updateOrCreate(
                            ['lang' => $request->lang ?? app()->getLocale(), 'country_id' => $country->id],
                            ['name' => $request->name, 'lang' => $request->lang ?? app()->getLocale()]
                        );
                    }
                    DB::commit();
                    return new SuccessResource(__('admin.updated_successfully', ['attribute' => __('attributes.country')]));
                }
                return new ErrorResource(__('admin.must_enter_data', ['attribute' => __('attributes.country'), 'action' => __('admin.update')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.country')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in CountryController@update: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.updated_failed', ['attribute' => __('attributes.country')]));
        }
    }

    public function destroy($id)
    {
        try {
            if ($country = Country::find($id)) {
                DB::beginTransaction();
                $country->delete();
                $country->data()->delete();
                $country->states()->delete();
                $country->states()->each(function ($state) {
                    $state->data()->delete();
                    $state->cities()->delete();
                    $state->cities()->data()->delete();
                });
                DB::commit();
                return new SuccessResource(__('admin.deleted_successfully', ['attribute' => __('attributes.country')]));
            }
            return new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.country')]));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('admin')->error("Error in CountryController@destroy: {$e->getMessage()} at Line: {$e->getLine()} in File: {$e->getFile()}");
            return new ErrorResource(__('admin.deleted_failed', ['attribute' => __('attributes.country')]));
        }
    }
}
