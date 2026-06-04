<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectTotalBillCreateRequest extends FormRequest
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
          'merge_type' => 'required|numeric',
          'project_bill_id.*' => 'required|numeric',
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
          'merge_type' => '明細種別',
          'project_bill_id.*' => '請求書ID',
        ];
    }

    public function getValidatorInstance()
    {
      if ($this->input('project_bill_id')) {
        $projectBillIdList = explode(',', $this->input('project_bill_id'));
        $this->merge([
          'project_bill_id' => $projectBillIdList,
        ]);
      }

      return parent::getValidatorInstance();
    }
}
