<?php

namespace App\Http\Requests;


/**
 * Truck API Request
 *
 * Class BillAssignRequest
 * @package Modules\Api\Http\Requests
 */
class BillAssignRequest extends BaseRequest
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
            'deadline' => 'required',
            'job' => 'required',
            'employee_id' => 'required|exists:employees,id'
        ];
    }

}
