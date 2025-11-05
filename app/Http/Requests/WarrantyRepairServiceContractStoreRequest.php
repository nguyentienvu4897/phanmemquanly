<?php

namespace App\Http\Requests;

use App\Model\Customers\WrServiceContract;
use Illuminate\Validation\Rule;

/**
 * Truck API Request
 *
 * Class WarrantyStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $products
 */
class WarrantyRepairServiceContractStoreRequest extends BaseRequest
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
        $text = 'HDDV';
        $code = $this->code;
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $department_code = $auth->info->department->code ?? '';
        $prefix_code = $text ."_". $company_code . '_' . $department_code . '_' . date('y') . '_';
        $code_generate = autoGenerateCode(4, $prefix_code, WrServiceContract::class) . '_' . $code;
        $check_code = isset($this->parent_id) ? $code : $code_generate;
        // $product_repairs = is_string($this->product_repairs) ? json_decode($this->product_repairs, true) : $this->product_repairs;
        $rules = [
            'parent_id' => 'nullable|exists:wr_service_contracts,id',
            // 'code' => 'required|unique:wr_service_contracts,code,'.$this->id,
            'code' => [
                'required',
                Rule::unique('wr_service_contracts', 'code')->where(function ($query) use ($check_code) {
                    return $query->where('code', $check_code);
                })->ignore($this->id),
            ],
            'warranty_repair_handle_request_id' => 'nullable',
            'warranty_repair_request_id' => 'nullable',
            'wr_service_quotation_id' => 'required|exists:wr_service_quotations,id',
            'customer_id' => 'required|exists:customers,id',
            'customer_name' => 'required',
            'customer_mobile' => 'nullable',
            'customer_address' => 'required',
            // 'customer_contact_id' => 'required',
            'customer_contact_name' => 'required',
            // 'customer_type' => 'required',
            'status' => 'required|in:1,2,3',
            'has_invoice' => 'required|in:0,1',
            'company_account_number' => 'required',
            'department_reception_id' => 'required|exists:departments,id',

            'customer_deputy_id' => [
                'required_if:customer_type,2',
            ],

            'signer_id' => 'required',
            'signer_role_id' => 'required',
            'template' => 'required',
            'contract_type' => 'required',

            'product_repairs' => 'nullable|array',
            'product_repairs.*.device_error_id' => 'required',
            'product_repairs.*.device_error_name' => 'required',
            'product_repairs.*.type' => 'required',
            'product_repairs.*.product_name' => 'required',
            'product_repairs.*.product_id' => 'required',
            'product_repairs.*.discount_cost' => 'required',
            'product_repairs.*.engineering_work' => 'required',
            'product_repairs.*.sell_engineering_work' => 'required',
            'product_repairs.*.total_cost' => 'required',
            'product_repairs.*.total_sell_engineering_work' => 'required',
            'product_repairs.*.engineering_work_qty' => 'required',

            'product_repairs.*.products' => 'nullable|array',
            'product_repairs.*.products.*.product_name' => 'required',
            'product_repairs.*.products.*.product_id' => 'required',
            'product_repairs.*.products.*.unit_name' => 'required',
            'product_repairs.*.products.*.unit_id' => 'required',
            'product_repairs.*.products.*.discount_cost' => 'required',
            'product_repairs.*.products.*.price' => 'required',
            'product_repairs.*.products.*.sell_price' => 'required',
            'product_repairs.*.products.*.total_cost' => 'required',
            'product_repairs.*.products.*.total_sell_price' => 'required',
            'product_repairs.*.products.*.quantity' => 'required',

            'product_repairs.*.services' => 'nullable|array',
            'product_repairs.*.services.*.cost_name' => 'required',
            'product_repairs.*.services.*.discount_cost' => 'required',
            'product_repairs.*.services.*.price' => 'required',
            'product_repairs.*.services.*.sell_price' => 'required',
            'product_repairs.*.services.*.total_cost' => 'required',
            'product_repairs.*.services.*.total_sell_price' => 'required',
            'product_repairs.*.services.*.quantity' => 'required',

            'extend_products' => 'nullable|array',
            'extend_products.*.product_id' => 'required',
            'extend_products.*.product_name' => 'required',
            'extend_products.*.type' => 'required',

            'extend_products.*.services.*.level_id' => 'required',
            'extend_products.*.services.*.service_id' => 'required',
            'extend_products.*.services.*.service_name' => 'required',
            'extend_products.*.services.*.level_name' => 'required',
            'extend_products.*.services.*.quantity' => 'required',
            'extend_products.*.services.*.price' => 'required',
            'extend_products.*.services.*.total_sell_price' => 'required',
            'extend_products.*.services.*.total_price' => 'required',
            'extend_products.*.services.*.discount_cost' => 'required',

            'extend_products.*.services.*.products.*.product_id' => 'required',
            'extend_products.*.services.*.products.*.unit_id' => 'required',
            'extend_products.*.services.*.products.*.qty' => 'required',
            'extend_products.*.services.*.products.*.discount_cost' => 'required',
            'extend_products.*.services.*.products.*.price' => 'required',
            'extend_products.*.services.*.products.*.total_price' => 'required',

            'costs' => 'nullable|array',
            'costs.*.price' => 'required',
            'costs.*.not_free_price' => 'required',
            'costs.*.repair_price' => 'required',
            'costs.*.total_price' => 'required',

            'merchandises' => 'nullable|array',
            'merchandises.*.product_id' => 'required|exists:products,id',
            'merchandises.*.qty' => 'required',
            'merchandises.*.price' => 'required',

            'payments' => 'nullable|array',
            'payments.*.percent' => 'required',
            'payments.*.amount' => 'required',

            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];

        // if (isset($product_repairs) && count($product_repairs) > 0) {
        //     foreach ($product_repairs as $key => $product_repair) {
        //         if ($product_repair['device_error_id'] === '') {
        //             $rules['product_repairs.' . $key . '.device_error_id'] = 'required';
        //         }
        //         if ($product_repair['device_error_name'] === '') {
        //             $rules['product_repairs.' . $key . '.device_error_name'] = 'required';
        //         }
        //         if ($product_repair['type'] === '') {
        //             $rules['product_repairs.' . $key . '.type'] = 'required';
        //         }
        //         if ($product_repair['product_name'] === '') {
        //             $rules['product_repairs.' . $key . '.product_name'] = 'required';
        //         }
        //         if ($product_repair['product_id'] === '') {
        //             $rules['product_repairs.' . $key . '.product_id'] = 'required';
        //         }
        //         if ($product_repair['discount_cost'] === '') {
        //             $rules['product_repairs.' . $key . '.discount_cost'] = 'required';
        //         }
        //         if ($product_repair['engineering_work'] === '') {
        //             $rules['product_repairs.' . $key . '.engineering_work'] = 'required';
        //         }
        //         if ($product_repair['sell_engineering_work'] === '') {
        //             $rules['product_repairs.' . $key . '.sell_engineering_work'] = 'required';
        //         }
        //         if ($product_repair['total_cost'] === '') {
        //             $rules['product_repairs.' . $key . '.total_cost'] = 'required';
        //         }
        //         if ($product_repair['total_sell_engineering_work'] === '') {
        //             $rules['product_repairs.' . $key . '.total_sell_engineering_work'] = 'required';
        //         }
        //         if ($product_repair['engineering_work_qty'] === '') {
        //             $rules['product_repairs.' . $key . '.engineering_work_qty'] = 'required';
        //         }
        //         if (isset($product_repair['products'])) {
        //             foreach ($product_repair['products'] as $proKey => $product) {
        //                 if ($product['product_id'] === '') {
        //                     $rules['product_repairs.' . $key . '.products.' . $proKey . '.product_id'] = 'required';
        //                 }
        //                 if ($product['product_name'] === '') {
        //                     $rules['product_repairs.' . $key . '.products.' . $proKey . '.product_name'] = 'required';
        //                 }
        //                 if ($product['unit_id'] === '') {
        //                     $rules['product_repairs.' . $key . '.products.' . $proKey . '.unit_id'] = 'required';
        //                 }
        //                 if ($product['unit_name'] === '') {
        //                     $rules['product_repairs.' . $key . '.products.' . $proKey . '.unit_name'] = 'required';
        //                 }
        //                 if ($product['quantity'] === '') {
        //                     $rules['product_repairs.' . $key . '.products.' . $proKey . '.quantity'] = 'required';
        //                 }
        //                 if ($product['discount_cost'] === '') {
        //                     $rules['product_repairs.' . $key . '.products.' . $proKey . '.discount_cost'] = 'required';
        //                 }
        //                 if ($product['price'] === '') {
        //                     $rules['product_repairs.' . $key . '.products.' . $proKey . '.price'] = 'required';
        //                 }
        //                 if ($product['sell_price'] === '') {
        //                     $rules['product_repairs.' . $key . '.products.' . $proKey . '.sell_price'] = 'required';
        //                 }
        //                 if ($product['total_sell_price'] === '') {
        //                     $rules['product_repairs.' . $key . '.products.' . $proKey . '.total_sell_price'] = 'required';
        //                 }
        //                 if ($product['total_cost'] === '') {
        //                     $rules['product_repairs.' . $key . '.products.' . $proKey . '.total_cost'] = 'required';
        //                 }
        //             }
        //         }
        //         if (isset($product_repair['services'])) {
        //             foreach ($product_repair['services'] as $serKey => $service) {
        //                 if ($service['cost_name'] === '') {
        //                     $rules['product_repairs.' . $key . '.services.' . $serKey . '.cost_name'] = 'required';
        //                 }
        //                 if ($service['discount_cost'] === '') {
        //                     $rules['product_repairs.' . $key . '.services.' . $serKey . '.discount_cost'] = 'required';
        //                 }
        //                 if ($service['price'] === '') {
        //                     $rules['product_repairs.' . $key . '.services.' . $serKey . '.price'] = 'required';
        //                 }
        //                 if ($service['sell_price'] === '') {
        //                     $rules['product_repairs.' . $key . '.services.' . $serKey . '.sell_price'] = 'required';
        //                 }
        //                 if ($service['total_cost'] === '') {
        //                     $rules['product_repairs.' . $key . '.services.' . $serKey . '.total_cost'] = 'required';
        //                 }
        //                 if ($service['total_sell_price'] === '') {
        //                     $rules['product_repairs.' . $key . '.services.' . $serKey . '.total_sell_price'] = 'required';
        //                 }
        //                 if ($service['quantity'] === '') {
        //                     $rules['product_repairs.' . $key . '.services.' . $serKey . '.quantity'] = 'required';
        //                 }
        //             }
        //         }
        //     }
        // }
        return $rules;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'product_repairs' => $this->has('product_repairs') && is_string($this->product_repairs) ? json_decode($this->product_repairs, true) : $this->product_repairs,
        ]);
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'attachments.*.max' => 'File đính kèm không được quá 13 MB.',
            'attachments.*.mimes' => 'File đính kèm phải là file PDF, PNG, JPG, DOCX, DOC, XLS, XLSX, JPEG.',
            'attachments.*.required' => 'Bắt buộc phải đính kèm.',
        ];
    }



}
