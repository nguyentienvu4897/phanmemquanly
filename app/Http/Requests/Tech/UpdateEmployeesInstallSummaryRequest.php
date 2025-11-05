<?php

namespace App\Http\Requests\Tech;
use App\Http\Requests\BaseRequest;

class UpdateEmployeesInstallSummaryRequest extends BaseRequest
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
            'employees' => 'required|array|min:1',
            'employees.*.employee_id' => 'required|exists:employees,id',
            'employees.*.roads' => 'nullable|array|min:0',
            'employees.*.roads.*.road_id' => 'required_if:employees.*.roads.*.manual_input,false|nullable|exists:roads,id',
            'employees.*.roads.*.road_name' => 'required_if:employees.*.roads.*.manual_input,true|nullable',
            'employees.*.roads.*.transport_type_id' => 'required|exists:transport_types,id',
            'employees.*.roads.*.start_time' => 'nullable|date',
            'employees.*.roads.*.end_time' => 'nullable|date',
            'employees.*.roads.*.real_price' => 'required|numeric|min:0',
            'employees.*.roads.*.hour' => 'nullable|numeric|min:0',
            'employees.*.roads.*.ticket_price' => 'nullable|numeric|min:0',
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

        ];
    }

}
