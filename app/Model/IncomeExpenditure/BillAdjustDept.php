<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\Bank;
use App\Model\Accounting\Currency;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\OpeningContract;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirm;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\MonthlyCommissionAccountingRequest;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImport;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property string $code
 * @property int $bill_adjust_dept_request_id
 * @property string $bill_adjust_dept_request_code
 * @property string $note
 * @property int $status
 * @property int $type_money_id
 * @property float $exchange_rate
 * @property int $created_by
 * @property int $updated_by
 * @property string $date_accounting
 * @property int $approved_id
 *
 *
 */
class BillAdjustDept extends BaseModel
{
    protected $fillable = [
        'code',
        'bill_adjust_dept_request_id',
        'bill_adjust_dept_request_code',
        'monthly_commission_accounting_request_id',
        'monthly_commission_accounting_request_code',
        'addition_accounting_request_id',
        'addition_accounting_request_code',
        'note',
        'status',
        'type_money_id',
        'exchange_rate',
        'created_by',
        'updated_by',
        'date_accounting',
        'approved_id',
        'company_id',
        'department_id',
        'part_id',
        'attachments',
        'type'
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
    const STATUS_APPROVED = 2;
    const STATUS_CANCEL = 4;


    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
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

    public function details()
    {
        return $this->hasMany(BillAdjustDeptDetail::class, 'bill_adjust_dept_id', 'id');
    }

    public function bill_adjust_dept_request()
    {
        return $this->belongsTo(BillAdjustDeptRequest::class, 'bill_adjust_dept_request_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'type_money_id');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('bill_adjust_dept.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public function monthly_commission_accounting_request()
    {
        return $this->belongsTo(MonthlyCommissionAccountingRequest::class);
    }

    public function account_details()
    {
        return $this->morphMany(AccountDetail::class, 'invoiceable');
    }

    public function addition_accounting_request ()
    {
        return $this->belongsTo(AdditionAccountingRequest::class, 'addition_accounting_request_id');
    }


    public function getTotalAmountExchange ()
    {
        $total = 0;
        foreach($this->details as $detail) {
            $total += $detail->money_value_dept_exchange;
        }

        return $total;
    }

    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = BillAdjustDept::query()
            ->with([
                'details.account',
                'details.bank',
                'details.contractable',
                'bill_adjust_dept_request',
                'employee_create.info.department',
                'monthly_commission_accounting_request'
            ]);

        $user = auth()->user();
        if ($request->_type == 'all') {
            if ($user->hasPermissionTo('Xem tất cả phiếu kế toán của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả phiếu kế toán của công ty')) {
                $query->where('company_id', $user->info->company_id);
            } else {
                $query->where('created_by', $user->id);
            }
            $query->where(function ($q) {
                $q->where('status', '<>', BillAdjustDept::STATUS_CREATING)->orWhere(function ($q1) {
                    $q1->where('status', BillAdjustDept::STATUS_CREATING)->where('created_by', auth()->user()->id);
                });
            });
        }


        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->_type == 'index') {
            $query->where('created_by', auth()->user()->id);
        }

        if ($request->company) {
            $query->where('company_id', $request->company);
        }

        if ($request->department) {
            $query->where('department_id', $request->department);
        }

        if ($request->part) {
            $query->where('part_id', $request->part);
        }

        if ($request->code) {
            $query->where('code', 'like',"%$request->code%");
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->startDate) {
            $query->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<', $request->endDate);
        }


        if ($request->bill_adjust_dept_request_code) {
            $query->whereHas('bill_adjust_dept_request', function ($sql) use ($request) {
                $sql->where('code', 'like', "%$request->bill_adjust_dept_request_code%");
            });
        }
        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($request->total_amount_from) {
            $total_amount_from = floatValue($request->total_amount_from);
            $query->where('total_amount', '>=', $total_amount_from);
        }

        if ($request->total_amount_to) {
            $total_amount_to = floatValue($request->total_amount_to);
            $query->where('total_amount', '<=', $total_amount_to);
        }

        if ($account = $request->get('account')) {
            $bill_adjust_dept_ids = BillAdjustDeptDetail::query()->with('account')
            ->whereHas('account', function ($q) use ($account) {
                $q->where(function ($q) use ($account) {
                    $q->where('identify_number', 'like', "%$account%")
                        ->orWhere('name', 'like', "%$account%");
                });
            })->pluck('bill_adjust_dept_id');
            $query->whereIn('id', $bill_adjust_dept_ids);
        }

        if ($customer = $request->get('customer')) {
            $bill_adjust_dept_ids = BillAdjustDeptDetail::query()->where('customer_id', $customer)->pluck('bill_adjust_dept_id');
            $query->whereIn('id', $bill_adjust_dept_ids);
        }

        if ($contract_coder = $request->get('contract_code')) {
            $bill_adjust_dept_ids = BillAdjustDeptDetail::query()->where('contract_code', 'like', "%$contract_coder%")->pluck('bill_adjust_dept_id');
            $query->whereIn('id', $bill_adjust_dept_ids);
        }

        if ($bank = $request->get('bank_name')) {
            $bank_ids = Bank::query()->where('name', 'like', "%$bank%")->pluck('id');
            $bill_adjust_dept_ids = BillAdjustDeptDetail::query()->whereIn('bank_id', $bank_ids)->pluck('bill_adjust_dept_id');
            $query->whereIn('id', $bill_adjust_dept_ids);
        }

        if ($account_number = $request->get('account_number')) {
            $bill_adjust_dept_ids = BillAdjustDeptDetail::query()->where('account_number', 'like', "%$account_number%")->pluck('bill_adjust_dept_id');
            $query->whereIn('id', $bill_adjust_dept_ids);
        }

        if ($contract_created_by = $request->get('contract_created_by')) {
            $bill_adjust_dept_ids = BillAdjustDeptDetail::query()->with('contractable')->whereHasMorph('contractable', [Contract::class, ServiceContract::class, FirmContract::class, OpeningContract::class],
            function ($q) use ($contract_created_by) {
                $q->where('created_by', $contract_created_by);
            })->pluck('bill_adjust_dept_id');
            $query->whereIn('id', $bill_adjust_dept_ids);
        }

        return $query;
    }

    /**
     * @param $value
     */
    public function setDateAccountingAttribute($value)
    {
        $this->attributes['date_accounting'] = $value ? Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d') : '';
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
     * @param $value
     * @return string
     */
    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    /**
     * @param $id
     * @return BillAdjustDept
     */
    public static function getDataForEdit($id)
    {
        /** @var BillAdjustDept $data */
        $data = BillAdjustDept::query()->where('id', $id)->with([
            'details.cost_debt',
            'details.work',
            'details.bank',
            'employee_create.info'
        ])->firstOrFail();

        $data->created_by_name = $data->employee_create->fullname;
        $data->department_name = $data->employee_create->info->department->name;
        foreach ($data->details as $detail) {
            $detail->is_begin = (bool) $detail->is_begin;
            $detail->contract_type = $detail->contract->type ?? null;
        }

        return $data;
    }

    public function validateDetails($details)
    {
        $status = true;
        $message = '';
        foreach (collect($details)->groupBy('group_record') as $group) {
            $total_dept = 0;
            $total_has = 0;
            $number_record_dept = 0;
            $number_record_has = 0;
            foreach ($group as $detail) {

                if (isset($detail['money_value_dept']) && $detail['money_value_dept'] == 0 && isset($detail['money_value_has']) && $detail['money_value_has'] == 0) {
                    $status = false;
                    $message = 'Bắt buộc nhập phát sinh nợ hoặc phát sinh có';
                    break;
                }

                if (isset($detail['bill_income_report_detail_id']) && isset($detail['money_value_dept']) && $detail['money_value_dept'] > 0) {
                    /** @var BillIncomeReportDetail $billIncomeReportDetail */
                    $billIncomeReportDetail = BillIncomeReportDetail::query()->where('id', $detail['bill_income_report_detail_id'])->first();
                    if ($billIncomeReportDetail) {
                        $money_adjusted = ($billIncomeReportDetail->money_adjusted ?? 0) + $detail['money_value_dept'];
                        if ($billIncomeReportDetail->money_exchange < $money_adjusted) {
                            $status = false;
                            $message = 'Tổng số tiền điều chỉnh vượt quá số tiền của báo có!';
                            break;
                        }
                    }
                }

                $total_dept += floatval($detail['money_value_dept'] ?? 0);
                $total_has += floatval($detail['money_value_has'] ?? 0);

                $number_record_dept += (isset($detail['money_value_dept']) && $detail['money_value_dept']) ? 1 : 0;
                $number_record_has += (isset($detail['money_value_has']) && $detail['money_value_has']) ? 1 : 0;
            }

            if (round($total_dept, 2) != round($total_has, 2)) {
                $status = false;
                $message = 'Tổng số phát sinh nợ và phát sinh có trong một nhóm không bằng nhau';
                break;
            }

            if ($number_record_dept > 1 && $number_record_has > 1) {
                $status = false;
                $message = 'Có nhiều phát sinh có và phát sinh nợ trong một nhóm định khoản';
                break;
            }
        }
        return [$status, $message];
    }



    public function syncDetails($details)
    {
        BillAdjustDeptDetail::query()->where('bill_adjust_dept_id', $this->id)->delete();
        $total_amount = 0;
        foreach ($details as $detail) {
            $contractable_type = $detail['contractable_type'] ?? null;
            if ($detail['inventory_discrepancy_handling_import_id'] ?? '') {
                $contractable_type = InventoryDiscrepancyHandlingImport::class;
            }

            if ($detail['firm_warranty_confirm_id'] ?? '') {
                $contractable_type = FirmWarrantyConfirm::class;
            }
            BillAdjustDeptDetail::create([
                'bill_adjust_dept_id' => $this->id,
                'bill_income_report_detail_id' => $detail['bill_income_report_detail_id'] ?? null,
                'account_id' => $detail['account_id'],
                'account_name' => $detail['account_name'] ?? null,
                'customer_id' => $detail['customer_id'] ?? null,
                'customer_name' => $detail['customer_name'] ?? null,
                'customer_code' => $detail['customer_code'] ?? null,
                'objectable_code' => $detail['objectable_code'] ?? null,
                'objectable_name' => $detail['objectable_name'] ?? null,
                'objectable_id' => $detail['objectable_id'] ?? null,
                'objectable_type' => $detail['objectable_type'] ?? null,
                'contract_id' => $detail['contract_id'] ?? null,
                'contract_code' => $detail['contract_code'] ?? null,
                'contract_created_by' => $detail['contract_created_by'] ?? null,
                'money_value_dept' => $detail['money_value_dept'] ?? null,
                'money_value_dept_exchange' => $detail['money_value_dept_exchange'] ?? null,
                'money_value_has' => $detail['money_value_has'] ?? null,
                'money_value_has_exchange' => $detail['money_value_has_exchange'] ?? null,
                'group_record' => $detail['group_record'] ?? 1,
                'exportable_id' => $detail['is_begin'] != 1 ? ($detail['exportable_id'] ?? null) : null,
                'exportable_code' => $detail['is_begin'] != 1 ? ($detail['exportable_code'] ?? null) : null,
                'exportable_type' => $detail['is_begin'] != 1 ? ($detail['exportable_type'] ?? null) : null,
                'contractable_id' => $detail['contractable_id'] ?? null,
                'contractable_type' => $contractable_type,
                'bank_id' => $detail['bank_id'] ?? null,
                'bank_code' => $detail['bank_code'] ?? null,
                'bank_name' => $detail['bank_name'] ?? null,
                'bank_account_number' => $detail['bank_account_number'] ?? null,
                'cost_debt_id' => $detail['cost_debt_id'] ?? null,
                'work_id' => $detail['work_id'] ?? null,
                'note' => $detail['note'] ?? null,
                'is_begin' => $detail['is_begin'] ?? 0,
                'firm_warranty_confirm_code' => $detail['firm_warranty_confirm_code'] ?? null,
                'firm_warranty_confirm_id' => $detail['firm_warranty_confirm_id'] ?? null,
                'inventory_discrepancy_handling_import_code' => $detail['inventory_discrepancy_handling_import_code'] ?? null,
                'inventory_discrepancy_handling_import_id' => $detail['inventory_discrepancy_handling_import_id'] ?? null,
            ]);

            $total_amount += $detail['money_value_dept_exchange'] ?? 0;
        }
        $this->total_amount = $total_amount;
        $this->save();
    }

    public function syncAdjustedMoneyBillIncomeReport($details)
    {
        foreach ($details as $detail) {
            if (isset($detail['bill_income_report_detail_id']) && isset($detail['money_value_dept']) && $detail['money_value_dept'] > 0) {
                /** @var BillIncomeReportDetail $bill */
                $bill = BillIncomeReportDetail::query()->with(['parent'])
                ->where('id', $detail['bill_income_report_detail_id'])
                ->first();
                if ($bill) {
                    $exchange_rate = $bill->parent->exchange_rate;
                    $bill->money_adjusted = ($bill->money_adjusted ?? 0) + ($detail['money_value_dept_exchange'] / $exchange_rate);
                    $bill->money_adjusted_exchange = ($bill->money_adjusted_exchange ?? 0) + $detail['money_value_dept_exchange'];
                    $bill->save();
                }
            }
        }
    }

    /**
     * @return bool
     */
    public function canEdit()
    {
        if ($this->status == self::STATUS_CREATING && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        if ($this->status == self::STATUS_CREATING && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }

    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $now = Carbon::now();
        $prefix_code = $company_code . '.' . 'PKT' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, BillAdjustDept::class);
    }


    public function updateStatus($request)
    {
        $this->approved_id = auth()->user()->id;
        $this->date_accounting = $request->date_accounting;
        $this->save();
        BillAdjustDeptRequest::query()->where('id', $request->bill_adjust_dept_request_id)->update([
            'approved_id' => auth()->user()->id,
            'status' => BillAdjustDeptRequest::STATUS_APPROVED
        ]);
    }

    /**
     * Lưu chi tiết vào bảng account_detail
     */
    public function saveAccountsDetail()
    {
        foreach ($this->details->groupBy('group_record') as $group) {
            $max = 0;
            $record_max = null;
            foreach ($group as $detail) {
                if ($detail->money_value_dept > $max) {
                    $max = $detail->money_value_dept;
                    $record_max = $detail;
                }
                if ($detail->money_value_has > $max) {
                    $max = $detail->money_value_has;
                    $record_max = $detail;
                }
            }
            foreach ($group as $detail) {
                // lưu dư có theo tài khoản dư có của từng hợp đồng
                if ($detail->money_value_dept <= 0 && $detail->money_value_has <= 0) continue;
                $billable_id = null;
                $billable_type = null;
                if ($detail->exportable_type == ProductExportRequest::class) {
                    $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id', $detail->exportable_id)->first();
                    $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id', $warehouseExportRequest->id)->latest()->first();
                    $product_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->first();
                    $billable_id = $product_export->id;
                    $billable_type = ProductExport::class;
                }
                if ($detail->exportable_type == BorrowSellRequest::class) {
                    $borrow_sell_request = BorrowSellRequest::query()->where('id', $detail->exportable_id)->first();
                    $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id', $borrow_sell_request->id)->first();
                    $billable_id = $borrow_sell->id ?? null;
                    $billable_type = BorrowSell::class;
                }
                if ($detail->is_begin == 1) {
                    $declareDebtBegin = DeclareDebtBeginning::query()
                        ->where('account_id', 22)
                        ->where('deptable_id', $detail->contractable_id)->where('deptable_type', $detail->contractable_type)->first();
                    $billable_id = $declareDebtBegin->id ?? null;
                    $billable_type = DeclareDebtBeginning::class;
                }
                $account_detail = AccountDetail::create([
                    'account_id' => $detail->account_id,
                    'customer_id' => $detail->objectable_type == Customer::class ? $detail->objectable_id : null,
                    'supplier_id' => $detail->objectable_type == Supplier::class ? $detail->objectable_id : null,
                    'employee_id' => $detail->objectable_type == Employee::class ? $detail->objectable_id : null,
                    'contract_id' => $detail->contract_id,
                    'money_value' => $detail->money_value_dept ?: $detail->money_value_has,
                    'money_value_exchange' => $detail->money_value_dept_exchange ?: $detail->money_value_has_exchange,
                    'type' => $detail->money_value_dept ? 1 : 2,
                    'currency_id' => $this->type_money_id,
                    'exchange_rate' => $this->exchange_rate,
                    'invoiceable_id' => $this->id,
                    'invoiceable_type' => self::class,
                    'contractable_id' => $detail->contractable_id,
                    'contractable_type' => $detail->contractable_type,
                    'billable_id' => $billable_id ?? null,
                    'billable_type' => $billable_type ?? null,
                    'work_id' => $detail->work_id,
                    'cost_debt_id' => $detail->cost_debt_id,
                    'group' => $detail->group_record
                ]);
                if ($detail->id == $record_max->id) {
                    $account_ref = [];
                    foreach ($group as $item) {
                        if ($item->id != $record_max->id) {
                            if (!in_array($item->account_id, $account_ref)) {
                                $account_ref[] = $item->account_id;
                                AccountDetailRef::create([
                                    'account_detail_id' => $account_detail->id,
                                    'account_ref_id' => $item->account_id
                                ]);
                            }
                        }
                    }

                } else {
                    AccountDetailRef::create([
                        'account_detail_id' => $account_detail->id,
                        'account_ref_id' => $record_max->account_id
                    ]);
                }
            }

        }
    }

//    public function settlementCommissionMonth()
//    {
//        foreach ($this->details as $detail) {
//            if ($detail->money_value_has_exchange != 0 && $detail->account_id == 22) {
//                $account_1311 = AccountDetail::getDeptAccount(1311, $detail->customer_id, $detail->contractable_id, $detail->contractable_type);
//                if ($account_1311) {
//                    $dept_1311 = $account_1311->dept_1311 - $account_1311->has_1311;
//                    if ($dept_1311 == 0) {
//                        // lấy dư có 3524 của khách hàng theo hợp đồng
//                        $account_3524 = AccountDetail::query()
//                            ->select([
//                                DB::raw('SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as has_3524')
//                            ])
//                            ->where('customer_id', $detail->customer_id)
//                            ->where('contractable_id', $detail->contractable_id)->where('contractable_type', $detail->contractable_type)
//                            ->where('account_id', 148)
//                            ->groupBy('customer_id')->first();
//                        if ($account_3524 && $account_3524->has_3524 > 0) {
//                            // hach toan chuyen toai khoan 3524 -> 335
//                            // - 3524: 148  - 335: 117
//                            $accounts = [];
//                            AccountDetail::createDataSaveDept($accounts, 35241, $account_3524->has_3524, AccountDetail::TYPE_DEPT, [3351], [Customer::class => $detail->customer_id, 'work_id' => 4, 'group' => 1]);
//                            AccountDetail::createDataSaveDept($accounts, 3351, $account_3524->has_3524, AccountDetail::TYPE_HAS, [35241], [Customer::class => $detail->customer_id, 'work_id' => 4, 'group' => 1]);
//                            AccountDetail::saveAccountDetail($accounts, $this->id, BillAdjustDept::class, $detail->contractable_id, $detail->contractable_type);
//                        }
//                    }
//                }
//
//            }
//        }
//    }



    /** in phiếu công nợ */
    public function getPrintDataAttribute()
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['MA_PHIEU'] = $this->code;
        $result['MA_PHIEU_YEU_CAU_DIEU_CHINH'] = $this->bill_adjust_dept_request_code ?? '';
        $result['NGUOI_TAO'] = $this->employee_create->fullname;
        $result['LOAI_TIEN'] = $this->currency->name;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['DIEN_GIAI'] = $this->note ?? '';

        $result['NGAY'] = Carbon::createFromFormat('d/m/Y', $this->created_at)->format('d');
        $result['THANG'] = Carbon::createFromFormat('d/m/Y', $this->created_at)->format('m');
        $result['NAM'] = Carbon::createFromFormat('d/m/Y', $this->created_at)->format('Y');

        if ($this->type_money_id != 1) {
            $exchangeRate = $this->currency ?
                number_format($this->currency->exchange_rate) : 0;
            $result['CHI_TIET'] = $this->bill_adjust_dept_with_exchange_rate_table;
            $result['TY_GIA'] = '<p><b><i>- Tỷ giá ngoại tệ: ' . $exchangeRate . '</i></b> <br><br></p>';
        } else {
            $result['CHI_TIET'] = $this->bill_adjust_dept_table;
        }

        return $result;
    }

    public function getExcelDataAttribute()
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['MA_PHIEU'] = $this->code;
        $result['MA_PHIEU_YEU_CAU_DIEU_CHINH'] = $this->bill_adjust_dept_request_code ?? '';
        $result['NGUOI_TAO'] = $this->employee_create->fullname;
        $result['LOAI_TIEN'] = $this->currency->name;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['DIEN_GIAI'] = $this->note ?? '';


        $result['NGAY'] = Carbon::parse($this->created_at)->format('d');
        $result['THANG'] = Carbon::parse($this->created_at)->format('m');
        $result['NAM'] = Carbon::parse($this->created_at)->format('Y');

        if ($this->type_money_id != 1) {
            $exchangeRate = $this->currency ?
                number_format($this->currency->exchange_rate) : 0;
            $result['CHI_TIET'] = $this->excel_bill_adjust_dept_with_exchange_rate_table;
            $result['TY_GIA'] = '<p><b><i>- Tỷ giá ngoại tệ: ' . $exchangeRate . '</i></b> <br><br></p>';
        } else {
            $result['CHI_TIET'] = $this->excel_bill_adjust_dept_table;
        }

        return $result;
    }

