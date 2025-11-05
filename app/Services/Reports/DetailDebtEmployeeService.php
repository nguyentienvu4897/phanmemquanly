<?php

namespace App\Services\Reports;

use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProductService;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceContractMerchandise;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\Customers\WrServiceContractProductService;
use App\Model\Customers\WrSettlement\WrSettlementContractDetail;
use App\Model\Customers\WrSupportAccounting\WrSupportAccounting;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccounting;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use App\Services\Sale\Firm\Contract\FirmContractCostService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DetailDebtEmployeeService
{

    protected $permissions = [];

    public function __construct($permissions)
    {
        $this->permissions = $permissions;
    }


    public function getBuilder($request)
    {
        $query = AccountDetail::query()->from('account_details as ad')


        ->leftJoin('employees as e', 'e.id', '=', 'ad.employee_id')
        ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
        ->leftJoin('departments as d', 'd.id', '=','ad.employee_department_id')
        ->leftJoin('account_detail_refs as ad_ref', 'ad_ref.account_detail_id', '=', 'ad.id')
        ->leftJoin('accounts as ac_ref', 'ac_ref.id', '=', 'ad_ref.account_ref_id')
        ->leftJoin('currencies as c', 'c.id', '=', 'ad.currency_id');
        $query->leftJoin('product_exports as pe', function ($join) {
            $join->on('pe.id', '=', 'ad.invoiceable_id')->where('ad.invoiceable_type', ProductExport::class);
        })
        ->leftJoin('product_imports as pi', function ($join) {
            $join->on('pi.id', '=', 'ad.invoiceable_id')->where('ad.invoiceable_type', ProductImport::class);
        })
        ->leftJoin('bill_incomes as bi', function ($join) {
            $join->on('bi.id', '=', 'ad.invoiceable_id')->where('ad.invoiceable_type', BillIncome::class);
        })
        ->leftJoin('bill_payment_authorizations as bpa', function ($join) {
            $join->on('bpa.id', '=', 'ad.invoiceable_id')->where('ad.invoiceable_type', BillPaymentAuthorization::class);
        })
        ->leftJoin('bill_income_reports as bir', function ($join) {
            $join->on('bir.id', '=', 'ad.invoiceable_id')->where('ad.invoiceable_type', BillIncomeReport::class);
        });


        if ($request->date_from ) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
            $query->where('ad.invoiceable_date_accounting', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23:59:59');
            $query->where('ad.invoiceable_date_accounting', '<=', $date_to);
        }

        $query = $this->filter($request, $query, 'ad');


        if (empty($request->get('order'))) {
            $query->orderBy(DB::raw('DATE(ad.invoiceable_date_accounting)'))
                ->orderBy('ad.created_at');
        }

        return $query;
    }

    public function getDeptBegin($request)
    {
        // lấy phát sinh nợ đến trước ngày date_from
        if ($request->date_from || $request->startDate) {
            $date_from = $request->date_from ? Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d') : $request->startDate;

            $q = AccountDetail::query()
                ->select(
                    DB::raw("SUM(IF(type = 1, money_value_exchange, 0)) as total_debt_exchange"),
                    DB::raw("SUM(IF(type = 2, money_value_exchange, 0)) as total_has_exchange"),
                    DB::raw("SUM(IF(type = 1, money_value, 0)) as total_debt"),
                    DB::raw("SUM(IF(type = 2, money_value, 0)) as total_has"),
                )
                ->where('invoiceable_date_accounting', '<', $date_from);

            $q->whereNotNull('employee_id');

            $q = $this->filter($request, $q);

            $rsl = $q->first();
            if ($request->currency_id != 'Currency') {
                return $rsl->total_debt_exchange - $rsl->total_has_exchange;
            } else {
                return [$rsl->total_debt - $rsl->total_has, $rsl->total_debt_exchange - $rsl->total_has_exchange];
            }
        }

        return 0;
    }

    public function filter($request, $query, $prefix = '')
    {
        $user = auth()->user();

        if (isset($this->permissions['is_all_company']) && $this->permissions['is_all_company']) {
        } else if (isset($this->permissions['is_company']) && $this->permissions['is_company']) {
            $query->where($prefix.'.employee_company_id', $user->info->company_id);
        }

        if ($request->employee_id) {
            $query->where($prefix.'.employee_id', $request->employee_id);
        }

        if ($request->money_from) {
            $query->where($prefix.'.money_value_exchange', '>=', $request->money_from);
        }

        if ($request->money_to) {
            $query->where($prefix.'.money_value_exchange', '<=', $request->money_to);
        }

        if ($request->company_id) {
            $query->where($prefix.'.employee_company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where($prefix.'.employee_department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where($prefix.'.employee_part_id', $request->part_id);
        }


        if ($request->account_id) {
            $account = Account::query()->where('id', $request->account_id)->first();
            $account_child = Account::query()->where('identify_number_parent', $account->identify_number)->pluck('id')->toArray();
            $accounts_search = array_merge($account_child, [$account->id]);
            if (count($accounts_search) == 1) {
                $query->where($prefix.'.account_id', $accounts_search[0]);
            } else {
                $query->whereIn($prefix.'.account_id', $accounts_search);
            }
        }

        if ($request->account_ref_id) {
            $query->where('ad_ref.account_ref_id', $request->account_ref_id);
        }

        if ($request->contract_id) {
            $query->where($prefix.'.contract_id', $request->contract_id);
        }

        if ($request->invoice) {
            $query->where($prefix.'.invoiceable_code', 'like', "%$request->invoice%");
        }

        if ($request->invoiceable_type) {
            $query->where($prefix.'.invoiceable_type',  $request->invoiceable_type);
        }

        if (count($request->invoiceable_types ?? []) > 0) {
            $type_product_export = [];
            $type_product_import = [];
            $invoiceable_types = [];
            foreach ($request->invoiceable_types as $invoiceable_type) {
                if ($invoiceable_type) {
                    if (str_contains($invoiceable_type, ProductExport::class)) {
                        $type = explode('-', $invoiceable_type);
                        array_push($invoiceable_types, ProductExport::class);
                        array_push($type_product_export, $type[1]);
                    } else if (str_contains($invoiceable_type, ProductImport::class)) {
                        $type = explode('-', $invoiceable_type);
                        array_push($invoiceable_types, ProductImport::class);
                        array_push($type_product_import, $type[1]);
                    } else {
                        array_push($invoiceable_types, $invoiceable_type);
                    }
                }

            }

            if ($type == ProductExport::class && count($type_product_export) > 0) {
                $query->whereIn('pe.type', $type_product_export);
            }
            if ($type == ProductImport::class && count($type_product_import) > 0) {
                $query->whereIn('pi.type', $type_product_import);
            }
            if (count($invoiceable_types) > 0) {
                $query->whereIn($prefix.'.invoiceable_type', $invoiceable_types);
            }

        }

        if ($request->type && is_numeric($request->type)) {
            $query->where($prefix.'.type', $request->type);
        }

        if ($request->currency_id) {
            if ($request->currency_id != 'Currency') {
                $query->where($prefix.'.currency_id', $request->currency_id);
            } else {
                $query->where($prefix.'.currency_id', '!=', 1);
            }
        }


        if ($request->contract_code) {
            $query->where($prefix.'.contractable_code', 'like' , "%$request->contract_code%");
        }

        if ($request->note) {
            $query->where(function ($q) use ($request) {
                $q->where('pe.note', 'like', "%$request->note%")->orWhere('pi.note', 'like',"%$request->note%")->orWhere('bi.note', 'like',"%$request->note%")
                ->orWhere('bpa.note', 'like',"%$request->note%")->orWhere('bir.note', 'like',"%$request->note%");
            });
        }

        if ($request->customer_id) {
            $query->where($prefix.'.customer_id', $request->customer_id);
        }

        if ($request->supplier_id) {
            $query->where($prefix.'.supplier_id', $request->supplier_id);
        }

        if ($request->customer_contract_id) {
            $query->where($prefix.'.contract_customer_id', $request->customer_contract_id);
        }

        if ($request->work_id) {
            $query->where($prefix.'.work_id', $request->work_id);
        }

        if ($request->cost_debt_id) {
            $query->where($prefix.'.cost_debt_id', $request->cost_debt_id);
        }

        return $query;
    }

    public function getData ($request)
    {
        $builder = $this->getBuilder($request);
        $data = $builder
            ->select([
                'ad.money_value_exchange',
                'ad.money_value',
                'ad.type',
                'ad.invoiceable_id',
                'ad.invoiceable_type',
                'ad.invoiceable_code',
                'ad.contractable_type',
                'ad.contractable_id',
                'ad.contractable_code',
                'ad.invoiceable_date_accounting',
                'em_info.fullname as employee_name',
                'd.name as department_name',
                'ac_ref.identify_number as ac_ref_number',
                'ac_ref.name as ac_ref_name',
                'ad.currency_id',
                'c.name as currency_name',
                DB::raw("COALESCE(pe.note,pi.note,bi.note,bpa.note,bir.note) as note"),
            ])
        ->get();
        return $data;
    }

    public function getTotal ($request)
    {
        $builder = $this->getBuilder($request);
        $total = $builder->select([
            'ad.currency_id',
            'c.name as currency_name',
            DB::raw("SUM(IF(ad.type = 1, money_value, 0)) as total_dept_money"),
            DB::raw("SUM(IF(ad.type = 1, money_value_exchange, 0)) as total_dept_money_exchange"),
            DB::raw("SUM(IF(ad.type = 2, money_value, 0)) as total_has_money"),
            DB::raw("SUM(IF(ad.type = 2, money_value_exchange, 0)) as total_has_money_exchange"),
        ])

        ->groupBy(['ad.currency_id'])
        ->get();
        return $total;
    }



    public static function getTable($data, $types, $request)
    {
        $rows = '';
        foreach ($data['data'] as $index => $department) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>' . ($index + 1) . '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="2"><b>' . str_replace('&', ' &amp; ', $department['department_name']) . '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . ($department['total_before_vat'] != 0 ? formatCurrency($department['total_before_vat']) : '-') . '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . ($department['net_amount'] != 0 ? formatCurrency($department['net_amount']) : '-') . '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . ($department['standard_amount'] != 0 ? formatCurrency($department['standard_amount']) : '-') . '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . ($department['standard_amount_annex'] != 0 ? formatCurrency($department['standard_amount_annex']) : '-') . '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . ($department['standard_amount_return'] != 0 ? formatCurrency($department['standard_amount_return']) : '-') . '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . ($department['standard_remain'] != 0 ? formatCurrency($department['standard_remain']) : '-') . '</b></td>';
            foreach ($types as $type) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . ($department['standard_' . $type->id] != 0 ? formatCurrency($department['standard_' . $type->id]) : '-') . '</b></td>';
            }
            $rows .= '</tr>';
            if (isset($request->show_contract) && $request->show_contract == 'true') {
                foreach ($department['employees'] as $employeeIndex => $employee) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>' . ($index + 1) . '.' . ($employeeIndex + 1) . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="2"><b>' . str_replace('&', ' &amp; ', $employee['employee_code']) . ' - ' . str_replace('&', ' &amp; ', $employee['employee_name']) . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['total_before_vat'] != 0 ? formatCurrency($employee['total_before_vat']) : '-') . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['net_amount'] != 0 ? formatCurrency($employee['net_amount']) : '-') . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['standard_amount'] != 0 ? formatCurrency($employee['standard_amount']) : '-') . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['standard_amount_annex'] != 0 ? formatCurrency($employee['standard_amount_annex']) : '-') . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['standard_amount_return'] != 0 ? formatCurrency($employee['standard_amount_return']) : '-') . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['standard_remain'] != 0 ? formatCurrency($employee['standard_remain']) : '-') . '</b></td>';
                    foreach ($types as $type) {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . ($employee['standard_' . $type->id] != 0 ? formatCurrency($employee['standard_' . $type->id]) : '-') . '</b></td>';
                    }
                    $rows .= '</tr>';
                    foreach ($employee['contracts'] as $contractIndex => $contract) {
                        $rows .= '<tr>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">' . ($index + 1) . '.' . ($employeeIndex + 1) . '.' . ($contractIndex + 1) . '</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left; color: #007bff;">' . str_replace('&', ' &amp; ', $contract['contract_code']) . '</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">' . str_replace('&', ' &amp; ', $contract['customer_code']) . ' - ' . str_replace('&', ' &amp; ', $contract['customer_name']) . '</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">' . ($contract['total_before_vat'] != 0 ? formatCurrency($contract['total_before_vat']) : '-') . '</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">' . ($contract['net_amount'] != 0 ? formatCurrency($contract['net_amount']) : '-') . '</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">' . ($contract['standard_amount'] != 0 ? formatCurrency($contract['standard_amount']) : '-') . '</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">' . ($contract['standard_amount_annex'] != 0 ? formatCurrency($contract['standard_amount_annex']) : '-') . '</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">' . ($contract['standard_amount_return'] != 0 ? formatCurrency($contract['standard_amount_return']) : '-') . '</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">' . ($contract['standard_remain'] != 0 ? formatCurrency($contract['standard_remain']) : '-') . '</td>';
                        foreach ($types as $type) {
                            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . ($contract['standard_' . $type->id] != 0 ? formatCurrency($contract['standard_' . $type->id]) : '-') . '</td>';
                        }
                        $rows .= '</tr>';
                    }
                }
            }
            if (isset($request->show_employee) && $request->show_employee == 'true') {
                foreach ($department['employees'] as $employeeIndex => $employee) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>' . ($index + 1) . '.' . ($employeeIndex + 1) . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="2"><b>' . str_replace('&', ' &amp; ', $employee['employee_code']) . ' - ' . str_replace('&', ' &amp; ', $employee['employee_name']) . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['total_before_vat'] != 0 ? formatCurrency($employee['total_before_vat']) : '-') . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['net_amount'] != 0 ? formatCurrency($employee['net_amount']) : '-') . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['standard_amount'] != 0 ? formatCurrency($employee['standard_amount']) : '-') . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['standard_amount_annex'] != 0 ? formatCurrency($employee['standard_amount_annex']) : '-') . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['standard_amount_return'] != 0 ? formatCurrency($employee['standard_amount_return']) : '-') . '</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>' . ($employee['standard_remain'] != 0 ? formatCurrency($employee['standard_remain']) : '-') . '</b></td>';
                    foreach ($types as $type) {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . ($employee['standard_' . $type->id] != 0 ? formatCurrency($employee['standard_' . $type->id]) : '-') . '</b></td>';
                    }
                    $rows .= '</tr>';
                }
            }
        }

        $title = '';
        $total_title = '';
        if (isset($types)) {
            foreach ($types as $type) {
                $standard = 'standard_' . $type->id;
                $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>' . $type->name . '</b></td>';
                $total_title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . (($data['summary'][$standard]) != 0 ? formatCurrency($data['summary'][$standard]) : '-') . '</b></td>';
            }
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 11px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 320px" rowspan="2"><b>Hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 320px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Giá trị hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px" colspan="2"><b>Doanh số</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px" colspan="2"><b>Doanh số tiêu chuẩn giảm</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Doanh số tiêu chuẩn còn lại</b></td>
                    ' . $title . '
                </tr>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Net</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Tiêu chuẩn</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>PL giảm</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Nhập trả lại</b></td>
                </tr>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="3"><b>TỔNG CỘNG</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . (($data['summary']['total_before_vat']) != 0 ? formatCurrency($data['summary']['total_before_vat']) : '-') . '</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . (($data['summary']['net_amount']) != 0 ? formatCurrency($data['summary']['net_amount']) : '-') . '</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . (($data['summary']['standard_amount']) != 0 ? formatCurrency($data['summary']['standard_amount']) : '-') . '</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . (($data['summary']['standard_amount_annex']) != 0 ? formatCurrency($data['summary']['standard_amount_annex']) : '-') . '</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . (($data['summary']['standard_amount_return']) != 0 ? formatCurrency($data['summary']['standard_amount_return']) : '-') . '</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>' . (($data['summary']['standard_remain']) != 0 ? formatCurrency($data['summary']['standard_remain']) : '-') . '</b></td>
                    ' . $total_title . '
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
