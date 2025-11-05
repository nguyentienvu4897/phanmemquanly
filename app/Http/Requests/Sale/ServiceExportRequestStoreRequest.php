<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class ServiceExportRequestStoreRequest extends BaseRequest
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
            'status' => 'required|in:1,2',
            'items' => 'required_without:revenue_costs|array',
            'items.*.service_id' => 'nullable|exists:services,id',
            'items.*.service_level_id' => 'required|exists:service_levels,id',
            'items.*.qty' => 'required|numeric',
            'items.*.price' => 'required|numeric',
            'revenue_costs' => 'required_without:items|array',
            'revenue_costs.*.cost_id' => 'required|exists:costs,id',
            'revenue_costs.*.price' => 'required|numeric',
        ];
    }

    public function messages()
    {
        return [
            'contractable_id.required' => 'Chọn một hợp đồng',
            'contractable_type.required' => 'Chọn một hợp đồng',
            'status.numeric' => 'Bắt buộc nhập'
        ];
    }
}
