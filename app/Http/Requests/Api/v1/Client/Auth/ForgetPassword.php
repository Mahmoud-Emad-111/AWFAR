<?php

namespace App\Http\Requests\Api\v1\Client\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ForgetPassword extends FormRequest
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
            'phone' =>   ['required', 'string', 'exists:clients,phone'],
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
            'phone.required'    =>  __('validation.required', ['attribute' => __('validation.attributes.phone')]),
            'phone.string'      =>  __('validation.string', ['attribute' => __('validation.attributes.phone')]),
            'phone.exists'      =>  __('validation.exists', ['attribute' => __('validation.attributes.phone')]),
        ];
    }
}
