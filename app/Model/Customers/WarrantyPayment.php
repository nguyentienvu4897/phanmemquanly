<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\Account;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
use App\Model\Sale\Customer;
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

class WarrantyPayment extends BaseModel
{
    protected $fillable = [
        'code',
        'warranty_payment_request_id',
        'date_accounting',
        'status',
        'receiver_id',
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
        return $this->hasMany(WarrantyPaymentDetail::class, 'warranty_payment_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function warranty_payment_request()
    {
        return $this->belongsTo(WarrantyPaymentRequest::class, 'warranty_payment_request_id', 'id');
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

    /**
     * @return string
     */
    public function getLinkAttribute()
    {
        return '<a href="' . route('warranty_payments.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = WarrantyPayment::query()->with([
            'warranty_payment_request.department',
            'warranty_payment_request.employee_create',
            'details',
            'employee_create'
        ]);
        $user = auth()->user();
        if ($request->_type == 'all') {
            $query->where('status', '<>', WarrantyPayment::STATUS_CREATING);
            if ($user->hasPermissionTo('Xem tất cả phiếu chi của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả phiếu chi của công ty')) {
                $query->whereHas('warranty_payment_request', function ($sql) use ($user) {
                    $sql->where('company_id', $user->info->company_id);
                });
            } else if ($user->hasPermissionTo('Xem tất cả phiếu chi của phòng ban')) {
                $query->whereHas('warranty_payment_request', function ($sql) use ($user) {
                    $sql->where('department_id', $user->info->department_id);
                });
            } else if ($user->hasPermissionTo('Xem tất cả phiếu chi của bộ phận')) {
                $query->whereHas('warranty_payment_request', function ($sql) use ($user) {
                    $sql->where('part_id', $user->info->part_id);
                });
            } else {
                $query->where('created_by', $user->id);
            }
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
            $query->where(function ($sql) use ($user) {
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
            $query->where(function ($sql) use ($money_from) {
                $sql->where(function ($q) use ($money_from) {
                    $q->whereIn('status', [1, 2])->where('sum_payment_money_request_exchange', '>=', $money_from);
                })->orWhere(function ($q) use ($money_from) {
                    $q->where('status', 3)->where('sum_payment_money_approve_exchange', '>=', $money_from);
                });
            });
        }

        if ($request->money_to) {
            $money_to = str_replace(',', '', $request->money_to);
            $query->where(function ($sql) use ($money_to) {
                $sql->where(function ($q) use ($money_to) {
                    $q->whereIn('status', [1, 2])->where('sum_payment_money_request_exchange', '<=', $money_to);
                })->orWhere(function ($q) use ($money_to) {
                    $q->where('status', 3)->where('sum_payment_money_approve_exchange', '<=', $money_to);
                });
            });
        }
        if ($request->company || $request->department || $request->part) {
            $query->whereHas('bill_payment_request', function ($sql) use ($request) {
                if ($request->company) {
                    $sql->where('company_id', $request->company);
                }

                if ($request->department) {
                    $sql->where('department_id', $request->department);
                }

                if ($request->part) {
                    $sql->where('part_id', $request->part);
                }
            });
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->code) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->code_warranty_payment_request) {
            $query->whereHas('warranty_payment_request', function ($sql) use ($request) {
                $sql->where('code', 'like', '%' . $request->code_warranty_payment_request . '%');
            });
        }

        if ($request->created_by_request) {
            $query->whereHas('warranty_payment_request', function ($sql) use ($request) {
                $sql->where('created_by', $request->created_by_request);
            });
        }

        if ($request->type) {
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


        return $query->get();
    }

    /**
     * @param $id
     * @return BillPayment
     */
    public static function getDataForEdit($id)
    {
        /** @var BillPayment $data */
        $data = WarrantyPayment::query()->where('id', $id)->with([
            'employee_create.info',
            'details'
        ])->firstOrFail();
        $data->department_name = $data->employee_create->info->department->name;
        $data->warranty_payment_request_code = $data->warranty_payment_request->code;
        return $data;
    }

    /**
     * @param $details
     */
    public function syncDetails($details)
    {
        WarrantyPaymentDetail::query()->where('warranty_payment_id', $this->id)->delete();
        $sum_payment_money_request_exchange = 0;
        $sum_payment_money_approve_exchange = 0;
        foreach ($details as $detail) {
            $sum_payment_money_request_exchange += $detail['payment_money_request_exchange'] ?? 0;
            $sum_payment_money_approve_exchange += $detail['payment_money_approve_exchange'] ?? 0;
            $bill = WarrantyPaymentDetail::create([
                'warranty_payment_id' => $this->id,
                'customer_id' => $detail['customer_id'] ?? null,
                'customer_code' => $detail['customer_code'] ?? null,
                'customer_name' => $detail['customer_name'] ?? null,
                'description' => $detail['description'] ?? null,
                'costtable_type' => $detail['costtable_type'] ?? null,
                'costtable_id' => $detail['costtable_id'] ?? null,
                'warranty_report_code' => $detail['warranty_report_code'] ?? null,
                'note' => $detail['note'] ?? null,
                'account_dept' => $detail['account_dept'] ?? null,
                'cost_debt_id' => $detail['cost_debt_id'] ?? null,
                'work_id' => $detail['work_id'] ?? null,

                'payment_money' => $detail['payment_money'] ?? 0,
                'payment_money_request' => $detail['payment_money_request'] ?? 0,
                'payment_money_request_exchange' => $detail['payment_money_request_exchange'] ?? 0,
                'payment_money_approve' => $detail['payment_money_approve'] ?? 0,
                'payment_money_approve_exchange' => $detail['payment_money_approve_exchange'] ?? 0,
            ]);

        }
        WarrantyPayment::query()->where('id', $this->id)->update([
            'sum_payment_money_request_exchange' => $sum_payment_money_request_exchange,
            'sum_payment_money_approve_exchange' => $sum_payment_money_approve_exchange,
        ]);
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
            if (isset($detail['objectable_id'])) {
                $query->where('objectable_id', $detail['objectable_id']);
            }

            if (isset($detail['objectable_type'])) {
                $query->where('objectable_type', $detail['objectable_type']);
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
        if ($this->type == 3) {
            $work_id = Work::query()->where('code', 'CPTTKD')->value('id');
        }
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
                        'work_id' => $work_id ?? null,
                    ]);

                    AccountDetailRef::create([
                        'account_detail_id' => $account_detail->id,
                        'account_ref_id' => $this->account_has
                    ]);
                }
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
                    'work_id' => $work_id ?? null
                ]);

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
                'updated_at' => $created_at ?? Carbon::now()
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

    public function saveAccountsDetailEmployee()
    {
        $accounts = [];
        $sum = 0;
        foreach ($this->details as $detail) {
            AccountDetail::createDataSaveDept($accounts, 33481, $detail->payment_diff_employee, AccountDetail::TYPE_DEPT, [1111], [Employee::class => $detail->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => 3]);
            AccountDetail::createDataSaveDept($accounts, 33481, $detail->payment_commission_month, AccountDetail::TYPE_DEPT, [1111], [Employee::class => $detail->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => 4]);
            AccountDetail::createDataSaveDept($accounts, 33481, $detail->payment_commission_quarter, AccountDetail::TYPE_DEPT, [1111], [Employee::class => $detail->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => 5]);
            AccountDetail::createDataSaveDept($accounts, 33481, $detail->payment_commission_bonus_quarter, AccountDetail::TYPE_DEPT, [1111], [Employee::class => $detail->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => 9]);
            $sum += $detail->payment_money_approve;
        }
        AccountDetail::createDataSaveDept($accounts, 1111, $sum, AccountDetail::TYPE_HAS, [33481]);

        AccountDetail::saveAccountDetail($accounts, $this->id, BillPayment::class);
    }

    /**
     * @param $bill_payment_request_id
     */
    public function updateStatusAndSendNotifyWarrantyPaymentRequest($warranty_payment_request_id)
    {
        WarrantyPaymentRequest::query()->where('id', $warranty_payment_request_id)->update([
            'status' => WarrantyPaymentRequest::STATUS_AWAITING_APPROVE_WARRANTY_PAYMENT
        ]);
        $employee_create = $this->employee_create->info->fullname;
        // gui thong bao
        $content = "Bạn có một phiếu chi tiền cần duyệt từ " . $employee_create;
        $url = route("warranty_payments.show", $this->id, false);
        NotificationHelper::sendNotifyWithPermission('Thủ quỹ duyệt phiếu chi', $url, $content);
    }

    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';

        $now = Carbon::now();
        $prefix_code = $company_code . '.' . 'PC' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, WarrantyPayment::class);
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

