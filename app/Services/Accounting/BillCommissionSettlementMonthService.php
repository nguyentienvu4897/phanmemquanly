<?php
namespace App\Services\Accounting;

use App\Contract;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BillCommissionSettlementMonthService
{

    public function __construct()
    {

    }

    public function getDataSettlement($request) {
        $permissions = [
            'is_all_company' => true
        ];

        $data_contracts = AccountDetail::getCommissionEmployee($request, $permissions, 'contract_employee');
        $data_invoices = AccountDetail::getCommissionEmployee($request, $permissions, 'invoice_employee');
        $data_bills = AccountDetail::getCommissionEmployee($request, $permissions, 'bill_employee');

        $contracts = self::getCommissionEmployeeContracts($request);
        $rule_contracts = self::getCommissionEmployeeRuleContracts($request);
        $collections = $contracts->union($rule_contracts)->get()->unique('key_group');

        $employees = [];
        foreach ($collections as $key => $item) {
            if ($item->contract_type == 3) {
                $data_invoice = $data_invoices[$item->key_group] ?? null;
                $data_bill = $data_bills[$item->key_group] ?? null;
                $commission_month = ($data_invoice['has_3524_month'] ?? 0) + ($data_bill['has_3524_month'] ?? 0);
                if ($commission_month <= 0) {
                    $collections->forget($key);
                    continue;
                }

                if (!isset($employees[$item->employee_id])) {
                    $employees[$item->employee_id] = [
                        'employee_id' =>  $item->employee_id,
                        'employee_name' => $item->employee_name,
                        'employee_code' => $item->employee_code,
                        'contracts' => []
                    ];
                }
                $employees[$item->employee_id]['contracts'][] = [
                    'contractable_id' => $item->contractable_id,
                    'contractable_type' => $item->contractable_type,
                    'contractable_code' => $item->contractable_code,
                    'contract_type' => $item->contract_type,
                    'customer_id' => $item->customer_id,
                    'customer_name' => $item->customer_name,
                    'customer_code' => $item->customer_code,
                    'exportable_id' => $item->exportable_id,
                    'exportable_type' => $item->exportable_type,
                    'exportable_code' => $item->exportable_code,
                    'exportable_request_id' => $item->exportable_request_id,
                    'exportable_request_code' => $item->exportable_request_code,
                    'exportable_date_accounting' => $item->exportable_date_accounting,
                    'commission_month' => $commission_month
                ];

            } else {
                $data_contract = $data_contracts[$item->key_group] ?? null;
                $commission_month = $data_contract['has_3524_month'] ?? 0;
                if ($commission_month <= 0) {
                    $collections->forget($key);
                    continue;
                }

                if (!isset($employees[$item->employee_id])) {
                    $employees[$item->employee_id] = [
                        'employee_id' =>  $item->employee_id,
                        'employee_name' => $item->employee_name,
                        'employee_code' => $item->employee_code,
                        'contracts' => []
                    ];
                }
                $employees[$item->employee_id]['contracts'][] = [
                    'contractable_id' => $item->contractable_id,
                    'contractable_type' => $item->contractable_type,
                    'contractable_code' => $item->contractable_code,
                    'customer_id' => $item->customer_id,
                    'customer_name' => $item->customer_name,
                    'customer_code' => $item->customer_code,
                    'commission_month' => $commission_month
                ];

            }

        }

        return collect(array_values($employees));
    }

    public static function getCommissionEmployeeContracts($request)
    {
        $query = DB::table('account_details as ad')
            ->select([
            'ad.employee_id as employee_id',
            'ad.contractable_id as contractable_id',
            'ad.contractable_type as contractable_type',
            'ad.contractable_code as contractable_code',
            DB::raw("COALESCE(ad.billable_id,ad.invoiceable_id) as exportable_id"),
            DB::raw("COALESCE(ad.billable_type,ad.invoiceable_type) as exportable_type"),
            DB::raw("COALESCE(pe1.product_export_request_id,br1.borrow_sell_request_id,pe.product_export_request_id,br.borrow_sell_request_id) as exportable_request_id"),
            DB::raw("COALESCE(pe1.approved_time,br1.created_at, pe.approved_time, br.created_at) as exportable_date_accounting"),
            DB::raw("COALESCE(pe1.code,br1.code, pe.code, br.code) as exportable_code"),
            DB::raw("COALESCE(per1.code,brr1.code, per.code, brr.code) as exportable_request_code"),
            'ad.contract_type as contract_type',
            'cus.fullname as customer_name',
            'cus.code as customer_code',
            'cus.id as customer_id',
            'em_info.fullname as employee_name',
            'em_info.code as employee_code',
            DB::raw("CONCAT(ad.contractable_id,'-', ad.contractable_type,'-', ad.employee_id) as key_group"),
        ])
        ->leftJoin('customers as cus', 'ad.contract_customer_id', '=', 'cus.id')
        ->leftJoin('departments as dept', 'ad.employee_department_id', '=', 'dept.id')
        ->leftJoin('employees as em', 'ad.employee_id', '=', 'em.id')
        ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')

        ->leftJoin('product_exports as pe', function ($join) {
            $join->on('ad.invoiceable_id', '=', 'pe.id')->where('ad.invoiceable_type', '=', ProductExport::class);
        })->leftJoin('product_export_requests as per', 'pe.product_export_request_id', '=', 'per.id')


        ->leftJoin('borrow_sells as br', function ($join) {
            $join->on('ad.invoiceable_id', '=', 'br.id')->where('ad.invoiceable_type', '=', BorrowSell::class);
        })->leftJoin('borrow_sell_requests as brr', 'br.borrow_sell_request_id', '=', 'brr.id')


        ->leftJoin('product_exports as pe1', function ($join) {
            $join->on('ad.billable_id', '=', 'pe1.id')->where('ad.billable_type', '=', ProductExport::class);
        })->leftJoin('product_export_requests as per1', 'pe1.product_export_request_id', '=', 'per1.id')

        ->leftJoin('borrow_sells as br1', function ($join) {
            $join->on('ad.billable_id', '=', 'br1.id')->where('ad.billable_type', '=', BorrowSell::class);
        })->leftJoin('borrow_sell_requests as brr1', 'br1.borrow_sell_request_id', '=', 'brr1.id');

        if (isset($request->date_to)) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23:59:59');
            $query->where('ad.invoiceable_date_accounting', '<=', $date_to);
        }

        $query->whereIn('ad.contractable_type', [FirmContract::class]);

        if ($request->department_settlement_id || $request->part_settlement_id) {
            if ($request->department_settlement_id) {
                $query->where('ad.employee_department_id', $request->department_settlement_id);
            }
            if ($request->department_part_id) {
                $query->where('ad.employee_part_id', $request->department_part_id);
            }
        }

        $query->whereNotIn('ad.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->whereIn('ad.account_id', [148])
            ->whereNotNull('ad.employee_id')
            ->where(function ($sql) {
                $sql->where('ad.contract_type','!=', 3)->orWhereNull('ad.contract_type');
            })->orderBy('ad.employee_department_id', 'desc')
            ->where('work_id', 4)
            ->groupBy('ad.employee_id', 'ad.contractable_id', 'ad.contractable_type');
        return $query;
    }

    public static function getCommissionEmployeeRuleContracts($request)
    {
        $query = DB::table('account_details as ad')
            ->select([
                'ad.employee_id as employee_id',
                'ad.contractable_id as contractable_id',
                'ad.contractable_type as contractable_type',
                'ad.contractable_code as contractable_code',
                DB::raw("COALESCE(ad.billable_id,ad.invoiceable_id) as exportable_id"),
                DB::raw("COALESCE(ad.billable_type,ad.invoiceable_type) as exportable_type"),
                DB::raw("COALESCE(pe1.product_export_request_id,br1.borrow_sell_request_id,pe.product_export_request_id,br.borrow_sell_request_id) as exportable_request_id"),
                DB::raw("COALESCE(pe1.approved_time,br1.created_at, pe.approved_time, br.created_at) as exportable_date_accounting"),
                DB::raw("COALESCE(pe1.code,br1.code, pe.code, br.code) as exportable_code"),
                DB::raw("COALESCE(per1.code,brr1.code, per.code, brr.code) as exportable_request_code"),
                'ad.contract_type as contract_type',
                'cus.fullname as customer_name',
                'cus.code as customer_code',
                'cus.id as customer_id',
                'em_info.fullname as employee_name',
                'em_info.code as employee_code',
                DB::raw("CONCAT(ad.contractable_id,'-', ad.contractable_type,'-',COALESCE(ad.billable_id,ad.invoiceable_id),'-',COALESCE(ad.billable_type,ad.invoiceable_type),'-', ad.employee_id) as key_group"),
            ]);
        $query->leftJoin('customers as cus', 'ad.contract_customer_id', '=', 'cus.id')
        ->leftJoin('departments as dept', 'ad.employee_department_id', '=', 'dept.id')
        ->leftJoin('employees as em', 'ad.employee_id', '=', 'em.id')
        ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')

        ->leftJoin('product_exports as pe', function ($join) {
            $join->on('ad.invoiceable_id', '=', 'pe.id')->where('ad.invoiceable_type', '=', ProductExport::class);
        })->leftJoin('product_export_requests as per', 'pe.product_export_request_id', '=', 'per.id')


        ->leftJoin('borrow_sells as br', function ($join) {
            $join->on('ad.invoiceable_id', '=', 'br.id')->where('ad.invoiceable_type', '=', BorrowSell::class);
        })->leftJoin('borrow_sell_requests as brr', 'br.borrow_sell_request_id', '=', 'brr.id')


        ->leftJoin('product_exports as pe1', function ($join) {
            $join->on('ad.billable_id', '=', 'pe1.id')->where('ad.billable_type', '=', ProductExport::class);
        })->leftJoin('product_export_requests as per1', 'pe1.product_export_request_id', '=', 'per1.id')

        ->leftJoin('borrow_sells as br1', function ($join) {
            $join->on('ad.billable_id', '=', 'br1.id')->where('ad.billable_type', '=', BorrowSell::class);
        })->leftJoin('borrow_sell_requests as brr1', 'br1.borrow_sell_request_id', '=', 'brr1.id');

        if (isset($request->date_to)) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23:59:59');
            $query->where('ad.invoiceable_date_accounting', '<=', $date_to);
        }

        $query->whereIn('ad.contractable_type', [FirmContract::class]);

        if ($request->department_settlement_id || $request->part_settlement_id) {
            if ($request->department_settlement_id) {
                $query->where('ad.employee_department_id', $request->department_settlement_id);
            }
            if ($request->department_part_id) {
                $query->where('ad.employee_part_id', $request->department_part_id);
            }
        }

        $query->whereNotNull('ad.contractable_id')
            ->whereNotNull('ad.invoiceable_id')
            ->whereNotNull('ad.employee_id')
            ->where(function ($sql) {
                $sql->whereIn('ad.invoiceable_type', [ProductExport::class, BorrowSell::class])->orWhereIn('ad.billable_type', [ProductExport::class, BorrowSell::class]);
            })
            ->whereIn('ad.account_id', [148])
            ->where('ad.contract_type', 3)
            ->where('work_id', 4)
            ->orderBy('ad.employee_department_id', 'desc')
            ->groupBy('ad.employee_id', 'ad.contractable_id', 'ad.contractable_type', 'ad.invoiceable_id', 'ad.invoiceable_type','ad.billable_id','ad.billable_type');
        return $query;
    }
}
