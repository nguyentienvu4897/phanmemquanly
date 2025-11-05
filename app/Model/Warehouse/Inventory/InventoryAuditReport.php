<?php

namespace App\Model\Warehouse\Inventory;

use App\Helpers\FilterDepartmentHelper;
use App\BaseModel;
use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Product;
use Auth;
use \Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Product\Unit;
use App\Model\Warehouse\InventoryExport;
use App\Model\Warehouse\InventoryExportDetailAccWarehouse;
use App\Model\Warehouse\InventoryImport;
use App\Model\Warehouse\InventoryImportDetailAccWarehouse;
use App\Model\Warehouse\SelfInventory;
use App\Model\Warehouse\SelfInventoryHasWarehouse;
use App\Model\Warehouse\SelfInventoryProductPositionDetailResult;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockLog;
use App\Model\Warehouse\StockOfCompany;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\StockPositionDetailLog;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\StockPositionOfCompany;
use App\Model\Warehouse\WarehouseImportLot;
use Illuminate\Support\Facades\DB;

class InventoryAuditReport extends BaseModel
{
    const DANG_TAO = 3;
    const CHO_DUYET = 1;
    const DA_DUYET = 2;


    protected $casts = [
        'inventory' => 'json',
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $employee_create = auth()->user();
            if ($employee_create) {
                $model->company_id = $employee_create->info->company_id;
                $model->department_id = $employee_create->info->department_id;
                $model->save();
            }
        });
    }

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],

    ];

    public function details () {
        return $this->hasMany(InventoryAuditReportDetail::class, 'parent_id','id');
    }

    public function surplus () {
        return $this->hasMany(InventoryAuditReportDetail::class, 'parent_id','id')->where('raw_qty', '>', 0);
    }

    public function deficients () {
        return $this->hasMany(InventoryAuditReportDetail::class, 'parent_id','id')->where('raw_qty', '<', 0);
    }

    public function warehouse () {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && Auth::user()->id == $this->created_by;
    }

    public function canApprove() {
        return $this->status == self::CHO_DUYET && auth()->user()->can('Duyệt biên bản xử lý hàng thừa, thiếu sau kiểm kê');
    }

    public static function getDataForShow($id) {
        $data = self::where('id', $id)
        ->with([
            'details',
            'warehouse' => function($q) {
                $q->select(['id', 'name', 'code']);
            },
            'employee_create' => withInfo()
        ])->firstOrFail();
        return $data;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Biên bản xử lý hàng thừa thiếu';
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['TU_NGAY'] = Carbon::parse($this->date_from)->format("d/m/Y");
        $result['DEN_NGAY'] = Carbon::parse($this->date_to)->format("d/m/Y");
        $result['PHIEU_KIEM_KE'] = $this->self_inventory;
        $result['KHO'] = $this->warehouse->name;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        return $result;
    }

    public function getSelfInventoryAttribute() {
        $inventories = [];
        foreach ($this->inventory as $i) {
            array_push($inventories, $i['self_inventory_code']);
        }
        return join('; ', $inventories);
    }

    public static function printListData($data)
    {
        $rows = '';
        foreach ($data as $index => $item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }

            $rows .= '<tr>';
            $rows .= '<td style="text-align: center; border: 1px solid black;">'. ($index + 1) .'</td>';
            $rows .= '<td style="text-align: center; border: 1px solid black;">'. $item->code .'</td>';
            $rows .= '<td style="text-align: center; border: 1px solid black;">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="text-align: center; border: 1px solid black;">'. $item->warehouse->name .'</td>';
            $rows .= '<td style="text-align: center; border: 1px solid black;">'. formatCurrency($item->surplus_qty) .'</td>';
            $rows .= '<td style="text-align: center; border: 1px solid black;">'. formatCurrency($item->deficient_qty) .'</td>';
            $rows .= '<td style="text-align: center; border: 1px solid black;">'. ($item->created_by ? $item->employee_create->fullname : '') .'</td>';
            $rows .= '<td style="text-align: center; border: 1px solid black;">'. ($item->approver_id ? $item->approver->fullname : '') .'</td>';
            $rows .= '<td style="text-align: center; border: 1px solid black;">'. ($item->approved_time ? Carbon::parse($item->approved_time)->format('d/m/Y') : '').'</td>';
            $rows .= '<td style="text-align: center; border: 1px solid black;">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px;"><b>Số phiếu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px;"><b>Ngày lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px;"><b>Kho vật lý</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL hàng thừa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL hàng thiếu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px;"><b>Người lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px;"><b>Người duyệt</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px;"><b>Ngày duyệt</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getProductTableAttribute() {
        $data_tab1 = '';
        $data_tab2 = '';
        $index_data_tab1 = 0;
        $index_data_tab2 = 0;

        $details = $this->details;
        foreach ($details as $index => $detail) {
            $acc_warehouses = [];
            foreach ($detail->acc_warehouses as $acc) {
                array_push($acc_warehouses, $acc['acc_warehouse_code']);
            }
            $acc_warehouse_code = join('; ', $acc_warehouses);
            if ($detail->raw_qty > 0) {
                $index_data_tab1 += 1;
                $data_tab1 .= '<tr>';
                $data_tab1 .= '<td style="text-align: center; border: 1px solid black;">'. ($index_data_tab1) .'</td>';
                $data_tab1 .= '<td style="border: 1px solid black;">' . $detail->product_name . '</td>';
                $data_tab1 .= '<td style="border: 1px solid black;">' . $detail->product_code . '</td>';
                $data_tab1 .= '<td style="border: 1px solid black;">' . $acc_warehouse_code . '</td>';
                $data_tab1 .= '<td style="text-align: right; border: 1px solid black;">' . formatCurrency($detail->qty) . '</td>';
                $data_tab1 .= '<td style="text-align: right; border: 1px solid black;">' . formatCurrency($detail->sell_price) . '</td>';
                $data_tab1 .= '<td style="text-align: right; border: 1px solid black;">' . formatCurrency($detail->cost_price * $detail->qty) . '</td>';
                $data_tab1 .= '<td style="border: 1px solid black;">' . $detail->reason . '</td>';
                $data_tab1 .= '<td style="border: 1px solid black;">' . ($detail->type_handle_price == 1 ? "Giá vốn" : "Giá bán") . '</td>';
                $data_tab1 .= '<td style="text-align: right; border: 1px solid black;">' . ($detail->employee_cost_percent ? formatCurrency($detail->employee_cost_percent).' %' : ''). '</td>';
                $data_tab1 .= '<td style="text-align: right; border: 1px solid black;">' . ($detail->company_cost_percent ? formatCurrency($detail->company_cost_percent).' %' : ''). '</td>';
                $data_tab1 .= '<td style="border: 1px solid black;">' . $detail->fee_bearer_name . '</td>';
                $data_tab1 .= '<td style="text-align: right; border: 1px solid black;">' . ($detail->employee_cost ? formatCurrency($detail->employee_cost) : '-'). '</td>';
                $data_tab1 .= '<td style="text-align: right; border: 1px solid black;">' . ($detail->company_cost ? formatCurrency($detail->company_cost) : '-'). '</td>';
                $data_tab1 .= '</tr>';
            } else {
                $index_data_tab2 += 1;
                $data_tab2 .= '<tr>';
                $data_tab2 .= '<td style="text-align: center; border: 1px solid black;">'. ($index_data_tab2) .'</td>';
                $data_tab2 .= '<td style="border: 1px solid black;">' . $detail->product_name . '</td>';
                $data_tab2 .= '<td style="border: 1px solid black;">' . $detail->product_code . '</td>';
                $data_tab2 .= '<td style="border: 1px solid black;">' . $acc_warehouse_code . '</td>';
                $data_tab2 .= '<td style="text-align: right; border: 1px solid black;">' . formatCurrency($detail->qty) . '</td>';
                $data_tab2 .= '<td style="text-align: right; border: 1px solid black;">' . formatCurrency($detail->sell_price) . '</td>';
                $data_tab2 .= '<td style="text-align: right; border: 1px solid black;">' . formatCurrency($detail->cost_price * $detail->qty) . '</td>';
                $data_tab2 .= '<td style="border: 1px solid black;">' . $detail->reason . '</td>';
                $data_tab2 .= '<td style="border: 1px solid black;">' . ($detail->type_handle_price == 1 ? "Giá vốn" : "Giá bán") . '</td>';
                $data_tab2 .= '<td style="text-align: right; border: 1px solid black;">' . ($detail->employee_cost_percent ? formatCurrency($detail->employee_cost_percent).' %' : ''). '</td>';
                $data_tab2 .= '<td style="text-align: right; border: 1px solid black;">' . ($detail->company_cost_percent ? formatCurrency($detail->company_cost_percent).' %' : ''). '</td>';
                $data_tab2 .= '<td style="border: 1px solid black;">' . $detail->fee_bearer_name . '</td>';
                $data_tab2 .= '<td style="text-align: right; border: 1px solid black;">' . ($detail->employee_cost ? formatCurrency($detail->employee_cost) : '-'). '</td>';
                $data_tab2 .= '<td style="text-align: right; border: 1px solid black;">' . ($detail->company_cost ? formatCurrency($detail->company_cost) : '-'). '</td>';
                $data_tab2 .= '</tr>';
            }

        }
        $tab_1 = '<h4>Tab1 - Hàng Thừa</h4>';
        $tab_1 .= '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 70px;" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px;" rowspan="2"><b>Tên hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px;" rowspan="2"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px;" rowspan="2"><b>Mã kho</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;" rowspan="2"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px;" rowspan="2"><b>Thành tiền bán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px;" rowspan="2"><b>Thành tiền vốn</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px;" rowspan="2"><b>Lý do <span style="color: red;">(*)</span></b></td>
                    <td colspan="6" style="text-align: center; border: 1px solid black; width: 640px;"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px;"><b>Giá xử lý</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>Chi phí nhân viên (%)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>Chi phí công ty (%)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px;"><b>NV chịu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px;"><b>Chi phí nhân viên</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px;"><b>Chi phí công ty</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data_tab1.
            '</tbody>
        </table>';
        $tab_2 = '<h4>Tab2 - Hàng Thiếu</h4>';
        $tab_2 .= '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 70px;" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px;" rowspan="2"><b>Tên hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px;" rowspan="2"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px;" rowspan="2"><b>Mã kho</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;" rowspan="2"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px;" rowspan="2"><b>Thành tiền bán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px;" rowspan="2"><b>Thành tiền vốn</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;" rowspan="2"><b>Lý do <span style="color: red;">(*)</span></b></td>
                    <td colspan="6" style="text-align: center; border: 1px solid black; width: 640px;"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px;"><b>Giá xử lý</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>Chi phí nhân viên (%)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>Chi phí công ty (%)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px;"><b>NV chịu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px;"><b>Chi phí nhân viên</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px;"><b>Chi phí công ty</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data_tab2.
            '</tbody>
        </table>';
        return $tab_1 . $tab_2;
    }

    public function syncDetails($details) {
        InventoryAuditReportDetail::where('parent_id', $this->id)->delete();
        $surplus_qty = 0;
        $deficient_qty = 0;
        foreach ($details as $detail) {
            $d = new InventoryAuditReportDetail();
            $d->self_inventory_id = $detail['self_inventory_id'];
            $d->parent_id = $this->id;
            $d->product_id = $detail['product_id'];
            $product = Product::query()->where('id', $detail['product_id'])->first();
            $d->product_name = $product->name;
            $d->product_code = $product->code;
            $d->model_id = $product->model_id;
            $d->model_name = $product->model->name;
            $d->acc_warehouses = $detail['acc_warehouses'];
            $d->qty = $detail['qty'] ?? 0;
            $d->raw_qty = $detail['raw_qty'] ?? 0;
            $d->sell_price = $detail['sell_price'] ?? 0;
            $d->cost_price = $detail['cost_price'] ?? 0;
            $d->handleable_id = $detail['handleable_id'] ?? 0;
            $d->handleable_type = $detail['handleable_type'];
            $d->handleable_code = $detail['handleable_code'] ?? '';
            $d->reason = $detail['reason'] ?? '';
            $d->type_handle_price = $detail['type_handle_price'] ?? 1;
            $d->employee_cost_percent = $detail['employee_cost_percent'] ?? 100;
            $d->company_cost_percent = $detail['company_cost_percent'] ?? 100;
            $d->fee_bearer_id = $detail['fee_bearer_id'] ?? 0;
            $employee = Employee::query()->find($detail['fee_bearer_id']);
            $d->fee_bearer_name = $employee->info->code . '-' .$employee->fullname;
            $d->employee_cost = $detail['employee_cost'] ?? 0;
            $d->company_cost = $detail['employee_cost'] ?? 0;
            $d->save();

            if ($d->raw_qty > 0) $surplus_qty += $d->qty;
            if ($d->raw_qty < 0) $deficient_qty += $d->qty;
            $this->save();
        }

        $this->surplus_qty = $surplus_qty;
        $this->deficient_qty = $deficient_qty;
        $this->save();

    }

    public function saveAccounting () {
        $accounts = [];
        // hang thua
        $surplus = [];
        foreach ($this->surplus as $sur) {
            if (isset($surplus[$sur->fee_bearer_id])) {
                $surplus[$sur->fee_bearer_id]['employee_cost'] += $sur->employee_cost;
                $surplus[$sur->fee_bearer_id]['company_cost'] += $sur->company_cost;
            } else {
                $surplus[$sur->fee_bearer_id] = [
                    'employee_cost' => $sur->employee_cost,
                    'company_cost' => $sur->company_cost
                ];
            }
        }

        $group = 1;
        foreach ($surplus as $employee_id => $sur) {
            AccountDetail::createDataSaveDept($accounts, 3381, $sur['employee_cost'], AccountDetail::TYPE_DEPT, [ 3341], [Employee::class => $employee_id, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 3341, $sur['employee_cost'], AccountDetail::TYPE_HAS, [3381], [Employee::class => $employee_id, 'group' => $group]);
        }
        $group += 1;
        $total_company_cost = 0;
        foreach ($surplus as $employee_id => $sur) {
            $total_company_cost += $sur['company_cost'];
            AccountDetail::createDataSaveDept($accounts, 3381, $sur['company_cost'], AccountDetail::TYPE_DEPT, [ 771], [Employee::class => $employee_id, 'group' => $group]);
        }
        AccountDetail::createDataSaveDept($accounts, 711, $total_company_cost, AccountDetail::TYPE_HAS, [ 3381], ['group' => $group]);

        // hang thieu
        $deficients = [];
        foreach ($this->deficients as $deficient) {
            if (isset($deficients[$deficient->fee_bearer_id])) {
                $deficients[$deficient->fee_bearer_id]['employee_cost'] += $deficient->employee_cost;
                $deficients[$deficient->fee_bearer_id]['company_cost'] += $deficient->company_cost;
            } else {
                $deficients[$deficient->fee_bearer_id] = [
                    'employee_cost' => $deficient->employee_cost,
                    'company_cost' => $deficient->company_cost
                ];
            }
        }
        $group += 1;
        foreach ($deficients as $employee_id => $item) {
            AccountDetail::createDataSaveDept($accounts, 3341, $item['employee_cost'], AccountDetail::TYPE_DEPT, [ 1381], [Employee::class => $employee_id, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 1381, $item['employee_cost'], AccountDetail::TYPE_HAS, [3341], [Employee::class => $employee_id, 'group' => $group]);
        }

        $group += 1;
        $total_company_cost = 0;
        foreach ($deficients as $item) {
            $total_company_cost += $item['company_cost'];
        }
        AccountDetail::createDataSaveDept($accounts, 811, $total_company_cost, AccountDetail::TYPE_DEPT, [ 1381], ['group' => $group]);

        foreach ($deficients as $employee_id => $item) {
            AccountDetail::createDataSaveDept($accounts, 1381, $item['company_cost'], AccountDetail::TYPE_HAS, [ 811], [Employee::class => $employee_id, 'group' => $group]);
        }
// dd($accounts);
        list($status, $message) = AccountDetail::saveAccountDetail($accounts, $this->id, InventoryAuditReport::class);

        return [$status, $message];
    }


    public static function searchByFilter($request) {
        $result = self::query()->with([
            'approver',
            'employee_create' => withInfo(),
            'approver' => withInfo(),
            'warehouse' => function($q) {
                $q->select(['id', 'code', 'name']);
            },
        ]);

        $permissions = [
            'is_all_company' => 'Xem biên bản xử lý hàng thừa, thiếu sau kiểm kê - theo tổng công ty',
            'is_company' => 'Xem biên bản xử lý hàng thừa, thiếu sau kiểm kê - theo công ty',
        ];

        if ($request->type == 'all') {
            if (auth()->user()->can($permissions['is_all_company'])) {
            } else if (auth()->user()->can($permissions['is_company'])) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } else if ($request->type == 'wait_approve' && auth()->user()->can('Kế toán kho')) {
            $result = $result->where('status', WarehouseInventoryImport::CHO_DUYET);
        } else {
            $result = $result->where('created_by', auth()->user()->id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('warehouse_id', $request->warehouse);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function generateCode() {
        $this->code = "BBXLKKHH-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        return true;
    }

    public function updateWarehouse ()
    {
        foreach ($this->details as $detail) {
            $lot = new WarehouseImportLot();
            $lot->product_id = $detail->product_id;
            $lot->product_name = $detail->product->name;
            $lot->model_id = $detail->product->model_id;
            $lot->model_name = $detail->product->model->name;
            $lot->unit_id = $detail->unit_id;
            $lot->unit_name = $detail->unit->name;
            $lot->brand_id = $detail->product->brand_id;
            $lot->brand_name = $detail->product->brand->name;
            $lot->code = $detail->product->code;
            $lot->request_qty = $detail->qty;
            $lot->qty = $detail->qty;
            $lot->unit_coefficient = $detail->unit_coefficient;
            $lot->import_qty = $detail->import_qty;
            $lot->remain_qty = $detail->import_qty;
            $lot->type = WarehouseImportLot::NHAP_DIEU_CHINH;
            $lot->warehouse_inventory_import_detail_id = $detail->id;
            $lot->lot_number = "NHAPDIEUCHINH-".$detail->id."-".$lot->product_id."-".$lot->unit_id;
            $lot->company_id = $this->company_id;
            $lot->save();

            $stock = Stock::where('warehouse_id', $this->warehouse_id)->where('product_id', $lot->product_id)->first();
            if (!$stock) {
                $stock = new Stock();
                $stock->warehouse_id = $this->warehouse_id;
                $stock->product_id = $lot->product_id;
                $stock->total_qty = 0;
            }

            $stock_log = new StockLog();
            $stock_log->qty_before = $stock->total_qty;
            $stock_log->change = $lot->qty;
            $stock_log->qty_after = $stock->total_qty + ($lot->qty * $lot->unit_coefficient);
            $stock_log->objectable_id = $detail->id;
            $stock_log->objectable_type = get_class($detail);

            $stock->total_qty += $lot->qty * $lot->unit_coefficient;
            $stock->save();

            $stock_log->stock_id = $stock->id;
            $stock_log->save();

            $stock_of_company = StockOfCompany::query()->where('stock_id', $stock->id)->where('company_id', $stock_log->company_id)
            ->first();
            if (!$stock_of_company) {
                $stock_of_company = new StockOfCompany();
                $stock_of_company->stock_id = $stock->id;
                $stock_of_company->product_id = $stock->product_id;
                $stock_of_company->company_id = $stock_log->company_id;
                $stock_of_company->qty = 0;
            }
            $stock_of_company->qty += $lot->qty * $lot->unit_coefficient;
            $stock_of_company->save();


            $stock_position = StockPosition::where('stock_id', $stock->id)
                ->where('product_id', $lot->product_id)
                ->where('position_id', $detail->position_id)
                ->first();
            if (!$stock_position) {
                $stock_position = new StockPosition();
                $stock_position->stock_id = $stock->id;
                $stock_position->product_id = $lot->product_id;
                $stock_position->position_id = $detail->position_id;
                $stock_position->qty = 0;
            }

            $stock_position_log = new StockPositionLog();
            $stock_position_log->qty_before = $stock_position->qty;
            $stock_position_log->change = $lot->qty * $lot->unit_coefficient;
            $stock_position_log->objectable_id = $detail->id;
            $stock_position_log->objectable_type = get_class($detail);

            $stock_position->qty += $lot->qty * $lot->unit_coefficient;
            $stock_position->save();



            $stock_position_log->qty_after = $stock_position->qty;
            $stock_position_log->stock_position_id = $stock_position->id;
            $stock_position_log->save();

            $stock_position_detail = StockPositionDetail::where('stock_position_id', $stock_position->id)
                ->where('product_id', $lot->product_id)
                ->where('position_id', $detail->position_id)
                ->where('import_lot_id', $lot->id)
                ->first();

            if (!$stock_position_detail) {
                $stock_position_detail = new StockPositionDetail();
                $stock_position_detail->stock_position_id = $stock_position->id;
                $stock_position_detail->product_id = $lot->product_id;
                $stock_position_detail->position_id = $detail->position_id;
                $stock_position_detail->import_lot_id = $lot->id;
                $stock_position_detail->qty = 0;
            }
            $stock_position_detail->save();

            $stock_position_company = StockPositionOfCompany::query()->where('stock_position_id', $stock_position->id)
                ->where('company_id', $stock_position_detail->company_id)
                ->first();
            if (!$stock_position_company) {
                $stock_position_company = new StockPositionOfCompany();
                $stock_position_company->stock_position_id = $stock_position->id;
                $stock_position_company->position_id = $stock_position->position_id;
                $stock_position_company->product_id = $stock_position->product_id;
                $stock_position_company->company_id = $stock_position_detail->company_id;
                $stock_position_company->qty = 0;
            }
            $stock_position_company->qty += $lot->qty * $lot->unit_coefficient;
            $stock_position_company->save();

            // stock_position_detail_logs
            $lastest_position_detail_log = StockPositionDetailLog::where('stock_position_detail_id', $stock_position_detail->id)
                ->orderBy('id', 'DESC')
                ->first();

            $stock_position_detail_qty = $lastest_position_detail_log ? $lastest_position_detail_log->qty_after : $stock_position_detail->qty;

            $stock_position_detail_log = new StockPositionDetailLog();
            $stock_position_detail_log->stock_position_detail_id = $stock_position_detail->id;
            $stock_position_detail_log->product_id = $lot->product_id;
            $stock_position_detail_log->position_id = $detail->position_id;
            $stock_position_detail_log->import_lot_id = $lot->id;
            $stock_position_detail_log->qty_before = $stock_position_detail_qty;
            $stock_position_detail_log->change = $lot->qty * $lot->unit_coefficient;
            $stock_position_detail_log->qty_after = $stock_position_detail_qty + ($lot->qty * $lot->unit_coefficient);
            $stock_position_detail_log->objectable_id = $detail->id;
            $stock_position_detail_log->objectable_type = get_class($detail);
            $stock_position_detail_log->type = StockPositionDetailLog::NHAP_DIEU_CHINH;
            $stock_position_detail_log->timestamps = false;
            $stock_position_detail_log->created_at = Carbon::now();

            $stock_position_detail_log->save();

            $stock_position_detail->qty += $lot->qty * $lot->unit_coefficient;
            $stock_position_detail->save();
        }
    }

    public static function getData ($request) {

        $date_from = $request->date_from;
        $date_to = $request->date_to;

        $inventory_import = InventoryImportDetailAccWarehouse::query()
        ->from('inventory_import_detail_acc_warehouses as iidcw')
        ->select([
            'ii.self_inventory_id as inventory_id',
            'iid.product_id',
            DB::raw('group_concat(iidcw.accounting_warehouse_id) as accounting_warehouse_ids'),
            'ii.code',
            'ii.id',
            'iid.import_price',
            DB::raw('"App\\\Model\\\Warehouse\\\InventoryImport" as inventoryable_type')
            ])
        ->leftJoin('inventory_imports as ii', 'ii.id', '=', 'iidcw.inventory_import_id')
        ->leftJoin('inventory_import_details as iid', 'iid.id', '=', 'iidcw.parent_id')
        ->where('ii.warehouse_id', $request->warehouse_id)
        ->where('ii.status', InventoryImport::DA_HOAN_THANH)
        ->groupBy('iidcw.parent_id');



        $inventory_export = InventoryExportDetailAccWarehouse::query()
        ->from('inventory_export_detail_acc_warehouses as iedaw')
        ->select([
            'ie.self_inventory_id as inventory_id',
            'ied.product_id',
            DB::raw('group_concat(iedaw.accounting_warehouse_id) as accounting_warehouse_ids'),
            'ie.code',
            'ie.id',
            'iedaw.export_price',
            DB::raw('"App\\\Model\\\Warehouse\\\InventoryExport" as inventoryable_type')
            ])
        ->leftJoin('inventory_exports as ie', 'ie.id', '=', 'iedaw.inventory_export_id')
        ->leftJoin('inventory_export_details as ied', 'ied.id', '=', 'iedaw.parent_id')
        ->where('ie.warehouse_id', $request->warehouse_id)
        ->where('ie.status', InventoryExport::DA_HOAN_THANH)
        ->groupBy('iedaw.parent_id');

        $has_warehouse = SelfInventoryHasWarehouse::query()->where('warehouse_id', $request->warehouse_id)
        ->pluck('self_inventory_id')->toArray();

        $data = SelfInventoryProductPositionDetailResult::query()
        ->from('self_inventory_product_position_detail_results as result')
        ->select([
            'inventory.id as self_inventory_id',
            'inventory.code as self_inventory_code',
            'inventory_product.product_id',
            'inventory_product.product_name',
            'inventory_product.code as product_code',
            'inventory_product.model_id',
            'inventory_product.model_name',
            'result.self_inventory_product_id',
            DB::raw('SUM(result.diff_qty) as raw_qty'),
            DB::raw('abs(SUM(result.diff_qty)) as qty'),
            'inventory_product.sell_price',
            DB::raw("COALESCE(inventory_import.code,inventory_export.code) as handleable_code"),
            DB::raw("COALESCE(inventory_import.id,inventory_export.id) as handleable_id"),
            DB::raw("COALESCE(inventory_import.inventoryable_type,inventory_export.inventoryable_type) as handleable_type"),
            DB::raw("COALESCE(inventory_import.accounting_warehouse_ids,inventory_export.accounting_warehouse_ids) as accounting_warehouse_ids"),
            DB::raw("COALESCE(inventory_import.import_price,inventory_export.export_price) as cost_price"),
        ])
        ->leftJoin('self_inventories as inventory', 'inventory.id', '=', 'result.self_inventory_id')
        ->leftJoin('self_inventory_products as inventory_product', 'inventory_product.id', '=', 'result.self_inventory_product_id')
        ->where('inventory.status', SelfInventory::HOAN_THANH)
        ->whereIn('inventory.id', $has_warehouse)
        ->whereDate('inventory.inventory_date', '>=', $date_from)
        ->whereDate('inventory.inventory_date', '<=', $date_to)
        ->leftJoinSub($inventory_import, 'inventory_import', function ($join) {
            $join->on('inventory_product.product_id', '=', 'inventory_import.product_id')->on('inventory.id', '=', 'inventory_import.inventory_id');
        })
        ->leftJoinSub($inventory_export, 'inventory_export', function ($join) {
            $join->on('inventory_product.product_id', '=', 'inventory_export.product_id')->on('inventory.id', '=', 'inventory_export.inventory_id');
        })
        ->groupBy('result.self_inventory_product_id')
        ->havingRaw('qty != 0')
        ->get();

        return $data;
    }
}
