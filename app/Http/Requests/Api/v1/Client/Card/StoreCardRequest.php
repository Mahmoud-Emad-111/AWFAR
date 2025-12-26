<?php

namespace App\Http\Requests\Api\v1\Client\Card;

use Illuminate\Foundation\Http\FormRequest;
use LVR\CreditCard\CardExpirationDate;
use LVR\CreditCard\CardExpirationYear;
use LVR\CreditCard\CardNumber;

class StoreCardRequest extends FormRequest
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
            'card_number'       =>   ['required', new CardNumber(), 'unique:cards,card_number'],
            'card_holder_name'  =>   ['required', 'string', 'max:255'],
            'expiry_date'       =>   ['required', new CardExpirationDate( 'm/y'), 'after:today'],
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
            'card_number.required'      => __('validation.required', ['attribute' => __('Card Number')]),
            'card_number.string'        => __('validation.string', ['attribute' => __('Card Number')]),
            'card_number.unique'        => __('validation.unique', ['attribute' => __('Card Number')]),
            'card_number.min'           => __('validation.min.string', ['attribute' => __('Card Number'), 'min' => 16]),
            'card_number.max'           => __('validation.max.string', ['attribute' => __('Card Number'), 'max' => 16]),

            'card_holder_name.required' => __('validation.required', ['attribute' => __('Card Holder Name')]),
            'card_holder_name.string'   => __('validation.string', ['attribute' => __('Card Holder Name')]),
            'card_holder_name.max'      => __('validation.max.string', ['attribute' => __('Card Holder Name'), 'max' => 255]),

            'expiry_date.required'      => __('validation.required', ['attribute' => __('Expiry Date')]),
            'expiry_date.string'        => __('validation.string', ['attribute' => __('Expiry Date')]),
            'expiry_date.max'           => __('validation.max.string', ['attribute' => __('Expiry Date'), 'max' => 255]),
            'expiry_date.after'         => __('validation.after', ['attribute' => __('Expiry Date')]),
        ];
    }
}
