<?php

namespace App\Http\Requests\Sale;
use App\Http\Requests\BaseRequest;



class DeviceErrorGroupStoreRequest extends BaseRequest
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
        $rules =  [
            'name' => 'required',
            'group_ids' => 'required|array',
            'deviceErrors' => 'required|array',
        ];

        $deviceErrors = $this->get('deviceErrors');

        if(($deviceErrors)) {
            foreach ($deviceErrors as $key => $error) {
                $rules['deviceErrors.'.$key.'.'.'name']   = 'required';
                $rules['deviceErrors.'.$key.'.'.'description']   = 'required';
                $rules['deviceErrors.'.$key.'.'.'solution']   = 'required';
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
