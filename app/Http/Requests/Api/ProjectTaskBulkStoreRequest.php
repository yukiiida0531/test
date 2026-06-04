<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class ProjectTaskBulkStoreRequest extends FormRequest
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
          'bulk_task_id' => 'required',
          'bulk_started_date' => 'required|date',
          'bulk_ended_date' => 'required|date|after_or_equal:bulk_started_date',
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
          'bulk_task_id' => '作業内容',
          'bulk_started_date' => '開始日',
          'bulk_ended_date' => '終了日',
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
