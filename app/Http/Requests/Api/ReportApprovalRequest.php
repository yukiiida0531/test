<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ReportApprovalRequest extends FormRequest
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
          'report_id' => 'required|numeric',
          'approval_rank' => 'required|numeric',
        ];
    }

    public function attributes()
    {
        return [
            'report_id' => '月報ID',
            'approval_rank' => '承認ランク',
        ];
    }
}
