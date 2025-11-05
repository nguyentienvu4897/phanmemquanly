<?php

namespace App\Http\Requests\Sale\Firm\Order;

use App\Http\Requests\BaseRequest;

class ZTPrincipleOrderUpdateRequest extends BaseRequest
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
            'parent_contract_id' => 'required|exists:firm_contracts,id',

            'status' => 'required|in:1,2',
            'has_invoice' => 'required|in:0,1',

            'delivery_cost' => 'nullable|numeric|min:0|max:999999999999',
            'delivery_vat_percent' => 'nullable|numeric|min:0|max:100',
            'delivery_vat' => 'nullable|numeric|min:0|max:999999999999',

            'tabs' => 'required|array|min:1',
            'tabs.*.vat_percent' => 'nullable|numeric|min:0|max:100',

            'tabs.*.products' => 'required_if:tabs.*.tab_combo_product,=,0|array|min:0',
            'tabs.*.products.*.product_id' => 'required|exists:products,id',
            'tabs.*.products.*.unit_id' => 'required|exists:units,id',
            'tabs.*.products.*.quantity' => 'required|numeric|min:0|max:999999',

            'groups' => 'required|array|min:1',
            'groups.*.vat_percent' => 'nullable|numeric|min:0|max:100',

            'groups.*.products' => 'required|array|min:1',
            'groups.*.products.*.product_id' => 'required_without:groups.*.products.*.tmp_product_id|nullable|exists:products,id',
            'groups.*.products.*.unit_id' => 'required|exists:units,id',
            'groups.*.products.*.quantity' => 'required|numeric|min:0|max:999999'
        ];
  
        if (!$this->is_patient) {
            $rules['patient_name'] = 'required|string|max:50';
            $rules['patient_gender'] = 'required';
            $rules['patient_mobile'] = 'required|digits_between:10,11';
            $rules['patient_address'] = 'nullable|string|max:255';
            $rules['patient_birthday'] = 'nullable|date|before:today';
            $rules['job_application_file'] = 'nullable|array|min:1';
            $rules['job_application_file.*'] = 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar,csv,xls,xlsx|max:30240';
            $rules['patient_order_date'] = 'required';
            $rules['patient_delivery_date'] = 'required';
            $rules['patient_note'] = 'nullable|string|max:255';
            $rules['archListI'] = [
                'nullable',
                function ($attribute, $value, $fail) {
                    $flg = false;

                    foreach($this->archListI as $i) {
                        if ($i['product_id']) {
                            $flg = true;
                        }
                    }

                    foreach($this->archListII as $i) {
                        if ($i['product_id']) {
                            $flg = true;
                        }
                    }
                   if ($flg === false) {
                        $fail('Vui lòng chọn sản phẩm vị trí răng cần làm.');
                   }
                },
                
            ];
        } else {
            $rules['patient_name'] = 'nullable|string|max:50';
            $rules['patient_mobile'] = 'nullable|digits_between:10,11';
            $rules['patient_address'] = 'nullable|string|max:255';
            $rules['patient_birthday'] = 'nullable|date|before:today';
            $rules['job_application_file'] = 'nullable|array|min:1';
            $rules['job_application_file.*'] = 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar,csv,xls,xlsx|max:30240';
            $rules['patient_note'] = 'nullable|string|max:255';
        }
        return $rules;
    }

    protected function prepareForValidation()
    {
        // Thay đổi dữ liệu trước khi chúng được xử lý bởi rules
        $this->merge([
            'department_main' => json_decode($this->input('department_main'), true),
            'tabs' => json_decode($this->input('tabs'), true),
            'groups' => json_decode($this->input('groups'), true),
        ]);
    }

     /**
     * @return string[]
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Chưa nhập mã đơn hàng nguyên tắc.',
            'tabs.*.products.*.price.not_in' => 'Hàng có giá thay đổi.',
            'patient_mobile.digits_between' => 'Nhập số điện thoại trong khoảng 10 đến 11 số.',
        ];
    }
}
