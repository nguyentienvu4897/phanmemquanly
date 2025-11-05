<?php

namespace App\Http\Requests\Tech;
use App\Http\Requests\BaseRequest;

class UpdateInstallSummaryRequest extends BaseRequest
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
            'install_plan_ids' => 'required|array|min:1',
            'install_plan_ids.*' => 'required|exists:install_plans,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.model_id' => 'required|exists:product_models,id',
            'products.*.product_name' => 'required',
            'products.*.code' => 'required',
            'products.*.model_name' => 'required',
            'products.*.unit_name' => 'required',
            'products.*.exported_qty' => 'required|numeric|min:1',
            'products.*.installed_qty' => 'required|numeric|min:0',
            'products.*.completed_qty' => 'required|numeric|min:0',
            'products.*.real_work_norm' => 'required|numeric|min:0',
            'products.*.real_work' => 'required|numeric|min:0',
            'products.*.checksheet_indexes' => 'nullable|array|min:0',
            'products.*.checksheet_indexes.*.checked_date' => 'nullable|date',
            'products.*.checksheet_indexes.*.product_attributes' => 'nullable',
            'products.*.checksheet_indexes.*.seri' => 'nullable',
            'products.*.checksheet_indexes.*.details' => 'required|array|min:1',
            'products.*.checksheet_indexes.*.details.*.content' => 'required',
            'products.*.checksheet_indexes.*.details.*.items' => 'required|array|min:1',
            'products.*.checksheet_indexes.*.details.*.items.*.content' => 'required',
            'products.*.checksheet_indexes.*.details.*.items.*.type' => 'required|in:1,2',
            'products.*.checksheet_indexes.*.details.*.items.*.value' => 'nullable',

            'install_accessories.*.product_id' => 'required|exists:products,id',
            'install_accessories.*.unit_id' => 'required|exists:units,id',
            'install_accessories.*.qty' => 'required|numeric|min:1',
            'install_accessories.*.buy_price' => 'nullable|numeric|min:0',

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

            'members.*.employee_id' => 'required|exists:employees,id',
			'members.*.work_coefficient' => 'required|numeric|min:0',
            'members.*.work_days' => 'nullable|numeric|min:0',
            'members.*.dates' => 'required|array|min:1',
            'members.*.dates.*.day' => 'required|date',
            'members.*.dates.*.work_day' => 'nullable|numeric|min:0',

            'other_costs' => 'nullable|array|min:0',
            'other_costs.*.created_date' => 'required|date',
            'other_costs.*.employee_id' => 'required|exists:employees,id',
            'other_costs.*.cost_id' => 'required|exists:costs,id',
            'other_costs.*.qty' => 'required|numeric|min:1',
            'other_costs.*.price' => 'required|numeric|min:1',
            'other_costs.*.attachments' => 'nullable|array|min:0',
            'other_costs.*.attachments.*' => 'required_without:other_costs.*.id|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:8000',

			'stays' => 'nullable|array|min:0',
            'stays.*.from_date' => 'required|date',
			'stays.*.to_date' => 'required|date|after_or_equal:stays.*.from_date',
            'stays.*.employee_id' => 'required|exists:employees,id',
            'stays.*.qty' => 'required|numeric|min:1',
			'stays.*.night_qty' => 'required|numeric|min:0',
            'stays.*.price' => 'required|numeric|min:1',
            'stays.*.attachments' => 'nullable|array|min:0',
            'stays.*.attachments.*' => 'required_without:stays.*.id|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:8000',

			'incurred_works' => 'nullable|array|min:0',
            'incurred_works.*.content' => 'required|max:255',
            'incurred_works.*.work' => 'required|numeric|min:0|not_in:0',
            'incurred_works.*.price' => 'required|numeric|min:1',
			'incurred_works.*.attachments' => 'nullable|array|min:0',
            'incurred_works.*.attachments.*' => 'required_without:incurred_works.*.id|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:8000',

            'status' => 'required|in:2,3'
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
