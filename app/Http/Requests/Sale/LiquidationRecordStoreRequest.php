<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;

class LiquidationRecordStoreRequest extends BaseRequest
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
            'contractable_id' => 'required',
            'contractable_type' => 'required',
            'note' => 'nullable',
            'print_template' => 'required',
            'print_template_id' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'contractable_id.required' => 'Bắt buộc phải chọn 1 hợp đồng',
            'print_template_id.required' => 'Bắt buộc nhập',
            'print_template.required' => 'Bắt buộc nhập'
        ];
    }
}
