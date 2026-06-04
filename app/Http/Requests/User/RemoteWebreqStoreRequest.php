<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class RemoteWebreqStoreRequest extends FormRequest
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
          'remote_date' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
          'remote_date.*' => 'required|date|regex:/\A[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}\z/',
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
          'remote_date' => '在宅勤務日',
          'remote_date.*' => '在宅勤務日',
          'note' => '備考',
        ];
    }
    public function messages() {
      return [

      ];
    }
}
