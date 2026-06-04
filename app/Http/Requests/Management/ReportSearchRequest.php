<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class ReportSearchRequest extends FormRequest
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
          'year' => 'nullable|numeric|between:2019,2050',
          'month' => 'nullable|numeric|between:1,12',
          'dept' => 'nullable|numeric',
          'user-select' => 'nullable|numeric',
          'approval' => 'nullable|numeric',
          'including_retirees' => 'nullable',
 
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
          'year' => '年',
          'month' => '月',
          'dept' => '部署',
          'user-select' => '社員',
          'approval' => '承認',
          'including_retirees' => '退職者含む',
        ];
    }
}
