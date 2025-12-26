<?php

namespace App\Http\Requests\Api\v1\Driver\Trip;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatus extends FormRequest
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
            'status'    =>  ['required' , 'string' , 'in:meeting,waiting,going']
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
            'status.required'       =>  __('messages.status_required' , ['attribute' => 'status']),
            'status.string'         =>  __('messages.status_string' , ['attribute' => 'status']),
            'status.in'             =>  __('messages.status_in' , ['attribute' => 'status']),
        ];
    }
}
