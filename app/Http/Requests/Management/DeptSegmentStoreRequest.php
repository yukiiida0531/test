<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class DeptSegmentStoreRequest extends FormRequest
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
            'is_enabled' => 'nullable',
            'is_enabled.*' => 'nullable',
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
            'is_enabled' => '使用中',
          ];
    }
}
