<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class RemoteWebreqSearchRequest extends FormRequest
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
          'dept' => 'nullable|numeric',
          'employee' => 'nullable|numeric',
          'date1' => 'nullable|date',
          'date2' => 'nullable|date|after_or_equal:date1',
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
          'dept' => '部署',
          'employee' => '社員',
          'date1' => '勤務日（開始）',
          'date2' => '勤務日（終了）',
        ];
    }
}