        if(in_array($data->type, [1,2,3]) || ! $data->type) {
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
                $result['KHACH_HANG'] = $billPaymentDetail->customer->code . ' - ' . $billPaymentDetail->customer->fullname;
                $result['DIA_CHI'] = $billPaymentDetail->customer->address;
                $result['SO_TIEN_THUC_CHI'] = $data->status == 2 ? formatCurrency($billPaymentDetail->payment_money_request) . ' đồng' : formatCurrency($billPaymentDetail->payment_money_approve) . ' đồng';
                $result['BANG_CHU'] = $data->status == 2 ? ucfirst(convertNumberToWords($billPaymentDetail->payment_money_request_exchange)) . ' đồng' : ucfirst(convertNumberToWords($billPaymentDetail->payment_money_approve_exchange)) . ' đồng';

                $result['SO_PHIEU_DNTT'] = $this->bill_payment_request->code;
                $result['NGAY_LAP_DNTT'] = Carbon::parse($this->bill_payment_request->created_at)->format('d/m/Y');
            }

        } else {
            $result['BANG_KE_CHI_TIET_SO_TIEN_CHI'] = $this->detailMoneyPay($data);
            $result['BANG_KE_CHI_TIET_THEO_VU_VIEC'] = $this->detailCase($data);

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

        return $result;
    }

    public function billPaymentTable($data)
    {
        $rows = '';
        $total_payment_money_request_exchange = 0;

        $total_payment_money_approve_exchange = 0;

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

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Tài khoản nợ</b></td>
                    <td style="text-align: center" rowspan="2"><b>Tên tài khoản</b></td>
                    <td style="text-align: center" rowspan="2"><b>Khách hàng</b></td>
                    <td style="text-align: center" rowspan="2" ><b>Đơn hàng/Hợp đồng</b></td>
                    <td style="text-align: center" colspan="1"><b>Số tiền đề nghị chi</b></td>
                    <td style="text-align: center" colspan="1"><b>Số tiền duyệt chi</b></td>
                    <td style="text-align: center" rowspan="2"><b>Ghi chú</b></td>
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

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 10px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 16px" rowspan="2"><b>Tài khoản nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 16px" rowspan="2"><b>Tên tài khoản</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 20px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 20px" rowspan="2" ><b>Đơn hàng/Hợp đồng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 18px" colspan="2"><b>Số tiền đề nghị chi</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 18px" colspan="2"><b>Số tiền duyệt chi</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 24px" rowspan="2"><b>Ghi chú</b></td>
                </tr>

                <tr>
                <td style="text-align: center; border: 1px solid black; width: 10px">' . $currency->name . '</td>
                <td style="text-align: center; border: 1px solid black; width: 10px">VND</td>
                 <td style="text-align: center; border: 1px solid black; width: 10px">' . $currency->name . '</td>
                <td style="text-align: center; border: 1px solid black; width: 10px">VND</td>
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


        return $result;
    }

    public function excelBillPaymentTable($data)
    {
        $rows = '';
        $total_payment_money_request_exchange = 0;
        $total_payment_money_approve_exchange = 0;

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

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 10px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 20px" rowspan="2"><b>Tài khoản nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 20px" rowspan="2"><b>Tên tài khoản</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 28px" rowspan="2"><b>Đơn hàng/Hợp đồng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 26px"><b>Số tiền đề nghị chi</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 26px"><b>Số tiền duyệt chi</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 24px" rowspan="2"><b>Ghi chú</b></td>
                </tr>

                <tr>
                <td style="text-align: center; border: 1px solid black; width: 10px">VND</td>
                <td style="text-align: center; border: 1px solid black; width: 10px">VND</td>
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
    public function detailMoneyPay($data)
    {
        $rows = '';

        foreach ($data->details as $index => $item) {
            $rows = $rows . '<tr>';
            $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $rows = $rows . '<td>' . $item->employee_code .'-'.  $item->employee_name. '</td>';
            $rows = $rows . '<td style="text-align: right">' . (($item->payment_money_request)). '</td>';
            $rows = $rows . '<td style="text-align: right">' . (($item->payment_money_approve)). '</td>';
            $rows = $rows . '</tr>';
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
    public function detailCase($data)
    {
        $rows = '';

        foreach ($data->details as $index => $item) {
            $rows = $rows . '<tr>';
            $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $rows = $rows . '<td>' . $item->employee_code .'-'.  $item->employee_name. '</td>';
            $rows = $rows . '<td style="text-align: right">' . (($item->payment_diff_employee)). '</td>';
            $rows = $rows . '<td style="text-align: right">' . (($item->payment_commission_month)). '</td>';
            $rows = $rows . '<td style="text-align: right">' . (($item->payment_commission_quarter)). '</td>';
            $rows = $rows . '<td style="text-align: right">' . (($item->payment_commission_bonus_quarter)). '</td>';
            $rows = $rows . '<td style="text-align: right">' . (($item->payment_commission_bonus_quarter + $item->payment_commission_quarter + $item->payment_commission_month + $item->payment_diff_employee)). '</td>';
            $rows = $rows . '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Nhân viên</b></td>
                    <td style="text-align: center" colspan="5"><b>Số tiền chi</b></td>
                </tr>
                <tr>
                    <td style="text-align: center" ><b>Chênh lệch NVKD</b></td>
                    <td style="text-align: center" ><b>Hoa hồng tháng</b></td>
                    <td style="text-align: center" ><b>Hoa hồng quý</b></td>
                    <td style="text-align: center" ><b>Hoa hồng thưởng quý</b></td>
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
