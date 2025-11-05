<?php

namespace App;

use App\Http\Traits\HistoryTrait;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CompanyCost;
use App\Model\Accounting\Cost;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Config;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\History;
use App\Model\Common\PrintTemplate;
use App\Model\Common\ReportTemplate;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use App\Model\Order\BuyContract2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Product\ProductUnit;
use App\Model\Product\ProductUnitPrice;
use App\Model\Product\Unit;
use App\Model\Sale\BuyServiceContract;
use App\Model\Sale\ComboCampaign;
use App\Model\Sale\ContractAdditionAnnex;
use App\Model\Sale\ContractAnnex;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\ContractCombo;
use App\Model\Sale\ContractComboGroup;
use App\Model\Sale\ContractComboGroupOption;
use App\Model\Sale\ContractComboGroupOptionProduct;
use App\Model\Sale\ContractComboProduct;
use App\Model\Sale\ContractContact;
use App\Model\Sale\ContractCost;
use App\Model\Sale\ContractHasQuotation;
use App\Model\Sale\ContractProcessPayment;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractPromotion;
use App\Model\Sale\ContractStateDelivery;
use App\Model\Sale\ContractTermAnnex;
use App\Model\Sale\DebtReminder;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ImplementDepartment;
use App\Model\Sale\ImplementEmployee;
use App\Model\Sale\LiquidationContract;
use App\Model\Sale\LiquidationOrder;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\RootContractProduct;
use App\Model\Sale\RuleContract;
use App\Model\Sale\SaleOrder;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SupportAccounting;
use App\Model\Warehouse\ActivityHasDeliveryTrip;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductPrepickRequest;
use App\Model\Warehouse\ProductPrepickRequestDetail;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehousePrepickRequest;
use App\Model\Warehouse\WarehousePrepickRequestDetail;
use App\Traits\AccountDetailTrait;
use App\Traits\ContractApproveHistoryTrait;
use App\Traits\ImplementDepartmentTrait;
use App\Traits\SettlementContractTrait;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @property string $code
 * @property string $price_type
 * @property int $customer_id
 * @property string $customer_name
 */
class Contract extends BaseModel
{
    use HistoryTrait, ImplementDepartmentTrait, AccountDetailTrait, SettlementContractTrait, ContractApproveHistoryTrait;

    protected $ignoreProperties = ['id', 'created_by', 'updated_by', 'created_at', 'updated_at'];

    public const HOP_DONG = 1;
    public const DON_HANG = 2;
    public const HOP_DONG_NGUYEN_TAC = 3;
    public const HOP_DONG_THANH_LY = 4;
    public const DON_HANG_THANH_LY = 5;
    public const PL_BO_SUNG = 6;
    public const PL_HDNT = 7;

    public const DA_DUYET = 1;
    public const CHO_DUYET = 2;
    public const DANG_TAO = 3;
    public const CO_HIEU_LUC = 6;
    public const CHO_HIEU_LUC = 7;
    public const DANG_XUAT_HANG = 8;
    public const DA_XUAT_HANG = 9;
    public const DA_THANH_LY = 10;
    public const DA_QUYET_TOAN = 11;
    public const DANG_QUYET_TOAN = 12;

    public const DA_DU_TOAN_LAP_DAT = 1;
    public const CHUA_DU_TOAN_LAP_DAT = 2;

    public const STATUSES = [
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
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
            'id' => self::CO_HIEU_LUC,
            'name' => 'Có hiệu lực',
            'type' => 'success'
        ],
        [
            'id' => self::CHO_HIEU_LUC,
            'name' => 'Chờ hiệu lực',
            'type' => 'warning'
        ],
        [
            'id' => self::DANG_XUAT_HANG,
            'name' => 'Đang xuất hàng',
            'type' => 'success'
        ],
        [
            'id' => self::DA_XUAT_HANG,
            'name' => 'Đã xuất hàng',
            'type' => 'success'
        ],
        [
            'id' => self::DA_THANH_LY,
            'name' => 'Đã thanh lý',
            'type' => 'success'
        ],
        [
            'id' => self::DA_QUYET_TOAN,
            'name' => 'Đã quyết toán',
            'type' => 'success'
        ],
        [
            'id' => self::DANG_QUYET_TOAN,
            'name' => 'Đang quyết toán',
            'type' => 'warning'
        ],
    ];

    protected $appends = ['link'];

    public function account_details()
    {
        return $this->morphMany(AccountDetail::class, 'contractable');
    }

    public function company_account()
    {
        return $this->belongsTo(CompanyAccount::class, 'company_account_id', 'id');
    }

    public function identity_card_place_province()
    {
        return $this->belongsTo('App\Model\Common\Province', 'identity_card_place', 'id');
    }

    public function bank_province()
    {
        return $this->belongsTo('App\Model\Common\Province', 'bank_province_id', 'id');
    }

    public function parent_contract()
    {
        return $this->belongsTo(self::class, 'parent_contract_id', 'id');
    }

    public function promotions()
    {
        return $this->hasMany('App\Model\Sale\ContractPromotion', 'contract_id', 'id');
    }

    public function decrease_annexes()
    {
        return $this->hasMany(ContractAnnex::class, 'contract_id', 'id');
    }

    public function addition_annexes()
    {
        return $this->hasMany(ContractAdditionAnnex::class, 'parent_contract_id', 'id');
    }

    public function term_annexes()
    {
        return $this->hasMany(ContractTermAnnex::class, 'contract_id', 'id');
    }

    public function payments()
    {
        return $this->hasMany('App\Model\Sale\ContractProcessPayment', 'contract_id', 'id');
    }

    public function products()
    {
        return $this->hasMany(RootContractProduct::class, 'contract_id', 'id');
    }

    public function final_products()
    {
        return $this->hasMany(ContractProduct::class, 'contract_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function quotations()
    {
        return $this->belongsToMany('App\Quotation', 'App\Model\Sale\ContractHasQuotation', 'contract_id', 'quotation_id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function valid_approver()
    {
        return $this->belongsTo('App\Employee', 'valid_approver_id', 'id');
    }

    public function product_export_requests()
    {
        return $this->hasMany('App\Model\Warehouse\ProductExportRequest', 'contract_id', 'id');
    }

    public function product_exports()
    {
        return $this->hasMany(ProductExport::class, 'contract_id', 'id');
    }

    public function product_export_dones()
    {
        return $this->hasMany(ProductExport::class, 'contract_id', 'id')->whereIn('status', [1,12,13]);
    }

    public function product_imports()
    {
        return $this->hasMany(ProductImport::class, 'contract_id', 'id');
    }

    public function borrow_sells()
    {
        return $this->morphMany(BorrowSell::class, 'contractable');
    }

    public function borrow_sell_requests()
    {
        return $this->morphMany(BorrowSellRequest::class, 'contractable');
    }

    public function borrow_sell_dones()
    {
        return $this->morphMany(BorrowSell::class, 'contractable')->whereIn('status', [1, 12, 13]);
    }

    public function product_prepick_requests()
    {
        return $this->hasMany('App\Model\Warehouse\ProductPrepickRequest', 'contract_id', 'id');
    }

    public function combo_campaigns()
    {
        return $this->hasMany('App\Model\Sale\ContractCombo', 'parent_id', 'id');
    }

    public function contacts()
    {
        return $this->hasMany('App\Model\Sale\ContractContact', 'parent_id', 'id');
    }

    public function costs()
    {
        return $this->hasMany('App\Model\Sale\ContractCost', 'parent_id', 'id')
            ->where('name', '<>', 'Chi phí vận chuyển');
    }

    public function state_delivery()
    {
        return $this->hasMany(ContractStateDelivery::class, 'contract_id', 'id');
    }

    public function debt_reminders()
    {
        return $this->hasMany(DebtReminder::class, 'contract_id');
    }

    public function declareDebtBeginning()
    {
        return $this->morphOne(DeclareDebtBeginning::class, 'deptable');
    }

    public function implementDepartments()
    {
        return $this->morphMany(ImplementDepartment::class, 'contractable');
    }

    public function implementEmployees()
    {
        return $this->morphMany(ImplementEmployee::class, 'contractable');
    }

    public function support_accounting()
    {
        return $this->morphOne(SupportAccounting::class, 'contractable');

    }

    public function support_accountings()
    {
        return $this->morphMany(SupportAccounting::class, 'contractable');

    }

    public function liquidation_record()
    {
        return $this->morphOne(LiquidationRecord::class, 'contractable');
    }

    public function settlement_contract()
    {
        return $this->morphOne(SettlementContract::class, 'contractable');
    }

    public function getCostByType($type = 'service')
    {
        if ($type == 'service') {
            $condition = true;
        } else {
            $condition = false;
        }

        return $this->costs->filter(function ($item) use ($condition) {
            return $item->revenue_calculation == $condition;
        })->map(function ($item) {
            $this->quotations[0]->costs->each(function ($cost) use ($item) {
                if ($cost->cost_id == $item->cost_id) $item->note = $cost->note;
            });
            return $item;
        })->values();
    }

    public static function getDataForShow($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'company_account.currency',
                'identity_card_place_province' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'bank_province' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'promotions' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'payments',
                'quotations' => function ($q) {
                    $q->with([
                        'products' => function ($q1) {
                            $q1->select(['*', 'product_attributes as attribute_products']);
                        },
                        'costs.cost'
                    ])
                        ->orderBy('contract_has_quotations.index', 'ASC');
                },
                'products' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'final_products',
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
                'costs.cost',
                'decrease_annexes' => function ($q) {
                    $q->select([
                        'id', 'code', 'contract_id'
                    ]);
                },
                'addition_annexes' => function ($q) {
                    $q->select([
                        'id', 'code', 'parent_contract_id'
                    ]);
                },
                'term_annexes' => function ($q) {
                    $q->select([
                        'id', 'code', 'contract_id'
                    ]);
                },
                'state_delivery',
                'state_delivery.product' => function ($q) {
                    $q->select([
                        'id', 'code', 'name'
                    ]);
                },
                'state_delivery.contract_process_payment',
                'customer',
                'employee_create.info',
            ])
            ->first()
            ->toArray();

        $newStateDelivery = [];
        foreach ($contract['state_delivery'] as $state) {
            if (isset($newStateDelivery[$state['state']])) {
                $newStateDelivery[$state['state']]['products'][] = [
                    'product_id' => $state['product_id'],
                    'name' => $state['product']['name'],
                    'quantity' => $state['quantity']
                ];
            } else {
                $newStateDelivery[$state['state']] = [
                    'contract_payment' => $state['contract_process_payment'] ?? null,
                    'products' => [
                        [
                            'product_id' => $state['product_id'],
                            'name' => $state['product']['name'],
                            'quantity' => $state['quantity']
                        ]
                    ]
                ];
            }
        }
        $contract['state_delivery'] = array_values($newStateDelivery);

        foreach ($contract['costs'] as $key => $cost) {
            $contract['costs'][$key]['is_decrease'] = (bool)$cost['is_decrease'];
        }
        return $contract;
    }

    public static function getDataForPaymentManage($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'promotions',
                'payments' => function ($q) {
                    $q->with([
                        'receipts' => function ($q1) {
                            $q1->with(['receipt']);
                        },
                        'payment_requests'
                    ]);
                },
                'quotations' => function ($q) {
                    $q->with([
                        'products' => function ($q1) {
                            $q1->with(['unit', 'brand', 'origin'])->select(['*', 'product_attributes as attribute_products']);
                        },
                    ])
                        ->orderBy('contract_has_quotations.index', 'ASC');
                },
                'costs',
                'products',
                'employee_create' => withInfo(true)
            ])
            ->first()
            ->toArray();
        return $contract;
    }

    public static function getDataForDeliveryManage($id)
    {
        $object = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'valid_approver' => withInfo(),
            ])
            ->first()
            ->toArray();
        $warehouse_exports = WarehouseExport::where('contract_id', $id)
            ->where('status', 1)
            ->orderBy('created_at', 'ASC')
            ->pluck('id')
            ->toArray();
        $object['details'] = ActivityHasDeliveryTrip::whereIn('warehouse_export_id', $warehouse_exports)
            ->orderBy('updated_at', 'ASC')
            ->with([
                'trip',
                'warehouse_export' => function ($q) {
                    $q->select(['id', 'code', 'total_km_actual'])
                        ->with([
                            'product_export' => function ($q1) {
                                $q1->select(['id', 'code', 'warehouse_export_id']);
                            }
                        ]);
                },
                'vehicle_owner' => function ($q) {
                    $q->select(['id', 'fullname']);
                },
                'vehicle' => function ($q) {
                    $q->with(['license_plate']);
                },
                'payer_company' => function ($q) {
                    $q->select(['id', 'name']);
                },
            ])
            ->get();
        return $object;
    }

    public static function getDataForEdit($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'promotions',
                'approver' => function ($q) {
                    $q->with(['info' => function ($query) {
                        $query->select(['fullname', 'id']);
                    }])
                        ->with(['roles' => function ($query) {
                            $query->select(['id', 'display_name'])->where('company_id', Auth::user()->info->company_id);
                        }]);
                },
                'customer' => function ($q) {
                    $q->with(['deputies' => function ($query) {
                        $query->select(['name', 'role', 'id', 'customer_id']);
                    }]);
                },
                'payments',
                'quotations' => function ($q) {
                    $q->with([
                        'products' => function ($q1) {
                            $q1->with(['unit', 'brand', 'origin'])->select(['*', 'product_attributes as attribute_products']);
                        },
                        'costs.cost'
                    ])
                        ->orderBy('contract_has_quotations.index', 'ASC');
                },
                'products' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'state_delivery',
                'state_delivery.contract_process_payment',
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
                                    ]);
                                }
                            ]);
                        },
                        'products'
                    ]);
                },
                'costs.cost'
            ])
            ->first();

        for ($i = 0; $i < count($contract->combo_campaigns); $i++) {
            $c = $contract->combo_campaigns[$i];
            $contract->combo_campaigns[$i] = ComboCampaign::getDataForUse($c->combo_campaign_id);
            $contract->combo_campaigns[$i]->calculated_combo = $c->calculated_combo;
            $contract->combo_campaigns[$i]->setted_products = $c->products;
        }
        if ($contract->approver && $contract->approver->info) $contract->approver->fullname = $contract->approver->info->fullname;
        $result = $contract->toArray();
        // $result['promotions'] = $promotions;
        $newStateDelivery = [];
        foreach ($result['state_delivery'] as $state) {
            if (isset($newStateDelivery[$state['state']])) {
                $newStateDelivery[$state['state']]['products'][] = [
                    'product_id' => $state['product_id'],
                    'quantity' => $state['quantity']
                ];
            } else {
                $newStateDelivery[$state['state']] = [
                    'contract_payment_index' => $state['contract_process_payment']['index'] ?? '',
                    'products' => [
                        [
                            'product_id' => $state['product_id'],
                            'quantity' => $state['quantity']
                        ]
                    ]
                ];
            }
        }
        $result['state_delivery'] = array_values($newStateDelivery);
        return $result;
    }

