<?php

namespace App\Http\Requests\Api\v1\Client\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ChangePassword extends FormRequest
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
            'old_password'      => ['required' , 'string' , 'min:8'],
            'new_password'      => ['required' , 'string' , 'min:8' , 'confirmed'],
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
            'old_password.required'     => __('validation.required' , ['attribute' => __('attributes.old_password')]),
            'old_password.string'       => __('validation.string' , ['attribute' => __('attributes.old_password')]),
            'old_password.min'          => __('validation.min' , ['attribute' => __('attributes.old_password')]),

            'new_password.required'     => __('validation.required' , ['attribute' => __('attributes.new_password')]),
            'new_password.string'       => __('validation.string' , ['attribute' => __('attributes.new_password')]),
            'new_password.min'          => __('validation.min' , ['attribute' => __('attributes.new_password')]),
        ];
    }
}
