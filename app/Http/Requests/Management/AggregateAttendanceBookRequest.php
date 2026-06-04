<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class AggregateAttendanceBookRequest extends FormRequest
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
          'book_year' => 'required|numeric|between:2019,2050',
          'book_group_company' => 'nullable',
          'book_dept' => 'nullable',
          'book_pic' => 'nullable',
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
          'book_year' => '年',
          'book_group_company' => '所属会社',
          'book_dept' => '所属部署',
          'book_pic' => '社員',
        ];
    }
}