//    public function getSaleInvoicePercentAttribute($value)
//    {
//        if ($this->sale_invoice && !floatval($value)) {
//            if ($this->created_at && $this->created_at->format('Y-m-d') < '2021-14-10') {
//                return $this->total_cost ? (($this->sale_invoice / $this->total_cost) * 100) : 100;
//            }
//            return intval($this->cost_after_commission) ? ($this->sale_invoice / $this->cost_after_commission) * 100 : 0;
//        }
//        return $value;
//    }

    public function getDataForWarehouseExportAttribute($value)
    {
        $products = ContractProduct::select([
            'contract_id',
            'product_name',
            'model_name',
            'quantity as qty',
            'quantity as contract_qty',
            'manufacture_id',
            'brand_id',
            'unit_id',
            'unit_name',
            'code',
            'avatar',
            'product_id',
            'price',
            'extra_price',
            'extra_cost',
            'exported_qty',
            'allocated_price',
            'net_price'
        ])
            ->with(['manufacture', 'brand'])
            ->where('contract_id', $this->id)
            ->get();
        return $this->formatWarehouseExportData($products);
    }

    public function getPromotionForWarehouseExportAttribute($value)
    {
        $products = ContractPromotion::select([
            'contract_id',
            'product_name',
            'model_name',
            'quantity as qty',
            'quantity as contract_qty',
            'manufacture_id',
            'brand_id',
            'unit_id',
            'unit_name',
            'code',
            'avatar',
//            DB::raw('amount_after_sale / quantity as price'),
            'product_id',
            'exported_qty',
            'net_price',
            'price'
        ])
            ->with(['manufacture', 'brand',
                'product' => function($q) {
                    $q->with('units', 'units.prices');
                }
            ])
            ->where('contract_id', $this->id)
            ->get();
//        foreach ($products as $product) {
//            $product_unit = ProductUnit::query()
//                ->where('product_id', $product->product_id)
//                ->where('unit_id', $product->unit_id)->first();
//            $product_unit_price = ProductUnitPrice::query()
//                ->where('product_unit_id', $product_unit->id)
//                ->where('price_type_id', 1)->first();
//            $product->price = $product_unit_price->price;
//        }
        return $this->formatWarehouseExportData($products);
    }

    public function formatWarehouseExportData($products)
    {
        foreach ($products as $p) {
            $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
            $p->exporting_qty = $p->exporting_qty;
            $p->qty = $p->qty - $p->exported_qty - $p->exporting_qty;
            if (!$p->extra_price && $p->extra_cost) {
                $p->extra_price = $p->extra_cost / $p->quantity;
            }
        }
        $result = [
            'parent' => [
                'id' => $this->id,
                'code' => $this->code,
                'type' => $this->type,
                'customer_type' => $this->customer_type,
                'customer_name' => $this->customer_name,
                'customer_address' => $this->invoice_export_address ?: $this->customer_address,
                'customer_contact_phone' => $this->customer_contact_phone,
                'delivery_place' => $this->delivery_place,
                'customer_mobile' => $this->customer_mobile,
                'customer_short_name' => $this->customer_short_name,
                'gara_name' => $this->gara_name,
                'identity_card_number' => $this->identity_card_number,
                'customer_contact_name' => $this->customer_contact_name,
                'contact_address' => $this->contact_address,
                'customer_id' => $this->customer_id,
                'vat_percent' => $this->vat_percent,
                'sale_invoice_percent' => $this->sale_invoice_percent,
                'sale_invoice' => $this->sale_invoice,
                'cost_after_commission' => $this->cost_after_commission,
                'customer' => [
                    'code' => $this->customer->code
                ],
                'warehouse_id' => $this->warehouse_liquidation_id,
            ],
            'products' => $products
        ];
        return $result;
    }

    public static function getDataForInstallEstimate($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'customer' => function ($q) {
                    $q->select(['id', 'code', 'fullname']);
                },
                'promotions' => function ($q) {
                    $q->select(['*', 'quantity as qty'])
                        ->with([
                            'product' => function ($q) {
                                $q->select(['id', 'norm']);
                            }
                        ]);
                },
                'products' => function ($q) {
                    $q->select(['*', 'quantity as qty'])
                        ->with([
                            'product' => function ($q) {
                                $q->select(['id', 'norm']);
                            }
                        ]);
                },
            ])
            ->first()
            ->toArray();
        $products = [];
        $merged = array_merge($contract['products'], $contract['promotions']);
        foreach ($merged as $p) {
            $exist = array_find_el($products, function ($el) use ($p) {
                return $el['product_id'] == $p['product_id'] && $el['unit_id'] == $p['unit_id'];
            });
            if ($exist) $exist['qty'] += $p['qty'];
            else array_push($products, $p);
        }
        $contract['extimate_products'] = $products;
        return $contract;
    }


    public static function getDataForBorrowSale($id, $type)
    {
        if ($type == 1) {
            $object = self::where('id', $id)
                ->with([
                    'final_products' => function ($q) {
                        $q->select(['*', 'adjusted_price as price']);
                    },
                    'customer' => function ($q) {
                        $q->select(['id', 'code', 'mobile']);
                    }
                ])
                ->first();
        } else {
            $object = self::where('id', $id)
                ->with([
                    'promotions',
                    'customer' => function ($q) {
                        $q->select(['id', 'code', 'mobile']);
                    }
                ])
                ->first();
        }
        $contract = $object->toArray();
        if ($type == 1) $contract['products'] = $contract['final_products'];
        if ($type == 2) $contract['products'] = $contract['promotions'];
        for ($i = 0; $i < count($contract['products']); $i++) {
            $contract['products'][$i]['unit_coefficient'] = Product::getUnitCoefficient($contract['products'][$i]['product_id'], $contract['products'][$i]['unit_id']);
        }
        $contract['sum_cost'] = $object->sum_cost;
        return $contract;
    }

    public static function getDataForAnnex($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'final_products' => function ($q) {
                    $q->select(['*', 'adjusted_price as price',
                        DB::raw('(quantity - exported_qty) as quantity')
                    ]);
                },
                'decrease_annexes' => function ($q) {
                    $q->select(['id', 'code', 'total_decrease_after_vat', 'contract_id']);
                },
                'addition_annexes' => function ($q) {
                    $q->select(['id', 'code', 'payed_cost', 'parent_contract_id']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'code', 'mobile']);
                },
                'costs.cost'
            ])
            ->first();
        $contract->final_value = $contract->final_value;
        $contract->contract_delivery_cost = $contract->delivery_after_annex_discount;
        $costs = [];
        $revenue_costs = [];
        foreach ($contract->costs as $c) {
            $c->is_decrease = (bool)$c->is_decrease;
            if ($c->cost->revenue_calculation) {
                $revenue_costs[] = $c;
            } else {
                $costs[] = $c;
            }
        }
        $result = $contract->toArray();
        $result['costs'] = $costs;
        $result['revenue_costs'] = $revenue_costs;
        return $result;
    }

    public static function getDataForAdditionAnnex($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'decrease_annexes' => function ($q) {
                    $q->select(['id', 'code', 'total_decrease_after_vat', 'contract_id']);
                },
                'addition_annexes' => function ($q) {
                    $q->select(['id', 'code', 'payed_cost', 'parent_contract_id']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'code', 'mobile']);
                }
            ])
            ->first();
        $contract->final_value = $contract->final_value;
        return $contract;
    }


    /**
     * @param $type
     * @param null $is_payment_begin
     * @return array|void
     */
    public function getDataForBillPaymentRequest($type, $work_id, $is_payment_begin = null)
    {
        $message = '';
        if ($type == BillPaymentRequest::CHI_HOA_HONG_KHACH_HANG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(3351, $this->id, self::class, $this->customer_id, $this->type == 3, $work_id ,$is_payment_begin);
//            if (!$status) {
//                $message = 'Hợp đồng không có hoa hồng phải trả khách hàng!';
//            }
            return [true, '', $result];
        }

        if ($type == BillPaymentRequest::CHI_TRA_LAI_KHACH_HANG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(1311, $this->id, self::class, $this->customer_id, $this->type == 3, null, $is_payment_begin);
            if (!$status) {
                $message = 'Hợp đồng không có nợ phải trả khách hàng!';
            }
            return [$status, $message, $result];
        }
    }

    public static function getDataForBillIncomeRequest($ableType, $id, $is_income_begin)
    {
        $type = $ableType;
        if ($type == BuyContract2::class) {
            $contract = BuyContract2::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'supplier_id', 'created_by')
                ->with(['employee_create.info', 'supplier'])
                ->first();
        } else if ($type == InlandBuyContract::class) {
            $contract = InlandBuyContract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'supplier_id', 'created_by')
                ->with(['employee_create.info', 'supplier'])
                ->first();
        } else if ($type == InlandBuyContractNew::class) {
            $contract = InlandBuyContractNew::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'supplier_id', 'created_by')
                ->with(['employee_create.info', 'supplier'])
                ->first();
        } else if ($type == BuyServiceContract::class) {
            $contract = BuyServiceContract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'supplier_id', 'created_by')
                ->with(['employee_create.info', 'supplier'])
                ->first();
        } else if ($type == FirmContract::class) {
            $contract = FirmContract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'created_by')
                ->with(['employee_create.info', 'customer'])
                ->first();
        } else if ($type == OpeningContract::class) {
            $contract = OpeningContract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'created_by')
                ->with(['employee_create.info', 'customer'])
                ->first();
        } else {
            $contract = Contract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'customer_name', 'type', 'type as contract_type', 'created_by')
                ->with(['employee_create.info', 'customer'])
                ->first();
        }
        list($status, $message, $data) = AccountDetail::getDebtAfterIncomeMoney($contract->id, get_class($contract), $contract->customer_id ?? null, $contract->supplier_id ?? null, $contract->type == 3, $is_income_begin);

        $contract->dept_after_income_money = $data;
        $contract->object_type = get_class($contract);
        $contract->contract_created_by = $contract->employee_create->info->fullname;

        return [$status, $message, $data];

    }

    public static function getDataForBillAdjustDeptRequest($id)
    {
        $data = self::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'type as contract_type')->first();

        $data->contract_created_by = $data->employee_create->info->fullname;
        return $data;
    }

    public function getInfoForValidAttribute()
    {
        $contract = self::where('id', $this->id)
            ->with([
                'promotions',
                'products' => function ($q) {
                    $q->select(['contract_id', 'price', 'quantity', 'total_amount', 'extra_cost', 'sale_max_percent',
                        'liquidation_sale_max_percent', 'product_id', 'unit_id', 'adjusted_price', 'extra_price']);
                },
                'contacts',
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'costs'
            ])
            ->first();

        // bổ sung phần thông tin dịch vụ sửa chữa, chi phí
        $total_cost = 0;
        foreach ($contract->products as $product) {
            $total_cost += $product->price * $product->quantity;
        }

        $costs = $contract->costs;
        $sum_revenue_cost_before_discount = 0;
        $sum_revenue_cost_discount = 0;
        $sum_revenue_cost_discount_rate = 0;
        $revenue_cost_net_price = 0;
        $sum_cost_before_discount = 0;
        $sum_cost_discount = 0;
        $sum_cost_discount_rate = 0;
        $cost_net_price = 0;
        foreach ($costs as $cost) {
            if ($cost->revenue_calculation) {
                $sum_revenue_cost_before_discount += $cost->price;
                $sum_revenue_cost_discount += $cost->value_discount;
                $sum_revenue_cost_discount_rate += $cost->price * $cost->company_discount_percent / 100;
                $revenue_cost_net_price += $cost->price * (100 - $cost->company_discount_percent) / 100;
            } else {
                $sum_cost_before_discount += $cost->price;
                $sum_cost_discount += $cost->value_discount;
                $sum_cost_discount_rate += $cost->price * $cost->company_discount_percent / 100;
                $cost_net_price += $cost->price * (100 - $cost->company_discount_percent) / 100;
            }
        }

        $result = $contract->toArray();
        $department = $this->employee_create->info->department;
        $part = $this->employee_create->info->part;
        $result['total_cost'] = $total_cost;
        $result['company_cost_price'] = $contract->company_cost_price;
        $result['product_net_price'] = $contract->product_net_price;
        $result['risk_fund'] = $department->risk_fund;
        // $result['commission_get_percent'] = $department->commission_get_percent;
        $result['month_department_percent'] = $department->month_department_percent;
        $result['month_department_lead_percent'] = $department->month_department_lead_percent;
        $result['month_part_lead_percent'] = $part ? $part->month_part_lead_percent : 0;

        $result['diff_department_lead_percent'] = $department->diff_department_lead_percent;
        $result['diff_part_lead_percent'] = $part ? $part->diff_part_lead_percent : 0;
        $result['commission_department_lead_percent'] = $department->commission_department_lead_percent;
        $result['commission_part_lead_percent'] = $part ? $part->commission_part_lead_percent : 0;

        $result['GHI_CHU_DS_KHUYEN_MAI'] = $this->promotions()->count() ? 'Danh sách hàng khuyến mãi chi tiết theo phụ lục đính kèm' : '';

        $result['sum_revenue_cost_before_discount'] = $sum_revenue_cost_before_discount;
        $result['sum_revenue_cost_discount'] = $sum_revenue_cost_discount;
        $result['sum_revenue_cost_after_discount'] = $sum_revenue_cost_before_discount - $sum_revenue_cost_discount;
        $result['sum_revenue_cost_discount_rate'] = $sum_revenue_cost_discount_rate;
        $result['revenue_cost_net_price'] = $revenue_cost_net_price;
        $result['sum_cost_before_discount'] = $sum_cost_before_discount;
        $result['sum_cost_discount'] = $sum_cost_discount;
        $result['sum_cost_after_discount'] = $sum_cost_before_discount - $sum_cost_discount;
        $result['sum_cost_discount_rate'] = $sum_cost_discount_rate;
        $result['cost_net_price'] = $cost_net_price;
        return $result;
    }

    public function getCompanyCostPriceAttribute()
    {
        $sum = 0;
        foreach ($this->products as $p) {
            $sum += $p->lastest_export_price * $p->quantity;
        }
        return $sum;
    }

    // Lấy dữ liệu để in
    public function getPrintContractDeliveryAttribute($value)
    {
        $data = self::getDataForDeliveryManage($this->id);
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['HOP_DONG_DON_HANG'] = $data['code'];
        $result['KHACH_HANG'] = $data['customer_name'];
        $result['NGAY_LAP'] = Carbon::parse($data['created_at'])->format("d/m/Y");
        $result['NGUOI_LAP'] = $data['employee_create'] ? $data['employee_create']['info']['fullname'] : '';
        $result['NGAY_HIEU_LUC'] = Carbon::parse($data['valid_date'])->format("d/m/Y");
        $result['NGUOI_DUYET'] = $data['valid_approver'] ? $data['valid_approver']['info']['fullname'] : '';
        $details = $data['details']->toArray();
        $resultData = self::getPrintContractDeliveryDetail($details);
        $result['CHI_TIET'] = $resultData['result'];

        $result['SO_LAN_VAN_CHUYEN'] = formatCurrency($resultData['SO_LAN_VAN_CHUYEN']);
        $result['TONG_KM'] = formatCurrency($resultData['TONG_KM']);
        $result['TONG_CUOC'] = formatCurrency($resultData['TONG_CUOC']);
        $result['CUOC_VC'] = formatCurrency($data['delivery_cost']);
        $result['CHENH_LECH'] = formatCurrency($data['delivery_cost'] - $resultData['TONG_CUOC']);

        $result['GHI_CHU_DS_KHUYEN_MAI'] = $this->promotions()->count() ? 'Danh sách hàng khuyến mãi chi tiết theo phụ lục đính kèm' : '';

        return $result;
    }

    public static function getPrintContractDeliveryDetail($details)
    {
        $data = '';
        $sum_km = 0;
        $sum_cost = 0;
        $sum_company = 0;
        $sum_employee = 0;
        foreach ($details as $index => $detail) {
            $data = $data . '<tr>';
            $data = $data . '<td>' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $detail['warehouse_export']['product_export']['code'] . '</td>';
            $data = $data . '<td>' . ($detail['vehicle'] ? $detail['vehicle']['license_plate']['name'] : '') . '</td>';
            $data = $data . '<td>' . ($detail['vehicle_owner'] ? $detail['vehicle_owner']['fullname'] : 'Tân phát') . '</td>';
            $data = $data . '<td>' . (isset($detail['driver_id']) ? 'Tài xế ngoài' : 'Tài xế Tân Phát') . ' - ' . ($detail['warehouse_export'] ? $detail['warehouse_export']['driver_name'] : '') . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($detail['warehouse_export']['total_km_actual']) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($detail['total_cost_transition']) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($detail['payer_company_amount']) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($detail['payer_employee_amount']) . '</td>';
            $data = $data . '<td>' . ($detail['vehicle_owner'] ? $detail['vehicle_owner']['fullname'] : 'Tân phát') . '</td>';
            $data = $data . '</tr>';
            $sum_km = $sum_km + (float)$detail['warehouse_export']['total_km_actual'];
            $sum_cost = $sum_cost + (float)$detail['total_cost_transition'];
            $sum_company = $sum_company + (float)$detail['payer_company_amount'];
            $sum_employee = $sum_employee + (float)$detail['payer_employee_amount'];
        }
        if (count($details) > 0) {
            $data = $data . '<tr>';
            $data = $data . '<td colspan="5" class="text-center"></td>';
            $data = $data . '<td class="text-right"><b>' . formatCurrency($sum_km) . '<b></td>';
            $data = $data . '<td class="text-right"><b>' . formatCurrency($sum_cost) . '<b></td>';
            $data = $data . '<td class="text-right"><b>' . formatCurrency($sum_company) . '<b></td>';
            $data = $data . '<td class="text-right"><b>' . formatCurrency($sum_employee) . '<b></td>';
            $data = $data . '<td></td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center"><b>STT</b></td>
                <td style="text-align: center"><b>Phiếu xuất hàng</b></td>
                <td style="text-align: center"><b>Xe</b></td>
                <td style="text-align: center"><b>Sở hữu xe</b></td>
                <td style="text-align: center"><b>Lái xe</b></td>
                <td style="text-align: center"><b>Số km</b></td>
                <td style="text-align: center"><b>Cước vận chuyển</b></td>
                <td style="text-align: center"><b>Công ty chịu</b></td>
                <td style="text-align: center"><b>Nhân viên chịu</b></td>
                <td style="text-align: center"><b>NCC vận chuyển</b></td>
            </tr>'
            . $data .
            '</tbody>
        </table>';
        $resultData = [];
        $resultData['result'] = $result;
        $resultData['SO_LAN_VAN_CHUYEN'] = count($details);
        $resultData['TONG_KM'] = $sum_km;
        $resultData['TONG_CUOC'] = $sum_cost;
        return $resultData;
    }

    // In phiếu bảo hành

    public static function printGuarantee($contract, $lien) {
        $result = [];
        $result['LIEN'] = $lien;
        $result['LOGO'] = $contract->employee_create->info->company->logo;
        $result['CONG_TY'] = $contract->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $contract->employee_create->info->company->address;
        $result['KHACH_HANG'] = $contract->customer_type == 1 ? $contract->getGaraName() : $contract->customer_name;
        $result['DIA_CHI_GIAO_HANG'] = $contract->delivery_place;
        $result['CHI_TIET'] = $contract->product_table_guarantee;
        return $result;
    }

    public function getProductTableGuaranteeAttribute($value) {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td>' . $product->model_name . '</td>';
            $data = $data . '<td></td>';
            $data = $data . '<td>' . $product->brand_name . '</td>';
            $data = $data . '<td>' . $product->origin_name . '</td>';
            $data = $data . '<td>' . $product->guarantee_data . '</td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 40px"><b>STT</b></td>
                <td style="text-align: center;"><b>Tên hàng hoá</b></td>
                <td style="text-align: center; width: 50px"><b>Model</b></td>
                <td style="text-align: center; width: 80px"><b>Seri</b></td>
                <td style="text-align: center; width: 80px"><b>Hãng</b></td>
                <td style="text-align: center; width: 80px"><b>Nước sản xuất</b></td>
                <td style="text-align: center; width: 80px"><b>Thời gian bảo hành</b></td>
            </tr>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    // Lấy dữ liệu để in
    public function getPrintDataAttribute($value)
    {
        $result = [];
        $result['NGAY'] = Carbon::parse($this->created_at)->day;
        $result['THANG'] = Carbon::parse($this->created_at)->month;
        $result['NAM'] = Carbon::parse($this->created_at)->year;
        $result['SO_HOP_DONG'] = $this->isAnnex() ? $this->parent_contract->code : $this->code;
        $result['SO_PHU_LUC'] = $this->code;
        $result['KHACH_HANG'] = $this->customer_type == 1 ? $this->getGaraName() : $this->customer_name;
        $result['DIA_CHI_KHACH_HANG'] = $this->invoice_export_address ? $this->invoice_export_address : $this->customer_address;
        $result['DIEN_THOAI_KHACH_HANG'] = createHolder($this->customer_mobile, 40);
        $result['FAX_KHACH_HANG'] = createHolder($this->customer_fax, 40, " ");
//        $result['STK_KHACH_HANG'] = $this->account_number . ($this->bank_name ? ' tại ' . mb_strtolower($this->bank_name) . ($this->bank_branch ? ' - Chi nhánh ' . mb_strtolower($this->bank_branch) : '') : '');
        $result['STK_KHACH_HANG'] = $this->account_number . ( $this->bank_name ? ' tại ngân hàng' . str_replace(['NGÂN HÀNG', 'NH'], '',
                    $this->bank_name) . ' - Chi nhánh ' . ($this->bank_branch) : '');

        $result['TK_KH'] = $this->account_number;
        $result['TEN_TK_KH'] = $this->account_name;
        $result['NGAN_HANG_KH'] = $this->bank_name;
        $result['MST_KHACH_HANG'] = $this->identity_card_number;
        $result['MST_KHACH_HANG_OPTION'] = $this->customer_type == 1 ? '' : 'Mã số thuế : ' . $this->identity_card_number;
        $result['CMND_KHACH_HANG'] = $this->identity_card_number;
        $result['SO_CCCD_OPTION'] = $this->customer_type == 2 ? '' : 'Số CMND/CCCD : ' . $this->identity_card_number . ($this->identity_card_date ? (', ngày cấp: ' . createHolder(Carbon::parse($this->identity_card_date)->format('d/m/Y'), 40)) : '') . ($this->identity_card_place_province ? (', nơi cấp: ' . $this->identity_card_place_province->name) : '');
        $result['NGAY_CAP_CMND'] = $this->identity_card_date ? createHolder(Carbon::parse($this->identity_card_date)->format('d/m/Y'), 40) : '';
        $result['NOI_CAP_CMND'] = $this->identity_card_place_province ? $this->identity_card_place_province->name : '';
        $result['NGUOI_DAI_DIEN'] = $this->deputy_name;
        $result['CHUC_VU_NGUOI_DAI_DIEN'] = $this->deputy_role;
        $result['NGUOI_THEO_DOI_BEN_A'] = $this->customer_contact_name;
        $result['CHUC_VU_NGUOI_LIEN_HE'] = $result['CHUC_VU_NGUOI_THEO_DOI_BEN_A'] = $this->quotations->isNotEmpty() ? ($this->quotations[0]->contact ? $this->quotations[0]->contact->role : '') : '';
        $result['NVKD'] = $this->employee_create->fullname;
        $result['CHI_TIET_HOP_DONG'] = $this->product_table_without_attribute;
        $result['CHI_TIET_DON_HANG'] = $this->product_table_without_attribute;
        $result['CHI_TIET_KHONG_BAO_HANH'] = $this->product_table_without_guarantee;
        $result['CHI_TIET_HOP_DONG_HANG_HOA_THIET_BI'] = $this->product_table_merchandise_equipment;
        $result['CHI_PHI'] = $this->cost_table;
        $result['TONG_CHI_PHI'] = formatCurrency($this->sum_cost);
        $result['TONG_TRUOC_THUE'] = formatCurrency($this->cost_before_vat);
        $result['GIAM_GIA_DON_HANG'] = formatCurrency($this->sale_invoice);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['TONG_CONG'] = formatCurrency($this->payed_cost);
        $result['GIA_TRI_HOP_DONG'] = $this->summary;
        $result['THANH_TOAN'] = $this->payment_print;
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost));
        $result['CHI_PHI_VAN_CHUYEN'] = formatCurrency($this->delivery_cost);
        $result['STK_CONG_TY'] = $this->company_account_number . ' tại ngân hàng' . str_replace(['NGÂN HÀNG', 'NH'], '', $this->company_bank_name) . ' - Chi nhánh ' . ($this->company_bank_branch);
        $result['TK_CONG_TY'] = $this->company_account_number;
        $result['TEN_TK_CONG_TY'] = $this->company_account_name;
        $result['NGAN_HANG_CONG_TY'] = $this->company_bank_name;
        $result['NGUOI_DAI_DIEN_CONG_TY'] = mb_strtoupper($this->approver->fullname, "UTF-8");
        $result['CHUC_VU_NGUOI_DAI_DIEN_CONG_TY'] = $this->approver_role;
        $result['TEN_CONG_TY'] = $this->company_name;
        $result['SDT_CONG_TY'] = $this->company_phone;
        $result['FAX_CONG_TY'] = $this->employee_create->info->company->fax;
        $result['DIA_CHI_CONG_TY'] = $this->company_address;
        $result['MST_CONG_TY'] = $this->company_tax_code;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['DIEU_KHOAN'] = $this->footer;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['NGUOI_LIEN_HE'] = $this->customer_contact_name;
        $result['DIEN_THOAI_NGUOI_LIEN_HE'] = $this->customer_contact_phone;
        $result['PHUONG_THUC_THANH_TOAN'] = $this->payment_method_content;
        $result['HAN_MUC_TIN_DUNG'] = formatCurrency($this->credit_limit);
        $result['DS_SAN_PHAM'] = $this->product_names;
        $result['VAT_NOTE'] = formatCurrency($this->vat_percent) ? 'Đã bao gồm thuế VAT' : 'Chưa bao gồm thuế VAT';

        $result['NVKD_OPTION'] = $this->customer_type == 2 ? '' :
            'Người theo dõi hợp đồng: ' . $this->employee_create->fullname . ' Chức vụ:...........................';

        $result['PHU_LUC_SAN_PHAM'] = $this->product_names;

        $result['CHI_TIET_HANG_HOA_PHU_LUC'] = $this->product_table_annexes;

        $result['GHI_CHU_DS_KHUYEN_MAI'] = $this->promotions()->count() ? 'Danh sách hàng khuyến mãi chi tiết theo phụ lục đính kèm' : '';

        $cost_services = $this->getCostByType('service');
        $result['DICH_VU_DI_KEM'] = '';
        $result['CHI_PHI_DICH_VU_DI_KEM'] = 0;
        if($cost_services->count()) {
            $result['DICH_VU_DI_KEM'] = $cost_services->implode('name', ', ');
            $result['CHI_PHI_DICH_VU_DI_KEM'] = $cost_services->sum(function($cost_service) {
                    return $cost_service->price + $cost_service->value_extra;
            });
        }

        if (( ($this->cost_after_commission * (100 + $this->vat_percent) / 100) != $this->payed_cost ) || $this->vat_percent > 0) {
            $result['GIA_TRI_HOP_DONG_OPTION'] = $this->summary;
        }

        return $result;
    }

    protected $index = 1;

    public function setIndex($index) {
        $this->index = $index;
    }

    public function getCostTableAttribute($value)
    {
//        if (!count($this->costs) && ! $this->delivery_cost_before_discount) return '';
        $total_price_cost_service = 0;
        $total_price_cost_other = 0;

        $cost_services = $this->getCostByType('service');
        $cost_other = $this->getCostByType('other');

        $table_cost_service = '';
        $table_cost_other = '';
        $table_delivery_cost = '';

        if (count($cost_services)) {
            $this->setIndex($this->index += 1);
            $table_cost_service .= '<div class="page-break"></div><b style="margin-bottom: 10px; display: block">'.intToNumberRoman($this->index).'. DỊCH VỤ ĐI KÈM</b>';

            $data_service_cost = '';
            foreach ($cost_services as $index => $c) {
                $total_price_cost_service += $c->price + $c->value_extra;
                $data_service_cost .= '<tr>';
                $data_service_cost .= '<td style="text-align: center; width: 40px">' . ($index + 1) . '</td>';
                $data_service_cost .= '<td>' . $c->name . '</td>';
                $data_service_cost .= '<td style="text-align: right">' . formatCurrency($c->price + $c->value_extra) . '</td>';
                $data_service_cost .= '<td style="text-align: center;">' . $c->note . '</td>';

                $data_service_cost .= '</tr>';
            }

            $footer_span = $this->cost_has_discount ? 4 : 2;
            $footer = '';
            $footer = $footer . '<tr>
            <td></td>
			<td colspan="" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
			<td style="text-align: right" colspan="2"><b>' . formatCurrency($total_price_cost_service) . '</b></td>

		</tr>';

            $table_cost_service .= '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên dịch vụ</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>

            </thead>
            <tbody>'
                . $data_service_cost . $footer .
                '</tbody>
        </table>';
        }

        if (count($cost_other)) {
            $this->setIndex($this->index += 1);

            $data_other_cost = '';
            $table_cost_other .= '<div class="page-break"></div><b style="margin-bottom: 10px; display: block">'.intToNumberRoman($this->index).'. CHI PHÍ KHÁC</b>';

            foreach ($cost_other as $index => $c) {
                $total_price_cost_other += $c->price + $c->value_extra;
                $data_other_cost .= '<tr>';
                $data_other_cost .= '<td style="text-align: center; width: 40px">' . ($index + 1) . '</td>';
                $data_other_cost .= '<td>' . $c->name . '</td>';
                $data_other_cost .= '<td style="text-align: right">' . formatCurrency($c->price + $c->value_extra) . '</td>';
                $data_other_cost .= '<td style="text-align: center;">' . $c->note . '</td>';
                $data_other_cost .= '</tr>';
            }
            $footer_span = $this->cost_has_discount ? 4 : 2;
            $footer = '';
            $footer = $footer . '<tr>
            <td></td>
			<td colspan="" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
			<td style="text-align: right" colspan="2"><b>' . formatCurrency($total_price_cost_other) . '</b></td>

		</tr>';

            $table_cost_other .= '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên chi phí</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
                . $data_other_cost . $footer .
                '</tbody>
        </table>';
        }

        if (floatval($this->delivery_cost_before_discount) > 0) {
            $this->setIndex($this->index += 1);
            $table_delivery_cost .= '
            <br><div class="page-break"></div><b style="margin-bottom: 10px; display: block">' . intToNumberRoman($this->index) . '. VẬN CHUYỂN</b>
            <table  style="width: 100%; boder-top:none">
              <thead>
              <tr>
                    <td style="text-align: center;"></td>
                    <td style="text-align: left;">Chi phí vận chuyển</td>
                    <td colspan="4" style="text-align: right"><b>' . formatCurrency($this->delivery_cost + $this->delivery_cost_extra) . '</b></td>
               </tr>
              </thead>

            </table>';
        }

        return $table_cost_service . '<br>' . $table_cost_other  . $table_delivery_cost;
    }

    public function getCostHasDiscountAttribute()
    {
        foreach ($this->costs as $c) {
            if ($c->value_discount > 0) return true;
        }
        return false;
    }

    public function getSummaryAttribute()
    {
        $result = '<div class="page-break"></div><b style="margin-bottom: 10px; display: block">'.intToNumberRoman($this->index + 1).'. THANH TOÁN</b>';

        // tổng tiền chi phí
        $total_value_cost = $this->costs->sum(function ($cost) {
            return $cost->price + $cost->value_extra;
        });
        // tổng tiền hàng hóa
        $total_cost = $this->products->sum(function ($product) {
            return $product->total_amount + $product->extra_cost;
        });

        $total_discount = $this->delivery_cost_discount + $this->costs->sum('value_discount') + $this->sale_invoice;

        $footer = '';
//        if ($this->delivery_cost + $this->delivery_cost_extra > 0) {
//            $footer = $footer . '<tr>
//                <td style=" width: 40px"></td>
//                <td style="text-align: left; " colspan="4"><b>Chi phí vận chuyển</b></td>
//                <td style="text-align: right;"  colspan="3"><b>' . formatCurrency($this->delivery_cost + $this->delivery_cost_extra) . '</b></td>
//			</tr>';
//        }

        if (floatval($this->sale_invoice) > 0 || floatval($this->delivery_cost_discount) > 0 || floatval($this->costs->sum('value_discount')) > 0) {
            $footer = $footer . '<tr>
    <td style=" width: 40px"></td>
                <td style="text-align: left;"  colspan="4"><b>Tổng thành tiền</b></td>

                <td style="text-align: right; " colspan="3"><b>' . formatCurrency($total_cost +
                    $this->delivery_cost + $this->delivery_cost_extra + $total_value_cost) . '</b></td>
			</tr>';
            $footer = $footer . '<tr>
  <td style=" width: 40px"></td>
				<td style="text-align: left;" colspan="4"><b>Giảm giá</b></td>
				<td style="text-align: right;" colspan="3"><b>' . formatCurrency($total_discount) . '</b></td>
			</tr>';
        }
        if ($this->vat_percent > 0) {
            $footer = $footer . '<tr>
                <td style=" width: 40px"></td>
				<td style="text-align: left;" colspan="4"><b>' . ($this->sale_invoice > 0 ? 'Tổng tiền sau giảm giá' : 'Thành tiền') . '</b></td>
				<td style="text-align: right;" colspan="3"><b>' . formatCurrency($this->cost_before_vat) . '</b></td>
			</tr>';
            $footer = $footer . '<tr>
<td style=" width: 40px"></td>
                <td style="text-align: left"  colspan="4"><b>VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
                <td style="text-align: right"  colspan="3"><b>' . formatCurrency($this->vat_cost) . '</b></td>
			</tr>';
        }
        $footer = $footer . '<tr>
