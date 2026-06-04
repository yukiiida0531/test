<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;

class HolidayStoreRequest extends FormRequest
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
          'year' => 'required|numeric|between:2019,2050',
          'month' => 'required',
          'month.*' => 'bail|required_with:day.*|numeric|between:1,12',
          'day' => 'required',
          'day.*' => 'bail|required_with:month.*|numeric|between:1,31',
          'note.*' => 'nullable',
          'date.*' => 'bail|date|distinct',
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
          'year' => '年',
          'month' => '月',
          'month.*' => '月',
          'day' => '日',
          'day.*' => '日',
          'note' => '備考',
          'note.*' => '備考',
          'date.*' => '年月日',
        ];
    }

    public function getValidatorInstance()
    {
      if ($this->input('year') && $this->input('month.*') && $this->input('day.*')) {
        $dateList = [];
        foreach($this->input('month.*') as $index => $value) {
          $date = $this->input('year').'-'.$value.'-'.$this->input('day.'.$index);
          $dateList[] = $date;
        }
        $this->merge([
          'date' => $dateList,
        ]);
      }

      return parent::getValidatorInstance();
    }
}
