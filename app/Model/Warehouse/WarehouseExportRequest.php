<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Model\Product\Unit;
use App\Contract;
use App\Model\Product\ProductUnit;
use Auth;
use \Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use Illuminate\Support\Facades\Log;
use \stdClass;

class WarehouseExportRequest extends ExportModel
{
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $employee_create = null;
            if ($model->product_export_request_id) {
                $productExportRequest = $model->product_export_request;
                $employee_create = $productExportRequest->employee_create;
            } elseif ($model->join_export_request_id) {
                $joinExportRequest = $model->join_export_request;
                $employee_create = $joinExportRequest->employee_create;
            } elseif ($model->split_export_request_id) {
                $splitExportRequest = $model->split_export_request;
                $employee_create = $splitExportRequest->employee_create;
            }
            if ($employee_create) {
                $info = auth()->user()->info;
                $model->employee_created_request_id = $employee_create->id;
                $model->company_id = $info->company_id;
                $model->department_id = $info->department_id;
                $model->part_id = $info->part_id;
                $model->save();
            }
        });
    }

    public static function getTransferTypes()
    {
        return [self::XUAT_DIEU_CHUYEN_CUNG_THU_KHO, self::XUAT_DIEU_KHO_NOI_BO];
    }

    public function parent()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequest', 'product_export_request_id', 'id');
    }

    public function product_export_request()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequest', 'product_export_request_id', 'id');
    }

    public function join_export_request()
    {
        return $this->belongsTo('App\Model\Warehouse\JoinExportRequest', 'join_export_request_id', 'id');
    }

    public function split_export_request()
    {
        return $this->belongsTo('App\Model\Warehouse\SplitExportRequest', 'split_export_request_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Warehouse\WarehouseExportRequestDetail', 'parent_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function contract()
    {
        return $this->belongsTo('App\Contract', 'contract_id', 'id');
    }

    public function service_contract()
    {
        return $this->belongsTo('App\Model\Sale\ServiceContract', 'service_contract_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function import_warehouse()
    {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'import_warehouse_id', 'id');
    }

    public function warehouse_export()
    {
        return $this->hasOne('App\Model\Warehouse\WarehouseExport', 'warehouse_export_request_id', 'id');
    }

    public function firm_contract_tab()
    {
        return $this->hasOne(FirmContractTab::class);
    }

    public function tabs()
    {
        return $this->hasMany(WarehouseExportRequestTab::class, 'parent_id');
    }

    public function getRequestAttribute()
    {
        if ($this->type == self::XUAT_GHEP) return $this->join_export_request;
        return $this->product_export_request;
    }

    // public function getIsCompletedAttribute() {
    //     if ($this->status != 1 || !$this->warehouse_export) return false;
    //     return $this->warehouse_export->is_completed;
    // }

    public static function getDataForEdit($id)
    {
        $req = WarehouseExportRequest::where('id', $id)
            ->with([
                'parent' => function ($query) {
                    $query->with([
                        'contract' => function ($q) {
                            $q->select(['id', 'code', 'type']);
                        },
                        'firm_contract' => function ($q) {
                            $q->select(['id', 'code']);
                        },
                        'wr_service_contract' => function ($q) {
                            $q->select(['id', 'code']);
                        },
                        'employee_create' => withInfo(),
                        'customer' => function ($q) {
                            $q->select(['id', 'code']);
                        },
                        'products'
                    ]);
                },
                'join_export_request' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->with([
                                'recipe_products'
                            ]);
                        },
                    ]);
                },
                'split_export_request' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->with([
                                'recipe_products'
                            ]);
                        },
                    ]);
                },
                'products' => function ($q) {
                    $q->where('detail_type', WarehouseExportRequestDetail::HANG_HOA)->with(['acc_warehouses']);
                },
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'tabs.products'
            ])
            ->firstOrFail();
        $result = $req->toArray();
        return $result;
    }

    public static function getDataForShow($id)
    {
        $req = WarehouseExportRequest::where('id', $id)
            ->with([
                'parent' => function ($query) {
                    $query->with([
                        'contract' => function ($q) {
                            $q->select(['id', 'code', 'type']);
                        },
                        'firm_contract' => function ($q) {
                            $q->select(['id', 'code']);
                        },
                        'wr_service_contract' => function ($q) {
                            $q->select(['id', 'code']);
                        },
                        'products',
                        'employee_create' => withInfo(),
                    ]);
                },
                'join_export_request' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->with([
                                'recipe_products'
                            ]);
                        },
                    ]);
                },
                'split_export_request' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->with([
                                'recipe_products'
                            ]);
                        },
                    ]);
                },
                'products' => function ($q) {
                    $q->where('need_export', true)
                        ->where('detail_type', WarehouseExportRequestDetail::HANG_HOA)
                        ->with(['accessories', 'acc_warehouses']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'warehouse' => function ($q) {
                    $q->select(['id', 'name', 'code']);
                },
                'import_warehouse' => function ($q) {
                    $q->select(['id', 'name', 'code']);
                },
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->where('need_export', true);
                        }
                    ]);
                }
            ])
            ->firstOrFail();
        $result = $req->toArray();
        if ($result['firm_contract_id']) {
            $products = $result['parent']['products'];
            foreach ($products as $key => $product) {
                $products[$key]['price'] = $product['price'] + $product['extra_price'];
            }
            $result['parent']['products'] = $products;
        }
        return $result;
    }

    public static function getDataForWarehouseExport($id)
    {
        $req = WarehouseExportRequest::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->where('need_export', true)
                        ->select(['*', 'qty as request_qty', 'unit_id as export_unit_id'])
                        ->with([
                            'units' => withUnits(),
                        ]);
                },
                'employee_create' => withInfo(),
                'contract' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'warehouse' => function ($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'product_export_request' => function ($q) {
                    $q->select(['id', 'transition_type', 'total_km_expected']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['qty as request_qty', 'warehouse_export_request_tab_products.*'])->where('need_export', true);
                        }
                    ]);
                }
            ])
            ->firstOrFail();
        $result = $req->toArray();
        if (isset($result['tabs'])) {
            $tabs = [];
            foreach ($result['tabs'] as $tab) {
                if (count($tab['products'])) $tabs[] = $tab;
            }
            $result['tabs'] = $tabs;
        }
        return $result;
    }

    public static function getDataForWarehouseTransfer($id)
    {
        $req = WarehouseExportRequest::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->where('need_export', true)
                        ->select(['*', 'qty as request_qty']);
                },
                'warehouse' => function ($q) {
                    $q->select(['id', 'name', 'code']);
                },
                'import_warehouse' => function ($q) {
                    $q->select(['id', 'name', 'code']);
                },
                'employee_create' => withInfo()
            ])
            ->firstOrFail();
        $result = $req->toArray();
        return $result;
    }

    public function getPrintDataAttribute()
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_HOP_DONG'] = $this->request->contract ? $this->request->contract->code : '';
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_XUAT_PHIEU'] = date('d/m/Y');
        $result['LOAI_XUAT'] = self::TYPES[$this->type];
        $result['MA_KH'] = $this->customer ? $this->customer->code : '';
        $result['TEN_KH'] = $this->customer_name;
        $result['NGUOI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_name : $this->customer_contact_name;
        $result['DIEN_THOAI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_mobile : $this->customer_contact_phone;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['DIA_CHI_KH'] = $this->customer_address;
        $result['SDT_KH'] = $this->customer_mobile;
        $result['NGUOI_YEU_CAU'] = $this->request->employee_create->fullname;
        $result['SDT_NGUOI_YEU_CAU'] = $this->request->employee_create->info->telephone;
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['NGAY_YEU_CAU'] = Carbon::parse($this->request->created_at)->format("d/m/Y");
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['PHONG_BAN'] = $this->department;
        $result['DIEN_THOAI'] = $this->employee_phone;
        $result['EMAIL'] = $this->employee_email;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute()
    {
        $data = '';
        foreach ($this->products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td>' . $product->model_name . '</td>';
            $data = $data . '<td>' . $product->code . '</td>';
            $data = $data . '<td>' . $product->brand_name . '</td>';
            $data = $data . '<td>' . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Mã hàng hóa</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>ĐV</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '<tr>
                <td style="text-align: center" colspan="6"><b>Tổng cộng</b></td>
                <td style="text-align: center"><b>' . formatCurrency($this->sum_qty) . '</b></td>
            </tr>
            </tbody>
        </table>';
        return $result;
    }

    public function getPrintMoveDataAttribute()
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['NGAY_XUAT_PHIEU'] = date('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->department;
        $result['DIEN_THOAI'] = $this->employee_phone;
        $result['EMAIL'] = $this->employee_email;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->move_product_table;
        return $result;
    }

    public function getMoveProductTableAttribute()
    {
        $data = '';
        $total_qty = 0;
        foreach ($this->products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td style="text-align: center">' . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '</tr>';
            $total_qty += $product->qty;
        }
        $footer = '<tr>';
        $footer .= '<td style="text-align: center" colspan="3"><b>Tổng cộng</b></td>';
        $footer .= '<td style="text-align: center">' . formatCurrency($total_qty) . '</td>';
        $footer .= '</tr>';
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa, dịch vụ</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>A</b></td>
                    <td style="text-align: center"><b>B</b></td>
                    <td style="text-align: center"><b>C</b></td>
                    <td style="text-align: center"><b>D</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data . $footer .
            '</tbody>
        </table>';
        return $result;
    }

    public function getSumQtyAttribute()
    {
        $result = 0;
        foreach ($this->products as $p) {
            if ($p->need_export) $result += $p->qty;
        }
        return $result;
    }

    public static function searchByFilter($request)
    {
        $result = WarehouseExportRequest::with([
            'product_export_request' => function ($q) {
                $q->with([
                    'customer', 'employee_create' => withInfo(true),
                ]);
            },
            'join_export_request' => function ($q) {
                $q->with([
                    'employee_create' => withInfo(true),
                ]);
            },
            'employee_create' => withInfo(),
            'approver' => withInfo(),
        ]);

        if ($request->type == 'warehouse') {
            $result = $result->where('status', '!=', 3)->whereIn('warehouse_id', Auth::user()->stocker_warehouse_ids);
        } else if ($request->type == 'all') {
            $user = Auth::user();
            if ($user->can('Xem đề nghị xuất kho theo tổng công ty')) {
            } elseif ($user->can('Xem đề nghị xuất kho theo công ty')) {
                $result = $result->where('company_id', $user->info->company_id);
            } elseif ($user->can('Xem đề nghị xuất kho theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $result = $result->whereIn('department_id', $department_ids);
            } else if (Auth::user()->can('Thủ kho')) {
                $result = $result->whereIn('warehouse_id', Auth::user()->stocker_warehouse_ids);
            } else {
                $result = $result->where('created_by', $user->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } else if($request->type == 'for-approve') {
            $result->where('status', 2)->whereIn('warehouse_id', Auth::user()->stocker_warehouse_ids);
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }
        if ($productExportRequest = $request->get('product_export_request')) {
            $result = $result->whereHas('product_export_request', function ($sql) use ($productExportRequest) {
                $sql->where('code', $productExportRequest);
            });
        }
        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->export_type)) {
            $result = $result->where('type', $request->export_type);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->request_code)) {
            $result = $result->where(function ($q) use ($request) {
                $product_request_ids = ProductExportRequest::where('code', 'like', '%' . $request->request_code . '%')->pluck('id')->toArray();
                $join_request_ids = JoinExportRequest::where('code', 'like', '%' . $request->request_code . '%')->pluck('id')->toArray();
                $q->whereIn('product_export_request_id', $product_request_ids)->orWhereIn('join_export_request_id', $join_request_ids);
            });
        }

        if (!empty($request->requester)) {
            $result = $result->where(function ($q) use ($request) {
                $product_request_ids = ProductExportRequest::where('created_by', $request->requester)->pluck('id')->toArray();
                $join_request_ids = JoinExportRequest::where('created_by', $request->requester)->pluck('id')->toArray();
                $q->whereIn('product_export_request_id', $product_request_ids)->orWhereIn('join_export_request_id', $join_request_ids);
            });
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->product_name)) {
            $warehouse_export_request_ids = WarehouseExportRequestDetail::where('product_name', 'like', '%' . $request->product_name . '%')
                ->orWhere('code', 'like', '%' . $request->product_name . '%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $warehouse_export_request_ids);
        }

        if (!empty($request->customer)) {
            $result = $result->whereHas('product_export_request', function ($q) use ($request) {
                $q->whereHas('customer', function ($q) use ($request) {
                    $q->where('customers.id', $request->customer);
                });
            });
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }
        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', $request->endDate);
        }

        return $result;
    }

    public function getCanExportFromPrepickAttribute()
    {
        return $this->type == self::XUAT_BD_SC || $this->type == self::XUAT_BAN_HD_HANG || (($this->type == self::XUAT_HANG_THUONG || $this->type == self::XUAT_HANG_KM) &&
                $this->contract && $this->contract->can_prepick_export);
    }

    public function getOnlyExportFromPrepickAttribute()
    {
        return ($this->type == self::XUAT_HANG_THUONG && $this->contract && ($this->contract->type == Contract::HOP_DONG_THANH_LY || $this->contract->type == Contract::DON_HANG_THANH_LY));
    }

    public function validateProducts($products, $tabs = [])
    {
        $json = new stdClass();
        $json->success = false;
        $json->message = "Kho không đủ số lượng. Vui lòng cập nhật lại số liệu!";
        // Nếu xuất ghép thì check đủ các hàng hóa thành phần
        if ($this->type == self::XUAT_GHEP) {
            $obj = [];
            foreach ($this->join_export_request->products as $p) {
                foreach ($p->recipe_products as $rp) {
                    $unit_coefficient = Product::getUnitCoefficient($rp['product_id'], $rp['unit_id']);
                    $qty = $rp['qty'] * $unit_coefficient;
                    if (!isset($obj[$p['product_id']])) $obj[$rp['product_id']] = 0;
                    $obj[$rp['product_id']] += $qty;
                }
            }
            foreach ($obj as $index => $qty) {
                $infoEmployee = auth()->user()->info;
                $accounting_warehouse_ids = AccountingWarehouse::query()->where([
                    'warehouse_id' => $this->warehouse_id,
                    'company_id' => $infoEmployee->company_id])->pluck('id')->toArray();
                $warehouse_ids = $accounting_warehouse_ids;
                $params = [
                    'except' => $this->id
                ];
                $stock = Product::getAccountingStockDetail($index, $warehouse_ids, $params);
                if (!$stock || ($stock->in_stock - $stock->in_promotion_stock) < $qty) return $json;
            }
        }
        // Nếu là xuất tách thì check đủ các hàng hóa cần tách
        else if ($this->type == self::XUAT_TACH) {
            $obj = [];
            foreach ($this->split_export_request->products as $p) {
                $infoEmployee = auth()->user()->info;
                $accounting_warehouse_ids = AccountingWarehouse::query()->where([
                    'warehouse_id' => $this->warehouse_id,
                    'company_id' => $infoEmployee->company_id])->pluck('id')->toArray();
                $warehouse_ids = $accounting_warehouse_ids;
                $params = [
                    'unit_id' => $p->unit_id,
                    'except' => $this->id
                ];
                $stock = Product::getAccountingStockDetail($p->product_id, $warehouse_ids, $params);
                if (!$stock || ($stock->in_stock - $stock->in_promotion_stock) < $p->qty) return $json;
            }
        }
        // Còn lại check đủ số lượng và k vượt quá sl trên yêu cầu xuất hàng
        else {
            $employee_id = $this->parent->created_by;
            $accessories = [];
            $obj = [];
            $products_qty = [];
            foreach ($products as $p) {
                if ($p['need_export'] != 'true' || !$p['qty']) continue;
                $products_qty[$p['product_id'] . '|' . $p['unit_id']] = (floor($p['qty']) == $p['qty']) ? intval($p['qty']) : (float) $p['qty'];
                $unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
                if (!isset($obj[$p['product_id']])) $obj[$p['product_id']] = 0;
                $obj[$p['product_id']] += $p['qty'] * $unit_coefficient;

                $req_product = ProductExportRequestDetail::where('parent_id', $this->product_export_request_id)
                    ->where('detail_type', ProductExportRequestDetail::HANG_HOA)
                    ->where('product_id', $p['product_id'])
                    ->where('unit_id', $p['unit_id']);
                if ($this->type == self::XUAT_BD_SC) $req_product = $req_product->where('wr_service_contract_item_id', $p['wr_service_contract_item_id']);
                $req_product = $req_product->firstOrFail();
                if ($p['qty'] > $req_product->qty) {
                    $json->message = "Không thể đề nghị xuất quá số lượng yêu cầu!";
                    return $json;
                }
            }

            if ($tabs && count($tabs) > 0) {
                $tab_products_qty = [];
                foreach ($tabs as $tab) {
                    foreach ($tab['products'] as $product) {
                        if($product['need_export'] == 'true' && $product['qty']) {
                            $key = $product['product_id'] . '|' . $product['unit_id'];
                            if (!isset($tab_products_qty[$key])) {
                                $tab_products_qty[$key] = 0;
                            }
                            $tab_products_qty[$key] += $product['qty'];
                        }
                    }
                }

                if (array_diff($tab_products_qty, $products_qty) || array_diff($products_qty, $tab_products_qty)) {
                    $json->message = "Số lượng hàng hóa ở các nhóm không khớp, vui lòng kiểm tra lại";
                    return $json;
                }
            }

            foreach ($accessories as $p) {
                if (!$p['qty']) continue;
                $unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
                if (!isset($obj[$p['product_id']])) $obj[$p['product_id']] = 0;
                $obj[$p['product_id']] += $p['qty'] * $unit_coefficient;
            }
            foreach ($obj as $index => $qty) {
                $infoEmployee = auth()->user()->info;
                $accounting_warehouse_ids = AccountingWarehouse::query()->where([
                    'warehouse_id' => $this->warehouse_id,
                    'company_id' => $infoEmployee->company_id])->pluck('id')->toArray();
                $warehouse_ids = $accounting_warehouse_ids;
                $params = [
                    'employee_id' => $employee_id,
                    'customer_id' => $this->customer_id,
                    'except' => $this->id
                ];
                $stock = Product::getAccountingStockDetail($index, $warehouse_ids, $params);
                if ($this->type == self::XUAT_GUI) {
                    if (!$stock || $stock->hold_qty < $qty) return $json;
                }
                // Chỉ được xuất từ sl giữ
                else if ($this->only_export_from_prepick) {
                    if (!$stock || $stock->prepick_qty < $qty) return $json;
                }
                // Được xuất từ cả sl tồn và sl giữ
                else if ($this->can_export_from_prepick) {
                    if (!$stock || ((min($stock->in_stock + $stock->prepick_qty, $stock->in_warehouse) - $stock->in_promotion_stock) < $qty)) return $json;
                }
                // chi được xuất từ sl khuyến mại
                else if ($this->type == self::XUAT_KM_HD_HANG) {
                    if (!$stock || $stock->in_promotion_stock < $qty) return $json;
                }
                // Chỉ được xuất từ sl tồn
                else {
                    if (!$stock || ($stock->in_stock - $stock->in_promotion_stock) < $qty) {
                        Log::info($stock);
                        return $json;
                    }
                }
            }
        }
        $json->success = true;
        return $json;
    }

    public function syncProducts($products)
    {
        WarehouseExportRequestAccessory::where('warehouse_export_request_id', $this->id)->delete();
        WarehouseExportRequestDetailAccounting::where('warehouse_export_request_id', $this->id)->delete();
        WarehouseExportRequestDetail::where('parent_id', $this->id)->delete();
        if ($this->type == self::XUAT_GHEP) {
            $products = [];
            foreach ($this->join_export_request->products as $p) {
                foreach ($p->recipe_products as $rp) {
                    $exist = array_find_index($products, function ($el) use ($rp) {
                        return $el['product_id'] == $rp->product_id && $el['unit_id'] == $rp->unit_id;
                    });
                    if ($exist != -1) $products[$exist]['qty'] += $rp->qty;
                    else array_push($products, [
                        'product_id' => $rp->product_id,
                        'unit_id' => $rp->unit_id,
                        'qty' => $rp->qty,
                    ]);
                }
            }

            foreach ($products as $p) {
                $product = Product::findOrFail($p['product_id']);
                $unit = Unit::findOrFail($p['unit_id']);
                $detail = new WarehouseExportRequestDetail();
                $detail->product_id = $p['product_id'];
                $detail->product_name = $product->name;
                $detail->need_export = 1;
                $detail->model_id = $product->model_id;
                $detail->model_name = $product->model->name;
                $detail->unit_id = $unit->id;
                $detail->unit_name = $unit->name;
                $detail->brand_id = $product->brand_id;
                $detail->brand_name = $product->brand->name;
                $detail->code = $product->code;
                $detail->avatar = $product->avatar;
                $detail->qty = $p['qty'];
                $detail->parent_id = $this->id;
                $detail->detail_type = WarehouseExportRequestDetail::HANG_HOA;
                $detail->save();
            }
        } else if ($this->type == self::XUAT_TACH) {
            foreach ($this->split_export_request->products as $p) {
                $product = Product::findOrFail($p->product_id);
                $unit = Unit::findOrFail($p->unit_id);
                $detail = new WarehouseExportRequestDetail();
                $detail->product_id = $p->product_id;
                $detail->product_name = $product->name;
                $detail->need_export = 1;
                $detail->model_id = $product->model_id;
                $detail->model_name = $product->model->name;
                $detail->unit_id = $unit->id;
                $detail->unit_name = $unit->name;
                $detail->brand_id = $product->brand_id;
                $detail->brand_name = $product->brand->name;
                $detail->code = $product->code;
                $detail->avatar = $product->avatar;
                $detail->qty = $p->qty;
                $detail->parent_id = $this->id;
                $detail->detail_type = WarehouseExportRequestDetail::HANG_HOA;
                $detail->save();
            }
        } else {
            $accessories = [];
            foreach ($products as $p) {
                $product = ProductExportRequestDetail::where('parent_id', $this->product_export_request_id)
                    ->where('detail_type', ProductExportRequestDetail::HANG_HOA)
                    ->where('product_id', $p['product_id'])
                    ->where('unit_id', $p['unit_id'])
                    ->where('service_contract_item_product_id', setDefault($p, 'service_contract_item_product_id'))
                    ->where('wr_service_contract_item_id', setDefault($p, 'wr_service_contract_item_id'))
                    ->where('project_contract_tab_product_id', setDefault($p, 'project_contract_tab_product_id'))
                    ->where('firm_contract_tab_product_id', setDefault($p, 'firm_contract_tab_product_id'))
                    ->where('order_import_detail_id', setDefault($p, 'order_import_detail_id'))
                    ->where('inland_notify_detail_id', setDefault($p, 'inland_notify_detail_id'))
                    ->where('rule_inland_notify_detail_id', setDefault($p, 'rule_inland_notify_detail_id'))
                    ->firstOrFail();
                $detail = new WarehouseExportRequestDetail();
                $detail->product_id = $p['product_id'];
                $detail->service_contract_item_product_id = setDefault($p, 'service_contract_item_product_id');
                $detail->wr_service_contract_item_id = setDefault($p, 'wr_service_contract_item_id');
                $detail->project_contract_tab_product_id = setDefault($p, 'project_contract_tab_product_id');
                $detail->firm_contract_tab_product_id = setDefault($p, 'firm_contract_tab_product_id');
                $detail->order_import_detail_id = setDefault($p, 'order_import_detail_id');
                $detail->inland_notify_detail_id = setDefault($p, 'inland_notify_detail_id');
                $detail->rule_inland_notify_detail_id = setDefault($p, 'rule_inland_notify_detail_id');
                $detail->product_name = $product->product_name;
                $detail->need_export = ($p['need_export'] == 'true' && $p['qty'] > 0) ? 1 : 0;
                $detail->model_id = $product->model_id;
                $detail->model_name = $product->model_name;
                $detail->unit_id = $product->unit_id;
                $detail->unit_name = $product->unit_name;
                $detail->brand_id = $product->brand_id;
                $detail->brand_name = $product->brand_name;
                $detail->code = $product->code;
                $detail->avatar = $product->avatar;
                $detail->qty = $p['qty'];
                $detail->parent_id = $this->id;
                $detail->detail_type = WarehouseExportRequestDetail::HANG_HOA;
                $detail->save();

                // foreach ($p['acc_warehouses'] as $warehouse) {
                //     $w = new WarehouseExportRequestDetailAccounting();
                //     $w->accounting_warehouse_id = $warehouse['accounting_warehouse_id'];
                //     $w->warehouse_export_request_id = $this->id;
                //     $w->warehouse_export_request_detail_id = $detail->id;
                //     $w->product_id = $detail->product_id;
                //     $w->qty = $warehouse['qty'] ?? 0;
                //     $w->save();
                // }

                if (!$detail->need_export) continue;
            }
        }
    }

    public function syncTabs($tabs)
    {
        WarehouseExportRequestTabProduct::where('warehouse_export_request_id', $this->id)->delete();
        WarehouseExportRequestTab::where('parent_id', $this->id)->delete();

        foreach ($tabs as $tab) {
            $t = new WarehouseExportRequestTab();
            $t->parent_id = $this->id;
            $t->firm_contract_id = $this->firm_contract_id;
            $t->firm_contract_tab_id = $tab['firm_contract_tab_id'];
            $t->name = $tab['name'] ?? '';
            $t->save();
            $t->syncTabProducts($tab['products']);
        }
    }

    public function updateWarehouse()
    {
        if ($this->type == self::XUAT_GHEP) {
            $employee_id = $this->join_export_request->created_by;
            $this->join_export_request->status = JoinExportRequest::DA_DE_NGHI;
            $this->join_export_request->save();
        }
        else if ($this->type == self::XUAT_TACH) $employee_id = $this->split_export_request->created_by;
        else $employee_id = $this->product_export_request->created_by;
        $picked = [];
        foreach ($this->products as $p) {
            if (!$p->need_export || !$p->qty) continue;
            $unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
            $qty = $p->qty * $unit_coefficient;
            // $stock = Stock::where('warehouse_id', $this->warehouse_id)
            //     ->where('product_id', $p->product_id)
            //     ->firstOrFail();
            $params = [
                'employee_id' => $employee_id,
                'customer_id' => $this->customer_id,
                'except' => $this->id
            ];
            $stock_detail = Product::getAccountingStockDetail($p->product_id, [], $params);
            // $export_prepick_qty = 0;

            // Tính trước sẽ xuất bn từ sl giữ, bn từ sl tồn
            if ($this->type == self::XUAT_GUI) {
                $p->export_hold_qty = $qty;
            } else if ($this->only_export_from_prepick) {
                $p->export_prepick_qty = $qty;
            } else if ($this->can_export_from_prepick) {
                if (!isset($picked[$p->product_id])) $picked[$p->product_id] = 0;
                $can_prepick = $stock_detail->prepick_qty - $picked[$p->product_id];
                if ($qty > $can_prepick) {
                    $p->export_prepick_qty = $can_prepick;
                    $picked[$p->product_id] += $can_prepick;
                } else {
                    $p->export_prepick_qty = $qty;
                    $picked[$p->product_id] += $qty;
                }
            } else {
                $p->export_prepick_qty = 0;
            }

            $p->export_total_qty = $qty;
            $p->save();
        }
    }

    public function canEdit()
    {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView()
    {
        if ($this->status != 3 && Auth::user()->can('Trưởng phòng kế toán')) return true;
        if ($this->status != 3 && Auth::user()->isWarehouseStocker($this->warehouse_id)) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->product_export_request && $this->product_export_request->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canDeny()
    {
        return Auth::user()->isWarehouseStocker($this->warehouse_id) && $this->status == 2;
    }

    public function canApprove()
    {
        return Auth::user()->isWarehouseStocker($this->warehouse_id) && $this->status == 2 && !$this->transfer_same_stocker;
    }

    public function canCreateTransfer()
    {
        return Auth::user()->isWarehouseStocker($this->warehouse_id) && $this->status == 2 && $this->transfer_same_stocker;
    }

    function generateCode()
    {
        $this->code = "PDNXK-" . generateCode(5, $this->id);
        $this->save();
    }

    public function getTransferSameStockerAttribute()
    {
        return $this->type == self::XUAT_DIEU_CHUYEN_CUNG_THU_KHO;
    }

    public function getCanChangeWarehouseAttribute()
    {
        return !in_array($this->type, self::getTransferTypes()) && !($this->type == self::XUAT_HANG_THUONG && ($this->product_export_request->contract->type == Contract::HOP_DONG_THANH_LY || $this->product_export_request->contract->type == Contract::DON_HANG_THANH_LY));
    }

    public function getIsWarehouseTransferAttribute()
    {
        return in_array($this->type, self::getTransferTypes());
    }

    public function approve()
    {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("warehouseExportRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname . ' vừa duyệt đề nghị xuất kho: <b>' . $this->code . '</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $this->created_by, messageFromNotification($notification));

        if ($this->type == self::XUAT_GHEP) {
            $join_export_request = $this->join_export_request;
            $join_export_request->status = 4;
            $join_export_request->save();

            $notification = new Notification();
            $notification->url = route("joinExportRequest.show", $join_export_request->id, false);
            $notification->content = 'Yêu cầu xuất ghép: <b>' . $join_export_request->code . '</b> đang được xuất kho';
            $notification->status = 0;
            $notification->receiver_id = $join_export_request->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $join_export_request->created_by, messageFromNotification($notification));
        } else if ($this->type == self::XUAT_TACH) {
            $split_export_request = $this->split_export_request;
            $split_export_request->status = 4;
            $split_export_request->save();

            $notification = new Notification();
            $notification->url = route("splitExportRequest.show", $split_export_request->id, false);
            $notification->content = 'Yêu cầu xuất tách: <b>' . $split_export_request->code . '</b> đang được xuất kho';
            $notification->status = 0;
            $notification->receiver_id = $split_export_request->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $split_export_request->created_by, messageFromNotification($notification));
        } else {
            $product_export_request = $this->product_export_request;
            $product_export_request->status = 4;
            $product_export_request->save();

            if ($this->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                foreach ($product_export_request->product_transfer_requests as $r) {
                    $r->status = 5;
                    $r->save();
                }
            }

            $notification = new Notification();
            $notification->url = route("productExportRequest.show", $product_export_request->id, false);
            $notification->content = 'Yêu cầu xuất hàng: <b>' . $product_export_request->code . '</b> đang được xuất kho';
            $notification->status = 0;
            $notification->receiver_id = $product_export_request->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $product_export_request->created_by, messageFromNotification($notification));
        }
        Redis::publish("thu_kho_only_" . $this->warehouse_id, $this->activity_message);
    }

    public function cancel()
    {
        $this->status = 5;
        $this->is_complete = true;
        $this->save();

        if ($this->type == self::XUAT_GHEP) {
            $join_export_request = $this->join_export_request;
            $join_export_request->status = 6;
            $join_export_request->save();

            $notification = new Notification();
            $notification->url = route("joinExportRequest.show", $join_export_request->id, false);
            $notification->content = Auth::user()->fullname . ' vừa hủy yêu cầu xuất ghép: <b>' . $join_export_request->code . '</b>';
            $notification->status = 0;
            $notification->receiver_id = $join_export_request->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $join_export_request->created_by, messageFromNotification($notification));
        } else if ($this->product_export_request) {
            $product_export_request = $this->product_export_request;
            $product_export_request->status = 6;
            $product_export_request->is_completed = true;
            $product_export_request->save();

            $notification = new Notification();
            $notification->url = route("productExportRequest.show", $product_export_request->id, false);
            $notification->content = Auth::user()->fullname . ' vừa hủy yêu cầu xuất hàng: <b>' . $product_export_request->code . '</b>';
            $notification->status = 0;
            $notification->receiver_id = $product_export_request->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $product_export_request->created_by, messageFromNotification($notification));
        }
    }

    public function send()
    {
        $this->received_time = Carbon::now();
        $this->save();

        if ($this->product_export_request) {
            $this->product_export_request->status = 1;
            $this->product_export_request->handled_time = Carbon::now();
            $this->product_export_request->save();

            Redis::publish("ke_toan_only_" . $this->warehouse_id, $this->product_export_request->activity_message);
        }

        $notifications = [];
        foreach (Warehouse::getStockerIds($this->warehouse_id) as $user) {
            $notification = [
                'url' => route("warehouseExportRequest.show", $this->id, false),
                'content' => Auth::user()->fullname . " vừa tạo đề nghị xuất kho: <b>" . $this->code . "</b>",
                'status' => 0,
                'receiver_id' => $user,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
            array_push($notifications, $notification);
        }
        Notification::insert($notifications);

        $message = [
            'url' => route("warehouseExportRequest.show", $this->id, false),
            'content' => Auth::user()->fullname . " vừa tạo đề nghị xuất kho: <b>" . $this->code . "</b>",
            'sender_name' => Auth::user()->fullname,
            'sender_avatar' => Auth::user()->avatar,
            'status' => 0,
            'created_at' => Carbon::now()
        ];

        Redis::publish("thu_kho" . $this->warehouse_id, json_encode($message));
        Redis::publish("thu_kho_only_" . $this->warehouse_id, $this->activity_message);
    }

    public function getActivityMessageAttribute()
    {
        return json_encode([
            'id' => $this->id,
            'code' => $this->code,
            'type' => self::TYPES[$this->type],
            'requester' => $this->product_export_request ? $this->product_export_request->employee_create->fullname : '',
            'transition_type' => ($this->product_export_request && $this->product_export_request->transition_type) ? ProductExportRequest::TRANSITION_TYPES[$this->product_export_request->transition_type] : '',
            'warehouse' => $this->warehouse->code . ' - ' . $this->warehouse->name,
            'created_at' => $this->created_at,
            'received_time' => $this->received_time,
            'approved_time' => $this->approved_time,
            'change_stock_time' => $this->change_stock_time,
            'diff' => diffInTime($this->received_time, $this->change_stock_time),
            'status' => $this->display_status,
            'data_type' => 'export',
            'remove' => $this->status == 3
        ]);
    }

    public function getPrintPxkDataAttribute()
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['CHI_TIET'] = $this->pxk_data_table;
        $result['DATE'] = Carbon::parse($this->created_at)->format('d');
        $result['MONTH'] = Carbon::parse($this->created_at)->format('m');
        $result['YEAR'] = Carbon::parse($this->created_at)->format('Y');
        return $result;
    }

    public function getPxkDataTableAttribute()
    {
        $data = '';
        $products = $this->products;
        $total_qty = 0;
        $total_price = 0;
        foreach ($products as $index => $product) {
            $price = 0;
            if ($this->product_export_request_id) {
                $product_export_request_detail = ProductExportRequestDetail::where('parent_id', $this->product_export_request_id)
                    ->where('product_id', $product->product_id)
                    ->where('unit_id', $product->unit_id)
                    ->first();
                $price = $product_export_request_detail->price;
            }
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td>' . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td>' . formatCurrency($price) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($price * $product->qty) . '</td>';
            $total_qty += $product->qty;
            $total_price += $price * $product->qty;
        }
        $footer = '<tr>';
        $footer .= '<td style="text-align: center" colspan="3"><b>Tổng cộng</b></td>';
        $footer .= '<td style="text-align: center">' . formatCurrency($total_qty) . '</td>';
        $footer .= '<td></td>';
        $footer .= '<td style="text-align: right">' . formatCurrency($total_price) . '</td>';
        $footer .= '</tr>';
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>Số lượng</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data . $footer .
            '</tbody>
        </table>';
        return $result;
    }

    public function getDisplayStatusAttribute()
    {
        if ($this->change_stock_time) {
            return 'Đã hoàn thành';
        } else if ($this->approved_time) {
            return 'Đang lấy hàng';
        } else {
            return 'Đã nhận đề nghị';
        }
    }

    public function canCancel()
    {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }
}
