<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class paidholidaySearchRequest extends FormRequest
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
            'group_company_id' => 'nullable',
            'dept_id' => 'nullable|alpha_num|size:3',
            'user_id' => 'nullable|numeric',
            'base_date' => 'nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
            'used_days1' => 'nullable|numeric',
            'used_days2' => 'nullable|numeric',
            'left_days1' => 'nullable|numeric',
            'left_days2' => 'nullable|numeric',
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
            'group_company_id' => '所属会社',
            'dept_id' => '部署',
            'user_id' => '社員',
            'base_date' => '基準日',
            'used_days1' => '消化日数（自）',
            'used_days2' => '消化日数（至）',
            'left_days1' => '残り日数（自）',
            'left_days2' => '残り日数（至）',
        ];
    }
}