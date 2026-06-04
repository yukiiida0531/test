<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class AggregateWorkingReportRequest extends FormRequest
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
          'report_start_year' => 'required|numeric|between:2019,2050',
          'report_start_month' => 'required|numeric|between:1,12',
          'report_end_year' => ['required','numeric','between:2019,2050',
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['report_start_year']>$inputData['report_end_year']) {
                $fail('年月の期間は、年月（開始）≦年月（終了）となるように入力してください。');
              }
              if (intval($inputData['report_start_year']+1)<intval($inputData['report_end_year'])) {
                $fail('年月の期間は１２カ月以内となるように入力してください。');
              }
           }],
          'report_end_month' => ['required','numeric','between:1,12',
            function($attribute, $value, $fail) {
              $inputData = $this->all();
              if ($inputData['report_start_year']==$inputData['report_end_year']&&$inputData['report_start_month']>$inputData['report_end_month']) {
                $fail('年月の期間は、年月（開始）≦年月（終了）となるように入力してください。');
              }
              if (intval($inputData['report_start_year']+1)==intval($inputData['report_end_year'])&&intval($inputData['report_start_month'])<=intval($inputData['report_end_month'])) {
                $fail('年月の期間は１２カ月以内となるように入力してください。');
              }
          }],
          'report_group_company' => 'nullable|size:1',
          'report_dept' => 'nullable|alpha_num',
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
          'report_start_year' => '年（開始）',
          'report_start_month' => '月（開始）',
          'report_end_year' => '年（終了）',
          'report_end_month' => '月（終了）',
          'report_group_company' => '会社',
          'report_dept' => '部署',
        ];
    }
}
