<?php

namespace App\Http\Requests\Admin\Trip;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequestTrip extends FormRequest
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
            'client_id'         => ['sometimes', 'integer', 'exists:clients,id'],
            'driver_id'         => ['sometimes', 'integer', 'exists:drivers,id'],
            'type_trip_id'      => ['sometimes', 'integer', 'exists:type_trips,id'],
            'from'              => ['sometimes', 'string', 'max:255'],
            'to'                => ['sometimes', 'string', 'max:255'],
            'start_at'          => ['sometimes', 'date'],
            'end_at'            => ['sometimes', 'date'],
            'status'            => ['sometimes', 'string', 'in:pending,accepted,completed,cancelled'],
            'price'             => ['sometimes', 'numeric'],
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
            'client_id.integer'         => __('messages.client_id_integer' , ['attribute' => __('labels.client_id')]),
            'client_id.exists'          => __('messages.client_id_exists' , ['attribute' => __('labels.client_id')]),

            'driver_id.integer'         => __('messages.driver_id_integer' , ['attribute' => __('labels.driver_id')]),
            'driver_id.exists'          => __('messages.driver_id_exists' , ['attribute' => __('labels.driver_id')]),

            'type_trip_id.integer'      => __('messages.type_trip_id_integer' , ['attribute' => __('labels.type_trip_id')]),
            'type_trip_id.exists'       => __('messages.type_trip_id_exists' , ['attribute' => __('labels.type_trip_id')]),

            'from.string'               => __('messages.from_string' , ['attribute' => __('labels.from')]),
            'from.max'                  => __('messages.from_max' , ['attribute' => __('labels.from')]),

            'to.string'                 => __('messages.to_string' , ['attribute' => __('labels.to')]),
            'to.max'                    => __('messages.to_max' , ['attribute' => __('labels.to')]),

            'start_at.date'             => __('messages.start_at_date' , ['attribute' => __('labels.start_at')]),

            'end_at.date'               => __('messages.end_at_date' , ['attribute' => __('labels.end_at')]),

            'status.string'             => __('messages.status_string' , ['attribute' => __('labels.status')]),
            'status.in'                 => __('messages.status_in' , ['attribute' => __('labels.status')]),

            'price.numeric'             => __('messages.price_numeric' , ['attribute' => __('labels.price')]),
        ];
    }
}
