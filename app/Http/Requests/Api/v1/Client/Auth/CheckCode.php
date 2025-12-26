<?php

namespace App\Http\Requests\Api\v1\Client\Auth;

use Illuminate\Foundation\Http\FormRequest;

class CheckCode extends FormRequest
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
            'phone' => ['required', 'string', 'exists:clients,phone'],
            'code' => ['required' , 'string']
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
            'phone.required' => __('validation.required', ['attribute' => __('attributes.phone')]),
            'phone.exists'   => __('validation.exists', ['attribute' => __('attributes.phone')]),

            'code.required' => __('validation.required', ['attribute' => __('attributes.code')]),
            'code.exists'   => __('validation.exists', ['attribute' => __('attributes.code')]),
        ];
    }
}
