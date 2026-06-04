<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class HolidayWebreqSearchRequest extends FormRequest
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
          'type' => '申請',
          'date1' => '取得日',
          'date2' => '取得日',
        ];
    }}
