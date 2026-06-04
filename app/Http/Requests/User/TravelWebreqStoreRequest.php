<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class TravelWebreqStoreRequest extends FormRequest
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
          'prefecture' => 'required|numeric',
          'project_full_id' => 'required',
          'destination' => 'required',
          'purpose' => 'required',
          'start_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'end_date' => 'required|date|after_or_equal:start_date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'settlement_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'settlement_time' => 'required|date_format:H:i',
          'is_temp_payment' => 'required|in:true,false',
          'receipt_date' => 'required_if:is_temp_payment,true|nullable|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'receipt_time' => 'required_if:is_temp_payment,true|nullable|date_format:H:i',
          'temp_payment_price' => 'required_if:is_temp_payment,true|nullable|numeric',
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
          'prefecture' => '出張先',
          'project_full_id' => 'プロジェクトコード',
          'destination' => '出張先詳細',
          'purpose' => '出張目的',
          'start_date' => '出張期間(自)',
          'end_date' => '出張期間(至)',
          'settlement_date' => '精算予定日時(日)',
          'settlement_time' => '精算予定日時(時)',
          'is_temp_payment' => '仮払',
          'receipt_date' => '仮払受取予定日時(日)',
          'receipt_time' => '仮払受取予定日時(時)',
          'temp_payment_price' => '仮払金額',
        ];
    }

    public function messages() {
      return [
        'receipt_date.required_if' => ':attribute は :other が 要 の時、必須です。',
        'receipt_time.required_if' => ':attribute は :other が 要 の時、必須です。',
        'temp_payment_price.required_if' => ':attribute は :other が 要 の時、必須です。',
        'start_date.regex' => ':attribute は有効な日付ではありません。',
        'end_date.regex' => ':attribute は有効な日付ではありません。',
        'settlement_date.regex' => ':attribute は有効な日付ではありません。',
        'receipt_date.regex' => ':attribute は有効な日付ではありません。',
      ];
    }
}
