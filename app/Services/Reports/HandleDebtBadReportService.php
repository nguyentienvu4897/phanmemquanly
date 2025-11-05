<?php
namespace App\Services\Reports;

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\BillCommissionSettlementQuarter;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Support\Facades\DB;

class HandleDebtBadReportService
{

    public function getData($request, $permissions = [], $type = '')
    {

        $query = AccountDetail::from('account_details')
        ->select([
            'account_details.contractable_id',
            'account_details.contractable_type',
            'account_details.contractable_code',
            DB::raw('COALESCE(firm_parent.id, wr_parent.id, account_details.contractable_id) as parent_contractable_id'),
            DB::raw('COALESCE(firm_parent.code, wr_parent.code, account_details.contractable_code) as parent_contractable_code'),
            DB::raw('COALESCE(c.id, c1.id) as customer_id'),
            DB::raw('COALESCE(c.code, c1.code) as customer_code'),
            DB::raw('COALESCE(firm.customer_name, wr.customer_name) as customer_name'),
            DB::raw('COALESCE(dept.id, dept1.id) as department_id'),
            DB::raw('COALESCE(dept.name, dept1.name) as department_name'),
            DB::raw('COALESCE(em_info.code, em_info1.code) as employee_code'),
            DB::raw('COALESCE(em_info.fullname, em_info1.fullname) as employee_name'),
            DB::raw('COALESCE(e.id, e1.id) as employee_id'),
            DB::raw('COALESCE(firm_parent.total_after_vat, wr_parent.total_after_vat, wr.total_after_vat, firm.total_after_vat) as total_after_vat'),
            DB::raw('CASE WHEN (firm.type in (3,6,10) or wr.type = 4) THEN "decrease" ELSE "increase" END as type'),
            DB::raw('COALESCE(firm.company_id, wr.company_id) as company_id'),
            DB::raw('COALESCE(firm.part_id) as part_id'),

            DB::raw("
                (SUM(CASE WHEN account_details.account_id = 243
                    AND account_details.type = 1
                    AND date(account_details.invoiceable_date_accounting) < '$request->date_from'
                THEN account_details.money_value_exchange
                ELSE 0 END)) as debt_begin"),
            DB::raw("
                (SUM(CASE WHEN account_details.account_id = 243
                    AND account_details.type = 2
                    AND date(account_details.invoiceable_date_accounting) < '$request->date_from'
                THEN account_details.money_value_exchange
                ELSE 0 END)) as has_begin"),

            DB::raw("
                (SUM(CASE WHEN account_details.account_id = 243
                    AND account_details.type = 1
                    AND date(account_details.invoiceable_date_accounting) >= '$request->date_from'
                    AND date(account_details.invoiceable_date_accounting) <= '$request->date_to'
                THEN account_details.money_value_exchange
                ELSE 0 END)) as debt"),
            DB::raw("
                (SUM(CASE WHEN account_details.account_id = 243
                    AND account_details.type = 2
                    AND date(account_details.invoiceable_date_accounting) >= '$request->date_from'
                    AND date(account_details.invoiceable_date_accounting) <= '$request->date_to'
                THEN account_details.money_value_exchange
                ELSE 0 END)) as has"),

        ])
        ->leftJoin('firm_contracts as firm', function ($join) {
            $join->on('firm.id', '=', 'account_details.contractable_id')->where('account_details.contractable_type', '=', FirmContract::class);
        })
        ->leftJoin('firm_contracts as firm_parent', 'firm.parent_contract_id', '=', 'firm_parent.id')
        ->leftJoin('customers as c', 'c.id', '=', 'firm.customer_id')
        ->leftJoin('employees as e', 'firm.created_by', '=', 'e.id')
        ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
        ->leftJoin('departments as dept', 'dept.id', '=', 'em_info.department_id')

        ->leftJoin('wr_service_contracts as wr', function ($join) {
            $join->on('wr.id', '=', 'account_details.contractable_id')
            ->where('account_details.contractable_type', '=', WrServiceContract::class);
        })
        ->leftJoin('wr_service_contracts as wr_parent', 'wr_parent.id', '=', 'wr.parent_id')
        ->leftJoin('customers as c1', 'c1.id', '=', 'wr.customer_id')
        ->leftJoin('employees as e1', 'wr.created_by', '=', 'e1.id')
        ->leftJoin('employee_infos as em_info1', 'em_info1.id', '=', 'e1.employee_info_id')
        ->leftJoin('departments as dept1', 'dept1.id', '=', 'em_info1.department_id')

        ->whereIn('account_details.account_id', [243])
        ->whereNotNull('account_details.contractable_id');


        if (isset($request->date_to)) {
            $query->whereDate('account_details.invoiceable_date_accounting', '<=', $request->date_to);
        }

        $query->whereIn('account_details.contractable_type', [FirmContract::class, WrServiceContract::class]);
        $query->groupBy('account_details.contractable_id', 'account_details.contractable_type');
        // group theo hợp đồng gốc
        $query_final = DB::table($query, 'result');
        $select_final = [

            DB::raw("SUM(CASE WHEN result.type = 'increase' THEN result.total_after_vat ELSE -result.total_after_vat END) as total_after_vat"),

            DB::raw("(SUM(CASE WHEN result.type = 'increase' THEN result.debt_begin ELSE -result.debt_begin END)
            - SUM(CASE WHEN result.type = 'increase' THEN result.has_begin ELSE -result.has_begin END)) as begin"),

            DB::raw("SUM(CASE WHEN result.type = 'increase' THEN result.debt ELSE -result.debt END) as debt"),
            DB::raw("SUM(CASE WHEN result.type = 'increase' THEN result.has ELSE -result.has END) as has"),
        ];
        if ($type != 'total') {
            $select_final = array_merge($select_final, [
                'result.parent_contractable_id as contractable_id',
                'result.parent_contractable_code as contractable_code',
                'result.contractable_type as contractable_type',
                'result.customer_id',
                'result.customer_name',
                'result.customer_code',
                'result.department_id',
                'result.department_name',
                'result.employee_code',
                'result.employee_name',
                'result.employee_id',
                'result.company_id',
                'result.department_id',
                'result.part_id',
            ]);
        }

        if ($request->contract_code) {
            $query_final->where('result.parent_contractable_code', 'like', "%$request->contract_code%");
        }

        if ($request->customer_id) {
            $query_final->where('result.customer_id', $request->customer_id);
        }

        $user = auth()->user();
        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query_final->where('result.company_id', $user->info->company_id);
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $query_final->where('result.department_id', $user->info->department_id);
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query_final->where('result.part_id', $user->info->part_id);
        } else {
            $query_final->where('result.employee_id', $user->id);
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            if ($request->company_id) {
                $query_final->where('result.company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query_final->where('result.department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query_final->where('result.part_id', $request->part_id);
            }
        }

        if ($request->employee_id) {
            $query_final->where('result.employee_id', $request->employee_id);
        }

        if ($type == 'total') {
            return $query_final->select($select_final)->first();
        }

        return $query_final->select($select_final)->groupBy('result.parent_contractable_id', 'result.contractable_type')
        ->havingRaw('(begin + debt + has) > 0')
            ->orderBy('result.department_id', 'desc')->get();
    }



    public function render1($data, $summary)
    {

        $departments = [];
        foreach ($data as $item) {
            $department_id = $item->department_id;

            if ($department_id) {
                if (isset($departments[$department_id])) {
                    $departments[$department_id]['total_after_vat'] += $item->total_after_vat;
                    $departments[$department_id]['begin'] += $item->begin;
                    $departments[$department_id]['debt'] += $item->debt;
                    $departments[$department_id]['has'] += $item->has;
                } else {
                    $departments[$department_id] = [
                        'index' => $summary[$department_id]['index'] ?? 0,
                        'name' => $item->department_name,
                        'total_after_vat' => $item->total_after_vat ?? 0,
                        'begin' => $item->begin ?? 0,
                        'debt' => $item->debt ?? 0,
                        'has' => $item->has ?? 0,
                        'employees' => []
                    ];
                }
                $summary_employees = $summary[$department_id]['employees'] ?? [];

                $employees = $departments[$department_id]['employees'];
                if (isset($employees[$item->employee_id])) {
                    $employees[$item->employee_id]['total_after_vat'] += $item->total_after_vat;
                    $employees[$item->employee_id]['begin'] += $item->begin;
                    $employees[$item->employee_id]['debt'] += $item->debt;
                    $employees[$item->employee_id]['has'] += $item->has;
                } else {
                    $employees[$item->employee_id] =  [
                        'index' => $summary_employees[$item->employee_id]['index'] ?? 0,
                        'id' => $item->employee_id,
                        'code' => $item->employee_code,
                        'name' => $item->employee_name,
                        'begin' => $item->begin ?? 0,
                        'debt' => $item->debt ?? 0,
                        'has' => $item->has ?? 0,
                        'total_after_vat' => $item->total_after_vat ?? 0,
                        'customers' => []
                    ];
                }
                $departments[$department_id]['employees'] = $employees;
                $summary_customers = $summary[$department_id]['employees'][$item->employee_id]['customers'] ?? [];

                $customers = $departments[$department_id]['employees'][$item->employee_id]['customers'];
                if (isset($customers[$item->customer_id])) {
                    $customers[$item->customer_id]['total_after_vat'] += $item->total_after_vat;
                    $customers[$item->customer_id]['begin'] += $item->begin;
                    $customers[$item->customer_id]['debt'] += $item->debt;
                    $customers[$item->customer_id]['has'] += $item->has;
                } else {
                    $customers[$item->customer_id] =  [
                        'index' => $summary_customers[$item->customer_id]['index'] ?? 0,
                        'id' => $item->customer_id,
                        'code' => $item->customer_code,
                        'name' => $item->customer_name,
                        'begin' => $item->begin ?? 0,
                        'debt' => $item->debt ?? 0,
                        'has' => $item->has ?? 0,
                        'total_after_vat' => $item->total_after_vat ?? 0,
                        'contracts' => []
                    ];
                }
                $departments[$department_id]['employees'][$item->employee_id]['customers'] = $customers;
                $summary_contracts = $summary[$department_id]['employees'][$item->employee_id]['customers'][$item->customer_id]['contracts'] ?? [];
                $contract = [
                    'index' => $summary_contracts[$item->contractable_id.'-'.$item->contractable_type]['index'] ?? 0,
                    'contractable_id' => $item->contractable_id,
                    'contractable_code' => $item->contractable_code,
                    'contractable_type' => $item->contractable_type,
                    'begin' => $item->begin ?? 0,
                    'debt' => $item->debt ?? 0,
                    'has' => $item->has ?? 0,
                    'total_after_vat' => $item->total_after_vat ?? 0,
                ];

                array_push($departments[$department_id]['employees'][$item->employee_id]['customers'][$item->customer_id]['contracts'], $contract);

            }
        }

        foreach ($departments as $key => $department) {
            foreach ($department['employees'] as $key2 => $employee) {
                $departments[$key]['employees'][$key2]['customers'] = array_values($employee['customers']);
            }
            $departments[$key]['employees'] = array_values($departments[$key]['employees']);
        }
        return collect(array_values($departments));
    }

    public function render2($data, $summary)
    {

        $customers = [];
        foreach ($data as $item) {
            $customer_id = $item->customer_id;

            if ($customer_id) {
                if (isset($customers[$customer_id])) {
                    $customers[$customer_id]['total_after_vat'] += $item->total_after_vat;
                    $customers[$customer_id]['begin'] += $item->begin;
                    $customers[$customer_id]['debt'] += $item->debt;
                    $customers[$customer_id]['has'] += $item->has;
                } else {
                    $customers[$customer_id] = [
                        'index' => $summary[$customer_id]['index'] ?? 0,
                        'name' => $item->customer_name,
                        'code' => $item->customer_code,
                        'total_after_vat' => $item->total_after_vat ?? 0,
                        'begin' => $item->begin ?? 0,
                        'debt' => $item->debt ?? 0,
                        'has' => $item->has ?? 0,
                        'contracts' => []
                    ];
                }
                $summary_contracts = $summary[$customer_id]['contracts'] ?? [];

                $contract = [
                    'index' => $summary_contracts[$item->contractable_id.'-'.$item->contractable_type]['index'] ?? 0,
                    'contractable_id' => $item->contractable_id,
                    'contractable_code' => $item->contractable_code,
                    'contractable_type' => $item->contractable_type,
                    'employee_code' => $item->employee_code,
                    'employee_id' => $item->employee_id,
                    'employee_name' => $item->employee_name,
                    'begin' => $item->begin ?? 0,
                    'debt' => $item->debt ?? 0,
                    'has' => $item->has ?? 0,
                    'total_after_vat' => $item->total_after_vat ?? 0,
                ];

                array_push($customers[$customer_id]['contracts'], $contract);

            }
        }

        return collect(array_values($customers));
    }

    public function getIndex ($data, $request) {
        $summary = [];
        if ($request->type == 1) {
            foreach ($data as $item) {
                $department_id = $item->department_id;
                if ($department_id) {
                    if (!isset($summary[$department_id])) {
                        $summary[$department_id] = ['index' => count($summary) + 1, 'employees' => []];
                    }
                    $employees = $summary[$department_id]['employees'];
                    if (!isset($employees[$item->employee_id])) {
                        $employees[$item->employee_id] = ['index' => count($employees) + 1, 'customers' => []];
                    }
                    $summary[$department_id]['employees'] = $employees;
                    $customers = $summary[$department_id]['employees'][$item->employee_id]['customers'];
                    if (!isset($customers[$item->customer_id])) {
                        $customers[$item->customer_id] = ['index' => count($customers) + 1, 'contracts' => []];
                    }
                    $summary[$department_id]['employees'][$item->employee_id]['customers'] = $customers;

                    $contracts = $summary[$department_id]['employees'][$item->employee_id]['customers'][$item->customer_id]['contracts'];
                    if (!isset($contracts[$item->contractable_id.'-'.$item->contractable_type])) {
                        $contracts[$item->contractable_id.'-'.$item->contractable_type] = ['index' => count($contracts) + 1];
                    }
                    $summary[$department_id]['employees'][$item->employee_id]['customers'][$item->customer_id]['contracts'] = $contracts;
                }
            }
        }
        if ($request->type == 2) {
            foreach ($data as $item) {
                $customer_id = $item->customer_id;
                if ($customer_id) {
                    if (!isset($summary[$customer_id])) {
                        $summary[$customer_id] = ['index' => count($summary) + 1, 'contracts' => []];
                    }

                    $contracts = $summary[$customer_id]['contracts'];
                    if (!isset($contracts[$item->contractable_id.'-'.$item->contractable_type])) {
                        $contracts[$item->contractable_id.'-'.$item->contractable_type] = ['index' => count($contracts) + 1];
                    }
                    $summary[$customer_id]['contracts'] = $contracts;
                }
            }
        }

        return $summary;
    }

    public function getTable($data, $type)
    {
        $rows = '';
        if ($type == 2) {
            foreach ($data['data'] as $index => $customer) {
                $rows .= '<tr style="font-size:18px;">';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $customer['code'] ) .' - '. str_replace('&', ' &amp; ', $customer['name'] ).'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b></b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($customer['total_after_vat'] != 0 ? formatCurrency($customer['total_after_vat']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($customer['begin'] != 0 ? formatCurrency($customer['begin']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($customer['debt'] != 0 ? formatCurrency($customer['debt']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($customer['has'] != 0 ? formatCurrency(- $customer['has']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($customer['begin'] + $customer['debt'] - $customer['has'] != 0 ? formatCurrency($customer['begin'] + $customer['debt'] - $customer['has']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($customer['employees'] as $contractIndex => $contract) {
                    $rows .= '<tr style="font-size:15px;">';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;"><b>'. ($index + 1).'.'. ($contractIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #007bff; text-align: left;">'. str_replace('&', ' &amp; ', $contract['contractable_code'] ) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $contract['employee_code'] ) .' - '. str_replace('&', ' &amp; ', $contract['employee_name'] ).'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;"><b>'. ($contract['total_after_vat'] != 0 ? formatCurrency($contract['total_after_vat'], 1) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;"><b>'. ($contract['begin'] != 0 ? formatCurrency($contract['begin']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;"><b>'. ($contract['debt'] != 0 ? formatCurrency($contract['debt']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;"><b>'. ($contract['has'] != 0 ? formatCurrency(-($contract['has'])) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;"><b>'. ($contract['begin'] + $contract['debt'] - $contract['has'] != 0 ? formatCurrency($contract['begin'] + $contract['debt'] - $contract['has']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                }
            }
        } else {
            foreach ($data['data'] as $index => $department) {
                $rows .= '<tr style="font-size:18px;">';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['total_after_vat'] != 0 ? formatCurrency($department['total_after_vat']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['begin'] != 0 ? formatCurrency($department['begin']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['debt'] != 0 ? formatCurrency($department['debt']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['has'] != 0 ? formatCurrency(- $department['has']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['begin'] + $department['debt'] - $department['has'] != 0 ? formatCurrency($department['begin'] + $department['debt'] - $department['has']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($department['employees'] as $employeeIndex => $employee) {
                    $rows .= '<tr style="font-size:15px;">';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;"><b>'. ($index + 1).'.'. ($employeeIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. str_replace('&', ' &amp; ', $employee['code'] ) .' - '. str_replace('&', ' &amp; ', $employee['name'] ).'</td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;"><b>'. ($employee['total_after_vat'] != 0 ? formatCurrency($employee['total_after_vat'], 1) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;"><b>'. ($employee['begin'] != 0 ? formatCurrency($employee['begin']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;"><b>'. ($employee['debt'] != 0 ? formatCurrency($employee['debt']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;"><b>'. ($employee['has'] != 0 ? formatCurrency(-($employee['has'])) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;"><b>'. ($employee['begin'] + $employee['debt'] - $employee['has'] != 0 ? formatCurrency($employee['begin'] + $employee['debt'] - $employee['has']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($employee['customers'] as $customerIndex => $customer) {
                        $rows .= '<tr style="font-size:15px;">';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1).'.'. ($employeeIndex + 1) .'.'. ($customerIndex + 1) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $customer['code'] ) .' - '. str_replace('&', ' &amp; ', $customer['name'] ).'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($customer['total_after_vat'] != 0 ? formatCurrency($customer['total_after_vat'], 1) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($customer['begin'] != 0 ? formatCurrency($customer['begin']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($customer['debt'] != 0 ? formatCurrency($customer['debt']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($customer['has'] != 0 ? formatCurrency(-($customer['has'])) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($customer['begin'] + $customer['debt'] - $customer['has'] != 0 ? formatCurrency($customer['begin'] + $customer['debt'] - $customer['has']) : '-') .'</td>';
                        $rows .= '</tr>';
                        foreach ($customer['contracts'] as $contractIndex => $contract) {
                            $rows .= '<tr style="font-size:14px;">';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1) .'.'. ($customerIndex + 1) .'.'. ($contractIndex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; color: #007bff; text-align: left;">'. str_replace('&', ' &amp; ', $contract['contractable_code'] ) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($contract['total_after_vat'] != 0 ? formatCurrency($contract['total_after_vat'], 1) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($contract['begin'] != 0 ? formatCurrency($contract['begin']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['debt'] != 0 ? formatCurrency($contract['debt']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['has'] != 0 ? formatCurrency(-($contract['has'])) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['begin'] + $contract['debt'] - $contract['has'] != 0 ? formatCurrency($contract['begin'] + $contract['debt'] - $contract['has']) : '-') .'</td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }
        }


        $title_contract = '';
        $title_colspan = 2;
        if ($type == 2) {
            $title_contract = '<td style="border: 1px solid black; text-align: center; width: 320px"><b>Hợp đồng</b></td>';
            $title_colspan = 3;
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    '.$title_contract.'
                    <td style="border: 1px solid black; text-align: center; width: 320px"><b>Nhân viên</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị hợp đồng thực tế</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Số dư đầu kì</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Phát sinh tăng trong kì</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Phát sinh giảm trong kì</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Số dư cuối kì</b></td>
                </tr>
                <tr style="font-size:18px;">
                    <td style="border: 1px solid black; text-align: center" colspan="'.$title_colspan.'"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['total_after_vat']) != 0 ? formatCurrency($data['total']['total_after_vat']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['begin']) != 0 ? formatCurrency($data['total']['begin']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['debt']) != 0 ? formatCurrency($data['total']['debt']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['has']) != 0 ? formatCurrency(- $data['total']['has']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['begin'] + $data['total']['debt'] - ($data['total']['has'])) .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
