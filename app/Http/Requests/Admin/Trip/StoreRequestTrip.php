<?php

namespace App\Http\Requests\Admin\Trip;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequestTrip extends FormRequest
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
            'driver_id'         => ['required', 'integer', 'exists:drivers,id'],
            'type_trip_id'      => ['required', 'integer', 'exists:type_trips,id'],
            'from'              => ['required', 'string', 'max:255'],
            'to'                => ['required', 'string', 'max:255'],
            'start_at'          => ['required', 'date'],
            'end_at'            => ['nullable', 'date'],
            'status'            => ['required', 'string', 'in:pending,accepted,completed,cancelled'],
            'price'             => ['required', 'numeric'],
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
            'driver_id.required'        => __('messages.driver_id_required' , ['attribute' => __('labels.driver_id')]),
            'driver_id.integer'         => __('messages.driver_id_integer' , ['attribute' => __('labels.driver_id')]),
            'driver_id.exists'          => __('messages.driver_id_exists' , ['attribute' => __('labels.driver_id')]),

            'type_trip_id.required'     => __('messages.type_trip_id_required' , ['attribute' => __('labels.type_trip_id')]),
            'type_trip_id.integer'      => __('messages.type_trip_id_integer' , ['attribute' => __('labels.type_trip_id')]),
            'type_trip_id.exists'       => __('messages.type_trip_id_exists' , ['attribute' => __('labels.type_trip_id')]),

            'from.required'             => __('messages.from_required' , ['attribute' => __('labels.from')]),
            'from.string'               => __('messages.from_string' , ['attribute' => __('labels.from')]),
            'from.max'                  => __('messages.from_max' , ['attribute' => __('labels.from')]),

            'to.required'               => __('messages.to_required' , ['attribute' => __('labels.to')]),
            'to.string'                 => __('messages.to_string' , ['attribute' => __('labels.to')]),
            'to.max'                    => __('messages.to_max' , ['attribute' => __('labels.to')]),

            'start_at.required'         => __('messages.start_at_required' , ['attribute' => __('labels.start_at')]),
            'start_at.date'             => __('messages.start_at_date' , ['attribute' => __('labels.start_at')]),

            'end_at.date'               => __('messages.end_at_date' , ['attribute' => __('labels.end_at')]),
            'end_at.nullable'           => __('messages.end_at_nullable' , ['attribute' => __('labels.end_at')]),

            'status.required'           => __('messages.status_required' , ['attribute' => __('labels.status')]),
            'status.string'             => __('messages.status_string' , ['attribute' => __('labels.status')]),
            'status.in'                 => __('messages.status_in' , ['attribute' => __('labels.status')]),

            'price.required'            => __('messages.price_required' , ['attribute' => __('labels.price')]),
            'price.numeric'             => __('messages.price_numeric' , ['attribute' => __('labels.price')]),
        ];
    }
}
