<?php

namespace App\Http\Requests;

use App\Model\Common\Serial;

/**
 * Truck API Request
 *
 * Class WarrantyStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $products
 */
class AssignOtherRequestStoreRequest extends BaseRequest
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
        $rules = [
            'firm_contract_id' => 'nullable|exists:firm_contracts,id',
            'date_expected' => 'required',
            'customer_id' => 'required|exists:customers,id',
            'customer_name' => 'required',
            'customer_address' => 'required',
            'customer_contact_name' => 'required',
            'status' => 'required|in:1,3',
            'delivery_place' => 'required|string',
            'department_reception_id' => 'required',

            'details' => 'required|array',
            'details.*.cost_id' => 'required',
            'details.*.need' => 'required',

        ];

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

        ];
    }

}
