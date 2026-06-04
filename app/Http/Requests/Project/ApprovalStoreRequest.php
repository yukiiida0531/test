<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalStoreRequest extends FormRequest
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
          'application_class' => 'required',
          'modification_date' => 'nullable|required_if:application_registry,2|after_or_equal:drafting_date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'project_id' => 'required_if:application_class,10|required_if:application_class,11|required_if:application_class,12|nullable',
          'project_detail_id' => 'nullable',
          'subject' => 'required|string|max:64',
          'draft_reason' => 'required',
          'item_name.*' => 'required|string|max:32',
          'supplier_id.*' => 'nullable|numeric',
          'supplier_name.*' => 'required|string|max:32',
          'price.*' => 'required|numeric',
          'tax_class.*' => 'required',
          'tax.*' => 'required|numeric',
          'payment_method.*' => 'required',
          'payment_date.*' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'purchases_price' => 'numeric|required_if:application_class,10|required_if:application_class,11|required_if:application_class,12|nullable',
          'sales_price' => 'numeric|max:999999999|required_if:application_class,10|required_if:application_class,11|required_if:application_class,12|nullable',
          'gross_profit' => 'nullable|numeric',
          'gross_profit_margin' => 'nullable|numeric',
          'note' => 'nullable|max:64',
          'results_forecast' => 'nullable',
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
          'modification_date' => '修正日',
          'project_id' => 'プロジェクトコード',
          'project_detail_id' => 'プロジェクト明細ID',
          'subject' => '件名',
          'draft_reason' => '起案理由',
          'item_name.*' => '品目名',
          'supplier_id.*' => '購入先/委託先',
          'supplier_name.*' => '購入先名',
          'price.*' => '金額',
          'tax_class.*' => '税区分',
          'tax.*' => '消費税',
          'payment_method.*' => '支払方法',
          'payment_date.*' => '支払予定日',
          'purchases_price' => '支払金額',
          'sales_price' => '売上金額',
          'gross_profit' => '粗利金額',
          'gross_profit_margin' => '粗利率',
          'note' => '備考',
          'results_forecast' => '成果予測',
          'attachment' => '添付',
          'files.*' => 'アップロードファイル',
        ];
    }
    public function messages() {
      return [
        'modification_date.required_if' => '修正稟議の場合、:attribute は必須です。',
        'project_id.required_if' => ':attribute が必須の申請区分です。',
        'sales_price.required_if' => '売上合計（税別）は必須です。',
        'purchases_price.required_if' => '成果予測が必須の申請区分です。',
        'files.*.max' => '添付ファイルは 1ファイル 10MB 以内で登録してください。',
        'drafting_date.regex' => ':attribute は有効な日付ではありません。',
        'modification_date.regex' => ':attribute は有効な日付ではありません。',
        'payment_date.*.regex' => ':attribute は有効な日付ではありません。',
      ];
    }
}
