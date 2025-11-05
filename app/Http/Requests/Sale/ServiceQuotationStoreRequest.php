<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;
use App\Model\Sale\Customer;
use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Contracts\Validation\Validator;

class ServiceQuotationStoreRequest extends BaseRequest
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
            'price_type' => 'required',
            'date_of_entering' => 'required|numeric|min:1|max:9999',
            'customer_contact_id' => 'required_if:customer_type,==,2',
            'customer_id' => 'required|exists:customers,id',
            'customer_address' => 'required',
            'customer_mobile' => 'nullable',
            'note' => 'nullable|max:255',
            'product_price' => 'required|numeric|min:0|max:999999999999',
            'work_price' => 'required|numeric|min:0|max:999999999999',
            'sum_cost' => 'required|numeric|min:0|max:999999999999',
            'total_price' => 'required|numeric|min:0|max:999999999999',
            'vat_percent' => 'nullable|numeric|min:0|max:99',
            'vat_cost' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'footer' => 'required',
            'delivery_cost' => 'nullable|numeric|min:0|max:999999999999',
            'delivery_place' => 'required|max:255',
            'delivery_place_id' => 'required|exists:delivery_places,id',
            'delivery_ward' => 'nullable|exists:wards,id',
            'items' => 'nullable|array|min:1',
            'items.*.service_id' => 'required|exists:services,id',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.service_level_id' => 'required|exists:service_levels,id',
            'items.*.qty' => 'required|numeric|min:1|max:999999',
            'items.*.base_workdays' => 'required|numeric|min:0|not_in:0|max:999999',
            'items.*.workdays' => 'required|numeric|min:0|not_in:0|max:999999',
            'items.*.price' => 'required|numeric|min:1|max:999999999',
            'items.*.products.*.unit_id' => 'required|exists:units,id',
            'items.*.products.*.price' => 'required|numeric|min:0|not_in:0',
            'items.*.products.*.qty' => 'required|numeric|min:0|max:999999999999',
            'items.*.products' => 'nullable|array|min:0',
            'quotation_products.*.unit_id' => 'required|exists:units,id',
            'quotation_products.*.price' => 'required|numeric|min:0|not_in:0',
            'quotation_products.*.qty' => 'required|numeric|min:0|max:999999999999',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999',
        ];

