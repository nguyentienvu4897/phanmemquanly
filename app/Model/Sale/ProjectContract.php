<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CompanyCost;
use App\Model\Accounting\Cost;
use App\Model\Common\CompanyAccount;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\File;
use App\Model\Common\Province;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductPrepickRequest;
use App\Product;
use App\Traits\ContractApproveHistoryTrait;
use App\Traits\ImplementDepartmentTrait;
use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;


/**
 * Class ProjectContract
 * @property integer $id
 * @property integer $price_type
 * @property string $code_input
 * @property string $account_number
 * @property string $account_name
 * @property string $bank_name
 * @property integer $bank_province_id
 * @property string $bank_branch
 * @property integer $approver_id
 * @property integer $status
 * @property string $company_account_number
 * @property string $company_account_name
 * @property string $company_bank_name
 * @property string $company_bank_branch
 * @property integer $company_account_id
 * @property integer $contract_type
 * @property string $template
 * @property string $note
 * @property string $company_name
 * @property string $company_phone
 * @property string $company_address
 * @property string $company_tax_code
 * @property string $department_name
 * @property integer $department_id
 * @property ProjectQuotation $project_quotation
 * @package App\Model\Sale
 */
class ProjectContract extends BaseModel
{
    use ContractApproveHistoryTrait, ImplementDepartmentTrait;

    public const DA_DUYET = 1;
    public const CHO_DUYET = 2;
    public const DANG_TAO = 3;
    public const TU_CHOI = 4;
    public const CO_HIEU_LUC = 6;
    public const CHO_HIEU_LUC = 7;
    public const DANG_XUAT_HANG = 8;
    public const DA_XUAT_HANG = 9;
    public const DA_THANH_LY = 10;
    public const DA_QUYET_TOAN = 11;
    public const DANG_QUYET_TOAN = 12;

    const TYPE_PROJECT = 1; // hợp đồng dự án
    const TYPE_FIRM = 2; // hợp đồng hãng

