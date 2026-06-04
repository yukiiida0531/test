<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class ReportStoreRequest extends FormRequest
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
          'year' => 'required|numeric|between:2019,2050',
          'month' => 'required|numeric|max:12',

          'start_time_h.*' => 'bail|required_with:start_time_m.*|nullable|numeric|between:0,32',
          'start_time_m.*' => 'bail|required_with:start_time_h.*|nullable|numeric|between:0,59',
          'end_time_h.*' => 'bail|required_with:end_time_m.*|nullable|numeric|between:0,32',
          'end_time_m.*' => 'bail|required_with:end_time_h.*|nullable|numeric|between:0,59',
          'out_time_h.*' => 'bail|required_with:out_time_m.*|nullable|numeric|between:0,23',
          'out_time_m.*' => 'bail|required_with:out_time_h.*|nullable|numeric|between:0,59',
          'in_time_h.*' => 'bail|required_with:in_time_m.*|nullable|numeric|between:0,23',
          'in_time_m.*' => 'bail|required_with:in_time_h.*|nullable|numeric|between:0,59',
          'paid_holiday_class.*' => 'nullable|numeric',
          'toil_holiday_class.*' => 'nullable|numeric',
          'special_holiday_class.*' => 'nullable|numeric',
          'absence_holiday_class.*' => 'nullable|numeric',

          'task_time_h.*.*' => 'bail|required_with:task_progress.*.*|required_with:task_time_m.*.*|nullable|numeric',
          'task_time_m.*.*' => 'bail|required_with:task_progress.*.*|required_with:task_time_h.*.*|nullable|numeric',
          'task_progress.*.*' => 'nullable|numeric|between:1,100',

          'custom.*' => 'required|numeric|between:0,1',
          'custom_start_time_h.*' => 'bail|required_with:custom_start_time_m.*|nullable|numeric|between:0,32',
          'custom_start_time_m.*' => 'bail|required_with:custom_start_time_h.*|nullable|numeric|between:0,59',
          'custom_end_time_h.*' => 'bail|required_with:custom_end_time_m.*|nullable|numeric|between:0,32',
          'custom_end_time_m.*' => 'bail|required_with:custom_end_time_h.*|nullable|numeric|between:0,59',
          'custom_pm_start_time_h.*' => 'bail|required_with:custom_pm_start_time_m.*|nullable|numeric|between:0,32',
          'custom_pm_start_time_m.*' => 'bail|required_with:custom_pm_start_time_h.*|nullable|numeric|between:0,59',
          'custom_am_end_time_h.*' => 'bail|required_with:custom_am_end_time_m.*|nullable|numeric|between:0,32',
          'custom_am_end_time_m.*' => 'bail|required_with:custom_am_end_time_h.*|nullable|numeric|between:0,59',

          'custom_break_start_time1_h.*' => 'bail|required_with:custom_break_start_time1_m.*,custom_break_end_time1_h.*,custom_break_end_time1_m.*|nullable|numeric|between:0,32',
          'custom_break_start_time1_m.*' => 'bail|required_with:custom_break_start_time1_h.*|nullable|numeric|between:0,59',
          'custom_break_end_time1_h.*' => 'bail|required_with:custom_break_start_time1_h.*|nullable|numeric|between:0,32',
          'custom_break_end_time1_m.*' => 'bail|required_with:custom_break_start_time1_h.*|nullable|numeric|between:0,59',

          'custom_break_start_time2_h.*' => 'bail|required_with:custom_break_start_time2_m.*,custom_break_end_time2_h.*,custom_break_end_time2_m.*|nullable|numeric|between:0,32',
          'custom_break_start_time2_m.*' => 'bail|required_with:custom_break_start_time2_h.*|nullable|numeric|between:0,59',
          'custom_break_end_time2_h.*' => 'bail|required_with:custom_break_start_time2_h.*|nullable|numeric|between:0,32',
          'custom_break_end_time2_m.*' => 'bail|required_with:custom_break_start_time2_h.*|nullable|numeric|between:0,59',

          'custom_break_start_time3_h.*' => 'bail|required_with:custom_break_start_time3_m.*,custom_break_end_time3_h.*,custom_break_end_time3_m.*|nullable|numeric|between:0,32',
          'custom_break_start_time3_m.*' => 'bail|required_with:custom_break_start_time3_h.*|nullable|numeric|between:0,59',
          'custom_break_end_time3_h.*' => 'bail|required_with:custom_break_end_time3_m.*|nullable|numeric|between:0,32',
          'custom_break_end_time3_m.*' => 'bail|required_with:custom_break_end_time3_h.*|nullable|numeric|between:0,59',

          'custom_break_start_time4_h.*' => 'bail|required_with:custom_break_start_time4_m.*,custom_break_end_time4_h.*,custom_break_end_time4_m.*|nullable|numeric|between:0,32',
          'custom_break_start_time4_m.*' => 'bail|required_with:custom_break_start_time4_h.*|nullable|numeric|between:0,59',
          'custom_break_end_time4_h.*' => 'bail|required_with:custom_break_end_time4_m.*|nullable|numeric|between:0,32',
          'custom_break_end_time4_m.*' => 'bail|required_with:custom_break_end_time4_h.*|nullable|numeric|between:0,59',

          'custom_break_start_time5_h.*' => 'bail|required_with:custom_break_start_time5_m.*,custom_break_end_time5_h.*,custom_break_end_time5_m.*|nullable|numeric|between:0,32',
          'custom_break_start_time5_m.*' => 'bail|required_with:custom_break_start_time5_h.*|nullable|numeric|between:0,59',
          'custom_break_end_time5_h.*' => 'bail|required_with:custom_break_end_time5_m.*|nullable|numeric|between:0,32',
          'custom_break_end_time5_m.*' => 'bail|required_with:custom_break_end_time5_h.*|nullable|numeric|between:0,59',

          'custom_break_start_time6_h.*' => 'bail|required_with:custom_break_start_time6_m.*,custom_break_end_time6_h.*,custom_break_end_time6_m.*|nullable|numeric|between:0,32',
          'custom_break_start_time6_m.*' => 'bail|required_with:custom_break_start_time6_h.*|nullable|numeric|between:0,59',
          'custom_break_end_time6_h.*' => 'bail|required_with:custom_break_end_time6_m.*|nullable|numeric|between:0,32',
          'custom_break_end_time6_m.*' => 'bail|required_with:custom_break_end_time6_h.*|nullable|numeric|between:0,59',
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
          'year' => '年',
          'month' => '月',

          'start_time_h.*' => '始業時間(時)',
          'start_time_m.*' => '始業時間(分)',
          'end_time_h.*' => '終業時間(時)',
          'end_time_m.*' => '終業時間(分)',
          'out_time_h.*' => '外出時間(時)',
          'out_time_m.*' => '外出時間(分)',
          'in_time_h.*' => '入室時間(時)',
          'in_time_m.*' => '入室時間(分)',
          'paid_holiday_class.*' => '有給休暇',
          'toil_holiday_class.*' => '振替休暇',
          'special_holiday_class.*' => '特別休暇',
          'absence_holiday_class.*' => '欠勤',

          'task_time_h.*.*' => '作業時間(時)',
          'task_time_m.*.*' => '作業時間(分)',
          'task_progress.*.*' => '進捗',

          'custom.*' => '基準時間変更',
          'custom_start_time_h.*' => '始業時間(基準時間)',
          'custom_start_time_m.*' => '始業時間(基準時間)',
          'custom_end_time_h.*' => '終業時間(基準時間)',
          'custom_end_time_m.*' => '終業時間(基準時間)',
          'custom_am_end_time_h.*' => 'AM終業時間(基準時間)',
          'custom_am_end_time_m.*' => 'AM終業時間(基準時間)',
          'custom_pm_start_time_h.*' => 'PM始業時間(基準時間)',
          'custom_pm_start_time_m.*' => 'PM始業時間(基準時間)',

          'custom_break_start_time1_h.*' => '休憩時間1(開始:時)',
          'custom_break_start_time1_m.*' => '休憩時間1(開始:分)',
          'custom_break_end_time1_h.*' => '休憩時間1(終了:時)',
          'custom_break_end_time1_m.*' => '休憩時間1(終了:分)',

          'custom_break_start_time2_h.*' => '休憩時間2(開始:時)',
          'custom_break_start_time2_m.*' => '休憩時間2(開始:分)',
          'custom_break_end_time2_h.*' => '休憩時間2(終了:時)',
          'custom_break_end_time2_m.*' => '休憩時間2(終了:分)',

          'custom_break_start_time3_h.*' => '休憩時間3(開始:時)',
          'custom_break_start_time3_m.*' => '休憩時間3(開始:分)',
          'custom_break_end_time3_h.*' => '休憩時間3(終了:時)',
          'custom_break_end_time3_m.*' => '休憩時間3(終了:分)',

          'custom_break_start_time4_h.*' => '休憩時間4(開始:時)',
          'custom_break_start_time4_m.*' => '休憩時間4(開始:分)',
          'custom_break_end_time4_h.*' => '休憩時間4(終了:時)',
          'custom_break_end_time4_m.*' => '休憩時間4(終了:分)',

          'custom_break_start_time5_h.*' => '休憩時間5(開始:時)',
          'custom_break_start_time5_m.*' => '休憩時間5(開始:分)',
          'custom_break_end_time5_h.*' => '休憩時間5(終了:時)',
          'custom_break_end_time5_m.*' => '休憩時間5(終了:分)',

          'custom_break_start_time6_h.*' => '休憩時間6(開始:時)',
          'custom_break_start_time6_m.*' => '休憩時間6(開始:分)',
          'custom_break_end_time6_h.*' => '休憩時間6(終了:時)',
          'custom_break_end_time6_m.*' => '休憩時間6(終了:分)',
        ];
    }

}
