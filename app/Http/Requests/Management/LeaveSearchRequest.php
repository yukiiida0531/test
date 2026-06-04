<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class LeaveSearchRequest extends FormRequest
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
            'dept_id' => 'nullable|alpha_num|size:3',
            'employee' => 'nullable|numeric',
            'leave_type' => 'nullable|numeric',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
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
            'dept_id' => '部署',
            'employee' => '社員',
            'leave_type' => '休業区分',
            'start_date' => '開始日',
            'end_date' => '終了日',
        ];
    }
}