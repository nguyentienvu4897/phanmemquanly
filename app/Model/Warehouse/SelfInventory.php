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
use App\Model\Product\Unit;
use App\Model\Warehouse\Inventory\SelfInventoryRequest;
use App\Model\Warehouse\Inventory\SelfInventoryRequestAll;
use App\Model\Warehouse\Inventory\WarehouseInventoryExport;
use App\Model\Warehouse\Inventory\WarehouseInventoryImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;

class SelfInventory extends BaseModel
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

    const DANG_KIEM = 1;
    const CHO_KT_DUYET = 2;
    const DANG_TAO = 3;
    const CHO_XU_LY = 4;
    const DANG_XU_LY = 5;
    const HOAN_THANH = 6;
    const KHONG_DUYET = 7;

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
            'id' => self::CHO_KT_DUYET,
            'name' => 'Chờ KT duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_XU_LY,
            'name' => 'Chờ xử lý',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_XU_LY,
            'name' => 'Đang xử lý',
            'type' => 'danger'
        ],
        [
            'id' => self::HOAN_THANH,
            'name' => 'Hoàn thành',
            'type' => 'success'
        ],
        [
            'id' => self::KHONG_DUYET,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
    ];

    public function products () {
        return $this->hasMany(SelfInventoryProduct::class, 'parent_id','id');
    }

    public function warehouses ()
    {
        return $this->belongsToMany(Warehouse::class, SelfInventoryHasWarehouse::class, 'self_inventory_id', 'warehouse_id');
    }

    public function company_rentals()
    {
        return $this->belongsToMany(Company::class, SelfInventoryCompanyRental::class, 'self_inventory_id', 'company_id');
    }

    public function members ()
    {
        return $this->hasMany(SelfInventoryMember::class, 'parent_id', 'id');
    }

    public function other_products ()
    {
        return $this->hasMany(SelfInventoryOtherProduct::class, 'self_inventory_id', 'id');
    }

    public function self_inventory_request ()
    {
        return $this->belongsTo(SelfInventoryRequest::class, 'self_inventory_request_id', 'id');
    }

    public function self_inventory_request_all ()
    {
        return $this->belongsTo(SelfInventoryRequestAll::class, 'self_inventory_request_all_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    public static function getDataForEdit($id) {
        $object = self::getDataForShow($id);
        $company_rental_ids = $object->company_rentals()->pluck('company_id')->toArray();
        $products = [];
        foreach($object->products as $p) {
            array_push($products, Product::getDataForInventory($p->product_id, $object->warehouse_ids, $company_rental_ids));
        }
        $result = $object->toArray();
        $result['products'] = $products;
        $result['self_inventory_request_id'] = $object->self_inventory_request_id ?? "";
        $result['self_inventory_request_code'] = $object->self_inventory_request->code ?? "";
        $result['self_inventory_request_all_id'] = $object->self_inventory_request_all_id ?? "";
        $result['self_inventory_request_all_code'] = $object->self_inventory_request_all->code ?? "";
        return $result;
    }

    public static function getDataForShow($id) {
        $data = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'positions' => function($q1) {
                            $q1->with([
                                'details' => function($q2) {
                                    $q2->with([
                                        'company',
                                        'results'
                                    ]);
                                },
                                'warehouse'
                            ]);
                        },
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
                'other_products.positions',
                'members',
                'company_rentals' => function ($q) {
                    $q->select(['companies.id', 'companies.code', 'companies.name']);
                },
                'warehouses' => function($q) {
                    $q->select(['warehouses.id', 'warehouses.name', 'warehouses.code']);
                },
                'employee_create' => withInfo()
            ])->firstOrFail();
        $data->self_inventory_request_code = $data->self_inventory_request->code ?? '';
        return $data;
    }

    public function getForWarehouseInventoryImport ($warehouse_id) {
        $need_inventory_imports = [];
        foreach($this->products as $p) {
            $product_diff_qty = 0;
            $has_diff = false;
            foreach($p->positions as $po) {
                foreach($po->details as $d) {
                    foreach($d->results as $res) {
                        $product_diff_qty += $res->diff_qty;
                        if ($res->diff_qty > 0 && (abs($res->diff_qty) != $res->handled_qty && !$res->status)) {
                            $has_diff = true;
                        }
                    }
                }
            }
            if ($product_diff_qty != 0 && $has_diff) {
                $need_inventory_imports[] = $p->product_id;
            }
        }

       $data = SelfInventoryProductPositionDetailResult::query()
        ->select([
            'result.id as self_inventory_result_id',
            'pos.position_id',
            'pos.position_code',
            'pos_product.model_id',
            'pos_product.model_name',
            'result.diff_qty',
            'result.handled_qty',
            'result.unit_coefficient',
            'result.unit_id',
            'result.unit_name',
            'pos_detail.import_lot_id',
            'pos_detail.lot_number',
            'pos_product.product_name',
            'pos_product.product_id',
            'pos_product.code',
            DB::raw('(abs(result.diff_qty) - result.handled_qty) as qty')
        ])
        ->from('self_inventory_product_position_detail_results as result')
        ->where('result.self_inventory_id', $this->id)
        ->leftJoin('self_inventory_products as pos_product', 'pos_product.id', '=', 'result.self_inventory_product_id')
        ->leftJoin('self_inventory_product_position_details as pos_detail', 'pos_detail.id', '=', 'result.self_inventory_product_position_detail_id')
        ->leftJoin('self_inventory_product_positions as pos', 'pos.id', '=', 'result.self_inventory_product_position_id')
        ->where('pos.warehouse_id', $warehouse_id)
        ->whereIn('pos_product.product_id', $need_inventory_imports)
        ->where('result.diff_qty', '>', 0)
        ->where('result.status', 0)
        ->get();

        return $data;

    }

    public static function reportSearchData ($request) {

        $date_from = $request->date_from;
        $date_to = $request->date_to;

        $query = SelfInventoryProductPositionDetailResult::query()
        ->from('self_inventory_product_position_detail_results as result')
        ->select([
            'inventory.id as self_inventory_id',
            'inventory.code as self_inventory_code',
            'inventory_product.product_id',
            'inventory_product.product_name',
            'inventory_product.code as product_code',
            'inventory_product.model_id',
            'inventory_product.model_name',
            'inventory.note',
            DB::raw('SUM(result.diff_qty) as raw_qty'),
            DB::raw('abs(SUM(result.diff_qty)) as qty'),
        ])
        ->leftJoin('self_inventories as inventory', 'inventory.id', '=', 'result.self_inventory_id')
        ->leftJoin('self_inventory_products as inventory_product', 'inventory_product.id', '=', 'result.self_inventory_product_id')
        ->where('inventory.status', SelfInventory::HOAN_THANH);

        if ($request->self_inventory_request_all_id) {
            $query->where('inventory.self_inventory_request_all_id', $request->self_inventory_request_all_id);
        }

        if ($request->product_id) {
            $query->where('inventory_product.product_id', $request->product_id);
        }

        if (!empty($request->warehouse_ids)) {
            $inventory_ids = SelfInventoryHasWarehouse::query()->whereIn('warehouse_id', $request->warehouse_ids)->pluck('self_inventory_id')->toArray();
            $query->whereIn('inventory.id', $inventory_ids);
        }

        if (!empty($request->company_rental_ids)) {
            $inventory_ids = SelfInventoryCompanyRental::query()->whereIn('company_id', $request->company_rental_ids)->pluck('self_inventory_id')->toArray();
            $query->whereIn('inventory.id', $inventory_ids);
        }

        $query->whereDate('inventory.inventory_date', '>=', $date_from)
        ->whereDate('inventory.inventory_date', '<=', $date_to)

        ->groupBy('result.self_inventory_product_id')
        ->havingRaw('qty != 0');

        return $query->get();
    }

    public function getForWarehouseInventoryExport ($warehouse_id) {
        $need_inventory_exports = [];
        foreach($this->products as $p) {
            $product_diff_qty = 0;
            $has_diff = false;
            foreach($p->positions as $po) {
                foreach($po->details as $d) {
                    foreach($d->results as $res) {
                        $product_diff_qty += $res->diff_qty;
                        if ($res->diff_qty < 0 && (abs($res->diff_qty) != $res->handled_qty && !$res->status)) {
                            $has_diff = true;
                        }
                    }
                }
            }
            if ($product_diff_qty != 0 && $has_diff) {
                $need_inventory_exports[] = $p->product_id;
            }
        }

       $data = SelfInventoryProductPositionDetailResult::query()
        ->select([
            'result.id as self_inventory_result_id',
            'pos.position_id',
            'pos.position_code',
            'pos_product.model_id',
            'pos_product.model_name',
            'result.diff_qty',
            'result.handled_qty',
            'result.unit_coefficient',
            'result.unit_id',
            'result.unit_name',
            'pos_detail.import_lot_id',
            'pos_detail.lot_number',
            'pos_product.product_name',
            'pos_product.product_id',
            'pos_product.code',
            DB::raw('(abs(result.diff_qty) - result.handled_qty) as qty')
        ])
        ->from('self_inventory_product_position_detail_results as result')
        ->where('result.self_inventory_id', $this->id)
        ->leftJoin('self_inventory_products as pos_product', 'pos_product.id', '=', 'result.self_inventory_product_id')
        ->leftJoin('self_inventory_product_position_details as pos_detail', 'pos_detail.id', '=', 'result.self_inventory_product_position_detail_id')
        ->leftJoin('self_inventory_product_positions as pos', 'pos.id', '=', 'result.self_inventory_product_position_id')
        ->where('pos.warehouse_id', $warehouse_id)
        ->whereIn('pos_product.product_id', $need_inventory_exports)
        ->where('result.diff_qty', '<', 0)
        ->where('result.status', 0)
        ->get();

        return $data;

    }

    public function getWarehouseIdsAttribute() {
        return SelfInventoryHasWarehouse::where('self_inventory_id', $this->id)->pluck('warehouse_id')->toArray();
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Phiếu kiểm kê theo mặt hàng';
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_KIEM_KE'] = Carbon::parse($this->inventory_date)->format("d/m/Y");
        $result['KHO'] = $this->warehouse_names;
        $result['GHI_CHU'] = $this->note;
        $result['NHAN_XET'] = $this->comment;
        $result['CHI_TIET'] = $this->product_table;
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $result['COLSPAN'] = 10;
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
            if (isset($item->self_inventory_request_id)) {
                $self_inventory_code = $item->self_inventory_request->code;
            }
            if (isset($item->self_inventory_request_all_id)) {
                $self_inventory_code = $item->self_inventory_request_all->code;
            }

            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. $item->code .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. ($self_inventory_code ?? '') .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. Carbon::parse($item->inventory_date)->format('d/m/Y') .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. $item->warehouse_names .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. ($item->approver_id ? $item->approver->fullname : '') .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. ($item->approve_time ? Carbon::parse($item->approve_time)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. ($status ? $status['name'] : '') .'</td>';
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
            $rowspan = $product['positions']->map(function ($position) {
                return $position['details']->map(function ($detail) {
                        return $detail['results'];
                });
            })->flatten();
            $rowspan = count($rowspan);
            $positions = $product->positions;
            $position_shift = $positions->shift();
            $rowspan_position = $position_shift['details']->map( function($detail) {
                return $detail['results'];
            })->flatten();
            $rowspan_position = count($rowspan_position);
            $position_detail_shift = $position_shift->details->shift();
            $rowspan_company_result = count($position_detail_shift->results);
            $position_detail_result_shift = $position_detail_shift->results->shift();

            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black; text-align: center" rowspan="' . ($rowspan + 1) . '" >' . ($index + 1) . '</td>';
            $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan . '">' . $product->product_name . '</td>';
            $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan . '">' . $product->code . '</td>';
            $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan_position . '">' . $position_shift->position->code . '<span style="color:#ff0000;">('. formatCurrency($position_shift->qty) .')</span></td>';
            $data .= '<td style="border: 1px solid black; text-align: center" rowspan="' . $rowspan_company_result . '">' . $position_detail_shift->company->code . '</td>';
            $data .= '<td style="border: 1px solid black; text-align: left;" rowspan="' . $rowspan_company_result . '">' . $position_detail_shift->lot->lot_number . '</td>';
            $data .= '<td style="border: 1px solid black; text-align: right;">' . formatCurrency($position_detail_result_shift->qty) . '</td>';
            $data .= '<td style="border: 1px solid black; text-align: center;">' . $position_detail_result_shift->unit->name . '</td>';
            $data .= '<td style="border: 1px solid black; text-align: center; '.($position_detail_result_shift->qty != $position_detail_result_shift->real_qty ? 'color:#ff0000;' :'').'">' . ($this->is_update_result ? formatCurrency($position_detail_result_shift->real_qty) :'') . '</td>';
            $data .= '<td style="border: 1px solid black; text-align: center; color:#ff0000;">' . $position_detail_result_shift->note . '</td>';
            $data .= '</tr>';

            foreach ($position_detail_shift->results as $key => $result) {
                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black; text-align: center">' . formatCurrency($result->qty) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: center">' . $result->unit->name . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: center; '.($result->qty != $result->real_qty ? 'color:#ff0000;' :'').'">' . ($this->is_update_result ? formatCurrency($result->real_qty) :'') . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: center; color:#ff0000;">' . $result->note . '</td>';
                $data .= '</tr>';
            }

            foreach ($position_shift->details as $key => $detail) {
                $results = $detail->results;
                $rowspan_company_result = count($results);
                $result_shift = $results->shift();

                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black; text-align: center" rowspan="' . $rowspan_company_result . '">' . $detail->company->code . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_company_result . '">' . $detail->lot->lot_number . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($result_shift->qty) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: center">' . $result_shift->unit->name . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: center; '.($result_shift->qty != $result_shift->real_qty ? 'color:#ff0000;' :'').'">' . ( $this->is_update_result ? formatCurrency($result_shift->real_qty) :'') . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: center; color:#ff0000;">' . $result_shift->note . '</td>';
                $data .= '</tr>';

                foreach ($results as $key => $result) {
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black; text-align: center">' . formatCurrency($result->qty) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: center">' . $result->unit->name . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: center; '.($result->qty != $result->real_qty ? 'color:#ff0000;' :'').'">' . ($this->is_update_result ? formatCurrency($result->real_qty) :'') . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: center; color:#ff0000;">' . $result->note . '</td>';
                    $data .= '</tr>';
                }
            }

            foreach ($product->positions as $index_product => $position) {
                $rowspan_position = $position['details']->map( function($detail) {
                        return $detail['results'];
                    })->flatten();
                $rowspan_position = count($rowspan_position);
                $details = $position->details;
                $detail_shift = $details->shift();
                $rowspan_company_result = count($detail_shift->results);
                $detail_result_shift = $detail_shift->results->shift();

                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black;" rowspan="' . $rowspan_position . '">' . $position->position->code . '<span style="color:#ff0000;">('. $position->qty .')</span></td>';
                $data .= '<td style="border: 1px solid black; text-align: center" rowspan="' . $rowspan_company_result . '">' . $detail_shift->company->code . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_company_result . '">' . $detail_shift->lot->lot_number . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($detail_result_shift->qty) . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: center">' . $detail_result_shift->unit->name . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: center; '.($detail_result_shift->qty != $detail_result_shift->real_qty ? 'color:#ff0000;' :'').'">' . ($this->is_update_result ? formatCurrency($detail_result_shift->real_qty) :'') . '</td>';
                $data .= '<td style="border: 1px solid black; text-align: center; color:#ff0000;">' . $detail_result_shift->note . '</td>';
                $data .= '</tr>';

                foreach ($detail_shift->results as $key => $result) {
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black; text-align: center">' . formatCurrency($result->qty) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: center">' . $result->unit->name . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: center; '.($result->qty != $result->real_qty ? 'color:#ff0000;' :'').'">' . ($this->is_update_result ? formatCurrency($result->real_qty) :'') . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: center; color:#ff0000;">' . $result->note . '</td>';
                    $data .= '</tr>';
                }

                foreach ($details as $key => $detail) {
                    $results = $detail->results;
                    $rowspan_company_result = count($results);
                    $result_shift = $results->shift();

                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black; text-align: center" rowspan="' . $rowspan_company_result . '">' . $detail->company->code . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: left" rowspan="' . $rowspan_company_result . '">' . $detail->lot->lot_number . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right">' . formatCurrency($result_shift->qty) . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: center">' . $result_shift->unit->name . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: center; '.($result_shift->qty != $result_shift->real_qty ? 'color:#ff0000;' :'').'">' . ($this->is_update_result ? formatCurrency($result_shift->real_qty) :'') . '</td>';
                    $data .= '<td style="border: 1px solid black; text-align: center; color:#ff0000;">' . $result_shift->note . '</td>';
                    $data .= '</tr>';

                    foreach ($results as $key => $result) {
                        $data .= '<tr>';
                        $data .= '<td style="border: 1px solid black; text-align: center">' . formatCurrency($result->qty) . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: center">' . $result->unit->name . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: center; '.($result->qty != $result->real_qty ? 'color:#ff0000;' :'').'">' . ($this->is_update_result ? formatCurrency($result->real_qty) :'') . '</td>';
                        $data .= '<td style="border: 1px solid black; text-align: center; color:#ff0000;">' . $result->note . '</td>';
                        $data .= '</tr>';
                    }
                }
            }
            $data .= '<tr>';
            $data .= '<td colspan="5" rowspan="1" style="border: 1px solid black; text-align: center;"><b>Cộng</b></td>';
            $data .= '<td colspan="1" rowspan="1" style="border: 1px solid black; text-align: right;"><b>' . $product->qty . '</b></td>';
            $data .= '<td colspan="1" rowspan="1" style="border: 1px solid black; text-align: center;"><b>' . $product->unit_name . '</b></td>';
            $data .= '<td colspan="2" rowspan="1" style="border: 1px solid black;text-align: center;"></td>';
            $data .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 650px"><b>Tên hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px"><b>Mã hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Vị trí</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Công ty</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px"><b>Lô</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL tồn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>ĐVT kiểm kê</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Thực kiểm</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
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

    public function updateWarehouse() {

    }

    public static function searchByFilter($request) {
        $result = self::query()->with([
            'employee_create' => withInfo(),
            'warehouses' => function($q) {
                $q->select(['warehouses.id', 'warehouses.code', 'warehouses.name']);
            }
        ]);

        $permissions = [
            'is_all_company' => 'Xem phiếu kiểm kê hàng hóa - theo tổng công ty',
            'is_company' => 'Xem phiếu kiểm kê hàng hóa - theo công ty',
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
        } else if ($request->type == 'wait-approve' && auth()->user()->can('Ban kiểm soát duyệt kết quả kiểm kê')) {
            $result->where('status', self::CHO_KT_DUYET);
        } else {
            $result->where('created_by', auth()->user()->id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->warehouse_id)) {
            $ids = SelfInventoryHasWarehouse::where('warehouse_id', $request->warehouse_id)->pluck('self_inventory_id')->toArray();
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
            // dd($request->productName);
            $ids = SelfInventoryProduct::where('product_name', 'like', '%'.$request->productName.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = SelfInventoryProduct::where('code', 'like', '%'.$request->productCode.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function generateCode() {
        $code_company = auth()->user()->info->company->code;
        $this->code = $code_company.".KKK-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncProducts($products) {
        $inventory_product_ids = SelfInventoryProduct::where('parent_id', $this->id)->pluck('id')->toArray();
        $inventory_product_position_ids = SelfInventoryProductPosition::whereIn('parent_id', $inventory_product_ids)->pluck('id')->toArray();
        SelfInventoryProductPositionDetailResult::where('self_inventory_id', $this->id)->delete();
        SelfInventoryProductPositionDetail::whereIn('parent_id', $inventory_product_position_ids)->delete();
        SelfInventoryProductPosition::whereIn('id', $inventory_product_position_ids)->delete();
        SelfInventoryProduct::whereIn('id', $inventory_product_ids)->delete();
        foreach($products as $p) {
            $product = Product::find($p['product_id']);
            $inventory_product = new SelfInventoryProduct();
            $inventory_product->parent_id = $this->id;
            $inventory_product->product_id = $p['product_id'];
            $inventory_product->product_name = $product->name;
            $inventory_product->code = $product->code;
            $inventory_product->model_id = $product->model_id;
            $inventory_product->model_name = $product->model->name;
            $inventory_product->unit_id = $product->base_unit->id;
            $inventory_product->unit_name = $product->base_unit->name;
            $inventory_product->qty = $p['qty'];
            $inventory_product->company_rental_qtys = $p['company_rental_qtys'] ?? [];
            $inventory_product->sell_price = $product->base_price;
            $inventory_product->save();

            foreach($p['positions'] as $po) {
                $position = Position::where('id', $po['position_id'])->whereIn('warehouse_id', $this->warehouse_ids)->first();
                $inventory_product_position = new SelfInventoryProductPosition();
                $inventory_product_position->parent_id = $inventory_product->id;
                $inventory_product_position->position_id = $po['position_id'];
                $inventory_product_position->position_name = $position->name;
                $inventory_product_position->position_code = $position->code;
                $inventory_product_position->warehouse_id = $position->warehouse_id;
                $inventory_product_position->qty = $po['qty'] ?? 0;
                $inventory_product_position->save();

                foreach($po['details'] as $d) {
                    $lot = WarehouseImportLot::where('id', $d['import_lot_id'])->firstOrFail();
                    $inventory_product_position_detail = new SelfInventoryProductPositionDetail();
                    $inventory_product_position_detail->parent_id = $inventory_product_position->id;
                    $inventory_product_position_detail->import_lot_id = $d['import_lot_id'];
                    $inventory_product_position_detail->lot_number = $lot->lot_number;
                    $inventory_product_position_detail->qty = $d['qty'];
                    $inventory_product_position_detail->handled_qty = 0;
                    $inventory_product_position_detail->company_id = $d['company_id'] ?? null;
                    $inventory_product_position_detail->save();

                    foreach($d['results'] as $res) {
                        $unit = Unit::query()->find($res['unit_id']);
                        $result = new SelfInventoryProductPositionDetailResult();
                        $result->self_inventory_product_position_detail_id = $inventory_product_position_detail->id;
                        $result->self_inventory_product_position_id = $inventory_product_position->id;
                        $result->self_inventory_product_id = $inventory_product->id;
                        $result->self_inventory_id = $this->id;
                        $result->qty = $res['qty'] ?? 0;
                        $result->unit_id = $res['unit_id'] ?? 0;
                        $result->unit_name = $unit->name;
                        $result->unit_coefficient = $res['unit_coefficient'] ?? 1;
                        $result->save();
                    }
                }
            }
        }
    }

    public function syncOtherProducts ($other_products) {
        SelfInventoryOtherProduct::where('self_inventory_id', $this->id)->delete();
        if (isset($other_products)) {
            foreach ($other_products as $other_product) {
                $other = new SelfInventoryOtherProduct();
                $product = Product::find($other_product['product_id']);
                if ($product) {
                    $other->product_id = $other_product['product_id'];
                    $other->self_inventory_id = $this->id;
                    $other->product_name = $product->name;
                    $other->code = $product->code;
                    $other->model_id = $product->model_id;
                    $other->model_name = $product->model->name;
                    $other->unit_id = $product->base_unit->id;
                    $other->unit_name = $product->base_unit->name;
                    $other->qty = $other_product['qty'] ?? 0;
                } else {
                    $unit = Unit::findOrFail($other_product['unit_id']);
                    $other->product_name = $other_product['product_name'];
                    $other->self_inventory_id = $this->id;
                    $other->qty = $other_product['qty'] ?? 0;
                    $other->unit_id = $other_product['unit_id'];
                    $other->unit_name = $unit->name;
                }
                $other->save();

                foreach ($other_product['positions'] as $po) {
                    $position = Position::where('id', $po['position_id'])->whereIn('warehouse_id', $this->warehouse_ids)->first();
                    $other_position = new SelfInventoryOtherProductPosition();
                    $other_position->self_inventory_other_product_id = $other->id;
                    $other_position->self_inventory_id = $this->id;
                    $other_position->position_id = $po['position_id'];
                    $other_position->position_name = $position->name;
                    $other_position->position_code = $position->code;
                    $other_position->warehouse_id = $position->warehouse_id ;
                    $other_position->real_qty = $po['real_qty'] ?? 0;
                    $other_position->save();

                }
            }
        }

    }

    public function syncMembers ($members) {
        SelfInventoryMember::where('parent_id', $this->id)->delete();
        foreach($members as $m) {
            $employee = Employee::findOrFail($m['employee_id']);
            $role = Role::findOrFail($m['role_id']);
            $member = new SelfInventoryMember();
            $member->parent_id = $this->id;
            $member->employee_id = $m['employee_id'];
            $member->department_id = $employee->info->department_id;
            $member->role_id = $m['role_id'];
            $member->role_name = $role->display_name;
            $member->save();
        }
    }

    public function removeFromDB() {
        $inventory_product_ids = SelfInventoryProduct::where('parent_id', $this->id)->pluck('id')->toArray();
        $inventory_product_position_ids = SelfInventoryProductPosition::whereIn('parent_id', $inventory_product_ids)->pluck('id')->toArray();
        SelfInventoryProductPositionDetail::whereIn('parent_id', $inventory_product_position_ids)->delete();
        SelfInventoryProductPosition::whereIn('id', $inventory_product_position_ids)->delete();
        SelfInventoryProduct::whereIn('id', $inventory_product_ids)->delete();
        SelfInventoryHasWarehouse::where('self_inventory_id', $this->id)->delete();
        $this->delete();
    }

    public function canView() {
        return true;
    }

    public function canEdit() {
        return ($this->status == 3)&& Auth::user()->id == $this->created_by;
    }

    public function canUpdateResult() {
        return ($this->status == self::DANG_KIEM || $this->status == self::KHONG_DUYET) && Auth::user()->id == $this->created_by;
    }

    public function canHandle() {
        return ($this->status == self::CHO_XU_LY || $this->status == self::DANG_XU_LY) && auth()->user()->can('Xử lý phiếu kiểm kê hàng hóa');
    }

    public function canApprove() {
        return $this->status == self::CHO_KT_DUYET && auth()->user()->can('Kế toán kho');
    }

    public function canPositionTransfer () {
        $has_position_transfer = PositionTransfer::query()->where('self_inventory_id', $this->id)->first();
        return $this->canHandle() && $this->needTransfer() && !$has_position_transfer;
    }

    public function canInventoryImport() {
        $has_warehouse_import = WarehouseInventoryImport::query()->where('self_inventory_id', $this->id)->first();
        return $this->canHandle() && $this->needInventoryImport() && !$has_warehouse_import;
    }

    public function canInventoryExport() {
        $has_inventory_export = WarehouseInventoryExport::query()->where('self_inventory_id', $this->id)->first();

        return $this->canHandle() && $this->needInventoryExport() && !$has_inventory_export;
    }

    public function needTransfer() {
        $need_transfer = false;
        foreach($this->products as $p) {
            $product_diff_qty = 0;
            $has_diff = false;
            foreach($p->positions as $po) {
                foreach($po->details as $d) {
                    foreach($d->results as $res) {
                        $product_diff_qty += $res->diff_qty;
                        if ($res->diff_qty < 0 && (abs($res->diff_qty) != $res->handled_qty && !$res->status)) {
                            $has_diff = true;
                        }
                    }
                }
            }
            if ($product_diff_qty == 0 && $has_diff) {
                $need_transfer = true;
            }
        }
        return $need_transfer;
    }

    public function needInventoryImport () {
        $need_import = false;
        foreach($this->products as $p) {
            $product_diff_qty = 0;
            $has_diff = false;
            foreach($p->positions as $po) {
                foreach($po->details as $d) {
                    foreach($d->results as $res) {
                        $product_diff_qty += $res->diff_qty;
                        if ($res->diff_qty > 0 && (abs($res->diff_qty) != $res->handled_qty && !$res->status)) {
                            $has_diff = true;
                        }
                    }
                }
            }
            if ($product_diff_qty != 0 && $has_diff) {
                $need_import = true;
            }
        }
        return $need_import;
    }

    public function needInventoryExport () {
        $need_export = false;
        foreach($this->products as $p) {
            $product_diff_qty = 0;
            $has_diff = false;
            foreach($p->positions as $po) {
                foreach($po->details as $d) {
                    foreach($d->results as $res) {
                        $product_diff_qty += $res->diff_qty;
                        if ($res->diff_qty < 0 && (abs($res->diff_qty) != $res->handled_qty && !$res->status)) {
                            $has_diff = true;
                        }
                    }
                }
            }
            if ($product_diff_qty != 0 && $has_diff) {
                $need_export = true;
            }
        }
        return $need_export;
    }

    public function getHandleCompletedAttribute() {
        return !$this->needTransfer() && !$this->needInventoryExport() && !$this->needInventoryImport();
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

    public function validateProducts ($products) {
        $status = true;
        $message = '';
        $valid_products = [];
        $self_inventory_ids = SelfInventory::query()->where('self_inventory_request_all_id', $this->self_inventory_request_all_id)->pluck('id')->toArray();
        foreach ($products as $product) {
            $self_product = SelfInventoryProduct::query()->whereIn('parent_id', $self_inventory_ids)->where('product_id', $product['product_id'])->first();
            if ($self_product) {
                $status = false;
                $message = 'Hàng hóa đã lập phiếu kiểm kê';
                $valid_products[] = $self_product->product_id;
            }
        }
        return [$status, $message, $valid_products];
    }

    public static function getDataForTransfer ($id, $warehouse_id) {
        return SelfInventoryProductPositionDetailResult::query()
        ->select([
            'result.id as self_inventory_result_id',
            'pos.position_id',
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
        ->from('self_inventory_product_position_detail_results as result')
        ->where('result.self_inventory_id', $id)
        ->leftJoin('self_inventory_products as pos_product', 'pos_product.id', '=', 'result.self_inventory_product_id')
        ->leftJoin('self_inventory_product_position_details as pos_detail', 'pos_detail.id', '=', 'result.self_inventory_product_position_detail_id')
        ->leftJoin('self_inventory_product_positions as pos', 'pos.id', '=', 'result.self_inventory_product_position_id')
        ->where('pos.warehouse_id', $warehouse_id)
        ->where('result.diff_qty', '<', 0)
        ->where('result.status', 0)
        ->get();

    }

    public static function getTablePrintSelfInventoryReport($data)
    {
        $rows = '';
        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: left">'. $item->product_name .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: left">'. $item->model_name .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: left">'. $item->product_code .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: right">'. ($item->raw_qty > 0 ? formatCurrency($item->qty) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: right">'. ($item->raw_qty < 0 ? formatCurrency($item->qty) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: left">'. $item->self_inventory_code .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Tên hàng hóa</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Model</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Mã hàng</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>SL thừa</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>SL thiếu</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>Phiếu kiểm kê</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function getTable4ExcelSelfInventoryReport($data)
    {
        $rows = '';
        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: left">'. $item->product_name .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: left">'. $item->model_name .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: left">'. $item->product_code .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: right">'. ($item->raw_qty > 0 ? formatCurrency($item->qty) : '-') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: right">'. ($item->raw_qty < 0 ? formatCurrency($item->qty) : '-') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: left">'. $item->self_inventory_code .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 320px;"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px;"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px;"><b>Mã hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px;"><b>SL thừa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px;"><b>SL thiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px;"><b>Phiếu kiểm kê</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
