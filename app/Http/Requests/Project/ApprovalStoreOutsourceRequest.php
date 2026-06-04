<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalStoreOutsourceRequest extends FormRequest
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
          'approval_number' => 'nullable|numeric',
          'drafting_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'voter_id' => 'required|numeric',
          'group_company_id' => 'required',
          'application_type' => 'required|numeric',
          'application_registry' => 'nullable',
          'modification_date' => 'nullable|required_if:application_registry,2|after_or_equal:drafting_date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'project_id' => 'required',
          'project_detail_id' => 'nullable',
          'subject' => 'required|string|max:64',
          'draft_reason' => 'required',
          'supplier_id' => 'required',
          'supplier_name' => 'required|max:32',
          'supplier_registered' => 'nullable',
          'order_amount' => ['required','numeric',
              function($attribute, $value, $fail) {
                $inputData = $this->all();
                $total = 0;
                foreach($inputData['payment_amount'] as $amount) {
                  $total += $amount;
                }
                if ($inputData['order_amount'] != $total) {
                  $fail('発注金額と支払金額の合計が一致しません。');
                }
              }],
          'supplier_start_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'supplier_end_date' => 'required|date|after_or_equal:supplier_start_date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'contract_class' => 'required',
          'payment_date.*' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'payment_amount.*' => 'required|numeric',

          'client_id' => 'required',
          'client_name' => 'required|max:32',
          'client_registered' => 'nullable',
          'relevant_amount' => 'required|numeric',
          'total_amount' => ['required','numeric','gte:relevant_amount',
              function($attribute, $value, $fail) {
                $inputData = $this->all();
                $total = 0;
                foreach($inputData['deposit_amount'] as $amount) {
                  $total += $amount;
                }
                if ($inputData['total_amount'] != $total) {
                  $fail('受注総額と入金金額の合計が一致しません。');
                }
              }],
          'client_start_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'client_end_date' => 'required|date|after_or_equal:client_start_date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'planned_deposit_date.*' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'deposit_amount.*' => 'required|numeric',

          'gross_profit' => 'nullable|numeric',
          'gross_profit_margin' => 'nullable|numeric',
          'note' => 'nullable',
          // 'results_forecast' => 'nullable',
          'results_forecast' => [
              function($attribute, $value, $fail) {
                $inputData = $this->all();
                if (!isset($inputData['results_forecast'])&&$inputData['gross_profit_margin']<20) {
                  $fail('粗利率が下限利益率を下回るので補足説明に理由を記載してください。');
                }
           }],
          'attachment' => 'nullable',
          'files.*' => '',
          'files' => [
              function($attribute, $value, $fail) {
                $inputData = $this->all();
                $total = 0;
                foreach($inputData['files'] as $file) {
                  $total += $file->getClientSize();
                }
                if ($total/1024/1024 > 10) {
                  $fail('添付ファイルは 合計10MB以内で登録してください。');
                }
          }],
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
          'approval_number' => '稟議No',
          'drafting_date' => '起案日',
          'voter_id' => '起案者',
          'group_company_id' => '会社',
          'application_type' => '申請種類',
          'application_registry' => '稟議区分',
          'modification_date' => '修正日',
          'project_id' => 'プロジェクトコード',
          'project_detail_id' => 'プロジェクト明細ID',
          'subject' => '件名',
          'draft_reason' => '起案理由',

          'supplier_id' => '発注先',
          'supplier_name' => '発注先名',
          'supplier_pic' => '発注先担当者',
          'supplier_registered' => '新規',
          'order_amount' => '発注金額',
          'supplier_start_date' => '作業期間（開始）',
          'supplier_end_date' => '作業期間（終了）',
          'contract_class' => '契約区分',
          'payment_date.*' => '支払予定日',
          'payment_amount.*' => '支払金額',

          'client_id' => '受注先コード',
          'client_name.*' => '受注先名',
          'client_pic' => '受注先担当者',
          'client_registered' => '新規',
          'relevant_amount' => '外注依頼箇所の受注金額',
          'total_amount' => '受注総額',
          'client_start_date' => '作業期間（開始）',
          'client_end_date' => '作業期間（終了）',
          'planned_deposit_date.*' => '入金予定日',
          'deposit_amount.*' => '入金金額',

          'purchases_price' => '支払金額',
          'sales_price' => '売上金額',
          'gross_profit' => '粗利金額',
          'gross_profit_margin' => '粗利率',
          'note' => '備考',
          'results_forecast' => '補足説明',
          'attachment' => '添付資料',
          'files.*' => 'アップロードファイル',
        ];
    }
    public function messages() {
      return [
        'files.*.max' => '添付ファイルは 1ファイル 10MB 以内で登録してください。',
        'modification_date.required_if' => '修正稟議の場合、:attribute は必須です。',
        'drafting_date.regex' => ':attribute は有効な日付ではありません。',
        'modification_date.regex' => ':attribute は有効な日付ではありません。',
        'supplier_start_date.regex' => ':attribute は有効な日付ではありません。',
        'supplier_end_date.regex' => ':attribute は有効な日付ではありません。',
        'payment_date.*.regex' => ':attribute は有効な日付ではありません。',
        'client_start_date.regex' => ':attribute は有効な日付ではありません。',
        'client_end_date.regex' => ':attribute は有効な日付ではありません。',
        'planned_deposit_date.*.regex' => ':attribute は有効な日付ではありません。',
      ];
    }
}
