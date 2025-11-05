<?php

namespace App\Model\Warehouse;

use App\Contract;
use App\Employee;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\Notification;
use App\Model\Common\PrintTemplate;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractItem;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use App\Model\Order\BuyContract;
use App\Model\Order\BuyContract2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Product\Unit;
use App\Model\Sale\ComboCampaign;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractPromotion;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\LiquidationContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ProjectContractTabProduct;
use App\Model\Sale\PromoCampaign;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContractItemProduct;
use App\Model\Sale\SupportAccounting;
use App\Model\Sale\ExternalEquipment;
use App\Product;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use App\Model\Sale\EquipmentOld;
use App\Model\Sale\Firm\Contract\FirmContractComboGroupOptionProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductExportRequest extends ExportModel
{
    public const CHO_MUON = 1;
    public const DA_MUON = 2;
    public const DA_TRA = 3;

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if ($model->type == ExportModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                $model->company_id = $model->export_company_id;
            } else {
                $model->company_id = \Auth::user()->info->company_id;
            }
            $model->department_id = \Auth::user()->info->department_id;
            $model->part_id = \Auth::user()->info->part_id;
            $model->save();
        });


    }

    public const CHO_YEU_CAU = 1;
    public const DANG_YEU_CAU = 2;
    public const DA_YEU_CAU = 3;
    public const DANG_GIAO_LICH = 4;
    public const DA_GIAO_LICH = 5;
    public const DA_HUY = 6;

    const DA_DE_NGHI = 1;
    const CHO_DUYET = 2;
    const DANG_TAO = 3;
    const DANG_XUAT_KHO = 4;
    const DA_HACH_TOAN = 5;
    const DA_HUY_PHIEU = 6;
    const DANG_LAP_DE_NGHI = 7;
    const DA_XUAT_KHO = 8;
    const DANG_HACH_TOAN = 9;
    const DOI_TP_DUYET = 10;
    const DOI_BGD_DUYET = 11;
    const DANG_QUYET_TOAN = 12;
    const DA_QUYET_TOAN = 13;

    public const STATUSES = [
        [
            'id' => self::DA_DE_NGHI,
            'name' => 'Đã đề nghị',
            'type' => 'success'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_XUAT_KHO,
            'name' => 'Đang xuất kho',
            'type' => 'success'
        ],
        [
            'id' => self::DA_HACH_TOAN,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
        [
            'id' => self::DA_HUY_PHIEU,
            'name' => 'Đã hủy',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_LAP_DE_NGHI,
            'name' => 'Đang lập đề nghị',
            'type' => 'success'
        ],
        [
            'id' => self::DA_XUAT_KHO,
            'name' => 'Đã xuất kho',
            'type' => 'success'
        ],
        [
            'id' => self::DANG_HACH_TOAN,
            'name' => 'Đang hạch toán',
            'type' => 'success'
        ],
        [
            'id' => self::DOI_TP_DUYET,
            'name' => 'Đợi TP duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DOI_BGD_DUYET,
            'name' => 'Đợi BGD duyệt',
            'type' => 'danger'
        ],

        [
            'id' => self::DANG_QUYET_TOAN,
            'name' => 'Đang quyết toán',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_QUYET_TOAN,
            'name' => 'Đã quyết toán',
            'type' => 'success'
        ],
    ];

    public const STATUS_PROCESING = [
        self::DA_DE_NGHI,
        self::CHO_DUYET,
        self::DANG_TAO,
        self::DANG_XUAT_KHO,
        self::DANG_LAP_DE_NGHI,
        self::DA_XUAT_KHO,
        self::DANG_HACH_TOAN,
        self::DOI_TP_DUYET,
        self::DOI_BGD_DUYET
    ];

    public const INSTALL_STATUSES = [
        [
            'id' => self::CHO_YEU_CAU,
            'name' => 'Chờ yêu cầu',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_YEU_CAU,
            'name' => 'Đang yêu cầu',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_YEU_CAU,
            'name' => 'Đã yêu cầu',
            'type' => 'success'
        ],
        [
            'id' => self::DANG_GIAO_LICH,
            'name' => 'Đang giao lịch',
            'type' => 'success'
        ],
        [
            'id' => self::DA_GIAO_LICH,
            'name' => 'Đã giao lịch',
            'type' => 'success'
        ],
        [
            'id' => self::DA_HUY,
            'name' => 'Đã hủy',
            'type' => 'danger'
        ],
    ];



    public static function getTransferTypes()
    {
        return [self::XUAT_DIEU_CHUYEN_CUNG_THU_KHO, self::XUAT_DIEU_KHO_NOI_BO];
    }

    public function getParentAttribute()
    {
        if ($this->type == self::XUAT_HANG_THUONG) return $this->contract;
        if ($this->type == self::XUAT_HANG_KM) return $this->contract;
        if ($this->type == self::XUAT_TRA_NCC) return $this->product_import_request;
        if ($this->type == self::XUAT_BAN_DICH_VU) return $this->service_contract;
        if ($this->type == self::XUAT_BAN_DU_AN) return $this->project_contract;
        if ($this->type == self::XUAT_BAN_HD_HANG || $this->type == self::XUAT_KM_HD_HANG) return $this->firm_contract;
        if ($this->type == self::XUAT_BAO_HANH || $this->type == self::XUAT_BD_SC) return $this->wr_service_contract;
        return null;
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('productExportRequest.show', $this->id) . '" target="_blank">' . $this->code . '</a>';
    }

    public function contract()
    {
        return $this->belongsTo('App\Contract', 'contract_id', 'id');
    }

    public function service_contract()
    {
        return $this->belongsTo(ServiceContract::class, 'service_contract_id', 'id');
    }

    public function wr_service_contract()
    {
        return $this->belongsTo(WrServiceContract::class, 'wr_service_contract_id', 'id');
    }

    public function project_contract()
    {
        return $this->belongsTo(ProjectContract::class, 'project_contract_id');
    }

    public function firm_contract()
    {
        return $this->belongsTo(FirmContract::class, 'firm_contract_id');
    }

    public function firm_contract_tab()
    {
        return $this->belongsTo(FirmContractTab::class);
    }

    public function product_import_request()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductImportRequest', 'product_import_request_id', 'id');
    }

    public function parent_request()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequest', 'parent_request_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Warehouse\ProductExportRequestDetail', 'parent_id', 'id');
    }

    public function combo_campaigns()
    {
        return $this->hasMany('App\Model\Warehouse\ProductExportRequestCombo', 'parent_id', 'id');
    }

    public function product_transfer_requests()
    {
        return $this->hasMany('App\Model\Warehouse\ProductTransferRequest', 'product_export_request_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function warehouse_export_request()
    {
        return $this->hasOne('App\Model\Warehouse\WarehouseExportRequest', 'product_export_request_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function warehouse_promo()
    {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'promo_warehouse_id', 'id');
    }

    public function install_plan()
    {
        return $this->belongsTo('App\Model\Tech\InstallPlan', 'install_plan_id', 'id');
    }

    public function contract_costable()
    {
        return $this->morphTo();
    }

    public function borrow_sell_requests()
    {
        return $this->belongsToMany(BorrowSellRequest::class,
            BorrowSellRequestHasExportRequest::class, 'product_export_request_id',
            'borrow_sell_request_id');
    }

    public function tabs()
    {
        return $this->hasMany(ProductExportRequestTab::class, 'parent_id');
    }

    // public function getIsCompletedAttribute() {
    //     if ($this->status != 1 || !$this->warehouse_export_request) return false;
    //     return $this->warehouse_export_request->is_completed;
    // }

    public static function getForAssignTask($id)
    {
        $data = ProductExportRequest::query()->select(['id as product_export_request_id', 'code as product_export_request_code'])->find($id);
        $warehouse_export_request = WarehouseExportRequest::query()->where('product_export_request_id', $id)->first();
        $warehouse_export = WarehouseExport::query()->where('warehouse_export_request_id', $warehouse_export_request->id)->first();
        $products = [];
        foreach ($warehouse_export->products as $product) {
            $item = [
                'product_id' => $product->product_id,
                'product_code' => $product->code,
                'qty' => $product->qty
            ];
            array_push($products, $item);
        }
        $data->products = $products;
        return $data->toArray();
    }

    public static function getDataForDeliveryRequest($id)
    {
        $data = ProductExportRequest::query()->with(['products' => function ($q) {
                $q->where('qty', '>', 0);
        }])->where('id', $id)->first();
        $data->append('link');
        $data->objectable_type = ProductExportRequest::class;

        return $data->toArray();
    }

    public static function getDataForBillIncomeRequestDetailDetail($id)
    {
        $status = true;
        $message = '';
        $data = [];
        /** @var ProductExportRequest $productExportRequest */
        $productExportRequest = ProductExportRequest::query()->where('id', $id)
            ->select('id', 'id as objectable_id', 'code as objectable_code')
            ->first();
        if (!$productExportRequest) {
            $status = false;
            $message = 'Phiếu yêu cầu xuất hàng không tồn tại';
            return [$status, $message, $data];
        }

        $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id', $id)->firstOrFail();
        $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id', $warehouseExportRequest->id)->latest()->firstOrFail();
        $product_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->firstOrFail();

        $productExportRequest->sum_amount_allocated_after_vat = $product_export->sum_amount_allocated_after_vat ?? null;
        $productExportRequest->total_income_money = $productExportRequest->get_total_income_money();

        return [$status, $message, $productExportRequest];
    }

    public static function getDataForEdit($id)
    {
        $req = ProductExportRequest::findOrFail($id);
        if ($req->type == self::XUAT_BD_SC) {
            $req = self::where('id', $id)
                ->with([
                    'wr_service_contract' => function ($q) {
                        $q->select(['id', 'customer_id', 'code', 'vat_percent'])
                            ->with([
                                'customer' => function ($q1) {
                                    $q1->select(['id', 'code']);
                                },
                                'items' => function ($q1) {
                                    $q1->select(['id', 'id as wr_service_contract_item_id', 'wr_service_contract_id', 'product_id', 'root_qty as contract_qty', 'exported_qty', 'annex_qty', 'type']);
                                },
                            ]);
                    },
                    'products' => function ($q) {
                        $q->with([
                            'brand', 'model',
                        ]);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'employee_create' => withInfo(),
                ])
                ->firstOrFail();
            foreach ($req->wr_service_contract->items as $p) {
                $p->exporting_qty = $p->exporting_qty;
                $p->contract_qty = $p->contract_qty - $p->exported_qty - $p->annex_qty;
            }
            $req->wr_service_contract->products = $req->wr_service_contract->items;
            $req->is_export_direct = (bool)$req->is_export_direct;
            return $req;
        } else if ($req->type == self::XUAT_TRA_NCC) {
            $req = ProductExportRequest::where('id', $id)
                ->with([
                    'product_import_request' => function ($q) {
                        $q->with([
                            'products',
                            'supplier' => function ($q1) {
                                $q1->select(['id', 'fullname']);
                            },
                            'product_arrived_notify' => function ($q) {
                                $q->select(['id', 'code', 'buy_contract_id', 'inland_buy_contract_id'])
                                    ->with([

                                        'inland_contract' => function ($q1) {
                                            $q1->select(['id', 'code']);
                                        },
                                    ]);
                            },
                            'inland_product_arrived_notify' => function ($q) {
                                $q->select(['id', 'code', 'inland_buy_contract2_id'])
                                    ->with([
                                        'contract' => function ($q1) {
                                            $q1->select(['id', 'code']);
                                        },
                                    ]);
                            },
                            'rule_inland_product_arrived_notify' => function ($q) {
                                $q->select(['id', 'code', 'inland_order_summary2_id'])
                                    ->with([
                                        'summary' => function ($q1) {
                                            $q1->select(['id', 'code']);
                                        },
                                    ]);
                            },
                        ]);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'products',
                    'employee_create' => withInfo(),
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
            return $req;
        } else if ($req->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
            $req = ProductExportRequest::where('id', $id)
                ->with([
                    'product_transfer_requests' => function ($q) {
                        $q->with([
                            'products',
                        ]);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'products',
                    'employee_create' => withInfo(),
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
            $products = [];
            foreach ($req->products as $product) {
                array_push($products, $product->getDataForEdit());
            }
            $result = $req->toArray();
            $result['products'] = $products;
            return $result;
        } else if ($req->type == self::XUAT_BAN_HD_HANG) {
            $req = self::where('id', $id)
                ->with([
                    'firm_contract' => function ($q) {
                        $q->select(['id', 'customer_id', 'code'])
                            ->with([
                                'customer' => function ($q1) {
                                    $q1->select(['id', 'code']);
                                },
                                'products' => function ($q1) {
                                    $q1->select(['firm_contract_tab_products.id',
                                    'firm_contract_tab_products.firm_contract_id',
                                    'firm_contract_tab_products.product_id',
                                    'firm_contract_tab_products.parent_id',
                                    'firm_contract_tab_products.unit_id',
                                    DB::raw('COALESCE(pre_sub.qty, 0) + COALESCE(wer_sub.qty, 0) as exporting_qty'),
                                    DB::raw('firm_contract_tab_products.quantity as contract_qty'),
                                    DB::raw('firm_contract_tab_products.exported_qty as exported_qty')
                                    ])
                                    ->leftJoinSub(function ($q2) {
                                        $q2->from('product_export_request_tab_products as perd')
                                            ->select([
                                                'per.firm_contract_id',
                                                'perd.product_id',
                                                'perd.firm_contract_tab_id',
                                                DB::raw('SUM(COALESCE(perd.qty, 0)) as qty')
                                            ])
                                            ->join('product_export_requests as per', 'perd.product_export_request_id', '=', 'per.id')
                                            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
                                            ->where('per.type', ExportModel::XUAT_BAN_HD_HANG)
                                            ->where('per.is_completed', false)
                                            ->whereIn('per.status', [7, 2])
                                            ->where(function ($q) {
                                                $q->where('wer.id', null)->orWhere('wer.status', 3);
                                            })
                                            ->where('perd.need_export', true)
                                            ->groupBy(['per.firm_contract_id', 'perd.product_id', 'perd.firm_contract_tab_id']);
                                    }, 'pre_sub', function ($join) {
                                        $join->on('firm_contract_tab_products.product_id', '=', 'pre_sub.product_id')
                                        ->on('firm_contract_tab_products.firm_contract_id', '=', 'pre_sub.firm_contract_id')
                                        ->on('firm_contract_tab_products.parent_id','=','pre_sub.firm_contract_tab_id');
                                    })
                                    ->leftJoinSub(function ($q3) {
                                        $q3->from('warehouse_export_request_tab_products as werd')
                                            ->select([
                                                'wer.firm_contract_id',
                                                'werd.product_id',
                                                'werd.firm_contract_tab_id',
                                                DB::raw('SUM(COALESCE(werd.qty, 0)) as qty')
                                            ])
                                            ->join('warehouse_export_requests as wer', 'werd.warehouse_export_request_id', '=', 'wer.id')
                                            ->where('wer.type', ExportModel::XUAT_BAN_HD_HANG)
                                            ->where('wer.is_complete', false)
                                            ->where('wer.status', '!=', 3)
                                            ->where('wer.status', '!=', 5)
                                            ->where('werd.need_export', true)
                                            ->groupBy(['wer.firm_contract_id', 'werd.product_id', 'werd.firm_contract_tab_id']);
                                    }, 'wer_sub', function ($join) {
                                        $join->on('firm_contract_tab_products.product_id', '=', 'wer_sub.product_id')
                                        ->on('firm_contract_tab_products.firm_contract_id', '=', 'wer_sub.firm_contract_id')
                                        ->on('firm_contract_tab_products.parent_id','=','wer_sub.firm_contract_tab_id');
                                    });
                                    // ->groupBy([
                                    //     'firm_contract_tab_products.product_id',
                                    //     'firm_contract_tab_products.firm_contract_id',
                                    //     'firm_contract_tab_products.unit_id'
                                    // ]);
                                },
                                'tabs' => function ($q) {
                                    $q->where('tab_combo_product', 0)->with(['products']);
                                }
                            ]);
                    },
                    'products' => function ($q) {
                        $q->with([
                            'brand', 'model',
                        ]);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'employee_create' => withInfo(),
                    'tabs.products'
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
            // foreach ($req->firm_contract->products as $p) {
            //     $p->exporting_qty = $p->exporting_qty;
            // }
            $vat_percent_options = $req->firm_contract->tabs->map(function ($tab) {
                return $tab->vat_percent;
            });
            $vat_percent_options = array_unique($vat_percent_options->toArray());
            $req->firm_contract->vat_percent_options = $vat_percent_options;
            $firm_contract_tab_selected = $req->tabs->map(function ($tab) {
                return [
                    'id' => $tab->firm_contract_tab_id,
                    'name' => $tab->name
                ];
            })->toArray();
            $req->firm_tab_ids = array_column($firm_contract_tab_selected, 'id');
            $req->firm_contract_tab_selected = $firm_contract_tab_selected;
            $firm_contract_tab_product_qty = [];
            $contract_product_qty = [];
            foreach ($req->firm_contract->products as $product) {
                $firm_contract_tab_product_qty[$product->parent_id][$product->product_id][$product->unit_id]['exporting_qty'] = $product->exporting_qty;
                $firm_contract_tab_product_qty[$product->parent_id][$product->product_id][$product->unit_id]['contract_qty'] = $product->contract_qty;
                $firm_contract_tab_product_qty[$product->parent_id][$product->product_id][$product->unit_id]['exported_qty'] = $product->exported_qty;
                if (isset($contract_product_qty[$product->product_id])) {
                    $contract_product_qty[$product->product_id]['exporting_qty'] += $product->exporting_qty;
                    $contract_product_qty[$product->product_id]['contract_qty'] += $product->contract_qty;
                    $contract_product_qty[$product->product_id]['exported_qty'] += $product->exported_qty;
                } else {
                    $contract_product_qty[$product->product_id]['exporting_qty'] = $product->exporting_qty;
                    $contract_product_qty[$product->product_id]['contract_qty'] = $product->contract_qty;
                    $contract_product_qty[$product->product_id]['exported_qty'] = $product->exported_qty;
                }
            }
            foreach ($req->tabs as $tab) {
                foreach ($tab->products as $product) {
                    $product->contract_qty = $firm_contract_tab_product_qty[$tab->firm_contract_tab_id][$product->product_id][$product->unit_id]['contract_qty'];
                    $product->exporting_qty = $firm_contract_tab_product_qty[$tab->firm_contract_tab_id][$product->product_id][$product->unit_id]['exporting_qty'];
                    $product->exported_qty = $firm_contract_tab_product_qty[$tab->firm_contract_tab_id][$product->product_id][$product->unit_id]['exported_qty'];
                }
            }
            foreach ($req->products as $product) {
                $product->contract_qty = $contract_product_qty[$product->product_id]['contract_qty'];
                $product->exporting_qty = $contract_product_qty[$product->product_id]['exporting_qty'];
                $product->exported_qty = $contract_product_qty[$product->product_id]['exported_qty'];
            }
            return $req;
        } else if ($req->type == self::XUAT_KM_HD_HANG) {
            $req = self::where('id', $id)
            ->with([
                'firm_contract' => function ($q) {
                    $q->select(['id', 'customer_id', 'code'])
                        ->with([
                            'customer' => function ($q1) {
                                $q1->select(['id', 'code']);
                            },
                            'product_promotions' => function ($q1) {
                                $q1->select([
                                    'id',
                                    'id as firm_contract_tab_combo_product_id',
                                    'firm_contract_id',
                                    'product_id',
                                    'qty',
                                    DB::raw('SUM(take_qty) as contract_qty'),
                                    DB::raw('SUM(exported_qty) as exported_qty')
                                ])
                                ->groupBy([
                                    'product_id',
                                    'firm_contract_id',
                                    'unit_id'
                                ]);
                            },
                            'tabs' => function ($q) {
                                $q->where('tab_combo_product', 1);
                            }
                        ]);
                },
                'products' => function ($q) {
                    $q->with([
                        'brand', 'model',
                    ]);
                },
                'install_plan' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'employee_create' => withInfo(),
                'tabs.products'
            ])
            ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
            $firm_contract_tab_selected = $req->tabs->map(function ($tab) {
                return [
                    'id' => $tab->firm_contract_tab_id,
                    'name' => $tab->name
                ];
            })->toArray();

            $req->firm_tab_ids = array_column($firm_contract_tab_selected, 'id');
            $req->firm_contract_tab_selected = $firm_contract_tab_selected;
            $firm_contract_tab_product_qty = [];
            $contract_product_qty = [];
            foreach ($req->firm_contract->tabs as $tab) {
                $products = FirmContractComboGroupOptionProduct::query()->where('firm_contract_id', $req->firm_contract->id)
                ->where('combo_campaign_id', $tab->combo_campaign_id)->get();
                foreach ($products as $product) {
                    $firm_contract_tab_product_qty[$tab->id][$product->product_id][$product->unit_id]['contract_qty'] = $product->take_qty;
                    $firm_contract_tab_product_qty[$tab->id][$product->product_id][$product->unit_id]['exported_qty'] = $product->exported_qty;
                    $firm_contract_tab_product_qty[$tab->id][$product->product_id][$product->unit_id]['exporting_qty'] = $product->exporting_qty;
                    if (isset($contract_product_qty[$product->product_id])) {
                        $contract_product_qty[$product->product_id]['contract_qty'] += $product->take_qty;
                        $contract_product_qty[$product->product_id]['exported_qty'] += $product->exported_qty;
                        $contract_product_qty[$product->product_id]['exporting_qty'] += $product->exporting_qty;
                    } else {
                        $contract_product_qty[$product->product_id]['contract_qty'] = $product->take_qty ?? 0;
                        $contract_product_qty[$product->product_id]['exported_qty'] = $product->exported_qty ?? 0;
                        $contract_product_qty[$product->product_id]['exporting_qty'] = $product->exporting_qty ?? 0;
                    }
                }
            }
            foreach ($req->tabs as $tab) {
                foreach ($tab->products as $product) {
                    $product->contract_qty = $firm_contract_tab_product_qty[$tab->firm_contract_tab_id][$product->product_id][$product->unit_id]['contract_qty'];
                    $product->exported_qty = $firm_contract_tab_product_qty[$tab->firm_contract_tab_id][$product->product_id][$product->unit_id]['exported_qty'];
                    $product->exporting_qty = $firm_contract_tab_product_qty[$tab->firm_contract_tab_id][$product->product_id][$product->unit_id]['exporting_qty'];
                }
            }
            foreach ($req->products as $product) {
                $product->contract_qty = $contract_product_qty[$product->product_id]['contract_qty'];
                $product->exported_qty = $contract_product_qty[$product->product_id]['exported_qty'];
                $product->exporting_qty = $contract_product_qty[$product->product_id]['exporting_qty'];
            }

            $result = $req->toArray();
            $products = $req->firm_contract->product_promotions;
            foreach ($products as $p) {
                $p->exporting_qty = $p->exporting_qty;
            }
            $result['firm_contract']['products'] = $products;
            return $result;
        } else {
            $req = ProductExportRequest::where('id', $id)
                ->with([
                    'customer' => function ($q) {
                        $q->select([
                            'id', 'fullname', 'code'
                        ]);
                    },
                    'products' => function ($q) {
                        $q->with(['brand', 'model']);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'employee_create' => withInfo(),
                    'contract_costable'
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
            $products = [];
            foreach ($req->products as $product) {
                array_push($products, $product->getDataForEdit());
            }
            $result = $req->toArray();
            $result['products'] = $products;
            return $result;
        }
    }



    public function get_total_income_money()
    {
        $result = 0;
        $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id', $this->id)->first();
        if (!$warehouseExportRequest) return $result;
        $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id', $warehouseExportRequest->id)->latest()->first();
        if (!$warehouseExport) return $result;
        $product_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->first();
        if (!$product_export) return $result;
        // lấy tổng số tiền đã thu của khách trên tài khoản 1311
        $account = Account::query()->where('identify_number', 1311)->first();
        $account_details = AccountDetail::query()->where('account_id', $account->id)
            ->where(function ($sql) use ($product_export) {
                $sql->where(function ($sql2) use ($product_export) {
                    $sql2->where('billable_id', $product_export->id)->where('billable_type', ProductExport::class);
                })->orWhere(function ($sql3) use ($product_export) {
                    $sql3->where('invoiceable_id', $product_export->id)->where('invoiceable_type', ProductExport::class);
                });
            })
            ->where('customer_id', $product_export->customer_id)
            ->where('type', AccountDetail::TYPE_HAS)->get();
        foreach ($account_details as $account_detail) {
            $result += $account_detail->money_value_exchange;
        }
        return $result;
    }

    public function get_can_payment_money($type)
    {
        $account_number = 0;
        if ($type == BillPaymentRequest::CHI_TRA_LAI_KHACH_HANG) {
            $account_number = 1311;
        }
        if ($type == BillPaymentRequest::CHI_HOA_HONG_KHACH_HANG) {
            $account_number = 35241;
        }
        $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id', $this->id)->first();
        $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id', $warehouseExportRequest->id)->first();
        $product_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->first();

        // lấy tổng số tiền đã thu của khách trên tài khoản 1311
        $account = Account::query()->where('identify_number', $account_number)->first();
        $account_detail = AccountDetail::query()
            ->select(
                DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_debt_have")
            )
            ->where('account_id', $account->id)
            ->where(function ($sql) use ($product_export) {
                $sql->where(function ($sql2) use ($product_export) {
                    $sql2->where('billable_id', $product_export->id)->where('billable_type', ProductExport::class);
                })->orWhere(function ($sql3) use ($product_export) {
                    $sql3->where('invoiceable_id', $product_export->id)->where('invoiceable_type', ProductExport::class);
                });
            })
            ->where('customer_id', $product_export->customer_id)->first();
        $result = 0;
        $result = $result + $account_detail->total_debt_have - $account_detail->total_debt;
        return $result;
    }

    public function getDataForBillIncomeRequest()
    {
        $status = true;
        $message = '';
        $result = 0;
        $account = Account::query()->where('identify_number', 3311)->first();
        $contract_type = Contract::class;
        $contract_id = 0;
        if ($this->product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC) {
            $contract_type = InlandBuyContract::class;
            $contract_id = $this->product_import_request->product_arrived_notify->inland_buy_contract_id;
        }
        if ($this->product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC_MOI) {
            $contract_type = InlandBuyContract2::class;
            $contract_id = $this->product_import_request->inland_product_arrived_notify->inland_buy_contract2_id;
        }
        $account_details = AccountDetail::query()->where('contractable_id', $contract_id)->where('contractable_type', $contract_type)
            ->where('supplier_id', $this->product_import_request->supplier_id)->where('account_id', $account->id)->get();

        foreach ($account_details as $account_detail) {
            if ($account_detail->type == AccountDetail::TYPE_DEPT) {
                $result += $account_detail->money_value_exchange;
            }
            if ($account_detail->type == AccountDetail::TYPE_HAS) {
                $result -= $account_detail->money_value_exchange;
            }
        }
//        if ($result <= 0) {
//            $status = false;
//            $message = 'Phiếu yêu cầu xuất không có nợ cần phải thu!';
//        }
        return [$status, $message, $result];
    }

    public static function getDataForInstallRequest($id)
    {
        return self::where('id', $id)
            ->with([
                'contract',
                'service_contract',
                'customer' => function ($q) {
                    $q->select(['id', 'fullname', 'code', 'mobile']);
                },
                'products' => function ($q) {
                    $q->where('need_export', true);
                }
            ])
            ->first();
    }

    public static function getDataForShow($id)
    {
        $req = ProductExportRequest::findOrFail($id);

        if ($req->type == self::XUAT_HANG_THUONG || $req->type == self::XUAT_HANG_KM) {
            $req = ProductExportRequest::where('id', $id)
                ->with([
                    'contract' => function ($q) {
                        $q->with([
                            'final_products' => function ($q1) {
                                $q1->select(['id', 'contract_id', 'product_id', 'quantity as contract_qty']);
                            },
                        ]);
                    },
                    'products' => function ($q) {
                        $q->where('need_export', true)
                            ->where('detail_type', ProductExportRequestDetail::HANG_HOA)
                            ->with([
                                'accessories',
                            ]);
                    },
                    'customer' => function ($q1) {
                        $q1->select(['id', 'code', 'limit_export_debt']);
                    },
                    'warehouse',
                    'warehouse_promo',
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'employee_create' => withInfo(true),
                    'combo_campaigns' => function ($q) {
                        $q->with([
                            'calculated_combo' => function ($q1) {
                                $q1->with([
                                    'options' => function ($q3) {
                                        $q3->with([
                                            'products' => function ($q4) {
                                                $q4->with([
                                                    'product' => function ($q5) {
                                                        $q5->with([
                                                            'brand' => function ($q6) {
                                                                $q6->select(['id', 'name']);
                                                            }
                                                        ])->select(['id', 'brand_id', 'avatar']);
                                                    },
                                                ]);
                                            }
                                        ])->where('is_selected', true);
                                    }
                                ]);
                            },
                            'products',
                            'combo_campaign'
                        ]);
                    },
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
        } else if ($req->type == self::XUAT_BAN_DICH_VU) {
            $req = self::where('id', $id)
                ->with([
                    'service_contract' => function ($q) {
                        $q->with([
                            'products' => function ($q1) {
                                $q1->select(['id', 'id as service_contract_item_product_id', 'service_contract_id', 'product_id', 'qty as contract_qty', 'exported_qty']);
                            },
                            'costs',
                            'support_accounting'
                        ]);
                    },
                    'products' => function ($q) {
                        $q->where('need_export', true);
                    },
                    'customer' => function ($q1) {
                        $q1->select(['id', 'code', 'limit_export_debt']);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'employee_create' => withInfo(true),
                    'warehouse',
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
        } else if ($req->type == self::XUAT_BD_SC) {
            $req = self::where('id', $id)
                ->with([
                    'wr_service_contract' ,
                    'products' => function ($q) {
                        $q->where('need_export', true);
                    },
                    'customer' => function ($q1) {
                        $q1->select(['id', 'code', 'limit_export_debt']);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'employee_create' => withInfo(true),
                    'warehouse',
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
        } else if ($req->type == self::XUAT_BAN_HD_HANG || $req->type == self::XUAT_KM_HD_HANG) {
            $req = self::where('id', $id)
                ->with([
                    'firm_contract' => function ($q) {
                        $q->with([
                            'products' => function ($q1) {
                                $q1->select(['id', 'id as firm_contract_tab_product_id', 'firm_contract_id', 'product_id', 'quantity as contract_qty', 'exported_qty']);
                            },
                            'costs'
                        ]);
                    },
                    'products' => function ($q) {
                        $q->where('need_export', true);
                    },
                    'customer' => function ($q1) {
                        $q1->select(['id', 'code', 'limit_export_debt']);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'employee_create' => withInfo(true),
                    'warehouse',
                    'tabs' => function($q) {
                        $q->with([
                            'products' => function ($q) {
                                $q->where('need_export', true);
                            }
                        ]);
                    }
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
        } else if ($req->type == self::XUAT_KM_HOP_DONG_NGUYEN_TAC) {
            $req = ProductExportRequest::where('id', $id)
                ->with([
                    'contract' => function ($q) {
                        $q->select(['id', 'code', 'type']);
                    },
                    'products' => function ($q) {
                        $q->where('need_export', true)
                            ->where('detail_type', ProductExportRequestDetail::HANG_HOA);
                    },
                    'customer' => function ($q1) {
                        $q1->select(['id', 'code']);
                    },
                    'parent_request' => function ($q1) {
                        $q1->select(['id', 'code']);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'employee_create' => withInfo(true),
                    'warehouse',
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
        } else if ($req->type == self::XUAT_TRA_NCC) {
            $req = ProductExportRequest::where('id', $id)
                ->with([
                    'product_import_request' => function ($q) {
                        $q->with([
                            'products',
                            'supplier' => function ($q1) {
                                $q1->select(['id', 'fullname']);
                            },
                            'product_arrived_notify' => function ($q) {
                                $q->select(['id', 'code', 'buy_contract_id', 'inland_buy_contract_id'])
                                    ->with([
//                                        'contract' => function ($q1) {
//                                            $q1->select(['id', 'code']);
//                                        },
                                        'inland_contract' => function ($q1) {
                                            $q1->select(['id', 'code']);
                                        },
                                    ]);
                            },
                        ]);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'products' => function ($q) {
                        $q->where('need_export', true);
                    },
                    'employee_create' => withInfo(true),
                    'warehouse',
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;


            $productsImportDetails = $req->product_import_request->products;

            $req->products = $req->products->map(function ($p) use ($productsImportDetails) {
                $productMap = $productsImportDetails->first(function ($productDetail) use ($p) {
                    return $productDetail->unit_id == $p['unit_id'] && $productDetail->product_id == $p['product_id'];
                });

                if($productMap) $p['vat_percent'] = $productMap['vat_percent'];

                return $p;
            });
        } else if ($req->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
            $req = ProductExportRequest::where('id', $id)
                ->with([
                    'product_transfer_requests' => function ($q) {
                        $q->select(['id', 'code', 'product_export_request_id']);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'products',
                    'employee_create' => withInfo(true),
                    'warehouse',
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
        } else {
            $req = ProductExportRequest::where('id', $id)
                ->with([
                    'products' => function ($q) {
                        $q->where('need_export', true);
                    },
                    'customer' => function ($q) {
                        $q->select([
                            'id', 'fullname', 'code'
                        ]);
                    },
                    'install_plan' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'employee_create' => withInfo(true),
                    'warehouse',
                    'contract_costable'
                ])
                ->firstOrFail();
            $req->is_export_direct = (bool)$req->is_export_direct;
            if ($req->contract_costable) $req->contract_costable->link = $req->contract_costable->link;
        }
        if ($req->type == self::XUAT_HANG_THUONG || $req->type == self::XUAT_HANG_KM || $req->type == self::XUAT_BAN_DICH_VU) {
            $req->total_debt_export_customer = $req->getDebtCustomerByEmployee($req->customer_id);
            $req->total_debt_export_employee = $req->getDebtEmployee($req->created_by);
            $req->limit_export_debt_customer = $req->customer->limit_export_debt ?? 0;
            $req->limit_export_debt_employee = $req->employee_create->limit_export_debt ?? $req->employee_create->info->company->limit_export_debt_employee ?? 0;
            $req->rate_over_limit_approval_customer = auth()->user()->info->department->over_limit_approval ?? 0;
            $req->rate_over_limit_approval_employee = auth()->user()->info->department->over_limit_approval_employee ?? 0;

        }
        $result = $req->toArray();

        $result['total_products'] = ProductExportRequestDetail::where('parent_id', $id)
            ->where('need_export', true)
            ->get();

        if(in_array($req->type, [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM,
            self::XUAT_KM_HOP_DONG_NGUYEN_TAC, self::XUAT_BAN_DICH_VU, self::XUAT_BAN_DU_AN, self::XUAT_BAN_HD_HANG])) {
            if($req->type == self::XUAT_BAN_DICH_VU) {
                $support_accounting = $req->service_contract->support_accounting;
            } elseif ($req->type == self::XUAT_BAN_DU_AN) {
                $support_accounting = $req->project_contract->support_accounting ?? null;
            } elseif ($req->type == self::XUAT_BAN_HD_HANG || $req->type == self::XUAT_KM_HD_HANG) {
                $firm_contract = $req->firm_contract;
                $support_accounting = $firm_contract->support_accounting;
                $support_accounting->commission_cost = $support_accounting->total_market_costs;
                $support_accounting->commission_cost_percent = $support_accounting->market_costs_percent;
                $total_discount = $firm_contract->total_product_discount;
                $total_extra = $firm_contract->total_product_extra;
                $result['contract']['vat_percent'] = $req->firm_tab_vat_percent;
                $result['contract']['sale_invoice'] = $total_discount;
                $total_after_extra = $req->firm_contract->total_product_cost + $total_extra;
                $result['contract']['sale_invoice_percent'] = $total_after_extra > 0 ? $total_discount / $total_after_extra * 100 : 0;
                $result['contract']['cost_after_commission'] = $total_after_extra;
                $tabs = [];
                foreach ($result['tabs'] as $tab) {
                    if (count($tab['products'])) $tabs[] = $tab;
                }
                $result['tabs'] = $tabs;
            } else {
                $support_accounting = $req->contract->support_accounting;
            }
            $result['support_accounting'] = $support_accounting;
        }

        return $result;
    }

    public static function getDataForProductExport ($id)
    {
        $data = ProductExportRequest::query()
        ->where('id', $id)
        ->with([
            'products' => function ($q) {
                $q->where('need_export', 1)->select([
                    '*', 'id as product_export_request_detail_id',
                    DB::raw('qty * unit_coefficient as export_qty')
                ]);
            },
            'customer' => function ($q) {
                $q->select(['id', 'fullname', 'code', DB::raw('CONCAT(code, "-",fullname) as fullnames')]);
            },
            'contract',
            'service_contract',
            'wr_service_contract',
            'firm_contract',
            'employee_create.info',
            'tabs.products' => function ($q) {
                $q->select(['qty as request_qty', 'product_export_request_tab_products.*'])->where('need_export', true);
            },
        ])
        ->firstOrFail();
        $result = $data->toArray();
        $result['request_products'] = $data->products;
        $result['is_export_direct'] = (bool) $data->is_export_direct;
        if (isset($result['tabs'])) {
            $tabs = [];
            foreach ($result['tabs'] as $tab) {
                if (count($tab['products'])) $tabs[] = $tab;
            }
            $result['tabs'] = $tabs;
        }
        if ($data->type == self::XUAT_BAN_HD_HANG) {
            $firm_contract = $data->firm_contract;
            $firm_contract_tab = count($data->tabs) ? $data->tabs[0]->firm_contract_tab : $data->firm_contract_tab;
            if ($firm_contract_tab) {
                $firm_contract->vat_percent = $firm_contract_tab->vat_percent;
            } else if($data->vat_percent) {
                $firm_contract->vat_percent = $data->vat_percent;
            }
            $total_discount = $firm_contract->total_product_discount;
            $firm_contract->sale_invoice = $total_discount;
            $total_after_extra = $firm_contract->total_product_cost + $firm_contract->total_product_extra;
            $firm_contract->sale_invoice_percent = round($total_discount / $total_after_extra * 100, 2);
            $firm_contract->cost_after_commission = $total_after_extra;
            $result['firm_contract'] = $firm_contract;
        } else if ($data->type == self::XUAT_BD_SC) {
            $result['wr_service_contract']['link'] = $data->wr_service_contract->link;
        }
        $result['export_requester'] = $data->employee_create->fullname;
        $result['export_requester_id'] = $data->employee_create->id;
        $result['export_request_department'] = $data->employee_create->info->department->name;
        if ($data->type == self::XUAT_TRA_NCC) {
            $product_import_request = $data->product_import_request;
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


            $productsImportDetails = $product_import_request->products;

            $result['products'] = array_map(function ($product) use ($productsImportDetails) {
                $productMap = $productsImportDetails->first(function ($p) use ($product) {
                    return $p->unit_id == $product['unit_id'] && $p->product_id == $product['product_id'];
                });

                if($productMap) $product['vat_percent'] = $productMap['vat_percent'];

                return $product;
            }, $result['products']);


        }
        return $result;

    }

    public static function getDataForWarehouseExportRequest($id)
    {
        $req = ProductExportRequest::where('id', $id)
            ->with([
                'contract' => function ($q) {
                    $q->select(['id', 'code', 'type']);
                },
                'firm_contract' => function ($q) {
                    $q->select(['id', 'code', DB::raw('"firm_contract" as type')]);
                },
                'wr_service_contract' => function ($q) {
                    $q->select(['id', 'code', DB::raw('"wr_service_contract" as type')]);
                },
                'products' => function ($q) {
                    $q->where('need_export', true)
                        ->where('detail_type', ProductExportRequestDetail::HANG_HOA);
                },
                'employee_create' => withInfo(true),
                'customer' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'tabs' => function($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->where('need_export', true);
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

    public static function getDataForBorrowSell($id)
    {
        $object = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->where('need_export', true)->whereRaw('base_exported_qty > borrow_returned_qty')
                        ->select(['id', 'parent_id', 'product_id', 'base_exported_qty', 'borrow_returned_qty', 'unit_id', 'detail_type', 'base_unit_id', 'base_unit_name'])
                        ->with([
                            'product_export_request' => function ($q1) {
                                $q1->select(['id', 'code']);
                            }
                        ]);
                },
            ])
            ->firstOrFail();
        $result = $object->toArray();
        foreach ($object->products as $i => $p) {
            $result['products'][$i]['returning_qty'] = $p->getReturningQty();
        }
        return $result;
    }

    public static function getDataForBorrowExport($id)
    {
        $object = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->where('need_export', true)->whereRaw('base_exported_qty > borrow_returned_qty')
                        ->select(['id', 'parent_id', 'product_id', 'base_exported_qty', 'borrow_returned_qty', 'unit_id', 'detail_type', 'base_unit_id', 'base_unit_name'])
                        ->with([
                            'product_export_request' => function ($q1) {
                                $q1->select(['id', 'code']);
                            }
                        ]);
                },
            ])
            ->firstOrFail();
        $result = $object->toArray();
        foreach ($object->products as $i => $p) {
            $result['products'][$i]['returning_qty'] = $p->getReturningQty();
        }
        return $result;
    }

    public static function getDataForBorrowReturn($id)
    {
        $req = ProductExportRequest::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->where('need_export', true)->whereRaw('base_exported_qty > borrow_returned_qty')
                        ->select([
                            'id', 'parent_id', 'product_name', 'code', 'model_name', 'unit_name', 'unit_id', 'unit_coefficient',
                            'product_id', 'detail_type', 'brand_name', 'base_exported_qty', 'base_unit_id', 'base_unit_name',
                            'borrow_returned_qty', DB::raw('(base_exported_qty - borrow_returned_qty) / unit_coefficient as qty')]);
                },
            ])
            ->firstOrFail();
        $result = $req->toArray();
        $warehouse_export_request = WarehouseExportRequest::where('product_export_request_id', $id)->firstOrFail();
        $result['warehouse_id'] = $warehouse_export_request->warehouse_id;
        for ($i = 0; $i < count($result['products']); $i++) {
            $result['products'][$i]['units'] = $req->products[$i]->product->units_info;
        }

        return $result;
    }

    public static function getDataForBorrowExtend($id)
    {
        $req = ProductExportRequest::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->where('need_export', true);
                },
            ])
            ->firstOrFail();
        $result = $req->toArray();
        return $result;
    }

    public static function getDataForSaleReturn($id)
    {
        $req = ProductExportRequest::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->where('need_export', true)->whereRaw('exported_qty > returned_qty')
                        ->select([
                            'id', 'id as product_export_request_detail_id', 'parent_id', 'product_name', 'code', 'model_name', 'unit_name', 'unit_id',
                            'product_id', 'detail_type', 'brand_name', 'exported_qty', 'returned_qty',
                            DB::raw('exported_qty - returned_qty as qty'), 'price', 'allocated_price', 'extra_price', 'rebate_price',
                            'allocated_price as supplier_price']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->whereRaw('exported_qty > returned_qty')
                            ->where('need_export', true);
                        }
                    ]);
                },
                'firm_contract'
            ])
            ->firstOrFail();

        $settlement = false;
        if ($req->firm_contract) {
            $contract = $req->firm_contract;
            $req->sale_invoice = $contract->total_product_discount;
            $total_after_extra = $contract->total_product_cost + $contract->total_product_extra;
            $req->sale_invoice_percent = $req->sale_invoice / $total_after_extra * 100;
            $req->cost_after_commission = $total_after_extra;
            $req->contract_code = $contract->code;
            $settlement = $contract->status == FirmContract::DA_QUYET_TOAN;
        }

        $result = $req->toArray();
        foreach ($result['tabs'] as $key => $tab) {
            if (!count($tab['products'])) unset($result['tabs'][$key]);
        }
        $result['tabs'] = array_values($result['tabs']);

        if (!$result['is_export_direct']) {
            $warehouse_export_request = WarehouseExportRequest::where('product_export_request_id', $id)->firstOrFail();
            $result['warehouse_id'] = $warehouse_export_request->warehouse_id;
        }

        if ($settlement) {
            $product_export = ProductExport::query()->where('product_export_request_id', $req->id)->first();
            $result['date_accounting'] = $product_export->approved_time->format('d/m/Y');
        }
        $result['settlement'] = $settlement;
        return $result;
    }

    public static function getDataForOther($id)
    {
        return self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->where('exported_qty', '>', 0)
                        ->select([
                            'id', 'parent_id', 'product_name', 'code', 'model_name', 'unit_name', 'unit_id', 'product_id', 'detail_type',
                            'brand_name', DB::raw('exported_qty as qty'), 'price as supplier_price'
                        ])
                        ->with([
                            'units' => withUnits(),
                        ]);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                }
            ])
            ->firstOrFail();
    }

    public function getCanBorrowReturnAttribute()
    {
        if ($this->type != self::XUAT_MUON) return false;
        if (Auth::user()->id != $this->created_by || $this->status != 5 && $this->borrow_status != self::DA_MUON) return false;
        // $pending_borrow_sell = BorrowSellRequestHasExportRequest::from('borrow_sell_request_has_export_requests as bsrher')
        //     ->leftJoin('borrow_sell_requests as bsr', 'bsrher.borrow_sell_request_id', '=', 'bsr.id')
        //     ->where('bsrher.product_export_request_id', $this->id)
        //     ->where('bsr.status', '!=', 1)
        //     ->where('bsr.status', '!=', 4)
        //     ->first();
        // if ($pending_borrow_sell) return false;
        return true;
    }

    public function getCanBorrowExtendAttribute()
    {
        if ($this->type != self::XUAT_MUON) return false;
        if (Auth::user()->id != $this->created_by || $this->status != 5 && $this->borrow_status != self::DA_MUON) return false;
        return true;
    }

    public function getCanBorrowSellAttribute()
    {
        if (Auth::user()->id != $this->created_by || $this->status != 5 && $this->borrow_status != self::DA_MUON) return false;
        return true;
    }

    public function getCanBorrowExportAttribute()
    {
        if (Auth::user()->id != $this->created_by || $this->status != 5 && $this->borrow_status != self::DA_MUON) return false;
        return true;
    }

    public function getCanSaleReturnAttribute()
    {
        if (!in_array($this->type, [
            self::XUAT_HANG_THUONG,
            self::XUAT_HANG_KM,
            self::XUAT_KM_HOP_DONG_NGUYEN_TAC,
            self::XUAT_BAN_DICH_VU,
            self::XUAT_BAN_HD_HANG,
            self::XUAT_BD_SC
            ])) return false;
        if (Auth::user()->id != $this->created_by || !in_array($this->status, [5,13]) || !$this->is_completed) return false;
        $pending = ProductImportRequest::where('product_export_request_id', $this->id)
            ->where('type', ProductImportRequest::BAN_TRA_LAI)
            ->where('is_complete', false)
            ->first();
        if ($pending) return false;
        return true;
    }

    public function getCanOtherReturnAttribute()
    {
        if ($this->type == self::XUAT_GHEP || $this->status != 5) return false;
        return true;
    }

    public function getPrintDataAttribute()
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['SO_HOP_DONG'] = $this->contract ? $this->contract->code : '_____';
        $result['NGAY_YEU_CAU'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['MA_KH'] = $this->customer ? $this->customer->code : '_____';
        $result['TEN_KH'] = $this->customer_name ? $this->customer_name : '_____';
        $result['TEN_DON_VI'] = $this->customer_type == 1 ? $this->gara_name : ($this->customer_short_name ? $this->customer_short_name : $this->customer_name);
        $result['CMT_MST'] = $this->identity_card_number ? $this->identity_card_number : '_____';
        $result['NGUOI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_name : $this->customer_contact_name;
        $result['DIEN_THOAI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_mobile : $this->customer_contact_phone;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place ? $this->delivery_place : '_____';
        $result['DIA_CHI_KH'] = $this->customer_address ? $this->customer_address : '_____';
        $result['SDT_KH'] = $this->customer_mobile ? $this->customer_mobile : '_____';
        $result['NGUOI_YEU_CAU'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->department;
        $result['DIEN_THOAI'] = $this->employee_phone;
        $result['EMAIL'] = $this->employee_email;
        $result['GHI_CHU'] = $this->note ? $this->note : '_____';
        $result['CHI_TIET_HOP_DONG'] = $result['CHI_TIET'] = $this->product_table;
        $result['THONG_TIN_THANH_TOAN_HOP_DONG'] = $this->contract_payment_table;
        return $result;
    }

    public function getProductTableAttribute()
    {
        $data = '';

        $products = ProductExportRequestDetail::where('parent_id', $this->id)->where('need_export', true)->with(['brand', 'unit'])->get();
        foreach ($products as $index => $product) {
            if ($this->contract && $this->contract->type == 3) {
                $price = $product->allocated_price;
            } else {
                $price = $product->price + $product->extra_price;
            }
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td>' . $product->model_name . '</td>';
            $data = $data . '<td>' . $product->code . '</td>';
            $data = $data . '<td>' . $product->brand_name . '</td>';
            $data = $data . '<td>' . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td>' . formatCurrency($price) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($price * $product->qty) . '</td>';
            $data = $data . '</tr>';
        }

        $footer = '<tr>
			<td style="text-align: center" colspan="6"><b>Tổng cộng</b></td>
			<td style="text-align: center"><b></b></td>
			<td></td>
			<td style="text-align: right"><b>' . formatCurrency($this->sum_amount_after_extra) . '</b></td>
		</tr>';
        if ($this->vat_percent > 0) {
            $footer .= '<tr>
				<td style="text-align: center" colspan="6"><b>VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
				<td></td>
				<td></td>
				<td style="text-align: right"><b>' . formatCurrency($this->sum_amount_after_extra_vat) . '</b></td>
			</tr>';
            $footer .= '<tr>
				<td style="text-align: center" colspan="6"><b>Tổng cộng</b></td>
				<td></td>
				<td></td>
				<td style="text-align: right"><b>' . formatCurrency($this->sum_amount_after_extra_after_vat) . '</b></td>
			</tr>';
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

    public function getProductTableExportAttribute()
    {
        $data = '';
        $products = ProductExportRequestDetail::where('parent_id', $this->id)->where('need_export', true)->with(['brand', 'unit'])->get();

        foreach ($products as $index => $product) {
            if ($this->contract && $this->contract->type == 3) {
                $price = $product->allocated_price;
            } else {
                $price = $product->price + $product->extra_price;
            }
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center; border: 1px solid black; word-wrap: break-word;">' . ($index + 1) . '</td>';
            $data = $data . '<td style="text-align: center; border: 1px solid black; word-wrap: break-word;">pnk</td>';
            $data = $data . '<td style="text-align: center; border: 1px solid black; word-wrap: break-word;"></td>';
            $data = $data . '<td style="text-align: center; border: 1px solid black; word-wrap: break-word;">'. $product->code .'</td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;">' . $product->product_name . '</td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;">' . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: center; border: 1px solid black; word-wrap: break-word;">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td style="text-align: right;border: 1px solid black; word-wrap: break-word;">' . formatCurrency($price) . '</td>';
            $data = $data . '<td style="text-align: right; border: 1px solid black; word-wrap: break-word;">' . formatCurrency($price * $product->qty) . '</td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;">' . Carbon::now()->format('d/m/Y') . '</td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;"></td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;">' . Carbon::now()->format('d/m/Y'). '</td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;">' . $this->employee_create->info->company->name . '</td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;">Vận chuyển hàng hóa</td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;">Xuất đi chào hàng</td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;"></td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;"></td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;"></td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;"></td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;">'. $this->employee_create->info->company->name .'</td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;"></td>';
            $data = $data . '<td style="border: 1px solid black; word-wrap: break-word;"></td>';
            $data = $data . '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td colspan="22" style="word-wrap:break-word; height:40px;">
                        File Import vào hệ thống Hóa đơn điện tử của Bkav (Bkav eHoadon), dùng để tạo Phiếu xuất kho kiêm VCNB trên hệ thống Bkav eHoadon.<br>
                        Bkav Template File (BTF.eHD v1.00) - Xem Lưu ý và Hướng dẫn nhập thông tin ở bên dưới
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>LoaiHoaDon</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>IDChungTu/MaBill</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 140px"><b>MaHang</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 360px"><b>TenHangHoaDichVu</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>DonViTinh/ChietKhau</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>SoLuong</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 180px"><b>DonGia</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 180px"><b>ThanhTien</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 120px"><b>NgayXuatKho</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>CanCuLenh</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 120px"><b>Ngay</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 360px"><b>Cua</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 180px"><b>VeViec</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 180px"><b>LyDoXuatKho</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>NguoiVanChuyen</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>DonViVanChuyen</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>HopDongSo</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>PhuongTienVanChuyen</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 360px"><b>XuatKhoTai</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>NhapKhoTai</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 70px"><b>GhiChu</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data.
            '</tbody>
        </table>';
        return $result;
    }

    public function getContractPaymentTableAttribute()
    {
        if ($this->type == self::XUAT_HANG_THUONG || $this->type == self::XUAT_HANG_KM) {
            if ($this->contract && $this->contract->type == Contract::HOP_DONG_NGUYEN_TAC) return '';
            $data = '';
            $contract = $this->contract;
            $data = $data . '<tr>
                <td>Giảm giá đơn hàng:</td>
                <td>' . formatCurrency($contract->sale_invoice) . '</td>
                <td>Tổng thành tiền:</td>
                <td>' . formatCurrency($contract->total_cost - $contract->discount) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td>Khuyến mại:</td>
                <td>' . formatCurrency($contract->discount) . '</td>
                <td>Thành tiền sau giảm giá:</td>
                <td>' . formatCurrency($contract->cost_after_sale) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td>Doanh số vượt trội:</td>
                <td>' . formatCurrency($contract->total_extra_cost) . '</td>
                <td>Thành tiền sau Doanh số vượt trội:</td>
                <td>' . formatCurrency($contract->cost_after_commission) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td>Chi phí vận chuyển:</td>
                <td>' . formatCurrency($contract->delivery_cost) . '</td>
                <td>Tổng chi phí:</td>
                <td>' . formatCurrency($contract->sum_cost) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td>Thuế Doanh số vượt trội:</td>
                <td>' . formatCurrency($contract->vat_extra_cost) . '</td>
				<td>Tổng trước thuế:</td>
                <td>' . formatCurrency($contract->cost_before_vat) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td>Hoa hồng:</td>
                <td>' . formatCurrency($contract->commission_cost) . '</td>
				<td>VAT:</td>
                <td>' . formatCurrency($contract->vat_cost) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td></td>
                <td></td>
                <td>Tổng thanh toán:</td>
                <td>' . formatCurrency($contract->payed_cost) . '</td>
            </tr>';
            $result = '<div><b>Thông tin thanh toán hợp đồng:</b></div>
            <br>
            <table style="width: 100%; table-layout: fixed;">
                <tbody>'
                . $data .
                '</tbody>
            </table>';
            return $result;
        } else if ($this->type == self::XUAT_BAN_DICH_VU) {
            $data = '';
            $contract = $this->service_contract;
            $data = $data . '<tr>
                <td></td>
                <td></td>
                <td>Chi phí thiết bị:</td>
                <td>' . formatCurrency($contract->product_price) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td></td>
                <td></td>
                <td>Chi phí nhân công:</td>
                <td>' . formatCurrency($contract->work_price) . '</td>
            </tr>';
            foreach ($contract->costs as $c) {
                $data = $data . '<tr>
                    <td></td>
                    <td></td>
                    <td>' . $c->name . ':</td>
                    <td>' . formatCurrency($c->value) . '</td>
                </tr>';
            }
            $data = $data . '<tr>
                <td></td>
                <td></td>
                <td>Chi phí vận chuyển:</td>
                <td>' . formatCurrency($contract->deliver_cost) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td></td>
                <td></td>
                <td>Thành tiền:</td>
                <td>' . formatCurrency($contract->total_price) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td>Giảm giá đơn hàng:</td>
                <td>' . formatCurrency($contract->sale_invoice) . '</td>
                <td>Thành tiền sau giảm giá:</td>
                <td>' . formatCurrency($contract->cost_after_sale) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td>Doanh số vượt trội:</td>
                <td>' . formatCurrency($contract->total_extra_cost) . '</td>
                <td>Thành tiền sau Doanh số vượt trội:</td>
                <td>' . formatCurrency($contract->cost_after_commission) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td>Thuế Doanh số vượt trội:</td>
                <td>' . formatCurrency($contract->vat_extra_cost) . '</td>
                <td>Tổng trước thuế:</td>
                <td>' . formatCurrency($contract->cost_before_vat) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td>Hoa hồng:</td>
                <td>' . formatCurrency($contract->commission_cost) . '</td>
                <td>VAT:</td>
                <td>' . formatCurrency($contract->vat_cost) . '</td>
            </tr>';
            $data = $data . '<tr>
                <td></td>
                <td></td>
                <td>Tổng thanh toán:</td>
                <td>' . formatCurrency($contract->payed_cost) . '</td>
            </tr>';
            $result = '<div><b>Thông tin thanh toán hợp đồng:</b></div>
            <br>
            <table style="width: 100%; table-layout: fixed;">
                <tbody>'
                . $data .
                '</tbody>
            </table>';
            return $result;
        }
    }

    public function getSumQtyAttribute()
    {
        $result = 0;
        foreach ($this->products as $p) {
            if ($p->need_export) $result += $p->qty;
        }
        return $result;
    }

//    public function getSumAmountAttribute()
//    {
//        $result = 0;
//        foreach ($this->products as $p) {
//            if ($p->need_export) $result += $p->total_amount;
//        }
//        return $result;
//    }
//
//    public function getVatPercentAttribute($value)
//    {
//        if (!$this->contract) return $value ?? 0;
//        return $this->contract->vat_percent;
//    }

    public function getVatCostAttribute()
    {
        if ($this->vat_percent == 0) return 0;
        return $this->sum_amount * $this->vat_percent / 100;
    }

    public function getSumAmountAfterVatAttribute()
    {
        return $this->sum_amount + $this->vat_cost;
    }

    public function validateProducts($products, $combos = [], $tabs = [])
    {
        $has_product = false;
        foreach ($products as $p) {
            if ($p['need_export'] == 'true' && $p['qty'] > 0) {
                $has_product = true;
                break;
            }
        }
        if (!$has_product) return false;
        // Nếu xuất cho hợp đồng nguyên tắc thì phải đủ hàng cho cả xuất bán và CTKM tương ứng thì mới đc tạo yêu cầu
        if ($this->is_rule_contract_export) {
            $obj = [];
            $normal_obj = [];
            foreach ($products as $p) {
                if ($p['need_export'] != 'true' || !$p['qty']) continue;
                $unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
                if (!isset($obj[$p['product_id']])) $obj[$p['product_id']] = 0;
                $obj[$p['product_id']] += $p['qty'] * $unit_coefficient;

                if (!isset($normal_obj[$p['product_id']])) $normal_obj[$p['product_id']] = 0;
                $normal_obj[$p['product_id']] += $p['qty'] * $unit_coefficient;
            }

            foreach ($normal_obj as $index => $qty) {
                $stock = Product::getStockDetail($index, $this->warehouse_id, null, $this->created_by, $this->customer_id, $this->id);
                if (!$stock || ($stock->in_stock + $stock->prepick_qty) < $qty) return false;
            }

            $combo_obj = [];
            if ($combos) {
                foreach ($combos as $p) {
                    $unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
                    if (!isset($obj[$p['product_id']])) $obj[$p['product_id']] = 0;
                    $obj[$p['product_id']] += $p['qty'] * $unit_coefficient;

                    if (!isset($combo_obj[$p['product_id']])) $combo_obj[$p['product_id']] = 0;
                    $combo_obj[$p['product_id']] += $p['qty'] * $unit_coefficient;
                }
            }

            foreach ($combo_obj as $index => $qty) {
                $stock = Product::getStockDetail($index, $this->warehouse_id, null, $this->created_by, $this->customer_id, $this->id);
                if (!$stock || $stock->in_stock < $qty) return false;
            }

            foreach ($obj as $index => $qty) {
                $stock = Product::getStockDetail($index, $this->warehouse_id, null, $this->created_by, $this->customer_id, $this->id);
                if (!$stock || $stock->in_stock + $stock->prepick_qty < $qty) return false;
            }

        }

        if ($this->type == self::XUAT_GUI) {
            foreach ($products as $p) {
                if ($p['need_export'] != 'true' || !$p['qty']) continue;

                $infoEmployee = auth()->user()->info;
                $accounting_warehouse_ids = AccountingWarehouse::query()
                ->where('warehouse_id', $this->warehouse_id)
                ->where('company_id', $infoEmployee->company_id)->pluck('id')->toArray();
                $params = [
                    'unit_id' => $p['unit_id'],
                    'employee_id' => $this->created_by,
                    'customer_id' => $this->customer_id
                ];
                $stock = Product::getAccountingStockDetail($p['product_id'], $accounting_warehouse_ids, $params);
                if (!$stock || $stock->hold_qty < $p['qty']) return false;
            }
        }

        // Check không được xuất quá sl hợp đồng hoặc trả quá sl nhập
        if ($this->type == self::XUAT_TRA_NCC) {
            foreach ($products as $p) {
                if ($p['need_export'] != 'true' || !$p['qty']) continue;
                $product = ProductImportRequestDetail::where('parent_id', $this->product_import_request_id)
                    ->where('product_id', $p['product_id'])
                    ->where('unit_id', $p['unit_id'])
                    ->where('order_import_detail_id', setDefault($p, 'order_import_detail_id'))
                    ->where('inland_notify_detail_id', setDefault($p, 'inland_notify_detail_id'))
                    ->where('rule_inland_notify_detail_id', setDefault($p, 'rule_inland_notify_detail_id'))
                    ->first();
                if (!$product || $product->imported_qty - $product->returned_qty < $p['qty']) return false;
            }
        } else if ($this->type == self::XUAT_BAN_HD_HANG) {
            foreach ($tabs as $tab) {
                foreach ($tab['products'] as $p) {
                    if ($p['need_export'] != 'true' || !$p['qty']) {
                        continue;
                    }
                    $product = FirmContractTabProduct::query()
                        ->where([
                            'parent_id' => $tab['firm_contract_tab_id'],
                            'product_id' => $p['product_id']
                        ])
                        ->first();

                    if (!$product || $product->quantity - $product->exported_qty - $product->getExportingQty($this->id) < $p['qty']) {
                        return false;
                    }
                }
            }
        } else if ($this->type == self::XUAT_KM_HD_HANG) {
            foreach ($tabs as $tab) {
                foreach ($tab['products'] as $p) {
                    if ($p['need_export'] != 'true' || !$p['qty']) {
                        continue;
                    }
                    $product = FirmContractComboGroupOptionProduct::query()->find($p['firm_contract_tab_combo_product_id']);

                    if (!$product || $product->take_qty - $product->exported_qty - $product->getExportingQty($this->id) < $p['qty']) {
                        return false;
                    }
                }
            }
        } else if ($this->type == self::XUAT_BAO_HANH || $this->type == self::XUAT_BD_SC) {
            foreach ($products as $p) {
                if ($p['need_export'] != 'true' || !$p['qty']) continue;
                $product = WrServiceContractItem::where('id', $p['wr_service_contract_item_id'])
                    ->first();
                if (!$product || $product->root_qty - $product->exported_qty - $product->getExportingQty($this->id, $this->type) < $p['qty']) return false;
            }
        }
        return true;
    }

    public function validatePromoCampaigns($products)
    {
        if (!$this->is_rule_contract_export) return true;
        foreach ($products as $p) {
            if (isset($p['promo_campaign_id'])) {
                if (!PromoCampaign::checkActive($p['promo_campaign_id'], $this->customer_id, $this->created_by)) return false;
            }
        }
        return true;
    }

    public function validateComboCampaigns($campaigns)
    {
        if (!$this->is_rule_contract_export || !$campaigns) return true;
        foreach ($campaigns as $c) {
            if (isset($c['combo_campaign_id'])) {
                if (!ComboCampaign::checkActive($c['combo_campaign_id'], $this->customer_id, $this->created_by)) return false;
            }
        }
        return true;
    }

    public function syncProductTransferRequests($requests)
    {
        if ($this->type != self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) return;
        ProductExportRequestAccessory::where('product_export_request_id', $this->id)->delete();
        ProductExportRequestDetail::where('parent_id', $this->id)->delete();
        foreach ($requests as $r) {
            $request = ProductTransferRequest::findOrFail($r);

            if ($request->status == 2) {
                $notification = new Notification();
                $notification->url = route("productTransferRequest.show", $request->id, false);
                $notification->content = Auth::user()->fullname . ' vừa tiếp nhận yêu cầu chuyển hàng: <b>' . $request->code . '</b>';
                $notification->status = 0;
                $notification->receiver_id = $request->created_by;
                $notification->created_by = Auth::user()->id;
                $notification->save();
                Redis::publish("user_notification_" . $request->created_by, messageFromNotification($notification));
            }

            $request->status = 1;
            $request->product_export_request_id = $this->id;
            $request->approver_id = Auth::user()->id;
            $request->approved_time = Carbon::now();
            $request->save();
            foreach ($request->products as $p) {
                $detail = ProductExportRequestDetail::where('parent_id', $this->id)
                    ->where('product_id', $p->product_id)
                    ->where('unit_id', $p->unit_id)
                    ->first();
                if (!$detail) {
                    $product = Product::findOrFail($p->product_id);
                    $detail = new ProductExportRequestDetail();
                    $detail->product_id = $p->product_id;
                    $detail->product_name = $p->product_name;
                    $detail->need_export = true;
                    $detail->model_id = $p->model_id;
                    $detail->model_name = $p->model_name;
                    $detail->base_unit_id = $product->base_unit->id;
                    $detail->base_unit_name = $product->base_unit->name;
                    $detail->unit_id = $p->unit_id;
                    $detail->unit_name = $p->unit_name;
                    $detail->brand_id = $p->brand_id;
                    $detail->brand_name = $p->brand_name;
                    $detail->code = $p->code;
                    $detail->avatar = $p->product->avatar;
                    $detail->qty = 0;
                    $detail->price = $p->price;
                    $detail->total_amount = 0;
                    $detail->exported_qty = 0;
                    $detail->base_exported_qty = 0;
                    $detail->returned_qty = 0;
                    $detail->borrow_returned_qty = 0;
                    $detail->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
                    $detail->parent_id = $this->id;
                    $detail->detail_type = ProductExportRequestDetail::HANG_HOA;
                }
                $detail->qty += $p->qty;
                $detail->save();
            }
        }
        foreach (ProductExportRequestDetail::where('parent_id', $this->id)->get() as $detail) {
            $detail->total_amount = $detail->qty * $detail->price;
            $detail->save();
        }
    }

    public function syncProducts($products)
    {
        if ($this->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) return;
        ProductExportRequestAccessory::where('product_export_request_id', $this->id)->delete();
        ProductExportRequestDetail::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $detail = new ProductExportRequestDetail();
            $detail->product_id = $p['product_id'];
            $detail->service_contract_item_product_id = setDefault($p, 'service_contract_item_product_id');
            $detail->wr_service_contract_item_id = setDefault($p, 'wr_service_contract_item_id');
            $detail->firm_contract_tab_product_id = setDefault($p, 'firm_contract_tab_product_id');
            $detail->order_import_detail_id = setDefault($p, 'order_import_detail_id');
            $detail->inland_notify_detail_id = setDefault($p, 'inland_notify_detail_id');
            $detail->rule_inland_notify_detail_id = setDefault($p, 'rule_inland_notify_detail_id');
            $detail->product_name = ($p['product_name'] ?? '') ? $p['product_name'] : $product->name;
            $detail->need_export = ($p['need_export'] == 'true' && $p['qty'] > 0) ? 1 : 0;
            $detail->model_id = $product->model_id;
            $detail->model_name = $product->model->name;
            $detail->base_unit_id = $product->base_unit->id;
            $detail->base_unit_name = $product->base_unit->name;
            $detail->unit_id = $unit->id;
            $detail->unit_name = $unit->name;
            $detail->brand_id = $product->brand_id;
            $detail->brand_name = $product->brand->name;
            $detail->standard_accessories = $product->standard_accessories;
            $detail->code = $product->code;
            $detail->avatar = $product->avatar;
            $detail->qty = $p['qty'];
            $detail->price = $p['price'] ?? 0;
            $detail->net_price = $p['net_price'] ?? 0;
            $detail->extra_price = $p['extra_price'] ?? 0;
            $detail->allocated_price = $p['allocated_price'] ?? 0;
            $detail->rebate_price = $p['rebate_price'] ?? 0;
            $detail->total_amount = $p['total_amount'] ?? 0;
            $detail->inland_cost = $p['inland_cost'] ?? 0;
            $detail->exported_qty = 0;
            $detail->base_exported_qty = 0;
            $detail->returned_qty = 0;
            $detail->borrow_returned_qty = 0;
            $detail->unit_coefficient = Product::getUnitCoefficient($detail->product_id, $detail->unit_id);
            $detail->returned_by_sell = 0;
            $detail->returned_by_other = 0;
            $detail->parent_id = $this->id;
            $detail->detail_type = ProductExportRequestDetail::HANG_HOA;
            $detail->save();
            if (!$detail->need_export) continue;
        }
    }

    public function syncTabs($tabs) {
        ProductExportRequestTabProduct::where('product_export_request_id', $this->id)->delete();
        ProductExportRequestTab::where('parent_id', $this->id)->delete();
        foreach ($tabs as $tab) {
            $t = new ProductExportRequestTab();
            $t->parent_id = $this->id;
            $t->firm_contract_id = $this->firm_contract_id;
            $t->firm_contract_tab_id = $tab['firm_contract_tab_id'];
            $t->name = $tab['name'] ?? '';
            $t->save();
            $t->syncTabProducts($tab['products']);
        }
    }

    public function syncComboCampaigns($campaigns)
    {
        if (!$this->is_rule_contract_export || !$campaigns) return;
        ProductExportRequestComboGroupOptionProduct::where('product_export_request_id', $this->id)->delete();
        ProductExportRequestComboGroupOption::where('product_export_request_id', $this->id)->delete();
        ProductExportRequestComboGroup::where('product_export_request_id', $this->id)->delete();
        ProductExportRequestComboProduct::where('product_export_request_id', $this->id)->delete();
        ProductExportRequestCombo::where('parent_id', $this->id)->delete();
        foreach ($campaigns as $c) {
            if (isset($c['groups'])) {
                $campaign = new ProductExportRequestCombo();
                $campaign->parent_id = $this->id;
                $campaign->combo_campaign_id = $c['combo_campaign_id'];
                $campaign->save();
                $campaign->syncComboGroups($c['groups']);
                $campaign->syncComboProducts($c['products']);
            }
        }
    }

    public static function searchByFilter($request)
    {
        $result = ProductExportRequest::with([
            'employee_create' => withInfo(true),
            'approver' => withInfo(),
            'contract' => function ($q) {
                $q->select(['id', 'code', 'type']);
            },
            'service_contract' => function ($q) {
                $q->select(['id', 'code']);
            },
        ]);

        $permissions = [
            'is_all_company' => (auth()->user()->can('Xem yêu cầu xuất hàng theo tổng công ty')),
            'is_company' => auth()->user()->can('Xem yêu cầu xuất hàng theo công ty'),
            'is_department' => auth()->user()->can('Xem yêu cầu xuất hàng theo phòng ban'),
            'is_part' => auth()->user()->can('Xem yêu cầu xuất hàng theo bộ phận'),
        ];

        if ($request->type == 'accounting') {
            $result = $result->where(function ($q) {
                if (Auth::user()->can('Kế toán kho')) {
                    $q->where('company_id', auth()->user()->info->company_id);
                }
            })->where('status', '!=', 0)->where('status', '!=', 3);
        } else if ($request->type == 'for-manager') {
            $result = $result->where(function ($sql) {
                if (auth()->user()->hasPermissionTo('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ')) {
                    $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                    $sql->orWhere(function ($sql) use ($departments) {
                        $sql->where('status', self::DOI_TP_DUYET)
                            ->whereIn('department_id', $departments);
                    });
                }
                if (auth()->user()->hasPermissionTo('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ')) {
                    $sql->orWhere('status', self::DOI_BGD_DUYET);
                }
            });
        } else if ($request->type == 'sale') {
            $result = $result
                ->where('created_by', Auth::user()->id)
                ->whereIn('type', [
                    self::XUAT_HANG_THUONG,
                    self::XUAT_HANG_KM,
                    self::XUAT_KM_HOP_DONG_NGUYEN_TAC,
                    self::XUAT_BAN_DICH_VU,
                    self::XUAT_BD_SC,
                    self::XUAT_BAN_HD_HANG
                    ])
                ->whereIn('status', [5,13]);
        } else if ($request->type == 'install_request') {
            $result = $result
                ->where('created_by', Auth::user()->id)
                ->where('need_install', true)
                ->where('status', 3)
                ->where('install_request_id', null);
        } else if ($request->type == 'other') {
            $result = $result->where('type', '<>', self::XUAT_GHEP)->whereIn('status', [5,12,13]);
        } else if ($request->type == 'consignment') {
            $result = $result->where('type', '<>', self::XUAT_GHEP)->whereIn('status', [5,12,13])->where('created_by', auth()->user()->id);
        } else if ($request->type == 'all') {
            if ($permissions['is_all_company']) {
            } else if ($permissions['is_company']) {
                $result->where(function($q){
                    $q->where('company_id', auth()->user()->info->company_id)->orWhere('created_by', auth()->user()->id);
                });
            } else if ($permissions['is_department']) {
                $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('department_id')
                ->toArray();
                $result->whereIn('department_id', $department_ids);
            } else if ($permissions['is_part']) {
                $part_ids = EmployeeManagePart::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('part_id')
                ->toArray();
                $result->whereIn('part_id', $part_ids);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->type == 'bill_income_report_supplier') {
            $result->where('type', ProductExportRequest::XUAT_TRA_NCC)->whereHas('product_import_request', function ($sql) use ($request) {
                $sql->where('supplier_id', $request->supplier_id);
            })->where('status', 1);
        } else if ($request->type == 'create_bill') {
            $result->where('status', '!=', 3);
        } else if ($request->type == 'create_adjust') {
            $result->where(function ($sql) {
                $sql->whereIn('status', [5,12,13]);
            });
        } else if ($request->type == 'create_adjust_ignore_promotion') {
            $result->where(function ($sql) {
                $sql->whereNotIn('type', [2,8])->whereIn('status', [5,12,13]);
            });
        } else if ($request->type == 'for_approve') {
            $result = $result->where(function ($sql) {
                $departments = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                if (auth()->user()->can('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ')) {
                    $sql->orWhere(function ($sql) use ($departments) {
                        $sql->where('type', '!=', self::XUAT_MUON)->where('status', self::DOI_TP_DUYET)->whereIn('department_id', $departments);
                    });
                }
                if (auth()->user()->can('Trưởng phòng duyệt hàng mượn')) {
                    $sql->orWhere(function ($sql) use ($departments) {
                        $sql->where('type', self::XUAT_MUON)->where('status', self::DOI_TP_DUYET)->whereIn('department_id', $departments);;
                    });
                }
                if (auth()->user()->can('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ')) {
                    $sql->orWhere(function ($sql) {
                        $sql->where('type', '!=', self::XUAT_MUON)->where('status', self::DOI_BGD_DUYET)->where('company_id', auth()->user()->info->company_id);
                    });
                }
                if (auth()->user()->can('Ban giám đốc duyệt hàng mượn')) {
                    $sql->orWhere(function ($sql) {
                        $sql->where('type', self::XUAT_MUON)->where('status', self::DOI_BGD_DUYET)->where('company_id', auth()->user()->info->company_id);
                    });
                }
                if (auth()->user()->can('Kế toán kho')) {
                    $sql->orWhere(function ($sql) {
                        $sql->where('status', '=', 2)->where('company_id', auth()->user()->info->company_id);
                    });
                }
            });
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->customer_name)) {
            $result = $result->whereHas('customer', function ($sql) use ($request) {
                $sql->where('fullname', 'like', "%$request->customer_name%");
            });
        }

        if (!empty($request->customer_id)) {
            $result = $result->where('customer_id', $request->customer_id);
        }

        if (!empty($request->contract_code)) {
            $wr_service_contracts = WrServiceContract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $contracts = Contract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $project_contracts = ProjectContract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $firm_contracts = FirmContract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $result = $result->where(function ($q) use ($contracts, $wr_service_contracts,$project_contracts, $firm_contracts) {
                $q->whereIn('contract_id', $contracts)
                    ->orWhereIn('wr_service_contract_id', $wr_service_contracts)
                    ->orWhereIn('project_contract_id', $project_contracts)
                    ->orWhereIn('firm_contract_id', $firm_contracts);
            });
        }

        if (!empty($request->wr_service_contract_id)) {
            $result = $result->where('wr_service_contract_id', $request->wr_service_contract_id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->install_status)) {
            $result = $result->where('install_status', $request->install_status);
        }

        if (!empty($request->export_type)) {
            $result = $result->where('type', $request->export_type);
        }

        if (!empty($request->borrow_status)) {
            $result = $result->where('borrow_status', $request->borrow_status);
        }

        if (!empty($request->product_name)) {
            $product_export_request_ids = ProductExportRequestDetail::where(function ($q) use ($request) {
                $q->where('product_name', 'like', '%' . $request->product_name . '%')
                    ->orWhere('code', 'like', '%' . $request->product_name . '%');
            })
            ->where('need_export', true)->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $product_export_request_ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<', addDay($request->endDate));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->where('warehouse_id', $request->warehouse_id);
        }

        if (!empty($request->is_liquidation) && $request->is_liquidation == 'true') {
            $result = $result->where('is_liquidation', true);
        }

        if (!empty($request->contract_id)) {
            if ($request->contract_type == ServiceContract::class) {
                $result->where('service_contract_id', $request->service_contract_id);
            } else {
                $result = $result->where('contract_id', $request->contract_id);
            }
        }

        return $result;
    }

    function generateCode()
    {
        $this->code = "PYCXH-" . generateCode(5, $this->id);
        $this->save();
    }

    public function canInstallRequest()
    {
        return $this->need_install && !$this->install_request_id && $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canEdit()
    {
        return $this->status == 3 && Auth::user()->id == $this->created_by && $this->type != self::XUAT_KM_HOP_DONG_NGUYEN_TAC;
    }

    public function canCancel()
    {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView()
    {
        // if (Auth::user()->isWarehouseAccountant($this->warehouse_id) && $this->status != 3) return true;
        if(Auth::user()->can('Kế toán kho') && Auth::user()->info->company_id == $this->company_id) return true;
        if ($this->created_by == Auth::user()->id) return true;
        // if ($this->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH && Auth::user()->isCompanyWarehouseAccountant($this->export_company_id)) return true;
        if (auth()->user()->can('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ') || auth()->user()->can('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ') || auth()->user()->can('Trưởng phòng duyệt hàng mượn')) return true;
        return false;
    }

    public function canApprove()
    {
        // return true;
        if (!auth()->user()->can('Kế toán kho')) return false;
        if ($this->status != 2) return false;
        if ($this->is_export_direct) return false;
        if ($this->has_warehouse) {
            if(! ($this->company_id == auth()->user()->info->company_id)) return false;
//            if (!Auth::user()->isWarehouseAccountant($this->warehouse_id)) return false;
        } else if ($this->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
            if (!Auth::user()->isCompanyWarehouseAccountant($this->export_company_id)) return false;
        }
        // if ($this->type == self::XUAT_DIEU_KHO_NOI_BO && !Auth::user()->isWarehouseAccountant($this->import_warehouse_id)) return false;
//        if ($this->type == self::XUAT_KM_HOP_DONG_NGUYEN_TAC && in_array($this->parent_request->status, [2, 3, 6, 7])) return false;
        if ($this->type == self::XUAT_KM_HOP_DONG_NGUYEN_TAC) return true;
        if (auth()->user()->hasRole('Super Admin')) return true;
        return true;
    }

    public function canProductExport () {
        if ($this->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
            if ($this->status == 2 && $this->is_export_direct && auth()->user()->can('Kế toán kho') && $this->export_company_id == auth()->user()->info->company_id) return true;
            return false;
        } else {
            if ($this->status == 2 && $this->is_export_direct && auth()->user()->can('Kế toán kho')) return true;
            return false;
        }
    }

    public function canDeny()
    {
        if (!$this->canApprove() && !$this->is_export_direct) return false;
        if (!$this->canProductExport() && $this->is_export_direct) return false;
        if ($this->type == self::XUAT_KM_HOP_DONG_NGUYEN_TAC) return true;

        return true;
    }

    public function canDeliveryRequest()
    {
        if (!in_array($this->status, [1,2,3,10,11])) return false;
        return true;
    }

    public function canManagerApprove()
    {
        $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
        if (auth()->user()->can('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ') && $this->type != self::XUAT_MUON && $this->status == self::DOI_TP_DUYET && in_array($this->department_id, $departments)) return true;
        if (auth()->user()->can('Trưởng phòng duyệt hàng mượn') && $this->type == self::XUAT_MUON && $this->status == self::DOI_TP_DUYET && in_array($this->department_id, $departments)) return true;
        return false;
    }



    public function canBoardOfManagerApprove()
    {
        if (auth()->user()->can('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ') && $this->status == self::DOI_BGD_DUYET && $this->type != self::XUAT_MUON) return true;
        if (auth()->user()->can('Ban giám đốc duyệt hàng mượn') && $this->status == self::DOI_BGD_DUYET && $this->type == self::XUAT_MUON) return true;
        return false;
    }

    public function getHasCustomerAttribute()
    {
        return $this->type == self::XUAT_HANG_THUONG || $this->type == self::XUAT_HANG_KM;
    }

    public function getIsRuleContractExportAttribute()
    {
        return $this->type == self::XUAT_HANG_THUONG && $this->contract->type == Contract::HOP_DONG_NGUYEN_TAC;
    }

    public function getHasWarehouseAttribute()
    {
        if ($this->is_export_direct) return false;
        return $this->type != self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH || (in_array($this->type, self::getHasDeliveryTypes()));
    }

    public function getIsReturnAttribute()
    {
        return in_array($this->type, self::getReturnTypes());
    }

    public function send()
    {
        $this->received_time = Carbon::now();
        $this->save();
        $employee_create = $this->employee_create;
        if ($this->has_warehouse) {
            $notifications = [];
            foreach (Warehouse::getAccountantIds($this->warehouse_id) as $user) {
                $notification = [
                    'url' => route("productExportRequest.show", $this->id, false),
                    'content' => $employee_create->fullname . " vừa tạo yêu cầu xuất hàng: <b>" . $this->code . "</b>",
                    'status' => 0,
                    'receiver_id' => $user,
                    'created_by' => $employee_create->id,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ];
                array_push($notifications, $notification);
            }
            Notification::insert($notifications);

            $message = [
                'url' => route("productExportRequest.show", $this->id, false),
                'content' => $employee_create->fullname . " vừa tạo yêu cầu xuất hàng: <b>" . $this->code . "</b>",
                'sender_name' => $employee_create->fullname,
                'sender_avatar' => $employee_create->avatar,
                'status' => 0,
                'created_at' => Carbon::now()
            ];

            Redis::publish("ke_toan_kho" . $this->warehouse_id, json_encode($message));
            Redis::publish("ke_toan_only_" . $this->warehouse_id, $this->activity_message);
        } else if ($this->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
            $company = Company::findOrFail($this->export_company_id);
            foreach ($company->warehouse_accountants as $user) {
                $notification = new Notification();
                $notification->url = route("productExportRequest.show", $this->id, false);
                $notification->content = $employee_create->fullname . " vừa tạo yêu cầu xuất điều chuyển kho chi nhánh: <b>" . $this->code . "</b>";
                $notification->status = 0;
                $notification->receiver_id = $user;
                $notification->created_by = $employee_create->id;
                $notification->save();

                Redis::publish("user_notification_" . $user, messageFromNotification($notification));
            }
        }

        if ($this->is_rule_contract_export && $this->has_combo) {
            $promo_warehouse_id = $this->promo_warehouse_id;
            $promo_request = new ProductExportRequest();
            $promo_request->parent_request_id = $this->id;
            $promo_request->type = self::XUAT_KM_HOP_DONG_NGUYEN_TAC;
            $promo_request->code = randomString(20);
            $promo_request->warehouse_id = $promo_warehouse_id;
            $promo_request->contract_id = $this->contract_id;
            $promo_request->customer_id = $this->customer_id;
            $promo_request->customer_type = $this->customer_type;
            $promo_request->customer_name = $this->customer_name;
            $promo_request->customer_address = $this->customer_address;
            $promo_request->delivery_place = $this->delivery_place;
            $promo_request->customer_contact_phone = $this->customer_contact_phone;
            $promo_request->customer_mobile = $this->customer_mobile;
            $promo_request->gara_name = $this->gara_name;
            $promo_request->customer_short_name = $this->customer_short_name;
            $promo_request->identity_card_number = $this->identity_card_number;
            $promo_request->customer_contact_name = $this->customer_contact_name;
            $promo_request->contact_address = $this->contact_address;
            $promo_request->status = 2;
            $promo_request->department = $employee_create->info->department->name;
            $promo_request->employee_phone = $employee_create->info->telephone;
            $promo_request->employee_email = $employee_create->info->email;
            $promo_request->note = '';
            $promo_request->attachments = '';
            $promo_request->save();
            $promo_request->generateCode();

            $options = ProductExportRequestComboGroupOptionProduct::where('product_export_request_id', $this->id)
                ->where('is_selected', true)
                ->select(['id', 'product_id', 'unit_id', 'unit_coefficient', DB::raw('SUM(qty) as qty')])
                ->groupBy(['id', 'product_id', 'unit_id', 'unit_coefficient'])
                ->get();

            $products = [];

            foreach ($options as $o) {
                $exist = array_find_index($products, function ($el) use ($o) {
                    return $el['product_id'] == $o['product_id'] && $el['unit_id'] == $o['unit_id'];
                });
                if ($exist != -1) $products[$exist]['qty'] += $o['qty'];
                else array_push($products, [
                    'product_id' => $o['product_id'],
                    'unit_id' => $o['unit_id'],
                    'qty' => $o['qty'],
                ]);
            }

            foreach ($products as $p) {
                $product = Product::findOrFail($p['product_id']);
                $unit = Unit::findOrFail($p['unit_id']);
                $detail = new ProductExportRequestDetail();
                $detail->product_id = $p['product_id'];
                $detail->product_name = $product->name;
                $detail->need_export = 1;
                $detail->model_id = $product->model_id;
                $detail->model_name = $product->model->name;
                $detail->base_unit_id = $product->base_unit->id;
                $detail->base_unit_name = $product->base_unit->name;
                $detail->unit_id = $unit->id;
                $detail->unit_name = $unit->name;
                $detail->brand_id = $product->brand_id;
                $detail->brand_name = $product->brand->name;
                $detail->code = $product->code;
                $detail->avatar = $product->avatar;
                $detail->qty = $p['qty'];
                $detail->price = 0;
                $detail->total_amount = 0;
                $detail->exported_qty = 0;
                $detail->base_exported_qty = 0;
                $detail->returned_qty = 0;
                $detail->borrow_returned_qty = 0;
                $detail->unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
                $detail->returned_by_sell = 0;
                $detail->returned_by_other = 0;
                $detail->parent_id = $promo_request->id;
                $detail->detail_type = ProductExportRequestDetail::HANG_HOA;
                $detail->save();
            }
            $promo_request->send();
        }
    }

    public function approve()
    {
        $this->status = 7;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        if ($this->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
            foreach ($this->product_transfer_requests as $r) {
                $r->status = 4;
                $r->save();
            }
        }

        $notification = new Notification();
        $notification->url = route("productExportRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname . ' vừa duyệt yêu cầu xuất hàng: <b>' . $this->code . '</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $this->created_by, messageFromNotification($notification));
        Redis::publish("ke_toan_only_" . $this->warehouse_id, $this->activity_message);
    }

    public function checkReturnComplete()
    {
        foreach ($this->products as $p) {
            if ($p->borrow_returned_qty != $p->base_exported_qty) return false;
        }
        return true;
    }

    public function getHasPromoAttribute()
    {
        foreach ($this->products as $p) {
            if ($p->promo_campaign_id) return true;
        }
        return false;
    }

    public function getHasComboAttribute()
    {
        return count($this->combo_campaigns);
    }

    public function getActivityMessageAttribute()
    {
        return json_encode([
            'id' => $this->id,
            'code' => $this->code,
            'requester' => $this->employee_create->fullname,
            'created_at' => parseDate($this->created_at, 'd/m/Y H:i:s'),
            'received_time' => $this->received_time,
            'approved_time' => $this->approved_time,
            'handled_time' => $this->handled_time,
            'diff' => diffInTime($this->received_time, $this->handled_time),
            'type_name' => 'Yêu cầu xuất hàng',
            'data_type' => 'export_request',
            'remove' => $this->status == 3
        ]);
    }

    public function getAcceptanceDeliveryTemplate($request)
    {
        $employee_create_info_company = $this->employee_create->info->company;
        $result = [];
        // base info
        $result['LOGO'] = $employee_create_info_company->logo;
        $result['HEADER'] = $employee_create_info_company->header;
        $result['DATE'] = date('d');
        $result['MONTH'] = date('m');
        $result['YEAR'] = date('Y');
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['SO_BBNT'] = $this->code;

        // Ben A
        $result['KHACH_HANG'] = $this->customer_type == 1 ? $this->getGaraName() : $this->customer_name;
        $result['KHACH_HANG_UP'] = $this->customer_name;
        $result['DIA_CHI'] = $result['DIA_CHI_KHACH_HANG'] = $this->invoice_export_address ?: $this->customer_address;
        $result['DIEN_THOAI'] = $result['DIEN_THOAI_KH'] = $this->customer_mobile;
        $result['EMAIL'] = $this->customer ? $this->customer->email : '........................';
        $result['DAI_DIEN_NGUOI_NHAN'] = $this->customer_contact_name ?: '........................';
        $result['CHUC_VU_DAI_DIEN_NGUOI_NHAN'] = $this->req_contract ? $this->req_contract->deputy_role : '........................';
        $result['DIEN_THOAI_DAI_DIEN_NGUOI_NHAN'] = $this->customer_contact_phone ?: $this->customer_mobile;
        $result['NGUOI_NHAN'] = $request->employee_receiver;
        $result['CHUC_VU_NGUOI_NHAN'] = $request->role_name;
        $result['DIEN_THOAI_NGUOI_NHAN'] = $request->telephone;
        // Ben B
        $result['CONG_TY'] = $employee_create_info_company->name;
        $result['DIA_CHI_CONG_TY'] = $employee_create_info_company->address;
        $result['SDT_CONG_TY'] = $result['DIEN_THOAI_CONG_TY'] = $employee_create_info_company->phone;
        $result['FAX_CONG_TY'] = $employee_create_info_company->fax;
        $result['DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->fullname;
        $result['SDT_DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->telephone;
        $result['NVKD'] = createHolder($this->employee_create->fullname, 40);
        $result['SDT_NVKD'] = $this->employee_create->info->telephone;
        $result['SO_HOP_DONG'] = $result['HOP_DONG'] = $this->parent ? $this->parent->code : '_____';
        $template_id = $request->get('template_id');

        $result['CHI_TIET_CO_GIA'] = $this->delivery_report_product_table;
        $result['CHI_TIET_KHONG_CO_GIA'] = $this->product_table_acceptance_report;
        $result['CHI_TIET_CO_GIA_CO_SERIAL'] = $this->product_table_acceptance_report_has_serial;
        $result['CHI_TIET_KHONG_CO_GIA_CO_SERIAL'] = $this->product_table_acceptance_report_has_serial;
        // $result['CHI_TIET_HOP_DONG'] = $this->delivery_report_commodity_table;

        $template = PrintTemplate::where('id', $template_id)->firstOrFail();
        $template = fillReport($template->template, $result);
        return clearNull($template);
    }

    // Chi tiết không có giá
    public function getProductTableAcceptanceReportAttribute()
    {
        $data = '';
        $products = $this->products()
            ->where('need_export', true)
            ->where('detail_type', ProductExportRequestDetail::HANG_HOA)
            ->get();
        foreach ($products as $index => $product) {
            $origin = $product->origin_name ?? Product::find($product->product_id)->origin->name;
            $data = $data . '<tr>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">'
            . $product->product_name . '<br>'
            . '<b>Mã hàng: </b>' . $product->code . '<br>'
            . '<b>Thương hiệu: </b>' . $product->brand_name . '<br>'
            . '<b>Xuất xứ: </b>' . $origin . '<br>'.
            '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product->model_name . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product->unit_name . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center"></td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    // Chi tiết không có giá có seri
    public function getProductTableAcceptanceReportHasSerialAttribute()
    {
        $data = '';
        $products = $this->products()
            ->where('need_export', true)
            ->where('detail_type', ProductExportRequestDetail::HANG_HOA)
            ->get();
        foreach ($products as $index => $product) {
            $origin = $product->origin_name ?? Product::find($product->product_id)->origin->name;
            $data = $data . '<tr>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">'
            . $product->product_name . '<br>'
            . '<b>Mã hàng: </b>' . $product->code . '<br>'
            . '<b>Thương hiệu: </b>' . $product->brand_name . '<br>'
            . '<b>Xuất xứ: </b>' . $origin . '<br>'.
            '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product->model_name . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product->unit_name . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center"></td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center"></td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Serial</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    // Chi tiết có giá
    public function getDeliveryReportProductTableAttribute()
    {

        $datas = self::getDataForShow($this->id);
        $products = $datas['products'];
        $data = '';
        $total_cost = 0;
        foreach ($products as $index => $product) {
            $pro = Product::find($product['product_id']);
            $origin = $product['origin_name'] ?? $pro->origin->name;
            $data = $data . '<tr>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">'
            . $product['product_name'] .'<br>'
            . '<b>Mã hàng: </b>' . $product['code'] . '<br>'
            . '<b>Thương hiệu: </b>' . $product['brand_name'] . '<br>'
            . '<b>Xuất xứ: </b>' . $origin . '<br>'
            . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product['model_name'] . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product['unit_name'] . '</td>';
            if ($datas['type'] == 99 || $datas['type'] == 7 || $datas['type'] == 12 ||  $datas['type'] == 5 ||  $datas['type'] == 6) {
                if ($product['need_export']) {
                    $total_cost += $product['total_amount'];
                }
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['qty']) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['price']) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['total_amount']) . '</td>';
            } else if ($datas['type'] == 11) {
                $type = $datas['contract']['type'] ?? 0;
                if ($type == 3) {
                    $price = $product['allocated_price'] ?? 0;
                } else {
                    $price = $product['price'] +  ($product['extra_price'] ? $product['extra_price'] : $product['value_extra']);
                }
                $total_amount = $product['qty'] * $price;
                if ($product['need_export']) {
                    $total_cost += $total_amount;
                }

                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['qty']) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($price) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_amount) . '</td>';
            } else if ($datas['type'] == 1 || $datas['type'] == 2 || $datas['type'] == 14 || $datas['type'] == 15 || $datas['type'] == 16 || $datas['type'] == 17) {
                if ($datas['type'] != 2 && $datas['type'] != 15) {
                    $type = $datas['contract']['type'] ?? 0;
                    if ($type == 3) {
                        $price = $product['allocated_price'] ?? 0;
                    } else {
                        $price = $product['price'] +  ($product['extra_price'] ? $product['extra_price'] : $product['value_extra']);
                    }
                    $total_amount = $product['qty'] * $price;
                    if ($product['need_export']) {
                        $total_cost += $total_amount;
                    }
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['qty']) . '</td>';
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($price) . '</td>';
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_amount) . '</td>';
                } else {
                    if ($product['need_export']) {
                        $total_cost += $product['total_amount'];
                    }
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['qty']) . '</td>';
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['price']) . '</td>';
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['total_amount']) . '</td>';
                }
            } else {
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['qty']) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['price']) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['total_amount']) . '</td>';
            }
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center"></td>';
            $data = $data . '</tr>';
        }


        $footer = '';
        $discount = 0;
        if ($datas['type'] == 99 || $datas['type'] == 7 || $datas['type'] == 12 ||  $datas['type'] == 5 ||  $datas['type'] == 6) {

            // $footer .= '<tr>
            //     <td></td>
            //     <td colspan="6" style="text-align: left"><b>Tổng cộng chưa VAT</b></td>
            //     <td style="text-align: right">' . formatCurrency($total_cost) . '</td>
		    // </tr>';
            $footer .= '<tr>
				<td></td>
				<td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng thanh toán</b></td>
				<td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost) . '</td>
			</tr>';
            $footer .= '<tr>
                    <td></td>
                    <td colspan="7" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Bằng chữ:</b> ' . ucfirst(convertNumberToWords($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100)) . ' đồng</td>
                </tr>';

        } else if ($datas['type'] == 11) {
            $footer .= '<tr>
			    <td></td>
                <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng chưa VAT</b></td>
                <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost) . '</td>
		    </tr>';
            if ($datas['service_contract'] ?? '') {
                $discount = ($total_cost * $datas['service_contract']['sale_invoice']) / $datas['service_contract']['cost_after_commission'];
            }
            if ($discount > 0) {
                $footer .= '<tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Giảm giá</b></td>
                    <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($discount) . '</td>
                </tr>';

                $footer .= '<tr>
                        <td></td>
                        <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng sau giảm giá</b></td>
                        <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost - $discount) . '</td>
                    </tr>';
            }

            if (floatval($datas['vat_percent']) > 0) {
                $footer .= '<tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Thuế VAT (' . formatCurrency($datas['vat_percent']) . '%)</b></td>
                    <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency(($total_cost - $discount) * $datas['vat_percent'] / 100) . '</td>
                </tr>';
            }

            if (floatval($datas['vat_percent']) > 0 || floatval($discount) > 0) {
                $footer .= '<tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng thanh toán</b></td>
                    <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100) . '</td>
                </tr>';
            }

            $footer .= '<tr>
                <td></td>
                <td colspan="7" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Bằng chữ:</b> ' . ucfirst(convertNumberToWords($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100)) . ' đồng</td>
            </tr>';


        } else if ($datas['type'] == 1 || $datas['type'] == 2 || $datas['type'] == 14 || $datas['type'] == 15 || $datas['type'] == 16 || $datas['type'] == 17) {
            $footer .= '<tr>
                <td></td>
                <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng chưa VAT</b></td>
                <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost) . '</td>
            </tr>';
            if (($datas['contract'] ?? '') && ($datas['contract']['sale_invoice'] ?? '') && ($datas['type'] != 2 && $datas['type'] != 15) && ($datas['type'] != 17)) {
                $discount = ($total_cost * ($datas['contract']['sale_invoice'] ?? 0)) / $datas['contract']['cost_after_commission'];
                if ($discount > 0) {
                    $footer .= '<tr>
                            <td></td>
                            <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Giảm giá</b></td>
                            <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($discount) . '</td>
                        </tr>';
                    $footer .= '<tr>
                            <td></td>
                            <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng sau giảm giá</b></td>
                            <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost - $discount) . '</td>
                        </tr>';
                }
            }

            if (floatval($datas['vat_percent']) > 0 && ($datas['type'] != 2 && $datas['type'] != 15)) {
                $footer .= '<tr>
                        <td></td>
                        <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Thuế VAT (' . formatCurrency($datas['vat_percent']) . '%)</b></td>
                        <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency(($total_cost - $discount) * $datas['vat_percent'] / 100) . '</td>
                    </tr>';
                $footer .= '<tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng thanh toán</b></td>
                    <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100) . '</td>
                </tr>';
            } else {
                if ($discount > 0) {
                    $footer .= '<tr>
                            <td></td>
                            <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng thanh toán</b></td>
                            <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost - $discount) . '</td>
                        </tr>';
                }
            }
            $footer .= '<tr>
                <td></td>
                <td colspan="7" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Bằng chữ:</b> ' . ucfirst(convertNumberToWords($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100)) . ' đồng</td>
            </tr>';

        } else {
            $footer .= '<tr>
			    <td></td>
                <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng thanh toán</b></td>
                <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost) . '</td>
		    </tr>';
            $footer .= '<tr>
                    <td></td>
                    <td colspan="7" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Bằng chữ:</b> ' . ucfirst(convertNumberToWords($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100)) . ' đồng</td>
                </tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>SL</b></td>
					<td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Đơn giá</b></td>
					<td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Thành tiền</b></td>
					<td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data . $footer .
            '</tbody>
        </table>';
        return $result;
    }

    // Chi tiết có giá có serial
    public function getDeliveryReportProductTableHasSerialAttribute()
    {

        $datas = self::getDataForShow($this->id);
        $products = $datas['products'];
        $data = '';
        $total_cost = 0;
        foreach ($products as $index => $product) {
            $origin = $product['origin_name'] ?? Product::find($product['product_id'])->origin->name;
            $data = $data . '<tr>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">'
            . $product['product_name'] .'<br>'
            . '<b>Mã hàng: </b>' . $product['code'] . '<br>'
            . '<b>Thương hiệu: </b>' . $product['brand_name'] . '<br>'
            . '<b>Xuất xứ: </b>' . $origin . '<br>'
            . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product['model_name'] . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product['unit_name'] . '</td>';
            if ($datas['type'] == 99 || $datas['type'] == 7 || $datas['type'] == 12 ||  $datas['type'] == 5 ||  $datas['type'] == 6) {
                if ($product['need_export']) {
                    $total_cost += $product['total_amount'];
                }
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['qty']) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['price']) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['total_amount']) . '</td>';
            } else if ($datas['type'] == 11) {
                $type = $datas['contract']['type'] ?? 0;
                if ($type == 3) {
                    $price = $product['allocated_price'] ?? 0;
                } else {
                    $price = $product['price'] +  ($product['extra_price'] ? $product['extra_price'] : $product['value_extra']);
                }
                $total_amount = $product['qty'] * $price;
                if ($product['need_export']) {
                    $total_cost += $total_amount;
                }

                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['qty']) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($price) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_amount) . '</td>';
            } else if ($datas['type'] == 1 || $datas['type'] == 2 || $datas['type'] == 14 || $datas['type'] == 15 || $datas['type'] == 16 || $datas['type'] == 17) {
                if ($datas['type'] != 2 && $datas['type'] != 15) {
                    $type = $datas['contract']['type'] ?? 0;
                    if ($type == 3) {
                        $price = $product['allocated_price'] ?? 0;
                    } else {
                        $price = $product['price'] +  ($product['extra_price'] ? $product['extra_price'] : $product['value_extra']);
                    }
                    $total_amount = $product['qty'] * $price;
                    if ($product['need_export']) {
                        $total_cost += $total_amount;
                    }
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['qty']) . '</td>';
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($price) . '</td>';
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_amount) . '</td>';
                } else {
                    if ($product['need_export']) {
                        $total_cost += $product['total_amount'];
                    }
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['qty']) . '</td>';
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['price']) . '</td>';
                    $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['total_amount']) . '</td>';
                }
            } else {
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['qty']) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['price']) . '</td>';
                $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['total_amount']) . '</td>';
            }
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center"></td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center"></td>';
            $data = $data . '</tr>';
        }


        $footer = '';
        $discount = 0;
        if ($datas['type'] == 99 || $datas['type'] == 7 || $datas['type'] == 12 ||  $datas['type'] == 5 ||  $datas['type'] == 6) {

            // $footer .= '<tr>
            //     <td></td>
            //     <td colspan="6" style="text-align: left"><b>Tổng cộng chưa VAT</b></td>
            //     <td style="text-align: right">' . formatCurrency($total_cost) . '</td>
		    // </tr>';
            $footer .= '<tr>
				<td></td>
				<td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng thanh toán</b></td>
				<td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost) . '</td>
			</tr>';
            $footer .= '<tr>
                    <td></td>
                    <td colspan="8" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Bằng chữ:</b> ' . ucfirst(convertNumberToWords($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100)) . ' đồng</td>
                </tr>';

        } else if ($datas['type'] == 11) {
            $footer .= '<tr>
			    <td></td>
                <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng chưa VAT</b></td>
                <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost) . '</td>
		    </tr>';
            if ($datas['service_contract'] ?? '') {
                $discount = ($total_cost * $datas['service_contract']['sale_invoice']) / $datas['service_contract']['cost_after_commission'];
            }
            if ($discount > 0) {
                $footer .= '<tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Giảm giá</b></td>
                    <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($discount) . '</td>
                </tr>';

                $footer .= '<tr>
                        <td></td>
                        <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng sau giảm giá</b></td>
                        <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost - $discount) . '</td>
                    </tr>';
            }

            if (floatval($datas['vat_percent']) > 0) {
                $footer .= '<tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Thuế VAT (' . formatCurrency($datas['vat_percent']) . '%)</b></td>
                    <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency(($total_cost - $discount) * $datas['vat_percent'] / 100) . '</td>
                </tr>';
            }

            if (floatval($datas['vat_percent']) > 0 || floatval($discount) > 0) {
                $footer .= '<tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng thanh toán</b></td>
                    <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100) . '</td>
                </tr>';
            }

            $footer .= '<tr>
                <td></td>
                <td colspan="8" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Bằng chữ:</b> ' . ucfirst(convertNumberToWords($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100)) . ' đồng</td>
            </tr>';


        } else if ($datas['type'] == 1 || $datas['type'] == 2 || $datas['type'] == 14 || $datas['type'] == 15 || $datas['type'] == 16 || $datas['type'] == 17) {
            $footer .= '<tr>
                <td></td>
                <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng chưa VAT</b></td>
                <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost) . '</td>
            </tr>';
            if (($datas['contract'] ?? '') && ($datas['contract']['sale_invoice'] ?? '') && ($datas['type'] != 2 && $datas['type'] != 15) && ($datas['type'] != 17)) {
                $discount = ($total_cost * ($datas['contract']['sale_invoice'] ?? 0)) / $datas['contract']['cost_after_commission'];
                if ($discount > 0) {
                    $footer .= '<tr>
                            <td></td>
                            <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Giảm giá</b></td>
                            <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($discount) . '</td>
                        </tr>';
                    $footer .= '<tr>
                            <td></td>
                            <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng sau giảm giá</b></td>
                            <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost - $discount) . '</td>
                        </tr>';
                }
            }

            if (floatval($datas['vat_percent']) > 0 && ($datas['type'] != 2 && $datas['type'] != 15)) {
                $footer .= '<tr>
                        <td></td>
                        <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Thuế VAT (' . formatCurrency($datas['vat_percent']) . '%)</b></td>
                        <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency(($total_cost - $discount) * $datas['vat_percent'] / 100) . '</td>
                    </tr>';
                $footer .= '<tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng thanh toán</b></td>
                    <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100) . '</td>
                </tr>';
            } else {
                if ($discount > 0) {
                    $footer .= '<tr>
                            <td></td>
                            <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng thanh toán</b></td>
                            <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost - $discount) . '</td>
                        </tr>';
                }
            }
            $footer .= '<tr>
                <td></td>
                <td colspan="8" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Bằng chữ:</b> ' . ucfirst(convertNumberToWords($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100)) . ' đồng</td>
            </tr>';

        } else {
            $footer .= '<tr>
			    <td></td>
                <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng thanh toán</b></td>
                <td colspan="5" style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($total_cost) . '</td>
		    </tr>';
            $footer .= '<tr>
                    <td></td>
                    <td colspan="8" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Bằng chữ:</b> ' . ucfirst(convertNumberToWords($total_cost - $discount + ($total_cost - $discount) * $datas['vat_percent'] / 100)) . ' đồng</td>
                </tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>SL</b></td>
					<td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Đơn giá</b></td>
					<td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Thành tiền</b></td>
					<td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Serial</b></td>
					<td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data . $footer .
            '</tbody>
        </table>';
        return $result;
    }

    // public function getDeliveryReportCommodityTableAttribute()
    // {
    //     $data = '';
    //     $products = $this->products()
    //         ->where('need_export', true)
    //         ->where('detail_type', ProductExportRequestDetail::HANG_HOA)
    //         ->get();
    //     $total_cost = 0;
    //     foreach ($products as $index => $product) {
    //         $total_cost += ($product->total_amount + $product->extra_cost);
    //         $data = $data . '<tr>';
    //         $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
    //         $data = $data . '<td>' . $product->product_name . '</td>';
    //         $data = $data . '<td>' . $product->model_name . '</td>';
    //         $data = $data . '<td>' . $product->brand_name . '</td>';
    //         $data = $data . '<td>' . $product->unit_name . '</td>';
    //         $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
    //         $data = $data . '<td>' . $product->note . '</td>';
    //         $data = $data . '</tr>';
    //     }
    //     return '<table style="width: 100%;">
    //         <thead>
    //             <tr>
    //                 <td style="text-align: center"><b>STT</b></td>
    //                 <td style="text-align: center"><b>Tên hàng hóa</b></td>
    //                 <td style="text-align: center"><b>Model</b></td>
    //                 <td style="text-align: center"><b>Thương hiệu</b></td>
    //                 <td style="text-align: center"><b>ĐV</b></td>
    //                 <td style="text-align: center"><b>SL</b></td>
	// 				<td style="text-align: center"><b>Ghi chú</b></td>
    //             </tr>
    //         </thead>
    //         <tbody>'
    //         . $data .
    //         '</tbody>
    //     </table>';
    // }

    public function getGaraName()
    {
        if ($this->customer->gara_name) {
            return $this->customer->gara_name;
        }
        return $this->customer->fullname;
    }

    public static function sumDetailReportDetailData($request) {
        $borrow_sell_query = BorrowSellRequestProduct::query()
            ->leftJoin('borrow_sell_requests', 'borrow_sell_request_products.parent_id', 'borrow_sell_requests.id')
            ->leftJoin('products', 'borrow_sell_request_products.product_id', 'products.id')
            ->leftJoin('groups', 'products.group_id', 'groups.id')
            ->leftJoin('product_models', 'products.model_id', 'product_models.id')
            ->leftJoin('brands', 'products.brand_id', 'brands.id')
            ->leftJoin('product_suppliers', 'products.id', 'product_suppliers.product_id')
            ->leftJoin('suppliers', 'product_suppliers.supplier_id', 'suppliers.id')
            ->select('groups.name as group_name',
                'borrow_sell_request_products.approved_qty as exported_qty',
                'groups.id as group_id',
                'borrow_sell_requests.customer_id as customer_id',
                'products.name as product_name',
                'product_models.name as model_name',
                'suppliers.fullname as supplier_name',
                'brands.name as brand_name'
            )
            ->where('qty', '>', 0);

        $product_export_requests_query = ProductExportRequestDetail::query()
            ->leftJoin('product_export_requests', 'product_export_request_details.parent_id', 'product_export_requests.id')
            ->leftJoin('customers', 'product_export_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'product_export_request_details.product_id', 'products.id')
            ->leftJoin('groups', 'products.group_id', 'groups.id')
            ->leftJoin('product_models', 'products.model_id', 'product_models.id')
            ->leftJoin('brands', 'products.brand_id', 'brands.id')
            ->leftJoin('product_suppliers', 'products.id', 'product_suppliers.product_id')
            ->leftJoin('suppliers', 'product_suppliers.supplier_id', 'suppliers.id')
            ->join('warehouse_export_requests', 'product_export_requests.id', 'warehouse_export_requests.product_export_request_id')
            ->join('warehouse_exports', 'warehouse_export_requests.id', 'warehouse_exports.warehouse_export_request_id')
            ->join('product_exports', 'warehouse_exports.id', 'product_exports.warehouse_export_id')
            ->select('groups.name as group_name',
                'product_export_request_details.exported_qty as exported_qty',
                'groups.id as group_id',
                'product_export_requests.customer_id as customer_id',
                'products.name as product_name',
                'product_models.name as model_name',
                'suppliers.fullname as supplier_name',
                'brands.name as brand_name'
            )
            ->where(['need_export' => true, 'detail_type' => ProductExportRequestDetail::HANG_HOA])
            ->whereHas('parent', function ($query) {
                $query->where('product_export_requests.status', 5)
                    ->whereIn('product_export_requests.type', [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_BAN_DICH_VU, self::XUAT_BAN_DU_AN]);
            });
        $equipment_old = EquipmentOld::query()
                                ->leftJoin('products', 'equipments_old.product_id', 'products.id')
                                ->leftJoin('groups', 'products.group_id', 'groups.id')
                                ->leftJoin('product_models', 'products.model_id', 'product_models.id')
                                ->leftJoin('brands', 'products.brand_id', 'brands.id')
                                ->leftJoin('product_suppliers', 'products.id', 'product_suppliers.product_id')
                                ->leftJoin('suppliers', 'product_suppliers.supplier_id', 'suppliers.id')
                                ->select('groups.name as group_name',
                                    'equipments_old.qty as exported_qty',
                                    'groups.id as group_id',
                                    'equipments_old.customer_id as customer_id',
                                    'products.name as product_name',
                                    'product_models.name as model_name',
                                    'suppliers.fullname as supplier_name',
                                    'brands.name as brand_name'
                                );
        $externalEquipments = ExternalEquipment::query()
                                        ->leftJoin('products', 'external_equipments.product_id', 'products.id')
                                        ->leftJoin('groups', 'products.group_id', 'groups.id')
                                        ->leftJoin('product_models', 'products.model_id', 'product_models.id')
                                        ->leftJoin('brands', 'products.brand_id', 'brands.id')
                                        ->leftJoin('product_suppliers', 'products.id', 'product_suppliers.product_id')
                                        ->leftJoin('suppliers', 'product_suppliers.supplier_id', 'suppliers.id')
                                        ->select('groups.name as group_name',
                                            'external_equipments.qty as exported_qty',
                                            'groups.id as group_id',
                                            'external_equipments.customer_id as customer_id',
                                            'products.name as product_name',
                                            'product_models.name as model_name',
                                            'suppliers.fullname as supplier_name',
                                            'brands.name as brand_name'
                                        );
        if (!empty($request->customer)) {
            $product_export_requests_query->where('product_export_requests.customer_id', $request->customer);
            $borrow_sell_query->where('borrow_sell_requests.customer_id', $request->customer);
            $equipment_old->where('equipments_old.customer_id', $request->customer);
            $externalEquipments->where('external_equipments.customer_id', $request->customer);
        }

        $all = $product_export_requests_query->unionAll($borrow_sell_query)
                                            ->unionAll($equipment_old)
                                            ->unionAll($externalEquipments);

        $query = DB::query()->fromSub($all, 'p_pn')
                        ->select('group_name', 'group_id','exported_qty',
                        'customer_id', 'product_name', 'model_name', 'supplier_name', 'brand_name')
                        ->orderBy('group_id', 'ASC');
        // $query = $query->paginate($request->per_page, '', 'page', $request->current_page);
        return $query;
    }

    public static function sumReportDetailData($request) {
        $borrow_sell_query = BorrowSellRequestProduct::query()
            ->leftJoin('borrow_sell_requests', 'borrow_sell_request_products.parent_id', 'borrow_sell_requests.id')
            ->leftJoin('products', 'borrow_sell_request_products.product_id', 'products.id')
            ->leftJoin('groups', 'products.group_id', 'groups.id')
            ->select('groups.name as group_name',
                'borrow_sell_request_products.approved_qty as exported_qty',
                'groups.id as group_id',
                'borrow_sell_requests.customer_id as customer_id'
            )
            ->where('qty', '>', 0);

        $product_export_requests_query = ProductExportRequestDetail::query()
            ->leftJoin('product_export_requests', 'product_export_request_details.parent_id', 'product_export_requests.id')
            ->leftJoin('customers', 'product_export_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'product_export_request_details.product_id', 'products.id')
            ->leftJoin('groups', 'products.group_id', 'groups.id')
            ->join('warehouse_export_requests', 'product_export_requests.id', 'warehouse_export_requests.product_export_request_id')
            ->join('warehouse_exports', 'warehouse_export_requests.id', 'warehouse_exports.warehouse_export_request_id')
            ->join('product_exports', 'warehouse_exports.id', 'product_exports.warehouse_export_id')
            ->select('groups.name as group_name',
                'groups.id as group_id',
                'product_export_request_details.exported_qty as exported_qty',
                'product_export_requests.customer_id as customer_id'
            )
            ->where(['need_export' => true, 'detail_type' => ProductExportRequestDetail::HANG_HOA])
            ->whereHas('parent', function ($query) {
                $query->where('product_export_requests.status', 5)
                    ->whereIn('product_export_requests.type', [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_BAN_DICH_VU, self::XUAT_BAN_DU_AN]);
            });
        $equipment_old = EquipmentOld::query()
                                ->leftJoin('products', 'equipments_old.product_id', 'products.id')
                                ->leftJoin('groups', 'products.group_id', 'groups.id')
                                ->select('groups.name as group_name',
                                    'groups.id as group_id',
                                    'equipments_old.qty as exported_qty',
                                    'equipments_old.customer_id as customer_id'
                                );
        $externalEquipments = ExternalEquipment::query()
                                        ->leftJoin('products', 'external_equipments.product_id', 'products.id')
                                        ->leftJoin('groups', 'products.group_id', 'groups.id')
                                        ->select('groups.name as group_name',
                                            'groups.id as group_id',
                                            'external_equipments.qty as exported_qty',
                                            'external_equipments.customer_id as customer_id'
                                        );
        if (!empty($request->customer)) {
            $product_export_requests_query->where('product_export_requests.customer_id', $request->customer);
            $borrow_sell_query->where('borrow_sell_requests.customer_id', $request->customer);
            $equipment_old->where('equipments_old.customer_id', $request->customer);
            $externalEquipments->where('external_equipments.customer_id', $request->customer);
        }

        $all = $product_export_requests_query->unionAll($borrow_sell_query)
                                            ->unionAll($equipment_old)
                                            ->unionAll($externalEquipments);

        $query = DB::query()->fromSub($all, 'p_pn')
                        ->select('group_name', 'group_id',
                                DB::raw('SUM(exported_qty) as exported_qtys'))
                        ->groupBy(['group_id']);
        // $query = $query->paginate($request->per_page, '', 'page', $request->current_page);
        return $query->get();
    }

    public static function getReportDetailData($request, $product_types = null)
    {
        $borrow_sell_query = \DB::table('borrow_sell_request_products')
            ->leftJoin('borrow_sell_requests', 'borrow_sell_request_products.parent_id', 'borrow_sell_requests.id')
            ->leftJoin('customers', 'borrow_sell_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'borrow_sell_request_products.product_id', 'products.id')
            ->leftJoin('handover_acceptance_records', function ($join) {
                $join->on('handover_acceptance_records.contractable_id', '=','borrow_sell_requests.contractable_id');
                $join->on('handover_acceptance_records.contractable_type', '=','borrow_sell_requests.contractable_type');
            })
            ->join('borrow_sells', 'borrow_sell_requests.id', 'borrow_sells.borrow_sell_request_id')
            ->select('borrow_sell_request_products.id',
                'borrow_sell_requests.code as parent_code',
                'handover_acceptance_records.code as handover_acceptance_record_code',
                'handover_acceptance_records.date as handover_acceptance_record_date',
                'borrow_sell_request_products.parent_id',
                'products.product_type as product_type',
                'products.id as product_id',
                'borrow_sell_request_products.product_name',
                'borrow_sell_request_products.code as product_code',
//                'borrow_sell_request_products.approved_qty as exported_qty',
                DB::raw("SUM(borrow_sell_request_products.approved_qty) as exported_qty"),
                'borrow_sell_requests.customer_name',
                'borrow_sell_requests.customer_type',
                'borrow_sell_requests.customer_mobile',
                'borrow_sell_requests.delivery_place',
                'borrow_sell_requests.customer_contact_name',
                'borrow_sell_requests.customer_contact_phone',
                'borrow_sell_requests.customer_id as customer_id',
                'borrow_sell_request_products.brand_id as brand_id',
                'borrow_sell_request_products.brand_name as brand_name',
                'borrow_sell_request_products.model_id as model_id',
                'borrow_sell_request_products.model_name as model_name',
                DB::raw('"borrow" as type'),
                'borrow_sells.created_at as approved_time'
            )
            ->where('qty', '>', 0)
            ->groupBy('product_id', 'customer_id');

        $product_export_request_ids = ProductExportRequest::where('status', 5)
                    ->whereIn('type', [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_BAN_DICH_VU, self::XUAT_BAN_DU_AN, self::XUAT_BAN_HD_HANG, self::XUAT_BD_SC])->pluck('id')->toArray();

        $product_export_requests_query = \DB::table('product_export_request_details')
            ->leftJoin('product_export_requests', 'product_export_request_details.parent_id', 'product_export_requests.id')
            ->leftJoin('customers', 'product_export_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'product_export_request_details.product_id', 'products.id')
            ->leftJoin('handover_acceptance_records as hand_1', function ($join) {
                $join->on('hand_1.contractable_id', '=', 'product_export_requests.contract_id');
                $join->on('hand_1.contractable_type', '=', DB::raw("'App\Contract'"));
            })
            ->leftJoin('handover_acceptance_records as hand_2', function ($join) {
                $join->on('hand_2.contractable_id', '=', 'product_export_requests.firm_contract_id');
                $join->on('hand_2.contractable_type', '=', DB::raw("'App\Model\Sale\Firm\Contract\FirmContract'"));
            })
            ->join('warehouse_export_requests', 'product_export_requests.id', 'warehouse_export_requests.product_export_request_id')
            ->join('warehouse_exports', 'warehouse_export_requests.id', 'warehouse_exports.warehouse_export_request_id')
            ->join('product_exports', 'warehouse_exports.id', 'product_exports.warehouse_export_id')
            ->select('product_export_request_details.id',
                'product_export_requests.code as parent_code',
                DB::raw("COALESCE(hand_1.code,hand_2.code) as handover_acceptance_record_code"),
                DB::raw("COALESCE(hand_1.date,hand_2.date) as handover_acceptance_record_date"),
                'product_export_request_details.parent_id',
                'products.product_type as product_type',
                'products.id as product_id',
                'product_export_request_details.product_name',
                'product_export_request_details.code as product_code',
//                'product_export_request_details.exported_qty',
                DB::raw("SUM(product_export_request_details.exported_qty) as exported_qty"),
                'product_export_requests.customer_name',
                'product_export_requests.customer_type',
                'product_export_requests.customer_mobile',
                'product_export_requests.delivery_place',
                'product_export_requests.customer_contact_name',
                'product_export_requests.customer_contact_phone',
                'product_export_requests.customer_id as customer_id',
                'product_export_request_details.brand_id as brand_id',
                'product_export_request_details.brand_name as brand_name',
                'product_export_request_details.model_id as model_id',
                'product_export_request_details.model_name as model_name',
                DB::raw('"product_export" as type'),
                'product_exports.approved_time as approved_time'
            )
            ->where(['need_export' => true, 'detail_type' => ProductExportRequestDetail::HANG_HOA])
            ->whereIn('product_export_request_details.parent_id', $product_export_request_ids)
            // ->whereHas('parent', function ($query) {
            //     $query->where('product_export_requests.status', 5)
            //         ->whereIn('product_export_requests.type', [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_BAN_DICH_VU, self::XUAT_BAN_DU_AN, self::XUAT_BAN_HD_HANG, self::XUAT_BD_SC]);
            // })
            ->groupBy('product_id', 'customer_id');

        if (!empty($request->code)) {
            $product_export_requests_query->where('product_export_requests.code', 'like', '%' . $request->code . '%');
            $borrow_sell_query->where('borrow_sell_requests.code', 'like', '%' . $request->code . '%');
        }

        if($product_types) {
            $product_export_requests_query->whereIn('products.product_type', $product_types);
            $borrow_sell_query->whereIn('products.product_type', $product_types);
        }

        if (!empty($request->product_name)) {
            $product_export_requests_query->where(function ($q) use ($request) {
                $q->where('product_export_request_details.product_name', 'like', '%' . $request->product_name . '%')
                    ->orWhere('product_export_request_details.code', 'like', '%' . $request->product_name . '%')
                    ->orWhere('product_export_request_details.model_name', 'like', '%' . $request->product_name . '%');
            });

            $borrow_sell_query->where(function ($q) use ($request) {
                $q->where('borrow_sell_request_products.product_name', 'like', '%' . $request->product_name . '%')
                    ->orWhere('borrow_sell_request_products.code', 'like', '%' . $request->product_name . '%')
                    ->orWhere('borrow_sell_request_products.model_name', 'like', '%' . $request->product_name . '%');
            });
        }

        if (!empty($request->product_type)) {
            $product_export_requests_query->where('products.product_type', $request->product_type);
            $borrow_sell_query->where('products.product_type', $request->product_type);
        }

        if (!empty($request->customer)) {
            $product_export_requests_query->where('product_export_requests.customer_id', $request->customer);
            $borrow_sell_query->where('borrow_sell_requests.customer_id', $request->customer);
        }

        if (!empty($request->customer_id)) {
            $product_export_requests_query->having('product_export_requests.customer_id', $request->customer_id);
            $borrow_sell_query->having('borrow_sell_requests.customer_id', $request->customer_id);

        }

        if (@$request['customer_id']){
            $product_export_requests_query->where('product_export_requests.customer_id', $request['customer_id']);
            $borrow_sell_query->where('borrow_sell_requests.customer_id', $request['customer_id']);
        }


        if (!empty($request->province)) {
            $product_export_requests_query->where('customers.province_id', $request->province);
            $borrow_sell_query->where('customers.province_id', $request->province);
        }

        if (!empty($request->customer_group)) {
            $product_export_requests_query->where('customers.customer_group_id', $request->customer_group);
            $borrow_sell_query->where('customers.customer_group_id', $request->customer_group);
        }

        if (!empty($request->phone)) {
            $product_export_requests_query->where(function ($q) use ($request) {
                $q->where('product_export_requests.customer_contact_phone', 'like', '%' . $request->phone . '%')
                    ->orWhere('product_export_requests.customer_mobile', 'like', '%' . $request->phone . '%');
            });

            $borrow_sell_query->where(function ($q) use ($request) {
                $q->where('borrow_sell_requests.customer_contact_phone', 'like', '%' . $request->phone . '%')
                    ->orWhere('borrow_sell_requests.customer_mobile', 'like', '%' . $request->phone . '%');
            });
        }

        if (!empty($request->startDate)) {
            $product_export_requests_query->where('product_exports.approved_time', '>=', $request->startDate);
            $borrow_sell_query->where('borrow_sells.updated_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $product_export_requests_query->where('product_exports.approved_time', '<=', addDay($request->endDate));
            $borrow_sell_query->where('borrow_sells.updated_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->exported_qty) && $request->exported_qty) {
            $borrow_sell_query->where('borrow_sell_request_products.approved_qty','>', 0);
            $product_export_requests_query->where('product_export_request_details.exported_qty','>', 0);
        }
        $query = $product_export_requests_query->unionAll($borrow_sell_query);

        if (!empty($request->sortByApprovedTime) && $request->sortByApprovedTime) {
            $query->orderBy('approved_time', 'desc');
        }

        return $query;
    }

    public static function getReportDetailData2($request, $product_type = null, $permissions = [], $user = null)
    {
        $user = isset($user) ? $user : auth()->user();
        $borrow_sell_query = BorrowSellRequestProduct::query()
            ->leftJoin('borrow_sell_requests', 'borrow_sell_request_products.parent_id', 'borrow_sell_requests.id')
            ->leftJoin('customers', 'borrow_sell_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'borrow_sell_request_products.product_id', 'products.id')
            ->join('borrow_sells', 'borrow_sell_requests.id', 'borrow_sells.borrow_sell_request_id')
            ->leftJoin('firm_contracts', function ($join) use ($request) {
                $join->on('borrow_sell_requests.contractable_id', '=', 'firm_contracts.id')
                        ->where('borrow_sell_requests.contractable_type', '=', FirmContract::class);
            })
            ->leftJoin('wr_service_contracts', function ($join) use ($request) {
                $join->on('borrow_sell_requests.contractable_id', '=', 'wr_service_contracts.id')
                        ->where('borrow_sell_requests.contractable_type', '=', WrServiceContract::class);
            })
            ->select('borrow_sell_request_products.id',
                'borrow_sell_requests.code as parent_code',
                'borrow_sell_request_products.parent_id',
                'products.product_type as product_type',
                'products.id as product_id',
                'borrow_sell_request_products.product_name',
                'borrow_sell_request_products.code as product_code',
                'borrow_sell_request_products.approved_qty as exported_qty',
                'borrow_sell_requests.customer_name',
                'borrow_sell_requests.customer_type',
                'borrow_sell_requests.customer_mobile',
                'borrow_sell_requests.delivery_place',
                'borrow_sell_requests.customer_contact_name',
                'borrow_sell_requests.customer_contact_phone',
                'borrow_sell_requests.customer_id as customer_id',
                'borrow_sell_request_products.brand_id as brand_id',
                'borrow_sell_request_products.brand_name as brand_name',
                'borrow_sell_request_products.model_id as model_id',
                'borrow_sell_request_products.model_name as model_name',
                DB::raw('"borrow" as type'),
                'borrow_sells.updated_at as approved_time',
                DB::raw('COALESCE(firm_contracts.id, wr_service_contracts.id) as contract_id'),
                DB::raw('COALESCE(firm_contracts.code, wr_service_contracts.code) as contract_code'),
                'borrow_sell_requests.contractable_type as contract_type',
                DB::raw('COALESCE(firm_contracts.created_by, wr_service_contracts.created_by) as contract_created_by')
            )
            ->where('borrow_sell_request_products.qty', '>', 0);

        $product_export_requests_query = ProductExportRequestDetail::query()
            ->leftJoin('product_export_requests', 'product_export_request_details.parent_id', '=','product_export_requests.id')
            ->leftJoin('customers', 'product_export_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'product_export_request_details.product_id', 'products.id')
            // ->join('warehouse_export_requests', 'product_export_requests.id', 'warehouse_export_requests.product_export_request_id')
            // ->join('warehouse_exports', 'warehouse_export_requests.id', 'warehouse_exports.warehouse_export_request_id')
            ->join('product_exports', 'product_export_requests.id', 'product_exports.product_export_request_id')
            ->leftJoin('firm_contracts', function ($join) use ($request) {
                $join->on('product_export_requests.firm_contract_id', '=', 'firm_contracts.id');
            })
            ->leftJoin('wr_service_contracts', function ($join) use ($request) {
                $join->on('product_export_requests.wr_service_contract_id', '=', 'wr_service_contracts.id');
            })
            ->select('product_export_request_details.id',
                'product_export_requests.code as parent_code',
                'product_export_request_details.parent_id',
                'products.product_type as product_type',
                'products.id as product_id',
                'product_export_request_details.product_name',
                'product_export_request_details.code as product_code',
                'product_export_request_details.exported_qty',
                'product_export_requests.customer_name',
                'product_export_requests.customer_type',
                'product_export_requests.customer_mobile',
                'product_export_requests.delivery_place',
                'product_export_requests.customer_contact_name',
                'product_export_requests.customer_contact_phone',
                'product_export_requests.customer_id as customer_id',
                'product_export_request_details.brand_id as brand_id',
                'product_export_request_details.brand_name as brand_name',
                'product_export_request_details.model_id as model_id',
                'product_export_request_details.model_name as model_name',
                DB::raw('"product_export" as type'),
                'product_exports.approved_time as approved_time',
                DB::raw('COALESCE(firm_contracts.id, wr_service_contracts.id) as contract_id'),
                DB::raw('COALESCE(firm_contracts.code, wr_service_contracts.code) as contract_code'),
                DB::raw("CASE
                    WHEN product_export_requests.firm_contract_id IS NOT NULL THEN 'firm_contract'
                    WHEN product_export_requests.wr_service_contract_id IS NOT NULL THEN 'wr_service_contract'
                    ELSE ''
                END as contract_type"),
                DB::raw('COALESCE(firm_contracts.created_by, wr_service_contracts.created_by) as contract_created_by')
            )
            ->where(['need_export' => true, 'detail_type' => ProductExportRequestDetail::HANG_HOA])
            // ->whereHas('parent', function ($query) {
                ->where('product_export_requests.status', 5)
                    ->whereIn('product_export_requests.type', [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_BAN_DICH_VU, self::XUAT_BAN_DU_AN, self::XUAT_BAN_HD_HANG, self::XUAT_BD_SC]);
            // });

        if (!empty($permissions)) {
            if ($permissions['is_all_company']) {
            } else if ($permissions['is_company']) {
                $firm_contract_members = Company::getMembers($user->info->company_id);
                $borrow_sell_query->where(function ($query) use ($firm_contract_members) {
                    $query->whereIn('firm_contracts.created_by', $firm_contract_members)
                        ->orWhereIn('wr_service_contracts.created_by', $firm_contract_members);
                });

                $product_export_requests_query->where(function ($query) use ($firm_contract_members) {
                    $query->whereIn('firm_contracts.created_by', $firm_contract_members)
                        ->orWhereIn('wr_service_contracts.created_by', $firm_contract_members);
                });
            }
        }

        if (!empty($request->code)) {
            $product_export_requests_query->where('product_export_requests.code', 'like', '%' . $request->code . '%');
            $borrow_sell_query->where('borrow_sell_requests.code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->contract_code)) {
            $firm_contract_ids = FirmContract::where('code', 'like', '%'.$request->contract_code.'%')->pluck('id')->toArray();
            $wr_service_contract_ids = WrServiceContract::where('code', 'like', '%'.$request->contract_code.'%')->pluck('id')->toArray();

            $product_export_request_ids = ProductExportRequest::whereIn('firm_contract_id', $firm_contract_ids)->orWhereIn('wr_service_contract_id', $wr_service_contract_ids)->pluck('id')->toArray();
            $product_export_requests_query->whereIn('product_export_requests.id', $product_export_request_ids);

            $borrow_sell_request_ids = BorrowSellRequest::where(function($q) use ($firm_contract_ids) {
                $q->whereIn('contractable_id', $firm_contract_ids)->where('contractable_type', FirmContract::class);
            })->orWhere(function($q) use ($wr_service_contract_ids) {
                $q->whereIn('contractable_id', $wr_service_contract_ids)->where('contractable_type', WrServiceContract::class);
            })->pluck('id')->toArray();
            $borrow_sell_query->whereIn('borrow_sell_requests.id', $borrow_sell_request_ids);
        }

        if (!empty($request->company)) {
            $firm_contract_members = Company::getMembers($request->company);
            $borrow_sell_query->where(function ($query) use ($firm_contract_members) {
                $query->whereIn('firm_contracts.created_by', $firm_contract_members)
                    ->orWhereIn('wr_service_contracts.created_by', $firm_contract_members);
            });

            $product_export_requests_query->where(function ($query) use ($firm_contract_members) {
                $query->whereIn('firm_contracts.created_by', $firm_contract_members)
                    ->orWhereIn('wr_service_contracts.created_by', $firm_contract_members);
            });
        }

        if (!empty($request->department)) {
            $firm_contract_members = Department::getMembers($request->department);
            $borrow_sell_query->where(function ($query) use ($firm_contract_members) {
                $query->whereIn('firm_contracts.created_by', $firm_contract_members)
                    ->orWhereIn('wr_service_contracts.created_by', $firm_contract_members);
            });

            $product_export_requests_query->where(function ($query) use ($firm_contract_members) {
                $query->whereIn('firm_contracts.created_by', $firm_contract_members)
                    ->orWhereIn('wr_service_contracts.created_by', $firm_contract_members);
            });
        }

        if (!empty($request->contract_employee_create)) {
            $borrow_sell_query->where(function ($query) use ($request) {
                $query->where('firm_contracts.created_by', $request->contract_employee_create)
                    ->orWhere('wr_service_contracts.created_by', $request->contract_employee_create);
            });

            $product_export_requests_query->where(function ($query) use ($request) {
                $query->where('firm_contracts.created_by', $request->contract_employee_create)
                    ->orWhere('wr_service_contracts.created_by', $request->contract_employee_create);
            });
        }

        if($product_type) {
            $product_export_requests_query->whereIn('products.product_type', $product_type);
            $borrow_sell_query->whereIn('products.product_type', $product_type);
        }

        if (!empty($request->product_name)) {
            $product_export_requests_query->where(function ($q) use ($request) {
                $q->where('product_name', 'like', '%' . $request->product_name . '%')
                    ->orWhere('product_export_request_details.code', 'like', '%' . $request->product_name . '%');
            });

            $borrow_sell_query->where(function ($q) use ($request) {
                $q->where('product_name', 'like', '%' . $request->product_name . '%')
                    ->orWhere('borrow_sell_request_products.code', 'like', '%' . $request->product_name . '%');
            });
        }

        if (!empty($request->product_type)) {
            $product_export_requests_query->where('products.product_type', $request->product_type);
            $borrow_sell_query->where('products.product_type', $request->product_type);
        }

        if (!empty($request->customer)) {
            $product_export_requests_query->where('product_export_requests.customer_id', $request->customer);
            $borrow_sell_query->where('borrow_sell_requests.customer_id', $request->customer);
        }

        // if (!empty($request->customer_id)) {
        //     $product_export_requests_query->where('product_export_requests.customer_id', $request->customer_id);
        //     $borrow_sell_query->where('borrow_sell_requests.customer_id', $request->customer_id);
        // }

        // if (@$request['customer_id']) {
        //     $product_export_requests_query->where('product_export_requests.customer_id', $request['customer_id']);
        //     $borrow_sell_query->where('borrow_sell_requests.customer_id', $request['customer_id']);
        // }

        $customer_id = is_array($request) ? $request['customer_id'] : (isset($request->customer_id) ? $request->customer_id : null);
        if (!empty($customer_id)) {
            $product_export_requests_query->where('product_export_requests.customer_id', $customer_id);
            $borrow_sell_query->where('borrow_sell_requests.customer_id', $customer_id);
        }

        if (!empty($request->province)) {
            $product_export_requests_query->where('customers.province_id', $request->province);
            $borrow_sell_query->where('customers.province_id', $request->province);
        }

        if (!empty($request->customer_group)) {
            $product_export_requests_query->where('customers.customer_group_id', $request->customer_group);
            $borrow_sell_query->where('customers.customer_group_id', $request->customer_group);
        }

        if (!empty($request->phone)) {
            $product_export_requests_query->where(function ($q) use ($request) {
                $q->where('product_export_requests.customer_contact_phone', 'like', '%' . $request->phone . '%')
                    ->orWhere('product_export_requests.customer_mobile', 'like', '%' . $request->phone . '%');
            });

            $borrow_sell_query->where(function ($q) use ($request) {
                $q->where('borrow_sell_requests.customer_contact_phone', 'like', '%' . $request->phone . '%')
                    ->orWhere('borrow_sell_requests.customer_mobile', 'like', '%' . $request->phone . '%');
            });
        }

        if (!empty($request->startDate)) {
            $product_export_requests_query->where('product_exports.approved_time', '>=', $request->startDate);
            $borrow_sell_query->where('borrow_sells.updated_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $product_export_requests_query->where('product_exports.approved_time', '<=', addDay($request->endDate));
            $borrow_sell_query->where('borrow_sells.updated_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->exported_qty) && $request->exported_qty) {
            $borrow_sell_query->where('borrow_sell_request_products.approved_qty','>', 0);
            $product_export_requests_query->where('product_export_request_details.exported_qty','>', 0);
        }

        $query = $product_export_requests_query->unionAll($borrow_sell_query);

        if (!empty($request->sortByApprovedTime) && $request->sortByApprovedTime) {
            $query->orderBy('approved_time', 'desc');
        }

        return $query;
    }

    // lấy data cho việc duyệt kết quả cần phiếu xuất hàng để lưu cùng serial, khi hợp đồng của phiếu xuất đã quyết toán
    public static function getReportDetailData3($request, $product_type = null, $permissions = [], $user = null)
    {
        $user = isset($user) ? $user : auth()->user();
        $borrow_sell_query = BorrowSellRequestProduct::query()
            ->leftJoin('borrow_sell_requests', 'borrow_sell_request_products.parent_id', 'borrow_sell_requests.id')
            ->leftJoin('customers', 'borrow_sell_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'borrow_sell_request_products.product_id', 'products.id')
            ->join('borrow_sells', 'borrow_sell_requests.id', 'borrow_sells.borrow_sell_request_id')
            ->leftJoin('firm_contracts', function ($join) use ($request) {
                $join->on('borrow_sell_requests.contractable_id', '=', 'firm_contracts.id')
                        ->where('borrow_sell_requests.contractable_type', '=', FirmContract::class);
            })
            ->leftJoin('wr_service_contracts', function ($join) use ($request) {
                $join->on('borrow_sell_requests.contractable_id', '=', 'wr_service_contracts.id')
                        ->where('borrow_sell_requests.contractable_type', '=', WrServiceContract::class);
            })
            ->select('borrow_sell_request_products.id',
                'borrow_sell_requests.code as parent_code',
                'borrow_sell_request_products.parent_id',
                'products.product_type as product_type',
                'products.id as product_id',
                'borrow_sell_request_products.product_name',
                'borrow_sell_request_products.code as product_code',
                'borrow_sell_request_products.approved_qty as exported_qty',
                'borrow_sell_requests.customer_name',
                'borrow_sell_requests.customer_type',
                'borrow_sell_requests.customer_mobile',
                'borrow_sell_requests.delivery_place',
                'borrow_sell_requests.customer_contact_name',
                'borrow_sell_requests.customer_contact_phone',
                'borrow_sell_requests.customer_id as customer_id',
                'borrow_sell_request_products.brand_id as brand_id',
                'borrow_sell_request_products.brand_name as brand_name',
                'borrow_sell_request_products.model_id as model_id',
                'borrow_sell_request_products.model_name as model_name',
                DB::raw('"borrow" as type'),
                'borrow_sells.created_at as approved_time',
                DB::raw('COALESCE(firm_contracts.id, wr_service_contracts.id) as contract_id'),
                DB::raw('COALESCE(firm_contracts.code, wr_service_contracts.code) as contract_code'),
                'borrow_sell_requests.contractable_type as contract_type',
                DB::raw('COALESCE(firm_contracts.created_by, wr_service_contracts.created_by) as contract_created_by')
            )
            ->where(function($q) {
                $q->orWhereIn('firm_contracts.status', [FirmContract::DA_QUYET_TOAN, FirmContract::DANG_QUYET_TOAN])
                    ->orWhereIn('wr_service_contracts.status', [WrServiceContract::DA_QUYET_TOAN, WrServiceContract::DANG_QUYET_TOAN]);
            })
            ->where('borrow_sell_request_products.qty', '>', 0);

        $product_export_requests_query = ProductExportRequestDetail::query()
            ->leftJoin('product_export_requests', 'product_export_request_details.parent_id', '=','product_export_requests.id')
            ->leftJoin('customers', 'product_export_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'product_export_request_details.product_id', 'products.id')
            ->join('product_exports', 'product_export_requests.id', 'product_exports.product_export_request_id')
            ->leftJoin('firm_contracts', function ($join) use ($request) {
                $join->on('product_export_requests.firm_contract_id', '=', 'firm_contracts.id');
            })
            ->leftJoin('wr_service_contracts', function ($join) use ($request) {
                $join->on('product_export_requests.wr_service_contract_id', '=', 'wr_service_contracts.id');
            })
            ->select('product_export_request_details.id',
                'product_export_requests.code as parent_code',
                'product_export_request_details.parent_id',
                'products.product_type as product_type',
                'products.id as product_id',
                'product_export_request_details.product_name',
                'product_export_request_details.code as product_code',
                'product_export_request_details.exported_qty',
                'product_export_requests.customer_name',
                'product_export_requests.customer_type',
                'product_export_requests.customer_mobile',
                'product_export_requests.delivery_place',
                'product_export_requests.customer_contact_name',
                'product_export_requests.customer_contact_phone',
                'product_export_requests.customer_id as customer_id',
                'product_export_request_details.brand_id as brand_id',
                'product_export_request_details.brand_name as brand_name',
                'product_export_request_details.model_id as model_id',
                'product_export_request_details.model_name as model_name',
                DB::raw('"product_export" as type'),
                'product_exports.approved_time as approved_time',
                DB::raw('COALESCE(firm_contracts.id, wr_service_contracts.id) as contract_id'),
                DB::raw('COALESCE(firm_contracts.code, wr_service_contracts.code) as contract_code'),
                DB::raw("CASE
                    WHEN product_export_requests.firm_contract_id IS NOT NULL THEN 'firm_contract'
                    WHEN product_export_requests.wr_service_contract_id IS NOT NULL THEN 'wr_service_contract'
                    ELSE ''
                END as contract_type"),
                DB::raw('COALESCE(firm_contracts.created_by, wr_service_contracts.created_by) as contract_created_by')
            )
            ->where(['need_export' => true, 'detail_type' => ProductExportRequestDetail::HANG_HOA])
            ->where('product_export_requests.status', 5)
            ->where(function($q) {
                $q->orWhereIn('firm_contracts.status', [FirmContract::DA_QUYET_TOAN, FirmContract::DANG_QUYET_TOAN])
                    ->orWhereIn('wr_service_contracts.status', [WrServiceContract::DA_QUYET_TOAN, WrServiceContract::DANG_QUYET_TOAN]);
            })
            ->whereIn('product_export_requests.type', [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_BAN_DICH_VU, self::XUAT_BAN_DU_AN, self::XUAT_BAN_HD_HANG]);

        if (!empty($request->product_type)) {
            $product_export_requests_query->where('products.product_type', $request->product_type);
            $borrow_sell_query->where('products.product_type', $request->product_type);
        }

        if (!empty($request->customer)) {
            $product_export_requests_query->where('product_export_requests.customer_id', $request->customer);
            $borrow_sell_query->where('borrow_sell_requests.customer_id', $request->customer);
        }

        $customer_id = is_array($request) ? $request['customer_id'] : (isset($request->customer_id) ? $request->customer_id : null);
        if (!empty($customer_id)) {
            $product_export_requests_query->where('product_export_requests.customer_id', $customer_id);
            $borrow_sell_query->where('borrow_sell_requests.customer_id', $customer_id);
        }

        $query = $product_export_requests_query->unionAll($borrow_sell_query);

        if (!empty($request->sortByApprovedTime) && $request->sortByApprovedTime) {
            $query->orderBy('approved_time', 'desc');
        }

        return $query;
    }

    public static function checkAllCustomerProduct($customer_id, $product_id) {
        $externalEquipment = ExternalEquipment::query()
            ->where('product_id', $product_id)
            ->where('customer_id', $customer_id)->first();
        if($externalEquipment) return true;
        $another = self::checkCustomerProduct($customer_id, $product_id);
        if($another) return true;
        return false;
    }

    public static function checkCustomerProduct($customer_id, $product_id) {
        $borrow_sell_query = BorrowSellRequestProduct::query()
            ->leftJoin('borrow_sell_requests', 'borrow_sell_request_products.parent_id', 'borrow_sell_requests.id')
            ->leftJoin('customers', 'borrow_sell_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'borrow_sell_request_products.product_id', 'products.id')
            ->join('borrow_sells', 'borrow_sell_requests.id', 'borrow_sells.borrow_sell_request_id')
            ->select('borrow_sell_request_products.id',
                'borrow_sell_requests.code as parent_code',
                'borrow_sell_request_products.parent_id',
                'products.product_type as product_type',
                'borrow_sell_request_products.product_name',
                'borrow_sell_request_products.code as product_code',
                'borrow_sell_request_products.approved_qty as exported_qty',
                'borrow_sell_requests.customer_name',
                'borrow_sell_requests.customer_type',
                'borrow_sell_requests.customer_mobile',
                'borrow_sell_requests.delivery_place',
                'borrow_sell_requests.customer_contact_name',
                'borrow_sell_requests.customer_contact_phone',
                'borrow_sell_requests.customer_id as customer_id',
                DB::raw('"borrow" as type'),
                'borrow_sells.updated_at as approved_time'
            )
            ->where('qty', '>', 0)
            ->where('borrow_sell_requests.customer_id', $customer_id)
            ->where('borrow_sell_request_products.approved_qty','>', 0)
            ->where('products.id','=', $product_id)
            ->first();
        $product_export_requests_query = ProductExportRequestDetail::query()
            ->leftJoin('product_export_requests', 'product_export_request_details.parent_id', 'product_export_requests.id')
            ->leftJoin('customers', 'product_export_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'product_export_request_details.product_id', 'products.id')
            ->join('warehouse_export_requests', 'product_export_requests.id', 'warehouse_export_requests.product_export_request_id')
            ->join('warehouse_exports', 'warehouse_export_requests.id', 'warehouse_exports.warehouse_export_request_id')
            ->join('product_exports', 'warehouse_exports.id', 'product_exports.warehouse_export_id')
            ->select('product_export_request_details.id',
                'product_export_requests.code as parent_code',
                'product_export_request_details.parent_id',
                'products.product_type as product_type',
                'product_export_request_details.product_name',
                'product_export_request_details.code as product_code',
                'product_export_request_details.exported_qty',
                'product_export_requests.customer_name',
                'product_export_requests.customer_type',
                'product_export_requests.customer_mobile',
                'product_export_requests.delivery_place',
                'product_export_requests.customer_contact_name',
                'product_export_requests.customer_contact_phone',
                'product_export_requests.customer_id as customer_id',
                DB::raw('"product_export" as type'),
                'product_exports.approved_time as approved_time'
            )
            ->where(['need_export' => true, 'detail_type' => ProductExportRequestDetail::HANG_HOA])
            ->whereHas('parent', function ($query) {
                $query->where('product_export_requests.status', 5)
                    ->whereIn('product_export_requests.type', [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_BAN_DICH_VU, self::XUAT_BAN_DU_AN]);
            })
            ->where('product_export_requests.customer_id', $customer_id)
            ->where('product_export_request_details.exported_qty','>', 0)
            ->where('products.id','=', $product_id)
            ->first();
        $equipmentOld = EquipmentOld::where('customer_id', '=', $customer_id)
                                    ->where('product_id', '=', $product_id)->first();
        if($borrow_sell_query) return true;
        if($product_export_requests_query) return true;
        if($equipmentOld) return true;
        return false;
    }

    public static function clean($string) {
        return preg_replace('/[^a-z0-9A-Z_[:space:]ÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèéêìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂ ưăạảấầẩẫậắằẳẵặẹẻẽềềểỄỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸửữựỳỵỷỹ]/u','',$string); // Removes special chars.
    }

    public static function getPrintData($data, $type = 'print')
    {
        $table = '';
        foreach ($data as $index => $item) {
            $customer = Customer::query()->find($item->customer_id);
            $employee_create_contract = '';
            $department_create_contract = '';
            if (isset($item->contract_created_by)) {
                $employee = Employee::findOrFail($item->contract_created_by);
                if ($type == 'export') {
                    $employee_create_contract = @$employee->fullname .' - '. @$employee->info->telephone;
                    $department_create_contract = @$employee->info->department->code .' - '. @$employee->info->department->name;
                } else {
                    $employee_create_contract = @$employee->info->department->code .' - ' . @$employee->fullname .' - '. @$employee->info->telephone;
                }
            }

            $table .= '<tr>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">' . ($index + 1) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($item->approved_time ? Carbon::parse($item->approved_time)->format('d/m/Y') : '') . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->parent_code) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->contract_code) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->product_name) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">' . number_format($item->exported_qty) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($customer ? ($customer->code . ' - ' . str_replace('&', ' &amp; ', $customer->fullname)) : '') . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->delivery_place) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $employee_create_contract) . '</td>';
            if ($type == 'export') {
                $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $department_create_contract) . '</td>';
            }
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($item->customer_type == 1 ? str_replace('&', ' &amp; ', $item->customer_name) : str_replace('&', ' &amp; ', $item->customer_contact_name) ) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($item->customer_type == 1 ? $item->customer_mobile : $item->customer_contact_phone) . '</td>';
            $table .= '</tr>';
        }

        $title = '';
        if ($type == 'export') {
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>Phòng ban</b></td>';
        }
        $result = '<table style="width: 100%; font-size: 12px">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Ngày xuất hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Số PYCXH</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 90px"><b>Số lượng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Tên khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Địa chỉ giao hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>NVKD</b></td>
                    '.$title.'
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người liên hệ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>SĐT người liên hệ</b></td>
                </tr>

            </thead>
            <tbody>'
            . $table .
            '</tbody>
        </table>';

        return $result;
    }

    public static function getExportData($data)
    {
        $table = '';
        foreach ($data as $index => $item) {
            $customer = Customer::query()->find($item->customer_id);
            $employee_create_contract = '';
            $department_create_contract = '';
            if (isset($item->contract_created_by)) {
                $employee = Employee::findOrFail($item->contract_created_by);
                $employee_create_contract = @$employee->fullname .' - '. @$employee->info->telephone;
                $department_create_contract = @$employee->info->department->code .' - '. @$employee->info->department->name;
            }

            $table .= '<tr>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">' . ($index + 1) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($item->approved_time ? Carbon::parse($item->approved_time)->format('d/m/Y') : '') . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->parent_code) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->contract_code) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->product_name) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">' . number_format($item->exported_qty) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($customer ? ($customer->code . ' - ' . str_replace('&', ' &amp; ', $customer->fullname)) : '') . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->delivery_place) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $employee_create_contract) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $department_create_contract) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($item->customer_type == 1 ? str_replace('&', ' &amp; ', $item->customer_name) : str_replace('&', ' &amp; ', $item->customer_contact_name) ) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($item->customer_type == 1 ? $item->customer_mobile : $item->customer_contact_phone) . '</td>';
            $table .= '</tr>';
        }

        return $table;
    }

    public static function getExportForAssembly($request) {
        $data = ProductExportRequestDetail::query()->from('product_export_request_details')
        ->where('need_export', 1)
        ->where('parent_id', $request->exportable_id)
        ->leftJoinSub(function ($query) {
            // đánh dấu đã giao việc
            $query->select([
                    'assembly_request_details.product_id',
                    'assembly_request_details.product_code',
                    'assembly_request_details.unit_id',
                    'assembly_request_details.exportable_id as exportable_id',
                    'assembly_request_details.exportable_type as exportable_type',
                    \DB::raw('COALESCE(SUM(assembly_request_details.assign_qty), 0) as assign_qty')
                ])
                ->from('assembly_request_details')
                ->where('assembly_request_details.need', 1)
                ->where('assembly_request_details.exportable_type', ProductExportRequest::class)
                ->groupBy('assembly_request_details.product_id', 'assembly_request_details.product_code', 'assembly_request_details.unit_id', 'assembly_request_details.exportable_id', 'assembly_request_details.exportable_type');
        }, 'subquery_alias_1', function ($join) {
            $join->on('subquery_alias_1.product_id', '=', 'product_export_request_details.product_id')
                ->on('subquery_alias_1.unit_id', '=', 'product_export_request_details.unit_id')
                ->on('subquery_alias_1.product_code', '=', 'product_export_request_details.code')
                ->on('subquery_alias_1.exportable_id', '=', 'product_export_request_details.parent_id');
        })
        ->leftJoinSub(function ($query) {
            // đánh dấu đang có yêu cầu lắp đặt bàn giao
            $query->select([
                    'assembly_request_details.product_id',
                    'assembly_request_details.product_code',
                    'assembly_request_details.unit_id',
                    'assembly_request_details.exportable_id as exportable_id',
                    'assembly_request_details.exportable_type as exportable_type',
                    \DB::raw('COALESCE(SUM(assembly_request_details.qty), 0) as assigning_qty')
                ])
                ->from('assembly_request_details')
                ->where('assembly_request_details.need', 1)
                ->where('assembly_request_details.exportable_type', ProductExportRequest::class)
                ->where('assembly_request_details.assign_qty', 0)
                ->groupBy('assembly_request_details.product_id', 'assembly_request_details.product_code', 'assembly_request_details.unit_id', 'assembly_request_details.exportable_id', 'assembly_request_details.exportable_type');
        }, 'subquery_alias_2', function ($join) {
            $join->on('subquery_alias_2.product_id', '=', 'product_export_request_details.product_id')
                ->on('subquery_alias_2.unit_id', '=', 'product_export_request_details.unit_id')
                ->on('subquery_alias_2.product_code', '=', 'product_export_request_details.code')
                ->on('subquery_alias_2.exportable_id', '=', 'product_export_request_details.parent_id');
        })
        ->select([
            'product_export_request_details.id as id',
            'product_export_request_details.parent_id as parent_id',
            'product_export_request_details.product_id as product_id',
            'product_export_request_details.code as product_code',
            'product_export_request_details.product_name as product_name',
            'product_export_request_details.model_id as model_id',
            'product_export_request_details.model_name as model_name',
            'product_export_request_details.brand_name as brand_name',
            'product_export_request_details.brand_id as brand_id',
            'product_export_request_details.unit_id as unit_id',
            'product_export_request_details.unit_name as unit_name',
            'product_export_request_details.unit_coefficient as unit_coefficient',
            'product_export_request_details.qty as available_qty',
            'product_export_requests.id as exportable_id',
            'product_export_requests.code as exportable_code',
            \DB::raw('COALESCE(subquery_alias_1.assign_qty, 0) as assign_qty'),
            \DB::raw('COALESCE(subquery_alias_2.assigning_qty, 0) as assigning_qty')
        ])
        ->leftJoin('product_export_requests', 'product_export_requests.id', '=', 'product_export_request_details.parent_id')
        ->get();

        $result = [];
        foreach ($data as $item) {
            if ($item->available_qty - $item->assign_qty - $item->assigning_qty > 0) {
                $item->qty = $item->available_qty - $item->assign_qty - $item->assigning_qty;
                $item->exportable_type = ProductExportRequest::class;
                $result[] = $item;
            }
        }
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
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td>' . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td>' . formatCurrency($product->price) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->price * $product->qty) . '</td>';
            $total_qty += $product->qty;
            $total_price += $product->price * $product->qty;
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

    // Kiểm tra chuyển duyệt hàng mượn
    public function checkSwitchApprove() {
        $switch = false;
        $message = '';
        $type = '';
        $total_amount = 0;
        if ($this->status != self::DOI_BGD_DUYET) {
            foreach ($this->products as $product) {
                $total_amount += $product->total_amount;
            }
            $borrow_limit_value = auth()->user()->info->company->borrow_limit_value;
            if ($total_amount > $borrow_limit_value) {
                $switch = true;
                $message = "Tổng giá trị hàng mượn vượt quá giới hạn cho phép (". number_format($borrow_limit_value) ." VNĐ)";
                $type = 'borrow_limit_over_value';
            }
        }
        return [
            'switch' => $switch,
            'message' => $message,
            'type' => $type
        ];
    }
}