    public function getBillAdjustDeptWithExchangeRateTableAttribute()
    {
        $data = '';
        $items = $this->details;

        $totalMoneyDeft = 0;
        $totalMoneyDeftExchange = 0;

        $totalMoneyHas = 0;
        $totalMoneyHasExchange = 0;

        foreach ($items->groupBy('group_record')->flatten(1) as $index => $item) {

            $account = $item->account->identify_number . '-' . $item->account->name;

            $customer = $item->customer_code;
            $contract = $item->contract_code;

            $moneyDept = $item->type == 2 ? '' : number_format($item->money_value);
            $moneyDeptExchange = $item->type == 2 ? '' : number_format($item->money_value_exchange);

            $moneyHas = $item->type == 2 ? number_format($item->money_value) : '';
            $moneyHasExchange = $item->type == 2 ? number_format($item->money_value_exchange) : '';

            $totalMoneyDeft = $item->type == 1 ? $totalMoneyDeft + $item->money_value : $totalMoneyDeft;
            $totalMoneyDeftExchange = $item->type == 1 ? $totalMoneyDeftExchange + $item->money_value_exchange : $totalMoneyDeftExchange;

            $totalMoneyHas = $item->type == 2 ? $totalMoneyHas + $item->money_value : $totalMoneyHas;
            $totalMoneyHasExchange = $item->type == 2 ? $totalMoneyHasExchange + $item->money_value_exchange : $totalMoneyHasExchange;

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center;">' . ($index + 1) . '</td>';
            $data = $data . '<td style="vertical-align: top;">' . $account . '</td>';
            $data = $data . '<td style="vertical-align: top;">' . $customer . '</td>';
            $data = $data . '<td style="vertical-align: top;">' . $item->customer->fullname . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: right ">' . ($moneyDept) . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: right ">' . ($moneyDeptExchange) . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: right ">' . ($moneyHas) . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: right">' . ($moneyHasExchange) . '</td>';
            $data = $data . '<td style="vertical-align: top;"></td>';
            $data = $data . '<td style="vertical-align: top;">' . $contract . '</td>';
            $data = $data . '<td style="vertical-align: top; ">' . $item->contract_created_by . '</td>';
            $data = $data . '</tr>';


        }

        $result = '<table style="width: 100%;" border="1">
            <thead>
                <tr>
                    <td style="text-align: center;" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; " rowspan="2"><b>Tài khoản</b></td>
                    <td style="text-align: center; " rowspan="2"><b>Mã khách</b></td>
                    <td style="text-align: center; " rowspan="2"><b>Tên khách</b></td>
                    <td style="text-align: center; " colspan="2"><b>Phát sinh nợ</b></td>
                    <td style="text-align: center; " colspan="2"><b>Phát sinh có</b></td>
                    <td style="text-align: center; " rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; " rowspan="2"><b>Đơn hàng/ Hợp đồng</b></td>
                    <td style="text-align: center; " rowspan="2"><b>NVKD</b></td>
                </tr>

                <tr>
                   <td style="text-align: center">' . $this->currency->name . '</td>
                  <td style="text-align: center">VND</td>
                    <td style="text-align: center">' . $this->currency->name . '</td>
                  <td style="text-align: center">VND</td>
                </tr>


            </thead>
            <tbody>'
            . $data .
            '
           <tr>
           <td colspan="4" style="text-align: center; font-weight: bold">Tổng</td>
           <td style="text-align: right; font-weight: bold">' . number_format($totalMoneyDeft) . '</td>
           <td style="text-align: right; font-weight: bold">' . number_format($totalMoneyDeftExchange) . '</td>
            <td style="text-align: right; font-weight: bold">' . number_format($totalMoneyHas) . '</td>
           <td style="text-align: right; font-weight: bold">' . number_format($totalMoneyHasExchange) . '</td>
           <td colspan="3"></td>

           </tr>
            </tbody>

        </table>';

        return $result;
    }

