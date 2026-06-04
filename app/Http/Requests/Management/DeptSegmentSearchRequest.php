<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class DeptSegmentSearchRequest extends FormRequest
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
          'dept_id' => 'required-if:is_load,0',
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
            'dept_id' => '部署',
        ];
    }
    public function messages() {
        return [
            'dept_id.required_if' => ':attribute は必須です。',
        ];
    }
}
