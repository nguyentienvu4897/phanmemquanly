<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class ServiceExportRequestApproveRequest extends BaseRequest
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
            'status' => 'required|in:3,4',
            'comment' => 'required_if:status,3'
        ];
    }

    public function messages()
    {
        return [
            'comment.required_if' => 'Bắt buộc nhập',
        ];
    }
}
