<?php

namespace App\Http\Requests\Api\v1\Client\Auth;

use Illuminate\Foundation\Http\FormRequest;

class Register extends FormRequest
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
            "phone"        => ["required", "string", "regex:/^([0-9\s\-\+\(\)]*)$/" , "max:13" , "unique:clients,phone" , 'min:13'],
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
            'phone.required'        => __('validation.required', ['attribute' => __('attributes.phone')]),
            'phone.string'          => __('validation.string', ['attribute' => __('attributes.phone')]),
            'phone.max'             => __('validation.max', ['attribute' => __('attributes.phone'), 'max' => 13]),
            'phone.regex'           => __('validation.regex', ['attribute' => __('attributes.phone')]),
            'phone.unique'          => __('validation.unique', ['attribute' => __('attributes.phone')]),
            'phone.min'             => __('validation.min.string', ['attribute' => __('attributes.phone'), 'min' => 13]),

        ];
    }
}
