<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;

class CustomerCareQuestionDetail extends Model
{
    protected $fillable = ['customer_care_question_id', 'content', 'type_answer', 'type_answer_1','type_answer_2','type_answer_3'];

    // hình thức trả lời
    public const TYPE_ANSWERS = [
        1 => [
            'id' => 1,
            'name' => 'Có - không',
        ],
        2 => [
            'id' => 2,
            'name' => 'Chấm điểm',
        ],
        3 =>  [
            'id' => 3,
            'name' => 'Nhập câu trả lời',
        ]
    ];

    public const ANSWER_YESNO = [
        [
            'id' => 1,
            'name' => 'Có',
        ],
        [
            'id' => 0,
            'name' => 'Không',
        ],
    ];

    public function question()
    {
        return $this->belongsTo(CustomerCareQuestion::class, 'customer_care_question_id');
    }

}
