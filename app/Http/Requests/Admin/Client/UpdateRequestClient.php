<?php

namespace App\Http\Requests\Admin\Client;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequestClient extends FormRequest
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
            'first_name'        =>  ['sometimes', 'string', 'max:255'],
            'last_name'         =>  ['sometimes', 'string', 'max:255'],
            'email'             =>  ['sometimes', 'string', 'email', 'max:255'],
            'phone'             =>  ['sometimes', 'string', 'max:255'],
            'address'           =>  ['sometimes', 'string', 'max:255'],
            'is_active'         =>  ['sometimes', 'boolean'],
            'birth_date'        =>  ['sometimes', 'date'],
            'image'             =>  ['sometimes', new Media],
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
            'first_name.string'         => __('validation.string' , ['attribute' => __('validation.attributes.first_name')]),
            'first_name.max'            => __('validation.max.string' , ['attribute' => __('validation.attributes.first_name')]),

            'last_name.string'          => __('validation.string' , ['attribute' => __('validation.attributes.last_name')]),
            'last_name.max'             => __('validation.max.string' , ['attribute' => __('validation.attributes.last_name')]),

            'email.string'              => __('validation.string' , ['attribute' => __('validation.attributes.email')]),
            'email.email'               => __('validation.email' , ['attribute' => __('validation.attributes.email')]),
            'email.max'                 => __('validation.max.string' , ['attribute' => __('validation.attributes.email')]),
            'email.unique'              => __('validation.unique' , ['attribute' => __('validation.attributes.email')]),

            'phone.string'              => __('validation.string' , ['attribute' => __('validation.attributes.phone')]),
            'phone.max'                 => __('validation.max.string' , ['attribute' => __('validation.attributes.phone')]),

            'address.string'            => __('validation.string' , ['attribute' => __('validation.attributes.address')]),
            'address.max'               => __('validation.max.string' , ['attribute' => __('validation.attributes.address')]),

            'is_active.boolean'         => __('validation.boolean' , ['attribute' => __('validation.attributes.is_active')]),

            'birth_date.date'           => __('validation.date' , ['attribute' => __('validation.attributes.birth_date')]),
        ];
    }
}
