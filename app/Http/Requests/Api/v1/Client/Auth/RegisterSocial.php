<?php

namespace App\Http\Requests\Api\v1\Auth;

use App\Rules\Media;
use Illuminate\Foundation\Http\FormRequest;

class RegisterSocial extends FormRequest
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

            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['sometimes', 'string', 'email', 'max:255'],
            'device_token'          => ['required', 'string'],


        ];
    }

    /**
     * Custom message for validation
     *
     * @return array<string, string>
     */


    public function messages()
    {
        return [
            'name.required'         => __('validation.required', ['attribute' => __('dashboard.name')]),
            'name.string'           => __('validation.string', ['attribute' => __('dashboard.name')]),
            'name.max'              => __('validation.max.string', ['attribute' => __('dashboard.name'), 'max' => 255]),

            'email.required'        => __('validation.required', ['attribute' => __('dashboard.email')]),
            'email.string'          => __('validation.string', ['attribute' => __('dashboard.email')]),
            'email.email'           => __('validation.email', ['attribute' => __('dashboard.email')]),
            'email.max'             => __('validation.max.string', ['attribute' => __('dashboard.email'), 'max' => 255]),
            'email.unique'          => __('validation.unique', ['attribute' => __('dashboard.email')]),

            'device_token.required' => __('validation.required', ['attribute' => __('dashboard.device_token')]),
            'device_token.string'   => __('validation.string', ['attribute' => __('dashboard.device_token')]),

        ];
    }
}