    public const STATUSES = [
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'primary'
        ],
        [
            'id' => self::TU_CHOI,
            'name' => 'Không duyệt',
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

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            if (Auth::user()) {
                $info = Auth::user()->info;
                $model->department_id = $info->department_id;
                $model->company_id = $info->comapny_id;
            }
        });
    }

    protected $fillable = [
        'project_quotation_id',
        'code_input',
        'note',
        'customer_id',
        'customer_name',
        'customer_type',
        'customer_address',
        'customer_contact_name',
        'contact_address',
        'customer_contact_phone',
        'invoice_export_address',

        'customer_deputy_id',
        'deputy_name',
        'deputy_role',

        'account_number',
        'account_name',
        'bank_name',
        'bank_branch',
        'bank_province_id',

        'identity_card_number',
        'identity_card_date',
        'identity_card_place',

        'price_type',
        'status',

        'approver_id',
        'approver_role_id',

        'company_account_id',
        'company_account_number',
        'company_account_name',
        'company_bank_name',
        'company_bank_branch',

        'contract_type',
        'template',
        'template_print_product',
        'template_print_other',

        // hàng hóa
        'total_cost',
        'total_extra_cost',
        'sale_invoice',
        'cost_after_sale',
        'cost_before_vat',
        'vat_cost',
        'cost_after_vat',
        // dịch vụ
        'total_other_cost',
        'total_other_cost_value_extra',
        'total_other_cost_value_discount',
        'total_other_cost_after_discount',
        'total_other_cost_before_vat',
        'total_other_cost_vat',
        'total_other_cost_after_vat',
        // vận chuyển
        'delivery_cost',
        'delivery_cost_extra',
        'delivery_cost_discount_percent',
        'delivery_cost_discount',
        'delivery_cost_after_discount',
        'delivery_vat_percent',
        'delivery_vat_cost',
        'delivery_cost_after_vat',
        // tổng hợp
        'total_cost_all',
        'total_extra_price',
        'total_discount_price',
        'total_cost_all_after_discount',
        'vat_extra_cost_percent',
        'vat_extra_cost',
        'commission_cost_percent',
        'commission_cost',
        'market_costs',
        'total_before_vat',
        'total_vat_cost',
        'payed_cost'
    ];

    public function company_account()
    {
        return $this->belongsTo(CompanyAccount::class, 'company_account_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function project_quotation()
    {
        return $this->belongsTo(ProjectQuotation::class);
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
        return $this->hasMany(ProjectContractTab::class, 'parent_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function products()
    {
        return $this->hasMany(ProjectContractTabProduct::class, 'project_contract_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function final_products()
    {
        return $this->hasMany(ProjectContractTabProduct::class, 'project_contract_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function groups()
    {
        return $this->hasMany(ProjectContractGroup::class, 'parent_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function costs()
    {
        return $this->hasMany(ProjectContractCost::class, 'project_contract_id', 'id')->where('revenue_calculation',
            false);
    }

    /**
     * @return HasMany
     */
    public function revenue_costs()
    {
        return $this->hasMany(ProjectContractCost::class, 'project_contract_id', 'id')->where('revenue_calculation',
            true);
    }

    /**
     * @return HasMany
     */
    public function payments()
    {
        return $this->hasMany(ProjectContractProcessPayment::class, 'project_contract_id', 'id');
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
        return $this->hasMany(ProductPrepickRequest::class, 'project_contract_id', 'id');
    }

    /**
     * @return MorphMany
     */
    public function valid_attachments()
    {
        return $this->morphMany(File::class, 'fileable')->where('type', 1);
    }

    public function liquidation_record()
    {
        return $this->morphOne(LiquidationRecord::class, 'contractable');
    }

    public function support_accounting()
    {
        return $this->morphOne(SupportAccounting::class, 'contractable');

    }

    public function product_exports()
    {
        return $this->hasMany(ProductExport::class, 'project_contract_id', 'id');
    }

    public function product_export_dones()
    {
        return $this->hasMany(ProductExport::class, 'project_contract_id', 'id')->whereIn('status', [1, 12, 13]);
    }

    public function borrow_sells()
    {
        return $this->morphMany(BorrowSell::class, 'contractable');
    }

    public function borrow_sell_dones()
    {
        return $this->morphMany(BorrowSell::class, 'contractable')->whereIn('status', [1, 12, 13]);
    }

    public function account_details()
    {
        return $this->morphMany(AccountDetail::class, 'contractable');
    }

    /**
     * @return bool
     */
    public function canView()
    {
        $logged_user = Auth::user();
        if ($logged_user->hasRole('Super Admin')) {
            return true;
        }
        if ($this->created_by == $logged_user->id) {
            return true;
        }
        if ($this->status != 0 && $this->status != 3) {
            if ($this->approver_id == $logged_user->id) {
                return true;
            }
            if ($this->valid_approver_id == $logged_user->id) {
                return true;
            }
            if ($logged_user->can('Xem tất cả hợp đồng')) {
                return true;
            }
            if ($logged_user->can('Xem hợp đồng công ty') && in_array($this->created_by,
                    $logged_user->company_members)) {
                return true;
            }
            if ($logged_user->can('Xem hợp đồng phòng') && in_array($this->created_by,
                    $logged_user->department_members)) {
                return true;
            }
            if ($logged_user->can('Xem hợp đồng bộ phận') && in_array($this->created_by, $logged_user->part_members)) {
                return true;
            }
        }
        return false;
    }

    /**
     * @return bool
     */
    public function canEdit()
    {
        return $this->created_by == Auth::user()->id && $this->status == self::DANG_TAO;
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->created_by == Auth::user()->id && $this->status == self::DANG_TAO;
    }

    /**
     * @return bool
     */
    public function canApprove()
    {
        if ($this->status == self::CHO_HIEU_LUC && Auth::user()->can('Duyệt hợp đồng') && $this->approver_id == Auth::user()->id) {
            return true;
        }
        return false;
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

    public function canProductPrepick()
    {
        return ($this->status == 1 || $this->status == 6 || $this->status == 7) && Auth::user()->id == $this->created_by && !$this->has_incomplete_prepick;
    }

    public function canProductExport()
    {
        return $this->status == self::CO_HIEU_LUC && Auth::user()->id == $this->created_by;
    }

    public function canRequestAccountingDelivery()
    {
        if (!$this->accounted_delivery_cost) {
            if ($this->delivery_after_annex_discount !== null && $this->delivery_after_annex_discount == 0) {
                return false;
            } elseif (floatval($this->delivery_cost) || floatval($this->delivery_cost_extra) || floatval($this->delivery_cost_discount)) {
                return true;
            }
        }
        return false;
    }

    public function canSettlementContract()
    {
        return $this->created_by == Auth::id() && in_array($this->status, [self::CO_HIEU_LUC]);
    }

    public function generateCode()
    {
        $this->code = generateCode(2, $this->id) . '/' . date("y") . "/HĐDA" . '-' . mb_strtoupper($this->code_input,
                "UTF-8");
        $this->save();
    }

    public static function searchByFilter($request)
    {
        $query = ProjectContract::query()
            ->select('*', 'approved_time as approved_date')
            ->with([
                'customer',
                'employee_create',
                'approver' => withInfo(),
            ]);

        $logged_user = Auth::user();
        $request_type = $request->type;
        $contract_type = $request->get('contract_type', self::TYPE_PROJECT);
        $query->where('contract_type', $contract_type);
        if ($request_type == 'approve') {
            $query->whereIn('status', [1, 2, 6, 7, 8, 9])->where('approver_id', $logged_user->id);
        } elseif ($request_type == 'approved') {
            $query->whereIn('status', [1, 6, 7, 8, 9])->where('approver_id', $logged_user->id);
        } elseif ($request_type == 'rejected') {
            $query->where('status', 5)->where('approver_id', $logged_user->id);
        } elseif ($request_type == 'waiting') {
            $query->whereIn('status', [2, 7])->where('approver_id', $logged_user->id);
        } elseif ($request_type == 'department') {
            if ($logged_user->isRole('Trưởng phòng')) {
                $query->whereIn('created_by', $logged_user->department_members)->where('status', '!=',
                    3);
            }
        } elseif ($request_type == 'all') {
            if ($logged_user->can('Xem tất cả hợp đồng')) {
                if (!empty($request->company)) {
                    $query->whereHas('employee_create.info', function ($sql) use ($request) {
                        $sql->where('company_id', $request->company);
                    });
                }
            } else {
                if ($logged_user->can('Xem hợp đồng công ty')) {
                    $query->whereHas('employee_create.info', function ($sql) use ($logged_user) {
                        $sql->where('company_id', $logged_user->info->company_id);
                    });
                } else {
                    if ($logged_user->can('Xem hợp đồng phòng')) {
                        $department_ids = EmployeeManageDepartment::where('employee_id',
                            $logged_user->id)->pluck('department_id')->toArray();
                        $query->whereHas('employee_create.info', function ($sql) use ($department_ids) {
                            $sql->whereIn('department_id', $department_ids);
                        });
                    } else {
                        if ($logged_user->can('Xem hợp đồng bộ phận')) {
                            $part_ids = EmployeeManagePart::where('employee_id',
                                $logged_user->id)->pluck('part_id')->toArray();
                            $query->whereHas('employee_create.info', function ($sql) use ($part_ids) {
                                $sql->whereIn('part_id', $part_ids);
                            });
                        } else {
                            $query->where('created_by', $logged_user->id);
                        }
                    }
                }
            }

            $query->where('status', '!=', 3)->where('created_by', '!=', config('admin'));

            if (!empty($request->department)) {
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=',
                    'employee_infos.id')
                    ->where('department_id', $request->department)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $query->whereIn('created_by', $employee_ids);
            }

        } elseif ($request_type == 'declare-debt-beginning' || $request_type == 'create_bill') {
            $query->where('status', '!=', self::DANG_TAO)
                ->where('created_by', $logged_user->id);
        } else {
            if ($request_type == 'can_export') {
                $query->where('status', self::CO_HIEU_LUC)->where('created_by', $logged_user->id);
            } else {
                if ($request_type == 'create_bill_not_auth') {
                    $query->where('status', '<>', self::DANG_TAO);
                } else {
                    $query->where('created_by', $logged_user->id);
                }
            }
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->productName)) {
            $ids = ContractProduct::where('product_name', 'like',
                '%' . $request->productName . '%')->pluck('contract_id')->toArray();
            $query->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = ContractProduct::where('code', 'like',
                '%' . $request->productCode . '%')->pluck('contract_id')->toArray();
            $query->whereIn('id', array_unique($ids));
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->customer)) {
            $query->where('customer_id', $request->customer);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->approver_id)) {
            $query->where('approver_id', $request->approver_id);
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }


        return $query;
    }

    /**
     * @return void
     */
    public function copyPaymentInfoFromProjectQuotation()
    {
        $project_quotation = $this->project_quotation;
        $attributes = $project_quotation->attributesToArray();
        $fields = [
            // hàng hóa
            'total_cost',
            'total_extra_cost',
            'sale_invoice',
            'cost_after_sale',
            'cost_before_vat',
            'vat_cost',
            'cost_after_vat',
            // dịch vụ
            'total_other_cost',
            'total_other_cost_value_extra',
            'total_other_cost_value_discount',
            'total_other_cost_after_discount',
            'total_other_cost_before_vat',
            'total_other_cost_vat',
            'total_other_cost_after_vat',
            // vận chuyển
            'delivery_cost',
            'delivery_cost_extra',
            'delivery_cost_discount_percent',
            'delivery_cost_discount',
            'delivery_cost_after_discount',
            'delivery_vat_percent',
            'delivery_vat_cost',
            'delivery_cost_after_vat',
            // tổng hợp
            'total_cost_all',
            'total_extra_price',
            'total_discount_price',
            'total_cost_all_after_discount',
            'vat_extra_cost_percent',
            'vat_extra_cost',
            'commission_cost_percent',
            'commission_cost',
            'total_before_vat',
            'total_vat_cost',
            'payed_cost',
            'market_costs'
        ];
        foreach ($fields as $field) {
            if (isset($attributes[$field])) {
                $this->setAttribute($field, $attributes[$field]);
            }
        }
        $this->save();
    }

    /**
     * @return void
     */
    public function syncDataFromProjectQuotation()
    {
        $project_quotation = $this->project_quotation;
        $this->contract_type = $project_quotation->quotation_type == ProjectQuotation::TYPE_PROJECT ? self::TYPE_PROJECT : self::TYPE_FIRM;
        $this->save();

        $rate = 1 - ($this->sale_invoice / ($this->total_extra_cost + $this->total_cost)); // giảm giá / thành tiền hàng hóa sau gửi
        $this->syncTabsFromProjectQuotation($project_quotation->tabs, $rate);
        $this->syncGroupsFromProjectQuotation($project_quotation->groups, $rate);
        $this->syncCostsFromProjectQuotation($project_quotation->costs);
        $this->syncCostsFromProjectQuotation($project_quotation->revenue_costs);
    }

    /**
     * @param $tabs
     * @param $rate
     * @return void
     */
    public function syncTabsFromProjectQuotation($tabs, $rate)
    {
        foreach ($tabs as $tab) {
            $products = $tab->products;

            $tabAttributes = $tab->attributesToArray();
            $tabAttributes['parent_id'] = $this->id;
            unset($tabAttributes['id']);
            $pa_tab = ProjectContractTab::create($tabAttributes);
            foreach ($products as $product) {
                $p = $product->attributesToArray();
                $p['parent_id'] = $pa_tab->id;
                $p['project_contract_id'] = $this->id;
                $p['allocated_price'] = $p['price_with_extra'] * $rate;
                unset($p['id']);

                $row = new ProjectContractTabProduct();
                $row->fill($p);
                $row->sale_max_percent = Product::getPriceByUnitAndType($row->product_id, $row->unit_id,
                    $this->price_type)->sale_max_percent;
                $row->save();
            }
        }
    }

    /**
     * @param $groups
     * @param $rate
     * @return void
     */
    public function syncGroupsFromProjectQuotation($groups, $rate)
    {
        foreach ($groups as $group) {
            $products = $group->products;

            $groupAttributes = $group->attributesToArray();
            $groupAttributes['parent_id'] = $this->id;
            unset($groupAttributes['id']);
            $pa_tab = ProjectContractGroup::create($groupAttributes);
            foreach ($products as $product) {
                $p = $product->attributesToArray();
                $p['parent_id'] = $pa_tab->id;
                $p['project_contract_id'] = $this->id;
                $p['allocated_price'] = $p['price_with_extra'] * $rate;
                unset($p['id']);
                $row = new ProjectContractGroupProduct();
                $row->fill($p);
                $row->sale_max_percent = Product::getPriceByUnitAndType($row->product_id, $row->unit_id,
                    $this->price_type)->sale_max_percent;
                $row->save();
            }
        }
    }

    /**
     * @param $costs
     * @return void
     */
    public function syncCostsFromProjectQuotation($costs)
    {
        $employee = Auth::user()->info;
        $company_id = $employee->company_id;
        foreach ($costs as $cost) {
            $cost = $cost->attributesToArray();
            $cost['project_contract_id'] = $this->id;
            unset($cost['id']);
            $row = new ProjectContractCost();
            $row->fill($cost);
            $company_cost = CompanyCost::query()->where([
                'cost_id' => $cost['cost_id'],
                'company_id' => $company_id
            ])->first();
            $row->discount = $company_cost ? $company_cost->discount : 0;
            $cost_obj = Cost::where('id', $cost['cost_id'])->firstOrFail();
            $row->sale_max_percent = $cost_obj->sale_max_percent;
            $row->coefficient_cost_price = $cost_obj->rate_value_capital;
            $row->total_price = $row->price + $row->value_extra - $row->value_discount;
            $row->save();
        }
    }

    /**
     * @param $payments
     * @return void
     */
    public function syncPayments($payments)
    {
        ProjectContractProcessPayment::where('project_contract_id', $this->id)->delete();
        if ($payments) {
            foreach ($payments as $payment) {
                $item = new ProjectContractProcessPayment();
                $item->fill($payment);
                $item->project_contract_id = $this->id;
                $item->save();
            }
        }
    }

    /**
     * @param $id
     * @return mixed
     */
    public static function getDataForShow($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'company_account.currency',
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products']);
                        }
                    ]);
                },
                'groups' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products']);
                        }
                    ]);
                },
                'payments',
                'costs',
                'revenue_costs',
                'bank_province' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'identity_card_place_province' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'project_quotation',
                'project_quotation.project_analysis',
                'valid_attachments',
                'employee_create.info'
            ])
            ->first();

        $data = $contract->toArray();
        $data['project_quotation']['market_costs'] = $data['project_quotation']['market_costs'] ? json_decode($data['project_quotation']['market_costs']) : null;
        $data['project_quotation']['total_market_costs'] = $data['project_quotation']['commission_cost'];
        $data['project_quotation']['total_market_costs_percent'] = $data['project_quotation']['commission_cost_percent'];
        return $data;
    }

    /**
     * @param $id
     * @return array
     */
    public static function getDataForEdit($id)
    {
        $quotation = self::where('id', $id)
            ->with([
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products']);
                        }
                    ]);
                },
                'groups' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products']);
                        }
                    ]);
                },
                'costs',
                'revenue_costs',
                'payments',
                'approver' => function ($q) {
                    $q->with([
                        'info' => function ($query) {
                            $query->select(['fullname', 'id']);
                        }
                    ])
                        ->with([
                            'roles' => function ($query) {
                                $query->select(['id', 'display_name'])->where('company_id',
                                    Auth::user()->info->company_id);
                            }
                        ]);
                },
                'customer' => function ($q) {
                    $q->with([
                        'deputies' => function ($query) {
                            $query->select(['name', 'role', 'id', 'customer_id']);
                        }
                    ]);
                }
            ])
            ->first();

        return $quotation->toArray();
    }

    /**
     * @throws \Exception
     */
    public function removeFromDB()
    {
        $id = $this->id;
        ProjectContractCost::where('project_contract_id', $id)->delete();
        ProjectContractProcessPayment::where('project_contract_id', $id)->delete();
        ProjectContractTabProduct::where('project_contract_id', $id)->delete();
        ProjectContractTab::where('parent_id', $id)->delete();
        ProjectContractGroupProduct::where('project_contract_id', $id)->delete();
        ProjectContractGroup::where('parent_id', $id)->delete();
        $this->delete();
    }

    /**
     * @param $object
     * @param $type
     * @return array
     */
    public function getPrintDataAttribute($value)
    {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
        $result['KHACH_HANG'] = $this->customer_name;
        $result['DIA_CHI_KHACH_HANG'] = $this->customer_address;
        $result['DIEN_THOAI_KHACH_HANG'] = createHolder($this->customer_mobile, 40);
        $result['FAX_KHACH_HANG'] = createHolder($this->customer_fax, 40, " ");
        $result['STK_KHACH_HANG'] = $this->account_number . ($this->bank_name ? ' tại ' . $this->bank_name . ($this->bank_branch ? ' - Chi nhánh ' . $this->bank_branch : '') : '');
        $result['TK_KH'] = $this->account_number;
        $result['TEN_TK_KH'] = $this->account_name;
        $result['NGAN_HANG_KH'] = $this->bank_name;
        $result['MST_KHACH_HANG'] = $this->identity_card_number;
        $result['CMND_KHACH_HANG'] = $this->identity_card_number;
        $result['NGAY_CAP_CMND'] = $this->identity_card_date ? createHolder(Carbon::parse($this->identity_card_date)->format('d/m/Y'),
            40) : '';
        $result['NOI_CAP_CMND'] = $this->identity_card_place_province ? $this->identity_card_place_province->name : '';
        $result['NGUOI_DAI_DIEN'] = createHolder($this->deputy_name, 40);
        $result['CHUC_VU_NGUOI_DAI_DIEN'] = $this->deputy_role;
        $result['NGUOI_THEO_DOI_BEN_A'] = $this->customer_contact_name;
        $result['NVKD'] = createHolder($this->employee_create->fullname, 40);

        $company_info = $this->employee_create->info->company;
        $result['TEN_CONG_TY'] = $company_info->name;
        $result['DIA_CHI_CONG_TY'] = $company_info->address;
        $result['SDT_CONG_TY'] = $company_info->phone;
        $result['MST_CONG_TY'] = $company_info->tax_code;
        $result['STK_CONG_TY'] = $this->company_account_number . ' tại ngân hàng' . str_replace(['NGÂN HÀNG', 'NH'], '',
                $this->company_bank_name) . ' - Chi nhánh ' . ($this->company_bank_branch);

        $result['NGUOI_DAI_DIEN_CONG_TY'] = createHolder(mb_strtoupper($this->approver->fullname, "UTF-8"), 40,
            '<w:t xml:space="preserve"> </w:t>');
        $result['CHUC_VU_NGUOI_DAI_DIEN_CONG_TY'] = $this->approver_role;
        $result['CHI_TIET_HOP_DONG'] = $this->product_group_tab;
        $result['DIA_CHI_GIAO_HANG'] = $this->customer_address;
        $result['THANH_TOAN'] = $this->payment_print;
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng';
        return $result;
    }

    /**
     * @param $value
     * @return array
     */
    public function getPrintProductData($template_type)
    {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
//        $result['CHI_TIET'] = $with_price ? $this->getProductTableForExtraContentWithPrice($vat_percent) : $this->getProductTableForExtraContent($vat_percent);
        app()->request->merge(['extend' => 1]);
        $result['CHI_TIET'] = $template_type == 1 ? $this->project_quotation->product_table_extra_content_by_group : $this->project_quotation->product_table_extra_content_by_group2;
        return $result;
    }

    /**
     * @param $value
     * @return array
     */
    public function getPrintOtherData($vat_percent)
    {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
        $result['CHI_TIET'] = $this->getCostTab($vat_percent);
        return $result;
    }

    /**
     * @param $value
     * @return string
     */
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

    /**
     * @return string
     */
    public function getProductGroupTabAttribute()
    {
        $groups = $this->groups;

        $result = '';
        $data = '';
        $indexD = 1;
        foreach ($groups as $group) {
            $products = $group->products;
            foreach ($products as $indexP => $product) {
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($indexD) . '</td>';
                $data = $data . '<td>' . $product->product_name . '</td>';
                $data = $data . '<td>' . $product->code . '</td>';
                $data = $data . '<td>' . $product->unit_name . '</td>';
                $data = $data . '<td>' . $product->guarantee_data . '</td>';
                $data = $data . '<td>' . formatCurrency($product->qty) . '</td>';
                $data = $data . '<td>' . formatCurrency($product->price_with_extra) . '</td>';
                $data = $data . '<td>' . formatCurrency($product->cost_after_extra) . '</td>';
                $data = $data . '</tr>';
                $indexD = $indexD + 1;
            }
        }
        $footer = '';
        $footer = $footer . '<tr>
            <td colspan="7" style="text-align: right"><b>Thành tiền trước VAT</b></td>
            <td colspan="2" style="text-align: right">' . formatCurrency($this->cost_before_vat) . '</td>
        </tr>
        <tr>
            <td colspan="7" style="text-align: right"><b>VAT</b></td>
            <td colspan="2" style="text-align: right">' . formatCurrency($this->vat_cost) . '</td>
        </tr>
        <tr>
            <td colspan="7" style="text-align: right"><b>Thành tiền sau thuế</b></td>
            <td colspan="2" style="text-align: right">' . formatCurrency($this->payed_cost) . '</td>
        </tr>';
        $result = $result . '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên</b></td>
                    <td style="text-align: center"><b>Mã</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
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

    /**
     * @return string
     */
    public function getProductTableForExtraContent($vat_percent)
    {
        $tab = $this->tabs()->where('vat_percent', $vat_percent)->first();
        $result = '';
        if ($tab) {
            $data = '<div style="margin:10px 0; font-size:24px"><b>VAT ' . ($tab->vat_percent) . '%</b></div>';
            $products = $tab->products;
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
                $data = $data . '<td style="vertical-align: top; text-align: center">';
                $data = $data . ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
                if ($product->product_galleries) {
                    $galleries = json_decode($product->product_galleries);
                    foreach ($galleries as $img) {
                        $data = $data . '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                    }
                }
                $data = $data . '</td>';
                $data = $data . '</tr>';
            }
            $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
                . $data .
                '</tbody>
        </table>';
            return $result;
        }
        return $result;
    }

    /**
     * @return string
     */
    public function getProductTableForExtraContentWithPrice($vat_percent)
    {
        $tab = $this->tabs()->where('vat_percent', $vat_percent)->first();
        $result = '';
        if ($tab) {
            $data = '<div style="margin:10px 0; font-size:24px"><b>VAT ' . ($tab->vat_percent) . '%</b></div>';
            $products = $tab->products;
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
                $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->qty) . '</td>';
                $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->price) . '</td>';
                $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->price * $product->qty) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: center">';
                $data = $data . ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
                if ($product->product_galleries) {
                    $galleries = json_decode($product->product_galleries);
                    foreach ($galleries as $img) {
                        $data = $data . '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                    }
                }
                $data = $data . '</td>';
                $data = $data . '</tr>';
            }
            $result = '<table style="">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
                . $data .
                '</tbody>
        </table>';
            return $result;
        }
        return $result;
    }

    /**
     *
     */
    public function getCostTab($vat_percent)
    {
        $costs = $this->costs()->where('discount', $vat_percent)->get();
        $result = '';
        if ($costs) {
            $cost_before_vat = 0;
            $vat_cost = 0;
            $cost_after_vat = 0;
            $data = '<div style="margin:10px 0; font-size:24px"><b>VAT ' . ($vat_percent) . '%</b></div>';
            foreach ($costs as $indexP => $cost) {
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($indexP + 1) . '</td>';
                $data = $data . '<td>' . $cost->name . '</td>';
                $data = $data . '<td style="text-align: right">' . formatCurrency($cost->value_discount) . '</td>';
                $data = $data . '<td style="text-align: right">' . formatCurrency($cost->value_before_vat) . '</td>';
                $data = $data . '</tr>';
                $cost_before_vat += $cost->value_before_vat;
                $vat_cost += $cost->vat_cost;
                $cost_after_vat += $cost->value;
            }
            $footer = '';
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: right"><b>Thành tiền trước VAT</b></td>
                <td style="text-align: right">' . formatCurrency($cost_before_vat) . '</td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right"><b>VAT(' . formatCurrency($vat_percent) . '%)</b></td>
                <td style="text-align: right">' . formatCurrency($vat_cost) . '</td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right"><b>Thành tiền sau thuế</b></td>
                <td style="text-align: right">' . formatCurrency($cost_after_vat) . '</td>
            </tr>';
            $result = $result . '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Chi phí</b></td>
                        <td style="text-align: center"><b>Giảm giá</b></td>
                        <td style="text-align: center"><b>Thành tiền</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $data . $footer .
                '</tbody>
            </table>';
        }
        return $result;
    }

    public function getDataForWarehouseExport($tab_id)
    {
        $products = ProjectContractTabProduct::query()
            ->select([
                'id',
                'id as project_contract_tab_product_id',
                'project_contract_id',
                'product_name',
                'model_name',
                'qty',
                'qty as contract_qty',
                'brand_id',
                'unit_id',
                'unit_name',
                'code',
                'avatar',
                'product_id',
                'price',
                'total_cost as total_amount',
                'exported_qty',
                'allocated_price',
                'extra_cost',
                'price_with_extra'
            ])
            ->with(['brand'])
            ->where('project_contract_id', $this->id)
            ->where('parent_id', $tab_id)
            ->get();
        foreach ($products as $p) {
            $p->extra_price = $p->price_with_extra - $p->price;
            $p->exporting_qty = $p->exporting_qty;
            $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
            $p->qty = $p->qty - $p->exported_qty - $p->exporting_qty;
        }

        return $this->formatWarehouseExportData($products);
    }

    /**
     * @return array
     */
    public function getDataForWarehousePrepickAttribute()
    {
        $all_products = ProjectContractGroupProduct::select(['*', 'qty as contract_qty'])
            ->where('project_contract_id', $this->id)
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
            } else {
                array_push($products, $p);
            }
        }
        return $this->formatWarehouseExportData($products);
    }

    function formatWarehouseExportData($products)
    {
        return [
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
                'customer' => [
                    'code' => $this->customer->code
                ],
                'tabs' => $this->tabs
            ],
            'products' => $products
        ];
    }

    public function getDataForBorrowSell($tab_id)
    {
        $products = ProjectContractTabProduct::query()
            ->select([
                'id',
                'id as project_contract_tab_product_id',
                'project_contract_id',
                'product_name',
                'model_name',
                'qty as quantity',
                'brand_id',
                'unit_id',
                'unit_name',
                'code',
                'avatar',
                'product_id',
                'price',
                'total_cost as total_amount',
                'exported_qty',
                'allocated_price',
                'extra_cost',
                'extra_cost as extra_price'
            ])
            ->where('project_contract_id', $this->id)
            ->where('parent_id', $tab_id)
            ->get();
        foreach ($products as $p) {
            $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
        }
        $support_accounting = $this->support_accounting->toArray();
        $this->customer;
        $this->tabs;
        foreach ($this->tabs as $tab) {
            if ($tab->id == $tab_id) {
                $this->vat_percent = $tab->vat_percent;
                $this->sale_invoice = $tab->sale_invoice;
                $this->cost_after_commission = $tab->cost_after_extra;
                $this->sale_invoice_percent = round($tab->sale_invoice / $tab->cost_after_extra * 100, 2);
            }
        }
        $contract = $this->toArray();
        $contract['products'] = $products->toArray();
        $contract['support_accounting'] = $support_accounting;
        return $contract;
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('projectContracts.show',
                $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public function getLink($id, $code)
    {
        return '<a href="' . route('projectContracts.show', $id) . '" title="Xem" target="_blank">' . $code . '</a>';
    }


    /**
     * @param $type
     * @return array|void
     */
    public function getDataForBillPaymentRequest($type, $work_id)
    {
        $message = '';
        if ($type == BillPaymentRequest::CHI_HOA_HONG_KHACH_HANG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(3351, $this->id, self::class,
                $this->customer_id, null, $work_id);
//            if (!$status) {
//                $message = 'Hợp đồng không có hoa hồng phải trả khách hàng';
//            }
            return [true, '', $result];
        }

        if ($type == BillPaymentRequest::CHI_TRA_LAI_KHACH_HANG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(1311, $this->id, self::class,
                $this->customer_id);
            if (!$status) {
                $message = 'Hợp đồng không có nợ phải trả khách hàng!';
            }
            return [$status, $message, $result];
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
     * @return mixed
     */
    public function getCostAfterCommissionAttribute()
    {
        return $this->total_extra_cost + $this->total_cost;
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
     * @return void
     */
    public function markSettlementContract()
    {
        $this->status = self::DA_QUYET_TOAN;
        $this->save();
    }

    /**
     * @return void
     */
    public function markSettlementingContract()
    {
        $this->status = self::DANG_QUYET_TOAN;
        $this->save();
    }

    /**
     * @param $id
     * @return mixed
     */
    public static function getDataForServiceExport($id)
    {
        $contract = self::where('id', $id)
            ->with([
                'customer' => function ($q) {
                    $q->with([
                        'deputies' => function ($query) {
                            $query->select(['name', 'role', 'id', 'customer_id']);
                        }
                    ]);
                },
                'costs.cost',
                'revenue_costs.cost'
            ])
            ->first();
        $costs = [];
        foreach ($contract->costs as $c) {
            if (!$c->cost->status) {
                continue;
            }
            $costs[] = $c;
        }

        $result = $contract->toArray();
        $result['costs'] = $costs;
        return $result;
    }
}
