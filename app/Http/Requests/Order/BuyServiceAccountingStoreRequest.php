<?php

namespace App\Http\Requests\Order;
use App\Http\Requests\BaseRequest;
use App\Model\Accounting\AccountDetail;
use App\Model\Sale\BuyServiceAccounting;
use App\Model\Sale\BuyServiceAccountingRequest;
use App\Model\Sale\BuyServiceRequest;
use App\Model\Sale\DeviceError;
use Illuminate\Validation\Rule;


class BuyServiceAccountingStoreRequest extends BaseRequest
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
            $rules = [
                'type' => 'required|numeric',
                'status' => 'required',
                'buy_service_accounting_request_id' => 'required|numeric',
                'buy_service_accounting_request_code' => 'required|string',
                'insurance_principle_form_code' => 'required',
                'buy_contract2_code' => 'required',
                'supplier_id' => 'required|numeric',
                'supplier_name' => 'required|string',
                'has_vat' => 'required|numeric',
                'account_has' => 'required|numeric',
                'account_debt' => 'required|numeric',
            ];

        } else {
            $rules = [
                'type' => 'required|numeric',
                'status' => 'required',
                'buy_service_accounting_request_id' => 'required|numeric',
                'buy_service_accounting_request_code' => 'required|string',
                'buy_service_contract_id' => 'required|numeric',
                'buy_service_contract_code' => 'required|string',
                'supplier_id' => 'required|numeric',
                'supplier_name' => 'required|string',
                'has_vat' => 'required|numeric',
                'account_has' => 'required|numeric',
                'account_debt' => 'required|numeric',
                'details' => 'required|array',
                'details.*.cost_id' => 'required|numeric',
                'details.*.qty' => 'required|numeric',
                'details.*.price' => 'required|numeric',
                'details.*.amount' => 'required|numeric',
                'details.*.requests.*.buy_service_request_id' => 'required',
                'details.*.requests.*.buy_service_request_detail_id' => 'required',
                'details.*.requests.*.buy_service_accounting_request_detail_request_id' => 'required',
            ];

            if ($this->account_debt) {
                $ids_154 = AccountDetail::getAccountChild(154, true);
                if (in_array($this->account_debt, $ids_154)) {
                    $rules['details.*.work_id'] = 'required|numeric';
                }
                $ids_642 = AccountDetail::getAccountChild(642, true);
                if (in_array($this->account_debt, $ids_642)) {
                    $rules['details.*.cost_debt_id'] = 'required|numeric';
                }
            }
        }

        if ($this->id) {
            $object = BuyServiceAccounting::query()->find($this->id);
            if (!$object->attachments) {
                $rules['attachments'] = 'required_if:has_vat,1';
                $rules['attachments.*'] = 'required|file|mimes:pdf,jpg,jpeg,png,docx|max:10240';
            }
        } else {
            $buy_service_accounting_request = BuyServiceAccountingRequest::query()->find($this->buy_service_accounting_request_id);
            if (!$buy_service_accounting_request->attachments) {
                $rules['attachments'] = 'required_if:has_vat,1';
                $rules['attachments.*'] = 'required|file|mimes:pdf,jpg,jpeg,png,docx|max:10240';
            }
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
