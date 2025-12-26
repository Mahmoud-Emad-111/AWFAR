<?php

namespace App\Http\Requests\Admin\Coupon;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCouponRequest extends FormRequest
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
            'code'          => ['sometimes', 'string', 'max:255'],
            'value'         => ['sometimes', 'numeric'],
            'percentage'    => ['sometimes', 'boolean'],
            'max_use'       => ['sometimes', 'numeric'],
            'max_use_user'  => ['sometimes', 'numeric'],
            'start_date'    => ['sometimes', 'date'],
            'end_date'      => ['sometimes', 'date'],
            'status'        => ['sometimes', 'boolean'],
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
     * Get data to be validated from the request.
     */
    public function validationData(): array
    {
        $data = $this->all();
        $data['percentage']    = $this->percentage == 'true' ? 1 : 0;
        $data['status']        = $this->status == 'true' ? 1 : 0;
        return $data;
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'code'          => 'coupon code',
            'value'         => 'coupon value',
            'percentage'    => 'coupon percentage',
            'max_use'       => 'coupon max use',
            'max_use_user'  => 'coupon max use user',
            'start_date'    => 'coupon start date',
            'end_date'      => 'coupon end date',
            'status'        => 'coupon status',
            'description'   => 'coupon description',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->start_date && $this->end_date) {
                if ($this->start_date > $this->end_date) {
                    $validator->errors()->add('start_date', __('validation.after', ['attribute' => 'start date', 'date' => 'end date']));
                }
            }
        });
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'code.required'         => __('validation.required', ['attribute' => 'coupon code']),
            'code.string'           => __('validation.string', ['attribute' => 'coupon code']),

            'value.required'        => __('validation.required', ['attribute' => 'coupon value']),
            'value.numeric'         => __('validation.numeric', ['attribute' => 'coupon value']),

            'percentage.required'   => __('validation.required', ['attribute' => 'coupon percentage']),
            'percentage.boolean'    => __('validation.boolean', ['attribute' => 'coupon percentage']),

            'max_use.required'      => __('validation.required', ['attribute' => 'coupon max use']),
            'max_use.numeric'       => __('validation.numeric', ['attribute' => 'coupon max use']),

            'max_use_user.required' => __('validation.required', ['attribute' => 'coupon max use user']),
            'max_use_user.numeric'  => __('validation.numeric', ['attribute' => 'coupon max use user']),

            'start_date.required'   => __('validation.required', ['attribute' => 'coupon start date']),
            'start_date.date'       => __('validation.date', ['attribute' => 'coupon start date']),

            'end_date.required'     => __('validation.required', ['attribute' => 'coupon end date']),
            'end_date.date'         => __('validation.date', ['attribute' => 'coupon end date']),

            'status.required'       => __('validation.required', ['attribute' => 'coupon status']),
            'status.boolean'        => __('validation.boolean', ['attribute' => 'coupon status']),

            'description.string'    => __('validation.string', ['attribute' => 'coupon description']),

        ];
    }
}
