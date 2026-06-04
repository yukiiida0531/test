<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class TravelWebreqSearchRequest extends FormRequest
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
          'type' => 'nullable|numeric',
          'start_date1' => 'nullable|date',
          'start_date2' => 'nullable|date|after_or_equal:start_date1',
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
          'type' => '申請内容',
          'start_date1' => '出張開始日',
          'start_date2' => '出張開始日',
        ];
    }
}
