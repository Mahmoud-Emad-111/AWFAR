<?php

namespace App\Http\Requests\Api\v1\Client\Auth;

use App\Rules\Media;
use Illuminate\Foundation\Http\FormRequest;

class EditProfile extends FormRequest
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

            "first_name"        => ["sometimes", "string", "max:255"],
            "last_name"         => ["sometimes", "string", "max:255"],
            "full_name"         => ["sometimes", "string", "max:255"],
            "email"             => ["sometimes", "string", "email", "max:255"],
            "phone"             => ["sometimes", "string", "max:255"],
            "address"           => ["sometimes", "string", "max:255"],
            "birth_date"        => ["sometimes", "date"],
            'image'             => ['sometimes', new Media],
            "password"          => ["sometimes", "string", "min:8" , "confirmed"],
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
            'full_name.required'                => __('validation.required', ['attribute' => __('attributes.full_name')]),
            'full_name.string'                  => __('validation.string', ['attribute' => __('attributes.full_name')]),
            'full_name.max'                     => __('validation.max', ['attribute' => __('attributes.full_name'), 'max' => 255]),

            'email.required'                    => __('validation.required', ['attribute' => __('attributes.email')]),
            'email.string'                      => __('validation.string', ['attribute' => __('attributes.email')]),
            'email.email'                       => __('validation.email', ['attribute' => __('attributes.email')]),
            'email.unique'                      => __('validation.unique', ['attribute' => __('attributes.email')]),

            'password.required'                 => __('validation.required', ['attribute' => __('attributes.password')]),
            'password.string'                   => __('validation.string', ['attribute' => __('attributes.password')]),
            'password.min'                      => __('validation.min.string', ['attribute' => __('attributes.password'), 'min' => 8]),
            'password.confirmed'                => __('validation.confirmed', ['attribute' => __('attributes.password')]),
        ];
    }
}
