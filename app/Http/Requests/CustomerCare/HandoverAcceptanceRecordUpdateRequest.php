<?php

namespace App\Http\Requests\CustomerCare;

use App\Http\Requests\BaseRequest;

use App\Model\Customers\HandoverAcceptanceRecord;

use App\Product;
use Illuminate\Contracts\Validation\Validator;

use App\Model\Product\Group;
use Illuminate\Validation\Rule;

class HandoverAcceptanceRecordUpdateRequest extends BaseRequest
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
            'handover_phone' => 'nullable|regex:/^([0-9\s\-\+\(\)]*)$/',
            'products.*.qty' => 'nullable|numeric|min:0|max:999999',
            'technical_staff_id' => 'required|exists:employees,id',
//            'attachments' => 'required_if:status,=,2|array|min:1',
            'attachments' => [
                Rule::requiredIf(function() {
                    return empty($this->request->get('old_attachments')) && $this->status == 2;
                }),
                'array',
                'min:1'
            ],
            'attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'products.*.serials' => 'nullable|array',
            'products.*.serials.*.handover_date' => 'required'

        ];
    }

    public function withValidator(Validator $validator) {
        $validator->sometimes('date', ["required"]
        , function ($input) {
            return !empty($input['status']) && $input['status'] == HandoverAcceptanceRecord::DUYET;
        });
        $validator->after(function ($validator) {
            $data = $validator->getData();
            if(!empty($data['products'])) {
                $products = $data['products'];
                foreach($products as $key => $product) {
                    $serial_count = 0;
                    if(!empty($product['serials'])) {
                        // bat buoc nhap serial voi cac nhom bat buoc
                        $serials = $product['serials'];
                        $serial_count = count($serials);
                        if (!empty($product['group_id'])) {
                            $group = Group::findOrFail($product['group_id']);
                            foreach($serials as $key_s => $serial) {
                                if($group->must_serial && empty($serial['serial'])) {
                                    $validator->errors()->add("products.{$key}.serials.{$key_s}.serial", 'Bắt buộc nhập');
                                }

                                if($serial['root_guarantee_day'] != $serial['guarantee_day'] && empty($serial['note'])) {
                                    $validator->errors()->add("products.{$key}.serials.{$key_s}.note", 'Bắt buộc nhập');
                                }
                            }
                        }
                    }

                    $total_exported_qty = !empty($product['total_exported_qty']) ? (int) $product['total_exported_qty'] : 0;
                    $qty = !empty($product['qty']) ? (int) $product['qty'] : 0;

                    if( $qty > $total_exported_qty) {
                        $validator->errors()->add("products.{$key}.qty", 'Không hợp lệ');
                    }

                    $product_ = Product::query()->find($product['product_id']);
                    $group = Group::find($product_->group_id);

                    if($group->must_serial) {
                        if($serial_count != $qty) {
                            $validator->errors()->add("products.{$key}.qty", 'Không hợp lệ');
                        }
                    }

                    if($data['status'] == HandoverAcceptanceRecord::DUYET && $qty != $total_exported_qty) {
                        $validator->errors()->add("products.{$key}.qty", 'Không hợp lệ');
                    }
                }
            }
        });
    }

    public function messages()
    {
        return [
            'contractable_id.required' => 'Bắt buộc phải chọn 1 hợp đồng',
            'date.required' => 'Bắt buộc nhập',
            'technical_staff_id.required' => 'Bắt buộc nhập',
            'attachments.required_if' => 'Bắt buộc nhập',
            'products.*.numeric' => 'Không hợp lệ',
            'products.*.min' => 'Không hợp lệ',
            'products.*.max' => 'Không hợp lệ',
            'products.*.serials.*.serial' => 'Không hợp lệ',
            'products.*.serials.*.handover_date' => 'Không hợp lệ',
        ];
    }
}
