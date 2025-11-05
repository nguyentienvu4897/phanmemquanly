<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Product;
use App\Model\Product\ProductUnit;
use App\Model\Product\Unit;
use Auth;
use \Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PositionTransfer extends BaseModel
{
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if ($model->inventory_id) {
                $inventory = $model->inventory;
                $employee_create = $inventory->employee_create;
            } else {
                $employee_create = \Auth::user();
            }
            $model->employee_created_request_id = $employee_create->id;
            $model->company_id = $employee_create->info->company_id;
            $model->department_id = $employee_create->info->department_id;
            $model->part_id = $employee_create->info->part_id;
            $model->save();
        });
    }

    public function warehouse() {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id','id');
    }

    public function inventory() {
        return $this->belongsTo(Inventory::class, 'inventory_id','id');
    }

    public function self_inventory() {
        return $this->belongsTo(SelfInventory::class, 'self_inventory_id','id');
    }

    public function products () {
        return $this->hasMany('App\Model\Warehouse\PositionTransferDetail', 'parent_id','id');
    }

    public function tmp_products () {
        return $this->hasMany('App\Model\Warehouse\TmpPositionTransferDetail', 'parent_id','id');
    }

    public static function getDataForEdit($id) {
        $data = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'tmp_products' => function($q) {
                    $q->with([
                        'product' => function($q1) {
                            $q1->with(['model']);
                        },
                        'units' => withUnits(),
                        'from_position',
                        'import_lot',
                        'to_position'
                    ]);
                },
            ])
            ->firstOrFail()
            ->toArray();
        $data['products'] = $data['tmp_products'];
        return $data;
    }

    public static function getDataForShow($id) {
        return PositionTransfer::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'warehouse',
                'inventory',
                'products' => function($q) {
                    $q->with([
                        'product' => function($q1) {
                            $q1->with(['model']);
                        },
                        'unit',
                        'from_position',
                        'import_lot',
                        'to_position'
                    ]);
                },
            ])
            ->firstOrFail();
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id = $this->created_by;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['KHO'] = $this->warehouse->code.' - '.$this->warehouse->name;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public static function printExpectedData($data) {
        $result = [];
        $result['LOGO'] = Auth::user()->info->company->logo;
        $result['CONG_TY'] = Auth::user()->info->company->name;
        $result['DIA_CHI_CONG_TY'] = Auth::user()->info->company->address;
        $result['NGAY_LAP'] = date('d/m/Y');
        $result['NGUOI_LAP'] = Auth::user()->fullname;
        $warehouse = Warehouse::find($data->warehouse_id);
        $result['KHO'] = $warehouse->code.' - '.$warehouse->name;
        $result['GHI_CHU'] = $data->note;
        $table = "";
        foreach ($data['products'] as $index => $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $position = Position::findOrFail($p['from_position_id']);
            $to_position = null;
            if (isset($p['to_position_id'])) {
                $to_position = Position::findOrFail($p['to_position_id']);
            }
            $lot = WarehouseImportLot::findOrFail($p['from_lot_id']);
            $table = $table.'<tr>';
            $table = $table.'<td style="text-align: center">'.($index + 1).'</td>';
            $table = $table.'<td><div>'.$product->name.'</div><b>Model: </b>'.$product->model->name.'<br><b>Mã hàng: </b>'.$product->code.'</td>';
            $table = $table.'<td>'.$unit->name.'</td>';
            $table = $table.'<td>'.$position->code.'</td>';
            $table = $table.'<td>'.$lot->lot_number.'</td>';
            $table = $table.'<td>'.($to_position ? $to_position->code : '').'</td>';
            $table = $table.'<td>'.(isset($p['qty']) ? $p['qty'] : '').'</td>';
            $table = $table.'<td></td>';
            $table = $table.'</tr>';
        }
        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>Vị trí xuất</b></td>
                    <td style="text-align: center"><b>Lô xuất</b></td>
                    <td style="text-align: center; min-width: 100px"><b>Vị trí nhập</b></td>
                    <td style="text-align: center; min-width: 20px"><b>SL</b></td>
                    <td style="text-align: center; min-width: 80px"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            .$table.
            '</tbody>
        </table>';
        $result['CHI_TIET'] = $table;
        return $result;
    }

    public function getProductTableAttribute() {
        $table = "";
        foreach ($this->products as $index => $p) {
            $table = $table.'<tr>';
            $table = $table.'<td style="text-align: center">'.($index + 1).'</td>';
            $table = $table.'<td><div>'.$p->product->name.'</div><b>Model: </b>'.$p->product->model->name.'<br><b>Mã hàng: </b>'.$p->product->code.'</td>';
            $table = $table.'<td>'.$p->unit->name.'</td>';
            $table = $table.'<td>'.$p->from_position->code.'</td>';
            $table = $table.'<td>'.$p->import_lot->lot_number.'</td>';
            $table = $table.'<td>'.$p->to_position->code.'</td>';
            $table = $table.'<td>'.formatCurrency($p->qty).'</td>';
            $table = $table.'</tr>';
        }
        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>Vị trí xuất</b></td>
                    <td style="text-align: center"><b>Lô xuất</b></td>
                    <td style="text-align: center; min-width: 100px"><b>Vị trí nhập</b></td>
                    <td style="text-align: center; min-width: 20px"><b>SL</b></td>
                </tr>
            </thead>
            <tbody>'
            .$table.
            '</tbody>
        </table>';
        return $table;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'warehouse' => function($q) {
                $q->select(['id', 'code', 'name']);
            }
        ]);

        $permissions = [
            'is_all_company' => 'Xem điều chuyển vị trí theo tổng công ty',
            'is_company' => 'Xem điều chuyển vị trí theo công ty',
            'is_warehouse' => 'Xem điều chuyển vị trí theo kho'
        ];
        if ($request->type == 'all') {
            // FilterDepartmentHelper::applyFilterWithCreatedBy($result, $request, false);
            if (auth()->user()->can($permissions['is_all_company'])) {
            } else if (auth()->user()->can($permissions['is_company'])) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can($permissions['is_warehouse'])) {
                $user_id = auth()->user()->id;
                $warehouse_ids = WarehouseStocker::where('stocker_id', $user_id)->pluck('warehouse_id')->toArray();
                $result->whereIn('warehouse_id', $warehouse_ids);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->product_name)) {
            $position_transfer_ids = PositionTransferDetail::leftJoin('products', 'products.id', '=', 'position_transfer_details.product_id')
                ->where('products.name', 'like', '%'.$request->product_name.'%')
                ->orWhere('products.code', 'like', '%'.$request->product_name.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $position_transfer_ids);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('warehouse_id', $request->warehouse);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', $request->endDate);
        }

        return $result;
    }

    public function canView() {
        return true;
    }

    public function generateCode() {
        $this->code = "PĐCVT-".generateCode(5, $this->id);
        $this->save();
    }

    public function validateProducts($products) {
        $obj = [];
        $obj_position = [];
        foreach($products as $p) {
            $unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
            $key = $p['product_id'].'-'.$p['from_position_id'].'-'.$p['from_lot_id'];
            if (!isset($obj[$key])) $obj[$key] = 0;
            $obj[$key] += $p['qty'] * $unit_coefficient;

            $key_position = $p['product_id'].'-'.$p['from_position_id'];
            if (!isset($obj_position[$key_position])) $obj_position[$key_position] = 0;
            $obj_position[$key_position] += $p['qty'] * $unit_coefficient;
        }
        foreach($obj as $key => $qty) {
            $ids = explode('-', $key);
            $stock = StockPositionDetail::where('product_id', $ids[0])
                ->where('position_id', $ids[1])
                ->where('import_lot_id', $ids[2])
                ->first();

            if (!$stock || $qty > $stock->qty) {
                $product = Product::query()->find($ids[0]);
                Log::info($ids);
                return [false, 'Dữ liệu hàng hóa vượt quá tồn: '.$product->code];
            }
        }
        // check theo vị trí có thể điều chuyển -> loại trừ những tồn kho của phiếu nhập hàng chưa có hạch toán
        foreach($obj_position as $key_position => $qty) {
            $ids = explode('-', $key_position);
            $stock = StockPosition::where('product_id', $ids[0])
                ->where('position_id', $ids[1])
                ->first();
            // trừ đi
            $qty_pending = WarehouseImportLotDetail::query()->where('warehouse_import_lot_details.position_id',  $ids[1])
            ->where('warehouse_import_lot_details.product_id', $ids[0])
            ->leftJoin('warehouse_import_lots', 'warehouse_import_lots.id', '=', 'warehouse_import_lot_details.parent_id')
            ->leftJoin('warehouse_imports', 'warehouse_imports.id', '=', 'warehouse_import_lots.parent_id')
            ->whereNotIn('warehouse_imports.status', [1, 6])
            ->sum(DB::raw('warehouse_import_lot_details.qty * warehouse_import_lots.unit_coefficient'));
            if (!$stock || ($qty > ($stock->qty - $qty_pending))) {
                $product = Product::query()->find($ids[0]);
                Log::info($ids);
                return [false, 'Dữ liệu hàng hóa vượt quá tồn: '.$product->code];
            }
        }
        return [true, ''];
    }

    public function syncProducts($products) {
        PositionTransferDetail::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            $product = new PositionTransferDetail();
            $product_unit = ProductUnit::where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->firstOrFail();
            $product->parent_id = $this->id;
            $product->product_id = $p['product_id'];
            $product->unit_id = $p['unit_id'];
            $product->from_position_id = $p['from_position_id'];
            $product->from_lot_id = $p['from_lot_id'];
            $product->to_position_id = $p['to_position_id'];
            $product->qty = $p['qty'];
            $product->transfer_qty = $p['qty'] * $product_unit->unit_coefficient;
            $product->position_inventory_result_id = $p['position_inventory_result_id'] ?? null;
            $product->self_inventory_result_id = $p['self_inventory_result_id'] ?? null;
            $product->save();
        }
    }

    public function syncTmpProducts($products) {
        TmpPositionTransferDetail::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            $product = new TmpPositionTransferDetail();
            $product->parent_id = $this->id;
            $product->product_id = $p['product_id'];
            $product->unit_id = isset($p['unit_id']) ? $p['unit_id'] : null;
            $product->from_position_id = isset($p['from_position_id']) ? $p['from_position_id'] : null;
            $product->from_lot_id = isset($p['from_lot_id']) ? $p['from_lot_id'] : null;
            $product->to_position_id = isset($p['to_position_id']) ? $p['to_position_id'] : null;
            $product->qty = isset($p['qty']) ? $p['qty'] : null;
            $product->position_inventory_result_id = isset($p['position_inventory_result_id']) ? $p['position_inventory_result_id'] : null;
            $product->self_inventory_result_id = isset($p['self_inventory_result_id']) ? $p['self_inventory_result_id'] : null;
            $product->save();
        }
    }

    public function updateWarehouse() {
        foreach($this->products as $p) {
            $stock = Stock::where('product_id', $p->product_id)
                ->where('warehouse_id', $this->warehouse_id)
                ->firstOrFail();
            $from_stock_position = StockPosition::where('stock_id', $stock->id)
                ->where('product_id', $p->product_id)
                ->where('position_id', $p->from_position_id)
                ->firstOrFail();

            $stock_position_log = new StockPositionLog();
            $stock_position_log->qty_before = $from_stock_position->qty;
            $stock_position_log->change = - $p->transfer_qty;
            $stock_position_log->objectable_id = $p->id;
            $stock_position_log->objectable_type = get_class($p);
            $stock_position_log->stock_position_id = $from_stock_position->id;

            $from_stock_position->qty -= $p->transfer_qty;
            $from_stock_position->save();

            $stock_position_log->qty_after = $from_stock_position->qty;
            $stock_position_log->save();

            $from_stock_position_detail = StockPositionDetail::where('stock_position_id', $from_stock_position->id)
                ->where('product_id', $p->product_id)
                ->where('position_id', $p->from_position_id)
                ->where('import_lot_id', $p->from_lot_id)
                ->firstOrFail();

            $stock_position_company = StockPositionOfCompany::query()->where('stock_position_id', $from_stock_position->id)
                ->where('company_id', $from_stock_position_detail->company_id)
                ->first();

            $stock_position_company->qty -= $p->transfer_qty;
            $stock_position_company->save();

            // stock_position_detail_logs
            $lastest_position_detail_log = StockPositionDetailLog::where('type', StockPositionDetailLog::NHAP_THUONG)
                ->where('stock_position_detail_id', $from_stock_position_detail->id)
                ->orderBy('id', 'DESC')
                ->first();

            $stock_position_detail_qty = $lastest_position_detail_log ? $lastest_position_detail_log->qty_after : $from_stock_position_detail->qty;

            $stock_position_detail_log = new StockPositionDetailLog();
            $stock_position_detail_log->stock_position_detail_id = $from_stock_position_detail->id;
            $stock_position_detail_log->product_id = $p->product_id;
            $stock_position_detail_log->position_id = $p->from_position_id ;
            $stock_position_detail_log->import_lot_id = $p->from_lot_id ;
            $stock_position_detail_log->qty_before = $stock_position_detail_qty;
            $stock_position_detail_log->change = -$p->transfer_qty;
            $stock_position_detail_log->qty_after = $stock_position_detail_qty - $p->transfer_qty;
            $stock_position_detail_log->objectable_id = $p->id;
            $stock_position_detail_log->objectable_type = get_class($p);
            $stock_position_detail_log->type = StockPositionDetailLog::NHAP_THUONG;
            $stock_position_detail_log->timestamps = false;
            $stock_position_detail_log->created_at = Carbon::now();
            $stock_position_detail_log->save();

            $from_stock_position_detail->qty -= $p->transfer_qty;
            $from_stock_position_detail->save();
            ///

            $to_stock_position = StockPosition::where('stock_id', $stock->id)
                ->where('product_id', $p->product_id)
                ->where('position_id', $p->to_position_id)
                ->first();

            if (!$to_stock_position) {
                $to_stock_position = new StockPosition();
                $to_stock_position->stock_id = $stock->id;
                $to_stock_position->product_id = $p->product_id;
                $to_stock_position->position_id = $p->to_position_id;
                $to_stock_position->qty = 0;
            }

            $stock_position_log = new StockPositionLog();
            $stock_position_log->qty_before = $to_stock_position->qty;
            $stock_position_log->change = $p->transfer_qty;
            $stock_position_log->objectable_id = $p->id;
            $stock_position_log->objectable_type = get_class($p);

            $to_stock_position->qty += $p->transfer_qty;
            $to_stock_position->save();

            $stock_position_log->stock_position_id = $to_stock_position->id;
            $stock_position_log->qty_after = $to_stock_position->qty;
            $stock_position_log->save();

            $to_stock_position_detail = StockPositionDetail::where('stock_position_id', $to_stock_position->id)
                ->where('product_id', $p->product_id)
                ->where('position_id', $p->to_position_id)
                ->where('import_lot_id', $p->from_lot_id)
                ->first();

            if (!$to_stock_position_detail) {
                $to_stock_position_detail = new StockPositionDetail();
                $to_stock_position_detail->stock_position_id = $to_stock_position->id;
                $to_stock_position_detail->product_id = $p->product_id;
                $to_stock_position_detail->position_id = $p->to_position_id;
                $to_stock_position_detail->import_lot_id = $p->from_lot_id;
                $to_stock_position_detail->qty = 0;
            }
            $to_stock_position_detail->save();

            $stock_position_company = StockPositionOfCompany::query()->where('stock_position_id', $to_stock_position->id)
                ->where('company_id', $to_stock_position_detail->company_id)
                ->first();
            if (!$stock_position_company) {
                $stock_position_company = new StockPositionOfCompany();
                $stock_position_company->stock_position_id = $to_stock_position->id;
                $stock_position_company->position_id = $to_stock_position->position_id;
                $stock_position_company->product_id = $to_stock_position->product_id;
                $stock_position_company->company_id = $to_stock_position_detail->company_id;
                $stock_position_company->qty = 0;
            }
            $stock_position_company->qty += $p->transfer_qty;
            $stock_position_company->save();

            // stock_position_detail_logs
            $lastest_position_detail_log = StockPositionDetailLog::where('type', StockPositionDetailLog::NHAP_THUONG)
                ->where('stock_position_detail_id', $to_stock_position_detail->id)
                ->orderBy('id', 'DESC')
                ->first();

            $stock_position_detail_qty = $lastest_position_detail_log ? $lastest_position_detail_log->qty_after : $to_stock_position_detail->qty;

            $stock_position_detail_log = new StockPositionDetailLog();
            $stock_position_detail_log->stock_position_detail_id = $to_stock_position_detail->id;
            $stock_position_detail_log->product_id = $p->product_id;
            $stock_position_detail_log->position_id = $p->to_position_id ;
            $stock_position_detail_log->import_lot_id = $p->from_lot_id ;
            $stock_position_detail_log->qty_before = $stock_position_detail_qty;
            $stock_position_detail_log->change = $p->transfer_qty;
            $stock_position_detail_log->qty_after = $stock_position_detail_qty + $p->transfer_qty;
            $stock_position_detail_log->objectable_id = $p->id;
            $stock_position_detail_log->objectable_type = get_class($p);
            $stock_position_detail_log->type = StockPositionDetailLog::NHAP_THUONG;
            $stock_position_detail_log->timestamps = false;
            $stock_position_detail_log->created_at = Carbon::now();
            $stock_position_detail_log->save();

            $to_stock_position_detail->qty += $p->transfer_qty;
            $to_stock_position_detail->save();

            // cập nhật trạng thái về phiếu kiểm kê vị trí
            $position_inventory_result = PositionInventoryItemProductDetailResult::query()->find($p->position_inventory_result_id);
            if ($position_inventory_result) {
                $position_inventory_result->handled_qty += $p->transfer_qty;
                if (abs($position_inventory_result->diff_qty) == $position_inventory_result->handled_qty) {
                    $position_inventory_result->status = 1;
                }
                $position_inventory_result->save();
            }

            // cập nhật trạng thái về phiếu kiểm kê hàng hóa
            $self_inventory_result = SelfInventoryProductPositionDetailResult::query()->find($p->self_inventory_result_id);
            if ($self_inventory_result) {
                $self_inventory_result->handled_qty += $p->transfer_qty;
                if (abs($self_inventory_result->diff_qty) == $self_inventory_result->handled_qty) {
                    $self_inventory_result->status = 1;
                }
                $self_inventory_result->save();
            }

        }
    }
}
