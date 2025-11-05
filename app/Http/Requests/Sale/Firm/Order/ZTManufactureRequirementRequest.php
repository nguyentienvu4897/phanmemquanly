<?php

namespace App\Http\Requests\Sale\Firm\Order;

use App\Http\Requests\BaseRequest;

class ZTManufactureRequirementRequest extends BaseRequest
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
            'design_requirement_id' => 'required',
            'supplier_id' => 'required|exists:customers,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.price' => 'required|numeric|min:1|max:999999999999',
            'set_time' => 'required|date_format:H:i d/m/Y|after_or_equal:now',
            'sample_received' => 'required|date_format:H:i d/m/Y|after_or_equal:now',
            'completed_received' => 'required|date_format:H:i d/m/Y|after_or_equal:now',
            'request' => 'required',
        ];
        return $rules;
    }
}
