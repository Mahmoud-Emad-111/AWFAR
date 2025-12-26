<?php

namespace App\Http\Requests\Api\Client\Trip;

use Illuminate\Foundation\Http\FormRequest;
use LVR\CreditCard\CardExpirationDate;
use LVR\CreditCard\CardNumber;

class CreateTripRequest extends FormRequest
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
            'type_trip_id'          =>  ['required', 'integer', 'exists:type_trips,id'],
            'from'                  =>  ['required', 'string'],
            'to'                    =>  ['required', 'string'],
            'from_lat'              =>  ['required', 'string'],
            'from_long'             =>  ['required', 'string'],
            'to_lat'                =>  ['required', 'string'],
            'to_long'               =>  ['required', 'string'],
            'price'                 =>  ['required', 'numeric'],
            'coupon'                =>  ['nullable', 'string' , 'exists:coupons,code'],
            'payment_method_type'   =>  ['required', 'string', 'in:cash,card'],
            //check if payment method is card and validate card data
            'card_number'       =>   ['required_if:payment_method_type,card', new CardNumber(), 'unique:cards,card_number'],
            'card_holder_name'  =>   ['required_if:payment_method_type,card', 'string', 'max:255'],
            'expiry_date'       =>   ['required_if:payment_method_type,card', new CardExpirationDate( 'm/y'), 'after:today'],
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
            'from.required'                 =>  __('validation.required', ['attribute' => __('attributes.from')]),
            'from.string'                   =>  __('validation.string', ['attribute' => __('attributes.from')]),

            'to.required'                   =>  __('validation.required', ['attribute' => __('attributes.to')]),
            'to.string'                     =>  __('validation.string', ['attribute' => __('attributes.to')]),

            'from_lat.required'             =>  __('validation.required', ['attribute' => __('attributes.from_lat')]),
            'from_lat.numeric'              =>  __('validation.numeric', ['attribute' => __('attributes.from_lat')]),

            'from_long.required'            =>  __('validation.required', ['attribute' => __('attributes.from_long')]),
            'from_long.numeric'             =>  __('validation.numeric', ['attribute' => __('attributes.from_long')]),

            'to_lat.required'               =>  __('validation.required', ['attribute' => __('attributes.to_lat')]),
            'to_lat.numeric'                =>  __('validation.numeric', ['attribute' => __('attributes.to_lat')]),

            'to_long.required'              =>  __('validation.required', ['attribute' => __('attributes.to_long')]),
            'to_long.numeric'               =>  __('validation.numeric', ['attribute' => __('attributes.to_long')]),

            'coupon.string'                 =>  __('validation.string', ['attribute' => __('attributes.coupon')]),
            'coupon.exists'                 =>  __('validation.exists', ['attribute' => __('attributes.coupon')]),

            'payment_method_type.required'  =>  __('validation.required', ['attribute' => __('attributes.payment_method_type')]),
            'payment_method_type.string'    =>  __('validation.string', ['attribute' => __('attributes.payment_method_type')]),
            'payment_method_type.in'        =>  __('validation.in', ['attribute' => __('attributes.payment_method_type')]),

            'card_number.required'          =>  __('validation.required', ['attribute' => __('attributes.card_number')]),
            'card_number.string'            =>  __('validation.string', ['attribute' => __('attributes.card_number')]),
            'card_number.min'               =>  __('validation.min.string', ['attribute' => __('attributes.card_number'), 'min' => 16]),
            'card_number.max'               =>  __('validation.max.string', ['attribute' => __('attributes.card_number'), 'max' => 16]),

            'card_holder_name.required'     =>  __('validation.required', ['attribute' => __('attributes.card_holder_name')]),
            'card_holder_name.string'       =>  __('validation.string', ['attribute' => __('attributes.card_holder_name')]),
            'card_holder_name.max'          =>  __('validation.max.string', ['attribute' => __('attributes.card_holder_name'), 'max' => 255]),

            'expiry_date.required'          =>  __('validation.required', ['attribute' => __('attributes.expiry_date')]),
            'expiry_date.string'            =>  __('validation.string', ['attribute' => __('attributes.expiry_date')]),
            'expiry_date.max'               =>  __('validation.max.string', ['attribute' => __('attributes.expiry_date'), 'max' => 255]),
            'expiry_date.after'             =>  __('validation.after', ['attribute' => __('attributes.expiry_date')]),
        ];
    }
}
