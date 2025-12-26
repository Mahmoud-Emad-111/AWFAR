<?php

namespace App\Http\Requests\Api\v1\Client\RateTrip;

use Illuminate\Foundation\Http\FormRequest;

class StoreRateRequest extends FormRequest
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
            'rate'      =>  ['required', 'numeric', 'min:1', 'max:5'],
            'comment'   =>  ['nullable', 'string'],
        ];
    }


    public function messages(): array
    {
        return [
            'rate.required'         => __('client.rate_required' , ['attribute' => __('client.rate')]),
            'rate.numeric'          => __('client.rate_numeric' , ['attribute' => __('client.rate')]),
            'rate.min'              => __('client.rate_min' , ['attribute' => __('client.rate')]),
            'rate.max'              => __('client.rate_max' , ['attribute' => __('client.rate')]),

            'comment.string'        => __('client.comment_string' , ['attribute' => __('client.comment')]),
        ];
    }
}
