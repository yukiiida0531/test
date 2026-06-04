<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectQuotationSearchRequest extends FormRequest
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
          'project_id' => 'nullable|max:10',
          'full_quotation_number' => 'nullable|max:13',
          'company_name' => 'nullable',
          'subject' => 'nullable',
          'dept_id' => 'nullable',
          'representative_id' => 'nullable',
          'pic' => 'nullable',
          'quoted_date1' => 'nullable|date',
          'quoted_date2' => 'nullable|date|after_or_equal:quoted_date1',
          'quoted_price1' => 'nullable|numeric',
          'quoted_price2' => 'nullable|numeric',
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
          'full_quotation_number' => '見積コード',
          'company_name' => '取引先名',
          'subject' => '件名',
          'dept_id' => '部門',
          'representative_id' => '責任者',
          'pic' => '担当者',
          'quoted_date1' => '見積日',
          'quoted_date2' => '見積日',
          'quoted_price1' => '見積金額',
          'quoted_price2' => '見積金額',
          'note' => '備考',
        ];
    }
}
