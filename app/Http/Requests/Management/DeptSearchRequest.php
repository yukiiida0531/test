<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class DeptSearchRequest extends FormRequest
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
          'dept_id' => 'nullable|alpha_num|size:3',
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
            'dept_id' => '部署名',
        ];
    }
}
