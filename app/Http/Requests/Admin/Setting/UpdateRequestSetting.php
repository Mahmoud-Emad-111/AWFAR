<?php

namespace App\Http\Requests\Admin\Setting;

use App\Rules\Media;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequestSetting extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [

            'name'                => ['sometimes', 'string',  'max:255'],
            'email'               => ['sometimes', 'string',  'max:255'],
            'facebook'            => ['sometimes', 'string',  'max:255'],
            'twitter'             => ['sometimes', 'string',  'max:255'],
            'instagram'           => ['sometimes', 'string',  'max:255'],
            'youtube'             => ['sometimes', 'string',  'max:255'],
            'address'             => ['sometimes', 'string',  'max:255'],
            'phone'               => ['sometimes', 'string',  'max:255'],
            'phone_2'             => ['sometimes', 'string',  'max:255'],
            'whats_app'           => ['sometimes', 'string',  'max:255'],
            'description'         => ['sometimes', 'string',  'max:255'],
            'range_km'            => ['sometimes', 'string',  'max:255'],
            'price_km'            => ['sometimes', 'string',  'max:255'],
            'driver_commission'   => ['sometimes', 'string',  'max:255'],
            'working_hours_from'  => ['sometimes'],
            'working_hours_to'    => ['sometimes'],
            'logo'                => ['sometimes', new Media],
            'favicon'             => ['sometimes', new Media],
        ];
    }

    public function messages()
    {
        return [

            'name.required'                     =>  __('validation.required', ['attribute' => __('dashboard.name')]),
            'email.required'                    =>  __('validation.required', ['attribute' => __('dashboard.email')]),

            'facebook.required'                 =>  __('validation.required', ['attribute' => __('dashboard.facebook')]),

            'twitter.required'                  =>  __('validation.required', ['attribute' => __('dashboard.twitter')]),

            'instagram.required'                =>  __('validation.required', ['attribute' => __('dashboard.instagram')]),

            'youtube.required'                  =>  __('validation.required', ['attribute' => __('dashboard.youtube')]),

            'address.required'                  =>  __('validation.required', ['attribute' => __('dashboard.address')]),

            'phone.required'                    =>  __('validation.required', ['attribute' => __('dashboard.phone')]),

            'phone_2.required'                  =>  __('validation.required', ['attribute' => __('dashboard.phone_2')]),

            'whats_app.required'                =>  __('validation.required', ['attribute' => __('dashboard.whats_app')]),

            'description.required'              =>  __('validation.required', ['attribute' => __('dashboard.description')]),

            'range_km.required'                 =>  __('validation.required', ['attribute' => __('dashboard.range_km')]),
            'price_km.required'                 =>  __('validation.required', ['attribute' => __('dashboard.price_km')]),

            'driver_commission.required'        =>  __('validation.required', ['attribute' => __('dashboard.driver_commission')]),

            'working_hours_from.required'       =>  __('validation.required', ['attribute' => __('dashboard.working_hours_from')]),

            'working_hours_to.required'         =>  __('validation.required', ['attribute' => __('dashboard.working_hours_to')]),

            'logo.required'                     =>  __('validation.required', ['attribute' => __('dashboard.logo')]),

            'favicon.required'                  =>  __('validation.required', ['attribute' => __('dashboard.favicon')]),
        ];
    }
}
