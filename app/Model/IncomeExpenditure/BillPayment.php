<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\Account;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\Work;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Sale\Customer;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $code
 * @property int $type_payment
 * @property int $type
 * @property string $reason
 * @property int $created_by
 * @property int $type_money_id
 * @property string $note
 * @property int $updated_by
 * @property int $status
 * @property string $date_accounting
 * @property float $exchange_rate
 * @property int $bill_payment_request_id
 * @property int $account_has
 * @property int $approved_id
 *
 * @property-read Customer $customer
 * @property-read BillPaymentRequest $bill_payment_request
 * @property-read BillPaymentDetail[] $details
 */
class BillPayment extends BaseModel
{
    protected $fillable = [
        'code',
        'bill_payment_request_id',
        'status',
        'date_accounting',
        'receiver',
        'created_by',
        'updated_by',
        'account_has',
        'approved_id',
        'company_id',
        'department_id',
        'part_id',
        'note',
        'sum_payment_money_request_exchange',
        'sum_payment_money_approve_exchange',
        'type',
        'type_payment',
        'type_money_id',
        'exchange_rate',
        'reason',
        'payment_department_id'
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->info->company_id;
            $model->department_id = auth()->user()->info->department_id;
            $model->part_id = auth()->user()->info->part_id;
            $model->save();
        });
    }

    const STATUS_CREATING = 1;
    const STATUS_AWAITING_APPROVE = 2;
    const STATUS_APPROVED = 3;
    const STATUS_CANCEL = 4;
    const STATUS_AWAITING_ACCOUNTING_APPROVE = 5;


    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_AWAITING_APPROVE,
            'name' => 'Chờ chi tiền',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_APPROVED,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_CANCEL,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_AWAITING_ACCOUNTING_APPROVE,
            'name' => 'Chờ KT trưởng duyệt',
            'type' => 'danger'
        ],
    ];

    /**
     * @return HasMany
     */
    public function details()
    {
        return $this->hasMany(BillPaymentDetail::class, 'bill_payment_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function bill_payment_request()
    {
        return $this->belongsTo(BillPaymentRequest::class, 'bill_payment_request_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function accountHas()
    {
        return $this->belongsTo(Account::class, 'account_has');
    }

    public function payment_department()
    {
        return $this->belongsTo(Department::class, 'payment_department_id', 'id');
    }

    /**
     * @param $value
     * @return string
     */
    public function getDateAccountingAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function canApprove ()
    {
        return auth()->user()->can('Thủ quỹ duyệt phiếu chi') && $this->status == self::STATUS_AWAITING_APPROVE;
    }

    /**
     * @return string
     */
    public function getLinkAttribute()
    {
        return '<a href="' . route('bill_payment.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function diff_employees()
    {
        return $this->hasMany(BillPaymentDetail::class, 'bill_payment_id', 'id')->where('type_payment_employee', 1);
    }

    public function commission_months()
    {
        return $this->hasMany(BillPaymentDetail::class, 'bill_payment_id', 'id')->where('type_payment_employee', 2);
    }

    public function commission_quarters()
    {
        return $this->hasMany(BillPaymentDetail::class, 'bill_payment_id', 'id')->where('type_payment_employee', 3);
    }

    public function commission_bonus_quarters()
    {
        return $this->hasMany(BillPaymentDetail::class, 'bill_payment_id', 'id')->where('type_payment_employee', 4);
    }

    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = BillPayment::query()->with([
            'bill_payment_request' => function ($q) {
                $q->with([
                    'department',
                    'employee_create' => withInfo()
                ]);
            },
            'details',
            'employee_create' => withInfo(),
            'payment_department'
        ]);
        $user = auth()->user();
        if ($request->_type == 'all') {
            if ($user->can('Xem tất cả phiếu chi của tổng công ty')) {
            } else if ($user->can('Xem tất cả phiếu chi của công ty')) {
                $query->where('company_id', $user->info->company_id);
            } else {
                $query->where('created_by', $user->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::STATUS_CREATING)->orWhere(function ($q1) {
                    $q1->where('status', self::STATUS_CREATING)->where('created_by', auth()->user()->id);
                });
            });
        }

        if ($request->_type == 'index') {
            $query->where('created_by', auth()->user()->id);
        }

        if ($request->_type == 'approved') {
            $query->where(function ($sql) {
                $sql->where('approved_id', auth()->user()->id)->orWhere('accounting_approved_id', auth()->user()->id);
            });
        }

        if ($request->_type == 'for-approved') {
            $query->where('company_id', $user->info->company_id)
                ->where(function ($sql) use ($user) {
                    if ($user->hasPermissionTo('Thủ quỹ duyệt phiếu chi')) {
                        $sql->orWhere('status', 2);
                    }
                    if ($user->hasPermissionTo('Kế toán trưởng duyệt phiếu chi')) {
                        $sql->orWhere('status', 5);
                    }
            });
        }

        if ($request->money_from) {
            $money_from = str_replace(',', '', $request->money_from);
            $query->where('sum_payment_money_approve_exchange', '>=', $money_from);
        }

        if ($request->money_to) {
            $money_to = str_replace(',', '', $request->money_to);
            $query->where('sum_payment_money_approve_exchange', '<=', $money_to);
        }
        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->part)) {
            $query->where('part_id', $request->part);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->code_bill_payment_request) {
            $query->whereHas('bill_payment_request', function ($sql) use ($request) {
                $sql->where('code', 'like', '%' . $request->code_bill_payment_request . '%');
            });
        }

        if ($request->created_by_request) {
            $query->whereHas('bill_payment_request', function ($sql) use ($request) {
                $sql->where('created_by', $request->created_by_request);
            });
        }

        if (!empty($request->type)) {
            $query->where('type', $request->type);
        }

        if ($request->startDate) {
            $query->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<', $request->endDate);
        }

        if ($request->object_id) {
            $query->whereHas('details', function ($sql) use ($request) {
                $sql->where(function ($q) use ($request) {
                    $q->where('customer_id', $request->object_id)->whereOr('supplier_id', $request->object_id);
                });
            });
        }


        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }


        return $query;
    }

    /**
     * @param $id
     * @return BillPayment
     */
    public static function getDataForEdit($id)
    {
        /** @var BillPayment $data */
        $data = BillPayment::query()->where('id', $id)->with([
            'bill_payment_request',
            'employee_create' => withInfo(true),
            'details' => function ($q) {
                $q->with([
                    'customer',
                    'supplier',
                    'employee',
                    'contractable'
                ]);
            }
        ])->firstOrFail();
        $data->department_name = $data->employee_create->info->department->name;
        $bill_payment_request = $data->bill_payment_request ?? null;
        if ($bill_payment_request) {
            $data->bill_payment_request->banks = $bill_payment_request->supplier ? $bill_payment_request->supplier->supplier_banks->where('is_main', 1)->all() : [];
            $data->bill_payment_request->mid_banks = $bill_payment_request->supplier ? $bill_payment_request->supplier->supplier_banks->where('is_main', 0)->all() : [];
            $data->bill_payment_request->supplier_type = $bill_payment_request->supplier ? $bill_payment_request->supplier->type : '';
            $data->bill_payment_request->created_by_name = $bill_payment_request->employee_create->fullname;
            $data->bill_payment_request->department_name = $bill_payment_request->employee_create->info->department->name;
        }
        $employee_ids = [];
        foreach ($data->details as $detail) {
            $employee_ids[$detail->employee_id] = true;
            $detail->has_invoice = $detail->contractable->has_invoice ?? 0;
            $detail->contract_type = $detail->contractable->type ?? null;
            $detail->is_payment_begin = (bool)$detail->is_payment_begin;
            foreach ($detail->product_export_requests as $product_export_request) {
                $product_export_request->product_export_request_code = $product_export_request->product_export_request->code;
                $product_export_request->can_payment_money = $product_export_request->product_export_request->get_can_payment_money($data->bill_payment_request->type);
            }
        }
        $data->employee_ids = $employee_ids;
        return $data;
    }

    /**
     * @param $details
     */
    public function syncDetails($details)
    {
        $bill_payment_details = BillPaymentDetail::query()->where('bill_payment_id', $this->id)->get();
        foreach ($bill_payment_details as $bill_payment_detail) {
            BillPaymentDetailProductExportRequest::query()->where('bill_payment_detail_id', $bill_payment_detail->id)->delete();
            $bill_payment_detail->delete();
        }
        $sum_payment_money_request_exchange = 0;
        $sum_payment_money_approve_exchange = 0;
        foreach ($details as $detail) {
            $sum_payment_money_request_exchange += $detail['payment_money_request_exchange'] ?? 0;
            $sum_payment_money_approve_exchange += $detail['payment_money_approve_exchange'] ?? 0;
            $bill = BillPaymentDetail::create([
                'bill_payment_id' => $this->id,
                'account_dept' => $detail['account_dept'],
                'customer_id' => $detail['customer_id'] ?? null,
                'customer_code' => $detail['customer_code'] ?? null,
                'customer_name' => $detail['customer_name'] ?? null,
                'supplier_id' => $detail['supplier_id'] ?? null,
                'supplier_code' => $detail['supplier_code'] ?? null,
                'supplier_name' => $detail['supplier_name'] ?? null,
                'employee_id' => $detail['employee_id'] ?? null,
                'employee_code' => $detail['employee_code'] ?? null,
                'employee_name' => $detail['employee_name'] ?? null,
                'contractable_id' => $detail['contractable_id'] ?? null,
                'contract_code' => $detail['contract_code'] ?? null,
                'contractable_type' => $detail['contractable_type'] ?? null,
                'type_contract_import' => $detail['type_contract_import'] ?? null,
                'payment_money_request' => $detail['payment_money_request'] ?? 0,
                'payment_money_request_exchange' => $detail['payment_money_request_exchange'] ?? 0,
                'payment_money_approve' => $detail['payment_money_approve'] ?? 0,
                'payment_money_approve_exchange' => $detail['payment_money_approve_exchange'] ?? 0,
                'is_payment_begin' => $detail['is_payment_begin'] ?? 0,
                'work_id' => $detail['work_id'] ?? null,
                'note' => $detail['note'] ?? null,
                'diff_employee' => $detail['diff_employee'] ?? 0,
                'commission_month' => $detail['commission_month'] ?? 0,
                'commission_quarter' => $detail['commission_quarter'] ?? 0,
                'commission_bonus_quarter' => $detail['commission_bonus_quarter'] ?? 0,
                'delivery_money' => $detail['delivery_money'] ?? 0,
                'other_cost' => $detail['other_cost'] ?? 0,
                'payment_diff_employee' => $detail['payment_diff_employee'] ?? 0,
                'payment_commission_month' => $detail['payment_commission_month'] ?? 0,
                'payment_commission_quarter' => $detail['payment_commission_quarter'] ?? 0,
                'payment_commission_bonus_quarter' => $detail['payment_commission_bonus_quarter'] ?? 0,
                'payment_delivery_money' => $detail['payment_delivery_money'] ?? 0,
                'payment_other_cost' => $detail['payment_other_cost'] ?? 0,
                'payment_market_cost' => $detail['payment_market_cost'] ?? 0,
                'payment_extra' => $detail['payment_extra'] ?? 0,

                'delivery_trip_accounting_id' => $detail['delivery_trip_accounting_id'] ?? null,
                'delivery_trip_accounting_code' => $detail['delivery_trip_accounting_code'] ?? null,
                'other_delivery_trip_accounting_id' => $detail['other_delivery_trip_accounting_id'] ?? null,
                'other_delivery_trip_accounting_code' => $detail['other_delivery_trip_accounting_code'] ?? null,
                'bill_payment_request_detail_id' => $detail['bill_payment_request_detail_id'] ?? null,

            ]);

            if (isset($detail['product_export_requests'])) {
                foreach ($detail['product_export_requests'] as $product_export_request) {
                    BillPaymentDetailProductExportRequest::create([
                        'bill_payment_detail_id' => $bill->id,
                        'product_export_request_id' => $product_export_request['product_export_request_id'],
                        'allocated_value' => $product_export_request['allocated_value'],
                        'allocated_value_exchange' => $product_export_request['allocated_value_exchange']
                    ]);
                }
            }
        }
        BillPayment::query()->where('id', $this->id)->update([
            'sum_payment_money_request_exchange' => $sum_payment_money_request_exchange,
            'sum_payment_money_approve_exchange' => $sum_payment_money_approve_exchange,
        ]);
    }

    public function validatePaymentMoney ($details) {
        $status = true;
        foreach ($details as $detail) {
            if ($detail['diff_employee'] < $detail['payment_diff_employee'] && $detail['payment_diff_employee'] != 0) $status = false;
            if ($detail['commission_month'] < $detail['payment_commission_month'] && $detail['payment_commission_month'] != 0) $status = false;
            if ($detail['commission_quarter'] < $detail['payment_commission_quarter'] && $detail['payment_commission_quarter'] != 0) $status = false;
            if ($detail['commission_bonus_quarter'] < $detail['payment_commission_bonus_quarter'] && $detail['payment_commission_bonus_quarter'] != 0) $status = false;
            if ($detail['delivery_money'] < $detail['payment_delivery_money'] && $detail['payment_delivery_money'] != 0) $status = false;
            if ($detail['other_cost'] < $detail['payment_other_cost'] && $detail['payment_other_cost'] != 0) $status = false;
        }
        return $status;
    }


    /**
     * @param $data
     * @param $type_payment_employee
     * @param $request_money
     * @param $approve_money
     * @return array
     */
    public function saveCommissionEmployee($data, $type_payment_employee, &$request_money, &$approve_money)
    {
        foreach ($data as $item) {
            $request_money += $item['payment_money_request_exchange'] ?? 0;
            $approve_money += $item['payment_money_approve_exchange'] ?? 0;
            BillPaymentDetail::create([
                'bill_payment_id' => $this->id,
                'account_dept' => $item['account_dept'],
                'employee_id' => $item['employee_id'] ?? null,
                'employee_code' => $item['employee_code'] ?? null,
                'employee_name' => $item['employee_name'] ?? null,
                'payment_money_request' => $item['payment_money_request'] ?? 0,
                'payment_money_request_exchange' => $item['payment_money_request_exchange'] ?? 0,
                'payment_money_approve' => $item['payment_money_approve'] ?? 0,
                'payment_money_approve_exchange' => $item['payment_money_approve_exchange'] ?? 0,
                'cost_debt_id' => $item['cost_debt_id'] ?? null,
                'work_id' => $item['work_id'] ?? null,
                'type_payment_employee' => $type_payment_employee
            ]);
        }
    }

    public function syncPaymentMoneyApprove($details)
    {
        foreach ($details as $detail) {

            $query = BillPaymentRequestDetail::query()->where('bill_payment_request_id', $this->bill_payment_request_id);
            if (isset($detail['bill_payment_request_detail_id'])) {
                $query->where('id', $detail['bill_payment_request_detail_id']);
            }

            if (isset($detail['contractable_id'])) {
                $query->where('contractable_id', $detail['contractable_id']);
            }

            if (isset($detail['contractable_type'])) {
                $query->where('contractable_type', $detail['contractable_type']);
            }

            if (isset($detail['customer_id'])) {
                $query->where('customer_id', $detail['customer_id']);
            }

            if (isset($detail['employee_id'])) {
                $query->where('employee_id', $detail['employee_id']);
            }

            if (isset($detail['supplier_id'])) {
                $query->where('supplier_id', $detail['supplier_id']);
            }

            if (isset($detail['delivery_trip_accounting_id'])) {
                $query->where('delivery_trip_accounting_id', $detail['delivery_trip_accounting_id']);
            }

            if (isset($detail['other_delivery_trip_accounting_id'])) {
                $query->where('other_delivery_trip_accounting_id', $detail['other_delivery_trip_accounting_id']);
            }

            $query->update([
                'payment_money_approve' => $detail['payment_money_approve'],
                'payment_money_approve_exchange' => $detail['payment_money_approve_exchange']
            ]);
        }
    }

    /**
     * Lưu chi tiết vào bảng account_detail
     */
    public function saveAccountsDetail($created_at = null)
    {
        $bill_payment_request = $this->bill_payment_request;
        $total_payment_money_approve = 0;
        $total_payment_money_approve_exchange = 0;
        foreach ($this->details as $detail) {
            if ($detail->payment_money_approve <= 0 && $detail->payment_money_approve_exchange <= 0) continue;
            // lưu dư có theo tài khoản dư có của từng hợp đồng
            $total_payment_money_approve += $detail->payment_money_approve;
            $total_payment_money_approve_exchange += $detail->payment_money_approve_exchange;
            if (count($detail->product_export_requests) > 0) {
                foreach ($detail->product_export_requests as $item) {
                    $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id', $item->product_export_request_id)->first();
                    $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id', $warehouseExportRequest->id)->latest()->first();
                    $product_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->first();
                    $account_detail = AccountDetail::create([
                        'account_id' => $detail->account_dept,
                        'customer_id' => $detail->customer_id ?? null,
                        'supplier_id' => $detail->supplier_id ?? null,
                        'employee_id' => $detail->employee_id ?? null,
                        'money_value' => $detail->payment_money_approve,
                        'money_value_exchange' => $detail->payment_money_approve_exchange,
                        'type' => AccountDetail::TYPE_DEPT,
                        'currency_id' => $bill_payment_request->type_money_id,
                        'exchange_rate' => $bill_payment_request->exchange_rate,
                        'invoiceable_id' => $this->id,
                        'invoiceable_type' => self::class,
                        'contractable_id' => $detail->contractable_id,
                        'contractable_type' => $detail->contractable_type,
                        'billable_id' => $product_export->id,
                        'billable_type' => ProductExport::class,
                        'created_at' => $created_at ?? Carbon::now(),
                        'updated_at' => $created_at ?? Carbon::now(),
                        'work_id' => $detail->work_id ?? null,
                    ]);

                    AccountDetailRef::create([
                        'account_detail_id' => $account_detail->id,
                        'account_ref_id' => $this->account_has
                    ]);
                }
            } else {
                $works = Work::getByCode();
                if ($bill_payment_request->type == 6) {
                    $account_detail = AccountDetail::create([
                        'account_id' => $detail->account_dept,
                        'employee_id' => $bill_payment_request->created_by ?? null,
                        'money_value' => $detail->payment_money_approve,
                        'money_value_exchange' => $detail->payment_money_approve_exchange,
                        'type' => AccountDetail::TYPE_DEPT,
                        'currency_id' => $bill_payment_request->type_money_id,
                        'exchange_rate' => $bill_payment_request->exchange_rate,
                        'invoiceable_id' => $this->id,
                        'invoiceable_type' => self::class,
                        'contractable_id' => $detail->contractable_id,
                        'contractable_type' => $detail->contractable_type,
                        'created_at' => $created_at ?? Carbon::now(),
                        'updated_at' => $created_at ?? Carbon::now(),
                        'work_id' => $works['TTHHD'] ?? '',
                        'group_id' => 1
                    ]);
                } else if ($bill_payment_request->type == 12) {
                    if ($detail->delivery_trip_accounting_id) {
                        $billable_id = $detail->delivery_trip_accounting_id;
                        $billable_type = DeliveryTripAccounting::class;
                        $accounting_trip = DeliveryTripAccounting::query()->find($billable_id);
                    } else if ($detail->other_delivery_trip_accounting_id) {
                        $billable_id = $detail->other_delivery_trip_accounting_id;
                        $billable_type = OtherDeliveryTripAccounting::class;
                        $accounting_trip = OtherDeliveryTripAccounting::query()->find($billable_id);
                    }
                    $account_detail = AccountDetail::create([
                        'account_id' => $detail->account_dept,
                        'supplier_id' => $accounting_trip->supplier_id,
                        'money_value' => $detail->payment_money_approve,
                        'money_value_exchange' => $detail->payment_money_approve_exchange,
                        'type' => AccountDetail::TYPE_DEPT,
                        'currency_id' => $bill_payment_request->type_money_id,
                        'exchange_rate' => $bill_payment_request->exchange_rate,
                        'invoiceable_id' => $this->id,
                        'invoiceable_type' => self::class,
                        'billable_id' => $billable_id ?? null,
                        'billable_type' => $billable_type ?? null,
                        'created_at' => $created_at ?? Carbon::now(),
                        'updated_at' => $created_at ?? Carbon::now(),
                        'group_id' => 1
                    ]);
                } else {
                    if ($detail->is_payment_begin) {
                        // tài khoản 1311
                        $declareDebtBegin = DeclareDebtBeginning::query()->where('customer_id', $detail->customer_id)->where('account_id', 22)
                            ->where('deptable_id', $detail->objectable_id)->where('deptable_type', $detail->objectable_type)->first();
                    }
                    $account_detail = AccountDetail::create([
                        'account_id' => $detail->account_dept,
                        'customer_id' => $detail->customer_id ?? null,
                        'supplier_id' => $detail->supplier_id ?? null,
                        'employee_id' => $detail->employee_id ?? null,
                        'money_value' => $detail->payment_money_approve,
                        'money_value_exchange' => $detail->payment_money_approve_exchange,
                        'type' => AccountDetail::TYPE_DEPT,
                        'currency_id' => $bill_payment_request->type_money_id,
                        'exchange_rate' => $bill_payment_request->exchange_rate,
                        'invoiceable_id' => $this->id,
                        'invoiceable_type' => self::class,
                        'contractable_id' => $detail->contractable_id,
                        'contractable_type' => $detail->contractable_type,
                        'billable_id' => $detail->is_payment_begin ? ($declareDebtBegin ? $declareDebtBegin->id : null) : null,
                        'billable_type' => $detail->is_payment_begin ? ($declareDebtBegin ? DeclareDebtBeginning::class : null) : null,
                        'created_at' => $created_at ?? Carbon::now(),
                        'updated_at' => $created_at ?? Carbon::now(),
                        'work_id' => $detail->work_id ?? null,
                        'group_id' => 1
                    ]);
                }
                AccountDetailRef::create([
                    'account_detail_id' => $account_detail->id,
                    'account_ref_id' => $this->account_has
                ]);

            }

        }
        if ($total_payment_money_approve > 0) {
            $account_detail_dept = AccountDetail::create([
                'account_id' => $this->account_has,
                'money_value' => $total_payment_money_approve,
                'money_value_exchange' => $total_payment_money_approve_exchange,
                'type' => AccountDetail::TYPE_HAS,
                'currency_id' => $bill_payment_request->type_money_id,
                'exchange_rate' => $bill_payment_request->exchange_rate,
                'invoiceable_id' => $this->id,
                'invoiceable_type' => self::class,
                'created_at' => $created_at ?? Carbon::now(),
                'updated_at' => $created_at ?? Carbon::now(),
                'group_id' => 1
            ]);
            $account_ref = [];
            foreach ($this->details as $detail) {
                if (!in_array($detail->account_dept, $account_ref)) {
                    $account_ref[] = $detail->account_dept;
                    AccountDetailRef::create([
                        'account_detail_id' => $account_detail_dept->id,
                        'account_ref_id' => $detail->account_dept
                    ]);
                }

            }
        }


    }

    public static function saveAccountsDetailEmployee($bill_payment)
    {
        $accounts = [];
        $sum = 0;
        $sum2 = 0;
        $works = Work::getByCode();
        $refs = [];
        foreach ($bill_payment->details as $detail) {
            if (!$detail->payment_money_approve) continue;
            $identify_number = $detail->account->identify_number;
            $refs[] = $identify_number;
            AccountDetail::createDataSaveDept($accounts, $identify_number, abs($detail->payment_diff_employee), $detail->payment_diff_employee > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS , [1111], [Employee::class => $detail->employee_id, 'employee_department_id' => $bill_payment->payment_department_id, Work::class => $works['TTHHD']]);
            AccountDetail::createDataSaveDept($accounts, $identify_number, abs($detail->payment_commission_month), $detail->payment_commission_month > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1111], [Employee::class => $detail->employee_id, 'employee_department_id' => $bill_payment->payment_department_id, Work::class => $works['TNST']]);
            AccountDetail::createDataSaveDept($accounts, $identify_number, abs($detail->payment_commission_quarter), $detail->payment_commission_quarter > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1111], [Employee::class => $detail->employee_id, 'employee_department_id' => $bill_payment->payment_department_id, Work::class => $works['TNSQ']]);
            AccountDetail::createDataSaveDept($accounts, $identify_number, abs($detail->payment_commission_bonus_quarter), $detail->payment_commission_bonus_quarter ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1111], [Employee::class => $detail->employee_id, 'employee_department_id' => $bill_payment->payment_department_id, Work::class => $works['TT']]);
            AccountDetail::createDataSaveDept($accounts, $identify_number, abs($detail->payment_delivery_money), $detail->payment_delivery_money > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1111], [Employee::class => $detail->employee_id, 'employee_department_id' => $bill_payment->payment_department_id, Work::class => $works['TVC']]);
            AccountDetail::createDataSaveDept($accounts, $identify_number, abs($detail->payment_other_cost), $detail->payment_other_cost > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1111], [Employee::class => $detail->employee_id, 'employee_department_id' => $bill_payment->payment_department_id, Work::class => $works['CPK']]);

            $sum += $detail->payment_diff_employee > 0 ? $detail->payment_diff_employee : 0;
            $sum += $detail->payment_commission_month > 0 ? $detail->payment_commission_month : 0;
            $sum += $detail->payment_commission_quarter > 0 ? $detail->payment_commission_quarter : 0;
            $sum += $detail->payment_commission_bonus_quarter > 0 ? $detail->payment_commission_bonus_quarter : 0;
            $sum += $detail->payment_delivery_money > 0 ? $detail->payment_delivery_money : 0;
            $sum += $detail->payment_other_cost > 0 ? $detail->payment_other_cost : 0;

            $sum2 += $detail->payment_diff_employee < 0 ? abs($detail->payment_diff_employee) : 0;
            $sum2 += $detail->payment_commission_month < 0 ? abs($detail->payment_commission_month) : 0;
            $sum2 += $detail->payment_commission_quarter < 0 ? abs($detail->payment_commission_quarter) : 0;
            $sum2 += $detail->payment_commission_bonus_quarter < 0 ? abs($detail->payment_commission_bonus_quarter) : 0;
            $sum2 += $detail->payment_delivery_money < 0 ? abs($detail->payment_delivery_money) : 0;
            $sum2 += $detail->payment_other_cost < 0 ? abs($detail->payment_other_cost) : 0;
        }
        AccountDetail::createDataSaveDept($accounts, $bill_payment->accountHas->identify_number, $sum, AccountDetail::TYPE_HAS, [$refs]);
        AccountDetail::createDataSaveDept($accounts, $bill_payment->accountHas->identify_number, abs($sum2), AccountDetail::TYPE_DEPT, [$refs]);

        AccountDetail::saveAccountDetail($accounts, $bill_payment->id, BillPayment::class);
    }

    /**
     * @param $bill_payment_request_id
     */
    public function updateStatusAndSendNotifyBillPaymentRequest($bill_payment_request_id)
    {
        BillPaymentRequest::query()->where('id', $bill_payment_request_id)->update([
            'status' => BillPaymentRequest::STATUS_AWAITING_APPROVE_BILL_PAYMENT
        ]);
        $employee_create = $this->employee_create->info->fullname;
        // gui thong bao
        $content = "Bạn có một phiếu chi tiền cần duyệt từ " . $employee_create;
        $url = route("bill_payment.show", $this->id, false);
        NotificationHelper::sendNotifyWithPermission('Thủ quỹ duyệt phiếu chi', $url, $content);
    }

    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';

        $now = Carbon::now();
        $prefix_code = $company_code . '.' . 'PC' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, BillPayment::class);
    }


    /**
     * @return bool
     */
    public function canEdit()
    {
        if ($this->status == self::STATUS_CREATING) {
            return true;
        }
        return false;
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        if ($this->status == self::STATUS_CREATING) {
            return true;
        }
        return false;
    }

    /** in phiếu */
    public function getPrintData($data, $numberDebit, $type = 'print')
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['SO_PHIEU_DE_NGHI'] = $result['SO_PHIEU'] = $data->code;
        $result['NGUOI_DE_NGHI'] = $data->created_by_name;
        $result['LOAI_THANH_TOAN'] = @BillPaymentRequest::TYPE[$data->bill_payment_request->type] ?? '';
        $result['NGUOI_NHAN_TIEN'] = $data->receiver;

        $result['NGAY_LAP'] = Carbon::parse($data->created_at)->format('d-m-Y');
        $result['LY_DO_CHI'] = $data->bill_payment_request->reason ?? $data->reason;

        $result['NGAY_HACH_TOAN'] = $data->date_accounting ? Carbon::createFromFormat('d/m/Y', $data->date_accounting)->format('d-m-Y') : '';
        $result['TAI_KHOAN_CO'] = $data->accountHas->identify_number . '-' . $data->accountHas->name;

        $result['NGAY'] = Carbon::parse($data->created_at)->format('d');
        $result['THANG'] = Carbon::parse($data->created_at)->format('m');
        $result['NAM'] = Carbon::parse($data->created_at)->format('Y');

        $result['TYPE'] = $data->type;

        $result['TY_GIA'] = $data->bill_payment_request ? ($data->bill_payment_request->currency->name . ' ' . number_format($data->bill_payment_request->currency->exchange_rate)) : '';

        if(in_array($data->type, [1,2,3,6]) || ! $data->type) {
            $result['PHONG_BAN'] = $data->department_name;
            if ($data->bill_payment_request->type_money_id != 1) {
                if ($type == 'print') {
                    $result['CHI_TIET'] = $this->billPaymentWithExchangeTable($data);
                } else {
                    $result['CHI_TIET'] = $this->excelBillPaymentWithExchangeTable($data);
                }
            } else {
                if ($type == 'print') {
                    $result['CHI_TIET'] = $this->billPaymentTable($data);
                } else {
                    $result['CHI_TIET'] = $this->excelBillPaymentTable($data);
                }
            }

            if ($data->details()->count() == 1) {
                $billPaymentDetail = $data->details->first();
                if ($data->type = 6) {
                    $company = Company::findOrFail($data->company_id);
                    $result['KHACH_HANG'] = $company->name;
                    $result['DIA_CHI'] = $data->department_name;
                } else {
                    $result['KHACH_HANG'] = $billPaymentDetail->customer->code . ' - ' . $billPaymentDetail->customer->fullname;
                    $result['DIA_CHI'] = $billPaymentDetail->customer->address;
                }
                $result['SO_TIEN_THUC_CHI'] = $data->status == 2 ? formatCurrency($billPaymentDetail->payment_money_request) . ' đồng' : formatCurrency($billPaymentDetail->payment_money_approve) . ' đồng';
                $result['BANG_CHU'] = $data->status == 2 ? ucfirst(convertNumberToWords($billPaymentDetail->payment_money_request_exchange)) . ' đồng' : ucfirst(convertNumberToWords($billPaymentDetail->payment_money_approve_exchange)) . ' đồng';

                $result['SO_PHIEU_DNTT'] = $this->bill_payment_request->code;
                $result['NGAY_LAP_DNTT'] = Carbon::parse($this->bill_payment_request->created_at)->format('d/m/Y');
            }

        } else if(in_array($data->type, [12])) {
            $result['PHONG_BAN'] = $data->department_name;
            if ($data->bill_payment_request->type_money_id != 1) {
                if ($type == 'print') {
                    $result['CHI_TIET'] = $this->billPaymentWithExchangeTable($data);
                } else {
                    $result['CHI_TIET'] = $this->excelBillPaymentWithExchangeTable($data);
                }
            } else {
                if ($type == 'print') {
                    $result['CHI_TIET'] = $this->billPaymentTable($data);
                } else {
                    $result['CHI_TIET'] = $this->excelBillPaymentTable($data);
                }
            }
            $result['DIA_CHI'] = $data->bill_payment_request->supplier->address;
            $result['KHACH_HANG'] = $data->bill_payment_request->supplier_name;
            $result['SO_PHIEU_DNTT'] = $this->bill_payment_request->code;
            $result['NGAY_LAP_DNTT'] = Carbon::parse($this->bill_payment_request->created_at)->format('d/m/Y');
            $result['SO_TIEN_THUC_CHI'] = $data->status == 1 ? formatCurrency($data->sum_payment_money_request_exchange) . ' đồng' : formatCurrency($data->sum_payment_money_approve_exchange) . ' đồng';
            $result['BANG_CHU'] = $data->status == 1 ? ucfirst(convertNumberToWords($data->sum_payment_money_request_exchange)) . ' đồng' : ucfirst(convertNumberToWords($data->sum_payment_money_approve_exchange)) . ' đồng';
        } else {
            $result['BANG_KE_CHI_TIET_SO_TIEN_CHI'] = $this->detailMoneyPay($data, $type);
            $result['BANG_KE_CHI_TIET_THEO_VU_VIEC'] = $this->detailCase($data, $type);

            $result['SO_TIEN_THUC_CHI']  = formatCurrency($this->details->sum('payment_money_approve'));
            $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->details->sum('payment_money_approve'))) . ' đồng' ;
            $result['PHONG_BAN'] = $data->payment_department->name;

        }

        $result['LIEN'] = $this->getDebitInfo($numberDebit);
        $result['BAN_GIAM_DOC'] = $data->bill_payment_request ? (Employee::query()->find($data->bill_payment_request->board_of_manager_approved_id)
            ? Employee::query()->find($data->bill_payment_request->board_of_manager_approved_id)->fullname . '<br>' . 'Đã duyệt ĐNTT' : '') : '';
        $result['KE_TOAN_TRUONG'] = $data->bill_payment_request ? (Employee::query()->find($data->bill_payment_request->chief_accounting_approved_id)
            ? Employee::query()->find($data->bill_payment_request->chief_accounting_approved_id)->fullname . '<br>' . 'Đã duyệt ĐNTT' : '') : '';
        $result['NGUOI_LAP_PHIEU'] = $data->created_by_name;

        return $result;
    }

    public function billPaymentWithExchangeTable($data)
    {
        $rows = '';
        $total_payment_money_request = 0;
        $total_payment_money_request_exchange = 0;
        $total_payment_money_approve = 0;
        $total_payment_money_approve_exchange = 0;

        $currency = $data->bill_payment_request->currency;

        if ($data['type'] == 12) {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;">' . $item->delivery_trip_accounting_code . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve ? number_format($item->payment_money_approve) : '-') . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve_exchange ? number_format($item->payment_money_approve_exchange) : '-') . '</td>';
                $rows = $rows . '<td style="">' . $item['note'] . '</td>';
                $rows = $rows . '</tr>';
            }
        } else {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;">' . $item->customer_name . '</td>';
                $rows = $rows . '<td style=" text-align: left">' . $item->contract_code . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve ? number_format($item->payment_money_approve) : '-') . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve_exchange ? number_format($item->payment_money_approve_exchange) : '-') . '</td>';
                $rows = $rows . '<td style="">' . $item['note'] . '</td>';
                $rows = $rows . '</tr>';

                $total_payment_money_request += $item->payment_money_request;
                $total_payment_money_request_exchange += $item->payment_money_request_exchange;
                $total_payment_money_approve += $item->payment_money_approve;
                $total_payment_money_approve_exchange += $item->payment_money_approve_exchange;

            }
        }


        if ($data['type'] == 12) {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center" rowspan="2"><b>Phiếu hạch toán</b></td>
                        <td style="text-align: center" colspan="2"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center" colspan="2"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                        <td style="text-align: center">' . $currency->name . '</td>
                        <td style="text-align: center">VND</td>
                        <td style="text-align: center">' . $currency->name . '</td>
                        <td style="text-align: center">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        } else {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center" rowspan="2"><b>Khách hàng</b></td>
                        <td style="text-align: center" rowspan="2" ><b>Đơn hàng/Hợp đồng</b></td>
                        <td style="text-align: center" colspan="2"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center" colspan="2"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                        <td style="text-align: center">' . $currency->name . '</td>
                        <td style="text-align: center">VND</td>
                        <td style="text-align: center">' . $currency->name . '</td>
                        <td style="text-align: center">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '
                <tr>
                <td style="text-align: center;" colspan="5"><b>Tổng cộng</b></td>
                <td style="text-align: right;" ><b>' . number_format($total_payment_money_request) . '</b></td>
                <td style="text-align: right;" ><b>' . number_format($total_payment_money_request_exchange) . '</b></td>
                <td style="text-align: right;" ><b>' . number_format($total_payment_money_approve) . '</b></td>
                <td style="text-align: right;" ><b>' . number_format($total_payment_money_approve_exchange) . '</b></td>
                <td style="text-align: center;" ></td>
                </tr>
                </tbody>
            </table>';
        }

        return $result;
    }

    public function billPaymentTable($data)
    {
        $rows = '';
        $total_payment_money_request_exchange = 0;

        $total_payment_money_approve_exchange = 0;

        if ($data['type'] == 12) {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;">' . $item->delivery_trip_accounting_code . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve_exchange ? number_format($item->payment_money_approve_exchange) : '-') . '</td>';
                $rows = $rows . '<td style="">' . $item->note . '</td>';
                $rows = $rows . '</tr>';
                $total_payment_money_request_exchange += $item->payment_money_request_exchange;
                $total_payment_money_approve_exchange += $item->payment_money_approve_exchange;

            }
        } else {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;">' . $item->customer_name . '</td>';
                $rows = $rows . '<td style=" text-align: left">' . $item->contract_code . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve_exchange ? number_format($item->payment_money_approve_exchange) : '-') . '</td>';
                $rows = $rows . '<td style="">' . $item->note . '</td>';
                $rows = $rows . '</tr>';
                $total_payment_money_request_exchange += $item->payment_money_request_exchange;
                $total_payment_money_approve_exchange += $item->payment_money_approve_exchange;
            }
        }


        if ($data['type'] == 12) {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; width: 50px;" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; width: 100px;" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; width: 280px;" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; width: 150px;" rowspan="2"><b>Phiếu hạch toán</b></td>
                        <td style="text-align: center; width: 100px;" colspan="1"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; width: 100px;" colspan="1"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; width: 100px;" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center">VND</td>
                    <td style="text-align: center">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        } else {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; width: 50px;" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; width: 100px;" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; width: 280px;" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; width: 150px;" rowspan="2"><b>Khách hàng</b></td>
                        <td style="text-align: center; width: 150px;" rowspan="2" ><b>Đơn hàng/Hợp đồng</b></td>
                        <td style="text-align: center; width: 100px;" colspan="1"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; width: 100px;" colspan="1"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; width: 100px;" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center">VND</td>
                    <td style="text-align: center">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '
                <tr>
                    <td style="text-align: center;" colspan="5"><b>Tổng cộng</b></td>
                    <td style="text-align: right;" ><b>' . number_format($total_payment_money_request_exchange) . '</b></td>
                    <td style="text-align: right;" ><b>' . number_format($total_payment_money_approve_exchange) . '</b></td>
                    <td style="text-align: center;" ></td>
                </tr>
                </tbody>
            </table>';
        }


        return $result;
    }

    public function excelBillPaymentWithExchangeTable($data)
    {
        $rows = '';
        $total_payment_money_request = 0;
        $total_payment_money_request_exchange = 0;
        $total_payment_money_approve = 0;
        $total_payment_money_approve_exchange = 0;

        $currency = $data->bill_payment_request->currency;

        if ($data['type'] == 12) {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; border: 1px solid black">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . str_replace('&', ' &amp; ', $item->account->identify_number ) . '</td>';
                $rows = $rows . '<td style=" border: 1px solid black">' . str_replace('&', ' &amp; ', $item->account->name ) . '</td>';
                $rows = $rows . '<td style=" text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->delivery_trip_accounting_code) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_request) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_approve) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_approve_exchange) . '</td>';
                $rows = $rows . '<td style="">' . $item->note . '</td>';
                $rows = $rows . '</tr>';
            }
        } else {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; border: 1px solid black">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . str_replace('&', ' &amp; ', $item->account->identify_number ) . '</td>';
                $rows = $rows . '<td style=" border: 1px solid black">' . str_replace('&', ' &amp; ', $item->account->name ) . '</td>';
                $rows = $rows . '<td style=" text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->customer_name) . '</td>';
                $rows = $rows . '<td style=" text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->contract_code) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_request) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_approve) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_approve_exchange) . '</td>';
                $rows = $rows . '<td style="">' . $item->note . '</td>';
                $rows = $rows . '</tr>';

                $total_payment_money_request += $item->payment_money_request;
                $total_payment_money_request_exchange += $item->payment_money_request_exchange;
                $total_payment_money_approve += $item->payment_money_approve;
                $total_payment_money_approve_exchange += $item->payment_money_approve_exchange;

            }
        }

        if ($data['type'] == 12) {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Phiếu hạch toán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" colspan="2"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" colspan="2"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px">' . $currency->name . '</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">' . $currency->name . '</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        } else {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Khách hàng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2" ><b>Đơn hàng/Hợp đồng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" colspan="2"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" colspan="2"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px">' . $currency->name . '</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">' . $currency->name . '</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '
                <tr>
                    <td style="text-align: center; border: 1px solid black" colspan="5"><b>Tổng cộng</b></td>
                    <td style="text-align: right; border: 1px solid black" ><b>' . number_format($total_payment_money_request) . '</b></td>
                    <td style="text-align: right; border: 1px solid black" ><b>' . number_format($total_payment_money_request_exchange) . '</b></td>
                    <td style="text-align: right; border: 1px solid black" ><b>' . number_format($total_payment_money_approve) . '</b></td>
                    <td style="text-align: right; border: 1px solid black" ><b>' . number_format($total_payment_money_approve_exchange) . '</b></td>
                    <td style="text-align: center; border: 1px solid black" ></td>
                </tr>
                </tbody>
            </table>';
        }



        return $result;
    }

    public function excelBillPaymentTable($data)
    {
        $rows = '';
        $total_payment_money_request_exchange = 0;
        $total_payment_money_approve_exchange = 0;

        if ($data['type'] == 12) {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; border: 1px solid black">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;  border: 1px solid black">' . str_replace('&', ' &amp; ', $item->delivery_trip_accounting_code) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . ($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . ($item->payment_money_approve_exchange) . '</td>';
                $rows = $rows . '<td style=" border: 1px solid black">' . $item->note . '</td>';
                $rows = $rows . '</tr>';
            }
        } else {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; border: 1px solid black">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;  border: 1px solid black">' . str_replace('&', ' &amp; ', $item->customer_name) . '</td>';
                $rows = $rows . '<td style=" text-align: left;  border: 1px solid black">' . $item->contract_code . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . ($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . ($item->payment_money_approve_exchange) . '</td>';
                $rows = $rows . '<td style=" border: 1px solid black">' . $item->note . '</td>';
                $rows = $rows . '</tr>';

                $total_payment_money_request_exchange += $item->payment_money_request_exchange;
                $total_payment_money_approve_exchange += $item->payment_money_approve_exchange;
            }
        }


        if ($data['type'] == 12) {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 220px" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 125px" rowspan="2"><b>Phiếu hạch toán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 124px" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        } else {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 220px" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 125px" rowspan="2"><b>Khách hàng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Đơn hàng/Hợp đồng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 124px" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '
                 <tr>
                <td style="text-align: center; border: 1px solid black" colspan="5"><b>Tổng cộng</b></td>
                <td style="text-align: right; border: 1px solid black" ><b>' . ($total_payment_money_request_exchange) . '</b></td>
                <td style="text-align: right; border: 1px solid black" ><b>' . ($total_payment_money_approve_exchange) . '</b></td>
                <td style="text-align: center; border: 1px solid black" ></td>
                </tr>
                </tbody>
            </table>';
        }


        return $result;
    }

    public function getDebitInfo($number)
    {
        $data = '';
        $account_has = $this->accountHas->identify_number;

        $account_dept = Account::query()
            ->whereIn('id', $this->details->pluck('account_dept')->toArray())
            ->get()->implode('identify_number', ', ');

        $totalMoneyDebit = $this->details->sum('payment_money_approve_exchange');

        $data .= '<table class="table table-bordered" style="width: 100%">
                     <tbody>
                      <tr>
                         <td colspan="2">Liên số: ' . $number . '</td>
                      </tr>

                     <tr>
                        <td colspan="2">Quyển số: </td>
                        <td>' . $this->code . '</td>
                     </tr>

                   <tr>
                      <td>Nợ:</td>
                      <td>' . $account_dept . '</td>
                      <td>' . ($totalMoneyDebit ? number_format($totalMoneyDebit) : '-') . '</td>
                  </tr>

                <tr>
                  <td >Có:</td>
                  <td>' . $account_has . '</td>
                  <td>' . ($totalMoneyDebit ? number_format($totalMoneyDebit) : '-') . '</td>
               </tr>
                                                </tbody>
                                            </table>';
        return $data;
    }

    // bảng chi tiết số tiền chi
    public function detailMoneyPay($data, $type = 'excel')
    {
        $rows = '';

        if($type == 'print') {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->employee_code .'-'.  $item->employee_name. '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_money_request ? formatCurrency($item->payment_money_request) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_money_approve ? formatCurrency($item->payment_money_approve) : '-'). '</td>';
                $rows = $rows . '</tr>';
            }
        } else {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; width: 90px">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style=" width: 200px">' . $item->employee_code .'-'.  $item->employee_name. '</td>';
                $rows = $rows . '<td style="text-align: right; width: 100px">' . (($item->payment_money_request)). '</td>';
                $rows = $rows . '<td style="text-align: right; width: 100px">' . (($item->payment_money_approve)). '</td>';
                $rows = $rows . '</tr>';
            }
        }


        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center" ><b>STT</b></td>
                    <td style="text-align: center" ><b>Nhân viên</b></td>
                    <td style="text-align: center" ><b>Số dư</b></td>
                    <td style="text-align: center" ><b>Số tiền chi</b></td>
                </tr>


            </thead>
            <tbody>'
            . $rows .
            '
            </tbody>
        </table>';

        return $result;
    }

    // bảng chi tiết vụ việc
    public function detailCase($data, $type = 'excel')
    {
        $rows = '';

        foreach ($data->details as $index => $item) {
            if($type == 'print') {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->employee_code .'-'.  $item->employee_name. '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_diff_employee ? formatCurrency($item->payment_diff_employee) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_commission_month ? formatCurrency($item->payment_commission_month) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_commission_quarter ? formatCurrency($item->payment_commission_quarter) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_commission_bonus_quarter ? formatCurrency($item->payment_commission_bonus_quarter) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_delivery_money ? formatCurrency($item->payment_delivery_money) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->other_cost ? formatCurrency($item->other_cost) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . (formatCurrency($item->payment_commission_bonus_quarter + $item->payment_commission_quarter + $item->payment_commission_month + $item->payment_diff_employee + $item->payment_delivery_money + $item->other_cost)). '</td>';
                $rows = $rows . '</tr>';
            } else {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; width: 100px">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style=" width: 200px">' . $item->employee_code .'-'.  $item->employee_name. '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_diff_employee)). '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_commission_month)). '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_commission_quarter)). '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_commission_bonus_quarter)). '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_delivery_money)). '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->other_cost)). '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_commission_bonus_quarter + $item->payment_commission_quarter + $item->payment_commission_month + $item->payment_diff_employee + $item->payment_delivery_money + $item->other_cost)). '</td>';
                $rows = $rows . '</tr>';
            }

        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Nhân viên</b></td>
                    <td style="text-align: center" colspan="7"><b>Số dư</b></td>
                </tr>
                <tr>
                    <td style="text-align: center" ><b>Thưởng thực hiện hợp đồng</b></td>
                    <td style="text-align: center" ><b>Thưởng năng suất tháng</b></td>
                    <td style="text-align: center" ><b>Thưởng năng suất quý</b></td>
                    <td style="text-align: center" ><b>Thưởng thêm</b></td>
                    <td style="text-align: center" ><b>Tiền vận chuyển</b></td>
                    <td style="text-align: center" ><b>Chi phí khác</b></td>
                    <td style="text-align: center" ><b>Tổng cộng</b></td>
                </tr>

            </thead>
            <tbody>'
            . $rows .
            '
            </tbody>
        </table>';

        return $result;
    }
}
