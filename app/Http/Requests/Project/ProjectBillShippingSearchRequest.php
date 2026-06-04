<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectBillShippingSearchRequest extends FormRequest
{
  /**
   * Get the validation rules that apply to the request.
   *
   * @return array
   */
  public function rules()
  {
      return [
        'billing_date1' => 'nullable|date',
        'billing_date2' => 'nullable|date',
        'group_company' => 'nullable|size:1',
        'segment' => 'nullable',
        'dept_id' => 'nullable',                            // 2021-04 add
        'project_id' => 'nullable|max:10',
        'billing_number' => 'nullable|max:13',
        'company_name' => 'nullable',
        'subject' => 'nullable',
        'progress' => 'nullable',
        'bill_status' => 'nullable',
        'bill_status.*' => 'nullable|numeric',
        'not_entered' => 'nullable',
        'result_order' => 'nullable',
        'representative_id' => 'nullable',
        'pic' => 'nullable',
        'me' => 'nullable',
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
        'billing_date1' => '請求日',
        'billing_date2' => '請求日',
        'group_company' => '売上会社',
        'segment' => 'セグメント',
        'dept_id' => '部門',
        'project_id' => 'コード',
        'billing_number' => '請求コード',
        'company_name' => '取引先名',
        'subject' => '件名',
        'dept_id' => '部門',
        'progress' => '進捗',
        'bill_status.*' => '請求状態',
        'not_enterd' => '未入力',
        'result_order' => '表示順',
        'representative_id' => '責任者',
        'pic' => '担当者',
        'me' => '自分',
      ];
  }

  public function getValidatorInstance()
  {
    $data = $this->all();

    if (isset($data['bill_status']) && !isset($data['bill_status'][0])) {
      $data['bill_status'] = null;
    }

    $this->getInputSource()->replace($data);

    return parent::getValidatorInstance();
  }
}
