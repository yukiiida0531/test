<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class NoticeStoreRequest extends FormRequest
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
          'dept' => 'required',
          'title' => 'required',
          'text' => 'required',
          'started_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'ended_date' => 'nullable|date|after_or_equal:started_date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'is_stopped' => 'nullable|boolean',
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
          'dept' => '部署',
          'title' => '件名',
          'text' => '本文',
          'started_date' => '掲載開始日',
          'ended_date' => '掲載終了日',
          'is_stopped' => '非表示',
        ];
    }
    public function messages() {
      return [
        'started_date.regex' => ':attribute は有効な日付ではありません。',
        'ended_date.regex' => ':attribute は有効な日付ではありません。',
      ];
    }
}
