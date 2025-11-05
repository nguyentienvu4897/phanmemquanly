<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Common\CompanyPriceTypes;
use App\Model\Common\CompanyProductTypes;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Serial;
use App\Model\Customers\WrSupportAccounting\WrSupportAccounting;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerContact;
use App\Model\Sale\Service;
use App\Model\Sale\ServiceLevel;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductPrepickRequest;
use App\Product;
use App\Traits\ImplementDepartmentTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use App\Traits\ContractApproveHistoryTrait;
use App\Traits\SettlementContractTrait;
use Carbon\Carbon;

class WrServiceContract extends BaseModel
{
    use ImplementDepartmentTrait, ContractApproveHistoryTrait, SettlementContractTrait;
    const TITLE = [
        1 => 'Hợp đồng',
        2 => 'Bảo hành',
        3 => 'Phụ lục bổ sung',
        4 => 'Phụ lục giảm'
    ];
    // trạng thái hợp đồng
    const DANG_TAO = 1;
    const CHO_DUYET = 2;
    const CO_HIEU_LUC = 3;
    const DANG_QUYET_TOAN = 4;
    const DA_QUYET_TOAN = 5;
    const DANG_THUC_HIEN = 5;
    const DA_HOAN_THANH = 6;
    const HUY = 0;
    const DONG_HOP_DONG = 10;
    const KHONG_DUYET = 11;

    const STEP_CHO_GIAO_VIEC = 1;
    const STEP_DANG_THUC_HIEN = 2;
    const STEP_CHO_HACH_TOAN = 3;
    const STEP_HOAN_THANH = 4;

    // trang thai phieu bảo hành
    const BH_DANG_TAO = 1;
    const BH_DA_DUYET = 2;
    const BH_DANG_THUC_HIEN = 3;
    const BH_HOAN_THANH = 4;

    // trang thai phu luc giam
    const PLG_DANG_TAO = 1;
    const PLG_CHO_DUYET = 2;
    const PLG_DA_DUYET = 3;
    const PLG_KHONG_DUYET = 4;

    const HOP_DONG = 1;
    const BAO_HANH = 2;
    const PL_BO_SUNG = 3;
    const PL_GIAM = 4;


