<?php

namespace App\Model\Warehouse;

use App\Employee;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\Drive;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Vehicle;
use App\Model\Customers\WrServiceContract;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Order\RuleInlandBuyContract;
use App\Model\Product\Unit;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\ProjectContract;
use App\Product;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class WarehouseExport extends ExportModel
{
    public const DANG_LAY = 2;
    public const DANG_XUAT = 3;

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $warehouseExportRequest = $model->warehouse_export_request;
            FilterDepartmentHelper::saveInfo($model, $warehouseExportRequest);
        });
    }

    public function warehouse_export_request()
    {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExportRequest', 'warehouse_export_request_id', 'id');
    }

    public function warehouse_transfer()
    {
        return $this->belongsTo('App\Model\Warehouse\WarehouseTransfer', 'warehouse_transfer_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Warehouse\WarehouseExportLot', 'parent_id', 'id');
    }

    public function tmp_products()
    {
        return $this->hasMany('App\Model\Warehouse\TmpWarehouseExportLot', 'parent_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function road()
    {
        return $this->belongsTo('App\Model\Common\Road', 'road_id', 'id');
    }

    public function contract()
    {
        return $this->belongsTo('App\Contract', 'contract_id', 'id');
    }

    public function service_contract()
    {
        return $this->belongsTo('App\Model\Sale\ServiceContract', 'service_contract_id', 'id');
    }

    public function project_contract()
    {
        return $this->belongsTo(ProjectContract::class, 'project_contract_id', 'id');
    }

    public function firm_contract()
    {
        return $this->belongsTo(FirmContract::class);
    }

    public function firm_contract_tab()
    {
        return $this->belongsTo(FirmContractTab::class);
    }

    public function wr_service_contract()
    {
        return $this->belongsTo(WrServiceContract::class, 'wr_service_contract_id');
    }

    public function driver()
    {
        return $this->belongsTo('App\Model\Common\Drive', 'driver_id', 'id');
    }

    public function company_driver()
    {
        return $this->belongsTo('App\Model\Common\EmployeeInfo', 'company_driver_id', 'id');
    }

    public function receiver()
    {
        return $this->belongsTo('App\Employee', 'receiver_id', 'id');
    }

    // public function trip () {
    //     return $this->belongsTo('App\Model\Warehouse\DeliveryTrip', 'trip_id','id');
    // }

    public function warehouse()
    {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function parent_warehouse_export()
    {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExport', 'parent_warehouse_export_id', 'id');
    }

    public function product_export()
    {
        return $this->hasOne('App\Model\Warehouse\ProductExport', 'warehouse_export_id', 'id');
    }

    public function trips()
    {
        return $this->hasMany('App\Model\Warehouse\ActivityHasDeliveryTrip', 'warehouse_export_id', 'id');
    }

    public function trip_details()
    {
        return $this->hasMany('App\Model\Warehouse\ActivityHasDeliveryTrip', 'warehouse_export_id', 'id');
    }

    public function accounting_activity()
    {
        return $this->hasOne('App\Model\Warehouse\ProductExport', 'warehouse_export_id', 'id');
    }

    public function tabs()
    {
        return $this->hasMany(WarehouseExportTab::class, 'parent_id');
    }

    public function arrange_delivery()
    {
        return $this->hasOne(WarehouseImportExportArrangeDelivery::class, 'parent_id', 'id')->where('type', 2);
    }

    public function executors()
    {
        return $this->hasMany(WarehouseImportExportArrangeDeliveryExecutor::class, 'parent_id', 'id')->where('type', 2);
    }

    public function getParentCodeAttribute()
    {
        if (in_array($this->type, [self::XUAT_HANG_THUONG, self::XUAT_BAN_DU_AN, self::XUAT_BAN_DICH_VU])) {
            return $this->warehouse_export_request->product_export_request->parent->code ?? '';
        }

        return '';
    }
    public function getLinkAttribute()
    {
        return '<a href="' . route('warehouseExport.show', $this->id) . '" target="_blank">' . $this->code . '</a>';
    }
    // public function getIsCompletedAttribute() {
    //     if ($this->status != 1 || !$this->product_export) return false;
    //     return $this->product_export->is_completed;
    // }

    public function getReqContractAttribute()
    {
        if ($this->contract) return $this->contract;
        if ($this->service_contract) return $this->service_contract;
        if ($this->project_contract) return $this->project_contract;

        return null;
    }

    public static function getDataForEdit($id)
    {
        $object = WarehouseExport::findOrFail($id);
        $product = $object->step == self::DANG_XUAT ? 'products' : 'tmp_products';
        $result = self::where('id', $id)
            ->with([
                'warehouse_export_request' => function ($q) {
                    $q->with([
                        'employee_create' => withInfo()
                    ]);
                },
                'products' => function ($q) {
                    $q->with([
                        'details' => function ($q1) {
                            $q1->with(['position', 'import_lot']);
                        },
                        'units' => withUnits(),
                        'packages'
                    ]);
                },
                'tmp_products' => function ($q) {
                    $q->with([
                        'details' => function ($q1) {
                            $q1->with(['position', 'import_lot']);
                        },
                        'units' => withUnits(),
                    ]);
                },
                'contract' => function ($q) {
                    $q->select(['id', 'code', 'delivery_cost']);
                },
                'warehouse' => function ($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'parent_warehouse_export' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'trips' => function ($q) {
                    $q->with([
                        'trip',
                        'vehicle',
                        'vehicle_owner' => function ($q) {
                            $q->select(['id', 'fullname']);
                        },
                        'vehicle_company' => function ($q1) {
                            $q1->select(['id', 'name']);
                        },
                    ]);
                },
                'employee_create' => withInfo(),
                'tabs.products',
                'arrange_delivery',
                'executors'
            ])
            ->firstOrFail()
            ->toArray();

        if ($product == 'tmp_products') $result['products'] = $result['tmp_products'];
        return $result;
    }

    public static function getDataForShow($id)
    {
        $req = WarehouseExport::where('id', $id)
            ->with([
                'warehouse_export_request' => function ($q) {
                    $q->with([
                        'employee_create' => withInfo()
                    ]);
                },
                'parent_warehouse_export' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'warehouse_transfer' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'products' => function ($q) {
                    $q->with([
                        'details' => function ($q1) {
                            $q1->with(['position', 'import_lot']);
                        },
                        'export_unit' => function ($q1) {
                            $q1->select(['id', 'name']);
                        },
                        'packages',
                        'units' => withUnits(),
                    ]);
                },
                'contract' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'employee_create' => withInfo(),
                'receiver' => withInfo(),
                'warehouse' => function ($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'road' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'trips' => function ($q) {
                    $q->with([
                        'trip',
                        'vehicle',
                        'vehicle_owner' => function ($q) {
                            $q->select(['id', 'fullname']);
                        },
                        'vehicle_company' => function ($q1) {
                            $q1->select(['id', 'name']);
                        },
                    ]);
                },
                'tabs.products',
                'arrange_delivery',
                'executors'
            ])
            ->firstOrFail();

        $result = $req->toArray();

        return $result;
    }

    public static function getDataForProductExport($id)
    {
        $data = self::where('id', $id)
            ->with([
                'warehouse_export_request' => function ($q) {
                    $q->select(['id', 'code', 'product_export_request_id', 'created_by', 'join_export_request_id', 'split_export_request_id'])
                        ->with([
                            'products' => function ($q1) {
                                $q1->select(['*'])->with(['acc_warehouses']);
                            },
                            'product_export_request' => function ($sql) {
                                $sql->select(['id', 'vat_percent', 'contract_id', 'service_contract_id', 'wr_service_contract_id', 'product_import_request_id', 'vat_percent_inland_cost', 'created_by'])
                                    ->with(['products', 'contract', 'service_contract', 'wr_service_contract']);
                            },
                            'employee_create' => withInfo(),
                        ]);
                },
                'employee_create' => withInfo(),
                'products' => function ($q) {
                    $q->with([
                        'product' => function ($q1) {
                            $q1->select(['id'])
                                ->with([
                                    'units' => function ($q2) {
                                        $q2->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                                            ->orderBy('product_units.unit_coefficient', 'ASC')
                                            ->select(['product_units.*', 'units.name']);
                                    },
                                ]);
                        }
                    ]);
                },
                'warehouse' => function ($q) {
                    $q->select('*', DB::raw('CONCAT(code, "-",name) as names'));
                },
                'customer' => function ($q) {
                    $q->select(['id', 'fullname', 'code', DB::raw('CONCAT(code, "-",fullname) as fullnames')]);
                },
                'trips' => function ($q) {
                    $q->with([
                        'trip',
                        'vehicle',
                        'vehicle_owner' => function ($q) {
                            $q->select(['id', 'fullname']);
                        },
                        'vehicle_company' => function ($q1) {
                            $q1->select(['id', 'name']);
                        },
                    ]);
                },
                'receiver' => withInfo(),
                'tabs.products',
                'arrange_delivery',
                'executors'
            ])
            ->firstOrFail();
        $result = $data->toArray();

        $product_export_request = $data->warehouse_export_request->product_export_request;
        if ($product_export_request) {
            if ($product_export_request->vat_percent) {
                $result['vat_percent'] = $product_export_request->vat_percent;
            }
            $result['vat_percent_inland_cost'] = $product_export_request->vat_percent_inland_cost;
            $result['request_products'] = $product_export_request->products;
            if ($data->type == self::XUAT_HANG_THUONG || $data->type == self::XUAT_HANG_KM || $data->type == self::XUAT_KM_HOP_DONG_NGUYEN_TAC) {
                $contract = $product_export_request->contract;
                $result['contract'] = $contract;
                $result['contract']['link'] = $contract->link;
                $result['employee_create_contract'] = $contract->employee_create->info;
            } elseif ($data->type == self::XUAT_BAN_DICH_VU) {
                $service_contract = $product_export_request->service_contract;
                $result['service_contract']['link'] = $service_contract->link;
            } elseif ($data->type == self::XUAT_BAN_HD_HANG) {
                $firm_contract = $data->firm_contract;
                $firm_contract_tab = count($data->tabs) ? $data->tabs[0]->firm_contract_tab : $data->firm_contract_tab;
                if ($firm_contract_tab) {
                    $firm_contract->vat_percent = $firm_contract_tab->vat_percent;
                } else if($product_export_request->vat_percent) {
                    $firm_contract->vat_percent = $product_export_request->vat_percent;
                }
                $total_discount = $firm_contract->total_product_discount;
                $firm_contract->sale_invoice = $total_discount;
                $total_after_extra = $firm_contract->total_product_cost + $firm_contract->total_product_extra;
                $firm_contract->sale_invoice_percent = ($total_after_extra) ? round($total_discount / $total_after_extra * 100, 2) : 0;
                $firm_contract->cost_after_commission = $total_after_extra;
                $result['firm_contract'] = $firm_contract;
                $result['firm_contract']['link'] = $firm_contract->link;
            } elseif ($data->type == self::XUAT_BAO_HANH || $data->type == self::XUAT_BD_SC) {
                $wr_service_contract = $product_export_request->wr_service_contract;
                $result['wr_service_contract'] = $wr_service_contract;
                $result['wr_service_contract']['link'] = $wr_service_contract->link;
            }
            $result['export_requester'] = $product_export_request->employee_create->fullname;
            $result['export_requester_id'] = $product_export_request->employee_create->id;
            $result['export_request_department'] = $product_export_request->employee_create->info->department->name;
            if ($data->type == self::XUAT_TRA_NCC) {
                $product_import_request = $product_export_request->product_import_request;
                if ($product_import_request->type == ImportModel::MUA_HANG_TRONG_NUOC) { // mua hàng ngoài
                    $contract_id = $product_import_request->product_arrived_notify->inland_buy_contract_id ?? null;
                    $contract_code = $product_import_request->product_arrived_notify->inland_contract->code ?? null;
                    $contract_type = InlandBuyContract::class;
                    $supplier_code = $product_import_request->product_arrived_notify->supplier->code ?? null;
                    $supplier_name = $product_import_request->product_arrived_notify->supplier->fullname ?? null;
                }
                if ($product_import_request->type == ImportModel::MUA_HANG_TRONG_NUOC_MOI) { // mua hàng trong nước
                    $contract_id = $product_import_request->inland_product_arrived_notify->inland_buy_contract2_id ?? null;
                    $contract_code = $product_import_request->inland_product_arrived_notify->contract->code ?? null;
                    $contract_type = InlandBuyContract2::class;
                    $supplier_code = $product_import_request->inland_product_arrived_notify->supplier->code ?? null;
                    $supplier_name = $product_import_request->inland_product_arrived_notify->supplier->fullname ?? null;
                }
                if ($product_import_request->type == ImportModel::MUA_HANG_TRONG_NUOC_HDNT) { // mua hàng trong nước hdnt
                    $contract_id = $product_import_request->rule_inland_product_arrived_notify->summary->rule_inland_buy_contract_id ?? null;
                    $contract_code = $product_import_request->rule_inland_product_arrived_notify->summary->contract->code ?? null;
                    $contract_type = RuleInlandBuyContract::class;
                    $supplier_code = $product_import_request->rule_inland_product_arrived_notify->summary->contract->supplier->code ?? null;
                    $supplier_name = $product_import_request->rule_inland_product_arrived_notify->summary->contract->supplier->name ?? null;
                }
                $result['contract_code'] = $contract_code ?? '';
                $result['contract_id'] = $contract_id ?? '';
                $result['contract_type'] = $contract_type ?? '';
                $result['supplier_code'] = $supplier_code ?? '';
                $result['supplier_name'] = $supplier_name ?? '';

//                $product_import = ProductImport::query()->where('product_import_request_id', $product_import_request->id)->first();
                $productsImportDetails = $product_import_request->products;

                $result['products'] = array_map(function ($product) use ($productsImportDetails) {
                    $productMap = $productsImportDetails->first(function ($p) use ($product) {
                        return $p->unit_id == $product['unit_id'] && $p->product_id == $product['product_id'];
                    });

                    if($productMap) $product['vat_percent'] = $productMap['vat_percent'];

                    return $product;
                }, $result['products']);

            }
        }
        $join_export_request = $data->warehouse_export_request->join_export_request;
        if ($join_export_request) {
            $result['export_requester'] = $join_export_request->employee_create->fullname;
            $result['export_requester_id'] = $join_export_request->employee_create->id;
            $result['export_request_department'] = $join_export_request->employee_create->info->department->name;
        }
        $split_export_request = $data->warehouse_export_request->split_export_request;
        if ($split_export_request) {
            $result['export_requester'] = $split_export_request->employee_create->fullname;
            $result['export_requester_id'] = $split_export_request->employee_create->id;
            $result['export_request_department'] = $split_export_request->employee_create->info->department->name;
        }
        return $result;
    }

    public static function printExpectedData($id, $data)
    {
        $object = self::findOrFail($id);
        $result = [];
        $result['LOGO'] = Auth::user()->info->company->logo;
        $result['CONG_TY'] = Auth::user()->info->company->name;
        $result['DIA_CHI_CONG_TY'] = Auth::user()->info->company->address;
        $result['SO_PHIEU'] = $object->code;
        $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format("d");
        $result['THANG_LAP'] = Carbon::parse($object->created_at)->format("m");
        $result['NAM_LAP'] = Carbon::parse($object->created_at)->format("Y");
        $result['SO_DE_NGHI'] = $object->warehouse_export_request->code;
        $result['LOAI_XUAT'] = self::TYPES[$object->type];
        $result['NGUOI_NHAN_HANG'] = isset($data['receiver_id']) ? Employee::findOrFail($data['receiver_id'])->fullname : '';
        $result['NGUOI_YEU_CAU'] = $object->warehouse_export_request->product_export_request ? $object->warehouse_export_request->product_export_request->employee_create->fullname : '';
        $result['HOP_DONG_DON_HANG'] = $object->type == self::XUAT_HANG_THUONG ? $object->warehouse_export_request->product_export_request->parent->code : '';
        $result['NGUOI_DE_NGHI'] = $object->warehouse_export_request->employee_create->fullname;
        $result['KHACH_HANG'] = $object->customer_name;
        $result['NGUOI_LAP'] = $object->employee_create->fullname;
        $result['DIEN_THOAI'] = $object->customer_mobile;
        $result['KHO_XUAT'] = $object->warehouse->name;
        $result['MA_KHO'] = $object->warehouse->code;
        $result['DIA_CHI_GIAO_HANG'] = $object->delivery_place;
        $result['GHI_CHU'] = isset($data['note']) ? $data['note'] : '';
        $result['SO_KIEN'] = isset($data['total_packages']) ? $data['total_packages'] : '';
        $result['CHI_PHI_BOC_XEP'] = isset($data['loading_cost']) ? $data['loading_cost'] : '';
        $result['GHI_CHU_BOC_XEP'] = isset($data['loading_note']) ? $data['loading_note'] : '';
        $detail = '';
        foreach ($data['lots'] as $index => $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['export_unit_id']);
            if (!isset($p['details'])) continue;
            $rowspan = count($p['details']);
            foreach ($p['details'] as $index_detail => $d) {
                $position = Position::findOrFail($d['position_id']);
                $import_lot = WarehouseImportLot::findOrFail($d['import_lot_id']);
                $detail = $detail . '<tr>';
                if ($index_detail == 0) {
                    $detail = $detail . '<td rowspan="' . $rowspan . '" style="text-align: center">' . ($index + 1) . '</td>';
                    $detail = $detail . '<td rowspan="' . $rowspan . '">' . $product->code . '</td>';
                    $detail = $detail . '<td rowspan="' . $rowspan . '" style="width: 300px; max-width: 300px; overflow-wrap: break-word">' .
                        $product->name .
                        (
                        $product->standard_accessories ?
                            '<br><b>Phụ kiện tiêu chuẩn: </b><div>' . $product->standard_accessories . '</div><br>'
                            : ''
                        ) .
                        '</td>';
                    $detail = $detail . '<td rowspan="' . $rowspan . '">' . $product->all_barcodes . '</td>';
                    $detail = $detail . '<td rowspan="' . $rowspan . '">' . $unit->name . '</td>';
                }
                $detail = $detail . '<td style="text-align: center">' . $position->code . '</td>';
                $detail = $detail . '<td style="text-align: center">' . $import_lot->lot_number . '</td>';
                $detail = $detail . '<td style="text-align: center">' . formatCurrency($d['qty'], 2) . '</td>';
                if ($index_detail == 0) {
                    $all_packages = [];
                    if (isset($p['packages'])) {
                        foreach ($p['packages'] as $pa) {
                            array_push($all_packages, Package::find($pa)->name);
                        }
                    }
                    $all_packages = implode(', ', $all_packages);
                    $detail = $detail . '<td rowspan="' . $rowspan . '">' . ($all_packages) . '</td>';
                }
                $detail = $detail . '</tr>';
            }
        }
        $detail = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center"><b>STT</b></td>
                    <td rowspan="2" style="text-align: center"><b>Mã hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>Tên hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>Code đặt hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>ĐVT</b></td>
                    <td colspan="3" style="text-align: center"><b>Chi tiết</b></td>
                    <td rowspan="2" style="text-align: center"><b>Kiện số</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Vị trí</b></td>
                    <td style="text-align: center"><b>Lô</b></td>
                    <td style="text-align: center"><b>SL xuất</b></td>
                </tr>
            </thead>
            <tbody>'
            . $detail .
            '</tbody>
        </table>';
        $result['CHI_TIET_HOP_DONG'] = $result['CHI_TIET'] = $detail;
        $result['THU_KHO'] = $object->employee_create->fullname;
        $result['SO_KIEN'] = isset($data['total_packages']) ? $data['total_packages'] : '';
        if (isset($data['vehicle_id']) && !empty($data['vehicle_id'])) {
            $vehicle = Vehicle::findOrFail($data['vehicle_id']);
            $result['BIEN_SO_XE'] = $vehicle->license_plate->name;
        } else $result['BIEN_SO_XE'] = '';
        if (isset($data['driver_id']) && !empty($data['driver_id'])) {
            $driver = Drive::findOrFail($data['driver_id']);
            $result['LAI_XE'] = $driver->name;
            $result['SĐT_LAI_XE'] = $driver->phone;
        } else {
            $result['LAI_XE'] = '';
            $result['SĐT_LAI_XE'] = '';
        }
        $result['DATE'] = date('d');
        $result['MONTH'] = date('m');
        $result['YEAR'] = date('Y');
        return $result;
    }

    public function getPrintDataAttribute()
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d");
        $result['THANG_LAP'] = Carbon::parse($this->created_at)->format("m");
        $result['NAM_LAP'] = Carbon::parse($this->created_at)->format("Y");
        $result['SO_DE_NGHI'] = $this->warehouse_export_request->code;
        $result['LOAI_XUAT'] = self::TYPES[$this->type];
        $result['NGUOI_YEU_CAU'] = $this->warehouse_export_request->product_export_request ? $this->warehouse_export_request->product_export_request->employee_create->fullname : '';
        $result['HOP_DONG_DON_HANG'] = $this->parent_code;
        $result['NGUOI_DE_NGHI'] = $this->warehouse_export_request->employee_create->fullname;
        $result['KHACH_HANG'] = $this->customer_name;
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['DIEN_THOAI'] = $this->customer_mobile;
        $result['KHO_XUAT'] = $this->warehouse->name;
        $result['MA_KHO'] = $this->warehouse->code;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_PHI_BOC_XEP'] = $this->loading_cost;
        $result['GHI_CHU_BOC_XEP'] = $this->loading_note;
        $result['CHI_TIET_HOP_DONG'] = $result['CHI_TIET'] = $this->product_table;
        $result['NGUOI_NHAN_HANG'] = $this->receiver ? $this->receiver->fullname : '';
        $result['THU_KHO'] = $this->employee_create->fullname;
        $result['SO_KIEN'] = $this->total_packages;
        $result['BIEN_SO_XE'] = $this->vehicle ? $this->vehicle->license_plate->name : '';
        $result['LAI_XE'] = $this->driver_name;
        $result['SĐT_LAI_XE'] = $this->driver_phone;
        $result['DATE'] = date('d');
        $result['MONTH'] = date('m');
        $result['YEAR'] = date('Y');
        return $result;
    }

    public function getProductTableAttribute()
    {
        $data = '';

        $products = $this->products;
        foreach ($products as $index => $product) {
            $rowspan = count($product->details);
            foreach ($product->details as $index_detail => $detail) {
                $data = $data . '<tr>';
                if ($index_detail == 0) {
                    $data = $data . '<td rowspan="' . $rowspan . '" style="text-align: center">' . ($index + 1) . '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '">' . $product->code . '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '" style="width: 300px; max-width: 300px; overflow-wrap: break-word">' .
                        $product->product_name .
                        (
                        $product->product->standard_accessories ?
                            '<br><b>Phụ kiện tiêu chuẩn: </b><div>' . $product->product->standard_accessories . '</div><br>'
                            : ''
                        ) .
                        '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '">' . $product->product->all_barcodes . '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '">' . $product->export_unit->name . '</td>';
                }
                $data = $data . '<td style="text-align: center">' . $detail->position->code . '</td>';
                $data = $data . '<td style="text-align: center">' . $detail->import_lot->lot_number . '</td>';
                $data = $data . '<td style="text-align: center">' . formatCurrency($detail->qty, 2) . '</td>';
                if ($index_detail == 0) {
                    $data = $data . '<td rowspan="' . $rowspan . '">' . $product->all_packages . '</td>';
                }
                $data = $data . '</tr>';
            }
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center"><b>STT</b></td>
                    <td rowspan="2" style="text-align: center"><b>Mã hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>Tên hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>Code đặt hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>ĐVT</b></td>
                    <td colspan="3" style="text-align: center"><b>Chi tiết</b></td>
                    <td rowspan="2" style="text-align: center"><b>Kiện số</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Vị trí</b></td>
                    <td style="text-align: center"><b>Lô</b></td>
                    <td style="text-align: center"><b>SL xuất</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function updateWarehouse()
    {
        foreach ($this->products as $lot) {
            $stock = Stock::where('warehouse_id', $this->warehouse_id)->where('product_id', $lot->product_id)->firstOrFail();

            $stock_log = new StockLog();
            $stock_log->stock_id = $stock->id;
            $stock_log->qty_before = $stock->total_qty;
            $stock_log->change = -$lot->export_qty;
            $stock_log->qty_after = $stock->total_qty - $lot->export_qty;
            $stock_log->objectable_id = $lot->id;
            $stock_log->objectable_type = get_class($lot);
            $stock_log->save();
            if ($stock_log->qty_after < 0) {
                dd('Có lỗi xảy ra');
            }
            $firm_contract = FirmContract::query()->where('id', $this->firm_contract_id)->first();
            if ($firm_contract && $firm_contract->is_zt) {
                $stock_log->contractable_id = $this->firm_contract_id;
                $stock_log->contractable_type = FirmContract::class;
            }

            $stock->total_qty -= $lot->export_qty;
            $stock->save();

            $stock_of_company = StockOfCompany::query()->where('stock_id', $stock->id)
            ->where('company_id', $stock_log->company_id)
            ->first();
            if(! $stock_of_company) {
                Log::info($stock);
            }

            $stock_of_company->qty -= $lot->export_qty;
            $stock_of_company->save();

            foreach ($lot->details as $detail) {
                $stock_position = StockPosition::where('stock_id', $stock->id)
                    ->where('product_id', $lot->product_id)
                    ->where('position_id', $detail->position_id)
                    ->firstOrFail();

                $stock_position_log = new StockPositionLog();
                $stock_position_log->qty_before = $stock_position->qty;
                $stock_position_log->change = -$detail->qty * $lot->export_unit_coefficient;
                $stock_position_log->stock_position_id = $stock_position->id;
                $stock_position_log->objectable_id = $detail->id;
                $stock_position_log->objectable_type = get_class($detail);

                $stock_position_log->qty_after = $stock_position->qty - ($detail->qty * $lot->export_unit_coefficient);
                $stock_position_log->save();

                $stock_position->qty -= $detail->qty * $lot->export_unit_coefficient;
                $stock_position->save();


                $stock_position_detail = StockPositionDetail::where('stock_position_id', $stock_position->id)
                    ->where('product_id', $lot->product_id)
                    ->where('position_id', $detail->position_id)
                    ->where('import_lot_id', $detail->import_lot_id)
                    ->firstOrFail();

                $stock_position_company = StockPositionOfCompany::query()->where('stock_position_id', $stock_position->id)
                    ->where('company_id', $stock_position_detail->company_id)
                    ->first();

                $stock_position_company->qty -= $detail->qty * $lot->export_unit_coefficient;
                $stock_position_company->save();

                // stock_position_detail_logs
                $lastest_position_detail_log = StockPositionDetailLog::where('stock_position_detail_id', $stock_position_detail->id)
                    ->orderBy('id', 'DESC')
                    ->first();

                $stock_position_detail_qty = $lastest_position_detail_log ? $lastest_position_detail_log->qty_after : $stock_position_detail->qty;

                $stock_position_detail_log = new StockPositionDetailLog();
                $stock_position_detail_log->stock_position_detail_id = $stock_position_detail->id;
                $stock_position_detail_log->product_id = $lot->product_id;
                $stock_position_detail_log->position_id = $detail->position_id ;
                $stock_position_detail_log->import_lot_id = $detail->import_lot_id ;
                $stock_position_detail_log->qty_before = $stock_position_detail_qty;

                $stock_position_detail_log->change = -$detail->qty * $lot->export_unit_coefficient;
                $stock_position_detail_log->qty_after = $stock_position_detail_qty - ($detail->qty * $lot->export_unit_coefficient);
                $stock_position_detail_log->objectable_id = $detail->id;
                $stock_position_detail_log->objectable_type = get_class($detail);
                $stock_position_detail_log->type = StockPositionDetailLog::NHAP_THUONG;
                $stock_position_detail_log->timestamps = false;
                $stock_position_detail_log->created_at = Carbon::now();

                $stock_position_detail_log->save();

                $stock_position_detail->qty -= $detail->qty * $lot->export_unit_coefficient;
                $stock_position_detail->save();

            }
        }

        // // Nếu là xuất ghép thì tự động tạo phiếu nhập ghép tương ứng
        // if ($this->type == self::XUAT_GHEP) {
        //     $import = new WarehouseImport();
        //     $import->code = randomString(20);
        //     $import->type = WarehouseImport::NHAP_GHEP;
        //     $import->department = Auth::user()->info->department->name;
        //     $import->employee_phone = Auth::user()->info->telephone;
        //     $import->employee_email = Auth::user()->info->email;
        //     $import->warehouse_id = $this->warehouse_id;
        //     $import->join_export_request_id = $this->warehouse_export_request->join_export_request_id;
        //     $import->shipper = '';
        //     $import->note = '';
        //     $import->status = 2;
        //     $import->received_time = Carbon::now();
        //     $import->step = WarehouseImport::DANG_NHAP;
        //     $import->save();

        //     $import->generateCode();

        //     $products = $this->warehouse_export_request->join_export_request->products;
        //     foreach ($products as $product) {
        //         $l = new WarehouseImportLot();
        //         $l->parent_id = $import->id;
        //         $l->product_id = $product->product_id;
        //         $l->product_name = $product->product_name;
        //         $l->model_id = $product->model_id;
        //         $l->model_name = $product->model_name;
        //         $l->unit_id = $product->unit_id;
        //         $l->unit_name = $product->unit_name;
        //         $l->brand_id = $product->brand_id;
        //         $l->brand_name = $product->brand_name;
        //         $l->code = $product->code;
        //         $l->request_qty = $product->qty;
        //         $l->detail_type = ProductExportRequestDetail::HANG_HOA;
        //         $l->lot_number = randomString(10);
        //         $l->qty = $product->qty;
        //         $l->unit_coefficient = $product->unit_coefficient;
        //         $l->import_qty = $l->qty * $l->unit_coefficient;
        //         $l->remain_qty = $l->import_qty;
        //         $l->save();

        //         $l->generateLotNumber();

        //         $position = $this->warehouse->join_split_position;
        //         $detail = new WarehouseImportLotDetail();
        //         $detail->product_id = $product->product_id;
        //         $detail->product_name = $product->product_name;
        //         $detail->unit_name = $product->unit_name;
        //         $detail->qty = $product->qty;
        //         $detail->position_id = $position->id;
        //         $detail->position_code = $position->code;
        //         $detail->parent_id = $l->id;
        //         $detail->save();
        //     }

        //     $import->updateWarehouse();
        // }
    }

    public static function searchByFilter($request)
    {
        $result = self::with([
            'employee_create' => withInfo(true),
            'approver' => withInfo(),
            'warehouse_export_request' => function ($q) {
                $q->select(['id', 'code', 'created_by', 'product_export_request_id', 'join_export_request_id', 'split_export_request_id'])
                    ->with([
                        'product_export_request' => function ($q1) {
                            $q1->select(['id', 'code', 'created_by'])
                                ->with([
                                    'employee_create' => withInfo(true),
                                ]);
                        },
                        'join_export_request' => function ($q1) {
                            $q1->select(['id', 'code', 'created_by'])
                                ->with([
                                    'employee_create' => withInfo(true),
                                ]);
                        },
                        'split_export_request' => function ($q1) {
                            $q1->select(['id', 'code', 'created_by'])
                                ->with([
                                    'employee_create' => withInfo(true),
                                ]);
                        },
                        'employee_create' => withInfo(true),
                    ]);
            },
            'parent_warehouse_export' => function ($q) {
                $q->select(['id', 'code']);
            },
        ]);

        $user = Auth::user();
        if ($request->type == 'approve') {
            $result = $result->where('status', '=', 2)
                ->where('type', '!=', self::XUAT_DIEU_CHUYEN_CUNG_THU_KHO)
                ->where('company_id', $user->info->company_id);
        } else if ($request->type == 'reimport') {
            $result = $result->where('status', 4)->where('created_by', $user->id);
        } else if ($request->type == 'handover_records') {
            $result = $result->whereIn('status', [1, 7]);
        } else if ($request->type == 'all') {
            if ($user->can('Xem phiếu xuất kho theo tổng công ty')) {
                $result = $result->where(function ($qu) {
                    $qu->orWhere(function($q) {
                        $q->where('status', '!=', 3);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } elseif ($user->can('Xem phiếu xuất kho theo công ty')) {
                $result = $result->where(function ($qu) use ($user) {
                    $qu->orWhere(function($q) use ($user) {
                        $q->where('company_id', auth()->user()->info->company_id)
                        ->where('status', '!=', 3);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } elseif ($user->can('Xem phiếu xuất kho theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $employee_ids = [];
                foreach ($department_ids as $department_id) {
                    $employee_ids = array_unique(array_merge($employee_ids, Department::getMembers($department_id)));
                }
                $result = $result->where(function ($qu)  use ($employee_ids) {
                        $qu->orWhere(function($q)  use ($employee_ids) {
                            $q->whereIn('created_by', $employee_ids)
                            ->where('status', '!=', 3);
                        })
                        ->orWhere(function ($q2) {
                            $q2->where('created_by', auth()->user()->id);
                        });
                    });
            } else if ($user->can('Xem tất cả phiếu xuất nhập kho')) {
                $result = $result->where(function ($qu) use ($user) {
                    $qu->orWhere(function($q) use ($user) {
                        $q->whereIn('warehouse_id', $user->stocker_warehouse_ids)
                            ->where('status', '!=', 3);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } else {
                $result = $result->where('created_by', $user->id);
            }
            // $result->where(function ($q) {
            //     $q->where('status', '!=', 3)->orWhere(function ($q1) {
            //         $q1->where('status', 3)->where('created_by', auth()->user()->id);
            //     });
            // });

        }else if($request->type == 'for_other_delivery_trip')  {
            $result = $result->where('status', '!=', 3);
        }
        else {
            $result = $result->where('created_by', $user->id);
        }


        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $join_export_request = JoinExportRequest::where('department_id', $request->department)->pluck('id')->toArray();
            $split_export_request = SplitExportRequest::where('department_id', $request->department)->pluck('id')->toArray();
            $product_export_request = ProductExportRequest::where('department_id', $request->department)->pluck('id')->toArray();

            $ids = WarehouseExportRequest::whereIn('join_export_request_id', $join_export_request)->orWhereIn('split_export_request_id', $split_export_request)->orWhereIn('product_export_request_id', $product_export_request)->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_export_request_id', $ids);
        }


        if (!empty($request->export_type)) {
            $result = $result->where('type', $request->export_type);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->warehouse_export_request)) {
            $request_ids = WarehouseExportRequest::where('code', 'like', '%' . $request->warehouse_export_request . '%')->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_export_request_id', $request_ids);
        }

        if (!empty($request->product_name)) {
            $warehouse_export_request_ids = WarehouseExportRequestDetail::where('product_name', 'like', '%' . $request->product_name . '%')
                ->orWhere('code', 'like', '%' . $request->product_name . '%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('warehouse_export_request_id', $warehouse_export_request_ids);
        }

        if (!empty($request->requester)) {
            $request_ids = WarehouseExportRequest::where('created_by', $request->requester)->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_export_request_id', $request_ids);
        }

        if (!empty($request->product_export_requester)) {
            $warehouse_export_request_ids = WarehouseExportRequest::where(function ($q) use ($request) {
                $product_request_ids = ProductExportRequest::where('created_by', $request->product_export_requester)->pluck('id')->toArray();
                $join_request_ids = JoinExportRequest::where('created_by', $request->product_export_requester)->pluck('id')->toArray();
                $split_request_ids = SplitExportRequest::where('created_by', $request->product_export_requester)->pluck('id')->toArray();
                $q->whereIn('product_export_request_id', $product_request_ids)->orWhereIn('join_export_request_id', $join_request_ids)->orWhereIn('split_export_request_id', $split_request_ids);
            })->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_export_request_id', $warehouse_export_request_ids);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->creater)) {
            $result = $result->where('created_by', $request->creater);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        return $result;
    }

    public function syncTrips($trips)
    {
        ActivityHasDeliveryTrip::where('warehouse_export_id', $this->id)->delete();
        foreach ($trips as $t) {
            $trip = DeliveryTrip::find($t['delivery_trip_id']);
            if ($trip->status != 2) return false;
            $object = new ActivityHasDeliveryTrip();
            $object->warehouse_export_id = $this->id;
            $object->delivery_trip_id = $t['delivery_trip_id'];
            $object->vehicle_id = $trip->vehicle_id;
            $object->vehicle_owner_id = $trip->vehicle->owner;
            $object->vehicle_company_id = $trip->vehicle->company_id;
            $object->save();
        }
        return true;
    }

    public function syncTabs($tabs) {
        WarehouseExportTabProduct::where('warehouse_export_id', $this->id)->delete();
        WarehouseExportTab::where('parent_id', $this->id)->delete();

        foreach ($tabs as $tab) {
            $t = new WarehouseExportTab();
            $t->parent_id = $this->id;
            $t->firm_contract_id = $this->firm_contract_id;
            $t->firm_contract_tab_id = $tab['firm_contract_tab_id'];
            $t->name = $tab['name'] ?? '';
            $t->save();
            $t->syncTabProducts($tab['products']);
        }
    }

    public function getHasUnapprovedTripAttribute()
    {
        foreach ($this->trips as $t) {
            if ($t->trip->status == 2) return true;
        }
        return false;
    }

    function generateCode()
    {
        $this->code = "PXK-" . generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit()
    {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canCancel()
    {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView()
    {
        if ($this->status != 3 && (Auth::user()->can('Xem tất cả phiếu xuất nhập kho') || Auth::user()->can('Xem phiếu xuất kho theo tổng công ty')
        || Auth::user()->can('Xem phiếu xuất kho theo công ty') || Auth::user()->can('Xem phiếu xuất kho theo phòng ban'))) return true;
        if ($this->status != 3 && Auth::user()->can('Kế toán kho') && $this->company_id ==  Auth::user()->info->company_id) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canApprove()
    {
        if ($this->trip && $this->trip->status != 1) return false;
        // if ($this->type == self::XUAT_DIEU_CHUYEN_CUNG_THU_KHO) return false;
        // if ($this->type == self::XUAT_DIEU_KHO_NOI_BO) return Auth::user()->id == $this->warehouse_export_request->created_by && $this->status == 2;
        // return Auth::user()->isWarehouseAccountant($this->warehouse_id) && $this->status == 2;
        // if (($this->status == 2 || $this->status == 7) && Auth::user()->can('Kế toán kho') && $this->company_id ==  Auth::user()->info->company_id) return true;
        if (($this->status == 2) && Auth::user()->can('Kế toán kho') && $this->company_id ==  Auth::user()->info->company_id) return true;

        return false;
    }

    public function canApproveProductExportWhenEdit()
    {
        if ($this->trip && $this->trip->status != 1) return false;
        if (($this->status == 7) && Auth::user()->can('Kế toán kho') && $this->company_id ==  Auth::user()->info->company_id) return true;

        return false;
    }

    public function canHandoverRecord()
    {
        return in_array($this->status, [1, 7]);
    }

    public function canDeliveryReport()
    {
        return in_array($this->type, [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_GUI, self::XUAT_BAN_DICH_VU, self::XUAT_BAN_DU_AN]) && $this->step == self::DANG_XUAT;
    }

    public function canDeny()
    {
        if ($this->trip && $this->trip->status != 1) return false;
        // if ($this->type == self::XUAT_DIEU_KHO_NOI_BO) return false;
        // if ($this->type == self::XUAT_DIEU_CHUYEN_CUNG_THU_KHO) return false;
        // if ($this->type == self::XUAT_GHEP) return false;
        // if ($this->type == self::XUAT_TACH) return false;
        // return Auth::user()->isWarehouseAccountant($this->warehouse_id) && $this->status == 2;
        if (($this->status == 2 || $this->status == 7) && Auth::user()->can('Kế toán kho') && $this->company_id ==  Auth::user()->info->company_id) return true;
    }

    public function canReImport()
    {
        return (Auth::user()->id == $this->created_by || auth()->user()->hasRole('Super Admin')) && $this->status == 4;
    }

    public function canReExport()
    {
        return (Auth::user()->id == $this->created_by || auth()->user()->hasRole('Super Admin')) && $this->status == 5;
    }

    public function getOldStepAttribute()
    {
        $lot = WarehouseExportLot::where('parent_id', $this->id)->first();
        if ($lot) return self::DANG_XUAT;
        $tmp_lot = TmpWarehouseExportLot::where('parent_id', $this->id)->first();
        if ($tmp_lot) return self::DANG_LAY;
        return 1;
    }

    public function canPick()
    {
        return $this->status == 3 && $this->step == self::DANG_LAY;
    }

    public function getPickFinishedAttribute()
    {
        if ($this->warehouse_transfer_id) return true;
        $lot_ids = TmpWarehouseExportLot::where('parent_id', $this->id)->pluck('id')->toArray();
        $item = TmpWarehouseExportLotDetail::whereIn('parent_id', $lot_ids)
            ->where('employee_id', null)
            ->first();
        if ($item) return false;
        return true;
    }

    public function printPick($index, $item_ids)
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['NGAY_TAO'] = date('d/m/Y');
        $result['KHO'] = $this->warehouse->name;
        $result['THU_KHO'] = $this->employee_create->fullname;
        $lot_ids = TmpWarehouseExportLot::where('parent_id', $this->id)->pluck('id')->toArray();
        $items = TmpWarehouseExportLotDetail::whereIn('id', $item_ids)
            ->whereIn('parent_id', $lot_ids)
            ->get();
        $result['NGUOI_DI_LAY'] = $items[0]->employee->fullname;
        $result['PHIEU_DE_NGHI'] = $this->warehouse_export_request->code;
        $result['CHI_TIET_HOP_DONG'] = $result['CHI_TIET'] = $this->pickTable($items);
        $result['LOAI_XUAT'] = self::TYPES[$this->type];
        $result['NGUOI_DE_NGHI'] = $this->warehouse_export_request->employee_create->fullname;
        $result['NGUOI_YEU_CAU'] = $this->warehouse_export_request->product_export_request ? $this->warehouse_export_request->product_export_request->employee_create->fullname : '';
        $result['NGUOI_NHAN_HANG'] = $this->receiver ? $this->receiver->fullname : '';
        $result['HOP_DONG_DON_HANG'] = $this->type == self::XUAT_HANG_THUONG ? $this->warehouse_export_request->product_export_request->parent->code : '';
        $result['KHACH_HANG'] = $this->customer_name;
        $result['DIEN_THOAI'] = $this->customer_mobile;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['BIEN_SO_XE'] = ($this->transition_type == self::CONG_TY_VAN_CHUYEN && $items[0]->trip) ? $items[0]->trip->vehicle->license_plate->name : '';
        $result['GHI_CHU'] = $this->note;
        return $result;
    }

    public function pickTable($items)
    {
        $data = '';
        foreach ($items as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td style="width: 300px; max-width: 300px; overflow-wrap: break-word">
                <b>Tên: </b>' . $product->parent->product_name . '<br>
                <b>Mã: </b>' . $product->parent->code . '<br>' .
                (
                $product->product->standard_accessories ?
                    '<b>Phụ kiện tiêu chuẩn: </b><div>' . $product->product->standard_accessories . '</div><br>'
                    : ''
                ) .
                '</td>';
            $data = $data . '<td>' . $product->parent->product->all_barcodes . '</td>';
            $data = $data . '<td>' . $product->parent->export_unit->name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td style="width: 80px"></td>';
            $data = $data . '<td>' . $product->position_code . '</td>';
            $data = $data . '<td>' . $product->import_lot->lot_number . '</td>';
            $data = $data . '<td style="width: 80px"></td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>Code đặt hàng</b></td>
                    <td style="text-align: center"><b>ĐV</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Kiện số</b></td>
                    <td style="text-align: center"><b>Vị trí</b></td>
                    <td style="text-align: center"><b>Lô</b></td>
                    <td style="text-align: center"><b>Thay đổi</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function approve()
    {
        $this->status = 7;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        $warehouse_export_request = $this->warehouse_export_request;
        $warehouse_export_request->status = 7;
        $warehouse_export_request->save();

        $notification = new Notification();
        $notification->url = route("warehouseExportRequest.show", $warehouse_export_request->id, false);
        $notification->content = 'Đề nghị xuất kho: <b>' . $warehouse_export_request->code . '</b> đã được xuất kho';
        $notification->status = 0;
        $notification->receiver_id = $warehouse_export_request->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $warehouse_export_request->created_by, messageFromNotification($notification));
        Redis::publish("ke_toan_only_" . $this->warehouse_id, $this->activity_message);

        if ($this->type == self::XUAT_GHEP) {
            $join_export_request = $warehouse_export_request->join_export_request;
            $join_export_request->status = 5;
            $join_export_request->save();

            $notification = new Notification();
            $notification->url = route("joinExportRequest.show", $join_export_request->id, false);
            $notification->content = 'Yêu cầu xuất ghép: <b>' . $join_export_request->code . '</b> đã được xuất kho';
            $notification->status = 0;
            $notification->receiver_id = $join_export_request->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $join_export_request->created_by, messageFromNotification($notification));
        } else if ($this->type == self::XUAT_TACH) {
            $split_export_request = $warehouse_export_request->split_export_request;
            $split_export_request->status = 5;
            $split_export_request->save();

            $notification = new Notification();
            $notification->url = route("splitExportRequest.show", $split_export_request->id, false);
            $notification->content = 'Yêu cầu xuất tách: <b>' . $split_export_request->code . '</b> đã được xuất kho';
            $notification->status = 0;
            $notification->receiver_id = $split_export_request->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $split_export_request->created_by, messageFromNotification($notification));
        } else {
            $product_export_request = $warehouse_export_request->product_export_request;
            $product_export_request->status = 9;
            $product_export_request->save();

            if ($this->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                foreach ($product_export_request->product_transfer_requests as $r) {
                    $r->status = 6;
                    $r->save();
                }
            }

            $notification = new Notification();
            $notification->url = route("productExportRequest.show", $product_export_request->id, false);
            $notification->content = 'Yêu cầu xuất hàng: <b>' . $product_export_request->code . '</b> đã được xuất kho';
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

        $product_export_request = $this->warehouse_export_request->product_export_request;
        if ($product_export_request) {
            $product_export_request->status = 8;
            $product_export_request->save();

            Redis::publish("ke_toan_only_" . $this->warehouse_id, $product_export_request->activity_message);
        }

        if ($this->warehouse_export_request) {
            $this->warehouse_export_request->status = 6;
            $this->warehouse_export_request->change_stock_time = Carbon::now();
            $this->warehouse_export_request->save();
            Redis::publish("thu_kho_only_" . $this->warehouse_export_request->warehouse_id, $this->warehouse_export_request->activity_message);
        }

        $notifications = [];
        foreach (Warehouse::getAccountantIds($this->warehouse_id) as $user) {
            $notification = [
                'url' => route("warehouseExport.show", $this->id, false),
                'content' => Auth::user()->fullname . " vừa tạo phiếu xuất kho: <b>" . $this->code . "</b>",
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
            'url' => route("warehouseExport.show", $this->id, false),
            'content' => Auth::user()->fullname . " vừa tạo phiếu xuất kho: <b>" . $this->code . "</b>",
            'sender_name' => Auth::user()->fullname,
            'sender_avatar' => Auth::user()->avatar,
            'status' => 0,
            'created_at' => Carbon::now()
        ];

        Redis::publish("ke_toan_kho" . $this->warehouse_id, json_encode($message));
        Redis::publish("ke_toan_only_" . $this->warehouse_id, $this->activity_message);
    }

    public function getActivityMessageAttribute()
    {
        return json_encode([
            'id' => $this->id,
            'code' => $this->code,
            'requester' => $this->employee_create->fullname,
            'created_at' => $this->created_at,
            'received_time' => $this->received_time,
            'approved_time' => $this->approved_time,
            'handled_time' => $this->handled_time,
            'diff' => diffInTime($this->received_time, $this->handled_time),
            'type_name' => 'Xuất kho',
            'data_type' => 'export',
            'remove' => $this->status == 4
        ]);
    }

    public function cancel()
    {
        $this->status = 8;
        $this->save();

        $req = $this->warehouse_export_request;

        $notification = new Notification();
        $notification->url = route("warehouseExportRequest.show", $req->id, false);
        $notification->content = Auth::user()->fullname . ' vừa hủy đề nghị xuất kho: <b>' . $req->code . '</b>';
        $notification->status = 0;
        $notification->receiver_id = $req->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $req->created_by, messageFromNotification($notification));

        $req->cancel();
    }

    public function printAcceptanceReport($request)
    {
        $result = [];
        // header
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['LOGO'] = $this->employee_create->info->company->logo;

        $result['NGAY'] = Carbon::now()->format("d");
        $result['THANG'] = Carbon::now()->format("m");
        $result['NAM'] = Carbon::now()->format("Y");

        // BÊN B
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SDT_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['SO_PHIEU'] = $this->code;
        $result['SO_HOP_DONG'] = $this->req_contract ? $this->req_contract->code : '_____';
        $result['SO_BBNT'] = $result['SO_HOP_DONG'] . ' ' . $this->code;
        $result['NGAY_KY_HD'] = $this->contract ? $this->contract->created_at->format('d/m/Y') : '';
        $result['SDT_NVKD'] = $this->employee_install_plan ? $this->employee_install_plan->info->telephone : '……………………';
        $result['NVKD'] = $this->employee_install_plan ? createHolder($this->employee_install_plan->info->fullname, 40, " ") : 'Ông/Bà: ……………………..';
        $result['DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->fullname;
        $result['SDT_DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->telephone;

        // BÊN A
        $result['KHACH_HANG'] = $this->customer_type == 1 ? $this->getGaraName() : $this->customer_name;
        $result['KHACH_HANG_UP'] = mb_strtoupper($result['KHACH_HANG']);
        $result['DIA_CHI'] = $this->customer_address ?: '_____';
        $result['DIEN_THOAI'] = $this->customer_mobile ?: '_____';
        $result['EMAIL'] = $this->customer->email ?: '';
        $result['FAX_KH'] = $this->contract ? createHolder($this->contract->customer_fax, 40, " ") : '';


        $result['DDBB'] = $this->employee_install_plan ? createHolder($this->employee_install_plan->info->fullname, 40, " ") : '';
        $result['CHI_TIET_HOP_DONG'] = $result['CHI_TIET'] = $this->product_table_acceptance_report;

        return $result;
    }

    public function getProductTableAcceptanceReportAttribute()
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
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
            '</tbody>
        </table>';
        return $result;
    }

    public function getDeliveryReportCommodityTableAttribute()
    {
        $data = '';
        $products = $this->products;
        $total_cost = 0;
        foreach ($products as $index => $product) {
            $total_cost += ($product->total_amount + $product->extra_cost);
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td>' . $product->model_name . '</td>';
            $data = $data . '<td>' . $product->brand_name . '</td>';
            $data = $data . '<td>' . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td>' . $product->note . '</td>';
            $data = $data . '</tr>';
        }
        return '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>ĐV</b></td>
                    <td style="text-align: center"><b>SL</b></td>
					<td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
    }

    public function getTotalCostAttribute()
    {
        $sum = 0;
        foreach ($this->products as $p) {
            $sum += $p->total_contract_price;
        }
        return $sum;
    }

    public function getCostAfterSaleAttribute()
    {
        $sum = 0;
        foreach ($this->products as $p) {
            $sum += $p->total_allocated_contract_price;
        }
        return $sum;
    }

    public function getSaleCostAttribute()
    {
        return $this->total_cost - $this->cost_after_sale;
    }

    public function getVatPercentAttribute()
    {
        return $this->req_contract->vat_percent;
    }

    public function getVatCostAttribute()
    {
        return $this->cost_after_sale * $this->vat_percent / 100;
    }

    public function getCostAfterVatAttribute()
    {
        return $this->cost_after_sale + $this->vat_cost;
    }

    public function printDeliveryReport($request)
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SDT_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['FAX_CONG_TY'] = $this->employee_create->info->company->fax;
        $result['NGUOI_YEU_CAU'] = $this->warehouse_export_request->product_export_request ? $this->warehouse_export_request->product_export_request->employee_create->fullname : '';
        $result['SO_HOP_DONG'] = $result['HOP_DONG'] = $this->req_contract ? $this->req_contract->code : '';
        $result['NVKD'] = $this->req_contract ? $this->req_contract->employee_create->info->fullname : '';
        $result['SDT_NVKD'] = $this->req_contract ? $this->req_contract->employee_create->info->telephone : '';
        $result['KHACH_HANG'] = $this->customer_type == 1 ? $this->getGaraName() : $this->customer_name;
        $result['DIA_CHI'] = $this->customer_address;
        $result['DIEN_THOAI'] = $this->customer_mobile;
        $result['DAI_DIEN_NGUOI_NHAN'] = $this->customer_contact_name ?: '........................';
        $result['CHUC_VU_DAI_DIEN_NGUOI_NHAN'] = $this->req_contract ? $this->req_contract->deputy_role : '........................';
        $result['DIEN_THOAI_DAI_DIEN_NGUOI_NHAN'] = $this->customer_contact_phone ?: $this->customer_mobile;
        $result['MA_KHO'] = $this->warehouse->code;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['CHI_TIET_CO_GIA'] = $this->delivery_report_product_table;
        $result['CHI_TIET_HOP_DONG'] = $this->delivery_report_commodity_table;
        $result['CHI_TIET_KHONG_CO_GIA'] = $this->product_table_acceptance_report;
        $result['DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->fullname;
        $result['SDT_DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->telephone;
        $result['DATE'] = date('d');
        $result['MONTH'] = date('m');
        $result['YEAR'] = date('Y');
        return $result;
    }

    public function getDeliveryReportProductTableAttribute()
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td>' . $product->model_name . '</td>';
            $data = $data . '<td>' . $product->brand_name . '</td>';
            $data = $data . '<td>' . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->contract_price) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->total_contract_price) . '</td>';
            $data = $data . '</tr>';
        }
        $footer = '';
        $footer .= '<tr>
			<td></td>
			<td colspan="6" style="text-align: left"><b>Tổng thành tiền</b></td>
			<td style="text-align: right">' . formatCurrency($this->total_cost) . '</td>
		</tr>';
        if ($this->sale_cost > 0) {
            $footer .= '<tr>
				<td></td>
				<td colspan="6" style="text-align: left"><b>Giảm giá</b></td>
				<td style="text-align: right">' . formatCurrency($this->sale_cost) . '</td>
			</tr>';
            $footer .= '<tr>
				<td></td>
				<td colspan="6" style="text-align: left"><b>Tổng tiền sau giảm giá</b></td>
				<td style="text-align: right">' . formatCurrency($this->cost_after_sale) . '</td>
			</tr>';
        }
        if ($this->vat_percent > 0) {
            $footer .= '<tr>
				<td></td>
				<td colspan="6" style="text-align: left"><b>VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
				<td style="text-align: right">' . formatCurrency($this->vat_cost) . '</td>
			</tr>';
            $footer .= '<tr>
				<td></td>
				<td colspan="6" style="text-align: left"><b>Tổng tiền sau VAT</b></td>
				<td style="text-align: right">' . formatCurrency($this->cost_after_vat) . '</td>
			</tr>';
        }
        $footer .= '<tr>
				<td></td>
				<td colspan="7"><b>Bằng chữ:</b> ' . ucfirst(convertNumberToWords($this->cost_after_vat)) . ' đồng</td>
			</tr>';
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>ĐV</b></td>
                    <td style="text-align: center"><b>SL</b></td>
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

    public function canDeliveryEquipmentReport()
    {
        return $this->step == self::DANG_XUAT;
    }

    public function printDeliveryEquipmentReport($request)
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SDT_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['FAX_CONG_TY'] = $this->employee_create->info->company->fax;
        $result['NGUOI_YEU_CAU'] = $this->warehouse_export_request->product_export_request ? $this->warehouse_export_request->product_export_request->employee_create->fullname : '';
        $result['SO_HOP_DONG'] = $result['HOP_DONG'] = $this->req_contract ? $this->req_contract->code : '';
        $result['NVKD'] = $this->req_contract ? $this->req_contract->employee_create->info->fullname : '';
        $result['SDT_NVKD'] = $this->req_contract ? $this->req_contract->employee_create->info->telephone : '';
        $result['KHACH_HANG'] = $this->customer_type == 1 ? $this->getGaraName() : $this->customer_name;
        $result['DIA_CHI'] = $this->customer_address;
        $result['DIEN_THOAI'] = $this->customer_mobile;
        $result['DAI_DIEN_NGUOI_NHAN'] = $this->customer_contact_name ?: '........................';
        $result['CHUC_VU_DAI_DIEN_NGUOI_NHAN'] = $this->req_contract ? $this->req_contract->deputy_role : '........................';
        $result['DIEN_THOAI_DAI_DIEN_NGUOI_NHAN'] = $this->customer_contact_phone ?: $this->customer_mobile;
        $result['MA_KHO'] = $this->warehouse->code;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['CHI_TIET_HOP_DONG'] = $result['CHI_TIET'] = $this->delivery_equipment_report_product;
        $result['DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->fullname;
        $result['SDT_DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->telephone;
        $result['DATE'] = date('d');
        $result['MONTH'] = date('m');
        $result['YEAR'] = date('Y');
        return $result;
    }

    public function getDeliveryEquipmentReportProductAttribute()
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td>' . $product->model_name . '</td>';
            $data = $data . '<td>' . $product->brand_name . '</td>';
            $data = $data . '<td>' . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td style="text-align: right"></td>';
            $data = $data . '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>ĐV</b></td>
                    <td style="text-align: center"><b>SL</b></td>
					<td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function printPreliminaryHandoverReport($request)
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SDT_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['FAX_CONG_TY'] = $this->employee_create->info->company->fax;
        $result['NGUOI_YEU_CAU'] = $this->warehouse_export_request->product_export_request ? $this->warehouse_export_request->product_export_request->employee_create->fullname : '';
        $result['SO_HOP_DONG'] = $result['HOP_DONG'] = $this->req_contract ? $this->req_contract->code : '';
        $result['NVKD'] = $this->req_contract ? $this->req_contract->employee_create->info->fullname : '';
        $result['SDT_NVKD'] = $this->req_contract ? $this->req_contract->employee_create->info->telephone : '';
        $result['KHACH_HANG'] = $this->customer_type == 1 ? $this->getGaraName() : $this->customer_name;
        $result['DIA_CHI'] = $this->customer_address;
        $result['DIEN_THOAI'] = $this->customer_mobile;
        $result['DAI_DIEN_NGUOI_NHAN'] = $this->customer_contact_name ?: '........................';
        $result['CHUC_VU_DAI_DIEN_NGUOI_NHAN'] = $this->req_contract ? $this->req_contract->deputy_role : '........................';
        $result['DIEN_THOAI_DAI_DIEN_NGUOI_NHAN'] = $this->customer_contact_phone ?: $this->customer_mobile;
        $result['MA_KHO'] = $this->warehouse->code;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;

        if ($request->template_id == ReportTemplate::BAO_GIA_GIA0_NHAN_HANG_HOA_VAT_TU) {
            $result['CHI_TIET_HOP_DONG'] = $result['CHI_TIET'] = $this->delivery_report_commodity_table;
        } else {
            $result['CHI_TIET_HOP_DONG'] = $result['CHI_TIET'] = $this->product_table_acceptance_report;
        }

        $result['DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->fullname;
        $result['SDT_DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->telephone;
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        return $result;
    }

    public function getGaraName()
    {
        if ($this->customer->gara_name) {
            return $this->customer->gara_name;
        }
        return $this->customer->fullname;
    }

    public function getDataForBillPaymentRequest($request)
    {
        $status = true;
        $message = '';
        $result = 0;
        $supplier_id = $request->supplier_id;
        $account = Account::query()->where('identify_number', 3311)->first();

        $account_details = AccountDetail::query()->where('contractable_id', $this->id)->where('contractable_type', WarehouseExport::class)
            ->where('supplier_id', $supplier_id)->where('account_id', $account->id)->get();

        foreach($account_details as $account_detail) {
            if ($account_detail->type == AccountDetail::TYPE_HAS) {
                $result += $account_detail->money_value_exchange;

            }
            if ($account_detail->type == AccountDetail::TYPE_DEPT) {
                $result -= $account_detail->money_value_exchange;
            }
        }

        // if ($result <= 0) {
        //     $status = false;
        //     $message = 'Hợp đồng không có nợ cần trả!';
        // }

        return [$status, $message, $result];
    }
}