//        $delivery_cost_tmp = $this->get('delivery_cost_tmp');
//        if($delivery_cost_tmp) {
//            $rules['delivery_cost'] = "nullable|numeric|min:$delivery_cost_tmp|max:999999999999";
//        } else {
//            $rules['delivery_cost'] = "nullable|numeric|min:0|max:999999999999";
//        }

        return $rules;
    }

    public function withValidator(Validator $validator) {
        $validator->after(function ($validator) {
            $data = $validator->getData();
            $quotation_products = array_key_exists('quotation_products', $data) ? $data['quotation_products'] : [];
            if(array_key_exists('items', $data)) {
                $attributes = $data['items'];
                if(array_key_exists('customer_id', $data) && $data['customer_id']) {
                    $customer = Customer::find($data['customer_id']);
                    if($customer) {
                        // check hang hoa tan phat
                        foreach($attributes as $key => $value) {
                            if(array_key_exists('is_tp_product', $value) && $value['is_tp_product'] == 'true' && array_key_exists('product_id', $value)) {
                                $check = ProductExportRequest::checkCustomerProduct($customer->id, $value['product_id']);
                                if(!$check) $validator->errors()->add("items.{$key}.is_not_tp_product", 'HH không hợp lệ');
                            }
                        }
                    }
                }
                $all_products = [];
                foreach($attributes as $key => $value) {
                    $products = array_key_exists('products', $value) ? $value['products'] : [];
                    $all_products = array_merge($all_products, $products);
                    $item_price_1 = $value['total_price']/$value['qty'];
                    foreach($attributes as $key_2 => $value_2) {
                        $item_price_2 = $value_2['total_price']/$value_2['qty'];
                        if($value['service_id'] == $value_2['service_id'] && array_key_exists('service_level_id', $value) && $value['service_level_id'] == $value_2['service_level_id']){
                            if($item_price_1 != $item_price_2) {
                                $validator->errors()->add("items.{$key}.total_price", 'Không hợp lệ');
                            }
                        }
                    }
                }

                // check gia
                foreach($attributes as $key => $value) {
                    $products = array_key_exists('products', $value) ? $value['products'] : [];
                    foreach($products as $k_product_1 => $product_1) {
                        $product_1_price = $product_1['total_price']/$product_1['qty'];
                        foreach($all_products as $k_product_2 => $product_2) {
                            $product_2_price = $product_2['total_price']/$product_2['qty'];
                            if($product_1['product_id'] == $product_2['product_id'] && 
                                $product_1['unit_id'] == $product_2['unit_id']) {
                                    if($product_1_price != $product_2_price) {
                                        $validator->errors()->add("items.{$key}.products.{$k_product_1}.total_price", 'Không hợp lệ');
                                    }
                                } 
                        }
                        foreach($quotation_products as $k_product_3 => $quotation_product) {
                            $product_3_price = $quotation_product['total_price']/$quotation_product['qty'];
                            if($product_1['product_id'] == $quotation_product['product_id'] && 
                                $product_1['unit_id'] == $quotation_product['unit_id']) {
                                    if($product_1_price != $product_3_price) {
                                        $validator->errors()->add("items.{$key}.products.{$k_product_1}.total_price", 'Không hợp lệ');
                                        $validator->errors()->add("quotation_products.{$k_product_3}.total_price", 'Không hợp lệ');
                                    }
                                } 
                        }
                    }
                }
            }
        });
    }

    public function messages()
    {
        $messages = [
            'date_of_entering.required' => 'Bắt buộc phải nhập',
            'date_of_entering.numeric' => 'Không hợp lệ',
            'date_of_entering.min' => 'Phải lớn hơn 0',
            'date_of_entering.max' => 'Phải nhỏ hơn hoặc bằng 9999',
            'customer_contact_id.required' => 'Bắt buộc phải nhập',
            'customer_contact_id.exists' => 'Không hợp lệ',
            'customer_id.required' => 'Bắt buộc phải nhập',
            'customer_id.exists' => 'Không hợp lệ',
            'customer_address.required' => 'Bắt buộc phải nhập',
            'customer_mobile.regex' => 'Không hợp lệ',
            'note.max' => 'Tối đa 255 ký tự',
            'footer.required' => 'Bắt buộc phải nhập',
            'delivery_place.required' => 'Bắt buộc phải nhập',
            'delivery_place.max' => 'Nhập tối đa 255 ký tự',
            'delivery_place_id.required' => 'Bắt buộc phải nhập',
            'delivery_place_id.exists' => 'Không tồn tại trên hệ thống',

            'vat_cost.numeric' => 'Không hợp lệ',
            'vat_cost.min' => 'Lớn hơn hoặc bằng 0',
            'vat_cost.max' => 'Nhỏ hơn hoặc bằng 999999999999',

            'items.*.products.*.qty.numeric' => 'Không hợp lệ',
            'items.*.products.*.qty.min' => 'Phải lớn hơn 0',
            'items.*.products.*.qty.max' => 'Nhỏ hơn hoặc bằng 999999999999',
            'items.*.products.*.qty.required' => 'Bắt buộc nhập',
            'items.*.products.*.qty.not_in' => 'Phải lớn hơn 0',

            'vat_percent.numeric' => 'Không hợp lệ',
            'vat_percent.min' => 'Lớn hơn hoặc bằng 0',
            'vat_percent.max' => 'Nhỏ hơn hoặc bằng 99',

            'items.*.products.*.price.min' => 'Hàng hóa chưa có giá',
            'items.*.products.*.price.not_in' => 'Hàng hóa chưa có giá',
            'items.*.products.*.price.required' => 'Hàng hóa chưa có giá',

            'items.required' => 'Bắt buộc phải chọn',
            'items.min' => 'Bắt buộc phải chọn',

            'items.*.qty.min' => 'Bắt buộc phải nhập',
            'items.*.qty.required' => 'Bắt buộc phải nhập',

            'items.*.product_id.required' => 'Bắt buộc phải nhập',

            'items.*.price.min' => 'Chưa có giá',
            'items.*.price.required' => 'Chưa có giá',

            'quotation_products.*.qty.numeric' => 'Không hợp lệ',
            'quotation_products.*.qty.min' => 'Phải lớn hơn 0',
            'quotation_products.*.qty.max' => 'Nhỏ hơn hoặc bằng 999999999999',
            'quotation_products.*.qty.required' => 'Bắt buộc nhập',
            'quotation_products.*.qty.not_in' => 'Phải lớn hơn 0',

            'costs.*.cost_id.required' => 'Bắt buộc nhập',
            'costs.*.cost_id.distinct' => 'Đã bị trùng',
            'costs.*.value.required' => 'Bắt buộc nhập',
            'costs.*.value.numeric' => 'Không hợp lệ',
            'costs.*.value.min' => 'Không hợp lệ',
            'costs.*.value.max' => 'Không hợp lệ',

            'delivery_cost.numeric' => 'Không hợp lệ',
            'delivery_cost.max' => 'Nhỏ hơn hoặc bằng 999999999999',
            'delivery_cost.min' => 'Lớn hơn hoặc bằng 0',
        ];

//        if($this->get('delivery_cost_tmp')) {
//            $messages['delivery_cost.min'] = "Lớn hơn hoặc bằng ".number_format($this->get('delivery_cost_tmp'));
//        } else {
//            $messages['delivery_cost.min'] = "Lớn hơn hoặc bằng 0";
//        }

        return $messages;
    }
}
