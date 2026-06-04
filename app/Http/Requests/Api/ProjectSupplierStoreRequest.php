<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class ProjectSupplierStoreRequest extends FormRequest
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
          'supplier_number' => 'nullable|numeric',
          'company_id' => 'required|numeric',
          'sundry_company_name' => 'nullable',
          'order_id' => 'required|numeric',
          'order_price' => 'required|numeric',
          'payment_date' => 'required|date',
          'payment_status' => 'required|numeric',
          'user_id' => 'required|numeric',
          'approval_number' => 'nullable',
          'note' => 'nullable',
          'started_date' => 'nullable|date',
          'ended_date' => 'nullable|date',
          'renewal_date' => 'nullable|date',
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
          'supplier_number' => '発注先番号',
          'company_id' => '発注先',
          'sundry_company_name' => '諸口発注先',
          'order_id' => '発注種別',
          'order_price' => '発注予算',
          'payment_date' => '支払予定日',
          'payment_status' => '支払状態',
          'user_id' => '担当者',
          'approval_number' => '稟議書番号',
          'note' => '備考',
          'started_date' => '契約開始日',
          'ended_date' => '契約終了日',
          'renewal_date' => '契約更新日',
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
