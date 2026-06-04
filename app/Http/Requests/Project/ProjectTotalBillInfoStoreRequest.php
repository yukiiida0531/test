<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectTotalBillInfoStoreRequest extends FormRequest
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
          'bill_status' => 'required|numeric',
          'billing_date' => 'required|date',
          'bill_sent_date' => 'nullable|date',
          'planned_deposit_date' => 'nullable|date',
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
          'bill_status' => '請求ステータス',
          'billing_date' => '請求日',
          'bill_sent_date' => '請求書発送日',
          'planned_deposit_date' => '入金予定日',
        ];
    }
}
