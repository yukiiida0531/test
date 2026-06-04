<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class AggregateProjectCostSearchRequest extends FormRequest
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
          'project_start_year' => 'required|numeric|between:2019,2050',
          'project_start_month' => 'required|numeric|between:1,12',
          'project_end_year' => 'required|numeric|between:2019,2050',
          'project_end_month' => 'required|numeric|between:1,12',
          'project_company_id' => 'nullable',
          'project_company_name' => 'nullable',
          'project_project_id' => 'nullable',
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
          'project_start_year' => '年（開始）',
          'project_start_month' => '月（開始）',
          'project_end_year' => '年（終了）',
          'project_end_month' => '月（終了）',
          'project_company_id' => '取引先コード',
          'project_company_name' => '取引先名',
          'project_project_id' => 'プロジェクトコード',
        ];
    }

}
