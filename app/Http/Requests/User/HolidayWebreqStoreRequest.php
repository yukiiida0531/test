<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class HolidayWebreqStoreRequest extends FormRequest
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
          'holiday_type' => 'required|numeric',
          'holiday_class' => 'required|numeric',
          'request_class' => 'required_if:holiday_type,4',
          'date_of_occurence' => 'required_if:holiday_type,4',
          'relationship' => 'required_if:holiday_type,4',
          'start_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'end_date' => 'nullable|date|after_or_equal:start_date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/|required_if:holiday_type,4',
          'substitute_holiday_work' => 'required_if:holiday_type,2',
          'note' => 'nullable|required_if:holiday_type,4',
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
          'holiday_type' => '申請',
          'holiday_class' => '区分',
          'request_class' => '事由種別',
          'date_of_occurence' => '事由発生日',
          'relationship' => '続柄',
          'start_date' => '取得日(自)',
          'end_date' => '取得日(至)',
          'substitute_holiday_work' => '振替元休日出勤日',
          'note' => '事由',
        ];
    }
    public function messages() {
      return [
        'substitute_holiday_work.required_if' => '振替休暇の場合、:attribute は必須です。',
        'request_class.required_if' => '慶弔休暇の場合、:attribute は必須です。',
        'date_of_occurence.required_if' => '慶弔休暇の場合、:attribute は必須です。',
        'relationship.required_if' => '慶弔休暇の場合、:attribute は必須です。',
        'start_date.regex' => ':attribute は有効な日付ではありません。',
        'end_date.regex' => ':attribute は有効な日付ではありません。',
        'end_date.required_if' => '慶弔休暇の場合、:attribute は必須です。',
        'note.required_if' => '慶弔休暇の場合、:attribute は必須です。',
      ];
    }
}
