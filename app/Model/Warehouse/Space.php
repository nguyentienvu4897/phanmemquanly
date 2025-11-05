<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Model\Warehouse\House;
use App\Model\Warehouse\Row;

class Space extends BaseModel
{
    public function positions() {
        return $this->hasMany('App\Model\Warehouse\Position', 'space_id','id');
    }

    public function row() {
        return $this->belongsTo('App\Model\Warehouse\Row', 'row_id','id');
    }

    public function getHouseAttribute() {
        return $this->row->house;
    }

    public function getWarehouseAttribute() {
        return $this->house->warehouse;
    }

    public static function searchByFilter($request) {
        $result = Space::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
            'row' => function($q) {
                $q->select(['id', 'name', 'house_id'])
                    ->with([
                        'house' => function($q1) {
                            $q1->select(['id', 'name', 'warehouse_id'])
                                ->with([
                                    'warehouse' => function($q2) {
                                        $q2->select(['id', 'name']);
                                    }
                                ]);
                        }
                    ]);
            },
        ]);

        $result->whereHas('row', function($query) {
            $query->whereHas('house', function($que) {
                $que->whereHas('warehouse', function($q) {
                    $q->where('company_id', auth()->user()->info->company_id);
                });
            });
        });

        if (!empty($request->warehouse)) {
            $houses = House::where('warehouse_id', $request->warehouse)->pluck('id')->toArray();
            $rows = Row::whereIn('house_id', $houses)->pluck('id')->toArray();
            $result = $result->whereIn('row_id', $rows);
        }

        if (!empty($request->house)) {
            $rows = Row::query()->where('house_id', $request->house)->pluck('id')->toArray();
            $result = $result->whereIn('row_id', $rows);
        }

        if (!empty($request->row)) {
            $result = $result->where('row_id', $request->row);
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
        return Position::where('space_id', $this->id)->pluck('id')->toArray();
    }

    public static function getForSelect() {
        return self::from('spaces as s')->select(['s.id', 's.name', 's.code', 's.row_id', 'r.code as r_code', 'r.name as r_name', 'h.code as h_code', 'h.name as h_name'])
        ->leftJoin('rows as r', 'r.id', '=', 's.row_id')
        ->leftJoin('houses as h', 'h.id', '=', 'r.house_id')
        ->orderBy('name', 'ASC')->get();
    }

    public static function searchByKeyWord($keyword) {
        return self::query()->where('name', 'LIKE', '%' . $keyword . '%')
            ->orWhere('code', 'LIKE', '%' . $keyword . '%')->orderBy('name', 'ASC')->get();

    }

    public function canDelete() {
        $position = Position::where('space_id', $this->id)->first();
        if ($position) return false;
        return true;
    }
}
