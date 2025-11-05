<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\Account;
use App\Model\Accounting\Work;
use App\Model\Common\CompanyAccount;
use App\Model\Sale\Customer;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $code
 * @property int $created_by
 * @property int $updated_by
 * @property int $status
 * @property string $date_accounting
 * @property int $bill_payment_request_id
 * @property int $account_has
 * @property int $account_dept
 * @property string $receiver
 * @property int $company_id
 * @property int $department_id
 * @property int $part_id
 * @property int $approved_id
 *
 *
 * @property-read Customer $customer
 * @property-read BillPaymentRequest $bill_payment_request
 * @property-read BillPaymentAuthorizationDetail[] $details
 */
class BillPaymentAuthorization extends BaseModel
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
        'account_dept',
        'company_id',
        'department_id',
        'part_id',
        'account_from',
        'account_from_name',
        'account_from_number',
        'bank_from_name',
        'bank_from',
        'source_money',
        'approved_id',
        'note',
        'type',
        'type_payment',
        'type_money_id',
        'exchange_rate',
        'reason',
        'payment_department_id',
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


    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_AWAITING_APPROVE,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_APPROVED,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_CANCEL,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
    ];

    const source_money = [
       1 => 'Tiền tự có',
       2 => 'Tiền vay'
    ];

    public static function source_money_for_select()
    {
        $result = [];
        foreach(self::source_money as $key => $name) {
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
    }

    /**
     * @return HasMany
     */
    public function details()
    {
        return $this->hasMany(BillPaymentAuthorizationDetail::class, 'bill_payment_authorization_id', 'id');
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

    /**
     * @return BelongsTo
     */
    public function accountDept()
    {
        return $this->belongsTo(Account::class, 'account_dept');
    }

    public function company_account()
    {
        return $this->belongsTo(CompanyAccount::class, 'account_from', 'id');
    }

    // /**
    //  * @param $value
    //  * @return string
    //  */
    // public function getDateAccountingAttribute($value)
    // {
    //     return Carbon::parse($value)->format('d/m/Y');
    // }

    /**
     * @return string
     */
    public function getLinkAttribute()
    {
        return '<a href="' . route('bill_payment_authorization.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = BillPaymentAuthorization::query()->with(['bill_payment_request']);
        $user = auth()->user();
        if ($request->_type == 'all') {
            if ($user->hasPermissionTo('Xem tất cả phiếu ủy nhiệm chi của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả phiếu ủy nhiệm chi của công ty')) {
                $query->whereHas('bill_payment_request', function ($sql) use ($user) {
                    $sql->where('company_id', $user->info->company_id);
                });
            } else {
                $query->whereHas('bill_payment_request', function ($sql) use ($user) {
                    $sql->where('created_by', $user->id);
                });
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
            $query->where('approved_id', auth()->user()->id);
        }
        if ($request->company || $request->department || $request->part)  {
            if ($request->company) {
                $query->whereHas('bill_payment_request', function ($sql) use ($request) {
                    $sql->where('company_id', $request->company);
                });
            }
            if ($request->department) {
                $query->whereHas('bill_payment_request', function ($sql) use ($request) {
                    $sql->where('department_id', $request->department);
                });
            }
            if ($request->part) {
                $query->whereHas('bill_payment_request', function ($sql) use ($request) {
                    $sql->where('part_id', $request->part);
                });
            }
        }


        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->code) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->type) {
            $query->where('type', $request->type);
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


        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }


        return $query;
    }

    /**
     * @param $id
     * @return BillPaymentAuthorization
     */
    public static function getDataForEdit($id)
    {
        /** @var BillPaymentAuthorization $data */
        $data = BillPaymentAuthorization::query()->where('id', $id)->with([
            'bill_payment_request.supplier',
            'employee_create.info',
            'details.customer',
            'details.contractable',
            'details.product_export_requests',
            'employee_create.info'
        ])->firstOrFail();
        $data->created_by_name = $data->employee_create->info->fullname;
        $data->department_name = $data->employee_create->info->department->name;
        $data->currency_name = $data->company_account->currency->name ?? null;
        if ($data->bill_payment_request) {
            $data->bill_payment_request->banks = $data->bill_payment_request->supplier ? $data->bill_payment_request->supplier->supplier_banks->where('is_main', 1)->all() : [];
            $data->bill_payment_request->mid_banks = $data->bill_payment_request->supplier ? $data->bill_payment_request->supplier->supplier_banks->where('is_main', 0)->all() : [];
            $data->bill_payment_request->supplier_type = $data->bill_payment_request->supplier ? $data->bill_payment_request->supplier->type : '';
            $data->bill_payment_request->created_by_name = $data->bill_payment_request->employee_create->fullname;
            $data->bill_payment_request->department_name = $data->bill_payment_request->employee_create->info->department->name;
        }
        $employee_ids = [];
        foreach($data->details as $detail) {
            $employee_ids[$detail->employee_id] = true;
            $detail->contract_type = $detail->contractable->type ?? null;
            foreach($detail->product_export_requests as $product_export_request) {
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
        BillPaymentAuthorizationDetail::query()->where('bill_payment_authorization_id', $this->id)->delete();
        foreach ($details as $detail) {
            $bill = BillPaymentAuthorizationDetail::create([
                'bill_payment_authorization_id' => $this->id,
                'contractable_id' => $detail['contractable_id'] ?? null,
                'contract_code' => $detail['contract_code'] ?? null,
                'contractable_type' => $detail['contractable_type'] ?? null,
                'payment_money_request' => $detail['payment_money_request'] ?? 0,
                'payment_money_request_exchange' => $detail['payment_money_request_exchange'] ?? 0,
                'payment_money_approve' => $detail['payment_money_approve'] ?? 0,
                'payment_money_approve_exchange' => $detail['payment_money_approve_exchange'] ?? 0,
                'note' => $detail['note'] ?? null,
                'employee_id' => $detail['employee_id'],
                'employee_code' => $detail['employee_code'],
                'employee_name' => $detail['employee_name'],
                'diff_employee' => $detail['diff_employee'] ?? 0,
                'commission_month' => $detail['commission_month'] ?? 0,
                'commission_quarter' => $detail['commission_quarter'] ?? 0,
                'commission_bonus_quarter' => $detail['commission_bonus_quarter'] ?? 0,
                'delivery_money' => $detail['delivery_money'] ?? 0,
                'payment_diff_employee' => $detail['payment_diff_employee'] ?? 0,
                'payment_commission_month' => $detail['payment_commission_month'] ?? 0,
                'payment_commission_quarter' => $detail['payment_commission_quarter'] ?? 0,
                'payment_commission_bonus_quarter' => $detail['payment_commission_bonus_quarter'] ?? 0,
                'payment_delivery_money' => $detail['payment_delivery_money'] ?? 0,
                'account_number' => $detail['account_number'] ?? null,
                'bank_name' => $detail['bank_name'] ?? null,
                'bank_branch' => $detail['bank_branch'] ?? null,
                'account_dept' => $detail['account_dept'] ?? null,
                'delivery_trip_accounting_id' => $detail['delivery_trip_accounting_id'] ?? null,
                'delivery_trip_accounting_code' => $detail['delivery_trip_accounting_code'] ?? null,
                'other_delivery_trip_accounting_id' => $detail['other_delivery_trip_accounting_id'] ?? null,
                'other_delivery_trip_accounting_code' => $detail['other_delivery_trip_accounting_code'] ?? null,
                'bill_payment_request_detail_id' => $detail['bill_payment_request_detail_id'] ?? null,
            ]);
            if (isset($detail['product_export_requests'])) {
                foreach ($detail['product_export_requests'] as $product_export_request) {
                    BillPaymentAuthorizationDetailProductExportRequest::create([
                        'bill_payment_authorization_detail_id' => $bill->id,
                        'product_export_request_id' => $product_export_request['product_export_request_id'],
                        'allocated_value' => $product_export_request['allocated_value'],
                        'allocated_value_exchange' => $product_export_request['allocated_value_exchange']
                    ]);
                }
            }
        }
    }

    public function syncPaymentMoneyApprove($details)
    {
        foreach ($details as $detail) {
            $query = BillPaymentRequestDetail::query()->where('bill_payment_request_id', $this->bill_payment_request_id);
            if (isset($detail['bill_payment_request_detail_id'])) {
                $query->where('id', $detail['bill_payment_request_detail_id']);
            }
            $query->where('contractable_id', $detail['contractable_id'])
                ->where('contractable_type', $detail['contractable_type'])
                ->update([
                    'payment_money_approve' => $detail['payment_money_approve'],
                    'payment_money_approve_exchange' => $detail['payment_money_approve_exchange']
                ]);
        }
    }

    public function updateStatus($request)
    {
        $this->approved_id = auth()->user()->id;
        $this->save();
        BillPaymentRequest::query()->where('id', $request->bill_payment_request_id)->update(['status' => BillPaymentRequest::STATUS_APPROVED_BILL_PAYMENT]);
    }

    /**
     * Lưu chi tiết vào bảng account_detail
     */
    public function saveAccountsDetail()
    {
        $bill_payment_request = $this->bill_payment_request;

        $total_payment_money_approve = 0;
        $total_payment_money_approve_exchange = 0;
        foreach ($this->details as $detail) {
            if ($detail->payment_money_approve <= 0 && $detail->payment_money_approve_exchange <= 0) continue;
            $total_payment_money_approve = $detail->payment_money_approve;
            $total_payment_money_approve_exchange = $detail->payment_money_approve_exchange;

            if (count($detail->product_export_requests) > 0) {
                foreach ($detail->product_export_requests as $item) {
                    $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id', $item->product_export_request_id)->first();
                    $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id', $warehouseExportRequest->id)->first();
                    $product_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->first();
                    $account_detail = AccountDetail::create([
                        'account_id' => $this->account_dept,
                        'customer_id' => $bill_payment_request->customer_id ?? null,
                        'supplier_id' => $bill_payment_request->supplier_id ?? null,
                        'employee_id' => $bill_payment_request->employee_id ?? null,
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
                    ]);

                    AccountDetailRef::create([
                        'account_detail_id' => $account_detail->id,
                        'account_ref_id' => $this->account_has
                    ]);
                }
            } else {
                if ($bill_payment_request->type == 6) {
                    $works = Work::getByCode();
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
                        'account_from_number' => $this->account_from_number,
                        'work_id' => $works['TTHHD'] ?? '',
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
                        'account_id' => $this->account_dept,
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
                    ]);
                } else {
                    $account_detail = AccountDetail::create([
                        'account_id' => $this->account_dept,
                        'customer_id' => $bill_payment_request->customer_id ?? null,
                        'supplier_id' => $bill_payment_request->supplier_id ?? null,
                        'employee_id' => $bill_payment_request->employee_id ?? null,
                        'money_value' => $detail->payment_money_approve,
                        'money_value_exchange' => $detail->payment_money_approve_exchange,
                        'type' => AccountDetail::TYPE_DEPT,
                        'currency_id' => $bill_payment_request->type_money_id,
                        'exchange_rate' => $bill_payment_request->exchange_rate,
                        'invoiceable_id' => $this->id,
                        'invoiceable_type' => self::class,
                        'contractable_id' => $detail->contractable_id,
                        'contractable_type' => $detail->contractable_type,
                    ]);

                }
                AccountDetailRef::create([
                    'account_detail_id' => $account_detail->id,
                    'account_ref_id' => $this->account_has
                ]);

            }
        }
        if ($total_payment_money_approve > 0 && $total_payment_money_approve_exchange > 0) {
            $account_detail_dept = AccountDetail::create([
                'account_id' => $this->account_has,
                'money_value' => $total_payment_money_approve,
                'money_value_exchange' => $total_payment_money_approve_exchange,
                'type' => AccountDetail::TYPE_HAS,
                'currency_id' => $bill_payment_request->type_money_id,
                'exchange_rate' => $bill_payment_request->exchange_rate,
                'invoiceable_id' => $this->id,
                'invoiceable_type' => self::class,
            ]);

            AccountDetailRef::create([
                'account_detail_id' => $account_detail_dept->id,
                'account_ref_id' =>  $this->account_dept
            ]);
        }

    }

    public function saveAccountsDetailEmployee()
    {
        $accounts = [];
        $sum = 0;
        $sum2 = 0;
        $works = Work::getByCode();
        foreach ($this->details as $detail) {
            AccountDetail::createDataSaveDept($accounts, 33481, abs($detail->payment_diff_employee), $detail->payment_diff_employee > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS , [1121], [Employee::class => $detail->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => $works['CLNVKD']]);
            AccountDetail::createDataSaveDept($accounts, 33481, abs($detail->payment_commission_month), $detail->payment_commission_month > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1121], [Employee::class => $detail->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => $works['TNST']]);
            AccountDetail::createDataSaveDept($accounts, 33481, abs($detail->payment_commission_quarter), $detail->payment_commission_quarter > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1121], [Employee::class => $detail->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => $works['TNSQ']]);
            AccountDetail::createDataSaveDept($accounts, 33481, abs($detail->payment_commission_bonus_quarter), $detail->payment_commission_bonus_quarter ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1121], [Employee::class => $detail->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => $works['HHTQ']]);
            AccountDetail::createDataSaveDept($accounts, 33481, abs($detail->payment_delivery_money), $detail->payment_delivery_money > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1121], [Employee::class => $detail->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => $works['TVC']]);

            $sum += $detail->payment_diff_employee > 0 ? $detail->payment_diff_employee : 0;
            $sum += $detail->payment_commission_month > 0 ? $detail->payment_commission_month : 0;
            $sum += $detail->payment_commission_quarter > 0 ? $detail->payment_commission_quarter : 0;
            $sum += $detail->payment_commission_bonus_quarter > 0 ? $detail->payment_commission_bonus_quarter : 0;
            $sum += $detail->payment_delivery_money > 0 ? $detail->payment_delivery_money : 0;

            $sum2 += $detail->payment_diff_employee < 0 ? abs($detail->payment_diff_employee) : 0;
            $sum2 += $detail->payment_commission_month < 0 ? abs($detail->payment_commission_month) : 0;
            $sum2 += $detail->payment_commission_quarter < 0 ? abs($detail->payment_commission_quarter) : 0;
            $sum2 += $detail->payment_commission_bonus_quarter < 0 ? abs($detail->payment_commission_bonus_quarter) : 0;
            $sum2 += $detail->payment_delivery_money < 0 ? abs($detail->payment_delivery_money) : 0;
        }
        AccountDetail::createDataSaveDept($accounts, 1121, $sum, AccountDetail::TYPE_HAS, [33481], ['account_from_number' => $this->account_from_number]);
        AccountDetail::createDataSaveDept($accounts, 1121, abs($sum2), AccountDetail::TYPE_DEPT, [33481], ['account_from_number' => $this->account_from_number]);
        AccountDetail::saveAccountDetail($accounts, $this->id, BillPaymentAuthorization::class);
    }

    /**
     * @param $bill_payment_request_id
     */
    public function updateStatusAndSendNotifyBillPaymentRequest($bill_payment_request_id)
    {
        BillPaymentRequest::query()->where('id', $bill_payment_request_id)->update([
            'status' => BillPaymentRequest::STATUS_AWAITING_APPROVE_BILL_PAYMENT
        ]);
        // gui thong bao
        $content = "Bạn có một phiếu ủy nhiệm chi tiền cần duyệt từ " . auth()->user()->fullname;
        $url = route("bill_payment_authorization.show", $this->id, false);
        NotificationHelper::sendNotifyWithPermission('Thủ quỹ duyệt phiếu chi', $url, $content);
    }

    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';

        $now = Carbon::now();
        $prefix_code = $company_code . '.' . 'UNC' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, BillPaymentAuthorization::class);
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


}
