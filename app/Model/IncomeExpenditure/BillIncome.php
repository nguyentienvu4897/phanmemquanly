<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\CustomerDept;
use App\Model\Accounting\Account;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\OpeningContract;
use App\Model\Accounting\Work;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequest;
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
 * @property int $approved_id
 * @property int $bill_income_request_id
 * @property int $account_dept
 *
 * @property-read Customer $customer
 * @property-read BillIncomeRequest $bill_income_request
 * @property-read BillIncomeDetail[] $details
 */
class BillIncome extends BaseModel
{
    protected $fillable = [
        'code',
        'bill_income_request_id',
        'status',
        'date_accounting',
        'created_by',
        'updated_by',
        'account_dept',
        'exchange_rate',
        'approved_id',
        'company_id',
        'department_id',
        'part_id',
        'note',
        'payer'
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
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_CANCEL,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
    ];

    /**
     * @return HasMany
     */
    public function details()
    {
        return $this->hasMany(BillIncomeDetail::class, 'parent_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function bill_income_request()
    {
        return $this->belongsTo(BillIncomeRequest::class, 'bill_income_request_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function accountDept()
    {
        return $this->belongsTo(Account::class, 'account_dept');
    }

    public function approved_by()
    {
        return $this->belongsTo(Employee::class, 'approved_id', 'id');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('bill_income.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';;
    }

    /**
     * @param $value
     * @return string
     */
    public function getDateAccountingAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    // public function getSumMoneyAttribute()
    // {
    //     $total = 0;
    //     if (in_array($this->status, [self::STATUS_CREATING, self::STATUS_AWAITING_APPROVE])) {
    //         $total = $this->details->sum('income_money_approve_exchange');
    //     } elseif ($this->status == self::STATUS_APPROVED) {
    //         $total = $this->details->sum('income_money_real_exchange');
    //     }

    //     return $total;
    // }

    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = BillIncome::query()->with([
            'bill_income_request.employee_create',
            'employee_create',
            'details'
        ]);

        $user = auth()->user();

        if ($request->_type == 'all') {
            if ($user->hasPermissionTo('Xem tất cả phiếu thu của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả phiếu thu của công ty')) {
                $query->where('company_id', $user->info->company_id);
            }  else {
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

        if ($request->type == 'approved') {
            $query->where('approved_id', auth()->user()->id)->where('status', BillIncome::STATUS_APPROVED);
        }

        if ($request->type == 'for-approved') {
            $query->where('status', BillIncome::STATUS_AWAITING_APPROVE)->where('company_id', $user->info->company_id);
        }

        $query->whereHas('bill_income_request', function ($sql) use ($request) {
            if ($request->company) {
                $sql->where('company_id', $request->company);
            }

            if ($request->department) {
                $sql->where('department_id', $request->department);
            }

            if ($request->part) {
                $sql->where('part_id', $request->part);
            }

            if ($request->bill_income_request_type) {
                $sql->where('type', $request->bill_income_request_type);
            }
        });

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->code) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }


        if ($request->code_bill_income_request) {
            $request_ids = BillIncomeRequest::where('code', 'like', '%' . $request->code_bill_income_request . '%')->pluck('id')->toArray();
            $query->whereIn('bill_income_request_id', $request_ids);
        }

        if ($request->created_by_request) {
            $request_ids = BillIncomeRequest::where('created_by', $request->created_by_request)->pluck('id')->toArray();
            $query->whereIn('bill_income_request_id', $request_ids);
        }

        if ($request->customer_id) {
            $parent_ids = BillIncomeDetail::where('customer_id', $request->customer_id)->pluck('parent_id')->toArray();
            $query->whereIn('id', $parent_ids);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($request->contract_code) {
            $parent_ids = BillIncomeDetail::whereHasMorph('objectable', [FirmContract::class, WrServiceContract::class, OpeningContract::class], function ($sql) use ($request) {
                                                $sql->where('code', 'like', "%$request->contract_code%");
                                            })->pluck('parent_id')->toArray();
            $query->whereIn('id', $parent_ids);
        }

        if ($request->money_from) {
            $money_from = str_replace(',', '', $request->money_from);
            $query->where('sum_money', '>=', $money_from);
        }
        if ($request->money_to) {
            $money_to = str_replace(',', '', $request->money_to);
            $query->where('sum_money', '<=', $money_to);
        }

        return $query;
    }

    /**
     * @param $id
     * @return Builder|Model|object|null
     */
    public static function getDataForEdit($id)
    {
        $data = BillIncome::query()->where('id', $id)->with([
            'bill_income_request.employee_create.info.department',
            'employee_create.info',
            'details.customer',
            'details.supplier',
            'details.employee.info',
            'details.objectable',
            'details.product_export_requests'
        ])->first();
        foreach ($data->details as $detail) {
            // $detail->contract_type = $detail->objectable->type ?? null;
            $detail->is_income_begin = (bool)$detail->is_income_begin;
            foreach ($detail->product_export_requests as $product_export_request) {
                $product_export_request->total_income_money = $product_export_request->objectable->get_total_income_money() ?? 0;
                $product_export_request->product_export_request_code = $product_export_request->objectable->code;
                $product_export_request->objectable_code = $product_export_request->objectable->code;
            }
        }
        return $data;
    }

    /**
     * @param $details
     */
    public function syncDetails($details)
    {
        $bill_income_details = BillIncomeDetail::query()->where('parent_id', $this->id)->get();
        foreach ($bill_income_details as $item_bill_income_detail) {
            BillIncomeDetailProductExportRequest::query()->where('bill_income_detail_id', $item_bill_income_detail->id)->delete();
            $item_bill_income_detail->delete();
        }
        $sum_money  = 0;
        foreach ($details as $detail) {
            $bill_income_detail = BillIncomeDetail::create([
                'parent_id' => $this->id,
                'account_has' => $detail['account_has'],
                'customer_id' => $detail['customer_id'] ?? null,
                'supplier_id' => $detail['supplier_id'] ?? null,
                'employee_id' => $detail['employee_id'] ?? null,
                'objectable_id' => $detail['objectable_id'] ?? null,
                'objectable_type' => $detail['objectable_type'] ?? null,
                'income_money_request' => $detail['income_money_request'] ?? 0,
                'income_money_request_exchange' => $detail['income_money_request_exchange'] ?? 0,
                'income_money_approve' => $detail['income_money_approve'] ?? 0,
                'income_money_approve_exchange' => $detail['income_money_approve_exchange'] ?? 0,
                'income_money_real' => $detail['income_money_real'] ?? 0,
                'income_money_real_exchange' => $detail['income_money_real_exchange'] ?? 0,
                'is_income_begin' => $detail['is_income_begin'] ?? 0,
                'note' => $detail['note'] ?? null
            ]);
            if (isset($detail['product_export_requests'])) {
                foreach ($detail['product_export_requests'] as $item_pro_exp_req) {
                    BillIncomeDetailProductExportRequest::create([
                        'bill_income_detail_id' => $bill_income_detail->id,
                        'product_export_request_id' => $item_pro_exp_req['product_export_request_id'],
                        'objectable_id' => $item_pro_exp_req['objectable_id'],
                        'objectable_code' => $item_pro_exp_req['objectable_code'],
                        'objectable_type' => $item_pro_exp_req['objectable_type'],
                        'allocated_value' => $item_pro_exp_req['allocated_value'],
                        'allocated_value_exchange' => $item_pro_exp_req['allocated_value_exchange'],
                        'sum_amount_allocated_after_vat' => $item_pro_exp_req['sum_amount_allocated_after_vat']
                    ]);
                }
            }
            if (in_array($this->status, [self::STATUS_CREATING, self::STATUS_AWAITING_APPROVE])) {
                $sum_money += $detail['income_money_approve_exchange'] ?? 0;
            } elseif ($this->status == self::STATUS_APPROVED) {
                $sum_money += $detail['income_money_real_exchange'] ?? 0;
            }


        }

        $this->sum_money = $sum_money;
        $this->save();
    }

    public function syncIncomeMoneyReal($details)
    {
        foreach ($details as $detail) {
            $query = BillIncomeRequestDetail::query()->where('parent_id', $this->bill_income_request_id);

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
                'income_money_real' => $detail['income_money_real'],
                'income_money_real_exchange' => $detail['income_money_real_exchange']
            ]);
        }
    }


    /**
     * Lưu chi tiết vào bảng account_detail
     */
    public function saveAccountsDetail()
    {
        $bill_income_request = $this->bill_income_request;

        $details = $this->details;
        $total_income_money_real = 0;
        $total_income_money_real_exchange = 0;
        foreach ($details as $detail) {
            if ($detail->income_money_real <= 0 && $detail->income_money_real_exchange <= 0) continue;
            $total_income_money_real += $detail->income_money_real;
            $total_income_money_real_exchange += $detail->income_money_real_exchange;
            // lưu dư có theo tài khoản dư có của từng hợp đồng
            if (count($detail->product_export_requests) > 0) {
                foreach ($detail->product_export_requests as $item) {
                    if ($item->objectable_type == ProductExportRequest::class) {
                        $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id', $item->product_export_request_id)->firstOrFail();
                        $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id', $warehouseExportRequest->id)->latest()->firstOrFail();
                        $product_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->firstOrFail();
                        $billable_id = $product_export->id;
                        $billable_type = ProductExport::class;
                    } else if ($item->objectable_type == BorrowSellRequest::class) {
                        $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id', $item->objectable_id)->firstOrFail();
                        $billable_id = $borrow_sell->id;
                        $billable_type = BorrowSell::class;
                    } else {
                        $billable_id = '';
                        $billable_type = '';
                    }

                    $account_detail = AccountDetail::create([
                        'account_id' => $detail->account_has,
                        'customer_id' => $detail->customer_id ?? null,
                        'supplier_id' => $detail->supplier_id ?? null,
                        'employee_id' => $detail->employee_id ?? null,
                        'money_value' => $item->allocated_value,
                        'money_value_exchange' => $item->allocated_value_exchange,
                        'type' => AccountDetail::TYPE_HAS,
                        'currency_id' => $bill_income_request->type_money_id,
                        'exchange_rate' => $bill_income_request->exchange_rate,
                        'invoiceable_id' => $this->id,
                        'invoiceable_type' => self::class,
                        'contractable_id' => $detail->objectable_id ?? null,
                        'contractable_type' => $detail->objectable_type ?? null,
                        'billable_id' => $billable_id,
                        'billable_type' => $billable_type,
                    ]);

                    AccountDetailRef::create([
                        'account_detail_id' => $account_detail->id,
                        'account_ref_id' => $this->account_dept
                    ]);
                }
            } else {
                if ($detail->is_income_begin) {
                    // tài khoản 1311
                    $declareDebtBegin = DeclareDebtBeginning::query()->where('customer_id', $detail->customer_id)->where('account_id', 22)
                        ->where('deptable_id', $detail->objectable_id)->where('deptable_type', $detail->objectable_type)->first();
                }
                $account_detail = AccountDetail::create([
                    'account_id' => $detail->account_has,
                    'customer_id' => $detail->customer_id ?? null,
                    'supplier_id' => $detail->supplier_id ?? null,
                    'employee_id' => $detail->employee_id ?? null,
                    'money_value' => $detail->income_money_real,
                    'money_value_exchange' => $detail->income_money_real_exchange,
                    'type' => AccountDetail::TYPE_HAS,
                    'currency_id' => $bill_income_request->type_money_id,
                    'exchange_rate' => $bill_income_request->exchange_rate,
                    'invoiceable_id' => $this->id,
                    'invoiceable_type' => self::class,
                    'contractable_id' => $detail->objectable_id ?? null,
                    'contractable_type' => $detail->objectable_type ?? null,
                    'billable_id' => $detail->is_income_begin ? ($declareDebtBegin ? $declareDebtBegin->id : null) : null,
                    'billable_type' => $detail->is_income_begin ? ($declareDebtBegin ? DeclareDebtBeginning::class : null) : null
                ]);

                AccountDetailRef::create([
                    'account_detail_id' => $account_detail->id,
                    'account_ref_id' => $this->account_dept
                ]);
            }
        }
        if ($total_income_money_real > 0) {
            $account_detail_dept = AccountDetail::create([
                'account_id' => $this->account_dept,
                'money_value' => $total_income_money_real,
                'money_value_exchange' => $total_income_money_real_exchange,
                'type' => AccountDetail::TYPE_DEPT,
                'currency_id' => $bill_income_request->type_money_id,
                'exchange_rate' => $bill_income_request->exchange_rate,
                'invoiceable_id' => $this->id,
                'invoiceable_type' => self::class,
            ]);
            $account_ref = [];
            foreach ($details as $detail) {
                if (!in_array($detail->account_has, $account_ref)) {
                    $account_ref[] = $detail->account_has;
                    AccountDetailRef::create([
                        'account_detail_id' => $account_detail_dept->id,
                        'account_ref_id' => $detail->account_has
                    ]);
                }
            }
        }

    }


    /**
     * @param $bill_income_request_id
     */
    public function updateStatusAndSendNotifyBillIncomeRequest($bill_income_request_id)
    {
        BillIncomeRequest::query()->where('id', $bill_income_request_id)->update([
            'status' => BillIncomeRequest::STATUS_CREATED,
            'approved_id' => auth()->user()->id
        ]);
        // gui thong bao
        $content = "Bạn có một phiếu thu tiền cần duyệt từ " . auth()->user()->fullname;
        $url = route("bill_income.show", $this->id, false);
        NotificationHelper::sendNotifyWithPermission('Thủ quỹ duyệt phiếu thu', $url, $content);
    }

    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';

        $now = Carbon::now();
        $prefix_code = $company_code . '.' . 'PT' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, BillIncome::class);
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

/**
     * @return bool
     */
    public function canCreateBillIncome()
    {
        $auth = auth()->user();
        if ($this->status == self::STATUS_AWAITING_APPROVE && $auth->can('Kế toán thanh toán')) {
            return true;
        }
        return false;
    }


    /**
     * @return bool
     */
    public function isTypeCustomer()
    {
        if ($this->bill_income_request) {
            if ($this->bill_income_request->type == 1) return true;
            return false;
        }
        return false;
    }

    /**
     * @return bool
     */
    public function isTypeSupplier()
    {
        if ($this->bill_income_request) {
            if ($this->bill_income_request->type == 2) return true;
            return false;
        }
        return false;
    }

    public function getPrintData($numberDebit)
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['NGUOI_NOP_TIEN'] = $this->bill_income_request ? $this->bill_income_request->payer : '';
        $result['NGUOI_DE_NGHI'] = $this->bill_income_request->employee_create->fullname;
        $result['PHONG_BAN'] = $this->bill_income_request->employee_create->info->department->name;
        $result['LY_DO_THU'] = $this->bill_income_request ? $this->bill_income_request->reason : '';

        // in phiếu có 1 khách hàng
        if ($this->details()->count() == 1) {
            $item = $this->details->first();
            $result['KHACH_HANG'] = $result['NHA_CUNG_CAP'] = $item->customer->code . ' - ' . $item->customer->fullname;;

            $code = $item->objectable->code;
            $result['DON_HANG_HOP_DONG'] = $code;
            // VND, else ngoại tệ
            if ($this->bill_income_request->type_money_id == 1) {
                if ($item->income_money_real_exchange > 0) {
                    $result['SO_TIEN'] = number_format($item->income_money_real_exchange);
                    $this->setTotalMoneyDebit($item->income_money_real_exchange);
                } else {
                    $result['SO_TIEN'] = number_format($item->income_money_request_exchange);
                    $this->setTotalMoneyDebit($item->income_money_request_exchange);
                }
            } else {
                $currencyName = $this->bill_income_request->currency ? $this->bill_income_request->currency->name : 'UNKNOWN';
                if ($item->income_money_real > 0) {
                    $result['SO_TIEN'] = number_format($item->income_money_real) . ' ' . $currencyName;
                    $this->setTotalMoneyDebit($item->income_money_real);

                } else {
                    $result['SO_TIEN'] = number_format($item->income_money_request) . ' ' . $currencyName;
                    $this->setTotalMoneyDebit($item->income_money_request);
                }

            }
        }

        $result['NGAY'] = Carbon::parse($this->created_at)->format('d');
        $result['THANG'] = Carbon::parse($this->created_at)->format('m');
        $result['NAM'] = Carbon::parse($this->created_at)->format('Y');

        if ($this->details()->count() > 1) {
            if ($this->bill_income_request->type_money_id == 1) {
                $result['CHI_TIET'] = $this->bill_income_table;
            } else {
                $result['CHI_TIET'] = $this->bill_income_with_exchange_rate_table;
            }
        }

        if ($this->bill_income_request->type_money_id != 1) {
            $exchangeRate = $this->bill_income_request->currency ?
                number_format($this->bill_income_request->currency->exchange_rate) : 0;

            $result['TY_GIA'] = '<p><b><i>-Tỷ giá ngoại tệ: ' . $exchangeRate . '</i></b> <br><b><i>-Số tiền quy đổi:</i></b><br></p>';
        }

        $result['LIEN'] = $this->getDebitInfo($numberDebit);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->getTotalMoneyDebit())) . ' đồng';

