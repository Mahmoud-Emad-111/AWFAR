<?php

namespace App\Http\Requests\Api\v1\Driver\Auth;

use App\Rules\Media;
use Illuminate\Foundation\Http\FormRequest;

class EditProfile extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [

            "full_name"         => ["sometimes", "string", "max:255"],
            "email"             => ["sometimes", "string", "email", "max:255"],
            "password"          => ["sometimes", "string", "min:8" , "confirmed"],
            //dont change the phone number
//            "phone"             => ["string", "max:255" , "unique:drivers,phone," . auth()->id()],
            'identity_number'   => ['sometimes', 'string', 'max:255'],
            'national_id'       => ['sometimes', 'string', 'max:255'],
            'address'           => ['sometimes', 'string', 'max:255'],
            'driving_license'   => ['sometimes', 'string', 'max:255'],
            'car_license'       => ['sometimes', 'string', 'max:255'],
            'car_model'         => ['sometimes', 'string', 'max:255'],
            'car_brand'         => ['sometimes', 'string', 'max:255'],
            'car_color'         => ['sometimes', 'string', 'max:255'],
            'car_plate_number'  => ['sometimes', 'string', 'max:255'],
            'work_area'         => ['sometimes', 'string', 'max:255'],
//            'image'             => ['sometimes', new Media()],
            'image_car'         => ['sometimes', new Media()],
            'image_license'     => ['sometimes', new Media()],
            'image_identity'    => ['sometimes', new Media()],
        ];
    }

    /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'full_name.required'                => __('validation.required', ['attribute' => __('attributes.full_name')]),
            'full_name.string'                  => __('validation.string', ['attribute' => __('attributes.full_name')]),
            'full_name.max'                     => __('validation.max', ['attribute' => __('attributes.full_name'), 'max' => 255]),

            'email.required'                    => __('validation.required', ['attribute' => __('attributes.email')]),
            'email.string'                      => __('validation.string', ['attribute' => __('attributes.email')]),
            'email.email'                       => __('validation.email', ['attribute' => __('attributes.email')]),
            'email.unique'                      => __('validation.unique', ['attribute' => __('attributes.email')]),

            'password.required'                 => __('validation.required', ['attribute' => __('attributes.password')]),
            'password.string'                   => __('validation.string', ['attribute' => __('attributes.password')]),
            'password.min'                      => __('validation.min.string', ['attribute' => __('attributes.password'), 'min' => 8]),
            'password.confirmed'                => __('validation.confirmed', ['attribute' => __('attributes.password')]),

            'phone.required'                    => __('validation.required', ['attribute' => __('attributes.phone')]),
            'phone.string'                      => __('validation.string', ['attribute' => __('attributes.phone')]),
            'phone.max'                         => __('validation.max', ['attribute' => __('attributes.phone'), 'max' => 255]),

            'identity_number.required'          => __('validation.required', ['attribute' => __('attributes.identity_number')]),
            'identity_number.string'            => __('validation.string', ['attribute' => __('attributes.identity_number')]),
            'identity_number.max'               => __('validation.max', ['attribute' => __('attributes.identity_number'), 'max' => 255]),

            'national_id.required'              => __('validation.required', ['attribute' => __('attributes.national_id')]),
            'national_id.string'                => __('validation.string', ['attribute' => __('attributes.national_id')]),
            'national_id.max'                   => __('validation.max', ['attribute' => __('attributes.national_id'), 'max' => 255]),

            'address.required'                  => __('validation.required', ['attribute' => __('attributes.address')]),
            'address.string'                    => __('validation.string', ['attribute' => __('attributes.address')]),
            'address.max'                       => __('validation.max', ['attribute' => __('attributes.address'), 'max' => 255]),

            'driving_license.required'          => __('validation.required', ['attribute' => __('attributes.driving_license')]),
            'driving_license.string'            => __('validation.string', ['attribute' => __('attributes.driving_license')]),
            'driving_license.max'               => __('validation.max', ['attribute' => __('attributes.driving_license'), 'max' => 255]),

            'car_license.required'              => __('validation.required', ['attribute' => __('attributes.car_license')]),
            'car_license.string'                => __('validation.string', ['attribute' => __('attributes.car_license')]),
            'car_license.max'                   => __('validation.max', ['attribute' => __('attributes.car_license'), 'max' => 255]),

            'car_model.required'                => __('validation.required', ['attribute' => __('attributes.car_model')]),
            'car_model.string'                  => __('validation.string', ['attribute' => __('attributes.car_model')]),

            'car_brand.required'                => __('validation.required', ['attribute' => __('attributes.car_brand')]),
            'car_brand.string'                  => __('validation.string', ['attribute' => __('attributes.car_brand')]),

            'car_color.required'                => __('validation.required', ['attribute' => __('attributes.car_color')]),
            'car_color.string'                  => __('validation.string', ['attribute' => __('attributes.car_color')]),

            'car_plate_number.required'         => __('validation.required', ['attribute' => __('attributes.car_plate_number')]),
            'car_plate_number.string'           => __('validation.string', ['attribute' => __('attributes.car_plate_number')]),
            'car_plate_number.max'              => __('validation.max', ['attribute' => __('attributes.car_plate_number'), 'max' => 255]),

            'work_area.required'                => __('validation.required', ['attribute' => __('attributes.work_area')]),
            'work_area.string'                  => __('validation.string', ['attribute' => __('attributes.work_area')]),
            'work_area.max'                     => __('validation.max', ['attribute' => __('attributes.work_area'), 'max' => 255]),
        ];
    }
}
