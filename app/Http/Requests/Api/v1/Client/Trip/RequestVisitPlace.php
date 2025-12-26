<?php

namespace App\Http\Requests\Api\v1\Client\Trip;

use Illuminate\Foundation\Http\FormRequest;

class RequestVisitPlace extends FormRequest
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
            'from'          => ['required', 'string'],
            'to'            => ['required', 'string'],
            'from_lat'      => ['required', 'numeric'],
            'from_long'     => ['required', 'numeric'],
            'to_lat'        => ['required', 'numeric'],
            'to_long'       => ['required', 'numeric'],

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
            'from.required'     => __('validation.required', ['attribute' => 'from']),

            'to.required'       => __('validation.required', ['attribute' => 'to']),

            'from_lat.required' => __('validation.required', ['attribute' => 'from_lat']),

            'from_long.required' => __('validation.required', ['attribute' => 'from_long']),

            'to_lat.required'   => __('validation.required', ['attribute' => 'to_lat']),

            'to_long.required'   => __('validation.required', ['attribute' => 'to_long']),
        ];
    }
}
