<?php

namespace App\Http\Requests;


/**
 * Truck API Request
 *
 * Class CustomerCareBillRequest
 * @package Modules\Api\Http\Requests
 */
class CustomerCareBillRequest extends BaseRequest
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
    public $messages = [];

    public function rules(): array
    {
        $rules = [
            'customer_id' => 'required',
            'customer_care_type' => 'required|in:1,2,3',
            'customer_care_question_id' => 'required',
            'customer_feedback' => 'required',
            'customer_rate' => 'required|integer|between:1,5',
        ];

        $questions = $this->get('questions');

        if(($questions)) {

            foreach ($questions as $key => $question) {

                foreach ($question['details'] as $k => $detail) {
                    if( $detail['type_answer'] == 1) {
                        $rules['questions.'.$key.'.details.'.$k.'.'.'answer']   = 'required|in:1,2';
                    } elseif ( $detail['type_answer'] == 2) {
                        $rules['questions.'.$key.'.details.'.$k.'.'.'answer']   = 'required|integer|between:1,9';
                        $this->messages['questions.'.$key.'.details.'.$k.'.'.'answer.between']  = $this->input('questions.'.$key.'details.'.$k.'.'.'name '). 'chỉ được nhập số trong khoảng từ 1-9 ';
                    } else {
                        $rules['questions.'.$key.'.details.'.$k.'.'.'answer']   = 'required';
                    }
                }

            }
        }

        return $rules;
    }

    public function messages()
    {
        $messages = $this->messages;
        $messages[ 'customer_rate.between' ] = 'Chỉ được nhập số trong khoảng từ 1-5';

        return $messages;
    }
}
