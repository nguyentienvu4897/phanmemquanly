<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;

class ValidApproveRequest extends BaseRequest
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
            'valid_date' => 'required|date',
            'valid_approve_document' => 'required|file|mimes:pdf'
        ];
    }

    public function messages()
    {
        return [
            'valid_date.required' => 'Bắt buộc phải nhập',
            'valid_date.date' => 'Không hợp lệ',
            'valid_approve_document.required' => 'Bắt buộc phải chọn',
            'valid_approve_document.file' => 'Không hợp lệ',
            'valid_approve_document.mimes' => 'Không hợp lệ',
        ];
    }
}
