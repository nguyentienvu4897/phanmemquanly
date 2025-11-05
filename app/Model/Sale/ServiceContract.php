<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CompanyCost;
use App\Model\Accounting\Cost;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Config;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImport;
use App\Product;
use App\Services\Sale\ServiceContractAccountingService;
use App\Traits\ContractApproveHistoryTrait;
use App\Traits\ImplementDepartmentTrait;
use App\Traits\SettlementContractTrait;
use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ServiceContract extends BaseModel
{
    use ImplementDepartmentTrait, SettlementContractTrait, ContractApproveHistoryTrait;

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


    const HOP_DONG= 1;
    const PL_BO_SUNG = 2;
    protected $appends = ['sale_invoice_percent'];

    public function account_details()
    {
        return $this->morphMany(AccountDetail::class, 'contractable');
    }

    public function items()
    {
        return $this->hasMany('App\Model\Sale\ServiceContractItem', 'parent_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Sale\ServiceContractItemProduct', 'service_contract_id', 'id');
    }

    public function final_products()
    {
        return $this->hasMany('App\Model\Sale\ServiceContractItemProduct', 'service_contract_id', 'id');
    }

    public function contract_products()
    {
        return $this->hasMany('App\Model\Sale\ServiceContractItemProduct', 'service_contract_id', 'id')->whereNull('parent_id');
    }

    public function costs()
    {
        return $this->hasMany('App\Model\Sale\ServiceContractCost', 'parent_id', 'id')
            ->where('name', '<>', 'Chi phí vận chuyển');
    }

    public function customer()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function contact()
    {
        return $this->belongsTo('App\Model\Sale\CustomerContact', 'customer_contact_id', 'id');
    }

    public function identity_card_place_province()
    {
        return $this->belongsTo('App\Model\Common\Province', 'identity_card_place', 'id');
    }

    public function bank_province()
    {
        return $this->belongsTo('App\Model\Common\Province', 'bank_province_id', 'id');
    }

    public function payments()
    {
        return $this->hasMany('App\Model\Sale\ServiceContractPayment', 'parent_id', 'id');
    }

    public function quotations()
    {
        return $this->belongsToMany('App\Model\Sale\ServiceQuotation', 'App\Model\Sale\ServiceContractHasQuotation', 'service_contract_id', 'service_quotation_id');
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
        return $this->hasMany('App\Model\Warehouse\ProductExportRequest', 'service_contract_id', 'id');
    }

    public function product_exports()
    {
        return $this->hasMany(ProductExport::class, 'service_contract_id', 'id');
    }

    public function product_export_dones()
    {
        return $this->hasMany(ProductExport::class, 'service_contract_id', 'id')->whereIn('status', [1,12,13]);
    }

    public function product_imports()
    {
        return $this->hasMany(ProductImport::class, 'service_contract_id', 'id');
    }

    public function service_accounting()
    {
        return $this->morphMany(ServiceAccounting::class, 'contractable');
    }

    public function product_prepick_requests()
    {
        return $this->hasMany('App\Model\Warehouse\ProductPrepickRequest', 'service_contract_id', 'id');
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

    public function company_account()
    {
        return $this->belongsTo(CompanyAccount::class, 'compnay_account_id', 'id');
    }

    public function borrow_sells()
    {
        return $this->morphMany(BorrowSell::class, 'contractable');
    }

    public function borrow_sell_dones()
    {
        return $this->morphMany(BorrowSell::class, 'contractable')->whereIn('status', [1,12,13]);
    }

    public function decrease_annexes()
    {
        return $this->hasMany(ServiceContractAnnex::class, 'service_contract_id', 'id');
    }

    public function addition_annexes()
    {
        return $this->hasMany(ServiceContractAdditionAnnex::class, 'parent_contract_id', 'id');
    }

    public function canUpdateValidDocument()
    {
        return $this->status == 6 && Auth::user()->id == $this->created_by;
    }

    public function canRequestAccountingDelivery()
    {
        if (! $this->accounted_delivery_cost) {
            if ($this->delivery_after_annex_discount == 0) {
                return false;
            } elseif (floatval($this->delivery_cost) || floatval($this->delivery_cost_extra) || floatval($this->delivery_cost_discount)) {
                return true;
            }
        }

        return false;
    }

    public function parent_contract()
    {
        return $this->belongsTo(self::class, 'parent_contract_id', 'id');
    }

    public function getFinalValueAttribute()
    {
        $result = $this->payed_cost;
//        foreach ($this->decrease_annexes as $a) {
//            if ($a->status == ContractAnnex::DA_DUYET) $result -= $a->total_decrease_after_vat;
//        }

        foreach ($this->addition_annexes as $a) {
            if ($a->status == ServiceContractAdditionAnnex::DA_DUYET) $result += $a->payed_cost;
        }
        return $result;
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
        $annex_ids = ServiceContractAdditionAnnex::query()
            ->where('parent_contract_id', $this->id)
            ->pluck('id')
            ->toArray();
        return ServiceContractItemProduct::query()
            ->select([
                'service_contract_id', 'product_id', 'product_name', 'code', 'unit_id', 'unit_name', 'model_name',
                'root_qty as qty', 'exported_qty', 'price', 'value_extra', 'allocated_price', DB::raw('(root_qty - qty) as decrease_qty'), 'returned_qty'
            ])
            ->whereIn('service_contract_id', array_merge([$this->id], $annex_ids))
            ->get();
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
                'payments',
                'costs.cost',
                'quotations.costs.cost',
                'items' => function ($q1) {
                    $q1->with([
                        'products',
                        'service_level.level'
                    ]);
                },
                'contract_products',
                'employee_create.info',
                'decrease_annexes' => function ($q) {
                    $q->select([
                        'id', 'code', 'service_contract_id'
                    ]);
                },
                'addition_annexes' => function ($q) {
                    $q->select([
                        'id', 'code', 'parent_contract_id'
                    ]);
                },
                'customer'
            ])
            ->first();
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

    public static function getDataForEdit($id)
    {
        $contract = self::where('id', $id)
            ->with([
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
                'costs.cost',
                'quotations' => function ($q) {
                    $q->with([
                        'items' => function ($q1) {
                            $q1->select(['*', 'id as quotation_item_id'])
                                ->with([
                                    'products' => function ($q2) {
                                        $q2->select(['*', 'id as quotation_item_product_id']);
                                    },
                                    'service_levels',
                                    'service_level.level'
                                ]);
                        },
                        'costs.cost'
                    ]);
                },
                'items' => function ($q1) {
                    $q1->with([
                        'products'
                    ]);
                },
                'contract_products'
            ])
            ->first();
        if ($contract->approver && $contract->approver->info) $contract->approver->fullname = $contract->approver->info->fullname;
        $costs = [];
        $revenue_costs = [];
        foreach ($contract->costs as $c) {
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

    public function isContract()
    {
        return $this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG;;
    }

    public function canAdditionAnnex()
    {
        if (Auth::user()->id != $this->created_by) return false;
        return $this->status == self::CO_HIEU_LUC;
    }

    public function canAnnex()
    {
        if (Auth::user()->id != $this->created_by) return false;
        if (in_array($this->type, [self::HOP_DONG, self::PL_BO_SUNG])) return $this->status == self::CO_HIEU_LUC;
        return false;
    }

    public function canProductExport()
    {
        if ($this->isContract()) return $this->status == 6 && Auth::user()->id == $this->created_by;
        return false;
    }


    public function canEdit()
    {
        return Auth::user()->id == $this->created_by && $this->status == 3;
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

    public function canApprove()
    {
        if ($this->status != 2) return false;
        if (Auth::user()->can('Duyệt hợp đồng') && $this->approver_id == Auth::user()->id) return true;
        return false;
    }

    public function canRequestValidApprove()
    {
        return $this->isContract() && $this->status == 1 && Auth::user()->id == $this->created_by;
    }

    public function canValidApproveForm()
    {
        return $this->status == 7 && $this->isContract() && $this->valid_approver_id == Auth::user()->id && Auth::user()->can('Duyệt hợp đồng');
    }

    public function canValidApprove()
    {
        // if (Auth::user()->isRole('Giám đốc')) return true;
        // $department = Auth::user()->info->department;
        // if ($this->sale_fund_remain < 0) {
        //     $max_exceed = $this->net_price * $department->exceed_quota_percent / 100;
        //     if (-$this->sale_fund_remain > $max_exceed) return false;
        // }
        return true;
    }

    public function canLiquidationRecord()
    {
        if ($this->type == self::PL_BO_SUNG) return false;
        if (!in_array($this->status, [self::CO_HIEU_LUC])) return false;
        return $this->created_by == Auth::id();
    }

    public function canSettlementContract()
    {
        if (!in_array($this->status, [self::CO_HIEU_LUC, self::DA_THANH_LY])) return false;
        return $this->created_by == Auth::id();
    }

    public function canCreateLiquidationRecord()
    {
        return !LiquidationRecord::query()->where(['contractable_id' => $this->id, 'contractable_type' => self::class])->first();
    }

    public function canManagePayment()
    {
        if (!in_array($this->status, [1, 6, 9, 10, 11, 12])) return false;

        return $this->canView();
    }

    public static function getDataForAnnex($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->select(['*', 'allocated_price as price',
                        DB::raw('(qty - exported_qty) as qty')
                    ]);
                },
                'items.service_level.level',
                'decrease_annexes' => function ($q) {
                    $q->select(['id', 'code', 'total_decrease_after_vat', 'service_contract_id']);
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
                    $q->select(['id', 'code', 'total_decrease_after_vat', 'service_contract_id']);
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

    public function getAccountingInfo()
    {
        $price = ServiceContractAccountingService::getPrice($this);
        $discount = ServiceContractAccountingService::getDiscount($this);
        $extra = ServiceContractAccountingService::getExtra($this);
        $discount_rate = ServiceContractAccountingService::getDiscountRate($this);
        $net_price = ServiceContractAccountingService::getNetPrice($this);
        $capital_cost = 0;
        if (Auth::user()->isRole('Giám đốc')) {
            $capital_cost = ServiceContractAccountingService::getCapitalCost($this);
        }

        $total_after_discount = $price['total'] - $discount['total'];
        $total_after_discount_percent = $total_after_discount / $price['total'] * 100;
        $after_discount = [
            'total' => $total_after_discount,
            'percent' => $total_after_discount_percent,
            'product' => $price['product'] - $discount['product'],
            'service_pack' => $price['service_pack'] - $discount['service_pack'],
            'repair_service' => $price['repair_service'] - $discount['repair_service'],
            'other_cost' => $price['other_cost'] - $discount['other_cost'],
            'delivery_cost' => $price['delivery_cost'] - $discount['delivery_cost'],
        ];

        $total_before_vat = $price['total'] + $extra['total'] - $discount['total'];
        $total_before_vat_percent = $total_before_vat / $price['total'] * 100;
        $before_vat = [
            'total' => $total_before_vat,
            'percent' => $total_before_vat_percent,
            'product' => $price['product'] + $extra['product'] - $discount['product'],
            'service_pack' => $price['service_pack'] + $extra['service_pack'] - $discount['service_pack'],
            'repair_service' => $price['repair_service'] + $extra['repair_service'] - $discount['repair_service'],
            'other_cost' => $price['other_cost'] + $extra['other_cost'] - $discount['other_cost'],
            'delivery_cost' => $price['delivery_cost'] + $extra['delivery_cost'] - $discount['delivery_cost'],
        ];

        $commission_cost_percent = $this->commission_cost / ($price['total'] - $discount['total']) * 100;
        $commission_cost_reduce = round($extra['total'] * $commission_cost_percent / 100);
        $take_from_extra = $this->vat_extra_cost + $commission_cost_reduce;

        $customer_extra_cost = $extra['total'] - $take_from_extra;
        $customer_cost = $customer_extra_cost + $this->commission_cost;

        $cost_for_market_development = $before_vat['total'] - $before_vat['other_cost'] - $before_vat['delivery_cost'];

        $config = Config::getConfig();
        $employee_create = $this->employee_create->info;
        $department = $employee_create->department;
        $part = $employee_create->part;

        return [
            'id' => $this->id,
            'code' => $this->code,
            'valid_date' => $this->valid_date,
            'valid_approve_document' => $this->valid_approve_document,
            'price' => $price,
            'discount' => $discount,
            'extra' => $extra,
            'discount_rate' => $discount_rate,
            'net_price' => $net_price,
            'after_discount' => $after_discount,
            'before_vat' => $before_vat,
            'commission_cost' => $this->commission_cost,
            'commission_cost_percent' => $commission_cost_percent,
            'take_from_extra' => $take_from_extra,
            'vat_extra_cost_percent' => $this->vat_extra_cost_percent,
            'vat_extra_cost' => $this->vat_extra_cost,
            'commission_cost_reduce' => $commission_cost_reduce,
            'customer_extra_cost' => $customer_extra_cost,
            'customer_cost' => $customer_cost,
            'tndn_tax' => $config->tndn,
            'cptt_tax' => $config->tndn,
            'cost_for_market_development' => $cost_for_market_development,
            'diff_department_lead_percent' => $department ? $department->diff_department_lead_percent : 0,
            'diff_part_lead_percent' => $part ? $part->diff_part_lead_percent : 0,
            'commission_department_lead_percent' => $department ? $department->commission_department_lead_percent : 0,
            'commission_part_lead_percent' => $part ? $part->commission_part_lead_percent : 0,
            'risk_fund' => $department ? $department->risk_fund : 0,
            'capital_cost' => $capital_cost
        ];
    }

    public function getInfoForValidAttribute()
    {
        $contract = self::where('id', $this->id)
            // ->with([
            //     'promotions',
            //     'products' => function($q) {
            //         $q->select(['contract_id', 'price', 'quantity', 'total_amount', 'extra_cost', 'sale_max_percent', 'product_id', 'unit_id', 'adjusted_price']);
            //     },
            //     'employee_create' => withInfo()
            // ])
            ->first();
        $result = $contract->toArray();
        // $department = $this->employee_create->info->department;
        // $result['company_cost_price'] = $contract->company_cost_price;
        // $result['risk_fund'] = $department->risk_fund;
        // $result['month_department_percent'] = $department->month_department_percent;
        // $result['month_department_lead_percent'] = $department->month_department_lead_percent;
        // $result['month_part_lead_percent'] = $department->month_part_lead_percent;
        return $result;
    }

    public function canProductPrepick()
    {
        return $this->isContract() && ($this->status == 1 || $this->status == 6 || $this->status == 7) &&
            Auth::user()->id == $this->created_by && !$this->has_incomplete_prepick &&
            !$this->hasIncompleteExport();
    }

    public function hasIncompleteExport()
    {
        foreach ($this->product_export_requests as $req) {
            if (!$req->is_completed) return true;
        }
        return false;
    }

    public function getHasIncompletePrepickAttribute()
    {
        foreach ($this->product_prepick_requests as $req) {
            if (!$req->is_completed) return true;
        }
        return false;
    }

    public static function searchByFilter($request)
    {
        $result = self::with([
            'customer',
            'employee_create',
            'approver' => withInfo(),
            'valid_approver' => withInfo(),
        ])->where('status', '!=', 0);
        $logged_user = Auth::user();
        if ($request->type == 'approved') {
            $result = $result->whereIn('status', [1, 6, 7, 8, 9])->where('approver_id', $logged_user->id);
        } else if ($request->type == 'rejected') {
            $result = $result->where('status', 5)->where('approver_id', $logged_user->id);
        } else if ($request->type == 'waiting') {
            $result = $result->where('status', 2)->where('approver_id', $logged_user->id);
        } else if ($request->type == 'valid_approved') {
            $result = $result->where('status', 6)->where('valid_approver_id', $logged_user->id);
        } else if ($request->type == 'valid_waiting') {
            $result = $result->where('status', 7)->where('valid_approver_id', $logged_user->id);
        } else if ($request->type == 'department') {
            if ($logged_user->isRole('Trưởng phòng'))
                $result = $result->whereIn('created_by', $logged_user->department_members)->where('status', '!=', 3);
        } else if ($request->type == 'declare-debt-beginning' || $request->type == 'create_bill') {
            $result = $result->where('status', '!=', 3);
            if ($request->type == 'create_bill') $result->where('created_by', $logged_user->id);
        } else if ($request->type == 'create_bill_not_auth') {
            $result = $result->where('status', '<>', 3);
        } else if ($request->type == 'liquidation_record') {
            $result = $result->where('status', 6)->where('created_by', $logged_user->id);
        } else if ($request->type == 'can_addition_annex' || $request->type == 'can_annex') {
            $result = $result->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', self::HOP_DONG)->where('status', 6);
                });
            })->where('created_by', $logged_user->id);
        } else if ($request->type == 'all') {
            if ($logged_user->can('Xem tất cả hợp đồng')) {
                if (!empty($request->company)) {
                    $employees = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                        ->where('company_id', $request->company)
                        ->select(['e.id'])
                        ->pluck('id')
                        ->toArray();
                    $result = $result->whereIn('created_by', $employees);
                }
            } else if ($logged_user->can('Xem hợp đồng công ty')) {
                $result = $result->whereIn('created_by', $logged_user->company_members);
            } else if ($logged_user->can('Xem hợp đồng phòng')) {
                $department_ids = EmployeeManageDepartment::where('employee_id', $logged_user->id)->pluck('department_id')->toArray();
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->whereIn('department_id', $department_ids)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $result = $result->whereIn('created_by', $employee_ids);
            } else if ($logged_user->can('Xem hợp đồng bộ phận')) {
                $part_ids = EmployeeManagePart::where('employee_id', $logged_user->id)->pluck('part_id')->toArray();
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->whereIn('part_id', $part_ids)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $result = $result->whereIn('created_by', $employee_ids);
            } else {
                $result->where('created_by', $logged_user->id);
            }
            $result->where('status', '!=', 3)
                ->where('created_by', '!=', config('admin'));
            if (!empty($request->department)) {
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->where('department_id', $request->department)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $result = $result->whereIn('created_by', $employee_ids);
            }
        } else if ($request->type == 'can_export') {
            $result = $result->where('status', 6)->where('created_by', $logged_user->id);
        } else if ($request->type == 'can_prepick') {
            $result = $result->whereIn('status', [1, 6, 7])->where('created_by', $logged_user->id);
        } else $result = $result->where('created_by', $logged_user->id);

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->customer)) {
            $result = $result->where('customer_id', $request->customer);
        }

        if (!empty($request->service)) {
            $ids = ServiceContractItem::where('service_name', 'like', '%' . $request->service . '%')
                ->orWhere('service_code', 'like', '%' . $request->service . '%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->product)) {
            $ids = ServiceContractItemProduct::where('product_name', 'like', '%' . $request->product . '%')
                ->orWhere('code', 'like', '%' . $request->product . '%')->pluck('service_contract_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver_id)) {
            $result = $result->where('approver_id', $request->approver_id);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if ($request->created_by_name) {
            $result->whereHas('employee_create.info', function ($sql) use ($request) {
                $sql->where('fullname', 'like', "%$request->created_by_name%");
            });
        }

        if ($request->department_name) {
            $result->whereHas('employee_create.info.department', function ($sql) use ($request) {
                $sql->where('name', 'like', "%$request->department_name%");
            });
        }

        if ($request->service_contract_type) {
            $result = $result->where('type', $request->service_contract_type);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function syncItems($items)
    {
        ServiceContractItemProduct::where('service_contract_id', $this->id)->delete();
        ServiceContractItem::where('parent_id', $this->id)->delete();
        foreach ($items as $i) {
            $item = new ServiceContractItem();
            $quotation_item = ServiceQuotationItem::find($i['quotation_item_id']);
            $item->parent_id = $this->id;
            $item->quotation_item_id = $i['quotation_item_id'];
            $item->service_id = $quotation_item->service_id;
            $item->service_name = $quotation_item->service_name;
            $item->service_code = $quotation_item->service_code;
            $item->qty = $quotation_item->qty;
            $item->root_qty = $quotation_item->qty;
            $item->base_workdays = $quotation_item->base_workdays;
            $item->workdays = $quotation_item->workdays;
            $item->price = $quotation_item->price;
            $item->origin_price = $quotation_item->origin_price;
            $item->cost_price = $quotation_item->cost_price;
            $item->total_discount = $i['total_discount'] ?? 0;
            $item->value_discount = $item->total_discount / $item->qty;
            $item->sale_max_percent = $quotation_item->service->sale_max_percent;
            $item->coefficient_cost_price = $quotation_item->service->coefficient_cost_price_service;
            $item->product_code = $quotation_item->product_code;
            $item->product_name = $quotation_item->product_name;
            $item->product_id = $quotation_item->product_id;
            $item->service_level_id = $quotation_item->service_level_id;
            $item->save();
            if (isset($i['products'])) {
                $this->syncProducts($i['products'], $item->id);
            }
        }
    }

    public function syncCosts($costs)
    {
        ServiceContractCost::where('parent_id', '=', $this->id)
            ->delete();
        if ($costs) {
            foreach ($costs as $c) {
                $cost = new ServiceContractCost();
                $company_cost = CompanyCost::where('cost_id', $c['cost_id'])->where('company_id', Auth::user()->info->company_id)->first();
                $cost->parent_id = $this->id;
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->price = $c['price'];
                $cost->value_discount = $c['value_discount'] ?? 0;
                $cost->value_extra = $c['value_extra'] ?? 0;
                $cost->total_price = $c['total_price'];
                $cost->sale_max_percent = $company_cost ? $company_cost->discount : 0;
                $cost->coefficient_cost_price = $cost_obj->rate_value_capital;
                $cost->save();
            }
        }
    }

    public function syncContractProducts($products)
    {
        ServiceContractItemProduct::query()
            ->where('service_contract_id', $this->id)
            ->whereNull('parent_id')
            ->delete();
        $this->syncProducts($products, $parent_id = null);
    }

    public function syncProducts($products, $parent_id = null)
    {
        foreach ($products as $pro) {
            $p = new ServiceContractItemProduct();
            $quotation_item_product = ServiceQuotationItemProduct::find($pro['quotation_item_product_id']);
            $p->parent_id = $parent_id;
            $p->service_contract_id = $this->id;
            $p->quotation_item_product_id = $pro['quotation_item_product_id'];

            $p->product_id = $quotation_item_product->product_id;
            $p->product_name = $quotation_item_product->product_name;
            $p->model_name = $quotation_item_product->model_name;
            $p->model_id = $quotation_item_product->model_id;
            $p->product_attributes = $quotation_item_product->product_attributes;
            $p->extend_attributes = $quotation_item_product->extend_attributes;
            $p->standard_accessories = $quotation_item_product->standard_accessories;
            $p->unit_id = $quotation_item_product->unit_id;
            $p->unit_name = $quotation_item_product->unit_name;
            $p->qty = $quotation_item_product->qty;
            $p->root_qty = $quotation_item_product->qty;
            $p->price = $quotation_item_product->price;
            $p->origin_price = $quotation_item_product->origin_price;
            $p->total_price = $p->qty * $p->price;
            $p->total_extra = $pro['total_extra'] ?? 0;
            $p->value_extra = round($p->total_extra / $p->qty);
            $p->total_discount = $pro['total_discount'] ?? 0;
            $p->value_discount = round($p->total_discount / $p->qty);
            $p->allocated_price = $p->price + $p->value_extra - $p->value_discount;
            $p->sale_max_percent = Product::getPriceByUnitAndType($p->product_id, $p->unit_id, $this->price_type)->sale_max_percent;
            $p->avatar = $quotation_item_product->avatar;
            $p->code = $quotation_item_product->code;
            $p->brand_id = $quotation_item_product->brand_id;
            $p->brand_name = $quotation_item_product->brand_name;
            $p->origin_id = $quotation_item_product->origin_id;
            $p->origin_name = $quotation_item_product->origin_name;
            $p->guarantee = $quotation_item_product->guarantee;
            $p->guarantee_type = $quotation_item_product->guarantee_type;
            $p->unit_coefficient = $quotation_item_product->unit_coefficient;
            $p->net_price = $quotation_item_product->price - ($quotation_item_product->price * $p->sale_max_percent / 100);
            $p->save();
        }
    }

    public function syncPayments($payments)
    {
        ServiceContractPayment::where('parent_id', '=', $this->id)
            ->delete();
        if ($payments) {
            foreach ($payments as $index => $p) {
                $payment = new ServiceContractPayment();
                $payment->parent_id = $this->id;
                $payment->index = $index + 1;
                $payment->deadline = isset($p['deadline']) ? $p['deadline'] : null;
                $payment->amount = $p['amount'];
                $payment->percent = $p['percent'];
                $payment->deadline = isset($p['note']) ? $p['note'] : null;
                $payment->addition_content = isset($p['addition_content']) ? $p['addition_content'] : null;
                $payment->save();
            }
        }
    }

    public function getPrintDataAttribute($value)
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['NGAY'] = Carbon::parse($this->created_at)->day;
        $result['THANG'] = Carbon::parse($this->created_at)->month;
        $result['NAM'] = Carbon::parse($this->created_at)->year;
        $result['SO_HOP_DONG'] = $this->code;
        $result['KHACH_HANG'] = $this->customer_name;
        $result['DIA_CHI_KHACH_HANG'] = $this->invoice_export_address ? $this->invoice_export_address : $this->customer_address;
        $result['DIEN_THOAI_KHACH_HANG'] = createHolder($this->customer_mobile, 40);
        $result['FAX_KHACH_HANG'] = createHolder($this->customer_fax, 40, " ");
        $result['STK_KHACH_HANG'] = $this->account_number . ($this->bank_name ? ' tại ' . $this->bank_name . ($this->bank_branch ? ' - Chi nhánh ' . $this->bank_branch : '') : '');
        $result['TK_KH'] = $this->account_number;
        $result['TEN_TK_KH'] = $this->account_name;
        $result['NGAN_HANG_KH'] = $this->bank_name;
        $result['MST_KHACH_HANG'] = $this->identity_card_number;
        $result['CMND_KHACH_HANG'] = $this->identity_card_number;
        $result['NGAY_CAP_CMND'] = $this->identity_card_date ? createHolder(Carbon::parse($this->identity_card_date)->format('d/m/Y'), 40) : '';
        $result['NOI_CAP_CMND'] = $this->identity_card_place_province ? $this->identity_card_place_province->name : '';
        $result['NGUOI_DAI_DIEN'] = createHolder($this->deputy_name, 40);
        $result['CHUC_VU_NGUOI_DAI_DIEN'] = $this->deputy_role;
        $result['NGUOI_THEO_DOI_BEN_A'] = $this->customer_contact_name;
        $result['NVKD'] = createHolder($this->employee_create->fullname, 40);
        $result['CHI_TIET_HOP_DONG'] = $this->product_table;
        $result['CHI_TIET_HOP_DONG_04A'] = $this->product_table_04a;
        $result['CHI_TIET_KHONG_BAO_HANH'] = $this->product_table_without_guarantee;
        $result['CHI_PHI_THIET_BI'] = formatCurrency($this->product_price);
        $result['CHI_PHI_NHAN_CONG'] = formatCurrency($this->work_price);
        $result['CHI_PHI_KHAC'] = formatCurrency($this->sum_cost);
        $result['THANH_TIEN'] = formatCurrency($this->total_price + $this->total_extra_cost);
        $result['THANH_TIEN_SAU_GIAM_GIA'] = formatCurrency($this->cost_after_sale + $this->total_extra_cost);
        $result['TONG_TRUOC_THUE'] = formatCurrency($this->cost_before_vat);
        $result['GIAM_GIA_DON_HANG'] = formatCurrency($this->sale_invoice);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['TONG_CONG'] = formatCurrency($this->payed_cost);
        $result['THANH_TOAN'] = $this->payment_print;
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost));
        $result['CHI_PHI_VAN_CHUYEN'] = formatCurrency($this->delivery_cost);
        $result['STK_CONG_TY'] = $this->company_account_number . ' tại ' . $this->company_bank_name . ' - Chi nhánh ' . $this->company_bank_branch;
        $result['TK_CONG_TY'] = $this->company_account_number;
        $result['TEN_TK_CONG_TY'] = $this->company_account_name;
        $result['NGAN_HANG_CONG_TY'] = $this->company_bank_name;
        $result['NGUOI_DAI_DIEN_CONG_TY'] = mb_strtoupper($this->approver->fullname, "UTF-8");
        $result['NGUOI_LIEN_HE_CONG_TY'] = mb_strtoupper($this->quotations[0]->employee_create->fullname, "UTF-8");
        $result['SDT_NGUOI_LIEN_HE_CONG_TY'] = $this->quotations[0]->employee_create->info->telephone;
        $result['CHUC_VU_NGUOI_DAI_DIEN_CONG_TY'] = $this->approver_role;
        $result['TEN_CONG_TY'] = $this->company_name;
        $result['SDT_CONG_TY'] = $this->company_phone;
        $result['DIA_CHI_CONG_TY'] = $this->company_address;
        $result['MST_CONG_TY'] = $this->company_tax_code;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['DIEU_KHOAN'] = $this->quotations[0]->footer;
        $result['DIA_CHI_GIAO_HANG'] = $this->quotations[0]->delivery_place;
        $result['NGUOI_LIEN_HE'] = $this->customer_contact_name;
        $result['DIEN_THOAI_NGUOI_LIEN_HE'] = $this->customer_contact_phone;
        $result['DAI_DIEN_BEN_BAN'] = mb_strtoupper($this->quotations[0]->employee_create->fullname, "UTF-8") . ' - ' . $this->quotations[0]->employee_create->info->telephone;

        $result['VAT_NOTE'] = $this->vat_percent ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';

        $cost_services = collect();
        if (count($this->costs) > 0) {
            foreach ($this->costs as $serviceContractCost) {
                if ($serviceContractCost->cost->revenue_calculation) {
                    $cost_services->push($serviceContractCost);
                }
            }
        }

        $result['DICH_VU_DI_KEM'] = '' ;
        $result['CHI_PHI_DICH_VU_DI_KEM'] = 0;

        if(count($cost_services)) {
            $costCC = $cost_services->sum(function($cost_service) {
                return $cost_service->price + $cost_service->value_extra;
            });
            $result['DICH_VU_DI_KEM'] = $cost_services->implode('name', ', ');
            $result['CHI_PHI_DICH_VU_DI_KEM'] = formatCurrency($costCC);
            $result['BANG_CHU_CHI_PHI_DICH_VU_DI_KEM'] = ucfirst(convertNumberToWords($costCC));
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

    public function getProductTableAttribute($value)
    {
        $data = '';
        $indexLastItem = count($this->items);

        foreach ($this->items as $index_item => $item) {
            $total_prices = 0;

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center"><b>' . (convertToRoman($index_item + 1)) . '</b></td>';
            $data = $data . '<td>
                <div>
                    <b>' . $item->service_name . '</b>
                </div>
                <i style="font-size: 0.8em">' . $item->note . '</i>
            </td>';
            $data = $data . '<td style="vertical-align: top">' . formatCurrency($item->qty) . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency($item->price) . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency($item->qty * $item->price) . '</td>';
            $data = $data . '<td style="vertical-align: top"></td>';
            $data = $data . '</tr>';

            foreach ($item->products as $index_product => $product) {
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($index_product + 1) . '</td>';
                $data = $data . '<td>
                    <div>
                        <b>' . $product->product_name . '</b>
                    </div>
                    <i style="font-size: 0.8em">' . $product->note . '</i>
                    <div>
                        Model: ' . $product->model_name . '</br>
                    </div>
                    <div>
                        Mã: ' . $product->code . '</br>
                    </div>
                </td>';

                $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->qty) . " " . ($product->unit_name) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency(($product->price + $product->value_extra)) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency((($product->price + $product->value_extra)) * $product->qty) . '</td>';
                $data = $data . '<td style="vertical-align: top">' . $product->guarantee_data . '</td>';
                $data = $data . '</tr>';

                $total_prices += (($product->price + $product->value_extra)) * $product->qty;
            }

            $total_prices += ($item->qty * $item->price);

            $data .= '<tr>
                        <td></td>
                        <td colspan="3" style="text-align: left"><b>Tổng tiền</b></td>
                        <td colspan="1" style="text-align: right">' . formatCurrency($total_prices) . '</td>
                        <td colspan="1" style="text-align: right"></td>
                      </tr>';
//            $data = $data . '<tr>';
//            $data = $data . '<td style="text-align: center">' . (count($item->products) + 1) . '</td>';
//            $data = $data . '<td><b>Nhân công</b></td>';
//            $data = $data . '<td style="vertical-align: top">' . formatCurrency($item->workdays) . ' công</td>';
//            $data = $data . '<td style="vertical-align: top; text-align: center">' . formatCurrency($item->price) . '</td>';
//            $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency($item->workdays * $item->price) . '</td>';
//            $data = $data . '<td style="vertical-align: top"></td>';
            $data = $data . '</tr>';
        }

        $footer = '';
        $cost_service = [];
        $cost_other = [];

        if (count($this->costs) > 0) {
            foreach ($this->costs as $serviceContractCost) {
                if ($serviceContractCost->cost->revenue_calculation) {
                    $cost_service[] = $serviceContractCost;
                } else {
                    $cost_other[] = $serviceContractCost;
                }

                if ($this->quotations()->count() > 0) {
                    foreach ($this->quotations as $quotation) {
                        foreach ($quotation->costs as $cost) {
                            if ($cost->cost_id == $serviceContractCost->cost_id) {
                                $serviceContractCost->note = $cost->note;
                            }
                        }
                    }
                }

            }
        }


        if (count($this->contract_products) > 0) {
            $total_prices_product = 0;
            $indexLastItem += 1;
            $footer = $footer . '<tr>
                    <td style="text-align: center"><b>' . convertToRoman($indexLastItem) . '</b></td>
                    <td colspan="5" style="text-align: left"><b>HÀNG HÓA</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center" colspan="1"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center" colspan="1"><b>Số lượng</b></td>
                    <td style="text-align: center" colspan="1"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center" colspan="1"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center" colspan="1"><b>Bảo hành</b></td>
                </tr>
                ';
            foreach ($this->contract_products as $index => $product) {
                $footer .= '
                <tr>
                    <td style="text-align: center">' . ($index + 1) . '</td>
                    <td  style="text-align: left">' . $product->product_name . '</td>
                    <td style="text-align: left">' . formatCurrency($product->qty) . " " . ($product->unit_name) . '</td>
                    <td  style="text-align: right">' . formatCurrency(($product->price + $product->value_extra)) . '</td>
                    <td  style="text-align: right">' . formatCurrency((($product->price + $product->value_extra)) * $product->qty) . '</td>
                    <td  style="text-align: center">' . $product->guarantee_data . '</td>
                </tr>
            ';
                $total_prices_product += (($product->price + $product->value_extra)) * $product->qty;
            }
            $footer .= '<tr>
                            <td></td>
                            <td colspan="3" style="text-align: left"><b>Tổng tiền</b></td>
                            <td colspan="" style="text-align: right">' . formatCurrency($total_prices_product) . '</td>
                            <td colspan="1" style="text-align: right"></td>
                        </tr>';

        }

        if (count($cost_service) > 0) {
            $indexLastItem += 1;
            $total_prices_cost_service = 0;

            $footer = $footer . '<tr>
                    <td style="text-align: center"><b>' . convertToRoman($indexLastItem) . '</b></td>
                    <td colspan="5" style="text-align: left"><b>CHI PHÍ DỊCH VỤ ĐI KÈM</b></td>

                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center" colspan="2"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';
            foreach ($cost_service as $index => $cost) {
                // service_contract -> quotations ->costs
                $footer .= '
                <tr>
                    <td style="text-align: center">' . ($index + 1) . '</td>
                    <td colspan="2" style="text-align: left">' . $cost->name . '</td>
                    <td colspan="2" style="text-align: right">' . formatCurrency($cost->price + $cost->value_extra) . '</td>
                    <td colspan="1" style="text-align: center">' . ($cost->note) . '</td>
                </tr>
            ';

                $total_prices_cost_service += $cost->price + $cost->value_extra;
            }

            $footer .= '<tr>
                            <td></td>
                            <td colspan="2" style="text-align: left"><b>Tổng tiền</b></td>
                            <td colspan="2" style="text-align: right">' . formatCurrency($total_prices_cost_service) . '</td>
                            <td colspan="1" style="text-align: right"></td>
                        </tr>';

        }

        if (count($cost_other) > 0 || $this->product_price > 0 || $this->work_price > 0 ||
            $this->delivery_cost > 0) {
            $total_prices_cost_service_other = 0;
            $indexLastItem += 1;

            $footer = $footer . '<tr>
                    <td style="text-align: center"><b>' . convertToRoman($indexLastItem) . '</b></td>
                    <td colspan="5" style="text-align: left"><b>CHI PHÍ KHÁC</b></td>

                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center" colspan="2"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

            $indexOrder = count($cost_other) > 0 ? count($cost_other) : 0;
            foreach ($cost_other as $index => $cost) {

                $footer .= '
                <tr>
                    <td style="text-align: center">' . ($index + 1) . '</td>
                    <td colspan="2" style="text-align: left">' . $cost->name . '</td>
                    <td colspan="2" style="text-align: right">' . formatCurrency($cost->price + $cost->value_extra) . '</td>
                    <td colspan="1" style="text-align: center">' . ($cost->note) . '</td>
                </tr>
            ';

                $total_prices_cost_service_other += $cost->price + $cost->value_extra;
            }

            if ($this->product_price > 0) {
                $indexOrder += 1;
                $footer = $footer . '<tr>
                    <td style="text-align: center">' . ($indexOrder) . '</td>
                    <td colspan="2" style="text-align: left">Chi phí thiết bị</td>
                    <td colspan="2" style="text-align: right">' . formatCurrency($this->product_price) . '</td>
                    <td colspan="1" style="text-align: center"></td>
                </tr>';

                $total_prices_cost_service_other += $this->product_price;
            }

            if ($this->work_price > 0) {
                $indexOrder += 1;
                $footer = $footer . '<tr>
                    <td style="text-align: center">' . ($indexOrder) . '</td>
                    <td colspan="2" style="text-align: left">Chi phí nhân công</td>
                    <td colspan="2" style="text-align: right">' . formatCurrency($this->work_price) . '</td>
                    <td colspan="1" style="text-align: center"></td>
                </tr>';

                $total_prices_cost_service_other += $this->work_price;
            }

            if ($this->delivery_cost > 0) {
                $indexOrder += 1;
                $footer = $footer . '<tr>
                    <td style="text-align: center">' . ($indexOrder) . '</td>
                    <td colspan="2" style="text-align: left">Chi phí vận chuyển</td>
                    <td colspan="2" style="text-align: right">' . formatCurrency($this->delivery_cost) . '</td>
                    <td colspan="1" style="text-align: center"></td>
                </tr>';

                $total_prices_cost_service_other += $this->delivery_cost;

            }

            $footer .= '<tr>
                            <td></td>
                            <td colspan="2" style="text-align: left"><b>Tổng tiền</b></td>
                            <td colspan="2" style="text-align: right">' . formatCurrency($total_prices_cost_service_other) . '</td>
                            <td colspan="1" style="text-align: right"></td>
                        </tr>';
        }

        if ($this->sale_invoice > 0 || $this->vat_percent > 0) {
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Thành tiền</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->total_price + $this->total_extra_cost) . '</td>
                <td></td>
            </tr>';
        }
        if ($this->sale_invoice > 0) {
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Giảm giá đơn hàng</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->sale_invoice) . '</td>
                <td></td>
            </tr>';
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Thành tiền sau giảm giá</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->cost_after_sale + $this->total_extra_cost) . '</td>
                <td></td>
            </tr>';
        }
        if ($this->vat_percent > 0) {
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Tổng trước thuế</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->cost_before_vat) . '</td>
                <td></td>
            </tr>';
        }
        if ($this->vat_percent > 0) {
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Thuế VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->vat_cost) . '</td>
                <td></td>
            </tr>';
        }
        $footer = $footer . '<tr>
            <td colspan="3" style="text-align: center"><b>Tổng cộng</b></td>
            <td colspan="2" style="text-align: right"><b>' . formatCurrency($this->payed_cost) . '</b></td>
            <td></td>
        </tr>';
        $footer = $footer . '<tr>
            <td colspan="6" style="text-align: center">
                <i><b>Bằng chữ: </b>' . ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng</i>
            </td>
        </tr>';

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm, dịch vụ</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data . $footer .
            '</tbody>
        </table>';

        return $result;
    }

    public function getProductTable04aAttribute($value)
    {
        $data = '';
        $index = 0;
        $cost_service = [];
        $cost_other = [];

        if (count($this->costs) > 0) {
            foreach ($this->costs as $serviceContractCost) {
                if ($serviceContractCost->cost->revenue_calculation) {
                    $cost_service[] = $serviceContractCost;
                } else {
                    $cost_other[] = $serviceContractCost;
                }
            }
        }
        $total_prices = 0;
        $total_prices_product = 0;
        $total_prices_cost_service = 0;
        $total_prices_cost_service_other = 0;

        if (count($this->items)) {
            $data .= '<div style="font-weight: bold">' . convertToRoman($index + 1) . '. Gói dịch vụ</div><br/>';
            $rows = '';

            foreach ($this->items as $index_item => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index_item + 1) . '</td>';
                $rows = $rows . '<td><b>' . $item->service_name . '</b></div></td>';
                $rows = $rows . '<td><b>gói</b></div></td>';
                $rows = $rows . '<td style="vertical-align: top">' . formatCurrency($item->qty) . '</td>';
                $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency($item->price) . '</td>';
                $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency($item->qty * $item->price) . '</td>';
                $rows = $rows . '</tr>';

                foreach ($item->products as $product) {
                    $rows = $rows . '<tr>';
                    $rows = $rows . '<td style="text-align: center"></td>';
                    $rows = $rows . '<td>
                    <div>
                        <b>' . $product->product_name . '</b>
                    </div>
                    <i style="font-size: 0.8em">' . $product->note . '</i>
                    <div>
                        Model: ' . $product->model_name . '</br>
                    </div>
                    <div>
                        Mã: ' . $product->code . '</br>
                    </div>
                </td>';
                    $rows = $rows . '<td style="vertical-align: top">' . ($product->unit_name) . '</td>';
                    $rows = $rows . '<td style="vertical-align: top">' . formatCurrency($product->qty) . '</td>';
                    $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency(($product->price + $product->value_extra)) . '</td>';
                    $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency((($product->price + $product->value_extra)) * $product->qty) . '</td>';
                    $rows = $rows . '</tr>';

                    $total_prices += (($product->price + $product->value_extra)) * $product->qty;
                }

                $total_prices += ($item->qty * $item->price);
            }

            $rows .= '<tr>
                        <td></td>
                        <td colspan="4" style="text-align: left"><b>Tổng dịch vụ</b></td>
                        <td colspan="1" style="text-align: right">' . formatCurrency($total_prices) . '</td>
                      </tr>';

            $data .= '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>TT</b></td>
                    <td style="text-align: center"><b>Tên dịch vụ</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                </tr>
            </thead>
            <tbody>'
                . $rows .
                '</tbody>
        </table> <br>';

        }

        if (count($this->contract_products) > 0) {

            $index += 1;
            $data .= '<div style="font-weight: bold">' . convertToRoman($index + 1) . '. Vật tư hàng hóa</div><br/>';
            $rows = '';

            foreach ($this->contract_products as $index => $product) {

                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td><div>
                        <b>' . $product->product_name . '</b>
                    </div>
                    <i style="font-size: 0.8em">' . $product->note . '</i>
                    <div>
                        Model: ' . $product->model_name . '</br>
                    </div>
                    <div>
                        Thương hiệu: ' . $product->brand_name . '</br>
                    </div>
                    <div>
                        Xuất xứ: ' . $product->origin_name . '</br>
                    </div>
                    </div></td>';
                $rows = $rows . '<td>' . $product->unit_name . '</div></td>';
                $rows = $rows . '<td>' . formatCurrency($product->qty) . '</div></td>';
                $rows = $rows . '<td style=" text-align: right">' . formatCurrency(($product->price + $product->value_extra)) . '</div></td>';
                $rows = $rows . '<td style=" text-align: right">' . formatCurrency((($product->price + $product->value_extra)) * $product->qty) . '</div></td>';
                $rows .= '<td style="vertical-align: center; text-align: center">';
                $rows .= ($product->product->avatar ? '<div><img width="75" height="75" src="' . $product->product->avatar . '"></div>' : '');
                $rows .= '</td> <tr>';
                $total_prices_product += ((($product->price + $product->value_extra)) * $product->qty);
            }
            $rows .= '<tr>
                        <td></td>
                        <td colspan="4" style="text-align: left"><b>Tổng vật tư hàng hóa</b></td>
                        <td colspan="1" style="text-align: right">' . formatCurrency($total_prices_product) . '</td>
                        <td colspan="1" style="text-align: right"></td>
                      </tr>';

            $data .= '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>TT</b></td>
                    <td style="text-align: center"><b>Tên vật tư hàng hóa</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
                . $rows .
                '</tbody>
        </table><br>';

        }

        if (count($cost_service) > 0) {
            $index += 1;

            $data .= '<div style="font-weight: bold">' . convertToRoman($index + 1) . '. Dịch vụ đi kèm</div><br/>';
            $rows = '';

            foreach ($cost_service as $indexCost => $cost) {

                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($indexCost + 1) . '</td>';
                $rows = $rows . '<td>' . $cost->name . '</div></td>';
                $rows = $rows . '<td style="text-align: right">' . formatCurrency($cost->price + $cost->value_extra) . '</div></td>';
                $rows = $rows . '<td>' . $cost->note . '</div></td>';

                $total_prices_cost_service += ($cost->price + $cost->value_extra);
            }

            $rows .= '<tr>
                        <td></td>
                        <td colspan="2" style="text-align: left"><b>Tổng dịch vụ</b></td>
                        <td colspan="1" style="text-align: right">' . formatCurrency($total_prices_cost_service) . '</td>
                      </tr>';

            $data .= '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>TT</b></td>
                    <td style="text-align: center"><b>Tên dịch vụ</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
                . $rows .
                '</tbody>
        </table><br>';

        }

        if (count($cost_other) > 0 || $this->product_price > 0 || $this->work_price > 0 ||
            $this->delivery_cost > 0) {
            $index += 1;

            $data .= '<div style="font-weight: bold">' . convertToRoman($index + 1) . '. Chi phí khác</div><br/>';
            $rows = '';

            $indexOrder = count($cost_other) > 0 ? count($cost_other) : 0;

            foreach ($cost_other as $indexC => $cost) {

                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($indexC + 1) . '</td>';
                $rows = $rows . '<td>' . $cost->name . '</div></td>';
                $rows = $rows . '<td style="text-align: right">' . formatCurrency($cost->price + $cost->value_extra) . '</div></td>';
                $rows = $rows . '<td>' . $cost->note . '</div></td>';

                $total_prices_cost_service_other += ($cost->price + $cost->value_extra);
            }

            if ($this->product_price > 0) {
                $indexOrder += 1;
                $rows = $rows . '<tr>
                    <td style="text-align: center">' . ($indexOrder) . '</td>
                    <td colspan="" style="text-align: left">Chi phí thiết bị</td>
                    <td colspan="" style="text-align: right">' . formatCurrency($this->product_price) . '</td>
                    <td colspan="" style="text-align: center"></td>
                </tr>';

                $total_prices_cost_service_other += $this->product_price;
            }

            if ($this->work_price > 0) {
                $indexOrder += 1;
                $rows = $rows . '<tr>
                    <td style="text-align: center">' . ($indexOrder) . '</td>
                    <td colspan="" style="text-align: left">Chi phí nhân công</td>
                    <td colspan="" style="text-align: right">' . formatCurrency($this->work_price) . '</td>
                    <td colspan="" style="text-align: center"></td>
                </tr>';

                $total_prices_cost_service_other += $this->work_price;
            }

            if ($this->delivery_cost > 0) {
                $indexOrder += 1;
                $rows = $rows . '<tr>
                    <td style="text-align: center">' . ($indexOrder) . '</td>
                    <td colspan="" style="text-align: left">Chi phí vận chuyển</td>
                    <td colspan="" style="text-align: right">' . formatCurrency($this->delivery_cost) . '</td>
                    <td colspan="" style="text-align: center"></td>
                </tr>';

                $total_prices_cost_service_other += $this->delivery_cost;
            }

            $rows .= '<tr>
                        <td></td>
                        <td colspan="2" style="text-align: left"><b>Tổng chi phí</b></td>
                        <td colspan="1" style="text-align: right">' . formatCurrency($total_prices_cost_service_other) . '</td>
                      </tr>';

            $data .= '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>TT</b></td>
                    <td style="text-align: center"><b>Tên dịch vụ</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
                . $rows .
                '</tbody>
        </table> <br>';
        }

        $index += 1;
        $data .= '<div style="font-weight: bold">' . convertToRoman($index + 1) . '. Tổng thanh toán</div><br/>';
        $rows = '';

        if ($this->sale_invoice > 0 || $this->vat_percent > 0) {
            $rows = $rows . '<tr>
                <td></td>
                <td colspan="3" style="text-align: left"><b>Tổng thành tiền</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->total_price + $this->total_extra_cost) . '</td>

            </tr>';
        }

        if ($this->sale_invoice > 0) {
            $rows = $rows . '<tr>
                <td></td>
                <td colspan="3" style="text-align: left"><b>Giảm giá đơn hàng</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->sale_invoice) . '</td>
            </tr>';
            $rows = $rows . '<tr>
                <td></td>
                <td colspan="3" style="text-align: left"><b>Tổng tiền sau giảm giá</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->cost_after_sale + $this->total_extra_cost) . '</td>
            </tr>';
        }

        if ($this->vat_percent > 0) {
            $rows = $rows . '<tr>
                <td></td>
                <td colspan="3" style="text-align: left"><b>Tổng trước thuế</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->cost_before_vat) . '</td>
            </tr>';

            $rows = $rows . '<tr>
                <td></td>
                <td colspan="3" style="text-align: left"><b>Thuế VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->vat_cost) . '</td>
            </tr>';
        }

        $rows = $rows . '<tr>
            <td></td>
            <td colspan="3" style="text-align: left"><b>Tổng thanh toán</b></td>
            <td colspan="2" style="text-align: right"><b>' . formatCurrency($this->payed_cost) . '</b></td>
        </tr>';
        $rows = $rows . '<tr>
            <td></td>
            <td colspan="5" style="text-align: left"><b>Bằng chữ: ' . ucfirst(convertNumberToWords($this->payed_cost)) . '</b></td>
        </tr>';

        $data .= '<table style="width: 100%">
            <thead>

            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table><br>';

        return $data;
    }

    public function getProductTableWithoutGuaranteeAttribute($value)
    {
        $data = '';
        foreach ($this->items as $index_item => $item) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center"><b>' . (convertToRoman($index_item + 1)) . '</b></td>';
            $data = $data . '<td>
                <div>
                    <b>' . $item->service_name . '</b>
                </div>
                <i style="font-size: 0.8em">' . $item->note . '</i>
            </td>';
            $data = $data . '<td style="vertical-align: top"></td>';
            $data = $data . '<td style="vertical-align: top; text-align: center"></td>';
            $data = $data . '<td style="vertical-align: top; text-align: right"></td>';
            $data = $data . '</tr>';
            foreach ($item->products as $index_product => $product) {
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($index_product + 1) . '</td>';
                $data = $data . '<td>
                    <div>
                        <b>' . $product->product_name . '</b>
                    </div>
                    <i style="font-size: 0.8em">' . $product->note . '</i>
                    <div>
                        Model: ' . $product->model_name . '</br>
                    </div>
                    <div>
                        Mã: ' . $product->code . '</br>
                    </div>
                </td>';
                $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->qty) . " " . ($product->unit_name) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: center">' . formatCurrency(($product->total_price + $product->extra_cost) / $product->qty) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency($product->total_price + $product->extra_cost) . '</td>';
                $data = $data . '</tr>';
            }
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . (count($item->products) + 1) . '</td>';
            $data = $data . '<td><b>Nhân công</b></td>';
            $data = $data . '<td style="vertical-align: top">' . formatCurrency($item->workdays) . ' công</td>';
            $data = $data . '<td style="vertical-align: top; text-align: center">' . formatCurrency($item->price) . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency($item->workdays * $item->price) . '</td>';
            $data = $data . '</tr>';
        }

        $footer = '';
        if ($this->product_price > 0) {
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Chi phí thiết bị</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->product_price) . '</td>
            </tr>';
        }
        if ($this->work_price > 0) {
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Chi phí nhân công</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->work_price) . '</td>
            </tr>';
        }
        foreach ($this->costs as $c) {
            if ($c->total_price > 0) {
                $footer = $footer . '<tr>
                    <td colspan="3" style="text-align: center"><b>' . $c->name . '</b></td>
                    <td colspan="2" style="text-align: right">' . formatCurrency($c->total_price) . '</td>
                </tr>';
            }
        }
        if ($this->delivery_cost > 0) {
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Chi phí vận chuyển</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->delivery_cost) . '</td>
            </tr>';
        }
        if ($this->sale_invoice > 0 || $this->vat_percent > 0) {
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Thành tiền</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->total_price + $this->total_extra_cost) . '</td>
            </tr>';
        }
        if ($this->sale_invoice > 0) {
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Giảm giá đơn hàng</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->sale_invoice) . '</td>
            </tr>';
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Thành tiền sau giảm giá</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->cost_after_sale + $this->total_extra_cost) . '</td>
            </tr>';
        }
        if ($this->vat_percent > 0) {
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Tổng trước thuế</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->cost_before_vat) . '</td>
            </tr>';
        }
        if ($this->vat_percent > 0) {
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: center"><b>Thuế VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($this->vat_cost) . '</td>
            </tr>';
        }
        $footer = $footer . '<tr>
            <td colspan="3" style="text-align: center"><b>Tổng cộng</b></td>
            <td colspan="2" style="text-align: right"><b>' . formatCurrency($this->payed_cost) . '</b></td>
        </tr>';
        $footer = $footer . '<tr>
            <td colspan="5" style="text-align: center">
                <i><b>Bằng chữ: </b>' . ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng</i>
            </td>
        </tr>';

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm, dịch vụ</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data . $footer .
            '</tbody>
        </table>';
        return $result;
    }

    public function getDataForWarehouseExportAttribute($value)
    {
        $products = ServiceContractItemProduct::select([
            'id',
            'id as service_contract_item_product_id',
            'service_contract_id',
            'product_name',
            'model_name',
            'qty as contract_qty',
            'brand_id',
            'unit_id',
            'unit_name',
            'code',
            'avatar',
            'product_id',
            'price',
            'value_extra',
            'exported_qty',
            'allocated_price'
        ])
            ->with(['brand'])
            ->where('service_contract_id', $this->id)
            ->get();
        return $this->formatWarehouseExportData($products);
    }

    public function formatWarehouseExportData($products)
    {
        foreach ($products as $p) {
            $p->exporting_qty = $p->exporting_qty;
            $p->qty = $p->qty - $p->exported_qty - $p->exporting_qty;
        }
        $result = [
            'parent' => [
                'id' => $this->id,
                'code' => $this->code,
                'customer_type' => $this->customer_type,
                'customer_name' => $this->customer_name,
                'customer_address' => $this->invoice_export_address ? $this->invoice_export_address : $this->customer_address,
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
                'sale_invoice' => $this->sale_invoice,

                'customer' => [
                    'code' => $this->customer->code
                ]
            ],
            'products' => $products
        ];
        return $result;
    }

    public function getNeedCheckExportedAttribute()
    {
        return true;
    }

    public function getDataForWarehousePrepickAttribute()
    {
        $all_products = ServiceContractItemProduct::select(['*', 'qty as contract_qty'])
            ->with(['brand'])
            ->where('service_contract_id', $this->id)
            ->get();
        $products = [];
        foreach ($all_products as $p) {
            $exist = array_find_index($products, function ($el) use ($p) {
                return $el['product_id'] == $p['product_id'] && $el['unit_id'] == $p['unit_id'];
            });
            if ($exist != -1) {
                $products[$exist]['qty'] += $p->qty;
                $products[$exist]['contract_qty'] += $p->qty;
                $products[$exist]['exported_qty'] += $p->exported_qty;
            } else array_push($products, $p);
        }
        return [
            'parent' => [
                'id' => $this->id,
                'code' => $this->code,
                'customer_type' => $this->customer_type,
                'customer_name' => $this->customer_name,
                'customer_address' => $this->invoice_export_address ? $this->invoice_export_address : $this->customer_address,
                'customer_contact_phone' => $this->customer_contact_phone,
                'delivery_place' => $this->quotations[0]->delivery_place,
                'customer_mobile' => $this->customer_mobile,
                'customer_short_name' => $this->customer_short_name,
                'gara_name' => $this->gara_name,
                'identity_card_number' => $this->identity_card_number,
                'customer_contact_name' => $this->customer_contact_name,
                'contact_address' => $this->contact_address,
                'customer_id' => $this->customer_id,
                'vat_percent' => $this->vat_percent,
                'customer' => [
                    'code' => $this->customer->code
                ]
            ],
            'products' => $products
        ];
    }

    public function getPayedDeliveryCostAttribute()
    {
        return ProductExport::where('service_contract_id', $this->id)
            ->where('status', 1)
            ->sum('total_cost_transition');
    }

    /**
     * @param $customer
     * @return array
     */
    public static function getServiceContractReport($customer)
    {
        $rsp = ServiceContract::query()
            ->selectRaw(DB::raw('COUNT(*) as total, SUM(payed_cost) as total_cost'))
            ->where('customer_id', $customer->id)
            ->whereIn('status', [6, 8, 9])
            ->first();

        $contracts = ServiceContract::query()
            ->where('customer_id', $customer->id)
            ->whereIn('status', [6, 8, 9])
            ->get();

        return [
            'title' => 'Hợp đồng dịch vụ',
            'total' => $rsp->total,
            'cost' => $rsp->total_cost,
            'contracts' => $contracts,
        ];
    }

    public static function getForSelect($customer_id)
    {
        return self::select(['id', 'code'])
            ->where([
                'customer_id' => $customer_id
            ])
            ->whereIn('status', [1, 6, 8, 9])
            ->orderBy('code', 'ASC')
            ->get();
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('serviceContract.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public function getLink($id, $code)
    {
        return '<a href="' . route('serviceContract.show', $id) . '" title="Xem" target="_blank">' . $code . '</a>';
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
                'costs.cost',
                'items.service_level.level'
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

            if (count($contract->quotations)) {
                foreach ($contract->quotations[0]->costs as $cost) {
                    if ($cost->cost_id == $c->cost->id) $c->note = $cost->note;
                }
            }
        }

        $items = [];
        foreach ($contract->items as $item) {
            if (intval($item->qty)) {
                $items[] = $item;
            }
        }

        if (count($contract->quotations) && $contract->quotations[0]->items) {
            foreach ($contract->quotations[0]->items as $q_item) {
                foreach ($contract->items as $item) {
                    if ($q_item->service_id == $item->service_id) $item->note = $q_item->note;
                }
            }
        }

        $result = $contract->toArray();
        $result['costs'] = $costs;
        $result['revenue_costs'] = $revenue_costs;
        $result['items'] = $items;

        return $result;
    }


    /**
     * @param $type
     * @return array|void
     */
    public function getDataForBillPaymentRequest($type, $work_id)
    {
        $message = '';
        if ($type == BillPaymentRequest::CHI_HOA_HONG_KHACH_HANG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(3351, $this->id, self::class, $this->customer_id, null, $work_id);
//            if (!$status) {
//                $message = 'Hợp đồng không có hoa hồng phải trả khách hàng';
//            }
            return [true, '', $result];
        }

        if ($type == BillPaymentRequest::CHI_TRA_LAI_KHACH_HANG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(1311, $this->id, self::class, $this->customer_id);
            if (!$status) {
                $message = 'Hợp đồng không có nợ phải trả khách hàng!';
            }
            return [$status, $message, $result];
        }
    }

    public static function getDataForBillAdjustDeptRequest($id)
    {
        $data = self::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by')->first();

        $data->contract_created_by = $data->employee_create->info->fullname;
        return $data;
    }

    public static function getDataForBorrowSale($id)
    {
        $object = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->select(['*', 'qty as quantity', 'value_extra as extra_price']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'code', 'mobile']);
                },
                'support_accounting'
            ])
            ->first();
        $contract = $object->toArray();
        for ($i = 0; $i < count($contract['products']); $i++) {
            $contract['products'][$i]['unit_coefficient'] = Product::getUnitCoefficient($contract['products'][$i]['product_id'], $contract['products'][$i]['unit_id']);
        }
        $contract['sum_cost'] = $object->sum_cost;
        return $contract;
    }

    public static function getDataForLiquidationRecord($id)
    {
        $contract = self::query()
            ->select(['id', 'customer_id', 'customer_name', 'identity_card_number', 'customer_address',
                'customer_mobile', 'note', 'code', 'payed_cost', 'created_by'])
            ->with('employee_create.info.department')
            ->where('id', $id)
            ->first();

        $result = $contract->toArray();
        $result['employee_name'] = $contract->employee_create->info->fullname;
        $result['department_name'] = $contract->employee_create->info->department->name ?? '';

        $account_id = 22; // tài khoản 1311

        // total_amount_processed
        $result['total_amount_processed'] = AccountDetail::query()
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => self::class,
                'account_id' => $account_id,
                'type' => 1
            ])
            ->whereIn('invoiceable_type', [ProductExport::class])
            ->where('money_value_exchange', '>', 0)
            ->sum('money_value_exchange');

        // total_amount_paid
        $result['total_amount_paid'] = AccountDetail::query()
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => self::class,
                'account_id' => $account_id,
                'type' => 2
            ])
            ->whereIn('invoiceable_type', [BillIncome::class, BillAdjustDept::class, DeclareDebtBeginning::class, BillIncomeReport::class])
            ->where('money_value_exchange', '>', 0)
            ->sum('money_value_exchange');

        return $result;
    }

    /**
     * @return void
     */
    public function markLiquidationRecord() {
        $this->status = self::DA_THANH_LY;
        $this->save();
    }

    public static function getDataForPaymentManage($id)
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
                'payments' => function($q) {
                    $q->with('payment_requests');
                },
                'costs.cost',
                'quotations.costs.cost',
                'items' => function ($q1) {
                    $q1->with([
                        'products',
                        'service_level.level'
                    ]);
                },
                'contract_products',
                'employee_create.info'
            ])
            ->first();
        $costs = [];
        $revenue_costs = [];
        foreach ($contract->costs as $c) {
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

    public function getSaleInvoicePercentAttribute()
    {
        return intval($this->cost_after_commission) ? round(($this->sale_invoice / $this->cost_after_commission) * 100, 2) : 0;
    }
}
