<?php

namespace App\Http\Requests;


/**
 * Class QuotationTermRequest
 * @package Modules\Api\Http\Requests
 * @property-read $title
 * @property-read $content
 */
class QuotationTermRequest extends BaseRequest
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
            'title' => [
                'required',
                'max:90'
            ],
            'content' => [
                'required'
            ],
            'type' => [
                'required',
                'min:1'
            ]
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
            'title.required' => 'Bắt buộc phải nhập',
            'title.max' => 'Không quá 90 ký tự',
            'content.required' => 'Bắt buộc phải nhập',
            'type.required' => 'Bắt buộc phải nhập',
        ];
    }

}
