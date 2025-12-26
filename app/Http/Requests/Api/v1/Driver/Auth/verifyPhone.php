<?php

namespace App\Http\Requests\Api\v1\Driver\Auth;

use Illuminate\Foundation\Http\FormRequest;

class verifyPhone extends FormRequest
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
            "phone"        => ["required", "string", "regex:/^([0-9\s\-\+\(\)]*)$/" , "max:13" , "exists:drivers,phone" , 'min:10'], // 'regex:/^([0-9\s\-\+\(\)]*)$/
            'code'         => ['required', 'string', 'min:4' , 'max:4'],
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
            'phone.required'        => __('validation.required', ['attribute' => __('attributes.phone')]),
            'phone.string'          => __('validation.string', ['attribute' => __('attributes.phone')]),
            'phone.max'             => __('validation.max.string', ['attribute' => __('attributes.phone'), 'max' => 13]),
            'phone.exists'          => __('validation.exists', ['attribute' => __('attributes.phone')]),
            'phone.regex'           => __('validation.regex', ['attribute' => __('attributes.phone')]),
            'code.required'         => __('validation.required', ['attribute' => __('attributes.code')]),
            'code.integer'          => __('validation.integer', ['attribute' => __('attributes.code')]),
            'code.min'              => __('validation.min.integer', ['attribute' => __('attributes.code'), 'min' => 4]),
            'code.max'              => __('validation.max.integer', ['attribute' => __('attributes.code'), 'max' => 4]),
        ];
    }
}
