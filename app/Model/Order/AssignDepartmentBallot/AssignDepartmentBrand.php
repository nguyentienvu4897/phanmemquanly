<?php

namespace App\Model\Order\AssignDepartmentBallot;
use App\Model\Common\Department;
use App\Model\Product\Manufacture;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AssignDepartmentBrand extends Model
{

    public function manufactures() {
        return $this->hasMany(AssignDepartmentManufacture::class, 'assign_department_brand_id', 'id');
    }

    public function syncManufactures($manufactures, $assignDepartmentBallot, $manufactureCollect, $departmentCollect) {
        //
        $manufacturesData = [];

        foreach ($manufactures as $manufactureRequest) {
            $manufactures_name = null;
            $brand_department_name = null;
            $buy_department_name = null;

            if(@$manufactureRequest['manufactures_id']) {
                $manufactures_name = $manufactureCollect[$manufactureRequest['manufactures_id']];
            }

            if(@$manufactureRequest['brand_department_id']) {
                $brand_department_name = $departmentCollect[$manufactureRequest['brand_department_id']];
            }

            if(@$manufactureRequest['buy_department_id']) {
                $buy_department_name = $departmentCollect[$manufactureRequest['buy_department_id']];
            }

            $manufacturesData[] = [
                'assign_department_ballot_id' => $assignDepartmentBallot->id,
                'assign_department_brand_id' => $this->id,
                'brand_id' => $this->brand_id,
                'manufactures_id' => @$manufactureRequest['manufactures_id'] ?? null,
                'manufactures_name' => $manufactures_name,
                'brand_department_id' =>  @$manufactureRequest['brand_department_id'] ?? null,
                'brand_department_name' =>  $brand_department_name,
                'buy_department_id' =>  @$manufactureRequest['buy_department_id'] ?? null,
                'buy_department_name' =>  $buy_department_name,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

        };

        DB::table('assign_department_manufactures')->insert($manufacturesData);


        //

//        foreach ($manufactures as $manufactureRequest) {
//
//            $manufacture = Manufacture::query()->find(@$manufactureRequest['manufactures_id']);
//            $brand_department = Department::query()->find(@$manufactureRequest['brand_department_id']);
//            $buy_department = Department::query()->find(@$manufactureRequest['buy_department_id']);
//
//
//
//            $assignManufacture = new AssignDepartmentManufacture();
//            $assignManufacture->assign_department_ballot_id = $assignDepartmentBallot->id;
//            $assignManufacture->assign_department_brand_id = $this->id;
//            $assignManufacture->brand_id = $this->brand_id;
//            $assignManufacture->manufactures_id = @$manufacture->id ?? null;
//            $assignManufacture->manufactures_name = @$manufacture->name ?? null;
//
//            $assignManufacture->brand_department_id = @$manufactureRequest['brand_department_id'] ?? null;
//            $assignManufacture->brand_department_name = @$brand_department->name ?? null;
//
//            $assignManufacture->buy_department_id = @$manufactureRequest['buy_department_id'] ?? null;
//            $assignManufacture->buy_department_name = @$buy_department->name ?? null;
//
//            $assignManufacture->save();
//        }
    }
}
