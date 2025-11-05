<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Model\Common\Company;
use App\Model\Warehouse\CompanyHasWarehouse;
use App\Employee;
use DB;
use Auth;
use Illuminate\Support\Facades\Log;

class Warehouse extends BaseModel
{
    public const THUONG = 1;
    public const NHAP_XUAT_THANG = 2;
    public const THANH_LY = 3;

    const HOAT_DONG = 1;
    const KHOA = 0;

    public CONST STATUSES = [
        [
            'id' => self::HOAT_DONG,
            'name' => 'Hoạt động',
            'type' => 'success'
        ],
        [
            'id' => self::KHOA,
            'name' => 'Khóa',
            'type' => 'danger'
        ],
    ];

    public function scopeCanNormalExport($query)
    {
        return;
    }

    public function scopeCanNotNormalExport($query)
    {
        return $query->whereIn('type', [99]);
    }

    public function warehouse_group()
    {
        return $this->belongsTo('App\Model\Warehouse\WarehouseGroup', 'warehouse_group_id', 'id');
    }

    public function join_split_position()
    {
        return $this->belongsTo('App\Model\Warehouse\Position', 'join_split_position_id', 'id');
    }

    public function houses()
    {
        return $this->hasMany('App\Model\Warehouse\House', 'warehouse_id', 'id');
    }

    public function company()
    {
        return $this->belongsTo('App\Model\Common\Company', 'company_id', 'id');
    }

    public function stockers()
    {
        return $this->belongsToMany('App\Employee', 'App\Model\Warehouse\WarehouseStocker', 'warehouse_id', 'stocker_id');
    }

    public function accountants()
    {
        return $this->belongsToMany('App\Employee', 'App\Model\Warehouse\WarehouseAccountant', 'warehouse_id', 'accountant_id');
    }

