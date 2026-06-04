<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectSupplierSearchRequest extends FormRequest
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
          'company_name' => 'nullable',
          'subject' => 'nullable',
          'user_id' => 'nullable|numeric',
          'order_id' => 'nullable|numeric',
          'renewal_date1' => 'nullable|date',
          'renewal_date2' => 'nullable|date|after_or_equal:renewal_date1',
          'payment_date1' => 'nullable|date',
          'payment_date2' => 'nullable|date|after_or_equal:payment_date1',
          'order_price1' => 'nullable|numeric',
          'order_price2' => 'nullable|numeric',
          'approval_number' => 'nullable',
          'payment_status' => 'nullable|numeric',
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
          'company_name' => '取引先名',
          'subject' => '件名',
          'user_id' => '担当者',
          'order_id' => '担当者',
          'renewal_date1' => '契約更新日',
          'renewal_date2' => '契約更新日',
          'payment_date1' => '支払予定日',
          'payment_date2' => '支払予定日',
          'order_price1' => '発注予算',
          'order_price2' => '発注予算',
          'approval_number' => '稟議書番号',
          'payment_status' => '支払種別',
          'note' => '備考',
        ];
    }
}