<td style=" width: 40px"></td>
				<td style="text-align: left;" colspan="4"><b>Tổng thanh toán</b></td>
				<td style="text-align: right; " colspan="3"><b>' . formatCurrency($this->payed_cost) . '</b></td>
			</tr>';
        $result .= '<table style="width: 100%">
			<tbody>'
            . $footer .
            '</tbody>
		</table>';
        return $result;
    }

    // Lấy dữ liệu xuất docx
    // public function getDocxDataAttribute($value)
    // {
    //     $result = [];
    //     $result['NGAY'] = Carbon::parse($this->created_at)->day;
    //     $result['THANG'] = Carbon::parse($this->created_at)->month;
    //     $result['NAM'] = Carbon::parse($this->created_at)->year;
    //     $result['SO_HOP_DONG'] = $this->code;
    //     $result['KHACH_HANG'] = $this->customer_name;
    //     $result['DIA_CHI_KHACH_HANG'] = $this->invoice_export_address ? $this->invoice_export_address : $this->customer_address;
    //     $result['DIEN_THOAI_KHACH_HANG'] = createHolder($this->customer_mobile, 40, '<w:t xml:space="preserve"> </w:t>');
    //     $result['FAX_KHACH_HANG'] = $this->customer_fax;
    //     $result['STK_KHACH_HANG'] = $this->account_number.($this->bank_name ? ' tại '.$this->bank_name.($this->bank_branch ? ' - Chi nhánh '.$this->bank_branch : '') : '');
    //     $result['MST_KHACH_HANG'] = $this->identity_card_number;
    //     $result['CMND_KHACH_HANG'] = $this->identity_card_number;
    //     $result['NGUOI_DAI_DIEN'] = createHolder($this->deputy_name, 40, '<w:t xml:space="preserve"> </w:t>');
    //     $result['CHUC_VU_NGUOI_DAI_DIEN'] = $this->deputy_role;
    //     $result['NGUOI_THEO_DOI_BEN_A'] = $this->customer_contact_name;
    //     $result['NVKD'] = createHolder($this->employee_create->fullname, 40, " ");
    //     $result['THANH_TIEN'] = formatCurrency($this->cost_after_sale + $this->total_extra_cost + $this->sale_invoice);
    //     $result['THANH_TIEN_SAU_GIAM_GIA'] = formatCurrency($this->cost_after_sale + $this->total_extra_cost);
    //     $result['GIAM_GIA_DON_HANG'] = formatCurrency($this->sale_invoice);
    //     $result['VAT'] = formatCurrency($this->vat_percent);
    //     $result['THUE_VAT'] = formatCurrency($this->vat_cost);
    //     $result['TONG_CONG'] = formatCurrency($this->payed_cost);
    //     $result['THANH_TOAN'] = $this->payment_print_docx;
    //     $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)).'<w:t xml:space="preserve"> </w:t>';
    //     $result['CHI_PHI_VAN_CHUYEN'] = formatCurrency($this->delivery_cost);
    //     $result['STK_CONG_TY'] = $this->company_account_number.' tại '.$this->company_bank_name.' - Chi nhánh '.$this->company_bank_branch;
    //     $result['NGUOI_DAI_DIEN_CONG_TY'] = createHolder(mb_strtoupper($this->approver->fullname, "UTF-8"), 40, '<w:t xml:space="preserve"> </w:t>');
    //     $result['CHUC_VU_NGUOI_DAI_DIEN_CONG_TY'] = $this->approver_role;
    //     $result['TEN_CONG_TY'] = $this->company_name;
    //     $result['SDT_CONG_TY'] = $this->company_phone;
    //     $result['DIA_CHI_CONG_TY'] = $this->company_address;
    //     $result['MST_CONG_TY'] = $this->company_tax_code;
    //     return $result;
    // }

    // public function getDocxProductsAttribute($value)
    // {
    //     $products = $this->products;
    //     $promotions = $this->promotions;
    //     $all_products = [];
    //     $index = 1;
    //     foreach ($products as $product) {
    //         $item = [
    //             'index' => $index,
    //             'product_name' => $product->product_name,
    //             'model' => $product->model_name,
    //             'attribute' => $product->attribute_docx,
    //             'extra_content_docx' => $product->extra_content_docx,
    //             'unit' => $product->unit ? $product->unit->name : '',
    //             'quantity' => formatCurrency($product->quantity),
    //             'price' => formatCurrency($product->price + $product->extra_cost / $product->quantity),
    //             'total_amount' => formatCurrency($product->total_amount + $product->extra_cost),
    //             'sale_amount' => '0',
    //             'amount_after_sale' => formatCurrency($product->total_amount + $product->extra_cost)
    //         ];
    //         array_push($all_products, $item);
    //         $index++;
    //     }
    //     foreach ($promotions as $product) {
    //         $item = [
    //             'index' => $index,
    //             'product_name' => $product->product_name,
    //             'model' => $product->model_name,
    //             'attribute' => $product->attribute,
    //             'extra_content_docx' => $product->extra_content_docx,
    //             'unit' => $product->unit ? $product->unit->name : '',
    //             'quantity' => formatCurrency($product->quantity),
    //             'price' => formatCurrency($product->price + $product->extra_cost / $product->quantity),
    //             'total_amount' => formatCurrency($product->total_amount + $product->extra_cost),
    //             'sale_amount' => formatCurrency($product->sale_amount),
    //             'amount_after_sale' => formatCurrency($product->amount_after_sale + $product->extra_cost)
    //         ];
    //         array_push($all_products, $item);
    //         $index++;
    //     }
    //     return $all_products;
    // }

    public function getProductTableAttribute($value)
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td>' . $product->model_name . '</td>';
            $data = $data . '<td>' . $product->attribute . '</td>';
            $data = $data . '<td>' . formatCurrency($product->quantity) . " " . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->adjusted_price + $product->extra_cost / $product->quantity) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->total_amount + $product->extra_cost) . '</td>';
            $data = $data . '</tr>';
        }
        $footer = '';
        $footer = $footer . '<tr>
			<td colspan="5" style="text-align: center"><b>Thành tiền</b></td>
			<td colspan="2" style="text-align: right"><b>' . formatCurrency($this->cost_after_commission + $this->sale_invoice) . '</b></td>
		</tr>';
        if ($this->sale_invoice > 0) {
            $footer = $footer . '<tr>
				<td colspan="5" style="text-align: center"><b>Giảm giá</b></td>
				<td colspan="2" style="text-align: right"><b>' . formatCurrency($this->sale_invoice) . '</b></td>
			</tr>';
            $footer = $footer . '<tr>
				<td colspan="5" style="text-align: center"><b>Thành tiền sau giảm giá</b></td>
				<td colspan="2" style="text-align: right"><b>' . formatCurrency($this->cost_after_commission) . '</b></td>
			</tr>';
        }
        if ($this->vat_percent > 0) {
            $footer = $footer . '<tr>
				<td colspan="5" style="text-align: center"><b>VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
				<td colspan="2" style="text-align: right"><b>' . formatCurrency($this->cost_after_commission * $this->vat_percent / 100) . '</b></td>
			</tr>';
            $footer = $footer . '<tr>
				<td colspan="5" style="text-align: center"><b>Tổng cộng</b></td>
				<td colspan="2" style="text-align: right"><b>' . formatCurrency($this->cost_after_commission * (100 + $this->vat_percent) / 100) . '</b></td>
			</tr>';
        }
        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 40px"><b>STT</b></td>
                <td style="text-align: center; width: 80px"><b>Tên sản phẩm</b></td>
                <td style="text-align: center; width: 50px"><b>Model (Code)</b></td>
                <td style="text-align: center"><b>Thông số kỹ thuật</b></td>
                <td style="text-align: center"><b>SL</b></td>
                <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
            </tr>'
            . $data . $footer .
            '</tbody>
        </table>';
        return $result;
    }

    public function getProductTableWithoutAttributeAttribute($value)
    {//
        $data = '<div class="page-break"></div><b style="margin-bottom: 10px; display: block">I. HÀNG HÓA - DỊCH VỤ</b>';
        $products = $this->products;
        $isNotHDTL = $this->type != self::HOP_DONG_THANH_LY;
        $total_cost = 0 ;
        foreach ($products as $index => $product) {
            $total_cost += ($product->total_amount + $product->extra_cost);
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' .
                '<p>' . $product->product_name . '</p>' .
                '<p>Model: ' . $product->model_name . '</p>' .
                '<p>Thương hiệu: ' . $product->brand_name . '</p>' .
                '<p>Xuất xứ: ' . $product->origin_name . '</p>' .
                '</td>';
            $data = $data . '<td>' . formatCurrency($product->quantity) . " " . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->adjusted_price + $product->extra_cost / $product->quantity) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->total_amount + $product->extra_cost) . '</td>';
            if ($isNotHDTL) $data = $data . '<td style="vertical-align: top">' . $product->guarantee_data . '</td>';
            $data = $data . '</tr>';
        }

        $footer = '';
        $footer = $footer . '<tr>
            <td></td>
			<td colspan="3" style="text-align: left"><b>Tổng tiền hàng</b></td>
			<td colspan="1" style="text-align: right"><b>' . formatCurrency($total_cost) . '</b></td>'
            . ($isNotHDTL ? '<td></td>' : '') .
            '</tr>';
