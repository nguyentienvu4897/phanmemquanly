<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use Illuminate\Support\Facades\DB;

class House extends BaseModel
{
    public function rows() {
        return $this->hasMany('App\Model\Warehouse\Row', 'house_id','id');
    }

    public function warehouse() {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id','id');
    }

    public static function searchByFilter($request) {
        $result = House::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
            'warehouse' => function($q) {
                $q->select(['id', 'name']);
            },
        ]);

        $result->whereHas('warehouse', function($q) {
            $q->where('company_id', auth()->user()->info->company_id);
        });

        if (!empty($request->warehouse)) {
            $result = $result->where('warehouse_id', $request->warehouse);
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
        foreach($this->rows as $row) {
            $result = array_merge($result, $row->position_ids);
        }
        return $result;
    }

    public static function getForSelect() {
        return self::select(['id', 'name', 'code', 'warehouse_id'])->orderBy('name', 'ASC')->get();
    }

    public static function getForSelect2() {
        return self::query()
            ->leftJoin('warehouses', 'houses.warehouse_id', 'warehouses.id')
            ->select(['houses.id', DB::raw('CONCAT(warehouses.name, " - ", houses.name) as name')])->get();
    }

    public static function searchByKeyWord($keyword) {
         return self::query()->where('name', 'LIKE', '%' . $keyword . '%')
            ->orWhere('code', 'LIKE', '%' . $keyword . '%')->orderBy('name', 'ASC')->get();
    }

    public function canDelete() {
        $row = Row::where('house_id', $this->id)->first();
        if ($row) return false;
        return true;
    }
}
