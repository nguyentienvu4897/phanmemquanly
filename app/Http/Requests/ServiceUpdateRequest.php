<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceUpdateRequest extends BaseRequest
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
            'name' => 'required|unique:services,name,' . $this->route('id'),
            'code' => 'required|unique:services,code,' . $this->route('id'),
            'sale_max_percent' => 'nullable|numeric|min:0|max:99',
            'company_id' => 'required|exists:companies,id',
            'product_groups' => 'nullable|array|min:0',
            'product_groups.*.product_id' => 'required|exists:products,id',
            'product_groups.*.group_id' => 'required|exists:groups,id',
            'status' => 'required|in:1,0',
            'coefficient_cost_price_service' => 'nullable|numeric|min:1|max:100',
            'maintains.*.quantity' => 'required|numeric',
            'maintains.*.unit_id' => 'required|numeric|exists:units,id',
            'maintains.*.name' => 'required',
            'maintains.*.levels' => 'array|required',
            'maintains.*.levels.*.note_maintenance_ids' => 'array|required',
            'maintains.*.levels.*.level_id' => 'required',
            'maintains.0.levels.*.quota_work' => 'required',
            'maintains.0.levels.*.key_word' => 'nullable',
            'maintains.*.levels.*.note_maintenance_ids.*' => 'numeric|exists:note_maintenances,id',
            'maintains.*.levels.*.level_id.*' => 'numeric|exists:levels,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Bắt buộc phải nhập',
            'name.unique' => 'Đã tồn tại',
            'code.required' => 'Bắt buộc phải nhập',
            'code.unique' => 'Đã tồn tại',
            'status.required' => 'Bắt buộc phải nhập',
            'coefficient_cost_price_service.numeric' => 'Phải là số',

            'maintains.*.quantity.required' => 'Bắt buộc phải nhập',
            'maintains.*.quantity.numeric' => 'Phải là số',
            'maintains.*.unit_id.required' => 'Bắt buộc phải nhập',
            'maintains.*.unit_id.numeric' => 'Phải là số',
            'maintains.*.unit_id.exists' => 'Không tồn tại',
            'maintains.*.name' => 'Bắt buộc phải nhập',
            'maintains.*.levels.array' => 'Phải là mảng',
            'maintains.*.levels.*.note_maintenance_ids.array' => 'Phải là mảng',
            'maintains.*.levels.*.note_maintenance_ids.*.numeric' => 'Phải là số',
            'maintains.*.levels.*.note_maintenance_ids.*.exists' => 'Không tồn tại',

            'maintains.*.levels.*.level_id.required' => 'Bắt buộc phải nhập',
            'maintains.0.levels.*.quota_work.required' => 'Bắt buộc phải nhập',
            'maintains.0.levels.*.key_word.required' => 'Bắt buộc phải nhập',
            'maintains.*.levels.*.level_id.*.numeric' => 'Phải là số',
            'maintains.*.levels.*.level_id.*.exists' => 'Không tồn tại'
        ];
    }
}
