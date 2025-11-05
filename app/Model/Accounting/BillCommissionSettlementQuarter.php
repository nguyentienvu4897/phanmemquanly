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
use App\Model\Customers\WrSupportAccounting\WrSupportAccountingEmployee;
use App\Model\Sale\Customer;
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
use App\Services\Bill\BillCommissionSettlementQuarterService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 *
 *
 */
class BillCommissionSettlementQuarter extends BaseModel
{
    protected $fillable = [
        'code',

        'sum_actual_sale',
        'sum_diff_employee_amount',
        'sum_commission_month_contract',
        'sum_commission_month_employee',
        'sum_commission_quarter_contract',
        'sum_commission_quarter_employee',
        'sum_commission_employee',
        'sum_commission_contract',
        'sum_commission_bonus_employee',
        'sum_commission_bonus_contract',

        'date_from',
        'date_to',
        'date_accounting',
        'type_object',
        'part_id',
        'department_id',
        'note',
        'attachments',
        'created_by',
        'updated_by',
        'approved_by',
        'approved_at',
        'status',
        'sum_income_quarter',
        'created_company_id',
        'created_department_id',
        'created_part_id',
        'period',
        'year'
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->created_company_id = auth()->user()->info->company_id;
            $model->created_department_id = auth()->user()->info->department_id;
            $model->created_part_id = auth()->user()->info->part_id;
            $model->save();
        });
    }

    const STATUS_CREATING = 1;
    const STATUS_WAITING_APPROVE = 2;
    const STATUS_CREATED = 3;


    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_WAITING_APPROVE,
            'name' => 'Chờ duyệt',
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

    public static function getTypeObjects() {
        $result = [];
        foreach(self::TYPE_OBJECTS as $key => $name) {
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public function getDateFromAttribute ($value) {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    public function getDateToAttribute ($value) {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    public function getDateAccountingAttribute ($value) {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    public function getApprovedAtAttribute ($value) {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    public function setDateFromAttribute ($value) {
        $this->attributes['date_from'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    public function setDateToAttribute ($value) {
        $this->attributes['date_to'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    public function setDateAccountingAttribute ($value) {
        $this->attributes['date_accounting'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    public function employees()
    {
        return $this->hasMany(BillCommissionSettlementQuarterEmployee::class, 'bill_commission_settlement_quarter_id', 'id');
    }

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


    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = BillCommissionSettlementQuarter::query();
        $user = auth()->user();
        if ($request->_type == 'all') {
            if ($user->hasPermissionTo('Xem tất cả quyết toán hoa hồng quý của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả quyết toán hoa hồng quý của công ty')) {
                $query->where('created_company_id', $user->info->company_id);
            } else if ($user->hasPermissionTo('Xem tất cả quyết toán hoa hồng quý của phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('company_id', $user->info->company_id)
                    ->where('employee_id', $user->id)
                    ->pluck('department_id')->toArray();
                $query->whereIn('created_department_id', $department_ids);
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
            if ($user->hasPermissionTo('Duyệt quyết toán hoa hồng quý')) {
                $query->where('status', BillCommissionSettlementQuarter::STATUS_WAITING_APPROVE);
            } else {
                $query->where('created_by', $user->id);
            }
        }

        if ($request->approved_by) {
            $query->where('approved_by', $request->approved_by);
        }

        if ($request->company) {
            $query->where('created_company_id', $request->company);
        }

        if ($request->department) {
            $query->where('created_department_id', $request->department);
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

        if ($request->startDate) {
            $query->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<', $request->endDate);
        }

        if ($request->target == 1) {
            $column = 'sum_commission_employee';
        } else if ($request->target == 2) {
            $column = 'sum_commission_bonus_employee';
        } else {
            $column = '';
        }
        if ($request->money_from) {
            if ($column) {
                $money_from = str_replace(',', '', $request->money_from);
                $query->where($column, '>=', $money_from);
            }
        }
        if ($request->money_to) {
            if ($column) {
                $money_to = str_replace(',', '', $request->money_to);
                $query->where($column, '<=', $money_to);
            }
        }
        if ($request->to_date) {
            $to_date = Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
            $query->where('to_date', '<=', $to_date);
        }


        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query->get();
    }

    /**
     * @param $id
     * @return BillCommissionSettlementQuarter
     */
    public static function getDataForEdit($id)
    {
        /** @var BillCommissionSettlementQuarter $data */
        $data = BillCommissionSettlementQuarter::query()->where('id', $id)->with([
            'employees.contracts',
            'employees.employee_create_contracts.contracts',
            'employee_create.info'
        ])->firstOrFail();
        foreach($data->employees as $employee) {
            $employee->employee_code = $employee->employee->info->code;
            $employee->employee_name = $employee->employee->info->fullname;
            $department = $employee->employee->info->department;
            $part = $employee->employee->info->part;
            $department_condition_quarter_bonus = $department ? json_decode($department->conditions_quarter_bonus) ?? [] : [];
            $part_condition_quarter_bonus = $part ? json_decode($part->conditions_quarter_bonus) ?? [] : [];
            $condition_quarter_bonus = count($part_condition_quarter_bonus) > 0 ? $part_condition_quarter_bonus : (count($department_condition_quarter_bonus) > 0 ? $department_condition_quarter_bonus : []);
            $employee->condition_quarter_bonus = $condition_quarter_bonus;
            foreach ($employee->employee_create_contracts as $employee_create_contract) {
                foreach ($employee_create_contract->contracts as $contract) {
                    $contract->link = $contract->contractable->link ?? null;
                    $contract->exportable_link = $contract->exportable->link ?? null;
                    if ($contract->exportable_type) {
                        $contract->exportable_request_link = $contract->exportable_type == ProductExport::class ? $contract->exportable->product_export_request->link : $contract->exportable->parent->link;
                    }
                }
            }
            foreach ($employee->contracts as $contract) {
                $contract->link = $contract->contractable->link ?? null;
                $contract->exportable_link = $contract->exportable->link ?? null;
                if ($contract->exportable_type) {
                    $contract->exportable_request_link = $contract->exportable_type == ProductExport::class ? $contract->exportable->product_export_request->link : $contract->exportable->parent->link;
                }
            }
        }
        return $data;
    }

    public function syncEmployees($request)
    {

        $bills = BillCommissionSettlementQuarterEmployee::query()->where('bill_commission_settlement_quarter_id', $this->id)->get();
        foreach ($bills as $bill) {
            BillCommissionSettlementQuarterContract::query()->where('bill_commission_settlement_quarter_employee_id', $bill->id)->delete();
            BillCommissionSettlementQuarterEmployeeCreateContract::query()->where('bill_commission_settlement_quarter_employee_id', $bill->id)->delete();
            $bill->delete();
        }
        $employees = json_decode($request->employees, true);
        foreach ($employees as $employee) {
            $obj_employee = Employee::query()->with('info')->find($employee['employee_id']);
            $info = $obj_employee->info;
            $bill = BillCommissionSettlementQuarterEmployee::create([
                'bill_commission_settlement_quarter_id' => $this->id,
                'employee_id' => $employee['employee_id'] ?? 0,
                'employee_company_id' => $info->company_id ?? null,
                'employee_department_id' => $info->department_id ?? null,
                'employee_part_id' => $info->part_id ?? null,
                'sum_actual_sale' => $employee['sum_actual_sale'] ?? 0,
                'sum_diff_employee_amount' => $employee['sum_diff_employee_amount'] ?? 0,
                'sum_commission_cost' => $employee['sum_commission_cost'] ?? 0,
                'sum_commission_month_contract' => $employee['sum_commission_month_contract'] ?? 0,
                'sum_commission_month_employee' => $employee['sum_commission_month_employee'] ?? 0,
                'sum_commission_quarter_contract' => $employee['sum_commission_quarter_contract'] ?? 0,
                'sum_commission_quarter_employee' => $employee['sum_commission_quarter_employee'] ?? 0,
                'sum_commission_employee' => $employee['sum_commission_employee'] ?? 0,
                'sum_commission_contract' => $employee['sum_commission_contract'] ?? 0,
                'progressive_rule_percent' => $employee['progressive_rule_percent'] ?? 0,
                'progressive_offer_percent' => $employee['progressive_offer_percent'] ?? 0,
                'progressive_approval_percent' => $request->save_and_approve == 1 ? ($employee['progressive_rule_percent'] ?? 0) : ($employee['progressive_approval_percent'] ?? 0),
                'sum_commission_bonus_contract' => $employee['sum_commission_bonus_contract'] ?? 0,
                'sum_commission_bonus_employee' => $employee['sum_commission_bonus_employee'] ?? 0,
                'sum_income_quarter' => $employee['sum_income_quarter'] ?? 0
            ]);
            if (isset($employee['employee_create_contracts']) && count($employee['employee_create_contracts']) > 0) {
                foreach ($employee['employee_create_contracts'] as $item) {
                    $employee_create_contract = BillCommissionSettlementQuarterEmployeeCreateContract::create([
                        'bill_commission_settlement_quarter_employee_id' => $bill->id,
                        'employee_id' => $item['employee_id'] ?? 0,
                        'employee_code' => $item['employee_code'] ?? 0,
                        'employee_name' => $item['employee_name'] ?? 0,
                        'sum_diff_employee_amount' => $item['sum_diff_employee_amount'] ?? 0,
                        'sum_commission_cost' => $employee['sum_commission_cost'] ?? 0,
                        'sum_commission_month_contract' => $item['sum_commission_month_contract'] ?? 0,
                        'sum_commission_month_employee' => $item['sum_commission_month_employee'] ?? 0,
                        'sum_commission_quarter_contract' => $item['sum_commission_quarter_contract'] ?? 0,
                        'sum_commission_quarter_employee' => $item['sum_commission_quarter_employee'] ?? 0,
                        'sum_commission_employee' => $item['sum_commission_employee'] ?? 0,
                        'sum_commission_contract' => $item['sum_commission_contract'] ?? 0,
                        'sum_commission_bonus_contract' => $item['sum_commission_bonus_contract'] ?? 0,
                        'sum_commission_bonus_employee' => $item['sum_commission_bonus_employee'] ?? 0,
                        'sum_income_quarter' => $item['sum_income_quarter'] ?? 0,
                        'progressive_approval_percent' => $item['progressive_approval_percent'] ?? 0
                    ]);
                    if (isset($item['contracts'])) {
                        foreach ($item['contracts'] as $contract) {
                            BillCommissionSettlementQuarterContract::create([
                                'bill_commission_settlement_quarter_employee_id' => $bill->id,
                                'bill_commission_settlement_quarter_employee_create_contract_id' => $employee_create_contract->id,
                                'contractable_id' => $contract['contractable_id'] ?? null,
                                'contractable_type' => $contract['contractable_type'] ?? null,
                                'actual_sale' => $contract['actual_sale'] ?? 0,
                                'diff_employee_amount' => $contract['diff_employee_amount'] ?? 0,
                                'commission_cost' => $contract['commission_cost'] ?? 0,
                                'commission_month_contract' => $contract['commission_month_contract'] ?? 0,
                                'commission_month_employee' => $contract['commission_month_employee'] ?? 0,
                                'commission_quarter_contract' => $contract['commission_quarter_contract'] ?? 0,
                                'commission_quarter_employee' => $contract['commission_quarter_employee'] ?? 0,
                                'sum_commission_contract' => $contract['sum_commission_contract'] ?? 0,
                                'sum_commission_employee' => $contract['sum_commission_employee'] ?? 0,
                                'commission_bonus_contract' => $contract['commission_bonus_contract'] ?? 0,
                                'commission_bonus_employee' => $contract['commission_bonus_employee'] ?? 0,
                                'customer_id' => $contract['customer_id'] ?? null,
                                'customer_name' => $contract['customer_name'] ?? null,
                                'customer_code' => $contract['customer_code'] ?? null,
                                'exportable_id' => $contract['exportable_id'] ?? null,
                                'exportable_code' => $contract['exportable_code'] ?? null,
                                'exportable_type' => $contract['exportable_type'] ?? null,
                                'date_accounting' => $contract['date_accounting'] ?? null
                            ]);
                        }
                    }
                }
            } else {
                if (isset($employee['contracts']) && count($employee['contracts']) > 0) {
                    foreach ($employee['contracts'] as $contract) {
                        BillCommissionSettlementQuarterContract::create([
                            'bill_commission_settlement_quarter_employee_id' => $bill->id,
                            'contractable_id' => $contract['contractable_id'] ?? null,
                            'contractable_type' => $contract['contractable_type'] ?? null,
                            'actual_sale' => $contract['actual_sale'] ?? 0,
                            'diff_employee_amount' => $contract['diff_employee_amount'] ?? 0,
                            'commission_cost' => $contract['commission_cost'] ?? 0,
                            'commission_month_contract' => $contract['commission_month_contract'] ?? 0,
                            'commission_month_employee' => $contract['commission_month_employee'] ?? 0,
                            'commission_quarter_contract' => $contract['commission_quarter_contract'] ?? 0,
                            'commission_quarter_employee' => $contract['commission_quarter_employee'] ?? 0,
                            'sum_commission_contract' => $contract['sum_commission_contract'] ?? 0,
                            'sum_commission_employee' => $contract['sum_commission_employee'] ?? 0,
                            'commission_bonus_contract' => $contract['commission_bonus_contract'] ?? 0,
                            'commission_bonus_employee' => $contract['commission_bonus_employee'] ?? 0,
                            'customer_id' => $contract['customer_id'] ?? null,
                            'customer_name' => $contract['customer_name'] ?? null,
                            'customer_code' => $contract['customer_code'] ?? null,
                            'exportable_id' => $contract['exportable_id'] ?? null,
                            'exportable_code' => $contract['exportable_code'] ?? null,
                            'exportable_type' => $contract['exportable_type'] ?? null,
                            'date_accounting' => $contract['date_accounting'] ?? null
                        ]);
                    }
                }
            }
        }
    }

    public function saveAccounting()
    {
        foreach ($this->employees as $employee) {
            foreach ($employee->contracts as $contract) {
                $accounts = [];
                AccountDetail::createDataSaveDept($accounts, 6411, $contract->commission_bonus_employee, AccountDetail::TYPE_DEPT, [3351]);
                AccountDetail::createDataSaveDept($accounts, 3351, $contract->commission_bonus_employee, AccountDetail::TYPE_HAS, [6411], [Employee::class => $employee->employee_id, Work::class => 9]);
                AccountDetail::saveAccountDetail($accounts, $this->id, BillCommissionSettlementQuarter::class, $contract->contractable_id, $contract->contractable_type, $contract->exportable_id, $contract->exportable_type);
            }
        }
    }

    public static function calculateSettlement_ ($request)
    {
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

        $department = Department::query()->where('id', $request->department_id)->first();
        $department_condition_quarter_bonus = $department ? json_decode($department->conditions_quarter_bonus) ?? [] : [];
        $condition_quarter_bonus = $department_condition_quarter_bonus;
        if (count($condition_quarter_bonus) == 0) {
            return [false, 'Vui lòng cài đặt quy chế thưởng thêm hoa hồng quý'];
        }

        // data hop dong
        $ad_contracts = AccountDetail::getDataAdBonusByContract($request);
        $request->request_type = 'not_rule_contract';
        $ad_employees = AccountDetail::getDataAdBonusByContractEmployee($request, [], 'collection');

        // data hop dong NT
        $request->request_type = 'rule_contract';
        $ad_contract_invoices = AccountDetail::getDataAdBonusByInvoice($request);
        $ad_contract_bills = AccountDetail::getDataAdBonusByBill($request);
        $ad_employee_invoices = AccountDetail::getDataAdBonusByInvoiceEmployee($request, [], 'collection');
        $ad_employee_bills = AccountDetail::getDataAdBonusByBillEmployee($request, [], 'collection');

        $settlementContractEmployees = DB::table('settlement_contract_employees as sc_employee')
            ->select(['sc_employee.id', 'sc_employee.employee_id', 'sc_employee.commission_sale', 'sc_employee.contractable_id', 'sc_employee.contractable_type', 'sc.product_export_id', 'sc.borrow_sell_id',
                DB::raw("CONCAT(sc_employee.contractable_id,'-', sc_employee.contractable_type,'-',sc_employee.employee_id) as key_group"),
            ])

            ->leftJoin('settlement_contracts as sc', 'settlement_contract_id', '=', 'sc.id')
            ->leftJoin('settlement_contract_departments as sc_department', 'settlement_contract_department_id', '=', 'sc_department.id')
            ->leftJoin('settlement_contract_detail as sc_detail', 'sc_department.settlement_contract_detail_id', '=', 'sc_detail.id')
            ->where('sc_detail.type', '=', 2)
            ->get()->groupBy('key_group');
        $employees = [];
        foreach ($ad_employees as $ad_employee) {
            if ($department->department_lead_id == $ad_employee->employee_id) {
                continue;
            }
            $part = $ad_employee->obj_employee->info->part;
            $part_condition_quarter_bonus = $part ? json_decode($part->conditions_quarter_bonus) ?? [] : [];
            $condition_quarter_bonus = count($part_condition_quarter_bonus) > 0 ? $part_condition_quarter_bonus : $condition_quarter_bonus;
            if (count($condition_quarter_bonus) == 0) {
                return [false, 'Vui lòng cài đặt quy chế thưởng thêm hoa hồng quý'];
            }

            $key_contract = $ad_employee->contractable_id.'-'.$ad_employee->contractable_type;
            $ad_contract = $ad_contracts[$key_contract] ?? [];

            $key_employee = $key_contract.'-'.$ad_employee->employee_id;
            $spa_employee = $spa_employees[$key_employee] ?? null;
            if (!$spa_employee) {
                continue;
            }

            // tính ds thực thu
            $settlementContractEmployee = $settlementContractEmployees[$key_employee] ?? null;
            $actual_sale = $settlementContractEmployee[0]->commission_sale ?? 0;

            if (!isset($employees[$ad_employee->employee_id])) {
                $employees[$ad_employee->employee_id] = [
                    'employee_id' => $ad_employee->employee_id,
                    'employee_code' => $ad_employee->obj_employee->info->code,
                    'employee_name' => $ad_employee->obj_employee->info->fullname,
                    'condition_quarter_bonus' => $condition_quarter_bonus,
                    'contracts' => [],
                ];
            }
            $item_contract = [
                'contractable_id' => $ad_employee->contractable_id,
                'contractable_type' => $ad_employee->contractable_type,
                'code' => $ad_employee->contractable->code ?? null,
                'link' => $ad_employee->contractable->link ?? null,
                'actual_sale' => $actual_sale,
                'customer_id' => $ad_employee->contractable->customer->id ?? null,
                'customer_code' => $ad_employee->contractable->customer->code ?? null,
                'customer_name' => $ad_employee->contractable->customer->fullname ?? null,
                'diff_employee_amount' => $ad_employee['diff_employee'] ?? 0,
                'commission_month_contract' => $ad_contract['commission_month'] ?? 0,
                'commission_quarter_contract' => $ad_contract['commission_quarter'] ?? 0,
                'commission_month_employee' => $ad_employee['commission_month'] ?? 0,
                'commission_quarter_employee' => $ad_employee['commission_quarter'] ?? 0,
            ];
            array_push($employees[$ad_employee->employee_id]['contracts'], $item_contract);
        }
        $invoices = [];
        foreach ($ad_employee_invoices as $ad_employee_invoice) {
            if ($department->department_lead_id == $ad_employee_invoice->employee_id) {
                continue;
            }
            $part = $ad_employee_invoice->obj_employee->info->part;
            $part_condition_quarter_bonus = $part ? json_decode($part->conditions_quarter_bonus) ?? [] : [];
            $condition_quarter_bonus = count($part_condition_quarter_bonus) > 0 ? $part_condition_quarter_bonus : $condition_quarter_bonus;
            if (count($condition_quarter_bonus) == 0) {
                return [false, 'Vui lòng cài đặt quy chế thưởng thêm hoa hồng quý'];
            }
            $exportable = $ad_employee_invoice->invoiceable;

            $key_export = $ad_employee_invoice->contractable_id.'-'.$ad_employee_invoice->contractable_type.'-'.$exportable->id.'-'.get_class($exportable);
            $key_export_employee = $key_export.'-'.$ad_employee_invoice->employee_id;
            $invoices[] = $key_export_employee;
            $ad_contract_invoice = $ad_contract_invoices[$key_export] ?? [];
            $ad_contract_bill = $ad_contract_bills[$key_export] ?? [];
            $ad_employee_bill = $ad_employee_bills[$key_export_employee] ?? [];

            $key_employee = $ad_employee_invoice->contractable_id.'-'.$ad_employee_invoice->contractable_type.'-'.$ad_employee_invoice->employee_id;
            $spa_employee = $spa_employees[$key_employee] ?? null;
            if (!$spa_employee) {
                continue;
            }

            $sc_employee_collect = $settlementContractEmployees[$key_employee] ?? null;
            if (get_class($exportable) == ProductExport::class) {
                $sc_employee = $sc_employee_collect ? $sc_employee_collect->where('product_export_id', $exportable->id)->first() : null;
            } else {
                $sc_employee = $sc_employee_collect ? $sc_employee_collect->where('borrow_sell_id', $exportable->id)->first() : null;
            }
            $actual_sale = $sc_employee->commission_sale ?? 0;

            if (!isset($employees[$ad_employee_invoice->employee_id])) {
                $employees[$ad_employee_invoice->employee_id] = [
                    'employee_id' => $ad_employee_invoice->employee_id,
                    'employee_code' => $ad_employee_invoice->obj_employee->info->code,
                    'employee_name' => $ad_employee_invoice->obj_employee->info->fullname,
                    'condition_quarter_bonus' => $condition_quarter_bonus,
                    'contracts' => [],
                ];
            }
            $date_accounting = get_class($exportable) == ProductExport::class ? $exportable->approved_time : $exportable->created_at;
            $item_contract = [
                'contractable_id' => $ad_employee_invoice->contractable_id,
                'contractable_type' => $ad_employee_invoice->contractable_type,
                'code' => $ad_employee_invoice->contractable->code ?? null,
                'link' => $ad_employee_invoice->contractable->link ?? null,
                'actual_sale' => $actual_sale,
                'customer_id' => $ad_employee_invoice->contractable->customer->id ?? null,
                'customer_code' => $ad_employee_invoice->contractable->customer->code ?? null,
                'customer_name' => $ad_employee_invoice->contractable->customer->fullname ?? null,
                'exportable_id' => $exportable->id,
                'exportable_code' => $exportable->code,
                'exportable_type' => get_class($exportable),
                'exportable_link' => $exportable->link,
                'exportable_request_link' => $exportable->parent->link,
                'date_accounting' => $date_accounting,
                'diff_employee_amount' => ($ad_employee_invoice['diff_employee'] ?? 0) + ($ad_employee_bill['diff_employee'] ?? 0),
                'commission_month_contract' => ($ad_contract_invoice['commission_month'] ?? 0) + ($ad_contract_bill['commission_month'] ?? 0),
                'commission_quarter_contract' => ($ad_contract_invoice['commission_quarter'] ?? 0) + ($ad_contract_bill['commission_quarter'] ?? 0),
                'commission_month_employee' => ($ad_employee_invoice['commission_month'] ?? 0) + ($ad_employee_bill['commission_month'] ?? 0),
                'commission_quarter_employee' => ($ad_employee_invoice['commission_quarter'] ?? 0) + ($ad_employee_bill['commission_quarter'] ?? 0),
            ];

            array_push($employees[$ad_employee_invoice->employee_id]['contracts'], $item_contract);
        }

        foreach ($ad_employee_bills as $ad_employee_bill) {
            if ($department->department_lead_id == $ad_employee_bill->employee_id) {
                continue;
            }
            $part = $ad_employee_bill->obj_employee->info->part;
            $part_condition_quarter_bonus = $part ? json_decode($part->conditions_quarter_bonus) ?? [] : [];
            $condition_quarter_bonus = count($part_condition_quarter_bonus) > 0 ? $part_condition_quarter_bonus : $condition_quarter_bonus;
            if (count($condition_quarter_bonus) == 0) {
                return [false, 'Vui lòng cài đặt quy chế thưởng thêm hoa hồng quý'];
            }

            $exportable = $ad_employee_bill->billable;
            $key_export = $ad_employee_bill->contractable_id.'-'.$ad_employee_bill->contractable_type.'-'.$exportable->id.'-'.get_class($exportable);
            $key_bill_employee = $key_export.'-'.$ad_employee_bill->employee_id;
            $ad_contract_bill = $ad_contract_bills[$key_export] ?? [];

            if (in_array($key_bill_employee, $invoices)) {
                continue;
            }

            $key_employee = $ad_employee_bill->contractable_id.'-'.$ad_employee_bill->contractable_type.'-'.$ad_employee_bill->employee_id;
            $spa_employee = $spa_employees[$key_employee] ?? null;
            if (!$spa_employee) {
                continue;
            }

            $sc_employee_collect = $settlementContractEmployees[$key_employee] ?? null;
            if (get_class($exportable) == ProductExport::class) {
                $sc_employee = $sc_employee_collect->where('product_export_id', $exportable->id)->first();
            } else {
                $sc_employee = $sc_employee_collect->where('borrow_sell_id', $exportable->id)->first();
            }
            $actual_sale = $sc_employee->commission_sale ?? 0;

            if (!isset($employees[$ad_employee_bill->employee_id])) {
                $employees[$ad_employee_bill->employee_id] = [
                    'employee_id' => $ad_employee_bill->employee_id,
                    'employee_code' => $ad_employee_bill->obj_employee->info->code,
                    'employee_name' => $ad_employee_bill->obj_employee->info->fullname,
                    'condition_quarter_bonus' => $condition_quarter_bonus,
                    'contracts' => [],
                ];
            }
            $date_accounting = get_class($exportable) == ProductExport::class ? $exportable->approved_time : $exportable->created_at;
            $item_contract = [
                'contractable_id' => $ad_employee_bill->contractable_id,
                'contractable_type' => $ad_employee_bill->contractable_type,
                'code' => $ad_employee_bill->contractable->code ?? null,
                'link' => $ad_employee_bill->contractable->link ?? null,
                'actual_sale' => $actual_sale,
                'customer_id' => $ad_employee_bill->contractable->customer->id ?? null,
                'customer_code' => $ad_employee_bill->contractable->customer->code ?? null,
                'customer_name' => $ad_employee_bill->contractable->customer->fullname ?? null,
                'exportable_id' => $exportable->id,
                'exportable_code' => $exportable->code,
                'exportable_type' => get_class($exportable),
                'exportable_link' => $exportable->link,
                'exportable_request_link' => $exportable->parent->link,
                'date_accounting' => $date_accounting,
                'diff_employee_amount' => $ad_employee_bill['diff_employee'] ?? 0,
                'commission_month_contract' => $ad_contract_bill['commission_month'] ?? 0,
                'commission_quarter_contract' => $ad_contract_bill['commission_quarter'] ?? 0,
                'commission_month_employee' => $ad_employee_bill['commission_month'] ?? 0,
                'commission_quarter_employee' => $ad_employee_bill['commission_quarter'] ?? 0,
            ];
            array_push($employees[$ad_employee_bill->employee_id]['contracts'], $item_contract);
        }


        return [true, array_values($employees)];

    }

    public static function calculateSettlement ($request)
    {
        $billCommissionSettlementQuarterService = new \App\Services\BillCommissionSettlementQuarter\BillCommissionSettlementQuarterService();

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

        $department = Department::query()->where('id', $request->department_id)->first();
        $department_condition_quarter_bonus = $department ? json_decode($department->conditions_quarter_bonus) ?? [] : [];
        $condition_quarter_bonus = $department_condition_quarter_bonus;

        if (count($condition_quarter_bonus) == 0) {
            return [false, 'Vui lòng cài đặt quy chế thưởng thêm hoa hồng quý'];
        }

        // data hop dong
        $ad_contracts = $billCommissionSettlementQuarterService->getDataAdBonusByContract($request);
        $ad_employees = $billCommissionSettlementQuarterService->getDataAdBonusByContractEmployee($request, [], 'collection');

        $settlementContractEmployees = DB::table('settlement_contract_employees as sc_employee')
            ->select(['sc_employee.id', 'sc_employee.employee_id', 'sc_employee.commission_sale', 'sc_employee.contractable_id', 'sc_employee.contractable_type',
                DB::raw("CONCAT(sc_employee.contractable_id,'-',sc_employee.contractable_type,'-',sc_employee.employee_id) as key_group"),
            ])

            ->leftJoin('settlement_contract_departments as sc_department', 'sc_employee.settlement_contract_department_id', '=', 'sc_department.id')
            ->leftJoin('firm_settlement_contract_detail as sc_detail', 'sc_department.firm_settlement_contract_detail_id', '=', 'sc_detail.id')
            ->leftJoin('wr_settlement_contract_details as sc_wr_detail', 'sc_department.wr_settlement_contract_detail_id', '=', 'sc_wr_detail.id')
            ->whereRaw('COALESCE(sc_detail.type, sc_wr_detail.type) = 2')
            ->whereNotNull('sc_employee.settlement_contract_id')
            ->get()->groupBy('key_group');

        $employees = [];
        foreach ($ad_employees as $ad_employee) {
            if ($department->department_lead_id == $ad_employee->employee_id) {
                continue;
            }

            $part = $ad_employee->obj_employee->info->part;
            $part_condition_quarter_bonus = $part ? json_decode($part->conditions_quarter_bonus) ?? [] : [];
            $condition_quarter_bonus = count($part_condition_quarter_bonus) > 0 ? $part_condition_quarter_bonus : $condition_quarter_bonus;
            if (count($condition_quarter_bonus) == 0) {
                return [false, 'Vui lòng cài đặt quy chế thưởng thêm hoa hồng quý'];
            }

            $key_contract = $ad_employee->contractable_id.'-'.$ad_employee->contractable_type;
            $ad_contract = $ad_contracts[$key_contract] ?? [];

            $key_employee = $key_contract.'-'.$ad_employee->employee_id;
            $spa_employee = $spa_employees[$key_employee] ?? null;

            if (!$spa_employee) {
                continue;
            }

            // tính ds thực thu
            $settlementContractEmployee = $settlementContractEmployees[$key_employee] ?? null;
            $actual_sale = $settlementContractEmployee[0]->commission_sale ?? 0;

            if (!isset($employees[$ad_employee->employee_id])) {
                $employees[$ad_employee->employee_id] = [
                    'employee_id' => $ad_employee->employee_id,
                    'employee_code' => $ad_employee->obj_employee->info->code,
                    'employee_name' => $ad_employee->obj_employee->info->fullname,
                    'condition_quarter_bonus' => $condition_quarter_bonus,
                    'contracts' => [],
                ];
            }
            $item_contract = [
                'contractable_id' => $ad_employee->contractable_id,
                'contractable_type' => $ad_employee->contractable_type,
                'code' => $ad_employee->contractable->code ?? null,
                'link' => $ad_employee->contractable->link ?? null,
                'actual_sale' => $actual_sale,
                'customer_id' => $ad_employee->contractable->customer->id ?? null,
                'customer_code' => $ad_employee->contractable->customer->code ?? null,
                'customer_name' => $ad_employee->contractable->customer->fullname ?? null,
                'commission_cost' => $ad_employee['commission_cost'] ?? 0,
                'commission_month_contract' => $ad_contract['commission_month'] ?? 0,
                'commission_quarter_contract' => $ad_contract['commission_quarter'] ?? 0,
                'commission_month_employee' => $ad_employee['commission_month'] ?? 0,
                'commission_quarter_employee' => $ad_employee['commission_quarter'] ?? 0,
            ];
            array_push($employees[$ad_employee->employee_id]['contracts'], $item_contract);
        }

        return [true, array_values($employees)];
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
        $bill_commission_settlement_employees = BillCommissionSettlementQuarterEmployee::query()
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
        $billCommissionSettlementQuarterService = new \App\Services\BillCommissionSettlementQuarter\BillCommissionSettlementQuarterService();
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

        $ad_contracts = $billCommissionSettlementQuarterService->getDataAdBonusByContract($request);
        $ad_employees = $billCommissionSettlementQuarterService->getDataAdBonusByContractEmployee($request, [], 'collection');

        // lấy phân trăm lũy tiến
        $bill_commission_settlement_employees = BillCommissionSettlementQuarterEmployee::query()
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
        $prefix_code = $company_code . '.' . 'QTHHQ' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, BillCommissionSettlementQuarter::class);
    }



}
