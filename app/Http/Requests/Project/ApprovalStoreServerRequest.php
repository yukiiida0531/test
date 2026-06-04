<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalStoreServerRequest extends FormRequest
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
          'application_class' => 'required|numeric',
          'application_registry' => 'required',
          'modification_date' => 'nullable|required_if:application_registry,2|after_or_equal:drafting_date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'contract_registry' => 'required',
          'project_full_id' => 'required_if:application_class,10',
          'project_id' => 'required_if:application_class,10',
          'project_detail_id' => 'nullable',
          'subject' => 'required|string|max:64',

          'client_registry_type' => 'nullable',
          'client_pic' => 'nullable',
          'customer_name' => 'required_if:application_class,10|max:32',
          'domain' => 'required|max:64',
          'domain_confirmed' => 'required',

          'service_confirmed.*' => 'required',
          'service_class.*' => 'required',
          'service_class_others.*' => 'required_if:service_class.*,9|nullable|max:32',

          'supplier_id.*' => 'required',
          'supplier_name.*' => 'required|max:32',
          'payment_method.*' => 'required',
          'payment_amount.*' => 'required_unless:payment_method.*,90|nullable|numeric',
          'payment_amount_with_tax.*' => 'required_unless:payment_method.*,90|nullable|numeric',
          'tax_rate.*' => 'nullable',
          'tax_type' => 'nullable',
          'tax_type.*' => 'nullable',
          'payment_date.*' => 'required_unless:payment_method.*,90|nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'sales_amount.*' => 'required_if:application_class,10|nullable|numeric',
          'planned_deposit_date.*' => 'required_if:application_class,10|nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'term_start_date.*' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'term_end_date.*' => 'required|date|after_or_equal:term_start_date.*|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',

          'gross_profit' => 'nullable|numeric',
          'gross_profit_margin' => 'nullable|numeric',
          'note' => 'nullable',
          // 'results_forecast' => 'nullable',
          'results_forecast' => [
              function($attribute, $value, $fail) {
                $inputData = $this->all();
                if (!isset($inputData['results_forecast'])&&$inputData['application_class']==10&&$inputData['gross_profit'] < 7500) {
                  $fail('粗利金額が下限利益額を下回るので特記事項に理由を記載してください。');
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
          'application_class' => '申請区分',
          'application_registry' => '稟議区分',
          'modification_date' => '修正日',
          'contract_registry' => '契約区分',
          'project_full_id' => 'プロジェクトコード',
          'project_id' => 'プロジェクトコード',
          'project_detail_id' => 'プロジェクト明細ID',
          'subject' => '件名',

          'client_registry_type' => '受注先登録区分',
          'client_pic' => '受注先担当者',
          'customer_name' => 'エンドユーザー名',
          'domain' => 'ドメイン',
          'domain_confirmed' => 'ドメイン確定区分',

          'service_confirmed.*' => '確定区分',
          'service_class.*' => 'サービス種類',
          'service_class_others.*' => 'その他',

          'supplier_id.*' => '管理会社',
          'supplier_name.*' => '管理会社名',
          'payment_method.*' => '支払方法',
          'payment_amount.*' => '支払金額（税別）',
          'payment_amount_with_tax.*' => '支払金額（税込）',
          'payment_date.*' => '支払予定日',
          'sales_amount.*' => '売上金額',
          'planned_deposit_date.*' => '入金予定日',
          'term_start_date.*' => '契約開始日',
          'term_end_date.*' => '契約終了日',

          'purchases_price' => '支払金額',
          'sales_price' => '売上金額',
          'gross_profit' => '粗利金額',
          'gross_profit_margin' => '粗利率',
          'note' => '備考',
          'results_forecast' => '特記事項',
          'attachment' => '添付資料',
          'files.*' => 'アップロードファイル',
        ];
    }
    public function messages() {
      return [
        'project_full_id.required_if' => 'プロジェクトコード は必須です。',
        'project_id.required_if' => 'プロジェクトコード は必須です。',
        'customer_name.required_if' => 'エンドユーザ名 は必須です。',
        'modification_date.required_if' => '修正稟議の場合、:attribute は必須です。',
        'service_class_others.*.required_if' => 'サービス種類がその他の時、必須です。',
        'payment_amount.*.required_unless' => '支払金額（税別） は必須です。',
        'payment_amount_with_tax.*.required_unless' => '支払金額（税込） は必須です。',
        'payment_date.*.required_unless' => '支払予定日 は必須です。',
        'sales_amount.*.required_if' => '売上金額 は必須です。',
        'planned_deposit_date.*.required_if' => '入金予定日 は必須です。',
        'files.*.max' => '添付ファイルは 1ファイル 10MB 以内で登録してください。',
        'drafting_date.regex' => ':attribute は有効な日付ではありません。',
        'modification_date.regex' => ':attribute は有効な日付ではありません。',
        'payment_date.*.regex' => ':attribute は有効な日付ではありません。',
        'planned_deposit_date.*.regex' => ':attribute は有効な日付ではありません。',
        'term_start_date.*.regex' => ':attribute は有効な日付ではありません。',
        'term_end_date.*.regex' => ':attribute は有効な日付ではありません。',
      ];
    }
  }