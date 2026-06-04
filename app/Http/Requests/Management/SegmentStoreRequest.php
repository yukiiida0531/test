<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class SegmentStoreRequest extends FormRequest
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
            'segment_id' => 'required|numeric|digits_between:1,11',
            'segment_name' => 'required|max:16',
            'segment_full_name' => 'required|max:32',
            'segment_order' => 'nullable|numeric|digits_between:1,11',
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
            'segment_id' => 'セグメントID',
            'segment_name' => 'セグメント名',
            'segment_full_name' => 'セグメント正式名',
            'segment_order' => '表示順',
          ];
    }
}
