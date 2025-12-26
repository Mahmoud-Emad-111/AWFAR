<?php

namespace App\Http\Requests\Admin\Coupon;

use Illuminate\Foundation\Http\FormRequest;

class StoreCouponRequest extends FormRequest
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

            'code'          => ['required', 'string', 'max:255' , 'unique:coupons'],
            'value'         => ['required', 'numeric'],
            'percentage'    => ['required', 'boolean'],
            'max_use'       => ['required', 'numeric'],
            'max_use_user'  => ['required', 'numeric'],
            'start_date'    => ['required', 'date'],
            'end_date'      => ['required', 'date'],
            'status'        => ['required', 'boolean'],
            'description'   => ['nullable', 'string'],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'percentage'    => $this->percentage == 'true' ? 1 : 0,
            'status'        => $this->status == 'true' ? 1 : 0,
        ]);
    }

    /**
     * Get the validated data from the request.
     */
    public function validated(): array
    {
        $validated = parent::validated();
        $validated['percentage']    = $this->percentage == 'true' ? 1 : 0;
        $validated['status']        = $this->status == 'true' ? 1 : 0;
        return $validated;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'code.required'         => __('messages.code_required' , ['attribute' => __('messages.code')]),
            'code.string'           => __('messages.code_string' , ['attribute' => __('messages.code')]),
            'code.max'              => __('messages.code_max' , ['attribute' => __('messages.code')]),
            'code.unique'           => __('messages.code_unique' , ['attribute' => __('messages.code')]),

            'value.required'        => __('messages.value_required' , ['attribute' => __('messages.value')]),
            'value.numeric'         => __('messages.value_numeric' , ['attribute' => __('messages.value')]),

            'percentage.required'   => __('messages.percentage_required' , ['attribute' => __('messages.percentage')]),
            'percentage.boolean'    => __('messages.percentage_boolean' , ['attribute' => __('messages.percentage')]),

            'max_use.required'      => __('messages.max_use_required' , ['attribute' => __('messages.max_use')]),
            'max_use.numeric'       => __('messages.max_use_numeric' , ['attribute' => __('messages.max_use')]),

            'max_use_user.required' => __('messages.max_use_user_required' , ['attribute' => __('messages.max_use_user')]),
            'max_use_user.numeric'  => __('messages.max_use_user_numeric' , ['attribute' => __('messages.max_use_user')]),

            'start_date.required'   => __('messages.start_date_required' , ['attribute' => __('messages.start_date')]),
            'start_date.date'       => __('messages.start_date_date' , ['attribute' => __('messages.start_date')]),

            'end_date.required'     => __('messages.end_date_required' , ['attribute' => __('messages.end_date')]),
            'end_date.date'         => __('messages.end_date_date' , ['attribute' => __('messages.end_date')]),

            'status.required'       => __('messages.status_required' , ['attribute' => __('messages.status')]),
            'status.boolean'        => __('messages.status_boolean' , ['attribute' => __('messages.status')]),

            'description.string'    => __('messages.description_string' , ['attribute' => __('messages.description')]),
        ];
    }
}
