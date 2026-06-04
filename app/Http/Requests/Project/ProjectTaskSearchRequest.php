<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectTaskSearchRequest extends FormRequest
{
  /**
   * Get the validation rules that apply to the request.
   *
   * @return array
   */
  public function rules()
  {
      return [
        'project_id' => 'nullable|max:7',
        'company_name' => 'nullable',
        'subject' => 'nullable',
        'pic' => 'nullable',
        'date1' => 'nullable|date',
        'date2' => 'nullable|date',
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
        'project_id' => 'コード',
        'company_name' => '取引先名',
        'subject' => '件名',
        'pic' => '担当者',
      ];
  }

  public function getValidatorInstance()
  {
    if ($this->input('bill_status')) {
      $billStatusList = explode(',', $this->input('bill_status'));
      $this->merge([
        'bill_status' => $billStatusList,
      ]);
    }

    return parent::getValidatorInstance();
  }
}
