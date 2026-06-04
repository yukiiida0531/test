<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectTotalBillStoreRequest extends FormRequest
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
          'billing_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'title' => 'required',
          'number.*' => 'required|numeric',
          'name.*' => 'nullable',
          'quantity.*' => 'nullable|numeric',
          'unit.*' => 'nullable',
          'unit_price.*' => 'nullable|numeric',
          'price.*' => 'nullable|numeric',
          'billing_price' => 'required|numeric',
          'tax' => 'required_with:price|numeric',
          'total' => 'required_with:price|numeric',
          'order_number' => 'nullable',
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
          'billing_date' => '請求日',
          'title' => '件名',
          'number.*' => '項番',
          'name.*' => '品名',
          'quantity.*' => '数量',
          'unit.*' => '単位',
          'unit_price.*' => '単価',
          'price' => '金額',
          'price.*' => '金額',
          'billing_price' => '小計',
          'tax' => '消費税',
          'total' => '合計',
          'order_number' => '注文書番号',
          'note' => '備考欄',
        ];
    }
    public function messages() {
      return [
        'billing_date.regex' => ':attribute は有効な日付ではありません。',
      ];
    }
}
