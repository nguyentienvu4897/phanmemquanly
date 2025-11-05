<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NoteMaintenanceUpdateRquest extends BaseRequest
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
            'name' => 'required|unique:note_maintenances,name,' . $this->route('id'),
            'key_name' => 'required|unique:note_maintenances,key_name,' . $this->route('id'),
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Bắt buộc phải nhập',
            'name.unique' => 'Đã tồn tại',
            'key_name.required' => 'Bắt buộc phải nhập',
            'key_name.unique' => 'Đã tồn tại',
        ];
    }
}
