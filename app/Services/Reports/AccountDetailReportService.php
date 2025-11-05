<?php
namespace App\Services\Reports;

use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AccountDetailReportService {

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
        })
        ->leftJoin('works as w', 'w.id',  '=', 'ad.work_id')
        ->leftJoin('cost_debts as cost_debt', 'cost_debt.id', '=', 'ad.cost_debt_id')
        ->leftJoin('customers as cus', 'cus.id', '=', 'ad.customer_id')
        ->leftJoin('customers as sup', 'sup.id', '=', 'ad.supplier_id')
        ->leftJoin('products as pro', 'pro.id', '=', 'ad.product_id')
        ->groupBy('ad.id');
        if ($request->date_from) {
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
            $query->where($prefix.'.company_id', $user->info->company_id);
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
            $query->where($prefix.'.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where($prefix.'.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where($prefix.'.part_id', $request->part_id);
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
                // 'ac_ref.identify_number as ac_ref_number',
                // 'ac_ref.name as ac_ref_name',
                DB::raw('GROUP_CONCAT(ac_ref.identify_number) as ac_ref_number'),
                DB::raw('GROUP_CONCAT(ac_ref.name) as ac_ref_name'),
                'ad.currency_id',
                'c.name as currency_name',
                DB::raw("COALESCE(pe.note,pi.note,bi.note,bpa.note,bir.note) as note"),
                'w.code as work_code',
                'cost_debt.code as cost_debt_code',
                DB::raw("COALESCE(sup.code,cus.code,em_info.code,pro.code) as object_code"),
                DB::raw("COALESCE(sup.fullname,cus.fullname,em_info.fullname,pro.name) as object_code"),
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

    public function printAccountDetail($data, $request)
    {
        $rows = '';
        foreach ($data['data'] as $index => $detail) {
            // $code_obj = '';
            // $code_name = '';
            // if (isset($detail->customer_id)) {
            //     $code_obj = $detail->customer->code;
            //     $code_name = $detail->customer->fullname;
            // } else if (isset($detail->employee_id)) {
            //     $code_obj = $detail->obj_employee->info->code;
            //     $code_name = $detail->obj_employee->info->fullname;
            // } else if (isset($detail->product_id)) {
            //     $code_obj = $detail->product->code;
            //     $code_name = $detail->product->name;
            // } else {
            //     $code_obj = '';
            //     $code_name = '';
            // }

            // $ref_name = '';
            // $ref_identify_number = '';
            // foreach ($detail->refs as $key => $ref) {
            //     if (count($detail->refs) != ($key + 1)) {
            //         $ref_name .= $ref->name .'<span>,</span>';
            //         $ref_identify_number .= $ref->identify_number .'<span>,</span>';
            //     } else {
            //         $ref_name .= $ref->name;
            //         $ref_identify_number .= $ref->identify_number;
            //     }
            // }

            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->contractable_code ?? '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->invoiceable_date_accounting ? Carbon::parse($detail->invoiceable_date_accounting)->format('d/m/Y') : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->invoiceable_code ??  '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->object_code ?? '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->object_name ?? '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->invoiceable ? $detail->invoiceable->note : '-').'</td>';
            if ($request->type_report != 1) {
                $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->currency_name ? $detail->currency_name : '-').'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail['type'] == 1 && $detail['currency_id'] != 1 ? formatCurrency($detail['money_value']) : '-').'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail['type'] == 2 && $detail['currency_id'] != 1 ? formatCurrency($detail['money_value']) : '-').'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'.( formatCurrency($detail['exchange_rate']) ).'</td>';
            }
            $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail->type == 1 ? formatCurrency($detail->money_value_exchange) : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail->type == 2 ? formatCurrency($detail->money_value_exchange) : '-').'</td>';
            if ($request->type_report == 1) {
                $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail['debt_finish'] > 0 ? formatCurrency($detail['debt_finish']) : '-').'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail['debt_finish'] < 0 ? formatCurrency($detail['debt_finish']) : '-').'</td>';
            }
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->ac_ref_number).'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->ac_ref_name).'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->work_code ? $detail->work_code : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->cost_debt_code ? $detail->cost_debt_code : '-').'</td>';
        }

        $title_header = '';
        if ($request->type_report == 1) {
            $title_header .= '<tr>
                                <th style="border: 1px solid black; text-align: center; width: 70px" rowspan="2">STT</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Đơn hàng/Hợp đồng</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Ngày hạch toán</th>
                                <th style="border: 1px solid black; text-align: center; width: 120px" rowspan="2">Số chứng từ</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Mã đối tượng</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Tên đối tượng</th>
                                <th style="border: 1px solid black; text-align: center; width: 180px" rowspan="2">Diễn giải</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Phát sinh nợ</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Phát sinh có</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Nợ cuối kì</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Có cuối kì</th>
                                <th style="border: 1px solid black; text-align: center; width: 300px" colspan="2">Tài khoản đối ứng</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Mã vụ việc</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Mã phí</th>
                            </tr>';
            $title_header .= '<tr>
                                <th style="border: 1px solid black; text-align: center; width: 100px;">Tài khoản</th>
                                <th style="border: 1px solid black; text-align: center; width: 200px">Tên tài khoản</th>
                            </tr>';
            $title_header .= '<tr>
                                <th colspan="7" style="border: 1px solid black; text-align: right;"><b>Số dư đầu kỳ</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['dept_begin'] > 0 ? formatCurrency(abs($data['dept_begin'])) : '-' ).'</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['dept_begin'] < 0 ? formatCurrency(abs($data['dept_begin'])) : '-' ).'</b></th>
                                <th colspan="6" style="border: 1px solid black; text-align: right;"></th>
                            </tr>';
            $title_header .= '<tr>
                                <th colspan="7" style="border: 1px solid black; text-align: right;"><b>Tổng phát sinh</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['total_dept_amount'] != 0 ? formatCurrency(abs($data['total_dept_amount'])) : '-' ).'</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['total_has_amount'] != 0 ? formatCurrency(abs($data['total_has_amount'])) : '-' ).'</b></th>
                                <th colspan="6" style="border: 1px solid black; text-align: right;"></th>
                            </tr>';
            $title_header .= '<tr>
                                <th colspan="7" style="border: 1px solid black; text-align: right;"><b>Số dư cuối kỳ</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['debt_finish'] > 0 ? formatCurrency(abs($data['debt_finish'])) : '-' ).'</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['debt_finish'] < 0 ? formatCurrency(abs($data['debt_finish'])) : '-' ).'</b></th>
                                <th colspan="6" style="border: 1px solid black; text-align: right;"></th>
                            </tr>';
        } else {
            $title_header .= '<tr>
                                <th style="border: 1px solid black; text-align: center; width: 70px" rowspan="2">STT</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Đơn hàng/Hợp đồng</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Ngày hạch toán</th>
                                <th style="border: 1px solid black; text-align: center; width: 120px" rowspan="2">Số chứng từ</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Mã đối tượng</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Tên đối tượng</th>
                                <th style="border: 1px solid black; text-align: center; width: 180px" rowspan="2">Diễn giải</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Loại tiền</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" colspan="2">Số phát sinh ngoại tệ</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Tỷ giá</th>
                                <th style="border: 1px solid black; text-align: center; width: 300px" colspan="2">Số phát sinh VNĐ</th>
                                <th style="border: 1px solid black; text-align: center; width: 300px" colspan="2">Tài khoản đối ứng</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Mã vụ việc</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2">Mã phí</th>
                            </tr>';
            $title_header .= '<tr>
                                <th style="border: 1px solid black; text-align: center;">Nợ</th>
                                <th style="border: 1px solid black; text-align: center;">Có</th>
                                <th style="border: 1px solid black; text-align: center;">Nợ</th>
                                <th style="border: 1px solid black; text-align: center;">Có</th>
                                <th style="border: 1px solid black; text-align: center; width: 100px;">Tài khoản</th>
                                <th style="border: 1px solid black; text-align: center; width: 200px;">Tên tài khoản</th>
                            </tr>';
            $title_header .= '<tr>
                                <th colspan="7" style="border: 1px solid black; text-align: right;"><b>Số dư đầu kỳ</b></th>
                                <th colspan="4" style="border: 1px solid black; text-align: right;"></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['dept_begin'] > 0 ? formatCurrency(abs($data['dept_begin'])) : '-' ).'</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['dept_begin'] < 0 ? formatCurrency(abs($data['dept_begin'])) : '-' ).'</b></th>
                                <th colspan="6" style="border: 1px solid black; text-align: right;"></th>
                            </tr>';
            foreach ($data['total_dept'] as $item) {
                $title_header .= '<tr>
                                    <th colspan="7" style="border: 1px solid black; text-align: right;">
                                        <b>Tổng phát sinh</b>
                                    </th>
                                    <th>'.( $item['currency_name'] ).'</th>
                                    <th style="border: 1px solid black; text-align: right;">
                                        <b>'. ((($item['total_dept_money'] - $item['total_has_money']) > 0 && $item['currency_id'] != 1) ? (formatCurrency($item['total_dept_money'] - $item['total_has_money'])) : '-' ).'</b>
                                    </th>
                                    <th style="border: 1px solid black; text-align: right;">
                                        <b>'. ((($item['total_dept_money'] - $item['total_has_money']) < 0 && $item['currency_id'] != 1) ? (formatCurrency(abs($item['total_dept_money'] - $item['total_has_money']))) : '-' ).'</b>
                                    </th>
                                    <th></th>
                                    <th style="border: 1px solid black; text-align: right;">
                                        <b>'. (($item['total_dept_money_exchange'] - $item['total_has_money_exchange']) > 0 ? (formatCurrency($item['total_dept_money_exchange'] - $item['total_has_money_exchange'])) : '-' ).'</b>
                                    </th>
                                    <th style="border: 1px solid black; text-align: right;">
                                        <b>'. (($item['total_dept_money_exchange'] - $item['total_has_money_exchange']) < 0 ? (formatCurrency(abs($item['total_dept_money_exchange'] - $item['total_has_money_exchange']))) : '-' ).'</b>
                                    </th>
                                    <th colspan="6" style="border: 1px solid black; text-align: right;"></th>
                                </tr>';
            }
            $title_header .= '<tr>
                                <th colspan="7" style="border: 1px solid black; text-align: right;"><b>Số dư cuối kỳ</b></th>
                                <th colspan="4" style="border: 1px solid black; text-align: right;"></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( isset($data['dept_finish']) && $data['dept_finish'] > 0 ? formatCurrency(abs($data['dept_finish'])) : '-' ).'</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( isset($data['dept_finish']) && $data['dept_finish'] < 0 ? formatCurrency(abs($data['dept_finish'])) : '-' ).'</b></th>
                                <th colspan="6" style="border: 1px solid black; text-align: right;"></th>
                            </tr>';
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 10px;">
            <thead>
                '.$title_header.'
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function exportAccountDetail($data, $request)
    {
        $rows = '';
        foreach ($data['data'] as $index => $detail) {
            // $code_obj = '';
            // $code_name = '';
            // if (isset($detail->customer_id)) {
            //     $code_obj = $detail->customer->code;
            //     $code_name = $detail->customer->fullname;
            // } else if (isset($detail->employee_id)) {
            //     $code_obj = $detail->obj_employee->info->code;
            //     $code_name = $detail->obj_employee->info->fullname;
            // } else if (isset($detail->product_id)) {
            //     $code_obj = $detail->product->code;
            //     $code_name = $detail->product->name;
            // } else {
            //     $code_obj = '';
            //     $code_name = '';
            // }

            // $ref_name = '';
            // $ref_identify_number = '';
            // foreach ($detail->refs as $key => $ref) {
            //     if (count($detail->refs) != ($key + 1)) {
            //         $ref_name .= str_replace('&', '&amp;', $ref->name) .'<span>,</span>';
            //         $ref_identify_number .= str_replace('&', '&amp;', $ref->identify_number) .'<span>,</span>';
            //     } else {
            //         $ref_name .= str_replace('&', '&amp;', $ref->name);
            //         $ref_identify_number .= str_replace('&', '&amp;', $ref->identify_number);
            //     }
            // }

            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.(  $detail->contractable_code ? str_replace('&', '&amp;', $detail->contractable_code) : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->invoiceable_date_accounting ? Carbon::parse($detail->invoiceable_date_accounting)->format('d/m/Y') : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->invoiceable_code ? str_replace('&', '&amp;', $detail->invoiceable_code) : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->object_code ? str_replace('&', '&amp;', $detail->object_code) : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->object_name ? str_replace('&', '&amp;', $detail->object_name) : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->invoiceable ? str_replace('&', '&amp;', $detail->invoiceable->note) : '-').'</td>';
            if ($request->type_report != 1) {
                $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->currency_name ? $detail->currency_name : '-').'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail['type'] == 1 && $detail['currency_id'] != 1 ? ($detail['money_value']) : '-').'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail['type'] == 2 && $detail['currency_id'] != 1 ? ($detail['money_value']) : '-').'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'.( ($detail['exchange_rate']) ).'</td>';
            }
            $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail->type == 1 ? ($detail->money_value_exchange) : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail->type == 2 ? ($detail->money_value_exchange) : '-').'</td>';
            if ($request->type_report == 1) {
                $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail['debt_finish'] > 0 ? ($detail['debt_finish']) : '-').'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'.($detail['debt_finish'] < 0 ? ($detail['debt_finish']) : '-').'</td>';
            }
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->ac_ref_number ? str_replace('&', '&amp;',$detail->ac_ref_number) : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->ac_ref_name ? str_replace('&', '&amp;',$detail->ac_ref_name) : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->work_code ? str_replace('&', '&amp;',$detail->work_code) : '-').'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'.($detail->cost_debt_code ? str_replace('&', '&amp;',$detail->cost_debt_code) : '-').'</td>';
        }

        $title_header = '';
        if ($request->type_report == 1) {
            $title_header .= '<tr>
                                <th style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Đơn hàng/Hợp đồng</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Ngày hạch toán</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Số chứng từ</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Mã đối tượng</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Tên đối tượng</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 180px" rowspan="2"><b>Diễn giải</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Phát sinh nợ</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Phát sinh có</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Nợ cuối kì</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Có cuối kì</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 300px" colspan="2"><b>Tài khoản đối ứng</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Mã vụ việc</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Mã phí</b></th>
                            </tr>';
            $title_header .= '<tr>
                                <th style="border: 1px solid black; text-align: center; width: 100px;"><b>Tài khoản</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 200px;"><b>Tên tài khoản</b></th>
                            </tr>';
            $title_header .= '<tr>
                                <th colspan="7" style="border: 1px solid black; text-align: right;"><b>Số dư đầu kỳ</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['dept_begin'] > 0 ? (abs($data['dept_begin'])) : '-' ).'</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['dept_begin'] < 0 ? (abs($data['dept_begin'])) : '-' ).'</b></th>
                                <th colspan="6" style="border: 1px solid black; text-align: right;"></th>
                            </tr>';
            $title_header .= '<tr>
                                <th colspan="7" style="border: 1px solid black; text-align: right;"><b>Tổng phát sinh</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['total_dept_amount'] != 0 ? (abs($data['total_dept_amount'])) : '-' ).'</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['total_has_amount'] != 0 ? (abs($data['total_has_amount'])) : '-' ).'</b></th>
                                <th colspan="6" style="border: 1px solid black; text-align: right;"></th>
                            </tr>';
            $title_header .= '<tr>
                                <th colspan="7" style="border: 1px solid black; text-align: right;"><b>Số dư cuối kỳ</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['debt_finish'] > 0 ? (abs($data['debt_finish'])) : '-' ).'</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['debt_finish'] < 0 ? (abs($data['debt_finish'])) : '-' ).'</b></th>
                                <th colspan="6" style="border: 1px solid black; text-align: right;"></th>
                            </tr>';
        } else {
            $title_header .= '<tr>
                                <th style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Đơn hàng/Hợp đồng</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Ngày hạch toán</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Số chứng từ</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Mã đối tượng</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Tên đối tượng</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 180px" rowspan="2"><b>Diễn giải</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Loại tiền</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 240px" colspan="2"><b>Số phát sinh ngoại tệ</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Tỷ giá</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 240px" colspan="2"><b>Số phát sinh VNĐ</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 300px" colspan="2"><b>Tài khoản đối ứng</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Mã vụ việc</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Mã phí</b></th>
                            </tr>';
            $title_header .= '<tr>
                                <th style="border: 1px solid black; text-align: center; width: 120px;"><b>Nợ</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 120px;"><b>Có</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 120px;"><b>Nợ</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 120px;"><b>Có</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 100px;"><b>Tài khoản</b></th>
                                <th style="border: 1px solid black; text-align: center; width: 200px;"><b>Tên tài khoản</b></th>
                            </tr>';
            $title_header .= '<tr>
                                <th colspan="7" style="border: 1px solid black; text-align: right;"><b>Số dư đầu kỳ</b></th>
                                <th colspan="4" style="border: 1px solid black; text-align: right;"></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['dept_begin'] > 0 ? (abs($data['dept_begin'])) : '-' ).'</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( $data['dept_begin'] < 0 ? (abs($data['dept_begin'])) : '-' ).'</b></th>
                                <th colspan="4" style="border: 1px solid black; text-align: right;"></th>
                            </tr>';
            foreach ($data['total_dept'] as $item) {
                $title_header .= '<tr>
                                    <th colspan="7" style="border: 1px solid black; text-align: right;">
                                        <b>Tổng phát sinh</b>
                                    </th>
                                    <th>'.( $item['currency_name'] ).'</th>
                                    <th style="border: 1px solid black; text-align: right;">
                                        <b>'. ((($item['total_dept_money'] - $item['total_has_money']) > 0 && $item['currency_id'] != 1) ? (($item['total_dept_money'] - $item['total_has_money'])) : '-' ).'</b>
                                    </th>
                                    <th style="border: 1px solid black; text-align: right;">
                                        <b>'. ((($item['total_dept_money'] - $item['total_has_money']) < 0 && $item['currency_id'] != 1) ? ((abs($item['total_dept_money'] - $item['total_has_money']))) : '-' ).'</b>
                                    </th>
                                    <th></th>
                                    <th style="border: 1px solid black; text-align: right;">
                                        <b>'. (($item['total_dept_money_exchange'] - $item['total_has_money_exchange']) > 0 ? (($item['total_dept_money_exchange'] - $item['total_has_money_exchange'])) : '-' ).'</b>
                                    </th>
                                    <th style="border: 1px solid black; text-align: right;">
                                        <b>'. (($item['total_dept_money_exchange'] - $item['total_has_money_exchange']) < 0 ? ((abs($item['total_dept_money_exchange'] - $item['total_has_money_exchange']))) : '-' ).'</b>
                                    </th>
                                    <th colspan="4" style="border: 1px solid black; text-align: right;"></th>
                                </tr>';
            }
            $title_header .= '<tr>
                                <th colspan="7" style="border: 1px solid black; text-align: right;"><b>Số dư cuối kỳ</b></th>
                                <th colspan="4" style="border: 1px solid black; text-align: right;"></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( isset($data['dept_finish']) && $data['dept_finish'] > 0 ? (abs($data['dept_finish'])) : '-' ).'</b></th>
                                <th style="border: 1px solid black; text-align: right;"><b>'.( isset($data['dept_finish']) && $data['dept_finish'] < 0 ? (abs($data['dept_finish'])) : '-' ).'</b></th>
                                <th colspan="4" style="border: 1px solid black; text-align: right;"></th>
                            </tr>';
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                '.$title_header.'
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

}