//        if ($this->sale_invoice > 0) {
//            $footer = $footer . '<tr>
//                <td></td>
//				<td colspan="3" style="text-align: left"><b>Giảm giá</b></td>
//				<td colspan="1" style="text-align: right"><b>' . formatCurrency($this->sale_invoice) . '</b></td>'
//                . ($isNotHDTL ? '<td></td>' : '') .
//                '</tr>';
//            $footer = $footer . '<tr>
//                <td></td>
//				<td colspan="3" style="text-align: left"><b>Thành tiền sau giảm giá</b></td>
//				<td colspan="1" style="text-align: right"><b>' . formatCurrency($this->cost_after_commission - $this->sale_invoice) . '</b></td>'
//                . ($isNotHDTL ? '<td></td>' : '') .
//                '</tr>';
//        }
//        if ($this->vat_percent > 0) {
//            $footer = $footer . '<tr>
//                <td></td>
//				<td colspan="3" style="text-align: left"><b>VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
//				<td colspan="1" style="text-align: right"><b>' . formatCurrency($this->cost_after_commission * $this->vat_percent / 100) . '</b></td>'
//                . ($isNotHDTL ? '<td></td>' : '') .
//                '</tr>';
//            $footer = $footer . '<tr>
//                <td></td>
//				<td colspan="3" style="text-align: left"><b>Tổng cộng</b></td>
//				<td colspan="1" style="text-align: right"><b>' . formatCurrency(($this->cost_after_commission - $this->sale_invoice) + ($this->cost_after_commission * $this->vat_percent / 100)) . '</b></td>'
//                . ($isNotHDTL ? '<td></td>' : '') .
//                '</tr>';
//        }
        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 40px"><b>STT</b></td>
                <td style="text-align: center"><b>Tên sản phẩm</b></td>
                <td style="text-align: center"><b>SL</b></td>
                <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>'
            . ($isNotHDTL ? '<td style="text-align: center"><b>Bảo hành</b></td>' : '') .
            '</tr>'
            . $data . $footer .
            '</tbody>
        </table>';

        return $result;
    }

    public function getProductTableWithoutGuaranteeAttribute($value)
    {
        $data = '';
        $products = $this->products;
        $total_cost = 0;
        foreach ($products as $index => $product) {
            $total_cost += ($product->total_amount + $product->extra_cost);

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' .
                '<p>' . $product->product_name . '</p>' .
                '<p>Model: ' . $product->model_name . '</p>' .
                '<p>Thương hiệu: ' . $product->brand_name . '</p>' .
                '</td>';
            $data = $data . '<td>' . formatCurrency($product->quantity) . " " . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->adjusted_price + $product->extra_cost / $product->quantity) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->total_amount + $product->extra_cost) . '</td>';
            $data = $data . '</tr>';
        }
        $footer = '';
        $footer = $footer . '<tr>
			<td colspan="3" style="text-align: center"><b>Thành tiền</b></td>
			<td colspan="2" style="text-align: right"><b>' . formatCurrency($total_cost) . '</b></td>
		</tr>';