        return $result;
    }

    public function getExcelDataAttribute()
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['NGUOI_NOP_TIEN'] = $this->bill_income_request ? $this->bill_income_request->payer : '';
        $result['NGUOI_DE_NGHI'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['LY_DO_THU'] = $this->bill_income_request ? $this->bill_income_request->reason : '';

        // in phiếu có 1 khách hàng
        if ($this->details()->count() == 1) {
            $item = $this->details->first();
            $result['KHACH_HANG'] = $result['NHA_CUNG_CAP'] = $item->customer->fullname;;

            $code = $item->objectable->code;
            $result['DON_HANG_HOP_DONG'] = $code;
            // VND, else ngoại tệ
            if ($this->bill_income_request->type_money_id == 1) {
                if ($item->income_money_real_exchange > 0) {
                    $result['SO_TIEN'] = number_format($item->income_money_real_exchange);
                } else {
                    $result['SO_TIEN'] = number_format($item->income_money_request_exchange);
                }
                $this->setTotalMoneyDebit($result['SO_TIEN']);
            } else {
                $currencyName = $this->bill_income_request->currency ? $this->bill_income_request->currency->name : 'UNKNOWN';
                if ($item->income_money_real > 0) {
                    $result['SO_TIEN'] = number_format($item->income_money_real) . ' ' . $currencyName;
                } else {
                    $result['SO_TIEN'] = number_format($item->income_money_request) . ' ' . $currencyName;
                }
                $this->setTotalMoneyDebit($result['SO_TIEN']);
            }
        }

        $result['NGAY'] = Carbon::parse($this->created_at)->format('d');
        $result['THANG'] = Carbon::parse($this->created_at)->format('m');
        $result['NAM'] = Carbon::parse($this->created_at)->format('Y');

        if ($this->details()->count() > 1) {
            if ($this->bill_income_request->type_money_id == 1) {
                $result['CHI_TIET'] = preg_replace('/<\/?br\s*>/', '<br>', $this->bill_income_excel_table);
            } else {
                $result['CHI_TIET'] = preg_replace('/<\/?br\s*>/', '<br>', $this->bill_income_excel_with_exchange_rate_table);
            }
        }

        if ($this->bill_income_request->type_money_id != 1) {
            $exchangeRate = $this->bill_income_request->currency ?
                number_format($this->bill_income_request->currency->exchange_rate) : 0;

            $result['TY_GIA'] = '<p><b><i>-Tỷ giá ngoại tệ: ' . $exchangeRate . '</i></b> <br><b><i>-Số tiền quy đổi:</i></b><br></p>';
        }

        return $result;
    }

    public function getBillIncomeTableAttribute()
    {
        $data = '';
        $items = $this->details;

        $totalIncomeMoneyReal = 0;

        $title = [1 => 'Khách hàng', 2 => 'Nhà cung cấp'];
        $type = [1 => 'Số đơn hàng/Hợp đồng', 2 => 'Số phiếu yêu cầu xuất'];

        foreach ($items as $index => $item) {
            if ($item->income_money_real_exchange > 0) {
                $money = ($item->income_money_real_exchange);
            } else {
                $money = ($item->income_money_request_exchange);
            }

            if ($item->objectable->type == 3) {
                $tableProductExportRequests = $item->objectable->code . '<br>' . $this->getTableProductExportRequests($item);
            } else {
                $tableProductExportRequests = $item->objectable->code;
            }

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $item->customer->code . ' - ' . $item->customer->fullname . '</td>';
            $data = $data . '<td style="vertical-align: top">' . $tableProductExportRequests . '</td>';
            $data = $data . '<td style="vertical-align: top">' . number_format($money) . '</td>';
            $data = $data . '<td style="vertical-align: top"></td>';
            $data = $data . '</tr>';

            $totalIncomeMoneyReal += $money;
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>' . $title[$this->bill_income_request->type] . '</b></td>
                    <td style="text-align: center"><b>' . $type[$this->bill_income_request->type] . '</b></td>
                    <td style="text-align: center"><b>Số tiền</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '
            <tr>
            <td></td>
            <td colspan="2" style="text-align: center"><b>Tổng cộng</b></td>
            <td>' . number_format($totalIncomeMoneyReal) . '</td>
            <td></td>
            </tr>
            </tbody>
        </table>';

        $this->setTotalMoneyDebit(($totalIncomeMoneyReal));

        return $result;
    }

    public function getBillIncomeExcelTableAttribute()
    {
        $data = '';
        $items = $this->details;

        $totalIncomeMoneyReal = 0;

        $title = [1 => 'Khách hàng', 2 => 'Nhà cung cấp'];

        foreach ($items as $index => $item) {
            if ($item->income_money_real_exchange > 0) {
                $money = ($item->income_money_real_exchange);
            } else {
                $money = ($item->income_money_request_exchange);
            }

            if ($item->objectable->type == 3) {
                $tableProductExportRequests = $this->getExcelTableProductExportRequests($item);
                $rowspan = (count($item->product_export_requests) + 2);
                $htmlRowspan = '
         <td style="text-align: center; border: 1px solid black; width: 20px" colspan="4">' . $item->objectable->code . '</td>
         <td style="text-align: right;border: 1px solid black; width: 20px;" rowspan="' . $rowspan . '">' . number_format($money) . '</td>
         <td style="text-align: center;border: 1px solid black; width: 20px" rowspan="' . $rowspan . '"></td> ';
            } else {
                $tableProductExportRequests = '';
                $rowspan = 1;
                $htmlRowspan = '
        <td style="text-align: center; border: 1px solid black; width: 20px" colspan="4">' . $item->objectable->code . '</td>
         <td style="text-align: right;border: 1px solid black; width: 20px" rowspan="' . $rowspan . '">' . number_format($money) . '</td>
         <td style="text-align: center;border: 1px solid black; width: 20px" rowspan="' . $rowspan . '"></td> ';
            }

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center;border: 1px solid black; width: 10px" rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
            $data = $data . '<td style="text-align: center;border: 1px solid black; width: 48px" rowspan="' . $rowspan . '">' . $item->customer->code . ' - ' . $item->customer->fullname . '</td>';
            $data = $data . $htmlRowspan;
            $data = $data . '</tr>';
            $data = $data . $tableProductExportRequests;

            $totalIncomeMoneyReal += $money;
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr >
                    <td style="text-align: center ;border: 1px solid black; width: 10px"><b>STT</b></td>
                    <td style="text-align: center;border: 1px solid black; width: 48px"><b>' . $title[$this->bill_income_request->type] . '</b></td>
                    <td style="text-align: center;border: 1px solid black; width: 48px" colspan="4"><b>Số đơn hàng/ hợp đồng</b></td>
                    <td style="text-align: center;border: 1px solid black; width: 20px"><b>Số tiền</b></td>
                    <td style="text-align: center;border: 1px solid black; width: 20px"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '
            <tr>
            <td></td>
            <td colspan="5" style="text-align: center"><b>Tổng cộng</b></td>
            <td style="text-align: right">' . number_format($totalIncomeMoneyReal) . '</td>
            <td></td>
            </tr>
            </tbody>
        </table>';

        $this->setTotalMoneyDebit(number_format($totalIncomeMoneyReal));

        return $result;
    }

    public function getBillIncomeWithExchangeRateTableAttribute()
    {
        $data = '';
        $items = $this->details;

        $currencyName = $this->bill_income_request->currency ? $this->bill_income_request->currency->name : 'UNKNOWN';
        $title = [1 => 'Khách hàng', 2 => 'Nhà cung cấp'];
        $type = [1 => 'Số đơn hàng/Hợp đồng', 2 => 'Số phiếu yêu cầu xuất'];

        $totalIncomeMoney = 0;
        $totalIncomeMoneyRequest = 0;

        foreach ($items as $index => $item) {
            if ($item->income_money_real > 0) {
                $money = ($item->income_money_real);
                $moneyExchange = ($item->income_money_real_exchange);
            } else {
                $money = ($item->income_money_request);
                $moneyExchange = ($item->income_money_request_exchange);
            }

            if ($item->objectable->type == 3) {
                $tableProductExportRequests = $item->objectable->code . '<br>' . $this->getTableProductExportRequests($item);
            } else {
                $tableProductExportRequests = $item->objectable->code;
            }

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $item->customer->fullname . '</td>';
            $data = $data . '<td style="vertical-align: top">' . $tableProductExportRequests . '</td>';
            $data = $data . '<td style="vertical-align: top">' . number_format($money) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . number_format($moneyExchange) . '</td>';
            $data = $data . '<td style="vertical-align: top"></td>';
            $data = $data . '</tr>';

            $totalIncomeMoney += $money;
            $totalIncomeMoneyRequest += $moneyExchange;
        }

        $this->setTotalMoneyDebit(number_format($totalIncomeMoney));

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>' . $title[$this->bill_income_request->type] . '</b></td>
                    <td style="text-align: center" rowspan="2"><b>' . $type[$this->bill_income_request->type] . '</b></td>
                    <td style="text-align: center" colspan="2"><b>Số tiền</b></td>
                    <td style="text-align: center" rowspan="2"><b>Ghi chú</b></td>
                </tr>

                <tr>
                   <td style="text-align: center">' . $currencyName . '</td>
                  <td style="text-align: center">VND</td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '
            <tr>
            <td></td>
            <td colspan="2" style="text-align: center"><b>Tổng cộng</b></td>
            <td>' . number_format($totalIncomeMoney) . '</td>
            <td>' . number_format($totalIncomeMoneyRequest) . '</td>
            <td></td>
            </tr>
            </tbody>
        </table>';

        return $result;
    }

    public function getBillIncomeExcelWithExchangeRateTableAttribute()
    {
        $data = '';
        $items = $this->details;

        $currencyName = $this->bill_income_request->currency ? $this->bill_income_request->currency->name : 'UNKNOWN';
        $title = [1 => 'Khách hàng', 2 => 'Nhà cung cấp'];

        $totalIncomeMoney = 0;
        $totalIncomeMoneyRequest = 0;

        foreach ($items as $index => $item) {
            if ($item->income_money_real > 0) {
                $money = ($item->income_money_real);
                $moneyExchange = ($item->income_money_real_exchange);
            } else {
                $money = ($item->income_money_request);
                $moneyExchange = ($item->income_money_request_exchange);
            }

            if ($item->objectable->type == 3) {
                $tableProductExportRequests = $this->getExcelTableProductExportRequests($item);
                $rowspan = (count($item->product_export_requests) + 2);
                $htmlRowspan = '
         <td style="text-align: center; border: 1px solid black; width: 20px" colspan="4">' . $item->objectable->code . '</td>
         <td style="text-align: right;border: 1px solid black; width: 20px" rowspan="' . $rowspan . '">' . number_format($money) . '</td>
         <td style="text-align: right;border: 1px solid black; width: 20px" rowspan="' . $rowspan . '">' . number_format($moneyExchange) . '</td>
         <td style="text-align: center;border: 1px solid black; width: 20px" rowspan="' . $rowspan . '"></td> ';
            } else {
                $tableProductExportRequests = '';
                $rowspan = 1;
                $htmlRowspan = '
        <td style="text-align: center; border: 1px solid black; width: 20px" colspan="4">' . $item->objectable->code . '</td>
         <td style="text-align: right;border: 1px solid black; width: 20px" rowspan="' . $rowspan . '">' . number_format($money) . '</td>
         <td style="text-align: right;border: 1px solid black; width: 20px" rowspan="' . $rowspan . '">' . number_format($moneyExchange) . '</td>
         <td style="text-align: center;border: 1px solid black; width: 20px" rowspan="' . $rowspan . '"></td> ';
            }

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center;border: 1px solid black; width: 10px" rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
            $data = $data . '<td style="text-align: center;border: 1px solid black; width: 48px" rowspan="' . $rowspan . '">' . $item->customer->fullname . '</td>';
            $data = $data . $htmlRowspan;
            $data = $data . '</tr>';
            $data = $data . $tableProductExportRequests;

            $totalIncomeMoney += $money;
            $totalIncomeMoneyRequest += $moneyExchange;
        }

        $this->setTotalMoneyDebit(number_format($totalIncomeMoney));

        $result = '<table style="border-width:1px;border-color:black;border-style:solid; width: 100%">
            <thead>
                <tr style="border: 1px solid black">
                    <td style="text-align: center;border: 1px solid black; width: 10px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center;border: 1px solid black; width: 48px" rowspan="2"><b>' . $title[$this->bill_income_request->type] . '</b></td>
                    <td style="text-align: center;border: 1px solid black; width: 48px" rowspan="2" colspan="4"><b>Số đơn hàng/ hợp đồng</b></td>
                    <td style="text-align: center;border: 1px solid black; width: 20px" colspan="2"><b>Số tiền</b></td>
                    <td style="text-align: center;border: 1px solid black; width: 20px" rowspan="2"><b>Ghi chú</b></td>
                </tr>


                <tr>
                  <td style="text-align: center; border: 1px solid black; width: 20px" >' . $currencyName . '</td>
                  <td style="text-align: center; border: 1px solid black; width: 20px">VND</td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '
            <tr>
            <td></td>
            <td colspan="5" style="text-align: center"><b>Tổng cộng</b></td>
            <td style="text-align: right">' . number_format($totalIncomeMoney) . '</td>
            <td style="text-align: right">' . number_format($totalIncomeMoneyRequest) . '</td>
            <td></td>
            </tr>
            </tbody>
        </table>';

        return $result;
    }

    public function setTotalMoneyDebit($val)
    {
        $this->totalMoneyDebit = $val;
    }

    public function getTotalMoneyDebit()
    {
        return $this->totalMoneyDebit;
    }

    public function getDebitInfo($number)
    {
        $data = '';
        $account_dept = $this->accountDept->identify_number;

        $account_has = Account::query()
            ->whereIn('id', $this->details->pluck('account_has')->toArray())
            ->get()->implode('identify_number', ' ,');

        $data .= '<table class="table table-bordered" style="width: 100%">
                     <tbody>
                      <tr>
                         <td colspan="2">Liên số: ' . $number . '</td>
                      </tr>

                     <tr>
                        <td>Số: </td>
                        <td>' . $this->code . '</td>
                    </tr>

                   <tr>
                      <td>Nợ:</td>
                      <td>' . $account_dept . '</td>
                      <td>' . number_format($this->getTotalMoneyDebit()) . '</td>
                  </tr>

                <tr>
                  <td >Có:</td>
                  <td>' . $account_has . '</td>
                  <td>' . number_format($this->getTotalMoneyDebit()) . '</td>
               </tr>
                                                </tbody>
                                            </table>';
        return $data;
    }

    public function getTableProductExportRequests($billIncomeDetail)
    {
        $result = '';
        $productData = '';

        foreach ($billIncomeDetail->product_export_requests as $product) {
            if ($this->bill_income_request->type_money_id != 1) {
                $allocatedValue = number_format($product->allocated_value_exchange) . ' VND';
            } else {
                $allocatedValue = number_format($product->allocated_value);
            }

            $productData .= '<tr>
                <td>' . ($product->objectable->code ?? '') . '</td>
                <td>' . number_format($product->sum_amount_allocated_after_vat) . '</td>
                <td>' . number_format($product->total_income_money) . '</td>
                <td>' . ($allocatedValue) . '</td>
            </tr>';
        }
        $result .= '<table class="table table-bordered">
                                                <thead>
                                                <tr>
                                                    <th>Số phiếu</th>
                                                    <th>Giá trị</th>
                                                    <th>Đã thu</th>
                                                    <th>Số tiền thu</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                ' . $productData . '
                                                </tbody>
                                            </table>';

        return $result;
    }

    public function getExcelTableProductExportRequests($billIncomeDetail)
    {
        $result = '';
        $productData = '';

        foreach ($billIncomeDetail->product_export_requests as $product) {
            if ($this->bill_income_request->type_money_id != 1) {
                $allocatedValue = number_format($product->allocated_value_exchange) . ' VND';
            } else {
                $allocatedValue = number_format($product->allocated_value);
            }

            $productData .= '<tr>
                <td style="text-align: center; border: 1px solid black; width: 20px"> ' . $product->productExportRequest->code . '</td>
                <td style="text-align: center; border: 1px solid black; width: 20px">' . number_format($product->sum_amount_allocated_after_vat) . '</td>
                <td style="text-align: center; border: 1px solid black; width: 20px">' . number_format($product->total_income_money) . '</td>
                <td style="text-align: center; border: 1px solid black; width: 20px">' . ($allocatedValue) . '</td>
            </tr>';
        }
        $result .= '
                    <tr>
                                                    <td style="text-align: center; border: 1px solid black; width: 20px">Số phiếu</td>
                                                    <td style="text-align: center; border: 1px solid black; width: 20px">Giá trị</td>
                                                    <td style="text-align: center; border: 1px solid black; width: 20px">Đã thu</td>
                                                    <td style="text-align: center; border: 1px solid black; width: 20px">Số tiền thu</td>
                    </tr>
                                                ' . $productData . '
                                           ';

        return $result;
    }
}
