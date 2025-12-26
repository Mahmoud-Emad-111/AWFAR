<?php

namespace App\Http\Requests\Api\v1\Client\Trip;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportIssueRequest extends FormRequest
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
            'trip_id'       => ['required' , 'exists:trips,id'],
            'issue'             => ['required', 'string'],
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
            'trip_number.required'      => __('validation.required',['attribute' => 'trip number']),
            'trip_number.string'        => __('validation.string',['attribute' => 'trip number']),
            'trip_number.exists'        => __('validation.exists',['attribute' => 'trip number']),
            'trip_number.unique'        => __('validation.unique',['attribute' => 'trip number']),
            'issue.required'            => __('validation.required',['attribute' => 'issue']),
            'issue.string'              => __('validation.string',['attribute' => 'issue']),
        ];
    }
}
