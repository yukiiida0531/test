<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class AttendanceStoreRequest extends FormRequest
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
          'user_id' => 'required|numeric',
          'date' => 'required|date',
          'start_time' => 'nullable|date_format:H:i',
          'end_time' => 'nullable|date_format:H:i',
          'out_time' => 'nullable|date_format:H:i',
          'in_time' => 'nullable|date_format:H:i',
          'note' => 'nullable|string',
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
          'user_id' => 'ユーザID',
          'date' => '日付',
          'start_time' => '出勤時間',
          'end_time' => '退勤時間',
          'out_time' => '外出時間',
          'in_time' => '入室時間',
          'note' => '修正理由',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        Log::debug('api.attendance.request: validation failed', [$validator->errors()]);

        $response = [
            "header" => ["status" => 'failure', "code" => config('error.code.invalid_param')],
            "response" => ['errors' => $validator->errors()],
        ];

        throw new HttpResponseException(
            response()->json( $response )
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'POST')
            ->header('Access-Control-Max-Age', '1000')
        );
    }

    public function getValidatorInstance()
    {
      $times = ['start_time', 'out_time', 'in_time', 'end_time'];
      foreach($times as $time) {
        $targetTime = $this->input($time);
        if (!empty($targetTime) && strpos($targetTime,':') !== false) {
          list($targetTimeH, $targetTimeM) = explode(':', $targetTime);
          if ($targetTimeH >= 24) {
            $targetTimeH -= 24;
          }
          $targetTime = sprintf('%02d:%02d', $targetTimeH, $targetTimeM);
          $this->merge([
            $time => $targetTime,
          ]);
        }
      }

      return parent::getValidatorInstance();
    }
}
