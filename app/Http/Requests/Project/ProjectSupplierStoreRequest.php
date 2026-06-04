<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectSupplierStoreRequest extends FormRequest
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
          'supplier_company_id.*' => 'nullable|numeric',
          'supplier_order_price.*' => 'required_with:supplier_company_id|numeric',
          'supplier_payment_date.*' => 'required_with:supplier_company_id|date',
          'supplier_is_paid.*' => 'nullable',
          'supplier_note.*' => 'nullable',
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
          'supplier_company_id.*' => '発注先：取引先コード',
          'supplier_order_price.*' => '発注先：発注先予算',
          'supplier_payment_date.*' => '発注先：支払予定日',
          'supplier_is_paid.*' => '発注先：支払済み',
          'supplier_note.*' => '発注先：備考',
        ];
    }
}
