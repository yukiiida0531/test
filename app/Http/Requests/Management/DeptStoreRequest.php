<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class DeptStoreRequest extends FormRequest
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
          'dept_id' => 'required|alpha_num|size:3',
          'dept_name' => 'required',
          'color' => 'required',
          'dept_level' => 'required|numeric',
          'start_number' => 'required|alpha_num|size:4',
          'sort_number' => 'required|numeric',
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
            'dept_id' => '部署コード',
            'dept_name' => '部署名',
            'color' => 'カラー',
            'dept_level' => '部署レベル',
            'start_number' => '経費Pコード開始',
            'sort_number' => 'リスト表示順',
          ];
    }
}
