<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends FormRequest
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

    protected function prepareForValidation()
    {
        if ($this->has('phone') && $this->phone) {
            $phone = preg_replace('/[^0-9]/', '', $this->phone);
            
            if (str_starts_with($phone, '08')) {
                $phone = '628' . substr($phone, 2);
            } elseif (str_starts_with($phone, '8')) {
                $phone = '628' . substr($phone, 1);
            } elseif (str_starts_with($phone, '0')) {
                $phone = '62' . substr($phone, 1);
            }
            
            $this->merge([
                'phone' => $phone
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('members')->ignore($this->member->id ?? $this->member)->whereNull('deleted_at')
            ],
            'address' => 'nullable|string',
            'join_date' => 'required|date',
            'subscription_end_date' => 'nullable|date|after_or_equal:join_date',
            'membership_plan_id' => 'required|exists:membership_plans,id',
            'status' => 'required|in:active,suspend',
        ];
    }
}
