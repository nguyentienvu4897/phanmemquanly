<?php

namespace App\Model\Accounting;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\Currency;
use App\Model\Common\Department;
use App\Model\Common\Part;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrSupportAccounting\WrSupportAccountingEmployee;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingEmployee;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractDepartment;
use App\Model\Sale\SettlementContractDetail;
use App\Model\Sale\SettlementContractEmployee;
use App\Model\Sale\SupportAccountingDepartment;
use App\Model\Sale\SupportAccountingEmployee;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Services\Bill\BillBonusBusinessService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 *
 *
 */
class BillBonusBusiness extends BaseModel
{
    protected $table = 'bill_bonus_business';

    // Các cột được phép điền dữ liệu
    protected $fillable = [
        'code',
        'type',
        'accounting_obj_id',
        'accounting_obj_name',
        'date_to',
        'accounting_date',
        'month_percent',
        'quarterly_percent',
        'month_work_id',
        'quarterly_work_id',
        'debt_account',
        'has_account',
        'cost_debt',
        'total_bonus',
        'status',
        'note',
        'employee_id',
        'department_settlement_id',
        'accounting_obj_type',
        'department_id',
        'company_id',
        'created_by',
        'updated_by',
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


    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_CREATED,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
    ];

    public const TYPE_OBJECTS = [
        1 => 'Nhân viên',
        2 => 'Lãnh đạo'
    ];

     /**
     * @return MorphMany
     */
    public function accounting()
    {
        return $this->morphMany(AccountDetail::class, 'invoiceable')
            ->orderBy('group')
            ->orderBy('id');
    }

    public static function getTypeObjects() {
        $result = [];
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name', 'employee_infos.code'])
            ->where('employees.status', 1)
            ->distinct()
            ->get();
        $department = Department::getForSelect();
        foreach($employees as $key => $e) {
            $name = $e->name;
            $result[] = [
                'id' => 'e' . $e->id,
                'name' => $e->code . ' - ' . $name
            ];
        }

        foreach($department as $key => $d) {
            $result[] = [
                'id' => 'd' . $d->id,
                'name' => $d->code . ' - ' . $d->name
            ];
        }
        return $result;
    }

