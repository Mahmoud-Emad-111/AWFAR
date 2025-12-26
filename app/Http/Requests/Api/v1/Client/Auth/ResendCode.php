<?php

namespace App\Http\Requests\Api\v1\Client\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ResendCode extends FormRequest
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
            'code'   => ['required', 'string'],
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
            'code.required' => __('validation.required', ['attribute' => __('attributes.code')]),
            'code.exists'   => __('validation.exists', ['attribute' => __('attributes.code')]),
        ];
    }
}
