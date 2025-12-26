<?php

namespace App\Http\Controllers\Api\v1\Client;

use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;
use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Api\v1\Admin\City\StoreCity;
use App\Http\Requests\Api\v1\Admin\City\UpdateCity;
use App\Http\Resources\Api\v1\Client\CityResource;

class CityController extends Controller
{
    public function index(Request $request, $country_id)
    {
        $country = Country::find($country_id);

        if ($country) {
            return CityResource::collection(City::whereCountryId($country_id)->get());
        }

        return (new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.country')]), 200));
    }

        public function store(StoreCity $request, $country_id, $state_id)
        {
            $country = Country::find($country_id);

            if ($country) {
                $state = State::where(["id" => $state_id, "country_id" => $country_id])->first();

                if ($state) {
                    $city = City::create([
                        "state_id" => $state_id,
                        "is_available" => $request->is_available ?? 0,
                    ]);

                    $city->data()->create([
                        "lang" => app()->getLocale(),
                        "name" => $request->name,
                    ]);

                    return new SuccessResource(__('admin.created_successfully', ['attribute' => __('attributes.city')], 200));
                }

                return (new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.city')]), 200));
            }

            return (new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.city')]), 200));
        }

        public
        function show(Request $request, $country_id, $state_id, $id)
        {
            $country = Country::find($country_id);

            if ($country) {
                $state = State::where(["id" => $state_id, "country_id" => $country_id])->first();

                if ($state) {
                    $city = City::where(["id" => $id, "state_id" => $state_id])
                        ->with(["data" => function ($q) use ($request) {
                            $q->where("lang", app()->getLocale())->get();
                        }])->first();

                    if ($city) {
                        return (new CityResource($city));
                    }

                    return (new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.city')]), 200));
                }

                return (new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.state')]), 200));
            }

            return (new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.country')]), 200));
        }

        public
        function update(UpdateCity $request, $country_id, $state_id, $id)
        {
            try {
                $country = Country::find($country_id);
                if ($country) {
                    $state = State::where(["id" => $state_id, "country_id" => $country_id])->first();

                    if ($state) {
                        $city = City::where(["id" => $id, "state_id" => $state_id])->first();

                        if ($city) {
                            $city->update([
                                "is_available" => $request->is_available ?? 0,
                            ]);
                            $city->data()->whereLang($request->lang ?? app()->getLocale())->updateOrCreate(
                                ['lang' => $request->lang],
                                ['name' => $request->name, 'lang' => $request->lang]
                            );
                            return new SuccessResource(__('admin.updated_successfully', ['attribute' => __('attributes.city')]));
                        }
                        return (new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.city')])));
                    }
                    return (new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.country')])));
                }
            } catch
            (\Exception $e) {
                return new ErrorResource(__('admin.updated_failed', ['attribute' => __('attributes.city')]));
            }
        }

        public
        function destroy(Request $request, $country_id, $state_id, $id)
        {
            $country = Country::find($country_id);

            if ($country) {
                $state = State::where(["id" => $state_id, "country_id" => $country_id])->first();
                if ($state) {
                    $city = City::where(["id" => $id, "state_id" => $state_id])->first();
                    if ($city) {
                        $city->delete();
                        $city->data()->delete();
                        return new SuccessResource(__('admin.deleted_successfully', ['attribute' => __('attributes.city')]));
                    }
                    return (new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.city')])));
                }
                return (new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.state')])));
            }
            return (new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.country')])));
        }
    }
