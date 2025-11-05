<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Sale\Customer;

class CustomerCareBill extends BaseModel
{
    public const FEEDBACKS = [
        1 => [
            'id' => 1,
            'name' => 'Hài lòng',
        ],
        2 => [
            'id' => 2,
            'name' => 'Thiết bị',
        ],
        3 => [
            'id' => 3,
            'name' => 'NV kinh doanh',
        ],
        4 => [
            'id' => 4,
            'name' => 'NV kỹ thuật',
        ]
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function questions()
    {
        return $this->hasMany(CustomerCareBillDetail::class, 'customer_care_bill_id');
    }

    public function customerCareQuestion()
    {
        return $this->belongsTo(CustomerCareQuestion::class, 'customer_care_question_id');
    }

    public function syncDetail($questions)
    {
        $this->questions()->delete();

        foreach ($questions as $question) {
            $this->questions()->create(['content' => $question['content']]);
        }
    }

    public function canEdit()
    {
        if ($this->created_by == auth()->id()) return true;

        return false;
    }

    public function canDelete()
    {
        if ($this->created_by == auth()->id()) return true;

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
