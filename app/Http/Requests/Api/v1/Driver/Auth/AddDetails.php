<?php

namespace App\Http\Requests\Api\v1\Driver\Auth;

use Illuminate\Foundation\Http\FormRequest;

class AddDetails extends FormRequest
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
            'full_name'     => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'unique:drivers,email'],
            'password'      => ['required', 'string', 'min:8' , 'confirmed'],
            'car_number'=>'required',
            'car_model'=>'required',
            'car_brand'=>'required',
            'car_color'=>'required',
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
            'full_name.required'    => __('validation.required', ['attribute' => __('attributes.full_name')]),
            'full_name.string'      => __('validation.string', ['attribute' => __('attributes.full_name')]),
            'full_name.max'         => __('validation.max.string', ['attribute' => __('attributes.full_name'), 'max' => 255]),
            'email.required'        => __('validation.required', ['attribute' => __('attributes.email')]),
            'email.email'           => __('validation.email', ['attribute' => __('attributes.email')]),
            'email.unique'          => __('validation.unique', ['attribute' => __('attributes.email')]),
            'password.required'     => __('validation.required', ['attribute' => __('attributes.password')]),
            'password.string'       => __('validation.string', ['attribute' => __('attributes.password')]),
            'password.min'          => __('validation.min.string', ['attribute' => __('attributes.password'), 'min' => 8]),
            'password.confirmed'    => __('validation.confirmed', ['attribute' => __('attributes.password')]),
        ];
    }
}
