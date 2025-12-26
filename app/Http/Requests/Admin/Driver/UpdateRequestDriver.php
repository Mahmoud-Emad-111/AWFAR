<?php

namespace App\Http\Requests\Admin\Driver;

use App\Rules\Media;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequestDriver extends FormRequest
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

            'first_name'        =>  ['sometimes', 'string', 'max:255'],
            'last_name'         =>  ['sometimes', 'string', 'max:255'],
            'email'             =>  ['sometimes', 'string', 'email', 'max:255'],
            'phone'             =>  ['sometimes', 'string', 'max:255'],
            'national_id'       =>  ['sometimes', 'string', 'max:255'],
            'identity_number'   =>  ['sometimes', 'string', 'max:255'], // 'identity_number' => 'sometimes|string|max:255
            'address'           =>  ['sometimes', 'string'], // 'address' => 'required|string
            'driving_license'   =>  ['sometimes', 'string', 'max:255'],
            'car_license'       =>  ['sometimes', 'string', 'max:255'],
            'car_model'         =>  ['sometimes', 'string', 'max:255'],
            'car_color'         =>  ['sometimes', 'string', 'max:255'],
            'car_brand'          =>  ['sometimes', 'string', 'max:255'], // 'car_brand' => 'required|string|max:255
            'car_plate_number'  =>  ['sometimes', 'string', 'max:255'],
            'is_active'         =>  ['sometimes', 'boolean'],
            'image'             =>  ['sometimes', new Media],
            'image_car'         =>  ['sometimes', new Media],
            'image_license'     =>  ['sometimes', new Media],
            'image_identity'    =>  ['sometimes', new Media],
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
            'first_name.string' => __('validation.string', ['attribute' => __('validation.attributes.first_name')]),
            'first_name.max' => __('validation.max.string', ['attribute' => __('validation.attributes.first_name'), 'max' => 255]),

            'last_name.string' => __('validation.string', ['attribute' => __('validation.attributes.last_name')]),
            'last_name.max' => __('validation.max.string', ['attribute' => __('validation.attributes.last_name'), 'max' => 255]),

            'email.string' => __('validation.string', ['attribute' => __('validation.attributes.email')]),
            'email.email' => __('validation.email', ['attribute' => __('validation.attributes.email')]),
            'email.max' => __('validation.max.string', ['attribute' => __('validation.attributes.email'), 'max' => 255]),

            'phone.string' => __('validation.string', ['attribute' => __('validation.attributes.phone')]),
            'phone.max' => __('validation.max.string', ['attribute' => __('validation.attributes.phone'), 'max' => 255]),

            'national_id.string' => __('validation.string', ['attribute' => __('validation.attributes.national_id')]),
            'national_id.max' => __('validation.max.string', ['attribute' => __('validation.attributes.national_id'), 'max' => 255]),

            'identity_number.string' => __('validation.string', ['attribute' => __('validation.attributes.identity_number')]),
            'identity_number.max' => __('validation.max.string', ['attribute' => __('validation.attributes.identity_number'), 'max' => 255]),

            'address.string' => __('validation.string', ['attribute' => __('validation.attributes.address')]),

            'driving_license.string' => __('validation.string', ['attribute' => __('validation.attributes.driving_license')]),
            'driving_license.max' => __('validation.max.string', ['attribute' => __('validation.attributes.driving_license'), 'max' => 255]),

            'car_license.string' => __('validation.string', ['attribute' => __('validation.attributes.car_license')]),
            'car_license.max' => __('validation.max.string', ['attribute' => __('validation.attributes.car_license'), 'max' => 255]),

            'car_model.string' => __('validation.string', ['attribute' => __('validation.attributes.car_model')]),
            'car_model.max' => __('validation.max.string', ['attribute' => __('validation.attributes.car_model'), 'max' => 255]),

            'car_color.string' => __('validation.string', ['attribute' => __('validation.attributes.car_color')]),
            'car_color.max' => __('validation.max.string', ['attribute' => __('validation.attributes.car_color'), 'max' => 255]),

            'car_brand.string' => __('validation.string', ['attribute' => __('validation.attributes.car_brand')]),
            'car_brand.max' => __('validation.max.string', ['attribute' => __('validation.attributes.car_brand'), 'max' => 255]),

            'car_plate_number.string' => __('validation.string', ['attribute' => __('validation.attributes.car_plate_number')]),
            'car_plate_number.max' => __('validation.max.string', ['attribute' => __('validation.attributes.car_plate_number'), 'max' => 255]),

            'is_active.boolean' => __('validation.boolean', ['attribute' => __('validation.attributes.is_active')]),

        ];
    }

}
