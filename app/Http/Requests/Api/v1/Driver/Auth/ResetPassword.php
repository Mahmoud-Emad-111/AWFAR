<?php

namespace App\Http\Requests\Api\v1\Driver\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ResetPassword extends FormRequest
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
            'new_password' => ['required', 'string', 'min:8' , 'confirmed'],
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
            'new_password.required'     => __('validation.required', ['attribute' => __('attributes.new_password')]),
            'new_password.min'          => __('validation.min.string', ['attribute' => __('attributes.new_password'), 'min' => 8]),
            'new_password.confirmed'    => __('validation.confirmed', ['attribute' => __('attributes.new_password')]),
        ];
    }
}
