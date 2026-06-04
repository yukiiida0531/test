<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectBillShippingStoreRequest extends FormRequest
{
  /**
   * Get the validation rules that apply to the request.
   *
   * @return array
   */
  public function rules()
  {
      return [
        'row_check.*' => 'nullable',
        'id.*' => 'nullable|numeric',
        'bill_sent_date.*' => 'nullable|date',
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
        'row_check.*' => '行選択',
        'id.*' => 'ID',
        'bill_sent_date.*' => '請求書発送日',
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
