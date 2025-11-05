<?php

namespace App\Model\Warehouse\Inventory;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Product;
use Auth;
use \Carbon\Carbon;
use App\Model\Common\Role;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\WarehouseImportLot;

class SelfInventoryRequestAll extends BaseModel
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

    const DA_DUYET = 1;
    const DANG_TAO = 3;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
    ];

    public function warehouses ()
    {
        return $this->belongsToMany(Warehouse::class, SelfInventoryRequestAllHasWarehouse::class, 'self_inventory_request_all_id', 'warehouse_id');
    }

    public function company_rentals ()
    {
        return $this->belongsToMany(Company::class, SelfInventoryRequestAllCompanyRental::class, 'self_inventory_request_all_id', 'company_id');
    }

    public function departments ()
    {
        return $this->belongsToMany(Department::class, SelfInventoryRequestAllDepartment::class, 'self_inventory_request_all_id', 'department_id');
    }



    public static function getDataForShow($id) {
        $data = self::where('id', $id)
            ->with([
                'warehouses' => function($q) {
                    $q->select(['warehouses.id', 'warehouses.name', 'warehouses.code']);
                },
                'company_rentals' => function ($q) {
                    $q->select(['companies.id', 'companies.name', 'companies.code']);
                },
                'departments' => function ($q) {
                    $q->select(['departments.id', 'departments.name', 'departments.code']);
                },
                'employee_create' => withInfo()
            ])->firstOrFail();
        $data->self_inventory_request_all_id = $id;
        $data->self_inventory_request_all_code = $data->code;
        return $data;
    }

    public function getWarehouseIdsAttribute() {
        return SelfInventoryRequestAllHasWarehouse::where('self_inventory_request_all_id', $this->id)->pluck('warehouse_id')->toArray();
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_BAT_DAU'] = Carbon::parse($this->inventory_date_from)->format("d/m/Y");
        $result['NGAY_KET_THUC'] = Carbon::parse($this->inventory_date_to)->format("d/m/Y");
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['KHO'] = $this->warehouse_names;
        $result['CONG_TY'] = $this->company_rental_names;
        $result['BO_PHAN_THAM_GIA'] = $this->department_names;
        $result['NOI_DUNG'] = $this->note;
        // $result['CHI_TIET'] = $this->product_table;
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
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
            $rows .= '<td style="text-align: center">'. Carbon::parse($item->inventory_date_from)->format('d/m/Y') .' - '. Carbon::parse($item->inventory_date_to)->format('d/m/Y') .'</td>';
            $rows .= '<td style="text-align: center">'. $item->warehouse_names .'</td>';
            $rows .= '<td style="text-align: center">'. $item->note.'</td>';
            $rows .= '<td style="text-align: center">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="text-align: center">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="text-align: center">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center;"><b>Số phiếu</b></td>
                    <td style="text-align: center;"><b>Thời gian kiểm kê</b></td>
                    <td style="text-align: center;"><b>Kho</b></td>
                    <td style="text-align: center;"><b>Nội dung yêu cầu</b></td>
                    <td style="text-align: center;"><b>Người lập</b></td>
                    <td style="text-align: center;"><b>Ngày lập</b></td>
                    <td style="text-align: center"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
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

    public function getCompanyRentalNamesAttribute() {
        $company_rentals = [];
        foreach ($this->company_rentals as $company) {
            array_push($company_rentals, $company->code);
        }
        return join(', ', $company_rentals);
    }

    public function getDepartmentNamesAttribute() {
        $departments = [];
        foreach ($this->departments as $department) {
            array_push($departments, $department->name);
        }
        return join(', ', $departments);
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
        $this->code = $code_company.".KHTKK-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncMembers ($members) {
        SelfInventoryRequestAllMember::where('self_inventory_request_all_id', $this->id)->delete();
        foreach($members as $m) {
            $employee = Employee::findOrFail($m['employee_id']);
            $role = Role::findOrFail($m['role_id']);
            $member = new SelfInventoryRequestAllMember();
            $member->self_inventory_request_all_id = $this->id;
            $member->employee_id = $m['employee_id'];
            $member->department_id = $employee->info->department_id;
            $member->role_id = $m['role_id'];
            $member->role_name = $role->display_name;
            $member->save();
        }
    }

    public function removeFromDB() {
        SelfInventoryRequestAllCompanyRental::whereIn('self_inventory_request_all_id', $$this->id)->delete();
        SelfInventoryRequestAllMember::whereIn('self_inventory_request_all_id', $$this->id)->delete();
        SelfInventoryRequestAllHasWarehouse::where('self_inventory_request_all_id', $this->id)->delete();
        $this->delete();
    }

    public function canView() {
        return true;
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && Auth::user()->id == $this->created_by;
    }

    public function canSelfInventory () {
        $now = Carbon::now()->format('Y-m-d');
        return $this->status == self::DA_DUYET && auth()->user()->can('Lập phiếu kiểm kê kho theo hàng hóa')
        && $this->inventory_date_from >= $now && $now <= $this->inventory_date_to;
    }


}
