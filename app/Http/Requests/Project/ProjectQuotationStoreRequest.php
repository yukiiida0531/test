<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectQuotationStoreRequest extends FormRequest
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
          'confirm' => 'nullable',
          'quoted_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'quoted_limit_date' => 'nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'number.*' => 'required|numeric',
          'name.*' => 'nullable',
          'quantity.*' => 'nullable|numeric',
          'unit.*' => 'nullable',
          'unit_price.*' => 'nullable|numeric',
          'price.*' => 'nullable|numeric',
          'quoted_price' => 'required_with:price|numeric',
          'tax' => 'required_with:price|numeric',
          'total' => 'required_with:price|numeric',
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
          'confirm' => '見積確定',
          'quoted_date' => '見積日',
          'quoted_limit_date' => '見積有効期限',
          'number.*' => '項番',
          'name.*' => '品名',
          'quantity.*' => '数量',
          'unit.*' => '単位',
          'unit_price.*' => '単価',
          'price.*' => '金額',
          'price' => '金額',
          'quoted_price' => '小計',
          'tax' => '消費税',
          'total' => '合計',
          'note' => '備考欄',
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
    public function messages() {
      return [
        'quoted_date.regex' => ':attribute は有効な日付ではありません。',
        'quoted_limit_date.regex' => ':attribute は有効な日付ではありません。',
      ];
    }
}
