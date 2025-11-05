<?php

namespace App\Model\Sale\Firm\Contract;

use App\BaseModel;
use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Province;
use App\Model\Customers\AssemblyRequest;
use App\Model\Customers\HandoverAcceptanceRecord;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillAdjustDeptDetail;
use App\Model\IncomeExpenditure\BillAdjustDeptRequest;
use App\Model\IncomeExpenditure\BillAdjustDeptRequestDetail;
use App\Model\IncomeExpenditure\BillIncomeRequestDetail;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use App\Model\IncomeExpenditure\BillPaymentRequestDetail;
use App\Model\Product\PriceType;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccounting;
use App\Model\Sale\ImplementDepartment;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ServiceAccountingRequest;
use App\Model\Sale\SettlementContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductPrepickRequest;
use App\Product;
use App\Services\Sale\Firm\Contract\FirmContractService;
use App\Traits\ContractApproveHistoryTrait;
use App\Traits\ImplementDepartmentTrait;
use App\Traits\SettlementContractTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Facades\Auth;

class FirmContract extends BaseModel
{
    use ContractApproveHistoryTrait, ImplementDepartmentTrait, SettlementContractTrait;

    public const HOP_DONG = 1;
    public const PL_BO_SUNG = 2;
    public const PL_GIAM = 3;
    public const HOP_DONG_DU_AN = 4;
    public const HDDA_PLBS = 5;
    public const HDDA_PLG = 6;

    public const HOP_DONG_NGUYEN_TAC = 7;
    public const DON_HANG_NGUYEN_TAC = 8;
    public const HDNT_PLBS = 9;
    public const DHNT_PLG = 10;

    public const TITLE = [
        1 => 'Hợp đồng vật tư - Hàng hoá - Thiết bị',
        2 => 'Phụ lục bổ sung',
        3 => 'Phụ lục giảm',
        4 => 'Hợp đồng Dự án',
        5 => 'Phụ lục bổ sung - HĐ dự án',
        6 => 'Phụ lục giảm - HĐ dự án',
        7 => 'Hợp đồng nguyên tắc',
        8 => 'Đơn hàng nguyên tắc',
        9 => 'Phụ lục bổ sung - HĐ nguyên tắc',
        10 => 'Phụ lục giảm - ĐH nguyên tắc',
    ];

    public const ZTTITLE = [
        1 => 'Hợp đồng vật tư - Hàng hoá - Thiết bị',
        2 => 'Phụ lục bổ sung',
        3 => 'Phụ lục giảm',
        4 => 'Hợp đồng Dự án',
        5 => 'Phụ lục bổ sung - HĐ dự án',
        6 => 'Phụ lục giảm - HĐ dự án',
        7 => 'Hợp đồng nguyên tắc nha khoa',
        8 => 'Đơn hàng nguyên tắc',
        9 => 'Phụ lục bổ sung - HĐ nguyên tắc',
        10 => 'Phụ lục giảm - ĐH nguyên tắc',
    ];

