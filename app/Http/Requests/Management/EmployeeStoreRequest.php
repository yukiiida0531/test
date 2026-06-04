<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeStoreRequest extends FormRequest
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
          'employee_code' => 'required|numeric|digits:4',
          'last_name' => 'required|max:32',
          'first_name'  => 'required|max:32',
          'nickname'  => 'required|max:32',
          'email' => 'required|email:rfc|max:255|',
          'password' => 'nullable|confirmed',
          'password_confirmation' => 'nullable',
          'group_company_id' => 'required|alpha|size:1',
          'dept_id' => 'required|alpha_num|max:3',
          'cost' => 'required|numeric',
          'target_price' => 'required|numeric',
          'cost_rank' => 'required',
          'work_place' => 'required|numeric',
          'boss_id' => 'nullable|numeric',
          'role' => 'required|numeric',
          'approval_rank' => 'required|numeric',
          'flow_rank' => 'required|numeric',
          'status' => 'required|numeric',
          'hire_date' => 'required',
          'attendance_calculation' => 'required',
          'employment_class' => 'required',
          'working_style' => 'required',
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
          'employee_code' => '社員コード',
          'last_name' => '姓',
          'first_name'  => '名',
          'nickname'  => '愛称',
          'email' => 'メールアドレス',
          'password' => 'パスワード',
          'password_confirmation' => '確認パスワード',
          'group_company_id' => '所属会社',
          'dept_id' => '部署',
          'cost' => '社内単価',
          'target_price' => '目標単価',
          'cost_rank' => '原価ランク',
          'work_place' => '作業場所',
          'boss_id' => '上司',
          'role' => 'ロール',
          'approval_rank' => '承認用役職',
          'flow_rank' => '稟議書承認用役職',
          'status' => '雇用形態',
          'hire_date' => '入社日',
          'attendance_calculation' => '出勤率算定方法',
          'employment_class' => '就業区分',
          'working_style' => '勤務報告書入力単位',
        ];
    }
}
