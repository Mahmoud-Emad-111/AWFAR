<?php

namespace App\Http\Requests\Api\v1\Driver\Auth;

use App\Rules\Media;
use Illuminate\Foundation\Http\FormRequest;

class UploadFile extends FormRequest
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
            'image'             => ['sometimes', new Media],
            'id_front'          => ['sometimes', new Media],
            'id_back'           => ['sometimes', new Media],
            'license_front'     => ['sometimes', new Media],
            'license_back'      => ['sometimes', new Media],
            'car_license_front' => ['sometimes', new Media],
            'car_license_back'  => ['sometimes', new Media],
            'criminal_record'   => ['sometimes', new Media],
            'car_front'         => ['sometimes', new Media],
            'car_back'          => ['sometimes', new Media],
            'car_brand'         => ['sometimes', 'string', 'max:255'],
            'work_area'         => ['sometimes', 'string', 'max:255'],
        ];
    }


    /**
     * Custom message for validation
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'car_brand.required'                => __('validation.required', ['attribute' => __('attributes.car_brand')]),
            'car_brand.string'                  => __('validation.string', ['attribute' => __('attributes.car_brand')]),
            'car_brand.max'                     => __('validation.max', ['attribute' => __('attributes.car_brand'), 'max' => 255]),

            'work_area.required'                => __('validation.required', ['attribute' => __('attributes.work_area')]),
            'work_area.string'                  => __('validation.string', ['attribute' => __('attributes.work_area')]),
            'work_area.max'                     => __('validation.max', ['attribute' => __('attributes.work_area'), 'max' => 255]),
        ];
    }
}
