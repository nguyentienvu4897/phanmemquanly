<?php
namespace App\Services\BillCommissionSettlementQuarter;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractEmployee;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class BillCommissionSettlementQuarterService {

    public function getDataAdBonusByContract($request = null, $permissions = [], $type_return = 'array')
       {
           $works = Work::getByCode();
           $query = AccountDetail::query()->with(['contractable'])
               ->select([
                   'contractable_id',
                   'contractable_type',
                   'contract_type',
                   DB::raw("(SUM(CASE WHEN work_id = ".$works['TTHHD']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TTHHD']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_cost"),

                   DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),

                   DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter")
               ]);

           $query->where('account_id', 117);

           if (count($permissions) > 0) {
               $query = self::permissionsByContract($request, $query, $permissions);
           } else {
               $query = self::filterCommon($request, $query);
           }

           $query->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class]);

           $query = self::filterDate($request, $query);

           $query = self::groupQuery($query);

           $query->havingRaw('(commission_cost + commission_month + commission_quarter) != 0');

           return self::returnByGroup($request, $query, $type_return);
       }


    public static function getDataAdBonusByContractEmployee($request = null, $permissions = [], $type_return = 'array')
    {
        $works  = Work::getByCode();
        $query = AccountDetail::query()->with(['contractable.customer', 'obj_employee.info'])
            ->select([
                'contractable_id',
                'contractable_type',
                'employee_id',

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TTHHD']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TTHHD']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_cost"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND account_id = 117 AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter")

            ]);
        $query->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->where('account_id', 117);

        if (count($permissions) > 0) {
            $query = self::permissionsByContract($request, $query, $permissions);
        } else {
            $query = self::filterCommon($request,  $query);
        }

        $query = self::filterDate($request, $query);

        $query = self::groupQuery($query, 'contract_employee');

        return self::returnByGroup($request, $query, $type_return);
    }

    public static function permissionsByContract($request, Builder $query, $permissions, $contractable_type = [FirmContract::class, WrServiceContract::class])
    {
        $user = auth()->user();
        $query->whereIn('account_details.contractable_type', $contractable_type);

        if (@$request->contract_code) {
            $query->where('account_details.contractable_code', 'like', "%$request->contract_code%");
        }

        if (@$request->customer_id) {
            $query->where('account_details.contract_customer_id', $request->customer_id);
        }

        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query->where('account_details.employee_company_id', $user->info->company_id);
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $query->where('account_details.employee_department_id', $user->info->department_id);
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query->where('account_details.employee_part_id', $user->info->part_id);
        } else {
            $query->where('account_details.employee_id', $user->id);
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            if ($request->company_id) {
                $query->where('account_details.employee_company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query->where('account_details.employee_department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query->where('account_details.employee_part_id', $request->part_id);
            }
        }

        if ($request->employee_id) {
            $query->where('account_details.employee_id', $request->employee_id);
        }

        return $query;
    }

    public static function filterCommon($request, Builder $query)
    {
        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->department_id) {
            $query->where('employee_department_id', $request->department_id);
        }

        if ($request->company_id) {
            $query->where('employee_company_id', $request->company_id);
        }

        $query->whereNotNull('contractable_type');

        return $query;
    }

    public static function filterDate($request, Builder $query)
    {

        if (isset($request->date_from)) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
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

    public static function groupQuery($query, $type_group = null)
    {
        if ($type_group == 'invoiceable') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type,'-',account_details.invoiceable_id,'-',account_details.invoiceable_type) as key_group"),

            ])->whereIn('account_details.invoiceable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.invoiceable_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.invoiceable_id', 'account_details.invoiceable_type');
        } else if ($type_group == 'invoice_employee') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type,'-',account_details.invoiceable_id,'-',account_details.invoiceable_type, '-', account_details.employee_id) as key_group"),

            ])->whereIn('account_details.invoiceable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.invoiceable_id')
                ->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.invoiceable_id', 'account_details.invoiceable_type', 'account_details.employee_id');
        } else if ($type_group == 'invoice_employee_revenue') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type,'-',account_details.invoiceable_id,'-',account_details.invoiceable_type, '-', account_details.employee_id) as key_group"),

            ])->whereIn('account_details.invoiceable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.invoiceable_id')
                ->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.invoiceable_id', 'account_details.invoiceable_type', 'account_details.employee_id');
        } else if ($type_group == 'invoice_employee_all') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type,'-',COALESCE(`billable_id`,`invoiceable_id`),'-',COALESCE(`billable_type`,`invoiceable_type`),'-', account_details.employee_id) as key_group"),
            ])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.invoiceable_id')
                ->whereNotNull('account_details.employee_id')
                ->where(function ($sql) {
                    $sql->whereIn('account_details.invoiceable_type', [ProductExport::class, BorrowSell::class])->orWhereIn('account_details.billable_type', [ProductExport::class, BorrowSell::class]);
                })
                ->whereNotIn('account_details.invoiceable_type', [ClosingEntry::class])
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.invoiceable_id', 'account_details.invoiceable_type', 'account_details.employee_id', 'account_details.billable_id', 'account_details.billable_type');
        } else if ($type_group == 'billable') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type, '-', account_details.billable_id, '-', account_details.billable_type) as key_group"),
            ])->whereIn('account_details.billable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotIn('account_details.invoiceable_type', [ClosingEntry::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.billable_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.billable_id', 'account_details.billable_type');
        } else if ($type_group == 'bill_employee') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type, '-', account_details.billable_id, '-', account_details.billable_type, '-', account_details.employee_id) as key_group"),
            ])->whereIn('account_details.billable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotIn('account_details.invoiceable_type', [ClosingEntry::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.billable_id')
                ->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.billable_id', 'account_details.billable_type', 'account_details.employee_id');
        } else if ($type_group == 'bill_employee_revenue') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type, '-', account_details.billable_id, '-', account_details.billable_type, '-', account_details.employee_id) as key_group"),
            ])->whereIn('account_details.billable_type', [ProductExport::class, BorrowSell::class])
                ->whereNotIn('account_details.invoiceable_type', [ClosingEntry::class])
                ->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.billable_id')
                ->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.billable_id', 'account_details.billable_type', 'account_details.employee_id');
        } else if ($type_group == 'contract_employee') {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type, '-', account_details.employee_id) as key_group"),
            ])->whereNotNull('account_details.contractable_id')
                ->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.employee_id');
        } else if ($type_group == 'employee') {
            $query = $query->addSelect([
                'account_details.employee_id',
                'account_details.employee_id as key_group'
            ])->whereNotNull('account_details.employee_id')
                ->groupBy('account_details.employee_id');
        } else  {
            $query = $query->addSelect([
                DB::raw("CONCAT(account_details.contractable_id,'-', account_details.contractable_type) as key_group"),
            ])->whereNotNull('account_details.contractable_id')
                ->groupBy('account_details.contractable_id', 'account_details.contractable_type');
        }
        return $query;
    }

    public static function returnByGroup($request = null, $query, $type_return = 'array')
    {
        if ($type_return == 'paginate') {
            return $query->paginate($request->per_page, '', 'page', $request->current_page);;
        } else if ($type_return == 'collection') {
            return $query->get()->keyBy('key_group');
        } else if ($type_return == 'first') {
            $result = $query->first();
            return $result  ? $result->toArray() : [];
        } else {
            return $query->get()->keyBy('key_group')->toArray();
        }
    }

}