    public const DANG_TAO = 1;
    public const CHO_DUYET = 2;
    public const CO_HIEU_LUC = 3;
    public const DA_DUYET = 3;
    public const TU_CHOI = 4;
    public const HUY = 5;
    public const DANG_XUAT_HANG = 6;
    public const DA_XUAT_HANG = 7;
    public const DA_THANH_LY = 8;
    public const DANG_QUYET_TOAN = 9;
    public const DA_QUYET_TOAN = 10;
    public const GIA_HAN_CHO_DUYET = 11;
    public const HET_HIEU_LUC = 12;
    public const DONG = 13;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::CO_HIEU_LUC,
            'name' => 'Có hiệu lực',
            'type' => 'success'
        ],
        [
            'id' => self::TU_CHOI,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_THANH_LY,
            'name' => 'Đã thanh lý',
            'type' => 'success'
        ],
        [
            'id' => self::DANG_QUYET_TOAN,
            'name' => 'Đang quyết toán',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_QUYET_TOAN,
            'name' => 'Đã quyết toán',
            'type' => 'success'
        ],
        [
            'id' => self::GIA_HAN_CHO_DUYET,
            'name' => 'Gia hạn chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::HET_HIEU_LUC,
            'name' => 'Hết hiệu lực',
            'type' => 'danger'
        ],
        [
            'id' => self::DONG,
            'name' => 'Đóng',
            'type' => 'danger'
        ],

    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $user_info = auth()->user()->info;
            $model->company_id = $user_info->company_id;
            $model->department_id = $user_info->department_id;
            $model->part_id = $user_info->part_id;
            $model->save();
        });
    }

    protected $fillable = [
        'type',
        'parent_contract_id',
        'firm_quotation_id',
        'code_input',
        'type',
        'code',
        'note',
        'price_type',
        'status',
        'guarantee',
        'need_install',
        'has_invoice',
        'interest_rate',

        'customer_id',
        'customer_name',
        'customer_type',
        'customer_address',
        'customer_mobile',
        'customer_fax',
        'customer_contact_name',
        'contact_address',
        'customer_contact_phone',
        'contract_type_print',

        'customer_deputy_id',
        'deputy_name',
        'deputy_role',

        'customer_account_id',
        'account_number',
        'account_name',
        'bank_name',
        'bank_branch',
        'bank_province_id',

        'identity_card_number',
        'identity_card_date',
        'identity_card_place',

        'signer_id',
        'signer_role_id',

        'company_account_id',
        'company_account_number',
        'company_account_name',
        'company_bank_name',
        'company_bank_branch',

        'template',
        'template_print_product',
        'template_id',

        'credit_limit',
        'payment_method',
        'duration_payment_day',
        'payment_slow_limit',
        'payment_method_content',

        // hàng hóa
        'total_product_cost',
        'total_product_extra',
        'total_product_discount',
        'total_product_before_vat',
        'total_product_vat',
        'total_product_after_vat',
        // dịch vụ
        'total_revenue_cost',
        'total_revenue_extra',
        'total_revenue_discount',
        'total_revenue_before_vat',
        'total_revenue_vat',
        'total_revenue_after_vat',
        // chi phí
        'total_other_cost',
        'total_other_extra',
        'total_other_discount',
        'total_other_before_vat',
        'total_other_vat',
        'total_other_after_vat',
        // vận chuyển
        'delivery_cost',
        'delivery_extra',
        'delivery_discount_percent',
        'delivery_discount',
        'delivery_before_vat',
        'delivery_vat_percent',
        'delivery_vat',
        'delivery_after_vat',
        'contract_delivery_cost',
        'delivery_decrease_annex',
        'delivery_after_decrease_annex',
        // tổng hợp
        'total_cost',
        'total_extra',
        'total_discount',
        'total_before_vat',
        'total_vat',
        'total_after_vat',
        'total_before_adjustment',

        'vat_extra_cost_percent',
        'vat_extra_cost',

        'total_market_costs_percent',
        'total_market_costs',
        'market_costs',

        'approver_id',
        'approved_time',
        'comment_extend',
        'until_date',
        'attachments',
        'is_zt',
        'is_market'
    ];

    protected $appends = ['link'];

    /**
     * @return void
     */
    public function generateCode($code_input, $type = self::HOP_DONG)
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $department_code = $auth->info->department->code ?? '';
        $now = Carbon::now();
        if ($type == self::HOP_DONG_DU_AN) {
            $prefix_code = 'HĐDA_';
        } elseif ($type == self::HOP_DONG_NGUYEN_TAC) {
            $prefix_code = 'HĐNT_';
        } elseif ($type == self::DON_HANG_NGUYEN_TAC) {
            $prefix_code = 'DHNT_';
        }  else {
            $prefix_code = 'HĐ_';
        }
        $prefix_code .= $company_code . '_' . $department_code . '_' . $now->format('y') . '_';
        $this->code = autoGenerateCode(4, $prefix_code, self::class) . '_' . $code_input;
    }

    /**
     * @return BelongsTo
     */
    public function company_account()
    {
        return $this->belongsTo(CompanyAccount::class, 'company_account_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function firm_quotation()
    {
        return $this->belongsTo(FirmQuotation::class);
    }

    /**
     * @return BelongsTo
     */
    public function price_types()
    {
        return $this->belongsTo(PriceType::class, 'price_type', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function signer()
    {
        return $this->belongsTo(Employee::class, 'signer_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function tabs()
    {
        return $this->hasMany(FirmContractTab::class, 'firm_contract_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function products()
    {
        return $this->hasMany(FirmContractTabProduct::class, 'firm_contract_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function final_products()
    {
        return $this->hasMany(FirmContractTabProduct::class, 'root_firm_contract_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function groups()
    {
        return $this->hasMany(FirmContractGroup::class, 'firm_contract_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function all_costs()
    {
        return $this->hasMany(FirmContractCost::class, 'firm_contract_id', 'id');
    }

    public function product_promotions()
    {
        return $this->hasMany(FirmContractComboGroupOptionProduct::class, 'firm_contract_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function costs()
    {
        return $this->hasMany(FirmContractCost::class, 'firm_contract_id', 'id')
            ->where('revenue_calculation', false)
            ->where('name', '<>', 'Chi phí vận chuyển');
    }

    /**
     * @return HasMany
     */
    public function revenue_costs()
    {
        return $this->hasMany(FirmContractCost::class, 'firm_contract_id', 'id')
            ->where('revenue_calculation', true);
    }

    /**
     * @return HasMany
     */
    public function payments()
    {
        return $this->hasMany(FirmContractProcessPayment::class, 'firm_contract_id', 'id');
    }


    /**
     * @return HasMany
     */
    public function collaborators()
    {
        return $this->hasMany(FirmContractCollaborator::class, 'firm_contract_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function identity_card_place_province()
    {
        return $this->belongsTo(Province::class, 'identity_card_place', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function bank_province()
    {
        return $this->belongsTo(Province::class, 'bank_province_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function product_prepick_requests()
    {
        return $this->morphMany(ProductPrepickRequest::class, 'contractable');
    }

    /**
     * @return MorphOne
     */
    public function liquidation_record()
    {
        return $this->morphOne(LiquidationRecord::class, 'contractable');
    }

    /**
     * @return MorphOne
     */
    public function handover_acceptance_record()
    {
        return $this->morphOne(HandoverAcceptanceRecord::class, 'contractable')->where('status', 2);
    }

    /**
     * @return MorphOne
     */
    public function support_accounting()
    {
        return $this->morphOne(FirmSupportAccounting::class, 'contractable');
    }

    /**
     * @return HasMany
     */
    public function product_exports()
    {
        return $this->hasMany(ProductExport::class, 'firm_contract_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function product_export_dones()
    {
        return $this->hasMany(ProductExport::class, 'firm_contract_id', 'id')->whereIn('status', [1, 12, 13]);
    }

    /**
     * @return MorphMany
     */
    public function borrow_sells()
    {
        return $this->morphMany(BorrowSell::class, 'contractable');
    }

    /**
     * @return MorphOne
     */
    public function settlement_contract()
    {
        return $this->morphOne(SettlementContract::class, 'contractable');
    }

    /**
     * @return MorphMany
     */
    public function borrow_sell_dones()
    {
        return $this->morphMany(BorrowSell::class, 'contractable')->whereIn('status', [1, 12, 13]);
    }

    /**
     * @return HasMany
     */
    public function product_imports()
    {
        return $this->hasMany(ProductImport::class, 'firm_contract_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function parent_contract()
    {
        return $this->belongsTo(self::class, 'parent_contract_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function information_order()
    {
        return $this->hasOne(FirmContractInformationOrder::class, 'firm_contract_id');
    }


    /**
     * @return HasMany
     */
    public function all_annexes()
    {
        return $this->hasMany(FirmContract::class, 'parent_contract_id', 'id')
            ->where('type', '<>', self::DON_HANG_NGUYEN_TAC);
    }

    /**
     * @return HasMany
     */
    public function addition_annexes()
    {
        return $this->hasMany(FirmContract::class, 'parent_contract_id', 'id')
            ->whereIn('type', [self::PL_BO_SUNG, self::HDDA_PLBS, self::HDNT_PLBS]);
    }

    /**
     * @return HasMany
     */
    public function decrease_annexes()
    {
        return $this->hasMany(FirmContract::class, 'parent_contract_id', 'id')
            ->whereIn('type', [self::PL_GIAM, self::HDDA_PLG, self::DHNT_PLG]);
    }

    /**
     * @return MorphMany
     */
    public function account_details()
    {
        return $this->morphMany(AccountDetail::class, 'contractable');
    }

    public function combo_campaigns()
    {
        return $this->hasMany(FirmContractCombo::class, 'parent_id', 'id');
    }

    public function combo_categories()
    {
        return $this->hasMany(FirmContractComboCategory::class, 'parent_id', 'id');
    }

    public function getDeliveryPlaceAttribute()
    {
        if ($this->firm_quotation) {
            return $this->firm_quotation->delivery_place;
        }
        if ($this->parent_contract) {
            return $this->parent_contract->delivery_place;
        }
        return '';
    }

    /**
     * @return bool
     */
    public function canView()
    {
        $logged_user = auth()->user();
        if ($logged_user->hasRole('Super Admin')) {
            return true;
        }
        if ($this->created_by == $logged_user->id) {
            return true;
        }
        $departmentId = Department::where('company_id', $logged_user->info->company_id)
                    ->where('status', 1)
                    ->pluck('id')
                    ->toArray();
        $ids = ImplementDepartment::whereIn('department_id', $departmentId)
            ->where('is_main', 0)
            ->pluck('contractable_id')
            ->toArray();
        if ($this->status != self::DANG_TAO) {
            if ($this->approver_id == $logged_user->id) {
                return true;
            }
            if ($logged_user->can('Xem tất cả hợp đồng')) {
                return true;
            }
            if ($logged_user->can('Xem hợp đồng công ty') && (in_array($this->created_by,
                    $logged_user->company_members) || in_array($this->id, $ids))) {
                return true;
            }
            if ($logged_user->can('Xem hợp đồng phòng') && in_array($this->created_by,
                    $logged_user->department_members)) {
                return true;
            }
            if ($logged_user->can('Xem hợp đồng bộ phận') && in_array($this->created_by, $logged_user->part_members)) {
                return true;
            }
            // xem phòng ban hỗ trợ
            $ids = ImplementDepartment::where('department_id', $logged_user->info->department_id)
                ->where('is_main', 0)
                ->pluck('contractable_id')
                ->toArray();
            if (in_array($this->id, $ids)) {
                return true;
            }
        }
        if (isset($this->collaborators)) {
            foreach ($this->collaborators as $collaborator) {
                if ($collaborator->collaborator_employee_id == $logged_user->id) {
                    return true;
                }
            }
        }
        return $this->canApprove();
    }

    public function canViewReportAnalysis()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo phân tích lãi lỗ theo HTHT hợp đồng của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo phân tích lãi lỗ theo HTHT hợp đồng của công ty'),
            'is_department' => false,
            'is_part' => false,
        ];

        if ($permissions['is_all_company'] || $permissions['is_company']) {
            return true;
        }
        return false;
    }

    /**
     * @return bool
     */
    public function canEdit()
    {
        return $this->created_by == auth()->id() && ($this->status == self::DANG_TAO || $this->status == self::TU_CHOI);
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->created_by == auth()->id() && ($this->status == self::DANG_TAO || $this->status == self::TU_CHOI);
    }

    public function canClose()
    {
        $approver_ids = EmployeeManageDepartment::query()
        ->where('department_id', $this->department_id)
        ->pluck('employee_id')
        ->toArray();
        if (!($this->created_by == auth()->id() || in_array(auth()->id(), $approver_ids) || $this->approver_id == auth()->id())) return false;
        if (in_array($this->status, [FirmContract::DONG, FirmContract::DANG_TAO, FirmContract::TU_CHOI])) return false;
        $exists_ac = AccountDetail::query()->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)->first();
        if ($exists_ac) return false;
        $exists_pe = ProductExportRequest::query()->where('firm_contract_id', $this->id)->first();
        if ($exists_pe) return false;
        $exists_br = BorrowSellRequest::query()->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)->first();
        if ($exists_br) return false;
        $addtion_annexs = $this->addition_annexes;
        $status = true;
        for ($i = 0; $i < count($addtion_annexs); $i++) {
            $add = $addtion_annexs[$i];
            $exists_ac = AccountDetail::query()->where('contractable_id', $add->id)->where('contractable_type', FirmContract::class)->first();
            if ($exists_ac) {
                $status = false;
                break;
            }
            $exists_pe = ProductExportRequest::query()->where('firm_contract_id', $add->id)->first();
            if ($exists_pe) {
                $status = false;
                break;
            }
            $exists_br = BorrowSellRequest::query()->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)->first();
            if ($exists_br) {
                $status = false;
                break;
            }
        }

        if (!$status) {
            return false;
        }

        // đề nghị thanh toán
        $payment = BillPaymentRequestDetail::query()->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)
        ->first();
        if ($payment) {
            return false;
        }

        // đề nghị thu tiền
        $income = BillIncomeRequestDetail::query()->where('objectable_id', $this->id)->where('objectable_type', FirmContract::class)->first();
        if ($income) {
            return false;
        }

        // phiếu điều chỉnh công nợ
        $adjust_request = BillAdjustDeptRequestDetail::query()->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)
        ->first();
        if ($adjust_request) {
            return false;
        }



        $bill_adjust_dept = BillAdjustDeptDetail::query()
        ->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)
        ->first();
        if ($bill_adjust_dept) {
            return false;
        }

        $service_accounting_request = ServiceAccountingRequest::query()->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)->first();
        if ($service_accounting_request) {
            return false;
        }

        $assembly_request = AssemblyRequest::query()->where('firm_contract_id', $this->id)->first();
        if ($assembly_request) {
            return false;
        }

        return true;
    }

    public function canCancelApprove()
    {
        if ($this->status != FirmContract::CO_HIEU_LUC) return false;
        if ($this->status == FirmContract::TU_CHOI) return false;
        if ($this->approver_id != auth()->user()->id) return false;
        $exists_ac = AccountDetail::query()->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)->first();
        if ($exists_ac) return false;
        $exists_pe = ProductExportRequest::query()->where('firm_contract_id', $this->id)->first();
        if ($exists_pe) return false;
        $exists_br = BorrowSellRequest::query()->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)->first();
        if ($exists_br) return false;
        $parents = FirmContract::query()->where('parent_contract_id', $this->id)->get();
        if (count($parents) > 0) return false;

        // đề nghị thanh toán
        $payment = BillPaymentRequestDetail::query()->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)
        ->first();
        if ($payment) {
            return false;
        }

        // đề nghị thu tiền
        $income = BillIncomeRequestDetail::query()->where('objectable_id', $this->id)->where('objectable_type', FirmContract::class)->first();
        if ($income) {
            return false;
        }

        // phiếu điều chỉnh công nợ
        $adjust_request = BillAdjustDeptRequestDetail::query()->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)
        ->first();
        if ($adjust_request) {
            return false;
        }



        $bill_adjust_dept = BillAdjustDeptDetail::query()
        ->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)
        ->first();
        if ($bill_adjust_dept) {
            return false;
        }

        $service_accounting_request = ServiceAccountingRequest::query()->where('contractable_id', $this->id)->where('contractable_type', FirmContract::class)->first();
        if ($service_accounting_request) {
            return false;
        }

        $assembly_request = AssemblyRequest::query()->where('firm_contract_id', $this->id)->first();
        if ($assembly_request) {
            return false;
        }

        return true;
    }

    /**
     * @return bool
     */
    public function canApprove()
    {
        if (in_array($this->status, [FirmContract::DONG, FirmContract::DANG_TAO, FirmContract::TU_CHOI])) return false;

        if ($this->approver_id) {
            if ($this->type == self::HOP_DONG_NGUYEN_TAC) {
                return ($this->status == self::CHO_DUYET && auth()->user()->can('Duyệt hợp đồng nguyên tắc')) || ($this->status == self::CHO_DUYET && auth()->user()->can('Ban giám đốc duyệt hợp đồng'));
            } else {
                return $this->status == self::CHO_DUYET && $this->approver_id == auth()->id();
            }
        } else {
            if ($this->type == self::DON_HANG_NGUYEN_TAC && !auth()->user()->info->department->department_lead_approve_principle_order) {
                return true;
            }

            $approver_ids = EmployeeManageDepartment::query()
                ->where('department_id', $this->department_id)
                ->pluck('employee_id')
                ->toArray();
            if($this->type == self::HOP_DONG_NGUYEN_TAC && $this->status == self::CHO_DUYET && (in_array(auth()->id(), $approver_ids) && !($this->is_market)) && auth()->user()->can('Duyệt hợp đồng nguyên tắc')) {
                return true;
            } else if ($this->type != self::HOP_DONG_NGUYEN_TAC && $this->status == self::CHO_DUYET) {
                if ((in_array(auth()->id(), $approver_ids) && !($this->is_market)) || auth()->user()->hasRole('Super Admin')) {
                    return true;
                }
            }

            return false;
        }
    }

    /**
     * @return bool
     */
    public function canTranferApprove()
    {
        if ($this->approver_id) {
            if ($this->type == self::HOP_DONG_NGUYEN_TAC) {
                return ($this->status == self::CHO_DUYET && auth()->user()->can('Duyệt hợp đồng nguyên tắc')) || ($this->status == self::CHO_DUYET && auth()->user()->can('Ban giám đốc duyệt hợp đồng'));
            } else {
                return $this->status == self::CHO_DUYET && $this->approver_id == auth()->id();
            }
        } else {
            if ($this->type == self::DON_HANG_NGUYEN_TAC && !auth()->user()->info->department->department_lead_approve_principle_order) {
                return true;
            }

            $approver_ids = EmployeeManageDepartment::query()
                ->where('department_id', $this->department_id)
                ->pluck('employee_id')
                ->toArray();
            if($this->type == self::HOP_DONG_NGUYEN_TAC && $this->status == self::CHO_DUYET && (in_array(auth()->id(), $approver_ids)) && auth()->user()->can('Duyệt hợp đồng nguyên tắc')) {
                return true;
            } else if ($this->type != self::HOP_DONG_NGUYEN_TAC && $this->status == self::CHO_DUYET) {
                if ((in_array(auth()->id(), $approver_ids)) || auth()->user()->hasRole('Super Admin')) {
                    return true;
                }
            }

            return false;
        }
    }

    /**
     * @return bool
     */
    public function canPreApprove()
    {
        if ($this->approver_id) {
            if ($this->type == self::HOP_DONG_NGUYEN_TAC) {
                //return $this->status == self::CHO_DUYET && $this->approver_id == auth()->id();

                $approver_ids = EmployeeManageDepartment::query()
                    ->where('department_id', $this->department_id)
                    ->pluck('employee_id')
                    ->toArray();

                if ($this->status == self::CHO_DUYET && (in_array(auth()->id(), $approver_ids) || auth()->user()->hasRole('Super Admin') || $this->approver_id == auth()->id())) {
                    return true;
                }
                return false;
            } else {
                return $this->status == self::CHO_DUYET && $this->approver_id == auth()->id();
            }
        } else {
            if ($this->type == self::DON_HANG_NGUYEN_TAC && !auth()->user()->info->department->department_lead_approve_principle_order) {
                return true;
            }

            $approver_ids = EmployeeManageDepartment::query()
                ->where('department_id', $this->department_id)
                ->pluck('employee_id')
                ->toArray();

            if ($this->status == self::CHO_DUYET && (in_array(auth()->id(), $approver_ids) || auth()->user()->hasRole('Super Admin'))) {
                return true;
            }

            return false;
        }
    }

    public function candisApprove()
    {
        if (!auth()->user()->info->department->department_lead_disapprove_contract) {
            return true;
        }
        return false;
    }

    /**
     * @return bool
     */
    public function canNoApprove()
    {
        $approver_ids = EmployeeManageDepartment::query()
            ->where('department_id', $this->department_id)
            ->pluck('employee_id')
            ->toArray();
        if ($this->status == 2 && auth()->user()->can('Duyệt hợp đồng nguyên tắc'))  return true;
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        if ($this->status == 2 && in_array(auth()->id(), $approver_ids)) return true;
        return false;
    }

    /**
     * @return bool
     */
    public function getHasIncompletePrepickAttribute()
    {
        foreach ($this->product_prepick_requests as $req) {
            if (!$req->is_completed) {
                return true;
            }
        }
        return false;
    }

    /**
     * @return bool
     */
    public function canProductPrepick()
    {
        return $this->status == self::CO_HIEU_LUC && auth()->id() == $this->created_by && !$this->has_incomplete_prepick;
    }

    /**
     * @return bool
     */
    public function canProductExport()
    {
        return $this->status == self::CO_HIEU_LUC && auth()->id() == $this->created_by;
    }

    /**
     * @return bool
     */
    public function canCreatePrincipleOrder()
    {
        $is_collaborator = false;
        foreach ($this->collaborators as $collaborator) {
            if ($collaborator->collaborator_employee_id == auth()->id()) {
                $is_collaborator = true;
            }
        }
        return $this->status == self::CO_HIEU_LUC && $this->type == self::HOP_DONG_NGUYEN_TAC && ($is_collaborator || auth()->id() == $this->created_by);
    }

    /**
     * @return bool
     */
    public function canExtend()
    {
        return ($this->status == self::CO_HIEU_LUC || $this->status == self::HET_HIEU_LUC) && auth()->id() == $this->created_by;
        // return ($this->status == self::CO_HIEU_LUC || $this->status == self::HET_HIEU_LUC);
    }

    /**
     * @return bool
     */
    public function canExtendApproved()
    {
        if ($this->status == self::GIA_HAN_CHO_DUYET && Auth::user()->hasRole('Super Admin')) return true;
        if ($this->status == self::GIA_HAN_CHO_DUYET && auth()->user()->can('Duyệt hợp đồng nguyên tắc')) return true;
        return false;
    }


    /**
     * @return bool
     */
    public function canProductExportPromotion()
    {
        $product_promotions = FirmContractComboGroupOptionProduct::query()->where('firm_contract_id', $this->id)
            ->get();
        $has_promotion = false;
        foreach ($product_promotions as $pro) {
            if (($pro->take_qty - $pro->exported_qty - $pro->exporting_qty) > 0) {
                $has_promotion = true;
            }
        }
        return $this->status == self::CO_HIEU_LUC && auth()->id() == $this->created_by && $has_promotion;
    }

    /**
     * @return bool
     */
    public function canRequestAccountingDelivery(): bool
    {
        if (!$this->accounted_delivery_cost) {
            if (floatval($this->delivery_cost) || floatval($this->delivery_extra) || floatval($this->delivery_discount)) {
                return true;
            }
        }
        return false;
    }

    /**
     * @return bool
     */
    public function canLiquidationRecord()
    {
        return $this->created_by == auth()->id() && in_array($this->status, [self::CO_HIEU_LUC]);
    }

    /**
     * @return void
     */
    public function markLiquidationRecord()
    {
        $this->status = self::DA_THANH_LY;
        $this->save();
    }

    /**
     * @return bool
     */
    public function canHandoverAcceptanceRecord(): array
    {
        $contract_ids = [$this->id];
        foreach ($this->addition_annexes as $annex) {
            $contract_ids[] = $annex->id;
        }
        $product_ids = [];
        $status = FirmContractTabProduct::query()
                ->whereIn('firm_contract_id', $contract_ids)
                ->where('quantity', '<>', 0)
                ->whereRaw('quantity > (exported_qty + returned_qty)')
                ->count() == 0;
        if (!$status) {
            $product_ids = FirmContractTabProduct::query()
                ->whereIn('firm_contract_id', $contract_ids)
                ->where('quantity', '<>', 0)
                ->whereRaw('quantity > (exported_qty + returned_qty)')
                ->pluck('product_id')
                ->toArray();
        }
        return [$status, $product_ids];
    }

    /**
     * @return bool
     */
    public function canAdditionAnnex(): bool
    {
        return $this->created_by == auth()->id() && in_array($this->status, [self::CO_HIEU_LUC]);
    }

    /**
     * @return bool
     */
    public function canUpdateCollaborators(): bool
    {
        return $this->created_by == auth()->id() && in_array($this->status, [self::CO_HIEU_LUC]);
    }

    /**
     * @return bool
     */
    public function canSettlementContract(): bool
    {
        return ($this->created_by == auth()->id() || auth()->user()->hasRole('Super Admin') ) && in_array($this->status, [self::CO_HIEU_LUC, self::DA_THANH_LY]);
    }

    public function canUpdateValidDocument()
    {
        return auth()->id() == $this->created_by;
    }

    /**
     * @return float|int
     */
    public function getCostPriceAttribute()
    {
        $sum = 0;
        foreach ($this->products as $p) {
            $sum += $p->cost_price * $p->root_quantity;
        }
        foreach ($this->costs as $cost) {
            $cost_ = $cost->cost;
            $sum += ($cost_->rate_value_capital * $cost->price / 100);
        }
        foreach ($this->revenue_costs as $cost) {
            $cost_ = $cost->cost;
            $sum += ($cost_->rate_value_capital * $cost->price / 100);
        }
        return $sum;
    }

    /**
     * @param $promotions
     * @return void
     */
    public function syncPromotions($promotions)
    {
        FirmContractPromotion::where('firm_contract_id', $this->id)->delete();
        $objects = [];
        if ($promotions) {
            foreach ($promotions as $promotion) {
                $product = Product::findOrFail($promotion['product_id']);
                $product_attributes = $product->attribute_product;
                $product_videos = $product->videos;
                $product_galleries = $product->product_galleries;
                $product_categories = $product->categories;
                $unit = Unit::findOrFail($promotion['unit_id']);
                $item = new FirmContractPromotion();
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
                $item->price = Product::getPriceByUnitAndType($item->product_id, $item->unit_id,
                    $this->price_type)->price;
                $item->total_amount = $item->price * $item->quantity;
                $item->sale_percent = 100;
                $item->sale_amount = $item->total_amount;
                $item->amount_after_sale = 0;
                $item->firm_contract_id = $this->id;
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
                $item->sale_max_percent = Product::getPriceByUnitAndType($item->product_id, $item->unit_id,
                    $this->price_type)->sale_max_percent;
                $item->net_price = $item->price - ($item->price * $item->sale_max_percent / 100);
                $item->created_by = auth()->id();
                $item->save();
            }
        }
    }

    /**
     * @param $categories
     * @return void
     */
    public function syncComboCategories($categories)
    {
        FirmContractComboGroupOptionProduct::where('firm_contract_id', $this->id)->delete();
        FirmContractComboGroupOption::where('firm_contract_id', $this->id)->delete();
        FirmContractComboGroup::where('firm_contract_id', $this->id)->delete();
        FirmContractComboProduct::where('firm_contract_id', $this->id)->delete();
        FirmContractCombo::where('parent_id', $this->id)->delete();
        FirmContractComboCategory::where('parent_id', $this->id)->delete();
        if (!$categories) {
            return;
        }
        foreach ($categories as $category) {
            $comboCategory = new FirmContractComboCategory();
            $comboCategory->combo_category_id = $category['combo_category_id'];
            $comboCategory->combo_category_name = $category['combo_category_name'];
            $comboCategory->parent_id = $this->id;
            $comboCategory->save();
            $campaigns = $category['combo_campaigns'];
            foreach ($campaigns as $c) {
                $campaign = new FirmContractCombo();
                $campaign->parent_id = $this->id;
                $campaign->firm_contract_combo_category_id = $comboCategory->id;
                $campaign->group_texts = $c['group_texts'];
                $campaign->type = $c['type'];
                $campaign->combo_campaign_id = $c['combo_campaign_id'];
                $campaign->save();
                if (isset($c['groups'])) {
                    $campaign->syncComboGroups($c['groups']);
                }
                if (isset($c['products'])) {
                    $campaign->syncComboProducts($c['products']);
                }
            }
            if (isset($category['gifts'])) {
                $gifts = $category['gifts'];
                foreach ($gifts as $c) {
                    $campaign = new FirmContractCombo();
                    $campaign->parent_id = $this->id;
                    $campaign->firm_contract_combo_category_id = $comboCategory->id;
                    $campaign->group_texts = $c['group_texts'];
                    $campaign->combo_campaign_id = $c['combo_campaign_id'];
                    $campaign->type = $c['type'];
                    $campaign->save();
                    if (isset($c['groups'])) {
                        $campaign->syncComboGroups($c['groups']);
                    }
                    if (isset($c['products'])) {
                        $campaign->syncComboProducts($c['products']);
                    }
                }
            }
        }
    }

    /**
     * @return float|int
     */
    public function getCostPriceVatAttribute()
    {
        $sum = 0;
        foreach ($this->tabs as $tab) {
            foreach ($tab->products as $p) {
                $sum += ($p->cost_price * $p->root_quantity * $tab->vat_percent / 100);
            }
        }

        foreach ($this->costs as $cost) {
            $cost_ = $cost->cost;
            $sum += ($cost_->rate_value_capital * $cost->price / 100) * $cost->vat_percent / 100;
        }

        foreach ($this->revenue_costs as $cost) {
            $cost_ = $cost->cost;
            $sum += ($cost_->rate_value_capital * $cost->price / 100) * $cost->vat_percent / 100;
        }

        return $sum;
    }

    /**
     * @return string
     */
    public function getLinkAttribute(): string
    {
        if (!$this->id) return '';
        if (!$this->is_zt) {
            if ($this->type == self::HOP_DONG_NGUYEN_TAC) {
                $route = 'principleContract.show';
            } elseif ($this->type == self::DON_HANG_NGUYEN_TAC) {
                $route = 'principleOrder.show';
            } else {
                $route = 'firmContract.show';
            }
        } else {
            if ($this->type == self::HOP_DONG_NGUYEN_TAC) {
                $route = 'zt.principleContract.show';
            } elseif ($this->type == self::DON_HANG_NGUYEN_TAC) {
                $route = 'zt.principleOrder.show';
            } else {
                $route = 'zt.firmContract.show';
            }
        }

        return '<a href="' . route($route, $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    /**
     * @param $id
     * @return mixed
     */
    public static function getDataForPaymentManage($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'payments',
                'final_products' => function ($q) {
                    $q->with([
                        'real_product' => function ($q1) {
                            $q1->with(['unit', 'brand', 'origin'])->select([
                                '*',
                                'product_attributes as attribute_products'
                            ]);
                        },
                    ]);
                },
                'costs',
                'employee_create' => withInfo(true)
            ])
            ->first()
            ->toArray();

        return $contract;
    }

    /**
     * @param $type
     * @param $request
     * @return array|void
     */
    public function getDataForBillPaymentRequest($type, $request)
    {
        $message = '';
        if ($type == BillPaymentRequest::CHI_HOA_HONG_KHACH_HANG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(3351, $this->id, self::class, $request);
            return [true, '', $result];
        }

        if ($type == BillPaymentRequest::CHI_TRA_LAI_KHACH_HANG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(1311, $this->id, self::class, $request);
            if (!$status) {
                $message = 'Hợp đồng không có nợ phải trả khách hàng!';
            }
            return [$status, $message, $result];
        }

        if ($type == BillPaymentRequest::CHI_CHO_THUC_HIEN_HOP_DONG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(3351, $this->id, self::class, $request);
            // if (!$status) {
            //     $message = 'Hợp đồng không có nợ phải trả!';
            // }
            return [true, $message, $result];
        }
    }

    /**
     * @param $id
     * @return Builder|Model|object|null
     */
    public static function getDataForBillAdjustDeptRequest($id)
    {
        $data = self::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by')->first();

        $data->contract_created_by = $data->employee_create->info->fullname;
        return $data;
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function removeFromDB()
    {
        $firm_quotation = $this->firm_quotation;
        if ($firm_quotation) {
            $firm_quotation->status = FirmQuotation::DA_DUYET;
            $firm_quotation->save();
        }

        $this->products()->delete();
        $this->tabs()->delete();
        $this->groups()->delete();
        $this->all_costs()->delete();
        $this->payments()->delete();
        FirmContractPromotion::where('firm_contract_id', $this->id)->delete();
        FirmContractComboGroupOptionProduct::where('firm_contract_id', $this->id)->delete();
        FirmContractComboGroupOption::where('firm_contract_id', $this->id)->delete();
        FirmContractComboGroup::where('firm_contract_id', $this->id)->delete();
        FirmContractComboProduct::where('firm_contract_id', $this->id)->delete();
        FirmContractCombo::where('parent_id', $this->id)->delete();
        FirmContractComboCategory::where('parent_id', $this->id)->delete();
        $this->delete();
    }

    /**
     * @param $q
     * @param $request
     * @return mixed
     */
    public function scopeContractUnfinished($q, $request)
    {
        $query = $q->with(['employee_create'])
            ->where('status', FirmContract::CO_HIEU_LUC);

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->contract_code) {
            $query->where('code', 'like', '%' . $request->contract_code . '%');
        }

        return $query;
    }

    public function updateHandoverDate() {
        list ($status, $message) = FirmContractService::isExportedAndAccounted($this,
                FirmContract::TITLE[$this->type]);

        if ($status) {
            $this->handover_date = Carbon::now();
            $this->payment_overdue_date = Carbon::now()->addDays($this->over_date);
            $this->save();
        }
    }

    public static function archListI() {
        return  [
            [
                'id' => 1,
                'number' => 8,
                'name' => 'Cung I',
                'supply' => 1,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 2,
                'number' => 7,
                'name' => 'Cung I',
                'supply' => 1,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 3,
                'number' => 6,
                'name' => 'Cung I',
                'supply' => 1,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 4,
                'number' => 5,
                'name' => 'Cung I',
                'supply' => 1,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 5,
                'number' => 4,
                'name' => 'Cung I',
                'supply' => 1,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 6,
                'number' => 3,
                'name' => 'Cung I',
                'supply' => 1,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 7,
                'number' => 2,
                'name' => 'Cung I',
                'supply' => 1,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 8,
                'number' => 1,
                'supply' => 1,
                'name' => 'Cung I',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 9,
                'number' => 1,
                'supply' => 2,
                'name' => 'Cung II',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 10,
                'number' => 2,
                'supply' => 2,
                'name' => 'Cung II',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 11,
                'number' => 3,
                'supply' => 2,
                'name' => 'Cung II',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 12,
                'number' => 4,
                'supply' => 2,
                'name' => 'Cung II',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 13,
                'number' => 5,
                'supply' => 2,
                'name' => 'Cung II',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 14,
                'number' => 6,
                'supply' => 2,
                'name' => 'Cung II',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 15,
                'number' => 7,
                'supply' => 2,
                'name' => 'Cung II',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 16,
                'number' => 8,
                'supply' => 2,
                'name' => 'Cung II',
               'jaw' => '',
                'product_id' => '',
            ],
        ];
    }

    public static function archListII() {
        return  [
            [
                'id' => 17,
                'number' => 8,
                'name' => 'Cung IV',
                'supply' => 4,
                'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 18,
                'number' => 7,
                'name' => 'Cung IV',
                'supply' => 4,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 19,
                'number' => 6,
                'name' => 'Cung IV',
                'supply' => 4,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 20,
                'number' => 5,
                'name' => 'Cung IV',
                'supply' => 4,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 21,
                'number' => 4,
                'name' => 'Cung IV',
                'supply' => 4,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 22,
                'number' => 3,
                'name' => 'Cung IV',
                'supply' => 4,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 23,
                'number' => 2,
                'name' => 'Cung IV',
                'supply' => 4,
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 24,
                'number' => 1,
                'supply' => 4,
                'name' => 'Cung IV',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 25,
                'number' => 1,
                'supply' => 3,
                'name' => 'Cung III',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 26,
                'number' => 2,
                'supply' => 3,
                'name' => 'Cung III',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 27,
                'number' => 3,
                'supply' => 3,
                'name' => 'Cung III',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 28,
                'number' => 4,
                'supply' => 3,
                'name' => 'Cung III',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 29,
                'number' => 5,
                'supply' => 3,
                'name' => 'Cung III',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 30,
                'number' => 6,
                'supply' => 3,
                'name' => 'Cung III',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 31,
                'number' => 7,
                'supply' => 3,
                'name' => 'Cung III',
               'jaw' => '',
                'product_id' => '',
            ],
            [
                'id' => 32,
                'number' => 8,
                'supply' => 3,
                'name' => 'Cung III',
               'jaw' => '',
                'product_id' => '',
            ],
        ];
    }

    public static function medicalHistory() {
        return  [
            [
                'id' => 1,
                'name' => 'Chảy máu lâu',
            ],
            [
                'id' => 2,
                'name' => 'Phản ứng thuốc',
            ],
            [
                'id' => 3,
                'name' => 'Dị ứng thấp khớp',
            ],
            [
                'id' => 4,
                'name' => 'Cao HA',
            ],
            [
                'id' => 5,
                'name' => 'Tim mạch',
            ],
            [
                'id' => 6,
                'name' => 'Tiểu đường',
            ],
            [
                'id' => 7,
                'name' => 'Dạ dày, tiêu hoá',
            ],
            [
                'id' => 8,
                'name' => 'Khác',
            ],
        ];
    }

    public static function roar() {
        return  [
            [
                'id' => 1,
                'img' => '2-01.png'
            ],
            [
                'id' => 2,
                'img' => '2-02.png',
            ],
            [
                'id' => 3,
                'img' => '2-03.png',
            ],
            [
                'id' => 4,
                'img' => '2-04.png',
            ],
            [
                'id' => 5,
                'img' => '2-05.png',
            ],
        ];
    }
}
