<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class SettingStoreRequest extends FormRequest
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
            'effective_start_date' => 'required|date',
            'effective_end_date' => 'required|date',
            'setting_key' => 'required',
            'key_name' => 'required',
            'setting_value' => 'required',
            'note' => 'nullable',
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
            'effective_start_date' => '適用開始日',
            'effective_end_date' => '適用終了日',
            'setting_key' => 'キー',
            'key_name' => 'キー名',
            'setting_value' => '設定値',
            'note' => '備考',
          ];
    }
}
