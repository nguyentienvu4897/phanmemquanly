<?php

namespace App\Model\Division\Department;

use App\BaseModel;
use App\Model\Common\Province;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DivisionMarketDepartmentHistory extends BaseModel
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (auth()->user()) {
                $model->company_id = auth()->user()->info->company_id;
                $model->part_id = auth()->user()->info->part_id;
                $model->created_by = auth()->user()->id;
                $model->save();
            }
        });
    } 

    public function provinces() {
        return $this->hasMany(DivisionMarketDepartmentProvinceHistory::class, 'parent_id');
    }


    public function department()
    {
        return $this->belongsTo('App\Model\Common\Department', 'division_department_id');
    }


    public function synProvinces($provinces) {
        DivisionMarketDepartmentProvinceHistory::where('parent_id', $this->id)->delete();
        DivisionMarketDepartmentProvinceVehicleHistory::where('division_market_department_id', $this->id)->delete();
        foreach ($provinces as $p) {
            $province = Province::find($p['province_id']);
            $obj_provice = new DivisionMarketDepartmentProvinceHistory();
            $obj_provice->parent_id = $this->id;
            $obj_provice->province_id = $p['province_id'] ?? '';
            $obj_provice->province_name = object_get($province, 'name');
            $obj_provice->in_charge = $p['in_charge'] ?? null;
            $obj_provice->save();
            if (!$p['in_charge']) {
                foreach (($p['vehicle_manufact_ids'] ?? []) as $v) {
                    $obj_vehicle = new DivisionMarketDepartmentProvinceVehicleHistory();
                    $obj_vehicle->division_market_department_province_id = $obj_provice->id;
                    $obj_vehicle->division_market_department_id = $this->id;
                    $obj_vehicle->vehicle_manufact_id = $v;
                    $obj_vehicle->save();
                }
            }
        }
    }


    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'provinces' => function($q) {
                    $q->with([
                        'province',
                        'vehicles' => function ($q) {
                            $q->with('vehicle');
                        }
                    ]);
                }
            ])
            ->first();
        foreach ($object->provinces ?? [] as $p) {
            $vehicle_manufact_ids = [];
            $vehicle_manufact_name = [];
            if (object_get($p, 'vehicles')) {
                foreach (object_get($p, 'vehicles') as $v) {
                    $vehicle_manufact_ids[] = $v->vehicle_manufact_id;
                    $vehicle_manufact_name[] = $v->vehicle->name;
                }
            }
            $p->vehicle_manufact_ids =  $vehicle_manufact_ids;
            $p->vehicle_manufact_name =  implode(', ', $vehicle_manufact_name);
        }
        return $object;
    }
}
