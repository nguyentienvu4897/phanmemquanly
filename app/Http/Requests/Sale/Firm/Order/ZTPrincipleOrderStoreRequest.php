<?php

namespace App\Http\Requests\Sale\Firm\Order;

use App\Http\Requests\BaseRequest;
use App\Model\Product\ProductCompanyCoefficient;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Product;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class ZTPrincipleOrderStoreRequest extends BaseRequest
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
        $parent_contract_id = $this->parent_contract_id;
        $firm_contract = FirmContract::query()->find($parent_contract_id);
        $rules = [
            'code' => 'required|unique:firm_contracts,code',
            'parent_contract_id' => 'required|exists:firm_contracts,id',

            'status' => 'required|in:1,2',
            'has_invoice' => 'required|in:0,1',

            'delivery_cost' => 'nullable|numeric|min:0|max:999999999999',
            'delivery_vat_percent' => 'nullable|numeric|min:0|max:100',
            'delivery_vat' => 'nullable|numeric|min:0|max:999999999999',

            'tabs' => 'required|array|min:1',
            'tabs.*.vat_percent' => 'nullable|numeric|min:0|max:100',

            'tabs.*.products' => 'required_without:tabs.*.tab_combo_product|array|min:0',
            'tabs.*.products.*.product_id' => 'required|exists:products,id',
            'tabs.*.products.*.unit_id' => 'required|exists:units,id',
            'tabs.*.products.*.quantity' => 'required|numeric|min:0|max:999999',

            'groups' => 'required|array|min:1',
            'groups.*.vat_percent' => 'nullable|numeric|min:0|max:100',

            'groups.*.products' => 'required|array|min:1',
            'groups.*.products.*.product_id' => 'required_without:groups.*.products.*.tmp_product_id|nullable|exists:products,id',
            'groups.*.products.*.unit_id' => 'required|exists:units,id',
            'groups.*.products.*.quantity' => 'required|numeric|min:0|max:999999',
        ];
        if (isset($this->tabs)) {
            foreach ($this->tabs as $tIndex => $tab) {
                if (isset ($tab['products'])) {
                    foreach ($tab['products'] as $pIndex => $product) {

                        $product_id = $product['product_id'];
                        $unit_id = $product['unit_id'];
                        $current_price = Product::getPriceByUnitAndType($product_id, $unit_id, $firm_contract->price_type)->price;
                        $product_company_coefficient = ProductCompanyCoefficient::query()->where([
                            'product_id' => $product_id,
                            'company_id' => auth()->user()->info->company_id,
                        ])->first();

                        $coefficient = 1;
                        if($product_company_coefficient) $coefficient = $product_company_coefficient->coefficient;

                        $currentPrice = (($current_price * $coefficient) /1000) * 1000;

                        $value = $product['price'];

                        if($currentPrice != 1) {
                            if($currentPrice != $value) {
                                $currentPrice = round((($current_price * $coefficient) /1000)) * 1000;
                            }
                        }

                        if($product['quantity'] > 0 ) {
                            if ($currentPrice != $value) {
                                $rules['tabs.'.$tIndex.'.products.'.$pIndex.'.price'] = 'required|numeric|min:1|max:999999999999|not_in:'.$currentPrice;
                            } else {
                                $rules['tabs.'.$tIndex.'.products.'.$pIndex.'.price'] = 'required|numeric|min:1|max:999999999999';
                            }
                        }

                    }
                }

            }
        }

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

    /**
     * @param Validator $validator
     * @return void
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json(
            [
                'success' => false,
                'message' =>  $validator->errors()->first(),
                'errors' => $validator->errors()
            ]));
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
}
