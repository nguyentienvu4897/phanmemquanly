<?php

namespace App\Http\Requests;


class ApprovePrepickExtendRequest extends BaseRequest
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
            'products.*.new_expire_date' => 'required_if:products.*.need_extend,true|nullable|date|after:today',
        ];
    }

    public function messages()
    {
        return [
            'products.*.new_expire_date.required_if' => 'Bắt buộc phải nhập',
            'products.*.new_expire_date.date' => 'Không hợp lệ',
            'products.*.new_expire_date.after' => 'Phải nhập ngày tương lai',
        ];
    }
}
