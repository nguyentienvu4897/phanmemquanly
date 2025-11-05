<?php
namespace App\Services\Reports;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Services\Sale\Firm\Settlement\FirmSettlementContractService;
use App\Services\Sale\WarrantyRepairSupportAccountingService;
use EmptyIterator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BonusBusinessContractReportService {
    public static function bonusContractReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thưởng theo hợp đồng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thưởng theo hợp đồng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thưởng theo hợp đồng theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thưởng theo hợp đồng theo bộ phận'),
        ];
        $service = new BonusBusinessContractReportService();
        $response = $service->getBonusContract($request, $permissions);
        $contracts =  $response->get();
        if ($request->per_page && $request->current_page) {
            $data = $response->paginate($request->per_page, '', 'page', $request->current_page);
        }else{
            $data = $contracts;
        }
        foreach ($data as $c) {
            $employee_ary = explode(',', $c->employee_ids);
            if ($c->type == 1) {
                $empls = $service->getBonusContractFirmEmpl($request, $permissions, $c->contractable_id, $employee_ary, $c->commission_sale);
                $c->employee_dt = $empls;
            } else {
                $empls = $service->getBonusContractServiceEmpl($request, $permissions, $c->contractable_id, $employee_ary);
                $c->employee_dt = $empls;
            }
        }

        $contract_col = collect($contracts->toArray());
        $total = [
            'diff_employee' => collect($contract_col)->sum('diff_employee') ?? 0,
            'commission_month' => collect($contract_col)->sum('commission_month') ?? 0,
            'commission_quarter' => collect($contract_col)->sum('commission_quarter') ?? 0,
            'commission_transport' => collect($contract_col)->sum('commission_transport'),
            'total' => collect($contract_col)->sum('total'),
            'commission_sale' => collect($contract_col)->sum('commission_sale'),
        ];

        return $json = [
            'data' => $data,
            'total' => $total
        ];
    }

    public function getDataDepartment($request, $permissions, $cost_employees)
    {
        $user = auth()->user();
        $info = $user->info;
        $employee_ids = $cost_employees->pluck('employee_id')->toArray();

        $query = Department::query()
            ->with([
                'parts',
                'members' => function ($q) use ($request, $user, $permissions, $employee_ids) {
                    $q->whereHas('employee_system', function ($sql) use ($request, $user, $permissions, $employee_ids) {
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

                        $sql->whereIn('id', $employee_ids);
                    })->get();
                },
            ])
            ->where('status', 1);

        $query = $query->whereHas('members', function ($sql) use ($request, $user, $employee_ids) {
            $sql->whereHas('employee_system', function ($q) use ($request, $user, $employee_ids) {
                $q->whereIn('id', $employee_ids);
            });
        });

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

    public function getCostEmployees($request)
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()
            ->select([
                'contractable_id',
                'contractable_type',
                'employee_id',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter"),
            ])
            ->where('account_id', 117)
            ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->whereNotNull('contractable_id')
            ->whereNotNull('employee_id')
            ->havingRaw('diff_employee != 0 OR commission_month != 0 OR commission_quarter != 0');

        $query->groupBy('employee_id');

        $query = self::filterDate($request, [], $query);

        return $query->get()->keyBy('employee_id');
    }

    public function getBonusContract($request, $permissions)
    {
        $works = Work::getByCode();
        $firm_contract = AccountDetail::fromSub(function($query) use ($request, $works, $permissions) {
            $query->select([
                'contractable_id',
                'contractable_type',
                'contractable_code',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_transport"),
                DB::raw("1 as type"),
                DB::raw('GROUP_CONCAT(employee_id) as employee_ids')
            ])
            ->from('account_details')
            ->where('identify_number', 3351)
            ->where('contractable_type', FirmContract::class)
            ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->whereNotNull('contractable_id')
            ->whereNotNull('employee_id')
            ->havingRaw('diff_employee != 0 OR commission_month != 0 OR commission_quarter != 0 OR commission_transport != 0');
            $query = $this->filterDate($request, $permissions, $query);
            $query->groupBy(['contractable_id', 'contractable_type', 'contractable_code']);
        }, 'sub')
        ->joinSub(function($q) {
            $q->select('frc.*', 'c.code as customer_code')
                ->from('firm_contracts as frc')
                ->leftjoin('customers as c', 'c.id', '=', 'frc.customer_id');
        }, 'frc', 'frc.id', '=', 'sub.contractable_id')
        ->join('departments as d', 'd.id', '=', 'frc.department_id')
        ->leftJoinSub(function ($query) {
            $query->select('fs.contractable_id', DB::raw("SUM(fs.commission_sale) as commission_sale"))
                ->from('firm_settlement_contract_detail as fs')
                ->where('type', 2)
                ->where('contractable_type', FirmContract::class)
                ->groupBy('fs.contractable_id');
        }, 'fs', function ($join) {
            $join->on('fs.contractable_id', '=', 'frc.id');
        })
        ->select('sub.*', 'frc.customer_name', 'frc.customer_code', 'frc.customer_id', 'frc.department_id', 'd.name', DB::raw("(CASE WHEN fs.commission_sale is not null THEN fs.commission_sale ELSE 0 END) as commission_sale"));
        if ($request->customer_id) {
            $firm_contract = $firm_contract->where('customer_id', $request->customer_id);
        }

        $wr_service_contract = AccountDetail::fromSub(function($query) use ($request, $works, $permissions) {
            $query->select([
                'contractable_id',
                'contractable_type',
                'contractable_code',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_transport"),
                DB::raw("2 as type"),
                DB::raw('GROUP_CONCAT(employee_id) as employee_ids')
            ])
            ->from('account_details')
            ->where('identify_number', 3351)
            ->where('contractable_type', WrServiceContract::class)
            ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->whereNotNull('contractable_id')
            ->whereNotNull('employee_id')
            ->havingRaw('diff_employee != 0 OR commission_month != 0 OR commission_quarter != 0 OR commission_transport != 0');
            $query = $this->filterDate($request, $permissions, $query);
            $query->groupBy(['contractable_id', 'contractable_type', 'contractable_code']);
        }, 'sub')
        ->join('wr_service_contracts as frc', 'frc.id', '=', 'sub.contractable_id')
        ->join('departments as d', 'd.id', '=', 'frc.department_id')
        ->select('sub.*', 'frc.customer_name','frc.customer_code', 'frc.customer_id', 'frc.department_id', 'd.name', DB::raw(" 0 as commission_sale"));

        if ($request->customer_id) {
            $wr_service_contract = $wr_service_contract->where('customer_id', $request->customer_id);
        }
        $unionQuery = $firm_contract->unionAll($wr_service_contract);
        $sortColumn = $request->sortColumn ?? 'contractable_code';
        $order = $request->sortOrder ?? 'DESC';
        return AccountDetail::fromSub($unionQuery, 'union_query')
        ->select(['*', DB::raw('(COALESCE(diff_employee, 0) + COALESCE(commission_month, 0) + COALESCE(commission_quarter, 0) + COALESCE(commission_transport, 0)) as total')])
        ->orderBy($sortColumn, $order)
        ->orderBy('contractable_id', 'asc');
    }

    public function getBonusContractFirmEmpl($request, $permissions, $contractable_id, $employee_id, $percent)
    {
        $sortColumn = $request->sortColumn ?? 'code';
        $order = $request->sortOrder ?? 'ASC';
        $works = Work::getByCode();
        return AccountDetail::fromSub(function($query) use ($request, $works, $permissions, $contractable_id, $employee_id) {
            $query->select([
                'employee_id',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_transport"),
                DB::raw("1 as type")
            ])
            ->from('account_details')
            ->where('identify_number', 3351)
            ->where('contractable_type', FirmContract::class)
            ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->where('contractable_id', $contractable_id)
            ->whereIn('employee_id', $employee_id)
            ->havingRaw('diff_employee != 0 OR commission_month != 0 OR commission_quarter != 0 OR commission_transport != 0');
            $query = $this->filterDate($request, $permissions, $query);
            $query->groupBy(['employee_id']);
        }, 'sub')
        ->select('sub.*', 'i.*', DB::raw("(CASE WHEN fs.commission_sale is not null THEN fs.commission_sale ELSE 0 END) as commission_sale"), DB::raw('(COALESCE(diff_employee, 0) + COALESCE(commission_month, 0) + COALESCE(commission_quarter, 0) + COALESCE(commission_transport, 0)) as total'))
        ->joinSub(function ($query) {
            $query->select('e.id', 'ef.fullname', 'ef.code', 'd.name', 'd.code as d_code')
                ->from('employees as e')
                ->join('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->join('departments as d', 'ef.department_id', '=', 'd.id');
        }, 'i', function ($join) {
            $join->on('sub.employee_id', '=', 'i.id');
        })
        ->leftJoinSub(function ($q) use ($employee_id, $contractable_id, $percent) {
            $q->select('fs.contractable_id', 'fs.employee_id', DB::raw("SUM(fs.commission_sale_percent * ".$percent." / 100) as commission_sale"))
                ->from('firm_support_accounting_employees as fs')
                ->join('firm_contracts as fc', 'fs.contractable_id', '=', 'fc.id')
                ->where('fc.status', FirmContract::DA_QUYET_TOAN)
                ->where('fs.is_main', 1)
                ->whereIn('fs.employee_id', $employee_id)
                ->where('fs.contractable_id', $contractable_id)
                ->where('fs.contractable_type', FirmContract::class)
                ->groupBy('fs.employee_id');
        }, 'fs', function ($join) {
            $join->on('fs.employee_id', '=', 'sub.employee_id');
        })
        ->orderBy($sortColumn, $order)
        ->orderBy('employee_id', 'asc')
        ->get();
    }

    public function getBonusContractServiceEmpl($request, $permissions, $contractable_id, $employee_id)
    {
        $sortColumn = $request->sortColumn ?? 'code';
        $order = $request->sortOrder ?? 'ASC';
        $works = Work::getByCode();
        return AccountDetail::fromSub(function($query) use ($request, $works, $permissions, $contractable_id, $employee_id) {
            $query->select([
                'employee_id',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter"),
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_transport"),
                DB::raw("1 as type"),
                DB::raw('GROUP_CONCAT(employee_id) as employee_ids')
            ])
            ->from('account_details')
            ->where('identify_number', 3351)
            ->where('contractable_type', WrServiceContract::class)
            ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->where('contractable_id', $contractable_id)
            ->whereIn('employee_id', $employee_id)
            ->havingRaw('diff_employee != 0 OR commission_month != 0 OR commission_quarter != 0 OR commission_transport != 0');
            $query = $this->filterDate($request, $permissions, $query);
            $query->groupBy(['employee_id']);
        }, 'sub')
        ->select('sub.*', 'i.*', DB::raw("0 as commission_sale"), DB::raw('(COALESCE(diff_employee, 0) + COALESCE(commission_month, 0) + COALESCE(commission_quarter, 0) + COALESCE(commission_transport, 0)) as total'))
        ->joinSub(function ($query) {
            $query->select('e.id', 'ef.fullname', 'ef.code', 'd.name', 'd.code as d_code')
                ->from('employees as e')
                ->join('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->join('departments as d', 'ef.department_id', '=', 'd.id');
        }, 'i', function ($join) {
            $join->on('sub.employee_id', '=', 'i.id');
        })
        ->orderBy($sortColumn, $order)
        ->orderBy('employee_id', 'asc')
        ->get();
    }

    public function filterDate($request, $permissions, $query)
    {
        if (!empty($request->date_from)) {
            $date_from = \Carbon\Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
            $query->where('account_details.invoiceable_date_accounting', '>=', $date_from);
        }
        if (!empty($request->date_to)) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23:59:59');
            $query->where('account_details.invoiceable_date_accounting', '<=', $date_to);
        }

        if (!empty($request->year)) {
            $query->whereYear('account_details.invoiceable_date_accounting', $request->year);
        }

        if (!empty($request->month)) {
            $query->whereMonth('account_details.invoiceable_date_accounting', $request->month);
        }

        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('account_details.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $department_ids = EmployeeManageDepartment::where('employee_id', Auth::user()->id)->pluck('department_id')->toArray();
            $query->whereIn('account_details.department_id', $department_ids);
        } else if($permissions['is_part']) {
            $query->where('account_details.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('account_details.employee_id', '=', auth()->user()->id);
        }

        if (!empty($request->company_id)) {
            $query->where('account_details.company_id', $request->company_id);
        }

        if (!empty($request->department_id)) {
            $query->where('account_details.department_id', $request->department_id);
        }

        if (!empty($request->part_id)) {
            $query->where('account_details.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->contract_code) {
            $query->where('contractable_code', 'like', '%' . $request->contract_code . '%');
        }

        return $query;
    }

    public function renderDataBonusBusinessDepartments(&$data, $departments, $params, $permissions)
    {
        $cost_employees = $params['cost_employees'];

        foreach ($departments as $department) {
            $item = [
                'department_id' => $department->id,
                'department_code' => $department->code,
                'department_name' => $department->name,
                'company_id' => $department->company_id,
            ];
            if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department']) {
            }

            $employees = new \Illuminate\Database\Eloquent\Collection();
            $members = $department->members;

            foreach ($members as $employee) {
                $employee_system = $employee->employee_system;
                if ($employee_system) {
                    $cost_employee = $cost_employees[$employee_system->id] ?? null;
                    $item_employee = [
                        'employee_id' => $employee_system->id,
                        'employee_code' => $employee->code,
                        'employee_name' => $employee->fullname,
                        'diff_employee' => $cost_employee ? floatval($cost_employee['diff_employee']) : 0,
                        'commission_month' => $cost_employee ? floatval($cost_employee['commission_month']) : 0,
                        'commission_quarter' => $cost_employee ? floatval($cost_employee['commission_quarter']) : 0,
                    ];
                    $employees->push(collect($item_employee));
                }
            }

            $item['employees'] = $employees;
            $data->push(collect($item));
        }
    }

    public function getDetailByEmployee($request) {
        $works = Work::getByCode();

        $query = AccountDetail::query()->with(['contractable.customer'])
            ->select([
                'contractable_id',
                'contractable_type',
                'employee_id',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter"),
            ])
            ->where('account_id', 117)
            ->where('employee_id', $request->employee_id)
            ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->whereNotNull('contractable_id')
            ->whereNotNull('employee_id');

        $query = self::filterDate($request, [], $query);

        return $query->groupBy('contractable_id')->get();
    }

    public static function getFirmStandardSales($contractable_id, $contractable_type, $employee_id = null) {
        // hđ bán hàng
        $contract = FirmContract::query()->find($contractable_id);
        // nếu hợp đồng đã quyết toán
        if($contract->status == FirmContract::DA_QUYET_TOAN) {
            $settlement_contract = SettlementContract::query()->where([
                'contractable_id' => $contractable_id,
                'contractable_type' => $contractable_type,
            ])->first();

            if($settlement_contract->firm_detail) {
                $data = FirmSettlementContractService::getDataForShow($settlement_contract);
                // doanh số tiêu chuẩn trên quyết toán hợp đồng
                $commission_sale = $data['settlement_info']['commission_sale'];
                if (!$employee_id) {
                    return $commission_sale ?? 0;
                }
                // lấy nhân viên thực hiện trong hợp đồng
                $employees_support_accounting = $data['support_accounting']['department_main']['employees'];
                $emp_key = array_search($employee_id, array_column($employees_support_accounting, 'employee_id'));
                $employee_support_accounting = $employees_support_accounting[$emp_key];
                // tỉ lệ hưởng của nhân viên
                $ti_le_huong_nv = $employee_support_accounting['commission_sale_percent'];

                // doanh số tiêu chuẩn ns tháng
                return $commission_sale * $ti_le_huong_nv / 100 ?? 0;
            }
        }
        return 0;
    }

    public static function getWrStandardSales($contractable_id, $contractable_type, $commission_month, $commission_month_empl, $employee_id = null) {
        $contract = WrServiceContract::getForShow($contractable_id);

        // nếu hđ đã có quyết toán


        // tính tổng thưởng năng suất tháng của các nhân viên trên 1 hợp đồng
        $tong_thuong_nang_suat_thang = $commission_month;

        // tiền thưởng năng suất của 1 nhân viên
        $tien_thuong_nang_suat_thang = $commission_month_empl;

        $support_accounting = (new WarrantyRepairSupportAccountingService())->getAccountingInfo($contract);


        // lấy ds tiêu chuẩn trên hợp đồng
        $contingency_expense = $support_accounting['contingency_expense_percent'] / 100 * ($support_accounting['before_vat']['repair'] + $support_accounting['before_vat']['product']);
        if($support_accounting['created_at'] <= '2023-07-01') {
            $condition_value = $support_accounting['remaining_quota'] - $contingency_expense;
            if($support_accounting['remaining_quota'] >= 0 && $condition_value >=0) {
                $commission_sale_ = $support_accounting['net_price']['repair']['total'] + $support_accounting['net_price']['product'];
            } else {
                $commission_sale_ = $support_accounting['net_price']['repair']['total']
                    + $support_accounting['net_price']['product'] + $support_accounting['remaining_quota'] - $contingency_expense;

            }
        } else {
            $commission_sale_ = $support_accounting['base_commission_sale'] - $contingency_expense + ($support_accounting['remaining_quota'] < 0 ? $support_accounting['remaining_quota'] : 0);
        }

        if (!$employee_id) {
            return $commission_sale_;
        }
        $employees_support_accounting = $support_accounting['department_main']['employees'];
        $emp_key = array_search($employee_id, array_column($employees_support_accounting, 'employee_id'));
        $employee_support_accounting = $employees_support_accounting[$emp_key];
        // tỉ lệ hưởng của nhân viên
        $ti_le_huong_nv = $employee_support_accounting['commission_sale_percent'];

        $commission_sale = 0;
        if($tong_thuong_nang_suat_thang != 0) {
            $commission_sale = $tien_thuong_nang_suat_thang / $tong_thuong_nang_suat_thang * ($commission_sale_ / $ti_le_huong_nv);
        }

        return $commission_sale;
    }

    public static function printListData($data, $type = 'print')
    {
        $rows = '';
        if ($type == 'print') {
            foreach ($data['data'] as $index => $department) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left; color: #0056b3"><b>'. str_replace('&', ' &amp; ', $department['contractable_code']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left"><b>'. str_replace('&', ' &amp; ', $department['customer_code']).' - '. str_replace('&', ' &amp; ', $department['customer_name']) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left"><b>'. str_replace('&', ' &amp; ', $department['name']) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['diff_employee'] != 0 ? formatCurrency($department['diff_employee']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_month'] != 0 ? formatCurrency($department['commission_month']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_quarter'] != 0 ? formatCurrency($department['commission_quarter']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_transport'] != 0 ? formatCurrency($department['commission_transport']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['total'] != 0 ? formatCurrency($department['total']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_sale'] != 0 ? formatCurrency($department['commission_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($department['employee_dt'] as $employeeIndex => $employee) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $employee['code'] ).' - '.str_replace('&', ' &amp; ', $employee['fullname'] ).'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $employee['name'] ) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['diff_employee'] != 0 ? formatCurrency($employee['diff_employee']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_month'] != 0 ? formatCurrency($employee['commission_month']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_quarter'] != 0 ? formatCurrency($employee['commission_quarter']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_transport'] != 0 ? formatCurrency($employee['commission_transport']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total'] != 0 ? formatCurrency($employee['total']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_sale'] != 0 ? formatCurrency($employee['commission_sale']) : '-') .'</td>';
                    $rows .= '</tr>';
                }
            }
        } else {
            foreach ($data['data'] as $index => $department) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left; color: #0056b3"><b>'. str_replace('&', ' &amp; ', $department['contractable_code']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left"><b>'. str_replace('&', ' &amp; ', $department['customer_code']).' - '. str_replace('&', ' &amp; ', $department['customer_name']) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left"><b>'. str_replace('&', ' &amp; ', $department['name']) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['diff_employee'] != 0 ? ($department['diff_employee']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_month'] != 0 ? ($department['commission_month']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_quarter'] != 0 ? ($department['commission_quarter']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_transport'] != 0 ? ($department['commission_transport']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['total'] != 0 ? ($department['total']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_sale'] != 0 ? ($department['commission_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($department['employee_dt'] as $employeeIndex => $employee) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $employee['code'] ).' - '.str_replace('&', ' &amp; ', $employee['fullname'] ).'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $employee['name'] ) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['diff_employee'] != 0 ? ($employee['diff_employee']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_month'] != 0 ? ($employee['commission_month']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_quarter'] != 0 ? ($employee['commission_quarter']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_transport'] != 0 ? ($employee['commission_transport']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total'] != 0 ? ($employee['total']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_sale'] != 0 ? ($employee['commission_sale']) : '-') .'</td>';
                    $rows .= '</tr>';
                }
            }
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 12px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 200px"><b>Hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 450px"><b>Khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 350px"><b>Phòng ban</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Thưởng thực hiện hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Thưởng năng suất tháng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Thưởng năng suất quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Tiền vận chuyển còn lại</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Tổng cộng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Doanh số tiêu chuẩn</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="4"><b>Tổng cộng</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['diff_employee']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['commission_month']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['commission_quarter']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['commission_transport']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['total']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['commission_sale']) .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