    public static function searchByFilter($request)
    {
        $result = Warehouse::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
            'stockers' => withInfo(),
            'company' => function ($q) {
                $q->select(['id', 'name']);
            },
            'warehouse_group' => function ($q) {
                $q->select(['warehouse_groups.id', 'warehouse_groups.name']);
            },
        ]);
        $result->where('status', '!=', 2);
        $user = \Auth::user();
        if (!$user->isRole('Tổng giám đốc')) {
            $result = $result->where('company_id', $user->info->company_id);
        }

        if (!empty($request->stocker)) {
            $ids = WarehouseStocker::where('stocker_id', $request->stocker)->pluck('warehouse_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->accountant)) {
            $ids = WarehouseAccountant::where('accountant_id', $request->accountant)->pluck('warehouse_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->group)) {
            $result = $result->where('warehouse_group_id', $request->group);
        }

        if (!empty($request->type)) {
            $result = $result->where('type', $request->type);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%' . $request->name . '%');
        }

        if (strlen($request->status) > 0) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function getPositionIdsAttribute()
    {
        $result = [];
        foreach ($this->houses as $house) {
            $result = array_merge($result, $house->position_ids);
        }
        $free_positions = Position::where('warehouse_id', $this->id)->where('space_id', null)->pluck('id')->toArray();
        $result = array_merge($result, $free_positions);
        return $result;
    }

    public function checkActive($product_id, $company_id)
    {
        $stocks = Stock::where('warehouse_id', $this->id)->where('product_id', $product_id)->pluck('id')->toArray();
        $stock_logs = StockLog::where('type', '!=', StockLog::NHAP_TON_DAU)->whereIn('stock_id', $stocks)->where('company_id', $company_id)->get();
        if (count($stock_logs) > 0) {
            return true;
        }

        $stock_position_ids = StockPosition::whereIn('stock_id', $stocks)->pluck('id')->toArray();
        $stock_position_logs = StockPositionLog::where('type', '!=', StockPositionLog::NHAP_TON_DAU)->whereIn('stock_position_id', $stock_position_ids)
        ->where('company_id', $company_id)->get();
        if (count($stock_position_logs) > 0) {
            return true;
        }

        $position_ids = Position::where('warehouse_id', $this->id)->pluck('id')->toArray();
        $tmp_position_transfer = TmpPositionTransferDetail::query()->from('tmp_position_transfer_details as tmp')
        ->where('tmp.product_id', $product_id)->where(function ($q) use ($position_ids) {
            $q->whereIn('tmp.from_position_id', $position_ids)->orWhereIn('tmp.to_position_id', $position_ids);
        })->leftJoin('warehouse_import_lots as wil', 'wil.id', '=', 'tmp.from_lot_id')
        ->where('wil.company_id', $company_id)->count();
        if ($tmp_position_transfer > 0) {
            return true;
        }

        $position_transfer = PositionTransferDetail::query()->from('position_transfer_details as ptd')
        ->where('ptd.product_id', $product_id)->where(function ($q) use ($position_ids) {
            $q->whereIn('ptd.from_position_id', $position_ids)->orWhereIn('ptd.to_position_id', $position_ids);
        })->leftJoin('warehouse_import_lots as wil', 'wil.id', '=', 'ptd.from_lot_id')
        ->where('wil.company_id', $company_id)->count();
        if ($position_transfer > 0) {
            return true;
        }

        $lot_ids = WarehouseImportLot::where('product_id', $product_id)->where('company_id', $company_id)
        ->whereNotNull('beginning_stock_id')
        ->pluck('id')->toArray();
        $tmp_export_lot_detail = TmpWarehouseExportLotDetail::query()->whereIn('import_lot_id', $lot_ids)->count();
        if ($tmp_export_lot_detail > 0) {
            return true;
        }

        $warehouse_export_lot_detail = WarehouseExportLotDetail::query()->where('import_lot_id', $lot_ids)->count();
        if ($warehouse_export_lot_detail > 0) {
            return true;
        }

        return false;
    }

    public static function getAll()
    {
        return self::select(['warehouses.id', 'warehouses.code', 'warehouses.name'])
            ->with([
                'stockers' => withInfo()
            ])
            ->get();
    }

    // lấy những kho theo công ty
    public static function getByGroup($types = null)
    {
        $logged_user = auth()->user();
        $groups = WarehouseGroup::with(['warehouses', 'company'])
            ->where(['company_id' => $logged_user->info->company_id])
            ->get();
        $warehouses = self::where('warehouse_group_id', null)->get();
        $result = [];
        /// lấy những kho mà thuộc về group
        /// bảng accounting_warehouse có kho kế toán -> kho kế toán này thuộc về 1 kho
        foreach ($groups as $g) {
            if (!count($g->warehouses)) continue;
            array_push($result, [
                'id' => 'warehouse_group_id-' . $g->id,
                'name' => $g->company->code
            ]);
            foreach ($g->warehouses as $w) {
                if (!$types || in_array($w->type, $types)) {
                    array_push($result, [
                        'id' => 'warehouse_id-' . $w->id,
                        'name' => '|-- ' . $w->code . ' - ' . $w->name
                    ]);
                }
            }

            //
            $accounting_warehouse = AccountingWarehouse::query()->where('company_id',  $g->company_id);
            $warehousesAccounting = Warehouse::query()->whereIn('id', $accounting_warehouse->pluck('warehouse_id')->toArray())->get();
            foreach ($warehousesAccounting as $ware) {
                if (!$types || in_array($ware->type, $types)) {
                    if(!in_array($ware->id, $g->warehouses->pluck('id')->toArray())) {
                        array_push($result, [
                            'id' => 'warehouse_id-' . $ware->id,
                            'name' => '|-- ' . $ware->code . ' - ' . $ware->name
                        ]);
                    }
                }
            }
        }

        $groupsOtherCompany = WarehouseGroup::with(['warehouses', 'company'])
            ->whereNotIn('id', $groups->pluck('id'))
            ->get();
        foreach ($groupsOtherCompany as $g) {
            if (!count($g->warehouses)) continue;
            array_push($result, [
                'id' => 'warehouse_group_id-' . $g->id,
                'name' => $g->company->code
            ]);
            foreach ($g->warehouses as $w) {
                if (!$types || in_array($w->type, $types)) {
                    array_push($result, [
                        'id' => 'warehouse_id-' . $w->id,
                        'name' => '|-- ' . $w->code . ' - ' . $w->name
                    ]);
                }
            }

            $accounting_warehouse = AccountingWarehouse::query()->where('company_id',  $g->company_id);
            $warehousesAccounting = Warehouse::query()->whereIn('id', $accounting_warehouse->pluck('warehouse_id')->toArray())->get();
            foreach ($warehousesAccounting as $ware) {
                if (!$types || in_array($ware->type, $types)) {
                    if(!in_array($ware->id, $g->warehouses->pluck('id')->toArray())) {
                        array_push($result, [
                            'id' => 'warehouse_id-' . $ware->id,
                            'name' => '|-- ' . $ware->code . ' - ' . $ware->name
                        ]);
                    }

                }
            }

        }

        return $result;
    }

    // lấy tất cả những kho theo công ty
    public static function getByGroupAll($types = null)
    {
        $logged_user = auth()->user();
        $groups = WarehouseGroup::with(['warehouses'])
            ->get();
        $warehouses = self::where('warehouse_group_id', null)->get();
        $result = [];
        foreach ($groups as $g) {
            if (!count($g->warehouses)) continue;
            array_push($result, [
                'id' => 'warehouse_group_id-' . $g->id,
                'name' => $g->name
            ]);
            foreach ($g->warehouses as $w) {
                if (!$types || in_array($w->type, $types)) {
                    array_push($result, [
                        'id' => 'warehouse_id-' . $w->id,
                        'name' => '|-- ' . $w->code . ' - ' . $w->name
                    ]);
                }
            }
        }
        foreach ($warehouses as $w) {
            if (!$types || in_array($w->type, $types)) {
                array_push($result, [
                    'id' => 'warehouse_id-' . $w->id,
                    'name' => $w->code . ' - ' . $w->name
                ]);
            }
        }
        return $result;
    }

    // lấy những kho theo công ty
    public static function getByAllCompany($types = null)
    {
        $companies = Company::with('accounting_warehouse')->get();

        $result = [];

        foreach ($companies as $company) {
            if (!count($company->accounting_warehouse)) continue;
            array_push($result, [
                'id' => 'company_id-' . $company->id,
                'name' => $company->code
            ]);

            $warehouses = Warehouse::query()->whereIn('id', $company->accounting_warehouse->pluck('warehouse_id')->toArray())->get();

            foreach ($warehouses as $w) {
                array_push($result, [
                    'id' => 'warehouse_id-' . $w->id,
                    'name' => '|-- ' . $w->code . ' - ' . $w->name
                ]);
            }
        }

        return $result;
    }

    public static function getStockerIds($id)
    {
        return WarehouseStocker::where('warehouse_id', $id)->pluck('stocker_id')->toArray();
    }

    public static function getAccountantIds($id)
    {
        return WarehouseAccountant::where('warehouse_id', $id)->pluck('accountant_id')->toArray();
    }

    public static function getAccountantIdsOfWarehouses($warehouse_ids)
    {
        return array_unique(WarehouseAccountant::whereIn('warehouse_id', $warehouse_ids)->pluck('accountant_id')->toArray());
    }

    public static function getStockers($id)
    {
        return Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->whereIn('employees.id', self::getStockerIds($id))
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
    }

    public static function checkSameStocker($id1, $id2)
    {
        $exist = Employee::whereIn('id', self::getStockerIds($id1))->whereIn('id', self::getStockerIds($id2))->first();
        return !!$exist;
    }

    public static function checkSameAccountant($id1, $id2)
    {
        $exist = Employee::whereIn('id', self::getAccountantIds($id1))->whereIn('id', self::getAccountantIds($id2))->first();
        return !!$exist;
    }

    public static function getForSelect($types = null)
    {
        $result = self::query()->select(['id', 'status', DB::raw('CONCAT(code, " - ", name) as full_name'), 'company_id', 'name', 'code']);
        if ($types) $result = $result->whereIn('type', $types);
        $result = $result->get();
        return $result;
    }

    public static function getForSelectCompanies($types = null)
    {
        $result = self::query()->select(['id', DB::raw('CONCAT(code, " - ", name) as full_name'), 'status', 'company_id', 'name', 'code']);
        if ($types) $result = $result->whereIn('type', $types);
        if (auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty')) {
        } elseif (auth()->user()->can('Xem báo cáo tồn kho theo công ty')) {
            $result = $result->where('company_id', auth()->user()->info->company_id);
        } elseif (auth()->user()->can('Xem báo cáo tồn kho theo kho')) {
            $wareHouseId = WarehouseStocker::where('stocker_id', auth()->user()->id)->pluck('warehouse_id')->toArray();
            $result = $result->whereIn('id', $wareHouseId);
        }
        $result->where('status', 1);
        $result = $result->get();
        return $result;
    }

    public static function getForSelectByStocker() {
        $result = self::select(['id', DB::raw('CONCAT(code, " - ", name) as full_name'), 'status', 'company_id', 'name', 'code']);
        if(!auth()->user()->hasRole('Super admin')) {
            $wareHouseId = WarehouseStocker::where('stocker_id', auth()->user()->id)->pluck('warehouse_id')->toArray();
            $result = $result->whereIn('id', $wareHouseId);
        }
        $result->where('status', 1);
        return $result->get();
    }

    public static function getForAccounting($types = null)
    {
        $accounting_warehouse_ids = AccountingWarehouse::query()->pluck('warehouse_id')->toArray();

        $result = self::select(['id', DB::raw('CONCAT(code, " - ", name) as full_name'), 'status', 'company_id', 'name', 'code']);
        if ($types) $result = $result->whereIn('type', $types)->whereIn('id', $accounting_warehouse_ids);
        $result->where('status', 1);
        $result = $result->get();
        return $result;
    }

    public static function getByCompany($types = null, $company_id = null)
    {
        $company_id = $company_id ?: Auth::user()->info->company_id;
        $warehouse_ids = AccountingWarehouse::query()->where('company_id', $company_id)->pluck('warehouse_id')->toArray();
        $result = self::select(['id', 'status', DB::raw('CONCAT(code, " - ", name) as name'), DB::raw('CONCAT(code, " - ", name) as full_name')])->whereIn('id', array_unique($warehouse_ids));
        $result->where('status', 1);
        if ($types) $result = $result->whereIn('type', $types);
        $result = $result->get();
        return $result;
    }

    public static function getPromoWarehouse()
    {
        $company = Company::query()->where('id', Auth::user()->info->company_id)->first();
        $promo_warehouse_ids = $company->promo_warehouse_ids ?? [];
        $warehouse_ids = AccountingWarehouse::query()->whereIn('id', $promo_warehouse_ids)->where('company_id', $company->id)->pluck('warehouse_id')->toArray();
        return self::select(['id', 'status', DB::raw('CONCAT(code, " - ", name) as name')])->whereIn('id', array_unique($warehouse_ids))->where('status', 1)->get();
    }

    public function createJoinSplitPosition()
    {
        $position = new Position();
        $position->code = $this->code . "-TACH-GHEP";
        $position->name = "Vị trí tách ghép hàng";
        $position->description = 'Tách ghép hàng';
        $position->warehouse_id = $this->id;
        $position->save();

        $this->join_split_position_id = $position->id;
        $this->save();

    }

    public static function getActivities($warehouse_ids)
    {
        $export = WarehouseExportRequest::from('warehouse_export_requests as wer')
            ->leftJoin('product_export_requests as per', 'wer.product_export_request_id', '=', 'per.id')
            ->leftJoin('employees as e', 'e.id', '=', 'per.created_by')
            ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e.employee_info_id')
            ->where(function ($q) {
                $q->whereIn('wer.status', [2, 1])->orWhere(function ($q1) {
                    $q1->whereNotIn('wer.status', [3, 5])->where('wer.received_time', '>=', date('Y-m-d'));
                });
            })->whereIn('wer.warehouse_id', $warehouse_ids)
            ->select([
                'wer.id', 'wer.code', 'wer.created_at', 'wer.received_time', 'wer.approved_time', 'wer.change_stock_time',
                'wer.warehouse_id', 'wer.type', DB::raw('"export" as data_type'), 'per.transition_type', 'ei.fullname as requester',
                DB::raw('(CASE WHEN wer.change_stock_time IS NOT NULL THEN 0 ELSE 1 END) as position')
            ])
            ->with([
                'warehouse' => function ($q) {
                    $q->select(['id', 'code', 'name']);
                }
            ]);

        $import = WarehouseImportRequest::from('warehouse_import_requests as wir')
            ->leftJoin('product_import_requests as pir', 'wir.product_import_request_id', '=', 'pir.id')
            ->leftJoin('employees as e', 'e.id', '=', 'pir.created_by')
            ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e.employee_info_id')
            ->where(function ($q) {
                $q->whereIn('wir.status', [2, 1])->orWhere(function ($q1) {
                    $q1->whereNotIn('wir.status', [3, 5])->where('wir.received_time', '>=', date('Y-m-d'));
                });
            })->whereIn('wir.warehouse_id', $warehouse_ids)
            ->select([
                'wir.id', 'wir.code', 'wir.created_at', 'wir.received_time', 'wir.approved_time', 'wir.change_stock_time',
                'wir.warehouse_id', 'wir.type', DB::raw('"import" as data_type'), DB::raw('"" as transition_type'), 'ei.fullname as requester',
                DB::raw('(CASE WHEN wir.change_stock_time IS NOT NULL THEN 0 ELSE 1 END) as position')
            ])
            ->with([
                'warehouse' => function ($q) {
                    $q->select(['id', 'code', 'name']);
                }
            ]);

        $data = $export->union($import)->orderBy('position', 'DESC')->orderBy('received_time', 'DESC')->get();
        return $data;
    }

    public static function getWarehousesByCurrentUser($user = null)
    {
        if(! $user) {
            $user = \Auth::user();
        }

        if ($user->isRole('Tổng giám đốc')) {
            $warehouses = Warehouse::select(['id', 'name', 'code', 'company_id'])->where('status', 1)->get();
        } else {
            $warehouses = Warehouse::select(['id', 'name', 'code', 'company_id'])->where('company_id', $user->info->company_id)->where('status', 1)->get();
        }
        return $warehouses;
    }

}
