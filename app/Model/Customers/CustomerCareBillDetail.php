<?php

namespace App\Model\Customers;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class CustomerCareBillDetail extends Model
{
    public function customerCareBill() {
       return $this->belongsTo(CustomerCareBill::class, 'customer_care_bill_id');
    }

    public function question() {
        return $this->belongsTo(CustomerCareQuestionDetail::class, 'question_id');
    }

    public function details() {
        return $this->hasMany(CustomerCareBillDetailAnswer::class, 'customer_care_bill_detail_id');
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
