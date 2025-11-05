<?php

namespace App\Http\Requests;


/**
 * Class UpdatePayLoadRoadsRequest
 * @package Modules\Api\Http\Requests
 * @property-read $extra_prices
 */
class UpdateExtraPriceRequest extends BaseRequest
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

    public function rules(): array
    {
        return [
            'delivery_cost_summary_id' => 'required|exists:delivery_cost_summaries,id',
            'extra_prices' => 'required|array',
            'extra_prices.*.parent_id' => 'required|exists:delivery_cost_summary_quotation_vehicles,id',
            'extra_prices.*.vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
            'extra_prices.*.extra_price' => 'required|min:0'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'extra_prices.*.parent_id.required' => 'Bắt buộc phải nhập',
            'extra_prices.*.vehicle_payload_id.required' => 'Bắt buộc phải nhập',
            'extra_prices.*.extra_price.required' => 'Bắt buộc phải nhập'
        ];
    }

}
