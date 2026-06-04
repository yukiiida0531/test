<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeSearchRequest extends FormRequest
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
            'group_company_id' => 'nullable|alpha|size:1',
            'dept_id' => 'nullable|alpha_num|size:3',
            'user_id' => 'nullable|numeric',
            'enrollment_type' => 'nullable|numeric',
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
          'enrollment_type' => '在籍者／退職者',
        ];
    }
}
