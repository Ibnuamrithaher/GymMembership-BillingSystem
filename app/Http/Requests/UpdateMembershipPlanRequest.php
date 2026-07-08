<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMembershipPlanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('membership_plans')->ignore($this->membership_plan->id ?? $this->membership_plan)->whereNull('deleted_at')
            ],
            'description' => 'nullable|string',
            'monthly_price' => 'required|numeric|min:0',
        ];
    }
}
