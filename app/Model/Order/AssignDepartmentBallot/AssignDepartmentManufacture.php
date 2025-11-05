<?php

namespace App\Model\Order\AssignDepartmentBallot;
use Illuminate\Database\Eloquent\Model;

class AssignDepartmentManufacture extends Model
{
    /**
     * @return BelongsTo
     */
    public function brand()
    {
        return $this->belongsTo(AssignDepartmentBrand::class, 'assign_department_brand_id', 'id');
    }

    public function assignDepartmentBallot() {
        return $this->belongsTo(AssignDepartmentBallot::class, 'assign_department_ballot_id');
    }
}
