<?php

namespace App\Http\Requests\Accounting;

use App\Http\Requests\BaseRequest;

/**
 * @property $customer_id
 * @property array $items
 */
class DeclareDeptSupplierUpdateRequest extends BaseRequest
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
            'supplier_id' => 'required|exists:customers,id',
            'items' => 'required|array',
            'items.*.account_id' => 'required|exists:accounts,id',
            'items.*.type_dept' => 'required|in:1,2',
            'items.*.dept_value' => 'required|numeric|min:1',
            'items.*.currency_id' => 'required|numeric',
            'items.*.exchange_rate' => 'required|numeric|min:1',
        ];
    }

    public function messages()
    {
        return [
            'supplier_id.required' => 'Bắt buộc phải nhập',
            'supplier_id.exists' => 'Nhà cung cấp không tồn tại',
            'items.required' => 'Phải chọn ít nhất một hợp đồng',
            'items.*.contract_id.required' => 'Bắt buộc chọn một tài khoản',
            'items.*.dept_value.required' => 'Bắt buộc phải nhập',
            'items.*.dept_value.min' => 'Giá trị không hợp lệ',
        ];
    }
}
