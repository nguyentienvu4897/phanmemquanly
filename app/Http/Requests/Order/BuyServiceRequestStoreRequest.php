<?php

namespace App\Http\Requests\Order;
use App\Http\Requests\BaseRequest;
use App\Model\Sale\BuyServiceRequest;
use App\Model\Sale\DeviceError;
use Illuminate\Validation\Rule;


class BuyServiceRequestStoreRequest extends BaseRequest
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
            'note' => 'required',
            'status' => 'required',
            'details' => 'required|array',
            'details.*.cost_id' => 'required|numeric',
            'details.*.qty' => 'required|numeric',
            'details.*.price' => 'required|numeric',
            'details.*.amount' => 'required|numeric',

        ];

        if ($this->id) {
            $object = BuyServiceRequest::query()->find($this->id);
            if (!$object->attachments) {
                $rules['attachments'] = 'required';
                $rules['attachments.*'] = 'required|file|mimes:pdf,jpg,jpeg,png,docx,doc,xls,xlsx,zip|max:10240';
            }
        } else {
            //.pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip
            $rules['attachments'] = 'required';
            $rules['attachments.*'] = 'required|file|mimes:pdf,jpg,jpeg,png,docx,doc,xls,xlsx,zip|max:10240';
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
