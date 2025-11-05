<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HandOverWorkStoreRequest extends BaseRequest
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
        $rules = [
            'reason' => 'required',
            'date' => 'required',
            'details' => 'required|array|min:1',
            'details.*.contractable_id' => 'required',
            'details.*.objectable_id' => 'required',
            'details.*.method' => 'required',
            'details.*.employees' => 'required|array',
            'details.*.employees.*.receiver_id' => 'required_if:details.*.method,1',
            // 'details.*.employees.*.department_receiver_id' => 'required',
            'details.*.employees.*.employee_percent' => 'required',
            'details.*.employees.*.department_percent' => 'required',
        ];
        if (!$this->id) {
            $rules['attachments'] = 'required|array|min:1';
        }
        return $rules;
    }

    public function messages()
    {
        return [

        ];
    }
}
