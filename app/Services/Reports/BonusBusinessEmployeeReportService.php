<?php
namespace App\Services\Reports;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BonusBusinessEmployeeReportService {
    public static function bonusBusinessEmployeeSearchData($request)
    {
        $data = new Collection();

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của bộ phận'),
        ];

        $service = new BonusBusinessEmployeeReportService();

        $cost_employees = $service->getCostEmployees($request);

        $params = compact([
            'cost_employees',
        ]);

        $departments = $service->getDataDepartment($request, $permissions, $cost_employees);

        $service->renderDataBonusBusinessDepartments($data, $departments, $params, $permissions);

        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $total = [];
        foreach ($data as $item) {
            foreach ($item['employees'] as $employee) {
                $total['commission_month'] = ($total['commission_month'] ?? 0) + $employee['commission_month'];
                $total['commission_quarter'] = ($total['commission_quarter'] ?? 0) + $employee['commission_quarter'];
                $total['diff_employee'] = ($total['diff_employee'] ?? 0) + $employee['diff_employee'];
            }
        }
        return $data = [
            'data' => $paginate,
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
            $department_ids = EmployeeManageDepartment::where('employee_id', Auth::user()->id)->pluck('department_id')->toArray();
            $query->whereIn('id', $department_ids);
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

        $query = self::filterDate($request, $query);

        return $query->get()->keyBy('employee_id');
    }

    public static function filterDate($request, Builder $query)
    {
        if (isset($request->date_from)) {
            $date_from = \Carbon\Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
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

        $query = self::filterDate($request, $query);

        return $query->groupBy('contractable_id')->get();
    }

    public static function printListData($data)
    {
        $data = $data;
        $rows = '';
        $sum_total = ($data['total']['commission_month'] + $data['total']['commission_quarter'] + $data['total']['diff_employee']);
        foreach ($data['data'] as $index => $department) {
            $employeesArray = $department['employees']->toArray();
            $sum_diff_employee = array_reduce($employeesArray, function ($acc, $cur) {
                return $acc + (floatval($cur['diff_employee'] ?? 0));
            }, 0);
            $sum_commission_month = array_reduce($employeesArray, function ($acc, $cur) {
                return $acc + (floatval($cur['commission_month'] ?? 0));
            }, 0);
            $sum_commission_quarter = array_reduce($employeesArray, function ($acc, $cur) {
                return $acc + (floatval($cur['commission_quarter'] ?? 0));
            }, 0);
            $sum_total_department = ($sum_diff_employee + $sum_commission_month + $sum_commission_quarter);
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $department['department_code']).' - '.str_replace('&', ' &amp; ', $department['department_name']) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($sum_diff_employee ?formatCurrency($sum_diff_employee) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($sum_commission_month ? formatCurrency($sum_commission_month) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($sum_commission_quarter ? formatCurrency($sum_commission_quarter) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($sum_total_department) .'</b></td>';
            $rows .= '</tr>';
            foreach ($department['employees'] as $employeeIndex => $employee) {
                $sum_total_employee = $employee['commission_quarter'] + $employee['commission_month'] + $employee['diff_employee'];
                $rows .= '<tr style="color: #1abc9c;">';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. str_replace('&', ' &amp; ', $employee['employee_code'] ).' - '.str_replace('&', ' &amp; ', $employee['employee_name'] ).'</td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($employee['diff_employee'] ? formatCurrency($employee['diff_employee']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($employee['commission_month'] ? formatCurrency($employee['commission_month']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($employee['commission_quarter'] ? formatCurrency($employee['commission_quarter']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. formatCurrency($sum_total_employee) .'</b></td>';
                $rows .= '</tr>';
            }
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 450px"><b>Nhân viên</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 200px"><b>Thưởng thực hiện hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 200px"><b>Thưởng năng suất tháng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 200px"><b>Thưởng năng suất quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Tổng cộng</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: right" colspan="2"><b>Tổng cộng</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['diff_employee']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['commission_month']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['commission_quarter']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($sum_total) .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
