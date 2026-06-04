<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalStoreCompanyRequest extends FormRequest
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

          'client_flag' => 'nullable',
          'supplier_flag' => 'nullable',

          'company_name' => 'required|max:64',
          'company_kana' => 'required|max:128',
          'company_abbreviation' => 'required|max:64',
          'solo_proprietorship' => 'nullable',
          'qualified_invoice' => 'nullable',
          'corporate_number' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if (isset($inputData['corporate_number'])) {
                if(!preg_match('/^[0-9]+$/',$inputData['corporate_number'])) {
                  $fail('法人番号 は数字である必要があります。');
                } else if (strlen($inputData['corporate_number'])!=13) {
                  $fail('法人番号 は13桁である必要があります。');
                }
              } else if (!isset($inputData['corporate_number'])&&isset($inputData['qualified_invoice'])&&$inputData['qualified_invoice'] == '1'&&$inputData['solo_proprietorship'] == '0') {
                $fail('法人の適格請求書発行事業者の場合、法人番号 は必須です。');
              }
            }],

          'registration_number' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if (isset($inputData['registration_number'])) {
                if(!preg_match('/^[0-9]+$/',$inputData['registration_number'])) {
                  $fail('登録番号 は数字である必要があります。');
                } else if (strlen($inputData['registration_number'])!=13) {
                  $fail('登録番号 は13桁である必要があります。');
                }
              } else if (!isset($inputData['registration_number'])&&isset($inputData['qualified_invoice'])&&$inputData['qualified_invoice'] == '1'&&$inputData['solo_proprietorship'] == '1') {
                $fail('個人事業主の適格請求書発行事業者の場合、登録番号 は必須です。');
              }
            }],

          'trading_office_zip_code' => 'required|digits:7',
          'trading_office_prefecture' => 'required',
          'trading_office_city' => 'required|max:32',
          'trading_office_address' => 'required|max:128',
          'trading_office_tel' => 'required|max:13',
          'trading_office_fax' => 'nullable|max:13',

          'head_office_zip_code' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if (!$inputData['same_as']==1) {
                if (!isset($inputData['head_office_zip_code'])) {
                  $fail('本社郵便番号 は必須です。');
                } else if (strlen($inputData['head_office_zip_code'])!=7) {
                  $fail('本社郵便番号 は7桁である必要があります。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['head_office_zip_code'])) {
                  $fail('本社郵便番号 は数字である必要があります。');
                }
              }
            }],
          'head_office_prefecture' => 'nullable|required_if:same_as,0',
          'head_office_city' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if (!$inputData['same_as']==1) {
                if (!isset($inputData['head_office_city'])) {
                  $fail('本社所在地市区町村 は必須です。');
                } else if (mb_strlen($inputData['head_office_city'])>32) {
                  $fail('本社所在地市区町村 は32文字以下にする必要があります。');
                }
              }
            }],
          'head_office_address' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if (!$inputData['same_as']==1) {
                if (!isset($inputData['head_office_address'])) {
                  $fail('本社所在地番地・ビル等 は必須です。');
                } else if (mb_strlen($inputData['head_office_address'])>128) {
                  $fail('本社所在地市区町村 は128文字以下にする必要があります。');
                }
              }
            }],
          'head_office_tel' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if (!$inputData['same_as']==1) {
                if (!isset($inputData['head_office_tel'])) {
                  $fail('本社所在地電話番号 は必須です。');
                } else if (mb_strlen($inputData['head_office_tel'])>13) {
                  $fail('本社所在地電話番号 は13文字以下にする必要があります。');
                }
              }
            }],
          'head_office_fax' => 'nullable|max:13',
          'company_url' => 'nullable|max:256',

          'representative_position' => 'nullable|max:32',
          'representative_name' => 'nullable|max:32',
          'representative_email' => 'nullable|max:256',

          'sales_dept' => 'nullable|max:32',
          'sales_position' => 'nullable|max:32',
          'sales_pic' => 'nullable|max:32',
          'sales_email' => 'nullable|max:256',

          'est_year' => 'nullable|numeric|digits:4|required_with:est_month,est_day',
          'est_month' => 'nullable|numeric|between:1,12|required_with:est_day',
          'est_day' => 'nullable|numeric|between:1,31',
          'capital' => 'nullable|numeric|between:0,999999999999999',
          'industry' => 'nullable|max:64',
          'number_of_employees' => 'nullable|numeric|between:0,999999',
          'closing_month' => 'nullable|numeric|between:1,12',
          'business_item1' => 'nullable|max:64',
          'business_item2' => 'nullable|max:64',
          'business_item3' => 'nullable|max:64',
          'business_item4' => 'nullable|max:64',
          'business_item5' => 'nullable|max:64',

          'client_dept' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client_flag']==1) {
                if (isset($inputData['client_dept'])&&mb_strlen($inputData['client_dept'])>32) {
                  $fail('受注担当者部署 は32文字以下にする必要があります。');
                }
              }
            }],
            
          'client_position' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client_flag']==1) {
                if (isset($inputData['client_position'])&&mb_strlen($inputData['client_position'])>32) {
                  $fail('受注担当者役職 は32文字以下にする必要があります。');
                }
              }
            }],

          'client_pic' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client_flag']==1) {
                if (isset($inputData['client_pic'])&&mb_strlen($inputData['client_pic'])>32) {
                  $fail('受注担当者氏名 は32文字以下にする必要があります。');
                }
              }
            }],
    
          'client_email' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client_flag']==1) {
                if (isset($inputData['client_email'])&&mb_strlen($inputData['client_email'])>256) {
                  $fail('受注担当者連絡先 は256文字以下にする必要があります。');
                }
              }
            }],

          'transfer_to' => 'nullable|required_if:client_flag,1',
          'client_cut_off_day' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client_flag']==1) {
                if (!isset($inputData['client_cut_off_day'])) {
                  $fail('受注先の場合、締日 は必須です。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['client_cut_off_day'])) {
                  $fail('締日 は数字である必要があります。');
                } else if ($inputData['client_cut_off_day']>31) {
                  $fail('締日 は31日以下にする必要があります。');
                }
              }
            }],

          'client_payment_term' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client_flag']==1) {
                if (!isset($inputData['client_payment_term'])) {
                  $fail('受注先の場合、サイト は必須です。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['client_payment_term'])) {
                  $fail('サイト は数字である必要があります。');
                } else if ($inputData['client_payment_term']>12) {
                  $fail('サイト は12以下にする必要があります。');
                }
              }
            }],

          'client_payment_day' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client_flag']==1) {
                if (!isset($inputData['client_payment_day'])) {
                  $fail('受注先の場合、支払日 は必須です。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['client_payment_day'])) {
                  $fail('支払日 は数字である必要があります。');
                } else if ($inputData['client_payment_day']>31) {
                  $fail('支払日 は31日以下にする必要があります。');
                }
              }
            }],
          'client_payment_type' => 'nullable|required_if:client_flag,1',
          'client_delivery_method' => 'nullable',
          'client_delivery_method.*' => 'nullable',

          'supplier_dept' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier_flag']==1) {
                if (isset($inputData['supplier_dept'])&&mb_strlen($inputData['supplier_dept'])>32) {
                  $fail('発注担当者部署 は32文字以下にする必要があります。');
                }
              }
            }],
            
          'supplier_position' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier_flag']==1) {
                if (isset($inputData['supplier_position'])&&mb_strlen($inputData['supplier_position'])>32) {
                  $fail('発注担当者役職 は32文字以下にする必要があります。');
                }
              }
            }],

          'supplier_pic' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier_flag']==1) {
                if (isset($inputData['supplier_pic'])&&mb_strlen($inputData['supplier_pic'])>32) {
                  $fail('発注担当者氏名 は32文字以下にする必要があります。');
                }
              }
            }],
    
          'supplier_email' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier_flag']==1) {
                if (isset($inputData['supplier_email'])&&mb_strlen($inputData['supplier_email'])>256) {
                  $fail('発注担当者連絡先 は256文字以下にする必要があります。');
                }
              }
            }],

          'bank' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier_flag']==1) {
                if (!isset($inputData['bank'])) {
                  $fail('発注先の場合、銀行名 は必須です。');
                } else if (mb_strlen($inputData['bank'])>32) {
                  $fail('銀行名 は32文字以下にする必要があります。');
                }
              }
            }],

          'branch' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier_flag']==1) {
                if (!isset($inputData['branch'])) {
                  $fail('発注先の場合、支店名 は必須です。');
                } else if (mb_strlen($inputData['branch'])>32) {
                  $fail('支店名 は32文字以下にする必要があります。');
                }
              }
            }],
          'account_type' => 'nullable|required_if:supplier_flag,1',
          'account_number' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier_flag']==1) {
                if (!isset($inputData['account_number'])) {
                  $fail('発注先の場合、口座番号 は必須です。');
                } else if (mb_strlen($inputData['account_number'])>7) {
                  $fail('口座番号 は7文字以下にする必要があります。');
                }
              }
          }],
          'account_holder' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier_flag']==1) {
                if (!isset($inputData['account_holder'])) {
                  $fail('発注先の場合、口座名義 は必須です。');
                } else if (mb_strlen($inputData['account_holder'])>32) {
                  $fail('口座名義 は32文字以下にする必要があります。');
                }
              }
            }],

          'supplier_cut_off_day' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier_flag']==1) {
                if (!isset($inputData['supplier_cut_off_day'])) {
                  $fail('発注先の場合、締日 は必須です。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['supplier_cut_off_day'])) {
                  $fail('締日 は数字である必要があります。');
                } else if ($inputData['supplier_cut_off_day']>31) {
                  $fail('締日 は31日以下にする必要があります。');
                }
              }
            }],

          'supplier_payment_term' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier_flag']==1) {
                if (!isset($inputData['supplier_payment_term'])) {
                  $fail('発注先の場合、サイト は必須です。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['supplier_payment_term'])) {
                  $fail('サイト は数字である必要があります。');
                } else if ($inputData['supplier_payment_term']>12) {
                  $fail('サイト は12以下にする必要があります。');
                }
              }
            }],

          'supplier_payment_day' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier_flag']==1) {
                if (!isset($inputData['supplier_payment_day'])) {
                  $fail('発注先の場合、支払日 は必須です。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['supplier_payment_day'])) {
                  $fail('支払日 は数字である必要があります。');
                } else if ($inputData['supplier_payment_day']>31) {
                  $fail('支払日 は31日以下にする必要があります。');
                }
              }
            }],

          'supplier_delivery_method' => 'nullable',
          'supplier_delivery_method.*' => 'nullable',
          'my_number_received' => 'nullable',
          'purpose' => 'required',
          'expected_first_order' => 'nullable',
          'note' => 'nullable',
          'credit_rank' => 'nullable|required_if:flow_status,18',
          'credit_sign' => 'nullable',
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
          'contract_registry' => '契約区分',
          'client_flag' => '受注先フラグ',
          'supplier_flag' => '発注先フラグ',
          'company_name' => '会社名',
          'company_kana' => '会社名フリガナ',
          'company_abbreviation' => '略称',
          'corporate_number' => '法人番号',
          'solo_proprietorship' => '個人事業主',
          'qualified_invoice' => '適格請求書発行事業者',
          'registration_number' => '登録番号',
          'head_office_zip_code' => '本社所在地郵便番号',
          'head_office_prefecture' => '本社所在地都道府県',
          'head_office_city' => '本社所在地市区町村',
          'head_office_address' => '本社所在地番地・ビル等',
          'head_office_tel' => '本社所在地電話番号',
          'head_office_fax' => '本社所在地FAX番号',
          'company_url' => 'URL',
          'trading_office_zip_code' => '取引事業所郵便番号',
          'trading_office_prefecture' => '取引事業所都道府県名',
          'trading_office_city' => '取引事業所市区町村名',
          'trading_office_address' => '取引事業所番地・ビル等',
          'trading_office_tel' => '取引事業所電話番号',
          'trading_office_fax' => '取引事業所FAX番号',
          'representative_position' => '代表者役職',
          'representative_name' => '代表者氏名',
          'representative_email' => '代表者連絡先',
          'sales_position' => '営業担当者役職',
          'sales_pic' => '営業担当者氏名',
          'sales_email' => '営業担当者連絡先',
          'est_year' => '設立年',
          'est_month' => '設立月',
          'est_day' => '設立日',
          'capital' => '資本金',
          'industry' => '業種',
          'number_of_employees' => '社員数',
          'closing_month' => '決算月',
          'business_item1' => '営業品目１',
          'business_item2' => '営業品目２',
          'business_item3' => '営業品目３',
          'business_item4' => '営業品目４',
          'business_item5' => '営業品目５',
          'client_dept' => '受注担当者部署',
          'client_position' => '受注担当者役職',
          'client_pic' => '受注担当者氏名',
          'client_email' => '受注担当者連絡先',
          'transfer_to' => '振込先',
          'client_cut_off_day' => '締日',
          'client_payment_term' => 'サイト',
          'client_payment_day' => '支払日',
          'client_payment_type' => '支払種別',
          'client_delivery_method' => '受注先書類授受方法',
          'client_delivery_method.*' => '受注先書類授受方法',

          'supplier_dept' => '発注担当者部署',
          'supplier_position' => '発注担当者役職',
          'supplier_pic' => '発注担当者氏名',
          'supplier_email' => '発注担当者連絡先',
          'bank' => '銀行名',
          'branch' => '支店名',
          'account_type' => '口座種別',
          'account_number' => '口座番号',
          'account_holder' => '口座名義',
          'supplier_cut_off_day' => '締日',
          'supplier_payment_term' => 'サイト',
          'supplier_payment_day' => '支払日',
          'supplier_delivery_method' => '発注先書類授受方法',
          'supplier_delivery_method.*' => '発注先書類授受方法',
          'my_number_received' => 'マイナンバー受領',
          'purpose' => '目的・効果・リスク',
          'expected_first_order' => '初回受注予定',
          'note' => '特記事項',
          'credit_rank' => '与信ランク',
          'credit_sign' => '与信傾向',

        ];
    }
    public function messages() {
      return [
        'corporate_number.required_if' => '適格請求書発行事業者の場合、法人番号 は必須です。',
        'client_payment_type.required_if' => '受注先の場合、支払種別 は必須です。',
        
        'account_type.required_if' => '発注先の場合、口座種別 は必須です。',
        'supplier_payment_type.required_if' => '発注先の場合、支払種別 は必須です。',
        'drafting_date.regex' => ':attribute は有効な日付ではありません。',
        'modification_date.required_if' => '修正稟議の場合、:attribute は必須です。',
        'modification_date.regex' => ':attribute は有効な日付ではありません。',
        'credit_rank.required_if' => ':attribute は必須です。',
      ];
    }
  }