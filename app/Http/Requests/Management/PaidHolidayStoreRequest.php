<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class paidholidayStoreRequest extends FormRequest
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
            'granted_days' => 'required-if:mode,1|numeric',
            'carryover_days' => 'required-if:mode,1|numeric',
            'used_days' => 'required-if:mode,1|numeric',
            'total_working_days' => 'required-if:mode,2|numeric',
            'attendance_days' => 'required-if:mode,2|numeric',
        ];
    }

    /**
     * Set custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'granted_days' => '付与日数',
            'carryover_days' => '前期繰越',
            'used_days' => '消化日数',
            'total_working_days' => '全労働日数',
            'attendance_days' => '出勤日数',
       ];
    }
    public function messages() {
        return [
            'granted_days.required_if' => ':attribute は必須です。',
            'carryover_days.required_if' => ':attribute は必須です。',
            'used_days.required_if' => ':attribute は必須です。',
            'total_working_days.required_if' => ':attribute は必須です。',
            'attendance_days.required_if' => ':attribute は必須です。',
        ];
    }
  }