<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class AggregateMonthlySearchRequest extends FormRequest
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
          'monthly_start_year' => 'required|numeric|between:2019,2050',
          'monthly_start_month' => 'required|numeric|between:1,12',
          'monthly_end_year' => 'required|numeric|between:2019,2050',
          'monthly_end_month' => 'required|numeric|between:1,12',
          'monthly_group_company' => 'nullable|size:1',
          'monthly_dept' => 'nullable|alpha_num',
          'monthly_pic' => 'nullable|alpha_num',
          'monthly_project_id' => 'nullable',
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
          'monthly_start_year' => '年（開始）',
          'monthly_start_month' => '月（開始）',
          'monthly_end_year' => '年（終了）',
          'monthly_end_month' => '月（終了）',
          'monthly_group_company' => '会社',
          'monthly_dept' => '部署',
          'monthly_pic' => '社員名',
          'monthly_project_id' => 'プロジェクトコード',
        ];
    }
}
