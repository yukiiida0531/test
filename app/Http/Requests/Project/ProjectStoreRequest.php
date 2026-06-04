<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectStoreRequest extends FormRequest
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
          'group_company' => 'required|size:1',
          'segment' => 'required_if:mode,1|nullable',
          'sales_domain' => 'required|numeric',
          'sales_division' => 'required|numeric',
          'contract_type' => 'nullable|numeric',
          'started_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'note' => 'nullable',
          'company_id' => 'required|numeric',
          'client_pic' => 'nullable',
          'subject' => 'required',
          'work_description' => 'nullable',
          'pic' => 'nullable',
          'representative_id' => 'required',
          'dept_id' => 'required',
          'billing_pic' => 'required',
          'transfer_to' => 'required',
          'transfer_to.*' => 'required|numeric',
          'delivery_method' => 'nullable',
          'delivery_method.*' => 'nullable',
          'progress' => 'required|numeric',
          'order_date' => 'nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'acceptance_date' => 'required|date|after_or_equal:started_date|after_or_equal:order_date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'bill_status' => 'nullable|numeric',
          'billing_date' => 'nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'bill_sent_date' => 'nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'planned_deposit_date' => 'nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'deposit_date' => 'nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'deposit_price' => 'nullable|numeric',
          'handling_fee' => 'nullable|numeric',
          'billing_number' => 'nullable',
          'budget' => 'nullable|numeric|max:99999999999',
          'bill_type' => 'required_if:mode,1|nullable',
          'bill_interval' => 'required_if:bill_type,2|numeric',
          'contract_period1' => 'required_if:bill_type,2|nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'contract_period2' => 'required_if:bill_type,2|nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'bill_display_month' => 'required_if:bill_type,2|numeric',
          'c_cut_off_day' => 'required_with:c_payment_term|numeric|max:31',
          'c_payment_term' => 'required_with:c_cut_off_day|numeric|max:12',
          'c_payment_day' => 'required_with:c_cut_off_day|numeric|max:31',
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
          'segment' => 'セグメント',
          'sales_domain' => '売上区分',
          'sales_division' => '売上サブ区分',
          'contract_type' => '請区分',
          'started_date' => '開始日',
          'note' => '備考',
          'company_id' => '受注先',
          'client_pic' => '受注先担当者',
          'subject' => '件名',
          'work_description' => '作業内容',
          'pic' => '受注先担当者',
          'representative_id' => '責任者',
          'dept_id' => '部門',
          'billing_pic' => '請求担当者',
          'transfer_to' => '振込先',
          'transfer_to.*' => '振込先',
          'delivery_method' => '書類授受方法',
          'delivery_method.*' => '書類授受方法',
          'progress' => '進捗',
          'order_date' => '受注確定日',
          'acceptance_date' => '検収予定日',
          'bill_status' => '請求ステータス',
          'billing_date' => '請求日',
          'bill_sent_date' => '請求書発送日',
          'planned_deposit_date' => '入金予定日',
          'deposit_date' => '入金日',
          'deposit_price' => '入金額',
          'handling_fee' => '手数料',
          'billing_number' => '請求項番',
          'budget' => '予算',
          'bill_type' => '請求種別', // TODO: 暫定
          'bill_interval' => '請求間隔',
          'contract_period1' => '契約期間（自）',
          'contract_period2' => '契約期間（至）',
          'bill_display_month' => '請求書詳細に自動表記の年月表記',
          'c_cut_off_day' => '締日',
          'c_payment_term' => '支払サイト',
          'c_payment_day' => '支払日',
        ];
    }

    public function messages() {
      return [
        'segment.required_if' => 'プロジェクト追加時、:attribute は 必須です。',
        'bill_type.required_if' => ':attribute は 必須です。',
        'bill_interval.required_if' => ':attribute は :other が 定期請求 の時、必須です。',
        'contract_period1.required_if' => ':attribute は :other が 定期請求 の時、必須です。',
        'contract_period2.required_if' => ':attribute は :other が 定期請求 の時、必須です。',
        'bill_display_month.required_if' => ':attribute は :other が 定期請求 の時、必須です。',
        'started_date.regex' => ':attribute は有効な日付ではありません。',
        'order_date.regex' => ':attribute は有効な日付ではありません。',
        'acceptance_date.regex' => ':attribute は有効な日付ではありません。',
        'billing_date.regex' => ':attribute は有効な日付ではありません。',
        'bill_sent_date.regex' => ':attribute は有効な日付ではありません。',
        'planned_deposit_date.regex' => ':attribute は有効な日付ではありません。',
        'deposit_date.regex' => ':attribute は有効な日付ではありません。',
    ];
    }
}
