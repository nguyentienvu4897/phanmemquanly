<?php

namespace App\Model\Warehouse\Inventory;

use App\BaseModel;
use App\Employee;
use App\Product;
use Auth;
use \Carbon\Carbon;
use App\Model\Common\Role;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\WarehouseImportLot;

class SelfInventoryRequest extends BaseModel
{

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->save();
        });
    }

    const DANG_KIEM = 1;
    const DA_LAP_KIEM_KE = 4;
    const DANG_TAO = 3;
    const HOAN_THANH = 2;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_KIEM,
            'name' => 'Đang kiểm',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_LAP_KIEM_KE,
            'name' => 'Đã lập phiếu kiểm kê',
            'type' => 'success'
        ],
        [
            'id' => self::HOAN_THANH,
            'name' => 'Hoàn thành',
            'type' => 'success'
        ],
    ];

    public function products () {
        return $this->hasMany(SelfInventoryRequestProduct::class, 'self_inventory_request_id','id');
    }

    public function warehouses ()
    {
        return $this->belongsToMany(Warehouse::class, SelfInventoryRequestHasWarehouse::class, 'self_inventory_request_id', 'warehouse_id');
    }

    public function members () {
        return $this->hasMany(SelfInventoryRequestMember::class, 'self_inventory_request_id', 'id');
    }

    public static function getDataForEdit($id) {
        $object = self::getDataForShow($id);

        $products = [];
        foreach($object->products as $p) {
            array_push($products, Product::getDataForAccountingInventory($p->product_id, $object->warehouse_ids));
        }
        $result = $object->toArray();
        $result['products'] = $products;
        $result['self_inventory_request_code'] = $result['code'];
        $result['self_inventory_request_id'] = $result['id'];
        return $result;
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'acc_warehouses.accounting_warehouse',
                        'product' => function ($q1) {
                            $q1->with([
                                'units' => function($q) {
                                    $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                                        ->select(['units.name', 'product_units.*']);
                                }
                            ]);
                        }

                    ]);
                },
                'members',
                'warehouses' => function($q) {
                    $q->select(['warehouses.id', 'warehouses.name', 'warehouses.code']);
                },
                'employee_create' => withInfo()
            ])->firstOrFail();
    }

    public function getWarehouseIdsAttribute() {
        return SelfInventoryRequestHasWarehouse::where('self_inventory_request_id', $this->id)->pluck('warehouse_id')->toArray();
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Kế hoạch kiểm kê theo mặt hàng';
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_KIEM_KE'] = Carbon::parse($this->inventory_date)->format("d/m/Y");
        $result['KHO'] = $this->warehouse_names;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        $result['HOI_DONG_KIEM_KE'] = $this->member_data;
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        return $result;
    }

    public function getMemberDataAttribute() {
        $data = '';
        $members = $this->members;
        $countMembers = count($this->members);
        foreach ($members as $index => $member) {
            $data = $data.'<b>'.$member->employee->fullname.'</b>';
        }
        $result = '<span>'.$data.'</span>';

        return $result;
    }

    public function getWarehouseNamesAttribute() {
        $warehouses = [];
        foreach ($this->warehouses as $w) {
            array_push($warehouses, $w->name);
        }
        return join(', ', $warehouses);
    }

    public function getProductTableAttribute() {
        $data = '';

        $products = $this->products;
        $rowspan = 0;
        foreach ($products as $index => $product) {
            $rowspan = count($product->acc_warehouses);
            $product_warehouse_shift = $product->acc_warehouses->shift();

            $data .= '<tr>';
            $data .= '<td rowspan="' . $rowspan . '" style="text-align: center">' . ($index + 1) . '</td>';
            $data .= '<td rowspan="' . $rowspan . '">' . $product->product_name . '</td>';
            $data .= '<td rowspan="' . $rowspan . '" style="text-align: center">' . $product->product_code . '</td>';
            $data .= '<td rowspan="' . $rowspan . '" style="text-align: center">' . $product->unit_name  . '</td>';
            $data .= '<td style="text-align: center">'. $product_warehouse_shift->accounting_warehouse->code .' - '. $product_warehouse_shift->accounting_warehouse->name .'</td>';
            $data .= '<td style="text-align: center">'. $product_warehouse_shift->qty .'</td>';
            $data .= '<td style="text-align: center" rowspan="' . $rowspan . '">' . $product->qty  . '</td>';
            $data .= '</tr>';
            foreach ($product->acc_warehouses as $key => $warehouse) {
                $data .= '<tr>';
                $data .= '<td style="text-align: center">'. $warehouse->accounting_warehouse->code .' - '. $warehouse->accounting_warehouse->name .'</td>';
                $data .= '<td style="text-align: center">'. $warehouse->qty .'</td>';
                $data .= '</tr>';
            }
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center; width: 40%;"><b>Tên hàng</b></td>
                    <td style="text-align: center; width: 20%;"><b>Mã hàng</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center; width: 20%;"><b>Kho kế toán</b></td>
                    <td style="text-align: center"><b>SL tồn</b></td>
                    <td style="text-align: center"><b>Tổng SL</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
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
            $rows .= '<td style="text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="text-align: center">'. $item->code .'</td>';
            $rows .= '<td style="text-align: center">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="text-align: center">'. $item->warehouse_names .'</td>';
            $rows .= '<td style="text-align: center">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="text-align: center">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center;"><b>Số phiếu</b></td>
                    <td style="text-align: center;"><b>Ngày kiểm kê</b></td>
                    <td style="text-align: center;"><b>Kho</b></td>
                    <td style="text-align: center;"><b>Người lập</b></td>
                    <td style="text-align: center"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getSumQtyAttribute() {
        $sum = 0;
        foreach($this->products as $p) {
            foreach($p->positions as $po) {
                foreach($po->details as $d) {
                    $sum += $d->qty;
                }
            }
        }
        return $sum;
    }

    public static function searchByFilter($request) {
        $result = self::query()->with([
            'employee_create' => withInfo(),
            'warehouses' => function($q) {
                $q->select(['warehouses.id', 'warehouses.code', 'warehouses.name']);
            }
        ]);

        $permissions = [
            'is_all_company' => 'Tổng kiểm kê kho theo hàng hóa - tổng công ty',
            'is_company' => 'Tổng kiểm kê kho theo hàng hóa',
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
        } else if ($request->type == 'index') {
            $result->where('created_by', auth()->user()->id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->warehouse)) {
            $ids = SelfInventoryRequestHasWarehouse::where('warehouse_id', $request->warehouse)->pluck('self_inventory_request_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->productName)) {
            $ids = SelfInventoryRequestProduct::where('product_name', 'like', '%'.$request->productName.'%')->pluck('self_inventory_request_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = SelfInventoryRequestProduct::where('code', 'like', '%'.$request->productCode.'%')->pluck('self_inventory_request_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function generateCode() {
        $code_company = auth()->user()->info->company->code;
        $this->code = $code_company.".KHKKHH-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncProducts($products) {
        SelfInventoryRequestProduct::where('self_inventory_request_id', $this->id)->delete();
        SelfInventoryRequestProductAccountingWarehouse::where('self_inventory_request_id', $this->id)->delete();
        foreach($products as $p) {
            $product = Product::find($p['product_id']);
            $inventory_product = new SelfInventoryRequestProduct();
            $inventory_product->self_inventory_request_id = $this->id;
            $inventory_product->product_id = $p['product_id'];
            $inventory_product->product_name = $product->name;
            $inventory_product->product_code = $product->code;
            $inventory_product->model_id = $product->model_id;
            $inventory_product->model_name = $product->model->name;
            $inventory_product->unit_id = $product->base_unit->id;
            $inventory_product->unit_name = $product->base_unit->name;
            $inventory_product->qty = $p['qty'];
            $inventory_product->save();

            foreach($p['acc_warehouses'] as $po) {
                $inventory_product_position = new SelfInventoryRequestProductAccountingWarehouse();
                $inventory_product_position->self_inventory_request_product_id = $inventory_product->id;
                $inventory_product_position->self_inventory_request_id = $this->id;
                $inventory_product_position->accounting_warehouse_id = $po['accounting_warehouse_id'];
                $inventory_product_position->qty = $po['qty'] ?? 0;
                $inventory_product_position->save();
            }
        }
    }

    public function syncMembers ($members) {
        SelfInventoryRequestMember::where('self_inventory_request_id', $this->id)->delete();
        foreach($members as $m) {
            $employee = Employee::findOrFail($m['employee_id']);
            $role = Role::findOrFail($m['role_id']);
            $member = new SelfInventoryRequestMember();
            $member->self_inventory_request_id = $this->id;
            $member->employee_id = $m['employee_id'];
            $member->department_id = $employee->info->department_id;
            $member->role_id = $m['role_id'];
            $member->role_name = $role->display_name;
            $member->save();
        }
    }

    public function removeFromDB() {
        SelfInventoryRequestProduct::where('self_inventory_request_id', $this->id)->delete();
        SelfInventoryRequestProductAccountingWarehouse::whereIn('self_inventory_request_id', $$this->id)->delete();
        SelfInventoryRequestMember::whereIn('self_inventory_request_id', $$this->id)->delete();
        SelfInventoryRequestHasWarehouse::where('self_inventory_request_id', $this->id)->delete();
        $this->delete();
    }

    public function canView() {
        return true;
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canApprove() {
        return $this->status == self::DANG_KIEM && auth()->user()->can('Lập phiếu kiểm kê kho theo hàng hóa');
    }


    public static function checkPending($products, $warehouse_ids) {
        $arr_export = [];
        $arr_import = [];
        foreach($products as $p) {
            $p = (object) $p;
            $export = WarehouseExportLot::from('warehouse_export_lots as wel')
            ->select(['we.code as warehouse_export_code', 'we.id as warehouse_export_id'])
                ->join('warehouse_exports as we', 'wel.parent_id', '=', 'we.id')
                ->leftJoin('product_exports as pe', 'pe.warehouse_export_id', '=', 'we.id')
                ->where('wel.product_id', $p->product_id)
                ->whereIn('we.warehouse_id', $warehouse_ids)
                ->where(function($q) {
                    $q->whereNotIn('we.status', [1, 6])->orWhere('pe.status', '!=', 1);
                })->get()->toArray();

            $import = WarehouseImportLot::from('warehouse_import_lots as wil')
            ->select(['wi.code as warehouse_import_code', 'wi.id as warehouse_import_id'])
                ->join('warehouse_imports as wi', 'wil.parent_id', '=', 'wi.id')
                ->leftJoin('product_imports as pi', 'pi.warehouse_import_id', '=', 'wi.id')
                ->where('wil.product_id', $p->product_id)
                ->whereIn('wi.warehouse_id', $warehouse_ids)
                ->where(function($q) {
                    $q->whereNotIn('wi.status', [1])->orWhere('pi.status', '!=', 1);
                })->get()->toArray();
        }
        if (empty($export) && empty($import)) {
            return [false, ''];
        } else {
            $arr_result = array_merge(['export'=>$export], ['import'=>$import]);
            return [true, $arr_result];
        }
    }

}
