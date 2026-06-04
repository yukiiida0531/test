<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectDepositListSearchRequest extends FormRequest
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
          'representative_id' => 'nullable',
          'dept_id' => 'nullable',
          'pic' => 'nullable',
          'me' => 'nullable',
          'started_date1' => 'nullable|date',
          'started_date2' => 'nullable|date|after_or_equal:started_date1',
          'acceptance_date1' => 'nullable|date',
          'acceptance_date2' => 'nullable|date|after_or_equal:acceptance_date1',
          'order_number' => 'nullable',
          'supplier_name' => 'nullable',
          'billing_date1' => 'nullable|date',
          'billing_date2' => 'nullable|date|after_or_equal:billing_date1',
          'planned_deposit_date1' => 'nullable|date',
          'planned_deposit_date2' => 'nullable|date|after_or_equal:planned_deposit_date1',
          'billing_number' => 'nullable',
          'progress.*' => 'nullable|numeric',
          'bill_status.*' => 'nullable|numeric',
          'accounted_status' => 'nullable|numeric',                           //2021-04 add
          'deposit_date1' => 'nullable|date',                                 // 2021-04 add
          'deposit_date2' => 'nullable|date|after_or_equal:deposit_date1',    // 2021-04 add
          'transfer_to' => 'nullable',                                        // 2021-04 add
          'actual_transfer_to' => 'nullable',                                 // 2021-04 add
          'extra_search' => 'nullable',
          'id.*' => 'required',
          'condition_check.*' => 'required|date',
          'deposit_date.*' => 'required|date',
          'deposit_price.*' => 'nullable|numeric',
          'handling_fee.*' => 'nullable|numeric',
          'actual_transfer_to.*' => 'nullable|numeric',
          'deposit_note.*' => 'nullable',
        ];
    }

    // TODO: progress[],bill_status[]がnullの場合にパラメータから削除する処理追加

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
          'dept_id' => '部門',
          'representative_id' => '責任者',
          'pic' => '担当者名',
          'me' => '自分',
          'started_date1' => '開始日',
          'started_date2' => '開始日',
          'acceptance_date1' => '検収予定日',
          'acceptance_date2' => '検収予定日',
          'order_number' => '注文書番号',
          'supplier_name' => '発注先名',
          'billing_date1' => '請求日',
          'billing_date2' => '請求日',
          'planned_deposit_date1' => '入金予定日',
          'planned_deposit_date2' => '入金予定日',
          'billing_number' => '請求項番',
          'progress.*' => '進捗',
          'bill_status.*' => '請求状態',
          'accounted_status' => '計上済状態',
          'deposit_date1' => '入金日',
          'deposit_date2' => '入金日',
          'transfer_to' => '振込先（予定）',
          'actual_transfer_to' => '振込先（実績）',
          'id' => 'プロジェクトコード',
          'condition_check.*' => '状態選択',
          'deposit_date.*' => '入金日',
          'deposit_price.*' => '入金額',
          'handling_fee.*' => '手数料',
          'actual_transfer_to.*' => '振込先（実績）',
          'deposit_note.*' => '入金備考',
        ];
    }

    public function getValidatorInstance()
    {
      $data = $this->all();

      if (isset($data['progress']) && !isset($data['progress'][0])) {
        $data['progress'] = null;
      }

      // if (isset($data['bill_status']) && !isset($data['bill_status'][0])) {
      //   $data['bill_status'] = null;
      // }

      $this->getInputSource()->replace($data);

      return parent::getValidatorInstance();
    }
}
