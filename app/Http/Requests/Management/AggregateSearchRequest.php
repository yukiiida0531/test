<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class AggregateSearchRequest extends FormRequest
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
          'start_year' => 'required|numeric|between:2019,2050',
          'start_month' => 'required|numeric|between:1,12',
          'end_year' => 'required|numeric|between:2019,2050',
          'end_month' => 'required|numeric|between:1,12',
          'group_company' => 'nullable|size:1',
          'dept' => 'nullable|alpha_num',
          'project_id' => 'nullable',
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
          'start_year' => '年（開始）',
          'start_month' => '月（開始）',
          'end_year' => '年（終了）',
          'end_month' => '月（終了）',
          'group_company' => '会社',
          'dept' => '部署',
          'project_id' => 'プロジェクトコード',
        ];
    }

}
