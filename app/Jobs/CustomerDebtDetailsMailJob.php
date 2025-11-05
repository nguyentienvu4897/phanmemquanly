<?php

namespace App\Jobs;

use App\ExcelExports\SaleReportDataExcel;
use App\Mail\CustomerDebtDetailsMail;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\Customer;
use App\Services\SaleReport\SaleReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use stdClass;

class CustomerDebtDetailsMailJob implements ShouldQueue
{
    public $timeout = 60000;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $type;
    protected $request;
    protected $summary;
    protected $dept_begin;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $type, $summary, $dept_begin, $data_request)
    {
        $this->user = $user;
        $this->type = $type;
        $this->request = $data_request;
        $this->summary = $summary;
        $this->dept_begin = $dept_begin;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $data = $this->getReportData($this->request);
        $data['summary'] = $this->summary;
        $data['dept_begin'] = $this->dept_begin;
        $result = [];
        $result['TITLE'] = 'Báo cáo chi tiết công nợ khách hàng';
        $result['CHI_TIET'] = SaleReportService::getSaleReportDataTable($data, $this->type);
        $result['COLSPAN'] = 15;
        $file = (new SaleReportDataExcel())
            ->forData($result, $data, $this->type)
            ->download('bao_cao_chi_tiet_cong_no_khach_hang.xlsx')->getFile();
        Mail::to($this->user->email)->send(new CustomerDebtDetailsMail($file));
        // Mail::to('nguyentrancu97@gmail.com')->send(new CustomerDebtDetailsMail($file));
    }

    public function getReportData($request)
    {
        $account_id = 21; // tài khoản 131
        $account_children_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_ids = array_merge([$account_id], $account_children_ids);

        $start_date = (new Carbon($request['startDate']))->format('Y-m-d');
        $query = AccountDetail::query()->from('account_details as ac')
            ->select([
                'ac.customer_id as customer_id',
                'ac.contractable_id',
                'ac.contractable_type',
                'ac.contractable_code',
                'dept.name as department_name',
                'part.name as part_name',
                'em_info.fullname as employee_fullname',
                'c.code as customer_code',
                'c.fullname as customer_name',
                // hàng hóa dịch vụ
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN ac.type = 1 AND date(ac.invoiceable_date_accounting) >= ':start_date' AND ac.invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning','App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN ac.money_value_exchange ELSE 0 END) as total_payable")),
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN ac.type = 2 AND date(ac.invoiceable_date_accounting) >= ':start_date' AND ac.invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN ac.money_value_exchange ELSE 0 END) as total_payable_has")),
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN ac.type = 1 AND date(ac.invoiceable_date_accounting) >= ':start_date' AND ac.invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN ac.money_value_exchange ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN ac.type = 2 AND date(ac.invoiceable_date_accounting) >= ':start_date' AND ac.invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN ac.money_value_exchange ELSE 0 END) as total_returned")),
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN ac.type = 1 AND date(ac.invoiceable_date_accounting) >= ':start_date' AND ac.invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN ac.money_value_exchange ELSE 0 END) as total_returned_debt")),
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN ac.type = 2 AND date(ac.invoiceable_date_accounting) >= ':start_date' AND ac.invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport') THEN ac.money_value_exchange ELSE 0 END) as total_paid")),
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN ac.type = 2 AND date(ac.invoiceable_date_accounting) >= ':start_date' AND ac.invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN ac.money_value_exchange ELSE 0 END) as adjust_has")),
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN ac.type = 1 AND date(ac.invoiceable_date_accounting) >= ':start_date' AND ac.invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN ac.money_value_exchange ELSE 0 END) as total_debt_1311")),
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN ac.type = 1 AND date(ac.invoiceable_date_accounting) < ':start_date' THEN ac.money_value_exchange ELSE 0 END) as sum_debt")),
                DB::raw(str_replace(":start_date", $start_date, "SUM(CASE WHEN ac.type = 2 AND date(ac.invoiceable_date_accounting) < ':start_date' THEN ac.money_value_exchange ELSE 0 END) as sum_has"))
            ])
            // ->with([
            //     'customer' => function ($q) {
            //         $q->select(['id', 'fullname', 'code']);
            //     },
            //     'contractable.employee_create.info.part',
            //     'contractable.employee_create.info.department',
            // ])
            ->leftJoin('customers as c', 'c.id', '=', 'ac.customer_id')
            ->leftJoin('employees as e', 'e.id', '=', 'ac.contract_created_by')
            ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
            ->leftJoin('departments as dept', 'dept.id', '=', 'em_info.department_id')
            ->leftJoin('parts as part', 'part.id', '=', 'em_info.part_id')
            ->whereNotNull('ac.customer_id')
            ->where('ac.money_value_exchange', '>', 0)
            ->whereIn('ac.account_id', $account_ids);

        $query = $this->permissionsAndApplyReportDataFilter($query, $request);
        $query->groupBy('ac.customer_id', 'ac.contractable_id', 'ac.contractable_type');

        if (!empty($request['amount_left_to_pay'])) {
            if ($request['amount_left_to_pay'] == 2) {
                $query = $query->havingRaw('sum_debt -
                sum_has + total_payable - total_payable_has + adjust_debt -
                total_returned - total_returned_debt - adjust_has - total_paid + total_debt_1311 > 0 ');
            } elseif ($request['amount_left_to_pay'] == 3) {
                $query = $query->havingRaw('sum_debt -
                sum_has + total_payable - total_payable_has + adjust_debt -
                total_returned - total_returned_debt - adjust_has - total_paid + total_debt_1311 < 0 ');
            }
        }

        $collections = $query
            ->havingRaw('sum_debt - sum_has + total_payable + total_payable_has + adjust_debt + total_returned + total_returned_debt + adjust_has + total_paid + total_debt_1311 <> 0')
            ->orderBy('ac.customer_id');
        $collections = $collections->get();
        $data = collect();
        $rows = collect([]);
        $current_customer = null;
        $number = 1;
        $index = 1;
        foreach ($collections as $collection) {
            $collection->total_debt_1311_begin = $collection->sum_debt - $collection->sum_has;

            $collection->total_payable -= $collection->total_payable_has;
            $collection->total_returned -= $collection->total_returned_debt;
            $collection->amount_left_to_pay = $collection->total_debt_1311_begin + $collection->total_payable + $collection->adjust_debt - $collection->total_returned - $collection->adjust_has - $collection->total_paid + $collection->total_debt_1311;
            // lấy thông tin khách hàng, kiểm tra và add thông tin kh vào đầu mảng
            if (!$current_customer) {
                $current_customer = new Customer();
                $current_customer->is_parent = true;
                $current_customer->id = $collection->customer_id;
                $current_customer->code = $collection->customer_code;
                $current_customer->fullname = $collection->customer_name;
                $current_customer->number_order = $number;
                $index = 1;
            } else {
                if ($current_customer->id != $collection->customer_id) {
                    $number += 1;
                    $rows->prepend($current_customer);
                    $data = $data->concat($rows);
                    $current_customer = new Customer();
                    $current_customer->is_parent = true;
                    $current_customer->id = $collection->customer_id;
                    $current_customer->code = $collection->customer_code;
                    $current_customer->fullname = $collection->customer_name;
                    $current_customer->number_order = $number;
                    $rows = collect([]);
                    $index = 1;
                }
            }

            // tính tổng
            $current_customer->total_debt_1311_begin += $collection->total_debt_1311_begin;
            $current_customer->total_payable += $collection->total_payable;
            $current_customer->adjust_debt += $collection->adjust_debt;
            $current_customer->total_paid += $collection->total_paid;
            $current_customer->total_returned += ($collection->total_returned ?: 0);
            $current_customer->adjust_has += $collection->adjust_has;
            $current_customer->total_debt_1311 += ($collection->total_debt_1311 ?: 0);
            $current_customer->amount_left_to_pay += $collection->amount_left_to_pay;


            $collection->number_order = "$number.$index";
            $index += 1;

            $rows->add($collection);
        }
        if ($current_customer) {
            $current_customer->number_order = $number;
            $rows->prepend($current_customer);
        }
        return [
            'data' => $data->concat($rows)->toArray()
        ];
    }

    public function permissionsAndApplyReportDataFilter($query, $request)
    {
        if ($this->user->can('Xem báo cáo chi tiết công nợ khách hàng theo tổng công ty')) { } elseif ($this->user->can('Xem báo cáo chi tiết công nợ khách hàng theo công ty')) {
            $query->where('ac.company_id', $this->user->info->company_id);
        } elseif ($this->user->can('Xem báo cáo chi tiết công nợ khách hàng theo phòng ban')) {
            $department_ids = EmployeeManageDepartment::where(
                'employee_id',
                $this->user->id
            )->pluck('department_id')->toArray();
            $query->whereIn('ac.department_id', $department_ids);
        } elseif ($this->user->can('Xem báo cáo chi tiết công nợ khách hàng theo bộ phận')) {
            $part_ids = EmployeeManagePart::where('employee_id', $this->user->id)->pluck('part_id')->toArray();
            $query->whereIn('ac.part_id', $part_ids);
        } else {
            if (empty($request['employees'])) {
                $query->where('ac.contract_created_by', $this->user->id);
            }
        }

        if (!empty($request['companies'])) {
            $query->whereIn('ac.company_id', $request['companies']);
        }

        if (!empty($request['departments'])) {
            $query->whereIn('ac.department_id', $request['departments']);
        }

        if (!empty($request['parts']) && !in_array('not_in_part', $request['parts'])) {
            $query->whereIn('ac.part_id', $request['parts']);
        }

        if (!empty($request['employees'])) {
            if (is_array($request['employees'])) {
                $query->whereIn('ac.contract_created_by', $request['employees']);
            } else {
                $query->where('ac.contract_created_by', $request['employees']);
            }
        }

        if ((!empty($request['customers']))) {
            $query->whereIn('ac.customer_id', $request['customers']);
        }

        if (!empty($request['contract_code'])) {
            $query->where('ac.contractable_code', $request['contract_code']);
        }

        if (!empty($request['endDate'])) {
            $query->whereDate('ac.invoiceable_date_accounting', '<', addDay($request['endDate']));
        }

        return $query;
    }
}
