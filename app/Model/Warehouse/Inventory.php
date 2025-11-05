<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Product;
use Auth;
use \Carbon\Carbon;
use App\Model\Order\ProductArrivedNotify;
use App\Model\Common\Role;

class Inventory extends BaseModel
{

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->part_id = \Auth::user()->info->part_id;
            $model->save();
        });
    }

    public function products () {
        return $this->hasMany('App\Model\Warehouse\InventoryProduct', 'parent_id','id');
    }

    public function members () {
        return $this->hasMany('App\Model\Warehouse\InventoryMember', 'parent_id','id');
    }

    public function warehouses ()
    {
        return $this->belongsToMany('App\Model\Warehouse\Warehouse', 'App\Model\Warehouse\InventoryHasWarehouse', 'inventory_id', 'warehouse_id');
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'members' => function($q) {
                    $q->with([
                        'department' => function($q1) {
                            $q1->select(['id', 'name', 'code']);
                        }
                    ]);
                },
                'warehouses' => function($q) {
                    $q->select(['warehouses.id', 'warehouses.name', 'warehouses.code']);
                },
                'employee_create' => withInfo()
            ])->firstOrFail();

        $products = [];
        foreach($object->products as $p) {
            array_push($products, Product::getDataForInventory($p->product_id, $object->warehouse_ids));
        }
        $result = $object->toArray();
        $result['products'] = $products;
        return $result;
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'positions' => function($q1) {
                            $q1->with([
                                'details' => function($q2) {
                                    $q2->with([
                                        'handles' => function($q3) {
                                            $q3->with([
                                                'inventory_export' => function($q4) {
                                                    $q4->select(['id', 'code']);
                                                },
                                                'inventory_import' => function($q4) {
                                                    $q4->select(['id', 'code']);
                                                },
                                                'position_transfer' => function($q4) {
                                                    $q4->select(['id', 'code']);
                                                }
                                            ]);
                                        }
                                    ]);
                                },
                                'warehouse'
                            ]);
                        },
                    ]);
                },
                'members' => function($q) {
                    $q->with([
                        'employee' => withInfo(),
                        'department' => function($q1) {
                            $q1->select(['id', 'name', 'code']);
                        }
                    ]);
                },
                'warehouses' => function($q) {
                    $q->select(['warehouses.id', 'warehouses.name', 'warehouses.code']);
                },
                'employee_create' => withInfo()
            ])->firstOrFail();
    }

    public function getWarehouseIdsAttribute() {
        return InventoryHasWarehouse::where('inventory_id', $this->id)->pluck('warehouse_id')->toArray();
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_KIEM_KE'] = Carbon::parse($this->inventory_date)->format("d/m/Y");
        $result['KHO'] = $this->warehouse_names;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        $result['HOI_DONG_KIEM_KE'] = $this->member_data;
        return $result;
    }

    public function getMemberDataAttribute() {
        $data = '';
        $members = $this->members;
        $countMembers = count($this->members);
        foreach ($members as $index => $member) {
            if ($index % 4 == 0) {
                $data = $data.'<tr>';
            }
            $data = $data.'<td style="text-align:center;width: 25%;"><div><b>'.$member->role_name.'</b></div><div style="line-height:50px;">&nbsp;</div><b>'.$member->employee->fullname.'</b></td>';
            if ($index % 4 == 3) {
                $data = $data.'</tr>';
            }
        }

        $result = '<table class="block no-border" style="width:100%">
            <tbody>
                <tr>
                    <td style="text-align: center"></td>
                    <td style="text-align: center"></td>
                    <td style="text-align: center"></td>
                    <td style="text-align: center"></td>
                </tr>'
                .$data.
            '</tbody>
        </table>';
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
        foreach ($products as $index => $product) {
            $rowspan = 0;
            foreach ($product->positions as $position) {
                $rowspan += count($position->details);
            }

            foreach ($product->positions as $index_position => $position) {
                $rowspan_position = count($position->details);
                foreach ($position->details as $index_detail => $detail) {
                    $data = $data.'<tr style="page-break-inside: avoid">';
                    if($index_position == 0 && $index_detail == 0) {
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center">'.($index + 1).'</td>';
                        $data = $data.'<td style="width: 30%" rowspan="'.$rowspan.'"><div>'.$product->product_name.'</div><div><b>Model: </b>'.$product->model_name.'</div><div><b>Mã: </b>'.$product->code.'</div></td>';
                        $data = $data.'<td rowspan="'.$rowspan.'">'.$product->unit_name.'</td>';
                    }

                    if($index_detail == 0) {
                        $data = $data.'<td rowspan="'.$rowspan_position.'">'.$position->warehouse->code.'</td>';
                        $data = $data.'<td rowspan="'.$rowspan_position.'">'.$position->position_code.'</td>';
                    }
                    $data = $data.'<td>'.$detail->lot_number.'</td>';
                    $data = $data.'<td style="text-align: center">'.formatCurrency($detail->qty).'</td>';
                    $data = $data.'<td style="width: 15%;"></td>';
                    $data = $data.'<td style="width: 50%;"></td>';
                    $data = $data.'</tr>';
                }
            }
        }
        $result = '<table style="width: 100%;">
            <tbody>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>Kho</b></td>
                    <td style="text-align: center"><b>Vị trí</b></td>
                    <td style="text-align: center"><b>Lô</b></td>
                    <td style="text-align: center"><b>Số lượng</b></td>
                    <td style="text-align: center"><b>Thực tế</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>'
                .$data.
                '<tr>
                    <td colspan="6" style="text-align: center"><b>Tổng cộng</b></td>
                    <td style="text-align: center"><b>'.formatCurrency($this->sum_qty).'</b></td>
                    <td style="text-align: center"><b></b></td>
                    <td></td>
                </tr>
            </tbody>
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

    public function updateWarehouse() {

    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'warehouses' => function($q) {
                $q->select(['warehouses.id', 'warehouses.code', 'warehouses.name']);
            }
        ]);

        if ($request->type == 'all') {
            FilterDepartmentHelper::applyFilterWithCreatedBy($result, $request);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->warehouse)) {
            $ids = InventoryHasWarehouse::where('warehouse_id', $request->warehouse)->pluck('inventory_id')->toArray();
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
            $ids = InventoryProduct::where('product_name', 'like', '%'.$request->productName.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = InventoryProduct::where('code', 'like', '%'.$request->productCode.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function generateCode() {
        $this->code = "KKK-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncProducts($products) {
        $inventory_product_ids = InventoryProduct::where('parent_id', $this->id)->pluck('id')->toArray();
        $inventory_product_position_ids = InventoryProductPosition::whereIn('parent_id', $inventory_product_ids)->pluck('id')->toArray();
        InventoryProductPositionDetail::whereIn('parent_id', $inventory_product_position_ids)->delete();
        InventoryProductPosition::whereIn('id', $inventory_product_position_ids)->delete();
        InventoryProduct::whereIn('id', $inventory_product_ids)->delete();
        foreach($products as $p) {
            $product = Product::find($p['product_id']);
            $inventory_product = new InventoryProduct();
            $inventory_product->parent_id = $this->id;
            $inventory_product->product_id = $p['product_id'];
            $inventory_product->product_name = $product->name;
            $inventory_product->code = $product->code;
            $inventory_product->model_id = $product->model_id;
            $inventory_product->model_name = $product->model->name;
            $inventory_product->unit_id = $product->base_unit->id;
            $inventory_product->unit_name = $product->base_unit->name;
            $inventory_product->save();

            foreach($p['positions'] as $po) {
                $position = Position::where('id', $po['position_id'])->whereIn('warehouse_id', $this->warehouse_ids)->firstOrFail();
                $inventory_product_position = new InventoryProductPosition();
                $inventory_product_position->parent_id = $inventory_product->id;
                $inventory_product_position->position_id = $po['position_id'];
                $inventory_product_position->position_name = $position->name;
                $inventory_product_position->position_code = $position->code;
                $inventory_product_position->warehouse_id = $position->warehouse_id;
                $inventory_product_position->save();

                foreach($po['details'] as $d) {
                    $lot = WarehouseImportLot::where('id', $d['import_lot_id'])->firstOrFail();
                    $inventory_product_position_detail = new InventoryProductPositionDetail();
                    $inventory_product_position_detail->parent_id = $inventory_product_position->id;
                    $inventory_product_position_detail->import_lot_id = $d['import_lot_id'];
                    $inventory_product_position_detail->lot_number = $lot->lot_number;
                    $inventory_product_position_detail->qty = $d['qty'];
                    $inventory_product_position_detail->handled_qty = 0;
                    $inventory_product_position_detail->save();
                }
            }
        }
    }

    public function syncMembers($members) {
        InventoryMember::where('parent_id', $this->id)->delete();
        foreach($members as $m) {
            $employee = Employee::findOrFail($m['employee_id']);
            $role = Role::findOrFail($m['role_id']);
            $member = new InventoryMember();
            $member->parent_id = $this->id;
            $member->employee_id = $m['employee_id'];
            $member->department_id = $employee->info->department_id;
            $member->role_id = $m['role_id'];
            $member->role_name = $role->display_name;
            $member->save();
        }
    }

    public function removeFromDB() {
        $inventory_product_ids = InventoryProduct::where('parent_id', $this->id)->pluck('id')->toArray();
        $inventory_product_position_ids = InventoryProductPosition::whereIn('parent_id', $inventory_product_ids)->pluck('id')->toArray();
        InventoryProductPositionDetail::whereIn('parent_id', $inventory_product_position_ids)->delete();
        InventoryProductPosition::whereIn('id', $inventory_product_position_ids)->delete();
        InventoryProduct::whereIn('id', $inventory_product_ids)->delete();
        InventoryMember::where('parent_id', $this->id)->delete();
        InventoryHasWarehouse::where('inventory_id', $this->id)->delete();
        $this->delete();
    }

    public function canView() {
        return true;
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canUpdateResult() {
        return $this->status == 2 && Auth::user()->id == $this->created_by;
    }

    public function canApprove() {
        return $this->status == 1 && Auth::user()->id == $this->approver_id;
    }

    public function canChangeHandle() {
        return $this->status == 5 && Auth::user()->id == $this->created_by;
    }

    public function canTransferHandle() {
        return $this->status == 5 && Auth::user()->id == $this->approver_id;
    }

    public function canComplete() {
        return $this->status == 5 && Auth::user()->id == $this->created_by && $this->handle_completed;
    }

    public function getHandleCompletedAttribute() {
        foreach($this->products as $p) {
            foreach($p->positions as $po) {
                foreach($po->details as $d) {
                    if (abs($d->real_qty - $d->qty) != $d->handled_qty) return false;
                }
            }
        }
        return true;
    }

    public static function checkPending($products, $warehouse_ids) {
        foreach($products as $p) {
            $p = (object) $p;
            $export = WarehouseExportLot::from('warehouse_export_lots as wel')
                ->join('warehouse_exports as we', 'wel.parent_id', '=', 'we.id')
                ->leftJoin('product_exports as pe', 'pe.warehouse_export_id', '=', 'we.id')
                ->where('wel.product_id', $p->product_id)
                ->whereIn('we.warehouse_id', $warehouse_ids)
                ->where(function($q) {
                    $q->whereNotIn('we.status', [1, 6])->orWhereNotIn('pe.status', [1, 12, 13]);
                })->first();
            if ($export) dd($export);
            $import = WarehouseImportLot::from('warehouse_import_lots as wil')
                ->join('warehouse_imports as wi', 'wil.parent_id', '=', 'wi.id')
                ->leftJoin('product_imports as pi', 'pi.warehouse_import_id', '=', 'wi.id')
                ->where('wil.product_id', $p->product_id)
                ->whereIn('wi.warehouse_id', $warehouse_ids)
                ->where(function($q) {
                    $q->whereNotIn('wi.status', [1])->orWhereNotIn('pi.status', [1,12,13]);
                })->first();
            if ($import) dd(2);
        }
        return 1;
        return false;
    }
}