<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class ProjectSupplierDeleteRequest extends FormRequest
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
          'supplier_number' => 'required|numeric',        ];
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
          'supplier_number' => '発注先番号',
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