    public function getBillAdjustDeptTableAttribute()
    {
        $data = '';
        $items = $this->details;

        $totalMoneyDeft = 0;
        $totalMoneyHas = 0;

        foreach ($items->groupBy('group_record')->flatten(1) as $index => $item) {
            $account = $item->account->identify_number . '-' . $item->account->name;

            $customer = $item->customer_code;
            $contract = $item->contract_code;

            $moneyDept = $item->type == 2 ? '' : number_format($item->money_value_exchange);
            $moneyHas = $item->type == 2 ? number_format($item->money_value_exchange) : '';

            $totalMoneyDeft = $item->type == 1 ? $totalMoneyDeft + $item->money_value_exchange : $totalMoneyDeft;
            $totalMoneyHas = $item->type == 2 ? $totalMoneyHas + $item->money_value_exchange : $totalMoneyHas;

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $account . '</td>';
            $data = $data . '<td style="vertical-align: top">' . $customer . '</td>';
            $data = $data . '<td style="vertical-align: top">' . $item->customer->fullname . '</td>';
            $data = $data . '<td style="vertical-align: top ;text-align: right">' . ($moneyDept) . '</td>';
            $data = $data . '<td style="vertical-align: top;  text-align: right">' . ($moneyHas) . '</td>';
            $data = $data . '<td style="vertical-align: top"></td>';
            $data = $data . '<td style="vertical-align: top">' . $contract . '</td>';
            $data = $data . '<td style="vertical-align: top">' . $item->contract_created_by . '</td>';
            $data = $data . '</tr>';

        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Tài khoản</b></td>
                    <td style="text-align: center" rowspan="2"><b>Mã khách</b></td>
                    <td style="text-align: center" rowspan="2"><b>Tên khách</b></td>
                    <td style="text-align: center" colspan="1"><b>Phát sinh nợ</b></td>
                    <td style="text-align: center" colspan="1"><b>Phát sinh có</b></td>
                    <td style="text-align: center" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center" rowspan="2"><b>Đơn hàng/ Hợp đồng</b></td>
                    <td style="text-align: center" rowspan="2"><b>NVKD</b></td>
                </tr>

                <tr>
                  <td style="text-align: center">VND</td>
                  <td style="text-align: center">VND</td>
                </tr>


            </thead>
            <tbody>'
            . $data .
            '
            <tr>
           <td colspan="4" style="text-align: center; font-weight: bold">Tổng</td>
           <td style="text-align: right; font-weight: bold">' . number_format($totalMoneyDeft) . '</td>
            <td style="text-align: right; font-weight: bold">' . number_format($totalMoneyHas) . '</td>
           <td colspan="3"></td>
           </tr>
            </tbody>
        </table>';

        return $result;
    }

    public function getExcelBillAdjustDeptTableAttribute()
    {
        $data = '';
        $items = $this->details;

        $totalMoneyDeft = 0;
        $totalMoneyHas = 0;

        foreach ($items->groupBy('group_record')->flatten(1) as $index => $item) {
            $account = $item->account->identify_number . '-' . $item->account->name;

            $customer = $item->customer_code;
            $contract = $item->contract_code;

            $moneyDept = $item->type == 2 ? '' : number_format($item->money_value_exchange);
            $moneyHas = $item->type == 2 ? number_format($item->money_value_exchange) : '';

            $totalMoneyDeft = $item->type == 1 ? $totalMoneyDeft + $item->money_value_exchange : $totalMoneyDeft;
            $totalMoneyHas = $item->type == 2 ? $totalMoneyHas + $item->money_value_exchange : $totalMoneyHas;

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center;  border: 1px solid black; width: 10px">' . ($index + 1) . '</td>';
            $data = $data . '<td style="text-align: center;  border: 1px solid black; width: 20px">' . $account . '</td>';
            $data = $data . '<td style="vertical-align: top;  border: 1px solid black; width: 48px">' . $customer . '</td>';
            $data = $data . '<td style="vertical-align: top;  border: 1px solid black; width: 48px">' . $item->customer->fullname . '</td>';
            $data = $data . '<td style="vertical-align: top;  border: 1px solid black; width: 15px; text-align: right">' . ($moneyDept) . '</td>';
            $data = $data . '<td style="vertical-align: top;  border: 1px solid black; width: 15px; text-align: right">' . ($moneyHas) . '</td>';
            $data = $data . '<td style="vertical-align: top;  border: 1px solid black; width: 38px"></td>';
            $data = $data . '<td style="vertical-align: top;  border: 1px solid black; width: 48px">' . $contract . '</td>';
            $data = $data . '<td style="vertical-align: top;  border: 1px solid black; width: 38px">' . $item->contract_created_by . '</td>';
            $data = $data . '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center;  border: 1px solid black" rowspan="2"><b>Tài khoản</b></td>
                    <td style="text-align: center;  border: 1px solid black" rowspan="2"><b>Mã khách</b></td>
                    <td style="text-align: center;  border: 1px solid black" rowspan="2"><b>Tên khách</b></td>
                    <td style="text-align: center;  border: 1px solid black" colspan="1"><b>Phát sinh nợ</b></td>
                    <td style="text-align: center;  border: 1px solid black" colspan="1"><b>Phát sinh có</b></td>
                    <td style="text-align: center;  border: 1px solid black" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center;  border: 1px solid black" rowspan="2"><b>Đơn hàng/ Hợp đồng</b></td>
                    <td style="text-align: center;  border: 1px solid black" rowspan="2"><b>NVKD</b></td>
                </tr>

                <tr>
                  <td style="text-align: center">VND</td>
                  <td style="text-align: center">VND</td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '
            <tr>
           <td colspan="4" style="text-align: center; font-weight: bold; border: 1px solid black">Tổng</td>
           <td style="text-align: right; font-weight: bold; border: 1px solid black">' . number_format($totalMoneyDeft) . '</td>
            <td style="text-align: right; font-weight: bold; border: 1px solid black">' . number_format($totalMoneyHas) . '</td>
           <td colspan="3"></td>
           </tr>
            </tbody>
        </table>';

        return $result;
    }

    public function getExcelBillAdjustDeptWithExchangeRateTableAttribute()
    {
        $data = '';
        $items = $this->details;

        $totalMoneyDeft = 0;
        $totalMoneyDeftExchange = 0;

        $totalMoneyHas = 0;
        $totalMoneyHasExchange = 0;

        foreach ($items->groupBy('group_record')->flatten(1) as $index => $item) {
            $account = $item->account->identify_number . '-' . $item->account->name;

            $customer = $item->customer_code;
            $contract = $item->contract_code;

            $moneyDept = $item->type == 2 ? '' : number_format($item->money_value);
            $moneyDeptExchange = $item->type == 2 ? '' : number_format($item->money_value_exchange);

            $moneyHas = $item->type == 2 ? number_format($item->money_value) : '';
            $moneyHasExchange = $item->type == 2 ? number_format($item->money_value_exchange) : '';

            $totalMoneyDeft = $item->type == 1 ? $totalMoneyDeft + $item->money_value : $totalMoneyDeft;
            $totalMoneyDeftExchange = $item->type == 1 ? $totalMoneyDeftExchange + $item->money_value_exchange : $totalMoneyDeftExchange;

            $totalMoneyHas = $item->type == 2 ? $totalMoneyHas + $item->money_value : $totalMoneyHas;
            $totalMoneyHasExchange = $item->type == 2 ? $totalMoneyHasExchange + $item->money_value_exchange : $totalMoneyHasExchange;

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center; border: 1px solid black; width: 10px">' . ($index + 1) . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black; width: 20px">' . $account . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black; width: 48px">' . $customer . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black;  width: 48px">' . $item->customer->fullname . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black;  width: 15px; text-align: right">' . ($moneyDept) . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black;  width: 15px;  text-align: right">' . ($moneyDeptExchange) . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black;  width: 15px;  text-align: right">' . ($moneyHas) . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black;  width: 15px;  text-align: right">' . ($moneyHasExchange) . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black;  width: 38px"></td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black;  width: 48px">' . $contract . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black;  width: 38px">' . $item->contract_created_by . '</td>';
            $data = $data . '</tr>';

        }

        $result = '<table style="width: 100%;" border="1">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Tài khoản</b></td>
                    <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Mã khách</b></td>
                    <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Tên khách</b></td>
                    <td style="text-align: center; border: 1px solid black" colspan="2"><b>Phát sinh nợ</b></td>
                    <td style="text-align: center; border: 1px solid black" colspan="2"><b>Phát sinh có</b></td>
                    <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Đơn hàng/ Hợp đồng</b></td>
                    <td style="text-align: center; border: 1px solid black" rowspan="2"><b>NVKD</b></td>
                </tr>

                <tr>
                   <td style="text-align: center">' . $this->currency->name . '</td>
                  <td style="text-align: center">VND</td>
                    <td style="text-align: center">' . $this->currency->name . '</td>
                  <td style="text-align: center">VND</td>
                </tr>


            </thead>
            <tbody>'
            . $data .
            '
            <tr>
           <td colspan="4" style="text-align: center; font-weight: bold; border: 1px solid black">Tổng</td>
           <td style="text-align: right; font-weight: bold; border: 1px solid black">' . number_format($totalMoneyDeft) . '</td>
           <td style="text-align: right; font-weight: bold; border: 1px solid black">' . number_format($totalMoneyDeftExchange) . '</td>
           <td style="text-align: right; font-weight: bold; border: 1px solid black">' . number_format($totalMoneyHas) . '</td>
           <td style="text-align: right; font-weight: bold; border: 1px solid black">' . number_format($totalMoneyHasExchange) . '</td>
           <td colspan="3"></td>

           </tr>
            </tbody>
        </table>';

        return $result;
    }


    /**
     * @param $request
     * @return void
     */
    public function processApproved($request)
    {
        $this->syncAdjustedMoneyBillIncomeReport($request->details);
        $this->updateStatus($request);
        $this->saveAccountsDetail();
//        $this->settlementCommissionMonth();

        if ($this->monthly_commission_accounting_request_id) {
            $this->monthly_commission_accounting_request->processAccounting($this->details);
        }

        if ($this->addition_accounting_request_id) {
            $add = AdditionAccountingRequest::query()->find($this->addition_accounting_request_id);
            $add->status = AdditionAccountingRequest::DA_DUYET;
            $add->approver_id = auth()->user()->id;
            $add->approver_time = Carbon::now();
            $add->save();

            $url = route("additionAccountingRequest.show", $add->id, false);
            $content =  Auth::user()->fullname." đã duyệt phiếu yêu cầu hạch toán bổ sung: <b>$add->code</b>";
            NotificationHelper::sendNotify($add->created_by, $url, $content, Auth::user()->id);
        }
    }
}
