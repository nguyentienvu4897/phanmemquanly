<?php

namespace App\Http\Requests\Sale;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\BaseRequest;
use App\Model\Sale\DeviceError;
use Illuminate\Validation\Rule;

class DeviceErrorUpdateRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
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
        $type = $this->get('type');
        $rules =  [
            'name' => [
                'required',
                Rule::unique('device_errors')->where(function ($query) use ($type) {
                    return $query->where('type', $type);
                })->ignore($this->id),
            ],
            'type' => 'required|in:1,2,3,4,5,6',
            'recipe_work_norm' => 'required',
            'products' => 'required|array',
            'discount_rate' => 'required',
            'benefit_coefficient' => 'required|numeric|min:0|not_in:0'
        ];

        // $type = $this->get('type');
        // $costs = $this->get('costs');
        // $productReplacements = $this->get('productReplacements');
        // if($type == DeviceError::DA_XAC_DINH) {
        //     $rules['name'] = 'required|unique:device_errors,name,'.$this->route('id');
        // }
        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'benefit_coefficient.not_in' => 'Nhập hệ số lớn hơn 0',
            // 'productReplacements.required' => 'Vui lòng chọn một dịch vụ hoặc một vật tư thay thế',
            // 'costs.required' => 'Vui lòng chọn một dịch vụ hoặc một vật tư thay thế',
        ];
    }
}
