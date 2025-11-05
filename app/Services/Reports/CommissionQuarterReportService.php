<?php
namespace App\Services\Reports;

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\BillCommissionSettlementQuarter;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractEmployee;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CommissionQuarterReportService
{

    public function getDataFirm($request, $permissions = [], $works)
    {
        $result = AccountDetail::fromSub(function($query) use ($request, $works, $permissions) {
            $query->from('account_details as ac')
            ->select([
                'ac.employee_id',
                'ac.employee_department_id',
                'dept.id as department_id',
                'dept.name as department_name',
                'dept.department_lead_id as department_lead_id',
                'em_info.code as employee_code',
                'em_info.fullname as employee_name',
                'ac.contractable_id',
                'ac.contractable_type',
                'ac.contractable_code',
                'firm.customer_id as customer_id',
                'c.code as customer_code',
                'firm.customer_name as customer_name',

                DB::raw("(SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TTHHD']." THEN ac.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac.type = 1 AND ac.account_id = 117 AND ac.work_id = ".$works['TTHHD']." THEN ac.money_value_exchange ELSE 0 END)) as diff_employee_amount"),

            ])
            ->leftJoin('departments as dept', 'ac.employee_department_id', '=', 'dept.id')
            ->leftJoin('employees as em', 'ac.employee_id', '=', 'em.id')
            ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
            ->whereNotIn('ac.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->where('ac.account_id', 117)
            ->whereNotNull('ac.contractable_id')
            ->where('ac.contractable_type', FirmContract::class)
            ->whereNotNull('ac.employee_id')
            ->leftJoin('firm_contracts as firm', function ($join) {
                $join->on('firm.id', '=', 'ac.contractable_id')->where('ac.contractable_type', FirmContract::class);
            })->leftJoin('customers as c', 'c.id', '=', 'firm.customer_id');


            $query = $this->filterAcc($request, $query, $permissions);

            $query->groupBy('ac.contractable_id', 'ac.employee_id')
                ->orderBy('ac.employee_department_id', 'desc');
            }, 'ac')
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('settlement_contract_employees as sce')
                ->select([
                    'sce.contractable_id',
                    'sce.contractable_type',
                    'sce.employee_id',
                    'sce.commission_sale', // doanh so tinh thuong nang suat quy
                    'scd.department_id',
                    DB::raw('scd.after_settlement_employee_amount * sce.commission_sale_percent / 100 as commission_quater_real'), // thuong nang suat quy thực tế
                    DB::raw('sce.commission_sale * fsad.after_commission_percent / 100 * fsad.after_settlement_employee_percent / 100 as commission_quarter_estimate') // thưởng năng suất quý dự toán
                    ])
                ->leftJoin('settlement_contract_departments as scd', 'scd.id', '=', 'sce.settlement_contract_department_id')
                ->leftJoin('firm_settlement_contract_detail as fscd', 'fscd.id', '=', 'scd.firm_settlement_contract_detail_id')
                ->leftJoin('settlement_contracts as sc', 'sc.id', '=', 'fscd.settlement_contract_id')

                ->leftJoin('firm_support_accounting_departments as fsad', function ($join) {
                    $join->on('fsad.contractable_id', '=', 'scd.contractable_id')
                    ->where('fsad.contractable_type', FirmContract::class)
                    ->on('fsad.department_id', '=', 'scd.department_id');
                })

                ->where('fscd.type', 2)
                ->where('sc.date_accounting', '>=', $request->date_from)
                ->where('sc.date_accounting', '<=', $request->date_to)
                ->where('sce.contractable_type', FirmContract::class)
                ->whereNotNull('sce.settlement_contract_id')
                ->groupBy('sce.contractable_id', 'sce.employee_id');
            }, 'settlement_firm', function ($join) {
                $join->on('ac.contractable_id', '=', 'settlement_firm.contractable_id')
                ->on('ac.employee_id', '=', 'settlement_firm.employee_id');
            })

        ->leftJoinSub(function ($q) use ($request) {
            $q->from('settlement_contract_departments as scd2')
                ->select([
                    'scd2.contractable_id',
                    'scd2.department_id',
                    'scd2.commission_sale', // doanh số tính thưởng năng suất quý
                    DB::raw('scd2.after_settlement_department_lead_amount as commission_quater_real'), // thưởng năng suất quý thực tế
                    DB::raw('scd2.commission_sale * fsad2.after_commission_percent / 100 * fsad2.after_settlement_department_lead_percent / 100 as commission_quarter_estimate') // thưởng năng suất quý dự toán
                    ])
                ->leftJoin('firm_settlement_contract_detail as fscd2', 'fscd2.id', '=', 'scd2.firm_settlement_contract_detail_id')
                ->leftJoin('settlement_contracts as sc2', 'sc2.id', '=', 'fscd2.settlement_contract_id')

                ->leftJoin('firm_support_accounting_departments as fsad2', function ($join) {
                    $join->on('fsad2.contractable_id', '=', 'scd2.contractable_id')
                    ->where('fsad2.contractable_type', FirmContract::class)
                    ->on('fsad2.department_id', '=', 'scd2.department_id');
                })

                ->where('fscd2.type', 2)
                ->where('scd2.contractable_type', FirmContract::class)
                ->where('sc2.date_accounting', '>=', $request->date_from)
                ->where('sc2.date_accounting', '<=', $request->date_to)
                ->whereNotNull('scd2.settlement_contract_id')
                ->groupBy('scd2.contractable_id', 'scd2.department_id');
            }, 'settlement_firm_lead', function ($join) {
            $join->on('ac.contractable_id', '=', 'settlement_firm_lead.contractable_id')
            ->on('ac.department_id', '=', 'settlement_firm_lead.department_id');
        });

        // ->leftJoinSub(function ($q) use ($request) {
        //     $q->from('firm_support_accounting_employees as fsce')
        //     ->select([
        //         'fsce.contractable_id',
        //         'fsce.employee_id',
        //         DB::raw('settlement_firm.commission_sale * fsad.after_commission_percent / 100 * fsad.after_settlement_employee_percent / 100 as commission_quarter_estimate'), // thưởng năng suất quý dự toán
        //         ])
        //     ->leftJoin('firm_support_accounting_departments as fsad', 'fsad.id', '=', 'fsce.firm_support_accounting_department_id')
        //     ->where('fsce.contractable_type', FirmContract::class)
        //     ->groupBy('fsce.contractable_id', 'fsce.employee_id');
        // }, 'firm_sa', function ($join) {
        //     $join->on('ac.contractable_id', '=', 'firm_sa.contractable_id')
        //     ->on('ac.employee_id', '=', 'firm_sa.employee_id');
        // })

        // ->leftJoinSub(function ($q) use ($request) {
        //     $q->from('firm_support_accounting_departments as fsad1')
        //     ->select([
        //         DB::raw('fsad1.contractable_id'),
        //         'fsad1.department_id',
        //         DB::raw('settlement_firm_lead.commission_sale * fsad1.after_commission_percent / 100 * fsad1.after_settlement_department_lead_percent / 100 as commission_quarter_estimate') // thưởng năng suất quý dự toán
        //         ])
        //     ->where('fsad1.contractable_type', FirmContract::class)
        //     ->leftJoin('firm_contracts as firm1', 'firm1.id', '=', 'fsad1.contractable_id')
        //     ->groupBy('fsad1.contractable_id', 'fsad1.department_id');
        // }, 'firm_sa_lead', function ($join) {
        //     $join->on('ac.contractable_id', '=', 'firm_sa_lead.contractable_id')
        //     ->on('ac.department_id', '=', 'firm_sa_lead.department_id');
        // });
        $select = [
            'ac.*',
            DB::raw('round(COALESCE(settlement_firm.commission_sale, settlement_firm_lead.commission_sale)) as commission_sale'),
            DB::raw('round(COALESCE(settlement_firm.commission_quarter_estimate, settlement_firm_lead.commission_quarter_estimate)) as commission_quarter_estimate'),
            DB::raw('round(COALESCE(settlement_firm.commission_quater_real, settlement_firm_lead.commission_quater_real)) as commission_quater_real'),
            DB::raw('ac.diff_employee_amount + round(COALESCE(settlement_firm.commission_quater_real, settlement_firm_lead.commission_quater_real)) as total'),
            DB::raw('round(COALESCE(settlement_firm.commission_quarter_estimate, settlement_firm_lead.commission_quarter_estimate)) - round(COALESCE(settlement_firm.commission_quater_real, settlement_firm_lead.commission_quater_real)) as overdue')
        ];

        return $result->select($select);
    }

    public function getDataWr($request, $permissions = [], $works)
    {
        $result = AccountDetail::fromSub(function($query) use ($request, $works, $permissions) {
            $query->from('account_details as ac')
            ->select([
                'ac.employee_id',
                'ac.employee_department_id',
                'dept.id as department_id',
                'dept.name as department_name',
                'dept.department_lead_id as department_lead_id',
                'em_info.code as employee_code',
                'em_info.fullname as employee_name',
                'ac.contractable_id',
                'ac.contractable_type',
                'ac.contractable_code',
                'wr.customer_id as customer_id',
                'wr.customer_code as customer_code',
                'wr.customer_name as customer_name',

                DB::raw("(SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TTHHD']." THEN ac.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac.type = 1 AND ac.account_id = 117 AND ac.work_id = ".$works['TTHHD']." THEN ac.money_value_exchange ELSE 0 END)) as diff_employee_amount"),


            ])
        ->leftJoin('departments as dept', 'ac.employee_department_id', '=', 'dept.id')
        ->leftJoin('employees as em', 'ac.employee_id', '=', 'em.id')
        ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
        ->whereNotIn('ac.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
        ->where('ac.account_id', 117)
        ->whereNotNull('ac.contractable_id')
        ->where('ac.contractable_type', WrServiceContract::class)
        ->whereNotNull('ac.employee_id')
        ->leftJoin('wr_service_contracts as wr', function ($join) {
            $join->on('wr.id', '=', 'ac.contractable_id')->where('ac.contractable_type', '=', WrServiceContract::class);
        });

        $query = $this->filterAcc($request, $query, $permissions);

        $query->groupBy('ac.contractable_id', 'ac.employee_id')
            ->orderBy('ac.employee_department_id', 'desc');
        }, 'ac')
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('settlement_contract_employees as sce')
                ->select([
                    'sce.contractable_id',
                    'sce.contractable_type',
                    'sce.employee_id',
                    'sce.commission_sale', // doanh so tinh thuong nang suat quy
                    'scd.department_id',
                    DB::raw('scd.after_settlement_employee_amount * sce.commission_sale_percent / 100 as commission_quater_real'), // thuong nang suat quy thực tế
                    DB::raw('sce.commission_sale * wrsad.after_commission_percent / 100 * wrsad.after_settlement_employee_percent / 100 as commission_quarter_estimate') // thưởng năng suất quý dự toán
                    ])
                ->leftJoin('settlement_contract_departments as scd', 'scd.id', '=', 'sce.settlement_contract_department_id')
                ->leftJoin('wr_settlement_contract_details as wrscd', 'wrscd.id', '=', 'scd.wr_settlement_contract_detail_id')
                ->leftJoin('settlement_contracts as sc', 'sc.id', '=', 'wrscd.settlement_contract_id')

                ->leftJoin('wr_support_accounting_departments as wrsad', function ($join) {
                    $join->on('wrsad.contractable_id', '=', 'scd.contractable_id')
                    ->on('wrsad.department_id', '=', 'scd.department_id');
                })
                ->where('wrscd.type', 2)
                ->where('sc.date_accounting', '>=', $request->date_from)
                ->where('sc.date_accounting', '<=', $request->date_to)
                ->where('sce.contractable_type', WrServiceContract::class)
                ->whereNotNull('sce.settlement_contract_id')
                ->groupBy('sce.contractable_id', 'sce.employee_id');
            }, 'settlement_firm', function ($join) {
                $join->on('ac.contractable_id', '=', 'settlement_firm.contractable_id')
                ->on('ac.employee_id', '=', 'settlement_firm.employee_id');
            })
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('settlement_contract_departments as scd2')
                ->select([
                    'scd2.contractable_id',
                    'scd2.department_id',
                    'scd2.commission_sale', // doanh số tính thưởng năng suất quý
                    DB::raw('scd2.after_settlement_department_lead_amount as commission_quater_real'), // thưởng năng suất quý thực tế
                    DB::raw('scd2.commission_sale * wrsad2.after_commission_percent / 100 * wrsad2.after_settlement_department_lead_percent / 100 as commission_quarter_estimate') // thưởng năng suất quý dự toán
                    ])
                ->leftJoin('wr_settlement_contract_details as wrscd2', 'wrscd2.id', '=', 'scd2.wr_settlement_contract_detail_id')
                ->leftJoin('settlement_contracts as sc2', 'sc2.id', '=', 'wrscd2.settlement_contract_id')

                ->leftJoin('wr_support_accounting_departments as wrsad2', function ($join) {
                    $join->on('wrsad2.contractable_id', '=', 'scd2.contractable_id')
                    ->on('wrsad2.department_id', '=', 'scd2.department_id');
                })

                ->where('scd2.contractable_type', WrServiceContract::class)
                ->where('wrscd2.type', 2)
                ->where('sc2.date_accounting', '>=', $request->date_from)
                ->where('sc2.date_accounting', '<=', $request->date_to)
                ->whereNotNull('scd2.settlement_contract_id')
                ->groupBy('scd2.contractable_id', 'scd2.department_id');
            }, 'settlement_firm_lead', function ($join) {
                $join->on('ac.contractable_id', '=', 'settlement_firm_lead.contractable_id')
                ->on('ac.department_id', '=', 'settlement_firm_lead.department_id');
            });
            // ->leftJoinSub(function ($q) use ($request) {
            //     $q->from('wr_support_accounting_employees as wrsae')
            //     ->select([
            //         'wrsae.contractable_id',
            //         'wrsae.employee_id',
            //         DB::raw('settlement_firm.commission_sale * wrsad.after_commission_percent / 100 * wrsad.after_settlement_employee_percent / 100 as commission_quarter_estimate') // thưởng năng suất quý dự toán
            //         ])
            //     ->where('wrsae.contractable_type', WrServiceContract::class)
            //     ->leftJoin('wr_support_accounting_departments as wrsad', 'wrsad.id', '=', 'wrsae.wr_support_accounting_department_id')
            //     ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'wrsae.contractable_id')
            //     ->groupBy('wrsae.contractable_id', 'wrsae.employee_id');
            // }, 'wr_sa', function ($join) {
            //     $join->on('ac.contractable_id', '=', 'wr_sa.contractable_id')
            //     ->on('ac.employee_id', '=', 'wr_sa.employee_id');
            // })
            // ->leftJoinSub(function ($q) use ($request) {
            //     $q->from('wr_support_accounting_departments as wrsad1')
            //     ->select([
            //         'wrsad1.contractable_id',
            //         'wrsad1.department_id',
            //         DB::raw('settlement_firm_lead.commission_sale * wrsad1.after_commission_percent / 100 * wrsad1.after_settlement_department_lead_percent / 100 as commission_quarter_estimate') // thưởng năng suất quý dự toán
            //         ])
            //     ->where('wrsad1.contractable_type', WrServiceContract::class)
            //     ->leftJoin('wr_service_contracts as wr1', 'wr1.id', '=', 'wrsad1.contractable_id')
            //     ->groupBy('wrsad1.contractable_id', 'wrsad1.department_id');
            // }, 'wr_sa_lead', function ($join) {
            //     $join->on('ac.contractable_id', '=', 'wr_sa_lead.contractable_id')
            //     ->on('ac.department_id', '=', 'wr_sa_lead.department_id');
            // });

            $select = [
                'ac.*',
                DB::raw('round(COALESCE(settlement_firm.commission_sale, settlement_firm_lead.commission_sale)) as commission_sale'),
                DB::raw('round(COALESCE(settlement_firm.commission_quarter_estimate, settlement_firm_lead.commission_quarter_estimate)) as commission_quarter_estimate'),
                DB::raw('round(COALESCE(settlement_firm.commission_quater_real, settlement_firm_lead.commission_quater_real)) as commission_quater_real'),
                DB::raw('ac.diff_employee_amount + round(COALESCE(settlement_firm.commission_quater_real, settlement_firm_lead.commission_quater_real)) as total'),
                DB::raw('round(COALESCE(settlement_firm.commission_quarter_estimate, settlement_firm_lead.commission_quarter_estimate)) - round(COALESCE(settlement_firm.commission_quater_real, settlement_firm_lead.commission_quater_real)) as overdue')
            ];

            return $result->select($select);
    }

    public function getData ($request, $permissions = []) {
        $works = Work::query()->pluck('id', 'code')->toArray();
        $firm = $this->getDataFirm($request, $permissions, $works);
        $wr = $this->getDataWr($request, $permissions, $works);
        $result = $firm->unionAll($wr)->orderBy('department_id')->orderBy('employee_id');

        return $result->get();
    }



    public function render($data)
    {
        $departments = [];
        foreach ($data as $item) {
            $department_id = $item->department_id;

            if ($department_id) {
                if (isset($departments[$department_id])) {
                    $departments[$department_id]['commission_sale'] += $item->commission_sale;
                    $departments[$department_id]['commission_quarter_estimate'] += $item->commission_quarter_estimate;
                    $departments[$department_id]['commission_quater_real'] += $item->commission_quater_real;
                    $departments[$department_id]['total'] += $item->total;
                    $departments[$department_id]['overdue'] += $item->overdue;
                    $departments[$department_id]['diff_employee_amount'] += $item->diff_employee_amount;
                } else {
                    $departments[$department_id] = [
                        'department_id' => $item->department_id,
                        'department_name' => $item->department_name,
                        'diff_employee_amount' => $item->diff_employee_amount,
                        'commission_sale' => $item->commission_sale,
                        'commission_quarter_estimate' => $item->commission_quarter_estimate,
                        'commission_quater_real' => $item->commission_quater_real ?? 0,
                        'total' => $item->total,
                        'overdue' => $item->overdue,
                        'employees' => []
                    ];
                }
                if (isset($departments[$department_id]['employees'][$item->employee_id])) {
                    $departments[$department_id]['employees'][$item->employee_id]['commission_sale'] += $item->commission_sale;
                    $departments[$department_id]['employees'][$item->employee_id]['commission_quarter_estimate'] += $item->commission_quarter_estimate;
                    $departments[$department_id]['employees'][$item->employee_id]['commission_quater_real'] += $item->commission_quater_real;
                    $departments[$department_id]['employees'][$item->employee_id]['total'] += $item->total;
                    $departments[$department_id]['employees'][$item->employee_id]['overdue'] += $item->overdue;
                    $departments[$department_id]['employees'][$item->employee_id]['diff_employee_amount'] += $item->diff_employee_amount;

                } else {
                    $departments[$department_id]['employees'][$item->employee_id] = [
                        'employee_id' => $item->employee_id,
                        'employee_code' => $item->employee_code,
                        'employee_name' => $item->employee_name,
                        'commission_sale' => $item->commission_sale,
                        'commission_quarter_estimate' => $item->commission_quarter_estimate,
                        'commission_quater_real' => $item->commission_quater_real ?? 0,
                        'total' => $item->total ?? 0,
                        'overdue' => $item->overdue ?? 0,
                        'diff_employee_amount' => $item->diff_employee_amount ?? 0,
                        'contracts' => []
                    ];
                }

                $contract = [
                    'contractable_id' => $item->contractable_id,
                    'contractable_type' => $item->contractable_type,
                    'contractable_code' => $item->contractable_code,
                    'customer_code' => $item->customer_code,
                    'customer_name' => $item->customer_name,
                    'commission_sale' => $item->commission_sale,
                    'commission_quarter_estimate' => $item->commission_quarter_estimate ?? 0,
                    'commission_quater_real' => $item->commission_quater_real ?? 0,
                    'total' => $item->total ?? 0,
                    'overdue' => $item->overdue ?? 0,
                    'diff_employee_amount' => $item->diff_employee_amount ?? 0,
                ];

                array_push($departments[$department_id]['employees'][$item->employee_id]['contracts'], $contract);
            }
        }
        foreach ($departments as $key => $item) {
            $departments[$key]['employees'] = array_values($departments[$key]['employees']);
        }
        return collect(array_values($departments));
    }



    public function filterAcc ($request, $query, $permissions) {
        $user = auth()->user();

        if (isset($request->date_from)) {
            $query->whereDate('ac.invoiceable_date_accounting', '>=', $request->date_from);
        }
        if (isset($request->date_to)) {
            $query->whereDate('ac.invoiceable_date_accounting', '<=', $request->date_to);
        }

        if ($request->contract_code) {
            $query->where('ac.contractable_code', 'like', "%$request->contract_code%");
        }

        if ($request->customer_id) {
            $query->where('ac.contract_customer_id', $request->customer_id);
        }

        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query->where('ac.employee_company_id', $user->info->company_id);
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $department_ids = EmployeeManageDepartment::query()
            ->where('employee_id', auth()->user()->id)
            ->pluck('department_id')
            ->toArray();
            $query->whereIn('ac.employee_department_id', $department_ids);
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query->where('ac.employee_part_id', $user->info->part_id);
        } else {
            $query->where('ac.employee_id', $user->id);
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            if ($request->company_id) {
                $query->where('ac.employee_company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query->where('ac.employee_department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query->where('ac.employee_part_id', $request->part_id);
            }
        }

        if ($request->employee_id) {
            $query->where('ac.employee_id', $request->employee_id);
        }

        return $query;
    }

    public static function printListData($data)
    {
        // dd($data);
        $rows = '';
        foreach ($data['data'] as $index => $department) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left" colspan="2"><b>'. str_replace('&', ' &amp; ', $department['department_name']) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_sale'] != 0 ? formatCurrency($department['commission_sale']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['diff_employee_amount'] != 0 ? formatCurrency($department['diff_employee_amount']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_quarter_estimate'] != 0 ? formatCurrency($department['commission_quarter_estimate']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_quater_real'] != 0 ? formatCurrency($department['commission_quater_real']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['total'] != 0 ? formatCurrency($department['total']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['overdue'] != 0 ? formatCurrency($department['overdue']) : '-') .'</b></td>';
            $rows .= '</tr>';
            foreach ($department['employees'] as $employeeIndex => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. str_replace('&', ' &amp; ', $employee['employee_code'] ).' - '.str_replace('&', ' &amp; ', $employee['employee_name'] ).'</td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;"></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($employee['commission_sale'] != 0 ? formatCurrency($employee['commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($employee['diff_employee_amount'] != 0 ? formatCurrency($employee['diff_employee_amount']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($employee['commission_quarter_estimate'] != 0 ? formatCurrency($employee['commission_quarter_estimate']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($employee['commission_quater_real'] != 0 ? formatCurrency($employee['commission_quater_real']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($employee['total'] != 0 ? formatCurrency($employee['total']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($employee['overdue'] != 0 ? formatCurrency($employee['overdue']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($employee['contracts'] as $contractIndex => $contract) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1).'.'. ($contractIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $contract['contractable_code'] ) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $contract['customer_name'] ) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['commission_sale'] != 0 ? formatCurrency($contract['commission_sale']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['diff_employee_amount'] != 0 ? formatCurrency($contract['diff_employee_amount']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['commission_quarter_estimate'] != 0 ? formatCurrency($contract['commission_quarter_estimate']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['commission_quater_real'] != 0 ? formatCurrency($contract['commission_quater_real']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['total'] != 0 ? formatCurrency($contract['total']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['overdue'] != 0 ? formatCurrency($contract['overdue']) : '-') .'</td>';
                    $rows .= '</tr>';
                }
            }
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size:11px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 250px"><b>Nhân viên</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 450px"><b>Khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>DS tiêu chuẩn tính thưởng NS quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Thưởng thực hiện hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Thưởng năng suất quý theo dự toán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Thưởng năng suất quý thực tế</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Tổng thưởng theo quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Thưởng năng suất quý bị trừ quá hạn</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="3"><b>Tổng cộng</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'.($data['total']['commission_sale'] != 0 ? formatCurrency($data['total']['commission_sale']) : '-').'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'.($data['total']['diff_employee_amount'] != 0 ? formatCurrency($data['total']['diff_employee_amount']) : '-').'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'.($data['total']['commission_quarter_estimate'] != 0 ? formatCurrency($data['total']['commission_quarter_estimate']) : '-').'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'.($data['total']['commission_quater_real'] != 0 ? formatCurrency($data['total']['commission_quater_real']) : '-').'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'.($data['total']['total'] != 0 ? formatCurrency($data['total']['total']) : '-').'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'.($data['total']['overdue'] != 0 ? formatCurrency($data['total']['overdue']) : '-').'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

}
