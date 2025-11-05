<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Model\Common\Company;
use App\Product;
use Auth;
use \Carbon\Carbon;
use App\Model\Order\ProductArrivedNotify;
use App\Model\Common\Role;

class PositionInventory extends BaseModel
{

    // loại
    const KE_HOACH_KIEM_KE = 0;
    const KIEM_KE = 1;

    // trạng thái chung
    const DANG_TAO = 3;
    const DANG_KIEM = 1;

    // trạng thái kế hoạch kiểm kê
    const HOAN_THANH = 2;
    const DA_LAP_KIEM_KE = 4;

    // trạng thái kiểm kê
    const KK_CHO_DUYET = 2;
    const KK_CHO_XU_LY = 4;
    const KK_HOAN_THANH = 5;
    const KK_KHONG_DUYET = 6;

    public const STATUSES = [

        [
            'id' => self::DANG_KIEM,
            'name' => 'Đang kiểm',
            'type' => 'warning'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_LAP_KIEM_KE,
            'name' => 'Đã lập kiểm kê',
            'type' => 'success'
        ],
        [
            'id' => self::HOAN_THANH,
            'name' => 'Hoàn thành',
            'type' => 'success'
        ],


    ];

    public const KK_STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_KIEM,
            'name' => 'Đang kiểm',
            'type' => 'warning'
        ],
        [
            'id' => self::KK_CHO_DUYET,
            'name' => 'Chờ duyệt kết quả',
            'type' => 'warning'
        ],
        [
            'id' => self::KK_CHO_XU_LY,
            'name' => 'Chờ xử lý',
            'type' => 'warning'
        ],
        [
            'id' => self::KK_HOAN_THANH,
            'name' => 'Hoàn thành',
            'type' => 'success'
        ],
    ];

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

    public function position_inventory() {
        return $this->belongsTo(PositionInventory::class, 'parent_id', 'id');
    }

    public function parent() {
        return $this->belongsTo(PositionInventory::class, 'parent_id', 'id');
    }

    public function items () {
        return $this->hasMany('App\Model\Warehouse\PositionInventoryItem', 'parent_id','id');
    }

    public function members () {
        return $this->hasMany('App\Model\Warehouse\PositionInventoryMember', 'parent_id','id');
    }

    public function warehouses () {
        return $this->belongsToMany('App\Model\Warehouse\Warehouse', 'App\Model\Warehouse\PositionInventoryHasWarehouse', 'position_inventory_id', 'warehouse_id');
    }

    public function houses () {
        return $this->belongsToMany('App\Model\Warehouse\House', 'App\Model\Warehouse\PositionInventoryHasHouse', 'position_inventory_id', 'house_id');
    }

    public function rows () {
        return $this->belongsToMany('App\Model\Warehouse\Row', 'App\Model\Warehouse\PositionInventoryHasRow', 'position_inventory_id', 'row_id');
    }

    public function spaces () {
        return $this->belongsToMany('App\Model\Warehouse\Space', 'App\Model\Warehouse\PositionInventoryHasSpace', 'position_inventory_id', 'space_id');
    }

    public function positions () {
        return $this->belongsToMany('App\Model\Warehouse\Position', 'App\Model\Warehouse\PositionInventoryHasPosition', 'position_inventory_id', 'position_id');
    }

    public function company () {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && $this->created_by == auth()->user()->id;
    }

    public function canUpdateResult () {
        return $this->type == self::KIEM_KE && $this->status == self::DANG_KIEM && auth()->user()->id == $this->created_by;
    }

    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    public function canView() {
        return true;
    }

    public function canCancel() {
        return $this->status == 2 && Auth::user()->id == $this->created_by;
    }

    public function canApprove() {
        if ($this->type == self::KIEM_KE && $this->status == self::KK_CHO_DUYET && auth()->user()->can('Ban kiểm soát duyệt kết quả kiểm kê')) return true;
        if ($this->type == self::KE_HOACH_KIEM_KE) {
            $is_stocker = false;
            $wareHouseIds = WarehouseStocker::where('stocker_id', auth()->user()->id)->pluck('warehouse_id')->toArray();
            $warehouse_id = $this->warehouses()->pluck('warehouse_id')->toArray()[0];
            if (in_array($warehouse_id, $wareHouseIds)) {
                $is_stocker = true;
            }
            if (auth()->user()->hasRole('Super Admin')) {
                $is_stocker = true;
            }
            return $this->status == self::DANG_KIEM && $is_stocker && auth()->user()->can('Lập phiếu kiểm kê kho theo vị trí');
        }
        return false;
    }

    public function canTransfer () {
        if ($this->type == self::KIEM_KE && $this->status == self::KK_CHO_XU_LY && auth()->user()->can('Xử lý phiếu kiểm kê vị trí') && $this->needTransfer()) return true;
        return false;
    }

    public function canHandle () {
        if ($this->type == self::KIEM_KE && $this->status == self::KK_CHO_XU_LY && auth()->user()->can('Xử lý phiếu kiểm kê vị trí')) return true;
        return false;
    }

    public function needTransfer() {
        $need_transfer = false;
        foreach($this->items as $i) {
            foreach($i->products as $p) {
                foreach($p->companies as $com) {
                    foreach($com->details as $d) {
                        foreach($d->results as $res) {
                            if ($res->diff_qty < 0 && !$res->inventory_all && abs($res->diff_qty) != $res->handled_qty && !$res->status) {
                                $need_transfer = true;
                            }
                        }
                    }
                }
            }
        }
        return $need_transfer;
    }

    public function getHandleCompletedAttribute() {
        return !$this->needTransfer();
    }


    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'parent',
                'items' => function($q) {
                    $q->with([
                        'position.space.row.house',
                        'products' => function($q1) {
                            $q1->with([
                                'product' => function($q2) {
                                    $q2->select(['id', 'name', 'code', 'model_id', 'brand_id'])
                                        ->with([
                                            'model' => function($q) {
                                                $q->select(['id', 'name']);
                                            },
                                            'brand' => function ($q) {
                                                $q->select(['id', 'name']);
                                            },
                                            'units' => function($q) {
                                                $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                                                    ->select(['units.name', 'product_units.*']);
                                            }
                                        ]);
                                },
                                'companies' => function($q3) {
                                    $q3->with([
                                        'company' => function ($q3) {
                                            $q3->select(['id', 'code', 'name']);
                                        },
                                        'details' => function ($q1) {
                                            $q1->with([
                                                'lot' => function($q2) {
                                                    $q2->select(['id', 'lot_number']);
                                                },
                                                'results'
                                            ]);
                                        }
                                    ]);
                                },
                            ]);
                        },
                        'warehouse'
                    ]);
                },
                'members' => function($q) {
                    $q->with([
                        'employee' => function ($q) {
                            $q->with([
                                'roles' => function($q1) {
                                    $q1->select(['id', 'display_name']);
                                },
                                'info' => function($q1) {
                                    $q1->select(['id', 'fullname', 'department_id'])
                                        ->with([
                                            'department' => function($q2) {
                                                $q2->select(['id', 'name', 'code']);
                                            }
                                        ]);
                                },
                            ]);
                        },
                        'department' => function($q1) {
                            $q1->select(['id', 'name', 'code']);
                        }
                    ]);
                },
                'warehouses' => function($q) {
                    $q->select(['warehouses.id']);
                },
                'houses' => function($q) {
                    $q->select(['houses.id']);
                },
                'rows' => function($q) {
                    $q->select(['rows.id']);
                } ,
                'spaces' => function($q) {
                    $q->select(['spaces.id']);
                },
                'positions' => function($q) {
                    $q->select(['positions.id']);
                },
                'employee_create' => withInfo()
            ])->firstOrFail();
    }

    public static function getDataForTransfer($id) {
        return PositionInventoryItemProductDetailResult::query()
        ->select([
            'result.id as position_inventory_result_id',
            'pos_item.position_id',
            'pos_detail.import_lot_id',
            'pos_product.model_id',
            'pos_product.model_name',
            'result.diff_qty',
            'result.handled_qty',
            'result.unit_coefficient',
            'result.unit_id',
            'pos_product.product_name',
            'pos_product.product_id',
            'pos_product.code'
            ])
        ->from('position_inventory_item_product_detail_results as result')
        ->where('result.position_inventory_id', $id)
        ->leftJoin('position_inventory_item_products as pos_product', 'pos_product.id', '=', 'result.position_inventory_item_product_id')
        ->leftJoin('position_inventory_item_product_details as pos_detail', 'pos_detail.id', '=', 'result.position_inventory_item_product_detail_id')
        ->leftJoin('position_inventory_items as pos_item', 'pos_item.id', '=', 'result.position_inventory_item_id')
        ->where('result.diff_qty', '<', 0)
        ->where('result.inventory_all', 0)
        ->where('result.status', 0)
        ->get();

    }

    public function getWarehouseIdsAttribute() {
        return PositionInventoryHasWarehouse::where('position_inventory_id', $this->id)->pluck('warehouse_id')->toArray();
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Kế hoạch kiểm kê theo vị trí';
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_KIEM_KE'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['KHO'] = $this->warehouse_names;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        $result['HOI_DONG_KIEM_KE'] = $this->member_data;
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $result['COLSPAN'] = 11;
        return $result;
    }

    public function getPrintDataForResultAttribute() {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Kiểm kê theo vị trí';
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_KIEM_KE'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['KHO'] = $this->warehouse_names;
        $result['GHI_CHU'] = $this->note;
        $result['NHAN_XET'] = $this->comment;
        $result['CHI_TIET'] = $this->product_table_for_result;
        $result['KE_HOACH_KIEM_KE'] = $this->parent ? $this->parent->code : '';
        $result['HOI_DONG_KIEM_KE'] = $this->member_data;
        $result['NGAY'] = Carbon::parse($this->created_at)->format('d');
        $result['THANG'] = Carbon::parse($this->created_at)->format('m');
        $result['NAM'] = Carbon::parse($this->created_at)->format('Y');
        $result['COLSPAN'] = 13;
        return $result;
    }

    public function getWarehouseNamesAttribute() {
        $result = [];
        foreach ($this->warehouses as $w) {
            array_push($result, $w->name);
        }
        return join(', ', $result);
    }

    public function getMemberDataAttribute() {
        $result = [];
        foreach ($this->members as $member) {
            array_push($result, $member->employee->fullname);
        }
        return join('; ', $result);
    }

    public function getProductTableAttribute() {
        $data = '';
        $items = $this->items;
        foreach ($items as $index => $item) {

            $rowspan = $item['products']->map(function ($product) {
                return $product['companies']->map(function ($company) {
                    return $company['details'];
                });
            })->flatten();
            $rowspan = count($rowspan);
            $rowspan_pro = count($item->products);
            $product_shift = $item->products->shift();
            if (count($product_shift->companies) > 0) {
                $rowspan_company = count($product_shift->companies);
                $product_company_shift = $product_shift->companies->shift();
                $rowspan_company_detail = count($product_company_shift->details);
                $product_company_detail_shift = $product_company_shift->details->shift();

                $data .= '<tr>';
                $data .= '<td rowspan="' . $rowspan . '" style="border: 1px solid black; text-align: center">' . ($index + 1) . '</td>';
                $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan . '">' . str_replace('&', ' &amp;', $item->warehouse->code ). '</td>';
                $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan . '">' . str_replace('&', ' &amp;', $item->position_code) . '</td>';
                $data .= '<td style="border: 1px solid black;" rowspan="' . ($rowspan_company == 1 ? $rowspan_company_detail : $rowspan_company) . '">' . str_replace('&', ' &amp;', $product_shift->product_name) . '</td>';
                $data .= '<td style="border: 1px solid black;" rowspan="' . ($rowspan_company == 1 ? $rowspan_company_detail : $rowspan_company) . '">' . str_replace('&', ' &amp;', $product_shift->code) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . ($rowspan_company == 1 ? $rowspan_company_detail : $rowspan_company) . '">' . str_replace('&', ' &amp;', $product_shift->unit_name) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: right" rowspan="' . ($rowspan_company == 1 ? $rowspan_company_detail : $rowspan_company) . '">' . formatCurrency( $product_shift->qty) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_company_detail . '">' . str_replace('&', ' &amp;', $product_company_shift->company_code) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', ' &amp;', $product_company_detail_shift->lot->lot_number) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($product_company_detail_shift->qty) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: right" rowspan="' . $rowspan_company_detail . '">' . formatCurrency($product_company_shift
                ->qty) . '</td>';
                $data .= '</tr>';
            } else {
                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black; text-align: center" rowspan="' . $rowspan_pro . '">' . ($index + 1) . '</td>';
                $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan_pro . '">' . str_replace('&', ' &amp;', $item->warehouse->code ). '</td>';
                $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan_pro . '">' . str_replace('&', ' &amp;', $item->position_code) . '</td>';
                $data .= '<td style="border: 1px solid black;">' . str_replace('&', ' &amp;', $product_shift->product_name) . '</td>';
                $data .= '<td style="border: 1px solid black;">' . str_replace('&', ' &amp;', $product_shift->code) . '</td>';
                $data .= '<td style="border: 1px solid black;text-align: left">' . str_replace('&', ' &amp;', $product_shift->unit_name) . '</td>';
                $data .= '<td style="border: 1px solid black;text-align: right">' . formatCurrency( $product_shift->qty) . '</td>';
                $data .= '<td style="border: 1px solid black;text-align: center"></td>';
                $data .= '<td style="border: 1px solid black;text-align: center"></td>';
                $data .= '<td style="border: 1px solid black;text-align: center"></td>';
                $data .= '<td style="border: 1px solid black;text-align: center"></td>';
                $data .= '</tr>';
            }

            foreach ($product_shift->companies as $index_company => $company) {
                $rowspan_company_detail = count($company->details);
                $detail_shift = $company->details->shift();

                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_company_detail . '">' . str_replace('&', ' &amp;', $company->company_code) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', ' &amp;', $detail_shift->lot->lot_number) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($detail_shift->qty) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: right" rowspan="' . $rowspan_company_detail . '">' . formatCurrency($company->qty) . '</td>';
                $data .= '</tr>';

                foreach ($company->details as $key => $detail) {
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', ' &amp;', $detail->lot->lot_number) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($detail->qty) . '</td>';
                    $data .= '</tr>';
                }
            }

            foreach ($product_company_shift->details as $key => $detail) {
                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', ' &amp;', $detail->lot->lot_number) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($detail->qty) . '</td>';
                $data .= '</tr>';
            }

            foreach ($item->products as $index_product => $product) {
                $rowspan_product = $product['companies']->map( function($company) {
                    return $company['details'];
                })->flatten();
                $rowspan_product = count($rowspan_product);
                $company_shift = $product->companies->shift();

                if ($rowspan_product > 0) {
                    $company_detail_shift = $company_shift->details->shift();
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan_product . '">' . str_replace('&', ' &amp;', $product->product_name) . '</td>';
                    $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan_product . '">' . str_replace('&', ' &amp;', $product->code) . '</td>';
                    $data .= '<td rowspan="' . $rowspan_product . '" style="border: 1px solid black; text-align: left">' . str_replace('&', ' &amp;', $product->unit_name) . '</td>';
                    $data .= '<td rowspan="' . $rowspan_product . '" style="border: 1px solid black; text-align: right">' . formatCurrency($product->qty) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_product . '">' . str_replace('&', ' &amp;', $company_shift->company_code) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', ' &amp;', $company_detail_shift->lot->lot_number) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($company_detail_shift->qty) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right" rowspan="' . $rowspan_product . '">' . formatCurrency($company_shift
                    ->qty) . '</td>';
                    $data .= '</tr>';

                    foreach ($company_shift->details as $key => $detail) {
                        $data .= '<tr>';
                        $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', ' &amp;', $detail->lot->lot_number) . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($detail->qty) . '</td>';
                        $data .= '</tr>';
                    }

                    foreach ($product->companies as $index_company => $company) {
                        $rowspan_company_detail = count($company->details);
                        $detail_shift = $company->details->shift();

                        $data .= '<tr>';
                        $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_company_detail . '">' . str_replace('&', ' &amp;', $company->company_code) . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', ' &amp;', $detail_shift->lot->lot_number) . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($detail_shift->qty) . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: right" rowspan="' . $rowspan_company_detail . '">' . formatCurrency($company->qty) . '</td>';
                        $data .= '</tr>';

                        foreach ($company->details as $key => $detail) {
                            $data .= '<tr>';
                            $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', ' &amp;', $detail->lot->lot_number) . '</td>';
                            $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($detail->qty) . '</td>';
                            $data .= '</tr>';
                        }
                    }
                } else {
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black;">' . str_replace('&', ' &amp;', $product->product_name) . '</td>';
                    $data .= '<td style="border: 1px solid black;">' . str_replace('&', ' &amp;', $product->code) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', ' &amp;', $product->unit_name) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($product->qty) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: center"></td>';
                    $data .= '<td style="border: 1px solid black; text-align: center"></td>';
                    $data .= '<td style="border: 1px solid black; text-align: center"></td>';
                    $data .= '<td style="border: 1px solid black; text-align: center"></td>';
                    $data .= '</tr>';
                }
            }
        }
        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 70px; text-align: center; border: 1px solid black;"><b>STT</b></th>
                    <th rowspan="2" style="width: 70px; text-align: center; border: 1px solid black;"><b>Nhà Kho</b></th>
                    <th rowspan="2" style="width: 70px; text-align: center; border: 1px solid black;"><b>Vị trí</b></th>
                    <th rowspan="2" style="width: 450px; text-align: center; border: 1px solid black;"><b>Tên hàng</b></th>
                    <th rowspan="2" style="width: 200px; text-align: center; border: 1px solid black;"><b>Mã hàng</b></th>
                    <th rowspan="2" style="width: 70px; text-align: center; border: 1px solid black;"><b>ĐVT</b></th>
                    <th rowspan="2" style="width: 70px; text-align: center; border: 1px solid black;"><b>SL tồn</b></th>
                    <th colspan="4" style="width: 400px; text-align: center; border: 1px solid black;"><b>Chi tiết tồn theo công ty</b></th>
                </tr>
                <tr>
                    <th style="width: 70px; text-align: center; border: 1px solid black;"><b>Công ty</b></th>
                    <th style="width: 190px; text-align: center; border: 1px solid black;"><b>Lô</b></th>
                    <th style="width: 70px; text-align: center; border: 1px solid black;"><b>SL</b></th>
                    <th style="width: 70px; text-align: center; border: 1px solid black;"><b>Cộng</b></th>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }


    public function getProductTableForResultAttribute() {
        $data = '';

        $items = $this->items;
        $stt = 1;
        foreach ($items as $index => $item) {
            $rowspan = $item['products']->map(function ($product) {
                return $product['companies']->map(function ($company) {
                    return $company['details']->map(function ($detail) {
                        return $detail['results'];
                    });
                });
            })->flatten();
            $rowspan = count($rowspan);

            $products = $item->products;

            foreach ($products as $index_product => $product) {
                $rowspan_product = $product['companies']->map( function($company) {
                    return $company['details']->map( function($detail) {
                        return $detail['results'];
                    });
                })->flatten();
                $rowspan_product = count($rowspan_product);

                $companies = $product->companies;
                $company_shift = $companies->shift();
                $rowspan_company_detail = $company_shift['details']->map( function($detail) {
                    return $detail['results'];
                })->flatten();
                $rowspan_company_detail = count($rowspan_company_detail);

                $company_detail_shift = $company_shift->details->shift();
                $rowspan_company_result = count($company_detail_shift->results);
                $company_detail_result_shift = $company_detail_shift->results->shift();

                if ($rowspan_product > 0) {
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black; text-align: center" rowspan="' . $rowspan_product . '">' . $stt . '</td>';
                    if ($index_product == 0) {
                        $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan . '">' . str_replace('&', '&amp;',$item->position->house ? $item->position->house->code : '').'</td>';
                        $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan . '">' . str_replace('&', '&amp;',$item->position_code) . '</td>';
                    }
                    $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan_product . '">' . str_replace('&', '&amp;',$product->product->name) . '</td>';
                    $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan_product . '">' . str_replace('&', '&amp;',$product->product->code) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_product . '">' . str_replace('&', '&amp;',$product->unit_name) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right" rowspan="' . $rowspan_product . '">' . formatCurrency($product->qty) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_company_detail . '">' . str_replace('&', '&amp;',$company_shift->company_code) . ' <span style="color:#ff0000;">('. formatCurrency($company_shift->qty) .')</span></td>';
                    $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_company_result . '">' . str_replace('&', '&amp;',$company_detail_shift->lot->lot_number) . ' <span style="color:#ff0000;">('. formatCurrency($company_detail_shift->qty) .')</span></td>';
                    $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($company_detail_result_shift->qty) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', '&amp;',$company_detail_result_shift->unit->name) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;'.($company_detail_result_shift->qty != $company_detail_result_shift->real_qty ? 'color:#ff0000;' : '').' ">' . ($this->is_update_result ? formatCurrency($company_detail_result_shift->real_qty) : "") . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: left; color:#ff0000;">' . str_replace('&', '&amp;',$company_detail_result_shift->note) . '</td>';
                    $data .= '</tr>';

                    if ($rowspan_company_result > 1) {
                        foreach ($company_detail_shift->results as $key => $result) {
                            $data .= '<tr>';
                            $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($result->qty) . '</td>';
                            $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', '&amp;',$result->unit->name) . '</td>';
                            $data .= '<td style="border: 1px solid black; text-align: right; '.($result->qty != $result->real_qty ? 'color:#ff0000;' : '').'">' . ($this->is_update_result ? formatCurrency($result->real_qty) : "") . '</td>';
                            $data .= '<td style="border: 1px solid black; text-align: left; color:#ff0000;">' . str_replace('&', '&amp;',$result->note) . '</td>';
                            $data .= '</tr>';
                        }
                    }

                    foreach ($company_shift->details as $key => $detail) {
                        $results = $detail->results;
                        $rowspan_company_result = count($results);
                        $result_shift = $results->shift();

                        $data .= '<tr>';
                        $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_company_result . '">' . str_replace('&', '&amp;',$detail->lot->lot_number) . ' <span style="color:#ff0000;">('. formatCurrency($detail->qty) .')</span></td>';
                        $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($result_shift->qty) . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', '&amp;',$result_shift->unit->name) . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: right; '.($result_shift->qty != $result_shift->real_qty ? 'color:#ff0000;' : '').'">' . ($this->is_update_result ? formatCurrency($result_shift->real_qty) : "") . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: left; color:#ff0000;">' . str_replace('&', '&amp;',$result_shift->note) . '</td>';
                        $data .= '</tr>';

                        if ($rowspan_company_result > 1) {
                            foreach ($results as $key => $result) {
                                $data .= '<tr>';
                                $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($result->qty) . '</td>';
                                $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', '&amp;',$result->unit->name) . '</td>';
                                $data .= '<td style="border: 1px solid black; text-align: right; '.($result->qty != $result->real_qty ? 'color:#ff0000;' : '').'">' . ($this->is_update_result ? formatCurrency($result->real_qty) : "") . '</td>';
                                $data .= '<td style="border: 1px solid black; text-align: left; color:#ff0000;">' . str_replace('&', '&amp;',$result->note) . '</td>';
                                $data .= '</tr>';
                            }
                        }
                    }

                    foreach ($companies as $index_company => $company) {
                        $rowspan_company_detail = $company['details']->map( function($detail) {
                            return $detail['results'];
                        })->flatten();
                        $rowspan_company_detail = count($rowspan_company_detail);

                        $details = $company->details;
                        $detail_shift = $details->shift();
                        $detail_result_shift = $detail_shift->results->shift();

                        $data .= '<tr>';
                        $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_company_detail . '">' . str_replace('&', '&amp;',$company->company_code) . ' <span style="color:#ff0000;">('. formatCurrency($company->qty) .')</span></td>';
                        $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', '&amp;',$detail_shift->lot->lot_number) . ' <span style="color:#ff0000;">('. formatCurrency($detail_shift->qty) .')</span></td>';
                        $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($detail_result_shift->qty) . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', '&amp;',$detail_result_shift->unit->name) . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: right; '.($detail_result_shift->qty != $detail_result_shift->real_qty ? 'color:#ff0000;' : '').'">' . ($this->is_update_result ? formatCurrency($detail_result_shift->real_qty) : "") . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: left; color:#ff0000;">' . str_replace('&', '&amp;',$detail_result_shift->note) . '</td>';
                        $data .= '</tr>';

                        if (count($detail_shift->results) > 1) {
                            foreach ($detail_shift->results as $key => $result) {
                                $data .= '<tr>';
                                $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($result->qty) . '</td>';
                                $data .= '<td style="border: 1px solid black; text-align: left">' . str_replace('&', '&amp;',$result->unit->name) . '</td>';
                                $data .= '<td style="border: 1px solid black; text-align: right; '.($result->qty != $result->real_qty ? 'color:#ff0000;' : '').'">' . ($this->is_update_result ? formatCurrency($result->real_qty) : "") . '</td>';
                                $data .= '<td style="border: 1px solid black; text-align: left; color:#ff0000;">' . str_replace('&', '&amp;',$result->note) . '</td>';
                                $data .= '</tr>';
                            }
                        }

                        foreach ($details as $key => $detail) {
                            $results = $detail->results;
                            $rowspan_company_result = count($results);
                            $result_shift = $results->shift();

                            $data .= '<tr>';
                            $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_company_result . '">' . str_replace('&', '&amp;',$detail->lot->lot_number) . ' <span style="color:#ff0000;">('. formatCurrency($detail->qty) .')</span></td>';
                            $data .= '<td style="text-align: right; border: 1px solid black;">' . formatCurrency($result_shift->qty) . '</td>';
                            $data .= '<td style="text-align: left; border: 1px solid black;">' . str_replace('&', '&amp;',$result_shift->unit->name) . '</td>';
                            $data .= '<td style="text-align: right; border: 1px solid black; '.($result_shift->qty != $result_shift->real_qty ? 'color:#ff0000;' : '').'">' . ($this->is_update_result ? formatCurrency($result_shift->real_qty) : "") . '</td>';
                            $data .= '<td style="text-align: left; color:#ff0000; border: 1px solid black;">' . str_replace('&', '&amp;',$result_shift->note) . '</td>';
                            $data .= '</tr>';

                            if ($rowspan_company_result > 1) {
                                foreach ($results as $key => $result) {
                                    $data .= '<tr>';
                                    $data .= '<td style="text-align: right; border: 1px solid black;">' . formatCurrency($result->qty) . '</td>';
                                    $data .= '<td style="text-align: left; border: 1px solid black;">' . str_replace('&', '&amp;',$result->unit->name) . '</td>';
                                    $data .= '<td style="text-align: right; border: 1px solid black; '.($result->qty != $result->real_qty ? 'color:#ff0000;' : '').'">' . ($this->is_update_result ? formatCurrency($result->real_qty) : "") . '</td>';
                                    $data .= '<td style="text-align: left; color:#ff0000; border: 1px solid black;">' . str_replace('&', '&amp;',$result->note) . '</td>';
                                    $data .= '</tr>';
                                }
                            }
                        }
                    }
                } else {
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black;">' . str_replace('&', '&amp;',$product->product_name) . '</td>';
                    $data .= '<td style="border: 1px solid black;">' . str_replace('&', '&amp;',$product->code) . '</td>';
                    $data .= '<td style="text-align: left; border: 1px solid black;">' . str_replace('&', '&amp;',$product->unit_name) . '</td>';
                    $data .= '<td style="text-align: right; border: 1px solid black;">' . formatCurrency($product->qty) . '</td>';
                    $data .= '<td style="text-align: center; border: 1px solid black;"></td>';
                    $data .= '<td style="text-align: center; border: 1px solid black;"></td>';
                    $data .= '<td style="text-align: center; border: 1px solid black;"></td>';
                    $data .= '<td style="text-align: center; border: 1px solid black;"></td>';
                    $data .= '<td style="text-align: center; border: 1px solid black;"></td>';
                    $data .= '<td style="text-align: center; border: 1px solid black;"></td>';
                    $data .= '</tr>';
                }
                $stt += 1;
            }
        }
        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 50px; text-align: center; border: 1px solid black;"><b>STT</b></th>
                    <th rowspan="2" style="width: 70px; text-align: center; border: 1px solid black;"><b>Nhà Kho</b></th>
                    <th rowspan="2" style="width: 70px; text-align: center; border: 1px solid black;"><b>Vị trí</b></th>
                    <th rowspan="2" style="width: 350px; text-align: center; border: 1px solid black;"><b>Tên hàng</b></th>
                    <th rowspan="2" style="width: 200px; text-align: center; border: 1px solid black;"><b>Mã hàng</b></th>
                    <th rowspan="2" style="width: 50px; text-align: center; border: 1px solid black;"><b>ĐVT</b></th>
                    <th rowspan="2" style="width: 50px; text-align: center; border: 1px solid black;"><b>SL tồn</b></th>
                    <th colspan="4" style="width: 400px; text-align: center; border: 1px solid black;"><b>Chi tiết tồn theo công ty</b></th>
                    <th rowspan="2" style="width: 50px; text-align: center; border: 1px solid black;"><b>Thực kiểm</b></th>
                    <th rowspan="2" style="width: 100px; text-align: center; border: 1px solid black;"><b>Ghi chú</b></th>
                </tr>
                <tr>
                    <th style="width: 70px; text-align: center; border: 1px solid black;"><b>Công ty</b></th>
                    <th style="width: 190px; text-align: center; border: 1px solid black;"><b>Lô</b></th>
                    <th style="width: 50px; text-align: center; border: 1px solid black;"><b>SL</b></th>
                    <th style="width: 50px; text-align: center; border: 1px solid black;"><b>ĐVT kiểm kê</b></th>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }



    public static function searchByFilter($request, $request_type = 'plan') {
        $query = self::query()->with([
            'employee_create' => withInfo(),
            'warehouses' => function($q) {
                $q->select(['warehouses.id', 'warehouses.code', 'warehouses.name']);
            }
        ]);

        if ($request_type == 'plan') {
            $query->where('type', self::KE_HOACH_KIEM_KE);
            $permissions = [
                'is_all_company' => 'Tổng kiểm kê kho theo vị trí - tổng công ty',
                'is_company' => 'Tổng kiểm kê kho theo vị trí',
            ];
        } else if ($request_type == 'result') {
            $query->where('type', self::KIEM_KE);
            $permissions = [
                'is_all_company' => 'Xem phiếu kiểm kê vị trí - theo tổng công ty',
                'is_company' => 'Xem phiếu kiểm kê vị trí - theo công ty',
            ];
        }

        if ($request->type == 'all') {
            if (auth()->user()->can($permissions['is_all_company'])) {
            } else if (auth()->user()->can($permissions['is_company'])) {
                $query->where('company_id', auth()->user()->info->company_id);
            } else {
                $query->where('created_by', auth()->user()->id);
            }
            $query->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } else if ($request->type == 'wait-approve' && auth()->user()->can('Lập phiếu kiểm kê kho theo vị trí')) {
            $warehouse_ids = WarehouseStocker::where('stocker_id', auth()->user()->id)->pluck('warehouse_id')->toArray();
            $query->where('status', self::DANG_KIEM)->whereHas('warehouses', function($q) use ($warehouse_ids) {
                $q->whereIn('warehouse_id', $warehouse_ids);
            });
        } else if ($request->type == 'wait-approve-result' && auth()->user()->can('Ban kiểm soát duyệt kết quả kiểm kê')) {
            $query->where('status', self::KK_CHO_DUYET);
        } else {
            $query->where('created_by', auth()->user()->id);
        }

        if (!empty($request->created_by)) {
            $query = $query->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $query = $query->where('approver_id', $request->approver);
        }

        if (!empty($request->warehouse)) {
            $ids = PositionInventoryHasWarehouse::where('warehouse_id', $request->warehouse)->pluck('position_inventory_id')->toArray();
            $query = $query->whereIn('id', $ids);
        }

        if (!empty($request->house)) {
            $ids = PositionInventoryHasHouse::where('house_id', $request->house)->pluck('position_inventory_id')->toArray();
            $query = $query->whereIn('id', $ids);
        }

        if (!empty($request->row)) {
            $ids = PositionInventoryHasRow::where('row_id', $request->row)->pluck('position_inventory_id')->toArray();
            $query = $query->whereIn('id', $ids);
        }

        if (!empty($request->space)) {
            $ids = PositionInventoryHasSpace::where('space_id', $request->space)->pluck('position_inventory_id')->toArray();
            $query = $query->whereIn('id', $ids);
        }

        if (!empty($request->position)) {
            $ids = PositionInventoryHasPosition::where('position_id', $request->position)->pluck('position_inventory_id')->toArray();
            $query = $query->whereIn('id', $ids);
        }

        if (!empty($request->product_seach)) {
            $query = $query->whereHas('items', function($que) use ($request) {
                $que->whereHas('products', function ($q) use ($request) {
                    $q->where('code', 'like' , "%".$request->product_seach."%")
                    ->orWhere('product_name', 'like' , "%".$request->product_seach."%");
                });
            });
        }

        if (!empty($request->code)) {
            $query = $query->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $query = $query->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $query = $query->orderBy('created_at', 'DESC');
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        return $query;
    }

    public function generateCode() {
        $prefix = $this->type == self::KE_HOACH_KIEM_KE ? 'KHKKVT' : 'KKVT';
        $this->code = $this->company->code."-".$prefix."-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncItems($items) {
        $inventory_item_ids = PositionInventoryItem::where('parent_id', $this->id)->pluck('id')->toArray();
        $inventory_item_product_ids = PositionInventoryItemProduct::whereIn('parent_id', $inventory_item_ids)->pluck('id')->toArray();
        PositionInventoryItemProductDetailResult::where('position_inventory_id', $this->id)->delete();
        PositionInventoryItemProductCompany::where('position_inventory_id', $this->id)->delete();
        PositionInventoryItemProductDetail::whereIn('parent_id', $inventory_item_product_ids)->delete();
        PositionInventoryItemProduct::whereIn('id', $inventory_item_product_ids)->delete();
        PositionInventoryItem::whereIn('id', $inventory_item_ids)->delete();
        foreach($items as $i) {
            $position = Position::where('id', $i['position_id'])->whereIn('warehouse_id', $this->warehouse_ids)->firstOrFail();
            $inventory_item = new PositionInventoryItem();
            $inventory_item->parent_id = $this->id;
            $inventory_item->position_id = $i['position_id'];
            $inventory_item->position_name = $position->name;
            $inventory_item->position_code = $position->code;
            $inventory_item->warehouse_id = $position->warehouse_id;
            $inventory_item->save();

            foreach($i['products'] as $p) {
                $product = Product::find($p['product_id']);
                $inventory_item_product = new PositionInventoryItemProduct();
                $inventory_item_product->parent_id = $inventory_item->id;
                $inventory_item_product->product_id = $p['product_id'];
                $inventory_item_product->product_name = $product->name;
                $inventory_item_product->code = $product->code;
                $inventory_item_product->model_id = $product->model_id;
                $inventory_item_product->model_name = $product->model->name;
                $inventory_item_product->unit_id = $product->base_unit->id;
                $inventory_item_product->unit_name = $product->base_unit->name;
                $inventory_item_product->qty = $p['qty'] ?? 0;
                $inventory_item_product->save();
                foreach ($p['companies'] as $company) {
                    $com = new PositionInventoryItemProductCompany();
                    $com->position_inventory_item_id = $inventory_item->id;
                    $com->position_inventory_item_product_id = $inventory_item_product->id;
                    $com->position_inventory_id = $this->id;
                    $com->company_id = $company['company_id'];
                    $com->company_code = $company['company_code'];
                    $com->qty = $company['qty'] ?? 0;
                    $com->save();

                    foreach($company['details'] as $d) {
                        $lot = WarehouseImportLot::where('id', $d['import_lot_id'])->firstOrFail();
                        $inventory_item_product_detail = new PositionInventoryItemProductDetail();
                        $inventory_item_product_detail->position_inventory_item_product_company_id = $com->id;
                        $inventory_item_product_detail->parent_id = $inventory_item_product->id;
                        $inventory_item_product_detail->import_lot_id = $d['import_lot_id'];
                        $inventory_item_product_detail->lot_number = $lot->lot_number;
                        $inventory_item_product_detail->qty = $d['qty'];
                        $inventory_item_product_detail->real_qty = $d['qty'];
                        $inventory_item_product_detail->save();
                        if (isset($d['results'])) {
                            foreach ($d['results'] as $res) {
                                $result = new PositionInventoryItemProductDetailResult();
                                $result->position_inventory_item_product_detail_id = $inventory_item_product_detail->id;
                                $result->position_inventory_item_product_company_id = $com->id;
                                $result->position_inventory_item_product_id = $inventory_item_product->id;
                                $result->position_inventory_item_id = $inventory_item->id;
                                $result->position_inventory_id = $this->id;
                                $result->qty = $res['qty'] ?? 0;
                                $result->unit_id = $res['unit_id'] ?? 0;
                                $result->unit_coefficient = $res['unit_coefficient'] ?? 1;
                                $result->save();

                            }
                        }

                    }

                }

            }
        }
    }

    public function syncMembers($members) {
        PositionInventoryMember::where('parent_id', $this->id)->delete();
        foreach($members as $m) {
            $employee = Employee::findOrFail($m['employee_id']);
            $role = Role::findOrFail($m['role_id']);
            $member = new PositionInventoryMember();
            $member->parent_id = $this->id;
            $member->employee_id = $m['employee_id'];
            $member->department_id = $employee->info->department_id;
            $member->role_id = $m['role_id'];
            $member->role_name = $role->display_name;
            $member->save();
        }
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
                    $q->whereNotIn('we.status', [1, 6])->orWhere('pe.status', '!=', 1);
                })->first();
            if ($export) return true;
            $import = WarehouseImportLot::from('warehouse_import_lots as wil')
                ->join('warehouse_imports as wi', 'wil.parent_id', '=', 'wi.id')
                ->leftJoin('product_imports as pi', 'pi.warehouse_import_id', '=', 'wi.id')
                ->where('wil.product_id', $p->product_id)
                ->whereIn('wi.warehouse_id', $warehouse_ids)
                ->where(function($q) {
                    $q->whereNotIn('wi.status', [1])->orWhere('pi.status', '!=', 1);
                })->first();
            if ($import) return true;
        }
        return false;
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
            $rows .= '<td style="border: 1px solid black; text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. $item->code .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. $item->warehouse_names .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Số phiếu</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Ngày kiểm kê</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Kho</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Người lập</b></td>
                    <td style="border: 1px solid black; text-align: center"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function printListDataForResults($data)
    {
        $rows = '';
        foreach ($data as $index => $item) {
            if (isset($item->status)) {
                $status = array_find_el(self::KK_STATUSES, function($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }

            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. $item->code .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. $item->parent->code .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. $item->warehouse_names .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. ($item->approver_id ? $item->approver->fullname : '') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. ($item->approve_time ? Carbon::parse($item->approve_time)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Số phiếu</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Kế hoạch KK</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Ngày kiểm kê</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Kho</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Người lập</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Người duyệt</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Ngày duyệt</b></td>
                    <td style="border: 1px solid black; text-align: center"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
