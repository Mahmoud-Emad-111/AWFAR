<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Resources\Api\v1\ErrorResource;
use App\Http\Resources\Api\v1\SuccessResource;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\Admin\SettingResource;
use App\Http\Requests\Api\v1\Admin\Setting\UpdateSetting;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $settings = Setting::with([
            'valueType',
            'value' => fn ($q) => $q->whereLang(app()->getLocale())->orWhereNull('lang')
        ])
            ->when(
                $request->has('key') && !in_array($request->key, ['', ' ', 'null', null], true),
                function ($q) use ($request) {
                    $q->whereIn('key', is_array($request->key) ? $request->key : [$request->key])
                        ->when(in_array($request->key, ['media', 'doc', 'phone']), function ($q) use ($request) {
                            $q->with($request->key !== 'phone' ? 'media' : 'phone');
                        });
                }
            )
            ->orderBy('id', 'desc')->paginate(config("app.pagination"));

        return ($settings->count() > 1)
            ? SettingResource::collection($settings)
            : (count($settings) > 0
                ? new SettingResource($settings->first())
                : new ErrorResource(__('admin.not_found', ['attribute' => __('attributes.settings')]), 200));
    }

    public function update(UpdateSetting $request, $key)
    {
        if ($setting = Setting::where('key', $key)->first()) {
            $setting->value()->update(['value' => $request->value]);
            $relations = ['valueType', 'value'];
            $valueType = $setting->valueType->name;

            if (in_array($valueType, ['media', 'phone'])) {
                $relations[] = $valueType;
                $value_type  = ($valueType === 'media') ? substr($valueType, 0, -1) : $valueType;
                $validated   = $valueType === 'media'
                    ? saveMedia($request, $setting)
                    : $request->safe()->merge([
                        'phone'        => $request->value,
                        'holder_name'  => auth()->user()->name,
                        'country_code' => auth()->user()->country->code,
                    ]);

                $setting->load($relations);
                $setting->{$valueType}()->updateOrCreate([
                    "{$value_type}able_id"   => $setting->id,
                    "{$value_type}able_type" => get_class($setting)
                ], $validated->all());
            }
            return (new SuccessResource(__('admin.updated_successfully', ['attribute' => __('attributes.settings')])));
        }
        return (new ErrorResource(__('admin.updated_failed', ['attribute' => __('attributes.settings')])));
    }
}
