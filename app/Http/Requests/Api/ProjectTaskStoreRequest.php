<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class ProjectTaskStoreRequest extends FormRequest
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
          'project_id' => 'required',
          'detail_number' => 'required|numeric',
          'task_number' => 'nullable|numeric',
          'user_id' => 'required|numeric',
          'task_id' => 'required|numeric',
          'started_date' => 'required|date',
          'ended_date' => 'required|date|after_or_equal:started_date',
          'quoted_man_days_cost' => 'nullable|numeric',
          'unit_price' => 'nullable|numeric',
          'cost' => 'nullable|numeric',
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
          'project_id' => 'プロジェクトコード',
          'detail_number' => '詳細番号',
          'task_number' => 'タスク番号',
          'user_id' => '担当者',
          'task_id' => '作業内容',
          'started_date' => '開始日',
          'ended_date' => '終了日',
          'quoted_man_days_cost' => '見積工数',
          'unit_price' => '見積単価(人日)',
          'cost' => '社内単価(人日)'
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
        Log::debug('api.project.request: validation failed', [$validator->errors()]);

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
}
