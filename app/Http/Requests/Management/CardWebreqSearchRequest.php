<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class CardWebreqSearchRequest extends FormRequest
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
          'employee' => 'nullable|numeric',
          'receipt_date1' => 'nullable|date',
          'receipt_date2' => 'nullable|date|after_or_equal:receipt_date1',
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
            'employee' => '社員',
            'receipt_date1' => '受取希望日',
            'receipt_date2' => '受取希望日',
        ];
    }
}
