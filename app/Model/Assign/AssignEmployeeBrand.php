<?php

namespace App\Model\Assign;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;
use Auth;

class AssignEmployeeBrand extends BaseModel {
    protected $guarded = [];

    public function manufactures() {
        return $this->hasMany('App\Model\Assign\AssignEmployeeManufacture', 'assign_employee_brand_id', 'id');
    }

    public function syncManufactures($manufactures, $assignEmployeeBallot) {
        foreach ($manufactures as $manufactureRequest) {
            $assignManufacture = new AssignEmployeeManufacture();
            $assignManufacture->assign_employee_ballot_id = $assignEmployeeBallot->id;
            $assignManufacture->assign_employee_brand_id = $this->id;
            $assignManufacture->brand_id = $this->brand_id;
            $assignManufacture->manufactures_id = $manufactureRequest['manufactures_id'] ?? null;
            $assignManufacture->manufactures_name =$manufactureRequest['manufactures_name'] ?? null;
            $assignManufacture->brand_employee_id = $manufactureRequest['brand_employee_id'] ?? null;
            $assignManufacture->buy_employee_id = $manufactureRequest['buy_employee_id'] ?? null;
            $assignManufacture->brand_department_id = $manufactureRequest['brand_department_id'] ?? null;
            $assignManufacture->buy_department_id = $manufactureRequest['buy_department_id'] ?? null;
            $assignManufacture->save();
        }
    }
}
