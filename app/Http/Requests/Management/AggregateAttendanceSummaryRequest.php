<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class AggregateAttendanceSummaryRequest extends FormRequest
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
          'summary_start_year' => 'required|numeric|between:2019,2050',
          'summary_start_month' => 'required|numeric|between:1,12',
          'summary_end_year' => ['required','numeric','between:2019,2050',
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['summary_start_year']>$inputData['summary_end_year']) {
                $fail('年月の期間は、年月（開始）≦年月（終了）となるように入力してください。');
              }
              if (intval($inputData['summary_start_year']+1)<intval($inputData['summary_end_year'])) {
                $fail('年月の期間は１２カ月以内となるように入力してください。');
              }
           }],
          'summary_end_month' => ['required','numeric','between:1,12',
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['summary_start_year']==$inputData['summary_end_year']&&$inputData['summary_start_month']>$inputData['summary_end_month']) {
                $fail('年月の期間は、年月（開始）≦年月（終了）となるように入力してください。');
              }
              if (intval($inputData['summary_start_year']+1)==intval($inputData['summary_end_year'])&&intval($inputData['summary_start_month'])<=intval($inputData['summary_end_month'])) {
                $fail('年月の期間は１２カ月以内となるように入力してください。');
              }
          }],
          'summary_group_company' => 'nullable|size:1',
          'summary_dept' => 'nullable|alpha_num',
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
          'summary_start_year' => '年（開始）',
          'summary_start_month' => '月（開始）',
          'summary_end_year' => '年（終了）',
          'summary_end_month' => '月（終了）',
          'summary_group_company' => '会社',
          'summary_dept' => '部署',
        ];
    }
}
