<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class ProjectDepositListStoreRequest extends FormRequest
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
            'mode' => 'required',
            'select_status' => 'nullable',
            'id.*' => 'required',
            'condition_check_val.*' => 'nullable',
            'planned_deposit_date.*' => 'required_if:mode,update',
            'deposit_date.*' => 'nullable|date',
            'deposit_price.*' => 'nullable',
            'handling_fee.*' => 'nullable',
            'actual_transfer_to.*' => 'nullable',
            'deposit_note.*' => 'nullable',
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
            'mode' => '処理モード',
            'select_status' => '状態選択',
            'id.*' => 'プロジェクトコード',
            'condition_check_val.*' => '状態選択',
            'planned_deposit_date.*' => '入金予定日',
            'deposit_date.*' => '入金日',
            'deposit_price.*' => '入金額',
            'handling_fee.*' => '手数料',
            'actual_transfer_to.*' => '振込先',
            'deposit_note.*' => '入金備考',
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
/*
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
*/
}
