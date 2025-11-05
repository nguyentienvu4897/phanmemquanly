<?php

namespace App\Http\Requests;

/**
 * @property $details
 */
class DeliveryRequestStoreRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * khach khong ro 10929
     * @return array
     */
    public function rules()
    {
        return [
            'contractable_id' => 'required',
            'objectable_id' => 'required',
            'details' => 'required|array',
        ];
    }

    public function messages()
    {
        return [

        ];
    }
}
