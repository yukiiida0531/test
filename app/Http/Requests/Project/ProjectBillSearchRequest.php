<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectBillSearchRequest extends FormRequest
{
  /**
   * Get the validation rules that apply to the request.
   *
   * @return array
   */
  public function rules()
  {
      return [
        'group_company' => 'nullable|size:1',
        'project_id' => 'nullable|max:10',
        'billing_number' => 'nullable|max:13',
        'company_name' => 'nullable',
        'subject' => 'nullable',
        'dept_id' => 'nullable',                            // 2021-04 add
        'representative_id' => 'nullable',
        'pic' => 'nullable',
        'me' => 'nullable',
        'bill_status.*' => 'nullable|numeric',
        'billing_date1' => 'nullable|date',
        'billing_date2' => 'nullable|date|after_or_equal:billing_date1',
        'billing_price1' => 'nullable|numeric',
        'billing_price2' => 'nullable|numeric',
        'note' => 'nullable',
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
        'group_company' => '売上会社',
        'project_id' => 'コード',
        'billing_number' => '請求コード',
        'company_name' => '取引先名',
        'subject' => '件名',
        'dept_id' => '部門',                                // 2021-04 add
        'representative_id' => '責任者',
        'pic' => '担当者',
        'me' => '自分',
        'bill_status.*' => '請求状態',
        'billing_date1' => '請求日',
        'billing_date2' => '請求日',
        'billing_price1' => '請求金額',
        'billing_price2' => '請求金額',
        'note' => '備考',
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