    public function getDateToAttribute ($value) {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    public function getAccountingDateAttribute ($value) {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }


    // public function setDateFromAttribute ($value) {
    //     $this->attributes['date_from'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    // }

    // public function setDateToAttribute ($value) {
    //     $this->attributes['date_to'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    // }

    // public function setDateAccountingAttribute ($value) {
    //     $this->attributes['date_accounting'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    // }


    public function approvedBy()
    {
        return $this->belongsTo(Employee::class, 'approved_by', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id', 'id');
    }

    public function bill_contracts()
    {
        return $this->hasMany(BillBonusBusinessContract::class, 'parent_id');
    }


    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = BillBonusBusiness::query();
        $user = auth()->user();
        if ($user->hasPermissionTo('Xem phiếu tính thưởng kinh doanh theo tổng công ty')) {
        } else if ($user->hasPermissionTo('Xem phiếu tính thưởng kinh doanh theo công ty')) {
            $query->where('company_id', $user->info->company_id);
        } else {
            $query->where('created_by', $user->id);
        }

        if ($request->company) {
            $query->where('company_id', $request->company);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->code) {
            $query->where('code', 'like',  "%$request->code%");
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->to_date) {
            $to_date = Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
            $query->where('to_date', '<=', $to_date);
        }

        if ($request->accounting_obj_id) {
            if (strpos($request->accounting_obj_id, 'e') !== false) {
                $accounting_obj_id = str_replace('e', '', $request->accounting_obj_id);
                $query->where('accounting_obj_id',  $accounting_obj_id)
                    ->where('accounting_obj_type', 'e');
            }
            if (strpos($request->accounting_obj_id, 'd') !== false) {
                $accounting_obj_id = str_replace('d', '', $accounting_obj_id);
                $query->where('accounting_obj_id',  $accounting_obj_id)
                    ->where('accounting_obj_type', 'd');
            }
            $query->where('code', 'like',  "%$request->code%");
        }


        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query->get();
    }

    /**
     * @param $id
     * @return BillBonusBusiness
     */
    public static function getDataForEdit($id)
    {
        /** @var BillBonusBusiness $data */
        $data = BillBonusBusiness::query()->where('id', $id)->with([
            'bill_contracts',
            'employee_create.info'
        ])->firstOrFail();
        if ($data->type == 2) {
            $data->accounting_obj_id = $data->accounting_obj_type . $data->accounting_obj_id;
        }
        return $data;
    }

     /**
     * @param $id
     * @return BillBonusBusiness
     */
    public static function getDataForShow($id)
    {
        /** @var BillBonusBusiness $data */
        $data = BillBonusBusiness::query()->where('id', $id)->with([
            'accounting.account',
            'accounting.refs',
            'accounting.customer',
            'accounting.employee.info',
            'accounting.obj_department',
            'accounting.obj_part',
            'accounting.cost_debt',
            'accounting.work',
            'bill_contracts',
            'employee_create.info',
            'accounting.contractable',
        ])->firstOrFail();
        if ($data->type == 2) {
            $data->accounting_obj_id = $data->accounting_obj_type . $data->accounting_obj_id;
        }
        return $data;
    }

    public function syncContracts($request)
    {
        $bills = BillBonusBusinessContract::query()->where('parent_id', $this->id)->delete();
        $bill_contracts = json_decode($request->bill_contracts, true);
        foreach ($bill_contracts as $bill_contract) {
            // $obj_employee = Employee::query()->with('info')->find($bill_contract['employee_id']);
            // $info = $obj_employee->info;
            $data = $bill_contract;
            $bill = BillBonusBusinessContract::create(array_merge([
                'parent_id' => $this->id
            ], $data));
        }
    }

    public function saveAccounting($request)
    {
        $accountDebt = Account::query()->where('id', $request->debt_account)->first();
        $accountHas = Account::query()->where('id', $request->has_account)->first();
        $bill_contracts = json_decode($request->bill_contracts, true);
        foreach ($bill_contracts as $contract) {
            if ($request->type == 1) {
                if ($contract['month_bonus_number'] > 0) {
                    $accounts = [];
                    $object = [
                        'group' => 1,
                        CostDebt::class => $request->cost_debt ?? 0,
                        'contractable_id' => $contract['contract_id'],
                        Work::class => $request->month_work_id,
                        Employee::class => $this->accounting_obj_id,
                        Customer::class => $contract['customer_id'],
                    ];
                    if ($contract['contract_type'] == 'firm') {
                        $object['contractable_type'] = FirmContract::class;
                    } else {
                        $object['contractable_type'] = WrServiceContract::class;
                    }
                    AccountDetail::createDataSaveDept($accounts, $accountDebt->identify_number, $contract['month_bonus_number'], AccountDetail::TYPE_DEPT, [], $object);
                    AccountDetail::createDataSaveDept($accounts, $accountHas->identify_number, $contract['month_bonus_number'], AccountDetail::TYPE_HAS, [], $object);
                    AccountDetail::saveAccountDetail($accounts, $this->id, BillBonusBusiness::class);
                }
                if ($contract['quarterly_bonus_number'] > 0) {
                    $accounts = [];
                    $object = [
                        'group' => 1,
                        CostDebt::class => $request->cost_debt ?? 0,
                        'contractable_id' => $contract['contract_id'],
                        Work::class => $request->month_work_id,
                        Employee::class => $this->accounting_obj_id,
                        Customer::class => $contract['customer_id'],
                    ];
                    if ($contract['contract_type'] == 'firm') {
                        $object['contractable_type'] = FirmContract::class;
                    } else {
                        $object['contractable_type'] = WrServiceContract::class;
                    }
                    AccountDetail::createDataSaveDept($accounts, $accountDebt->identify_number, $contract['quarterly_bonus_number'], AccountDetail::TYPE_DEPT, [], $object);
                    AccountDetail::createDataSaveDept($accounts, $accountHas->identify_number, $contract['quarterly_bonus_number'], AccountDetail::TYPE_HAS, [], $object);
                    AccountDetail::saveAccountDetail($accounts, $this->id, BillBonusBusiness::class);
                }
            } else {
                if ($contract['month_bonus_number'] > 0) {
                    $accounts = [];
                    $object = [
                        'group' => 1,
                        CostDebt::class => $request->cost_debt ?? 0,
                        'contractable_id' => $contract['contract_id'],
                        Work::class => $request->month_work_id,
                        Customer::class => $contract['customer_id'],
                    ];
                    if ($contract['contract_type'] == 'firm') {
                        $object['contractable_type'] = FirmContract::class;
                    } else {
                        $object['contractable_type'] = WrServiceContract::class;
                    }
                    if ($this->accounting_obj_type == 'e') {
                        $object[Employee::class] =$this->accounting_obj_id;
                    } else if ($this->accounting_obj_type == 'd') {
                        $object[Department::class] =$this->accounting_obj_id;
                    }

                    AccountDetail::createDataSaveDept($accounts, $accountDebt->identify_number, $contract['month_bonus_number'], AccountDetail::TYPE_DEPT, [], $object);
                    AccountDetail::createDataSaveDept($accounts, $accountHas->identify_number, $contract['month_bonus_number'], AccountDetail::TYPE_HAS, [], $object);
                    AccountDetail::saveAccountDetail($accounts, $this->id, BillBonusBusiness::class);
                }
                if ($contract['quarterly_bonus_number'] > 0) {
                    $accounts = [];
                    $object = [
                        'group' => 1,
                        CostDebt::class => $request->cost_debt ?? 0,
                        'contractable_id' => $contract['contract_id'],
                        Work::class => $request->month_work_id,
                        Customer::class => $contract['customer_id'],
                    ];
                    if ($contract['contract_type'] == 'firm') {
                        $object['contractable_type'] = FirmContract::class;
                    } else {
                        $object['contractable_type'] = WrServiceContract::class;
                    }
                    if ($this->accounting_obj_type == 'e') {
                        $object[Employee::class] =$this->accounting_obj_id;
                    } else if ($this->accounting_obj_type == 'd') {
                        $object[Department::class] =$this->accounting_obj_id;
                    }

                    AccountDetail::createDataSaveDept($accounts, $accountDebt->identify_number, $contract['quarterly_bonus_number'], AccountDetail::TYPE_DEPT, [], $object);
                    AccountDetail::createDataSaveDept($accounts, $accountHas->identify_number, $contract['quarterly_bonus_number'], AccountDetail::TYPE_HAS, [], $object);
                    AccountDetail::saveAccountDetail($accounts, $this->id, BillBonusBusiness::class);
                }
            }
        }
    }

    public static function contractSettlementEmployee($request)
    {
        $firm = self::contractFirmSettlement($request);
        $wr = self::contractWrSettlement($request);
        return DB::table($firm->union($wr), 'result')->get();
    }

    public static function contractFirmSettlement($request)
    {
        if ($request->type == 1) {
            $bill = BillBonusBusiness::query()
                ->where('accounting_obj_id', $request->employee_id)
                ->orderBy('date_to', 'desc')
                ->first();
        } else if ($request->type == 2) {
            $bill = BillBonusBusiness::query()
                ->where('department_settlement_id', $request->department_settlement_id)
                ->orderBy('date_to', 'desc')
                ->first();
        }
        $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $objects = SettlementContract::query()
            ->from('settlement_contracts as sc')
            ->join('firm_contracts as firm', function ($join) {
                $join->on('firm.id', '=', 'sc.contractable_id');
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('settlement_contract_departments as scd', 'scd.firm_settlement_contract_detail_id', '=', 'fscd.id')
            //->leftJoin('firm_support_accounting as fsa', 'fsa.id', '=', 'fsad.firm_support_accounting_id')
            ->join('firm_support_accounting_departments as fsad', function ($join) {
                $join->on('fsad.contractable_id', '=', 'scd.contractable_id')
                ->where('fsad.contractable_type', FirmContract::class)
                ->where('fsad.is_main', false)
                ->on('fsad.department_id', '=', 'scd.department_id');
            })
            ->join('firm_support_accounting_employees as fsce', 'fsad.id', '=', 'fsce.firm_support_accounting_department_id')
            ->where('sc.contractable_type', FirmContract::class)
            ->where('sc.date_accounting', '<=', $date_to)
            ->where('sc.status', SettlementContract::DA_DUYET)
            ->select([
                    'sc.id',
                    'sc.customer_id',
                    'sc.customer_name',
                    'sc.customer_address',
                    'sc.contractable_id as contract_id', 
                    'sc.contractable_type',
                    'firm.code as contract_code',
                    'fsad.month_percent',
                    'fsad.after_commission_percent',
                    'fsce.employee_id',
                    'fsce.employee_name',
                    'fsce.employee_code',
                    DB::raw('fscd.commission_sale as settlement_number'),
                    DB::raw('"firm" as contract_type')
            ])
            ->groupBy(['sc.id', 'fsce.employee_id']);
        if ($request->employee_id) {
            $objects = $objects->where('fsce.employee_id', $request->employee_id);
        }
        if ($request->department_settlement_id) {
            $objects = $objects->where('fsad.department_id', $request->department_settlement_id);
        }
        if ($bill) {
            $date_from = $bill->date_to;
            $date_from = Carbon::createFromFormat('d/m/Y', $date_from)->format('Y-m-d');
            $objects = $objects->where('sc.date_accounting', '>', $date_from);
        }
        return $objects;
    }

    public static function contractWrSettlement($request)
    {
        if ($request->type == 1) {
            $bill = BillBonusBusiness::query()
                ->where('accounting_obj_id', $request->employee_id)
                ->orderBy('date_to', 'desc')
                ->first();
        } else if ($request->type == 2) {
            $bill = BillBonusBusiness::query()
                ->where('department_settlement_id', $request->department_settlement_id)
                ->orderBy('date_to', 'desc')
                ->first();
        }
        
        $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $objects = SettlementContract::query()
            ->from('settlement_contracts as sc')
            ->join('wr_service_contracts as wr', function ($join) {
                $join->on('wr.id', '=', 'sc.contractable_id');
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('settlement_contract_departments as scd', 'scd.wr_settlement_contract_detail_id', '=', 'fscd.id')
            //->leftJoin('firm_support_accounting as fsa', 'fsa.id', '=', 'fsad.firm_support_accounting_id')
            ->join('wr_support_accounting_departments as fsad', function ($join) {
                $join->on('fsad.contractable_id', '=', 'scd.contractable_id')
                ->where('fsad.contractable_type', WrServiceContract::class)
                ->where('fsad.is_main', false)
                ->on('fsad.department_id', '=', 'scd.department_id');
            })
            ->join('wr_support_accounting_employees as fsce', 'fsad.id', '=', 'fsce.wr_support_accounting_department_id')
            ->where('sc.contractable_type', WrServiceContract::class)
            ->where('sc.date_accounting', '<=', $date_to)
            ->where('sc.status', SettlementContract::DA_DUYET)
            ->select([
                    'sc.id',
                    'sc.customer_id',
                    'sc.customer_name',
                    'sc.customer_address',
                    'sc.contractable_id as contract_id',
                    'sc.contractable_type',
                    'wr.code as contract_code',
                    'fsad.month_percent',
                    'fsad.after_commission_percent',
                    'fsce.employee_id',
                    'fsce.employee_name',
                    'fsce.employee_code',
                    DB::raw('fscd.commission_sale as settlement_number'),
                    DB::raw('"wr" as contract_type')
            ])
            ->groupBy(['sc.id', 'fsce.employee_id']);
        if ($request->employee_id) {
            $objects = $objects->where('fsce.employee_id', $request->employee_id);
        }
        if ($request->department_settlement_id) {
            $objects = $objects->where('fsad.department_id', $request->department_settlement_id);
        }
        if ($bill) {
            $date_from = $bill->date_to;
            $date_from = Carbon::createFromFormat('d/m/Y', $date_from)->format('Y-m-d');
            $objects = $objects->where('sc.date_accounting', '>', $date_from);
        }
        return $objects;
    }

    public static function contractSettlementDepartment($request)
    {
        $firm = self::contractFirmSettlement($request);
        $wr = self::contractWrSettlement($request);
        return DB::table($firm->union($wr), 'result')->get();
    }

    public static function calculateSettlementLead_ ($request)
    {
        $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');

        $department = Department::query()->where('id', $request->department_id)->first();
        if (!$department->department_lead) {
            return [false, 'Chưa cấu hình trưởng phòng'];
        }

        $spa_employees = SupportAccountingEmployee::query()->with(['contractable.employee_create', 'employee.info'])
            ->select('id', 'contractable_id', 'contractable_type', 'support_accounting_department_id', 'employee_id', 'commission_sale_percent',
                DB::raw("CONCAT(contractable_id,'-',contractable_type,'-',employee_id) as key_group")
            )
            ->whereHas('support_accounting_department', function ($sql) use ($request) {
                $sql->where(function ($q) use ($request) {
                    $q->where('objectable_type', Department::class)->where('objectable_id', $request->department_id);
                })->orWhere(function ($q) use ($request) {
                    $q->where('objectable_type', Part::class)->where('department_id', $request->department_id);
                });
            })->groupBy('contractable_id', 'contractable_type', 'employee_id')->get()->keyBy('key_group');

        $ad_contracts = AccountDetail::getDataAdBonusByContract($request);
        $request->request_type = 'not_rule_contract';
        $ad_employees = AccountDetail::getDataAdBonusByContractEmployee($request, [], 'collection');

        $request->request_type = 'rule_contract';
        $ad_contract_invoices = AccountDetail::getDataAdBonusByInvoice($request);
        $ad_contract_bills = AccountDetail::getDataAdBonusByBill($request);

        $ad_employee_invoices = AccountDetail::getDataAdBonusByInvoiceEmployee($request, [], 'collection');
        $ad_employee_bills = AccountDetail::getDataAdBonusByBillEmployee($request, [], 'collection');

        // lấy phân trăm lũy tiến
        $bill_commission_settlement_employees = BillBonusBusinessEmployee::query()
            ->whereHas('bill_commission_settlement_quarter', function ($sql) use ($date_from, $date_to) {
                $sql->whereDate('date_from', $date_from)->whereDate('date_to', $date_to);
            })->get()->keyBy('employee_id');

        $settlements = [];

        $item_lead = [
            'employee_id' => $department->department_lead_id,
            'employee_name' => $department->department_lead->info->fullname,
            'employee_code' => $department->department_lead->info->code,
        ];
        $employees = [];
        foreach ($ad_employees as $ad_employee) {
            if ($department->department_lead_id == $ad_employee->employee_id) {
                continue;
            }
            $key_contract = $ad_employee->contractable_id.'-'.$ad_employee->contractable_type;
            $ad_contract = $ad_contracts[$key_contract] ?? [];
            $key_department = $key_contract.'-'.$department->department_lead_id;
            $ad_department = $ad_employees[$key_department] ?? [];

            $bill_commission_settlement_employee = $bill_commission_settlement_employees[$ad_employee->employee_id] ?? null;

            $key_employee = $key_contract.'-'.$ad_employee->employee_id;
            $spa_employee = $spa_employees[$key_employee] ?? null;
            if (!$spa_employee) {
                continue;
            }

            if (!$bill_commission_settlement_employee && ($ad_employee['commission_month'] + $ad_employee['commission_quarter']) > 0) {
                return [false, 'Không tìm thấy quyết toán quý nhân viên '. $ad_employee->obj_employee->info->fullname];
            }

            if (!isset($employees[$ad_employee->employee_id])) {
                $employees[$ad_employee->employee_id] = [
                    'employee_id' => $ad_employee->employee_id,
                    'employee_code' => $ad_employee->obj_employee->info->code,
                    'employee_name' => $ad_employee->obj_employee->info->fullname,
                    'progressive_approval_percent' => $bill_commission_settlement_employee->progressive_approval_percent ?? 0,
                    'contracts' => [],
                ];
            }

            $item_contract = [
                'contractable_id' => $ad_employee->contractable_id,
                'contractable_type' => $ad_employee->contractable_type,
                'code' => $ad_employee->contractable->code ?? null,
                'link' => $ad_employee->contractable->link ?? null,
                'actual_sale' => 0,
                'customer_id' => $ad_employee->contractable->customer->id ?? null,
                'customer_code' => $ad_employee->contractable->customer->code ?? null,
                'customer_name' => $ad_employee->contractable->customer->fullname ?? null,
                'diff_employee_amount' => ($ad_department['diff_employee'] ?? 0) * $spa_employee->commission_sale_percent / 100,
                'commission_month_contract' => ($ad_contract['commission_month'] ?? 0) * $spa_employee->commission_sale_percent / 100,
                'commission_quarter_contract' => ($ad_contract['commission_quarter'] ?? 0) * $spa_employee->commission_sale_percent / 100,
                'commission_month_employee' => ($ad_department['commission_month'] ?? 0) * $spa_employee->commission_sale_percent / 100,
                'commission_quarter_employee' => ($ad_department['commission_quarter'] ?? 0) * $spa_employee->commission_sale_percent / 100
            ];

            array_push($employees[$ad_employee->employee_id]['contracts'], $item_contract);
        }
        $invoices = [];
        foreach ($ad_employee_invoices as $ad_employee_invoice) {
            if ($department->department_lead_id == $ad_employee_invoice->employee_id) {
                continue;
            }
            $exportable = $ad_employee_invoice->invoiceable;
            $key_export = $ad_employee_invoice->contractable_id.'-'.$ad_employee_invoice->contractable_type.'-'.$exportable->id.'-'.get_class($exportable);
            $invoices[] = $key_export.'-'.$ad_employee_invoice->employee_id;
            $key_export_department = $key_export.'-'.$department->department_lead_id;
            $key_export_employee = $key_export.'-'.$ad_employee_invoice->employee_id;
            $ad_contract_invoice = $ad_contract_invoices[$key_export] ?? [];
            $ad_contract_bill = $ad_contract_bills[$key_export] ?? [];
            $ad_department_bill = $ad_employee_bills[$key_export_department] ?? [];
            $ad_department_invoice = $ad_employee_invoices[$key_export_department] ?? [];
            $ad_employee_bill = $ad_employee_bills[$key_export_employee] ?? [];

            $key_employee = $ad_employee_invoice->contractable_id.'-'.$ad_employee_invoice->contractable_type.'-'.$ad_employee_invoice->employee_id;
            $spa_employee = $spa_employees[$key_employee] ?? null;
            if (!$spa_employee) {
                continue;
            }

            // lấy phân trăm lũy tiến
            $bill_commission_settlement_employee = $bill_commission_settlement_employees[$ad_employee_invoice->employee_id] ?? null;

            if (!$bill_commission_settlement_employee && ($ad_employee_invoice['commission_month'] + $ad_employee_invoice['commission_quarter'] + $ad_employee_bill['commission_month'] + $ad_employee_bill['commission_quater']) > 0) {
                return [false, 'Không tìm thấy quyết toán quý nhân viên '. $ad_employee_invoice->obj_employee->info->fullname];
            }

            if (!isset($employees[$ad_employee_invoice->employee_id])) {
                $employees[$ad_employee_invoice->employee_id] = [
                    'employee_id' => $ad_employee_invoice->employee_id,
                    'employee_code' => $ad_employee_invoice->obj_employee->info->code,
                    'employee_name' => $ad_employee_invoice->obj_employee->info->fullname,
                    'progressive_approval_percent' => $bill_commission_settlement_employee->progressive_approval_percent ?? 0,
                    'contracts' => [],
                ];
            }
            $date_accounting = get_class($exportable) == ProductExport::class ? $exportable->approved_time : $exportable->created_at;
            $item_contract = [
                'contractable_id' => $ad_employee_invoice->contractable_id,
                'contractable_type' => $ad_employee_invoice->contractable_type,
                'code' => $ad_employee_invoice->contractable->code ?? null,
                'link' => $ad_employee_invoice->contractable->link ?? null,
                'actual_sale' => 0,
                'customer_id' => $ad_employee_invoice->contractable->customer->id ?? null,
                'customer_code' => $ad_employee_invoice->contractable->customer->code ?? null,
                'customer_name' => $ad_employee_invoice->contractable->customer->fullname ?? null,
                'exportable_id' => $exportable->id,
                'exportable_code' => $exportable->code,
                'exportable_type' => get_class($exportable),
                'exportable_link' => $exportable->link,
                'exportable_request_link' => $exportable->parent->link,
                'date_accounting' => $date_accounting,
                'diff_employee_amount' => ($ad_department_invoice['diff_employee'] ?? 0) + ($ad_department_bill['diff_employee'] ?? 0),
                'commission_month_contract' => ($ad_contract_invoice['commission_month'] ?? 0) + ($ad_contract_bill['commission_month'] ?? 0),
                'commission_quarter_contract' => ($ad_contract_invoice['commission_quarter'] ?? 0) + ($ad_contract_bill['commission_quarter'] ?? 0),
                'commission_month_employee' => ($ad_department_invoice['commission_month'] ?? 0) + ($ad_department_bill['commission_month'] ?? 0),
                'commission_quarter_employee' => ($ad_department_invoice['commission_quarter'] ?? 0) + ($ad_department_bill['commission_quarter'] ?? 0),
            ];

            $item_contract['diff_employee_amount'] = $item_contract['diff_employee_amount'] * $spa_employee->commission_sale_percent / 100;
            $item_contract['commission_month_contract'] = $item_contract['commission_month_contract'] * $spa_employee->commission_sale_percent / 100;
            $item_contract['commission_quarter_contract'] = $item_contract['commission_quarter_contract'] * $spa_employee->commission_sale_percent / 100;
            $item_contract['commission_month_employee'] = $item_contract['commission_month_employee'] * $spa_employee->commission_sale_percent / 100;
            $item_contract['commission_quarter_employee'] = $item_contract['commission_quarter_employee'] * $spa_employee->commission_sale_percent / 100;

            array_push($employees[$ad_employee_invoice->employee_id]['contracts'], $item_contract);
        }

        foreach ($ad_employee_bills as $ad_employee_bill) {
            if ($department->department_lead_id == $ad_employee_bill->employee_id) {
                continue;
            }
            $exportable = $ad_employee_bill->billable;
            $key_export = $ad_employee_bill->contractable_id.'-'.$ad_employee_bill->contractable_type.'-'.$exportable->id.'-'.get_class($exportable);
            $key_bill_employee = $key_export.'-'.$ad_employee_bill->employee_id;
            $key_export_department = $key_export.'-'.$department->department_lead_id;
            $ad_contract_bill = $ad_contract_bills[$key_export] ?? [];
            $ad_department_bill = $ad_employee_bills[$key_export_department] ?? [];
            if (in_array($key_bill_employee, $invoices)) {
                continue;
            }
            $key_employee = $ad_employee_bill->contractable_id.'-'.$ad_employee_bill->contractable_type.'-'.$ad_employee_bill->employee_id;
            $spa_employee = $spa_employees[$key_employee] ?? null;
            if (!$spa_employee) {
                continue;
            }

            // lấy phân trăm lũy tiến
            $bill_commission_settlement_employee = $bill_commission_settlement_employees[$ad_employee_bill->employee_id] ?? null;

            if (!$bill_commission_settlement_employee && ($ad_employee_bill['commission_month'] + $ad_employee_bill['commission_quarter']) > 0) {
                return [false, 'Không tìm thấy quyết toán quý nhân viên '. $ad_employee_bill->obj_employee->info->fullname];
            }

            if (!isset($employees[$ad_employee_bill->employee_id])) {
                $employees[$ad_employee_bill->employee_id] = [
                    'employee_id' => $ad_employee_bill->employee_id,
                    'employee_code' => $ad_employee_bill->obj_employee->info->code,
                    'employee_name' => $ad_employee_bill->obj_employee->info->fullname,
                    'progressive_approval_percent' => $bill_commission_settlement_employee->progressive_approval_percent ?? 0,
                    'contracts' => [],
                ];
            }
            $date_accounting = get_class($exportable) == ProductExport::class ? $exportable->approved_time : $exportable->created_at;
            $item_contract = [
                'contractable_id' => $ad_employee_bill->contractable_id,
                'contractable_type' => $ad_employee_bill->contractable_type,
                'code' => $ad_employee_bill->contractable->code ?? null,
                'link' => $ad_employee_bill->contractable->link ?? null,
                'actual_sale' => 0,
                'customer_id' => $ad_employee_bill->contractable->customer->id ?? null,
                'customer_code' => $ad_employee_bill->contractable->customer->code ?? null,
                'customer_name' => $ad_employee_bill->contractable->customer->fullname ?? null,
                'exportable_id' => $exportable->id,
                'exportable_code' => $exportable->code,
                'exportable_type' => get_class($exportable),
                'exportable_link' => $exportable->link,
                'exportable_request_link' => $exportable->parent->link,
                'date_accounting' => $date_accounting,
                'diff_employee_amount' => $ad_department_bill['diff_employee'] ?? 0,
                'commission_month_contract' => $ad_contract_bill['commission_month'] ?? 0,
                'commission_quarter_contract' => $ad_contract_bill['commission_quarter'] ?? 0,
                'commission_month_employee' => $ad_department_bill['commission_month'] ?? 0,
                'commission_quarter_employee' => $ad_department_bill['commission_quarter'] ?? 0,
            ];


            $item_contract['diff_employee_amount'] = $item_contract['diff_employee_amount'] * $spa_employee->commission_sale_percent / 100;
            $item_contract['commission_month_contract'] = $item_contract['commission_month_contract'] * $spa_employee->commission_sale_percent / 100;
            $item_contract['commission_quarter_contract'] = $item_contract['commission_quarter_contract'] * $spa_employee->commission_sale_percent / 100;
            $item_contract['commission_month_employee'] = $item_contract['commission_month_employee'] * $spa_employee->commission_sale_percent / 100;
            $item_contract['commission_quarter_employee'] = $item_contract['commission_quarter_employee'] * $spa_employee->commission_sale_percent / 100;

            array_push($employees[$ad_employee_bill->employee_id]['contracts'], $item_contract);

        }

        $item_lead['employee_create_contracts'] = array_values($employees);

        array_push($settlements, $item_lead);

        return [true, array_values($settlements)];

    }

    public static function calculateSettlementLead ($request)
    {
        $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $BillBonusBusinessService = new \App\Services\BillBonusBusiness\BillBonusBusinessService();
        $department = Department::query()->where('id', $request->department_id)->first();
        if (!$department->department_lead) {
            return [false, 'Chưa cấu hình trưởng phòng'];
        }

        $spa_firm_employees = FirmSupportAccountingEmployee::query()->with(['contractable.employee_create', 'employee.info'])
            ->select('id', 'contractable_id', 'contractable_type', 'firm_support_accounting_department_id', 'employee_id', 'commission_sale_percent',
                DB::raw("CONCAT(contractable_id,'-',contractable_type,'-',employee_id) as key_group")
            )
            ->whereHas('firm_support_accounting_department', function ($sql) use ($request) {
                $sql->where(function ($q) use ($request) {
                    $q->where('objectable_type', Department::class)->where('objectable_id', $request->department_id);
                })->orWhere(function ($q) use ($request) {
                    $q->where('objectable_type', Part::class)->where('department_id', $request->department_id);
                });
            })->groupBy('contractable_id', 'contractable_type', 'employee_id')->get()->keyBy('key_group');

        $spa_wr_employees = WrSupportAccountingEmployee::query()->with(['contractable.employee_create', 'employee.info'])
            ->select('id', 'contractable_id', 'contractable_type', 'wr_support_accounting_department_id', 'employee_id', 'commission_sale_percent',
                DB::raw("CONCAT(contractable_id,'-',contractable_type,'-',employee_id) as key_group")
            )
            ->whereHas('wr_support_accounting_department', function ($sql) use ($request) {
                $sql->where(function ($q) use ($request) {
                    $q->where('objectable_type', Department::class)->where('objectable_id', $request->department_id);
                })->orWhere(function ($q) use ($request) {
                    $q->where('objectable_type', Part::class)->where('department_id', $request->department_id);
                });
            })->groupBy('contractable_id', 'contractable_type', 'employee_id')->get()->keyBy('key_group');

        $spa_employees = $spa_firm_employees->toBase()->merge($spa_wr_employees);

        $ad_contracts = $BillBonusBusinessService->getDataAdBonusByContract($request);
        $ad_employees = $BillBonusBusinessService->getDataAdBonusByContractEmployee($request, [], 'collection');

        // lấy phân trăm lũy tiến
        $bill_commission_settlement_employees = BillBonusBusinessEmployee::query()
            ->whereHas('bill_commission_settlement_quarter', function ($sql) use ($date_from, $date_to) {
            $sql->whereDate('date_from', $date_from)->whereDate('date_to', $date_to);
        })->get()->keyBy('employee_id');

        $settlements = [];

        $item_lead = [
            'employee_id' => $department->department_lead_id,
            'employee_name' => $department->department_lead->info->fullname,
            'employee_code' => $department->department_lead->info->code,
        ];

        $employees = [];
        foreach ($ad_employees as $ad_employee) {
            if ($department->department_lead_id == $ad_employee->employee_id) {
                continue;
            }
            $key_contract = $ad_employee->contractable_id.'-'.$ad_employee->contractable_type;
            $ad_contract = $ad_contracts[$key_contract] ?? [];
            $key_department = $key_contract.'-'.$department->department_lead_id;
            $ad_department = $ad_employees[$key_department] ?? [];

            $bill_commission_settlement_employee = $bill_commission_settlement_employees[$ad_employee->employee_id] ?? null;

            $key_employee = $key_contract.'-'.$ad_employee->employee_id;
            $spa_employee = $spa_employees[$key_employee] ?? null;
            if (!$spa_employee) {
                continue;
            }

            if (!$bill_commission_settlement_employee && ($ad_employee['commission_month'] + $ad_employee['commission_quarter']) > 0) {
                return [false, 'Không tìm thấy quyết toán quý nhân viên '. $ad_employee->obj_employee->info->fullname];
            }

            if (!isset($employees[$ad_employee->employee_id])) {
                $employees[$ad_employee->employee_id] = [
                    'employee_id' => $ad_employee->employee_id,
                    'employee_code' => $ad_employee->obj_employee->info->code,
                    'employee_name' => $ad_employee->obj_employee->info->fullname,
                    'progressive_approval_percent' => $bill_commission_settlement_employee->progressive_approval_percent ?? 0,
                    'contracts' => [],
                ];
            }

            $item_contract = [
                'contractable_id' => $ad_employee->contractable_id,
                'contractable_type' => $ad_employee->contractable_type,
                'code' => $ad_employee->contractable->code ?? null,
                'link' => $ad_employee->contractable->link ?? null,
                'actual_sale' => 0,
                'customer_id' => $ad_employee->contractable->customer->id ?? null,
                'customer_code' => $ad_employee->contractable->customer->code ?? null,
                'customer_name' => $ad_employee->contractable->customer->fullname ?? null,
                'commission_cost' => ($ad_department['commission_cost'] ?? 0) * $spa_employee->commission_sale_percent / 100,
                'commission_month_contract' => ($ad_contract['commission_month'] ?? 0) * $spa_employee->commission_sale_percent / 100,
                'commission_quarter_contract' => ($ad_contract['commission_quarter'] ?? 0) * $spa_employee->commission_sale_percent / 100,
                'commission_month_employee' => ($ad_department['commission_month'] ?? 0) * $spa_employee->commission_sale_percent / 100,
                'commission_quarter_employee' => ($ad_department['commission_quarter'] ?? 0) * $spa_employee->commission_sale_percent / 100
            ];

            array_push($employees[$ad_employee->employee_id]['contracts'], $item_contract);
        }

        $item_lead['employee_create_contracts'] = array_values($employees);


        array_push($settlements, $item_lead);

        return [true, array_values($settlements)];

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

    public function canApprove()
    {
        if ($this->status == self::STATUS_WAITING_APPROVE && auth()->user()->can('Duyệt quyết toán hoa hồng quý')) {
            return true;
        }
        return false;
    }

    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $now = Carbon::now();
        $prefix_code = $company_code . '.' . 'TKD' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, BillBonusBusiness::class);
    }
}
