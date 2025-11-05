<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Model\Warehouse\House;
use Illuminate\Support\Facades\DB;

class Row extends BaseModel
{
    public function spaces() {
        return $this->hasMany('App\Model\Warehouse\Space', 'row_id','id');
    }

    public function house() {
        return $this->belongsTo('App\Model\Warehouse\House', 'house_id','id');
    }

    public function getWarehouseAttribute() {
        return $this->house->warehouse;
    }

    public static function searchByFilter($request) {
        $result = Row::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
            'house' => function($q) {
                $q->select(['id', 'name', 'warehouse_id'])
                    ->with([
                        'warehouse' => function($q) {
                            $q->select(['id', 'name']);
                        }
                    ]);
            },
        ]);

        $result->whereHas('house', function($que) {
            $que->whereHas('warehouse', function($q) {
                $q->where('company_id', auth()->user()->info->company_id);
            });
        });

        if (!empty($request->warehouse)) {
            $houses = House::where('warehouse_id', $request->warehouse)->pluck('id')->toArray();
            $result = $result->whereIn('house_id', $houses);
        }

        if (!empty($request->house)) {
            $result = $result->where('house_id', $request->house);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function getPositionIdsAttribute() {
        $result = [];
        foreach($this->spaces as $space) {
            $result = array_merge($result, $space->position_ids);
        }
        return $result;
    }

    public static function getForSelect() {
        return self::from('rows as r')->select(['r.id', 'r.name', 'r.code', 'r.house_id', 'h.code as h_code', 'h.name as h_name'])
        ->leftJoin('houses as h', 'h.id', '=', 'r.house_id')
        ->orderBy('name', 'ASC')->get();
    }

    public static function getForSelect2() {
        return self::query()
            ->leftJoin('houses', 'rows.house_id', 'houses.id')
            ->leftJoin('warehouses', 'houses.warehouse_id', 'warehouses.id')
            ->select(['rows.id', DB::raw('CONCAT(warehouses.name, " - ", rows.name, " - ", houses.name) as name')])->get();
    }

    public static function searchByKeyWord($keyword) {
       return self::query()->where('name', 'LIKE', '%' . $keyword . '%')
            ->orWhere('code', 'LIKE', '%' . $keyword . '%')->orderBy('name', 'ASC')->get();
    }

    public function canDelete() {
        $space = Space::where('row_id', $this->id)->first();
        if ($space) return false;
        return true;
    }
}
