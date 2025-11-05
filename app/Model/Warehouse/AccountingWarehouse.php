<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Model\Common\Company;
use App\Model\Warehouse\CompanyHasWarehouse;
use App\Employee;
use DB;
use Auth;
use Illuminate\Support\Facades\DB as FacadesDB;

class AccountingWarehouse extends BaseModel
{

    protected $fillable = [
        "warehouse_id",
        'code',
        'name',
        'address',
        'description',
        'company_id',
        'is_import_export_direct',
        'company_id',
        'created_by',
        'updated_by',
        'status'
    ];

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


    public function company()
    {
        return $this->belongsTo('App\Model\Common\Company', 'company_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'id');
    }

    public function accountants()
    {
        return $this->belongsToMany('App\Employee', 'App\Model\Warehouse\AccountingWarehouseAccountant', 'accounting_warehouse_id', 'accountant_id');
    }

    public static function searchByFilter($request)
    {
        $result = AccountingWarehouse::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
            'company' => function ($q) {
                $q->select(['id', 'name']);
            },
        ]);
        $user = \Auth::user();
        $result = $result->where('status', '!=', 2);
        if (!$user->isRole('Tổng giám đốc')) {
            $result = $result->where('company_id', $user->info->company_id);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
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

    public function checkActive($product_id)
    {
        $accounting_stocks = AccountingStock::where('accounting_warehouse_id', $this->id)->where('product_id', $product_id)->pluck('id')->toArray();

        $accounting_stock_logs = AccountingStockLog::where('type', '!=', AccountingStockLog::NHAP_TON_DAU)->whereIn('accounting_stock_id', $accounting_stocks)->get();
        if (count($accounting_stock_logs) > 0) return true;

        $begining_stock = BeginningStock::query()->where('warehouse_id', $this->warehouse_id)->where('product_id', $product_id)->where('company_id', $this->company_id)->first();
        if ($begining_stock) return true;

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
        $groups = WarehouseGroup::with(['warehouses'])
            ->where(['company_id' => $logged_user->info->company_id])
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

        $groupsOtherCompany = WarehouseGroup::with(['warehouses'])
            ->whereNotIn('id', $groups->pluck('id'))
            ->get();

        foreach ($groupsOtherCompany as $g) {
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

    public static function getForSelect()
    {
        return self::select(['id', DB::raw('CONCAT(code, " - ", name) as full_name'), 'company_id', 'status', 'name', 'code', 'warehouse_id', 'is_import_export_direct'])->get();
    }

    public static function getForCompaniesSelect($company_id = null)
    {
        $company_id = $company_id ? $company_id : Auth::user()->info->company_id;
        return self::select(['id', DB::raw('CONCAT(code, " - ", name) as full_name'), 'status', 'company_id', 'name', 'code', 'warehouse_id', 'is_import_export_direct'])
        ->where('company_id', $company_id)
        ->where('status', 1)
        ->get();
    }

    public static function checkByWarehouse($warehouse_id, $company_id = null)
    {
        $company_id = $company_id ?: Auth::user()->info->company_id;
        $result = self::where('warehouse_id', $warehouse_id)->where('company_id', $company_id)->count();
        return $result;
    }

    public static function getByCompany($types = null, $company_id = null)
    {
        $company_id = $company_id ?: Auth::user()->info->company_id;
        $result = self::query()->select(['id', 'code', 'status', 'name', DB::raw('CONCAT(code, " - ", name) as full_name'), 'warehouse_id', 'is_import_export_direct'])->where('company_id', $company_id);
        if ($types) $result = $result->whereIn('type', $types);
        $result->where('status', 1);
        $result = $result->get();
        return $result;
    }

    public static function getByWarehouseCompany($warehouseId = [])
    {
        $query = self::query()->select(['warehouse_id', 'companies.code', FacadesDB::raw('company_id as id')])
            ->join('companies', 'companies.id', '=', 'accounting_warehouses.company_id');
            if (count($warehouseId) > 0) {
                $query->whereIn('warehouse_id', $warehouseId);
            }
            return $query->groupBy(['warehouse_id', 'company_id'])->get();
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
            $warehouses = self::select(['id', 'name', 'code', 'company_id'])->get();
        } else {
            $warehouses = self::select(['id', 'name', 'code', 'company_id'])->where('company_id', $user->info->company_id)->get();
        }
        return $warehouses;
    }

}
