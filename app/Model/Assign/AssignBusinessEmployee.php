<?php

namespace App\Model\Assign;

use App\Employee;
use App\BaseModel;


class AssignBusinessEmployee extends BaseModel
{
    protected $table = 'assign_business_employees';

    public function employeeAssign() {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function details() {
        return $this->hasMany(AssignBusinessEmployeeDetail::class,'assign_business_employee_id');
    }

    public function syncDetails($details) {
        foreach ($details as $detail) {
            $empDetail = new AssignBusinessEmployeeDetail();
            $empDetail->assign_business_employee_id = $this->id;
            $empDetail->road_id = $detail['road_id'];
            $empDetail->is_road_enter = $detail['is_road_enter'];
            $empDetail->road_name = @$detail['road_name'] ?? '';
            $empDetail->type_car = $detail['type_car'];
            $empDetail->transport_type_id = $detail['transport_type_id'];
            $empDetail->license_plates = $detail['license_plates'];
            $empDetail->license_plate_id = $detail['license_plate_id'];
            $empDetail->km = $detail['km'];
            $empDetail->norm_fuel = $detail['norm_fuel'];
            $empDetail->price_fuel = $detail['price_fuel'];
            $empDetail->total_price_fuel = $detail['total_price_fuel'];
            $empDetail->approved_total_price_fuel = $detail['approved_total_price_fuel'];
            $empDetail->ticket_price = $detail['ticket_price'];
            $empDetail->reality_ticket_price = $detail['reality_ticket_price'];
            $empDetail->approved_ticket_price = $detail['approved_ticket_price'];
            $empDetail->road_travel_allowance = $detail['road_travel_allowance'];
            $empDetail->is_2_way = $detail['is_2_way'];
            $empDetail->note = @$detail['note'] ?? null;
            $empDetail->cost_trip = $detail['cost_trip'];

            $empDetail->save();
        }
    }

}
