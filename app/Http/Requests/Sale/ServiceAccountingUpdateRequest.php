<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class ServiceAccountingUpdateRequest extends BaseRequest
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
            'status' => 'required|in:1,2',
            'items' => 'required_without:revenue_costs|array',
            'items.*.service_accounting_request_item_id' => 'nullable|exists:service_accounting_request_items,id',
            'revenue_costs' => 'required_without:items|array',
            'revenue_costs.*.service_accounting_request_cost_id' => 'required|exists:service_accounting_request_costs,id',
        ];
    }

    public function messages()
    {
        return [
            'service_contract_id.required' => 'Chọn một hợp đồng',
            'status.numeric' => 'Bắt buộc nhập',
        ];
    }
}
