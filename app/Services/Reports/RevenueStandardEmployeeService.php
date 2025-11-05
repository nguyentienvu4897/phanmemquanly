<?php

namespace App\Services\Reports;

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
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccounting;
use App\Model\Warehouse\ProductImportDetail;
use App\Services\Sale\Firm\Contract\FirmContractCostService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RevenueStandardEmployeeService
{

    protected $permissions = [];

    public function __construct($permissions, $price_types)
    {
        $this->permissions = $permissions;
        $this->price_types = $price_types;
    }



    public function getFirmData($request)
    {
        $firm_query = AccountDetail::query()->from('account_details as ac')
            ->where('ac.account_id', 22)
            ->where('ac.contractable_type', FirmContract::class)
            ->leftJoin('firm_contracts as firm', 'firm.id', '=', 'ac.contractable_id')
            ->whereNotIn('firm.type', [3, 6, 10])
            ->whereDate('firm.created_at', '>', '2023-07-01')
            ->groupBy('ac.contractable_id');
        if ($request->date_from) {
            $firm_query->where('ac.invoiceable_date_accounting', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $firm_query->where('ac.invoiceable_date_accounting', '<=', $request->date_to);
        }
        $firm_ids = $firm_query->orderBy('ac.contractable_id')->pluck('ac.contractable_id')->toArray();
        $firm_raw = FirmContract::query()->from('firm_contracts as firm')
            ->select([
                'firm.id',
                DB::raw('COALESCE(firm1.id, firm.id) as parent_contract_id'),
                DB::raw('COALESCE(firm1.code, firm.code) as parent_contract_code'),
                'firm.customer_id',
                'firm.created_by',
                'firm.department_id',
                'firm.company_id',
                'firm.created_at',
                DB::raw('(firm.total_before_vat - COALESCE(annex.total_before_vat, 0)) as total_before_vat'),
                'firm.price_type',
                DB::raw('(COALESCE(fp.standard_amount, 0) + COALESCE(rc.standard_amount, 0)) as standard_amount'),
                DB::raw('(COALESCE(fp.net_amount, 0) + COALESCE(rc.net_amount, 0)) as net_amount'),
                DB::raw('(COALESCE(fp.standard_amount_annex, 0) + COALESCE(rc.standard_amount_annex, 0)) as standard_amount_annex'),
                DB::raw('COALESCE(fp.standard_amount_return, 0) as standard_amount_return'),

                // đinh mức giảm giá còn lại (định mức giảm giá - giảm giá - thưởng NVKD)
                DB::raw('(COALESCE(fp.discount_rate, 0) + COALESCE(rc.discount_rate, 0)) - (COALESCE(fp.discount, 0) + COALESCE(rc.discount, 0)) - (fsa.market_costs_percent / 100 * (COALESCE(fp.before_vat, 0) + COALESCE(rc.before_vat, 0))) as remaining_quota'),
                DB::raw('(COALESCE(fp.discount_rate_annex, 0) + COALESCE(rc.discount_rate_annex, 0)) - (COALESCE(fp.discount_annex, 0) + COALESCE(rc.discount_annex, 0)) - (fsa.market_costs_percent / 100 * (COALESCE(fp.before_vat_annex, 0) + COALESCE(rc.before_vat_annex, 0))) as remaining_quota_annex'),
                DB::raw('COALESCE(fp.discount_rate_return, 0) - COALESCE(fp.discount_return, 0)  - (fsa.market_costs_percent / 100 * COALESCE(fp.before_vat_return, 0)) as remaining_quota_return'),

                // chi phí dự phòng
                DB::raw('(fsa.redundancy_cost / (fsa.before_vat_product + fsa.before_vat_repair_service) * (COALESCE(fp.before_vat, 0) + COALESCE(rc.before_vat, 0))) as contingency_expense'),
                DB::raw('(fsa.redundancy_cost / (fsa.before_vat_product + fsa.before_vat_repair_service) * (COALESCE(fp.before_vat_annex, 0) + COALESCE(rc.before_vat_annex, 0))) as contingency_expense_annex'),
                DB::raw('(fsa.redundancy_cost / (fsa.before_vat_product + fsa.before_vat_repair_service) * COALESCE(fp.before_vat_return, 0)) as contingency_expense_return'),

            ])
            ->where(function ($sql) use ($firm_ids) {
                $sql->whereIn('firm.id', $firm_ids)->orWhereIn('firm.parent_contract_id', $firm_ids);
            })
            ->whereNotIn('firm.type', [3, 6, 10])
            ->whereDate('firm.created_at', '>', '2023-07-01');
        if ($request->target == 1) {
            $firm_raw->where('firm.status', '!=', 10);
        }
        if ($request->target == 2) {
            $firm_raw->where('firm.status', 10);
        }
        $firm_raw = $this->filter($request, $firm_raw, 'firm');
        $firm_raw->leftJoin('firm_support_accounting as fsa', 'fsa.contractable_id', '=', 'firm.id')
            ->leftJoin('firm_contracts as firm1', function ($join) {
                $join->on('firm1.id', '=', 'firm.parent_contract_id')->where('firm.type', '!=', 8);
            })
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('firm_contract_tab_products as fctp')
                    ->select([
                        'fctp.firm_contract_id',
                        DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as standard_amount'),
                        DB::raw('SUM(fctp.root_quantity * fctp.net_price) as net_amount'),
                        DB::raw('SUM((fctp.root_quantity - fctp.quantity) * fctp.standard_price) as standard_amount_annex'),
                        // DB::raw('SUM((fctp.root_quantity - fctp.quantity) * fctp.net_price) as net_amount_annex'),
                        DB::raw('SUM(LEAST((fctp.quantity - fctp.exported_qty), fctp.returned_qty) * fctp.standard_price) as standard_amount_return'),
                        // DB::raw('SUM(LEAST((fctp.quantity - fctp.exported_qty), fctp.returned_qty) * fctp.net_price) as net_amount_return'),
                        // tinh đinh muc giam gia
                        DB::raw('SUM(fctp.root_quantity * fctp.price * fctp.sale_max_percent / 100) as discount_rate'),
                        DB::raw('SUM((fctp.root_quantity - fctp.quantity) * fctp.price * fctp.sale_max_percent / 100) as discount_rate_annex'),
                        DB::raw('SUM(LEAST((fctp.quantity - fctp.exported_qty), fctp.returned_qty) * fctp.price * fctp.sale_max_percent / 100) as discount_rate_return'),

                        // giam gia
                        DB::raw('SUM(fctp.root_quantity * (fctp.price_with_extra - fctp.allocated_price)) as discount'),
                        DB::raw('SUM((fctp.root_quantity - fctp.quantity) * (fctp.price_with_extra - fctp.allocated_price)) as discount_annex'),
                        DB::raw('SUM(LEAST((fctp.quantity - fctp.exported_qty), fctp.returned_qty) * (fctp.price_with_extra - fctp.allocated_price)) as discount_return'),

                        // trước thuế
                        DB::raw('SUM(fctp.root_quantity * fctp.allocated_price) as before_vat'),
                        DB::raw('SUM((fctp.root_quantity - fctp.quantity) * fctp.allocated_price) as before_vat_annex'),
                        DB::raw('SUM(LEAST((fctp.quantity - fctp.exported_qty), fctp.returned_qty) * fctp.allocated_price) as before_vat_return'),

                    ])
                    ->leftJoin('firm_contracts as firm2', 'firm2.id', '=', 'fctp.firm_contract_id')
                    ->whereNotIn('firm2.type', [3, 6, 10])
                    ->where('firm2.created_at', '>', '2023-07-01');
                if ($request->target == 1) {
                    $q->where('firm2.status', '!=', 10);
                }
                if ($request->target == 2) {
                    $q->where('firm2.status', 10);
                }
                $q = $this->filter($request, $q, 'firm2');
                $q->groupBy('fctp.firm_contract_id');
            }, 'fp', function ($join) {
                $join->on('fp.firm_contract_id', '=', 'firm.id');
            })
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('firm_contract_costs as fcc')
                    ->select([
                        'fcc.firm_contract_id',
                        DB::raw('SUM(CASE WHEN fcc.revenue_calculation = 1 THEN fcc.standard_price ELSE 0 END) as standard_amount'),
                        DB::raw('SUM(CASE WHEN fcc.revenue_calculation = 1 THEN fcc.net_price ELSE 0 END) as net_amount'),
                        DB::raw('SUM(CASE WHEN fcc.is_decrease = 1 AND fcc.revenue_calculation = 1 THEN fcc.standard_price ELSE 0 END) as standard_amount_annex'),
                        // DB::raw('SUM(CASE WHEN fcc.is_decrease = 1 AND fcc.revenue_calculation = 1 THEN fcc.net_price ELSE 0 END) as net_amount_annex'),
                        // tinh dinh muc giam gia
                        DB::raw('SUM(fcc.price * fcc.sale_max_percent / 100) as discount_rate'),
                        DB::raw('SUM(CASE WHEN fcc.is_decrease = 1 THEN (fcc.price * fcc.sale_max_percent / 100) ELSE 0 END) as discount_rate_annex'),

                        // giam gia bỏ vận chuyển
                        DB::raw('SUM(CASE WHEN fcc.name != "Chi phí vận chuyển" THEN fcc.value_discount ELSE 0 END) as discount'),
                        DB::raw('SUM(CASE WHEN fcc.name != "Chi phí vận chuyển" AND fcc.is_decrease = 1 THEN fcc.value_discount ELSE 0 END) as discount_annex'),

                        // trước thuế
                        DB::raw('SUM(CASE WHEN fcc.revenue_calculation = 1 THEN (fcc.price + fcc.value_extra - fcc.value_discount) ELSE 0 END) as before_vat'),
                        DB::raw('SUM(CASE WHEN fcc.is_decrease = 1 AND fcc.revenue_calculation = 1 THEN (fcc.price + fcc.value_extra - fcc.value_discount) ELSE 0 END) as before_vat_annex'),

                    ])
                    ->leftJoin('firm_contracts as firm3', 'firm3.id', '=', 'fcc.firm_contract_id')
                    ->whereNotIn('firm3.type', [3, 6, 10])
                    ->where('firm3.created_at', '>', '2023-07-01');
                if ($request->target == 1) {
                    $q->where('firm3.status', '!=', 10);
                }
                if ($request->target == 2) {
                    $q->where('firm3.status', 10);
                }
                $q = $this->filter($request, $q, 'firm3');
                $q->groupBy('fcc.firm_contract_id');
            }, 'rc', function ($join) {
                $join->on('rc.firm_contract_id', '=', 'firm.id');
            })
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('firm_contracts as firm_annex')
                    ->select([
                        'firm_annex.parent_contract_id',
                        DB::raw('SUM(firm_annex.total_before_vat) as total_before_vat')
                    ])
                    ->whereIn('firm_annex.type', [3, 6, 10])
                    ->where('firm_annex.status', 3)
                    ->leftJoin('firm_contracts as firm4', 'firm4.id', '=', 'firm_annex.parent_contract_id')
                    ->where('firm4.created_at', '>', '2023-07-01');
                if ($request->target == 1) {
                    $q->where('firm4.status', '!=', 10);
                }
                if ($request->target == 2) {
                    $q->where('firm4.status', 10);
                }
                $q = $this->filter($request, $q, 'firm4');
                $q->groupBy('firm_annex.parent_contract_id');
            }, 'annex', function ($join) {
                $join->on('annex.parent_contract_id', '=', 'firm.id');
            });


        $firm_final = DB::table($firm_raw, 'firm_final')
            ->select([
                'firm_final.parent_contract_id as contract_id',
                'firm_final.parent_contract_code as contract_code',
                'firm_final.customer_id',
                'firm_final.created_by',
                'firm_final.department_id',
                'firm_final.company_id',
                'firm_final.price_type',
                'firm_final.created_at',
                DB::raw('"firm" as contract_type'),
                DB::raw('SUM(firm_final.total_before_vat) as total_before_vat'),
                DB::raw('SUM(firm_final.standard_amount + firm_final.contingency_expense + LEAST(firm_final.remaining_quota, 0)) as standard_amount'),
                DB::raw('SUM(firm_final.standard_amount_annex + firm_final.contingency_expense_annex + LEAST(firm_final.remaining_quota_annex, 0)) as standard_amount_annex'),
                DB::raw('SUM(firm_final.standard_amount_return + firm_final.contingency_expense_return + LEAST(firm_final.remaining_quota_return, 0)) as standard_amount_return'),

                DB::raw('SUM(firm_final.net_amount + firm_final.contingency_expense + LEAST(firm_final.remaining_quota, 0)) as net_amount'),

            ])
            ->groupBy('firm_final.parent_contract_id')->orderBy('firm_final.department_id')->orderBy('firm_final.created_by');

        return $firm_final;
    }

    public function getWrData($request)
    {
        $query = AccountDetail::query()->from('account_details as ac')
            ->where('ac.account_id', 22)
            ->where('ac.contractable_type', WrServiceContract::class)
            ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'ac.contractable_id')
            ->where('wr.type', '!=', 4)
            ->whereDate('wr.created_at', '>', '2023-07-01')
            ->groupBy('ac.contractable_id');
        if ($request->date_from) {
            $query->where('ac.invoiceable_date_accounting', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->where('ac.invoiceable_date_accounting', '<=', $request->date_to);
        }
        $ids = $query->pluck('ac.contractable_id')->toArray();

        $raw = WrServiceContract::query()->from('wr_service_contracts as wr')
            ->select([
                'wr.id',
                DB::raw('COALESCE(wr.parent_id, wr.id) as parent_contract_id'),
                DB::raw('COALESCE(_wr.code, wr.code) as parent_contract_code'),
                'wr.customer_id',
                'wr.created_by',
                'wr.department_id',
                'wr.company_id',
                'wr.created_at',

                DB::raw('(wr.total_before_vat - COALESCE(annex.total_before_vat, 0)) as total_before_vat'),
                DB::raw('"1" as price_type'),
                DB::raw('(COALESCE(sub1.standard_amount, 0) + COALESCE(sub2.standard_amount, 0) + COALESCE(sub3.standard_amount, 0) + COALESCE(sub4.standard_amount, 0)) as standard_amount'),
                DB::raw('(COALESCE(sub1.net_amount, 0) + COALESCE(sub2.net_amount, 0) + COALESCE(sub3.net_amount, 0) + COALESCE(sub4.net_amount, 0)) as net_amount'),
                DB::raw('(COALESCE(sub1.standard_amount_annex, 0) + COALESCE(sub2.standard_amount_annex, 0) + COALESCE(sub3.standard_amount_annex, 0) + COALESCE(sub4.standard_amount_annex, 0)) as standard_amount_annex'),
                DB::raw('COALESCE(sub3.standard_amount_return, 0) as standard_amount_return'),

                // đinh mức giảm giá còn lại (định mức giảm giá - giảm giá - thưởng NVKD)
                DB::raw('
                (
                    COALESCE(sub1.discount_rate, 0) +
                    COALESCE(sub2.discount_rate, 0) +
                    COALESCE(sub3.discount_rate, 0) +
                    COALESCE(sub4.discount_rate, 0) +
                    COALESCE(sub7.discount_cost, 0) -
                    (
                        wrsa.market_cost_percent / 100 *
                        (
                            COALESCE(sub1.before_vat, 0) +
                            COALESCE(sub2.before_vat, 0) +
                            COALESCE(sub3.before_vat, 0) +
                            COALESCE(sub4.before_vat, 0)
                        )
                    )
                ) as remaining_quota'),
                DB::raw('
                (
                    COALESCE(sub1.discount_rate_annex, 0) +
                    COALESCE(sub2.discount_rate_annex, 0) +
                    COALESCE(sub3.discount_rate_annex, 0) +
                    COALESCE(sub4.discount_rate_annex, 0) +
                    COALESCE(sub7.discount_cost_annex, 0) -
                    (
                        wrsa.market_cost_percent / 100 *
                        (
                            COALESCE(sub1.before_vat_annex, 0) +
                            COALESCE(sub2.before_vat_annex, 0) +
                            COALESCE(sub3.before_vat_annex, 0) +
                            COALESCE(sub4.before_vat_annex, 0)
                        )
                    )
                ) as remaining_quota_annex'),
                DB::raw('COALESCE(sub3.discount_rate_return, 0) + (wrsa.market_cost_percent / 100 * COALESCE(sub3.before_vat_return, 0)) as remaining_quota_return'),

                // chi phí dự phòng
                DB::raw('(wrsa.contingency_expense_percent * (COALESCE(sub1.before_vat, 0) + COALESCE(sub2.before_vat, 0) + COALESCE(sub3.before_vat, 0) + COALESCE(sub4.before_vat, 0))) as contingency_expense'),
                DB::raw('(wrsa.contingency_expense_percent * (COALESCE(sub1.before_vat_annex, 0) + COALESCE(sub2.before_vat_annex, 0) + COALESCE(sub3.before_vat_annex, 0) + COALESCE(sub4.before_vat_annex, 0))) as contingency_expense_annex'),
                DB::raw('(wrsa.contingency_expense_percent * COALESCE(sub3.before_vat_return, 0)) as contingency_expense_return'),
                // sub1,sub2,sub4 là dịch vụ
                // sub3,sub5,sub6 là hàng hóa
            ])
            ->where(function ($sql) use ($ids) {
                $sql->whereIn('wr.id', $ids)->orWhereIn('wr.parent_id', $ids);
            })
            ->whereNotIn('wr.type', [4])
            ->whereDate('wr.created_at', '>', '2023-07-01');
        if ($request->target == 1) {
            $raw->where('wr.status', '!=', 5);
        }
        if ($request->target == 2) {
            $raw->where('wr.status', 5);
        }
        $raw = $this->filter($request, $raw, 'wr');
        $raw->leftJoin('wr_support_accounting as wrsa', 'wrsa.contractable_id', '=', 'wr.id')
            ->leftJoin('wr_service_contracts as _wr', '_wr.id', '=', 'wr.parent_id')
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('wr_service_contract_products as wrscp')
                    ->select([
                        'wrscp.wr_service_contract_id',
                        DB::raw('SUM(wrscp.engineering_work_qty * wrscp.standard_price) as standard_amount'),
                        DB::raw('SUM(wrscp.engineering_work_qty * wrscp.net_price) as net_amount'),
                        DB::raw('SUM(wrscp.annex_qty * wrscp.standard_price) as standard_amount_annex'),
                        // DB::raw('SUM(wrscp.annex_qty * wrscp.net_price) as net_amount_annex'),

                        // tinh đinh muc giam gia - giảm giá
                        DB::raw('
                (SUM(wrscp.engineering_work_qty *
                (
                    wrscp.sell_engineering_work - (wrscp.sell_engineering_work * wrscp.sale_percent / 100)
                ) * de.discount_rate / 100) - wr1.work_repair_discount
                ) as discount_rate'),
                        DB::raw('(
                    SUM(wrscp.annex_qty *
                    (
                        wrscp.sell_engineering_work - (wrscp.sell_engineering_work * wrscp.sale_percent / 100)
                    ) * de.discount_rate / 100) -
                    (
                        SUM(wrscp.annex_qty * wrscp.price_after_discount) /
                        SUM(wrscp.amount_after_discount)
                    ) * wr1.work_repair_discount) as discount_rate_annex'),

                        // trước thuế
                        DB::raw('(SUM(wrscp.amount_after_discount) - wr1.work_repair_discount) as before_vat'),
                        DB::raw('(SUM(wrscp.annex_qty * wrscp.price_after_discount) - (SUM(wrscp.annex_qty * wrscp.price_after_discount) / SUM(wrscp.amount_after_discount)) * wr1.work_repair_discount ) as before_vat_annex'),

                    ])
                    ->leftJoin('device_errors as de', 'de.id', '=', 'wrscp.device_error_id')
                    ->leftJoin('wr_service_contracts as wr1', 'wr1.id', '=', 'wrscp.wr_service_contract_id')
                    ->whereNotIn('wr1.type', [4])
                    ->where('wr1.created_at', '>', '2023-07-01');
                if ($request->target == 1) {
                    $q->where('wr1.status', '!=', 5);
                }
                if ($request->target == 2) {
                    $q->where('wr1.status', 5);
                }
                $q = $this->filter($request, $q, 'wr1');
                $q->groupBy('wrscp.wr_service_contract_id');
            }, 'sub1', function ($join) {
                $join->on('sub1.wr_service_contract_id', '=', 'wr.id');
            })
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('wr_service_contract_product_services as wrscps')
                    ->select([
                        'wrscps.wr_service_contract_id',
                        DB::raw('SUM(wrscps.quantity * wrscps.standard_price) as standard_amount'),
                        DB::raw('SUM(wrscps.quantity * wrscps.net_price) as net_amount'),
                        DB::raw('SUM(wrscps.annex_qty * wrscps.standard_price) as standard_amount_annex'),
                        // DB::raw('SUM(wrscps.annex_qty * wrscps.net_price) as net_amount_annex'),

                        // tinh đinh muc giam gia
                        DB::raw('(SUM(wrscps.quantity * (wrscps.sell_price - wrscps.sell_price * wrscps.sale_percent / 100) * wrscps.sale_max_percent / 100) - wr2.service_repair_discount) as discount_rate'),
                        DB::raw('SUM(wrscps.annex_qty * (wrscps.sell_price - wrscps.sell_price * wrscps.sale_percent / 100) * wrscps.sale_max_percent / 100) - (SUM(wrscps.annex_qty * wrscps.price_after_discount) / SUM(wrscps.amount_after_discount) * wr2.service_repair_discount) as discount_rate_annex'),

                        // trước thuế
                        DB::raw('(SUM(wrscps.amount_after_discount) - wr2.service_repair_discount) as before_vat'),
                        DB::raw('SUM(wrscps.annex_qty * wrscps.price_after_discount) - (SUM(wrscps.annex_qty * wrscps.price_after_discount) / SUM(wrscps.amount_after_discount) * wr2.service_repair_discount) as before_vat_annex'),

                    ])
                    ->leftJoin('wr_service_contracts as wr2', 'wr2.id', '=', 'wrscps.wr_service_contract_id')
                    ->whereNotIn('wr2.type', [4])
                    ->where('wr2.created_at', '>', '2023-07-01');
                $q = $this->filter($request, $q, 'wr2');
                if ($request->target == 1) {
                    $q->where('wr2.status', '!=', 5);
                }
                if ($request->target == 2) {
                    $q->where('wr2.status', 5);
                }
                $q->groupBy('wrscps.wr_service_contract_id');
            }, 'sub2', function ($join) {
                $join->on('sub2.wr_service_contract_id', '=', 'wr.id');
            })
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('wr_service_contract_items as wrscpi')
                    ->select([
                        'wrscpi.wr_service_contract_id',
                        DB::raw('SUM(wrscpi.root_qty * wrscpi.standard_price) as standard_amount'),
                        DB::raw('SUM(wrscpi.root_qty * wrscpi.net_price) as net_amount'),
                        DB::raw('SUM(wrscpi.annex_qty * wrscpi.standard_price) as standard_amount_annex'),
                        DB::raw('SUM(LEAST((wrscpi.root_qty - wrscpi.annex_qty - wrscpi.exported_qty), wrscpi.returned_qty) * wrscpi.standard_price) as standard_amount_return'),

                        // tinh đinh muc giam gia
                        DB::raw('SUM(wrscpi.root_qty * wrscpi.price_list_after_discount * wrscpi.sale_max_percent / 100) as discount_rate'),
                        DB::raw('SUM(wrscpi.annex_qty * wrscpi.price_list_after_discount * wrscpi.sale_max_percent / 100) as discount_rate_annex'),
                        DB::raw('SUM(LEAST((wrscpi.root_qty - wrscpi.annex_qty - wrscpi.exported_qty), wrscpi.returned_qty) * wrscpi.price_list_after_discount * wrscpi.sale_max_percent / 100)  as discount_rate_return'),

                        // trước thuế
                        DB::raw('SUM(wrscpi.root_qty * wrscpi.price_after_discount) as before_vat'),
                        DB::raw('SUM(wrscpi.annex_qty * wrscpi.price_after_discount) as before_vat_annex'),
                        DB::raw('SUM(LEAST((wrscpi.root_qty - wrscpi.annex_qty - wrscpi.exported_qty), wrscpi.returned_qty) * wrscpi.price_after_discount) as before_vat_return'),

                    ])
                    ->leftJoin('wr_service_contracts as wr3', 'wr3.id', '=', 'wrscpi.wr_service_contract_id')
                    ->whereNotIn('wr3.type', [4])
                    ->where('wr3.created_at', '>', '2023-07-01');
                if ($request->target == 1) {
                    $q->where('wr3.status', '!=', 5);
                }
                if ($request->target == 2) {
                    $q->where('wr3.status', 5);
                }
                $q = $this->filter($request, $q, 'wr3');
                $q->groupBy('wrscpi.wr_service_contract_id');
            }, 'sub3', function ($join) {
                $join->on('sub3.wr_service_contract_id', '=', 'wr.id');
            })
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('wr_service_contract_extend_product_services as exts')
                    ->select([
                        'exts.wr_service_contract_id',
                        DB::raw('SUM(exts.quantity * exts.standard_price) as standard_amount'),
                        DB::raw('SUM(exts.quantity * exts.net_price) as net_amount'),
                        DB::raw('SUM(exts.annex_qty * exts.standard_price) as standard_amount_annex'),
                        // DB::raw('SUM(exts.annex_qty * exts.net_price) as net_amount_annex'),

                        // tinh đinh muc giam gia
                        DB::raw('(SUM(exts.quantity * (exts.price - exts.price * exts.sale_percent / 100) * exts.sale_max_percent / 100) - wr4.work_maintain_discount) as discount_rate'),
                        DB::raw('SUM(exts.annex_qty * (exts.price - exts.price * exts.sale_percent / 100) * exts.sale_max_percent / 100) - (SUM(exts.annex_qty * exts.price_after_discount) / SUM(exts.amount_after_discount) * wr4.work_maintain_discount) as discount_rate_annex'),

                        // trước thuế
                        DB::raw('(SUM(exts.amount_after_discount) - wr4.work_maintain_discount) as before_vat'),
                        DB::raw('SUM(exts.annex_qty * exts.price_after_discount) - (SUM(exts.annex_qty * exts.price_after_discount) / SUM(exts.amount_after_discount) * wr4.work_maintain_discount) as before_vat_annex'),

                    ])
                    ->leftJoin('wr_service_contracts as wr4', 'wr4.id', '=', 'exts.wr_service_contract_id')
                    ->whereNotIn('wr4.type', [4])
                    ->where('wr4.created_at', '>', '2023-07-01');
                if ($request->target == 1) {
                    $q->where('wr4.status', '!=', 5);
                }
                if ($request->target == 2) {
                    $q->where('wr4.status', 5);
                }
                $q = $this->filter($request, $q, 'wr4');
                $q->groupBy('exts.wr_service_contract_id');
            }, 'sub4', function ($join) {
                $join->on('sub4.wr_service_contract_id', '=', 'wr.id');
            })

            ->leftJoinSub(function ($q) use ($request) {
                $q->from('wr_service_contract_costs as wrc')
                    ->select([
                        'wrc.wr_service_contract_id',
                        DB::raw('SUM(wrc.discount_value_repair) as discount_cost'),
                        DB::raw('SUM(COALESCE((wrc.repair_price_annex / wrc.repair_price), 0) * wrc.discount_value_repair) as discount_cost_annex')
                    ])
                    ->leftJoin('wr_service_contracts as wr7', 'wr7.id', '=', 'wrc.wr_service_contract_id')
                    ->whereNotIn('wr7.type', [4])
                    ->where('wr7.created_at', '>', '2023-07-01');
                if ($request->target == 1) {
                    $q->where('wr7.status', '!=', 5);
                }
                if ($request->target == 2) {
                    $q->where('wr7.status', 5);
                }
                $q = $this->filter($request, $q, 'wr7');
                $q->groupBy('wrc.wr_service_contract_id');
            }, 'sub7', function ($join) {
                $join->on('sub7.wr_service_contract_id', '=', 'wr.id');
            })
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('wr_service_contracts as wr_annex')
                    ->select([
                        'wr_annex.parent_id',
                        DB::raw('SUM(wr_annex.total_before_vat) as total_before_vat')
                    ])
                    ->whereIn('wr_annex.type', [4])
                    ->where('wr_annex.status', 3)
                    ->leftJoin('wr_service_contracts as wr8', 'wr8.id', '=', 'wr_annex.parent_id')
                    ->where('wr8.created_at', '>', '2023-07-01');
                if ($request->target == 1) {
                    $q->where('wr8.status', '!=', 5);
                }
                if ($request->target == 2) {
                    $q->where('wr8.status', 5);
                }
                $q = $this->filter($request, $q, 'wr8');
                $q->groupBy('wr_annex.parent_id');
            }, 'annex', function ($join) {
                $join->on('annex.parent_id', '=', 'wr.id');
            });


        $final = DB::table($raw, 'final')
            ->select([
                'final.parent_contract_id as contract_id',
                'final.parent_contract_code as contract_code',
                'final.customer_id',
                'final.created_by',
                'final.department_id',
                'final.company_id',
                'final.price_type',
                'final.created_at',
                DB::raw('"wr" as contract_type'),
                DB::raw('SUM(final.total_before_vat) as total_before_vat'),
                DB::raw('SUM(final.standard_amount + final.contingency_expense + LEAST(final.remaining_quota, 0)) as standard_amount'),
                DB::raw('SUM(final.standard_amount_annex + final.contingency_expense_annex + LEAST(final.remaining_quota_annex, 0)) as standard_amount_annex'),
                DB::raw('SUM(final.standard_amount_return + final.contingency_expense_return + LEAST(final.remaining_quota_return, 0)) as standard_amount_return'),

                DB::raw('SUM(final.net_amount + final.contingency_expense + LEAST(final.remaining_quota, 0)) as net_amount'),

            ])
            ->groupBy('final.parent_contract_id')->orderBy('final.department_id')->orderBy('final.created_by');
        return $final;
    }

    public function filter($request, $query, $prefix = '')
    {
        if ($this->permissions['is_all_company']) { } else if ($this->permissions['is_company']) {
            $query->where($prefix . '.company_id', auth()->user()->info->company_id);
        } else if ($this->permissions['is_department']) {
            $query->whereIn($prefix . '.department_id', auth()->user()->manage_departments);

        } else if ($this->permissions['is_part']) {
            $query->where($prefix . '.part_id', auth()->user()->info->part_id);
        } else {
            $query->where($prefix . '.created_by', auth()->user()->id);
        }
        if ($request->company_id) {
            $query->where($prefix . '.company_id', $request->company_id);
        }
        if ($request->department_id) {
            $query->where($prefix . '.department_id', $request->department_id);
        }
        if ($request->part_id) {
            $query->where($prefix . '.part_id', $request->part_id);
        }
        if ($request->employee_id) {
            $query->where($prefix . '.created_by', $request->employee_id);
        }
        if ($request->customer_id) {
            $query->where($prefix . '.customer_id', $request->customer_id);
        }
        if ($request->contract_code) {
            $query->where($prefix . '.code', $request->contract_code);
        }
        return $query;
    }

    public function getData($request, $level_show = 3)
    {
        $firm = $this->getFirmData($request);
        $wr = $this->getWrData($request);
        $result = $firm->union($wr);
        $query = DB::table($result, 'result');
        $select = [
            'result.*',
            'result.created_by as employee_id',
            // DB::raw('(result.standard_amount - result.standard_amount_annex - result.standard_amount_return) as standard_remain'),
            'c.code as customer_code',
            'c.fullname as customer_name',
            'em_info.code as employee_code',
            'em_info.fullname as employee_name',
            'dept.name as department_name',
        ];
        if ($level_show <= 2) {
            $select = array_merge($select, [
                DB::raw('SUM(result.total_before_vat) as total_before_vat'),
                DB::raw('SUM(result.net_amount) as net_amount'),
                DB::raw('SUM(result.standard_amount) as standard_amount'),
                DB::raw('SUM(result.standard_amount_annex) as standard_amount_annex'),
                DB::raw('SUM(result.standard_amount_return) as standard_amount_return')
            ]);
            array_push($select, DB::raw('SUM(result.standard_amount - result.standard_amount_annex - result.standard_amount_return) as standard_remain'));
            foreach ($this->price_types as $price_type) {
                $key = 'standard_' . $price_type->id;
                $sql = DB::raw("SUM(CASE WHEN result.price_type = $price_type->id THEN (result.standard_amount - result.standard_amount_annex - result.standard_amount_return) ELSE 0 END) as $key");
                array_push($select, $sql);
            }
        } else {
            array_push($select, DB::raw('(result.standard_amount - result.standard_amount_annex - result.standard_amount_return) as standard_remain'));
            foreach ($this->price_types as $price_type) {
                $key = 'standard_' . $price_type->id;
                $sql = DB::raw("CASE WHEN result.price_type = $price_type->id THEN (result.standard_amount - result.standard_amount_annex - result.standard_amount_return) ELSE 0 END as $key");
                array_push($select, $sql);
            }
        }

        $query->leftJoin('customers as c', 'c.id', '=', 'result.customer_id')
            ->leftJoin('departments as dept', 'dept.id', '=', 'result.department_id')
            ->leftJoin('employees as e', 'e.id', '=', 'result.created_by')
            ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id');
        if ($level_show <= 1) {
            $query->groupBy('result.department_id');
        } else if ($level_show <= 2) {
            $query->groupBy('result.created_by');
        }
        return $query->select($select)
            ->orderBy('result.department_id')
            ->orderBy('result.created_by')
            ->orderBy('result.created_at')
            ->get();
    }

    public function render($data, $price_types, $level_show = 3)
    {
        $departments = [];
        foreach ($data as $item) {
            $department_id = $item->department_id;

            if ($department_id) {
                $arr = [
                    'total_before_vat',
                    'net_amount',
                    'standard_amount',
                    // 'net_amount_annex',
                    'standard_amount_annex',
                    // 'net_amount_return',
                    'standard_amount_return',
                    'standard_remain'
                ];
                foreach ($price_types as $price_type) {
                    $key = 'standard_' . $price_type->id;
                    array_push($arr, $key);
                }
                if (isset($departments[$department_id])) {
                    foreach ($arr as $key) {
                        $departments[$department_id][$key] += $item->$key ?? 0;
                    }
                } else {
                    $departments[$department_id]['department_name'] = $item->department_name;
                    $departments[$department_id]['department_id'] = $item->department_id;
                    foreach ($arr as $key) {
                        $departments[$department_id][$key] = $item->$key ?? 0;
                    }
                    $departments[$department_id]['employees'] = [];
                }

                if ($level_show >= 2) {
                    $employees = $departments[$department_id]['employees'];
                    if (isset($employees[$item->employee_id])) {
                        foreach ($arr as $key) {
                            $employees[$item->employee_id][$key] += $item->$key ?? 0;
                        }
                    } else {
                        $employees[$item->employee_id]['employee_code'] = $item->employee_code;
                        $employees[$item->employee_id]['employee_name'] = $item->employee_name;
                        $employees[$item->employee_id]['employee_id'] = $item->employee_id;
                        foreach ($arr as $key) {
                            $employees[$item->employee_id][$key] = $item->$key ?? 0;
                        }
                        $employees[$item->employee_id]['contracts'] = [];
                    }
                    $departments[$department_id]['employees'] = $employees;
                }

                if ($level_show >= 3) {
                    $contract['contract_id'] = $item->contract_id;
                    $contract['contract_code'] = $item->contract_code;
                    $contract['contract_type'] = $item->contract_type;
                    $contract['customer_code'] = $item->customer_code;
                    $contract['customer_name'] = $item->customer_name;
                    foreach ($arr as $key) {
                        $contract[$key] = $item->$key ?? 0;
                    }

                    array_push($departments[$department_id]['employees'][$item->employee_id]['contracts'], $contract);
                }
            }
        }
        foreach ($departments as $key => $item) {
            $departments[$key]['employees'] = array_values($departments[$key]['employees']);
        }
        return collect(array_values($departments));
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
