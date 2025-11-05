<?php

namespace App\Http\Requests;


/**
 * Class UpdatePayLoadRoadsRequest
 * @package Modules\Api\Http\Requests
 * @property-read $payload_roads
 */
class UpdatePayLoadRoadsRequest extends BaseRequest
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
            'payload_roads' => 'required|array',
            'payload_roads.*.parent_id' => 'required|exists:delivery_cost_summary_quotation_vehicle_payloads,id',
            'payload_roads.*.road_id' => 'required|exists:roads,id',
            'payload_roads.*.cost' => 'required|min:0'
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
            'payload_roads.*.parent_id.required' => 'Bắt buộc phải nhập',
            'payload_roads.*.road_id.required' => 'Bắt buộc phải nhập',
            'payload_roads.*.cost.required' => 'Bắt buộc phải nhập'
        ];
    }

}
