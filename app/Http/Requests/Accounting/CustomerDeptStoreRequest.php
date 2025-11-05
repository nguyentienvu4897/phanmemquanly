<?php

namespace App\Http\Requests\Accounting;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class CustomerDeptStoreRequest extends BaseRequest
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
            'customer_id' => 'required|exists:customers,id',
            'dept_value' => 'required|numeric',
            'account_id' => 'required|exists:accounts,id',
            'indenture_id' => 'nullable|exists:indentures,id',
            'type' => 'required|in:1,2'
        ];
    }

    public function messages()
    {
        return [
            'customer_id.required' => 'Bắt buộc phải nhập',
            'customer_id.exists' => 'Khách hàng không tồn tại',
            'dept_value.required' => 'Bắt buộc phải nhập',
            'dept_value.numeric' => 'Phải là số',
            'account_id.required' => 'Bắt buộc chọn',
            'account_id.exists' => 'Không tồn tại',
            'indenture_id.exists' => 'Không tồn tại',
            'type.required' => 'Bắt buộc chọn',
            'type.in' => 'Không đúng định dạng'
        ];
    }
}
