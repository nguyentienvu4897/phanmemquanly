<?php

namespace App\Services\SaleReport;

use App\Contract;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\Part;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class CustomerDebtDetailByEmployeeService
{
    /**
     * @param Request $request
     * @return array
     */
    public function getData($request, $get_all = false)
    {
        if (!empty($request->input('current_page'))) {
            $page = $request->input('current_page');
        } else {
            $page = "1";
        }
        $perPage = $request->input('per_page');
        $offset = ($page - 1) * $perPage;

        $account_id = 21; // tài khoản 131
        $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_ids = array_merge([$account_id], $account_children_ids);

        $start_date = (new Carbon($request->startDate))->format('Y-m-d');

        $query = AccountDetail::query()
            ->select([
                'customer_id',
                'contract_created_by',
                'contractable_id',
                'contractable_type',
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning','App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN money_value_exchange ELSE 0 END) as total_payable")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN money_value_exchange ELSE 0 END) as total_payable_has")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN money_value_exchange ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport') THEN money_value_exchange ELSE 0 END) as total_paid")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN money_value_exchange ELSE 0 END) as adjust_has")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_debt_1311")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value_exchange ELSE 0 END) as sum_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value_exchange ELSE 0 END) as sum_has"))
            ])
            ->with([
                'customer' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'contract_employee_create' => withInfo(),
                'contractable' => function ($q) {
                    $q->select(['id', 'code']);
                },
            ])
            ->whereNotNull('customer_id')
            ->whereNotNull('contract_created_by')
            ->where('money_value_exchange', '>', 0)
            ->whereIn('account_id', $account_ids);

        $query = $this->filter($query, $request);
        $query->groupBy('contract_created_by', 'contractable_id', 'contractable_type');

        if(!empty($request->amount_left_to_pay)) {
            if($request->amount_left_to_pay == 2) {
                $query = $query->havingRaw('sum_debt -
                sum_has + total_payable - total_payable_has + adjust_debt -
                total_returned - total_returned_debt - adjust_has - total_paid + total_debt_1311 > 0 ');
            } elseif ($request->amount_left_to_pay == 3) {
                $query = $query->havingRaw('sum_debt -
                sum_has + total_payable - total_payable_has + adjust_debt -
                total_returned - total_returned_debt - adjust_has - total_paid + total_debt_1311 < 0 ');
            }
        }

        $rawQuery = AccountDetail::getSql($query);
        $total = DB::table(DB::raw("(" . $rawQuery . ") as item"))
            ->whereRaw(DB::raw('sum_debt - sum_has + total_payable + total_payable_has + adjust_debt + total_returned + total_returned_debt + adjust_has + total_paid + total_debt_1311 <> 0'))
            ->count();

        $collections = $query
            ->havingRaw('sum_debt - sum_has + total_payable + total_payable_has + adjust_debt + total_returned + total_returned_debt + adjust_has + total_paid + total_debt_1311 <> 0')
            ->orderBy('contract_created_by');

        if($get_all) {
            $collections = $collections->get();
        } else {
            $collections = $collections->limit($perPage)->offset($offset)->get();
        }

        $data = collect([]);
        $current_customer = null;
        $rows = collect([]);

        $current_page = $request->get('current_page');
        if ($current_page > 1) {
            // từ trang thứ 2 trở đi, lấy về số khách hàng ở các trang trước
            $first = $collections->first();
            if ($first) {
                $count = DB::table(DB::raw("(" . $rawQuery . ") as item"))
                    ->whereRaw(DB::raw('sum_debt - sum_has + total_payable + total_payable_has + adjust_debt + total_returned + total_returned_debt + adjust_has + total_paid + total_debt_1311 <> 0'))
                    ->where('contract_created_by', '<', $first->contract_created_by)
                    ->orderBy('contract_created_by')
                    ->count(DB::raw('DISTINCT contract_created_by'));
                $number = $count + 1;
            } else {
                $number = 1;
            }
        } else {
            $number = 1;
        }

        $index = 1;

        foreach ($collections as $collection) {
            $collection->total_debt_1311_begin = $collection->sum_debt - $collection->sum_has;

            $collection->total_payable -= $collection->total_payable_has;
            $collection->total_returned -= $collection->total_returned_debt;
            $collection->amount_left_to_pay = $collection->total_debt_1311_begin + $collection->total_payable + $collection->adjust_debt - $collection->total_returned - $collection->adjust_has - $collection->total_paid + $collection->total_debt_1311;
            // lấy thông tin khách hàng, kiểm tra và add thông tin kh vào đầu mảng
            if (!$current_customer) {
                $current_customer = new Customer();
                $current_customer->id = $collection->contract_employee_create->id;
                $current_customer->fullname = $collection->contract_employee_create->info->fullname;
                $current_customer->code = $collection->contract_employee_create->info->code;
                $current_customer->number_order = $number;
                $index = 1;
            } else {
                if ($current_customer->id != $collection->contract_created_by) {
                    $number += 1;
                    $rows->prepend($current_customer);
                    $data = $data->concat($rows);

                    $current_customer = new Customer();
                    $current_customer->id = $collection->contract_employee_create->id;
                    $current_customer->fullname = $collection->contract_employee_create->info->fullname;
                    $current_customer->code = $collection->contract_employee_create->info->code;
                    $current_customer->number_order = $number;
                    $rows = collect([]);
                    $index = 1;
                }
            }

            // tính tổng
            $current_customer->total_debt_1311_begin = ($current_customer->total_debt_1311_begin ?? 0) + $collection->total_debt_1311_begin;
            $current_customer->total_payable = ($current_customer->total_payable ?? 0) + $collection->total_payable;
            $current_customer->adjust_debt = ($current_customer->adjust_debt ?? 0) + $collection->adjust_debt;
            $current_customer->total_paid = ($current_customer->total_paid ?? 0) + $collection->total_paid;
            $current_customer->total_returned = ($current_customer->total_returned ?? 0) + ($collection->total_returned ?: 0);
            $current_customer->adjust_has = ($current_customer->adjust_has ?? 0) + $collection->adjust_has;
            $current_customer->total_debt_1311 = ($current_customer->total_debt_1311 ?? 0) + ($collection->total_debt_1311 ?: 0);
            $current_customer->amount_left_to_pay = ($current_customer->amount_left_to_pay ?? 0) + $collection->amount_left_to_pay;

            $collection->number_order = "$number.$index";
            $index += 1;

            // lây thông tin hợp đồng
            if ($collection->contractable) {
                $collection->contractable->append('link');
            }
            $rows->add($collection);
        }
        if ($current_customer) {
            $current_customer->number_order = $number;
            $rows->prepend($current_customer);
        }
        return [
            'data' => $data->concat($rows),
            'total' => $total,
            'current_page' => $page,
            'summary' => $this->getReportSummary($request),
            'dept_begin' => AccountDetail::getDeptBegin($request, 21)
        ];
    }

    /**
     * @param Request $request
     * @return Builder|Model|object|null
     */
    public function getReportSummary($request)
    {
        $account_id = 21; // tài khoản 131
        $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_ids = array_merge([$account_id], $account_children_ids);
        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        $query = AccountDetail::query()
            ->select([
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning','App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN money_value_exchange ELSE 0 END) as total_payable")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN money_value_exchange ELSE 0 END) as total_payable_has")),
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN money_value_exchange ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport') THEN money_value_exchange ELSE 0 END) as total_paid")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN money_value_exchange ELSE 0 END) as adjust_has")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_debt_1311")),
            ])
            ->whereNotNull('customer_id')
            ->whereIn('account_id', $account_ids);

        $query = $this->filter($query, $request);
        $rsl = $query->first();
        $rsl->total_payable -= $rsl->total_payable_has;
        $rsl->total_returned -= $rsl->total_returned_debt;
        $rsl->amount_left_to_pay = $rsl->total_payable + $rsl->adjust_debt - $rsl->total_returned - $rsl->adjust_has - $rsl->total_paid + $rsl->total_debt_1311;
        return $rsl;
    }

    public function filter ($query, $request) {
        $user = Auth::user();

        if ($user->can('Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - tổng công ty')) {

        } elseif ($user->can('Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - công ty')) {
            $query->where('company_id', $user->info->company_id);
        } elseif ($user->can('Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - nhân viên')) {
            $department_ids = EmployeeManageDepartment::where('employee_id',
                $user->id)->pluck('department_id')->toArray();
            $query->whereIn('department_id', $department_ids);
        } elseif ($user->can('Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - bộ phận')) {
            $part_ids = EmployeeManagePart::where('employee_id', $user->id)->pluck('part_id')->toArray();
            $query->whereIn('part_id', $part_ids);
        } else {
            if (empty($request->employees)) {
                $query->where('contract_created_by', $user->id);
            }
        }

        if (!empty($request->companies)) {
            $query->whereIn('company_id', $request->companies);
        }

        if (!empty($request->departments)) {
            $query->whereIn('department_id', $request->departments);
        }

        if (!empty($request->parts) && !in_array('not_in_part', $request->parts)) {
            $query->whereIn('part_id', $request->parts);
        }

        if (!empty($request->employees)) {
            if (is_array($request->employees)) {
                $query->whereIn('contract_created_by', $request->employees);
            } else {
                $query->where('contract_created_by', $request->employees);
            }
        }

        if ((!empty($request->customers))) {
            $query->whereIn('customer_id', $request->customers);
        }

        if (!empty($request->contract_code)) {
            $query->where('contractable_code', $request->contract_code);
        }

        // if (!empty($request->startDate)) {
        //     $query->whereDate('invoiceable_date_accounting', '>=', $request->startDate);
        // }

        if (!empty($request->endDate)) {
            $query->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate));
        }

        return $query;
    }
}
