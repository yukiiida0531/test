<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class TardyWebreqStoreRequest extends FormRequest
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
          'public_type' => 'required|numeric',
          'tardy_type' => 'required|numeric',
          'date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'start_time_h' => 'required',
          'start_time_m' => 'required',
          'end_time_h' => 'required',
          'end_time_m' => ['required',
            function($attribute, $value, $fail) {
              $user = Auth::user();
              $inputData = $this->all();
              $sabun = abs(intval($inputData['start_time_m']) - intval($inputData['end_time_m']));
              if ($user->work_place==1&&$sabun!=0&&$sabun!=30) {
                $fail('時間は30分単位で取得してください。');
              }
          }],
          'note' => 'required',
          'start_time' => 'required|date_format:H:i',
          'end_time' => 'required|date_format:H:i|after:start_time',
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
          'public_type' => '種別',
          'tardy_type' => '申請',
          'date' => '取得日',
          'start_time_h' => '取得時間(自)',
          'start_time_m' => '取得時間(自)',
          'end_time_h' => '取得時間(至)',
          'end_time_m' => '取得時間(至)',
          'note' => '事由',
          'start_time' => '取得時間(自)',
          'end_time' => '取得時間(至)',
        ];
    }

    public function getValidatorInstance()
    {
      $startTime = sprintf('%02d', $this->input('start_time_h')).':'.sprintf('%02d', $this->input('start_time_m'));
      $endTime = sprintf('%02d', $this->input('end_time_h')).':'.sprintf('%02d', $this->input('end_time_m'));

      $this->merge([
        'start_time' => $startTime,
        'end_time' => $endTime,
      ]);

      return parent::getValidatorInstance();
    }

    public function messages() {
      return [
        'start_time.date_format' => ':attribute は 時:分の形である必要があります。',
        'end_time.date_format' => ':attribute は 時:分の形式である必要があります。',
        'date.regex' => ':attribute は有効な日付ではありません。',
      ];
    }
}
