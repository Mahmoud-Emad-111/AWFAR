<?php

namespace App\Http\Requests\Admin\Notification;

use Illuminate\Foundation\Http\FormRequest;

class StoreNotificationRequest extends FormRequest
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
            'title'         => ['required', 'string', 'max:255'],
            'body'          => ['required', 'string'],
            'type'          => ['required', 'boolean'],
            'clients'       => ['nullable', 'array'],
            'clients.*'     => ['required', 'exists:clients,id'],
            'drivers'       => ['nullable', 'array'],
            'drivers.*'     => ['required', 'exists:drivers,id'],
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
            'title.required'        => __('messages.title_required' , ['attribute' => __('messages.title')]),
            'title.string'          => __('messages.title_string' , ['attribute' => __('messages.title')]),
            'title.max'             => __('messages.title_max' , ['attribute' => __('messages.title')]),

            'body.required'         => __('messages.body_required' , ['attribute' => __('messages.body')]),
            'body.string'           => __('messages.body_string' , ['attribute' => __('messages.body')]),

            'type.required'         => __('messages.type_required' , ['attribute' => __('messages.type')]),
            'type.boolean'          => __('messages.type_boolean' , ['attribute' => __('messages.type')]),

            'clients.array'         => __('messages.clients_array' , ['attribute' => __('messages.clients')]),
            'clients.*.required'    => __('messages.clients_required' , ['attribute' => __('messages.clients')]),
            'clients.*.exists'      => __('messages.clients_exists' , ['attribute' => __('messages.clients')]),

            'drivers.array'         => __('messages.drivers_array' , ['attribute' => __('messages.drivers')]),
            'drivers.*.required'    => __('messages.drivers_required' , ['attribute' => __('messages.drivers')]),
            'drivers.*.exists'      => __('messages.drivers_exists' , ['attribute' => __('messages.drivers')]),
        ];

    }
}
