<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class CompanyStoreRequest extends FormRequest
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
          'client' => 'nullable',
          'supplier' => 'nullable',
          'company_name' => 'required|max:64',
          'kana' => 'required|max:128',
          'abbreviation' => 'required|max:64',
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
          'zip_code' => 'required|numeric|digits:7',
          'prefecture' => 'required',
          'city' => 'required|max:32',
          'address' => 'required|max:128',
          'tel' => 'required|max:13',
          'fax' => 'nullable|max:13',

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

          'company_pic' => 'required|max:4',
          'request_number' => 'required|numeric|digits_between:1,5',
          'note' => 'nullable',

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

          'c_dept' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client']=='on') {
                if (isset($inputData['c_dept'])&&mb_strlen($inputData['c_dept'])>32) {
                  $fail('受注担当者部署 は32文字以下にする必要があります。');
                }
              }
            }],
            
          'c_position' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client']=='on') {
                if (isset($inputData['c_position'])&&mb_strlen($inputData['c_position'])>32) {
                  $fail('受注担当者役職 は32文字以下にする必要があります。');
                }
              }
            }],

          'c_pic' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client']=='on') {
                if (isset($inputData['c_pic'])&&mb_strlen($inputData['c_pic'])>32) {
                  $fail('受注担当者氏名 は32文字以下にする必要があります。');
                }
              }
            }],
    
          'c_email' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client']=='on') {
                if (isset($inputData['c_email'])&&mb_strlen($inputData['c_email'])>256) {
                  $fail('受注担当者連絡先 は256文字以下にする必要があります。');
                }
              }
            }],

          'c_transfer_to' => 'nullable|required_if:client,on',
          'c_transfer_to.*' => 'nullable|required_if:client,on|numeric',

          'c_cut_off_day' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client']=='on') {
                if (!isset($inputData['c_cut_off_day'])) {
                  $fail('受注先の場合、締日 は必須です。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['c_cut_off_day'])) {
                  $fail('締日 は数字である必要があります。');
                } else if ($inputData['c_cut_off_day']>31) {
                  $fail('締日 は31日以下にする必要があります。');
                }
              }
            }],

          'c_payment_term' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client']=='on') {
                if (!isset($inputData['c_payment_term'])) {
                  $fail('受注先の場合、サイト は必須です。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['c_payment_term'])) {
                  $fail('サイト は数字である必要があります。');
                } else if ($inputData['c_payment_term']>12) {
                  $fail('サイト は12以下にする必要があります。');
                }
              }
            }],

          'c_payment_day' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['client']=='on') {
                if (!isset($inputData['c_payment_day'])) {
                  $fail('受注先の場合、支払日 は必須です。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['c_payment_day'])) {
                  $fail('支払日 は数字である必要があります。');
                } else if ($inputData['c_payment_day']>31) {
                  $fail('支払日 は31日以下にする必要があります。');
                }
              }
            }],

          'c_payment_type' => 'nullable|required_if:client,on',
          'c_delivery_method' => 'nullable',
          'c_delivery_method.*' => 'nullable',

          's_dept' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier']=='on') {
                if (isset($inputData['s_dept'])&&mb_strlen($inputData['s_dept'])>32) {
                  $fail('発注担当者部署 は32文字以下にする必要があります。');
                }
              }
            }],
            
          's_position' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier']=='on') {
                if (isset($inputData['s_position'])&&mb_strlen($inputData['s_position'])>32) {
                  $fail('発注担当者役職 は32文字以下にする必要があります。');
                }
              }
            }],

          's_pic' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier']=='on') {
                if (isset($inputData['s_pic'])&&mb_strlen($inputData['s_pic'])>32) {
                  $fail('発注担当者氏名 は32文字以下にする必要があります。');
                }
              }
            }],
    
          's_email' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier']=='on') {
                if (isset($inputData['s_email'])&&mb_strlen($inputData['s_email'])>256) {
                  $fail('発注担当者連絡先 は256文字以下にする必要があります。');
                }
              }
            }],

          's_bank' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier']=='on') {
                if (!isset($inputData['s_bank'])) {
                  $fail('発注先の場合、銀行名 は必須です。');
                } else if (mb_strlen($inputData['s_bank'])>32) {
                  $fail('銀行名 は32文字以下にする必要があります。');
                }
              }
            }],

          's_branch' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier']=='on') {
                if (!isset($inputData['s_branch'])) {
                  $fail('発注先の場合、支店名 は必須です。');
                } else if (mb_strlen($inputData['s_branch'])>32) {
                  $fail('支店名 は32文字以下にする必要があります。');
                }
              }
            }],
          's_account_type' => 'nullable|required_if:supplier,on',
          's_account_number' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier']=='on') {
                if (!isset($inputData['s_account_number'])) {
                  $fail('発注先の場合、口座番号 は必須です。');
                } else if (mb_strlen($inputData['s_account_number'])>7) {
                  $fail('口座番号 は7文字以下にする必要があります。');
                }
              }
          }],
          's_account_holder' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier']=='on') {
                if (!isset($inputData['s_account_holder'])) {
                  $fail('発注先の場合、口座名義 は必須です。');
                } else if (mb_strlen($inputData['s_account_holder'])>32) {
                  $fail('口座名義 は32文字以下にする必要があります。');
                }
              }
            }],

          's_cut_off_day' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier']=='on') {
                if (!isset($inputData['s_cut_off_day'])) {
                  $fail('発注先の場合、締日 は必須ですyo。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['s_cut_off_day'])) {
                  $fail('締日 は数字である必要があります。');
                } else if ($inputData['s_cut_off_day']>31) {
                $fail('締日 は31日以下にする必要があります。');
                }
              }
            }],

          's_payment_term' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier']=='on') {
                if (!isset($inputData['s_payment_term'])) {
                  $fail('発注先の場合、サイト は必須です。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['s_payment_term'])) {
                  $fail('サイト は数字である必要があります。');
                } else if ($inputData['s_payment_term']>12) {
                  $fail('サイト は12以下にする必要があります。');
                }
              }
            }],

          's_payment_day' => [
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['supplier']=='on') {
                if (!isset($inputData['s_payment_day'])) {
                  $fail('発注先の場合、支払日 は必須です。');
                } else if (!preg_match('/^[0-9]+$/',$inputData['s_payment_day'])) {
                  $fail('支払日 は数字である必要があります。');
                } else if ($inputData['s_payment_day']>31) {
                  $fail('支払日 は31日以下にする必要があります。');
                }
              }
            }],
          's_delivery_method' => 'nullable',
          's_delivery_method.*' => 'nullable',
          
          'credit_rank' => 'nullable',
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
          'client' => '受注',
          'supplier' => '発注',
          'company_name' => '会社名',
          'kana' => 'フリガナ',
          'abbreviation' => '略称',
          'corporate_number' => '法人番号',
          'solo_proprietorship' => '個人事業主',
          'qualified_invoice' => '適格請求書発行事業者',

          'zip_code' => '取引事業所郵便番号',
          'prefecture' => '取引事業所都道府県',
          'city' => '取引事業所市区町村',
          'address' => '取引事業所番地・ビル等',
          'tel' => '取引事業所電話番号',
          'fax' => '取引事業所FAX番号',

          'head_office_zip_code' => '本社郵便番号',
          'head_office_prefecture' => '本社都道府県名',
          'head_office_city' => '本社市区町村名',
          'head_office_address' => '本社番地・ビル等',
          'head_office_tel' => '本社電話番号',
          'head_office_fax' => '本社FAX番号',
          'company_url' => 'URL',

          'company_pic' => '弊社担当者',
          'request_number' => '口座開設 稟議番号',
          'note' => '備考',

          'representative_position' => '代表者役職',
          'representative_name' => '代表者氏名',
          'representative_email' => '代表者連絡先',
          'sales_dept' => '営業担当者所属',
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

          'c_dept' => '受注担当者部署',
          'c_position' => '受注担当者役職',
          'c_pic' => '受注担当者氏名',
          'c_email' => '受注担当者連絡先',
          'c_transfer_to' => '振込先',
          'c_transfer_to.*' => '振込先',
          'c_cut_off_day' => '締日（受注）',
          'c_payment_term' => '支払サイト（受注）',
          'c_payment_day' => '支払日（受注）',
          'c_payment_type' => '支払種別（受注）',
          'c_delivery_method' => '書類授受方法',
          'c_delivery_method.*' => '書類授受方法',

          's_dept' => '発注担当者部署',
          's_position' => '発注担当者役職',
          's_pic' => '発注担当者氏名',
          's_email' => '発注担当者連絡先',
          's_bank' => '銀行名',
          's_branch' => '支店名',
          's_account_type' => '口座種別',
          's_account_number' => '口座番号',
          's_account_holder' => '口座名義',
          's_cut_off_day' => '締日（発注）',
          's_payment_term' => '支払サイト（発注）',
          's_payment_day' => '支払日（発注）',
          's_delivery_method' => '書類授受方法',
          's_delivery_method.*' => '書類授受方法',
          'credit_rank' => '与信ランク',
          'credit_sign' => '与信符号',
        ];
    }
    
    public function messages() {
      return [
        'corporate_number.required_if' => '適格請求書発行事業者の場合、法人番号 は必須です。',
        'c_payment_type.required_if' => '受注先の場合、支払種別 は必須です。',
        's_account_type.required_if' => '発注先の場合、口座種別 は必須です。',
        's_payment_type.required_if' => '発注先の場合、支払種別 は必須です。',
      ];
    }

    
}
