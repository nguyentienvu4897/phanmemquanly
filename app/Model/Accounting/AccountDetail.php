<?php

namespace App\Model\Accounting;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\FilterDepartmentHelper;
use App\Http\Requests\Accounting\BuyDebtBeginningRequest;
use App\Model\Common\Company;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\OtherDeliveryTrip;
use App\Model\Common\Part;
use App\Model\Contract\BuyDebtContractBeginning;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use App\Model\IncomeExpenditure\BillProfit;
use App\Model\Order\BuyContract2;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirm;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Sale\BuyServiceAccounting;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\LiquidationContract;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceAccountingCost;
use App\Model\Sale\ServiceAccountingItem;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\Supplier;
use App\Model\Sale\SupportAccounting;
use App\Model\Sale\SupportAccountingDepartment;
use App\Model\Sale\SupportAccountingEmployee;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\DeliveryTrip;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ImportModel;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImport;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use App\Product;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $supplier_id
 * @property int $account_id
 * @property int $product_id
 * @property int $customer_id
 * @property int $employee_id
 * @property float $money_value
 * @property float $money_value_exchange
 * @property int $type
 * @property int $currency_id
 * @property float $exchange_rate
 * @property int $invoiceable_id
 * @property string $invoiceable_type
 * @property int $contractable_id
 * @property string $contractable_type
 */
class AccountDetail extends BaseModel
{
    protected $fillable = [
        'supplier_id',
        'account_id',
        'product_id',
        'customer_id',
        'employee_id',
        'contract_id',
        'money_value',
        'money_value_exchange',
        'type',
        'currency_id',
        'exchange_rate',
        'invoiceable_id',
        'invoiceable_type',
        'contractable_id',
        'contractable_type',
        'service_accounting_item_id',
        'service_accounting_cost_id',
        'billable_id',
        'billable_type',
        'obj_department_id',
        'obj_company_id',
        'obj_part_id',
        'work_id',
        'group',
        'cost_debt_id',
        'accounting_note',
        'account_from_number',
        'employee_company_id',
        'employee_department_id',
        'employee_part_id',
        'contract_created_by',
        'created_at',
        'updated_at',
        'service_name',
    ];

