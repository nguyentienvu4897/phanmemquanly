<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Http\Requests\CustomerCareBillRequest;

class CustomerCareQuestion extends BaseModel
{
    protected $fillable = ['name', 'type'];

    // loại chăm sóc
    public const TYPES = [
        1 => [
            'id' => 1,
            'name' => 'Sau bán hàng',
        ],
       2 => [
            'id' => 2,
            'name' => 'Sau làm dịch vụ',
        ],
       3 =>  [
            'id' => 3,
            'name' => 'Nhắc bảo dưỡng',
        ]
    ];

    public function questions()
    {
        return $this->hasMany(CustomerCareQuestionDetail::class, 'customer_care_question_id');
    }

    public function syncDetail($questions) {
        $questionCurrent = $this->questions;

        $diff_question_ids = array_diff($questionCurrent->pluck('id')->toArray(), collect($questions)->pluck('id')->toArray());

        if(count($diff_question_ids)) {
            CustomerCareBillDetail::query()->whereIn('question_id', $diff_question_ids)->delete();
            CustomerCareQuestionDetail::query()->whereIn('id', $diff_question_ids)->delete();
        }

        foreach ($questions as $question) {
            if(@$question['id']) {
                $item = CustomerCareQuestionDetail::query()->find($question['id']);
                $item->content = $question['content'];
                $item->type_answer_1 = $question['type_answer_1'];
                $item->type_answer_2 = $question['type_answer_2'];
                $item->type_answer_3 = $question['type_answer_3'];

                $item->save();
            } else {
                $this->questions()->create([
                    'content' => $question['content'],
                    'type_answer_1' => $question['type_answer_1'],
                    'type_answer_2' => $question['type_answer_2'],
                    'type_answer_3' => $question['type_answer_3']
                ]);
            }
        }
    }

    public function canEdit()
    {
        if($this->created_by == auth()->id()) return true;

        return false;
    }

    public function canDelete()
    {
        if($this->created_by == auth()->id()) return true;

        return false;
    }

    public static function searchByFilter($request)
    {
        $result = self::with(['employee_update' => withInfo(true)])->select('*');


        if (!empty($request->employee_id)) {
            $result = $result->where('employee_id', $request->employee_id);
        }

        $result = $result->orderByDesc('created_at');

        return $result;
    }

}
