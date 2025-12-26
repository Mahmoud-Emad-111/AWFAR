<?php

namespace App\Http\Requests\Api\v1\Driver\Auth;

use Illuminate\Foundation\Http\FormRequest;

class Login extends FormRequest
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
    public function rules()
    {
        return [
            "phone"        => ["required", "string", "exists:drivers,phone" , "max:13"],
            'password'     => ['required', 'string', 'min:8' , 'max:255'],
        ];
    }

    /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
        return [
            "phone.exists" => __('validation.exists', ['attribute' => __('attributes.phone')]),
            'phone.required'        => __('validation.required', ['attribute' => __('attributes.phone')]),
            'phone.string'          => __('validation.string', ['attribute' => __('attributes.phone')]),
            'phone.max'             => __('validation.max', ['attribute' => __('attributes.phone'), 'max' => 13]),

            'password.required'     => __('validation.required', ['attribute' => __('attributes.password')]),
            'password.string'       => __('validation.string', ['attribute' => __('attributes.password')]),
            'password.min'          => __('validation.min.string', ['attribute' => __('attributes.password'), 'min' => 8]),

        ];
    }
}