//        if ($this->sale_invoice > 0) {
//            $footer = $footer . '<tr>
//				<td colspan="3" style="text-align: center"><b>Giảm giá</b></td>
//				<td colspan="2" style="text-align: right"><b>' . formatCurrency($this->sale_invoice) . '</b></td>
//			</tr>';
//            $footer = $footer . '<tr>
//				<td colspan="3" style="text-align: center"><b>Thành tiền sau giảm giá</b></td>
//				<td colspan="2" style="text-align: right"><b>' . formatCurrency($this->cost_after_commission) . '</b></td>
//			</tr>';
//        }
//        if ($this->vat_percent > 0) {
//            $footer = $footer . '<tr>
//				<td colspan="3" style="text-align: center"><b>VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
//				<td colspan="2" style="text-align: right"><b>' . formatCurrency($this->cost_after_commission * $this->vat_percent / 100) . '</b></td>
//			</tr>';
//            $footer = $footer . '<tr>
//				<td colspan="3" style="text-align: center"><b>Tổng cộng</b></td>
//				<td colspan="2" style="text-align: right"><b>' . formatCurrency($this->cost_after_commission * (100 + $this->vat_percent) / 100) . '</b></td>
//			</tr>';
//        }
        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 40px"><b>STT</b></td>
                <td style="text-align: center"><b>Tên sản phẩm</b></td>
                <td style="text-align: center"><b>SL</b></td>
                <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
            </tr>'
            . $data . $footer .
            '</tbody>
        </table>';

        return $result;
    }

    public function getExcelExtraContent($index)
    {
        $result = [];
        $result['SO_PHU_LUC'] = '1' . chr($index + 65) . '/' . $this->code;
        $result['SO_HOP_DONG'] = $this->code;
        $result['HANG_HOA'] = $this->quotations[$index]->products;
        $result['DIA_CHI_GIAO_HANG'] = $this->quotations[$index]->delivery_place;
        $result['NGUOI_TAO'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_TAO'] = $this->employee_create->info->telephone;
        return $result;
    }

    public function getExcelExtraContentPromotionAttribute($value)
    {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
        $result['HANG_HOA'] = $this->promotions;
        $result['NGUOI_TAO'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_TAO'] = $this->employee_create->info->telephone;
        return $result;
    }

    public function getExcelExtraContentProductAttribute($value)
    {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
        $result['NGUOI_TAO'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_TAO'] = $this->employee_create->info->telephone;

        $all_products = [];
        $products = $this->products;
        $result['HANG_HOA'] = $products;
        return $result;
    }

    public function getPaymentPrintDocxAttribute($value)
    {
        $result = "";
        foreach ($this->payments as $index => $payment) {
            $result = $result . '</w:t></w:r><w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/></w:rPr><w:t xml:space="preserve">- Thanh toán lần ' . ($index + 1) . ': </w:t></w:r><w:r><w:t> ';
            $result = $result .
                '<w:r>
                    <w:rPr>
                        <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
                    </w:rPr>
                    <w:t>Bên mua thanh toán cho Bên bán ' . formatCurrency($payment->percent) . '% tổng giá trị hợp đồng, tương đương số tiền là: ' . formatCurrency($payment->amount) . ' đồng (Bằng chữ: ' . ucfirst(convertNumberToWords($payment->amount)) . ' đồng) ' . $payment->addition_content . '<w:br/></w:t>
                </w:r>';
        }
        return $result;
    }

    public function getPaymentPrintAttribute($value)
    {
        $result = "";
        foreach ($this->payments as $index => $payment) {
            $title = (count($this->payments) > 1) ? '- Thanh toán lần ' . ($index + 1) : '- Thanh toán';
            $result = $result . '<b>' . $title . ':</b> ';
            $result = $result . ' Bên mua thanh toán cho Bên bán ' . formatCurrency($payment->percent) . '% tổng giá trị hợp đồng, tương đương số tiền là: ' . formatCurrency($payment->amount) . ' đồng (Bằng chữ: ' . ucfirst(convertNumberToWords($payment->amount)) . ' đồng) ' . $payment->addition_content . '<br>';
        }
        return $result;
    }

    public function getExtraContent($index, $price = 0)
    {
        $result = [];
        $result['SO_PHU_LUC'] = '1' . chr($index + 65) . '/' . $this->code;
        $result['DIA_CHI_GIAO_HANG'] = $this->quotations[$index]->delivery_place;
        $result['SO_HOP_DONG'] = $this->code;
        $result['CHI_TIET'] = $price != 1 ? $this->quotations[$index]->product_table_for_extra_content : $this->quotations[$index]->product_table_for_extra_content_with_price;
        $result['NGUOI_TAO'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_TAO'] = $this->employee_create->info->telephone;
        return $result;
    }

    public function getExtraContentPromotionAttribute($value)
    {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
        $result['CHI_TIET'] = $this->product_table_for_extra_content_promotion;
        $result['NGUOI_TAO'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_TAO'] = $this->employee_create->info->telephone;
        return $result;
    }

    public function getProductTableForExtraContentPromotionAttribute($value)
    {
        $data = '';
        $products = ContractPromotion::where('contract_id', $this->id)->with(['brand', 'origin'])->get();
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data .
                '<td>
                    <div><b>' . $product->product_name . '</b><hr></div>
                    <span>Thương hiệu: ' . $product->brand->name . '</span><br>
                    <span>Xuất xứ: ' . $product->origin->name . '</span><br>' .
                '</td>';
            $data = $data . '<td style="vertical-align: top">' . $product->model_name . '</td>';
            $data = $data . '<td style="vertical-align: center">' . formatCurrency($product->quantity) . ' ' . $product->unit->name . '</td>';
            $data = $data . '<td style="vertical-align: center">' . formatCurrency($product->total_amount) . '</td>';
            $data = $data . '<td style="vertical-align: center">0</td>';
            $data = $data . '<td style="vertical-align: top; text-align: center">';
            $data = $data . ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
            $data = $data . '</td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Giá bán (VNĐ)</b></td>
                    <td style="text-align: center"><b>Giá khuyến mãi (VNĐ)</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function getExtraContentProductAttribute($value)
    {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
        $result['CHI_TIET'] = $this->product_table_for_extra_content_product;
        $result['NGUOI_TAO'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_TAO'] = $this->employee_create->info->telephone;
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['TEN_CONG_TY'] = $this->company_name;
        $result['STK_CONG_TY'] = $this->company_account_number . ' tại ' . $this->company_bank_name . ' - Chi nhánh ' . $this->company_bank_branch;
        return $result;
    }

    public function getScheduleProductAttribute()
    {
        $result = [];
        $result['DANH_SACH_SAN_PHAM'] = $this->schedule_product_table;
        return $result;
    }

    public function getScheduleProductTableAttribute($value)
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td style="text-align: center">' . $product->product_name . '</td>';
            $data = $data . '<td style="text-align: center">' . $product->code . '</td>';

            $data = $data . '<td style="vertical-align: top">' . $product->unit_name . '</td>';

            $data = $data . '<td style="vertical-align: top">' . number_format($product->price) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . number_format($product->adjusted_price) . '</td>';

            $data = $data . '<td style="vertical-align: top">' . $product->note . '</td>';
            $data = $data . '</tr>';
        }
        return '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>TÊN HÀNG</b></td>
                    <td style="text-align: center"><b>MÃ HÀNG</b></td>
                    <td style="text-align: center"><b>ĐƠN VỊ TÍNH</b></td>
                    <td style="text-align: center"><b>GIÁ BÁN LẺ NIÊM YẾT</b></td>
                    <td style="text-align: center"><b>GIÁ ĐẠI LÝ</b></td>
                    <td style="text-align: center"><b>GHI CHÚ</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
    }

    public function getProductTableForExtraContentProductAttribute()
    {
        $data = '';
        $products = $this->products;
        $total_cost = 0;
        $isNotHDTL = $this->type != self::HOP_DONG_THANH_LY;
        foreach ($products as $index => $product) {
            $total_cost += ($product->total_amount + $product->extra_cost);
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td><b>'
                . $product->product_name .
                '</b><br>Model: ' . $product->model_name . '<br>' . $product->attribute .
                '</td>';
            $data = $data . '<td>' . formatCurrency($product->quantity) . " " . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->adjusted_price + $product->extra_cost / $product->quantity) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->total_amount + $product->extra_cost) . '</td>';
            if ($isNotHDTL) $data = $data . '<td>' . $product->guarantee_data . '</td>';
            $data = $data . '</tr>';
        }
        $footer = '';
        $footer = $footer . '<tr>
			<td colspan="3" style="text-align: center"><b>Thành tiền</b></td>
			<td colspan="2" style="text-align: right"><b>' . formatCurrency($total_cost) . '</b></td>'
            . ($isNotHDTL ? '<td></td>' : '') .
            '</tr>';
        if ($this->sale_invoice > 0) {
            $footer = $footer . '<tr>
				<td colspan="3" style="text-align: center"><b>Giảm giá</b></td>
				<td colspan="2" style="text-align: right"><b>' . formatCurrency($this->sale_invoice) . '</b></td>'
                . ($isNotHDTL ? '<td></td>' : '') .
                '</tr>';
            $footer = $footer . '<tr>
				<td colspan="3" style="text-align: center"><b>Thành tiền sau giảm giá</b></td>
				<td colspan="2" style="text-align: right"><b>' . formatCurrency($total_cost - $this->sale_invoice) . '</b></td>'
                . ($isNotHDTL ? '<td></td>' : '') .
                '</tr>';
        }
        if ($this->vat_percent > 0) {
            $footer = $footer . '<tr>
				<td colspan="3" style="text-align: center"><b>VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
				<td colspan="2" style="text-align: right"><b>' . formatCurrency(($total_cost - $this->sale_invoice) * $this->vat_percent / 100) . '</b></td>'
                . ($isNotHDTL ? '<td></td>' : '') .
                '</tr>';
            $footer = $footer . '<tr>
				<td colspan="3" style="text-align: center"><b>Tổng cộng</b></td>
				<td colspan="2" style="text-align: right"><b>' . formatCurrency(($total_cost - $this->sale_invoice) * (100 + $this->vat_percent) / 100) . '</b></td>'
                . ($isNotHDTL ? '<td></td>' : '') .
                '</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td><b>STT</b></td>
                    <td><b>Tên sản phẩm</b></td>
                    <td><b>SL</b></td>
                    <td><b>Đơn giá (VNĐ)</b></td>
                    <td><b>Thành tiền (VNĐ)</b></td>'
            . ($isNotHDTL ? '<td style="text-align: center"><b>Bảo hành</b></td>' : '') .
            '</tr>
            </thead>
            <tbody>'
            . $data . $footer .
            '</tbody>
        </table>';
        return $result;
    }

    public function getProductTableAnnexesAttribute()
    {
        $data = '';
        $products = $this->products;

        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td><b>'
                . $product->product_name .
                '</b><br>Model: ' . $product->model_name . '<br>' . $product->attribute .
                '</td>';
            $data = $data . '<td>' . formatCurrency($product->quantity) . " " . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->adjusted_price + $product->extra_cost / $product->quantity) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->total_amount + $product->extra_cost) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($this->vat_percent) . '%'. '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->total_amount + $product->extra_cost +  (($product->total_amount + $product->extra_cost) * $this->vat_percent/100)). '</td>';
            $data = $data . '<td>' . ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '') . '</td>';
            $data = $data . '</tr>';
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td><b>STT</b></td>
                    <td><b>Tên sản phẩm</b></td>
                    <td><b>ĐVT/đóng gói</b></td>
                    <td><b>Đơn giá chưa VAT</b></td>
                    <td><b>Thành tiền chưa VAT</b></td>
                    <td><b>Thuế VAT</b></td>
                    <td><b>Tổng cộng</b></td>
                    <td><b>Hình ảnh tham khảo</b></td>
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
        $contracts = Contract::query()->select([
            'id', 'code', 'customer_id', 'created_by', 'approver_id', 'parent_contract_id', 'approved_date', 'valid_date', 'valid_approver_id', 'payed_cost', 'status', 'type', 'created_at'
        ])->with([
            'customer',
            'employee_create.info',
            'parent_contract' => function ($q) {
                $q->select(['id', 'code', 'type']);
            },
            'approver' => withInfo(),
            'valid_approver' => withInfo(),
            'quotations',
            // 'product_prepick_requests',
            // 'product_export_requests.products',
            // 'settlement_contract'
        ])->where('status', '!=', 0);

        if ($request->is_liquidation_contract) {
            $contracts = $contracts->where('type', self::HOP_DONG_THANH_LY);
        }
        $request_type = $request->type;
        $user_id = Auth::user()->id;
        if ($request_type == 'approve') {
            $contracts = $contracts->whereIn('status', [1, 2, 6, 7, 8, 9])->where('approver_id', $user_id);
        } else if ($request_type == 'approved') {
            $contracts = $contracts->whereIn('status', [1, 6, 7, 8, 9])->where('approver_id', $user_id);
        } else if ($request_type == 'rejected') {
            $contracts = $contracts->where('status', 5)->where('approver_id', $user_id);
        } else if ($request_type == 'waiting') {
            $contracts = $contracts->where('status', 2)->where('approver_id', $user_id);
        } else if ($request_type == 'valid_approved') {
            $contracts = $contracts->where('status', 6)->where('valid_approver_id', $user_id);
        } else if ($request_type == 'valid_waiting') {
            $contracts = $contracts->where('status', 7)->where('valid_approver_id', $user_id);
        } else if ($request_type == 'department') {
            if (Auth::user()->isRole('Trưởng phòng'))
                $contracts = $contracts->whereIn('created_by', Auth::user()->department_members)->where('status', '!=', 3);
        } else if ($request_type == 'all') {
            if (Auth::user()->can('Xem tất cả hợp đồng')) {
                if (!empty($request->company)) {
                    $employees = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                        ->where('company_id', $request->company)
                        ->select(['e.id'])
                        ->pluck('id')
                        ->toArray();
                    $contracts = $contracts->whereIn('created_by', $employees);
                }
            } else if (Auth::user()->can('Xem hợp đồng công ty')) {
                $contracts = $contracts->whereIn('created_by', Auth::user()->company_members);
            } else if (Auth::user()->can('Xem hợp đồng phòng')) {
                $department_ids = EmployeeManageDepartment::where('employee_id', $user_id)->pluck('department_id')->toArray();
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->whereIn('department_id', $department_ids)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $contracts = $contracts->whereIn('created_by', $employee_ids);
            } else if (Auth::user()->can('Xem hợp đồng bộ phận')) {
                $part_ids = EmployeeManagePart::where('employee_id', $user_id)->pluck('part_id')->toArray();
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->whereIn('part_id', $part_ids)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $contracts = $contracts->whereIn('created_by', $employee_ids);
            } else $contracts = $contracts->where('created_by', $user_id);
            $contracts->where('status', '!=', 3)
                ->where('created_by', '!=', config('admin'));
            if (!empty($request->exept_contract)) {
                $contracts->where('type', '!=', $request->exept_contract);
            }
            if (!empty($request->department)) {
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->where('department_id', $request->department)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $contracts = $contracts->whereIn('created_by', $employee_ids);
            }
        } else if ($request_type == 'can_export') {
            $contracts = $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::DON_HANG)->where('status', 1);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::DON_HANG_THANH_LY)->where('status', 1);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->where('status', 6);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_THANH_LY)->where('status', 6);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_NGUYEN_TAC)->where('status', 1);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::PL_BO_SUNG)->where('status', 6);
                });
            })->where('created_by', $user_id);
        } else if ($request_type == 'can_prepick') {
            $contracts = $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->whereIn('status', [1, 6, 7]);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_THANH_LY)->whereIn('status', [1, 6, 7]);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_NGUYEN_TAC)->where('status', 1);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::PL_BO_SUNG)->whereIn('status', [1, 6, 7]);
                });
            })->where('created_by', $user_id);
        } else if ($request_type == 'can_annex') {
            $contracts = $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->where('status', 6);
                });
            })->where('created_by', $user_id);
        } else if ($request_type == 'sale_order_annex') {
            $contracts = $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::DON_HANG)->where('status', 1);
                });
            })->where('created_by', $user_id);
        } else if ($request_type == 'can_term_annex') {
            $contracts = $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->where('status', 6);
                });
            })->where('created_by', $user_id);;
        } else if (($request_type == 'install_estimate' || $request_type == 'need_install') && Auth::user()->can('Dự toán chi phí lắp đặt')) {
            $contracts = $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::DON_HANG)->where('status', self::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::DON_HANG_THANH_LY)->where('status', self::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->where('status', self::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_THANH_LY)->where('status', self::CO_HIEU_LUC);
                });
            })
                ->whereIn('created_by', Auth::user()->company_members)
                ->where('need_install', true);
            if ($request_type == 'install_estimate') {
                $contracts = $contracts->where('install_estimate_status', self::CHUA_DU_TOAN_LAP_DAT);
            }
        } else if ($request_type == 'need_design') {
            $contracts = $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::DON_HANG)->where('status', self::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::DON_HANG_THANH_LY)->where('status', self::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->where('status', self::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_THANH_LY)->where('status', self::CO_HIEU_LUC);
                });
            })
                ->whereIn('created_by', Auth::user()->company_members)
                ->where('ground_design_time_amount', '!=', null);
        } else if ($request_type == 'need_supervision') {
            $contracts = $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::DON_HANG)->where('status', self::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::DON_HANG_THANH_LY)->where('status', self::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->where('status', self::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_THANH_LY)->where('status', self::CO_HIEU_LUC);
                });
            })
                ->whereIn('created_by', Auth::user()->company_members)
                ->where('construction_supervision_time_amount', '!=', null);
        } else if ($request_type == 'declare-debt-beginning' && !empty($request->customer)) {
            $contracts->whereIn('status', [self::DA_DUYET, self::CO_HIEU_LUC]);
        } else if ($request_type == 'create_bill') {
            $contracts->where('status', '!=', self::DANG_TAO)
                ->where('created_by', $user_id);
        } else if ($request_type == 'create_bill_not_auth') {
            $contracts->where('status', '!=', self::DANG_TAO);
        } else if ($request_type == 'has_costs' || $request_type == 'has_revenue_costs') {
            $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->whereIn('status', [1, 6, 7]);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_THANH_LY)->whereIn('status', [1, 6, 7]);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_NGUYEN_TAC)->where('status', 1);
                });
            })
                ->whereHas('costs.cost', function ($q) use ($request_type) {
                    $q->where('revenue_calculation', $request_type == 'has_revenue_costs');
                })
                ->where('created_by', $user_id);
        } else if ($request_type == 'liquidation_record') {
            $contracts = $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->where('status', self::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_NGUYEN_TAC)->where('status', self::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_THANH_LY)->where('status', self::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::PL_BO_SUNG)->where('status', self::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::PL_HDNT)->where('status', self::DA_DUYET);
                });
            })
                ->where('created_by', $user_id);
        } else if ($request_type == 'handover_record') {
            $contracts = $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->where('status', self::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_NGUYEN_TAC)->where('status', self::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::DON_HANG)->where('status', self::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_THANH_LY)->where('status', self::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::PL_BO_SUNG)->where('status', self::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::PL_HDNT)->where('status', self::DA_DUYET);
                });
            })->whereIn('created_by', Auth::user()->company_members);
        } else if ($request_type == 'can_settlement_contract') {
            $contracts = $contracts->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->whereIn('status', [self::CO_HIEU_LUC, self::DA_THANH_LY]);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_NGUYEN_TAC)->whereIn('status', [self::DA_DUYET, self::DA_THANH_LY]);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::DON_HANG)->whereIn('status', [self::DA_DUYET, self::DA_THANH_LY]);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::HOP_DONG_THANH_LY)->whereIn('status', [self::CO_HIEU_LUC, self::DA_THANH_LY]);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::PL_BO_SUNG)->whereIn('status', [self::CO_HIEU_LUC, self::DA_THANH_LY]);
                })->orWhere(function ($q1) {
                    $q1->where('type', self::PL_HDNT)->whereIn('status', [self::DA_DUYET, self::DA_THANH_LY]);
                });
            })->whereIn('created_by', Auth::user()->company_members);;
        } else $contracts = $contracts->where('created_by', $user_id);


        if (!empty($request->contract_type)) {
            $contracts = $contracts->where('type', $request->contract_type);
        }

        if (!empty($request->startDate)) {
            $contracts = $contracts->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $contracts = $contracts->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->parent_contract)) {
            $ids = Contract::where('code', 'like', '%' . $request->parent_contract . '%')->pluck('id')->toArray();
            $contracts = $contracts->whereIn('parent_contract_id', array_unique($ids));
        }

        if (!empty($request->productName)) {
            $ids = ContractProduct::where('product_name', 'like', '%' . $request->productName . '%')->pluck('contract_id')->toArray();
            $contracts = $contracts->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = ContractProduct::where('code', 'like', '%' . $request->productCode . '%')->pluck('contract_id')->toArray();
            $contracts = $contracts->whereIn('id', array_unique($ids));
        }

        if (!empty($request->code)) {
            $contracts = $contracts->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->customer)) {
            $contracts = $contracts->where('customer_id', $request->customer);
        }

        if (!empty($request->created_by_name)) {
            $contracts = $contracts->whereHas('employee_create.info', function ($sql) use ($request) {
                $sql->where('fullname', 'like', "%$request->created_by_name%");
            });
        }

        if (!empty($request->department_name)) {
            $contracts = $contracts->where('department_name', 'like', "%$request->department_name%");
        }

        if (!empty($request->approver_id)) {
            $contracts = $contracts->where('approver_id', $request->approver_id);
        }

        if (!empty($request->created_by)) {
            $contracts = $contracts->where('created_by', $request->created_by);
        }

        if (!empty($request->status)) {
            $contracts = $contracts->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $contracts = $contracts->orderBy('created_at', 'DESC');
        }
        return $contracts;
    }

    public static function getContractByCustomer($type, $customerId)
    {
        return self::query()->where(['type' => $type, 'customer_id' => $customerId])->latest()->get();
    }

    public function getSumQtyAttribute()
    {
        $result = 0;
        foreach ($this->products as $p) {
            $result += $p->quantity;
        }
        return $result;
    }

    public function getSumCostDiscountAttribute()
    {
        return $this->sum_cost_before_discount - $this->sum_cost_after_discount;
    }

    public function getTotalDiscountAttribute()
    {
        return $this->sale_invoice + $this->sum_cost_discount + $this->delivery_cost_discount;
    }

    public function getTotalAfterDiscountAttribute()
    {
        return $this->cost_after_sale + $this->sum_cost_after_discount + $this->delivery_cost;
    }

    public function getProductNetPriceAttribute()
    {
        $result = 0;
        if ($this->type == self::HOP_DONG_THANH_LY || $this->type == self::DON_HANG_THANH_LY) {
            foreach ($this->products as $p) {
                $result += $p->net_price_liquidation;
            }
        } else {
            foreach ($this->products as $p) {
                $result += $p->net_price;
            }
        }
        return $result;
    }

    public function getCostNetPriceAttribute()
    {
        $result = 0;
        foreach ($this->costs as $c) {
            $result += $c->net_price;
        }
        return $result;
    }

    public function getNetPriceAttribute()
    {
        return $this->product_net_price + $this->cost_net_price;
    }

    public function getTotalPriceAttribute()
    {
        return $this->total_cost + $this->sum_cost_before_discount + $this->delivery_cost_before_discount;
    }

    public function getProductSaleQuotaAttribute()
    {
        return $this->total_cost - $this->product_net_price;
    }

    public function getCostSaleQuotaAttribute()
    {
        return $this->sum_cost_after_discount - $this->cost_net_price;
    }

    public function getSaleQuotaAttribute()
    {
        return $this->product_sale_quota + $this->cost_sale_quota + $this->delivery_cost;
    }

    public function getSaleFundRemainAttribute()
    {
        return $this->cost_before_vat - $this->net_price - $this->commission_cost - $this->total_extra_cost;
    }

    public function getCommissionCostReduceAttribute()
    {
        return round($this->total_extra_cost * $this->commission_cost_percent / 100);
    }

    public function getTakeFromExtraAttribute()
    {
        return $this->vat_extra_cost + $this->commission_cost_reduce;
    }

    public function getCustomerExtraCostAttribute()
    {
        return $this->total_extra_cost - $this->commission_cost_reduce - $this->vat_extra_cost;
    }

    public function getCustomerCostAttribute()
    {
        return $this->customer_extra_cost + $this->commission_cost;
    }

    public function validatePromotions($promotions)
    {
        if (!$promotions) return true;
        foreach ($promotions as $promotion) {
            $product = Product::findOrFail($promotion['product_id']);
            if ($product->promotion != 1) return false;
        }
        return true;
    }

    public function validateComboCampaigns($campaigns)
    {
        if (!$campaigns) return true;
        foreach ($campaigns as $c) {
            if (isset($c['combo_campaign_id'])) {
                if (!ComboCampaign::checkActive($c['combo_campaign_id'], $this->customer_id, $this->created_by)) return false;
            }
        }
        return true;
    }

    public function validateStateDeliveryProduct($state_delivery, $products)
    {
        $status = true;
        if ($state_delivery) {
            $product_state_deliverys = [];
            foreach ($state_delivery as $state) {
                foreach ($state['products'] as $product) {
                    if (isset($product_state_deliverys[$product['product_id']])) {
                        $product_state_deliverys[$product['product_id']] += $product['quantity'];
                    } else {
                        $product_state_deliverys[$product['product_id']] = $product['quantity'];
                    }
                }
            }
            $product_contracts = collect($products)->keyBy('product_id');
            foreach ($product_state_deliverys as $product_id => $quantity_delivery) {
                if ($quantity_delivery > $product_contracts[$product_id]['quantity']) {
                    $status = false;
                    break;
                }
            }
        }
        return $status;

    }

    public function syncPromotions($promotions)
    {
        ContractPromotion::where('contract_id', $this->id)->delete();
        $objects = [];
        if ($promotions) {
            foreach ($promotions as $promotion) {
                $product = Product::findOrFail($promotion['product_id']);
                $product_attributes = $product->attribute_product;
                $product_videos = $product->videos;
                $product_galleries = $product->product_galleries;
                $product_categories = $product->categories;
                $unit = Unit::findOrFail($promotion['unit_id']);
                $item = new ContractPromotion();
                $item->product_id = $promotion['product_id'];
                $item->product_name = $product->name;
                $item->avatar = $product->avatar;
                $item->model_name = $product->model->name;
                $item->model_id = $product->model_id;
                $item->product_attributes = isset($product_attributes) ? json_encode($product_attributes) : null;
                $item->product_videos = isset($product_videos) ? json_encode($product_videos) : null;
                $item->product_galleries = isset($product_galleries) ? json_encode($product_galleries) : null;
                $item->product_categories = isset($product_categories) ? json_encode($product_categories) : null;
                $item->extend_attributes = $product->product_attributes;
                $item->standard_accessories = $product->standard_accessories;
                $item->unit_id = $unit->id;
                $item->unit_name = $unit->name;
                $item->quantity = $promotion['quantity'];
                $item->price = Product::getPriceByUnitAndType($item->product_id, $item->unit_id, $this->price_type)->price;
                $item->total_amount = $item->price * $item->quantity;
                $item->sale_percent = 100;
                $item->sale_amount = $item->total_amount;
                $item->amount_after_sale = 0;
                $item->contract_id = $this->id;
                $item->product_type = $product->product_type;
                $item->serial_number = $product->serial_number;
                $item->code = $product->code;
                $item->brand_id = $product->brand_id;
                $item->manufacture_id = $product->manufacture_id;
                $item->origin_id = $product->origin_id;
                $item->brand_name = $product->brand->name;
                $item->manufacture_name = $product->manufacture->name;
                $item->origin_name = $product->origin->name;
                $item->group_id = $product->group_id;
                $item->norm = $product->norm;
                $item->guarantee = $product->guarantee;
                $item->guarantee_type = $product->guarantee_type;
                $item->unit_coefficient = Product::getUnitCoefficient($item->product_id, $item->unit_id);
                $item->sale_max_percent = Product::getPriceByUnitAndType($item->product_id, $item->unit_id, $this->price_type)->sale_max_percent;
                $item->net_price = $item->price - ($item->price * $item->sale_max_percent / 100);
                $item->created_by = Auth::user()->id;
                $item->save();
            }
        }
    }

    public function syncProducts($products)
    {
        RootContractProduct::where('contract_id', $this->id)->delete();
        ContractProduct::where('contract_id', $this->id)->delete();
        $rate = $this->sale_invoice / $this->cost_after_commission; // giảm giá / thành tiền hàng hóa sau gửi
        foreach ($products as $p) {
            $item = new RootContractProduct();
            $item->product_name = $p['product_name'];
            $item->avatar = $p['avatar'];
            $item->model_name = $p['model_name'];
            $item->model_id = $p['model_id'];
            $item->product_attributes = $p['product_attributes'];
            $item->product_videos = $p['product_videos'];
            $item->product_galleries = $p['product_galleries'];
            $item->extend_attributes = $p['extend_attributes'];
            $item->standard_accessories = $p['standard_accessories'];
            $item->unit_id = $p['unit_id'];
            $item->unit_name = $p['unit_name'];
            $item->quantity = $p['quantity'];
            $item->price_before_liquidation = setDefault($p, 'price_before_liquidation');
            $item->rate_liquidation = setDefault($p, 'rate_liquidation', 0);
            $item->liquidation_sale = setDefault($p, 'liquidation_sale', 0);
            $item->total_liquidation_sale = setDefault($p, 'total_liquidation_sale', 0);
            $item->total_amount_before_liquidation = setDefault($p, 'total_amount_before_liquidation');
            $item->price = $p['price'];
            $item->adjusted_price = $p['price'];
            $item->total_amount = $item->adjusted_price * $item->quantity;
            $item->extra_cost = $p['extra_cost'] ?? 0;
            $item->extra_price = $item->extra_cost / $item->quantity;
            $item->allocated_price = ($item->adjusted_price + $item->extra_price) * (1 - $rate); // đơn giá hàng hóa sau gửi - Số tiền giảm theo đơn giá
            $item->product_id = $p['product_id'];
            $item->contract_id = $this->id;
            $item->product_type = $p['product_type'];
            $item->code = $p['code'];
            $item->brand_id = $p['brand_id'];
            $item->manufacture_id = $p['manufacture_id'];
            $item->origin_id = $p['origin_id'];
            $item->brand_name = $p['brand_name'];
            $item->manufacture_name = $p['manufacture_name'];
            $item->origin_name = $p['origin_name'];
            $item->group_id = $p['group_id'];
            $item->norm = $p['norm'];
            $item->guarantee = $p['guarantee'];
            $item->guarantee_type = $p['guarantee_type'];
            $item->note = $p['note'];
            $item->sale_max_percent = Product::getPriceByUnitAndType($p['product_id'], $p['unit_id'], $this->price_type)->sale_max_percent;
            $item->liquidation_sale_max_percent = Product::getUnitLiquidation($p['product_id'], $p['unit_id']);
            $item->unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
            $item->save();

            $final_product = new ContractProduct();
            $final_product->product_name = $item->product_name;
            $final_product->avatar = $item->avatar;
            $final_product->model_name = $item->model_name;
            $final_product->model_id = $item->model_id;
            $final_product->product_attributes = $item->product_attributes;
            $final_product->product_videos = $item->product_videos;
            $final_product->product_galleries = $item->product_galleries;
            $final_product->extend_attributes = $item->extend_attributes;
            $final_product->standard_accessories = $item->standard_accessories;
            $final_product->unit_id = $item->unit_id;
            $final_product->unit_name = $item->unit_name;
            $final_product->root_quantity = $item->quantity;
            $final_product->quantity = $item->quantity;
            $final_product->price = $item->price;
            $final_product->allocated_price = $item->allocated_price;
            $final_product->adjusted_price = $item->price;
            $final_product->total_amount = $item->total_amount;
            $final_product->extra_cost = $item->extra_cost;
            $final_product->extra_price = $item->extra_price;
            $final_product->product_id = $item->product_id;
            $final_product->contract_id = $this->id;
            $final_product->product_type = $item->product_type;
            $final_product->code = $item->code;
            $final_product->brand_id = $item->brand_id;
            $final_product->manufacture_id = $item->manufacture_id;
            $final_product->origin_id = $item->origin_id;
            $final_product->brand_name = $item->brand_name;
            $final_product->manufacture_name = $item->manufacture_name;
            $final_product->origin_name = $item->origin_name;
            $final_product->group_id = $item->group_id;
            $final_product->norm = $item->norm;
            $final_product->guarantee = $item->guarantee;
            $final_product->guarantee_type = $item->guarantee_type;
            $final_product->sale_max_percent = $item->sale_max_percent;
            $final_product->liquidation_sale_max_percent = $item->liquidation_sale_max_percent;
            $final_product->unit_coefficient = $item->unit_coefficient;
            $final_product->net_price = $item->price - ($item->price * $item->sale_max_percent / 100);
            $final_product->liquidation_net_price = $item->price - ($item->price * $item->liquidation_sale_max_percent / 100);
            $final_product->save();
        }
    }

    public function syncContacts($list)
    {
        ContractContact::where('parent_id', $this->id)->delete();
        if ($list) {
            foreach ($list as $l) {
                $item = new ContractContact();
                $item->parent_id = $this->id;
                $item->name = $l['name'];
                $item->phone = $l['phone'];
                $item->save();
            }
        }
    }

    public function syncComboCampaigns($campaigns)
    {
        if (!$campaigns) return;
        ContractComboGroupOptionProduct::where('contract_id', $this->id)->delete();
        ContractComboGroupOption::where('contract_id', $this->id)->delete();
        ContractComboGroup::where('contract_id', $this->id)->delete();
        ContractComboProduct::where('contract_id', $this->id)->delete();
        ContractCombo::where('parent_id', $this->id)->delete();
        foreach ($campaigns as $c) {
            $campaign = new ContractCombo();
            $campaign->parent_id = $this->id;
            $campaign->combo_campaign_id = $c['combo_campaign_id'];
            $campaign->save();
            if (isset($c['groups'])) $campaign->syncComboGroups($c['groups']);
            if (isset($c['products'])) $campaign->syncComboProducts($c['products']);
        }
    }

    public function canEdit()
    {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canDelete()
    {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canView()
    {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != 0 && $this->status != 3) {
            if ($this->approver_id == Auth::user()->id) return true;
            if ($this->valid_approver_id == Auth::user()->id) return true;
            if (Auth::user()->can('Xem tất cả hợp đồng')) return true;
            if (Auth::user()->can('Xem hợp đồng công ty') && in_array($this->created_by, Auth::user()->company_members)) return true;
            if (Auth::user()->can('Xem hợp đồng phòng') && in_array($this->created_by, Auth::user()->department_members)) return true;
            if (Auth::user()->can('Xem hợp đồng bộ phận') && in_array($this->created_by, Auth::user()->part_members)) return true;
        }
        return false;
    }

    public function canViewSupportAccounting()
    {
        return in_array($this->status, [self::DANG_TAO, self::CHO_DUYET, self::CHO_HIEU_LUC]);
    }

    private function isContract()
    {
        return $this->type == self::HOP_DONG || $this->type == self::HOP_DONG_THANH_LY || $this->type == self::PL_BO_SUNG;
    }

    private function isOrder()
    {
        return $this->type == self::DON_HANG || $this->type == self::DON_HANG_THANH_LY;
    }

    private function isAnnex()
    {
        return $this->type == self::PL_BO_SUNG;
    }

    public function canApprove()
    {
        return $this->status == 2 && $this->approver_id == Auth::user()->id && Auth::user()->can('Duyệt hợp đồng');
    }

    public function canInstallEstimate()
    {
        if (!$this->need_install) return false;
        if ($this->install_estimate_status != self::CHUA_DU_TOAN_LAP_DAT) return false;
        if (Auth::user()->info->company_id != $this->employee_create->info->company_id || !Auth::user()->can('Dự toán chi phí lắp đặt')) return false;
        if ($this->isContract()) return $this->status == 6 && Auth::user()->id == $this->created_by;
        if ($this->isOrder()) return $this->status == 1 && Auth::user()->id == $this->created_by;
    }

    public function canTermAnnex()
    {
        if (Auth::user()->id != $this->created_by) return false;
        if ($this->type == self::HOP_DONG) return $this->status == self::CO_HIEU_LUC;
        return false;
    }

    public function canAnnex()
    {
        if (Auth::user()->id != $this->created_by) return false;
        if (in_array($this->type, [self::HOP_DONG, self::HOP_DONG_THANH_LY, self::PL_BO_SUNG])) return $this->status == self::CO_HIEU_LUC;
        return false;
    }

    public function canSaleOrderAnnex()
    {
        if (Auth::user()->id != $this->created_by) return false;
        if (in_array($this->type, [self::DON_HANG])) return $this->status == self::DA_DUYET;
        return false;
    }



    public function canRuleContractAnnex()
    {
        if (Auth::user()->id != $this->created_by) return false;
        if ($this->type == self::HOP_DONG_NGUYEN_TAC) return $this->status == self::DA_DUYET;
        return false;
    }

    public function canAdditionAnnex()
    {
        if (Auth::user()->id != $this->created_by) return false;
        if (in_array($this->type, [self::HOP_DONG, self::HOP_DONG_THANH_LY])) return $this->status == self::CO_HIEU_LUC;
        return false;
    }

    public function canUpdatePayments()
    {
        if (Auth::user()->id != $this->created_by) return false;
        if ($this->type == self::HOP_DONG) return $this->status == self::CO_HIEU_LUC;
        return false;
    }

    public function canRequestValidApprove()
    {
        return ($this->isContract() && $this->status == 1 && Auth::user()->id == $this->created_by);
    }

    public function canValidApproveForm($isBoss = null)
    {
        //
        return $this->status == 7 && $this->isContract() && $this->valid_approver_id == Auth::user()->id && Auth::user()->can('Duyệt hợp đồng');
    }

    public function canValidApprove()
    {
        return true;
        // todo: tách riêng việc check số lượng hàng còn cho hợp đồng thúc đẩy bán và trả về thông báo cụ thể
    }

    public function canProductExport()
    {
        if ($this->isContract()) return $this->status == 6 && Auth::user()->id == $this->created_by;
        if ($this->isOrder()) return $this->status == 1 && Auth::user()->id == $this->created_by;
        if ($this->type == self::HOP_DONG_NGUYEN_TAC) return $this->status == 1 && Auth::user()->id == $this->created_by;
        if ($this->type == self::PL_HDNT) return $this->status == 1 && Auth::user()->id == $this->created_by;
    }

    public function canProductExportInType($type)
    {
        // if ($this->type == Contract::HOP_DONG)
        //     return $this->status == 6 && Auth::user()->id == $this->created_by &&
        //         !$this->hasIncompleteExport($type) && !$this->hasIncompleteBorrowSell() && !$this->has_incomplete_prepick;
        // if ($this->type == Contract::DON_HANG)
        //     return $this->status == 1 && Auth::user()->id == $this->created_by &&
        //     !$this->hasIncompleteExport($type) && !$this->hasIncompleteBorrowSell() && !$this->has_incomplete_prepick;
        // if ($this->type == self::HOP_DONG_NGUYEN_TAC) return $this->status == 1 && Auth::user()->id == $this->created_by;

        if ($this->isContract())
            return $this->status == 6 && Auth::user()->id == $this->created_by;
        if ($this->isOrder())
            return $this->status == 1 && Auth::user()->id == $this->created_by;
        if ($this->type == self::HOP_DONG_NGUYEN_TAC) return $this->status == 1 && Auth::user()->id == $this->created_by;
        if ($this->type == self::PL_BO_SUNG) return $this->status == 1 && Auth::user()->id == $this->created_by;
    }

    public function canProductPrepick()
    {
        return ((($this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG) && ($this->status == 1 || $this->status == 6 || $this->status == 7)) || ($this->type == Contract::HOP_DONG_NGUYEN_TAC && $this->status == 1)) &&
            Auth::user()->id == $this->created_by && !$this->has_incomplete_prepick &&
            !$this->hasIncompleteExport() && !$this->hasIncompleteBorrowSell();
    }

    public function canManagePayment()
    {
//        if ($this->type == self::HOP_DONG_NGUYEN_TAC) return false;
//        if ($this->type == self::PL_BO_SUNG) return false;
        if ($this->isContract() && !in_array($this->status, [self::CO_HIEU_LUC, self::DA_THANH_LY, self::DA_QUYET_TOAN, self::DANG_QUYET_TOAN, self::DA_DUYET])) return false;
        if ($this->isOrder() && !in_array($this->status, [self::DA_DUYET, self::DANG_XUAT_HANG, self::DA_XUAT_HANG, self::DA_THANH_LY, self::DA_QUYET_TOAN])) return false;
        return $this->canView();
    }

    public function canManageDelivery()
    {
        if ($this->type == self::HOP_DONG_NGUYEN_TAC && $this->status != 1) return false;
        if ($this->isContract() && !in_array($this->status, [self::CO_HIEU_LUC, self::DA_THANH_LY, self::DA_QUYET_TOAN, self::DANG_QUYET_TOAN])) return false;
        if ($this->isOrder() && !in_array($this->status, [self::DA_DUYET, self::DANG_XUAT_HANG, self::DA_XUAT_HANG, self::DA_THANH_LY, self::DA_QUYET_TOAN])) return false;
        return $this->canView();
    }

    public function canLiquidationRecord()
    {
        if ($this->type == self::HOP_DONG_NGUYEN_TAC) return false;
        if ($this->type == self::PL_BO_SUNG) return false;
        if ($this->isContract() && !in_array($this->status, [self::CO_HIEU_LUC])) return false;
        if ($this->isOrder() && !in_array($this->status, [self::DA_DUYET, self::DANG_XUAT_HANG, self::DA_XUAT_HANG])) return false;
        return $this->created_by == Auth::id();
    }

    public function canSettlementContract()
    {
        if ($this->type == self::HOP_DONG_NGUYEN_TAC) return false;
        if ($this->isContract() && !in_array($this->status, [self::CO_HIEU_LUC, self::DA_THANH_LY])) return false;
        if ($this->isOrder() && !in_array($this->status, [self::DA_DUYET, self::DANG_XUAT_HANG, self::DA_XUAT_HANG, self::DA_THANH_LY])) return false;
        return $this->created_by == Auth::id();
    }

    public function canCreateLiquidationRecord()
    {
        return !LiquidationRecord::query()->where(['contractable_id' => $this->id, 'contractable_type' => self::class])->first();
    }

    public function canUpdateValidDocument()
    {
        if ($this->isContract()) return $this->status == 6 && Auth::user()->id == $this->created_by;
        else if ($this->isOrder()) return $this->status == 8 && Auth::user()->id == $this->created_by;
    }

    public function canRequestAccountingDelivery()
    {
         if (!$this->accounted_delivery_cost) {
            if ($this->delivery_after_annex_discount !== null && $this->delivery_after_annex_discount== 0) {
                return false;
            } elseif (floatval($this->delivery_cost) || floatval($this->delivery_cost_extra) || floatval($this->delivery_cost_discount)) {
                return true;
            }
        }
        return false;
    }

    public function getAccountingTemplateAttribute()
    {
        $template = ReportTemplate::where('id', ReportTemplate::HACH_TOAN)->firstOrFail();
        $template = fillReport($template->template, $this->print_accounting);
        $template = clearNull($template);
        return $template;
    }

    public function hasIncompleteExport($type = null)
    {
        if ($type) {
            foreach ($this->product_export_requests as $req) {
                if ($req->type == $type && !$req->is_completed) return true;
            }
        } else {
            foreach ($this->product_export_requests as $req) {
                if (!$req->is_completed) return true;
            }
        }
        return false;
    }

    public function hasIncompleteBorrowSell()
    {
        return false;
    }

    public function getHasIncompletePrepickAttribute()
    {
        foreach ($this->product_prepick_requests as $req) {
            if (!$req->is_completed) return true;
        }
        return false;
    }

    public function getNeedCheckExportedAttribute()
    {
        return $this->isContract() || $this->isOrder() || $this->type == self::PL_BO_SUNG;
    }

    public function getCanPrepickExportAttribute()
    {
        return in_array($this->type, [self::HOP_DONG, self::HOP_DONG_NGUYEN_TAC, self::DON_HANG, self::PL_BO_SUNG]);
    }

    public function canBorrowSell()
    {
        if (Auth::user()->id == $this->created_by) {
            return (($this->status == 6 && in_array($this->type, [self::HOP_DONG, self::HOP_DONG_THANH_LY, self::PL_BO_SUNG]))
                || ($this->status == 1 && in_array($this->type, [self::DON_HANG, self::HOP_DONG_NGUYEN_TAC, self::DON_HANG_THANH_LY])));
        }
        return false;
    }

    public function getPayedDeliveryCostAttribute()
    {
        return ProductExport::where('contract_id', $this->id)
            ->where('status', 1)
            ->sum('total_cost_transition');
    }

    public function prepickAll($warehouse_liquidation_id = null)
    {
        $config = Config::getConfig();
        $expire_date = Carbon::now()->addDays($config->max_prepick_date)->format('Y-m-d');
        /**
         * create product prepick request
         */
        $pp_request = new ProductPrepickRequest();
        $pp_request->code = randomString(20);
        $pp_request->type = ProductPrepickRequest::XUAT_GIU_THUONG;
        $pp_request->approver_id = $this->approver_id;
        $pp_request->approved_time = Carbon::now();
        $pp_request->contract_id = $this->id;
        $pp_request->warehouse_id = $warehouse_liquidation_id ?: $this->warehouse_liquidation_id;
        $pp_request->customer_id = $this->customer_id;
        $pp_request->customer_type = $this->customer_type;
        $pp_request->customer_name = $this->customer_name;
        $pp_request->customer_address = $this->customer_address;
        $pp_request->customer_contact_phone = $this->customer_contact_phone;
        $pp_request->customer_mobile = $this->customer_mobile;
        $pp_request->delivery_place = $this->delivery_place;
        $pp_request->gara_name = $this->gara_name;
        $pp_request->customer_contact_name = $this->customer_contact_name;
        $pp_request->contact_address = $this->contact_address;
        $pp_request->status = 1;
        $pp_request->department = $this->employee_create->info->department->name;
        $pp_request->employee_phone = $this->employee_create->info->telephone;
        $pp_request->employee_email = $this->employee_create->email;;
        $pp_request->expire_date = $expire_date;
        $pp_request->created_by = $this->created_by;
        $pp_request->updated_by = $this->created_by;
        $pp_request->save();
        $pp_request->generateCode();
        foreach ($this->products as $p) {
            $product = Product::findOrFail($p->product_id);
            $unit = Unit::findOrFail($p->unit_id);
            $detail = new ProductPrepickRequestDetail();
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
            $detail->qty = $p->quantity;
            $detail->price = $p->price;
            $detail->total_amount = $p->total_amount;
            $detail->parent_id = $pp_request->id;
            $detail->save();
        }

        /**
         * create warehouse prepick request
         */
        $export_request = new WarehousePrepickRequest();
        $export_request->code = randomString(20);
        $export_request->type = $pp_request->type;
        $export_request->warehouse_id = $pp_request->warehouse_id;
        $export_request->product_prepick_request_id = $pp_request->id;
        $export_request->customer_id = $pp_request->customer_id;
        $export_request->customer_type = $pp_request->customer_type;
        $export_request->customer_name = $pp_request->customer_name;
        $export_request->customer_address = $pp_request->customer_address;
        $export_request->customer_mobile = $pp_request->customer_mobile;
        $export_request->customer_contact_phone = $pp_request->customer_contact_phone;
        $export_request->delivery_place = $pp_request->delivery_place;
        $export_request->gara_name = $pp_request->gara_name;
        $export_request->customer_contact_name = $pp_request->customer_contact_name;
        $export_request->contact_address = $pp_request->contact_address;
        $export_request->department = Auth::user()->info->department->name;
        $export_request->employee_phone = Auth::user()->info->telephone;
        $export_request->employee_email = Auth::user()->info->email;
        $export_request->status = 1;
        $export_request->expire_date = $expire_date;
        $export_request->save();
        $export_request->generateCode();
        foreach ($pp_request->products as $product) {
            $detail = new WarehousePrepickRequestDetail();
            $detail->product_id = $product->product_id;
            $detail->product_name = $product->product_name;
            $detail->need_export = 1;
            $detail->model_id = $product->model_id;
            $detail->model_name = $product->model_name;
            $detail->unit_id = $product->unit_id;
            $detail->unit_name = $product->unit_name;
            $detail->brand_id = $product->brand_id;
            $detail->brand_name = $product->brand_name;
            $detail->code = $product->code;
            $detail->avatar = $product->avatar;
            $detail->qty = $product->qty;
            $detail->parent_id = $export_request->id;
            $detail->save();
        }
        $export_request->updateWarehouse();
    }

    // status: 0 -> Đã xóa
    // status: 1 -> đã duyệt
    // status: 2 -> chờ duyệt
    // status: 3 -> Đang tạo
    // status: 4 -> Hoàn thành
    // status: 5 -> Không duyệt

    /**
     * @param $customer
     * @param $type
     * @return array
     */
    public static function getCommonContractReport($customer, $type)
    {
        $rsp = Contract::query()
            ->selectRaw(\Illuminate\Support\Facades\DB::raw('COUNT(*) as total, SUM(payed_cost) as total_cost'))
            ->where('customer_id', $customer->id)
            ->where('type', $type)
            ->whereIn('status', [6, 8, 9])
            ->first();

        $contracts = Contract::query()
            ->where('customer_id', $customer->id)
            ->where('type', $type)
            ->whereIn('status', [6, 8, 9])
            ->get();

        if ($type === Contract::HOP_DONG) {
            $title = 'Hợp đồng hàng hóa';
        } elseif ($type === Contract::HOP_DONG_THANH_LY) {
            $title = 'Hợp đồng thanh lý';
        } elseif ($type === Contract::HOP_DONG_NGUYEN_TAC) {
            $title = 'Hợp đồng nguyên tắc';
        } elseif ($type === Contract::DON_HANG) {
            $title = 'Đơn hàng';
        } else {
            $title = 'Đơn hàng thanh lý';
        }

        return [
            'title' => $title,
            'total' => $rsp->total,
            'cost' => $rsp->total_cost,
            'contracts' => $contracts,
        ];
    }

    public static function getForSelect($type, $customer_id)
    {
        return self::select(['id', 'code'])
            ->where([
                'customer_id' => $customer_id,
                'type' => $type
            ])
            ->whereIn('status', [1, 6, 8, 9])
            ->orderBy('code', 'ASC')
            ->get();
    }

    public function removeFromDB()
    {
        $id = $this->id;
        ContractCost::where('parent_id', $id)->delete();
        ContractProcessPayment::where('contract_id', $id)->delete();
        ContractComboGroupOptionProduct::where('contract_id', $id)->delete();
        ContractComboGroupOption::where('contract_id', $id)->delete();
        ContractComboGroup::where('contract_id', $this->id)->delete();
        ContractComboProduct::where('contract_id', $this->id)->delete();
        ContractCombo::where('parent_id', $this->id)->delete();
        ContractPromotion::where('contract_id', $id)->delete();
        RootContractProduct::where('contract_id', $id)->delete();
        ContractProduct::where('contract_id', $id)->delete();
        ContractHasQuotation::where('contract_id', $id)->delete();
        $this->delete();
    }

    public function getLinkAttribute()
    {
        if ($this->type == self::HOP_DONG)
            return '<a href="' . route('contractShow', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
        if ($this->type == self::DON_HANG)
            return '<a href="' . route('saleOrder.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
        if ($this->type == self::HOP_DONG_NGUYEN_TAC)
            return '<a href="' . route('ruleContract.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
        if ($this->type == self::HOP_DONG_THANH_LY)
            return '<a href="' . route('liquidationContractShow', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
        if ($this->type == self::DON_HANG_THANH_LY)
            return '<a href="' . route('liquidationOrder.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
        if ($this->type == self::PL_BO_SUNG)
            return '<a href="' . route('ContractAdditionAnnex.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
        if ($this->type == self::PL_HDNT)
            return '<a href="' . route('RuleContractAnnex.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public function getFinalValueAttribute()
    {
        $result = $this->payed_cost;
        foreach ($this->decrease_annexes as $a) {
            if ($a->status == ContractAnnex::DA_DUYET) $result -= $a->total_decrease_after_vat;
        }

        foreach ($this->addition_annexes as $a) {
            if ($a->status == ContractAdditionAnnex::DA_DUYET) $result += $a->payed_cost;
        }
        return $result;
    }

    public function getPrintTemplateAttribute()
    {
        if ($this->isOrder()) {
            $template = ReportTemplate::where('id', ReportTemplate::DON_HANG)->firstOrFail();
            $template = fillReport($template->template, $this->print_data);
            $template = clearNull($template);
        } else {
            $template = fillReport($this->template, $this->print_data);
            $template = clearNull($template);
        }
        return $template;
    }

    public function getDeliveryPlaceAttribute()
    {
        if (count($this->quotations)) return $this->quotations[0]->delivery_place;
        if ($this->parent_contract) return $this->parent_contract->delivery_place;
        return '';
    }

    public function getFooterAttribute()
    {
        if (count($this->quotations)) return $this->quotations[0]->footer;
        if ($this->parent_contract) return $this->parent_contract->footer;
        return '';
    }

    /**
     * @return Builder[]|Collection
     */
    public function getExportSummary()
    {
        $annex_ids = ContractAdditionAnnex::query()
            ->where('parent_contract_id', $this->id)
            ->pluck('id')
            ->toArray();
        $products = ContractProduct::query()
            ->select([
                'contract_id', 'product_id', 'product_name', 'code', 'unit_id', 'unit_name', 'model_name',
                'root_quantity as quantity', 'exported_qty', 'price', 'extra_price', 'allocated_price'
            ])
            ->whereIn('contract_id', array_merge([$this->id], $annex_ids))
            ->get();

        $rows = ProductExportDetail::getApprovedTimeOfProducts($this->id);
        foreach ($products as $product) {
            if ($this->type != 3) {
                $product->price = $product->exported_price = $product->price + $product->extra_price;
            } else {
                $product->exported_price = $product->allocated_price;
            }
            if (isset($rows[$product->product_id]))
                $product->approved_times = $rows[$product->product_id];
        }
        return $products;
    }

    public function createHistoryRecord($version_id, $column_name, $old_value, $new_value)
    {
        $history = new History();
        $history->version_id = $version_id;
        $history->column_name = $column_name;
        $history->old_value = $old_value;
        $history->new_value = $new_value;
        $history->model_id = $this->id;
        $history->model_type = self::class;
        $history->save();
    }

    public static function getDataForVersion($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'identity_card_place_province' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'bank_province' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'promotions' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'payments',
                'quotations' => function ($q) {
                    $q->with([
                        'products' => function ($q1) {
                            $q1->select(['*', 'product_attributes as attribute_products']);
                        },
                    ])
                        ->orderBy('contract_has_quotations.index', 'ASC');
                },
                'products' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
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
                'costs'
            ])
            ->first()
            ->toArray();
        return $contract;
    }

    public function getPaymentsForHistoryAttribute()
    {
        return ContractProcessPayment::where('contract_id', $this->id)
            ->select([
                'index', 'deadline', 'amount', 'percent', 'note', 'addition_content',
            ])
            ->orderBy('index', 'ASC')
            ->get();
    }

    public function syncPayments($list)
    {
        ContractProcessPayment::where('contract_id', $this->id)->delete();
        if ($list) {
            foreach ($list as $index => $l) {
                $item = new ContractProcessPayment();
                $item->id = $l['id'] ?? null;
                $item->index = $index + 1;
                $item->deadline = $l['deadline'] ?? null;
                $item->amount = $l['amount'];
                $item->percent = $l['percent'];
                $item->note = $l['note'] ?? '';
                $item->addition_content = $l['addition_content'] ?? '';
                $item->contract_id = $this->id;
                $item->created_by = Auth::user()->id;
                $item->updated_by = Auth::user()->id;
                $item->save();
            }
        }
    }

    public function syncCosts($costs)
    {
        ContractCost::where('parent_id', '=', $this->id)->delete();
        if ($costs) {
            foreach ($costs as $c) {
                $cost_obj = Cost::where('id', $c['cost_id'])->firstOrFail();
                $company_cost = CompanyCost::where('cost_id', $c['cost_id'])->where('company_id', Auth::user()->info->company_id)->first();
                $cost = new ContractCost();
                $cost->parent_id = $this->id;
                $cost->cost_id = $c['cost_id'];
                $cost->name = $cost_obj->name;
                $cost->price = $c['price'];
                $cost->value_discount = $c['value_discount'] ?? 0;
                $cost->value_extra = $c['value_extra'] ?? 0;
                $cost->total_price = $c['total_price'];
                $cost->coefficient_cost_price = $cost_obj->rate_value_capital ?: 0;
                $cost->revenue_calculation = $cost_obj->revenue_calculation;
                $cost->note = $c['note'] ?? '';
                if ($company_cost) {
                    $cost->company_discount_percent = $company_cost->discount;
                } else {
                    $cost->company_discount_percent = 0;
                }
                $cost->save();
            }
        }
    }

    public function syncStateDelivery($state_delivery)
    {
        ContractStateDelivery::query()->where('contract_id', $this->id)->delete();
        if ($state_delivery) {
            foreach ($state_delivery as $index_state => $state) {
                $contractProcessPayment = isset($state['contract_payment_index'])
                    ? ContractProcessPayment::query()->where('contract_id', $this->id)->where('index', $state['contract_payment_index'])->first()
                    : null;
                foreach ($state['products'] as $product) {
                    ContractStateDelivery::create([
                        'contract_id' => $this->id,
                        'contract_process_payment_id' => $contractProcessPayment->id ?? null,
                        'product_id' => $product['product_id'],
                        'quantity' => $product['quantity'],
                        'state' => $index_state + 1
                    ]);
                }
            }
        }
    }

    public function install_estimated()
    {
        $this->install_estimate_status = self::DA_DU_TOAN_LAP_DAT;
        $this->save();
    }

    public function not_install_estimated()
    {
        $this->install_estimate_status = self::CHUA_DU_TOAN_LAP_DAT;
        $this->save();
    }

    public function getProductTableMerchandiseEquipmentAttribute()
    {
        $data = '<div class="page-break"></div><b style="margin-bottom: 10px; display: block">I. HÀNG HÓA</b>';
        $products = $this->products;
        $total_cost = 0;
        foreach ($products as $index => $product) {
            $total_cost += ($product->total_amount + $product->extra_cost);
            $data .= '<tr>';
            $data .= '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data .=
                '<td style="word-break: break-word;">
                    <div><b>' . $product->product_name . '</b></div>
                    <span>Model: ' . $product->model_name . '</span><br>
                    <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                    <span>Xuất xứ: ' . $product->origin_name . '</span><br>
                </td>';

            $data .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
            $data .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->quantity) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->adjusted_price + $product->extra_cost / $product->quantity) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->total_amount + $product->extra_cost) . '</td>';
            $data .= '<td style="vertical-align: center">' . $product->guarantee_data . '</td>';
            $data .= '</tr>';
        }
        $data .= '<tr>
            <td></td>
            <td colspan="4" style="text-align: left"><b>Tổng tiền hàng</b></td>
            <td style="text-align: right"><b>' . formatCurrency($total_cost) . '</b></td>
            <td></td>
        </tr>';

        $data = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        $str = 'II';

        $costs = $this->costs;
        $total_value_cost = 0;
        $total_value_cost_service = 0;
        $total_value_cost_other = 0;
        if (count($costs)) {
            $cost_services = $this->getCostByType('service');
            $cost_other = $this->getCostByType('other');
            if (count($cost_services)) {
                $data_service_cost = '<br><div class="page-break"></div><b style="margin-bottom: 10px; display: block">' . $str . ' - DỊCH VỤ ĐI KÈM</b>';
                $data_service_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td colspan="4" style="text-align: center"><b>Tên dịch vụ</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                            <td colspan="2" style="text-align: center"><b>Ghi chú</b></td>
                        </tr>
                    </thead>
                    <tbody>';

                foreach ($cost_services as $key => $cost) {
                    $total_value_cost += ($cost->price + $cost->value_extra);
                    $total_value_cost_service += ($cost->price + $cost->value_extra);
                    $data_service_cost .= '<tr>';
                    $data_service_cost .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                    $data_service_cost .= '<td colspan="4" style="vertical-align: top">' . ($cost->name) . '</td>';

                    $data_service_cost .= '<td style="vertical-align: top; text-align: right">' . formatCurrency($cost->price + $cost->value_extra) . '</td>';
                    $data_service_cost .= '<td colspan="2" >' . ($cost->note) . '</td>';
                    $data_service_cost .= '</tr>';
                }

                $data_service_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
                    <td colspan="3" style="text-align: right"><b>' . formatCurrency($total_value_cost_service) . '</b></td>
                </tr>';
                $data_service_cost .= '</tbody></table>';
                $data .= $data_service_cost;

                $str = 'III';
            }

            if (count($cost_other)) {
                $data_other_cost = '<br><div class="page-break"></div><b style="margin-bottom: 10px; display: block">' . $str . ' - CHI PHÍ KHÁC</b>';
                $data_other_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td colspan="4" style="text-align: center"><b>Tên chi phí</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                            <td colspan="2" style="text-align: center"><b>Ghi chú</b></td>
                        </tr>
                    </thead>
                    <tbody>';

                foreach ($cost_other as $key => $cost) {
                    $total_value_cost += ($cost->price + $cost->value_extra);
                    $total_value_cost_other += ($cost->price + $cost->value_extra);
                    $data_other_cost .= '<tr>';
                    $data_other_cost .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                    $data_other_cost .= '<td colspan="4" style="vertical-align: top">' . ($cost->name) . '</td>';

                    $data_other_cost .= '<td style="vertical-align: top; text-align: right">' . formatCurrency($cost->price + $cost->value_extra) . '</td>';
                    $data_other_cost .= '<td colspan="2" >' . ($cost->note) . '</td>';
                    $data_other_cost .= '</tr>';
                }

                $data_other_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
                    <td colspan="3" style="text-align: right"><b>' . formatCurrency($total_value_cost_other) . '</b></td>
                </tr>';
                $data_other_cost .= '</tbody></table>';
                $data .= $data_other_cost;
            }

            if ($str == 'II') {
                $str = 'III';
            } else {
                $str = 'IV';
            }
        }

        if (floatval($this->delivery_cost_before_discount) > 0) {
            $data .= '
            <br><div class="page-break"></div><b style="margin-bottom: 10px; display: block">' . $str . '. VẬN CHUYỂN</b>
            <table  style="width: 100%; boder-top:none">
              <thead>
              <tr>
                    <td style="text-align: center;"></td>
                    <td style="text-align: left;">Chi phí vận chuyển</td>
                    <td colspan="4" style="text-align: right"><b>' . formatCurrency($this->delivery_cost + $this->delivery_cost_extra) . '</b></td>
               </tr>
              </thead>

            </table>';

            if ($str === 'III') {
                $str = 'IV';
            } if($str === 'II') {
                $str = 'III';
            }else {
                $str = 'V';
            }
        }

        $total_cost_value_extra = $this->costs->sum(function ($cost) {
            return $cost->price + $cost->value_extra;
        });
        $result['TONG_THANH_TIEN'] = formatCurrency($total_cost + $this->delivery_cost + $this->delivery_cost_extra + $total_cost_value_extra);
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng';

        if (floatval($this->sale_invoice) > 0 || $result['VAT'] || count($costs) || floatval($this->delivery_cost) > 0 ) {
            $data .= '
            <br><div class="page-break"></div><b style="margin-bottom: 10px; display: block">' . $str . '. TỔNG THANH TOÁN</b>
            <table style="width: 100%">
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_THANH_TIEN'] . '</b></td>
                </tr>';


            if (floatval($this->sale_invoice) > 0 || floatval($this->delivery_cost_discount) > 0 ||
                floatval($this->costs->sum('value_discount')) > 0
            ) {
                $total_discount = $this->delivery_cost_discount + $this->costs->sum('value_discount') + $this->sale_invoice;
                $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Giảm giá</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . formatCurrency($total_discount) . '</b></td>
                </tr>';
                if (($result['VAT'])) {
                    $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng tiền sau giảm giá</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . formatCurrency($this->cost_before_vat) . '</b></td>
                </tr>';
                }
            }
            if ($result['VAT']) {
                $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT (' . $result['VAT'] . '%)</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . $result['THUE_VAT'] . '</b></td>
                </tr>';
            }

            if ($result['VAT'] || floatval($this->sale_invoice) > 0 || floatval($this->delivery_cost_discount) > 0) {
                $data .= '
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4 style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['THANH_TIEN'] . '</b></td>
                </tr>';
            }
            $data .= '</table>';
        }
        $data .= '<p style="text-align: center;"><strong>(Bằng chữ: <b>' . $result['BANG_CHU'] . ')</b></strong></p>';

        return $data;
    }

    public function getAcceptanceDeliveryTemplate($request)
    {
        if (!$request->employee_id) return "";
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
        $result['SO_HOP_DONG'] = $result['HOP_DONG'] = $this->code;
        $result['VAT_NOTE'] = formatCurrency($this->vat_percent) ? 'Đã bao gồm thuế VAT' : 'Chưa bao gồm thuế VAT';

        // Ben A
        $result['KHACH_HANG'] = $result['KHACH_HANG_UP'] = $this->customer_type == 1 ? $this->getGaraName() : $this->customer_name;
        $result['DIA_CHI'] = $result['DIA_CHI_KHACH_HANG'] = $this->invoice_export_address ?: $this->customer_address;
        $result['DIEN_THOAI'] = $result['DIEN_THOAI_KH'] = $this->customer_mobile;
        $result['EMAIL'] = $this->customer->email ?: '........................';
        $result['DAI_DIEN_NGUOI_NHAN'] = $this->customer_contact_name ?: '........................';
        $result['CHUC_VU_DAI_DIEN_NGUOI_NHAN'] = $this->quotations[0]->contact ? $this->quotations[0]->contact->role : '';
        $result['DIEN_THOAI_DAI_DIEN_NGUOI_NHAN'] = $this->customer_contact_phone ?: $this->customer_mobile;


        // Ben B
        $result['CONG_TY'] = $this->company_name;
        $result['DIA_CHI_CONG_TY'] = $this->company_address;
        $result['SDT_CONG_TY'] = $result['DIEN_THOAI_CONG_TY'] = $this->company_phone;
        $result['FAX_CONG_TY'] = $employee_create_info_company->fax;
        $result['DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->fullname;
        $result['SDT_DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->telephone;
        $result['NVKD'] = createHolder($this->employee_create->fullname, 40);
        $result['NVKD_DTDD'] = $result['SDT_NVKD'] = $this->employee_create->info->telephone;
        $template_id = $request->get('template_id');

        $result['CHI_TIET_CO_GIA'] = $this->delivery_report_product_table;
        $result['CHI_TIET_HOP_DONG'] = $this->delivery_report_commodity_table;
        $result['CHI_TIET_KHONG_CO_GIA'] = $this->product_table_acceptance_report;

        $template = PrintTemplate::where('id', $template_id)->firstOrFail();
        $template = fillReport($template->template, $result);
        return clearNull($template);
    }

    public function getProductTableAcceptanceReportAttribute()
    {
        $data = '<div class="page-break"></div>';
        $products = $this->products;

        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td>' . $product->model_name . '</td>';
            $data = $data . '<td>' . $product->code . '</td>';
            $data = $data . '<td>' . $product->brand_name . '</td>';
            $data = $data . '<td>' . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->quantity) . '</td>';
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

    public function getDeliveryReportProductTableAttribute()
    {
        $data = '<div class="page-break"></div>';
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
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->quantity) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->adjusted_price + $product->extra_cost / $product->quantity) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->total_amount + $product->extra_cost) . '</td>';
            $data = $data . '</tr>';
        }
        $footer = '';
        $footer .= '<tr>
			<td></td>
			<td colspan="6" style="text-align: left"><b>Tổng thành tiền</b></td>
			<td style="text-align: right">' . formatCurrency($total_cost) . '</td>
		</tr>';
        if (floatval($this->sale_invoice) > 0) {
            $footer .= '<tr>
				<td></td>
				<td colspan="6" style="text-align: left"><b>Giảm giá</b></td>
				<td style="text-align: right">' . formatCurrency($this->sale_invoice) . '</td>
			</tr>';
            if (floatval($this->vat_percent) > 0) {
                $footer .= '<tr>
                    <td></td>
                    <td colspan="6" style="text-align: left"><b>Tổng tiền sau giảm giá</b></td>
                    <td style="text-align: right">' . formatCurrency($this->cost_before_vat) . '</td>
                </tr>';
            }
        }
        if (floatval($this->vat_percent) > 0) {
            $footer .= '<tr>
				<td></td>
				<td colspan="6" style="text-align: left"><b>VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
				<td style="text-align: right">' . formatCurrency($this->vat_cost) . '</td>
			</tr>';
        }
        if (floatval($this->vat_percent) > 0 || floatval($this->sale_invoice) > 0) {
            $footer .= '<tr>
				<td></td>
				<td colspan="6" style="text-align: left"><b>Tổng tiền sau VAT</b></td>
				<td style="text-align: right">' . formatCurrency($this->payed_cost) . '</td>
			</tr>';
        }

        $footer .= '<tr>
				<td></td>
				<td colspan="7"><b>Bằng chữ:</b> ' . ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng</td>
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

    public function getDeliveryReportCommodityTableAttribute()
    {
        $data = '<div class="page-break"></div>';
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
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->quantity) . '</td>';
            $data = $data . '<td style="text-align: center">' . $product->product->serial_number . '</td>';
            $data = $data . '<td>' . $product->note . '</td>';
            $data = $data . '</tr>';
        }
        $footer = '';
        $footer .= '<tr>
			<td></td>
			<td colspan="6" style="text-align: left"><b>Tổng thành tiền</b></td>
			<td style="text-align: right">' . formatCurrency($total_cost) . '</td>
		</tr>';
        if (floatval($this->sale_invoice) > 0) {
            $footer .= '<tr>
				<td></td>
				<td colspan="6" style="text-align: left"><b>Giảm giá</b></td>
				<td style="text-align: right">' . formatCurrency($this->sale_invoice) . '</td>
			</tr>';
            if (floatval($this->vat_percent) > 0) {
                $footer .= '<tr>
                    <td></td>
                    <td colspan="6" style="text-align: left"><b>Tổng tiền sau giảm giá</b></td>
                    <td style="text-align: right">' . formatCurrency($this->cost_before_vat) . '</td>
                </tr>';
            }
        }
        if (floatval($this->vat_percent) > 0) {
            $footer .= '<tr>
				<td></td>
				<td colspan="6" style="text-align: left"><b>VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
				<td style="text-align: right">' . formatCurrency($this->vat_cost) . '</td>
			</tr>';
        }
        if (floatval($this->vat_percent) > 0 || floatval($this->sale_invoice) > 0) {
            $footer .= '<tr>
				<td></td>
				<td colspan="6" style="text-align: left"><b>Tổng tiền sau VAT</b></td>
				<td style="text-align: right">' . formatCurrency($this->payed_cost) . '</td>
			</tr>';
        }

        $footer .= '<tr>
				<td></td>
				<td colspan="7"><b>Bằng chữ:</b> ' . ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng</td>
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
                    <td style="text-align: center"><b>Serial</b></td>
					<td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
//            .$data.$footer.
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function getPrintSpecifications()
    {
        $result = [];
        $result['HEADER'] = $this->quotations[0]->quotation_header;
        $result['NGAY_BAO_GIA'] = Carbon::parse($this->quotations[0]->created_at)->format("d/m/Y");
        $result['SO_BAO_GIA'] = $this->quotations[0]->code;
        $result['CHI_TIET'] = $this->product_table_for_extra_info;
        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        return $result;
    }

    public function getProductTableForExtraInfoAttribute($value)
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data .
                '<td>
                    <div><b>' . $product->product_name . '</b></div>
                    <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                    <span>Xuất xứ: ' . $product->origin_name . '</span><br>' .
                ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>' . $product->attribute_extra_content . '</span>' : '')
                . ($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                . ($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '') .
                '</td>';
            $data = $data . '<td style="vertical-align: top">' . $product->model_name . '</td>';
            $data = $data . '</tr>';
        }
        return '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
    }

    public function getProductNamesAttribute()
    {
        $products = $this->products;
        $product_names = [];
        foreach ($products as $product) {
            $product_names[] = '<li><span>' . $product->product_name . '</span></li>';
        }
        return '<ul>' . (implode('', $product_names)) . '</ul>';
    }

    public function getGaraName()
    {
        if ($this->customer->gara_name) {
            return $this->customer->gara_name;
        }
        return $this->customer->fullname;
    }

    public static function getDataForServiceExport($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'customer' => function ($q) {
                    $q->with(['deputies' => function ($query) {
                        $query->select(['name', 'role', 'id', 'customer_id']);
                    }]);
                },
                'costs.cost'
            ])
            ->first();
        $costs = [];
        $revenue_costs = [];
        foreach ($contract->costs as $c) {
            if ($c->is_decrease) continue;
            if ($c->cost->revenue_calculation) {
                $revenue_costs[] = $c;
            } else {
                $costs[] = $c;
            }

            if(count($contract->quotations)) {
                foreach ($contract->quotations[0]->costs as $cost) {
                    if ($cost->cost_id == $c->cost->id) $c->note = $cost->note;
                }
            }
        }

        $result = $contract->toArray();
        $result['costs'] = $costs;
        $result['revenue_costs'] = $revenue_costs;
        return $result;
    }

    /**
     * @return void
     */
    public function markLiquidationRecord() {
        $this->status = self::DA_THANH_LY;
        $this->save();
    }

    /**
     * @return bool
     */
    public function canHandoverAcceptanceRecord(): bool
    {
        $contract_ids = [$this->id];
        foreach ($this->addition_annexes as $annex) {
            $contract_ids[] = $annex->id;
        }

        return ContractProduct::query()
            ->whereIn('contract_id', $contract_ids)
            ->where('quantity', '<>' , 0)
            ->whereRaw('quantity > (exported_qty + returned_qty)')
            ->count() == 0;
    }

    public static function countContractUnfinished($contract_type, $customer_id) {
        if($contract_type == 'firm_contract') {
            return FirmContract::query()->where(['status' => FirmContract::CO_HIEU_LUC, 'customer_id' => $customer_id])->count();
        }
    }
}
