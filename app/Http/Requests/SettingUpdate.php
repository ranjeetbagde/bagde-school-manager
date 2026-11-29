<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingUpdate extends FormRequest
{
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
            'system_name' => 'required|string|min:3|max:255',
            'system_title' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:30',
            'system_email' => 'nullable|email|max:100',
            'address' => 'required|string|min:5|max:500',
            'state' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'current_session' => 'required|string|max:30',
            'timezone' => 'nullable|string|max:50',
            'currency' => 'nullable|string|max:10',
            'currency_symbol' => 'nullable|string|max:10',
            'date_format' => 'nullable|string|max:20',
            'language' => 'nullable|string|max:10',
            'affiliated_board' => 'nullable|string|max:100',
            'school_working_days' => 'nullable|string|max:50',
            'lock_exam' => 'nullable',
            'logo' => 'sometimes|nullable|image|mimes:jpeg,gif,png,jpg,webp|max:2048',
        ];
    }

    public function attributes()
    {
        return [
            'system_name' => 'School Name',
            'system_title' => 'School Code / Acronym',
            'system_email' => 'School Email',
            'current_session' => 'Academic Session',
            'pincode' => 'PIN Code',
            'affiliated_board' => 'Education Board',
        ];
    }
}
