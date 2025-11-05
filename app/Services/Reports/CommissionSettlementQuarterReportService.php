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

class CommissionSettlementQuarterReportService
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

                DB::raw("(SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TVC']." THEN ac.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac.type = 1 AND ac.account_id = 117 AND ac.work_id = ".$works['TVC']." THEN ac.money_value_exchange ELSE 0 END)) as delivery_money"),

                DB::raw("(SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TTHHD']." THEN ac.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac.type = 1 AND ac.account_id = 117 AND ac.work_id = ".$works['TTHHD']." THEN ac.money_value_exchange ELSE 0 END)) as diff_employee_amount"),

                DB::raw("(SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TNST']." THEN ac.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac.type = 1 AND ac.account_id = 117 AND ac.work_id = ".$works['TNST']." THEN ac.money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TNSQ']." THEN ac.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac.type = 1 AND ac.account_id = 117 AND ac.work_id = ".$works['TNSQ']." THEN ac.money_value_exchange ELSE 0 END)) as commission_quarter"),

                DB::raw("SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TT']." THEN ac.money_value_exchange ELSE 0 END) as commission_bonus_quarter"),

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

            if (strlen($request->has_invoice) && $request->has_invoice == 1) {
                $query->where('firm.has_invoice', $request->has_invoice);
            }
            if (strlen($request->has_invoice) && $request->has_invoice == 0) {
                $query->where(function ($q) use ($request) {
                    $q->where('firm.has_invoice', $request->has_invoice)->orWhereNull('firm.has_invoice');
                });
            }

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
                    'sce.commission_sale',
                    'scd.month_employee_amount',
                    'scd.department_id',
                    'sc.code as settlement_code',
                    'sc.id as settlement_id',
                    'sc.handover_date',
                    'sc.latest_payment_date',
                    DB::raw('((sce.commission_sale_percent / 100) * (scd.month_employee_percent / 100) * sc.amount_interest) as amount_interest'),
                    DB::raw('((fsad.after_commission_percent - scd.after_commission_percent) / 100 * sce.commission_sale * scd.after_settlement_employee_percent / 100) as minus_overdue')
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
                    'sc2.id as settlement_id',
                    'sc2.code as settlement_code',
                    'sc2.handover_date',
                    'sc2.latest_payment_date',
                    DB::raw('(scd2.month_department_lead_percent / 100 * sc2.amount_interest) as amount_interest'),
                    DB::raw('((fsad2.after_commission_percent - scd2.after_commission_percent) / 100 * scd2.commission_sale * scd2.after_settlement_department_lead_percent / 100) as minus_overdue')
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
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('firm_support_accounting_employees as fsce')
            ->select([
                'fsce.contractable_id',
                'fsce.employee_id',
                'fsce.commission_sale',
                'fsad.month_employee_amount'
                ])
            ->leftJoin('firm_support_accounting_departments as fsad', 'fsad.id', '=', 'fsce.firm_support_accounting_department_id')
            ->leftJoin('firm_support_accounting as fsa', 'fsa.id', '=', 'fsad.firm_support_accounting_id')
            ->where('fsce.contractable_type', FirmContract::class)
            ->groupBy('fsce.contractable_id', 'fsce.employee_id');
        }, 'firm_sa', function ($join) {
            $join->on('ac.contractable_id', '=', 'firm_sa.contractable_id')
            ->on('ac.employee_id', '=', 'firm_sa.employee_id');
        });
        $select = [
            'ac.*',
            DB::raw('round(COALESCE(settlement_firm.month_employee_amount, firm_sa.month_employee_amount)) as month_employee_amount'),
            DB::raw('round(COALESCE(settlement_firm.commission_sale, firm_sa.commission_sale)) as commission_sale'),
            DB::raw('round(ac.commission_month / COALESCE(settlement_firm.month_employee_amount, firm_sa.month_employee_amount, 0) * COALESCE(settlement_firm.commission_sale, firm_sa.commission_sale, 0)) as standard_month'),
            DB::raw('round(settlement_firm.commission_sale) as standard_quarter'),
            DB::raw('round(COALESCE(settlement_firm.amount_interest, settlement_firm_lead.amount_interest, 0)) as amount_interest'),
            DB::raw('round(COALESCE(settlement_firm.minus_overdue, settlement_firm_lead.minus_overdue, 0)) as minus_overdue'),
            DB::raw('COALESCE(settlement_firm.settlement_id, settlement_firm_lead.settlement_id) as settlement_id'),
            DB::raw('COALESCE(settlement_firm.settlement_code, settlement_firm_lead.settlement_code) as settlement_code'),
            DB::raw('COALESCE(settlement_firm.handover_date, settlement_firm_lead.handover_date) as handover_date'),
            DB::raw('COALESCE(settlement_firm.latest_payment_date, settlement_firm_lead.latest_payment_date) as latest_payment_date'),
            DB::raw('COALESCE(ac.commission_month,0) + COALESCE(ac.commission_quarter,0) as total_commission')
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

                DB::raw("(SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TVC']." THEN ac.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac.type = 1 AND ac.account_id = 117 AND ac.work_id = ".$works['TVC']." THEN ac.money_value_exchange ELSE 0 END)) as delivery_money"),

                DB::raw("(SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TTHHD']." THEN ac.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac.type = 1 AND ac.account_id = 117 AND ac.work_id = ".$works['TTHHD']." THEN ac.money_value_exchange ELSE 0 END)) as diff_employee_amount"),

                DB::raw("(SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TNST']." THEN ac.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac.type = 1 AND ac.account_id = 117 AND ac.work_id = ".$works['TNST']." THEN ac.money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TNSQ']." THEN ac.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac.type = 1 AND ac.account_id = 117 AND ac.work_id = ".$works['TNSQ']." THEN ac.money_value_exchange ELSE 0 END)) as commission_quarter"),

                DB::raw("SUM(CASE WHEN ac.account_id = 117 AND ac.type = 2 AND ac.work_id = ".$works['TT']." THEN ac.money_value_exchange ELSE 0 END) as commission_bonus_quarter"),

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

        if (strlen($request->has_invoice) && $request->has_invoice == 1) {
            $query->where('wr.has_invoice', $request->has_invoice);
        }
        if (strlen($request->has_invoice) && $request->has_invoice == 0) {
            $query->where(function ($q) use ($request) {
                $q->where('wr.has_invoice', $request->has_invoice)->orWhereNull('wr.has_invoice');
            });
        }

        $query = $this->filterAcc($request, $query, $permissions);

        $query->groupBy('ac.contractable_id', 'ac.employee_id')
            ->orderBy('ac.employee_department_id', 'desc');
        }, 'ac')
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('settlement_contract_employees as sce')
                ->select([
                    'sce.contractable_id',
                    'sce.employee_id',
                    'sce.commission_sale',
                    'scd.month_employee_amount',
                    'scd.department_id',
                    'sc.id as settlement_id',
                    'sc.code as settlement_code',
                    'sc.handover_date',
                    'sc.latest_payment_date',
                    DB::raw('((sce.commission_sale_percent / 100) * (scd.month_employee_percent / 100) * sc.amount_interest) as amount_interest'),
                    DB::raw('((wrsad.after_commission_percent - scd.after_commission_percent) / 100 * sce.commission_sale * scd.after_settlement_employee_percent / 100) as minus_overdue')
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
                    'sc2.id as settlement_id',
                    'sc2.code as settlement_code',
                    'sc2.handover_date',
                    'sc2.latest_payment_date',
                    DB::raw('(scd2.month_department_lead_percent / 100 * sc2.amount_interest) as amount_interest'),
                    DB::raw('((wrsad2.after_commission_percent - scd2.after_commission_percent) / 100 * scd2.commission_sale * scd2.after_settlement_department_lead_percent / 100) as minus_overdue')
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
            })
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('wr_support_accounting_employees as wrsae')
                ->select([
                    'wrsae.contractable_id',
                    'wrsae.employee_id',
                    'wrsae.commission_sale',
                    'wrsad.month_employee_amount'
                    ])
                ->where('wrsae.contractable_type', WrServiceContract::class)
                ->leftJoin('wr_support_accounting_departments as wrsad', 'wrsad.id', '=', 'wrsae.wr_support_accounting_department_id')
                ->leftJoin('wr_support_accounting as wrsa', 'wrsa.id', '=', 'wrsad.wr_support_accounting_id')
                ->groupBy('wrsae.contractable_id', 'wrsae.employee_id');
            }, 'wr_sa', function ($join) {
                $join->on('ac.contractable_id', '=', 'wr_sa.contractable_id')
                ->on('ac.employee_id', '=', 'wr_sa.employee_id');
            });

            $select = [
                'ac.*',
                DB::raw('round(COALESCE(settlement_firm.month_employee_amount,wr_sa.month_employee_amount)) as month_employee_amount'),
                DB::raw('round(COALESCE(settlement_firm.commission_sale, wr_sa.commission_sale)) as commission_sale'),
                DB::raw('round(ac.commission_month / COALESCE(settlement_firm.month_employee_amount, wr_sa.month_employee_amount, 0) * COALESCE(settlement_firm.commission_sale, wr_sa.commission_sale, 0)) as standard_month'),
                DB::raw('round(settlement_firm.commission_sale) as standard_quarter'),
                DB::raw('round(COALESCE(settlement_firm.amount_interest, settlement_firm_lead.amount_interest, 0)) as amount_interest'),
                DB::raw('round(COALESCE(settlement_firm.minus_overdue, settlement_firm_lead.minus_overdue, 0)) as minus_overdue'),

                DB::raw('COALESCE(settlement_firm.settlement_id, settlement_firm_lead.settlement_id) as settlement_id'),
                DB::raw('COALESCE(settlement_firm.settlement_code, settlement_firm_lead.settlement_code) as settlement_code'),
                DB::raw('COALESCE(settlement_firm.handover_date, settlement_firm_lead.handover_date) as handover_date'),
                DB::raw('COALESCE(settlement_firm.latest_payment_date, settlement_firm_lead.latest_payment_date) as latest_payment_date'),
                DB::raw('COALESCE(ac.commission_month,0) + COALESCE(ac.commission_quarter,0) as total_commission')
            ];

            return $result->select($select);
    }

    public function getData ($request, $permissions = [], $type = '') {
        $works = Work::query()->pluck('id', 'code')->toArray();
        $firm = $this->getDataFirm($request, $permissions, $works);
        $wr = $this->getDataWr($request, $permissions, $works);
        $result = DB::table($firm->unionAll($wr), 'result');
        if ($type != 'detail') {
            $select_final = [
                DB::raw('SUM(result.delivery_money) as delivery_money'),
                DB::raw('SUM(result.commission_month) as commission_month'),
                DB::raw('SUM(result.commission_quarter) as commission_quarter'),
                DB::raw('SUM(result.total_commission) as total_commission'),
                DB::raw('SUM(result.diff_employee_amount) as diff_employee_amount'),
                DB::raw('SUM(result.commission_bonus_quarter) as commission_bonus_quarter'),
                DB::raw('SUM(result.standard_month) as standard_month'),
                DB::raw('SUM(result.standard_quarter) as standard_quarter'),
                DB::raw('SUM(result.amount_interest) as amount_interest'),
                DB::raw('SUM(result.minus_overdue) as minus_overdue'),
                'result.employee_id',
                'result.employee_name',
                'result.employee_department_id',
                'result.department_id',
                'result.department_name',
                'result.employee_code',
                'result.employee_name',
            ];
            $result = $result->groupBy('employee_id')->orderBy('department_id')->orderBy('employee_id');
            if ($request->period) {
                $result->leftJoinSub(function ($q4) use ($permissions, $request) {
                    $q4->from('bill_commission_settlement_quarter_employees as csq_employee')
                    ->select([
                        'csq_employee.progressive_approval_percent',
                        'csq_employee.employee_id'
                    ]);
                    $q4->leftJoin('bill_commission_settlement_quarters as csq', 'csq_employee.bill_commission_settlement_quarter_id', '=', 'csq.id')
                        ->where('csq.status', BillCommissionSettlementQuarter::STATUS_CREATED);
                    if ($permissions['is_all_company']) {
                    } else if ($permissions['is_company']) {
                        $q4->where('csq_employee.employee_company_id', auth()->user()->info->company_id);
                    } else if ($permissions['is_department']) {
                        $q4->where('csq_employee.employee_department_id', auth()->user()->info->department_id);
                    } else if ($permissions['is_part']) {
                        $q4->where('csq_employee.employee_part_id', auth()->user()->info->part_id);
                    } else {
                        $q4->where('csq_employee.employee_id', auth()->user()->id);
                    }

                    if ($request->company_id || $request->department_id || $request->part_id) {
                        if ($request->company_id) {
                            $q4->where('csq_employee.employee_company_id', $request->company_id);
                        }
                        if ($request->department_id) {
                            $q4->where('csq_employee.employee_department_id', $request->department_id);
                        }
                        if ($request->part_id) {
                            $q4->where('csq_employee.employee_part_id', $request->part_id);
                        }
                    }

                    if ($request->date_from) {
                        $q4->where('csq.date_accounting', '>=',$request->date_from);
                    }
                    if ($request->date_to) {
                        $q4->where('csq.date_accounting', '<=', $request->date_to);
                    }
                    $q4->groupBy('csq_employee.employee_id');

                }, 'progressive', function ($join) {
                    $join->on('result.employee_id', '=', 'progressive.employee_id');
                });
                $select_final[] = 'progressive.progressive_approval_percent';
            }
            $result = $result->select($select_final);
        }


        return $result->get();
    }



    public function render($data)
    {

        $departments = [];
        foreach ($data as $item) {
            $department_id = $item->department_id;

            if ($department_id) {
                if (isset($departments[$department_id])) {
                    $departments[$department_id]['standard_month'] += $item->standard_month;
                    $departments[$department_id]['standard_quarter'] += $item->standard_quarter;
                    $departments[$department_id]['delivery_money'] += $item->delivery_money;
                    $departments[$department_id]['diff_employee_amount'] += $item->diff_employee_amount;
                    $departments[$department_id]['commission_month'] += $item->commission_month;
                    $departments[$department_id]['commission_quarter'] += $item->commission_quarter;
                    $departments[$department_id]['sum_commission'] += ($item->commission_month + $item->commission_quarter);
                    $departments[$department_id]['commission_bonus_quarter'] += $item->commission_bonus_quarter;
                    $departments[$department_id]['amount_interest'] += $item->amount_interest ?? 0;
                    $departments[$department_id]['minus_overdue'] += $item->minus_overdue ?? 0;
                    $departments[$department_id]['total_income'] += ($item->diff_employee_amount + $item->commission_month + $item->commission_quarter + $item->commission_bonus_quarter + $item->delivery_money) ?? 0;
                } else {
                    $departments[$department_id] = [
                        'department_id' => $item->department_id,
                        'name' => $item->department_name,
                        'standard_month' => $item->standard_month,
                        'standard_quarter' => $item->standard_quarter,
                        'delivery_money' => $item->delivery_money ?? 0,
                        'diff_employee_amount' => $item->diff_employee_amount ?? 0,
                        'commission_month' => $item->commission_month ?? 0,
                        'commission_quarter' => $item->commission_quarter ?? 0,
                        'sum_commission' => ($item->commission_month ?? 0) + ($item->commission_quarter ?? 0),
                        'commission_bonus_quarter' => $item->commission_bonus_quarter ?? 0,
                        'total_income' => ($item->diff_employee_amount + $item->commission_month + $item->commission_quarter + $item->commission_bonus_quarter + $item->delivery_money) ?? 0,
                        'amount_interest' => $item->amount_interest ?? 0,
                        'minus_overdue' => $item->minus_overdue ?? 0,
                        'employees' => []
                    ];
                }
                $employee = [
                    'employee_id' => $item->employee_id,
                    'code' => $item->employee_code,
                    'name' => $item->employee_name,
                    'standard_month' => $item->standard_month,
                    'standard_quarter' => $item->standard_quarter,
                    'delivery_money' => $item->delivery_money ?? 0,
                    'diff_employee_amount' => $item->diff_employee_amount ?? 0,
                    'commission_month' => $item->commission_month ?? 0,
                    'commission_quarter' => $item->commission_quarter ?? 0,
                    'sum_commission' => ($item->commission_month ?? 0) + ($item->commission_quarter ?? 0),
                    'commission_bonus_quarter' => $item->commission_bonus_quarter ?? 0,
                    'total_income' => ($item->diff_employee_amount + $item->commission_month + $item->commission_quarter + $item->commission_bonus_quarter + $item->delivery_money) ?? 0,
                    'amount_interest' => $item->amount_interest ?? 0,
                    'minus_overdue' => $item->minus_overdue ?? 0,
                    'progressive_approval_percent' => $item->progressive_approval_percent ?? 0
                ];

                array_push($departments[$department_id]['employees'], $employee);
            }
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

}
