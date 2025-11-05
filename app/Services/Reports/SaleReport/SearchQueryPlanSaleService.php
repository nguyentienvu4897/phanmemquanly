<?php

namespace App\Services\Reports\SaleReport;

use App\Model\Accounting\ClosingEntry;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Support\Facades\DB;

class SearchQueryPlanSaleService
{
    public static function filterAccountDetailTable($request, $permissions, $type = 'firm_contract') {
        $query = DB::table('account_details')
            ->where('identify_number', 1311)
            ->where('invoiceable_type', '!=', BillPayment::class)
            ->where('invoiceable_type', '!=', BillPaymentAuthorization::class)
            ->where('invoiceable_type', '!=', ClosingEntry::class);

        if($type == 'firm_contract') {
            $query = $query->where('contractable_type', FirmContract::class);
        } else {
            $query = $query->where('contractable_type', WrServiceContract::class);
        }

        if ($permissions['is_all_company']) {
        } else if ($permissions['is_company']) {
            $query = $query->where('account_details.company_id', '=', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $query = $query->where('account_details.department_id', '=', auth()->user()->info->department_id);
        } else if ($permissions['is_part']) {
            $query = $query->where('account_details.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query = $query->where('account_details.employee_id', '=', auth()->user()->id);
        }

        if (!empty($request->company_id)) {
            $query = $query->where('company_id', $request->company_id);
        }

        if (!empty($request->department_id)) {
            $query = $query->where('department_id', $request->department_id);
        }

        if (!empty($request->part_id)) {
            $query = $query->where('part_id', $request->part_id);
        }

        if (!empty($request->employee_id)) {
            $query = $query->where('contract_created_by', $request->employee_id);
        }

        if (!empty($request->contract_code)) {
            $query = $query->where('contractable_code', 'like', '%' . $request->contract_code . '%');
        }

        $query = $query->groupBy(['contractable_id']);

        if (isset($request->year)) {
            $query = $query->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
        }

        if (isset($request->from_month)) {
            $query = $query->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
        }

        if (isset($request->to_month)) {
            $query = $query->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
        }

        $query->select([
            'contractable_id',
            'contractable_type',
        ]);

        return $query->get()->pluck('contractable_id')->toArray();
    }

    public static function filterAccountDetailTableV2($request, $permissions, $type = 'firm_contract') {
        $query = DB::table('account_details')
            ->where('invoiceable_type', '!=', BillPayment::class)
            ->where('invoiceable_type', '!=', BillPaymentAuthorization::class)
            ->where('invoiceable_type', '!=', ClosingEntry::class);

        if($type == 'firm_contract') {
            $query = $query->where('contractable_type', FirmContract::class);
        } else {
            $query = $query->where('contractable_type', WrServiceContract::class);
        }

        if ($permissions['is_all_company']) {
        } else if ($permissions['is_company']) {
            $query = $query->where('account_details.company_id', '=', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $query = $query->where('account_details.department_id', '=', auth()->user()->info->department_id);
        } else if ($permissions['is_part']) {
            $query = $query->where('account_details.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query = $query->where('account_details.employee_id', '=', auth()->user()->id);
        }

        if (!empty($request->company_id)) {
            $query = $query->where('company_id', $request->company_id);
        }

        if (!empty($request->department_id)) {
            $query = $query->where('department_id', $request->department_id);
        }

        if (!empty($request->part_id)) {
            $query = $query->where('part_id', $request->part_id);
        }

        if (!empty($request->employee_id)) {
            $query = $query->where('contract_created_by', $request->employee_id);
        }

        if (!empty($request->contract_code)) {
            $query = $query->where('contractable_code', 'like', '%' . $request->contract_code . '%');
        }

        $query = $query->groupBy(['contractable_id']);

        if (isset($request->year)) {
            $query = $query->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
        }

        if (isset($request->from_month)) {
            $query = $query->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
        }

        if (isset($request->to_month)) {
            $query = $query->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
        }

        $query->select([
            'contractable_id',
            'contractable_type',
        ]);

        return $query->get()->pluck('contractable_id')->toArray();
    }

    public static function filterAccountDetailTableV2Combined($request, $permissions)
    {
        // Truy vấn cho firm_contract
        $firmContractQuery = DB::table('account_details')
            ->select(['contractable_id', 'identify_number', DB::raw("'firm' as type")])
            ->where('invoiceable_type', '!=', BillPayment::class)
            ->where('invoiceable_type', '!=', BillPaymentAuthorization::class)
            ->where('invoiceable_type', '!=', ClosingEntry::class)
            ->where('contractable_type', FirmContract::class);

        // Truy vấn cho wr_contract
        $wrContractQuery = DB::table('account_details')
            ->select(['contractable_id', 'identify_number', DB::raw("'wr' as type")])
            ->where('invoiceable_type', '!=', BillPayment::class)
            ->where('invoiceable_type', '!=', BillPaymentAuthorization::class)
            ->where('invoiceable_type', '!=', ClosingEntry::class)
            ->where('contractable_type', WrServiceContract::class);

        // Áp dụng các điều kiện phân quyền cho cả hai truy vấn
        $commonQueryConditions = function($query) use ($request, $permissions) {
            if ($permissions['is_all_company']) {
                // Không làm gì nếu quyền là 'all company'
            } else if ($permissions['is_company']) {
                $query->where('account_details.company_id', '=', auth()->user()->info->company_id);
            } else if ($permissions['is_department']) {
                $query->where('account_details.department_id', '=', auth()->user()->info->department_id);
            } else if ($permissions['is_part']) {
                $query->where('account_details.part_id', '=', auth()->user()->info->part_id);
            } else {
                $query->where('account_details.employee_id', '=', auth()->user()->id);
            }

            if (!empty($request->company_id)) {
                $query->where('company_id', $request->company_id);
            }

            if (!empty($request->department_id)) {
                $query->where('department_id', $request->department_id);
            }

            if (!empty($request->part_id)) {
                $query->where('part_id', $request->part_id);
            }

            if (!empty($request->employee_id)) {
                $query->where('contract_created_by', $request->employee_id);
            }

            if (!empty($request->contract_code)) {
                $query->where('contractable_code', 'like', '%' . $request->contract_code . '%');
            }

            $query->groupBy(['contractable_id']);

            if (isset($request->year)) {
                $query->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
            }

            if (isset($request->from_month)) {
                $query->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
            }

            if (isset($request->to_month)) {
                $query->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
            }

            return $query;
        };

        // Áp dụng điều kiện chung cho cả hai truy vấn
        $firmContractQuery = $commonQueryConditions($firmContractQuery);
        $wrContractQuery = $commonQueryConditions($wrContractQuery);

        // Thực hiện kết hợp các kết quả từ hai truy vấn
        $combinedQuery = $firmContractQuery->union($wrContractQuery);
        return $combinedQuery->get();
    }



}
