<?php

namespace App\Http\Requests\Admin\Driver;

use App\Rules\Media;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequestDriver extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name'        => ['required', 'string', 'max:255'],
            'last_name'         => ['required', 'string', 'max:255'],
            'email'             => ['required', 'string', 'max:255', 'unique:drivers'],
            'phone'             => ['required', 'string', 'max:255'],
            'password'          => ['required', 'string', 'min:8' , 'confirmed'],
            'national_id'       => ['required', 'string', 'max:255'],
            'identity_number'   => ['required', 'string', 'max:255'], // 'identity_number' => 'required|string|max:255
            'address'           => ['required', 'string'], // 'address' => 'required|string
            'driving_license'   => ['required', 'string', 'max:255'],
            'car_license'       => ['required', 'string', 'max:255'],
            'car_model'         => ['required', 'string', 'max:255'],
            'car_color'         => ['required', 'string', 'max:255'],
            'car_brand'         => ['required', 'string', 'max:255'], // Add 'car_brand' => 'required|string|max:255
            'car_plate_number'  => ['required', 'string', 'max:255'],
            'is_active'         => ['sometimes', 'boolean'],
            'image'             => [new Media],
            'image_car'         => [new Media],
            'image_license'     => [new Media],
            'image_identity'    => [new Media],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'first_name.required'       => __('messages.first_name_required' , ['attribute' => __('messages.first_name')]),
            'first_name.string'         => __('messages.first_name_string' , ['attribute' => __('messages.first_name')]),
            'first_name.max'            => __('messages.first_name_max' , ['attribute' => __('messages.first_name')]),

            'last_name.required'        => __('messages.last_name_required' , ['attribute' => __('messages.last_name')]),
            'last_name.string'          => __('messages.last_name_string' , ['attribute' => __('messages.last_name')]),
            'last_name.max'             => __('messages.last_name_max' , ['attribute' => __('messages.last_name')]),

            'email.required'            => __('messages.email_required' , ['attribute' => __('messages.email')]),
            'email.string'              => __('messages.email_string' , ['attribute' => __('messages.email')]),
            'email.email'               => __('messages.email_email' , ['attribute' => __('messages.email')]),
            'email.max'                 => __('messages.email_max' , ['attribute' => __('messages.email')]),
            'email.unique'              => __('messages.email_unique' , ['attribute' => __('messages.email')]),

            'phone.required'            => __('messages.phone_required' , ['attribute' => __('messages.phone')]),
            'phone.string'              => __('messages.phone_string' , ['attribute' => __('messages.phone')]),
            'phone.max'                 => __('messages.phone_max' , ['attribute' => __('messages.phone')]),

            'password.required'         => __('messages.password_required' , ['attribute' => __('messages.password')]),
            'password.string'           => __('messages.password_string' , ['attribute' => __('messages.password')]),
            'password.min'              => __('messages.password_min' , ['attribute' => __('messages.password')]),
            'password.confirmed'        => __('messages.password_confirmed' , ['attribute' => __('messages.password')]),

            'national_id.required'      => __('messages.national_id_required' , ['attribute' => __('messages.national_id')]),
            'national_id.string'        => __('messages.national_id_string' , ['attribute' => __('messages.national_id')]),
            'national_id.max'           => __('messages.national_id_max' , ['attribute' => __('messages.national_id')]),

            'identity_number.required'  => __('messages.identity_number_required' , ['attribute' => __('messages.identity_number')]),
            'identity_number.string'    => __('messages.identity_number_string' , ['attribute' => __('messages.identity_number')]),
            'identity_number.max'       => __('messages.identity_number_max' , ['attribute' => __('messages.identity_number')]),

            'address.required'          => __('messages.address_required' , ['attribute' => __('messages.address')]),
            'address.string'            => __('messages.address_string' , ['attribute' => __('messages.address')]),

            'driving_license.required'  => __('messages.driving_license_required' , ['attribute' => __('messages.driving_license')]),
            'driving_license.string'    => __('messages.driving_license_string' , ['attribute' => __('messages.driving_license')]),
            'driving_license.max'       => __('messages.driving_license_max' , ['attribute' => __('messages.driving_license')]),

            'car_license.required'      => __('messages.car_license_required' , ['attribute' => __('messages.car_license')]),
            'car_license.string'        => __('messages.car_license_string' , ['attribute' => __('messages.car_license')]),
            'car_license.max'           => __('messages.car_license_max' , ['attribute' => __('messages.car_license')]),

            'car_model.required'        => __('messages.car_model_required' , ['attribute' => __('messages.car_model')]),
            'car_model.string'          => __('messages.car_model_string' , ['attribute' => __('messages.car_model')]),
            'car_model.max'             => __('messages.car_model_max' , ['attribute' => __('messages.car_model')]),

            'car_color.required'        => __('messages.car_color_required' , ['attribute' => __('messages.car_color')]),
            'car_color.string'          => __('messages.car_color_string' , ['attribute' => __('messages.car_color')]),
            'car_color.max'             => __('messages.car_color_max' , ['attribute' => __('messages.car_color')]),

            'car_brand.required'        => __('messages.car_brand_required' , ['attribute' => __('messages.car_brand')]),
            'car_brand.string'          => __('messages.car_brand_string' , ['attribute' => __('messages.car_brand')]),
            'car_brand.max'             => __('messages.car_brand_max' , ['attribute' => __('messages.car_brand')]),

            'car_plate_number.required' => __('messages.car_plate_number_required' , ['attribute' => __('messages.car_plate_number')]),
            'car_plate_number.string'   => __('messages.car_plate_number_string' , ['attribute' => __('messages.car_plate_number')]),
            'car_plate_number.max'      => __('messages.car_plate_number_max' , ['attribute' => __('messages.car_plate_number')]),

            'is_active.required'        => __('messages.is_active_required' , ['attribute' => __('messages.is_active')]),
            'is_active.boolean'         => __('messages.is_active_boolean' , ['attribute' => __('messages.is_active')]),

        ];
    }
}
