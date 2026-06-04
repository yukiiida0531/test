<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class BaseTimeStoreRequest extends FormRequest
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
          'started_date' => 'required|date',
          'ended_date' => 'required|date|after_or_equal:started_date',

          'start_time_h' => 'required',
          'start_time_m' => 'required',
          'start_time' => 'required|date_format:H:i',

          'end_time_h' => 'required',
          'end_time_m' => 'required',
          'end_time' => 'required|date_format:H:i',

          'am_end_time_h' => 'required',
          'am_end_time_m' => 'required',
          'am_end_time' => 'required|date_format:H:i',

          'pm_start_time_h' => 'required',
          'pm_start_time_m' => 'required',
          'pm_start_time' => 'required|date_format:H:i',

          'break_start_time1_h' => 'bail|required_with:break_start_time1_m,break_end_time1_h,break_end_time1_m|nullable|numeric|between:0,32',
          'break_start_time1_m' => 'bail|required_with:break_start_time1_h|nullable|numeric|between:0,59',
          'break_end_time1_h' => 'bail|required_with:break_start_time1_h|nullable|numeric|between:0,32',
          'break_end_time1_m' => 'bail|required_with:break_start_time1_h|nullable|numeric|between:0,59',

          'break_start_time2_h' => 'bail|required_with:break_start_time2_m,break_end_time2_h,break_end_time2_m|nullable|numeric|between:0,32',
          'break_start_time2_m' => 'bail|required_with:break_start_time2_h|nullable|numeric|between:0,59',
          'break_end_time2_h' => 'bail|required_with:break_start_time2_h|nullable|numeric|between:0,32',
          'break_end_time2_m' => 'bail|required_with:break_start_time2_h|nullable|numeric|between:0,59',

          'break_start_time3_h' => 'bail|required_with:break_start_time3_m,break_end_time3_h,break_end_time3_m|nullable|numeric|between:0,32',
          'break_start_time3_m' => 'bail|required_with:break_start_time3_h|nullable|numeric|between:0,59',
          'break_end_time3_h' => 'bail|required_with:break_end_time3_m|nullable|numeric|between:0,32',
          'break_end_time3_m' => 'bail|required_with:break_end_time3_h|nullable|numeric|between:0,59',

          'break_start_time4_h' => 'bail|required_with:break_start_time4_m,break_end_time4_h,break_end_time4_m|nullable|numeric|between:0,32',
          'break_start_time4_m' => 'bail|required_with:break_start_time4_h|nullable|numeric|between:0,59',
          'break_end_time4_h' => 'bail|required_with:break_end_time4_m|nullable|numeric|between:0,32',
          'break_end_time4_m' => 'bail|required_with:break_end_time4_h|nullable|numeric|between:0,59',

          'break_start_time5_h' => 'bail|required_with:break_start_time5_m,break_end_time5_h,break_end_time5_m|nullable|numeric|between:0,32',
          'break_start_time5_m' => 'bail|required_with:break_start_time5_h|nullable|numeric|between:0,59',
          'break_end_time5_h' => 'bail|required_with:break_end_time5_m|nullable|numeric|between:0,32',
          'break_end_time5_m' => 'bail|required_with:break_end_time5_h|nullable|numeric|between:0,59',

          'break_start_time6_h' => 'bail|required_with:break_start_time6_m,break_end_time6_h,break_end_time6_m|nullable|numeric|between:0,32',
          'break_start_time6_m' => 'bail|required_with:break_start_time6_h|nullable|numeric|between:0,59',
          'break_end_time6_h' => 'bail|required_with:break_end_time6_m|nullable|numeric|between:0,32',
          'break_end_time6_m' => 'bail|required_with:break_end_time6_h|nullable|numeric|between:0,59',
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
          'started_date' => '期間(自)',
          'ended_date' => '期間(至)',
          'start_time_h' => '始業時間',
          'start_time_m' => '始業時間',
          'am_end_time_h' => 'AM終業時間',
          'am_end_time_m' => 'AM終業時間',
          'pm_start_time_h' => 'PM始業時間',
          'pm_start_time_m' => 'PM始業時間',
          'end_time_h' => '終業時間',
          'end_time_m' => '終業時間',

          'break_start_time1' => '休憩時間1(開始)',
          'break_end_time1' => '休憩時間1(終了)',
          'break_start_time2' => '休憩時間2(開始)',
          'break_end_time2' => '休憩時間2(終了)',
          'break_start_time3' => '休憩時間3(開始)',
          'break_end_time3' => '休憩時間3(終了)',
          'break_start_time4' => '休憩時間4(開始)',
          'break_end_time4' => '休憩時間4(終了)',
          'break_start_time5' => '休憩時間5(開始)',
          'break_end_time5' => '休憩時間5(終了)',
          'break_start_time6' => '休憩時間6(開始)',
          'break_end_time6' => '休憩時間6(終了)',

          'break_start_time1_h' => '休憩時間1(開始:時)',
          'break_start_time1_m' => '休憩時間1(開始:分)',
          'break_end_time1_h' => '休憩時間1(終了:時)',
          'break_end_time1_m' => '休憩時間1(終了:分)',

          'break_start_time2_h' => '休憩時間2(開始:時)',
          'break_start_time2_m' => '休憩時間2(開始:分)',
          'break_end_time2_h' => '休憩時間2(終了:時)',
          'break_end_time2_m' => '休憩時間2(終了:分)',

          'break_start_time3_h' => '休憩時間3(開始:時)',
          'break_start_time3_m' => '休憩時間3(開始:分)',
          'break_end_time3_h' => '休憩時間3(終了:時)',
          'break_end_time3_m' => '休憩時間3(終了:分)',

          'break_start_time4_h' => '休憩時間4(開始:時)',
          'break_start_time4_m' => '休憩時間4(開始:分)',
          'break_end_time4_h' => '休憩時間4(終了:時)',
          'break_end_time4_m' => '休憩時間4(終了:分)',

          'break_start_time5_h' => '休憩時間5(開始:時)',
          'break_start_time5_m' => '休憩時間5(開始:分)',
          'break_end_time5_h' => '休憩時間5(終了:時)',
          'break_end_time5_m' => '休憩時間5(終了:分)',

          'break_start_time6_h' => '休憩時間6(開始:時)',
          'break_start_time6_m' => '休憩時間6(開始:分)',
          'break_end_time6_h' => '休憩時間6(終了:時)',
          'break_end_time6_m' => '休憩時間6(終了:分)',

          'start_time' => '始業時間',
          'am_end_time' => '終業時間',
          'pm_start_time' => '午後始業時間',
          'end_time' => '午前終業時間',
        ];
    }

    public function getValidatorInstance()
    {
      $startTime = sprintf('%02d', $this->input('start_time_h')).':'.sprintf('%02d', $this->input('start_time_m'));
      $endTime = sprintf('%02d', $this->input('end_time_h')).':'.sprintf('%02d', $this->input('end_time_m'));
      $amEndTime = sprintf('%02d', $this->input('am_end_time_h')).':'.sprintf('%02d', $this->input('am_end_time_m'));
      $pmStartTime = sprintf('%02d', $this->input('pm_start_time_h')).':'.sprintf('%02d', $this->input('pm_start_time_m'));
      $this->merge([
        'start_time' => $startTime,
        'end_time' => $endTime,
        'am_end_time' => $amEndTime,
        'pm_start_time' => $pmStartTime,
      ]);

      return parent::getValidatorInstance();
    }
}
