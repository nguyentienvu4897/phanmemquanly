<?php

namespace App\Http\Requests\Common;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArrangeDeliveryRequest extends BaseRequest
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
        $rules = [
            'type_name' => [
                'required',
                Rule::unique('arrange_goods')->where(function ($query) {
                    return $query->where('company_id', auth()->user()->info->company_id);
                })->ignore($this->id),
            ],
            'price' => 'required|numeric|min:0|not_in:0',
            'company_price' => 'required|numeric|min:0|not_in:0',
        ];

        return $rules;
    }
}
