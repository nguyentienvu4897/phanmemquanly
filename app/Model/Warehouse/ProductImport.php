<?php

namespace App\Model\Warehouse;

use App\Contract;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\CustomerDept;
use App\Model\Accounting\Work;
use App\Model\Order\BuyContract2;
use App\Model\Product\ProductVersion;
use App\Model\Sale\ContractAccounting;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\RootContractProduct;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContractItemProduct;
use App\Model\Sale\Supplier;
use App\Model\Sale\SupportAccounting;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Order\OrderRequestProduct;
use App\Model\Order\OrderRequest;
use App\Model\Order\OrderNotification;
use App\Model\Order\ProductAllocation;
use App\Model\Order\InlandProductAllocation;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandOrderRequestProductBuyer;
use App\Model\Order\InlandOrderRequestProductBuyerGroup;
use App\Model\Order\InlandContractHasBuyerGroup;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractPromotion;
use Auth;
use DB;
use \Carbon\Carbon;
use App\Model\Accounting\Cost;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceContractItem;
use App\Model\Customers\WrServiceContractMerchandise;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\Order\FirmWarrantyRequests\FirmWarrantyRequest;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\InlandOrderRequestNewProduct;
use App\Model\Order\InlandOrderRequestNewProductDetail;
use App\Model\Order\InlandOrderSummaryNewProduct;
use App\Model\Order\InlandProductArrivedNew;
use App\Model\Order\InlandPurchaseInvoiceProduct;
use App\Model\Order\InvoiceProductDetail2;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\OrderStockProgress;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Order\ProductArrivedNotify;
use App\Model\Order\PurchaseInvoiceProduct;
use App\Model\Sale\Firm\Design\ManufactureRequirement;
use App\Model\Sale\ServiceContractItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class ProductImport extends ImportModel
{

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if ($model->is_import_direct) {
                if ($model->type != ImportModel::NHAP_GHEP) {
                    $parent = $model->product_import_request;
                } else {
                    $parent = $model->join_export_request;
                }
            } else {
                $parent = $model->warehouse_import;
            }
            FilterDepartmentHelper::saveInfo($model, $parent);
        });
    }

    public function join_export_request() {
        return $this->belongsTo(JoinExportRequest::class, 'join_export_request_id', 'id');
    }

    public function product_import_request () {
        return $this->belongsTo(ProductImportRequest::class, 'product_import_request_id', 'id');
    }

    public function warehouse_import()
    {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImport', 'warehouse_import_id', 'id');
    }

    public function product_transfer()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductTransfer', 'product_transfer_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Warehouse\ProductImportDetail', 'parent_id', 'id');
    }

    public function costs()
    {
        return $this->hasMany('App\Model\Warehouse\ImportCost', 'product_import_id', 'id');
    }

    public function contract_costs()
    {
        return $this->hasMany('App\Model\Warehouse\OrderImportContract', 'product_import_id', 'id');
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_id', 'id');
    }

    public function service_contract()
    {
        return $this->belongsTo(ServiceContract::class);
    }

    public function wr_service_contract()
    {
        return $this->belongsTo(WrServiceContract::class, 'wr_service_contract_id', 'id');
    }

    public function firm_contract()
    {
        return $this->belongsTo(FirmContract::class);
    }

    public function firm_contract_tab()
    {
        return $this->belongsTo(FirmContractTab::class);
    }

    public function accounting() {
        return $this->morphMany(AccountDetail::class, 'invoiceable')->where('money_value_exchange', '<>', 0)->orderBy('group')->orderBy('type')->orderBy('id');
    }

    public function tabs()
    {
        return $this->hasMany(ProductImportTab::class, 'parent_id');
    }

    public function arrange_delivery()
    {
        return $this->hasOne(ProductImportExportArrangeDelivery::class, 'parent_id', 'id')->where('type', 1);
    }

    public function executors()
    {
        return $this->hasMany(ProductImportExportArrangeDeliveryExecutor::class, 'parent_id', 'id')->where('type', 1);
    }

    public function getInlandCostsAttribute()
    {
        return ImportCost::where('product_import_id', $this->id)
            ->where('type', ImportCost::NOI_DIA)
            ->get();
    }

    public function getPickUpCostsAttribute()
    {
        return ImportCost::where('product_import_id', $this->id)
        ->where('type', ImportCost::BOC_XEP)
        ->get();
    }

    public function getLinkAttribute()
    {
        return '<a href="'.route('productImport.show', $this->id).'" target="_blank">'.$this->code.'</a>';
    }

    public function getSupplierAttribute()
    {
        if($this->warehouse_import) {
            return $this->warehouse_import->supplier;
        } else if($this->product_import_request) {
            return $this->product_import_request->supplier;
        }
    }

    public function getOrderNotificationIdAttribute()
    {
        if ($this->type == self::MUA_HANG_NUOC_NGOAI) return $this->warehouse_import->order_notification_id;
        return null;
    }

    public function getProductArrivedNotifyAttribute()
    {
        if ($this->type == self::MUA_HANG_NUOC_NGOAI || $this->type == self::MUA_HANG_TRONG_NUOC) return $this->warehouse_import->product_arrived_notify;
        return null;
    }

    // public function getProductImportRequestIdAttribute()
    // {
    //     if ($this->is_import_direct) {
    //         return $this->product_import_request_relation->id;
    //     }
    //     return $this->warehouse_import->warehouse_import_request ?
    //         $this->warehouse_import->warehouse_import_request->product_import_request_id : null;
    // }

    // public function getProductImportRequestAttribute()
    // {
    //     if ($this->is_import_direct) {
    //         return $this->product_import_request_relation;
    //     }
    //     return $this->warehouse_import->warehouse_import_request ?
    //         $this->warehouse_import->warehouse_import_request->product_import_request : null;
    // }

    public function getHasDeliveryAttribute()
    {
        if ($this->is_import_direct) return false;
        return $this->warehouse_import->transition_type == self::CONG_TY_VAN_CHUYEN;
    }

    public static function getData($id)
    {
        $data = self::where('id', $id)
            ->with([
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.product',
                'accounting.employee.info',
                'accounting.obj_department',
                'accounting.obj_part',
                'accounting.work',
                'accounting.supplier',
                'warehouse_import' => function ($q) {
                    $q->with([
                        'employee_create' => withInfo(),
                        'warehouse',
                        'supplier' => function ($q) {
                            $q->select(['id', 'fullname']);
                        },
                        'customer' => function ($q) {
                            $q->select(['id', 'fullname', 'code']);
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
                    ]);
                },
                'products' => function ($q) {
                    $q->with([
                        'product',
                        'lot',
                        'product_import_request_detail',
                        'order_detail' => function ($q1) {
                            $q1->with([
                                'contract_detail' => function ($q2) {
                                    $q2->with([
                                        'order_request' => function ($q3) {
                                            $q3->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                                ]);
                                        },
                                    ]);
                                },
                            ]);
                        },
                        'contract_detail' => function ($q2) {
                            $q2->with([
                                'order_request' => function ($q3) {
                                    $q3->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                            ]);
                        },
                        'inland_notify_detail' => function ($q1) {
                            $q1->with([
                                'contract_detail' => function ($q2) {
                                    $q2->with([
                                        'order_request' => function ($q3) {
                                            $q3->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                                ]);
                                        },
                                    ]);
                                },
                            ]);
                        },
                        'rule_inland_notify_detail' => function ($q1) {
                            $q1->with([
                                'order_request' => function ($q3) {
                                    $q3->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                            ]);
                        },
                        'customers' => function ($q) {
                            $q->with([
                                'invoice_detail' => function ($q2) {
                                    $q2->with([
                                        'order_request' => function ($q3) {
                                            $q3->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                                ]);
                                        },
                                    ]);
                                },
                                'inland_contract_detail_new' => function ($q2) {
                                    $q2->with([
                                        'order_request' => function ($q3) {
                                            $q3->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                                ]);
                                        },
                                    ]);
                                },
                                'inland_contract_detail',
                                'inland_order_request' => function ($q3) {
                                    $q3->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'firm_warranty_request' => function ($q3) {
                                    $q3->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                            ]);
                        },
                        'acc_warehouses'
                    ]);
                },
                'costs.supplier',
                'employee_create' => withInfo(),
                'product_transfer',
                'firm_contract.products' => function ($q) {
                    $q->select(['*', 'price_extra as extra_price']);
                },
                'tabs.products',
                'arrange_delivery',
                'executors',
                'join_export_request.product_export'
            ])
            ->firstOrFail();
        $data->is_import_direct = (bool)$data->is_import_direct;
        foreach ($data->products as $product) {
            $product->product_name = $product->product->name;
            $product->code = $product->product->code;
            $product->model_name = $product->product->model->name;
            $product->unit_name = $product->product->base_unit->name;
            $product->brand_name = $product->product->brand->name;
        }
        $result = $data->toArray();
        $product_import_request_id = $data->product_import_request_id;
        if ($product_import_request_id) {
            $product_import_request = ProductImportRequest::where('id', $product_import_request_id)
                ->with([
                    'product_arrived_notify' => function ($q) {
                        $q->select(['id', 'code', 'type', 'buy_contract_id', 'vat_percent']);
                    },
                    'inland_product_arrived_new' => function ($q) {
                        $q->with(['inland_buy_contract_new']);
                    },
                    'costs',
                    'products',
                    'product_export_request' => function ($q) {
                        $q->select(['id', 'code', 'vat_percent', 'contract_id', 'service_contract_id', 'firm_contract_id', 'type', 'status'])
                            ->with(['contract', 'service_contract', 'firm_contract']);
                    },
                    'firm_contract.products' => function ($q) {
                        $q->select(['*', 'price_extra as extra_price']);
                    },
                    'supplier' => function ($q) {
                        $q->select(['id', 'fullname']);
                    },
                    'customer' => function ($q) {
                        $q->select(['id', 'fullname', 'code']);
                    },
                    'tabs' => function($q) {
                        $q->with([
                            'products' => function ($q) {
                                $q->where('qty', '>', 0);
                            }
                        ]);
                    }
                ])
                ->firstOrFail();
            $product_export_request = $product_import_request->product_export_request;
            if ($product_export_request) {
                $settlement = false;
                if (isset($product_import_request->firm_contract)) {
                    $settlement_contract = $product_import_request->firm_contract->settlement_contract;
                    $settlement = $settlement_contract && $settlement_contract->status == 5 && $settlement_contract->approved_time && $settlement_contract->approved_time <= $product_import_request->created_at;
                }

                if ($product_export_request->firm_contract) {
                    $product_export_request->contract_code = $product_export_request->firm_contract->code;
                }

                if ($settlement) {
                    $product_export = ProductExport::query()->where('product_export_request_id', $product_export_request->id)->first();
                    $product_export_request->date_accounting = $product_export->approved_time->format('d/m/Y');
                }
                $product_export_request->settlement = $settlement;
                $product_import_request->product_export_request = $product_export_request;
            }

            if ($product_import_request->borrow_sell_request) {
                $borrow_sell_request = $product_import_request->borrow_sell_request;
                $settlement = false;
                if ($borrow_sell_request->contractable_type == FirmContract::class) {
                    $settlement_contract = $borrow_sell_request->contractable->settlement_contract;
                    $settlement = $settlement_contract && $settlement_contract->status == 5 && $settlement_contract->approved_time && $settlement_contract->approved_time <= $product_import_request->created_at;
                }
                $borrow_sell_request->contract_code = $borrow_sell_request->contractable->code ?? null;
                $borrow_sell_request->date_accounting = $borrow_sell_request->created_at->format('d/m/Y');
                $borrow_sell_request->settlement = $settlement;
                $product_import_request->borrow_sell_request = $borrow_sell_request;
            }

            if ($product_import_request->firm_contract) {
                $firm_contract = $product_import_request->firm_contract;
                $total_discount = $firm_contract->total_product_discount;
                $total_after_extra = $firm_contract->total_product_cost + $firm_contract->total_product_extra;
                $product_import_request->sale_invoice = $total_discount;
                $product_import_request->sale_invoice_percent = $total_discount / $total_after_extra * 100;
            }

            if ($product_import_request->order_import_request_id) {
                $order_import_request = OrderImportRequest::getDataForShow($product_import_request->order_import_request_id);
                $product_import_request->order_import_request = $order_import_request;
                $result['order_import_request'] = $order_import_request;
            }
            $product_import_request = $product_import_request->toArray();
            if (isset($product_import_request['tabs'])) {
                $tabs = [];
                foreach ($product_import_request['tabs'] as $tab) {
                    if (count($tab['products'])) $tabs[] = $tab;
                }
                $product_import_request['tabs'] = $tabs;
            }
            if (!$result['is_import_direct']) {
                $result['warehouse_import']['product_import_request'] = $product_import_request;
            } else {
                $result['product_import_request'] = $product_import_request;
            }
        }

        return $result;
    }

    public static function getDataForProductAllocation($id)
    {
        $product_import = ProductImport::findOrFail($id);
        $warehouse_import = WarehouseImport::where('id', $product_import->warehouse_import_id)
            ->with([
                'products',
            ])
            ->firstOrFail();
        $order_notification_id = $warehouse_import->order_notification_id;
        $order_requests = OrderRequest::where('notification_id', $order_notification_id)->where('status', 1)->pluck('id')->toArray();
        $requests = OrderRequestProduct::whereIn('parent_id', $order_requests)
            ->select(['id', 'product_id', 'adjusted_qty', 'allocated_qty', 'parent_id', 'unit_id'])
            ->with([
                'order_request' => function ($q) {
                    $q->select(['id', 'code', 'created_by'])
                        ->with([
                            'employee_create' => withInfo()
                        ]);
                },
                'customers'
            ])
            ->get();
        $notification = OrderNotification::where('id', $order_notification_id)
            ->with([
                'employee_create' => withInfo(),
                'brand' => function ($q) {
                    $q->select(['id', 'name']);
                }
            ])
            ->firstOrFail();
        $result = $warehouse_import->toArray();
        $result['requests'] = $requests;
        $result['notification'] = $notification;
        $result['product_import'] = $product_import;
        $result['buy_contract'] = $warehouse_import->product_arrived_notify->contract;
        $result['supplier'] = $warehouse_import->supplier;
        return $result;
    }

    public static function getDataForInlandProductAllocation($id)
    {
        $product_import = ProductImport::findOrFail($id);
        $warehouse_import = WarehouseImport::where('id', $product_import->warehouse_import_id)
            ->with([
                'products',
            ])
            ->firstOrFail();
        $inland_buy_contract_id = $product_import->product_arrived_notify->inland_buy_contract_id;
        $inland_buy_contract = InlandBuyContract::findOrFail($inland_buy_contract_id);
        $buyer_group_ids = InlandContractHasBuyerGroup::where('inland_buy_contract_id', $inland_buy_contract_id)->pluck('buyer_group_id')->toArray();
        $buyer_products = InlandOrderRequestProductBuyer::whereIn('buyer_group_id', $buyer_group_ids)
            ->with([
                'buyer_group' => function ($q) {
                    $q->with([
                        'parent' => function ($q) {
                            $q->select(['id', 'code', 'created_by'])
                                ->with([
                                    'employee_create' => withInfo()
                                ]);
                        },
                    ]);
                },
                'product' => function ($q) {
                    $q->with(['customers']);
                }
            ])
            ->get();
        $result = $warehouse_import->toArray();
        $result['buyer_products'] = $buyer_products;
        $result['inland_buy_contract'] = $inland_buy_contract;
        $result['product_import'] = $product_import;
        return $result;
    }

    public static function getDataForTransferProductAllocation($id)
    {
        $product_import = ProductImport::findOrFail($id);

        $warehouse_import = WarehouseImport::where('id', $product_import->warehouse_import_id)
            ->with([
                'products',
            ])
            ->firstOrFail();

        $product_import_request = ProductImportRequest::findOrFail($product_import->product_import_request_id);
        $product_export_request = ProductExportRequest::findOrFail($product_import_request->product_export_request_id);
        $transfer_requests = ProductTransferRequest::where('product_export_request_id', $product_export_request->id)->pluck('id')->toArray();
        $requests = ProductTransferRequestProduct::whereIn('parent_id', $transfer_requests)
            ->select(['id', 'product_id', 'qty', 'allocated_qty', 'parent_id', 'unit_id'])
            ->with([
                'product_transfer_request' => function ($q) {
                    $q->select(['id', 'code', 'created_by'])
                        ->with([
                            'employee_create' => withInfo()
                        ]);
                },
                'customers'
            ])
            ->get();
        $result = $warehouse_import->toArray();
        $result['requests'] = $requests;
        $result['product_export_request'] = $product_export_request;
        $result['product_import'] = $product_import;
        return $result;
    }

    public function getPrintDataAttribute()
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['LOAI_NHAP'] = self::TYPES[$this->type];
        $result['PHIEU_NHAP_KHO'] = $this->warehouse_import->code;
        $result['THU_KHO'] = $this->warehouse_import->employee_create->fullname;
        $result['NGAY_LAP'] = date('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['NHA_CUNG_CAP'] = $this->warehouse_import->supplier ? $this->warehouse_import->supplier->fullname : '';
        $result['NGUOI_GIAO_HANG'] = $this->warehouse_import->shipper;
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
            $data = $data . '<td>' . $product->lot->product_name . '</td>';
            $data = $data . '<td>' . $product->lot->model_name . '</td>';
            $data = $data . '<td>' . $product->lot->code . '</td>';
            $data = $data . '<td>' . $product->lot->brand_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td>' . $product->lot->unit_name . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->supplier_price) . '</td>';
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
                    <td style="text-align: center"><b>Số lượng</b></td>
                    <td style="text-align: center"><b>Đơn vị tính</b></td>
                    <td style="text-align: center"><b>Giá NCC (VNĐ)</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public static function searchByFilter($request)
    {
        $result = ProductImport::with([
            'employee_create' => withInfo(),
            'warehouse_import' => function ($q) {
                $q->with(['warehouse_import_request' => function($q2) {
                    $q2->with(['product_import_request' => function ($q3) {
                        $q3->with(['product_arrived_notify',
                        'inland_product_arrived_notify',
                        'employee_create' => withInfo(true),
                        'product_export_request' => function ($q) {
                            $q->with([
                                    'employee_create' => withInfo(true),
                                ]);
                        },
                    ]);
                    }]);
                }]);
            },
            'join_export_request.employee_create'
        ]);

        if ($request->type == 'all') {
            $user = Auth::user();
            if ($user->can('Xem phiếu nhập hàng theo tổng công ty')) {
            } elseif ($user->can('Xem phiếu nhập hàng theo công ty')) {
                $result = $result->where('company_id', $user->info->company_id);
            } elseif ($user->can('Xem phiếu nhập hàng theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $result = $result->whereIn('department_id', $department_ids);
            } else {
                $result = $result->where('created_by', $user->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } elseif ($request->type == 'forAccounting') {
            $result->whereIn('warehouse_id', Auth::user()->accounting_warehouse_ids);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->import_type)) {
            $result = $result->where('type', $request->import_type);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->requester)) {
            $requester = $request->requester;
            $result = $result->whereHas('warehouse_import', function($q) use ($requester) {
                $q->whereHas('warehouse_import_request', function ($q1) use ($requester){
                   $q1->whereHas('product_import_request', function ($q2) use ($requester) {
                       $q2->where('created_by', $requester);
                   });
                });
            });
        }

        if (!empty($request->contract_code)) {
            $contracts = Contract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $service_contracts = ServiceContract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $firm_contracts = FirmContract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $inland_product_arrived_new = InlandProductArrivedNew::where('inland_buy_contract_new_code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $order_import_request = OrderImportRequest::where('buy_contract2_code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $inland_buy_contract = InlandBuyContract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $product_arrived_notify = ProductArrivedNotify::whereIn('inland_buy_contract_id', $inland_buy_contract)->pluck('id')->toArray();

            $product_import_request_1 = ProductImportRequest::whereIn('inland_product_arrived_new_id', $inland_product_arrived_new)->pluck('id')->toArray();
            $product_import_request_2 = ProductImportRequest::whereIn('order_import_request_id', $order_import_request)->pluck('id')->toArray();
            $product_import_request_3 = ProductImportRequest::whereIn('notify_id', $product_arrived_notify)->pluck('id')->toArray();

            $product_import_request = array_unique(array_merge($product_import_request_1, $product_import_request_2, $product_import_request_3));

            $result = $result->where(function ($q) use ($contracts, $service_contracts, $firm_contracts, $product_import_request) {
                $q->whereIn('contract_id', $contracts)
                    ->orWhereIn('service_contract_id', $service_contracts)
                    ->orWhereIn('firm_contract_id', $firm_contracts)
                    ->orWhereIn('product_import_request_id', $product_import_request);
            });
        }

        if (!empty($request->employee_created_request)) {
            $result = $result->where('employee_created_request_id', $request->employee_created_request);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->where('warehouse_id', $request->warehouse_id);
        }

        if (!empty($request->customer)) {
            $customer = DB::table('customers')->find($request->customer);

            if($customer->is_supplier) {
                $warehouse_import_ids = WarehouseImport::where('supplier_id', $request->customer)->pluck('id')->toArray();
                $result = $result->whereIn('warehouse_import_id', $warehouse_import_ids);
            } elseif ($customer->is_customer) {
                $result = $result->whereHas('warehouse_import', function ($q) use ($customer) {
                    $q->where('customer_id', $customer->id);
                });
            }
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->product_name)) {
            $product_ids = Product::where('name', 'like', '%' . $request->product_name . '%')->orWhere('code', 'like', '%' . $request->product_name . '%')->pluck('id')->toArray();
            $product_import_ids = ProductImportDetail::whereIn('product_id', $product_ids)->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $product_import_ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<', addDay($request->endDate));
        }

        if ($request->get('status')) {
            $result = $result->where('status', $request->status);
        }

        if ($code_warehouse_import = $request->get('code_warehouse_import')) {
            $result = $result->whereHas('warehouse_import', function ($sql) use ($code_warehouse_import) {
                $sql->where('code', $code_warehouse_import);
            });
        }


        return $result;
    }

    public function canEdit()
    {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView()
    {
        if(Auth::user()->can('Kế toán kho') && Auth::user()->info->company_id == $this->company_id) return true;
        if(Auth::user()->can('Xem phiếu nhập hàng theo tổng công ty')) return true;
        if(Auth::user()->can('Xem phiếu nhập hàng theo công ty') && Auth::user()->info->company_id == $this->company_id) return true;
        $department_ids = EmployeeManageDepartment::query()
            ->where('employee_id', auth()->user()->id)
            ->where('company_id', auth()->user()->info->company_id)
            ->pluck('department_id')
            ->toArray();
        if(Auth::user()->can('Xem phiếu nhập hàng theo phòng ban') && in_array($this->department_id, $department_ids)) return true;
        if(Auth::user()->id == $this->created_by || Auth::user()->id == config('admin')) return true;
        if ($this->is_import_direct && auth()->user()->can('Kế toán kho')) return true;
        if ($this->type == self::MUA_HANG_NUOC_NGOAI &&
            (Auth::user()->id == $this->buyer_id || Auth::user()->id == $this->summary_user_id) &&
            $this->status == 1) return true;
        if ($this->type == self::MUA_HANG_TRONG_NUOC &&
            Auth::user()->id == $this->buyer_id &&
            $this->status == 1) return true;
        return false;
    }

    public function generateCode()
    {
        $this->code = "PNH-" . generateCode(5, $this->id);
        $this->save();
    }

    public function canCreateProductAllocation()
    {
        if ($this->type != self::MUA_HANG_NUOC_NGOAI || $this->status != 1 || Auth::user()->id != $this->created_by) return false;
        if (!$this->product_arrived_notify->buy_contract_id) return false;
        $exist = ProductAllocation::where('product_import_id', $this->id)->first();
        if ($exist) return false;
        $other = ProductAllocation::where('order_notification_id', $this->order_notification_id)
            ->where('status', '!=', 1)
            ->first();
        if ($other) return false;
        return true;
    }

    public function canCreateInlandProductAllocation()
    {
        if ($this->type != self::MUA_HANG_TRONG_NUOC || $this->status != 1 || Auth::user()->id != $this->created_by) return false;
        if (!$this->product_arrived_notify->inland_buy_contract_id) return false;
        $exist = InlandProductAllocation::where('product_import_id', $this->id)->first();
        if ($exist) return false;
        // $other = InlandProductAllocation::where('inland_buy_contract_id', $this->product_arrived_notify->inland_buy_contract_id)
        //     ->where('status', '!=', 1)
        //     ->first();
        // if ($other) return false;
        return true;
    }

    public function canCreateTransferProductAllocation()
    {
        if ($this->type != self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH || $this->status != 1 || Auth::user()->id != $this->created_by || $this->is_import_direct) return false;
        $exist = TransferProductAllocation::where('product_import_id', $this->id)->first();
        if ($exist) return false;
        return true;
    }

    public function getBuyerIdAttribute()
    {
        if ($this->type == self::MUA_HANG_NUOC_NGOAI || $this->type == self::MUA_HANG_TRONG_NUOC) return $this->warehouse_import->warehouse_import_request->product_import_request->created_by;
        return null;
    }

    public function getSummaryUserIdAttribute()
    {
        if ($this->type == self::MUA_HANG_NUOC_NGOAI) {
            $order_notification = OrderNotification::findOrFail($this->order_notification_id);
            return $order_notification->created_by;
        }
        return null;
    }

    public function getNeedAllocationAttribute()
    {
        return $this->type == self::MUA_HANG_NUOC_NGOAI ||
            // $this->type == self::MUA_HANG_TRONG_NUOC ||
            $this->type == self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH;
    }

    public function syncCosts($inland_costs, $contract_costs, $pick_up_costs, $type = 'init')
    {
        if ($type == 'init' && $this->type == self::MUA_HANG_NUOC_NGOAI_MOI) {
            $product_import_request = ProductImportRequest::find($this->product_import_request_id);
            foreach ($product_import_request->contract_costs as $cc) {
                $contract_cost = new OrderImportContract();
                $contract_cost->product_import_id = $this->id;
                $contract_cost->buy_contract2_id = $cc->buy_contract2_id;
                $contract_cost->save();
                foreach ($cc->costs as $cost) {
                    $c = new OrderImportContractCost();
                    $c->parent_id = $contract_cost->id;
                    $c->name = $cost->name;
                    $c->attachment = $cost->attachment;
                    $c->buy_contract_cost_id = $cost->buy_contract_cost_id;
                    $c->cost_id = $cost->cost_id;
                    $c->value = $cost->value;
                    $c->save();
                }
            }
        }
        if ($this->type == self::MUA_HANG_NUOC_NGOAI) {
            ImportCost::where('product_import_id', '=', $this->id)
                ->where('type', ImportCost::NCC)
                ->delete();
            $current_supplier_costs = ImportCost::where('product_import_request_id', '=', $this->product_import_request_id)
                ->where('type', ImportCost::NCC)
                ->get();
            foreach ($current_supplier_costs as $i => $c) {
                $cost = new ImportCost();
                $cost->product_import_id = $this->id;
                $cost->type = ImportCost::NCC;
                $cost->cost_id = $c->cost_id;
                $cost->name = $c->name;
                $cost->value = $c->value;
                $cost->currency = $c->currency;
                $cost->exchange_rate = $c->exchange_rate;
                $cost->attachment = $c->attachment;
                $cost->save();
            }
        }
        if ($this->type == self::MUA_HANG_NUOC_NGOAI || $this->type == self::MUA_HANG_NUOC_NGOAI_MOI) {
            ImportCost::where('product_import_id', '=', $this->id)
                ->where('type', ImportCost::QUOC_TE)
                ->delete();
            $current_foreign_costs = ImportCost::where('product_import_request_id', '=', $this->product_import_request_id)
                ->where('type', ImportCost::QUOC_TE)
                ->get();
            foreach ($current_foreign_costs as $i => $c) {
                $cost = new ImportCost();
                $cost->product_import_id = $this->id;
                $cost->type = ImportCost::QUOC_TE;
                $cost->cost_id = $c->cost_id;
                $cost->name = $c->name;
                $cost->value = $c->value;
                $cost->currency_id = $c->currency_id;
                $cost->currency = $c->currency;
                $cost->exchange_rate = $c->exchange_rate;
                $cost->calculate_tax = $c->calculate_tax;
                $cost->attachment = $c->attachment;
                $cost->supplier_id = $c->supplier_id;
                $cost->value_before_vat = $c->value_before_vat;
                $cost->vat_percent = $c->vat_percent;
                $cost->vat_cost = $c->vat_cost;
                $cost->save();
            }
        }

        if ($inland_costs) {
            if ($type == 'init') {
                ImportCost::where('product_import_id', '=', $this->id)
                    ->where('type', ImportCost::NOI_DIA)
                    ->delete();
                foreach ($inland_costs as $c) {
                    $cost = new ImportCost();
                    $cost->product_import_id = $this->id;
                    $cost->type = ImportCost::NOI_DIA;
                    $cost->cost_id = $c['cost_id'];
                    $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NOI_DIA)->firstOrFail();
                    $cost->name = $cost_obj->name;
                    $cost->value_before_vat = $c['value_before_vat'];
                    $cost->vat_percent = $c['vat_percent'];
                    $cost->vat_cost = $cost->value_before_vat * $cost->vat_percent / 100;
                    $cost->value = $cost->value_before_vat + $cost->vat_cost;
                    $cost->note = isset($c['note']) ? $c['note'] : '';
                    $cost->currency_id = 1;
                    $cost->currency = 'VNĐ';
                    $cost->supplier_id = $c['supplier_id'] ?? null;
                    $cost->exchange_rate = 1;

                    if (isset($c['attachment'])) {
                        if (is_object($c['attachment']) && get_class($c['attachment']) == UploadedFile::class) {
                            $s3Client = new CmcS3Helper();
                            $file = $c['attachment'];
                            $result = $s3Client->putFile($file, 'product_imports');
                            if ($result) $cost->attachment = $result;
                        } else {
                            $cost->attachment = $c['attachment'];
                        }
                    }
                    $cost->save();
                }
            } else {
                $exists = array_filter(array_map("getId", $inland_costs));
                ImportCost::where('product_import_id', '=', $this->id)
                    ->where('type', ImportCost::NOI_DIA)
                    ->whereNotIn('id', $exists)
                    ->delete();
                foreach ($inland_costs as $c) {
                    $cost = null;
                    if (isset($c['id'])) {
                        $cost = ImportCost::where('product_import_id', $this->id)
                            ->where('type', ImportCost::NOI_DIA)
                            ->where('id', $c['id'])->first();
                    }
                    if (!$cost) {
                        $cost = new ImportCost();
                        $cost->product_import_id = $this->id;
                        $cost->type = ImportCost::NOI_DIA;
                    }
                    $cost->cost_id = $c['cost_id'];
                    $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NOI_DIA)->firstOrFail();
                    $cost->name = $cost_obj->name;
                    $cost->value_before_vat = $c['value_before_vat'];
                    $cost->vat_percent = $c['vat_percent'];
                    $cost->vat_cost = $cost->value_before_vat * $cost->vat_percent / 100;
                    $cost->value = $cost->value_before_vat + $cost->vat_cost;
                    $cost->note = isset($c['note']) ? $c['note'] : '';
                    $cost->currency_id = 1;
                    $cost->currency = 'VNĐ';
                    $cost->supplier_id = $c['supplier_id'] ?? null;
                    $cost->exchange_rate = 1;
                    if (isset($c['attachment'])) {
                        if (is_object($c['attachment']) && get_class($c['attachment']) == UploadedFile::class) {
                            $s3Client = new CmcS3Helper();
                            $file = $c['attachment'];
                            $result = $s3Client->putFile($file, 'product_imports');
                            if ($result) $cost->attachment = $result;
                        } else {
                            $cost->attachment = $c['attachment'];
                        }
                    }
                    $cost->save();
                }
            }
        }

        if ($contract_costs) {
            $exists = array_filter(array_map("getId", $contract_costs));
            ImportCost::where('product_import_id', '=', $this->id)
                ->where('type', ImportCost::HOP_DONG_MUA)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($contract_costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = ImportCost::where('product_import_id', $this->id)
                        ->where('type', ImportCost::HOP_DONG_MUA)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new ImportCost();
                    $cost->product_import_id = $this->id;
                    $cost->type = ImportCost::HOP_DONG_MUA;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->value_before_vat = $c['value_before_vat'];
                $cost->vat_percent = $c['vat_percent'];
                $cost->vat_cost = $cost->value_before_vat * $cost->vat_percent / 100;
                $cost->value = $cost->value_before_vat + $cost->vat_cost;
                $cost->note = isset($c['note']) ? $c['note'] : '';
                $cost->currency_id = 1;
                $cost->currency = 'VNĐ';
                $cost->exchange_rate = 1;
                $cost->save();
            }
        }

        if ($pick_up_costs) {
            if ($type == 'init') {
                ImportCost::where('product_import_id', '=', $this->id)
                    ->where('type', ImportCost::BOC_XEP)
                    ->delete();
                foreach ($pick_up_costs as $c) {
                    $cost = new ImportCost();
                    $cost->product_import_id = $this->id;
                    $cost->type = ImportCost::BOC_XEP;
                    $cost->cost_id = $c['cost_id'];
                    $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NOI_DIA)->firstOrFail();
                    $cost->name = $cost_obj->name;
                    $cost->value_before_vat = $c['value_before_vat'];
                    $cost->vat_percent = $c['vat_percent'];
                    $cost->vat_cost = $cost->value_before_vat * $cost->vat_percent / 100;
                    $cost->value = $cost->value_before_vat + $cost->vat_cost;
                    $cost->note = isset($c['note']) ? $c['note'] : '';
                    $cost->currency_id = 1;
                    $cost->currency = 'VNĐ';
                    $cost->supplier_id = $c['supplier_id'] ?? null;
                    $cost->exchange_rate = 1;

                    if (isset($c['attachment'])) {
                        if (is_object($c['attachment']) && get_class($c['attachment']) == UploadedFile::class) {
                            $s3Client = new CmcS3Helper();
                            $file = $c['attachment'];
                            $result = $s3Client->putFile($file, 'product_imports');
                            if ($result) $cost->attachment = $result;
                        } else {
                            $cost->attachment = $c['attachment'];
                        }
                    }


                    $cost->save();
                }
            } else {
                $exists = array_filter(array_map("getId", $pick_up_costs));
                ImportCost::where('product_import_id', '=', $this->id)
                    ->where('type', ImportCost::BOC_XEP)
                    ->whereNotIn('id', $exists)
                    ->delete();
                foreach ($pick_up_costs as $c) {
                    $cost = null;
                    if (isset($c['id'])) {
                        $cost = ImportCost::where('product_import_id', $this->id)
                            ->where('type', ImportCost::BOC_XEP)
                            ->where('id', $c['id'])->first();
                    }
                    if (!$cost) {
                        $cost = new ImportCost();
                        $cost->product_import_id = $this->id;
                        $cost->type = ImportCost::BOC_XEP;
                    }
                    $cost->cost_id = $c['cost_id'];
                    $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NOI_DIA)->firstOrFail();
                    $cost->name = $cost_obj->name;
                    $cost->value_before_vat = $c['value_before_vat'];
                    $cost->vat_percent = $c['vat_percent'];
                    $cost->vat_cost = $cost->value_before_vat * $cost->vat_percent / 100;
                    $cost->value = $cost->value_before_vat + $cost->vat_cost;
                    $cost->note = isset($c['note']) ? $c['note'] : '';
                    $cost->currency_id = 1;
                    $cost->currency = 'VNĐ';
                    $cost->supplier_id = $c['supplier_id'] ?? null;
                    $cost->exchange_rate = 1;
                    if (isset($c['attachment'])) {
                        if (is_object($c['attachment']) && get_class($c['attachment']) == UploadedFile::class) {
                            $s3Client = new CmcS3Helper();
                            $file = $c['attachment'];
                            $result = $s3Client->putFile($file, 'product_imports');
                            if ($result) $cost->attachment = $result;
                        } else {
                            $cost->attachment = $c['attachment'];
                        }
                    }
                    $cost->save();
                }
            }
        }
    }

    /**
     * @return bool
     */
    public function canUpdateUnitCostPriceFromSupplierPrice()
    {
        return false;
        return in_array($this->type, [
            self::MUA_HANG_NUOC_NGOAI,
            self::MUA_HANG_TRONG_NUOC,
            self::MUA_HANG_NUOC_NGOAI_MOI,
            self::MUA_HANG_TRONG_NUOC_MOI,
            self::MUA_HANG_TRONG_NUOC_HDNT
        ]);
    }

    public function updateUnitCostPriceOfProducts()
    {
        if ($this->canUpdateUnitCostPriceFromSupplierPrice()) {
            foreach ($this->products as $p) {
                $product = $p->product;
                $unit_old = $product->units_for_history;
                $units = $product->units;
                foreach ($units as $u) {
                    $u->cost_price = $u->unit_coefficient * $p->supplier_price;
                    $u->save();
                }
                $unit_new = $product->units_for_history;
                if (json_encode($unit_old) != json_encode($unit_new)) {
                    $version_data = Product::getDataForVersion($product->id);
                    $version = ProductVersion::create([
                        'time' => Carbon::now(),
                        'product_id' => $product->id,
                        'product_data' => json_encode($version_data),
                        'created_by' => Auth::user()->id
                    ]);
                    $product->createHistoryRecord($version->id, 'units', json_encode($unit_old), json_encode($unit_new));
                }
            }
        }
    }

    public function updateWarehouse()
    {
        if ($this->status != 1) return;
        if (!$this->is_import_direct) {
            $this->warehouse_import->status = 1;
            $this->warehouse_import->handled_time = Carbon::now();
            $this->warehouse_import->save();
            Redis::publish("ke_toan_only_" . $this->warehouse_import->warehouse_id, $this->warehouse_import->activity_message);

            $warehouse_import_request = $this->warehouse_import->warehouse_import_request;
            if ($warehouse_import_request) {
                $warehouse_import_request->status = 4;
                $warehouse_import_request->save();
            }
        }
        if ($this->type == self::NHAP_HANG_ZITEC) {
            if (!$this->is_import_direct) {
                $product_import_request = ProductImportRequest::query()->where('id', $warehouse_import_request->product_import_request_id)->first();
            } else {
                $product_import_request = ProductImportRequest::query()->where('id', $this->product_import_request_id)->first();
            }
            $manufacture_requirement = ManufactureRequirement::query()->where('id', $product_import_request->ztec_manufacture_requirement_id)->first();
            $manufacture_requirement->status = ManufactureRequirement::HOAN_THANH;
            $manufacture_requirement->save();
        }

        foreach ($this->products as $p) {
            $stock = Stock::query()->where('warehouse_id', $this->warehouse_id)->where('product_id', $p->product_id)->first();
            foreach ($p->acc_warehouses as $warehouse) {
                $accounting_warehouse = AccountingWarehouse::query()->find($warehouse->accounting_warehouse_id);

                $acc_stock = AccountingStock::where('accounting_warehouse_id', $warehouse->accounting_warehouse_id)
                ->where('product_id', $warehouse->product_id);
                if ($stock && !$accounting_warehouse->is_import_export_direct) {
                    $acc_stock->where('stock_id', $stock->id);
                }
                $acc_stock = $acc_stock->first();
                if (!$acc_stock) {
                    $acc_stock = new AccountingStock();
                    $acc_stock->accounting_warehouse_id = $warehouse->accounting_warehouse_id;
                    $acc_stock->product_id = $warehouse->product_id;
                    $acc_stock->qty = 0;
                    if (!$accounting_warehouse->is_import_export_direct) {
                        $acc_stock->stock_id = $stock->id ?? null;
                    }
                    $acc_stock->save();
                }
                $import_qty = $warehouse->qty * $p->unit_coefficient;
                $stock_log = new AccountingStockLog();
                $stock_log->accounting_stock_id = $acc_stock->id;
                $stock_log->qty_before = $acc_stock->qty;
                $stock_log->change = $import_qty;
                $stock_log->qty_after = $acc_stock->qty + $import_qty;
                $stock_log->objectable_id = $warehouse->id;
                $stock_log->objectable_type = get_class($warehouse);

                $stock_log->save();

                $stock_log->value_before = $stock_log->calculateValue('before');
                $stock_log->value_after = $stock_log->calculateValue('after');
                if ($this->type == self::NHAP_HANG_ZITEC) {
                    $stock_log->contractable_type = FirmContract::class;
                    $stock_log->contractable_id = $product_import_request->firm_contract_id;
                }
                $stock_log->save();

                $acc_stock->qty += $import_qty;
                $acc_stock->save();

                if ($stock && !$accounting_warehouse->is_import_export_direct) {
                    $stock->accounting_qty += $import_qty;
                    $stock->save();
                }

            }
        }

        // Cập nhật sl hàng đã về và các chi phí đã phân bổ cho các luồng mua hàng
        if ($this->type == self::MUA_HANG_NUOC_NGOAI_MOI) {
            foreach ($this->products as $p) {
                $total_qty_customers = $p->customers()->where('type', 1)->whereNotNull('order_request2_id')->sum('qty'); // tổng số lượng đã được phân bổ cho khách hàng
                // số lượng còn lại có thể phân bổ cho tồn kho
                $qty_available_for_stock = $p->qty - $total_qty_customers;
                foreach($p->customers as $customer) {
                    // $contract_detail = $customer->contract_detail;
                    // if ($contract_detail) {
                    //     $contract_detail->arrived_qty += $customer->qty; // cái này có vẻ không cần lắm. Chưa check lại
                    //     $contract_detail->save();
                    // }
                    $employee_id = $customer->invoice_detail->order_request->created_by ?? null;

                    if ($customer->firm_warranty_request_id) {
                        $firm = FirmWarrantyRequest::query()->find($customer->firm_warranty_request_id);
                        $employee_id = $firm->created_by;
                    }

                    if ($customer->allocation) {
                        $expire_date = $customer->expire_prepick_date;
                        $customer_id = $customer->customer_id;
                        if (!$this->is_import_direct) {
                            if ($customer->type == 1 || $customer->type == 3) {
                                $this->prepick($customer, $employee_id, $customer_id, $expire_date);
                            }
                        } else {
                            $this->productImportDirectDetail($customer, $employee_id);
                        }
                    }

                    if ($customer->type == 1) {
                        $order_request_product2_ids = OrderRequestProduct2::where('parent_id', $customer->order_request2_id)->where('product_id', $p->product_id)->pluck('id')->toArray();
                        $order_request_product_detail2 = OrderRequestProductDetail2::whereIn('parent_id', $order_request_product2_ids)
                                ->where('order_request2_id', $customer->order_request2_id)
                                ->where('customer_id', $customer->customer_id)
                                ->first();
                        $order_request_product_detail2->arrived_qty = $customer->qty;
                        $order_request_product_detail2->arriving_qty -= $order_request_product_detail2->arrived_qty;
                        $order_request_product_detail2->save();
                        $root_order_request_detail = $order_request_product_detail2->root_detail;
                        $root_order_request_detail->arrived_qty = $order_request_product_detail2->arrived_qty;
                        $root_order_request_detail->arriving_qty -= $root_order_request_detail->arrived_qty;
                        $root_order_request_detail->save();
                    }
                    if ($customer->type == 2) {
                        $order_request_product = OrderRequestProduct2::where('parent_id', $customer->order_request2_id)->where('product_id', $p->product_id)->first();
                        if ($order_request_product) {
                            $order_request_product->arrived_qty = min($qty_available_for_stock, $customer->qty);
                            $order_request_product->arriving_qty -= $order_request_product->arrived_qty;
                            $order_request_product->save();

                            $order_stock_import = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                            ->where('objectable_id', $this->product_import_request_id)->where('objectable_type', ProductImportRequest::class)->first();
                            if ($order_stock_import) {
                                $order_stock_import->qty -= $customer->qty;
                                $order_stock_import->save();
                            }

                            $root_order_request_product = $order_request_product->root_order_request_product;
                            if ($root_order_request_product) {
                                $root_order_request_product->arrived_qty = $order_request_product->arrived_qty;
                                $root_order_request_product->arriving_qty -= $root_order_request_product->arrived_qty;
                                $root_order_request_product->save();
                            }
                        } else {
                            $purchase_invoice_customer = $customer->invoice_detail->contract_detail->purchase_invoice_customer;
                            if (!$purchase_invoice_customer) {
                                Log::info($customer);
                            }
                            $pi_product = PurchaseInvoiceProduct::query()->find($purchase_invoice_customer->pi_product_id);
                            $order_summary_product2 = OrderSummaryProduct2::query()->find($pi_product->order_summary_product2_id);
                            $order_summary_product2->arrived_qty = min($qty_available_for_stock, $customer->qty);
                            $order_summary_product2->arriving_qty -= $order_summary_product2->arrived_qty;
                            $order_summary_product2->save();

                            $order_stock_import = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                            ->where('objectable_id', $this->product_import_request_id)->where('objectable_type', ProductImportRequest::class)->first();
                            if ($order_stock_import) {
                                $order_stock_import->qty -= $customer->qty;
                                $order_stock_import->save();
                            }
                        }
                        $qty_available_for_stock -= $customer->qty;
                    }
                }
                if ($this->is_import_direct && count($p->customers) == 0) {
                    $employee_id = $this->product_import_request->order_import_request->buy_contract2->created_by;
                    $this->productImportDirectDetail($p, $employee_id);
                }
            }
        }

        if ($this->type == self::MUA_HANG_TRONG_NUOC_TU_DO) {
            foreach ($this->products as $p) {
                $total_qty_customers = $p->customers()->where('type', 1)->sum('qty'); // tổng số lượng đã được phân bổ cho khách hàng
                // số lượng còn lại có thể phân bổ cho tồn kho
                $qty_available_for_stock = $p->qty - $total_qty_customers;
                foreach($p->customers as $customer) {
                    $contract_detail = $customer->inland_contract_detail_new;

                    $employee_id = $contract_detail->order_request->created_by ?? null;
                    if ($customer->allocation) {
                        $expire_date = $customer->expire_prepick_date;
                        $customer_id = $customer->customer_id;
                        if (!$this->is_import_direct) { // giữ hàng cho khách hàng
                            if ($customer->type == 1) {
                                $this->prepick($customer, $employee_id, $customer_id, $expire_date);
                            }
                        } else { // đánh dấu hàng nhập thẳng cho kinh doanh
                            // if ($customer->type == 1) {
                                $this->productImportDirectDetail($customer, $employee_id);
                            // }
                        }
                    }
                    // cập nhật số lượng đã về cho yêu cầu đặt hàng cho khách hàng
                    if ($customer->type == 1) {
                        $inland_order_request_new_product_ids = InlandOrderRequestNewProduct::where('parent_id', $customer->inland_order_request_new_id)->where('product_id', $p->product_id)->pluck('id')->toArray();
                        $inland_order_request_new_product_detail = InlandOrderRequestNewProductDetail::whereIn('parent_id', $inland_order_request_new_product_ids)
                                ->where('inland_order_request_new_id', $customer->inland_order_request_new_id)
                                ->where('customer_id', $customer->customer_id)
                                ->first();
                        $inland_order_request_new_product_detail->arrived_qty = $customer->qty;
                        $inland_order_request_new_product_detail->arriving_qty -= $inland_order_request_new_product_detail->arrived_qty;
                        $inland_order_request_new_product_detail->save();
                        $root_order_request_detail = $inland_order_request_new_product_detail->root_detail;
                        $root_order_request_detail->arrived_qty = $inland_order_request_new_product_detail->arrived_qty;
                        $root_order_request_detail->arriving_qty -= $root_order_request_detail->arrived_qty;
                        $root_order_request_detail->save();

                        $contract_detail->arrived_qty += $customer->qty;
                        $contract_detail->save();
                    }
                    // cập nhật số lượng đã về cho yêu cầu đặt tồn kho
                    if ($customer->type == 2) {
                        $order_request_product = InlandOrderRequestNewProduct::where('parent_id', $customer->inland_order_request_new_id)->where('product_id', $p->product_id)->first();
                        if ($order_request_product) {
                            $order_request_product->arrived_qty = min($qty_available_for_stock, $customer->qty);
                            $order_request_product->arriving_qty -= $order_request_product->arrived_qty;
                            $order_request_product->save();

                            $order_stock_import = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', InlandOrderRequestNewProduct::class)
                            ->where('objectable_id', $this->product_import_request->inland_product_arrived_new_id)->where('objectable_type', InlandProductArrivedNew::class)->first();
                            if ($order_stock_import) {
                                $order_stock_import->qty -= $customer->qty;
                                $order_stock_import->save();
                            }

                            $root_order_request_product = $order_request_product->root_order_request_product;
                            if ($root_order_request_product) {
                                $root_order_request_product->arrived_qty = $order_request_product->arrived_qty;
                                $root_order_request_product->arriving_qty -= $root_order_request_product->arrived_qty;
                                $root_order_request_product->save();
                            }
                        } else {
                            $inland_purchase_invoice_customer = $customer->inland_contract_detail_new->inland_purchase_invoice_customer;
                            $inland_pi_product = InlandPurchaseInvoiceProduct::query()->find($inland_purchase_invoice_customer->inland_pi_product_id);
                            $inland_order_summary_new_product = InlandOrderSummaryNewProduct::query()->find($inland_pi_product->inland_order_summary_new_product_id);
                            $inland_order_summary_new_product->arrived_qty = min($qty_available_for_stock, $customer->qty);
                            $inland_order_summary_new_product->arriving_qty -= $inland_order_summary_new_product->arrived_qty;
                            $inland_order_summary_new_product->save();

                            $order_stock_import = OrderStockProgress::query()->where('orderable_id', $inland_order_summary_new_product->id)->where('orderable_type', InlandOrderSummaryNewProduct::class)
                            ->where('objectable_id', $this->product_import_request->inland_product_arrived_new_id)->where('objectable_type', InlandProductArrivedNew::class)->first();
                            if ($order_stock_import) {
                                $order_stock_import->qty -= $customer->qty;
                                $order_stock_import->save();
                            }
                        }
                        $contract_detail->arrived_qty += min($qty_available_for_stock, $customer->qty);
                        $contract_detail->save();
                        $qty_available_for_stock -= $customer->qty;
                    }
                }

                // giữ nhập thẳng cho hàng hóa khuyến mại
                if ($this->is_import_direct && count($p->customers) == 0) {
                    $employee_id = $this->product_import_request->inland_product_arrived_new->inland_buy_contract_new->created_by;
                    $this->productImportDirectDetail($p, $employee_id);
                }
            }
        }

        if ($this->type == self::MUA_HANG_TRONG_NUOC) {
            foreach ($this->products as $p) {
                foreach($p->customers as $customer) {
                    $contract_detail = $customer->inland_contract_detail;
                    $contract_detail->arrived_qty += $customer->qty;
                    $contract_detail->save();
                    $employee_id = $customer->inland_order_request->created_by;
                    if ($customer->allocation) {
                        $expire_date = $customer->expire_prepick_date;
                        $customer_id = $customer->customer_id;
                        if (!$this->is_import_direct) {
                            $this->prepick($customer, $employee_id, $customer_id, $expire_date);
                        } else {
                            $this->productImportDirectDetail($customer, $employee_id);
                        }
                    }
                }
            }
        }

        if ($this->is_import_direct) {
            if ($this->type == self::KHAC ) {
                foreach ($this->products as $p) {
                    $product_import_request = ProductImportRequest::findOrFail($this->product_import_request_id);
                    $employee_id = $product_import_request->created_by;
                    $this->productImportDirectDetail($p, $employee_id);
                }
            }
            if ($this->type == self::NHAP_HANG_ZITEC) {
                foreach ($this->products as $p) {
                    $product_import_request = ProductImportRequest::findOrFail($this->product_import_request_id);
                    $firm_contract = $product_import_request->firm_contract;
                    $employee_id = $firm_contract->created_by;
                    $this->productImportDirectDetail($p, $employee_id);
                }
            }
            if ($this->type == self::NHAP_GHEP) {
                $join_export_request = JoinExportRequest::findOrFail($this->join_export_request_id);
                foreach ($this->products as $p) {
                    $this->productImportDirectDetail($p, $join_export_request->created_by);
                }
            }
        }

        // Nếu là nhập gửi thì giữ hàng cho nhân viên
        if ($this->type == self::NHAP_GUI) {
            foreach ($this->products as $p) {
                $employee_id = $this->employee_created_request_id;
                $customer_id = $warehouse_import_request->product_import_request->customer_id;
                $qty = $p->qty * $p->unit_coefficient;
                $product_id = $p->product_id;

                $hold_detail = HoldDetail::query()
                    ->where('employee_id', $employee_id)
                    ->where('customer_id', $customer_id)
                    ->where('product_id', $product_id)
                    ->where('warehouse_id', $this->warehouse_id)
                    ->first();
                if (!$hold_detail) {
                    $hold_detail = new HoldDetail();
                    $hold_detail->employee_id = $employee_id;
                    $hold_detail->customer_id = $customer_id;
                    $hold_detail->product_id = $product_id;
                    $hold_detail->import_lot_id = $p->lot_id;
                    $hold_detail->warehouse_id = $this->warehouse_id;
                    $hold_detail->qty = 0;
                }
                $log = new HoldDetailLog();
                $log->objectable_id = $p->id;
                $log->objectable_type = get_class($p);
                $log->qty_before = $hold_detail->qty;
                $log->change = $qty;

                $hold_detail->qty += $qty;
                $hold_detail->save();

                $log->hold_detail_id = $hold_detail->id;
                $log->qty_after = $hold_detail->qty;
                $log->save();

            }
        }

        if ($this->has_product_import_request) {
            $product_import_request = ProductImportRequest::findOrFail($this->product_import_request_id);
            $product_import_request->status = 5;
            $product_import_request->is_complete = true;
            $product_import_request->save();

            // Cập nhật sl thực nhập về yc nhập hàng
            if (!$this->is_import_direct) {
                foreach ($this->warehouse_import->products as $p) {
                    $req_product = ProductImportRequestDetail::where('parent_id', $product_import_request->id)
                        ->where('product_id', $p->product_id)
                        ->where('unit_id', $p->unit_id)
                        ->where('detail_type', $p->detail_type)
                        ->firstOrFail();
                    $req_product->imported_qty = $p->qty;
                    $req_product->save();
                }
            } else {
                foreach ($this->products as $p) {
                    $req_product = ProductImportRequestDetail::where('id', $p->product_import_request_detail_id)->firstOrFail();
                    $req_product->imported_qty = $p->qty;
                    $req_product->save();
                }
            }

            $product_export_request = $product_import_request->product_export_request;
            // $product_export = ProductExport::query()->where('product_export_request_id', $product_export_request->id)->first();
            // Nếu là nhập trả thì cập nhật sl đã trả về các luồng xuất tương ứng
            if ($this->is_return) {
                if ($this->type == self::MUON_TRA_LAI) {
                    if (!$this->is_import_direct) {
                        foreach ($this->warehouse_import->products as $p) {
                            $req_product = ProductExportRequestDetail::where('parent_id', $product_import_request->product_export_request_id)
                                ->where('product_id', $p->product_id)
                                ->where('detail_type', $p->detail_type)
                                ->firstOrFail();
                            $req_product->borrow_returned_qty += $p->import_qty;
                            $req_product->save();
                        }
                    } else {
                        foreach ($this->products as $p) {
                            $req_product = ProductExportRequestDetail::where('parent_id', $product_import_request->product_export_request_id)
                                ->where('product_id', $p->product_id)
                                ->where('detail_type', $p->detail_type)
                                ->firstOrFail();
                            $req_product->borrow_returned_qty += $p->import_qty;
                            $req_product->save();
                            $employee_id = $product_import_request->created_by;
                            $this->productImportDirectDetail($p, $employee_id);
                        }
                    }
                    $not_finished = ProductExportRequestDetail::where('parent_id', $product_import_request->product_export_request_id)
                        ->whereRaw('base_exported_qty > borrow_returned_qty')
                        ->first();
                    if (!$not_finished) {
                        $product_export_request = ProductExportRequest::findOrFail($product_import_request->product_export_request_id);
                        $product_export_request->borrow_status = ProductExportRequest::DA_TRA;
                        $product_export_request->save();
                    }

                } else if ($this->type == self::BAN_TRA_LAI) {
                    if (!$this->is_import_direct) {
                        $products = $this->warehouse_import->products;
                    } else {
                        $products = $this->products;
                    }
                    foreach ($products as $p) {
                        $product_import_request_detail = ProductImportRequestDetail::query()->find($p->product_import_request_detail_id);
                        $req_product = ProductExportRequestDetail::query()->find($product_import_request_detail->product_export_request_detail_id);
                        if (!$req_product) {
                            $req_product = ProductExportRequestDetail::where('parent_id', $product_import_request->product_export_request_id)
                                ->where('product_id', $p->product_id)
                                ->where('detail_type', $p->detail_type)
                                ->firstOrFail();
                        }
                        $req_product->returned_qty += $p->qty;
                        $req_product->save();
                        if ($product_export_request->type == ExportModel::XUAT_BD_SC) {
                            $contract_item = WrServiceContractItem::query()->find($req_product->wr_service_contract_item_id);
                            if ($contract_item) {
                                $contract_item->exported_qty -= $p->qty;
                                $contract_item->returned_qty += $p->qty;
                                $contract_item->save();
                                $objectable = $contract_item->objectable;
                                $objectable->returned_qty += $p->qty;
                                $objectable->exported_qty -= $p->qty;
                                $objectable->save();
                            }
                        }
                        if ($this->is_import_direct) {
                            $employee_id = $product_import_request->created_by;
                            $this->productImportDirectDetail($p, $employee_id);
                        }
                    }
                    if ($product_export_request->type == ExportModel::XUAT_BAN_HD_HANG) {
                        $tabs = $this->tabs;
                        foreach ($tabs as $tab) {
                            $products = $tab->products;
                            foreach ($products as $p) {
                                $qty = $p->qty;
                                $firm_contract_product = FirmContractTabProduct::query()
                                    ->where('firm_contract_id', $p->firm_contract_id)
                                    ->where('parent_id', $p->firm_contract_tab_id)
                                    ->where('product_id', $p->product_id)
                                    ->where('unit_id', $p->unit_id)
                                    ->firstOrFail();
                                $firm_contract_product->exported_qty -= $qty;
                                $firm_contract_product->returned_qty += $qty;
                                $firm_contract_product->save();

                                $req_product = ProductExportRequestTabProduct::query()
                                    ->where('product_export_request_id', $product_import_request->product_export_request_id)
                                    ->where('firm_contract_id', $p->firm_contract_id)
                                    ->where('firm_contract_tab_id', $p->firm_contract_tab_id)
                                    ->where('product_id', $p->product_id)
                                    ->where('unit_id', $p->unit_id)
                                    ->firstOrFail();
                                $req_product->returned_qty += $p->qty;
                                $req_product->save();
                            }
                        }
                    }
                } else if ($this->type == self::NHAP_BAN_MUON_TRA_LAI) {
                    if (!$this->is_import_direct) {
                        $products = $this->warehouse_import->products;
                    } else {
                        $products = $this->products;
                    }
                    foreach ($products as $p) {
                        $product_import_request_detail = ProductImportRequestDetail::query()->find($p->product_import_request_detail_id);
                        $req_product = BorrowSellRequestProduct::query()->find($product_import_request_detail->borrow_sell_request_product_id);
                        if (!$req_product) {
                            $req_product = BorrowSellRequestProduct::where('parent_id', $product_import_request->borrow_sell_request_id)
                                ->where('product_id', $p->product_id)
                                ->firstOrFail();
                        }
                        $req_product->returned_qty += $p->qty;
                        $req_product->save();
                        if ($req_product->parent->contractable_type == WrServiceContract::class) {
                            $contract_item = WrServiceContractItem::query()->find($req_product->contractable_id);
                            if ($contract_item) {
                                $contract_item->exported_qty -= $p->qty;
                                $contract_item->returned_qty += $p->qty;
                                $contract_item->save();
                                $objectable = $contract_item->objectable;
                                $objectable->exported_qty -= $p->qty;
                                $objectable->returned_qty += $p->qty;
                                $objectable->save();
                            }
                        }



                        if ($this->is_import_direct) {
                            $employee_id = $product_import_request->created_by;
                            $this->productImportDirectDetail($p, $employee_id);
                        }
                    }
                    $product_import_request = $this->product_import_request;
                    $borrow_sell_request = $product_import_request->borrow_sell_request;

                    if ($borrow_sell_request->contractable_type == FirmContract::class) {
                        $tabs = $this->tabs;
                        if (count($tabs)) {
                            foreach ($tabs as $tab) {
                                $products = $tab->products;
                                foreach ($products as $p) {
                                    $qty = $p->qty;
                                    $firm_contract_product = FirmContractTabProduct::query()
                                        ->where('firm_contract_id', $p->firm_contract_id)
                                        ->where('parent_id', $p->firm_contract_tab_id)
                                        ->where('product_id', $p->product_id)
                                        ->where('unit_id', $p->unit_id)
                                        ->firstOrFail();
                                    $firm_contract_product->exported_qty -= $qty;
                                    $firm_contract_product->returned_qty += $qty;
                                    $firm_contract_product->save();

                                    $borrowSellRequestTabProduct = BorrowSellRequestTabProduct::query()
                                        ->where('borrow_sell_request_id', $req_product->parent->id)
                                        ->where('firm_contract_id', $p->firm_contract_id)
                                        ->where('firm_contract_tab_id', $p->firm_contract_tab_id)
                                        ->where('product_id', $p->product_id)
                                        ->where('unit_id', $p->unit_id)
                                        ->firstOrFail();
                                    $borrowSellRequestTabProduct->returned_qty += $p->qty;
                                    $borrowSellRequestTabProduct->save();
                                }
                            }
                        }
                    }
                }
            }

            if ($this->type == self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                foreach ($product_export_request->product_transfer_requests as $r) {
                    $r->status = 11;
                    $r->save();
                }
                if ($this->is_import_direct) {
                    $employee_id = $product_export_request->product_transfer_requests[0]->created_by;
                    foreach ($this->products as $product) {
                        $this->productImportDirectDetail($product, $employee_id);
                    }
                }
            }
        }
    }

    public function prepick($detail, $employee_id, $customer_id, $expire_date)
    {
        $qty = $detail->qty * $detail->unit_coefficient;
        $product_id = $detail->product_id;

        $prepick_detail = PrepickDetail::query()
            ->where('employee_id', $employee_id)
            ->where('customer_id', $customer_id)
            ->where('expire_date', $expire_date)
            ->where('product_id', $product_id)
            ->first();
        if (!$prepick_detail) {
            $prepick_detail = new PrepickDetail();
            $prepick_detail->employee_id = $employee_id;
            $prepick_detail->customer_id = $customer_id;
            $prepick_detail->expire_date = $expire_date;
            $prepick_detail->start_date = Carbon::now();
            $prepick_detail->product_id = $product_id;
            $prepick_detail->objectable_id = $detail->id;
            $prepick_detail->objectable_type = get_class($detail);
            $prepick_detail->qty = 0;
        }
        $prepick_log = new PrepickLog();

        $prepick_log->objectable_id = $detail->id;
        $prepick_log->objectable_type = get_class($detail);

        $prepick_log->qty_before = $prepick_detail->qty;
        $prepick_log->change = $qty;

        $prepick_detail->qty += $qty;
        $prepick_detail->save();

        $prepick_log->prepick_detail_id = $prepick_detail->id;
        $prepick_log->qty_after = $prepick_detail->qty;
        $prepick_log->save();

    }

    public function productImportDirectDetail($detail, $employee_id)
    {
        $qty = $detail->qty * $detail->unit_coefficient;
        $product_id = $detail->product_id;
        $employee = Employee::query()->find($employee_id);

        $product_import_direct_detail = new ProductImportDirectDetail();
        $product_import_direct_detail->employee_id = $employee_id;
        $product_import_direct_detail->company_id = $this->company_id;
        $product_import_direct_detail->department_id = $employee->info->department_id;
        $product_import_direct_detail->part_id = null;
        $product_import_direct_detail->product_id = $product_id;
        $product_import_direct_detail->objectable_id = $detail->id;
        $product_import_direct_detail->objectable_type = get_class($detail);
        $product_import_direct_detail->qty = 0;

        $product_import_direct_detail_log = new ProductImportDirectDetailLog();

        $product_import_direct_detail_log->objectable_id = $detail->id;
        $product_import_direct_detail_log->objectable_type = get_class($detail);

        $product_import_direct_detail_log->qty_before = $product_import_direct_detail->qty;
        $product_import_direct_detail_log->change = $qty;

        $product_import_direct_detail->qty += $qty;
        $product_import_direct_detail->save();

        $product_import_direct_detail_log->product_import_direct_detail_id = $product_import_direct_detail->id;
        $product_import_direct_detail_log->qty_after = $product_import_direct_detail->qty;
        $product_import_direct_detail_log->save();
    }

    public function getIsReturnAttribute()
    {
        return $this->type == self::MUON_TRA_LAI || $this->type == self::BAN_TRA_LAI || $this->type == self::NHAP_BAN_MUON_TRA_LAI;
    }

    public function getHasProductImportRequestAttribute()
    {
        return $this->type != self::NHAP_DIEU_CHUYEN_CUNG_THU_KHO && $this->type != self::NHAP_GHEP && $this->type != self::NHAP_TACH;
    }

    public function getPriceSettedAttribute()
    {
        return $this->type == self::MUA_HANG_NUOC_NGOAI ||
            $this->type == self::MUA_HANG_TRONG_NUOC ||
            $this->type == self::MUA_HANG_NUOC_NGOAI_MOI ||
            $this->type == self::MUA_HANG_TRONG_NUOC_MOI ||
            $this->type == self::MUA_HANG_TRONG_NUOC_HDNT ||
            $this->type == self::MUON_TRA_LAI ||
            $this->type == self::BAN_TRA_LAI ||
            $this->type == self::NHAP_DIEU_CHUYEN_KHO_NOI_BO ||
            $this->type == self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH;
    }

    public function getSumPriceAttribute()
    {
        $sum = 0;
        foreach ($this->products as $p) {
            $sum += $p->total_exchanged_price;
        }
        return $sum;
    }

    public function getSumInlandCostsAttribute()
    {
        $sum = 0;
        foreach ($this->inland_costs as $c) {
            $sum += $c->value;
        }
        return $sum;
    }

    public function calculateDelivery()
    {
        $employee_amount = 0;
        $company_amount = 0;
        foreach ($this->warehouse_import->trips as $t) {
            $employee_amount += $t->payer_employee_amount;
            $company_amount += $t->payer_company_amount;
        }
        $this->payer_employee_amount = $employee_amount;
        $this->payer_company_amount = $company_amount;
        $this->save();
    }

    /**
     * @return bool
     */
    public function canCreateDept()
    {
        return $this->status == 1;
    }

    /**
     * @return array
     */
    public function getDataCreateDept($group = 0)
    {
        $works = Work::getByCode();
        $accounts = [];
        $group += 1;

        if (($this->type == self::NHAP_BAN_MUON_TRA_LAI || $this->type == self::BAN_TRA_LAI) && $this->wr_service_contract) {
            $contract = $this->wr_service_contract;

            // hạch toán doanh thu
            AccountDetail::createDataSaveDept($accounts, 5112, $this->sum_amount_after_extra, AccountDetail::TYPE_DEPT, [1311], [Employee::class => $contract->created_by, 'employee_department_id' => $contract->department_id, 'group' => $group, Work::class => $works['DTHH'] ?? '']);
            AccountDetail::createDataSaveDept($accounts, 33311, $this->sum_amount_after_extra_vat, AccountDetail::TYPE_DEPT, [1311], ['group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 1311, $this->sum_amount_after_extra_after_vat, AccountDetail::TYPE_HAS, [5112, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);


            // hạch toán chiết khấu
            $discount = 0;
            foreach ($this->products as $product) {
                $discount += ($product->rebate_price) * $product->qty;
            }
            $discount_vat = $contract->vat_percent * $discount / 100;
            $group = $group + 1;
            AccountDetail::createDataSaveDept($accounts, 1311, ($discount + $discount_vat), AccountDetail::TYPE_DEPT, [5211, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 5211, $discount, AccountDetail::TYPE_HAS, [1311], [Employee::class => $contract->created_by, 'employee_department_id' => $contract->department_id, 'group' => $group, Work::class => $works['CKHH'] ?? '']);
            AccountDetail::createDataSaveDept($accounts, 33311, $discount_vat, AccountDetail::TYPE_HAS, [1311], ['group' => $group]);


            // Hạch toán giảm trừ doanh thu
            $sale_invoice = 0;
            foreach ($this->products as $product) {
                $sale_invoice += ($product->price + $product->extra_price - $product->allocated_price - $product->rebate_price) * $product->qty;
            }
            $sale_invoice_vat = $contract->vat_percent * $sale_invoice / 100;

            $group = $group + 1;
            AccountDetail::createDataSaveDept($accounts, 1311, ($sale_invoice + $sale_invoice_vat), AccountDetail::TYPE_DEPT, [5213, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 5213, $sale_invoice, AccountDetail::TYPE_HAS, [1311], [Employee::class => $contract->created_by, 'employee_department_id' => $contract->department_id, 'group' => $group, Work::class => $works['GGHH'] ?? '']);
            AccountDetail::createDataSaveDept($accounts, 33311, $sale_invoice_vat, AccountDetail::TYPE_HAS, [1311], ['group' => $group]);

            // hach toan gia von
            if ($this->type == self::NHAP_BAN_MUON_TRA_LAI) {
                $total_import_price = 0;
                $group = $group + 1;
                foreach ($this->products as $product) {
                    $total_price = $product->supplier_price * $product->qty;
                    $total_import_price += $total_price;
                    AccountDetail::createDataSaveDept($accounts, 157, $total_price, AccountDetail::TYPE_DEPT, [632], [Product::class => $product->product_id, 'group' => $group]);
                }
                AccountDetail::createDataSaveDept($accounts, 632, $total_import_price, AccountDetail::TYPE_HAS, [157], ['group' => $group]);

                $group = $group + 1;
                foreach ($this->products as $product) {
                    $total_price = $product->supplier_price * $product->qty;
                    AccountDetail::createDataSaveDept($accounts, 1561, $total_price, AccountDetail::TYPE_DEPT, [157], [Product::class => $product->product_id, 'group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, 157, $total_price, AccountDetail::TYPE_HAS, [1561], [Product::class => $product->product_id, 'group' => $group]);
                    $group = $group + 1;
                }
            }
            $group = $group + 1;
            if ($this->type == self::BAN_TRA_LAI) {
                $total_import_price = 0;
                foreach ($this->products as $product) {
                    $total_price = $product->supplier_price * $product->qty;
                    $total_import_price += $total_price;
                    AccountDetail::createDataSaveDept($accounts, 1561, $total_price, AccountDetail::TYPE_DEPT, [632], [Product::class => $product->product_id, 'group' => $group]);
                }
                AccountDetail::createDataSaveDept($accounts, 632, $total_import_price, AccountDetail::TYPE_HAS, [1561], ['group' => $group]);
            }

            $support_accounting = $contract->support_accounting();
            $support_accounting = $support_accounting->first();
            if ($support_accounting) {
                // tính phần trăm giá trị lần xuất hàng trên tổng giá trị HD trước thuế không bao gồm chi phí và vận chuyển
                // (thành tiền bán sau gửi - giảm giá bán - chiết khấu) / (tổng giá trị HD - chi phí,vận chuyển)
                $total_cost_without_delivery = $support_accounting->before_vat_total - $support_accounting->before_vat_other_cost - $support_accounting->before_vat_delivery_cost;
                $percent_export_not_cost = $total_cost_without_delivery ? ($this->sum_amount_after_extra - $sale_invoice - $discount) / $total_cost_without_delivery : 0;


                foreach ($support_accounting->departments as $department) {
                    if ($department->is_main) {
                        $department_root = $department->department_root;
                    } else {
                        $department_root = $department->objectable;
                    }

                    $manager_department = $department_root->department_lead ?? null;
                    $account_number = 35241;

                    if (!$manager_department) {
                        return [false, 'Chưa cấu hình trưởng phòng '.$department_root->name.'!'];
                    }

                    // nhân viên
                    foreach ($department->employees as $support_accounting_employee) {
                        // Phần trăm tính hoa hồng của khách hàng
                        $commission_sale_percent = $support_accounting_employee->commission_sale_percent;
                        if ($department->is_main == 1) { // phòng thực hiện
                            // hạch toán thưởng thực hiện hợp đồng
                            $diff_employee_amount = $percent_export_not_cost * $support_accounting->contract_performance_bonus_before_vat * ($department->diff_employee_percent / 100) * ($commission_sale_percent / 100);
                            $group = $group + 1;
                            AccountDetail::createDataSaveDept($accounts, 35241, $diff_employee_amount, AccountDetail::TYPE_DEPT, [5211], [Employee::class => $support_accounting_employee->employee_id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, 5211, $diff_employee_amount, AccountDetail::TYPE_HAS, [35241], [Employee::class => $contract->created_by, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                            // hạch toán thuế tncn tạm tính
                            $corporate_income_tax = $percent_export_not_cost * $support_accounting->personal_income_tax * ($department->diff_employee_percent / 100) * ($commission_sale_percent / 100);
                            $group = $group + 1;
                            AccountDetail::createDataSaveDept($accounts, 3335, $corporate_income_tax, AccountDetail::TYPE_DEPT, [35241], [Employee::class => $support_accounting_employee->employee_id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, 35241, $corporate_income_tax, AccountDetail::TYPE_HAS, [3335], [Employee::class => $support_accounting_employee->employee_id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                        }
                        $group = $group + 1;
                        $month_employee_amount = $percent_export_not_cost * $department->month_employee_amount * ($commission_sale_percent / 100);
                        AccountDetail::createDataSaveDept($accounts, $account_number, $month_employee_amount, AccountDetail::TYPE_DEPT, [6411], [Employee::class => $support_accounting_employee->employee_id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'] ?? '', 'group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 6411, $month_employee_amount, AccountDetail::TYPE_HAS, [$account_number], ['group' => $group]);
                        // hạch toán hoa hồng cho nv kinh doanh sau quyết toán
                        $group = $group + 1;
                        $after_settlement_employee_amount = $percent_export_not_cost * $department->after_settlement_employee_amount * ($commission_sale_percent / 100);
                        AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_employee_amount, AccountDetail::TYPE_DEPT, [6411], [Employee::class => $support_accounting_employee->employee_id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'] ?? '', 'group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_employee_amount, AccountDetail::TYPE_HAS, [35241], ['group' => $group]);
                    }

                    // trưởng bộ phận
                    $manager_part_accounted = [];
                    foreach ($department->employees as $employee) {
                        $manager_part = $employee->part->part_lead ?? null;
                        if ($manager_part && !in_array($manager_part->id, $manager_part_accounted)) {
                            array_push($manager_part_accounted, $manager_part->id);
                            if ($department->is_main == 1) {
                                // hạch toán thưởng thực hiện hợp đồng
                                $diff_part_lead_amount = $percent_export_not_cost * $support_accounting->contract_performance_bonus_before_vat * ($department->diff_part_lead_percent / 100);
                                $group = $group + 1;
                                AccountDetail::createDataSaveDept($accounts, 35241, $diff_part_lead_amount, AccountDetail::TYPE_DEPT, [5211], [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                                AccountDetail::createDataSaveDept($accounts, 5211, $diff_part_lead_amount, AccountDetail::TYPE_HAS, [35241], [Employee::class => $contract->created_by, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                                // hạch toán thuế tncn tạm tính
                                $corporate_income_tax = $percent_export_not_cost * $support_accounting->personal_income_tax * ($department->diff_part_lead_percent / 100);
                                $group = $group + 1;
                                AccountDetail::createDataSaveDept($accounts, 3335, $corporate_income_tax, AccountDetail::TYPE_DEPT, [35241], [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                                AccountDetail::createDataSaveDept($accounts, 35241, $corporate_income_tax, AccountDetail::TYPE_HAS, [3335], [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                            }
                            $group = $group + 1;
                            $month_part_lead_amount = $percent_export_not_cost * $department->month_part_lead_amount;
                            // hạch toán hoa hông theo tháng
                            AccountDetail::createDataSaveDept($accounts, $account_number, $month_part_lead_amount, AccountDetail::TYPE_DEPT, [6411], [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'] ?? '', 'group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, 6411, $month_part_lead_amount, AccountDetail::TYPE_HAS, [$account_number], ['group' => $group]);
                            // hạch toán hoa hồng sau quyết toán
                            $group = $group + 1;
                            $after_settlement_part_lead_amount = $percent_export_not_cost * $department->after_settlement_part_lead_amount;
                            AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_part_lead_amount, AccountDetail::TYPE_DEPT, [6411], [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'] ?? '', 'group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_part_lead_amount, AccountDetail::TYPE_HAS, [35241], ['group' => $group]);
                        }
                    }

                    // Trưởng phòng
                    if ($department->is_main == 1) { // phòng thực hiện
                        // hạch toán thưởng thực hiện hợp đồng
                        $diff_department_lead_amount = $percent_export_not_cost * $support_accounting->contract_performance_bonus_before_vat * ($department->diff_department_lead_percent / 100);
                        $group = $group + 1;
                        AccountDetail::createDataSaveDept($accounts, 35241, $diff_department_lead_amount, AccountDetail::TYPE_DEPT, [5211], [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group, 'employee_department_id' => $department_root->id]);
                        AccountDetail::createDataSaveDept($accounts, 5211, $diff_department_lead_amount, AccountDetail::TYPE_HAS, [35241], [Employee::class => $contract->created_by, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                         // hạch toán thuế tncn tạm tính
                        $corporate_income_tax = $percent_export_not_cost * $support_accounting->personal_income_tax * ($department->diff_department_lead_percent / 100);
                        $group = $group + 1;
                        AccountDetail::createDataSaveDept($accounts, 3335, $corporate_income_tax, AccountDetail::TYPE_DEPT, [35241], [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 35241, $corporate_income_tax, AccountDetail::TYPE_HAS, [3335], [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group, 'employee_department_id' => $department_root->id]);
                    }
                    $group = $group + 1;
                    // hạch toán hoa hông theo tháng
                    $month_department_lead_amount = $percent_export_not_cost * $department->month_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, $account_number, $month_department_lead_amount, AccountDetail::TYPE_DEPT, [6411], [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'] ?? '',  'group' => $group, 'employee_department_id' => $department_root->id]);
                    AccountDetail::createDataSaveDept($accounts, 6411, $month_department_lead_amount, AccountDetail::TYPE_HAS, [$account_number], ['group' => $group]);
                    $group = $group + 1;
                    // hạch toán hoa hồng sau quyết toán
                    $after_settlement_department_lead_amount = $percent_export_not_cost * $department->after_settlement_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_department_lead_amount, AccountDetail::TYPE_DEPT, [6411], [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'] ?? '', 'group' => $group, 'employee_department_id' => $department_root->id]);
                    AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_department_lead_amount, AccountDetail::TYPE_HAS, [35241], ['group' => $group]);
                }

                // hạch toán quỹ quản lý rủi ro phòng
                foreach ($support_accounting->departments as $department) {
                    $risk_fund_amount = $percent_export_not_cost * $department->risk_fund_amount;
                    $group = $group + 1;
                    AccountDetail::createDataSaveDept($accounts, 35241, $risk_fund_amount, AccountDetail::TYPE_DEPT, [6411], [$department->objectable_type => $department->objectable_id,  Work::class => $works['RRP'] ?? '', 'group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, 6411, $risk_fund_amount, AccountDetail::TYPE_HAS, [35241], ['group' => $group]);
                }
            } else {
                return [false, ' Không tìm thấy hạch toán của hợp đồng '.$contract->code."\n"];
            }
        }

//        // 18/1/24

        else if ($this->type == self::MUA_HANG_TRONG_NUOC || $this->type == self::MUA_HANG_TRONG_NUOC_TU_DO || $this->type == self::NHAP_HANG_ZITEC) { // mua hàng ngoài, mua hàng trong nước
            //hach toan gia tri hang hoa
            $cost_before_vat = $this->products->sum(function ($product) {
                return $product->supplier_price * $product->qty;
            });
            AccountDetail::createDataSaveDept($accounts, 1541, $cost_before_vat, AccountDetail::TYPE_DEPT, [3311], ['group' => $group]);

            $cost_vat = $this->products->sum(function ($product) {
                return $product->supplier_price * $product->qty * $product->vat_percent / 100;
            });
            AccountDetail::createDataSaveDept($accounts, 1331, $cost_vat, AccountDetail::TYPE_DEPT, [3311], ['group' => $group]);

            AccountDetail::createDataSaveDept($accounts, 3311, $cost_before_vat + $cost_vat, AccountDetail::TYPE_HAS, [1541, 1331], [Supplier::class => $this->supplier->id, 'group' => $group]);

            // chi phi nha cung cap
            $cost_contract = $this->costs()->where('type', 4);
            if($cost_contract->count()) {
                $group = $group + 1;
                $cost_before_vat = $cost_contract->get()->sum('value_before_vat');
                AccountDetail::createDataSaveDept($accounts, 1541, $cost_before_vat, AccountDetail::TYPE_DEPT, [3311], ['group' => $group]);

                $cost_vat = $cost_contract->get()->sum(function ($cost) {
                    return $cost->value_before_vat * $cost->vat_percent / 100;
                });
                AccountDetail::createDataSaveDept($accounts, 1331, $cost_vat, AccountDetail::TYPE_DEPT, [3311], ['group' => $group]);

                AccountDetail::createDataSaveDept($accounts, 3311, $cost_before_vat + $cost_vat, AccountDetail::TYPE_HAS, [1541, 1331], [Supplier::class => $this->supplier->id, 'group' => $group]);
            }

            // chi phi noi dia
            $inland_costs = $this->costs()->where('type', 2);
            if($inland_costs->count()) {
                foreach ($inland_costs->get() as $inland_cost) {
                    if (isset($inland_cost->supplier)) {
                        $group += 1;
                        AccountDetail::createDataSaveDept($accounts, 1541, $inland_cost->value_before_vat, AccountDetail::TYPE_DEPT, [3311], ['group' => $group]);

                        $cost_vat = $inland_cost->value_before_vat * $inland_cost->vat_percent / 100;
                        AccountDetail::createDataSaveDept($accounts, 1331, $cost_vat, AccountDetail::TYPE_DEPT, [3311], ['group' => $group]);

                        AccountDetail::createDataSaveDept($accounts, 3311, $inland_cost->value_before_vat + $cost_vat, AccountDetail::TYPE_HAS, [1541, 1331], [Supplier::class => $inland_cost->supplier->id, 'group' => $group]);
                    }
                }
            }

            // gia von

            $group = $group + 1;

            $total_product_cost = $this->products->sum('total');

            foreach ($this->products as $product) {
                AccountDetail::createDataSaveDept($accounts, 1561, $product->total, AccountDetail::TYPE_DEPT, [1541], [Product::class => $product->product_id, 'group' => $group]);
            }

            AccountDetail::createDataSaveDept($accounts, 1541, $total_product_cost, AccountDetail::TYPE_HAS, [1561], ['group' => $group]);
        }

//        // e 18/1/24

        else if($this->type == self::MUA_HANG_NUOC_NGOAI_MOI) { // mua hàng nước ngoài
            foreach ($this->pick_up_costs as $pick_up) {
                $group += 1;
                if (isset($this->arrange_delivery) && $this->arrange_delivery->rent_type == 1) {
                    if ($pick_up->cost_id == 192) continue;
                } else if (isset($this->arrange_delivery) && $this->arrange_delivery->rent_type == 2) {
                    AccountDetail::createDataSaveDept($accounts, 1541, $pick_up->value_before_vat, AccountDetail::TYPE_DEPT, [3311], ['group' => $group, 'contractable_id' => $this->warehouse_import_id, 'contractable_type' => WarehouseImport::class]);
                    AccountDetail::createDataSaveDept($accounts, 1331, $pick_up->vat_cost, AccountDetail::TYPE_DEPT, [3311], ['group' => $group, 'contractable_id' => $this->warehouse_import_id, 'contractable_type' => WarehouseImport::class]);
                    AccountDetail::createDataSaveDept($accounts, 3311, $pick_up->value, AccountDetail::TYPE_HAS, [1541, 1331], [Supplier::class => $pick_up->supplier_id, 'group' => $group, 'contractable_id' => $this->warehouse_import_id, 'contractable_type' => WarehouseImport::class]);
                } else {
                    AccountDetail::createDataSaveDept($accounts, 1541, $pick_up->value_before_vat, AccountDetail::TYPE_DEPT, [3311], ['group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, 1331, $pick_up->vat_cost, AccountDetail::TYPE_DEPT, [3311], ['group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, 3311, $pick_up->value, AccountDetail::TYPE_HAS, [1541, 1331], [Supplier::class => $pick_up->supplier_id, 'group' => $group]);
                }

            }

            $group += 1;
            $total = 0;
            foreach ($this->products as $product) {
                $total += $product->total;
                AccountDetail::createDataSaveDept($accounts, 1561, $product->total, AccountDetail::TYPE_DEPT, [1541], [Product::class => $product->product_id,'group' => $group]);
            }
            AccountDetail::createDataSaveDept($accounts, 1541, $total, AccountDetail::TYPE_HAS, [1561], ['group' => $group]);
        }
        else if ($this->type == self::NHAP_GHEP) {
            // hạch toán
            $accounts = [];
            $sum = 0;
            $group = $group + 1;
            $account_debt = [];
            foreach ($this->products as $product) {
                foreach ($product->acc_warehouses as $acc) {
                    $total = $product->supplier_price * $acc->import_qty;
                    $sum += $total;
                    AccountDetail::createDataSaveDept($accounts, $acc->account_debt, $total, AccountDetail::TYPE_DEPT, [$this->account_has], [Product::class => $product->product_id, 'group' => $group]);
                    $account_debt[] = $acc->account_debt;
                }
            }
            $account_debt = array_unique($account_debt);
            $account_debt = implode(',', $account_debt);
            AccountDetail::createDataSaveDept($accounts, $this->account_has, $sum, AccountDetail::TYPE_HAS, [$account_debt], ['group' => $group, 'work_id' => $this->work_id]);
        }
        else if ($this->type == self::NHAP_TACH) {
            // hạch toán
            $accounts = [];
            $sum = 0;
            $group = $group + 1;
            $account_debt = [];
            foreach ($this->products as $product) {
                foreach ($product->acc_warehouses as $acc) {
                    $total = $product->supplier_price * $acc->import_qty;
                    $sum += $total;
                    AccountDetail::createDataSaveDept($accounts, $acc->account_debt, $total, AccountDetail::TYPE_DEPT, [$this->account_has], [Product::class => $product->product_id, 'group' => $group]);
                    $account_debt[] = $acc->account_debt;
                }
            }
            $account_debt = array_unique($account_debt);
            $account_debt = implode(',', $account_debt);
            AccountDetail::createDataSaveDept($accounts, $this->account_has, $sum, AccountDetail::TYPE_HAS, [$account_debt], ['group' => $group, 'work_id' => $this->work_id]);
        }

        return [true, $accounts];
    }

    public static function getImportPriceLatest($product_id) {
        $result = ProductImportDetail::query()->where('product_id', $product_id)->where('import_price', '!=', 0)->orderBy('id', 'desc')->first();
        return $result->import_price ?? 0;
    }
}
