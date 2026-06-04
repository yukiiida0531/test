<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectTotalBillSearchRequest extends FormRequest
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
        'group_company' => 'nullable|size:1',
        'total_bill_code' => 'nullable|max:8',
        'company_name' => 'nullable',
        'title' => 'nullable',
        'dept_id' => 'nullable',                            // 2021-04 add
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
          'total_bill_code' => '請求コード',
          'company_name' => '取引先名',
          'title' => '件名',
          'dept_id' => '部門',                                // 2021-04 add
          'bill_status.*' => '請求状態',
          'billing_date1' => '請求日',
          'billing_date2' => '請求日',
          'billing_price1' => '請求金額',
          'billing_price2' => '請求金額',
          'note' => '備考',
        ];
    }
}
