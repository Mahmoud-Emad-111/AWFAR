<?php

namespace App\Http\Requests\Admin\Client;

use App\Rules\Media;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequestClient extends FormRequest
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
            // 'first_name'        =>  ['required', 'string', 'max:255'],
            'full_name'        =>  ['required', 'string', 'max:255'],
            // 'last_name'         =>  ['required', 'string', 'max:255'],
            'email'             =>  ['required', 'string', 'email', 'max:255', 'unique:clients'],
            'phone'             =>  ['required', 'string', 'max:255'],
            'address'           =>  ['required', 'string', 'max:255'],
            'password'          =>  ['required', 'string', 'min:8' , 'confirmed'],
            'is_active'         =>  ['sometimes', 'boolean'],
            'birth_date'        =>  ['required', 'date'],
            'image'             =>  [new Media],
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
            // 'first_name.required'       => __('validation.required' , ['attribute' => __('validation.attributes.first_name')]),
            // 'first_name.string'         => __('validation.string' , ['attribute' => __('validation.attributes.first_name')]),
            // 'first_name.max'            => __('validation.max.string' , ['attribute' => __('validation.attributes.first_name')]),

            // 'last_name.required'        => __('validation.required' , ['attribute' => __('validation.attributes.last_name')]),
            // 'last_name.string'          => __('validation.string' , ['attribute' => __('validation.attributes.last_name')]),
            // 'last_name.max'             => __('validation.max.string' , ['attribute' => __('validation.attributes.last_name')]),

            'email.required'            => __('validation.required' , ['attribute' => __('validation.attributes.email')]),
            'email.string'              => __('validation.string' , ['attribute' => __('validation.attributes.email')]),
            'email.email'               => __('validation.email' , ['attribute' => __('validation.attributes.email')]),
            'email.max'                 => __('validation.max.string' , ['attribute' => __('validation.attributes.email')]),
            'email.unique'              => __('validation.unique' , ['attribute' => __('validation.attributes.email')]),

            'phone.required'            => __('validation.required' , ['attribute' => __('validation.attributes.phone')]),
            'phone.string'              => __('validation.string' , ['attribute' => __('validation.attributes.phone')]),
            'phone.max'                 => __('validation.max.string' , ['attribute' => __('validation.attributes.phone')]),

            'address.required'          => __('validation.required' , ['attribute' => __('validation.attributes.address')]),
            'address.string'            => __('validation.string' , ['attribute' => __('validation.attributes.address')]),
            'address.max'               => __('validation.max.string' , ['attribute' => __('validation.attributes.address')]),

            'password.required'         => __('validation.required' , ['attribute' => __('validation.attributes.password')]),
            'password.string'           => __('validation.string' , ['attribute' => __('validation.attributes.password')]),
            'password.min'              => __('validation.min.string' , ['attribute' => __('validation.attributes.password')]),
            'password.confirmed'        => __('validation.confirmed' , ['attribute' => __('validation.attributes.password')]),

            'is_active.boolean'         => __('validation.boolean' , ['attribute' => __('validation.attributes.is_active')]),

            'birth_date.required'       => __('validation.required' , ['attribute' => __('validation.attributes.birth_date')]),
            'birth_date.date'           => __('validation.date' , ['attribute' => __('validation.attributes.birth_date')]),
        ];
    }
}
