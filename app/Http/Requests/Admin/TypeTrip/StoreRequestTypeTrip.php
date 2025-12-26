<?php

namespace App\Http\Requests\Admin\TypeTrip;

use App\Rules\Media;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequestTypeTrip extends FormRequest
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
            'name'              => ['required', 'string', 'max:255'],
            'price'             => ['required', 'numeric'], // Add 'numeric' to validate 'price' as 'number
            'description'       => ['required', 'string'],
            'is_active'         => ['required', 'boolean'],
            'image'             => [new Media],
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
            'name.required'             => __('messages.name_required', ['attribute' => __('messages.name')]),
            'name.string'               => __('messages.name_string', ['attribute' => __('messages.name')]),
            'name.max'                  => __('messages.name_max', ['attribute' => __('messages.name'), 'max' => 255]),

            'price.required'            => __('messages.price_required', ['attribute' => __('messages.price')]),
            'price.numeric'             => __('messages.price_numeric', ['attribute' => __('messages.price')]),

            'description.required'      => __('messages.description_required', ['attribute' => __('messages.description')]),
            'description.string'        => __('messages.description_string', ['attribute' => __('messages.description')]),

            'is_active.required'        => __('messages.is_active_required', ['attribute' => __('messages.is_active')]),
            'is_active.boolean'         => __('messages.is_active_boolean', ['attribute' => __('messages.is_active')]),
        ];
    }
}
