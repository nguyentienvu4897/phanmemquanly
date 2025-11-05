<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\House;
use App\Model\Warehouse\Row;
use App\Model\Warehouse\Space;
use DB;

class Position extends BaseModel
{
    public function space() {
        return $this->belongsTo('App\Model\Warehouse\Space', 'space_id','id');
    }

    public function warehouse() {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id','id');
    }

    public function stock_positions() {
        return $this->hasMany('App\Model\Warehouse\StockPosition', 'position_id','id');
    }

    public function getRowAttribute() {
        return $this->space ? $this->space->row : null;
    }

    public function getHouseAttribute() {
        return $this->row ? $this->row->house : null;
    }

    public function getStockByProduct($product_id) {
        $stock = StockPosition::where('position_id', $this->id)->where('product_id', $product_id)->first();
        if ($stock) return $stock->qty;
        else return 0;
    }

    public static function searchByFilter($request) {
        $result = Position::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
            'space' => function($query) {
                $query->with([
                    'row' => function($q) {
                        $q->select(['id', 'name', 'house_id'])
                            ->with([
                                'house' => function($q1) {
                                    $q1->select(['id', 'name', 'warehouse_id']);
                                }
                            ]);
                    },
                ]);
            },
            'warehouse' => function($q) {
                $q->select(['id', 'name']);
            }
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

    public static function searchWithProduct($request) {
        if (!$request->product_id || !$request->unit_id || !$request->warehouse_id) return Position::where('id', -1);

        $result = Position::query()->from('positions')
            ->leftJoin('stock_positions', function($join) use ($request) {
                $join->on('stock_positions.position_id', '=', 'positions.id')
                    ->on('stock_positions.product_id', '=', DB::raw($request->product_id));
            })

            ->leftJoin('product_units', function($join) use ($request) {
                $join->on('product_units.unit_id', '=', DB::raw($request->unit_id))
                    ->on('product_units.product_id', '=', DB::raw($request->product_id));
            })
            ->leftJoin('units', 'units.id', '=', DB::raw($request->unit_id))
            ->leftJoin('spaces', 'spaces.id', '=', 'positions.space_id')
            ->leftJoin('rows', 'rows.id', '=', 'spaces.row_id')
            ->leftJoin('houses', 'houses.id', '=', 'rows.house_id')
            ->leftJoin('warehouses', 'warehouses.id', '=', 'positions.warehouse_id')

            ->select([
                'positions.*',
                'houses.name as house_name',
                'houses.id as house_id',
                'rows.id as row_id',
                'rows.name as row_name',
                'spaces.name as space_name',
                // 'spaces.id as space_id',

                'product_units.unit_coefficient',
                'units.name as unit_name'
            ]);

        if ($request->type == 'export') {
            $result->leftJoin('stock_position_of_companies as spoc', 'spoc.stock_position_id', '=', 'stock_positions.id')
            ->addSelect([
                'spoc.qty as qty'
            ])
            ->where('spoc.qty', '>', 0);
        } else {
            $result->addSelect(['stock_positions.qty as qty']);
        }

        if ($request->firm_contract_id) {
            $firm = FirmContract::query()->where('id', $request->firm_contract_id)->first();
            if ($firm->is_zt) {
                $stockPositionIds = StockPositionDetail::query()->from('stock_position_details as stpd')
                ->select(['stpd.stock_position_id as stock_position_id'])
                ->leftJoin('warehouse_import_lots as wil', 'wil.id', '=', 'stpd.import_lot_id')
                ->leftJoin('warehouse_imports as wi', 'wi.id', '=', 'wil.parent_id')
                ->where('wi.firm_contract_id', $request->firm_contract_id)
                ->get()->pluck('stock_position_id')->toArray();
                $result->whereIn('stock_positions.id', $stockPositionIds);
            }
        }

        if ($request->company_id) {
            $result = $result->where('spoc.company_id', $request->company_id);
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->where('positions.warehouse_id', $request->warehouse_id);
        }

        if (!empty($request->house)) {
            $row_ids = Row::where('house_id', $request->house)->pluck('id')->toArray();
            $space_ids = Space::whereIn('row_id', $row_ids)->pluck('id')->toArray();
            $result = $result->whereIn('positions.space_id', $space_ids);
        }

        if (!empty($request->row)) {
            $space_ids = Space::where('row_id', $request->row)->pluck('id')->toArray();
            $result = $result->whereIn('positions.space_id', $space_ids);
        }

        if (!empty($request->space)) {
            $result = $result->where('positions.space_id', $request->space);
        }

        if (!empty($request->code)) {
            $result = $result->where('positions.code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->name)) {
            $result = $result->where('positions.name', 'like', '%'.$request->name.'%');
        }

        if (empty($request->get('order'))) {
            if ($request->type == 'export') {
                $result = $result->orderBy('spoc.qty', 'DESC');
            } else {
                $result = $result->orderBy('stock_positions.qty', 'DESC');
            }
        }

        if(!empty($request->position_id)) {
            $result = $result->where('positions.id', $request->position_id);
        }

        return $result;
    }

    public static function getQtyProduct($product_id, $unit_id, $position_id) {
        $result = Position::leftJoin('stock_positions', function($join) use ($product_id, $unit_id, $position_id) {
            $join->on('stock_positions.position_id', '=', 'positions.id')
                ->on('stock_positions.product_id', '=', DB::raw($product_id));
        })
            ->leftJoin('product_units', function($join) use ($product_id, $unit_id, $position_id) {
                $join->on('product_units.unit_id', '=', DB::raw($unit_id))
                    ->on('product_units.product_id', '=', DB::raw($product_id));
            })
            ->leftJoin('units', 'units.id', '=', DB::raw($unit_id))
            ->with([
                'space' => function($query) {
                    $query->with([
                        'row' => function($q) {
                            $q->select(['id', 'name', 'house_id'])
                                ->with([
                                    'house' => function($q1) {
                                        $q1->select(['id', 'name', 'warehouse_id']);
                                    }
                                ]);
                        },
                    ]);
                },
                'warehouse' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])
            ->select(['positions.*', 'stock_positions.qty', 'stock_positions.product_id', 'product_units.unit_coefficient', 'units.name as unit_name'])
            ->where('positions.id', $position_id);

        return $result;
    }

    public static function getForSelect() {
        return self::select(['id', 'name', 'code', 'warehouse_id', 'space_id'])->orderBy('name', 'ASC')->get();
    }

    public function canDelete() {
        $stock = StockPosition::where('position_id', $this->id)->first();
        if ($stock) return false;
        $inventory = PositionInventoryHasPosition::where('position_id', $this->id)->first();
        if ($inventory) return false;
        $join_split = Warehouse::where('join_split_position_id', $this->id)->first();
        if ($join_split) return false;
        $direct_export = Warehouse::where('direct_export_position_id', $this->id)->first();
        if ($direct_export) return false;
        return true;
    }

    public static function checkInventory($id) {
        $exist = PositionInventoryItem::from('position_inventory_items as pii')
            ->join('position_inventories as pi', 'pii.parent_id', '=', 'pi.id')
            ->where('pii.position_id', $id)
            ->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', PositionInventory::KE_HOACH_KIEM_KE) ->whereIn('pi.status', [1]);
                })->orWhere(function ($q2) {
                    $q2->where('type', PositionInventory::KIEM_KE)->whereIn('pi.status', [1,2]);
                });
            })
            ->first();
        if ($exist) return true;
        return false;
    }

    public static function searchByKeyWord($keyword) {
        $positions = Position::query()->where('name', 'LIKE', '%' . $keyword . '%')
            ->orWhere('code', 'LIKE', '%' . $keyword . '%')->orderBy('name', 'ASC')->get();

        return $positions;
    }
}