    const TYPE_DEPT = 1;
    const TYPE_HAS = 2;

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $account = Account::query()->find($model->account_id);
            $model->identify_number = $account->identify_number;
            if ($model->contractable) {
                $employee_create = $model->contractable->employee_create;
            } else {
                $employee_create = $model->invoiceable->employee_create;
            }
            $info = $employee_create->info;
            $model->company_id = $info->company_id;
            $model->department_id = $info->department_id;
            $model->part_id = $info->part_id;
            $model->created_by = $employee_create->id;
            if ($model->supplier_id) {
                $model->customer_id = $model->supplier_id;
            }
            $invoiceable_type = $model->invoiceable_type;
            $invoiceable = $model->invoiceable;
            if (in_array($invoiceable_type, [ProductExport::class, ProductImport::class, LiquidationRecord::class])) {
                $invoiceable_date_accounting = $invoiceable ? $invoiceable->approved_time : null;
            } elseif ($invoiceable_type == ServiceAccounting::class) {
                $invoiceable_date_accounting = $invoiceable->approved_at;
            } elseif (in_array($invoiceable_type, [DeclareDebtBeginning::class, DeclareDebtSupplierBeginning::class])) {
                $invoiceable_date_accounting = $invoiceable->debt_calculation_date;
            } elseif (in_array($invoiceable_type, [BillIncomeReport::class, BillIncome::class, BillAdjustDept::class,
                BillCommissionSettlementQuarter::class, BillCommissionSettlementMonth::class, BillPaymentAuthorization::class, BillPayment::class, BillProfit::class, ClosingEntry::class,
                SettlementContract::class, DeliveryTrip::class])) {
                $invoiceable_date_accounting = $invoiceable->date_accounting;
            } elseif ($invoiceable_type == BorrowSell::class) {
                $invoiceable_date_accounting = $invoiceable->created_at;
            } else {
                $invoiceable_date_accounting = $invoiceable ? $invoiceable->updated_at : null;
            }
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $invoiceable_date_accounting)) {
                $invoiceable_date_accounting = Carbon::createFromFormat('d/m/Y', $invoiceable_date_accounting)->format('Y-m-d');
            }
            $model->invoiceable_date_accounting = $invoiceable_date_accounting;
            $model->invoiceable_code = $invoiceable ? $invoiceable->code : null;
            if ($invoiceable_type == DeliveryTrip::class) {
                $model->invoiceable_code = $invoiceable ? $invoiceable->name : null;
            }

            $model->billable_id = $model->billable_id ?: null;
            $model->billable_type = $model->billable_type ?: null;

            $contractable_type = $model->contractable_type;
            $contractable = $model->contractable;
            $model->contractable_code = $contractable ? $contractable->code : null;
            if ($contractable_type == FirmContract::class) {
                $model->contract_type = $contractable ? $contractable->type : null;
            }

            $model->money_value_exchange = round($model->money_value_exchange);
            $model->contract_created_by = $contractable->created_by ?? null;
            $model->contract_customer_id = $contractable->customer_id ?? null;

            $invoiceable = $model->invoiceable ?? null;
            if ($invoiceable) {
                if ($model->invoiceable_type == BillPayment::class || $model->invoiceable_type == BillPaymentAuthorization::class) {
                    $type = $invoiceable->bill_payment_request->type ?? null;
                } else if ($model->invoiceable_type == BillIncome::class) {
                    $type = $invoiceable->bill_income_request->type ?? null;
                } else if ($model->invoiceable_type == BillIncomeReport::class) {
                    $type = $invoiceable->type ?? null;
                }
                $model->invoice_type  = $type ?? null;
            }

            if ($model->employee_id) {
                $employee_info = $model->obj_employee->info;
                if (!$model->employee_department_id) {
                    $model->employee_department_id = $employee_info->department_id ?? null;
                }
                if (!$model->employee_company_id) {
                    $model->employee_company_id = $employee_info->company_id ?? null;
                }
                if (!$model->employee_part_id) {
                    $model->employee_part_id = $employee_info->part_id ?? null;
                }
            }

            $model->save();
        });
    }

    public function contract_employee_create()
    {
        return $this->belongsTo(Employee::class, 'contract_created_by', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function employee_created()
    {
        return $this->belongsTo(Employee::class, 'created_by', 'id');
    }

    public function obj_employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function obj_employee_department()
    {
        return $this->belongsTo(Department::class, 'employee_department_id', 'id');
    }

    /**
     * @return MorphTo
     */
    public function invoiceable()
    {
        return $this->morphTo()->orderBy('created_at');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    /**
     * @return BelongsToMany
     */
    public function refs()
    {
        return $this->belongsToMany(Account::class, 'account_detail_refs', 'account_detail_id', 'account_ref_id')->distinct('account_ref_id');
    }

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    /**
     * @return MorphTo
     */
    public function billable()
    {
        return $this->morphTo();
    }

    public function obj_company ()
    {
        return $this->belongsTo(Company::class, 'obj_company_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');

    }

    public function obj_department ()
    {
        return $this->belongsTo(Department::class, 'obj_department_id', 'id');
    }

    public function obj_part()
    {
        return $this->belongsTo(Part::class, 'obj_part_id', 'id');
    }

    public function work ()
    {
        return $this->belongsTo(Work::class, 'work_id', 'id');
    }

    public function service_accounting_item ()
    {
        return $this->belongsTo(ServiceAccountingItem::class, 'service_accounting_item_id', 'id');
    }

    public function service_accounting_cost ()
    {
        return $this->belongsTo(ServiceAccountingCost::class, 'service_accounting_cost_id', 'id');
    }

    public function cost_debt ()
    {
        return $this->belongsTo(CostDebt::class, 'cost_debt_id', 'id');
    }

    protected $dates = ['created_at', 'updated_at', 'invoiceable_date_accounting'];

    public static function getInvoiceableTypeForSelect()
    {
        return [
            [
               'id' => ProductExport::class.'-'.ExportModel::XUAT_HANG_THUONG,
               'name' => 'Phiếu xuất hàng - Xuất bán'
            ],
            [
                'id' => ProductExport::class.'-'.ExportModel::XUAT_HANG_KM,
                'name' => 'Phiếu xuất hàng - Xuất khuyến mại'
            ],
            [
                'id' => ProductExport::class.'-'.ExportModel::XUAT_MUON,
                'name' => 'Phiếu xuất hàng - Xuất mượn'
            ],
            [
                'id' => ProductExport::class.'-'.ExportModel::XUAT_TRA_NCC,
                'name' => 'Phiếu xuất hàng - Xuất trả nhà cung cấp'
            ],
            [
                'id' => ProductExport::class.'-'.ExportModel::XUAT_BAN_DICH_VU,
                'name' => 'Phiếu xuất hàng - Xuất bán (HĐDV)'
            ],
            [
                'id' => BorrowSell::class,
                'name' => 'Phiếu xuất bán hàng mượn'
            ],
            [
                'id' => ProductImport::class.'-'.ImportModel::MUA_HANG_TRONG_NUOC,
                'name' => 'Phiếu nhập hàng - Mua hàng ngoài'
            ],
            [
                'id' => ProductImport::class.'-'.ImportModel::MUA_HANG_TRONG_NUOC_MOI,
                'name' => 'Phiếu nhập hàng - Mua hàng trong nước'
            ],
            [
                'id' => ProductImport::class.'-'.ImportModel::MUA_HANG_NUOC_NGOAI_MOI,
                'name' => 'Phiếu nhập hàng - Mua hàng nước ngoài (mới)'
            ],
            [
                'id' => ProductImport::class.'-'.ImportModel::BAN_TRA_LAI,
                'name' => 'Phiếu nhập hàng - Bán trả lại'
            ],
            [
                'id' => ProductImport::class.'-'.ImportModel::NHAP_BAN_MUON_TRA_LAI,
                'name' => 'Phiếu nhập hàng - Bán (khi mượn) trả lại'
            ],
            [
                'id' => BillIncome::class,
                'name' => 'Phiếu thu'
            ],
            [
                'id' => BillPayment::class,
                'name' => 'Phiếu chi'
            ],
            [
                'id' => BillPaymentAuthorization::class,
                'name' => 'Phiếu ủy nhiệm chi'
            ],
            [
                'id' => BillIncomeReport::class,
                'name' => 'Phiếu báo có'
            ],
            [
                'id' => BillAdjustDept::class,
                'name' => 'Phiếu kế toán'
            ],
        ];
    }

    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request, $permissions = [])
    {
        $user = Auth::user();
        $query = AccountDetail::query()
            ->with([
                'account',
                'customer',
                'employee',
                'product',
                'refs',
                'invoiceable',
                'contractable.employee_create.info.company',
                'contractable.employee_create.info.department',
                'currency',
                'supplier'
            ]);

        if ($request->request_type == 'balance') {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->addSelect(['*',
                DB::raw("SUM(CASE WHEN type = 1 AND date(invoiceable_date_accounting) < '$date_from' THEN money_value ELSE 0 END) as debt_begin"),
                DB::raw("SUM(CASE WHEN type = 1 AND date(invoiceable_date_accounting) < '$date_from' THEN money_value_exchange ELSE 0 END) as debt_begin_exchange"),
                DB::raw("SUM(CASE WHEN type = 2 AND date(invoiceable_date_accounting) < '$date_from' THEN money_value ELSE 0 END) as has_begin"),
                DB::raw("SUM(CASE WHEN type = 2 AND date(invoiceable_date_accounting) < '$date_from' THEN money_value_exchange ELSE 0 END) as has_begin_exchange"),
                DB::raw("SUM(CASE WHEN type = 1 AND date(invoiceable_date_accounting) >= '$date_from' THEN money_value ELSE 0 END) as debt_in"),
                DB::raw("SUM(CASE WHEN type = 1 AND date(invoiceable_date_accounting) >= '$date_from' THEN money_value_exchange ELSE 0 END) as debt_in_exchange"),
                DB::raw("SUM(CASE WHEN type = 2 AND date(invoiceable_date_accounting) >= '$date_from' THEN money_value ELSE 0 END) as has_in"),
                DB::raw("SUM(CASE WHEN type = 2 AND date(invoiceable_date_accounting) >= '$date_from' THEN money_value_exchange ELSE 0 END) as has_in_exchange"),
            ]);

            $query->whereNotNull('customer_id')
                ->groupBy('customer_id', 'currency_id');

        } else {
            if ($request->date_from) {
                $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
                $query->whereDate('invoiceable_date_accounting', '>=', $date_from);
            }
        }

        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query->where('company_id', $user->info->company_id);
        }

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('contract_created_by', $request->employee_id);
        }

        if ($request->account_id) {
            $account = Account::query()->where('id', $request->account_id)->first();
            $account_child = Account::query()->where('identify_number_parent', $account->identify_number)->pluck('id')->toArray();
            $accounts_search = array_merge($account_child, [$account->id]);
            $query->whereIn('account_id', $accounts_search);
        }

        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->account_ref_id) {
            $query->whereHas('refs', function ($sql) use ($request) {
                $sql->where('account_ref_id', $request->account_ref_id);
            });
        }

        if ($request->contract_id) {
            $query->where('contract_id', $request->contract_id);
        }

        if ($request->invoice) {
            $query->where('invoiceable_code', 'like', "%$request->invoice%");
        }

        if ($request->money_from) {
            $query->where('money_value_exchange', '>=', $request->money_from);
        }

        if ($request->money_to) {
            $query->where('money_value_exchange', '<=', $request->money_to);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->whereDate('invoiceable_date_accounting', '<=', $date_to);
        }
        if ($request->currency_id) {
            if ($request->currency_id != 'Currency') {
                $query->where('currency_id', $request->currency_id);
            } else {
                $query->where('currency_id', '!=', 1);
            }
        }


        if ($request->contract_code) {
            $query->where('contractable_code', $request->contract_code);
        }

        if (empty($request->get('order'))) {
            $query->orderBy(DB::raw('DATE(invoiceable_date_accounting)'))
                ->orderBy('created_at');
        }

        return $query->get();
    }

    public static function searchByFilterData($request, $permissions = [], $request_type = '')
    {
        $user = auth()->user();
        $query = AccountDetail::query()
            ->with([
                'account',
                'customer',
                'obj_employee.info',
                'obj_employee_department',
                'product',
                'refs',
                'invoiceable',
                'contractable.employee_create.info.company',
                'contractable.employee_create.info.department',
                'currency',
                'supplier',
                'work',
                'cost_debt'
            ]);

        if ($request_type == 'balance-employee') {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->addSelect(['*',
                DB::raw("SUM(CASE WHEN type = 1 AND date(invoiceable_date_accounting) < '$date_from' THEN money_value ELSE 0 END) as debt_begin"),
                DB::raw("SUM(CASE WHEN type = 1 AND date(invoiceable_date_accounting) < '$date_from' THEN money_value_exchange ELSE 0 END) as debt_begin_exchange"),
                DB::raw("SUM(CASE WHEN type = 2 AND date(invoiceable_date_accounting) < '$date_from' THEN money_value ELSE 0 END) as has_begin"),
                DB::raw("SUM(CASE WHEN type = 2 AND date(invoiceable_date_accounting) < '$date_from' THEN money_value_exchange ELSE 0 END) as has_begin_exchange"),
                DB::raw("SUM(CASE WHEN type = 1 AND date(invoiceable_date_accounting) >= '$date_from' THEN money_value ELSE 0 END) as debt_in"),
                DB::raw("SUM(CASE WHEN type = 1 AND date(invoiceable_date_accounting) >= '$date_from' THEN money_value_exchange ELSE 0 END) as debt_in_exchange"),
                DB::raw("SUM(CASE WHEN type = 2 AND date(invoiceable_date_accounting) >= '$date_from' THEN money_value ELSE 0 END) as has_in"),
                DB::raw("SUM(CASE WHEN type = 2 AND date(invoiceable_date_accounting) >= '$date_from' THEN money_value_exchange ELSE 0 END) as has_in_exchange"),
            ]);

            $query->whereNotNull('employee_id')
                ->groupBy('employee_id', 'currency_id');
        }

        if ($request_type == 'debt-employee' || $request_type == 'balance-employee') {
            if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
            } else if (isset($permissions['is_company']) && $permissions['is_company']) {
                $query->where('employee_company_id', $user->info->company_id);
            }
            $query->whereNotNull('employee_id');
        } else {
            if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
            } else if (isset($permissions['is_company']) && $permissions['is_company']) {
                $query->where('company_id', $user->info->company_id);
            }
        }

        if ($request->date_from && $request_type != 'balance-employee') {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
            $query->where('invoiceable_date_accounting', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23:59:59');
            $query->where('invoiceable_date_accounting', '<=', $date_to);
        }

        self::filterAccountDetail($request, $query, $request_type);

        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        if (empty($request->get('order'))) {
            $query->orderBy(DB::raw('DATE(invoiceable_date_accounting)'))
                ->orderBy('created_at');
        }

        return $query->get();
    }

    public static function filterAccountDetail($request, $query, $request_type = '')
    {
        if ($request->money_from) {
            $query->where('money_value_exchange', '>=', $request->money_from);
        }

        if ($request->money_to) {
            $query->where('money_value_exchange', '<=', $request->money_to);
        }

        if ($request_type == 'debt-employee' || $request_type == 'balance-employee') {
            if ($request->company_id) {
                $query->where('employee_company_id', $request->company_id);
            }

            if ($request->department_id) {
                $query->where('employee_department_id', $request->department_id);
            }

            if ($request->part_id) {
                $query->where('employee_part_id', $request->part_id);
            }
        } else {
            if ($request->company_id) {
                $query->where('company_id', $request->company_id);
            }

            if ($request->department_id) {
                $query->where('department_id', $request->department_id);
            }

            if ($request->part_id) {
                $query->where('part_id', $request->part_id);
            }


        }


        if ($request->account_id) {
            $account = Account::query()->where('id', $request->account_id)->first();
            $account_child = Account::query()->where('identify_number_parent', $account->identify_number)->pluck('id')->toArray();
            $accounts_search = array_merge($account_child, [$account->id]);
            $query->whereIn('account_id', $accounts_search);
        }

        if ($request->account_ref_id) {
            $query->whereHas('refs', function ($sql) use ($request) {
                $sql->where('account_ref_id', $request->account_ref_id);
            });
        }

        if ($request->contract_id) {
            $query->where('contract_id', $request->contract_id);
        }

        if ($request->invoice) {
            $query->where('invoiceable_code', 'like', "%$request->invoice%");
        }

        if ($request->invoiceable_type) {
            $query->where('invoiceable_type',  $request->invoiceable_type);
        }

        if (count($request->invoiceable_types ?? []) > 0) {
            $type_product_export = [];
            $type_product_import = [];
            $invoiceable_types = [];
            foreach ($request->invoiceable_types as $invoiceable_type) {
                if ($invoiceable_type) {
                    if (str_contains($invoiceable_type, ProductExport::class)) {
                        $type = explode('-', $invoiceable_type);
                        array_push($invoiceable_types, ProductExport::class);
                        array_push($type_product_export, $type[1]);
                    } else if (str_contains($invoiceable_type, ProductImport::class)) {
                        $type = explode('-', $invoiceable_type);
                        array_push($invoiceable_types, ProductImport::class);
                        array_push($type_product_import, $type[1]);
                    } else {
                        array_push($invoiceable_types, $invoiceable_type);
                    }
                }

            }
            $query->whereHasMorph('invoiceable', [ProductExport::class, ProductImport::class, BillIncome::class, BillPayment::class, BillPaymentAuthorization::class, BillIncomeReport::class], function ($sql, $type) use ($type_product_export, $type_product_import) {
                if ($type == ProductExport::class && count($type_product_export) > 0) {
                    $sql->whereIn('type', $type_product_export);
                }
                if ($type == ProductImport::class && count($type_product_import) > 0) {
                    $sql->whereIn('type', $type_product_import);
                }
            });
            if (count($invoiceable_types) > 0) {
                $query->whereIn('invoiceable_type', $invoiceable_types);
            }
        }

        if ($request->type && is_numeric($request->type)) {
            $query->where('type', $request->type);
        }

        if ($request->currency_id) {
            if ($request->currency_id != 'Currency') {
                $query->where('currency_id', $request->currency_id);
            } else {
                $query->where('currency_id', '!=', 1);
            }
        }


        if ($request->contract_code) {
            if ($request_type == 'account_detail_book') {
                $query->where('contractable_code', 'like' ,"%$request->contract_code%");
            } else {
                $row = self::query()->where('contractable_code', 'like' , "%$request->contract_code%")->first();
                if ($row && $row->contractable_type == Contract::class) {
                    $contractable = $row->contractable;
                    $contract_ids = $contractable->addition_annexes()->pluck('id')->toArray();
                    $contract_ids[] = $contractable->id;
                    $query->whereIn('contractable_id', $contract_ids)->where('contractable_type', Contract::class);
                } else {
                    $query->where('contractable_code', 'like' , "%$request->contract_code%");
                }
            }
        }

        if ($request->note) {
            $query->whereHasMorph('invoiceable', [ProductExport::class, ProductImport::class, BillIncome::class, BillPaymentAuthorization::class, BillIncomeReport::class],function ($sql) use ($request) {
                $sql->where('note', 'like', "%$request->note%");
            });
        }

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->customer_contract_id) {
            $query->where('contract_customer_id', $request->customer_contract_id);
        }

        if ($request->work_id) {
            $query->where('work_id', $request->work_id);
        }

        if ($request->cost_debt_id) {
            $query->where('cost_debt_id', $request->cost_debt_id);
        }

        return $query;
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function mapDataBalanceDebt($data) {
        $data->map(function ($item) {
            if ($item->currency_id == 1) {
                $item->remain_debt_begin = $item->debt_begin - $item->has_begin;
                $item->remain_debt_begin_exchange = $item->debt_begin_exchange - $item->has_begin_exchange;
                $item->remain_has_begin_exchange = $item->has_begin_exchange - $item->debt_begin_exchange;
            }

            $item->debt = $item->debt_begin + $item->debt_in;
            $item->debt_exchange = $item->debt_begin_exchange + $item->debt_in_exchange;
            $item->has = $item->has_begin + $item->has_in;
            $item->has_exchange = $item->has_begin_exchange + $item->has_in_exchange;

            $item->remain_debt = $item->debt - $item->has;
            $item->remain_debt_exchange = $item->debt_exchange - $item->has_exchange;
            $item->remain_has_exchange = $item->has_exchange - $item->debt_exchange;

            return $item;
        });
        return $data;
    }

    /**
     * @param $data
     * @param $request
     * @return mixed
     */
    public static function filterMoneyBalance($data, $request)
    {
        if ($request->filter_money_by == 1) {
            $column = 'remain_debt_begin_exchange';
        } else if ($request->filter_money_by == 2) {
            $column = 'remain_has_begin_exchange';
        } else if ($request->filter_money_by == 3) {
            $column = 'debt_in_exchange';
        } else if ($request->filter_money_by == 4) {
            $column = 'has_in_exchange';
        } else if ($request->filter_money_by == 5) {
            $column = 'remain_debt_exchange';
        } else if ($request->filter_money_by == 6) {
            $column = 'remain_has_exchange';
        } else {
            $column = '';
        }
        if ($request->money_from) {
            if ($column) {
                $data = $data->filter(function ($item) use ($request, $column) {
                    return $item[$column] >= $request->money_from;
                });
            }
        }
        if ($request->money_to) {
            if ($column) {
                $data = $data->filter(function ($item) use ($request, $column) {
                    return $item[$column] <= $request->money_to;
                });
            }
        }

        return $data;
    }

    /**
     * @param $accounts
     * @param $number
     * @param $value
     * @param $type
     * @param array $ref
     * @param array $objects
     * @param string $note
     */
    public static function createDataSaveDept(&$accounts, $number, $value, $type, array $ref = [], array $objects = [], string $note = "")
    {
        $data = [
            'number' => $number,
            'value' => $value,
            'type' => $type,
            'ref' => $ref,
            'note' => $note
        ];
        foreach ($objects as $key => $obj) {
            if ($key == Customer::class) {
                $data['customer_id'] = $obj;
            }
            else if ($key == Employee::class) {
                $data['employee_id'] = $obj;
            }
            else if ($key == Product::class) {
                $data['product_id'] = $obj;
            }
            else if ($key == Supplier::class) {
                $data['supplier_id'] = $obj;
                $data['customer_id'] = $obj;
            }
            else if ($key == ServiceAccountingItem::class) {
                $data['service_accounting_item_id'] = $obj;
            }
            else if ($key == ServiceAccountingCost::class) {
                $data['service_accounting_cost_id'] = $obj;
            }
            else if ($key == BuyContract2::class) {
                $data['contractable_id'] = $obj;
                $data['contractable_type'] = BuyContract2::class;
            }

            else if ($key == 'contractable_id') {
                $data['contractable_id'] = $obj;
            }

            else if ($key == 'contractable_type') {
                $data['contractable_type'] = $obj;
            }

            else if ($key == ProductExport::class && $obj) {
                $data['billable_id'] = $obj;
                $data['billable_type'] = ProductExport::class;
            }

            else if ($key == BorrowSell::class && $obj) {
                $data['billable_id'] = $obj;
                $data['billable_type'] = BorrowSell::class;
            }

            else if ($key == Company::class) {
                $data['obj_company_id'] = $obj;
            }

            else if ($key == Department::class) {
                $data['obj_department_id'] = $obj;
            }

            else if ($key == Part::class) {
                $data['obj_part_id'] = $obj;
            }

            else if ($key == Work::class) {
                $data['work_id'] = $obj;
            }
            else if ($key == CostDebt::class) {
                $data['cost_debt_id'] = $obj;
            }

            else if ($key == 'group') {
                $data['group'] = $obj;
            } else {
                $data[$key] = $obj;
            }

        }
        $accounts[] = $data;
    }

    /**
     * @param $accounts
     * @param $invoiceable_id
     * @param $invoiceable_type
     * @param null $contractable_id
     * @param null $contractable_type
     * @param null $billable_id
     * @param null $billable_type
     * @param null $created_at
     * @return array
     */
    public static function saveAccountDetail(
        $accounts,
        $invoiceable_id,
        $invoiceable_type,
        $contractable_id = NULL,
        $contractable_type = NULL,
        $billable_id = NULL,
        $billable_type = NULL,
        $created_at = NULL
    ) {

        // luu hach toan
        foreach ($accounts as $account_detail) {
            $key_search_account = 'identify_number';
            $account = Account::query()->where($key_search_account, $account_detail['number'])->first();

            if (!$account) {
                return [false, 'Tài khoản ' . $account_detail['number'] . ' không có trong hệ thống!'];
            }

            if (intval($account_detail['value']) > 0) {
                $accountDetail = AccountDetail::create([
                    'customer_id' => $account_detail['customer_id'] ?? null,
                    'product_id' => $account_detail['product_id'] ?? null,
                    'employee_id' => $account_detail['employee_id'] ?? null,
                    'employee_company_id' => $account_detail['employee_company_id'] ?? null,
                    'employee_department_id' => $account_detail['employee_department_id'] ?? null,
                    'employee_part_id' => $account_detail['employee_part_id'] ?? null,
                    'supplier_id' => $account_detail['supplier_id'] ?? null,
                    'service_accounting_item_id' => $account_detail['service_accounting_item_id'] ?? null,
                    'service_accounting_cost_id' => $account_detail['service_accounting_cost_id'] ?? null,
                    'contract_id' => $contractable_id ?? null,
                    'account_id' => $account->id,
                    'type' => $account_detail['type'],
                    'money_value' => $account_detail['value'],
                    'money_value_exchange' => round($account_detail['value_exchange'] ?? $account_detail['value']) ,
                    'currency_id' => $account_detail['currency_id'] ?? 1,
                    'exchange_rate' => $account_detail['exchange_rate'] ?? 1,
                    'invoiceable_id' => $invoiceable_id,
                    'invoiceable_type' => $invoiceable_type,
                    'contractable_id' => $account_detail['contractable_id'] ?? ($contractable_id ?: NULL),
                    'contractable_type' => $account_detail['contractable_type'] ?? ($contractable_type ?: NULL),
                    'billable_id' => $account_detail['billable_id'] ?? ($billable_id ?: NULL),
                    'billable_type' => $account_detail['billable_type'] ?? ($billable_type ?: NULL),
                    'work_id' => $account_detail['work_id'] ?? null,
                    'cost_debt_id' => $account_detail['cost_debt_id'] ?? null,
                    'group' => $account_detail['group'] ?? null,
                    'obj_department_id' => $account_detail['obj_department_id'] ?? null,
                    'obj_company_id' => $account_detail['obj_company_id'] ?? null,
                    'obj_part_id' => $account_detail['obj_part_id'] ?? null,
                    'accounting_note' => $account_detail['note'] ?? null,
                    'account_from_number' => $account_detail['account_from_number'] ?? null,
                    'created_at' => $created_at ?? Carbon::now(),
                    'updated_at' => $created_at ?? Carbon::now(),
                    'service_name' => $account_detail['service_name'] ?? ''
                ]);

                foreach ($account_detail['ref'] as $ref_number) {
                    $account_ref = Account::query()->where($key_search_account, $ref_number)->first();
                    AccountDetailRef::create([
                        'account_detail_id' => $accountDetail->id,
                        'account_ref_id' => $account_ref->id
                    ]);
                }
            }
        }

        return [true, ''];
    }

    public static function getDeptAccount($number, $customer_id, $contractable_id, $contracble_type, $exportable_id = null, $exportable_type = null)
    {
        $account = Account::query()->where('identify_number', $number)->first();
        $query = AccountDetail::query()->select([
            DB::raw('SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as dept_1311'),
            DB::raw('SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as has_1311')
        ])
            ->where('customer_id', $customer_id)
            ->where('contractable_id', $contractable_id)->where('contractable_type', $contracble_type)
            ->where('account_id', $account->id);
        if ($exportable_id && $exportable_type) {
            $query->where(function ($sql) use ($exportable_id, $exportable_type) {
                $sql->where(function ($sql) use ($exportable_id, $exportable_type) {
                    $sql->where('invoiceable_id', $exportable_id)->where('invoiceable_type', $exportable_type);
                })->orWhere(function ($sql) use ($exportable_id, $exportable_type) {
                    $sql->where('billable_id', $exportable_id)->where('billable_type', $exportable_type);
                });
            });
        }
        return $query->groupBy('customer_id')->first();
    }

    public static function getDeclareDebtBegin($contractable = null) {
        $query = AccountDetail::query()->select([
            DB::raw('SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as dept_1311'),
            DB::raw('SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as has_1311'),
            DB::raw("CONCAT(contractable_id,'-', contractable_type) as contractable_key"),
        ]);

        $query->where(function ($sql) {
            $sql->where('invoiceable_type', DeclareDebtBeginning::class)->orWhere('billable_type', DeclareDebtBeginning::class);
        });

        if ($contractable) {
            $query->where('contractable_id', $contractable->id)->where('contractable_type', get_class($contractable));
        }

        $query = $query->where('account_id', 22)
            // ->where('contractable_type', Contract::class)
            ->whereNotNull('contractable_id')
            ->groupBy('contractable_id', 'contractable_type');
        if ($contractable) {
            return $query->first();
        }
        return $query->get()->keyBy('contractable_key')->toArray();
    }

    public static function getDeptAccountGroup($number, $type_group = 'contractable', $type_invoice = 'product_export')
    {
        $account = Account::query()->where('identify_number', $number)->first();

        $query = AccountDetail::query()->select([
            DB::raw('SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as dept_1311'),
            DB::raw('SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as has_1311'),
        ]);
        if ($type_group == 'invoiceable') {
            $query->addSelect([
                DB::raw("CONCAT(contractable_id,'-', contractable_type,'-',invoiceable_id) as invoiceable_key"),

            ]);
            if ($type_invoice == 'borrow_sell') {
                $query->where('invoiceable_type', BorrowSell::class);
            } else {
                $query->where('invoiceable_type', ProductExport::class);
            }
            $query->where('contractable_type', Contract::class)
                ->groupBy('contractable_id', 'contractable_type', 'invoiceable_id');
        } else if ($type_group == 'billable') {
            $query->addSelect([
                DB::raw("CONCAT(contractable_id,'-', contractable_type, '-', billable_id) as billable_key"),
            ]);
            if ($type_invoice == 'borrow_sell') {
                $query->where('billable_type', BorrowSell::class);
            } else {
                $query->where('billable_type', ProductExport::class);
            }
            $query->where('contractable_type', Contract::class)
                ->groupBy('contractable_id', 'contractable_type', 'billable_id');
        } else {
            $query->addSelect([
                DB::raw("CONCAT(contractable_id,'-', contractable_type) as contractable_key"),
            ])
                ->groupBy('contractable_id', 'contractable_type');
        }


        $query = $query->where('account_id', $account->id)->whereNotNull('contractable_id');

        if ($type_group == 'invoiceable') {
            $data = $query->get()->keyBy('invoiceable_key');
        } else if ($type_group == 'billable') {
            $data = $query->get()->keyBy('billable_key');
        } else {
            $data = $query->get()->keyBy('contractable_key');
        }
        return $data->toArray();
    }

    public static function getTableData($data)
    {
        return view('accounting.account_details.print.account_detail_table_print', compact('data'))->render();
    }

    public static function getBalanceDebtTableData($data, $request)
    {
        return view('accounting.account_details.print.balance_debt_print_table', compact('data', 'request'))->render();
    }

    /**
     * @param $query
     * @param $request
     * @param $rule_contract
     * @return \Illuminate\Database\Query\Builder
     */
    public static function permissionsAndApplyReportDataFilter($query, $request, $permissions = [])
    {
        $user = Auth::user();

        if ($permissions['is_all_company']) {

        } elseif ($permissions['is_company']) {
            $query->where('company_id', $user->info->company_id);
        } elseif ($permissions['is_department']) {
            $department_ids = EmployeeManageDepartment::where('employee_id', $user->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('department_id')->toArray();
            $query->whereIn('department_id', $department_ids);
        } elseif ($permissions['is_part']) {
            $part_ids = EmployeeManagePart::where('employee_id', $user->id)->pluck('part_id')->toArray();
            $query->whereIn('part_id', $part_ids);
        } else {
            if (empty($request->employees)) {
                $query->where('contract_created_by', $user->id);
            }
        }

        if (!empty($request->companies)) {
            $query->whereIn('company_id', $request->companies);
        }

        if (!empty($request->departments)) {
            $query->whereIn('department_id', $request->departments);
        }

        if (!empty($request->parts) && !in_array('not_in_part', $request->parts)) {
            $query->whereIn('part_id', $request->parts);
        }

        if (!empty($request->employees)) {
            if (is_array($request->employees)) {
                $query->whereIn('contract_created_by', $request->employees);
            } else {
                $query->where('contract_created_by', $request->employees);
            }
        }

        if ((!empty($request->customers))) {
            $query->whereIn('customer_id', $request->customers);
        }

        if (!empty($request->contract_code)) {
            $query->where('contractable_code', $request->contract_code);
        }

//        if (!empty($request->startDate)) {
//            $query->whereDate('invoiceable_date_accounting', '>=', $request->startDate);
//        }

        if (!empty($request->endDate)) {
            $query->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate));
        }

        return $query;
    }

    public static function getDebtCalculateInterest($from_date, $to_date, $employee_id, $customer_id)
    {
        $accounts = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $query = AccountDetail::query()
            ->whereHasMorph('contractable', [
                Contract::class,
                OpeningContract::class,
                LiquidationContract::class,
                ServiceContract::class,
                ProjectContract::class,
            ], function ($sql) use ($employee_id) {
                $sql->where('created_by', $employee_id);
            })->where('customer_id', $customer_id)->whereIn('account_id', $accounts);
        if ($from_date) {
            $query->where('created_at', '>=', $from_date);
        }
        if ($to_date) {
            $query->where('created_at', '<=', $to_date);
        }
        return $query->get();
    }

    /**
     * @param $query
     * @param Request $request
     * @return mixed
     */
    public static function applyReportDataFilter($query, $request)
    {
        if (!empty($request->customers)) {
            $query->whereIn('customer_id', $request->customers);
        }

        if (!empty($request->contract_code)) {
            $query->where('code', 'LIKE', '%' . $request->contract_code . '%');
        }

        return $query;
    }

    /**
     * @param $builder
     * @return array|string|string[]|null
     */
    public static function getSql($builder)
    {
        $sql = $builder->toSql();

        foreach($builder->getBindings() as $binding) {
            $value = is_numeric($binding) ? $binding : "'" . $binding . "'";
            $sql = preg_replace('/\?/', $value, $sql, 1);
        }

        return $sql;
    }

    /**
     * @param Request $request
     * @return array
     */
    public static function getReportData($request, $get_all = false)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo bộ phận'),
        ];
        if (!empty($request->input('current_page'))) {
            $page = $request->input('current_page');
        } else {
            $page = "1";
        }
        $perPage = $request->per_page;
        $offset = ($page - 1) * $perPage;

        $account_id = 21; // tài khoản 131
        $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_ids = array_merge([$account_id], $account_children_ids);

        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        $query = AccountDetail::query()
            ->select([
                'customer_id',
                'contractable_id',
                'contractable_type',
                // hàng hóa dịch vụ
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning','App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN money_value_exchange ELSE 0 END) as total_payable")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN money_value_exchange ELSE 0 END) as total_payable_has")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN money_value_exchange ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport') THEN money_value_exchange ELSE 0 END) as total_paid")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN money_value_exchange ELSE 0 END) as adjust_has")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_debt_1311")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value_exchange ELSE 0 END) as sum_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value_exchange ELSE 0 END) as sum_has"))
            ])
            ->with([
                'customer' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'contractable.employee_create.info.part',
                'contractable.employee_create.info.department',
            ])
            ->whereNotNull('customer_id')
            ->where('money_value_exchange', '>', 0)
            ->whereIn('account_id', $account_ids);

        $query = self::permissionsAndApplyReportDataFilter($query, $request, $permissions);
        $query->groupBy('customer_id', 'contractable_id', 'contractable_type');

        if(!empty($request->amount_left_to_pay)) {
            if($request->amount_left_to_pay == 2) {
                $query = $query->havingRaw('sum_debt -
                sum_has + total_payable - total_payable_has + adjust_debt -
                total_returned - total_returned_debt - adjust_has - total_paid + total_debt_1311 > 0 ');
            } elseif ($request->amount_left_to_pay == 3) {
                $query = $query->havingRaw('sum_debt -
                sum_has + total_payable - total_payable_has + adjust_debt -
                total_returned - total_returned_debt - adjust_has - total_paid + total_debt_1311 < 0 ');
            }
        }

        $rawQuery = self::getSql($query);
        $total = DB::table(DB::raw("(" . $rawQuery . ") as item"))
            ->whereRaw(DB::raw('sum_debt - sum_has + total_payable + total_payable_has + adjust_debt + total_returned + total_returned_debt + adjust_has + total_paid + total_debt_1311 <> 0'))
            ->count();

        $collections = $query
            ->havingRaw('sum_debt - sum_has + total_payable + total_payable_has + adjust_debt + total_returned + total_returned_debt + adjust_has + total_paid + total_debt_1311 <> 0')
            ->orderBy('customer_id');

        if($get_all) {
            $collections = $collections->get();
        } else {
            $collections = $collections->limit($perPage)->offset($offset)->get();
        }

        $data = collect([]);
        $current_customer = null;
        $rows = collect([]);

        $current_page = $request->get('current_page');
        if ($current_page > 1) {
            // từ trang thứ 2 trở đi, lấy về số khách hàng ở các trang trước
            $first = $collections->first();
            if ($first) {
                $count = DB::table(DB::raw("(" . $rawQuery . ") as item"))
                    ->whereRaw(DB::raw('sum_debt - sum_has + total_payable + total_payable_has + adjust_debt + total_returned + total_returned_debt + adjust_has + total_paid + total_debt_1311 <> 0'))
                    ->where('customer_id', '<', $first->customer_id)
                    ->orderBy('customer_id')
                    ->count(DB::raw('DISTINCT customer_id'));
                $number = $count + 1;
            } else {
                $number = 1;
            }
        } else {
            $number = 1;
        }

        $index = 1;

        foreach ($collections as $collection) {
            $collection->total_debt_1311_begin = $collection->sum_debt - $collection->sum_has;

            $collection->total_payable -= $collection->total_payable_has;
            $collection->total_returned -= $collection->total_returned_debt;
            $collection->amount_left_to_pay = $collection->total_debt_1311_begin + $collection->total_payable + $collection->adjust_debt - $collection->total_returned - $collection->adjust_has - $collection->total_paid + $collection->total_debt_1311;
            // lấy thông tin khách hàng, kiểm tra và add thông tin kh vào đầu mảng
            if (!$current_customer) {
                $current_customer = $collection->customer;
                if ($current_customer) {
                    $current_customer->number_order = $number;
                    $index = 1;
                }
            } else {
                if ($current_customer->id != $collection->customer_id) {
                    $number += 1;
                    $rows->prepend($current_customer);
                    $data = $data->concat($rows);
                    $current_customer = $collection->customer;
                    $current_customer->number_order = $number;
                    $rows = collect([]);
                    $index = 1;
                }
            }

            // tính tổng
            if ($current_customer) {
                $current_customer->total_debt_1311_begin += $collection->total_debt_1311_begin;
                $current_customer->total_payable += $collection->total_payable;
                $current_customer->adjust_debt += $collection->adjust_debt;
                $current_customer->total_paid += $collection->total_paid;
                $current_customer->total_returned += ($collection->total_returned ?: 0);
                $current_customer->adjust_has += $collection->adjust_has;
                $current_customer->total_debt_1311 += ($collection->total_debt_1311 ?: 0);
                $current_customer->amount_left_to_pay += $collection->amount_left_to_pay;
            }

            $collection->number_order = "$number.$index";
            $index += 1;

            // lây thông tin hợp đồng
            if ($collection->contractable) {
                $collection->contractable->append('link');
            }
            $rows->add($collection);
        }
        if ($current_customer) {
            $current_customer->number_order = $number;
            $rows->prepend($current_customer);
        }
        return [
            'data' => $data->concat($rows),
            'total' => $total,
            'status' => 1,
            'current_page' => $page,
            'summary' => self::getReportSummary($request, $permissions),
            'dept_begin' => self::getDeptBegin($request, 21, false, false, $permissions)
        ];

    }

    /**
     * @param Request $request
     * @return Builder|Model|object|null
     */
    public static function getReportSummary($request, $permissions = [])
    {
        $account_id = 21; // tài khoản 131
        $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_ids = array_merge([$account_id], $account_children_ids);
        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        $query = AccountDetail::query()
            ->select([
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning','App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN money_value_exchange ELSE 0 END) as total_payable")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN money_value_exchange ELSE 0 END) as total_payable_has")),
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN money_value_exchange ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport') THEN money_value_exchange ELSE 0 END) as total_paid")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN money_value_exchange ELSE 0 END) as adjust_has")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_debt_1311")),
            ])
            ->whereNotNull('customer_id')
            ->whereIn('account_id', $account_ids);

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo bộ phận'),
        ];
        $query = self::permissionsAndApplyReportDataFilter($query, $request, $permissions);
        $rsl = $query->first();
        $rsl->total_payable -= $rsl->total_payable_has;
        $rsl->total_returned -= $rsl->total_returned_debt;
        $rsl->amount_left_to_pay = $rsl->total_payable + $rsl->adjust_debt - $rsl->total_returned - $rsl->adjust_has - $rsl->total_paid + $rsl->total_debt_1311;
        return $rsl;
    }

    /**
     * @param Request $request
     * @return array
     */
    public static function getReporRuleContracttData($request)
    {
        $account_id = 21; // tài khoản 131
        $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_ids = array_merge([$account_id], $account_children_ids);
        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        $end_date = addDay($request->endDate);
        $search  = array(':start_date', ':end_date');
        $replace = array($start_date, $end_date->format('Y-m-d'));
        $query = AccountDetail::query()
            ->select([
                'customer_id',
                'contractable_id',
                'contractable_type',
                'invoiceable_id',
                'invoiceable_type',
                DB::raw(str_replace($search, $replace, "SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord') THEN money_value_exchange ELSE 0 END) as total_payable")),
                DB::raw(str_replace($search, $replace, "(SELECT SUM(money_value_exchange)
                    FROM `account_details` a1
                    WHERE billable_id = account_details.invoiceable_id
                      AND billable_type = account_details.invoiceable_type
                      AND date(`invoiceable_date_accounting`) >= ':start_date'
                      AND date(`invoiceable_date_accounting`) < ':end_date'
                      AND type = 1
                      AND account_id in (21, 22, 23)
                      AND billable_type IN ('App\\\Model\\\Warehouse\\\ProductExport',
                                               'App\\\Model\\\Accounting\\\DeclareDebtBeginning',
                                               'App\\\Model\\\Warehouse\\\BorrowSell',
                                               'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept',
                                               'App\\\Model\\\Sale\\\ServiceAccounting',
                                               'App\\\Model\\\Sale\\\LiquidationRecord')) as total_payable_sub")),
                DB::raw(str_replace($search, $replace, "(SELECT SUM(money_value_exchange) FROM `account_details` a2 WHERE billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND date(`invoiceable_date_accounting`) >= ':start_date' AND date(`invoiceable_date_accounting`) < ':end_date' AND type = 2 AND account_id  in (21, 22, 23) AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport')) as total_returned")),
                DB::raw(str_replace($search, $replace, "(SELECT SUM(money_value_exchange) FROM `account_details` a3 WHERE billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND date(`invoiceable_date_accounting`) >= ':start_date' AND date(`invoiceable_date_accounting`) < ':end_date' AND type = 1 AND account_id  in (21, 22, 23) AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport')) as total_returned_debt")),
                DB::raw(str_replace($search, $replace, "(SELECT SUM(money_value_exchange) FROM `account_details` a4 WHERE contractable_id = account_details.contractable_id  AND contractable_type=account_details.contractable_type AND billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND date(`invoiceable_date_accounting`) >= ':start_date' AND date(`invoiceable_date_accounting`) < ':end_date' AND type = 2 AND account_id  in (21, 22, 23) AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport')) as total_paid")),
                DB::raw(str_replace($search, $replace, "(SELECT SUM(money_value_exchange) FROM `account_details` a5 WHERE billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND date(`invoiceable_date_accounting`) >= ':start_date' AND date(`invoiceable_date_accounting`) < ':end_date' AND type = 1 AND account_id  in (21, 22, 23) AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization')) as total_debt_1311")),
                DB::raw(str_replace(":start_date", $start_date,"(
                    SELECT COALESCE(SUM(money_value_exchange), 0)
                    FROM `account_details` a2
                    WHERE contractable_id = account_details.contractable_id
                        AND contractable_type = account_details.contractable_type
                        AND date(`invoiceable_date_accounting`) < ':start_date'
                        AND (
                            (invoiceable_id = account_details.invoiceable_id AND invoiceable_type = account_details.invoiceable_type)
                              OR
                            (billable_id = account_details.invoiceable_id AND billable_type = account_details.invoiceable_type)
                        )
                        AND account_id in (21, 22, 23)
                        AND type = 1
                  ) as sum_debt
                ")),
                DB::raw(str_replace(":start_date", $start_date,"
                    (
                        SELECT COALESCE(SUM(money_value_exchange), 0)
                        FROM `account_details` a2
                        WHERE contractable_id = account_details.contractable_id
                            AND contractable_type = account_details.contractable_type
                            AND date(`invoiceable_date_accounting`) < ':start_date'
                            AND (
                                (invoiceable_id = account_details.invoiceable_id AND invoiceable_type = account_details.invoiceable_type)
                                OR
                                (billable_id = account_details.invoiceable_id AND billable_type = account_details.invoiceable_type)
                            )
                            AND account_id in (21, 22, 23)
                            AND type = 2
                    ) as sum_has
                ")),
            ])
            ->with([
                'customer' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'contractable' => function ($q) {
                    $q->select(['id', 'code', 'created_by', 'type']);
                },
                'contractable.employee_create.info.part',
                'contractable.employee_create.info.department',
                'invoiceable'
            ])
            ->whereIn('invoiceable_type', [ProductExport::class, BorrowSell::class])
            ->whereIn('account_id', $account_ids)
            ->where('contract_type', 3);

        $query = self::permissionsAndApplyReportDataFilter($query, $request, true);
        $rows = $query
            ->groupBy('customer_id', 'contractable_id', 'contractable_type', 'invoiceable_id', 'invoiceable_type')
            ->orderBy('customer_id')
            ->orderBy('contractable_id')
            ->paginate($request->per_page, '', 'page', $request->current_page);

        $collections = $rows->getCollection();

        $data = collect([]);
        $current_customer = null;
        $customer_rows = collect([]);
        $current_contract = null;
        $contract_rows = collect([]);
        $number = ($request->get('current_page', 1) - 1) * $request->per_page + 1;
        $index = 1;
        $key = 1;
        foreach ($collections as $collection) {
            if ($collection->invoiceable_type == ProductExport::class) {
                $product_export_request = $collection->invoiceable->product_export_request;
                $collection->invoiceable->product_export_request_link = $collection->invoiceable->link . " (" .$product_export_request->link . ")";
                $collection->employee_create = $product_export_request->employee_create;
            } else {
                $parent = $collection->invoiceable->parent;
                $collection->invoiceable->product_export_request_link = $collection->invoiceable->link . " (" .$parent->link . ")";
                $collection->employee_create = $parent->employee_create;
            }

            $collection->total_debt_1311_begin = $collection->sum_debt - $collection->sum_has;
            $collection->total_returned -= $collection->total_returned_debt;
            $collection->total_payable += $collection->total_payable_sub;
            $collection->amount_left_to_pay = $collection->total_debt_1311_begin + $collection->total_payable - $collection->total_returned - $collection->total_paid + $collection->total_debt_1311;
            // lấy thông tin khách hàng, kiểm tra và add thông tin kh vào đầu mảng
            $contract = $collection->contractable;
            $contract->contractable_id = $collection->contractable_id;
            $contract->contractable_type = $collection->contractable_type;
            $contract->customer_id = $collection->customer_id;
            $contract->append('link');
            $contract->customClass = "text-bold";

            if (!$current_customer) {
                $current_customer = $collection->customer;
                $current_customer->number_order = $number;
                $current_contract = $contract;
                $current_contract->number_order = "$number.1";
                $contract_rows->prepend($current_contract);

            } elseif ($current_customer->id != $collection->customer_id) {
                $customer_rows->prepend($current_customer);
                $customer_rows = $customer_rows->concat($contract_rows);
                $data = $data->concat($customer_rows);

                $number += 1;
                $current_customer = $collection->customer;
                $current_customer->number_order = $number;
                $current_contract = $contract;
                $current_contract->number_order = "$number.1";
                $customer_rows = collect([]);
                $contract_rows = collect([$current_contract]);
                $index = 1;
                $key = 1;
            }
            // tính tổng theo khách hàng
            $current_customer->total_debt_1311_begin += $collection->total_debt_1311_begin;
            $current_customer->total_payable += $collection->total_payable;
            $current_customer->total_paid += $collection->total_paid;
            $current_customer->total_returned += ($collection->total_returned ?: 0);
            $current_customer->total_debt_1311 += ($collection->total_debt_1311 ?: 0);
            $current_customer->amount_left_to_pay += $collection->amount_left_to_pay;

            if ($current_contract->id != $contract->id) {
                $current_contract->number_order = "$number.1";
                if ($current_customer->id != $collection->customer_id) {
                    $contract_rows->prepend($current_contract);
                }
                $customer_rows = $customer_rows->concat($contract_rows);

                $key += 1;
                $index = 1;
                $current_contract = $contract;
                $current_contract->number_order = "$number.$key";
                $contract_rows = collect([$current_contract]);
            }
            // tính tổng theo hợp đồng
            $contract->total_debt_1311_begin += $collection->total_debt_1311_begin;
            $contract->total_payable += $collection->total_payable;
            $contract->total_paid += $collection->total_paid;
            $contract->total_returned += ($collection->total_returned ?: 0);
            $contract->amount_left_to_pay += $collection->amount_left_to_pay;

            $collection->number_order = $current_contract->number_order . '.' . $index;
            $index += 1;
            // lây thông tin hợp đồng
            $contract_rows->add($collection);
        }
        if ($current_customer) {
            $current_customer->number_order = $number;
            $customer_rows->prepend($current_customer);
        }
        $customer_rows = $customer_rows->concat($contract_rows);

        return [
            'data' => $data->concat($customer_rows),
            'total' => $rows->total(),
            'current_page' => $request->current_page,
            'summary' => self::getReportRuleContractSummary($request),
            'dept_begin' => self::getDeptBegin($request, 21, false, true)
        ];
    }

    /**
     * @param Request $request
     * @return Builder|Model|object|null
     */
    public static function getReportRuleContractSummary($request)
    {
        $account_id = 21; // tài khoản 131
        $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_ids = array_merge([$account_id], $account_children_ids);
        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        $query = AccountDetail::query()
            ->select([
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord') THEN money_value_exchange ELSE 0 END) as total_payable")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord') THEN money_value_exchange ELSE 0 END) as total_payable_has")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport') THEN money_value_exchange ELSE 0 END) as total_paid")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_debt_1311")),
            ])
            ->whereIn('account_id', $account_ids)
            ->where('contract_type', 3);

        $query = self::permissionsAndApplyReportDataFilter($query, $request, true);

        $rsl = $query->first();
        $rsl->total_payable -= $rsl->total_payable_has;
        $rsl->total_returned -= $rsl->total_returned_debt;
        $rsl->amount_left_to_pay = $rsl->total_payable - $rsl->total_returned - $rsl->total_paid + $rsl->total_debt_1311;
        return $rsl;
    }

    /**
     * @param $contractable_id
     * @param $contractable_type
     * @param $customer_id
     * @param null $is_rule_contract
     * @param null $is_income_begin
     * @return array
     */
    public static function getDebtAfterIncomeMoney($contractable_id, $contractable_type, $customer_id, $supplier_id = null, $is_rule_contract = null, $is_income_begin = null)
    {
        $status = true;
        $message = '';
        $result = 0;
        if (isset($supplier_id)) {
            $account = Account::query()->where('identify_number', 3311)->first();
            $rsl = self::query()
                ->select(
                    DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                    DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_debt_have")
                )
                ->where([
                    'contractable_id' => $contractable_id,
                    'contractable_type' => $contractable_type,
                    'supplier_id' => $supplier_id,
                    'account_id' => $account->id,
                ]);
        } else {
            $account = Account::query()->where('identify_number', 1311)->first();
            $rsl = self::query()
                ->select(
                    DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                    DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_debt_have")
                )
                ->where([
                    'contractable_id' => $contractable_id,
                    'contractable_type' => $contractable_type,
                    'customer_id' => $customer_id,
                    'account_id' => $account->id,
                ]);
                if ($is_rule_contract && $contractable_type == Contract::class) {
                    if ($is_income_begin) {
                        $rsl->where('invoiceable_type', DeclareDebtBeginning::class);
                    } else {
                        $rsl->where('invoiceable_type', '<>', DeclareDebtBeginning::class);
                    }
                }
        }

        $rsl = $rsl->first();
        $result = $result + $rsl->total_debt - $rsl->total_debt_have;

        return [$status, $message, $result];
    }

    /**
     * @param $identify_number
     * @param $contractable_id
     * @param $contractable_type
     * @return array
     */
    public static function getDataForBillPaymentRequest($identify_number, $contractable_id, $contractable_type, $request)
    {
        $status = true;
        $account = Account::query()->where('identify_number', $identify_number)->first();

        $rsl = AccountDetail::query()
            ->select(
                DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_debt_have")
            )
            ->where([
                'contractable_id' => $contractable_id,
                'contractable_type' => $contractable_type,
                'account_id' => $account->id
            ]);

        if (!empty($request->customer_id)) {
            $rsl->where('customer_id', $request->customer_id);
        }

        if (!empty($request->employee_id)) {
            $rsl->where('employee_id', $request->employee_id);
        }

        if (!empty($request->work_id)) {
            $rsl->where('work_id', $request->work_id);
        }
        $rsl = $rsl->first();

        $result = $rsl->total_debt_have - $rsl->total_debt;

        if ($result <= 0) {
            $status = false;
        }


        // $rsl_begin = AccountDetail::query()
        //     ->select(
        //         DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
        //         DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_debt_have")
        //     )
        //     ->where([
        //         'contractable_id' => $contractable_id,
        //         'contractable_type' => $contractable_type,
        //         'customer_id' => $customer_id,
        //         'account_id' => $account->id,
        //     ])->where('invoiceable_type',DeclareDebtBeginning::class)->first();
        // if ($customer_id) {
        //     $rsl_begin->where('customer_id', $customer_id);
        // }
        // $result_begin = $rsl_begin->total_debt_have - $rsl_begin->total_debt;
        // $result_final = $result + $result_begin;
        // if ($result_final <= 0) {
        //     $status = false;
        // }

        // if ($is_rule_contract) {
        //     if ($is_payment_begin) {
        //         $result_final = $result_begin;
        //     } else {
        //         $result_final = $result;
        //     }
        // }
        return [$status, $result];
    }

    /**
     * @param Request $request
     * @return Builder
     */
    public static function getInvoiceableDetail($request)
    {
        $account_id = 21; // tài khoản 131
        $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_ids = array_merge([$account_id], $account_children_ids);
        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        $query = AccountDetail::query()
            ->select([
                'customer_id',
                'invoiceable_id',
                'invoiceable_type',
            ])
            ->with(['invoiceable', 'invoiceable.employee_create.info'])
            ->where([
                ['money_value_exchange', '>', 0],
            ])
            ->whereIn('account_id', $account_ids);
        if ($request->startDate) {
            $query->where('invoiceable_date_accounting', '>=', $start_date);
        }

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->type == 'total_payable') {
            $query->addSelect([
                DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as money_debt"),
                DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as money_has")
            ]);
            $query->whereIn('invoiceable_type', [
                    ProductExport::class,
                    BorrowSell::class,
                    DeclareDebtBeginning::class,
                    ServiceAccounting::class,
                    LiquidationRecord::class,
                    WrAccountingService::class
                ]);
        } else if ($request->type == 'adjust_debt') {
            $query->addSelect([
                DB::raw("SUM(money_value_exchange) as money_value_exchange")
            ]);
            $query->where('type', 1)
                ->whereIn('invoiceable_type', [
                    BillAdjustDept::class,
                ]);
        } else if ($request->type == 'total_returned') {
            $query->addSelect([
                DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as money_debt"),
                DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as money_has")
            ]);
            $query->whereIn('invoiceable_type', [
                    ProductImport::class,
                ]);
        } else if ($request->type == 'total_paid') {
            $query->addSelect([
                DB::raw("SUM(money_value_exchange) as money_value_exchange")
            ]);
            $query->where('type', 2)
                ->whereIn('invoiceable_type', [
                    BillIncome::class,
                    DeclareDebtBeginning::class,
                    BillIncomeReport::class
                ]);
        } else if ($request->type == 'adjust_has') {
            $query->addSelect([
                DB::raw("SUM(money_value_exchange) as money_value_exchange")
            ]);
            $query->where('type', 2)
                ->whereIn('invoiceable_type', [
                    BillAdjustDept::class,
                ]);
        } else if ($request->type == 'total_debt_1311') {
            $query->addSelect([
                DB::raw("SUM(money_value_exchange) as money_value_exchange")
            ]);
            $query->where('type', 1)
            ->whereIn('invoiceable_type', [
                BillPayment::class,
                BillPaymentAuthorization::class,
            ]);
        }

        if ($request->contractable_id && $request->contractable_type) {
            $query
                ->where('contractable_id', $request->contractable_id)
                ->where('contractable_type', $request->contractable_type);
        }

        if ($request->contractable_is_null && $request->contractable_is_null == 'true') {
            $query->whereNull('contractable_id');
        }

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi tiết công nợ khách hàng theo bộ phận'),
        ];
        self::permissionsAndApplyReportDataFilter($query, $request, $permissions);

        return $query->groupBy('customer_id', 'invoiceable_id', 'invoiceable_type');
    }

    /**
     * @return string
     */
    public function getInvoiceableLinkAttribute()
    {
        $invoiceable_id = $this->invoiceable_id;
        $invoiceable_type = $this->invoiceable_type;
        $url = '';
        if ($invoiceable_type === BillIncome::class) {
            $url = route('bill_income.show', $invoiceable_id);
        } elseif ($invoiceable_type === DeclareDebtBeginning::class) {
            $url = route('declareDebtBeginning.index', ['id' => $invoiceable_id]);
        } elseif ($invoiceable_type === BorrowSell::class) {
            $url = route('borrowSell.show', $invoiceable_id);
        } elseif ($invoiceable_type === BillAdjustDept::class) {
            $url = route('bill_adjust_dept.show', $invoiceable_id);
        } elseif ($invoiceable_type === BillIncomeReport::class) {
            $url = route('bill_income_report.show', $invoiceable_id);
        } elseif ($invoiceable_type === ProductImport::class) {
            $url = route('productImport.show', $invoiceable_id);
        } elseif ($invoiceable_type === ProductExport::class) {
            $url = route('productExport.show', $invoiceable_id);
        } elseif ($invoiceable_type === ServiceAccounting::class) {
            $url = route('serviceAccounting.show', $invoiceable_id);
        } elseif ($invoiceable_type === BillPaymentAuthorization::class) {
            $url = route('bill_payment_authorization.show', $invoiceable_id);
        } elseif ($invoiceable_type === LiquidationRecord::class) {
            $url = route('liquidationRecord.show', $invoiceable_id);
        } elseif ($invoiceable_type === SettlementContract::class) {
            $url = route('settlementContract.show', $invoiceable_id);
        } elseif ($invoiceable_type === BillPayment::class) {
            $url = route('bill_payment.show', $invoiceable_id);
        } elseif ($invoiceable_type === BillCommissionSettlementQuarter::class) {
            $url = route('bill_commission_settlement_quarters.show', $invoiceable_id);
        } elseif ($invoiceable_type === ClosingEntry::class) {
            $url = route('closing_entries.show', $invoiceable_id);
        } elseif ($invoiceable_type === BillCommissionSettlementMonth::class) {
            $url = route('bill_commission_settlement_months.show', $invoiceable_id);
        } elseif ($invoiceable_type === WrAccountingService::class) {
            $url = route('WrAccountingService.show', $invoiceable_id);
        } elseif ($invoiceable_type === DeliveryTripAccounting::class) {
            $url = route('delivery-trip-accounting.show', $invoiceable_id);
        } elseif ($invoiceable_type === OtherDeliveryTripAccounting::class) {
            $url = route('other-delivery-trip-accounting.show', $invoiceable_id);
        } elseif ($invoiceable_type === DeclareDebtSupplierBeginning::class) {
            $url = route('declareDebtSupplierBeginning.show', $invoiceable_id);
        } elseif ($invoiceable_type === OrderImportRequest::class) {
            $url = route('orderImportRequest.show', $invoiceable_id);
        } elseif ($invoiceable_type === BuyServiceAccounting::class) {
            $url = route('buyServiceAccounting.show', $invoiceable_id);
        }

        if ($url) {
            $code = $this->invoiceable->code ?? null;
            $url = '<a href="' . $url . '" target="_blank">' . $code . '</a>';
        }

        return $url;
    }


    /**
     * @param $request
     * @param $account_id
     * @param false $is_employee
     * @param bool $is_rule_contract
     * @return HigherOrderBuilderProxy|int|mixed
     */
    public static function getDeptBegin($request, $account_id, bool $is_employee = false, bool $is_rule_contract = false, $permissions = [], $request_type = '')
    {
        $account = Account::query()->where('id', $account_id)->first();
        $account_child = Account::query()->where('identify_number_parent', $account->identify_number)->pluck('id')->toArray();
        $accounts_search = array_merge($account_child, [$account->id]);

        // lấy phát sinh nợ đến trước ngày date_from
        if ($request->date_from || $request->startDate) {
            $date_from = $request->date_from ? Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d') : $request->startDate;

            $q = AccountDetail::query()
                ->select(
                    DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt_exchange"),
                    DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_has_exchange"),
                    DB::raw("SUM(CASE WHEN type = 1 THEN money_value ELSE 0 END) as total_debt"),
                    DB::raw("SUM(CASE WHEN type = 2 THEN money_value ELSE 0 END) as total_has"),
                );

            $q->whereIn('account_id', $accounts_search)
                ->whereDate('invoiceable_date_accounting', '<', $date_from);
            if ($request_type == 'debt-employee') {
                if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
                } else if (isset($permissions['is_company']) && $permissions['is_company']) {
                    $q->where('employee_company_id', auth()->user()->info->company_id);
                }
                $q->whereNotNull('employee_id');
            } else {
                if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
                } else if (isset($permissions['is_company']) && $permissions['is_company']) {
                    $q->where('company_id', auth()->user()->info->company_id);
                } else if (isset($permissions['is_department']) && $permissions['is_department']) {
                    $department_ids = EmployeeManageDepartment::where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();
                    $q->whereIn('department_id', $department_ids);
                }
            }

            self::filterAccountDetail($request, $q, $request_type);

            if ($is_rule_contract) {
                $q->where('contract_type', 3);
            }

            if (!empty($request->companies)) {
                $q->whereIn('company_id', $request->companies);
            }

            if (!empty($request->departments)) {
                $q->whereIn('department_id', $request->departments);
            }

            if (!empty($request->parts) && !in_array('not_in_part', $request->parts)) {
                $q->whereIn('part_id', $request->parts);
            }

            if ($request->customers) {
                $q->whereIn('customer_id', $request->customers);
            }

            if ($request->employee_id) {
                if ($is_employee) {
                    $q->where('employee_id', $request->employee_id);
                } else {
                    $q->where('contract_created_by', $request->employee_id);
                }
            }

            if (!empty($request->employees)) {
                $q->whereIn('contract_created_by', $request->employees);
            }
            $rsl = $q->first();
            if ($request->currency_id != 'Currency') {
                return $rsl->total_debt_exchange - $rsl->total_has_exchange;
            } else {
                return [$rsl->total_debt - $rsl->total_has, $rsl->total_debt_exchange - $rsl->total_has_exchange];
            }
        }

        return 0;
    }


    public static function getDebtCustomer($startDate = null, $endDate = null)
    {
        $accounts = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_detail = AccountDetail::query()->select([
            DB::raw('(SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END)
             - SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END)) as total_debt'),
        ])
            ->whereHasMorph('contractable', [
                LiquidationContract::class,
                ProjectContract::class,
                FirmContract::class,
            ], function ($sql) {
                $sql->whereNotNull('created_by');
            })
            ->whereIn('account_id', $accounts);

        if ($startDate) {
            $account_detail->where('invoiceable_date_accounting', '>=', $startDate);
        }

        if ($endDate) {
            $account_detail->where('invoiceable_date_accounting', '<=', $endDate);
        }

        return $account_detail->groupBy('customer_id')->get()->groupBy('customer_id');
    }

    public static function getDebtEmployee ($employee_id, $startDate = null, $endDate = null)
    {
        $result = 0;
        $accounts = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_detail = AccountDetail::query()->select([
            DB::raw('SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt'),
            DB::raw('SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_has'),
        ])
            ->whereHasMorph('contractable', [
                Contract::class,
                OpeningContract::class,
                LiquidationContract::class,
                ServiceContract::class,
                ProjectContract::class,
            ], function ($sql) use ($employee_id) {
                $sql->where('created_by', $employee_id);
            })
            ->whereIn('account_id', $accounts);

        if ($startDate) {
            $account_detail->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $account_detail->where('created_at', '<=', $endDate);
        }

        $account_detail = $account_detail->first();

        return $result + $account_detail->total_debt - $account_detail->total_has;
    }

    public static function getDebtCustomerByEmployee($request)
    {
        $accounts = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_details = AccountDetail::query()->with('contractable')
            ->whereHasMorph('contractable', [
                Contract::class,
                OpeningContract::class,
                LiquidationContract::class,
                ServiceContract::class,
                ProjectContract::class,
            ], function ($sql) {
                $sql->whereNotNull('created_by');
            })
            ->where('customer_id', $request->customer_id)
            ->whereIn('account_id', $accounts);
        if ($request->startDate) {
            $start_date = Carbon::createFromFormat('d/m/Y', $request->startDate)->format('Y-m-d');
            $account_details->where('created_at', '>=', $start_date);
        }

        if ($request->endDate) {
            $end_date = Carbon::createFromFormat('d/m/Y', $request->endDate)->format('Y-m-d');
            $account_details->where('created_at', '<=', $end_date);
        }
        $account_details = $account_details->get();
        $newData = [];
        $result = 0;
        foreach ($account_details as $account_detail) {
            $accounting_employee = $account_detail->contractable->employee_create;
            if ($account_detail->type == 1) {
                $result += $account_detail->money_value_exchange;
            } else {
                $result -= $account_detail->money_value_exchange;
            }
            if (!isset($newData[$accounting_employee->id])) {
                $newData[$accounting_employee->id] = [
                    'id' => $accounting_employee->id,
                    'code' => $accounting_employee->info->code ?? '',
                    'fullname' => $accounting_employee->info->fullname ?? '',
                    'part' => $accounting_employee->info->part->name ?? '',
                    'department' => $accounting_employee->info->department->name ?? '',
                    'money_debt' => $result
                ];
            } else {
                $newData[$accounting_employee->id]['money_debt'] = $result;
            }

        }

        return $newData;
    }

    public static function getDebtEmployeeByCustomer($request)
    {
        $accounts = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_details = AccountDetail::query()->with('contractable')
            ->whereHasMorph('contractable', [
                Contract::class,
                OpeningContract::class,
                LiquidationContract::class,
                ServiceContract::class,
                ProjectContract::class,
            ], function ($sql) use ($request) {
                $sql->where('created_by', $request->employee_id);
            })
            ->whereIn('account_id', $accounts)->whereNotNull('customer_id');

        if ($request->startDate) {
            $start_date = Carbon::createFromFormat('d/m/Y', $request->startDate)->format('Y-m-d');
            $account_details->where('created_at', '>=', $start_date);
        }

        if ($request->startDate) {
            $end_date = Carbon::createFromFormat('d/m/Y', $request->startDate)->format('Y-m-d');
            $account_details->where('created_at', '<=', $end_date);
        }

        if ($request->customer_id) {
            $account_details->where('customer_id', $request->customer_id);
        }

        $account_details = $account_details->get();
        $newData = [];
        $result = 0;
        foreach ($account_details as $account_detail) {
            $customer = $account_detail->customer;
            if ($account_detail->type == 1) {
                $result += $account_detail->money_value_exchange;
            } else {
                $result -= $account_detail->money_value_exchange;
            }
            if (!isset($newData[$customer->id])) {
                $newData[$customer->id] = [
                    'id' => $customer->id,
                    'code' => $customer->code ?? '',
                    'fullname' => $customer->fullname ?? '',
                    'money_debt' => $result
                ];
            } else {
                $newData[$customer->id]['money_debt'] = $result;
            }
        }
        $data = collect(array_values($newData));
        if ($request->money_debt_from) {
            $data = $data->filter(function ($item) use ($request) {
                $money_from = str_replace(',', '', $request->money_debt_from);
                return $item['money_debt'] >= $money_from;
            });
        }
        if ($request->money_debt_to) {
            $data = $data->filter(function ($item) use ($request) {
                $money_to = str_replace(',', '', $request->money_debt_to);
                return $item['money_debt'] <= $money_to;
            });
        }
        return $data;
    }

    /**
     * @param $request
     * @param array $permissions
     * @return Builder
     */
    public static function getDataContract ($request, array $permissions = []) {

        $query = Contract::query()
            ->select('id', 'code', 'customer_id','type', 'status', 'cost_before_vat', 'created_by', 'valid_date', 'approved_date', DB::raw('"App\\\Contract" as contractable_type'))
            ->with([
                'support_accounting.departments.objectable.lead.info',
                'support_accounting.departments.employees.employee.info',
                'support_accounting.employees',
                'customer' => function ($q) {
                    $q->select('id', 'code', 'fullname');
                },
                'employee_create.info' => function ($q) {
                    $q->select('id', 'code', 'fullname', 'department_id')->with([
                        'department' => function ($q) {
                            $q->select('id', 'code', 'name');
                        }
                    ]);
                },
                'product_export_dones' => function ($q) {
                    $q->select('id', 'code', 'product_export_request_id', 'contract_id', 'sum_amount_after_extra', 'approved_time')->with([
                        'product_export_request' => function ($q) {
                            $q->select(['id', 'code']);
                        }
                    ]);
                },
                'borrow_sell_dones' => function ($q) {
                    $q->select('id', 'code', 'borrow_sell_request_id', 'contractable_id', 'contractable_type', 'sum_amount_after_extra', 'created_at')->with([
                        'parent' => function ($q) {
                            $q->select('id', 'code');
                        }
                    ]);
                },
                'account_details',
            ])->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', Contract::DON_HANG)->where('status', Contract::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', Contract::DON_HANG_THANH_LY)->where('status', Contract::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', Contract::HOP_DONG)->where('status', Contract::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', Contract::PL_BO_SUNG)->where('status', Contract::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', Contract::HOP_DONG_NGUYEN_TAC)->where('status', Contract::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', Contract::HOP_DONG_THANH_LY)->where('status', Contract::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->whereIn('status', [Contract::DA_THANH_LY, Contract::DA_QUYET_TOAN, Contract::DANG_QUYET_TOAN]);
                });
            })->orderBy('id', 'desc');

        return self::extracted($request, $query, $permissions, Contract::class);
    }

    /**
     * @param $request
     * @param array $permissions
     * @return Builder
     */
    public static function getDataServiceContract ($request, array $permissions = [])
    {
        $query = ServiceContract::query()
            ->whereIn('status', [6, 11, 12])
            ->select('id', 'code', 'customer_id', DB::raw('null as type'), 'status', 'cost_before_vat', 'created_by', 'valid_date', DB::raw('null as approved_date'), DB::raw('"App\\\Model\\\Sale\\\ServiceContract" as contractable_type'))
            ->with([
                'support_accounting.departments.objectable.lead.info',
                'support_accounting.departments.employees.employee.info',
                'support_accounting.employees',
                'customer' => function ($q) {
                    $q->select('id', 'code', 'fullname');
                },
                'employee_create.info' => function ($q) {
                    $q->select('id', 'code', 'fullname', 'department_id')->with([
                        'department' => function ($q) {
                            $q->select('id', 'code', 'name');
                        }
                    ]);
                },
                'account_details'
            ])->orderBy('id','desc');

        return self::extracted($request, $query, $permissions, ServiceContract::class);


    }

    /**
     * @param $request
     * @param array $permissions
     * @param bool $return_query
     * @return Builder
     */
    public static function getDataProjectContract ($request, array $permissions = [], bool $return_query = false)
    {
        $query = ProjectContract::query()->whereIn('status', [ProjectContract::CO_HIEU_LUC, ProjectContract::DA_THANH_LY, ProjectContract::DA_QUYET_TOAN])
            ->select('id', 'code', 'customer_id', DB::raw('null as type'), 'status', 'cost_before_vat', 'created_by', 'valid_date', DB::raw('null as approved_date'), DB::raw('"App\\\Model\\\Sale\\\ProjectContract" as contractable_type'))
            ->with([
                'support_accounting.departments.objectable.lead.info',
                'support_accounting.departments.employees.employee.info',
                'support_accounting.employees',
                'customer' => function ($q) {
                    $q->select('id', 'code', 'fullname');
                },
                'employee_create.info' => function ($q) {
                    $q->select('id', 'code', 'fullname', 'department_id')->with([
                        'department' => function ($q) {
                            $q->select('id', 'code', 'name');
                        }
                    ]);
                },
                'account_details'
            ])->orderBy('id','desc');

        return self::extracted($request, $query, $permissions, ProjectContract::class);
    }

    /**
     * @param $request
     * @param Builder $query
     * @param $permissions
     * @param $contractable_type
     * @return Builder
     */
    public static function extracted($request, Builder $query, $permissions, $contractable_type)
    {
        if ($request->contract_code) {
            $query->where('code', 'like', "%$request->contract_code%");
        }

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        $user = auth()->user();
        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query->where(function ($q) use ($request, $user) {
                $q->whereHas('employee_create.info', function ($q) use ($request, $user) {
                    $q->where('company_id', $user->info->company_id);
                });
            });
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $query->where(function ($q) use ($request, $user) {
                $q->whereHas('employee_create.info', function ($q) use ($request, $user) {
                    $q->where('department_id', $user->info->department_id);
                })->orWhereHas('support_accounting.departments', function ($q) use ($request, $user) {
                    $q->where('objectable_id', $user->info->department_id)->where('objectable_type', Department::class);
                });
            });
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query->where(function ($q) use ($request, $user) {
                $q->whereHas('employee_create.info', function ($q) use ($request, $user) {
                    $q->where('part_id', $user->info->part_id);
                });
            });
        } else {
            $query->where(function ($q) use ($request, $user) {
                $q->where('created_by', $user->id)->orWhereHas('support_accounting.employees', function ($q) use ($request, $user) {
                    $q->where('employee_id', $user->id);
                });
            });
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('employee_create.info', function ($q) use ($request) {
                    if ($request->company_id) {
                        $q->where('company_id', $request->company_id);
                    }
                    if ($request->department_id) {
                        $q->where('department_id', $request->department_id);
                    }
                    if ($request->part_id) {
                        $q->where('part_id', $request->part_id);
                    }
                })->orWhereHas('support_accounting.departments', function ($q) use ($request) {
                    if ($request->department_id) {
                        $q->where('department_id', $request->department_id);
                    }
                });
            });
        }

        if ($request->employee_id) {
            $query->where(function ($q) use ($request) {
                $q->where('created_by', $request->employee_id)
                ->orWhereHas('support_accounting.employees', function ($q) use ($request) {
                    $q->where('employee_id', $request->employee_id);
                })
                ->orWhereHas('support_accounting.departments.department_root.lead', function ($q) use ($request) {
                    $q->where('id', $request->employee_id);
                });
            });
//            $query->whereHas('account_details', function ($sql) use ($request) {
//                $sql->where('employee_id', $request->employee_id);
//            });

        }

        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
            if ($contractable_type == Contract::class) {
                $query->where(function ($q) use ($date_from) {
                    $q->where(function ($q) use ($date_from) {
                        $q->where(function ($q) use ($date_from) {
                            $q->whereIn('type', [Contract::HOP_DONG, Contract::PL_BO_SUNG, Contract::HOP_DONG_THANH_LY])->where('valid_date', '>=', $date_from);
                        })->orWhere(function ($q) use ($date_from) {
                            $q->whereNotIn('type', [Contract::HOP_DONG, Contract::PL_BO_SUNG, Contract::HOP_DONG_THANH_LY])->where('approved_date', '>=', $date_from);
                        });
                    })->orWhereHas('account_details', function ($q) use ($date_from) {
                        $q->where('invoiceable_date_accounting', '>=', $date_from);
                    });
                });
            } else if ($contractable_type == ServiceContract::class) {
                $query->where(function ($q) use ($date_from) {
                    $q->where('approved_date', '>=', $date_from)->orWhereHas('account_details', function ($q) use ($date_from) {
                        $q->where('invoiceable_date_accounting', '>=', $date_from);
                    });
                });
            } else {
                $query->where(function ($q) use ($date_from) {
                    $q->where('approved_time', '>=', $date_from)->orWhereHas('account_details', function ($q) use ($date_from) {
                        $q->where('invoiceable_date_accounting', '>=', $date_from);
                    });
                });
            }
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23::59:59');
            if ($contractable_type == Contract::class) {
                $query->where(function ($q) use ($date_to) {
                    $q->where(function ($q) use ($date_to) {
                        $q->where(function ($q) use ($date_to) {
                            $q->whereIn('type', [Contract::HOP_DONG, Contract::PL_BO_SUNG, Contract::HOP_DONG_THANH_LY])->where('valid_date', '>=', $date_to);
                        })->orWhere(function ($q) use ($date_to) {
                            $q->whereNotIn('type', [Contract::HOP_DONG, Contract::PL_BO_SUNG, Contract::HOP_DONG_THANH_LY])->where('approved_date', '>=', $date_to);
                        });
                    })->orWhereHas('account_details', function ($q) use ($date_to) {
                        $q->where('invoiceable_date_accounting', '<=', $date_to);
                    });
                });
            } else if ($contractable_type == ServiceContract::class) {
                $query->where(function ($q) use ($date_to) {
                    $q->where('approved_date', '<=', $date_to)->orWhereHas('account_details', function ($q) use ($date_to) {
                        $q->where('invoiceable_date_accounting', '<=', $date_to);
                    });
                });
            } else {
                $query->where(function ($q) use ($date_to) {
                    $q->where('approved_time', '<=', $date_to)->orWhereHas('account_details', function ($q) use ($date_to) {
                        $q->where('invoiceable_date_accounting', '<=', $date_to);
                    });
                });
            }
        }

        return $query;
    }

    /**
     * @param $request
     * @param Builder $query
     * @return Builder
     */
    public static function filterDate($request, Builder $query)
    {
        if (isset($request->date_from)) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
            $query->where('account_details.invoiceable_date_accounting', '>=', $date_from);
        }
        if (isset($request->date_to)) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23:59:59');
            $query->where('account_details.invoiceable_date_accounting', '<=', $date_to);
        }
        if (isset($request->year)) {
            $query->whereYear('account_details.invoiceable_date_accounting', $request->year);
        }

        if (isset($request->month)) {
            $query->whereMonth('account_details.invoiceable_date_accounting', $request->month);
        }

        return $query;
    }

    public static function permissionsByContract($request, $query, $permissions, $contractable_type = [FirmContract::class, WrServiceContract::class])
    {
        $user = auth()->user();
        $query->whereIn('account_details.contractable_type', $contractable_type);

        if (@$request->contract_code) {
            $query->where('account_details.contractable_code', 'like', "%$request->contract_code%");
        }

        if (@$request->customer_id) {
            $query->where('account_details.contract_customer_id', $request->customer_id);
        }

        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query->where('account_details.employee_company_id', $user->info->company_id);
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $query->where('account_details.employee_department_id', $user->info->department_id);
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query->where('account_details.employee_part_id', $user->info->part_id);
        } else {
            $query->where('account_details.employee_id', $user->id);
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            if ($request->company_id) {
                $query->where('account_details.employee_company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query->where('account_details.employee_department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query->where('account_details.employee_part_id', $request->part_id);
            }
        }

        if ($request->employee_id) {
            $query->where('account_details.employee_id', $request->employee_id);
        }

        return $query;
    }

    /**
     * @param $request
     * @param Builder $query
     * @return Builder
     */
    public static function filterCommon($request, Builder $query)
    {
        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->department_id) {
            $query->where('employee_department_id', $request->department_id);
        }

        if ($request->company_id) {
            $query->where('employee_company_id', $request->company_id);
        }

        $query->whereIn('contractable_type', [Contract::class, ServiceContract::class, ProjectContract::class]);

        return $query;
    }

    public static function groupQuery($query, $type_group = null)
    {
        if ($type_group == 'invoiceable') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type,'-',account_details.invoiceable_id,'-',account_details.invoiceable_type) as key_group"),

            ])->whereIn('account_details.invoiceable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.invoiceable_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.invoiceable_id', 'account_details.invoiceable_type');
        } else if ($type_group == 'invoice_employee') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type,'-',account_details.invoiceable_id,'-',account_details.invoiceable_type, '-', account_details.employee_id) as key_group"),

            ])->whereIn('account_details.invoiceable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.invoiceable_id')
                ->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.invoiceable_id', 'account_details.invoiceable_type', 'account_details.employee_id');
        } else if ($type_group == 'invoice_employee_revenue') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type,'-',account_details.invoiceable_id,'-',account_details.invoiceable_type, '-', account_details.employee_id) as key_group"),

            ])->whereIn('account_details.invoiceable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.invoiceable_id')
                ->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.invoiceable_id', 'account_details.invoiceable_type', 'account_details.employee_id');
        } else if ($type_group == 'invoice_employee_all') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type,'-',COALESCE(`billable_id`,`invoiceable_id`),'-',COALESCE(`billable_type`,`invoiceable_type`),'-', account_details.employee_id) as key_group"),
            ])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.invoiceable_id')
                ->whereNotNull('account_details.employee_id')
                ->where(function ($sql) {
                    $sql->whereIn('account_details.invoiceable_type', [ProductExport::class, BorrowSell::class])->orWhereIn('account_details.billable_type', [ProductExport::class, BorrowSell::class]);
                })
                ->whereNotIn('account_details.invoiceable_type', [ClosingEntry::class])
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.invoiceable_id', 'account_details.invoiceable_type', 'account_details.employee_id', 'account_details.billable_id', 'account_details.billable_type');
        } else if ($type_group == 'billable') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type, '-', account_details.billable_id, '-', account_details.billable_type) as key_group"),
            ])->whereIn('account_details.billable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotIn('account_details.invoiceable_type', [ClosingEntry::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.billable_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.billable_id', 'account_details.billable_type');
        } else if ($type_group == 'bill_employee') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type, '-', account_details.billable_id, '-', account_details.billable_type, '-', account_details.employee_id) as key_group"),
            ])->whereIn('account_details.billable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotIn('account_details.invoiceable_type', [ClosingEntry::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.billable_id')
                ->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.billable_id', 'account_details.billable_type', 'account_details.employee_id');
        } else if ($type_group == 'bill_employee_revenue') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type, '-', account_details.billable_id, '-', account_details.billable_type, '-', account_details.employee_id) as key_group"),
            ])->whereIn('account_details.billable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotIn('account_details.invoiceable_type', [ClosingEntry::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.billable_id')
                ->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.billable_id', 'account_details.billable_type', 'account_details.employee_id');
        } else if ($type_group == 'contract_employee') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type, '-', account_details.employee_id) as key_group"),
            ])->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.employee_id');
        } else if ($type_group == 'employee') {
            $query = $query->addSelect([
                'account_details.employee_id',
                'account_details.employee_id as key_group'
            ])->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.employee_id');
        } else  {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type) as key_group"),
            ])->whereNotNull('account_details.contractable_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type');
        }
        return $query;
    }


    public static function returnByGroup($request = null, $query, $type_return = 'array')
    {
        if ($type_return == 'paginate') {
            return $query->paginate($request->per_page, '', 'page', $request->current_page);;
        } else if ($type_return == 'collection') {
            return $query->get()->keyBy('key_group');
        } else if ($type_return == 'first') {
            $result = $query->first();
            return $result  ? $result->toArray() : [];
        } else {
            return $query->get()->keyBy('key_group')->toArray();
        }
    }

    /**
     * @param $request
     * @param string $type_group
     * @return array
     */
    public static function getCommissionEmployee($request, $permissions = [], string $type_group)
    {
        $works = Work::getByCode();
        $query = AccountDetail::query();
        if ($type_group == 'contract_employee') {
            $query->addSelect([
                DB::raw("SUM(CASE WHEN account_id = 148 AND type = 2 AND work_id = ".$works['TNST']." THEN money_value_exchange
                WHEN account_id = 148 AND type = 1 AND work_id = ".$works['TNST']." THEN (0 - money_value_exchange)
                ELSE 0 END) as has_3524_month"),

                DB::raw("SUM(CASE WHEN account_id = 117 AND type = 2 AND work_id = ".$works['TNST']." THEN money_value_exchange
                WHEN account_id = 117 AND type = 1 AND work_id = ".$works['TNST']." THEN (0 - money_value_exchange)
                ELSE 0 END) as has_335_month"),

                DB::raw("SUM(CASE WHEN account_id = 148 AND type = 2 AND work_id = ".$works['TNSQ']."  THEN money_value_exchange
                WHEN account_id = 148 AND type = 1 AND work_id = ".$works['TNSQ']." THEN (0 - money_value_exchange)
                ELSE 0 END) as has_3524_quarter"),

                DB::raw("SUM(CASE WHEN account_id = 117 AND type = 2 AND work_id = ".$works['TNSQ']." THEN money_value_exchange
                WHEN account_id = 117 AND type = 1 AND work_id = ".$works['TNSQ']." THEN (0 - money_value_exchange)
                ELSE 0 END) as has_335_quarter"),
            ]);
        } else {
            if ($type_group == 'invoice_employee') {
                $column = 'invoiceable_type';
            } else {
                $column = 'billable_type';
            }
            $query->addSelect([
                DB::raw(str_replace([':column'], [$column], "(SUM(CASE WHEN account_id = 148 AND type = 2 AND work_id = ".$works['TNST']." AND :column IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                 - SUM(CASE WHEN account_id = 148 AND type = 1 AND work_id = ".$works['TNST']." AND :column IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)) as has_3524_month")),

                DB::raw(str_replace([':column'], [$column],"(SUM(CASE WHEN account_id = 117 AND type = 2 AND work_id = ".$works['TNST']." AND :column IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                 - SUM(CASE WHEN account_id = 117 AND type = 1 AND work_id = ".$works['TNST']." AND :column IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)) as has_335_month")),

                DB::raw(str_replace([':column'], [$column], "(SUM(CASE WHEN account_id = 148 AND type = 2 AND work_id = ".$works['TNSQ']." AND :column IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                 - SUM(CASE WHEN account_id = 148 AND type = 1 AND work_id = ".$works['TNSQ']." AND :column IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)) as has_3524_quarter")),

                DB::raw(str_replace([':column'], [$column], "(SUM(CASE WHEN account_id = 117 AND type = 2 AND work_id = ".$works['TNSQ']." AND :column IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                 - SUM(CASE WHEN account_id = 117 AND type = 1 AND work_id = ".$works['TNSQ']." AND :column IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)) as has_335_quarter")),
            ]);
        }

        if ($type_group == 'contract_employee') {
            $query->where(function ($sql) {
                $sql->whereNotIn('contract_type', [7,8])->orWhereNull('contract_type');
            });
        }
        if ($type_group == 'invoice_employee' || $type_group == 'bill_employee') {
            $query->whereIn('contract_type', [7,8]);
        }


        $query->whereIn('account_id', [117,148]);

        $query = self::permissionsByContract($request, $query, $permissions);

        $query = self::groupQuery($query, $type_group);

        $query = self::filterDate($request, $query);

        return self::returnByGroup($request, $query);

    }

    public static function getDataAdBonusByContract($request = null, $permissions = [], $type_return = 'array')
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()->with(['contractable'])
            ->select([
                'contractable_id',
                'contractable_type',
                'contract_type',

                DB::raw("(SUM(CASE WHEN work_id = ".$works['CPTTKD']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CPTTKD']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_cost"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['DCTG']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['DCTG']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as extra"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['CPBH']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CPBH']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as cost_sale"),
            ]);

        $query->where('account_id', 117);

        if (count($permissions) > 0) {
            $query = self::permissionsByContract($request, $query, $permissions);
        } else {
            $query = self::filterCommon($request, $query);
        }

        $query->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class]);

        if ($request->request_type == 'rule_contract') {
            $query->where('contract_type', 3);
        } else {
            $query->where(function ($sql) {
                $sql->where('contract_type', '!=', 3)->orWhereNull('contract_type');
            });
        }

        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query);

        $query->havingRaw('(commission_cost + extra + diff_employee + commission_month + commission_quarter + cost_sale) != 0');

        return self::returnByGroup($request, $query, $type_return);
    }

    public static function getDataRevenueByContract($request, $params) {
        $string_511 = $params['string_511'] ?? '';
        $string_521 = $params['string_521'] ?? '';

        $arr_revenue_real_export = $string_511.',191,192';
        $arr_revenue_real_income = $string_511.','.$string_521;

        $string_all = $arr_revenue_real_export.','.$arr_revenue_real_income;
        $arr_all = array_unique(explode(',', $string_all));

        $query = AccountDetail::query()
            ->select([
                'contractable_id',
                'contractable_type',
                DB::raw("(SUM(CASE WHEN account_id IN  (".$arr_revenue_real_export.") AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN account_id IN  (".$arr_revenue_real_export.") AND type = 1 THEN money_value_exchange ELSE 0 END)) as revenue_real_export"),
                DB::raw("(SUM(CASE WHEN account_id IN  (".$arr_revenue_real_income.") AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN account_id IN  (".$arr_revenue_real_income.") AND type = 1 THEN money_value_exchange ELSE 0 END)) as revenue_real_income"),

            ]);

        $query->whereIn('account_id', $arr_all);

        if ($request->request_type == 'not_rule_contract') {
            $query->where(function ($sql) {
                $sql->where('contract_type', '!=', 3)->orWhereNull('contract_type');
            });
        }
        $query->whereNotIn('invoiceable_type', [ClosingEntry::class]);
        $query = self::groupQuery($query);

        return self::returnByGroup($request, $query);

    }

    public static function getSummaryBonusBusinessReport($request = null, $permissions = [])
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()
            ->select([
                DB::raw("COALESCE(SUM(CASE WHEN work_id = ".$works['CPTTKD']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CPTTKD']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END), 0) as commission_cost"),

                DB::raw("COALESCE(SUM(CASE WHEN work_id = ".$works['DCTG']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['DCTG']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END), 0) as extra"),

                DB::raw("COALESCE(SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END), 0) as diff_employee"),

                DB::raw("COALESCE(SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END), 0) as commission_month"),

                DB::raw("COALESCE(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END), 0) as commission_quarter"),

                DB::raw("COALESCE(SUM(CASE WHEN work_id = ".$works['CPBH']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CPBH']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END), 0) as cost_sale"),
            ]);

        $query->where('account_id', 117);
        if (count($permissions) > 0) {
            $query = self::permissionsByContract($request, $query, $permissions);
        } else {
            $query = self::filterCommon($request, $query);
        }

        $query->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class]);

        if ($request->request_type == 'rule_contract') {
            $query->where('contract_type', 3);
        } else {
            $query->where(function ($sql) {
                $sql->where('contract_type', '!=', 3)->orWhereNull('contract_type');
            });
        }

        $query = self::filterDate($request, $query);

        return $query->first()->toArray();
    }

    public static function getDataAdBonusByInvoice($request = null, $permissions = [], $type_return = 'array')
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()->with(['invoiceable'])
            ->select([
                'contractable_id',
                'contractable_type',
                'invoiceable_id',
                'invoiceable_type',

                DB::raw(str_replace([':work_id', ':as_name'], [$works['CPTTKD'], 'commission_cost'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['DCTG'], 'extra'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['CLNVKD'], 'diff_employee'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['TNST'], 'commission_month'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['TNSQ'], 'commission_quarter'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['CPBH'], 'cost_sale'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

            ]);
        $query->where('account_id', 117);

        if ($request->request_type == 'rule_contract') {
            $query->where('contract_type', '=', 3);
        }

        if (count($permissions) > 0) {
            $query = self::permissionsByContract($request, $query, $permissions);
        } else {
            $query = self::filterCommon($request, $query);
        }

        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query, 'invoiceable');

        return self::returnByGroup($request, $query, $type_return);
    }

    public static function getDataRevenueByInvoice($request = null, $params = [])
    {
        $string_511 = $params['string_511'];
        $string_521 = $params['string_521'];

        $arr_revenue_real_export = $string_511.',191,192';
        $arr_revenue_real_income = $string_511.','.$string_521;
        $string_all = $arr_revenue_real_export.','.$arr_revenue_real_income;
        $arr_all = array_unique(explode(',', $string_all));

        $query = AccountDetail::query()
            ->select([
                'contractable_id',
                'contractable_type',
                'invoiceable_id',
                'invoiceable_type',
                DB::raw("(SUM(CASE WHEN account_id IN  (".$arr_revenue_real_export.") AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN account_id IN (".$arr_revenue_real_export.") AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as revenue_real_export"),

                DB::raw("(SUM(CASE WHEN account_id IN  (".$arr_revenue_real_income.") AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN account_id IN  (".$arr_revenue_real_income.") AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as revenue_real_income"),

            ]);

        $query->whereIn('account_id', $arr_all);

        if ($request->request_type == 'rule_contract') {
            $query->where('contract_type', '=', 3);
        }

        $query = self::groupQuery($query, 'invoiceable');

        return self::returnByGroup($request, $query);
    }

    public static function getDataRevenueByBill($request = null, $params = [])
    {
        $string_511 = $params['string_511'];
        $string_521 = $params['string_521'];

        $arr_revenue_real_export = $string_511.',191,192';
        $arr_revenue_real_income = $string_511.','.$string_521;
        $string_all = $arr_revenue_real_export.','.$arr_revenue_real_income;
        $arr_all = array_unique(explode(',', $string_all));

        $query = AccountDetail::query()
            ->select([
                'contractable_id',
                'contractable_type',
                'billable_id',
                'billable_type',
                DB::raw("(SUM(CASE WHEN account_id IN  (".$arr_revenue_real_export.") AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN account_id IN (".$arr_revenue_real_export.") AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as revenue_real_export"),

                DB::raw("(SUM(CASE WHEN account_id IN  (".$arr_revenue_real_income.") AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN account_id IN  (".$arr_revenue_real_income.") AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as revenue_real_income"),

            ]);

        $query->whereIn('account_id', $arr_all);

        if ($request->request_type == 'rule_contract') {
            $query->where('contract_type', '=', 3);
        }

        $query = self::groupQuery($query, 'billable');

        return self::returnByGroup($request, $query);
    }

    public static function getDataAdBonusByBill($request = null, $permissions = [], $type_return = 'array')
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()->with(['billable'])
            ->select([
                'contractable_id',
                'contractable_type',
                'billable_id',
                'billable_type',

                DB::raw(str_replace([':work_id', ':as_name'], [$works['CPTTKD'], 'commission_cost'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['DCTG'], 'extra'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['CLNVKD'], 'diff_employee'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['TNST'], 'commission_month'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['TNSQ'], 'commission_quarter'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['CPBH'], 'cost_sale'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

            ]);

        $query->where('account_id', 117);

        if ($request->request_type == 'rule_contract') {
            $query->where('contract_type', '=', 3);
        }

        if (count($permissions) > 0) {
            $query = self::permissionsByContract($request, $query, $permissions);
        } else {
            $query = self::filterCommon($request,  $query);
        }

        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query, 'billable');

        return self::returnByGroup($request, $query, $type_return);
    }

    public static function getDataAdBonusByContractEmployee($request = null, $permissions = [], $type_return = 'array')
    {
        $works  = Work::getByCode();
        $query = AccountDetail::query()->with(['contractable.customer', 'obj_employee.info'])
            ->select([
                'contractable_id',
                'contractable_type',
                'employee_id',

                DB::raw("(SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter"),

            ]);
        $query->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->where('account_id', 117);

        if ($request->request_type == 'not_rule_contract') {
            $query->where(function ($sql) {
                $sql->where('contract_type', '!=', 3)->orWhereNull('contract_type');
            });
        }

        if (count($permissions) > 0) {
            $query = self::permissionsByContract($request, $query, $permissions);
        } else {
            $query = self::filterCommon($request,  $query);
        }

        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query, 'contract_employee');

        return self::returnByGroup($request, $query, $type_return);
    }

    public static function getDataAdBonusByInvoiceEmployeeAll($request = null, $permissions = [], $type_return = 'array')
    {
        $query = AccountDetail::query()->with(['contractable.customer', 'obj_employee.info.department', 'billable', 'invoiceable'])
            ->select([
                'contractable_id',
                'contractable_type',
                'invoiceable_id',
                'invoiceable_type',
                'employee_id',
                'billable_id',
                'billable_type',
            ]);

        $query->where('account_id', 117);
        if (count($permissions) > 0) {
            $query = self::permissionsByContract($request, $query, $permissions);
        } else {
            $query = self::filterCommon($request,  $query);
        }

        if ($request->request_type == 'rule_contract') {
            $query->where('contract_type', '=', 3);
        }

        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query, 'invoice_employee_all');

        return self::returnByGroup($request, $query, $type_return);
    }

    public static function getDataAdBonusByBillEmployeeAll($request = null, $permissions = [], $type_return = 'array')
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()->with(['contractable.customer', 'obj_employee.info.department', 'billable'])
            ->select([
                'contractable_id',
                'contractable_type',
                'invoiceable_id',
                'invoiceable_type',
                'employee_id',
                'billable_id',
                'billable_type',
                'account_id',

                DB::raw("(SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND account_id = 117 AND type = 2 AND (invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') OR billable_type In ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell')) THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND account_id = 117 AND type = 1 AND (invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') OR billable_type In ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell')) THEN money_value_exchange ELSE 0 END)) as diff_employee"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 2 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 1 AND (invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') OR billable_type In ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell')) THEN money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 2 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 1 AND (invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') OR billable_type In ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell')) THEN money_value_exchange ELSE 0 END)) as commission_quarter"),

            ]);

        $query->where('account_id', 117);
        if (count($permissions) > 0) {
            $query = self::permissionsByContract($request, $query, $permissions);
        } else {
            $query = self::filterCommon($request,  $query);
        }

        if ($request->request_type == 'rule_contract') {
            $query->where('contract_type', '=', 3);
        }

        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query, 'invoice_employee_all');

        return self::returnByGroup($request, $query, $type_return);
    }

    public static function getDataAdBonusByInvoiceEmployee($request = null, $permissions = [], $type_return = 'array')
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()->with(['contractable.customer', 'obj_employee.info', 'invoiceable.parent'])
            ->select([
                'contractable_id',
                'contractable_type',
                'invoiceable_id',
                'invoiceable_type',
                'employee_id',

                DB::raw("(SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND account_id = 117 AND type = 2 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND account_id = 117 AND type = 1 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)) as diff_employee"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 2 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 1 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 2 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 1 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)) as commission_quarter"),

            ]);

        $query->where('account_id', 117);

        if (count($permissions) > 0) {
            $query = self::permissionsByContract($request, $query, $permissions);
        } else {
            $query = self::filterCommon($request,  $query);
        }

        if ($request->request_type == 'rule_contract') {
            $query->where('contract_type', '=', 3);
        }

        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query, 'invoice_employee');

        return self::returnByGroup($request, $query, $type_return);
    }

    public static function getDataAdBonusByBillEmployee($request = null, $permissions = [], $type_return = 'array')
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()->with(['contractable.customer', 'obj_employee.info', 'billable.parent'])
            ->select([
                'contractable_id',
                'contractable_type',
                'billable_id',
                'billable_type',
                'employee_id',

                DB::raw(str_replace([':work_id', ':as_name'], [$works['CLNVKD'], 'diff_employee'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 AND billable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 AND billable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['TNST'], 'commission_month'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 AND billable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 AND billable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),

                DB::raw(str_replace([':work_id', ':as_name'], [$works['TNSQ'], 'commission_quarter'], "(SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 2 AND billable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = :work_id AND account_id = 117 AND type = 1 AND billable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell') THEN money_value_exchange ELSE 0 END)
                ) as :as_name")),
            ]);

        $query->where('account_id', 117);

        if (count($permissions) > 0) {
            $query = self::permissionsByContract($request, $query, $permissions);
        } else {
            $query = self::filterCommon($request,  $query);
        }

        if ($request->request_type == 'rule_contract') {
            $query->where('contract_type', '=', 3);
        }
        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query, 'bill_employee');

        return self::returnByGroup($request, $query, $type_return);
    }

    public static function getRevenueRealExport($request = null, $arr_511)
    {
        $arr_revenue_real_export = array_merge($arr_511, [192, 191]);
        $query = AccountDetail::query()
            ->select([
                'contractable_id',
                'contractable_type',
                DB::raw("(SUM(CASE WHEN account_id IN  (".$arr_revenue_real_export.") AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN account_id IN  (".$arr_revenue_real_export.") AND type = 1 THEN money_value_exchange ELSE 0 END)) as revenue_real_export")

            ]);

        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query);

        return self::returnByGroup($request, $query);
    }

    public static function getRevenueAdContract($request, $permissions = [])
    {
        $ac_income_moneys = AccountDetail::getAccountChild(131, true);
        $ac_511 = AccountDetail::getAccountChild(511, true);
        $ac_521 = AccountDetail::getAccountChild(521, true);

        $query = AccountDetail::query()->with(['contractable'])
            ->select([
            'account_details.contractable_id',
            'account_details.contractable_type',
            'account_details.invoiceable_id',
            'account_details.invoiceable_type',
            'account_details.billable_id',
            'account_details.billable_type',
            'account_details.contract_type',
            'cus.fullname as customer_name',
            'cus.code as customer_code',
            'em_info.fullname as employee_name',
            'dept.name as department_name',
            DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type) as key_group"),
        ])
        ->leftJoin('customers as cus', 'account_details.contract_customer_id', '=', 'cus.id')
        ->leftjoin('employees as em', 'account_details.contract_created_by', '=', 'em.id')
        ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
        ->leftJoin('departments as dept', 'em_info.department_id', '=', 'dept.id');

        $query->whereIn('account_details.account_id', array_merge($ac_income_moneys, $ac_511, $ac_521, [191,192]));
        $query->where(function ($sql) {
            $sql->where('account_details.contract_type','!=', 3)->orWhereNull('account_details.contract_type');
        })->whereNotNull('account_details.contractable_id');

        $user = auth()->user();
        $query->whereIn('account_details.contractable_type', [FirmContract::class, WrServiceContract::class]);

        if (@$request->contract_code) {
            $query->where('account_details.contractable_code', 'like', "%$request->contract_code%");
        }

        if (@$request->customer_id) {
            $query->where('account_details.contract_customer_id', $request->customer_id);
        }

        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query->where('account_details.company_id', $user->info->company_id);
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $query->where('account_details.department_id', $user->info->department_id);
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query->where('account_details.part_id', $user->info->part_id);
        } else {
            $query->where('account_details.contract_created_by', $user->id);
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            if ($request->company_id) {
                $query->where('account_details.company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query->where('account_details.department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query->where('account_details.part_id', $request->part_id);
            }
        }

        if ($request->employee_id) {
            $query->where('account_details.contract_created_by', $request->employee_id);
        }

        $query = self::filterDate($request, $query);

        return $query;
    }

    public static function getRevenueAdRuleContract($request, $permissions = [], $type_group = '')
    {
        $ac_income_moneys = AccountDetail::getAccountChild(131, true);
        $ac_511 = AccountDetail::getAccountChild(511, true);
        $ac_521 = AccountDetail::getAccountChild(521, true);
        $table = 'ac';
        if ($type_group == 'billable') {
            $table = 'ac1';
        }
        $query = AccountDetail::query()->from('account_details as '.$table)
            ->select([
                $table.'.contractable_id',
                $table.'.contractable_type',
                $table.'.invoiceable_id',
                $table.'.invoiceable_type',
                $table.'.billable_id',
                $table.'.billable_type',
                $table.'.contract_type',
            'cus.fullname as customer_name',
            'cus.code as customer_code',
            'em_info.fullname as employee_name',
            'dept.name as department_name',
            DB::raw("CONCAT($table.contractable_id,'-', $table.contractable_type,'-',COALESCE(`billable_id`,`invoiceable_id`),'-',COALESCE(`billable_type`,`invoiceable_type`)) as key_group"),
        ])
        ->leftJoin('customers as cus', $table.'.contract_customer_id', '=', 'cus.id')
        ->leftjoin('employees as em', $table.'.contract_created_by', '=', 'em.id')
        ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
        ->leftJoin('departments as dept', 'em_info.department_id', '=', 'dept.id');

        $query->whereIn($table.'.account_id', array_merge($ac_income_moneys, $ac_511, $ac_521, [191,192]));
        if ($type_group == 'invoiceable') {
            $query->whereIn($table.'.invoiceable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotNull('invoiceable_id')
            ->groupBy($table.'.contractable_id', $table.'.contractable_type', $table.'.invoiceable_id', $table.'.invoiceable_type');
        } else {
            $query->whereIn($table.'.billable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotNull('billable_id')
            ->groupBy($table.'.contractable_id', $table.'.contractable_type', $table.'.billable_id', $table.'.billable_type');
        }
        $query->where($table.'.contract_type', 3)->whereNotNull($table.'.contractable_id');

        $user = auth()->user();
        $query->whereIn($table.'.contractable_type', [Contract::class, ServiceContract::class, ProjectContract::class]);

        if (@$request->contract_code) {
            $query->where($table.'.contractable_code', 'like', "%$request->contract_code%");
        }

        if (@$request->customer_id) {
            $query->where($table.'.contract_customer_id', $request->customer_id);
        }

        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query->where($table.'.company_id', $user->info->company_id);
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $query->where($table.'.department_id', $user->info->department_id);
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query->where($table.'.part_id', $user->info->part_id);
        } else {
            $query->where($table.'.contract_created_by', $user->id);
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            if ($request->company_id) {
                $query->where($table.'.company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query->where($table.'.department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query->where($table.'.part_id', $request->part_id);
            }
        }

        if ($request->employee_id) {
            $query->where($table.'.contract_created_by', $request->employee_id);
        }

        if (isset($request->date_from)) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
            $query->where($table.'.invoiceable_date_accounting', '>=', $date_from);
        }
        if (isset($request->date_to)) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23:59:59');
            $query->where($table.'.invoiceable_date_accounting', '<=', $date_to);
        }

        return $query;
    }

    public static function getCommissionContract($request, $permissions = [], $type_group = 'contractable')
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()
            ->select([
                'contractable_id',
                'contractable_type',
                'contract_type',
                DB::raw("SUM(CASE WHEN account_id = 148 AND type = 2 AND work_id = ".$works['TNST']." THEN money_value_exchange
                WHEN account_id = 148 AND type = 1 AND work_id = ".$works['TNST']." THEN (0 - money_value_exchange)
                ELSE 0 END) as has_3524_month"),

                DB::raw("SUM(CASE WHEN account_id = 117 AND type = 2 AND work_id = ".$works['TNST']." THEN money_value_exchange
                WHEN account_id = 117 AND type = 1 AND work_id = ".$works['TNST']." THEN (0 - money_value_exchange)
                ELSE 0 END) as has_335_month"),

                DB::raw("SUM(CASE WHEN account_id = 148 AND type = 2 AND work_id = ".$works['TNSQ']." THEN money_value_exchange
                WHEN account_id = 148 AND type = 1 AND work_id = ".$works['TNSQ']." THEN (0 - money_value_exchange)
                ELSE 0 END) as has_3524_quarter"),

                DB::raw("SUM(CASE WHEN account_id = 117 AND type = 2 AND work_id = ".$works['TNSQ']." THEN money_value_exchange
                WHEN account_id = 117 AND type = 1 AND work_id = ".$works['TNSQ']." THEN (0 - money_value_exchange)
                ELSE 0 END) as has_335_quarter"),
            ]);

        $query->whereIn('account_id', [117,148]);


        if ($type_group == 'contractable') {
            $query->where(function ($sql) {
                $sql->whereNotIn('contract_type', [7,8])->orWhereNull('contract_type');
            });
        }
        if ($type_group == 'invoiceable' || $type_group == 'billable') {
            $query->whereIn('contract_type', [7,8]);
        }

        $query = self::permissionsByContract($request, $query, $permissions);

        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query, $type_group);

        return self::returnByGroup($request, $query);
    }

    public static function getAccountChild($number, $return_array = false)
    {
        $account_parent = Account::query()->where('identify_number', $number)->first();
        $account_child = Account::query()->where('identify_number_parent', $number)->get()->pluck('id')->toArray();
        array_push($account_child, $account_parent->id);
        if ($return_array) {
            return $account_child;
        }
        return implode(',', $account_child);
    }

    public static function getCostEmployees($request)
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()
            ->select([
                'contractable_id',
                'contractable_type',
                'employee_id',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter"),
            ])
            ->where('account_id', 117)
            ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->whereNotNull('contractable_id')
            ->whereNotNull('employee_id');

        $query->groupBy('employee_id');

        $query = self::filterDate($request, $query);

        return $query->get()->keyBy('employee_id');
    }

    public static function getCostDepartments($request)
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()
            ->select([
                DB::raw("CONCAT(contractable_id,'-',contractable_type,'-',obj_department_id) as key_department"),
                'contractable_id',
                'contractable_type',
                'obj_department_id',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['CPBH']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CPBH']." AND type = 1 THEN money_value_exchange ELSE 0 END)
                ) as rick_fund"),
            ])
            ->where('account_id', 117)
            ->whereNotNull('contractable_id')
            ->whereNotNull('obj_department_id')
            ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->groupBy('obj_department_id');


        $query = self::filterDate($request, $query);

        return $query->get()->keyBy('obj_department_id')->toArray();
    }

    /**
     * @param $request
     * @param array $permissions
     * @return Builder[]|Collection
     */
    public static function getDataDepartment($request, array $permissions = [])
    {
        $user = auth()->user();
        $info = $user->info;

        $query = Department::query()
            ->with([
                'parts',
                'members' => function ($q) use ($request, $user, $permissions) {
                    $q->whereHas('employee_system', function ($sql) use ($request, $user, $permissions) {
                        if (!($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part'])) {
                            $sql->where('id', $user->id);
                        }
                        if ($permissions['is_part'] && $user->info->part_id) {
                            $sql->whereHas('info', function ($q) use ($user) {
                                $q->where('part_id', $user->info->part_id);
                            });
                        }
                        if ($request->employee_id) {
                            $sql->where('id', $request->employee_id);
                        }
                    })->get();
                },
            ])
            ->where('status', 1);


        if ($permissions['is_all_company']) {
        } else if ($permissions['is_company']) {
            $query->where('company_id', $info->company_id);
        } else if ($permissions['is_department']) {
            $query->where('id', $info->department_id);
        } else if ($permissions['is_part']) {
            $query->whereHas('parts', function ($q) use ($request, $info) {
                $q->where('id', $info->part_id);
            });
        } else {
            $query->whereHas('members', function ($sql) use ($request, $user) {
                $sql->whereHas('employee_system', function ($q) use ($request, $user) {
                    $q->where('id', $user->id);
                });
            });
        }

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('id', $request->department_id);
        }

        if ($request->part_id) {
            $query->whereHas('parts', function ($q) use ($request) {
                $q->where('id', $request->part_id);
            });
        }

        if ($request->employee_id) {
            $query->whereHas('members', function ($sql) use ($request) {
                $sql->whereHas('employee_system', function ($q) use ($request) {
                    $q->where('id', $request->employee_id);
                });
            });
        }

        return $query->get();


    }


    /**
     * @param $number_account
     * @param $type
     * @param $contractable_id
     * @param $contractable_type
     * @return Builder|Model|object
     */
    public static function getSumByAccountNumber($number_account, $type, $contractable_id, $contractable_type)
    {
        $account = Account::query()->where('identify_number', $number_account)->first();
        return AccountDetail::query()
            ->where('account_id', $account->id)
            ->where('contractable_id', $contractable_id)
            ->where('contractable_type', $contractable_type)
            ->where('type', $type)
            ->sum('money_value_exchange');
    }

    /**
     * @return mixed
     */
    public static function getDataAdPaymentEmployee($request)
    {
        $account_id = $request->account_id;
        $works = Work::getByCode();
        $query = AccountDetail::query()->with(['obj_employee.info'])
            ->select([
                'employee_id',

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TT']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TT']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_bonus_quarter"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as delivery_money"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['CPTTKD']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CPTTKD']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as market_cost"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['CPK']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CPK']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as other_cost"),

            ]);
        $query->where('employee_company_id', auth()->user()->info->company_id);

        if ($request->department_id) {
            $query->where('employee_department_id', $request->department_id);
        }

        if ($account_id) {
            $query->where('account_id', $account_id);
        }

        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->get_employee) {
            $query->whereIn('account_id', [305, 116]);
        }

        $query = self::groupQuery($query, 'employee');

        return self::returnByGroup(null, $query, 'collection');
    }




    public static function getRevenueContract($request, $permissions, $type_group = 'contract_employee')
    {
        $ac_511 = self::getAccountChild(511, true);
        $string_ac_511 = implode(',', $ac_511);

        $ac_521 = self::getAccountChild(521, true);
        $string_ac_521 = implode(',', $ac_521);

        $income_moneys = AccountDetail::getAccountChild(131, true);
        $string_income_moneys = implode(',', $income_moneys);
        $now = Carbon::now();
        if ($request->year) {
            $now = $now->year($request->year);
        }
        if ($request->month) {
            $now = $now->month($request->month);
        }
        $date_from = $now->startOfMonth()->format('Y-m-d 00:00:00');
        $date_to = $now->endOfMonth()->format('Y-m-d 23:59:59');

        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
        }
        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23:59:59');
        }

        $query = AccountDetail::query()
            ->select([
                'contractable_id',
                'contractable_type',

                DB::raw(str_replace([":date_from", ":date_to"], [$date_from, $date_to], "SUM(CASE WHEN account_id IN (".$string_ac_511.",191,192) AND type = 2 AND date(invoiceable_date_accounting) >= ':date_from' AND date(invoiceable_date_accounting) <= ':date_to' THEN money_value_exchange
                WHEN account_id IN (".$string_ac_511.",191,192) AND type = 1 AND date(invoiceable_date_accounting) >= ':date_from' AND date(invoiceable_date_accounting) <= ':date_to' THEN (0 - money_value_exchange) ELSE 0 END) as revenue_contract")),

                // DB::raw(str_replace([":date_from"], [$date_from], "SUM(CASE WHEN account_id IN (".$string_ac_511.",".$string_ac_521.") AND type = 2 AND date(invoiceable_date_accounting) >= ':date_from' THEN money_value_exchange WHEN account_id IN (".$string_ac_511.",".$string_ac_521.") AND type = 1 AND date(invoiceable_date_accounting) >= ':date_from' THEN (0 - money_value_exchange) ELSE 0 END) as actual_sale")),
                DB::raw("SUM(CASE WHEN account_id IN (".$string_ac_511.",".$string_ac_521.") AND type = 2 THEN money_value_exchange WHEN account_id IN (".$string_ac_511.",".$string_ac_521.") AND type = 1 THEN (0 - money_value_exchange) ELSE 0 END) as actual_sale"),
                DB::raw(str_replace([":date_from", ":date_to"], [$date_from, $date_to], "(SUM(CASE WHEN account_id IN  (".$string_income_moneys.") AND type = 2
                AND date(invoiceable_date_accounting) >= ':date_from' AND date(invoiceable_date_accounting) <= ':date_to'
                AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport', 'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning') THEN money_value_exchange ELSE 0 END )) as temporary_income")),

                DB::raw(str_replace([":date_from", ":date_to"], [$date_from, $date_to], "(SUM(CASE WHEN account_id IN (".$string_income_moneys.") AND type = 1
                AND (
                    (invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') AND invoice_type = 2)
                    OR
                    (invoiceable_type = 'App\\\Model\\\Accounting\\\DeclareDebtBeginning')
                )
                AND date(invoiceable_date_accounting) >= ':date_from' AND date(invoiceable_date_accounting) <= ':date_to'
                THEN money_value_exchange ELSE 0 END )) as total_131_debt")),

                DB::raw("SUM(CASE WHEN account_id = 182 AND type = 2 THEN money_value_exchange ELSE 0 END) as amount_after_extra")
            ]);

        $query->whereIn('account_id', array_merge($ac_511, $ac_521, $income_moneys));

        if ($type_group == 'contractable' || $type_group == 'contract_employee') {
            $query->where(function ($sql) {
                $sql->where('contract_type','!=', 3)->orWhereNull('contract_type');
            });
        } else {
            if ($type_group == 'invoiceable' || $type_group == 'billable' || $type_group == 'invoice_employee_revenue' || $type_group == 'bill_employee_revenue') {
                $query->where('contract_type', 3);
            }
        }

        if (@$request->contract_code) {
            $query->where('contractable_code', 'like', "%$request->contract_code%");
        }

        if (@$request->customer_id) {
            $query->where('contract_customer_id', $request->customer_id);
        }

        if ($request->type == 'contract') {
            $user = auth()->user();
            if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
            } else if (isset($permissions['is_company']) && $permissions['is_company']) {
                $query->where('company_id', $user->info->company_id);
            } else if (isset($permissions['is_department']) && $permissions['is_department']) {
                $query->where('department_id', $user->info->department_id);
            } else if (isset($permissions['is_part']) && $permissions['is_part']) {
                $query->where('part_id', $user->info->part_id);
            } else {
                $query->where(function ($sql) use ($user) {
                    $sql->where('contract_created_by', $user->id)->orWhere('employee_id', $user->id);
                });
            }
            if ($request->company_id) {
                $query->where('company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query->where('department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query->where('part_id', $request->part_id);
            }

            $query = self::filterDate($request, $query);
        } else {
            $user = auth()->user();
            if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
            } else if (isset($permissions['is_company']) && $permissions['is_company']) {
                $query->where('employee_company_id', $user->info->company_id);
            } else if (isset($permissions['is_department']) && $permissions['is_department']) {
                $query->where('employee_department_id', $user->info->department_id);
            } else if (isset($permissions['is_part']) && $permissions['is_part']) {
                $query->where('employee_part_id', $user->info->part_id);
            } else {
                $query->where('employee_id', $user->id);
            }

            if ($request->company_id) {
                $query->where('employee_company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query->where('employee_department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query->where('employee_part_id', $request->part_id);
            }
            if ($request->employee_id) {
                $query->where('employee_id', $request->employee_id);
            }
        }

        $query = self::groupQuery($query, $type_group);

        return self::returnByGroup($request, $query);

    }

    public static function getEmployeeCommissionContracts($request, $permissions = [], $type_return = 'collection')
    {
        $query = DB::table('account_details as ad')
            ->select([
            'ad.employee_id as employee_id',
            'ad.contractable_id as contractable_id',
            'ad.contractable_type as contractable_type',
            'ad.invoiceable_id as invoiceable_id',
            'ad.invoiceable_type as invoiceable_type',
            'ad.billable_id as billable_id',
            'ad.billable_type as billable_type',
            'ad.contract_type as contract_type',
            'cus.fullname as customer_name',
            'cus.code as customer_code',
            'dept.id as department_id',
            'dept.name as department_name',
            'em_info.fullname as employee_name',
            'em_info.code as employee_code',
            'em_info.ssn as employee_ssn',
            'em_info.email as employee_email',

            DB::raw("COALESCE(ad.billable_id,ad.invoiceable_id) as exportable_id"),
            DB::raw("COALESCE(ad.billable_type,ad.invoiceable_type) as exportable_type"),
            DB::raw("COALESCE(pe1.product_export_request_id,br1.borrow_sell_request_id,pe.product_export_request_id,br.borrow_sell_request_id) as exportable_request_id"),
            DB::raw("COALESCE(pe1.approved_time,br1.created_at, pe.approved_time, br.created_at) as exportable_date_accounting"),
            DB::raw("COALESCE(pe1.code,br1.code, pe.code, br.code) as exportable_code"),
            DB::raw("COALESCE(per1.code,brr1.code, per.code, brr.code) as exportable_request_code"),
            DB::raw("CONCAT(ad.contractable_id,'-', ad.contractable_type,'-', ad.employee_id) as key_group"),
            DB::raw("CONCAT(ad.contractable_id,'-', ad.contractable_type) as key_bill"),
        ])
        ->leftJoin('customers as cus', 'ad.contract_customer_id', '=', 'cus.id')
        ->leftJoin('departments as dept', 'ad.employee_department_id', '=', 'dept.id')
        ->leftJoin('employees as em', 'ad.employee_id', '=', 'em.id')
        ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')

        ->leftJoin('product_exports as pe', function ($join) {
            $join->on('ad.invoiceable_id', '=', 'pe.id')->where('ad.invoiceable_type', '=', ProductExport::class);
        })->leftJoin('product_export_requests as per', 'pe.product_export_request_id', '=', 'per.id')


        ->leftJoin('borrow_sells as br', function ($join) {
            $join->on('ad.invoiceable_id', '=', 'br.id')->where('ad.invoiceable_type', '=', BorrowSell::class);
        })->leftJoin('borrow_sell_requests as brr', 'br.borrow_sell_request_id', '=', 'brr.id')


        ->leftJoin('product_exports as pe1', function ($join) {
            $join->on('ad.billable_id', '=', 'pe1.id')->where('ad.billable_type', '=', ProductExport::class);
        })->leftJoin('product_export_requests as per1', 'pe1.product_export_request_id', '=', 'per1.id')

        ->leftJoin('borrow_sells as br1', function ($join) {
            $join->on('ad.billable_id', '=', 'br1.id')->where('ad.billable_type', '=', BorrowSell::class);
        })->leftJoin('borrow_sell_requests as brr1', 'br1.borrow_sell_request_id', '=', 'brr1.id');

        if (isset($request->date_from)) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
            $query->where('ad.invoiceable_date_accounting', '>=', $date_from);
        }
        if (isset($request->date_to)) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23:59:59');
            $query->where('ad.invoiceable_date_accounting', '<=', $date_to);
        }
        if (isset($request->year)) {
            $query->whereYear('ad.invoiceable_date_accounting', $request->year);
        }
        if (isset($request->month)) {
            $query->whereMonth('ad.invoiceable_date_accounting', $request->month);
        }

        $user = auth()->user();
        $query->whereIn('ad.contractable_type', [FirmContract::class]);

        if ($request->contract_code) {
            $query->where('ad.contractable_code', 'like', "%$request->contract_code%");
        }

        if ($request->customer_id) {
            $query->where('ad.contract_customer_id', $request->customer_id);
        }

        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query->where('ad.employee_company_id', $user->info->company_id);
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $query->where('ad.employee_department_id', $user->info->department_id);
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query->where('ad.employee_part_id', $user->info->part_id);
        } else {
            $query->where('ad.employee_id', $user->id);
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            if ($request->company_id) {
                $query->where('ad.employee_company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query->where('ad.employee_department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query->where('ad.employee_part_id', $request->part_id);
            }
        }

        if ($request->employee_id) {
            $query->where('ad.employee_id', $request->employee_id);
        }


        $query->whereNotIn('ad.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->whereIn('ad.account_id', [117, 148, 182, 183, 184, 185, 186, 187, 190, 191, 192])
            ->whereNotNull('ad.employee_id')
            ->where(function ($sql) {
                $sql->where('ad.contract_type','!=', 3)->orWhereNull('ad.contract_type');
            })->orderBy('ad.employee_department_id', 'desc')
            ->groupBy('ad.employee_id', 'ad.contractable_id', 'ad.contractable_type');
        if ($type_return == 'query') {
            return $query;
        }
        return $query->get();

    }

    public static function getEmployeeCommissionRuleContracts($request, $permissions = [], $type_return = 'collection')
    {
        $query = AccountDetail::query()
            ->select([
                'account_details.employee_id as employee_id',
                'account_details.contractable_id as contractable_id',
                'account_details.contractable_type as contractable_type',
                'account_details.invoiceable_id as invoiceable_id',
                'account_details.invoiceable_type as invoiceable_type',
                'account_details.billable_id as billable_id',
                'account_details.billable_type as billable_type',
                'account_details.contract_type as contract_type',
                'cus.fullname as customer_name',
                'cus.code as customer_code',
                'dept.id as department_id',
                'dept.name as department_name',
                'em_info.fullname as employee_name',
                'em_info.code as employee_code',
                'em_info.ssn as employee_ssn',
                'em_info.email as employee_email',

                DB::raw("COALESCE(account_details.billable_id,account_details.invoiceable_id) as exportable_id"),
                DB::raw("COALESCE(account_details.billable_type,account_details.invoiceable_type) as exportable_type"),
                DB::raw("COALESCE(pe1.product_export_request_id,br1.borrow_sell_request_id,pe.product_export_request_id,br.borrow_sell_request_id) as exportable_request_id"),
                DB::raw("COALESCE(pe1.approved_time,br1.created_at, pe.approved_time, br.created_at) as exportable_date_accounting"),
                DB::raw("COALESCE(pe1.code,br1.code, pe.code, br.code) as exportable_code"),
                DB::raw("COALESCE(per1.code,brr1.code, per.code, brr.code) as exportable_request_code"),


                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type,'-',COALESCE(account_details.billable_id,account_details.invoiceable_id),'-',COALESCE(account_details.billable_type,account_details.invoiceable_type),'-', account_details.employee_id) as key_group"),
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type,'-',COALESCE(account_details.billable_id,account_details.invoiceable_id),'-',COALESCE(account_details.billable_type,account_details.invoiceable_type)) as key_bill"),
            ]);
        $query->leftJoin('customers as cus', 'account_details.contract_customer_id', '=', 'cus.id')
        ->leftJoin('departments as dept', 'account_details.employee_department_id', '=', 'dept.id')
        ->leftJoin('employees as em', 'account_details.employee_id', '=', 'em.id')
        ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')

        ->leftJoin('product_exports as pe', function ($join) {
            $join->on('account_details.invoiceable_id', '=', 'pe.id')->where('account_details.invoiceable_type', '=', ProductExport::class);
        })->leftJoin('product_export_requests as per', 'pe.product_export_request_id', '=', 'per.id')


        ->leftJoin('borrow_sells as br', function ($join) {
            $join->on('account_details.invoiceable_id', '=', 'br.id')->where('account_details.invoiceable_type', '=', BorrowSell::class);
        })->leftJoin('borrow_sell_requests as brr', 'br.borrow_sell_request_id', '=', 'brr.id')


        ->leftJoin('product_exports as pe1', function ($join) {
            $join->on('account_details.billable_id', '=', 'pe1.id')->where('account_details.billable_type', '=', ProductExport::class);
        })->leftJoin('product_export_requests as per1', 'pe1.product_export_request_id', '=', 'per1.id')

        ->leftJoin('borrow_sells as br1', function ($join) {
            $join->on('account_details.billable_id', '=', 'br1.id')->where('account_details.billable_type', '=', BorrowSell::class);
        })->leftJoin('borrow_sell_requests as brr1', 'br1.borrow_sell_request_id', '=', 'brr1.id');

        $query = self::filterDate($request, $query);

        $query = self::permissionsByContract($request, $query, $permissions);

        $query->whereNotNull('account_details.contractable_id')
            ->whereNotNull('account_details.invoiceable_id')
            ->whereNotNull('account_details.employee_id')
            ->where(function ($sql) {
                $sql->whereIn('account_details.invoiceable_type', [ProductExport::class, BorrowSell::class])->orWhereIn('account_details.billable_type', [ProductExport::class, BorrowSell::class]);
            })
            ->whereIn('account_details.account_id', [117, 148, 182, 183, 184, 185, 186, 187, 190, 191, 192])
            ->orderBy('account_details.employee_department_id', 'desc')
            ->groupBy('account_details.employee_id', 'account_details.contractable_id', 'account_details.contractable_type', 'account_details.invoiceable_id', 'account_details.invoiceable_type','account_details.billable_id','account_details.billable_type');
        if ($type_return == 'query') {
            return $query;
        }
        return $query->get();

    }

    public static function getCommissionMonthEmployee($request, $permissions = [], $type_return = 'collection')
    {
        $works = Work::getByCode();

        $query = AccountDetail::query()
            ->select([
                'account_details.contractable_id',
                'account_details.contractable_type',
                'account_details.employee_id',
                'em.ssn as employee_ssn',
                'em.email as employee_email',
                'em_info.code as employee_code',
                'em_info.fullname as employee_name',
                'dept.name as department_name',
                'dept.id as department_id',
                DB::raw('(SUM(CASE WHEN account_details.type = 2 AND account_details.account_id = 117 AND account_details.work_id = '.$works['TNST'].' THEN account_details.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN account_details.type = 1 AND account_details.account_id = 117 AND account_details.work_id = '.$works['TNST'].' THEN account_details.money_value_exchange ELSE 0 END)) as commission_month')
            ])
        ->leftJoin('employees as em', 'account_details.employee_id', '=', 'em.id')
        ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
        ->leftJoin('departments as dept', 'em_info.department_id', '=', 'dept.id');

        $query->where('account_details.account_id', 117)
            ->where('account_details.work_id', $works['TNST'])
            ->whereNotIn('account_details.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
        ->orderBy('account_details.employee_department_id', 'desc');

        $query = self::permissionsByContract($request, $query, $permissions, [Contract::class, ServiceContract::class, ProjectContract::class, FirmContract::class]);

        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query, 'employee');

        return self::returnByGroup($request, $query, $type_return);
    }

    public static function getPayedContractMoney($buy_contract2_id)
    {
        $query = AccountDetail::query()
            ->select([
                DB::raw("(SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END)) as debt"),
            ]);
        $query->where('contractable_id', $buy_contract2_id)
        ->where('contractable_type', BuyContract2::class)
        ->whereIn('invoiceable_id', [BillPayment::class, BillPaymentAuthorization::class, BillAdjustDept::class])
        ->where('invoice_type', 1)->where('account_id', 99)
        ->groupBy('contractable_id', 'contractable_type')
        ->first();
    }

    public static function getAccountEmployee($company_id = null)
    {
        $query = AccountDetail::query()
            ->select([
                'em.id', 'em_info.fullname as name', 'dept.code as code'
            ])
            ->join('employees as em', 'account_details.employee_id', '=', 'em.id')
            ->join('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
            ->join('departments as dept', 'em_info.department_id', '=', 'dept.id');

        $query->whereRaw('account_details.employee_id is not null');
        if ($company_id) {
            $query->where('account_details.company_id', $company_id);
        }
        return $query->whereIn('invoiceable_type', [DeliveryTripAccounting::class, OtherDeliveryTripAccounting::class])
            ->groupBy('em.id')
            ->get();
    }

    public static function transportByDriverSearchData($request)
    {
        $account_details_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $account_details = self::getAccountDetail($request, DeliveryTripAccounting::class);
            $select = ['ad.employee_id', 'em_info.fullname as name'];
            $query->fromSub($account_details, 'ad')
                ->join('employees as em', 'ad.employee_id', '=', 'em.id')
                ->join('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                ->leftjoin('delivery_trip_accounting as dta', 'ad.invoiceable_id', '=', 'dta.id')
                ->leftJoinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.name', 'vp.name as vehicle_payload_name', 'vc.name as vehicle_category_name', 'v.real_car', 'r.name as road_name', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'r.km', 'dt.is_two_way')
                        ->from('delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id', DB::raw('CONCAT(lp.name, " - ", vp.name, " - ", vc.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->join('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.delivery_trip_id');
                });
            $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
            foreach($arr as $acc) {
                array_push($select, DB::raw('SUM(ad.work_' . $acc . ') as work_' . $acc));
            }
            array_push($select, DB::raw('SUM(dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as total_km'));
            array_push($select, DB::raw('SUM(dt.km_finish - dt.km_start) as total_distance'));
            array_push($select, DB::raw('(SUM(dt.km_finish - dt.km_start)) - (SUM(dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END)) as diff_km'));
            array_push($select, DB::raw('((SUM(dt.km_finish - dt.km_start)) - (SUM(dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END))) * 100 / (dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as diff_per_km'));

            $query->groupBy([
                    'ad.employee_id', 'em_info.fullname'
                ])
                ->select($select)
                ->orderBy('em_info.fullname', 'ASC');
        }, 'sub')
        ->select(['*']);

        $account_details_other_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $account_details = self::getAccountDetail($request, OtherDeliveryTripAccounting::class);
            $select = ['ad.employee_id', 'em_info.fullname as name'];
            $query->fromSub($account_details, 'ad')
                ->join('employees as em', 'ad.employee_id', '=', 'em.id')
                ->join('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                ->leftjoin('other_delivery_trip_accounting as dta', 'ad.invoiceable_id', '=', 'dta.id')
                ->leftJoinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.name', 'vp.name as vehicle_payload_name', 'vc.name as vehicle_category_name', 'v.real_car', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'r.km as r_km', 'dt.km', 'dt.is_two_way', DB::raw('(CASE WHEN dt.road_id is null THEN CONCAT(dt.start_point, " - ", dt.end_point) ELSE r.name END) as road_name'))
                        ->from('other_delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id', DB::raw('CONCAT(lp.name, " - ", vp.name, " - ", vc.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->leftjoin('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.other_delivery_trip_id');
                });

            $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
            foreach($arr as $acc) {
                array_push($select, DB::raw('SUM(ad.work_' . $acc . ') as work_' . $acc));
            }
            array_push($select, DB::raw('SUM(CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as total_km'));
            array_push($select, DB::raw('SUM(dt.km_finish - dt.km_start) as total_distance'));
            array_push($select, DB::raw('(SUM(dt.km_finish - dt.km_start)) - (SUM(CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END)) as diff_km'));
            array_push($select, DB::raw('((SUM(dt.km_finish - dt.km_start)) - (SUM(CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END))) * 100 / (CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as diff_per_km'));

            $query->groupBy([
                    'ad.employee_id', 'em_info.fullname'
                ])
                ->select($select)
                ->orderBy('em_info.fullname', 'ASC');
        }, 'sub1');
        $select = ['employee_id', 'name'];
        $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
        // $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
        foreach($arr as $acc) {
            array_push($select, DB::raw('SUM(work_' . $acc . ') as work_' . $acc));
        }
        array_push($select, DB::raw('SUM(total_km) as total_km'));
        array_push($select, DB::raw('SUM(total_distance) as total_distance'));
        array_push($select, DB::raw('SUM(diff_km) as diff_km'));
        array_push($select, DB::raw('(SUM(diff_km) / SUM(total_km)) * 100 as diff_per_km'));
        $unionQuery = $account_details_delivery_trip->unionAll($account_details_other_delivery_trip);
        $result = AccountDetail::fromSub($unionQuery, 'union_query')
        ->select($select)
        ->groupBy([
            'employee_id', 'name'
        ])
        ->orderBy('name', 'asc');
        return $result;
    }

    public static function detailTransportByDriverSearchData($request)
    {
        $account_details_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $account_details = self::getAccountDetail($request, DeliveryTripAccounting::class);
            $select = ['ad.employee_id', 'em_info.fullname as name'];
            $query->fromSub($account_details, 'ad')
                ->join('employees as em', 'ad.employee_id', '=', 'em.id')
                ->join('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                ->leftjoin('delivery_trip_accounting as dta', 'ad.invoiceable_id', '=', 'dta.id')
                ->leftJoinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.name', 'vp.name as vehicle_payload_name', 'vc.name as vehicle_category_name', 'v.real_car', 'r.name as road_name', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'r.km', 'dt.is_two_way')
                        ->from('delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id', DB::raw('CONCAT(lp.name, " - ", vp.name, " - ", vc.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->join('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.delivery_trip_id');
                });

            if ($request->delivery_trip_accounting) {
                $query->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
            }

            if ($request->payload_id) {
                $query->where('dt.vehicle_payload_id', $request->payload_id);
            }

            if ($request->vehicle_categorie_id) {
                $query->where('dt.vehicle_category_id', $request->vehicle_categorie_id);
            }

            if ($request->road_id) {
                $query->where('dt.road_id', $request->road_id);
            }

            if ($request->license_plate_id) {
                $query->where('dt.license_plate_id', $request->license_plate_id);
            }

            $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
            foreach($arr as $acc) {
                array_push($select, DB::raw('SUM(ad.work_' . $acc . ') as work_' . $acc));
            }

            array_push($select, DB::raw('SUM(dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as total_km'));
            array_push($select, DB::raw('SUM(dt.km_finish - dt.km_start) as total_distance'));
            array_push($select, DB::raw('(SUM(dt.km_finish - dt.km_start)) - (SUM(dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END)) as diff_km'));
            array_push($select, DB::raw('((SUM(dt.km_finish - dt.km_start)) - (SUM(dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END))) * 100 / (dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as diff_per_km'));

            $query->groupBy([
                    'ad.employee_id', 'em_info.fullname'
                ])
                ->select($select)
                ->orderBy('em_info.fullname', 'ASC');
        }, 'sub')
        ->select(['*']);


        $account_details_other_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $account_details = self::getAccountDetail($request, OtherDeliveryTripAccounting::class);
            $select = ['ad.employee_id', 'em_info.fullname as name'];
            $query->fromSub($account_details, 'ad')
                ->join('employees as em', 'ad.employee_id', '=', 'em.id')
                ->join('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                ->leftjoin('other_delivery_trip_accounting as dta', 'ad.invoiceable_id', '=', 'dta.id')
                ->leftJoinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.name', 'vp.name as vehicle_payload_name', 'vc.name as vehicle_category_name', 'v.real_car', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'r.km as r_km', 'dt.km', 'dt.is_two_way', DB::raw('(CASE WHEN dt.road_id is null THEN CONCAT(dt.start_point, " - ", dt.end_point) ELSE r.name END) as road_name'))
                        ->from('other_delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id', DB::raw('CONCAT(lp.name, " - ", vp.name, " - ", vc.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->leftjoin('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.other_delivery_trip_id');
                });

            if ($request->delivery_trip_accounting) {
                $query->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
            }

            if ($request->payload_id) {
                $query->where('dt.vehicle_payload_id', $request->payload_id);
            }

            if ($request->vehicle_categorie_id) {
                $query->where('dt.vehicle_category_id', $request->vehicle_categorie_id);
            }

            if ($request->road_id) {
                $query->where('dt.road_id', $request->road_id);
            }

            if ($request->license_plate_id) {
                $query->where('dt.license_plate_id', $request->license_plate_id);
            }

            $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
            foreach($arr as $acc) {
                array_push($select, DB::raw('SUM(ad.work_' . $acc . ') as work_' . $acc));
            }

            array_push($select, DB::raw('SUM(CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as total_km'));
            array_push($select, DB::raw('SUM(dt.km_finish - dt.km_start) as total_distance'));
            array_push($select, DB::raw('(SUM(dt.km_finish - dt.km_start)) - (SUM(CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END)) as diff_km'));
            array_push($select, DB::raw('((SUM(dt.km_finish - dt.km_start)) - (SUM(CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END))) * 100 / (CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as diff_per_km'));

            $query->groupBy([
                    'ad.employee_id', 'em_info.fullname'
                ])
                ->select($select)
                ->orderBy('em_info.fullname', 'ASC');
        }, 'sub1');
        $select = ['employee_id', 'name'];
        $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
        // $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
        foreach($arr as $acc) {
            array_push($select, DB::raw('SUM(work_' . $acc . ') as work_' . $acc));
        }
        array_push($select, DB::raw('SUM(total_km) as total_km'));
        array_push($select, DB::raw('SUM(total_distance) as total_distance'));
        array_push($select, DB::raw('SUM(diff_km) as diff_km'));
        array_push($select, DB::raw('(SUM(diff_km) / SUM(total_km)) * 100 as diff_per_km'));
        $unionQuery = $account_details_delivery_trip->unionAll($account_details_other_delivery_trip);
        $result = AccountDetail::fromSub($unionQuery, 'union_query')
        ->select($select)
        ->groupBy([
            'employee_id', 'name'
        ])
        ->orderBy('name', 'asc');
        return $result;
    }

    public static function getAccountDetail($request, $type) {
        $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
        $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
        $select_acc = ['employee_id', 'invoiceable_id', 'invoiceable_code'];
        $accout_details = AccountDetail::from('account_details as ad')
            ->whereIn('ad.work_id', $works)
            ->whereRaw('ad.employee_id is not null')
            ->where('ad.invoiceable_type', $type);
        foreach($arr as $acc) {
            array_push($select_acc, DB::raw('SUM(CASE WHEN ad.work_id = '. $works[$acc] .' THEN ad.money_value_exchange ELSE 0 END) as work_' . $acc));
        }
        if ($request->from_date) {
            $from_date = $request->from_date . ' 00:00:00';
            $accout_details = $accout_details->where('ad.invoiceable_date_accounting', '>=', $from_date);
        }
        if ($request->to_date) {
            $to_date = $request->to_date . ' 23:59:59';
            $accout_details = $accout_details->where('ad.invoiceable_date_accounting', '<=', $to_date);
        }
        if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
            if ($request->company_id) {
                $accout_details = $accout_details->where('ad.company_id', '=', $request->company_id);
            }
        } elseif (auth()->user()->can('Xem báo cáo vận chuyển theo công ty')) {
            $accout_details = $accout_details->where('ad.company_id', '=', auth()->user()->info->company_id);
        } else {
            $accout_details = $accout_details->where('ad.created_by', '=', auth()->user()->id);
        }
        if ($request->employee_id) {
            $accout_details = $accout_details->where('ad.employee_id', '=', $request->employee_id);
        }
        $accout_details = $accout_details->select($select_acc)
                ->groupBy(['ad.invoiceable_id', 'ad.employee_id']);
        return $accout_details;
    }

    public static function accountDetailDeliveryTripAccounting($request) {
        return AccountDetail::fromSub(function($query) use ($request) {
            $account_details = self::getAccountDetail($request, DeliveryTripAccounting::class);
            $select = ['dta.updated_at', 'dta.code', 'dt.vehicle_payload_name', 'dt.vehicle_category_name', 'dt.real_car', 'dt.name', 'dt.road_name', DB::raw('1 as type'), 'dta.id', 'dt.id as d_id', 'ad.*'];
            $query->fromSub($account_details, 'ad')
                ->join('delivery_trip_accounting as dta', 'ad.invoiceable_id', '=', 'dta.id')
                ->joinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.name', 'vp.name as vehicle_payload_name', 'vc.name as vehicle_category_name', 'v.real_car', 'r.name as road_name', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'r.km', 'dt.is_two_way')
                        ->from('delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id', DB::raw('CONCAT(lp.name, " - ", vp.name, " - ", vc.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->join('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.delivery_trip_id');
                });

            if ($request->delivery_trip_accounting) {
                $query->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
            }

            if ($request->payload_id) {
                $query->where('dt.vehicle_payload_id', $request->payload_id);
            }

            if ($request->vehicle_categorie_id) {
                $query->where('dt.vehicle_category_id', $request->vehicle_categorie_id);
            }

            if ($request->road_id) {
                $query->where('dt.road_id', $request->road_id);
            }

            if ($request->license_plate_id) {
                $query->where('dt.license_plate_id', $request->license_plate_id);
            }
            array_push($select, DB::raw('(dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as total_km'));
            array_push($select, DB::raw('(dt.km_finish - dt.km_start) as total_distance'));
            array_push($select, DB::raw('((dt.km_finish - dt.km_start)) - ((dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END)) as diff_km'));
            array_push($select, DB::raw('(((dt.km_finish - dt.km_start)) - ((dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END))) * 100 / (dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as diff_per_km'));

            $query->select($select);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();
    }

    public static function otherAccountDetailDeliveryTripAccounting($request) {
        return AccountDetail::fromSub(function($query) use ($request) {
            $account_details = self::getAccountDetail($request, OtherDeliveryTripAccounting::class);
            $select = ['dta.updated_at', 'dta.code', 'dt.vehicle_payload_name', 'dt.vehicle_category_name', 'dt.real_car', 'dt.name', 'dt.road_name', DB::raw('2 as type'), 'dta.id', 'dt.id as d_id', 'ad.*'];
            $query->fromSub($account_details, 'ad')
                ->join('other_delivery_trip_accounting as dta', 'ad.invoiceable_id', '=', 'dta.id')
                ->joinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.name', 'vp.name as vehicle_payload_name', 'vc.name as vehicle_category_name', 'v.real_car', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'r.km as r_km', 'dt.km', 'dt.is_two_way', DB::raw('(CASE WHEN dt.road_id is null THEN CONCAT(dt.start_point, " - ", dt.end_point) ELSE r.name END) as road_name'))
                        ->from('other_delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id', DB::raw('CONCAT(lp.name, " - ", vp.name, " - ", vc.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->leftjoin('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.other_delivery_trip_id');
                });

            if ($request->delivery_trip_accounting) {
                $query->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
            }

            if ($request->payload_id) {
                $query->where('dt.vehicle_payload_id', $request->payload_id);
            }

            if ($request->vehicle_categorie_id) {
                $query->where('dt.vehicle_category_id', $request->vehicle_categorie_id);
            }

            if ($request->road_id) {
                $query->where('dt.road_id', $request->road_id);
            }

            if ($request->license_plate_id) {
                $query->where('dt.license_plate_id', $request->license_plate_id);
            }
            array_push($select, DB::raw('(CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as total_km'));
            array_push($select, DB::raw('(dt.km_finish - dt.km_start) as total_distance'));
            array_push($select, DB::raw('((dt.km_finish - dt.km_start)) - ((CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END)) as diff_km'));
            array_push($select, DB::raw('(((dt.km_finish - dt.km_start)) - ((CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END))) * 100 / (CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as diff_per_km'));

            $query->select($select);
        }, 'sub1')
        ->select(['*'])
        ->get()
        ->toArray();
    }

    public static function transportByStaffDepartmentSearchData($request)
    {
        $account_details_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $select = ['ad.employee_department_id as department_id', 'dp.name'];
            $query->from('account_details as ad')
                ->join('departments as dp', 'dp.id', '=', 'ad.employee_department_id')
                ->whereRaw('ad.employee_id is not null')
                ->where('invoiceable_type', DeliveryTripAccounting::class);
            if ($request->from_date) {
                $from_date = $request->from_date . ' 00:00:00';
                $query->where('ad.invoiceable_date_accounting', '>=', $from_date);
            }
            if ($request->to_date) {
                $to_date = $request->to_date . ' 23:59:59';
                $query->where('ad.invoiceable_date_accounting', '<=', $to_date);
            }
            if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty') || auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo tổng công ty')) {
            } elseif (auth()->user()->can('Xem báo cáo vận chuyển theo công ty') || auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo công ty')) {
                $query->where('ad.employee_company_id', '=', auth()->user()->info->company_id);
            } elseif (auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo phòng ban')) {
                $query->where('ad.employee_department_id', '=', auth()->user()->info->department_id);
            } else {
                $query->where('ad.employee_id', '=', auth()->user()->id);
            }

            if ($request->company_id) {
                $query->where('ad.employee_company_id', '=', $request->company_id);
            }

            if ($request->employee_id) {
                $query->where('ad.employee_id', '=', $request->employee_id);
            }

            if ($request->department_id) {
                $query->where('ad.employee_department_id', '=', $request->department_id);
            }

            if ($request->contracts) {
                $query->where('ad.contractable_code', 'like', '%' . $request->contracts . '%');
            }
            if ($request->delivery_trip_accounting || $request->contracts || $request->product_export_requests || $request->subject_to_charge) {
                $dvc = DeliveryTripAccounting::from('delivery_trip_accounting as dta')
                    ->join('activity_has_delivery_trip_accounting as ac', 'ac.delivery_trip_accounting_id', '=', 'dta.id')
                    ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
                    ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                    ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id');
                if ($request->delivery_trip_accounting) {
                    $dvc = $dvc->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
                }
                if ($request->product_export_requests) {
                    $dvc = $dvc->where('per.code', 'like', '%' . $request->product_export_requests . '%');
                }
                if ($request->subject_to_charge == 1) {
                    $dvc = $dvc->where('ac.is_company_sp', 0);
                }
                if ($request->subject_to_charge == 2) {
                    $dvc = $dvc->where('ac.is_company_sp', 1);
                }
                if ($request->contracts) {
                    $code = $request->contracts;
                    $dvc = $dvc->where(function($q) use ($code) {
                        $q->whereRaw('per.wr_service_contract_id in (select id from wr_service_contracts where code like "%' . $code . '%")')
                            ->orWhereRaw('per.firm_contract_id in (select id from firm_contracts where code like "%' . $code . '%")');
                    });
                }
                $dvc = $dvc->select('dta.id')
                    ->groupBy('dta.id')
                    ->get()
                    ->toArray();

                if ($dvc) {
                    $ids = array_column($dvc, 'id');
                } else {
                    $ids = [''];
                }

                $query->whereIn('ad.invoiceable_id', $ids);
            }

            $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
            $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
            array_push($select, DB::raw('SUM(ad.money_value_exchange) as total_freight'));
            $query->whereNotIn('ad.work_id', $works);
            $query->groupBy([
                    'ad.employee_department_id'
                ])
                ->select($select);
        }, 'sub')
        ->select(['*']);
        $account_details_other_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $select = ['ad.employee_department_id as department_id', 'dp.name'];
            $query->from('account_details as ad')
                ->join('departments as dp', 'dp.id', '=', 'ad.employee_department_id')
                ->whereRaw('ad.employee_id is not null')
                ->where('invoiceable_type', OtherDeliveryTripAccounting::class);
            if ($request->from_date) {
                $from_date = $request->from_date . ' 00:00:00';
                $query->where('ad.invoiceable_date_accounting', '>=', $from_date);
            }
            if ($request->to_date) {
                $to_date = $request->to_date . ' 23:59:59';
                $query->where('ad.invoiceable_date_accounting', '<=', $to_date);
            }
            if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
            } elseif (auth()->user()->can('Xem báo cáo vận chuyển theo công ty')) {
                $query->where('ad.employee_company_id', '=', auth()->user()->info->company_id);
            } elseif (auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo phòng ban')) {
                $query->where('ad.employee_department_id', '=', auth()->user()->info->department_id);
            } else {
                $query->where('ad.employee_id', '=', auth()->user()->id);
            }

            if ($request->company_id) {
                $query->where('ad.employee_company_id', '=', $request->company_id);
            }

            if ($request->employee_id) {
                $query->where('ad.employee_id', '=', $request->employee_id);
            }
            if ($request->department_id) {
                $query->where('ad.employee_department_id', '=', $request->department_id);
            }
            if ($request->contracts) {
                $query->where('ad.contractable_code', 'like', '%' . $request->contracts . '%');
            }
            if ($request->delivery_trip_accounting || $request->contracts || $request->product_export_requests || $request->subject_to_charge) {
                $dvc = OtherDeliveryTripAccounting::from('other_delivery_trip_accounting as dta')
                    ->join('activity_has_other_delivery_trip_accounting as ac', 'ac.other_delivery_trip_accounting_id', '=', 'dta.id')
                    ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
                    ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                    ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id');
                if ($request->delivery_trip_accounting) {
                    $dvc = $dvc->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
                }
                if ($request->product_export_requests) {
                    $dvc = $dvc->where('per.code', 'like', '%' . $request->product_export_requests . '%');
                }
                if ($request->subject_to_charge == 1) {
                    $dvc = $dvc->where('ac.is_company_sp', 0);
                }
                if ($request->subject_to_charge == 2) {
                    $dvc = $dvc->where('ac.is_company_sp', 1);
                }
                if ($request->contracts) {
                    $code = $request->contracts;
                    $dvc = $dvc->where(function($q) use ($code) {
                        $q->whereRaw('per.wr_service_contract_id in (select id from wr_service_contracts where code like "%' . $code . '%")')
                            ->orWhereRaw('per.firm_contract_id in (select id from firm_contracts where code like "%' . $code . '%")');
                    });
                }
                $dvc = $dvc->select('dta.id')
                    ->groupBy('dta.id')
                    ->get()
                    ->toArray();
                if ($dvc) {
                    $ids = array_column($dvc, 'id');
                } else {
                    $ids = [''];
                }
                $query->whereIn('ad.invoiceable_id', $ids);
            }
            $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
            $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
            array_push($select, DB::raw('SUM(ad.money_value_exchange) as total_freight'));
            $query->whereNotIn('ad.work_id', $works);
            $query->groupBy([
                    'ad.employee_department_id'
                ])
                ->select($select);
        }, 'sub1');
        $unionQuery = $account_details_delivery_trip->unionAll($account_details_other_delivery_trip);
        $result = AccountDetail::fromSub($unionQuery, 'union_query')
        ->select('department_id', 'name', DB::raw('SUM(total_freight) as total_freight'))
        ->groupBy([
            'department_id'
        ])
        ->orderBy('name', 'asc');
        return $result;
    }

    public static function transportByStaffEmployeeSearchData($request)
    {
        $account_details_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $select = ['ad.employee_department_id as department_id', 'ad.employee_id', 'em_info.fullname as e_name'];
            $query->from('account_details as ad')
                ->join('employees as em', 'ad.employee_id', '=', 'em.id')
                ->join('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                ->whereRaw('ad.employee_id is not null')
                ->where('invoiceable_type', DeliveryTripAccounting::class);
            if ($request->from_date) {
                $from_date = $request->from_date . ' 00:00:00';
                $query->where('ad.invoiceable_date_accounting', '>=', $from_date);
            }
            if ($request->to_date) {
                $to_date = $request->to_date . ' 23:59:59';
                $query->where('ad.invoiceable_date_accounting', '<=', $to_date);
            }
            if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
            } elseif (auth()->user()->can('Xem báo cáo vận chuyển theo công ty')) {
                $query->where('ad.employee_company_id', '=', auth()->user()->info->company_id);
            } elseif (auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo phòng ban')) {
                $query->where('ad.employee_department_id', '=', auth()->user()->info->department_id);
            } else {
                $query->where('ad.employee_id', '=', auth()->user()->id);
            }
            if ($request->employee_id) {
                $query->where('ad.employee_id', '=', $request->employee_id);
            }

            if ($request->department_id) {
                $query->where('ad.employee_department_id', '=', $request->department_id);
            }

            if ($request->company_id) {
                $query->where('ad.employee_company_id', '=', $request->company_id);
            }

            if ($request->contracts) {
                $query->where('ad.contractable_code', 'like', '%' . $request->contracts . '%');
            }

            if ($request->delivery_trip_accounting || $request->contracts || $request->product_export_requests || $request->subject_to_charge) {
                $dvc = DeliveryTripAccounting::from('delivery_trip_accounting as dta')
                    ->join('activity_has_delivery_trip_accounting as ac', 'ac.delivery_trip_accounting_id', '=', 'dta.id')
                    ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
                    ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                    ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id');
                if ($request->delivery_trip_accounting) {
                    $dvc = $dvc->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
                }
                if ($request->product_export_requests) {
                    $dvc = $dvc->where('per.code', 'like', '%' . $request->product_export_requests . '%');
                }
                if ($request->subject_to_charge == 1) {
                    $dvc = $dvc->where('ac.is_company_sp', 0);
                }
                if ($request->subject_to_charge == 2) {
                    $dvc = $dvc->where('ac.is_company_sp', 1);
                }
                if ($request->contracts) {
                    $code = $request->contracts;
                    $dvc = $dvc->where(function($q) use ($code) {
                        $q->whereRaw('per.wr_service_contract_id in (select id from wr_service_contracts where code like "%' . $code . '%")')
                            ->orWhereRaw('per.firm_contract_id in (select id from firm_contracts where code like "%' . $code . '%")');
                    });
                }
                $dvc = $dvc->select('dta.id')
                    ->groupBy('dta.id')
                    ->get()
                    ->toArray();
                if ($dvc) {
                    $ids = array_column($dvc, 'id');
                } else {
                    $ids = [''];
                }
                $query->whereIn('ad.invoiceable_id', $ids);
            }

            $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
            $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
            array_push($select, DB::raw('SUM(ad.money_value_exchange) as total_freight'));
            $query->whereNotIn('ad.work_id', $works);
            $query->groupBy([
                    'ad.employee_id',
                    'ad.employee_department_id'
                ])
                ->select($select);
        }, 'sub')
        ->select(['*']);
        $account_details_other_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $select = ['ad.employee_department_id as department_id', 'ad.employee_id', 'em_info.fullname as e_name'];
            $query->from('account_details as ad')
                ->join('employees as em', 'ad.employee_id', '=', 'em.id')
                ->join('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                ->whereRaw('ad.employee_id is not null')
                ->where('invoiceable_type', OtherDeliveryTripAccounting::class);

            if ($request->from_date) {
                $from_date = $request->from_date . ' 00:00:00';
                $query->where('ad.invoiceable_date_accounting', '>=', $from_date);
            }
            if ($request->to_date) {
                $to_date = $request->to_date . ' 23:59:59';
                $query->where('ad.invoiceable_date_accounting', '<=', $to_date);
            }

            if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
            } elseif (auth()->user()->can('Xem báo cáo vận chuyển theo công ty')) {
                $query->where('ad.employee_company_id', '=', auth()->user()->info->company_id);
            } elseif (auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo phòng ban')) {
                $query->where('ad.employee_department_id', '=', auth()->user()->info->department_id);
            } else {
                $query->where('ad.employee_id', '=', auth()->user()->id);
            }

            if ($request->company_id) {
                $query->where('ad.employee_company_id', '=', $request->company_id);
            }

            if ($request->employee_id) {
                $query->where('ad.employee_id', '=', $request->employee_id);
            }
            if ($request->department_id) {
                $query->where('ad.employee_department_id', '=', $request->department_id);
            }

            if ($request->contracts) {
                $query->where('ad.contractable_code', 'like', '%' . $request->contracts . '%');
            }

            if ($request->delivery_trip_accounting || $request->contracts || $request->product_export_requests || $request->subject_to_charge) {
                $dvc = OtherDeliveryTripAccounting::from('other_delivery_trip_accounting as dta')
                    ->join('activity_has_other_delivery_trip_accounting as ac', 'ac.other_delivery_trip_accounting_id', '=', 'dta.id')
                    ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
                    ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                    ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id');
                if ($request->delivery_trip_accounting) {
                    $dvc = $dvc->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
                }
                if ($request->product_export_requests) {
                    $dvc = $dvc->where('per.code', 'like', '%' . $request->product_export_requests . '%');
                }
                if ($request->subject_to_charge == 1) {
                    $dvc = $dvc->where('ac.is_company_sp', 0);
                }
                if ($request->subject_to_charge == 2) {
                    $dvc = $dvc->where('ac.is_company_sp', 1);
                }
                if ($request->contracts) {
                    $code = $request->contracts;
                    $dvc = $dvc->where(function($q) use ($code) {
                        $q->whereRaw('per.wr_service_contract_id in (select id from wr_service_contracts where code like "%' . $code . '%")')
                            ->orWhereRaw('per.firm_contract_id in (select id from firm_contracts where code like "%' . $code . '%")');
                    });
                }
                $dvc = $dvc->select('dta.id')
                    ->groupBy('dta.id')
                    ->get()
                    ->toArray();
                if ($dvc) {
                    $ids = array_column($dvc, 'id');
                } else {
                    $ids = [''];
                }
                $query->whereIn('ad.invoiceable_id', $ids);
            }
            $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
            $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
            array_push($select, DB::raw('SUM(ad.money_value_exchange) as total_freight'));
            $query->whereNotIn('ad.work_id', $works);
            $query->groupBy([
                    'ad.employee_id',
                    'ad.employee_department_id'
                ])
                ->select($select);
        }, 'sub1');
        $unionQuery = $account_details_delivery_trip->unionAll($account_details_other_delivery_trip);
        $result = AccountDetail::fromSub($unionQuery, 'union_query')
        ->select('department_id','employee_id', 'e_name', DB::raw('SUM(total_freight) as total_freight'))
        ->groupBy([
            'employee_id',
            'department_id'
        ])
        ->orderBy('e_name', 'asc');
        return $result;
    }

    public static function transportByStaffDeliveryTripAccounting($request) {
        $account_details_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $select = ['ad.department_id', 'ad.employee_id','ad.invoiceable_id', 'dta.updated_at', 'dta.code', 'dt.vehicle_payload_name', 'dt.vehicle_category_name', 'dt.real_car', 'dt.name', 'dt.road_name', 'dta.id', 'ad.total_freight', 'ac.warehouse_export_ids', 'ac.warehouse_export_code',  DB::raw('1 as type')];
            $query->from('delivery_trip_accounting as dta')
                ->joinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.name', 'vp.name as vehicle_payload_name', 'vc.name as vehicle_category_name', 'v.real_car', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.license_plate_id', 'r.name as road_name')
                        ->from('delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id', DB::raw('CONCAT(lp.name, " - ", vp.name, " - ", vc.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->join('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.delivery_trip_id');
                })
                ->joinSub(function($q3) use ($request) {
                    $select = ['ad.invoiceable_id', 'ad.employee_id', 'ad.employee_department_id as department_id'];
                    $q3->from('account_details as ad')
                        ->where('invoiceable_type', DeliveryTripAccounting::class);
                    if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
                    } elseif (auth()->user()->can('Xem báo cáo vận chuyển theo công ty')) {
                        $q3->where('ad.employee_company_id', '=', auth()->user()->info->company_id);
                    } elseif (auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo phòng ban')) {
                        $q3->where('ad.employee_department_id', '=', auth()->user()->info->department_id);
                    } else {
                        $q3->where('ad.employee_id', '=', auth()->user()->id);
                    }

                    if ($request->company_id) {
                        $q3->where('ad.employee_company_id', '=', $request->company_id);
                    }

                    if ($request->employee_id) {
                        $q3->where('ad.employee_id', '=', $request->employee_id);
                    }

                    if ($request->department_id) {
                        $q3->where('ad.employee_department_id', '=', $request->department_id);
                    }

                    if ($request->contracts) {
                        $q3->where('ad.contractable_code', 'like', '%' . $request->contracts . '%');
                    }

                    $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
                    $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
                    array_push($select, DB::raw('SUM(ad.money_value_exchange) as total_freight'));
                    $q3->select($select)
                    ->whereNotIn('ad.work_id', $works)
                    ->groupBy([
                        'ad.invoiceable_id',
                        'ad.employee_id',
                        'ad.employee_department_id'
                    ]);
                }, 'ad', function ($join) {
                    $join->on('ad.invoiceable_id', '=', 'dta.id');
                });

                if ($request->contracts) {
                    $query = $query->JoinSub(function($q4) use ($request) {
                        $select = ['ac.delivery_trip_accounting_id'];
                        $q4->from('activity_has_delivery_trip_accounting as ac')
                        ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
                        ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                        ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id');
                        if ($request->product_export_requests) {
                            $q4 = $q4->where('per.code', 'like', '%' . $request->product_export_requests . '%');
                        }
                        if ($request->subject_to_charge == 1) {
                            $q4 = $q4->where('ac.is_company_sp', 0);
                        }
                        if ($request->subject_to_charge == 2) {
                            $q4 = $q4->where('ac.is_company_sp', 1);
                        }
                        if ($request->contracts) {
                            $code = $request->contracts;
                            $q4 = $q4->where(function($q) use ($code) {
                                $q->whereRaw('per.wr_service_contract_id in (select id from wr_service_contracts where code like "%' . $code . '%")')
                                    ->orWhereRaw('per.firm_contract_id in (select id from firm_contracts where code like "%' . $code . '%")');
                            });
                        }
                        array_push($select, DB::raw('GROUP_CONCAT(ac.warehouse_export_id) as warehouse_export_ids'));
                        array_push($select, DB::raw('GROUP_CONCAT(per.code) as warehouse_export_code'));
                        $q4->select($select)
                            ->groupBy('ac.delivery_trip_accounting_id');
                    }, 'ac', function ($join) {
                        $join->on('ac.delivery_trip_accounting_id', '=', 'dta.id');
                    });
                } else {
                    $query = $query->leftJoinSub(function($q4) use ($request) {
                        $select = ['ac.delivery_trip_accounting_id'];
                        $q4->from('activity_has_delivery_trip_accounting as ac')
                        ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
                        ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                        ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id');
                        if ($request->product_export_requests) {
                            $q4 = $q4->where('per.code', 'like', '%' . $request->product_export_requests . '%');
                        }
                        if ($request->subject_to_charge == 1) {
                            $q4 = $q4->where('ac.is_company_sp', 0);
                        }
                        if ($request->subject_to_charge == 2) {
                            $q4 = $q4->where('ac.is_company_sp', 1);
                        }
                        if ($request->contracts) {
                            $code = $request->contracts;
                            $q4 = $q4->where(function($q) use ($code) {
                                $q->whereRaw('per.wr_service_contract_id in (select id from wr_service_contracts where code like "%' . $code . '%")')
                                    ->orWhereRaw('per.firm_contract_id in (select id from firm_contracts where code like "%' . $code . '%")');
                            });
                        }
                        array_push($select, DB::raw('GROUP_CONCAT(ac.warehouse_export_id) as warehouse_export_ids'));
                        array_push($select, DB::raw('GROUP_CONCAT(per.code) as warehouse_export_code'));
                        $q4->select($select)
                            ->groupBy('ac.delivery_trip_accounting_id');
                    }, 'ac', function ($join) {
                        $join->on('ac.delivery_trip_accounting_id', '=', 'dta.id');
                    });
                }

            if ($request->from_date) {
                $query->where('dta.updated_at', '>=', $request->from_date . ' 00:00:00');
            }
            if ($request->to_date) {
                $query->where('dta.updated_at', '<=', $request->to_date . ' 23:59:59');
            }

            if ($request->delivery_trip_accounting) {
                $query->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
            }
            $query->select($select);
               // ->where('dta.status', DeliveryTripAccounting::DA_HACH_TOAN);
        }, 'sub')
        ->select(['*']);
        $account_details_other_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $select = ['ad.department_id', 'ad.employee_id','ad.invoiceable_id', 'dta.updated_at', 'dta.code', 'dt.vehicle_payload_name', 'dt.vehicle_category_name', 'dt.real_car', 'dt.name', 'dt.road_name', 'dta.id', 'ad.total_freight', 'ac.warehouse_export_ids', 'ac.warehouse_export_code', DB::raw('2 as type')];
            $query->from('other_delivery_trip_accounting as dta')
                ->joinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.name', 'vp.name as vehicle_payload_name', 'vc.name as vehicle_category_name', 'v.real_car', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.license_plate_id',  DB::raw('(CASE WHEN dt.road_id is null THEN CONCAT(dt.start_point, " - ", dt.end_point) ELSE r.name END) as road_name'))
                        ->from('other_delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id', DB::raw('CONCAT(lp.name, " - ", vp.name, " - ", vc.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->leftjoin('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.other_delivery_trip_id');
                })
                ->joinSub(function($q3) use ($request) {
                    $select = ['ad.invoiceable_id', 'ad.employee_id', 'ad.employee_department_id as department_id'];
                    $q3->from('account_details as ad')
                        ->where('invoiceable_type', OtherDeliveryTripAccounting::class);
                    if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
                    } elseif (auth()->user()->can('Xem báo cáo vận chuyển theo công ty')) {
                        $q3->where('ad.employee_company_id', '=', auth()->user()->info->company_id);
                    } elseif (auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo phòng ban')) {
                        $q3->where('ad.employee_department_id', '=', auth()->user()->info->department_id);
                    } else {
                        $q3->where('ad.created_by', '=', auth()->user()->id);
                    }
                    if ($request->company_id) {
                        $q3->where('ad.employee_company_id', '=', $request->company_id);
                    }
                    if ($request->employee_id) {
                        $q3->where('ad.employee_id', '=', $request->employee_id);
                    }
                    if ($request->department_id) {
                        $q3->where('ad.employee_department_id', '=', $request->department_id);
                    }

                    if ($request->contracts) {
                        $q3->where('ad.contractable_code', 'like', '%' . $request->contracts . '%');
                    }

                    $arr = ['CLX', 'XXE', 'CPK', 'VCD', 'CTP'];
                    $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
                    array_push($select, DB::raw('SUM(ad.money_value_exchange) as total_freight'));
                    $q3->select($select)
                        ->whereNotIn('ad.work_id', $works)
                        ->groupBy([
                            'ad.invoiceable_id',
                            'ad.employee_id',
                            'ad.employee_department_id'
                        ]);
                }, 'ad', function ($join) {
                    $join->on('ad.invoiceable_id', '=', 'dta.id');
                });

                if ($request->contracts) {
                    $query = $query->JoinSub(function($q4) use ($request) {
                        $select = ['ac.other_delivery_trip_accounting_id'];
                        $q4->from('activity_has_other_delivery_trip_accounting as ac')
                            ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
                            ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                            ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id');
                        if ($request->product_export_requests) {
                            $q4 = $q4->where('per.code', 'like', '%' . $request->product_export_requests . '%');
                        }
                        if ($request->contracts) {
                            $code = $request->contracts;
                            $q4 = $q4->where(function($q) use ($code) {
                                $q->whereRaw('per.wr_service_contract_id in (select id from wr_service_contracts where code like "%' . $code . '%")')
                                    ->orWhereRaw('per.firm_contract_id in (select id from firm_contracts where code like "%' . $code . '%")');
                            });
                        }
                        if ($request->subject_to_charge == 1) {
                            $q4 = $q4->where('ac.is_company_sp', 0);
                        }
                        if ($request->subject_to_charge == 2) {
                            $q4 = $q4->where('ac.is_company_sp', 1);
                        }
                        array_push($select, DB::raw('GROUP_CONCAT(ac.warehouse_export_id) as warehouse_export_ids'));
                        array_push($select, DB::raw('GROUP_CONCAT(per.code) as warehouse_export_code'));
                        $q4->select($select)
                            ->groupBy('ac.other_delivery_trip_accounting_id');
                    }, 'ac', function ($join) {
                        $join->on('ac.other_delivery_trip_accounting_id', '=', 'dta.id');
                    });
                } else {
                    $query = $query->leftJoinSub(function($q4) use ($request) {
                        $select = ['ac.other_delivery_trip_accounting_id'];
                        $q4->from('activity_has_other_delivery_trip_accounting as ac')
                            ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
                            ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                            ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id');
                        if ($request->product_export_requests) {
                            $q4 = $q4->where('per.code', 'like', '%' . $request->product_export_requests . '%');
                        }
                        if ($request->contracts) {
                            $code = $request->contracts;
                            $q4 = $q4->where(function($q) use ($code) {
                                $q->whereRaw('per.wr_service_contract_id in (select id from wr_service_contracts where code like "%' . $code . '%")')
                                    ->orWhereRaw('per.firm_contract_id in (select id from firm_contracts where code like "%' . $code . '%")');
                            });
                        }
                        if ($request->subject_to_charge == 1) {
                            $q4 = $q4->where('ac.is_company_sp', 0);
                        }
                        if ($request->subject_to_charge == 2) {
                            $q4 = $q4->where('ac.is_company_sp', 1);
                        }
                        array_push($select, DB::raw('GROUP_CONCAT(ac.warehouse_export_id) as warehouse_export_ids'));
                        array_push($select, DB::raw('GROUP_CONCAT(per.code) as warehouse_export_code'));
                        $q4->select($select)
                            ->groupBy('ac.other_delivery_trip_accounting_id');
                    }, 'ac', function ($join) {
                        $join->on('ac.other_delivery_trip_accounting_id', '=', 'dta.id');
                    });
                }

            if ($request->from_date) {
                $query->where('dta.updated_at', '>=', $request->from_date . ' 00:00:00');
            }
            if ($request->to_date) {
                $query->where('dta.updated_at', '<=', $request->to_date . ' 23:59:59');
            }

            $query->select($select)
                ->where('dta.status', OtherDeliveryTripAccounting::DA_HACH_TOAN);
        }, 'sub1')
        ->select(['*']);

        $unionQuery = $account_details_delivery_trip->unionAll($account_details_other_delivery_trip);
        return AccountDetail::fromSub($unionQuery, 'union_query')
        ->select(['*'])
        ->orderBy('updated_at', 'desc')
        ->get()
        ->toArray();
    }

    public static function detailEffectiveByDriverSearchData($request) {
        $account_details_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $select = ['ad.employee_id','ad.invoiceable_id','ad.name as e_name', 'dta.updated_at', 'dta.code', 'dt.vehicle_payload_name', 'dt.vehicle_category_name', 'dt.real_car', 'dt.name', 'dt.road_name', DB::raw('1 as type'), 'dt.cost_need_allocation', 'ad.total_transport', 'dta.id'];
            $query->from('delivery_trip_accounting as dta')
                ->joinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.name', 'vp.name as vehicle_payload_name', 'vc.name as vehicle_category_name', 'v.real_car', 'r.name as road_name', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'r.km', 'dt.is_two_way', 'dt.cost_need_allocation')
                        ->from('delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id', DB::raw('CONCAT(lp.name, " - ", vp.name, " - ", vc.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->leftjoin('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.delivery_trip_id');
                })
                ->joinSub(function($q3) use ($request) {
                    $select = ['ad.invoiceable_id', 'ad.employee_id', 'em_info.fullname as name'];
                    $q3->from('account_details as ad')
                        ->join('employees as em', 'ad.employee_id', '=', 'em.id')
                        ->join('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                        ->where('invoiceable_type', DeliveryTripAccounting::class);
                    if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
                        if ($request->company_id) {
                            $q3->where('ad.company_id', '=', $request->company_id);
                        }
                    } elseif (auth()->user()->can('Xem báo cáo vận chuyển theo công ty')) {
                        $q3->where('ad.company_id', '=', auth()->user()->info->company_id);
                    } else {
                        $q3->where('ad.created_by', '=', auth()->user()->id);
                    }
                    if ($request->employee_id) {
                        $q3->where('ad.employee_id', '=', $request->employee_id);
                    }
                    $arr = ['CLX', 'XXE', 'CPK', 'VCD'];
                    $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
                    array_push($select, DB::raw('SUM(CASE WHEN ad.work_id in ('. implode(',', $works) .') THEN ad.money_value_exchange ELSE 0 END) as total_transport'));
                    $q3->select($select)
                    ->whereIn('ad.work_id', $works)
                    ->groupBy([
                        'invoiceable_id'
                    ]);
                }, 'ad', function ($join) {
                    $join->on('ad.invoiceable_id', '=', 'dta.id');
                });

            if ($request->from_date) {
                $query->where('dta.updated_at', '>=', $request->from_date . ' 00:00:00');
            }
            if ($request->to_date) {
                $query->where('dta.updated_at', '<=', $request->to_date . ' 23:59:59');
            }
            if ($request->employee_id) {
                $query->where('ad.employee_id', '=', $request->employee_id);
            }

            if ($request->delivery_trip_accounting) {
                $query->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
            }

            if ($request->payload_id) {
                $query->where('dt.vehicle_payload_id', $request->payload_id);
            }

            if ($request->vehicle_categorie_id) {
                $query->where('dt.vehicle_category_id', $request->vehicle_categorie_id);
            }

            if ($request->road_id) {
                $query->where('dt.road_id', $request->road_id);
            }

            if ($request->license_plate_id) {
                $query->where('dt.license_plate_id', $request->license_plate_id);
            }

            array_push($select, DB::raw('(dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as total_km'));
            array_push($select, DB::raw('(dt.km_finish - dt.km_start) as total_distance'));
            array_push($select, DB::raw('((dt.km_finish - dt.km_start)) - ((dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END)) as diff_km'));
            array_push($select, DB::raw('(((dt.km_finish - dt.km_start)) - ((dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END))) * 100 / (dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as diff_per_km'));

            $query->select($select)
                ->where('dta.status', DeliveryTripAccounting::DA_HACH_TOAN);
        }, 'sub')
        ->select(['*']);

        $account_details_other_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $select = ['ad.employee_id','ad.invoiceable_id','ad.name as e_name', 'dta.updated_at', 'dta.code', 'dt.vehicle_payload_name', 'dt.vehicle_category_name', 'dt.real_car', 'dt.name', 'dt.road_name', DB::raw('2 as type'), 'dt.cost_need_allocation', 'ad.total_transport', 'dta.id'];
            $query->from('other_delivery_trip_accounting as dta')
                ->joinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.name', 'vp.name as vehicle_payload_name', 'vc.name as vehicle_category_name', 'v.real_car', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'r.km as r_km', 'dt.km', 'dt.is_two_way', DB::raw('(CASE WHEN dt.road_id is null THEN CONCAT(dt.start_point, " - ", dt.end_point) ELSE r.name END) as road_name'),'dt.cost_need_allocation')
                        ->from('other_delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id', DB::raw('CONCAT(lp.name, " - ", vp.name, " - ", vc.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->leftjoin('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.other_delivery_trip_id');
                })
                ->joinSub(function($q3) use ($request) {
                    $select = ['ad.invoiceable_id', 'ad.employee_id', 'em_info.fullname as name'];
                    $q3->from('account_details as ad')
                        ->join('employees as em', 'ad.employee_id', '=', 'em.id')
                        ->join('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                        ->where('invoiceable_type', OtherDeliveryTripAccounting::class);
                    if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
                        if ($request->company_id) {
                            $q3->where('ad.company_id', '=', $request->company_id);
                        }
                    } elseif (auth()->user()->can('Xem báo cáo vận chuyển theo công ty')) {
                        $q3->where('ad.company_id', '=', auth()->user()->info->company_id);
                    } else {
                        $q3->where('ad.created_by', '=', auth()->user()->id);
                    }
                    if ($request->employee_id) {
                        $q3->where('ad.employee_id', '=', $request->employee_id);
                    }
                    $arr = ['CLX', 'XXE', 'CPK', 'VCD'];
                    $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
                    array_push($select, DB::raw('SUM(CASE WHEN ad.work_id in ('. implode(',', $works) .') THEN ad.money_value_exchange ELSE 0 END) as total_transport'));
                    $q3->select($select)
                    ->whereIn('ad.work_id', $works)
                    ->groupBy([
                        'invoiceable_id'
                    ]);
                }, 'ad', function ($join) {
                    $join->on('ad.invoiceable_id', '=', 'dta.id');
                });

            if ($request->from_date) {
                $query->where('dta.updated_at', '>=', $request->from_date . ' 00:00:00');
            }
            if ($request->to_date) {
                $query->where('dta.updated_at', '<=', $request->to_date . ' 23:59:59');
            }
            if ($request->employee_id) {
                $query->where('ad.employee_id', '=', $request->employee_id);
            }

            if ($request->delivery_trip_accounting) {
                $query->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
            }

            if ($request->payload_id) {
                $query->where('dt.vehicle_payload_id', $request->payload_id);
            }

            if ($request->vehicle_categorie_id) {
                $query->where('dt.vehicle_category_id', $request->vehicle_categorie_id);
            }

            if ($request->road_id) {
                $query->where('dt.road_id', $request->road_id);
            }

            if ($request->license_plate_id) {
                $query->where('dt.license_plate_id', $request->license_plate_id);
            }

            array_push($select, DB::raw('(CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as total_km'));
            array_push($select, DB::raw('(dt.km_finish - dt.km_start) as total_distance'));
            array_push($select, DB::raw('((dt.km_finish - dt.km_start)) - ((CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END)) as diff_km'));
            array_push($select, DB::raw('(((dt.km_finish - dt.km_start)) - ((CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END))) * 100 / (CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as diff_per_km'));

            $query->select($select)
                ->where('dta.status', OtherDeliveryTripAccounting::DA_HACH_TOAN);
        }, 'sub1')
        ->select(['*']);
        $unionQuery = $account_details_delivery_trip->unionAll($account_details_other_delivery_trip);
        return AccountDetail::fromSub($unionQuery, 'union_query')
        ->select(['*'])
        ->orderBy('updated_at', 'desc');
    }

    public static function detailEffectiveTransportByDriverSearchData($request) {
        $account_details_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $select = ['dt.real_car', DB::raw('1 as type'), 'dt.cost_need_allocation', 'ad.total_transport', 'dt.license_plate_id'];
            $query->from('delivery_trip_accounting as dta')
                ->joinSub(function ($q1) {
                    $q1->select('v.real_car', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'r.km', 'dt.is_two_way', 'dt.cost_need_allocation', 'dt.id')
                        ->from('delivery_trips as dt')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.license_plate_id', 'v.id', DB::raw('CONCAT(lp.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->leftjoin('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.delivery_trip_id');
                })
                ->joinSub(function($q3) use ($request) {
                    $select = ['ad.invoiceable_id'];
                    $q3->from('account_details as ad')
                        ->where('ad.invoiceable_type', DeliveryTripAccounting::class);
                    if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
                        if ($request->company_id) {
                            $q3->where('ad.company_id', '=', $request->company_id);
                        }
                    } elseif (auth()->user()->can('Xem báo cáo vận chuyển theo công ty')) {
                        $q3->where('ad.company_id', '=', auth()->user()->info->company_id);
                    } else {
                        $q3->where('ad.created_by', '=', auth()->user()->id);
                    }
                    $arr = ['CLX', 'XXE', 'CPK', 'VCD'];
                    $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
                    array_push($select, DB::raw('SUM(CASE WHEN ad.work_id in ('. implode(',', $works) .') THEN ad.money_value_exchange ELSE 0 END) as total_transport'));
                    $q3->select($select)
                    ->whereIn('ad.work_id', $works)
                    ->groupBy([
                        'invoiceable_id'
                    ]);
                }, 'ad', function ($join) {
                    $join->on('ad.invoiceable_id', '=', 'dta.id');
                });

            if ($request->from_date) {
                $query->where('dta.updated_at', '>=', $request->from_date . ' 00:00:00');
            }
            if ($request->to_date) {
                $query->where('dta.updated_at', '<=', $request->to_date . ' 23:59:59');
            }

            if ($request->license_plate_id) {
                $query->where('dt.license_plate_id', $request->license_plate_id);
            }

            array_push($select, DB::raw('(dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as total_km'));
            array_push($select, DB::raw('(dt.km_finish - dt.km_start) as total_distance'));
            array_push($select, DB::raw('((dt.km_finish - dt.km_start)) - ((dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END)) as diff_km'));
            array_push($select, DB::raw('(((dt.km_finish - dt.km_start)) - ((dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END))) * 100 / (dt.km * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as diff_per_km'));

            $query->select($select)
                ->where('dta.status', DeliveryTripAccounting::DA_HACH_TOAN);
        }, 'sub')
        ->select(['real_car', 'type', 'license_plate_id', DB::raw('SUM(total_km) as total_km'), DB::raw('SUM(total_distance) as total_distance'), DB::raw('SUM(diff_km) as diff_km'), DB::raw('(SUM(diff_km) * 100) / SUM(total_km)  as diff_per_km'), DB::raw('SUM(cost_need_allocation) as cost_need_allocation'), DB::raw('SUM(total_transport) as total_transport')])
        ->groupBy(['license_plate_id', 'real_car']);

        $account_details_other_delivery_trip = AccountDetail::fromSub(function($query) use ($request) {
            $select = ['dt.real_car', DB::raw('1 as type'), 'dt.cost_need_allocation', 'ad.total_transport', 'dt.license_plate_id'];
            $query->from('other_delivery_trip_accounting as dta')
                ->joinSub(function ($q1) {
                    $q1->select('v.real_car', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'r.km as r_km', 'dt.km', 'dt.is_two_way', 'dt.cost_need_allocation', 'dt.id', 'dt.road_id')
                        ->from('other_delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id', DB::raw('CONCAT(lp.name) as real_car'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->leftjoin('roads as r',  'r.id', '=', 'dt.road_id');
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.other_delivery_trip_id');
                })
                ->joinSub(function($q3) use ($request) {
                    $select = ['ad.invoiceable_id'];
                    $q3->from('account_details as ad')
                        ->where('invoiceable_type', OtherDeliveryTripAccounting::class);
                    if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
                        if ($request->company_id) {
                            $q3->where('ad.company_id', '=', $request->company_id);
                        }
                    } elseif (auth()->user()->can('Xem báo cáo vận chuyển theo công ty')) {
                        $q3->where('ad.company_id', '=', auth()->user()->info->company_id);
                    } else {
                        $q3->where('ad.created_by', '=', auth()->user()->id);
                    }
                    if ($request->employee_id) {
                        $q3->where('ad.employee_id', '=', $request->employee_id);
                    }
                    $arr = ['CLX', 'XXE', 'CPK', 'VCD'];
                    $works = Work::whereIn('code', $arr)->pluck('id', 'code')->toArray();
                    array_push($select, DB::raw('SUM(CASE WHEN ad.work_id in ('. implode(',', $works) .') THEN ad.money_value_exchange ELSE 0 END) as total_transport'));
                    $q3->select($select)
                    ->whereIn('ad.work_id', $works)
                    ->groupBy([
                        'invoiceable_id'
                    ]);
                }, 'ad', function ($join) {
                    $join->on('ad.invoiceable_id', '=', 'dta.id');
                });

            if ($request->from_date) {
                $query->where('dta.updated_at', '>=', $request->from_date . ' 00:00:00');
            }
            if ($request->to_date) {
                $query->where('dta.updated_at', '<=', $request->to_date . ' 23:59:59');
            }

            if ($request->license_plate_id) {
                $query->where('dt.license_plate_id', $request->license_plate_id);
            }

            array_push($select, DB::raw('(CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as total_km'));
            array_push($select, DB::raw('(dt.km_finish - dt.km_start) as total_distance'));
            array_push($select, DB::raw('((dt.km_finish - dt.km_start)) - ((CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END)) as diff_km'));
            array_push($select, DB::raw('(((dt.km_finish - dt.km_start)) - ((CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END))) * 100 / (CASE WHEN dt.road_id IS NULL THEN dt.km ELSE dt.r_km END * CASE WHEN dt.is_two_way = 0 THEN 1 ELSE 2 END) as diff_per_km'));

            $query->select($select)
                ->where('dta.status', OtherDeliveryTripAccounting::DA_HACH_TOAN);
        }, 'sub1')
        ->select(['real_car', 'type', 'license_plate_id', DB::raw('SUM(total_km) as total_km'), DB::raw('SUM(total_distance) as total_distance'), DB::raw('SUM(diff_km) as diff_km'), DB::raw('(SUM(diff_km) * 100) / SUM(total_km)  as diff_per_km'), DB::raw('SUM(cost_need_allocation) as cost_need_allocation'), DB::raw('SUM(total_transport) as total_transport')])
        ->groupBy(['license_plate_id', 'real_car']);
        $unionQuery = $account_details_delivery_trip->unionAll($account_details_other_delivery_trip);
        return AccountDetail::fromSub($unionQuery, 'union_query')
        ->select(['*'])
        ->orderBy('real_car', 'desc');
    }

    public static function detailTripReportSearchData($request) {
        $permissions = [
            'is_all_company' => (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty') || auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo tổng công ty')),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo công ty') || auth()->user()->can('Xem báo cáo vận chuyển theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo phòng ban'),
            'is_part' => false
        ];
        $account_details_delivery_trip = AccountDetail::fromSub(function($query) use ($request, $permissions) {
            $select = ['dta.id as dta_id', 'dt.created_at as updated_at', 'dta.code as dta_code','dt.id', 'dt.code', 'dt.road_name', 'dt.total_km_actual', 'dt.km_additional','dt.price_additional','dt.total_cost_transition', 'dt.toll_cost', 'dt.delivery_tax', 'dt.vehicle_category_name', 'dt.real_car', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.driver_cost','dt.driver_id', 'dt.company_driver_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'dt.is_two_way', 'dt.cost_need_allocation', 'dt.created_by', 'dt.company_id', 'dt.department_id', 'dt.part_id','dt.driver_staff','dt.delivery_recipe','dt.created_at', DB::raw('1 as type')];
            $query->from('delivery_trip_accounting as dta')
                ->joinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.code', 'r.name as road_name', 'dt.total_km_actual', 'dt.km_additional','dt.price_additional','dt.total_cost_transition', 'dt.toll_cost', 'dt.delivery_tax', 'v.vehicle_category_name', 'v.real_car', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.driver_cost','dt.driver_id', 'dt.company_driver_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'dt.is_two_way', 'dt.cost_need_allocation', 'dt.created_by', 'dt.company_id', 'dt.department_id', 'dt.part_id', 'dt.delivery_recipe', 'dt.created_at', DB::raw('(CASE WHEN v.driver_type = 1 THEN v.name ELSE ef.fullname END) as driver_staff'))
                        ->from('delivery_trips as dt')
                        ->join('vehicle_categories as vc', 'vc.id', '=', 'dt.vehicle_category_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->leftJoinSub(function ($q3) {
                                    $q3->from('vehicle_drivers as vds')
                                        ->join('drives as d', 'd.id', '=', 'vds.driver_id')
                                        ->select('vds.vehicle_id', 'd.name');
                                }, 'vd', 'vd.vehicle_id', '=', 'v.id')
                                // ->leftJoinSub(function ($q4) {
                                //     $q4->from('vehicle_company_drivers as vcd')
                                //         ->join('employee_infos as ef', 'vcd.info_id', '=', 'ef.id')
                                //         ->select('vcd.vehicle_id', 'ef.fullname');
                                // }, 'vcd', 'vcd.vehicle_id', '=', 'v.id')
                                ->select('v.id', 'v.license_plate_id', 'v.driver_type', 'vd.name', DB::raw('lp.name as real_car'), DB::raw('CONCAT(vc.name, " - ", vp.name) as vehicle_category_name'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->leftjoin('roads as r',  'r.id', '=', 'dt.road_id')
                        ->leftjoin('employee_infos as ef',  'dt.company_driver_id', '=', 'ef.id')
                        ->where('dt.status', 3);
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.delivery_trip_id');
                });
            $query = self::filterSearch($request, $permissions, $query);
            $ids = [];
            if ($request->product_export_requests || $request->subject_to_charge || $request->employee_id || $request->department_id || $request->part_id || $request->company_id) {
                // Xuất hàng
                $dvc = DeliveryTripAccounting::from('delivery_trip_accounting as dta')
                    ->join('activity_has_delivery_trip_accounting as ac', 'ac.delivery_trip_accounting_id', '=', 'dta.id')
                    ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
                    ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                    ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id');

                if ($request->employee_id) {
                    $dvc = $dvc->where('per.created_by', $request->employee_id);
                }

                if ($request->department_id) {
                    $dvc = $dvc->where('per.department_id', $request->department_id);
                }

                if ($request->part_id) {
                    $dvc = $dvc->where('per.part_id', $request->part_id);
                }

                if ($request->company_id) {
                    $dvc = $dvc->where('per.company_id', $request->company_id);
                }

                if ($request->delivery_trip_accounting) {
                    $dvc = $dvc->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
                }
                if ($request->product_export_requests) {
                    $dvc = $dvc->where('we.code', 'like', '%' . $request->product_export_requests . '%');
                }
                if ($request->subject_to_charge == 1) {
                    $dvc = $dvc->where('ac.is_company_sp', 0);
                }
                if ($request->subject_to_charge == 2) {
                    $dvc = $dvc->where('ac.is_company_sp', 1);
                }
                $dvc = $dvc->select('dta.id')
                    ->groupBy('dta.id')
                    ->get()
                    ->toArray();
                if ($dvc) {
                    $ids = array_column($dvc, 'id');
                }
            }
            if ($request->product_export_requests || $request->subject_to_charge || $request->employee_id || $request->department_id || $request->part_id || $request->company_id) {
                // Nhập hàng
                $dvc = DeliveryTripAccounting::from('delivery_trip_accounting as dta')
                    ->join('activity_has_delivery_trip_accounting as ac', 'ac.delivery_trip_accounting_id', '=', 'dta.id')
                    ->join('warehouse_imports as we', 'we.id', '=', 'ac.warehouse_import_id')
                    ->join('warehouse_import_requests as wer', 'wer.id', '=', 'we.warehouse_import_request_id')
                    ->join('product_import_requests as per', 'per.id', '=', 'wer.product_import_request_id');

                if ($request->employee_id) {
                    $dvc = $dvc->where('per.created_by', $request->employee_id);
                }

                if ($request->department_id) {
                    $dvc = $dvc->where('per.department_id', $request->department_id);
                }

                if ($request->part_id) {
                    $dvc = $dvc->where('per.part_id', $request->part_id);
                }

                if ($request->company_id) {
                    $dvc = $dvc->where('per.company_id', $request->company_id);
                }

                if ($request->delivery_trip_accounting) {
                    $dvc = $dvc->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
                }
                if ($request->product_export_requests) {
                    $dvc = $dvc->where('we.code', 'like', '%' . $request->product_export_requests . '%');
                }
                if ($request->subject_to_charge == 1) {
                    $dvc = $dvc->where('ac.is_company_sp', 0);
                }
                if ($request->subject_to_charge == 2) {
                    $dvc = $dvc->where('ac.is_company_sp', 1);
                }
                $dvc = $dvc->select('dta.id')
                    ->groupBy('dta.id')
                    ->get()
                    ->toArray();
                if ($dvc) {
                    $imp = array_column($dvc, 'id');
                    $ids = array_merge($ids, $imp);
                }
            }
            if ($request->product_export_requests || $request->subject_to_charge || $request->employee_id || $request->department_id || $request->part_id || $request->company_id) {
                if ($ids) {
                    $query->whereIn('dta.id', $ids);
                } else {
                    $query->whereIn('dta.id', ['']);
                }
            }
            $query->select($select);
        }, 'sub')
        ->select(['*']);

        $account_details_other_delivery_trip = AccountDetail::fromSub(function($query) use ($request, $permissions) {
            $select = ['dta.id as dta_id', 'dt.created_at as updated_at', 'dta.code as dta_code','dt.id', 'dt.code', 'dt.road_name', 'dt.total_km_actual', 'dt.km_additional','dt.price_additional','dt.total_cost_transition', 'dt.toll_cost', 'dt.delivery_tax', 'dt.vehicle_category_name', 'dt.real_car', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.driver_cost','dt.driver_id', 'dt.company_driver_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'dt.is_two_way', 'dt.cost_need_allocation', 'dt.created_by', 'dt.company_id', 'dt.department_id', 'dt.part_id','dt.driver_staff','dt.delivery_recipe', 'dt.created_at',DB::raw('2 as type')];
            $query->from('other_delivery_trip_accounting as dta')
                ->joinSub(function ($q1) {
                    $q1->select('dt.id', 'dt.code', 'dt.total_km_actual', 'dt.km_additional','dt.price_additional','dt.total_cost_transition', 'dt.toll_cost', 'dt.delivery_tax', 'v.vehicle_category_name', 'v.real_car', 'dt.vehicle_payload_id', 'dt.vehicle_category_id', 'dt.road_id', 'dt.license_plate_id', 'dt.km_start', 'dt.km_finish', 'r.km as r_km', 'dt.km', 'dt.is_two_way','dt.cost_need_allocation','dt.driver_cost','dt.driver_id', 'dt.company_driver_id', 'dt.created_by', 'dt.company_id', 'dt.department_id', 'dt.part_id', 'dt.driver_name as driver_staff','dt.delivery_recipe','dt.created_at', DB::raw('(CASE WHEN dt.road_id is null THEN CONCAT(dt.start_point, " - ", dt.end_point) ELSE r.name END) as road_name'))
                        ->from('other_delivery_trips as dt')
                        ->join('vehicle_payloads as vp', 'vp.id', '=', 'dt.vehicle_payload_id')
                        ->joinSub(function ($q2) {
                            $q2->from('vehicles as v')
                                ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
                                ->join('vehicle_categories as vc', 'v.vehicle_category_id', '=', 'vc.id')
                                ->join('license_plates as lp', 'lp.id', '=', 'v.license_plate_id')
                                ->select('v.id', 'v.license_plate_id',  DB::raw('lp.name as real_car'), DB::raw('CONCAT(vc.name, " - ", vp.name) as vehicle_category_name'));
                        }, 'v', 'v.id', '=', 'dt.vehicle_id')
                        ->leftjoin('roads as r',  'r.id', '=', 'dt.road_id')
                        ->where('dt.status', 3);
                }, 'dt', function ($join) {
                    $join->on('dt.id', '=', 'dta.other_delivery_trip_id');
                });
                $query = self::filterSearch($request, $permissions, $query);
                $ids = [];
                if ($request->product_export_requests || $request->subject_to_charge || $request->employee_id || $request->department_id || $request->part_id || $request->company_id) {
                    $dvc = OtherDeliveryTripAccounting::from('other_delivery_trip_accounting as dta')
                        ->join('activity_has_other_delivery_trip_accounting as ac', 'ac.other_delivery_trip_accounting_id', '=', 'dta.id')
                        ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
                        ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                        ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id');

                    if ($request->employee_id) {
                        $dvc = $dvc->where('per.created_by', $request->employee_id);
                    }

                    if ($request->department_id) {
                        $dvc = $dvc->where('per.department_id', $request->department_id);
                    }

                    if ($request->part_id) {
                        $dvc = $dvc->where('per.part_id', $request->part_id);
                    }

                    if ($request->company_id) {
                        $dvc = $dvc->where('per.company_id', $request->company_id);
                    }

                    if ($request->delivery_trip_accounting) {
                        $dvc = $dvc->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
                    }
                    if ($request->product_export_requests) {
                        $dvc = $dvc->where('we.code', 'like', '%' . $request->product_export_requests . '%');
                    }
                    if ($request->subject_to_charge == 1) {
                        $dvc = $dvc->where('ac.is_company_sp', 0);
                    }
                    if ($request->subject_to_charge == 2) {
                        $dvc = $dvc->where('ac.is_company_sp', 1);
                    }
                    $dvc = $dvc->select('dta.id')
                        ->groupBy('dta.id')
                        ->get()
                        ->toArray();
                    if ($dvc) {
                        $ids = array_column($dvc, 'id');
                    }
                }
                if ($request->product_export_requests || $request->subject_to_charge || $request->employee_id || $request->department_id || $request->part_id || $request->company_id) {
                    // Nhập hàng
                    $dvc = OtherDeliveryTripAccounting::from('other_delivery_trip_accounting as dta')
                        ->join('activity_has_other_delivery_trip_accounting as ac', 'ac.other_delivery_trip_accounting_id', '=', 'dta.id')
                        ->join('warehouse_imports as we', 'we.id', '=', 'ac.warehouse_import_id')
                        ->join('warehouse_import_requests as wer', 'wer.id', '=', 'we.warehouse_import_request_id')
                        ->join('product_import_requests as per', 'per.id', '=', 'wer.product_import_request_id');

                    if ($request->employee_id) {
                        $dvc = $dvc->where('per.created_by', $request->employee_id);
                    }

                    if ($request->department_id) {
                        $dvc = $dvc->where('per.department_id', $request->department_id);
                    }

                    if ($request->part_id) {
                        $dvc = $dvc->where('per.part_id', $request->part_id);
                    }

                    if ($request->company_id) {
                        $dvc = $dvc->where('per.company_id', $request->company_id);
                    }

                    if ($request->delivery_trip_accounting) {
                        $dvc = $dvc->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
                    }
                    if ($request->product_export_requests) {
                        $dvc = $dvc->where('we.code', 'like', '%' . $request->product_export_requests . '%');
                    }
                    if ($request->subject_to_charge == 1) {
                        $dvc = $dvc->where('ac.is_company_sp', 0);
                    }
                    if ($request->subject_to_charge == 2) {
                        $dvc = $dvc->where('ac.is_company_sp', 1);
                    }
                    $dvc = $dvc->select('dta.id')
                        ->groupBy('dta.id')
                        ->get()
                        ->toArray();
                    if ($dvc) {
                        $imp = array_column($dvc, 'id');
                        $ids = array_merge($ids, $imp);
                    }
                }
                if ($request->product_export_requests || $request->subject_to_charge || $request->employee_id || $request->department_id || $request->part_id || $request->company_id) {
                    if ($ids) {
                        $query->whereIn('dta.id', $ids);
                    } else {
                        $query->whereIn('dta.id', ['']);
                    }
                }
            $query->select($select)
                ->where('dta.status', OtherDeliveryTripAccounting::DA_HACH_TOAN);
        }, 'sub1')
        ->select(['*']);
        $unionQuery = $account_details_delivery_trip->unionAll($account_details_other_delivery_trip);
        return AccountDetail::fromSub($unionQuery, 'union_query')
        ->select(['*'])
        ->orderBy('updated_at', 'desc');
    }

    public static function detailTripEmployeeReportSearchData($ids, $request) {
        $dvc = DeliveryTripAccounting::from('delivery_trip_accounting as dta')
            ->select('dta.id', 'ac.is_company_sp','w.id  as e_id', 'w.code', 'w.customer_name','w.customer_code as customer_code', 'w.fullname','wi.id as i_id', 'wi.code as i_code', 'wi.customer_name as i_customer_name', 'wi.fullname as i_fullname','wi.customer_code as i_customer_code', DB::raw('1 as type'), DB::raw('(CASE WHEN ac.is_company_sp = 1 THEN 0 ELSE 1 END) as is_bulky'))
            ->join('activity_has_delivery_trip_accounting as ac', 'ac.delivery_trip_accounting_id', '=', 'dta.id')
            ->leftJoinSub(function ($q1) {
                $q1->select('we.id', 'we.code', 'we.customer_name', 'per.fullname', 'c.code as customer_code')
                    ->from('warehouse_exports as we')
                    ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                    ->joinSub(function ($q2) {
                        $q2->from('product_export_requests as per')
                            ->join('employees as e', 'e.id', '=', 'per.created_by')
                            ->join('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                            ->select('per.id', 'per.customer_name', 'ef.fullname');
                    }, 'per', 'per.id', '=', 'wer.product_export_request_id')
                    ->leftJoin('customers as c', 'c.id', '=', 'we.customer_id');
            }, 'w', function ($join) {
                $join->on('ac.warehouse_export_id', '=', 'w.id');
            })
            ->leftJoinSub(function ($q2) {
                $q2->select('we.id', 'we.code', 'per.fullname', 'c.fullname as customer_name', 'c.code as customer_code')
                    ->from('warehouse_imports as we')
                    ->join('warehouse_import_requests as wer', 'wer.id', '=', 'we.warehouse_import_request_id')
                    ->joinSub(function ($q2) {
                        $q2->from('product_import_requests as per')
                            ->join('employees as e', 'e.id', '=', 'per.created_by')
                            ->join('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                            ->select('per.id', 'ef.fullname');
                    }, 'per', 'per.id', '=', 'wer.product_import_request_id')
                    ->leftJoin('customers as c', 'c.id', '=', 'we.customer_id');
            }, 'wi', function ($join) {
                $join->on('ac.warehouse_import_id', '=', 'wi.id');
            })
            ->whereIn('dta.id', $ids);
        if ($request->subject_to_charge) {
            if ($request->subject_to_charge == 1) {
                $dvc = $dvc->where('ac.is_company_sp', 0);
            }
            if ($request->subject_to_charge == 2) {
                $dvc = $dvc->where('ac.is_company_sp', 1);
            }
        }

        if ($request->product_export_requests) {
            $dvc = $dvc->where(function($q) use ($request) {
                $q->where('w.code', 'like', '%' . $request->product_export_requests . '%')
                    ->orWhere('wi.code', 'like', '%' . $request->product_export_requests . '%');
            });
        }
        $dvc = $dvc->get()
            ->toArray();
        return $dvc;
    }

    public static function detailOtherTripEmployeeReportSearchData($ids, $request) {
        $dvc = OtherDeliveryTripAccounting::from('other_delivery_trip_accounting as dta')
            ->select('dta.id', 'ac.is_bulky', 'ac.is_company_sp','w.id as e_id', 'w.code', 'w.customer_name','w.customer_code', 'ef.fullname','wi.id as i_id', 'wi.code as i_code', 'wi.customer_name as i_customer_name', 'wi.customer_code as i_customer_code', 'ef.fullname as i_fullname', DB::raw('2 as type'))
            ->join('activity_has_other_delivery_trip_accounting as ac', 'ac.other_delivery_trip_accounting_id', '=', 'dta.id')
            ->join('employees as e', 'e.id', '=', 'ac.employee_id')
            ->join('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
            ->leftJoinSub(function ($q1) {
                $q1->select('we.id', 'we.code', 'we.customer_name', 'per.fullname', 'c.code as customer_code')
                    ->from('warehouse_exports as we')
                    ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                    ->joinSub(function ($q2) {
                        $q2->from('product_export_requests as per')
                            ->join('employees as e', 'e.id', '=', 'per.created_by')
                            ->join('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                            ->select('per.id', 'per.customer_name', 'ef.fullname');
                    }, 'per', 'per.id', '=', 'wer.product_export_request_id')
                    ->leftJoin('customers as c', 'c.id', '=', 'we.customer_id');
                }, 'w', function ($join) {
                $join->on('ac.warehouse_export_id', '=', 'w.id');
            })
            ->leftJoinSub(function ($q2) {
                $q2->select('we.id', 'we.code', 'per.fullname', 'c.fullname as customer_name', 'c.code as customer_code')
                    ->from('warehouse_imports as we')
                    ->join('warehouse_import_requests as wer', 'wer.id', '=', 'we.warehouse_import_request_id')
                    ->joinSub(function ($q2) {
                        $q2->from('product_import_requests as per')
                            ->join('employees as e', 'e.id', '=', 'per.created_by')
                            ->join('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                            ->select('per.id', 'ef.fullname');
                    }, 'per', 'per.id', '=', 'wer.product_import_request_id')
                    ->leftJoin('customers as c', 'c.id', '=', 'we.customer_id');
            }, 'wi', function ($join) {
                $join->on('ac.warehouse_import_id', '=', 'wi.id');
            })
            ->whereIn('dta.id', $ids);

            if ($request->subject_to_charge) {
                if ($request->subject_to_charge == 1) {
                    $dvc = $dvc->where('ac.is_company_sp', 0);
                }
                if ($request->subject_to_charge == 2) {
                    $dvc = $dvc->where('ac.is_company_sp', 1);
                }
            }

            if ($request->product_export_requests) {
                $dvc = $dvc->where(function($q) use ($request) {
                    $q->where('w.code', 'like', '%' . $request->product_export_requests . '%')
                        ->orWhere('wi.code', 'like', '%' . $request->product_export_requests . '%');
                });
            }
            $dvc = $dvc->get()
                ->toArray();
        return $dvc;
    }

    public static function filterSearch($request, $permissions, $query)
    {
        if ($request->from_date) {
            $query->where('dt.created_at', '>=', $request->from_date . ' 00:00:00');
        }
        if ($request->to_date) {
            $query->where('dt.created_at', '<=', $request->to_date . ' 23:59:59');
        }

        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('dt.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where('dt.department_id', '=', auth()->user()->info->department_id);
        } else if($permissions['is_part']) {
            $query->where('dt.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('dt.created_by', '=', auth()->user()->id);
        }

        // if ($request->company_id) {
        //     $query->where('dt.company_id', $request->company_id);
        // }

        // if ($request->department_id) {
        //     $query->where('dt.department_id', $request->department_id);
        // }

        // if ($request->part_id) {
        //     $query->where('dt.part_id', $request->part_id);
        // }

        // if ($request->employee_id) {
        //     $query->where('dt.created_by', $request->employee_id);
        // }

        if ($request->delivery_trip_accounting) {
            $query->where('dta.code', 'like', '%' . $request->delivery_trip_accounting . '%');
        }

        if ($request->delivery_trip) {
            $query->where('dt.code', 'like', '%' . $request->delivery_trip . '%');
        }

        if ($request->driver_staff) {
            $query->where('dt.driver_staff', 'like', '%' . $request->driver_staff . '%');
        }

        if ($request->road_id) {
            $query->where('dt.road_id', $request->road_id);
        }

        if ($request->license_plate_id) {
            $query->where('dt.license_plate_id', $request->license_plate_id);
        }

        if ($request->payload_id) {
            $query->where('dt.vehicle_payload_id', $request->payload_id);
        }

        if ($request->vehicle_categorie_id) {
            $query->where('dt.vehicle_category_id', $request->vehicle_categorie_id);
        }

        return $query;
    }

    /**
     * @param Request $request
     * @return array
     */
    public static function getReportSupplierData($request, $get_all = false)
    {
        if (!empty($request->input('current_page'))) {
            $page = $request->input('current_page');
        } else {
            $page = "1";
        }
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $account_id = 21; // tài khoản 131
        // $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        // $account_ids = array_merge([$account_id], $account_children_ids);

        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        $query = AccountDetail::query()
            ->select([
                'supplier_id',
                'contractable_id',
                'contractable_type',
                // hàng hóa chi phí
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport', 'App\\\Model\\\Warehouse\\\OrderImportRequest') THEN money_value_exchange ELSE 0 END) as total_payable")),
                // điều chỉnh công nợ phát sinh có
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt_has")),
                // xuất trả lại
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
                // đã thanh toán
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_paid")),
                // ĐIều chỉnh công nợ phát sinh nợ
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value_exchange ELSE 0 END) as sum_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value_exchange ELSE 0 END) as sum_has")),
                DB::raw("(CASE
                    WHEN contractable_type = 'App\\\Model\\\Order\\\BuyContract2' THEN 'buy_contract_2'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContract' THEN 'inland_buy_contract'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContractNew' THEN 'inland_buy_contract_new'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\FirmWarrantyConfirm' THEN 'firm_warranty_confirm'
                    ELSE 'inventory_discrepancy_hadling_import' END) as contract_type")
            ])
            ->with([
                'supplier' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'contractable.employee_create.info.part',
                'contractable.employee_create.info.department',
            ])
            ->whereHas('supplier', function($q) {
                $q->where('customer_type', '!=', 3);
            })
            ->whereIn('contractable_type', [BuyContract2::class, InlandBuyContract::class, InlandBuyContractNew::class, FirmWarrantyConfirm::class, InventoryDiscrepancyHandlingImport::class, BuyDebtContractBeginning::class])
            ->whereNotNull('supplier_id')
            ->where('money_value_exchange', '>', 0)
            ->where('account_id', 99);

        $query = self::permissionsFilterDataSupplier($query, $request);
        $query->groupBy('supplier_id', 'contractable_id', 'contractable_type');

        if(!empty($request->amount_left_to_pay)) {
            if($request->amount_left_to_pay == 2) {
                $query = $query->havingRaw('((sum_has - sum_debt) + (total_payable + adjust_debt_has) - (total_returned_debt + total_paid + adjust_debt)) > 0 ');
            } elseif ($request->amount_left_to_pay == 3) {
                $query = $query->havingRaw('((sum_has - sum_debt) + (total_payable + adjust_debt_has) - (total_returned_debt + total_paid + adjust_debt)) < 0');
            }
        }

        $rawQuery = self::getSql($query);

        $collections = $query
            ->havingRaw('sum_has - sum_debt + total_payable + adjust_debt_has + total_returned_debt + total_paid + adjust_debt <> 0')
            ->orderBy('supplier_id');

        // if($get_all) {
        //     $collections = $collections->get();
        // } else {
        //     $collections = $collections->limit($perPage)->offset($offset)->get();
        // }
        $collections = $collections->get();
        $data = collect([]);
        $current_supplier = null;
        $rows = collect([]);
        $current_page = $request->get('current_page');
        if ($current_page > 1) {
            // từ trang thứ 2 trở đi, lấy về số ncc ở các trang trước
            $first = $collections->first();
            if ($first) {
                $count = DB::table(DB::raw("(" . $rawQuery . ") as item"))
                    ->whereRaw(DB::raw('sum_has - sum_debt + total_payable + adjust_debt_has + total_returned_debt + total_paid + adjust_debt <> 0'))
                    ->where('supplier_id', '<', $first->supplier_id)
                    ->orderBy('supplier_id')
                    ->count(DB::raw('DISTINCT supplier_id'));
                $number = $count + 1;
            } else {
                $number = 1;
            }
        } else {
            $number = 1;
        }

        $index = 1;
        foreach ($collections as $collection) {
            $collection->total_debt_1311_begin = $collection->sum_has - $collection->sum_debt;
            $collection->amount_left_to_pay = $collection->total_debt_1311_begin + $collection->total_payable + $collection->adjust_debt_has - $collection->total_returned_debt - $collection->total_paid - $collection->adjust_debt;
            // lấy thông tin khách hàng, kiểm tra và add thông tin kh vào đầu mảng
            if (!$current_supplier) {
                $current_supplier = $collection->supplier ?? [];
                $current_supplier->number_order = $number;
                $index = 1;
            } else {
                if ($current_supplier->id != $collection->supplier_id) {
                    $number += 1;
                    $rows->prepend($current_supplier);
                    $data = $data->concat($rows);
                    $current_supplier = $collection->supplier;
                    $current_supplier->number_order = $number;
                    $rows = collect([]);
                    $index = 1;
                }
            }

            // tính tổng
            $current_supplier->total_debt_1311_begin += $collection->total_debt_1311_begin;
            $current_supplier->total_payable += $collection->total_payable;
            $current_supplier->adjust_debt_has += $collection->adjust_debt_has;
            $current_supplier->total_returned_debt += $collection->total_returned_debt;
            $current_supplier->total_paid += ($collection->total_paid ?: 0);
            $current_supplier->adjust_debt += $collection->adjust_debt;
            $current_supplier->amount_left_to_pay += $collection->amount_left_to_pay;

            $collection->number_order = "$number.$index";
            $index += 1;
            // lây thông tin hợp đồng
            if ($collection->contractable) {
                if ($collection->contract_type == 'buy_contract_2') {
                    $link = '<a target="_blank" href="' . route('buyContract2.show', $collection->contractable->id) . '">' . $collection->contractable->code . '</a>';
                } else if ($collection->contract_type == 'inland_buy_contract') {
                    $link = '<a target="_blank" href="' . route('inlandBuyContract.show', $collection->contractable->id) . '">' .  $collection->contractable->code . '</a>';
                } else if ($collection->contract_type == 'inland_buy_contract_new') {
                    $link = '<a target="_blank" href="' . route('inlandBuyContractNew.show', $collection->contractable->id) . '">' . $collection->contractable->code . '</a>';
                } else if ($collection->contract_type == 'firm_warranty_confirm') {
                    $link = '<a target="_blank" href="' . route('firmWarrantyConfirm.show', $collection->contractable->id) . '">' . $collection->contractable->code . '</a>';
                } else {
                    $link = '<a target="_blank" href="' . route('inventory.discrepancy.show', $collection->contractable->id) . '">' . $collection->contractable->code . '</a>';
                }
                $collection->contractable->link = $link;
            }
            $rows->add($collection);
        }
        if ($current_supplier) {
            $current_supplier->number_order = $number;
            $rows->prepend($current_supplier);
        }

        $dept_begin = self::getDeptSupplierBegin($request);
        $summary = self::getReportSupplierSummary($request, $dept_begin);
        return [
            'data' => $data->concat($rows),
            'current_page' => $page,
            'summary' => $summary,
            'dept_begin' => $dept_begin
        ];
    }

    /**
     * @param Request $request
     * @return Builder|Model|object|null
     */
    public static function getReportSupplierSummary($request, $dept_begin)
    {
        $account_id = 21; // tài khoản 131
        // $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        // $account_ids = array_merge([$account_id], $account_children_ids);
        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        $query = AccountDetail::query()
            ->select([
                // hàng hóa chi phí
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport',  'App\\\Model\\\Warehouse\\\OrderImportRequest') THEN money_value_exchange ELSE 0 END) as total_payable")),
                // điều chỉnh công nợ phát sinh có
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt_has")),
                // xuất trả lại
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
                // đã thanh toán
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_paid")),
                // ĐIều chỉnh công nợ phát sinh nợ
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt")),
            ])
            ->whereIn('contractable_type', [BuyContract2::class, InlandBuyContract::class, InlandBuyContractNew::class, FirmWarrantyConfirm::class, InventoryDiscrepancyHandlingImport::class, BuyDebtContractBeginning::class])
            ->whereHas('supplier', function($q) {
                $q->where('customer_type', '!=', 3);
            })
            ->whereNotNull('supplier_id')
            ->where('account_id', 99);

        $query = self::permissionsFilterDataSupplier($query, $request);
        $rsl = $query->first();
        $rsl->amount_left_to_pay = $dept_begin + $rsl->total_payable + $rsl->adjust_debt_has - $rsl->total_returned_debt - $rsl->total_paid - $rsl->adjust_debt;
        return $rsl;
    }

    /**
     * @param Request $request
     * @return Builder|Model|object|null
     */
    public static function getReportSupplierNationSummary($request, $dept_begin)
    {
        $account_id = 21; // tài khoản 131
        // $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        // $account_ids = array_merge([$account_id], $account_children_ids);
        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        $query = AccountDetail::query()
            ->select([
                // hàng hóa chi phí
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_payable")),
                // điều chỉnh công nợ phát sinh có
                // hàng hóa chi phí
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport', 'App\\\Model\\\Warehouse\\\OrderImportRequest') THEN money_value_exchange ELSE 0 END) as total_payable")),
                // điều chỉnh công nợ phát sinh có
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt_has")),
                // xuất trả lại
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
                // đã thanh toán
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_paid")),
                // ĐIều chỉnh công nợ phát sinh nợ
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt")),
            ])
            ->whereIn('contractable_type', [BuyContract2::class, InlandBuyContract::class, InlandBuyContractNew::class, FirmWarrantyConfirm::class, InventoryDiscrepancyHandlingImport::class, BuyDebtContractBeginning::class])
            ->whereHas('supplier', function($q) {
                $q->where('customer_type', '=', 3);
            })
            ->whereNotNull('supplier_id')
            ->where('account_id', 99);

        $query = self::permissionsFilterDataSupplierNation($query, $request);
        $rsl = $query->first();
        $rsl->amount_left_to_pay = $dept_begin + $rsl->total_payable + $rsl->adjust_debt_has - $rsl->total_returned_debt - $rsl->total_paid - $rsl->adjust_debt;
        return $rsl;
    }

    /**
     * @param $request
     * @param $account_id
     * @param false $is_employee
     * @param bool $is_rule_contract
     * @return HigherOrderBuilderProxy|int|mixed
     */
    public static function getDeptSupplierBegin($request)
    {
        // $account = Account::query()->where('id', $account_id)->first();
        // $account_child = Account::query()->where('identify_number_parent', $account->identify_number)->pluck('id')->toArray();
        //$accounts_search = array_merge($account_child, [$account->id]);

        // lấy phát sinh nợ đến trước ngày date_from
        if ($request->date_from || $request->startDate) {
            $date_from = $request->date_from ? Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d') : $request->startDate;

            $q = AccountDetail::query()
                ->select(
                    DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                    DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_has")
                );

            $q->where('account_id', 99)
                ->whereDate('invoiceable_date_accounting', '<', $date_from)
                ->whereIn('contractable_type', [BuyContract2::class, InlandBuyContract::class, InlandBuyContractNew::class, FirmWarrantyConfirm::class, InventoryDiscrepancyHandlingImport::class, BuyDebtContractBeginning::class])
                ->whereHas('supplier', function($q) {
                    $q->where('customer_type', '!=', 3);
                })
                ->whereNotNull('supplier_id');

            $q = self::permissionsFilterDataSupplier($q, $request, 1);

            $rsl = $q->first();
            return $rsl->total_has - $rsl->total_debt;
        }

        return 0;
    }

    /**
     * @param $request
     * @param $account_id
     * @param false $is_employee
     * @param bool $is_rule_contract
     * @return HigherOrderBuilderProxy|int|mixed
     */
    public static function getDeptSupplierNationBegin($request)
    {
        // $account = Account::query()->where('id', $account_id)->first();
        // $account_child = Account::query()->where('identify_number_parent', $account->identify_number)->pluck('id')->toArray();
        //$accounts_search = array_merge($account_child, [$account->id]);

        // lấy phát sinh nợ đến trước ngày date_from
        if ($request->date_from || $request->startDate) {
            $date_from = $request->date_from ? Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d') : $request->startDate;

            $q = AccountDetail::query()
                ->select(
                    DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                    DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_has")
                );

            $q->where('account_id', 99)
                ->whereDate('invoiceable_date_accounting', '<', $date_from)
                ->whereIn('contractable_type', [BuyContract2::class, InlandBuyContract::class, InlandBuyContractNew::class, FirmWarrantyConfirm::class, InventoryDiscrepancyHandlingImport::class, BuyDebtContractBeginning::class])
                ->whereHas('supplier', function($q) {
                    $q->where('customer_type', '=', 3);
                })
                ->whereNotNull('supplier_id');

            $q = self::permissionsFilterDataSupplierNation($q, $request, 1);

            $rsl = $q->first();
            return $rsl->total_has - $rsl->total_debt;
        }

        return 0;
    }


    /**
     * @param $query
     * @param $request
     * @param $rule_contract
     * @return \Illuminate\Database\Query\Builder
     */
    public static function permissionsFilterDataSupplier($query, $request, $type = null)
    {
        $user = Auth::user();

        if ($user->can('Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo tổng công ty')) {

        } elseif ($user->can('Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo công ty')) {
            $query->where('company_id', $user->info->company_id);
        } elseif ($user->can('Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo phòng ban')) {
            $department_ids = EmployeeManageDepartment::where('employee_id',
                $user->id)->pluck('department_id')->toArray();
            $query->whereIn('department_id', $department_ids);
        } elseif ($user->can('Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo bộ phận')) {
            $part_ids = EmployeeManagePart::where('employee_id', $user->id)->pluck('part_id')->toArray();
            $query->whereIn('part_id', $part_ids);
        } else {
            if (empty($request->employees)) {
                $query->where('contract_created_by', $user->id);
            }
        }

        if (!empty($request->companies)) {
            $query->whereIn('company_id', $request->companies);
        }

        if (!empty($request->departments)) {
            $query->whereIn('department_id', $request->departments);
        }

        if (!empty($request->parts) && !in_array('not_in_part', $request->parts)) {
            $query->whereIn('part_id', $request->parts);
        }

        if (!empty($request->employees)) {
            if (is_array($request->employees)) {
                $query->whereIn('contract_created_by', $request->employees);
            } else {
                $query->where('contract_created_by', $request->employees);
            }
        }

        if ((!empty($request->customers))) {
            $query->whereIn('supplier_id', $request->customers);
        }

        if (!empty($request->contract_code)) {
            $query->where('contractable_code', $request->contract_code);
        }

        if ($request->firm_warranty_code) {
            $query->where('contractable_code', 'like', '%' . $request->firm_warranty_code . '%')
                ->where('contractable_type', FirmWarrantyConfirm::class);
        }

        if ($request->inventory_discrepancy_handling_import_code) {
            $query->where('contractable_code', 'like', '%' . $request->inventory_discrepancy_handling_import_code . '%')
                ->where('contractable_type', InventoryDiscrepancyHandlingImport::class);
        }

//        if (!empty($request->startDate)) {
//            $query->whereDate('invoiceable_date_accounting', '>=', $request->startDate);
//        }

        if (!$type && !empty($request->endDate)) {
            $query->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate));
        }

        return $query;
    }

     /**
     * @param $query
     * @param $request
     * @param $rule_contract
     * @return \Illuminate\Database\Query\Builder
     */
    public static function permissionsFilterDataSupplierNation($query, $request, $type = null)
    {
        $user = Auth::user();

        if ($user->can('Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo tổng công ty')) {

        } elseif ($user->can('Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo công ty')) {
            $query->where('company_id', $user->info->company_id);
        } elseif ($user->can('Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo phòng ban')) {
            $department_ids = EmployeeManageDepartment::where('employee_id',
                $user->id)->pluck('department_id')->toArray();
            $query->whereIn('department_id', $department_ids);
        } elseif ($user->can('Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo bộ phận')) {
            $part_ids = EmployeeManagePart::where('employee_id', $user->id)->pluck('part_id')->toArray();
            $query->whereIn('part_id', $part_ids);
        } else {
            if (empty($request->employees)) {
                $query->where('contract_created_by', $user->id);
            }
        }

        if (!empty($request->companies)) {
            $query->whereIn('company_id', $request->companies);
        }

        if (!empty($request->departments)) {
            $query->whereIn('department_id', $request->departments);
        }

        if (!empty($request->parts) && !in_array('not_in_part', $request->parts)) {
            $query->whereIn('part_id', $request->parts);
        }

        if (!empty($request->employees)) {
            if (is_array($request->employees)) {
                $query->whereIn('contract_created_by', $request->employees);
            } else {
                $query->where('contract_created_by', $request->employees);
            }
        }

        if ((!empty($request->customers))) {
            $query->whereIn('supplier_id', $request->customers);
        }

        if (!empty($request->contract_code)) {
            $query->where('contractable_code', $request->contract_code);
        }

        if ($request->firm_warranty_code) {
            $query->where('contractable_code', 'like', '%' . $request->firm_warranty_code . '%')
                ->where('contractable_type', FirmWarrantyConfirm::class);
        }

        if ($request->inventory_discrepancy_handling_import_code) {
            $query->where('contractable_code', 'like', '%' . $request->inventory_discrepancy_handling_import_code . '%')
                ->where('contractable_type', InventoryDiscrepancyHandlingImport::class);
        }

//        if (!empty($request->startDate)) {
//            $query->whereDate('invoiceable_date_accounting', '>=', $request->startDate);
//        }

        if (!$type && !empty($request->endDate)) {
            $query->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate));
        }

        return $query;
    }

    /**
     * @param Request $request
     * @return array
     */
    public static function getReportSupplierNationData($request, $get_all = false)
    {
        if (!empty($request->input('current_page'))) {
            $page = $request->input('current_page');
        } else {
            $page = "1";
        }
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $account_id = 21; // tài khoản 131
        $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_ids = array_merge([$account_id], $account_children_ids);

        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        // Get NCC
        $datas = self::getSupplierNationDatas($request, $start_date);
        // Get HĐ theo NCC
        $contracts = self::getSupplierContractNationDatas($request, $start_date);
        $datas = $datas->map(function ($supplier) use ($contracts, $request) {
            $contractCo = $contracts
                ->where('supplier_id', $supplier['supplier_id'])
                ->values();
            $amount_left_to_exchange = $contractCo->sum('amount_left_to_exchange');
            $supplier['amount_left_to_exchange'] = $amount_left_to_exchange;
            $supplier['contracts'] = $contractCo;
            return $supplier;
        });
        return $datas;
    }

    public static function getSupplierNationDatas($request, $start_date) {
        $datas = collect();
        $query = AccountDetail::query()
            ->select([
                'supplier_id',
                // hàng hóa chi phí
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport', 'App\\\Model\\\Warehouse\\\OrderImportRequest') THEN money_value ELSE 0 END) as total_payable")),
                // điều chỉnh công nợ phát sinh có
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value ELSE 0 END) as adjust_debt_has")),
                // xuất trả lại
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport') THEN money_value ELSE 0 END) as total_returned_debt")),
                // đã thanh toán
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value ELSE 0 END) as total_paid")),
                // ĐIều chỉnh công nợ phát sinh nợ
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value ELSE 0 END) as sum_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value ELSE 0 END) as sum_has")),
                DB::raw("(CASE
                    WHEN contractable_type = 'App\\\Model\\\Order\\\BuyContract2' THEN 'buy_contract_2'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContract' THEN 'inland_buy_contract'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContractNew' THEN 'inland_buy_contract_new'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\FirmWarrantyConfirm' THEN 'firm_warranty_confirm'
                    WHEN contractable_type = 'App\\Model\\Contract\\BuyDebtContractBeginning' THEN 'buy_debt_contract_beginning'
                    ELSE 'inventory_discrepancy_hadling_import' END) as contract_type")
            ])
            ->with([
                'supplier' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'currency',
            ])
            ->whereHas('supplier', function($q) {
                $q->where('customer_type', '=', 3);
            })
            ->whereIn('contractable_type', [BuyContract2::class, InlandBuyContract::class, InlandBuyContractNew::class, FirmWarrantyConfirm::class, InventoryDiscrepancyHandlingImport::class, BuyDebtContractBeginning::class])
            ->whereNotNull('supplier_id')
            ->where('money_value', '>', 0)
            ->where('account_id', 99);

        $query = self::permissionsFilterDataSupplierNation($query, $request);
        $query = $query->groupBy('supplier_id');
        $collections = $query
            ->havingRaw('sum_has - sum_debt + total_payable + adjust_debt_has + total_returned_debt + total_paid + adjust_debt <> 0')
            ->orderBy('supplier_id');
        $collections = $collections->get()->toArray();

        foreach ($collections as $item) {
            $item['total_debt_1311_begin'] =  $item['sum_has'] - $item['sum_debt'];
            $item['total_adjust_debt_has'] =  $item['adjust_debt_has'] + $item['total_payable'];
            $item['total_return'] =  $item['total_returned_debt'] ?? 0 + $item['adjust_debt'] ?? 0 + $item['total_paid'] ?? 0;
            $item['amount_left_to_pay'] =  $item['total_debt_1311_begin'] + $item['total_adjust_debt_has'] - $item['total_return'];
            $item['amount_left_to_exchange'] = 0;
            $datas->push(collect($item));
        }
        return $datas;
    }

    public static function getSupplierContractNationDatas($request, $start_date) {
        $datas = collect();
        $query = AccountDetail::query()
            ->select([
                'supplier_id',
                'contractable_id',
                'contractable_type',
                'currency_id',
                'exchange_rate',
                // hàng hóa chi phí
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport', 'App\\\Model\\\Warehouse\\\OrderImportRequest') THEN money_value ELSE 0 END) as total_payable")),
                // điều chỉnh công nợ phát sinh có
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value ELSE 0 END) as adjust_debt_has")),
                // xuất trả lại
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport') THEN money_value ELSE 0 END) as total_returned_debt")),
                // đã thanh toán
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value ELSE 0 END) as total_paid")),
                // ĐIều chỉnh công nợ phát sinh nợ
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value ELSE 0 END) as sum_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value ELSE 0 END) as sum_has")),
                DB::raw("(CASE
                    WHEN contractable_type = 'App\\\Model\\\Order\\\BuyContract2' THEN 'buy_contract_2'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContract' THEN 'inland_buy_contract'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContractNew' THEN 'inland_buy_contract_new'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\FirmWarrantyConfirm' THEN 'firm_warranty_confirm'
                    WHEN contractable_type = 'App\\Model\\Contract\\BuyDebtContractBeginning' THEN 'buy_debt_contract_beginning'
                    ELSE 'inventory_discrepancy_hadling_import' END) as contract_type")
            ])
            ->with([
                'supplier' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'contractable.employee_create.info.part',
                'contractable.employee_create.info.department',
                'currency',
            ])
            ->whereHas('supplier', function($q) {
                $q->where('customer_type', '=', 3);
            })
            ->whereIn('contractable_type', [BuyContract2::class, InlandBuyContract::class, InlandBuyContractNew::class, FirmWarrantyConfirm::class, InventoryDiscrepancyHandlingImport::class, BuyDebtContractBeginning::class])
            ->whereNotNull('supplier_id')
            ->where('money_value', '>', 0)
            ->where('account_id', 99);

        $query = self::permissionsFilterDataSupplierNation($query, $request);
        $query->groupBy('supplier_id', 'contractable_id', 'contractable_type');

        $collections = $query
            ->havingRaw('sum_has - sum_debt + total_payable + adjust_debt_has + total_returned_debt + total_paid + adjust_debt <> 0')
            ->orderBy('supplier_id');

        $collections = $collections->get();

        foreach ($collections as $item) {
            // lây thông tin hợp đồng
            if ($item['contractable']) {
                if ($item['contract_type'] == 'buy_contract_2') {
                    $link = '<a target="_blank" href="' . route('buyContract2.show', $item['contractable']['id']) . '">' .  $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'inland_buy_contract') {
                    $link = '<a target="_blank" href="' . route('inlandBuyContract.show', $item['contractable']['id']) . '">' .  $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'inland_buy_contract_new') {
                    $link = '<a target="_blank" href="' . route('inlandBuyContractNew.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'firm_warranty_confirm') {
                    $link = '<a target="_blank" href="' . route('firmWarrantyConfirm.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'buy_debt_contract_beginning') {
                    $link = '<a target="_blank" href="' . route('buyDebtBeginning.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                } else {
                    $link = '<a target="_blank" href="' . route('inventory.discrepancy.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                }
                $item['contractable']['link'] = $link;
            }
            $item['total_debt_1311_begin'] =   (float) $item['sum_has'] -  (float) $item['sum_debt'];
            $item['total_adjust_debt_has'] =  (float) $item['adjust_debt_has'] + (float) $item['total_payable'];
            $item['total_return'] =  (float) $item['total_returned_debt'] + (float) $item['adjust_debt'] + (float) $item['total_paid'];
            $item['amount_left_to_pay'] =  $item['total_debt_1311_begin'] + $item['total_adjust_debt_has'] - $item['total_return'];
            $item['amount_left_to_exchange'] = $item['amount_left_to_pay'] * $item['exchange_rate'];
            $datas->push(collect($item));
        }
        return $datas;
    }
}
