<?php

namespace App\Http\Requests;


/**
 * Truck API Request
 *
 * Class CustomerCareQuestionRequest
 * @package Modules\Api\Http\Requests
 */
class CustomerCareQuestionRequest extends BaseRequest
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
            'name' => 'required',
            'type' => 'required',
            'questions' => 'required|array',
        ];
        $questions = $this->get('questions');

        if(($questions)) {
            foreach ($questions as $key => $question) {
                $rules['questions.'.$key.'.'.'content']  = 'required';
                if($question['type_answer_1'] == 0 && $question['type_answer_2'] == 0 && $question['type_answer_3'] == 0) {
                    $rules['questions.'.$key.'.'.'type_answer']  = 'required';
                }
            }
        }

        return $rules;
    }
}
