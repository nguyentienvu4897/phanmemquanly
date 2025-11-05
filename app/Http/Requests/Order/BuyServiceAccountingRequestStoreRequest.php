<?php

namespace App\Http\Requests\Order;
use App\Http\Requests\BaseRequest;
use App\Model\Sale\BuyServiceAccountingRequest;
use App\Model\Sale\BuyServiceRequest;
use App\Model\Sale\DeviceError;
use Illuminate\Validation\Rule;


class BuyServiceAccountingRequestStoreRequest extends BaseRequest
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
        if ($this->type == 1) {
            $rules =  [
                'status' => 'required|numeric|in:1,2',
                'type' => 'required|numeric',
                'has_vat' => 'required|numeric',
                'insurance_principle_form_code' => 'required',
                'buy_contract2_code' => 'required',
            ];
        } else {
            $rules = [
                'type' => 'required|numeric',
                'status' => 'required',
                'buy_service_contract_id' => 'required|numeric',
                'supplier_id' => 'required|numeric',
                'has_vat' => 'required|numeric',
                'details' => 'required|array',
                'details.*.cost_id' => 'required|numeric',
                'details.*.qty' => 'required|numeric',
                'details.*.price' => 'required|numeric',
                'details.*.amount' => 'required|numeric',
                'details.*.requests' => 'required|array',
                'details.*.requests.*.qty' => 'required',
                'details.*.requests.*.buy_service_request_id' => 'required',
                'details.*.requests.*.buy_service_request_detail_id' => 'required',
            ];
        }

        if ($this->id) {
            $object = BuyServiceAccountingRequest::query()->find($this->id);
            if (!$object->attachments) {
                $rules['attachments'] = 'required_if:has_vat,1';
                $rules['attachments.*'] = 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg,zip|max:10240';
            }
        } else {
            $rules['attachments'] = 'required_if:has_vat,1';
            $rules['attachments.*'] = 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg,zip|max:10240';
        }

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
