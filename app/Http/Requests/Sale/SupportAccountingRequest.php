<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;

class SupportAccountingRequest extends BaseRequest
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
     *
     * @return array
     */
    public function rules()
    {
        return [
            'market_development_percent' => 'required|numeric|min:0|max:100',
            'market_development_cost' => 'required|numeric|min:0|max:999999999999',
            'commission_get_percent' => 'required|numeric|min:0|max:100',
            'commission_get' => 'required|numeric|min:0|max:999999999999',
            'total_commission_get' => 'required|numeric|min:0|max:999999999999',
            'tndn_tax' => 'required|numeric|min:0|max:100',
            'cptt_tax' => 'required|numeric|min:0|max:100',
            'valid_comment' => 'required'
        ];
    }
}
