<?php

namespace App\Http\Requests\Accounting;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class BankBranchStoreRequest extends BaseRequest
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
            'bank_id' => 'required',
            'name' => [
                'required',
                'max:255',
                Rule::unique('bank_branches')->where(function ($query) {
                    return $query->where('province_id', $this->input('province_id'))
                        ->where('bank_id', $this->input('bank_id'));
                }),
            ],
            'province_id' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Bắt buộc phải nhập',
            'province_id.required' => 'Bắt buộc phải nhập',
            'name.unique' => 'Tên chi nhánh này đã tồn tại trong tỉnh đã chọn.'
        ];
    }
}