    protected $fillable = [
        'id',
        'code',
        'parent_id',
        'warranty_repair_request_id',
        'warranty_repair_handle_request_id',
        'wr_information_id',
        'wr_service_quotation_id',
        'customer_id',
        'customer_contact_id',
        'customer_address',
        'customer_mobile',
        'customer_name',
        'customer_code',
        'customer_tax_code',
        'customer_type',
        'customer_contact_id',
        'customer_contact_name',
        'customer_contact_phones',
        'note',
        'status',
        'has_invoice',
        'step',

        'type',
        'vat_percent',
        'vat_cost',
        'total_before_vat',
        'total_after_vat',
        'market_cost',

        'template_id',
        'contract_type',
        'template',
        'delivery_place',

        'customer_fax',
        'customer_identity_card_number',
        'customer_grant_date',
        'customer_grant_location',

        'customer_deputy_id',
        'customer_deputy_name',
        'customer_deputy_role',
        'guarantee_date',

        'customer_account_number',
        'customer_account_name',
        'customer_bank_name',
        'customer_bank_province',
        'customer_bank_branch',

        'receiver_name',
        'receiver_address',
        'receiver_mobile',
        'approver_id',
        'company_account_number',
        'signer_id',
        'signer_role_id',

        'merchandise_discount',
        'work_repair_discount',
        'service_repair_discount',
        'item_repair_discount',
        'work_maintain_discount',
        'item_maintain_discount',
        'department_reception_id',
        'comment_deny',
        'summary_cost',
        'warranty',
        'repair_maintain',
        'sum_merchandise',
        'total',
        'footer',
        'is_market'
    ];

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
            'id' => self::DANG_THUC_HIEN,
            'name' => 'Đang thực hiện',
            'type' => 'success'
        ],
        [
            'id' => self::DA_HOAN_THANH,
            'name' => 'Đã hoàn thành',
            'type' => 'success'
        ],
        [
            'id' => self::HUY,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
        [
            'id' => self::DONG_HOP_DONG,
            'name' => 'Đóng',
            'type' => 'danger'
        ],
        [
            'id' => self::KHONG_DUYET,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
    ];

    public const STEPS = [
        [
            'id' => self::STEP_CHO_GIAO_VIEC,
            'name' => 'Chờ giao việc',
            'type' => 'warning'
        ],
        [
            'id' => self::STEP_CHO_HACH_TOAN,
            'name' => 'Chờ hạch toán',
            'type' => 'warning'
        ],
        [
            'id' => self::STEP_DANG_THUC_HIEN,
            'name' => 'Đang thực hiện',
            'type' => 'success'
        ],
        [
            'id' => self::STEP_HOAN_THANH,
            'name' => 'Hoàn thành',
            'type' => 'success'
        ]
    ];

    public const STATUSES_WARRANTY = [
        [
            'id' => self::BH_DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::BH_DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::BH_DANG_THUC_HIEN,
            'name' => 'Đang thực hiện',
            'type' => 'warning'
        ],
        [
            'id' => self::BH_HOAN_THANH,
            'name' => 'Đã hoàn thành',
            'type' => 'success'
        ],
    ];

    public const STATUSES_ANNEX = [
        [
            'id' => self::PLG_DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::PLG_CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::PLG_DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::PLG_KHONG_DUYET,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DONG_HOP_DONG,
            'name' => 'Đóng',
            'type' => 'danger'
        ],
    ];

    public const TYPES = [
        '0' => 'Bảo hành',
        '1' => 'Sửa chữa',
    ];

    protected $casts = [
        'summary_cost' => 'json',
        'warranty' => 'json',
        'repair_maintain' => 'json',
        'sum_merchandise' => 'json',
        'total' => 'json'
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

    public function product_exports () {
        return $this->hasMany(ProductExport::class, 'wr_service_contract_id', 'id');
    }

    public function parent () {
        return $this->belongsTo(WrServiceContract::class, 'parent_id', 'id');
    }

    public function warranty_repair_handle_request()
    {
        return $this->belongsTo(WarrantyRepairHandleRequest::class);
    }

    public function wr_information()
    {
        return $this->belongsTo(WrServiceQuotation::class, 'wr_information_id', 'id');
    }

    public function wr_service_quotation()
    {
        return $this->belongsTo(WrServiceQuotation::class, 'wr_service_quotation_id', 'id');
    }


    public function warranty_repair_request()
    {
        return $this->belongsTo(WarrantyRepairRequest::class, 'warranty_repair_request_id', 'id');
    }

    public function product_warrantys()
    {
        return $this->hasMany(WrServiceContractProduct::class, 'wr_service_contract_id', 'id')->where('handle_type', WrServiceContractProduct::WARRANTY);
    }

    public function product_repairs()
    {
        return $this->hasMany(WrServiceContractProduct::class, 'wr_service_contract_id', 'id')->where('handle_type', WrServiceContractProduct::REPAIR);
    }

    public function extend_products()
    {
        return $this->hasMany(WrServiceContractExtendProduct::class, 'wr_service_contract_id', 'id');
    }

    public function product_services()
    {
        return $this->hasMany(WrServiceContractProductService::class, 'wr_service_contract_id', 'id');
    }

    public function product_items()
    {
        return $this->hasMany(WrServiceContractProductItem::class, 'wr_service_contract_id', 'id');
    }

    public function extend_product_services()
    {
        return $this->hasMany(WrServiceContractExtendProductService::class, 'wr_service_contract_id', 'id');
    }

    public function extend_product_items()
    {
        return $this->hasMany(WrServiceContractExtendProductServiceItem::class, 'wr_service_contract_id', 'id');
    }

    public function costs()
    {
        return $this->hasMany(WrServiceContractCost::class, 'wr_service_contract_id', 'id');
    }

    public function other_costs()
    {
        return $this->hasMany(WrServiceContractCost::class, 'wr_service_contract_id', 'id')->where('cost_id', '!=', 5);
    }

    public function delivery_costs ()
    {
        return $this->hasMany(WrServiceContractCost::class, 'wr_service_contract_id', 'id')->where('cost_id', 5);
    }

    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    public function merchandises()
    {
        return $this->hasMany(WrServiceContractMerchandise::class, 'wr_service_contract_id', 'id');
    }

    public function payments ()
    {
        return $this->hasMany(WrServiceContractPayment::class, 'wr_service_contract_id', 'id');
    }

    public function customer () {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function signer () {
        return $this->belongsTo(Employee::class, 'signer_id', 'id');
    }

    public function customer_contract() {
        return $this->belongsTo(CustomerContact::class, 'customer_contact_id', 'id');
    }

    public function items () {
        return $this->hasMany(WrServiceContractItem::class, 'wr_service_contract_id', 'id');
    }

    public function support_accounting()
    {
        return $this->morphOne(WrSupportAccounting::class, 'contractable');

    }

    public function addition_annexes ()
    {
        return $this->hasMany(WrServiceContract::class, 'parent_id', 'id')->where('type', self::PL_BO_SUNG);
    }

    public function annexes () {
        return $this->hasMany(WrServiceContract::class, 'parent_id', 'id')->where('type', self::PL_GIAM);
    }

    /**
     * @return HasMany
     */
    public function product_prepick_requests()
    {
        return $this->morphMany(ProductPrepickRequest::class, 'contractable');
    }

    /**
     * @return HasMany
     */
    public function all_annexes()
    {
        return $this->hasMany(WrServiceContract::class, 'parent_id', 'id');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('WarrantyRepairContracts.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public function generateCode()
    {
        $text = 'HDDV';
        $code = $this->code;
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $department_code = $auth->info->department->code ?? '';
        $prefix_code = $text ."_". $company_code . '_' . $department_code . '_' . date('y') . '_';
        $this->code = autoGenerateCode(4, $prefix_code, self::class) . '_' . $code;
        return $this->code;
    }

    /**
     * @return bool
     */
    public function canView()
    {
        $logged_user = auth()->user();
        if ($logged_user->hasRole('Super Admin')) return true;
        if ($this->created_by == $logged_user->id) return true;

        if ($this->type == self::HOP_DONG) {
            $permissions = [
                'is_all_company' => 'Xem hợp đồng dịch vụ SC - BH theo tổng công ty',
                'is_company' => 'Xem hợp đồng dịch vụ SC - BH theo công ty',
                'is_department' => 'Xem hợp đồng dịch vụ SC - BH theo phòng ban'
            ];
        } else if ($this->type == self::BAO_HANH) {
            $permissions = [
                'is_all_company' => 'Xem phiếu bảo hành theo tổng công ty',
                'is_company' => 'Xem phiếu bảo hành theo công ty',
                'is_department' => 'Xem phiếu bảo hành theo phòng ban'
            ];
        } else if ($this->type == self::PL_BO_SUNG) {
            $permissions = [
                'is_all_company' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo tổng công ty',
                'is_company' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo công ty',
                'is_department' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo phòng ban'
            ];
        } else if ($this->type == self::PL_GIAM) {
            $permissions = [
                'is_all_company' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo tổng công ty',
                'is_company' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo công ty',
                'is_department' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo phòng ban'
            ];
        }

        if ($logged_user->can($permissions['is_all_company'])) {
            return true;
        }
        if ($logged_user->can($permissions['is_company']) && $this->company_id == $logged_user->info->company_id) {
            return true;
        }
        if ($logged_user->can($permissions['is_department']) && $this->department_id == $logged_user->info->department_id) {
            return true;
        }
        if ($this->canApprove()) return true;
        if ($this->canEdit()) return true;
        if ($this->canAssignTask()) return true;
        if ($this->canProductExport()) return true;
        return false;
    }

    /**
     * @return bool
     */
    public function canSettlementContract(): bool
    {
        return ($this->created_by == auth()->id() || auth()->user()->hasRole('Super Admin')) && in_array($this->status, [self::CO_HIEU_LUC]);
    }

    /**
     * @return bool
     */
    public function canFinishContract(): bool
    {
        $department_employee_ids = EmployeeManageDepartment::query()
            ->where('department_id', $this->department_id)
            ->pluck('employee_id')
            ->toArray();
        $ids = self::query()->where('parent_id', $this->id)->pluck('id')->toArray();
        array_push($ids, $this->id);
        $wr_assign_task_exists = WrAssignTask::query()->where('status', '!=', WrAssignTask::HUY)->whereIn('wr_service_contract_id', $ids)->exists();
        $product_export_exists = ProductExportRequest::query()->whereIn('wr_service_contract_id', $ids)->exists();
        $product_import_exists = ProductImportRequest::query()->whereIn('wr_service_contract_id', $ids)->exists();
        return ($this->created_by == auth()->id() || auth()->user()->hasRole('Super Admin') || in_array(auth()->id(), $department_employee_ids))
            && $this->status == self::CO_HIEU_LUC
            && !$wr_assign_task_exists
            && !$product_export_exists
            && !$product_import_exists;
    }

    /**
     * @return bool
     */
    public function canUnApproveContract(): bool
    {
        $department_employee_ids = EmployeeManageDepartment::query()
            ->where('department_id', $this->department_id)
            ->pluck('employee_id')
            ->toArray();
        $ids = self::query()->where('parent_id', $this->id)->pluck('id')->toArray();
        array_push($ids, $this->id);
        $annex_exists = self::query()->where('parent_id', $this->id)->whereNotIn('status', [self::PLG_KHONG_DUYET])->where('type', self::PL_GIAM)->exists();
        $addition_annex_exists = self::query()->where('parent_id', $this->id)->whereNotIn('status', [self::DONG_HOP_DONG, self::HUY, self::KHONG_DUYET])->where('type', self::PL_BO_SUNG)->exists();
        $wr_assign_task_exists = WrAssignTask::query()->where('status', '!=', WrAssignTask::HUY)->whereIn('wr_service_contract_id', $ids)->exists();
        $product_export_exists = ProductExportRequest::query()->whereIn('wr_service_contract_id', $ids)->exists();
        $product_import_exists = ProductImportRequest::query()->whereIn('wr_service_contract_id', $ids)->exists();
        return (auth()->user()->hasRole('Super Admin') || in_array(auth()->id(), $department_employee_ids))
            && $this->status == self::CO_HIEU_LUC
            && !$wr_assign_task_exists
            && !$product_export_exists
            && !$product_import_exists
            && !$annex_exists
            && !$addition_annex_exists;
    }

    public function canApprove()
    {
        $department_employee_ids = EmployeeManageDepartment::query()
            ->where('employee_id', auth()->user()->id)
            ->pluck('department_id')
            ->toArray();
        if (auth()->user()->hasRole('Super Admin') && $this->status == self::CHO_DUYET) return true;
        if ($this->status == self::PLG_CHO_DUYET && $this->type == self::PL_GIAM && (in_array($this->department_id, $department_employee_ids) || auth()->user()->can('Duyệt PL giảm HDDV'))) return true;
        if ($this->status == self::CHO_DUYET && ($this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG) && $this->approver_id) {
            return auth()->user()->id == $this->approver_id;
        }
        return $this->status == self::CHO_DUYET && ($this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG) && (in_array($this->department_id, $department_employee_ids) && !($this->is_market));
    }

    public function canTranferApprove()
    {
        $department_employee_ids = EmployeeManageDepartment::query()
            ->where('employee_id', auth()->user()->id)
            ->pluck('department_id')
            ->toArray();
        if (auth()->user()->hasRole('Super Admin') && $this->status == self::CHO_DUYET) return true;
        if ($this->status == self::PLG_CHO_DUYET && $this->type == self::PL_GIAM && (in_array($this->department_id, $department_employee_ids) || auth()->user()->can('Duyệt PL giảm HDDV'))) return true;
        if ($this->status == self::CHO_DUYET && ($this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG) && $this->approver_id) {
            return auth()->user()->id == $this->approver_id;
        }
        return $this->status == self::CHO_DUYET && ($this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG) && in_array($this->department_id, $department_employee_ids);
    }

    public function canEdit()
    {
        if ($this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG) {
            return $this->created_by == auth()->user()->id && ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET);
        } else if ($this->type == self::PL_GIAM) {
            return $this->created_by == auth()->user()->id && ($this->status == self::PLG_DANG_TAO || $this->status == self::PLG_KHONG_DUYET);
        }
        return $this->created_by == auth()->user()->id && $this->status == self::BH_DANG_TAO;
    }

    public function canChoiceReceptionDepartment()
    {
        $wr_assign_tasks = WrAssignTask::select('wr_service_contract_id')->get();
        foreach ($wr_assign_tasks  as $wr_assign_task ) {
            if ($wr_assign_task->wr_service_contract_id == $this->id) {
                return false;
            }
        }
        return $this->created_by == auth()->user()->id && $this->status == self::CO_HIEU_LUC;
    }

    /**
     * @return bool
     */
    public function canAssignTask()
    {
        $can_assign = false;
        // check xem công, dịch vụ còn được giao việc không
        foreach ($this->product_repairs as $product_repair) {
            $available_qty = $product_repair->engineering_work_qty - $product_repair->annex_qty - $product_repair->assign_qty - $product_repair->getAssigningQty();
            if ($available_qty > 0) {
                $can_assign = true;
                break;
            }
            foreach ($product_repair->services as $service) {
                $available_qty = $service->quantity - $service->annex_qty - $service->assign_qty - $service->getAssigningQty($product_repair->serial_old);
                if ($available_qty > 0) {
                    $can_assign = true;
                    break;
                }
            }
        }
        foreach ($this->extend_products as $extend) {
            foreach ($extend->services as $service) {
                $available_qty = $service->quantity - $service->annex_qty - $service->assign_qty - $service->getAssigningQty($extend->serial_old);
                if ($available_qty > 0) {
                    $can_assign = true;
                    break;
                }
            }
        }
        $department_id = auth()->user()->info->department_id;
        if ($this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG) {
            return $can_assign && $this->status == self::CO_HIEU_LUC && auth()->user()->can('Tạo phiếu giao việc') && ($this->department_reception_id == $department_id || auth()->user()->hasRole('Super Admin'));
        }

        // check xem công, dịch vụ còn được giao việc không
        $can_assign_warranty = false;
        foreach ($this->product_warrantys as $product_warranty) {
            $available_qty = $product_warranty->engineering_work_qty - $product_warranty->annex_qty - $product_warranty->assign_qty - $product_warranty->getAssigningQty();
            if ($available_qty > 0) {
                $can_assign_warranty = true;
                break;
            }
            foreach ($product_warranty->services as $service) {
                $available_qty = $service->quantity - $service->annex_qty - $service->assign_qty - $service->getAssigningQty($product_warranty->serial_old);
                if ($available_qty > 0) {
                    $can_assign_warranty = true;
                    break;
                }
            }
        }
        if ($this->status == self::BH_DA_DUYET) {
            return $can_assign_warranty && auth()->user()->can('Tạo phiếu giao việc');
        }
        return false;
    }

    public function canRejectHandle () {
        $has_wr_assign_task = WrAssignTask::query()->where('wr_service_contract_id', $this->id)->first();
        if ($this->canAssignTask() && !$has_wr_assign_task) {
            return true;
        }
        return false;
    }

    public function canProductExport()
    {
        if ($this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG) {
            return $this->status == self::CO_HIEU_LUC && ($this->created_by == auth()->user()->id || auth()->user()->hasRole('Super Admin'));
        } else if ($this->type == self::BAO_HANH) {
            return $this->status == self::BH_DA_DUYET && auth()->user()->id == $this->created_by;
        }
        return false;
    }

    public function canAccountingCost()
    {
        if ($this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG) {
            // check xem có chi phí không
            $has_cost = false;
            foreach ($this->costs as $cost) {
                if ($cost->repair_price_before_vat > 0) {
                    $has_cost = true;
                }
            }
            if ($has_cost && $this->status == self::CO_HIEU_LUC && !$this->is_accounting_cost && (auth()->user()->id == $this->created_by || auth()->user()->hasRole('Super Admin'))){
                return true;
            }
        }
        return false;
    }

    public function canAdditionAnnex () {
        return ($this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG) && $this->status == self::CO_HIEU_LUC && ($this->created_by == auth()->user()->id || auth()->user()->hasRole('Super Admin'));
    }

    public function canAnnex () {
        return ($this->type == self::HOP_DONG || $this->type == self::PL_BO_SUNG) && $this->status == self::CO_HIEU_LUC && ($this->created_by == auth()->user()->id || auth()->user()->hasRole('Super Admin'));
    }

    public function canProductPrepick()
    {
        return $this->status == self::CO_HIEU_LUC && auth()->id() == $this->created_by && !$this->has_incomplete_prepick && $this->items->count() > 0;
    }

    public function getHasIncompletePrepickAttribute()
    {
        foreach ($this->product_prepick_requests as $req) {
            if (!$req->is_completed) {
                return true;
            }
        }
        return false;
    }

    public function getIsAccountingCostAttribute() {
//        $wr_accounting_service = WrAccountingService::query()->where('wr_service_contract_id', $this->id)
//        ->whereNotNull('wr_accounting_service_request_id')->first();
//        if ($wr_accounting_service) {
//            return true;
//        }
        $wr_accounting_service_request = WrAccountingServiceRequest::query()->where('wr_service_contract_id', $this->id)->first();
        if ($wr_accounting_service_request) {
            return true;
        }

        // những phiếu hạch toán dịch vụ cũ đã có cả chi phí thì bây h không hạch toán lại nữa
        $wr_accounting_cost = WrAccountingServiceCost::query()->from('wr_accounting_service_costs as wrasc')
        ->leftJoin('wr_accounting_services as wras', 'wras.id', '=', 'wrasc.wr_accounting_service_id')
        ->where('wras.wr_service_contract_id', $this->id)
        ->where('wrasc.price_after_discount', '>', 0)
        ->first();
        if ($wr_accounting_cost) {
            return true;
        }
        return false;
    }


    public static function searchByFilter($request, $request_type = 'contract')
    {
        $query = WrServiceContract::query()->with(['wr_service_quotation', 'employee_create.info', 'customer', 'wr_information', 'approver']);

        if ($request_type == 'contract') {
            $query->where('type', self::HOP_DONG);
            $permissions = [
                'is_all_company' => 'Xem hợp đồng dịch vụ SC - BH theo tổng công ty',
                'is_company' => 'Xem hợp đồng dịch vụ SC - BH theo công ty',
                'is_department' => 'Xem hợp đồng dịch vụ SC - BH theo phòng ban'
            ];
        } else if ($request_type == 'warranty') {
            $query->where('type', self::BAO_HANH);
            $permissions = [
                'is_all_company' => 'Xem phiếu bảo hành theo tổng công ty',
                'is_company' => 'Xem phiếu bảo hành theo công ty',
                'is_department' => 'Xem phiếu bảo hành theo phòng ban'
            ];
        } else if ($request_type == 'addition_annex') {
            $query->where('type', self::PL_BO_SUNG);
            $permissions = [
                'is_all_company' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo tổng công ty',
                'is_company' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo công ty',
                'is_department' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo phòng ban'
            ];
        } else if ($request_type == 'annex') {
            $query->where('type', self::PL_GIAM);
            $permissions = [
                'is_all_company' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo tổng công ty',
                'is_company' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo công ty',
                'is_department' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo phòng ban'
            ];
        }

        if ($request->type == 'all') {
            if (auth()->user()->can($permissions['is_all_company'])) {
            } else if (auth()->user()->can($permissions['is_company'])) {
                $query->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can($permissions['is_department'])) {
                $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();
                $query->where(function ($q) use ($department_ids) {
                    $q->whereIn('department_id', $department_ids)
                        ->orWhere('created_by', auth()->user()->id);
                });
            } else {
                $query->where('created_by', auth()->user()->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($qu) {
                    $qu->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });

        } else if ($request->type == 'index') {
            $query->where('created_by', auth()->user()->id);
        } else if ($request->type == 'can_export') {
            $query->where('status', self::CO_HIEU_LUC)->where('type', self::HOP_DONG)
            ->where('created_by', auth()->user()->id);
        } else if ($request->type == 'for-approve') {
            $department_employee_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->pluck('department_id')
                ->toArray();
            $query->where('status', WrServiceContract::CHO_DUYET)
            ->where( function($query) use ($department_employee_ids) {
                $query->whereIn('department_id', $department_employee_ids)->orWhere('approver_id', auth()->user()->id);
            })->where('company_id', auth()->user()->info->company_id);
        } else if($request->type == 'assign-task') {
            if ($request_type == 'contract' || $request_type == 'addition_annex') {
                $has_repairs = self::getQuantityHasRepair();

                $query->where('status' , self::CO_HIEU_LUC)
                    ->where('department_reception_id', auth()->user()->info->department_id)
                    ->where(function ($q) use ($has_repairs) {
                        $q->whereIn('id', $has_repairs);
                    });


            } else if ($request_type == 'warranty') {
                $query->where('status' , self::BH_DA_DUYET)
                    ->where('department_reception_id', auth()->user()->info->department_id);
            }

        } else {
            $query->where('created_by', auth()->user()->id);
        }


        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->parent_contract)) {
            $query->whereHas('parent', function ($q) use ($request) {
                $q->where('code', 'like', '%' . $request->parent_contract . '%');
            });
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->approver_id)) {
            $query->where('approver_id', $request->approver_id);
        }

        if (!empty($request->part_id)) {
            $query->where('part_id', $request->part_id);
        }

        if (!empty($request->product_name)) {
            $wr_service_contract_product_ids = WrServiceContractProduct::with(['product'])
            ->where('product_name', 'like', "%".$request->product_name."%")
            ->orWhereHas('product', function ($q) use ($request) {
                $q->where('code', 'like', "%".$request->product_name."%");
            })->pluck('wr_service_contract_id')->toArray();
            $wr_service_contract_product_item_ids = WrServiceContractProductItem::with(['product'])
            ->where('product_name', 'like', "%".$request->product_name."%")
            ->orWhereHas('product', function ($q) use ($request) {
                $q->where('code', 'like', "%".$request->product_name."%");
            })->pluck('wr_service_contract_id')->toArray();
            $wr_service_contract_merchandise_ids = WrServiceContractMerchandise::with(['product'])
            ->where('product_name', 'like', "%".$request->product_name."%")
            ->orWhereHas('product', function ($q) use ($request) {
                $q->where('code', 'like', "%".$request->product_name."%");
            })->pluck('wr_service_contract_id')->toArray();
            $ids = array_merge($wr_service_contract_product_ids, $wr_service_contract_product_item_ids, $wr_service_contract_merchandise_ids);
            $query->whereIn('id', $ids);
        }

        if (!empty($request->product_model)) {
            $wr_service_contract_product_ids = WrServiceContractProduct::with(['product'])
            ->whereHas('product', function ($q) use ($request) {
                $q->where('model_id', $request->product_model);
            })->pluck('wr_service_contract_id')->toArray();
            $wr_service_contract_product_item_ids = WrServiceContractProductItem::with(['product'])
            ->whereHas('product', function ($q) use ($request) {
                $q->where('model_id', $request->product_model);
            })->pluck('wr_service_contract_id')->toArray();
            $wr_service_contract_merchandise_ids = WrServiceContractMerchandise::where('model_id', $request->product_model)->pluck('wr_service_contract_id')->toArray();
            $ids = array_merge($wr_service_contract_product_ids, $wr_service_contract_product_item_ids, $wr_service_contract_merchandise_ids);
            $query->whereIn('id', $ids);
        }

        if (!empty($request->service_contract_cost)) {
            $wr_service_contract_product_service_ids = WrServiceContractProductService::where('cost_name', 'like', "%".$request->service_contract_cost."%")->pluck('wr_service_contract_id')->toArray();
            $wr_service_contract_ex_product_service_ids = WrServiceContractExtendProductService::where('service_name', 'like', "%".$request->service_contract_cost."%")->pluck('wr_service_contract_id')->toArray();
            $ids = array_merge($wr_service_contract_product_service_ids, $wr_service_contract_ex_product_service_ids);
            $query->whereIn('id', $ids);
        }

        if (!empty($request->product_serial)) {
            $ids = WrServiceContractProduct::where('serial', $request->product_serial)->pluck('wr_service_contract_id')->toArray();
            $query->whereIn('id', $ids);
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    public static function getQuantityHasRepair()
    {
        $repairs = WrServiceContractProduct::query()
        ->from('wr_service_contract_products')
        ->select([
            'wr_service_contract_products.id as id',
            'wr_service_contract_products.wr_service_contract_id as wr_service_contract_id',
            'wr_service_contract_products.engineering_work_qty as engineering_work_qty',
            'wr_service_contract_products.annex_qty as annex_qty',
            'wr_service_contract_products.assign_qty as assign_qty',
            'wr_service_contract_products.product_id as product_id',
            'wr_service_contract_products.serial as serial',
            'wr_service_contract_products.device_error_id as device_error_id',
            DB::raw('COALESCE(subquery_alias.qty, 0) as assigning_qty')
            ])
        ->leftJoinSub(function ($query) {
            $query->select([
                    'wr_product.product_id',
                    'wr_product.serial',
                    'wr_product.device_error_id',
                    'wr_contract.id as wr_service_contract_id',
                    DB::raw('COALESCE(SUM(wr_product.qty), 0) as qty')
                ])
                ->from('wr_assign_task_products as wr_product')
                ->leftJoin('wr_assign_tasks as wr_task', 'wr_task.id', '=', 'wr_product.wr_assign_task_id')
                ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_task.wr_service_contract_id')
                ->whereNull('wr_task.parent_id')
                ->whereIn('wr_task.status', [WrAssignTask::DANG_GIAO, WrAssignTask::DANG_NHAP_KET_QUA, WrAssignTask::DA_NHAP_KET_QUA, WrAssignTask::DANG_DUYET_KET_QUA])
                ->groupBy('wr_product.product_id', 'wr_product.serial', 'wr_product.device_error_id', 'wr_contract.id');
        }, 'subquery_alias', function ($join) {
            $join->on('subquery_alias.product_id', '=', 'wr_service_contract_products.product_id')
                ->on('subquery_alias.serial', '=', 'wr_service_contract_products.serial')
                ->on('subquery_alias.device_error_id', '=', 'wr_service_contract_products.device_error_id')
                ->on('subquery_alias.wr_service_contract_id', '=', 'wr_service_contract_products.wr_service_contract_id');
        })
        ->where('handle_type', WrServiceContractProduct::REPAIR)
        ->get();

        $has_repairs = [];
        foreach ($repairs as $repair) {
            $available_qty = $repair->engineering_work_qty - $repair->annex_qty - $repair->assign_qty - $repair->assigning_qty;
            if ($available_qty > 0) {
                $has_repairs[] = $repair->wr_service_contract_id;
            }
        }

        $services = WrServiceContractProductService::query()
        ->from('wr_service_contract_product_services')
        ->select([
            'wr_service_contract_product_services.id as id',
            'wr_service_contract_product_services.wr_service_contract_id as wr_service_contract_id',
            'wr_service_contract_product_services.quantity as quantity',
            'wr_service_contract_product_services.annex_qty as annex_qty',
            'wr_service_contract_product_services.assign_qty as assign_qty',
            'wr_service_contract_product_services.cost_name as cost_name',
            DB::raw('COALESCE(subquery_alias.qty, 0) as assigning_qty')
            ])
        ->leftJoinSub(function ($query) {
            $query->select([
                    'wr_service.cost_name',
                    'wr_contract.id as wr_service_contract_id',
                    DB::raw('COALESCE(SUM(wr_service.qty), 0) as qty')
                ])
                ->from('wr_assign_task_product_services as wr_service')
                ->leftJoin('wr_assign_tasks as wr_task', 'wr_task.id', '=', 'wr_service.wr_assign_task_id')
                ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_task.wr_service_contract_id')
                ->whereNull('wr_task.parent_id')
                ->whereIn('wr_task.status', [WrAssignTask::DANG_GIAO, WrAssignTask::DANG_NHAP_KET_QUA, WrAssignTask::DA_NHAP_KET_QUA, WrAssignTask::DANG_DUYET_KET_QUA])
                ->groupBy('wr_service.cost_name', 'wr_contract.id');
        }, 'subquery_alias', function ($join) {
            $join->on('subquery_alias.cost_name', '=', 'wr_service_contract_product_services.cost_name')
                ->on('subquery_alias.wr_service_contract_id', '=', 'wr_service_contract_product_services.wr_service_contract_id');
        })
        ->get();

        foreach ($services as $service) {
            $available_qty = $service->quantity - $service->annex_qty - $service->assign_qty - $service->assigning_qty;
            if ($available_qty > 0) {
                $has_repairs[] = $service->wr_service_contract_id;
            }
        }

        $extends = WrServiceContractExtendProductService::query()
        ->from('wr_service_contract_extend_product_services')
        ->select([
            'wr_service_contract_extend_product_services.id as id',
            'wr_service_contract_extend_product_services.wr_service_contract_id as wr_service_contract_id',
            'wr_service_contract_extend_product_services.quantity as quantity',
            'wr_service_contract_extend_product_services.annex_qty as annex_qty',
            'wr_service_contract_extend_product_services.assign_qty as assign_qty',
            'wr_service_contract_extend_product_services.service_id as service_id',
            DB::raw('COALESCE(subquery_alias.qty, 0) as assigning_qty')
            ])
        ->leftJoinSub(function ($query) {
            $query->select([
                    'wr_extend_service.service_id',
                    'wr_contract.id as wr_service_contract_id',
                    DB::raw('COALESCE(SUM(wr_extend_service.qty), 0) as qty')
                ])
                ->from('wr_assign_task_extend_product_services as wr_extend_service')
                ->leftJoin('wr_assign_tasks as wr_task', 'wr_task.id', '=', 'wr_extend_service.wr_assign_task_id')
                ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_task.wr_service_contract_id')
                ->whereNull('wr_task.parent_id')
                ->whereIn('wr_task.status', [WrAssignTask::DANG_GIAO, WrAssignTask::DANG_NHAP_KET_QUA, WrAssignTask::DA_NHAP_KET_QUA, WrAssignTask::DANG_DUYET_KET_QUA])
                ->groupBy('wr_extend_service.service_id', 'wr_contract.id');
        }, 'subquery_alias', function ($join) {
            $join->on('subquery_alias.service_id', '=', 'wr_service_contract_extend_product_services.service_id')
                ->on('subquery_alias.wr_service_contract_id', '=', 'wr_service_contract_extend_product_services.wr_service_contract_id');
        })
        ->get();

        foreach ($extends as $extend) {
            $available_qty = $extend->quantity - $extend->annex_qty - $extend->assign_qty - $extend->assigning_qty;
            if ($available_qty > 0) {
                $has_repairs[] = $extend->wr_service_contract_id;
            }
        }

        return $has_repairs;
    }

    public function syncProduct($products, $handle_type)
    {
        $wrServiceContractProductIds = WrServiceContractProduct::where('wr_service_contract_id', $this->id)
            ->where('handle_type', $handle_type)->pluck('id')->toArray();
        WrServiceContractProductItem::whereIn('wr_service_contract_product_id', $wrServiceContractProductIds)->delete();
        WrServiceContractProductService::whereIn('wr_service_contract_product_id', $wrServiceContractProductIds)->delete();
        WrServiceContractProduct::whereIn('id', $wrServiceContractProductIds)->delete();
        WrServiceContractProductDeviceError::whereIn('wr_service_contract_product_id', $wrServiceContractProductIds)->delete();
        WrServiceContractProductItemDeviceError::whereIn('wr_service_contract_product_id', $wrServiceContractProductIds)->delete();
        WrServiceContractProductServiceDeviceError::whereIn('wr_service_contract_product_id', $wrServiceContractProductIds)->delete();
        // tính tổng sau gửi của vật tư mục sửa chữa
        $total = 0;
        foreach ($products as $product) {
            if ($handle_type == 1) {
                if (!empty($product['products'])) {
                    $items = $product['products'];
                    foreach ($items as $item1) {
                        $total += $item1['amount_after_discount'];
                    }
                }
            }
        }

        foreach ($products as $product) {
            $device_error_id = explode(',', ($product['device_error_id'] ?? ''));
            $product['wr_service_contract_id'] = $this->id;
            $product['handle_type'] = $handle_type;
            $product['available_qty'] = $product['engineering_work_qty'];

            // lưu hệ số quy đổi giá bán
            $company_id = auth()->user()->info->company_id;
            $price_type_coefficient = CompanyPriceTypes::query()->where('company_id', $company_id)->where('price_type_id', 99)->value('coefficient');
            $product['price_type_coefficient'] = $price_type_coefficient ?? 1;

            // lưu hệ số quy đổi hàng hóa
            $product_type_coefficient = CompanyProductTypes::query()->where('company_id', $company_id)->where('product_type_id', 'service')->value('coefficient');
            $product['product_type_coefficient'] = $product_type_coefficient ?? 1;

            if(isset($product['serial_id'])) {
                $serial = Serial::query()->find($product['serial_id']);
                if (!$serial) {
                    $product['serial_id'] = null;
                }
            }
            $wrServiceContractProduct = new WrServiceContractProduct();
            $wrServiceContractProduct->fill($product);
            if (isset($product['serial_id']) && $product['serial_id'] == '') $wrServiceContractProduct->serial_id = null;
            $wrServiceContractProduct->save();

            $discount = 0;
            foreach ($device_error_id ?? [] as $id) {
                if ($product['device_error_old'][$id] ?? '') {
                    $old = $product['device_error_old'][$id];
                    $wrServiceContractProductDeviceError = new WrServiceContractProductDeviceError();
                    $wrServiceContractProductDeviceError->wr_service_contract_id = $this->id;
                    $wrServiceContractProductDeviceError->wr_service_contract_product_id = $wrServiceContractProduct->id;
                    $wrServiceContractProductDeviceError->device_error_name = $old['device_error_name'] ?? '';
                    $wrServiceContractProductDeviceError->device_error_id = $id;
                    $wrServiceContractProductDeviceError->engineering_work = $old['engineering_work'] ?? '';
                    $wrServiceContractProductDeviceError->sell_engineering_work = $old['sell_engineering_work'] ?? '';
                    $wrServiceContractProductDeviceError->save();
                    $wrServiceContractProductDeviceError->discount_rate = $wrServiceContractProductDeviceError->device_error->discount_rate;
                    $wrServiceContractProductDeviceError->save();
                    $discount += $wrServiceContractProduct->price_after_discount * $wrServiceContractProductDeviceError->discount_rate / 100;
                }
            }
            // tính đơn giá net
            $wrServiceContractProduct->net_price = $wrServiceContractProduct->price_after_discount - $discount;
            $wrServiceContractProduct->standard_price = $wrServiceContractProduct->net_price * $price_type_coefficient * $product_type_coefficient;
            $wrServiceContractProduct->save();

            if (!empty($product['products'])) {
                $items = $product['products'];
                foreach ($items as $item) {
                    $item['wr_service_contract_product_id'] = $wrServiceContractProduct->id;
                    $item['wr_service_contract_id'] = $this->id;
                    $item['available_qty'] = $item['quantity'];

                    // lưu hệ số quy đổi giá bán
                    $company_id = auth()->user()->info->company_id;
                    $price_type_coefficient = CompanyPriceTypes::query()->where('company_id', $company_id)->where('price_type_id', 1)->value('coefficient');
                    $item['price_type_coefficient'] = $price_type_coefficient ?? 1;

                    // lưu hệ số quy đổi hàng hóa
                    $product_obj = Product::query()->find($item['product_id']);
                    $product_type_coefficient = CompanyProductTypes::query()->where('company_id', $company_id)->where('product_type_id', $product_obj->product_type)->value('coefficient');
                    $item['product_type_coefficient'] = $product_type_coefficient ?? 1;

                    // tính đơn giá net
                    $price_after_rebate = $item['sell_price'] - ($item['sell_price'] * $item['sale_percent'] / 100);
                    $item['net_price'] = $price_after_rebate - ($price_after_rebate * $item['sale_max_percent'] / 100);
                    $item['standard_price'] = $item['net_price'] * $price_type_coefficient * $product_type_coefficient;

                    $wrServiceContractProductItem = new WrServiceContractProductItem();
                    $wrServiceContractProductItem->fill($item);
                    $wrServiceContractProductItem->save();

                    foreach ($device_error_id ?? [] as $id) {
                        if ($product['device_error_old'][$id] ?? '') {
                            $olds = $product['device_error_old'][$id]['product_items'] ?? [];
                            if ($olds) {
                                foreach ($olds as $old) {
                                    if ($item['product_id'] == $old['product_id']) {
                                        $wrServiceContractProductItemDeviceErrror = new WrServiceContractProductItemDeviceError();
                                        $wrServiceContractProductItemDeviceErrror->wr_service_contract_id = $this->id;
                                        $wrServiceContractProductItemDeviceErrror->wr_service_contract_product_id = $wrServiceContractProduct->id;
                                        $wrServiceContractProductItemDeviceErrror->wr_service_contract_product_item_id = $wrServiceContractProductItem->id;
                                        $wrServiceContractProductItemDeviceErrror->device_error_id = $id ?? '';
                                        $wrServiceContractProductItemDeviceErrror->product_id = $old['product_id'] ?? '';
                                        $wrServiceContractProductItemDeviceErrror->price = $old['price'] ?? '';
                                        $wrServiceContractProductItemDeviceErrror->sell_price = $old['sell_price'] ?? '';
                                        $wrServiceContractProductItemDeviceErrror->unit_id = $old['unit_id'] ?? '';
                                        $wrServiceContractProductItemDeviceErrror->unit_name = $old['unit_name'] ?? '';
                                        $wrServiceContractProductItemDeviceErrror->product_name = $old['product_name'] ?? '';
                                        $wrServiceContractProductItemDeviceErrror->save();
                                    }
                                }
                            }
                        }
                    }

                    // luu item ve bang tong hop
                    $item_summary = $item;
                    $item_summary['price'] = $item['sell_price'];
                    $item_summary['root_qty'] = $item['quantity'];
                    $item_summary['qty'] = $item['quantity'];
                    $item_summary['allocated_price'] = $item['price_after_discount'];
                    $item_summary['price_list_after_discount'] = $price_after_rebate;
                    $item_summary['type'] = $handle_type;
                    // phân bổ lại giảm giá vào vật tư mục sửa chữa
                    if ($handle_type == 1) {
                        // tính tỉ lệ giá trị vật tư đó / tổng tiền
                        $rate_allocated = $total ? ($item['amount_after_discount'] / $total) : 0;
                        $amount = $item['quantity'] != 0 ? ($rate_allocated * $this->item_repair_discount / $item['quantity']) : 0;
                        $item_summary['allocated_price'] -= $amount;
                        $item_summary['price_list_after_discount'] -= $amount;
                    }
                    $wrServiceContractProductItem->allocated_price = $item_summary['allocated_price'];
                    $wrServiceContractProductItem->save();

                    $summary = new WrServiceContractItem();
                    $summary->fill($item_summary);
                    $summary->objectable_id = $wrServiceContractProductItem->id;
                    $summary->objectable_type = get_class($wrServiceContractProductItem);
                    $summary->save();

                }
            }

            if (!empty($product['services'])) {
                $services = $product['services'];

                foreach ($services as $service) {
                    $service['wr_service_contract_product_id'] = $wrServiceContractProduct->id;
                    $service['wr_service_contract_id'] = $this->id;
                    $service['available_qty'] = $service['quantity'];

                    // lưu hệ số quy đổi giá bán
                    $company_id = auth()->user()->info->company_id;
                    $price_type_coefficient = CompanyPriceTypes::query()->where('company_id', $company_id)->where('price_type_id', 99)->value('coefficient');
                    $service['price_type_coefficient'] = $price_type_coefficient ?? 1;

                    // lưu hệ số quy đổi hàng hóa
                    $product_type_coefficient = CompanyProductTypes::query()->where('company_id', $company_id)->where('product_type_id', 'service')->value('coefficient');
                    $service['product_type_coefficient'] = $product_type_coefficient ?? 1;

                    // tính đơn giá net
                    $price_after_rebate = $service['sell_price'] - ($service['sell_price'] * $service['sale_percent'] / 100);
                    $service['net_price'] = $price_after_rebate - ($price_after_rebate * $service['sale_max_percent'] / 100);
                    $service['standard_price'] = $service['net_price'] * $price_type_coefficient * $product_type_coefficient;

                    $wrServiceContractProductService = new WrServiceContractProductService();
                    $wrServiceContractProductService->fill($service);
                    $wrServiceContractProductService->save();

                    foreach ($device_error_id ?? [] as $id) {
                        if ($product['device_error_old'][$id] ?? '') {
                            $olds = $product['device_error_old'][$id]['service'] ?? [];
                            if ($olds) {
                                foreach ($olds as $old) {
                                    if ($service['cost_id'] == $old['cost_id']) {
                                        $wrServiceContractProductServiceDeviceErrror = new WrServiceContractProductServiceDeviceError();
                                        $wrServiceContractProductServiceDeviceErrror->wr_service_contract_id = $this->id;
                                        $wrServiceContractProductServiceDeviceErrror->wr_service_contract_product_id = $wrServiceContractProduct->id;
                                        $wrServiceContractProductServiceDeviceErrror->wr_service_contract_product_service_id = $wrServiceContractProductService->id;
                                        $wrServiceContractProductServiceDeviceErrror->device_error_id = $id ?? '';
                                        $wrServiceContractProductServiceDeviceErrror->cost_id = $old['cost_id'] ?? '';
                                        $wrServiceContractProductServiceDeviceErrror->price = $old['price'] ?? '';
                                        $wrServiceContractProductServiceDeviceErrror->sell_price = $old['sell_price'] ?? '';
                                        $wrServiceContractProductServiceDeviceErrror->cost_name = $old['cost_name'] ?? '';
                                        $wrServiceContractProductServiceDeviceErrror->type = $old['type'] ?? '';
                                        $wrServiceContractProductServiceDeviceErrror->save();
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    public function syncExtendProducts($extend_products)
    {
        $wrServiceContractExtendProductIds = WrServiceContractExtendProduct::where('wr_service_contract_id', $this->id)->pluck('id')->toArray();
        $wrServiceContractExtendProductServiceIds = WrServiceContractExtendProductService::whereIn('wr_service_contract_extend_product_id', $wrServiceContractExtendProductIds)->pluck('id')->toArray();
        WrServiceContractExtendProductServiceItem::whereIn('wr_service_contract_extend_product_service_id', $wrServiceContractExtendProductServiceIds)->delete();
        WrServiceContractExtendProductService::whereIn('id', $wrServiceContractExtendProductServiceIds)->delete();
        WrServiceContractExtendProduct::whereIn('id', $wrServiceContractExtendProductIds)->delete();
        // tính tổng sau gửi của vật tư mục bảo dưỡng
        $total = 0;
        foreach ($extend_products as $extend_product) {
            if (!empty($extend_product['services'])) {
                $services = $extend_product['services'];
                foreach ($services as $service) {
                    if (!empty($service['products'])) {
                        $items = $service['products'];
                        foreach ($items as $item1) {
                            $total += $item1['amount_after_discount'];
                        }
                    }
                }

            }
        }

        foreach ($extend_products as $extend_product) {
            $extend_product['wr_service_contract_id'] = $this->id;
            $extend_product['serial_old'] = $extend_product['serial'];
            $wrServiceContractExtendProduct = new WrServiceContractExtendProduct();
            $wrServiceContractExtendProduct->fill($extend_product);
            $wrServiceContractExtendProduct->save();
            if (!empty($extend_product['services'])) {
                $services = $extend_product['services'];
                foreach ($services as $service) {
                    $service['wr_service_contract_extend_product_id'] = $wrServiceContractExtendProduct->id;
                    $service['wr_service_contract_id'] = $this->id;
                    $service['available_qty'] = $service['quantity'];

                    // lưu hệ số quy đổi giá bán
                    $company_id = auth()->user()->info->company_id;
                    $price_type_coefficient = CompanyPriceTypes::query()->where('company_id', $company_id)->where('price_type_id', 99)->value('coefficient');
                    $service['price_type_coefficient'] = $price_type_coefficient ?? 1;

                    // lưu hệ số quy đổi hàng hóa
                    $product_type_coefficient = CompanyProductTypes::query()->where('company_id', $company_id)->where('product_type_id', 'service')->value('coefficient');
                    $service['product_type_coefficient'] = $product_type_coefficient ?? 1;

                    // tính đơn giá net
                    $price_after_rebate = $service['price'] - ($service['price'] * $service['sale_percent'] / 100);
                    $service['net_price'] = $price_after_rebate - ($price_after_rebate * $service['sale_max_percent'] / 100);
                    $service['standard_price'] = $service['net_price'] * $price_type_coefficient * $product_type_coefficient;

                    $wrServiceContractExtendProductService = new WrServiceContractExtendProductService();
                    $wrServiceContractExtendProductService->fill($service);
                    $wrServiceContractExtendProductService->save();


                    if (!empty($service['products'])) {
                        $items = $service['products'];
                        foreach ($items as $item) {
                            $item['wr_service_contract_extend_product_service_id'] = $wrServiceContractExtendProductService->id;
                            $item['wr_service_contract_id'] = $this->id;
                            $item['available_qty'] = $item['qty'];

                            // lưu hệ số quy đổi giá bán
                            $company_id = auth()->user()->info->company_id;
                            $price_type_coefficient = CompanyPriceTypes::query()->where('company_id', $company_id)->where('price_type_id', 1)->value('coefficient');
                            $item['price_type_coefficient'] = $price_type_coefficient ?? 1;

                            // lưu hệ số quy đổi hàng hóa
                            $product_obj = Product::query()->find($item['product_id']);
                            $product_type_coefficient = CompanyProductTypes::query()->where('company_id', $company_id)->where('product_type_id', $product_obj->product_type)->value('coefficient');
                            $item['product_type_coefficient'] = $product_type_coefficient ?? 1;

                            // tính đơn giá net
                            $price_after_rebate = $item['price'] - ($item['price'] * $item['sale_percent'] / 100);
                            $item['net_price'] = $price_after_rebate - ($price_after_rebate * $item['sale_max_percent'] / 100);
                            $item['standard_price'] = $item['net_price'] * $price_type_coefficient * $product_type_coefficient;

                            $wrServiceContractExtendProductServiceItem = new WrServiceContractExtendProductServiceItem();
                            $wrServiceContractExtendProductServiceItem->fill($item);
                            $wrServiceContractExtendProductServiceItem->save();

                            // luu item ve bang tong hop
                            $item_summary = $item;
                            $item_summary['root_qty'] = $item['qty'];
                            $item_summary['type'] = 1;
                            $item_summary['allocated_price'] = $item['price_after_discount'];
                            $item_summary['price_list_after_discount'] = $price_after_rebate;
                            $item_summary['product_name'] = Product::query()->find($item['product_id'])->name;
                            // phân bổ lại giảm giá vào vật tư mục bảo dưỡng
                            // tính tỉ lệ giá trị vật tư đó / tổng tiền

                            $rate_allocated = $total ? ($item['amount_after_discount'] / $total) : 0;
                            $amount = $item['qty'] != 0 ? ($rate_allocated * $this->item_maintain_discount / $item['qty']) : 0;

                            $item_summary['allocated_price'] -= $amount;
                            $item_summary['price_list_after_discount'] -= $amount;

                            $wrServiceContractExtendProductServiceItem->allocated_price = $item_summary['allocated_price'];
                            $wrServiceContractExtendProductServiceItem->save();

                            $summary = new WrServiceContractItem();
                            $summary->fill($item_summary);
                            $summary->objectable_id = $wrServiceContractExtendProductServiceItem->id;
                            $summary->objectable_type = get_class($wrServiceContractExtendProductServiceItem);
                            $summary->save();


                        }
                    }
                }
            }
        }
    }

    public function syncCosts($costs)
    {
        WrServiceContractCost::where('wr_service_contract_id', $this->id)->delete();
        foreach ($costs as $cost) {
            $cost['wr_service_contract_id'] = $this->id;
            $wrServiceContractCost = new WrServiceContractCost();
            $wrServiceContractCost->fill($cost);
            $wrServiceContractCost->save();
        }
    }

    public function syncMerchandise($merchandises)
    {
        WrServiceContractMerchandise::query()->where('wr_service_contract_id', $this->id)->delete();
        // tính tổng sau gửi của vật tư mục hàng hóa
        $total = 0;
        foreach ($merchandises as $merchandise1) {
            $total += $merchandise1['amount_after_extra'];
        }
        foreach ($merchandises as $merchandise) {
            $merchandise['wr_service_contract_id'] = $this->id;
            $merchandise['available_qty'] = $merchandise['qty'];

            // lưu hệ số quy đổi giá bán
            $company_id = auth()->user()->info->company_id;
            $price_type_coefficient = CompanyPriceTypes::query()->where('company_id', $company_id)->where('price_type_id', 1)->value('coefficient');
            $merchandise['price_type_coefficient'] = $price_type_coefficient ?? 1;

            // lưu hệ số quy đổi hàng hóa
            $product_obj = Product::query()->find($merchandise['product_id']);
            $product_type_coefficient = CompanyProductTypes::query()->where('company_id', $company_id)->where('product_type_id', $product_obj->product_type)->value('coefficient');
            $merchandise['product_type_coefficient'] = $product_type_coefficient ?? 1;

            // tính đơn giá net
            $merchandise['net_price'] = $merchandise['price'] - ($merchandise['price'] * $merchandise['sale_max_percent'] / 100);
            $merchandise['standard_price'] = $merchandise['net_price'] * $price_type_coefficient * $product_type_coefficient;

            $object = new WrServiceContractMerchandise();
            $object->fill($merchandise);
            $object->save();

            // luu item ve bang tong hop
            $item_summary = $merchandise;
            $item_summary['root_qty'] = $merchandise['qty'];
            $item_summary['type'] = 1;
            $item_summary['price_after_discount'] = $merchandise['price_after_extra'];
            $item_summary['price_list_after_discount'] = $merchandise['price'];
            $item_summary['allocated_price'] = $merchandise['price_after_extra'];
            // phân bổ lại giảm giá vào vật tư mục bảo dưỡng
            // tính tỉ lệ giá trị vật tư đó / tổng tiền
            $rate_allocated = $total ? ($merchandise['amount_after_extra'] / $total) : 0;
            $amount = $merchandise['qty'] != 0 ? ($rate_allocated * $this->merchandise_discount / $merchandise['qty']) : 0;

            $item_summary['allocated_price'] -= $amount;
            $item_summary['price_list_after_discount'] -= $amount;

            $object->allocated_price = $item_summary['allocated_price'];
            $object->save();

            $summary = new WrServiceContractItem();
            $summary->fill($item_summary);
            $summary->objectable_id = $object->id;
            $summary->objectable_type = get_class($object);
            $summary->save();


        }
    }

    public function syncPayments($payments) {
        WrServiceContractPayment::query()->where('wr_service_contract_id', $this->id)->delete();
        foreach ($payments as $index => $payment) {
            $payment['wr_service_contract_id'] = $this->id;
            $payment['index'] = $index + 1;
            $item = new WrServiceContractPayment();
            $item->fill($payment);
            $item->save();
        }
    }

    public function updateAnnexQty () {
        // update annex qty
        foreach ($this->product_repairs as $product_repair) {
            $device_error_ids = $product_repair->product_device_errors()->pluck('device_error_id')->toArray();
            $wr_service_contract_products = WrServiceContractProduct::query()->where('wr_service_contract_id', $this->parent_id)
                ->where('product_id', $product_repair['product_id'])->where('type', $product_repair['type']);
            if ($product_repair['serial']) {
                $wr_service_contract_products->where('serial', $product_repair['serial']);
            }
            $wr_service_contract_products = $wr_service_contract_products->get();
            $wr_service_contract_product = null;
            foreach ($wr_service_contract_products as $item) {
                $_device_error_ids = $item->product_device_errors()->pluck('device_error_id')->toArray();
                if (!array_diff($device_error_ids, $_device_error_ids) && !array_diff($_device_error_ids, $device_error_ids)) {
                    $wr_service_contract_product = $item;
                }
            }

            $wr_service_contract_product->annex_qty += $product_repair['engineering_work_qty'];
            $wr_service_contract_product->save();
            foreach ($product_repair->items as $product) {
                $wr_service_contract_product_item = WrServiceContractProductItem::query()->where('wr_service_contract_id', $this->parent_id)
                    ->where('product_id', $product['product_id'])->where('wr_service_contract_product_id', $wr_service_contract_product->id)->first();
                    $wr_service_contract_product_item->annex_qty += $product['quantity'];
                    if ($wr_service_contract_product_item->annex_qty > $wr_service_contract_product_item->quantity) {
                        $wr_service_contract_product_item->annex_qty = $wr_service_contract_product_item->quantity;
                    }
                    $wr_service_contract_product_item->save();

                $summary_contract = WrServiceContractItem::query()->where('objectable_id', $wr_service_contract_product_item->id)
                ->where('objectable_type', get_class($wr_service_contract_product_item))
                ->first();
                $summary_contract->annex_qty += $product['quantity'];
                if ($summary_contract->annex_qty > $summary_contract->qty) {
                    $summary_contract->annex_qty = $summary_contract->qty;
                }
                $summary_contract->save();
            }
            foreach ($product_repair->services as $service) {
                $wr_service_contract_product_service = WrServiceContractProductService::query()->where('wr_service_contract_id', $this->parent_id)
                ->where('cost_name', $service['cost_name'])->where('wr_service_contract_product_id', $wr_service_contract_product->id)->first();
                $wr_service_contract_product_service->annex_qty += $service['quantity'];
                if ($wr_service_contract_product_service->annex_qty > $wr_service_contract_product_service->quantity) {
                    $wr_service_contract_product_service->annex_qty = $wr_service_contract_product_service->quantity;
                }
                $wr_service_contract_product_service->save();
            }
        }

        foreach ($this->extend_products as $extend) {

            $wr_extend = WrServiceContractExtendProduct::query()->where('product_id', $extend->product_id)->where('type', $extend->type)
            ->where('wr_service_contract_id', $this->parent_id);
            if ($extend->serial) {
                $wr_extend->where('serial', $extend->serial);
            }
            $wr_extend = $wr_extend->first();

            foreach ($extend->services as $service) {
                $wr_extend_service = WrServiceContractExtendProductService::query()->where('wr_service_contract_id', $this->parent_id)
                    ->where('service_id', $service['service_id'])->where('wr_service_contract_extend_product_id', $wr_extend->id)->first();
                    $wr_extend_service->annex_qty += $service['quantity'];
                    if ($wr_extend_service->annex_qty > $wr_extend_service->quantity) {
                        $wr_extend_service->annex_qty = $wr_extend_service->quantity;
                    }
                    $wr_extend_service->save();

                    foreach ($service->products as $item) {
                        $wr_extend_item = WrServiceContractExtendProductServiceItem::query()->where('wr_service_contract_id', $this->parent_id)
                        ->where('product_id', $item['product_id'])->where('wr_service_contract_extend_product_service_id', $wr_extend_service->id)->first();
                        $wr_extend_item->annex_qty += $item['qty'];
                        if ($wr_extend_item->annex_qty > $wr_extend_item->qty) {
                            $wr_extend_item->annex_qty = $wr_extend_item->qty;
                        }
                        $wr_extend_item->save();

                        $summary_contract = WrServiceContractItem::query()->where('objectable_id', $wr_extend_item->id)
                        ->where('objectable_type', get_class($wr_extend_item))
                        ->first();
                        $summary_contract->annex_qty += $item['qty'];
                        if ($summary_contract->annex_qty > $summary_contract->qty) {
                            $summary_contract->annex_qty = $summary_contract->qty;
                        }
                        $summary_contract->save();
                    }
            }
        }

        foreach ($this->merchandises as $merchandise) {
            $wr_merchandise_contract = WrServiceContractMerchandise::query()->where('wr_service_contract_id', $this->parent_id)
            ->where('product_id', $merchandise['product_id'])->first();
            $wr_merchandise_contract->annex_qty += $merchandise['qty'];
            if ($wr_merchandise_contract->annex_qty > $wr_merchandise_contract->qty) {
                $wr_merchandise_contract->annex_qty = $wr_merchandise_contract->qty;
            }
            $wr_merchandise_contract->save();

            $summary_contract = WrServiceContractItem::query()
            ->where('objectable_id', $wr_merchandise_contract->id)
            ->where('objectable_type', get_class($wr_merchandise_contract))
            ->first();
            $summary_contract->annex_qty += $merchandise['qty'];
            if ($summary_contract->annex_qty > $summary_contract->qty) {
                $summary_contract->annex_qty = $summary_contract->qty;
            }
            $summary_contract->save();
        }

        foreach ($this->costs as $cost) {
            $wr_cost_contract = WrServiceContractCost::query()->where('wr_service_contract_id', $this->parent_id)
            ->where('cost_id', $cost['cost_id'])->first();
            $wr_cost_contract->repair_price_annex += $cost['repair_price'];
            if ($wr_cost_contract->repair_price_annex > $wr_cost_contract->repair_price) {
                $wr_cost_contract->repair_price_annex = $wr_cost_contract->repair_price;
            }
            $wr_cost_contract->save();
        }
    }


    public static function getDataForBorrowSell ($id)
    {
        $contract = WrServiceContract::query()->find($id);
        $products = WrServiceContractItem::query()
        ->where('type', 1)
        ->select([
            'id',
            'wr_service_contract_id',
            'product_name',
            'product_id',
            'root_qty as quantity',
            'unit_id',
            'exported_qty as exported_qty',
            'price as price',
            'price_extra as extra_cost',
            'allocated_price',
            'annex_qty',
            'type',
            DB::raw('(price_extra / root_qty) as extra_price'),
            DB::raw('(price_after_extra * sale_percent / 100) as rebate_price'),
            'id as wr_service_contract_item_id',
        ])
        ->where('wr_service_contract_id', $id)
        ->get();
        foreach ($products as $p) {
            $productData = Product::query()->with(['unit', 'model', 'brand'])->find($p['product_id']);
            $p->exporting_qty = $p->exporting_qty;
            $p->quantity = $p->quantity - $p->exporting_qty - $p->annex_qty;
            $p['unit_coefficient'] = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
            $p['unit_name'] = Unit::find($p['unit_id'])->name;
            $p['model_name'] = $productData->model->name;
            $p['brand_name'] = $productData->brand->name;
            $p['code'] = $productData->code;
        }
        $contract['products'] = $products;
        $contract['sum_cost'] = 0;
        return $contract;
    }

    public static function getForShow($id) {
        $object = WrServiceContract::query()
            ->with([
                'wr_information',
                'wr_service_quotation',
                'customer' => function ($q) {
                    $q->with([
                        'bank_province',
                        'deputies'
                    ]);
                },
                'signer' => function ($q) {
                    $q->with([
                        'info' => function ($query) {
                            $query->select(['fullname', 'id']);
                        }
                    ])
                        ->with([
                            'roles' => function ($query) {
                                $query->select(['id', 'display_name'])->where('company_id',
                                    auth()->user()->info->company_id);
                            }
                        ]);
                },
                'product_repairs' => function ($q) {
                    $q->with([
                        'product.model',
                        'device_error',
                        'choose_services',
                        'choose_product_items',
                        'services',
                        'items.product.model',
                        'product_device_errors.device_error'
                    ]);
                },
                'product_warrantys' => function ($q) {
                    $q->with([
                        'product.model',
                        'device_error',
                        'choose_services',
                        'choose_product_items',
                        'services',
                        'items.product.model',
                        'product_device_errors.device_error'
                    ]);
                },
                'costs',
                'extend_products' => function ($q) {
                    $q->with([
                        'product.model',
                        'services' => function($q1) {
                            $q1->with(['products' => function ($q3) {
                                $q3->with(['unit','product']);
                            }]);
                        }
                    ]);
                },
                'payments',
                'merchandises.product',
                'employee_create' => withInfo(true)
            ])->findOrFail($id);
        $object->wr_service_quotation_code = $object->wr_service_quotation ? $object->wr_service_quotation->code : null;
        $object->wr_information_code = $object->wr_information ? $object->wr_information->code : null;
        $object->parent_code = $object->parent->code ?? "";

        foreach ($object->product_repairs as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceContractProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }

            foreach ($product->choose_services as $product_item) {
                foreach ($product_item->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }

            foreach ($product->choose_product_items as $product_item) {
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;
        }
        foreach ($object->product_warrantys as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceContractProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }

            foreach ($product->choose_services as $product_item) {
                foreach ($product_item->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }

            foreach ($product->choose_product_items as $product_item) {
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;
        }
        foreach ($object->merchandises as $merchandise) {
            $product = Product::query()->find($merchandise->product_id);
            $merchandise->product_code = $product->code;
            $merchandise->fancy_gallery = $product->fancy_gallery;
            $unit = Unit::query()->find($merchandise->unit_id);
            $merchandise->unit_name = $unit->name ?? '';
        }
        foreach ($object->extend_products as $product) {
            foreach ($product->services as $service) {
                $service_level = ServiceLevel::query()
                ->from('service_levels as sls')
                ->select(['sls.quota_work', 'c.work_price'])
                ->leftJoin('services as ser', 'ser.id', '=', 'sls.service_id')
                ->leftJoin('companies as c', 'c.id', '=', 'ser.company_id')
                ->where('sls.service_id', $service->service_id)
                ->where('sls.level_id', $service->level_id)->first();
                $service->cost_price = $service_level->quota_work * $service_level->work_price;
                foreach ($service->products as $product) {
                    $productData = Product::findOrFail($product->product_id)->data;
                    $product->units = $productData['units'];
                    $product->model_name = $productData['model_name'];
                    $product->product_code = $productData['code'];
                    $product->product_name = $productData['name'];
                }
            }
        }
        return $object;
    }

    public static function getForShowAnnex($id) {
        $object = WrServiceContract::query()
            ->with([
                'wr_information',
                'wr_service_quotation',
                'customer' => function ($q) {
                    $q->with([
                        'bank_province',
                        'deputies'
                    ]);
                },
                'signer' => function ($q) {
                    $q->with([
                        'info' => function ($query) {
                            $query->select(['fullname', 'id']);
                        }
                    ])
                        ->with([
                            'roles' => function ($query) {
                                $query->select(['id', 'display_name'])->where('company_id',
                                    auth()->user()->info->company_id);
                            }
                        ]);
                },
                'product_repairs' => function ($q) {
                    $q->with([
                        'product.model',
                        'device_error',
                        'choose_services' => function ($que_cs) {
                            $que_cs->where('quantity', '>', 0);
                        },
                        'choose_product_items'=> function ($que_pi) {
                            $que_pi->where('quantity', '>', 0);
                        },
                        'services',
                        'items.product.model',
                        'product_device_errors.device_error'
                    ])->where(function ($que) {
                        $que->where('engineering_work_qty', '>', 0)
                        ->orWhereHas('choose_services', function ($que_cs) {
                            $que_cs->where('quantity', '>', 0);
                        })
                        ->orWhereHas('choose_product_items', function ($que_pi) {
                            $que_pi->where('quantity', '>', 0);
                        });
                    });
                },
                'product_warrantys' => function ($q) {
                    $q->with([
                        'product.model',
                        'device_error',
                        'choose_services',
                        'choose_product_items',
                        'services',
                        'items.product.model',
                        'product_device_errors.device_error'
                    ]);
                },
                'costs' => function($q) {
                    $q->where('repair_price', '>', 0);
                },
                'extend_products' => function ($q) {
                    $q->with([
                        'product.model',
                        'services' => function($q1) {
                            $q1->with(['products' => function ($q3) {
                                $q3->with(['unit','product'])->where('qty', '>', 0);
                            }])->where(function ($que) {
                                $que->where('quantity', '>', 0)
                                ->orWhereHas('products', function($q3) {
                                    $q3->where('qty', '>', 0);
                                });
                            });
                        }
                    ])->whereHas('services', function($que) {
                        $que->where('quantity', '>', 0)
                        ->orWhereHas('products', function($q3) {
                            $q3->where('qty', '>', 0);
                        });
                    });
                },
                'payments',
                'merchandises.product',
                'employee_create' => withInfo(true)
            ])->findOrFail($id);
        $object->wr_service_quotation_code = $object->wr_service_quotation->code;
        $object->parent_code = $object->parent->code ?? "";

        foreach ($object->product_repairs as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceContractProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }

            foreach ($product->choose_services as $product_item) {
                foreach ($product_item->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }

            foreach ($product->choose_product_items as $product_item) {
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;
        }
        foreach ($object->product_warrantys as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceContractProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }

            foreach ($product->choose_services as $product_item) {
                foreach ($product_item->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }

            foreach ($product->choose_product_items as $product_item) {
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;
        }
        foreach ($object->merchandises as $merchandise) {
            $product = Product::query()->find($merchandise->product_id);
            $merchandise->product_code = $product->code;
            $merchandise->fancy_gallery = $product->fancy_gallery;
            $unit = Unit::query()->find($merchandise->unit_id);
            $merchandise->unit_name = $unit->name ?? '';
        }
        foreach ($object->extend_products as $product) {
            foreach ($product->services as $service) {
                $service_level = ServiceLevel::query()
                ->from('service_levels as sls')
                ->select(['sls.quota_work', 'c.work_price'])
                ->leftJoin('services as ser', 'ser.id', '=', 'sls.service_id')
                ->leftJoin('companies as c', 'c.id', '=', 'ser.company_id')
                ->where('sls.service_id', $service->service_id)
                ->where('sls.level_id', $service->level_id)->first();
                $service->cost_price = $service_level->quota_work * $service_level->work_price;
                foreach ($service->products as $product) {
                    $productData = Product::findOrFail($product->product_id)->data;
                    $product->units = $productData['units'];
                    $product->model_name = $productData['model_name'];
                    $product->product_code = $productData['code'];
                    $product->product_name = $productData['name'];
                }
            }
        }

        return $object;
    }

    public static function getForEditAnnex($id) {
        $object = WrServiceContract::query()
            ->with([
                'wr_information',
                'wr_service_quotation',
                'customer' => function ($q) {
                    $q->with([
                        'bank_province',
                        'deputies'
                    ]);
                },
                'signer' => function ($q) {
                    $q->with([
                        'info' => function ($query) {
                            $query->select(['fullname', 'id']);
                        }
                    ])
                        ->with([
                            'roles' => function ($query) {
                                $query->select(['id', 'display_name'])->where('company_id',
                                    auth()->user()->info->company_id);
                            }
                        ]);
                },
                'product_repairs' => function ($q) {
                    $q->with([
                        'product.model',
                        'device_error',
                        'choose_services',
                        'choose_product_items',
                        'services',
                        'items.product.model',
                        'product_device_errors.device_error'
                    ]);
                },
                'product_warrantys' => function ($q) {
                    $q->with([
                        'product.model',
                        'device_error',
                        'choose_services',
                        'choose_product_items',
                        'services',
                        'items.product.model',
                        'product_device_errors.device_error'
                    ]);
                },
                'costs',
                'extend_products' => function ($q) {
                    $q->with([
                        'product.model',
                        'services' => function($q1) {
                            $q1->with(['products' => function ($q3) {
                                $q3->with(['unit','product']);
                            }]);
                        }
                    ]);
                },
                'payments',
                'merchandises.product',
                'employee_create' => withInfo(true)
            ])->findOrFail($id);
        $object->wr_service_quotation_code = $object->wr_service_quotation->code;
        $object->parent_code = $object->parent->code ?? "";

        foreach ($object->product_repairs as $product) {
            $product->type_do = $product->handle_type ==  WrServiceContractProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $product_repair = WrServiceContractProduct::query()->where('wr_service_contract_id', $object->parent_id)
            ->where('handle_type', WrServiceContractProduct::REPAIR)->where('product_id', $product->product_id)
            ->first();
            $product->contract_qty = $product_repair->engineering_work_qty - $product_repair->annex_qty - $product_repair->assign_qty - $product_repair->getAssigningQty();

            foreach ($product->choose_services as $service) {
                $wr_service = WrServiceContractProductService::query()->where('cost_name', $service->cost_name)->where('wr_service_contract_id', $object->parent_id)->first();
                $service->contract_qty = $wr_service->quantity - $wr_service->annex_qty - $wr_service->assign_qty - $wr_service->getAssigningQty($product->serial);
            }
            foreach ($product->choose_product_items as $item) {
                $wr_item = WrServiceContractProductItem::query()->where('product_id', $item->product_id)->where('wr_service_contract_id', $object->parent_id)->first();
                $item->contract_qty = $wr_item->quantity - $wr_item->annex_qty - $item->exported_qty;
            }
        }

        foreach ($object->merchandises as $merchandise) {
            $product = Product::query()->find($merchandise->product_id);
            $merchandise->product_code = $product->code;
            $merchandise->fancy_gallery = $product->fancy_gallery;
            $unit = Unit::query()->find($merchandise->unit_id);
            $merchandise->unit_name = $unit->name ?? '';

            $wr_merchandise = WrServiceContractMerchandise::query()->where('wr_service_contract_id', $object->parent_id)->where('product_id', $merchandise->product_id)->first();
            $merchandise->contract_qty = $wr_merchandise->qty - $wr_merchandise->annex_qty - $merchandise->exported_qty;
        }
        foreach ($object->extend_products as $product) {
            foreach ($product->services as $service) {
                $service_level = ServiceLevel::query()
                ->from('service_levels as sls')
                ->select(['sls.quota_work', 'c.work_price'])
                ->leftJoin('services as ser', 'ser.id', '=', 'sls.service_id')
                ->leftJoin('companies as c', 'c.id', '=', 'ser.company_id')
                ->where('sls.service_id', $service->service_id)
                ->where('sls.level_id', $service->level_id)->first();
                $service->cost_price = $service_level->quota_work * $service_level->work_price;

                $wr_extend_service = WrServiceContractExtendProductService::query()->where('wr_service_contract_id', $object->parent_id)
                ->where('service_id', $service->service_id)->first();
                $service->contract_qty = $wr_extend_service->quantity - $wr_extend_service->annex_qty - $service->assign_qty - $service->getAssigningQty($product->serial);

                foreach ($service->products as $product) {
                    $productData = Product::findOrFail($product->product_id)->data;
                    $product->units = $productData['units'];
                    $product->model_name = $productData['model_name'];
                    $product->product_code = $productData['code'];
                    $product->product_name = $productData['name'];

                    $wr_service_product = WrServiceContractExtendProductServiceItem::query()->where('wr_service_contract_id', $object->parent_id)
                    ->where('product_id', $product->product_id)->first();
                    $product->contract_qty = $wr_service_product->qty - $wr_service_product->annex_qty - $wr_service_product->exported_qty;
                }
            }
        }
        foreach ($object->costs as $cost) {
            $wr_cost = WrServiceContractCost::query()->where('wr_service_contract_id', $object->parent_id)->where('cost_id', $cost->cost_id)->first();
            $cost->repair_price_contract = $wr_cost->repair_price - $wr_cost->repair_price_annex;
        }
        foreach ($object->product_repairs as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceContractProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }

            foreach ($product->choose_services as $product_item) {
                foreach ($product_item->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }

            foreach ($product->choose_product_items as $product_item) {
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;
        }
        foreach ($object->product_warrantys as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceContractProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }

            foreach ($product->choose_services as $product_item) {
                foreach ($product_item->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }

            foreach ($product->choose_product_items as $product_item) {
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;
        }
        return $object;
    }

    public static function getForAdditionAnnex ($id) {
        return WrServiceContract::query()->with([
            'customer' => function ($q) {
                $q->with([
                    'bank_province',
                    'deputies'
                ]);
            },
            'signer' => function ($q) {
                $q->with([
                    'info' => function ($query) {
                        $query->select(['fullname', 'id']);
                    }
                ])
                    ->with([
                        'roles' => function ($query) {
                            $query->select(['id', 'display_name'])->where('company_id',
                                auth()->user()->info->company_id);
                        }
                    ]);
            },
            'employee_create' => withInfo(true)
        ])->findOrFail($id);
    }

    public static function getForAnnex($id) {
        $object = WrServiceContract::query()
            ->with([
                'wr_information',
                'wr_service_quotation',
                'customer' => function ($q) {
                    $q->with([
                        'bank_province',
                        'deputies'
                    ]);
                },
                'signer' => function ($q) {
                    $q->with([
                        'info' => function ($query) {
                            $query->select(['fullname', 'id']);
                        }
                    ])
                        ->with([
                            'roles' => function ($query) {
                                $query->select(['id', 'display_name'])->where('company_id',
                                    auth()->user()->info->company_id);
                            }
                        ]);
                },
                'product_repairs' => function ($q) {
                    $q->with([
                        'product.model',
                        'device_error',
                        'choose_services',
                        'choose_product_items',
                        'services',
                        'items.product.model',
                        'product_device_errors.device_error'
                    ]);
                },
                'product_warrantys' => function ($q) {
                    $q->with([
                        'product.model',
                        'device_error',
                        'choose_services',
                        'choose_product_items',
                        'services',
                        'items.product.model',
                        'product_device_errors.device_error'
                    ]);
                },
                'costs',
                'extend_products' => function ($q) {
                    $q->with([
                        'product.model',
                        'services' => function($q1) {
                            $q1->with(['products' => function ($q3) {
                                $q3->with(['unit','product']);
                            }]);
                        }
                    ]);
                },
                'payments',
                'merchandises.product',
                'employee_create' => withInfo(true)
            ])->findOrFail($id);
        $object->wr_service_quotation_code = $object->wr_service_quotation->code;
        $object->parent_code = $object->parent->code ?? "";

        foreach ($object->product_repairs as $product) {
            $product->type_do = $product->handle_type ==  WrServiceContractProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $product->contract_qty = $product->engineering_work_qty - $product->annex_qty - $product->assign_qty - $product->getAssigningQty() - $product->annexing_qty;

            foreach ($product->choose_services as $product_item) {
                $product_item->contract_qty = $product_item->quantity - $product_item->annex_qty - $product_item->assign_qty - $product_item->getAssigningQty($product->serial);
            }

            foreach ($product->choose_product_items as $product_item) {
                $wr_item = WrServiceContractItem::query()->where('objectable_id', $product_item->id)->where('objectable_type', WrServiceContractProductItem::class)->first();
                $product_item->contract_qty = $product_item->quantity - $product_item->annex_qty - $product_item->exported_qty - $wr_item->exporting_qty;
            }
        }

        foreach ($object->merchandises as $merchandise) {
            $product = Product::query()->find($merchandise->product_id);
            $merchandise->product_code = $product->code;
            $merchandise->fancy_gallery = $product->fancy_gallery;
            $unit = Unit::query()->find($merchandise->unit_id);
            $merchandise->unit_name = $unit->name ?? '';
            $wr_item = WrServiceContractItem::query()->where('objectable_id', $merchandise->id)->where('objectable_type', WrServiceContractMerchandise::class)->first();
            $merchandise->contract_qty = $merchandise->qty - $merchandise->annex_qty - $merchandise->exported_qty - $wr_item->exporting_qty;
        }

        foreach ($object->extend_products as $product) {
            foreach ($product->services as $service) {
                $service_level = ServiceLevel::query()
                ->from('service_levels as sls')
                ->select(['sls.quota_work', 'c.work_price'])
                ->leftJoin('services as ser', 'ser.id', '=', 'sls.service_id')
                ->leftJoin('companies as c', 'c.id', '=', 'ser.company_id')
                ->where('sls.service_id', $service->service_id)
                ->where('sls.level_id', $service->level_id)->first();
                $service->cost_price = $service_level->quota_work * $service_level->work_price;
                $service->contract_qty = $service->quantity - $service->annex_qty - $service->assign_qty - $service->getAssigningQty($product->serial);
                foreach ($service->products as $product) {
                    $productData = Product::findOrFail($product->product_id)->data;
                    $product->units = $productData['units'];
                    $product->model_name = $productData['model_name'];
                    $product->product_code = $productData['code'];
                    $product->product_name = $productData['name'];
                    $wr_item = WrServiceContractItem::query()->where('objectable_id', $product->id)->where('objectable_type', WrServiceContractExtendProductServiceItem::class)->first();
                    $product->contract_qty = $product->qty - $product->annex_qty - $product->exported_qty - $wr_item->exporting_qty;
                }
            }
        }

        $wr_accounting_service_request = WrAccountingServiceRequest::where('wr_service_contract_id', $object->id)->where('status', '=', WrAccountingServiceRequest::CHO_DUYET)->exists();
        foreach ($object->costs as $cost) {
            if ($cost->is_repair_completed || $wr_accounting_service_request) {
                $cost->repair_price_contract = 0;
            } else {
                $cost->repair_price_contract = $cost->repair_price - $cost->repair_price_annex;
            }
        }

        foreach ($object->product_repairs as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceContractProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }

            foreach ($product->choose_services as $product_item) {
                foreach ($product_item->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }

            foreach ($product->choose_product_items as $product_item) {
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;
        }
        foreach ($object->product_warrantys as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceContractProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }

            foreach ($product->choose_services as $product_item) {
                foreach ($product_item->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }

            foreach ($product->choose_product_items as $product_item) {
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;
        }

        return $object;
    }

    public static function getForAssignTask($id) {
        $object = WrServiceContract::query()
            ->with([
                'wr_information',
                'wr_service_quotation',
                'customer' => function ($q) {
                    $q->with([
                        'bank_province',
                        'deputies'
                    ]);
                },
                'signer' => function ($q) {
                    $q->with([
                        'info' => function ($query) {
                            $query->select(['fullname', 'id']);
                        }
                    ])
                        ->with([
                            'roles' => function ($query) {
                                $query->select(['id', 'display_name'])->where('company_id',
                                    auth()->user()->info->company_id);
                            }
                        ]);
                },
                'product_repairs' => function ($q) {
                    $q->with([
                        'product.model',
                        'device_error',
                        'services',
                        'items.product.model',
                        'product_device_errors.device_error'
                    ]);
                },
                'product_warrantys' => function ($q) {
                    $q->with([
                        'product.model',
                        'device_error',
                        'services',
                        'items.product.model',
                        'product_device_errors.device_error'
                    ]);
                },
                'costs',
                'extend_products' => function ($q) {
                    $q->with([
                        'product.model',
                        'services' => function($q1) {
                            $q1->with(['products' => function ($q3) {
                                $q3->with(['unit','product']);
                            }]);
                        }
                    ]);
                },
                'payments',
                'merchandises.product',
                'employee_create' => withInfo(true)
            ])->findOrFail($id);
        $object->wr_service_quotation_code = $object->wr_service_quotation ? $object->wr_service_quotation->code : '';
        $object->parent_code = $object->parent->code ?? "";

        foreach ($object->product_repairs as $key=>$product) {
            $product->type_do = $product->handle_type ==  WrServiceContractProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $product->available_qty = $product->engineering_work_qty - $product->annex_qty - $product->assign_qty - $product->getAssigningQty();

            foreach ($product->services as $product_item) {
                $product_item->available_qty = $product_item->quantity - $product_item->annex_qty - $product_item->assign_qty - $product_item->getAssigningQty($product->serial_old);
            }

            foreach ($product->items as $product_item) {
                $product_item->available_qty = $product_item->quantity - $product_item->annex_qty - $product_item->assign_qty - $product_item->getAssigningQty($product->serial_old);
            }

            $can_assign_task = $product->available_qty > 0 || $product->services->sum('available_qty') > 0 || $product->items->sum('available_qty') > 0;
            $product->can_assign_task = $can_assign_task;
        }

        $product_repairs = $object->product_repairs->filter(function($product) {
            return $product->can_assign_task;
        })->values()->toArray();

        foreach ($object->merchandises as $merchandise) {
            $product = Product::query()->find($merchandise->product_id);
            $merchandise->product_code = $product->code;
            $merchandise->fancy_gallery = $product->fancy_gallery;
            $unit = Unit::query()->find($merchandise->unit_id);
            $merchandise->unit_name = $unit->name ?? '';
            $merchandise->available_qty = $merchandise->qty - $merchandise->annex_qty - $merchandise->assign_qty;
        }

        // dd($object->extend_products);
        foreach ($object->extend_products as $product) {
            foreach ($product->services as $service) {
                $service_level = ServiceLevel::query()
                ->from('service_levels as sls')
                ->select(['sls.quota_work', 'c.work_price'])
                ->leftJoin('services as ser', 'ser.id', '=', 'sls.service_id')
                ->leftJoin('companies as c', 'c.id', '=', 'ser.company_id')
                ->where('sls.service_id', $service->service_id)
                ->where('sls.level_id', $service->level_id)->first();
                $service->cost_price = $service_level->quota_work * $service_level->work_price;
                $service->available_qty = $service->quantity - $service->annex_qty - $service->assign_qty - $service->getAssigningQty($product->serial);
                foreach ($service->products as $product_item) {
                    $productData = Product::findOrFail($product_item->product_id)->data;
                    $product_item->units = $productData['units'];
                    $product_item->model_name = $productData['model_name'];
                    $product_item->product_code = $productData['code'];
                    $product_item->product_name = $productData['name'];
                    $product_item->available_qty = $product_item->qty - $product_item->annex_qty - $product_item->assign_qty - $product_item->getAssigningQty($product->serial, $service->service_id);
                }
            }
            $product->can_assign_task = ($product->services && $product->services->sum('available_qty') > 0) ||
                ($product->services && $product->services->map(function ($service) {
                    return $service->products ? $service->products->sum('available_qty') : 0;
                })->sum() > 0);
        }
        $extend_products = $object->extend_products->filter(function($product) {
            return $product->can_assign_task;
        })->values()->toArray();

        $result = $object->toArray();
        $result['product_repairs'] = $product_repairs;
        $result['extend_products'] = $extend_products;
        return $result;
    }

    public static function getForAccountingServiceRequest ($id) {
        $object = WrServiceContract::query()->with(['costs'])->where('id', $id)->first();
        $object->wr_service_contract_id = $id;
        $object->wr_service_contract_code = $object->code;
        $costs = $object->costs->keyBy('cost_id');
        $annexs = $object->annexes;
        foreach ($annexs as $annex) {
            foreach ($annex->costs as $annex_cost) {
                if(isset($costs[$annex_cost->cost_id])) {
                    $costs[$annex_cost->cost_id]['repair_price'] -= $annex_cost->repair_price;
                    $costs[$annex_cost->cost_id]['repair_price_extra'] -= $annex_cost->repair_price_extra;
                    $costs[$annex_cost->cost_id]['discount_value_repair'] -= $annex_cost->discount_value_repair;
                }
            }
        }
        $result = $object->toArray();
        $result['costs'] = $costs->values();
        return $result;

    }

    public function getDataWarranty()
    {
        $products = WrServiceContractItem::query()->from('wr_service_contract_items as wrsci')

        ->where('wrsci.type', 0)
        ->select([
            'wrsci.wr_service_contract_id',
            'wrsci.product_name',
            'wrsci.product_id',
            'wrsci.qty as qty',
            'wrsci.qty as contract_qty',
            'wrsci.unit_id',
            'wrsci.price as price',
            'wrsci.exported_qty as exported_qty',
            'wrsci.price_extra as extra_cost',
            'wrsci.price_after_discount as allocated_price',
            'wrsci.id as wr_service_contract_item_id',
        ])
            ->where('wrsci.wr_service_contract_id', $this->id)
            ->get();
        return $this->formatWarehouseExportData($products);
    }

    public function getDataRepairMaintain()
    {
        $products = WrServiceContractItem::query()->from('wr_service_contract_items as wrsci')

        ->where('wrsci.type', 1)
        ->select([
            'wrsci.id as id',
            'wrsci.wr_service_contract_id',
            'wrsci.product_name',
            'wrsci.product_id',
            'wrsci.qty as qty',
            'wrsci.root_qty as contract_qty',
            'wrsci.root_qty',
            'wrsci.unit_id',
            'wrsci.price as price',
            'wrsci.exported_qty as exported_qty',
            'wrsci.price_extra as extra_cost',
            'wrsci.allocated_price',
            'wrsci.type',
            'wrsci.annex_qty',
            DB::raw('(wrsci.price_after_extra * wrsci.sale_percent / 100) as rebate_price'),
            'wrsci.id as wr_service_contract_item_id',
        ])
            ->where('wrsci.wr_service_contract_id', $this->id)
            ->get();
        return $this->formatWarehouseExportData($products);
    }

    public function formatWarehouseExportData($products)
    {
        foreach ($products as $p) {
            $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
            $p->exporting_qty = $p->exporting_qty;
            $p->qty = $p->root_qty - $p->exported_qty - $p->exporting_qty - $p->annex_qty;
            $p->contract_qty = $p->contract_qty - $p->annex_qty;
            if (!$p->extra_price && $p->extra_cost) {
                $p->extra_price = $p->extra_cost / $p->root_qty;
            }
            $product = Product::query()->with(['model', 'brand'])->find($p->product_id);
            $p->product_name = $product->name;
            $p->model_name = $product->model->name;
            $p->code = $product->code;
            $p->brand = $product->brand;
            $unit = Unit::query()->find($p->unit_id);
            $p->unit_name = $unit->name;
            $p->sale_max_percent = Product::getPriceByUnitAndType($p->product_id, $p->unit_id, 1)->sale_max_percent;
        }
        $result = [
            'parent' => [
                'id' => $this->id,
                'code' => $this->code,
                'customer_id' => $this->customer_id,
                'customer_contact_id' => $this->customer_contact_id,
                'customer_type' => $this->customer_type,
                'customer_name' => $this->customer_name,
                'customer_code' => $this->customer_code,
                'customer_address' => $this->customer_address,
                'customer_mobile' => $this->customer_mobile,
                'identity_card_number' => $this->customer_identity_card_number,
                'customer_contact_name' => $this->customer_contact_name,
                'customer_contact_phone' => $this->customer_contact->phones ?? '',
                'customer_tax' => $this->customer_tax,
                'customer_grant_date' => $this->customer_grant_date,
                'customer_grant_location' => $this->customer_grant_location,
                'vat_percent' => $this->vat_percent,
                'sale_invoice' => 0,
                'customer' => [
                    'code' => $this->customer_code
                ]
            ],
            'products' => $products
        ];
        return $result;
    }

    /**
     * @return float|int
     */
    public function getCostPriceAttribute() {
        $sum = 0;
        foreach($this->product_items as $p) {
            $sum += $p->lastest_export_price * $p->quantity;
        }
        foreach($this->extend_product_items as $p) {
            $sum += $p->lastest_export_price * $p->quantity;
        }
        foreach($this->merchandises as $p) {
            $sum += $p->lastest_export_price * $p->qty;
        }

        foreach ($this->costs as $cost) {
            $sum += $cost->repair_price / 100;
        }

        return $sum;
    }

    public function getCostPrice($user = null) {
        if(!$user) $user = auth()->user();

        $sum = 0;
        foreach($this->product_items as $p) {
            $sum += $p->getLastestExportPrice($user) * $p->quantity;
        }
        foreach($this->extend_product_items as $p) {
            $sum += $p->getLastestExportPrice($user) * $p->quantity;
        }
        foreach($this->merchandises as $p) {
            $sum += $p->getLastestExportPrice($user) * $p->qty;
        }

        foreach ($this->costs as $cost) {
            $sum += $cost->repair_price / 100;
        }

        return $sum;
    }

    public static function getDataForBillAdjustDeptRequest($id)
    {
        $data = self::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by')->first();

        $data->contract_created_by = $data->employee_create->info->fullname;
        return $data;
    }

    public static function getDataOpeningContract($request)
    {
        $query = self::query()->where('status', self::CO_HIEU_LUC)->where('created_by', auth()->user()->id)
        ->select('id', 'code', 'customer_id', 'status', 'created_by', 'total_after_vat as payed_cost',  'created_at');

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->contract_code) {
            $query = $query->where('code', 'like', "%$request->contract_code%");
        }

        return $query->get();
    }

    public static function getDataForPaymentManage($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'payments',
                'wr_service_quotation',
                'costs',
                'employee_create' => withInfo(true)
            ])
            ->first()
            ->toArray();

        return $contract;
    }

    public function canManagePayment()
    {
        if (in_array($this->status, [self::CO_HIEU_LUC, self::DA_QUYET_TOAN, self::DANG_QUYET_TOAN])) return true;

        return false;
    }

     /**
     * @param $type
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

    public function updateHandoverDate() {

        $isOK = $this->isExportedAndAccounted($this);

        if ($isOK) {
            $this->handover_date = Carbon::now();
            $this->payment_overdue_date = Carbon::now()->addDays($this->over_date);
            $this->save();
        }

    }

    public function isExportedAndAccounted($contract) {
        $isOK = true;

        if ($contract->canAssignTask()) {
            $isOK = false;
        }

        $products = $contract->items;
        foreach ($products as $p) {
            $qty = $p->root_qty - $p->annex_qty;
            if ($qty > 0 && $qty > ($p->exported_qty + $p->returned_qty )) {
                $isOK = false;
                break;
            }
        }

        $addition_annexes = $contract->addition_annexes ?? [];
        foreach ($addition_annexes as $addition_annex) {
            $isOK = $contract->isExportedAndAccounted($addition_annex);
            if (!$isOK) {
                return $isOK;
            }
        }
        return $isOK;
    }

    public function getDataForWarehousePrepickAttribute()
    {
        $all_products = WrServiceContractItem::select(['*', 'qty as contract_qty'])
            ->where('wr_service_contract_id', $this->id)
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
                'customer_address' => $this->customer_address,
                'customer_contact_phone' => $this->customer_contact_phones,
                'delivery_place' => $this->delivery_place,
                'customer_mobile' => $this->customer_mobile ?? $this->customer->mobile,
                'customer_short_name' => $this->customer->customer_short_name,
                'gara_name' => $this->customer->gara_name,
                'identity_card_number' => $this->customer_identity_card_number,
                'customer_contact_name' => $this->customer_contact_name,
                'contact_address' => $this->contact_address ?? $this->customer->address,
                'customer_id' => $this->customer_id,
                'vat_percent' => $this->vat_percent,
                'customer' => [
                    'code' => $this->customer->code
                ]
            ],
            'products' => $products
        ];
    }

    public function getDataForExport($data, $request, $user = null) {
        $current_user = $user ?? auth()->user();
        $result['HEADER'] = $current_user->info->company->header;
        $result['COUNT_DATA'] = count($data);
        if($request->request_type == 'addition_annex') {
            $result['CHI_TIET'] = $this->getAdditionAnnexTableList($data, $request);
            $result['TITLE'] = 'DANH SÁCH PHỤ LỤC BỔ SUNG HĐ SỬA CHỮA - BẢO DƯỠNG';
            $result['COLSPAN'] = 11;
            $result['WIDTH'] = 1780;
            $result['COLUMN'] = 'E';
        } elseif ($request->request_type == 'annex') {
            $result['CHI_TIET'] = $this->getAdditionAnnexTableList($data, $request);
            $result['TITLE'] = 'DANH SÁCH PHỤ LỤC GIẢM HĐ SỬA CHỮA - BẢO DƯỠNG';
            $result['COLSPAN'] = 11;
            $result['WIDTH'] = 1780;
            $result['COLUMN'] = 'E';
        } else {
            $result['CHI_TIET'] = $this->getTableList($data, $request);
            $result['TITLE'] = 'DANH SÁCH HỢP ĐỒNG SỬA CHỮA - BẢO DƯỠNG';
            $result['COLSPAN'] = 10;
            $result['WIDTH'] = 1500;
            $result['COLUMN'] = 'D';
        }
        return $result;
    }

    public function getTableList($data, $request){
        $table = '';

        $total_after_vat = 0;
        foreach ($data as $index => $item) {

            $status = array_find_el(self::STATUSES, function($el) use ($item) {
                return $el['id'] == $item->status;
            })['name'];

            $total_after_vat += $item['total_after_vat'];

            $table = $table . '<tr>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['code'])  . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->customer_code ? str_replace('&', ' &amp; ', $item->customer_code) . ' - ' . str_replace('&', ' &amp; ', $item->customer_name) : ''). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' .  ($item['total_after_vat']). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->customer_contact_name ? str_replace('&', ' &amp; ', $item->customer_contact_name) . ' - ' . str_replace('&', ' &amp; ', $item->customer_contact_phones) : ''). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item->employee_create->fullname) . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->approver ? str_replace('&', ' &amp; ', $item->approver->fullname) : '') . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->approved_time ? (Carbon::parse($item->approved_time)->format('d/m/Y') ) : ""). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  str_replace('&', ' &amp; ', $status) . '</td>';
            $table = $table . '</tr>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Số hợp đồng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 160px; border: 1px solid black"><b>Tổng thanh toán</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người liên hệ</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người lập</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Ngày lập</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người duyệt</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Ngày duyệt</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Trạng thái</b></td>
            </tr>

            ' . $table . '
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" colspan="2"><b>Tổng cộng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black"><b>' . ($total_after_vat) . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
            </tr>
            </tbody>
        </table>';

        return $result;
    }

    public function getAdditionAnnexTableList($data, $request){
        $table = '';

        $total_after_vat = 0;
        foreach ($data as $index => $item) {

            $status = array_find_el(self::STATUSES, function($el) use ($item) {
                return $el['id'] == $item->status;
            })['name'];

            $total_after_vat += $item['total_after_vat'];

            $table = $table . '<tr>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['code'])  . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . ($item->parent ? str_replace('&', ' &amp; ', $item->parent->code) : '') . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->customer_code ? str_replace('&', ' &amp; ', $item->customer_code) . ' - ' . str_replace('&', ' &amp; ', $item->customer_name) : ''). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' .  ($item['total_after_vat']). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->customer_contact_name ? str_replace('&', ' &amp; ', $item->customer_contact_name) . ' - ' . str_replace('&', ' &amp; ', $item->customer_contact_phones) : ''). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item->employee_create->fullname) . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->approver ? str_replace('&', ' &amp; ', $item->approver->fullname) : '') . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->approved_time ? (Carbon::parse($item->approved_time)->format('d/m/Y') ) : ""). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  str_replace('&', ' &amp; ', $status) . '</td>';
            $table = $table . '</tr>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Số phụ lục</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Số hợp đồng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 160px; border: 1px solid black"><b>Tổng thanh toán</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người liên hệ</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người lập</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Ngày lập</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người duyệt</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Ngày duyệt</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Trạng thái</b></td>
            </tr>

            ' . $table . '
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" colspan="3"><b>Tổng cộng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black"><b>' . ($total_after_vat) . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
            </tr>
            </tbody>
        </table>';

        return $result;
    }
}
