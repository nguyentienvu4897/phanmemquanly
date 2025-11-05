<?php

namespace App\Http\Requests\Assign\PaymentProfile;

use App\Http\Requests\BaseRequest;

class PaymentProfileStoreRequest extends BaseRequest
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
            // 'customer_id' => 'required',
            'business_type' => 'required',
            // 'contract_id' => 'required',
//            'customer_place' => 'required',
            // 'job_note' => 'required',
            // 'from_time'    => 'required',
            // 'to_time'      => 'required|after_or_equal:from_time',
            // 'time_to_go' => 'required',
            // 'start_at' => 'required',
            // 'timekeeping_begin_day' => 'required',
            'employees' => 'required|array',
            'employees.*.details' => 'required|array',
            'employees.*.details.*.road_id' => 'required_if:employees.*.details.*.is_road_enter,0|nullable',
            'employees.*.details.*.road_name' => 'required_if:employees.*.details.*.is_road_enter,1|nullable',
            'employees.*.details.*.type_car' => 'required',
            'employees.*.details.*.transport_type_id' => 'required_if:employees.*.details.*.is_road_enter,false|nullable',
            'employees.*.details.*.km' => 'numeric',
            'employees.*.details.*.norm_fuel' => 'numeric',
            'employees.*.details.*.ticket_price' => 'numeric',
            'other_costs' => 'nullable|array',
            'other_costs.*.cost_name' => 'required',
            'other_costs.*.value' => 'required|numeric',
//            'other_costs.*.approved_value' => 'required|numeric',
        ];
    }

    public function messages()
    {
        return [
        ];
    }
}
