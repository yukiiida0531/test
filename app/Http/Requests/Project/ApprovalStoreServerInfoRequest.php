<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalStoreServerInfoRequest extends FormRequest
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
          'next_representative_id' => 'required|numeric',
          'next_dept_id' => 'required|numeric',
          'next_voter_id' => 'required|numeric',
          'next_approval_id' => 'nullable',
          'prev_2M' => 'nullable',
          'prev_1M' => 'nullable',
          'prev_2W' => 'nullable',
          'stop_update' => 'nullable',
          'special_note' => 'nullable',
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
          'next_representative_id' => '責任者（送信先）',
          'next_dept_id' => '責任者部門（送信先）',
          'next_voter_id' => '起案者（送信先）',
          'prev_2M' => '更新60日前',
          'prev_1M' => '更新30日前',
          'prev_2W' => '更新14日前',
          'next_approval_id' => '稟議NO',
          'stop_update' => '更新停止',
          'special_note' => '備考',
        ];
    }
  }