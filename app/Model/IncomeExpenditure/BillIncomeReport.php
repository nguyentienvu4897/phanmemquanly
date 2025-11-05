<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\Bank;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Sale\Customer;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductImportRequest;
use Carbon\Carbon;

/**
 * @property int $id
 * @property string $code
 * @property int $type
 * @property string $reason
 * @property int $created_by
 * @property int $type_money_id
 * @property int $updated_by
 * @property int $status
 * @property float $exchange_rate
 * @property string $date_accounting
 * @property int $account_dept
 * @property int $approved_id
 * @property string $note
 *
 * @property-read Customer $customer
 */
class BillIncomeReport extends BaseModel
{
    protected $fillable = [
        'code',
        'type',
        'created_by',
        'type_money_id',
        'updated_by',
        'status',
        'exchange_rate',
        'date_accounting',
        'approved_id',
        'account_dept',
        'company_id',
        'department_id',
        'part_id',
        'bank_id',
        'account_number',
        'bank_branch_id',
        'bank_branch',
        'note',
        'sum_money',
        'sum_money_exchange'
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
    const STATUS_CREATED = 2;

    const TYPE = [
        1 => 'Thu bán hàng',
        2 => 'Thu nhà cung cấp',
        3 => 'Thu khác'
    ];

    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_CREATED,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],

    ];

    public function details()
    {
        return $this->hasMany(BillIncomeReportDetail::class, 'parent_id', 'id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('bill_income_report.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public static function searchByFilter($request)
    {
        $query = BillIncomeReport::query()->with(['employee_create.info.department', 'details.customer']);

        $user = auth()->user();

        if ($request->_type == 'all') {
            if (auth()->user()->can('Xem tất cả phiếu báo có của tổng công ty')) {
            } elseif (auth()->user()->can('Xem tất cả phiếu báo có của công ty')) {
                $query->where('company_id', $user->info->company_id);
            } else {
                $query->where('created_by', auth()->user()->id);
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

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->company) {
            $query->where('company_id', $request->company);
        }

        if ($request->department) {
            $query->where('department_id', $request->department);
        }

        if ($request->code) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->bank_id) {
            $query->where('bank_id', $request->bank_id);
        }

        if ($request->account_number) {
            $query->where('account_number', $request->account_number);
        }

        if ($request->note) {
            $query->where('note', 'like', "%$request->note%");
        }


        if ($request->customer_name) {
            $query->whereHas('details.customer', function ($sql) use ($request) {
                $sql->whereRaw("CONCAT(code, ' - ' ,fullname) like ?", ["%$request->customer_name%"]);
            });
        }

        if ($request->date_accounting_from) {
            $date_accounting = Carbon::createFromFormat('d/m/Y', $request->date_accounting_from)->format('Y-m-d');
            $query->where('date_accounting', '>=', $date_accounting);
        }

        if ($request->date_accounting_to) {
            $date_accounting = Carbon::createFromFormat('d/m/Y', $request->date_accounting_to)->format('Y-m-d');
            $query->where('date_accounting', '<=', $date_accounting);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }


        return $query->get();
    }

    /**
     * @param $value
     */
    public function setDateAccountingAttribute($value) {
        $this->attributes['date_accounting'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    /**
     * @param $value
     * @return string
     */
    public function getDateAccountingAttribute($value) {
        return Carbon::parse($value)->format('d/m/Y');
    }

//    public function getTotalAmountAttribute() {
//        $result = 0;
//        foreach($this->details as $detail) {
//            $result += $detail->money;
//        }
//        return $result;
//    }
//
//    public function getTotalAmountExchangeAttribute() {
//        $result = 0;
//        foreach($this->details as $detail) {
//            $result += $detail->money_exchange;
//        }
//        return $result;
//    }

    public function getTotalAmountAdjustedExchangeAttribute() {
        $result = 0;
        foreach($this->details as $detail) {
            $result += $detail->money_adjusted_exchange;
        }
        return $result;
    }


    public static function getDataForEdit($id)
    {
        /** @var BillIncomeReport $data */
        $data = BillIncomeReport::query()->where('id', $id)->with([
            'details',
            'details.objectable',
            'details.customer',
            'details.supplier',
            'employee_create.info'
        ])->first();

        $data->created_by_name = $data->employee_create->fullname;
        $data->department_name = $data->employee_create->info->department->name;
        $details = $data->details;
        foreach($details as $detail) {
            $detail->customer_code = $detail->customer->code ?? null;
            $detail->customer_name = $detail->customer->fullname ?? null;
            $detail->supplier_code = $detail->supplier->code ?? null;
            $detail->supplier_name = $detail->supplier->fullname ?? null;
            $detail->object_code = $detail->objectable->code ?? null;
            $detail->object_id = $detail->objectable->id ?? null;
            $detail->object_type = $detail->objectable_type;
            $detail->contract_created_by = $detail->objectable->employee_create->info->fullname ?? '';
            $detail->is_rule_contract = $detail->objectable_type == Contract::class && $detail->objectable->type == 3;
            if ($detail->objectable_type == Contract::class && $detail->objectable->type == 3 && $detail->objectable) {
                $data_debt_begin = AccountDetail::getDeclareDebtBegin($detail->objectable) ?? null;
                if ($data_debt_begin) {
                    $debt_begin = floatval($data_debt_begin->dept_1311) - floatval($data_debt_begin->has_1311);
                }
                $detail->debt_begin = $debt_begin ?? 0;
            }
            $detail->is_begin = (bool)$detail->is_begin;
            if ($detail->objectable_type == ProductExport::class) {
                $contract_created_by = '';
                $product_import_request = $detail->objectable->product_export_request->product_import_request;
                if ($product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC) {
                    $contract_created_by = $product_import_request->product_arrived_notify->inland_contract->employee_create->info->fullname;
                } else if ($product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC_MOI) {
                    $contract_created_by = $product_import_request->inland_product_arrived_notify->contract->employee_create->info->fullname;
                }
                $detail->contract_created_by = $contract_created_by ?? '';
            }
        }

        return $data;
    }

    public function syncDetails($details)
    {
        BillIncomeReportDetail::query()->where('parent_id', $this->id)->delete();
        $sum_money = 0;
        $sum_money_exchange = 0;
        foreach($details as $detail) {
            $sum_money += $detail['money'];
            $sum_money_exchange += $detail['money_exchange'];
            BillIncomeReportDetail::create([
                'parent_id' => $this->id,
                'account_has' => $detail['account_has'],
                'customer_id' => $detail['customer_id'] ?? null,
                'supplier_id' => $detail['supplier_id'] ?? null,
                'objectable_id' => $detail['object_id'] ?? null,
                'objectable_type' => $detail['object_type'] ?? null,
                'object_code' => $detail['object_code'] ?? null,
                'note' => $detail['note'],
                'money' => $detail['money'],
                'money_exchange' => $detail['money_exchange'],
                'export_requestable_id' => $detail['is_begin'] != 1 ? ($detail['export_requestable_id'] ?? null) : null,
                'export_requestable_code' => $detail['is_begin'] != 1 ? ($detail['export_requestable_code'] ?? null) : null,
                'export_requestable_type' => $detail['is_begin'] != 1 ? ($detail['export_requestable_type'] ?? null) : null,
                'is_begin' => $detail['is_begin'],
                'sum_money' => $sum_money,
                'sum_money_exchange' => $sum_money_exchange
            ]);
        }
        BillIncomeReport::query()->where('id', $this->id)->update([
            'sum_money' => $sum_money,
            'sum_money_exchange' => $sum_money_exchange
        ]);
    }

    /**
     * Lưu chi tiết vào bảng account_detail
     */
    public function saveAccountsDetail($created_at = null)
    {
        $total_money = 0;
        $total_money_exchange = 0;

        foreach($this->details as $detail) {
            if ($detail->money <= 0 && $detail->money_exchange <= 0) continue;
            $total_money += $detail->money;
            $total_money_exchange += $detail->money_exchange;
            $dataInsert = [
                'account_id' => $detail->account_has,
                'customer_id' => $detail->customer_id ?? null,
                'supplier_id' => $detail->supplier_id ?? null,
                'contract_id' => $detail->objectable_id,
                'money_value' => $detail->money,
                'money_value_exchange' => $detail->money_exchange,
                'type' => AccountDetail::TYPE_HAS,
                'currency_id' => $this->type_money_id,
                'exchange_rate' => $this->exchange_rate,
                'invoiceable_id' => $this->id,
                'invoiceable_type' => self::class,
                'contractable_id' => $detail->objectable_id,
                'contractable_type' => $detail->objectable_type,
                'created_at' => $created_at ?? Carbon::now(),
                'updated_at' => $created_at ?? Carbon::now()
            ];

            if ($detail->objectable_type == ProductExport::class) {
                $contractable_type = '';
                $contractable_id = '';
                $product_import_request = $detail->objectable->product_export_request->product_import_request;
                if ($product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC) {
                    $contractable_id = $product_import_request->product_arrived_notify->inland_contract->id;
                    $contractable_type = InlandBuyContract::class;
                } else if ($product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC_MOI) {
                    $contractable_id = $product_import_request->inland_product_arrived_notify->contract->id;
                    $contractable_type = InlandBuyContract2::class;
                }
                $dataInsert['contractable_id'] = $contractable_id;
                $dataInsert['contractable_type'] = $contractable_type;
                $dataInsert['billable_id'] = $detail->objectable_id;
                $dataInsert['billable_type'] = $detail->objectable_type;
            }

            if ($detail->export_requestable_type == ProductExportRequest::class) {
                $product_export = ProductExport::query()->where('product_export_request_id', $detail->export_requestable_id)->firstOrFail();
                if ($product_export) {
                    $dataInsert['billable_id'] = $product_export->id;
                    $dataInsert['billable_type'] = ProductExport::class;
                }
            } else if ($detail->export_requestable_type == BorrowSellRequest::class) {
                $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id', $detail->export_requestable_id)->firstOrFail();
                if ($borrow_sell) {
                    $dataInsert['billable_id'] = $borrow_sell->id;
                    $dataInsert['billable_type'] = BorrowSell::class;
                }
            }

            if ($detail->is_begin == 1) {
                $declareDebtBegin = DeclareDebtBeginning::query()
                    ->where('account_id', 22)
                    ->where('deptable_id', $dataInsert['contractable_id'])->where('deptable_type', $dataInsert['contractable_type'])->first();
                $dataInsert['billable_id'] = $declareDebtBegin->id ?? null;
                $dataInsert['billable_type'] = DeclareDebtBeginning::class;
            }

            $account_detail_has = AccountDetail::create($dataInsert);
            AccountDetailRef::create([
                'account_detail_id' => $account_detail_has->id,
                'account_ref_id' => $this->account_dept
            ]);
        }
        if ($total_money > 0) {
            $account_detail_dept = AccountDetail::create([
                'account_id' => $this->account_dept,
                'money_value' => $total_money,
                'money_value_exchange' => $total_money_exchange,
                'type' => AccountDetail::TYPE_DEPT,
                'currency_id' => $this->type_money_id,
                'exchange_rate' => $this->exchange_rate,
                'invoiceable_id' => $this->id,
                'invoiceable_type' => self::class,
                'created_at' => $created_at ?? Carbon::now(),
                'updated_at' => $created_at ?? Carbon::now()
            ]);
            $account_ref = [];
            foreach($this->details as $detail) {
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
     * @return string
     */
    public static function generateCode()
    {
        /** @var BillIncomeReport $bill_income_report */
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $now = Carbon::now();
        $prefix_code = $company_code. '.' . 'PBC' .$now->format('my'). '.';
        return  autoGenerateCode(5, $prefix_code, BillIncomeReport::class);
    }

    public function canEdit()
    {
        if ($this->status == self::STATUS_CREATING && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }

    public function canDelete()
    {
        if ($this->status == self::STATUS_CREATING && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }






}
