<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class CardWebreqStoreRequest extends FormRequest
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
          'receipt_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'number_of_cards' => 'required|numeric',
          'group_company_id' => 'required',
          'email' => 'required|max:128',
          'position' => 'nullable|max:64',
          'occupation' => 'nullable|max:64',
          'note' => 'nullable',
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
          'receipt_date' => '受取希望日',
          'number_of_cards' => '枚数',
          'group_company_id' => '会社名',
          'email' => 'メールアドレス',
          'position' => '役職',
          'occupation' => '職種',
          'note' => '備考',
        ];
    }
    public function messages() {
      return [
        'receipt_date.regex' => ':attribute は有効な日付ではありません。',
      ];
    }

    // public function messages() {
    //   return [
    //     'receipt_date.required' => 'ユーザー名を入力してください。',
    //     'email.email'  => 'メールアドレスとして正しい形式ではありません。',
    //   ];
    // }
}
