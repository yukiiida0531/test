<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class LeaveStoreRequest extends FormRequest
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
          'user_id' => 'required|numeric',
          'leave_type' => 'required|numeric',
          'start_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'end_date' => 'required|date|after_or_equal:start_date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'note' => 'required',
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
          'user_id' => '社員',
          'leave_type' => '区分',
          'start_date' => '取得日（自）',
          'end_date' => '取得日（至）',
          'note' => '事由',
        ];
    }
}
