<?php

namespace App\Http\Requests\Accounting;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class AccountStoreRequest extends BaseRequest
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
            'identify_number' => 'required|numeric|unique:accounts,identify_number,' . $this->id,
            'name' => 'required',
            'identify_number_parent' => 'required_unless:level,1|' . ($this->identify_number_parent ? 'exists:accounts,identify_number' : ''),
            'level' => 'required|numeric',
            'type' => 'required|numeric',
            'is_account_follow_dept' => 'required'
        ];
    }


}
