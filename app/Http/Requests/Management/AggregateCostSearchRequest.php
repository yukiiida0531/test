<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class AggregateCostSearchRequest extends FormRequest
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
          'cost_start_year' => 'required|numeric|between:2019,2050',
          'cost_start_month' => 'required|numeric|between:1,12',
          'cost_end_year' => 'required|numeric|between:2019,2050',
          'cost_end_month' => 'required|numeric|between:1,12',
          'cost_group_company' => 'nullable|size:1',
          'cost_dept' => 'nullable|alpha_num',
          'cost_project_id' => 'nullable',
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
          'cost_start_year' => '年（開始）',
          'cost_start_month' => '月（開始）',
          'cost_end_year' => '年（終了）',
          'cost_end_month' => '月（終了）',
          'cost_group_company' => '会社',
          'cost_dept' => '部署',
          'cost_project_id' => 'プロジェクトコード',
        ];
    }

}
