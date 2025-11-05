<?php
namespace App\Services\Reports;

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\Work;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractItem;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\ImplementEmployee;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\SettlementContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellProduct;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Illuminate\Support\Facades\DB;

class MonitorContractImplementService {

    protected $permissions = [];

    public function __construct($permissions)
    {
        $this->permissions = $permissions;
    }



    public function getFirmData ($request, $work_ids) {
        $firm_acc = AccountDetail::query()->from('account_details as ac1')
            ->select([
                'ac1.contractable_id',
                DB::raw("SUM(CASE WHEN ac1.account_id = 22 AND ac1.type = 2 AND ac1.invoiceable_type IN ('App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport') THEN ac1.money_value_exchange ELSE 0 END )
                - SUM(CASE WHEN ac1.account_id = 22 AND ac1.type = 1 AND ac1.invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN ac1.money_value_exchange ELSE 0 END) as income_money"),
                ])
            ->where('ac1.account_id', 22)
            ->leftJoin('firm_contracts as firm5', function ($join) {
                $join->on('firm5.id', '=', 'ac1.contractable_id')->where('ac1.contractable_type', FirmContract::class);
            })
            // ->whereIn('ac1.invoiceable_type', [DeclareDebtBeginning::class, BillAdjustDept::class, BillIncome::class, BillIncomeReport::class])
            ->where('ac1.invoiceable_date_accounting', '>=', $request->date_from)
            ->where('ac1.invoiceable_date_accounting', '<=', $request->date_to)
            ->whereNotIn('firm5.type', [3,6,10,7,9])
            ->where('ac1.contractable_type', FirmContract::class)
            ->where('firm5.created_at', '>', '2023-07-01')
            ->groupBy('ac1.contractable_id');
            // ->havingRaw('income_money > 0');
        $firm_acc = $this->filter($request, $firm_acc, 'firm5');
        $firm_ids = $firm_acc->pluck('ac1.contractable_id')->toArray();

        $firm_raw = FirmContract::query()->from('firm_contracts as firm')
        ->select([
            'firm.id',
            DB::raw('COALESCE(firm1.id, firm.id) as parent_contract_id'),
            DB::raw('COALESCE(firm1.code, firm.code) as parent_contract_code'),
            'firm.customer_id',
            'firm.created_by',
            'firm.department_id',
            'firm.company_id',
            'revenue.revenue_contract',
            'firm_acc.income_money',
            'income_sub.income',
            'income_sub.incomed',
            DB::raw('(firm.total_after_vat - COALESCE(annex.total_after_vat, 0)) as total_after_vat'),
            DB::raw('(COALESCE(fp.standard_amount, 0) + COALESCE(rc.standard_amount, 0)) as standard_amount'),
            DB::raw('(COALESCE(export.standard_amount, 0) + COALESCE(borrow.standard_amount, 0) + COALESCE(sac_sub.standard_amount, 0) - COALESCE(import.standard_amount, 0)) as standard_amount_export'),
            DB::raw('(COALESCE(fp.standard_amount_exported, 0) + COALESCE(rc.standard_amount_exported, 0)) as standard_amount_exported'),

            // đinh mức giảm giá còn lại (định mức giảm giá - giảm giá - thưởng NVKD)
            DB::raw('(COALESCE(fp.discount_rate, 0) + COALESCE(rc.discount_rate, 0)) - (COALESCE(fp.discount, 0) + COALESCE(rc.discount, 0)) - (fsa.market_costs_percent / 100 * (COALESCE(fp.before_vat, 0) + COALESCE(rc.before_vat, 0))) as remaining_quota'),
            DB::raw('(COALESCE(export.discount_rate, 0) + COALESCE(borrow.discount_rate, 0) + COALESCE(sac_sub.discount_rate, 0) - COALESCE(import.discount_rate, 0)) - (COALESCE(export.discount, 0) + COALESCE(borrow.discount, 0) + COALESCE(sac_sub.discount, 0) - COALESCE(import.discount, 0)) - (fsa.market_costs_percent / 100 * (COALESCE(export.before_vat, 0) + COALESCE(borrow.before_vat, 0) + COALESCE(sac_sub.before_vat, 0) - COALESCE(import.before_vat, 0))) as remaining_quota_export'),
            DB::raw('(COALESCE(fp.discount_rate_exported, 0) + COALESCE(rc.discount_rate_exported, 0)) - (COALESCE(fp.discount_exported, 0) + COALESCE(rc.discount_exported, 0)) - (fsa.market_costs_percent / 100 * (COALESCE(fp.before_vat_exported, 0) + COALESCE(rc.before_vat_exported, 0))) as remaining_quota_exported'),

            // chi phí dự phòng
            DB::raw('(fsa.redundancy_cost / (fsa.before_vat_product + fsa.before_vat_repair_service) * (COALESCE(fp.before_vat, 0) + COALESCE(rc.before_vat, 0))) as contingency_expense'),
            DB::raw('(fsa.redundancy_cost / (fsa.before_vat_product + fsa.before_vat_repair_service) * (COALESCE(export.before_vat, 0) + COALESCE(borrow.before_vat, 0) + COALESCE(sac_sub.before_vat, 0) - COALESCE(import.before_vat, 0))) as contingency_expense_export'),
            DB::raw('(fsa.redundancy_cost / (fsa.before_vat_product + fsa.before_vat_repair_service) * (COALESCE(fp.before_vat_exported, 0) + COALESCE(rc.before_vat_exported, 0))) as contingency_expense_exported'),

        ])
        ->where(function ($sql) use ($firm_ids) {
            $sql->whereIn('firm.id', $firm_ids)->orWhereIn('firm.parent_contract_id', $firm_ids);
        })
        ->whereNotIn('firm.type', [3,6,10,7,9])
        ->where('firm.created_at', '>', '2023-07-01');
        $firm_raw = $this->filter($request, $firm_raw, 'firm');
        $firm_raw->leftJoin('firm_support_accounting as fsa', 'fsa.contractable_id', '=', 'firm.id')
        ->leftJoin('firm_contracts as firm1', function ($sql) { // join sang hợp đồng cha lấy thông tin nhưng trừ đơn hàng nguyên tắc
            $sql->on('firm1.id', '=', 'firm.parent_contract_id')->where('firm.type', '!=', 8);
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('firm_contract_tab_products as fctp')
            ->select([
                'fctp.firm_contract_id',
                DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as standard_amount'),
                DB::raw('SUM(fctp.exported_qty * fctp.standard_price) as standard_amount_exported'),
                // tinh đinh muc giam gia
                DB::raw('SUM(fctp.root_quantity * fctp.price * fctp.sale_max_percent / 100) as discount_rate'),
                DB::raw('SUM(fctp.exported_qty * fctp.price * fctp.sale_max_percent / 100) as discount_rate_exported'),
                // giam gia
                DB::raw('SUM(fctp.root_quantity * (fctp.price_with_extra - fctp.allocated_price)) as discount'),
                DB::raw('SUM(fctp.exported_qty * (fctp.price_with_extra - fctp.allocated_price)) as discount_exported'),
                // trước thuế
                DB::raw('SUM(fctp.root_quantity * fctp.allocated_price) as before_vat'),
                DB::raw('SUM(fctp.exported_qty * fctp.allocated_price) as before_vat_exported'),
            ])
            ->leftJoin('firm_contracts as firm2', 'firm2.id', '=', 'fctp.firm_contract_id')
            ->whereNotIn('firm2.type', [3,6,10,7,9])
            ->where('firm2.created_at', '>', '2023-07-01');
            $q = $this->filter($request, $q, 'firm2');
            $q->groupBy('fctp.firm_contract_id');
        }, 'fp', function ($join) {
            $join->on('fp.firm_contract_id', '=', 'firm.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('product_export_details as ped')
            ->select([
                'pe.firm_contract_id',
                DB::raw("SUM(ped.qty * fctp1.standard_price) as standard_amount"),
                // tinh đinh muc giam gia
                DB::raw('SUM(ped.qty * fctp1.price * fctp1.sale_max_percent / 100) as discount_rate'),
                // giam gia
                DB::raw('SUM(ped.qty * (fctp1.price_with_extra - fctp1.allocated_price)) as discount'),
                // trước thuế
                DB::raw('SUM(ped.qty * fctp1.allocated_price) as before_vat'),
            ])
            ->leftJoin('product_exports as pe', 'pe.id', '=', 'ped.parent_id')
            ->leftJoin('firm_contracts as firm6', 'firm6.id', '=', 'pe.firm_contract_id')
            ->leftJoin('firm_contract_tab_products as fctp1', function ($join) {
                $join->on('fctp1.firm_contract_id', '=', 'pe.firm_contract_id')->on('fctp1.product_id', '=', 'ped.product_id');
            })
            ->where('pe.created_at', '>=', $request->date_from)
            ->where('pe.created_at', '<=', $request->date_to)
            ->where('pe.type', 14)
            ->where('pe.status', 1)
            ->where('firm6.created_at', '>=', '2023-07-01');
            $q = $this->filter($request, $q, 'firm6');
            $q->groupBy('pe.firm_contract_id');
        }, 'export', function ($join) {
            $join->on('export.firm_contract_id', '=', 'firm.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('borrow_sell_products as bsp')
            ->select([
                'bs.contractable_id',
                DB::raw("SUM(bsp.qty * fctp2.standard_price) as standard_amount"),
                // tinh đinh muc giam gia
                DB::raw('SUM(bsp.qty * fctp2.price * fctp2.sale_max_percent / 100) as discount_rate'),
                // giam gia
                DB::raw('SUM(bsp.qty * (fctp2.price_with_extra - fctp2.allocated_price)) as discount'),
                // trước thuế
                DB::raw('SUM(bsp.qty * fctp2.allocated_price) as before_vat'),
            ])
            ->leftJoin('borrow_sells as bs', 'bs.id', '=', 'bsp.parent_id')
            ->leftJoin('firm_contracts as firm7', function ($join) {
                $join->on('firm7.id', '=', 'bs.contractable_id')->where('bs.contractable_type', FirmContract::class);
            })
            ->leftJoin('firm_contract_tab_products as fctp2', function ($join) {
                $join->on('bsp.objectable_id', '=', 'fctp2.id')->where('bsp.objectable_type', FirmContractTabProduct::class);
            })
            ->where('bs.created_at', '>=', $request->date_from)
            ->where('bs.created_at', '<=', $request->date_to)
            ->where('bs.status', 1)
            ->where('bs.contractable_type', FirmContract::class)
            ->where('firm7.created_at', '>=', '2023-07-01');
            $q = $this->filter($request, $q, 'firm7');
            $q->groupBy('bs.contractable_id');
        }, 'borrow', function ($join) {
            $join->on('borrow.contractable_id', '=', 'firm.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('product_import_details as pid')
            ->select([
                'pi.firm_contract_id',
                DB::raw("SUM(pid.qty * fctp3.standard_price) as standard_amount"),
                // tinh đinh muc giam gia
                DB::raw('SUM(pid.qty * fctp3.price * fctp3.sale_max_percent / 100) as discount_rate'),
                // giam gia
                DB::raw('SUM(pid.qty * (fctp3.price_with_extra - fctp3.allocated_price)) as discount'),
                // trước thuế
                DB::raw('SUM(pid.qty * fctp3.allocated_price) as before_vat'),
            ])
            ->leftJoin('product_imports as pi', 'pi.id', '=', 'pid.parent_id')
            ->leftJoin('firm_contracts as firm8', 'firm8.id', '=', 'pi.firm_contract_id')
            ->leftJoin('firm_contract_tab_products as fctp3', function ($join) {
                $join->on('fctp3.firm_contract_id', '=', 'pi.firm_contract_id')->on('fctp3.product_id', '=', 'pid.product_id');
            })
            ->where('pi.created_at', '>=', $request->date_from)
            ->where('pi.created_at', '<=', $request->date_to)
            ->where('pi.status', 1)
            ->whereIn('pi.type', [4,9])
            ->whereNotNull('pi.firm_contract_id')
            ->where('firm8.created_at', '>=', '2023-07-01');
            $q = $this->filter($request, $q, 'firm8');
            $q->groupBy('pi.firm_contract_id');
        }, 'import', function ($join) {
            $join->on('import.firm_contract_id', '=', 'firm.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('firm_contract_costs as fcc')
            ->select([
                'fcc.firm_contract_id',
                DB::raw('SUM(CASE WHEN fcc.revenue_calculation = 1 THEN fcc.standard_price ELSE 0 END) as standard_amount'),
                DB::raw('SUM(CASE WHEN fcc.exported = 1 AND fcc.revenue_calculation = 1 THEN fcc.standard_price ELSE 0 END) as standard_amount_exported'),
                // tinh dinh muc giam gia
                DB::raw('SUM(fcc.price * fcc.sale_max_percent / 100) as discount_rate'),
                DB::raw('SUM(CASE WHEN fcc.exported = 1 THEN (fcc.price * fcc.sale_max_percent / 100) ELSE 0 END) as discount_rate_exported'),

                // giam gia bỏ vận chuyển
                DB::raw('SUM(CASE WHEN fcc.name != "Chi phí vận chuyển" THEN fcc.value_discount ELSE 0 END) as discount'),
                DB::raw('SUM(CASE WHEN fcc.name != "Chi phí vận chuyển" AND fcc.exported = 1 THEN fcc.value_discount ELSE 0 END) as discount_exported'),

                // trước thuế
                DB::raw('SUM(CASE WHEN fcc.revenue_calculation = 1 THEN (fcc.price + fcc.value_extra - fcc.value_discount) ELSE 0 END) as before_vat'),
                DB::raw('SUM(CASE WHEN fcc.exported = 1 AND fcc.revenue_calculation = 1 THEN (fcc.price + fcc.value_extra - fcc.value_discount) ELSE 0 END) as before_vat_exported'),

            ])
            ->leftJoin('firm_contracts as firm3', 'firm3.id', '=', 'fcc.firm_contract_id')
            ->whereNotIn('firm3.type', [3,6,10,7,9])
            ->where('firm3.created_at', '>', '2023-07-01');

            $q = $this->filter($request, $q, 'firm3');
            $q->groupBy('fcc.firm_contract_id');
        }, 'rc', function ($join) {
            $join->on('rc.firm_contract_id', '=', 'firm.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('service_accounting_costs as sac')
            ->select([
                'sa.contractable_id',
                DB::raw('SUM(CASE WHEN fcc1.revenue_calculation = 1 THEN fcc1.standard_price ELSE 0 END) as standard_amount'),
                // tinh dinh muc giam gia
                DB::raw('SUM(fcc1.price * fcc1.sale_max_percent / 100) as discount_rate'),
                // giam gia bỏ vận chuyển
                DB::raw('SUM(CASE WHEN fcc1.name != "Chi phí vận chuyển" THEN fcc1.value_discount ELSE 0 END) as discount'),
                // trước thuế
                DB::raw('SUM(CASE WHEN fcc1.revenue_calculation = 1 THEN (fcc1.price + fcc1.value_extra - fcc1.value_discount) ELSE 0 END) as before_vat'),
            ])

            ->leftJoin('service_accounting as sa', 'sa.id', '=', 'sac.service_accounting_id')
            ->leftJoin('firm_contracts as firm11', function ($join) {
                $join->on('firm11.id', '=', 'sa.contractable_id')->where('sa.contractable_type', FirmContract::class);
            })
            ->leftJoin('firm_contract_costs as fcc1', function ($join) {
                $join->on('fcc1.cost_id', '=', 'sac.cost_id')->on('sa.contractable_id', '=', 'fcc1.firm_contract_id');
            })
            ->where('sa.created_at', '>=', $request->date_from)
            ->where('sa.created_at', '<=', $request->date_to)
            ->where('sa.contractable_type', FirmContract::class)
            ->whereNotIn('firm11.type', [3,6,10,7,9])
            ->where('firm11.created_at', '>', '2023-07-01');

            $q = $this->filter($request, $q, 'firm11');
            $q->groupBy('sa.contractable_id');
        }, 'sac_sub', function ($join) {
            $join->on('sac_sub.contractable_id', '=', 'firm.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('firm_contracts as firm_annex')
            ->select([
                'firm_annex.parent_contract_id',
                DB::raw('SUM(firm_annex.total_after_vat) as total_after_vat')
            ])

            ->whereIn('firm_annex.type', [3,6,10,7,9])
            ->where('firm_annex.status', 3)
            ->leftJoin('firm_contracts as firm4', 'firm4.id', '=', 'firm_annex.parent_contract_id')
            ->where('firm4.created_at', '>', '2023-07-01')
            ->whereNotNull('firm4.id');

            $q = $this->filter($request, $q, 'firm4');
            $q->groupBy('firm_annex.parent_contract_id');
        }, 'annex', function ($join) {
            $join->on('annex.parent_contract_id', '=', 'firm.id');
        })
        ->leftJoinSub($firm_acc, 'firm_acc', function ($join) {
            $join->on('firm_acc.contractable_id', '=', 'firm.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('account_details as ac')
            ->select([
                'ac.contractable_id',
                DB::raw("SUM(CASE WHEN ac.account_id = 22 AND ac.type = 1 AND ac.invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Customers\\\WrAccountingService', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN ac.money_value_exchange ELSE 0 END )
                - SUM(CASE WHEN ac.account_id = 22 AND ac.type = 2 AND ac.invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Customers\\\WrAccountingService', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord') THEN ac.money_value_exchange ELSE 0 END) as income"),
                DB::raw("SUM(CASE WHEN ac.account_id = 22 AND ac.type = 2 AND ac.invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN ac.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac.account_id = 22 AND ac.type = 1 AND ac.invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN ac.money_value_exchange ELSE 0 END) as incomed")
            ])
            ->where('ac.account_id', 22)
            ->leftJoin('firm_contracts as firm9', function ($join) {
                $join->on('firm9.id', '=', 'ac.contractable_id')->where('ac.contractable_type', FirmContract::class);
            })
            ->whereNotIn('firm9.type', [3,6,10,7,9])
            ->where('ac.contractable_type', FirmContract::class)
            ->where('firm9.created_at', '>', '2023-07-01');
            $q = $this->filter($request, $q, 'firm9');
            $q->groupBy('ac.contractable_id');
        }, 'income_sub', function ($join) {
            $join->on('income_sub.contractable_id', '=', 'firm.id');
        })
        ->leftJoinSub(function ($q) use ($request, $work_ids) {
            $q->from('account_details as ac4')
            ->select([
                'ac4.contractable_id',
                DB::raw("SUM(CASE WHEN ac4.account_id in (181, 182, 183, 184, 185, 186, 187, 191, 192) AND ac4.type = 2 THEN ac4.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac4.account_id in (181, 182, 183, 184, 185, 186, 187, 191, 192) AND ac4.type = 1 THEN ac4.money_value_exchange ELSE 0 END)
                + SUM(CASE WHEN ac4.account_id = 190 AND ac4.type = 2 AND ac4.work_id IN ('$work_ids') THEN ac4.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac4.account_id = 190 AND ac4.type = 1 AND ac4.work_id IN ('$work_ids') THEN ac4.money_value_exchange ELSE 0 END) as revenue_contract"),
                ])
            ->whereIn('ac4.account_id', [181, 182, 183, 184, 185, 186, 187, 191, 192, 190])
            ->leftJoin('firm_contracts as firm10', function ($join) {
                $join->on('firm10.id', '=', 'ac4.contractable_id')->where('ac4.contractable_type', FirmContract::class);
            })
            ->where('ac4.invoiceable_date_accounting', '>=', $request->date_from)
            ->where('ac4.invoiceable_date_accounting', '<=', $request->date_to)
            ->whereNotIn('firm10.type', [3,6,10,7,9])
            ->where('ac4.contractable_type', FirmContract::class)
            ->where('firm10.created_at', '>', '2023-07-01')
            ->groupBy('ac4.contractable_id');
        }, 'revenue', function ($join) {
            $join->on('revenue.contractable_id', '=', 'firm.id');
        });

        $firm_final = DB::table($firm_raw, 'firm_final')
        ->select([
            'firm_final.parent_contract_id as contract_id',
            'firm_final.parent_contract_code as contract_code',
            'firm_final.customer_id',
            'firm_final.created_by',
            'firm_final.department_id',
            'firm_final.company_id',
            'firm_final.revenue_contract',
            'firm_final.income_money',
            'firm_final.income',
            'firm_final.incomed',
            DB::raw('"firm" as contract_type'),
            DB::raw('SUM(firm_final.total_after_vat) as total_after_vat'),
            DB::raw('SUM(firm_final.standard_amount + firm_final.contingency_expense + LEAST(firm_final.remaining_quota, 0)) as standard_amount'),
            DB::raw('SUM(firm_final.standard_amount_export + firm_final.contingency_expense_export + LEAST(firm_final.remaining_quota_export, 0)) as standard_amount_export'),
            DB::raw('SUM(firm_final.standard_amount_exported + firm_final.contingency_expense_exported + LEAST(firm_final.remaining_quota_exported, 0)) as standard_amount_exported'),


        ])
        ->groupBy('firm_final.parent_contract_id')->orderBy('firm_final.department_id')->orderBy('firm_final.created_by');

        return $firm_final;
    }

    public function getWrData($request, $work_ids){
        $wr_acc = AccountDetail::query()->from('account_details as ac2')
        ->select([
            'ac2.contractable_id',
            DB::raw("SUM(CASE WHEN ac2.account_id = 22 AND ac2.type = 2 AND ac2.invoiceable_type IN ('App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport') THEN ac2.money_value_exchange ELSE 0 END ) as income_money"),
        ])
        ->where('ac2.account_id', 22)
        ->where('ac2.invoiceable_date_accounting', '>=', $request->date_from)
        ->where('ac2.invoiceable_date_accounting', '<=', $request->date_to)
        ->where('ac2.contractable_type', WrServiceContract::class)
        ->leftJoin('wr_service_contracts as wr', function ($join) {
            $join->on('wr.id', '=', 'ac2.contractable_id')->where('ac2.contractable_type', WrServiceContract::class);
        })
        ->where('wr.type', '!=', 4)
        ->where('wr.created_at', '>', '2023-07-01')
        ->groupBy('ac2.contractable_id');
        // ->havingRaw('income_money > 0');
        $wr_acc = $this->filter($request, $wr_acc, 'wr');
        $ids = $wr_acc->pluck('ac2.contractable_id')->toArray();

        $raw = WrServiceContract::query()->from('wr_service_contracts as wr')
        ->select([
            'wr.id',
            DB::raw('COALESCE(wr.parent_id, wr.id) as parent_contract_id'),
            DB::raw('COALESCE(_wr.code, wr.code) as parent_contract_code'),
            'wr.customer_id',
            'wr.created_by',
            'wr.department_id',
            'wr.company_id',
            'revenue.revenue_contract',
            'wr_acc.income_money',
            'income_sub.income',
            'income_sub.incomed',
            DB::raw('(wr.total_after_vat - COALESCE(annex.total_after_vat, 0)) as total_after_vat'),
            DB::raw('(COALESCE(sub1.standard_amount, 0) + COALESCE(sub2.standard_amount, 0) + COALESCE(sub3.standard_amount, 0) + COALESCE(sub4.standard_amount, 0)) as standard_amount'),
            DB::raw('(COALESCE(export.standard_amount, 0) + COALESCE(borrow.standard_amount, 0) - COALESCE(import.standard_amount, 0)) as standard_amount_export'),
            DB::raw('(COALESCE(sub1.standard_amount_exported, 0) + COALESCE(sub2.standard_amount_exported, 0) + COALESCE(sub3.standard_amount_exported, 0) + COALESCE(sub4.standard_amount_exported, 0)) as standard_amount_exported'),

            // đinh mức giảm giá còn lại (định mức giảm giá - giảm giá - thưởng NVKD)
            DB::raw('
            COALESCE(sub1.discount_rate, 0) + COALESCE(sub2.discount_rate, 0) + COALESCE(sub3.discount_rate, 0) + COALESCE(sub4.discount_rate, 0) + COALESCE(sub7.discount_cost, 0) -
                (wrsa.market_cost_percent / 100 * (COALESCE(sub1.before_vat, 0) + COALESCE(sub2.before_vat, 0) + COALESCE(sub3.before_vat, 0) + COALESCE(sub4.before_vat, 0))) as remaining_quota'),
            DB::raw('(COALESCE(sub1.discount_rate_exported, 0) + COALESCE(sub2.discount_rate_exported, 0) + COALESCE(sub3.discount_rate_exported, 0) +  COALESCE(sub4.discount_rate_exported, 0) + COALESCE(sub7.discount_cost_exported, 0)) - (wrsa.market_cost_percent / 100 * (COALESCE(sub1.before_vat_exported, 0) + COALESCE(sub2.before_vat_exported, 0) + COALESCE(sub3.before_vat_exported, 0) + COALESCE(sub4.before_vat_exported, 0))) as remaining_quota_exported'),
            DB::raw('(COALESCE(export.discount_rate, 0) + COALESCE(borrow.discount_rate, 0) - COALESCE(import.discount_rate, 0) ) - (wrsa.market_cost_percent / 100 * (COALESCE(export.before_vat, 0) + COALESCE(borrow.before_vat, 0) - COALESCE(import.before_vat, 0))) as remaining_quota_export'),

            // chi phí dự phòng
            DB::raw('wrsa.contingency_expense_percent * (COALESCE(sub1.before_vat, 0) + COALESCE(sub2.before_vat, 0) + COALESCE(sub3.before_vat, 0) + COALESCE(sub4.before_vat, 0)) as contingency_expense'),
            DB::raw('wrsa.contingency_expense_percent * (COALESCE(export.before_vat, 0) + COALESCE(borrow.before_vat, 0) - COALESCE(import.before_vat, 0)) as contingency_expense_export'),
            DB::raw('wrsa.contingency_expense_percent * (COALESCE(sub1.before_vat_exported, 0) + COALESCE(sub2.before_vat_exported, 0) + COALESCE(sub3.before_vat_exported, 0) + COALESCE(sub4.before_vat_exported, 0)) as contingency_expense_exported'),
        ])
        ->where(function ($sql) use ($ids) {
            $sql->whereIn('wr.id', $ids)->orWhereIn('wr.parent_id', $ids);
        })

        ->where('wr.type', '!=', 4)
        ->where('wr.created_at', '>', '2023-07-01');

        $raw = $this->filter($request, $raw, 'wr');
        $raw->leftJoin('wr_support_accounting as wrsa', 'wrsa.contractable_id', '=', 'wr.id')
        ->leftJoin('wr_service_contracts as _wr', '_wr.id', '=', 'wr.parent_id')
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('wr_service_contract_products as wrscp')
            ->select([
                'wrscp.wr_service_contract_id',
                DB::raw('SUM(wrscp.engineering_work_qty * wrscp.standard_price) as standard_amount'),
                DB::raw('SUM(wrscp.assign_qty * wrscp.standard_price) as standard_amount_exported'),

                // tinh đinh muc giam gia - giảm giá
                DB::raw('(SUM(wrscp.engineering_work_qty * (wrscp.sell_engineering_work - (wrscp.sell_engineering_work * wrscp.sale_percent / 100)) * de.discount_rate / 100) - wr1.work_repair_discount) as discount_rate'),
                DB::raw('(SUM(wrscp.assign_qty * (wrscp.sell_engineering_work - (wrscp.sell_engineering_work * wrscp.sale_percent / 100)) * de.discount_rate / 100) - (SUM(wrscp.assign_qty * wrscp.price_after_discount) / SUM(wrscp.amount_after_discount)) * wr1.work_repair_discount) as discount_rate_exported'),

                // trước thuế
                DB::raw('(SUM(wrscp.amount_after_discount) - wr1.work_repair_discount) as before_vat'),
                DB::raw('(SUM(wrscp.assign_qty * wrscp.price_after_discount) - (SUM(wrscp.assign_qty * wrscp.price_after_discount) / SUM(wrscp.amount_after_discount)) * wr1.work_repair_discount ) as before_vat_exported'),

            ])
            ->leftJoin('device_errors as de', 'de.id', '=', 'wrscp.device_error_id')
            ->leftJoin('wr_service_contracts as wr1', 'wr1.id', '=', 'wrscp.wr_service_contract_id')
            ->where('wr1.type', '!=', 4)
            ->where('wr1.created_at', '>', '2023-07-01');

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
                DB::raw('SUM(wrscps.assign_qty * wrscps.standard_price) as standard_amount_exported'),

                // tinh đinh muc giam gia
                DB::raw('(SUM(wrscps.quantity * (wrscps.sell_price - wrscps.sell_price * wrscps.sale_percent / 100) * wrscps.sale_max_percent / 100) - wr2.service_repair_discount) as discount_rate'),
                DB::raw('SUM(wrscps.assign_qty * (wrscps.sell_price - wrscps.sell_price * wrscps.sale_percent / 100) * wrscps.sale_max_percent / 100) - (SUM(wrscps.annex_qty * wrscps.price_after_discount) / SUM(wrscps.amount_after_discount) * wr2.service_repair_discount) as discount_rate_exported'),

                // trước thuế
                DB::raw('(SUM(wrscps.amount_after_discount) - wr2.service_repair_discount) as before_vat'),
                DB::raw('SUM(wrscps.assign_qty * wrscps.price_after_discount) - (SUM(wrscps.assign_qty * wrscps.price_after_discount) / SUM(wrscps.amount_after_discount) * wr2.service_repair_discount) as before_vat_exported'),

            ])
            ->leftJoin('wr_service_contracts as wr2', 'wr2.id', '=', 'wrscps.wr_service_contract_id')
            ->where('wr2.type', '!=', 4)
            ->where('wr2.created_at', '>', '2023-07-01');
            $q = $this->filter($request, $q, 'wr2');

            $q->groupBy('wrscps.wr_service_contract_id');
        }, 'sub2', function ($join) {
            $join->on('sub2.wr_service_contract_id', '=', 'wr.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('wr_service_contract_items as wrscpi')
            ->select([
                'wrscpi.wr_service_contract_id',
                DB::raw('SUM(wrscpi.qty * wrscpi.standard_price) as standard_amount'),
                DB::raw('SUM(wrscpi.exported_qty * wrscpi.standard_price) as standard_amount_exported'),

                // tinh đinh muc giam gia
                DB::raw('SUM(wrscpi.qty * wrscpi.price_list_after_discount * wrscpi.sale_max_percent / 100) as discount_rate'),
                DB::raw('SUM(wrscpi.exported_qty * wrscpi.price_list_after_discount * wrscpi.sale_max_percent / 100) as discount_rate_exported'),

                // trước thuế
                DB::raw('SUM(wrscpi.qty * wrscpi.price_after_discount) as before_vat'),
                DB::raw('SUM(wrscpi.exported_qty * wrscpi.price_after_discount) as before_vat_exported'),

            ])
            ->leftJoin('wr_service_contracts as wr3', 'wr3.id', '=', 'wrscpi.wr_service_contract_id')
            ->where('wr3.type', '!=', 4)
            ->where('wr3.created_at', '>', '2023-07-01');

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
                DB::raw('SUM(exts.assign_qty * exts.standard_price) as standard_amount_exported'),

                // tinh đinh muc giam gia
                DB::raw('(SUM(exts.quantity * (exts.price - exts.price * exts.sale_percent / 100) * exts.sale_max_percent / 100) - wr4.work_maintain_discount) as discount_rate'),
                DB::raw('SUM(exts.assign_qty * (exts.price - exts.price * exts.sale_percent / 100) * exts.sale_max_percent / 100) - (SUM(exts.assign_qty * exts.price_after_discount) / SUM(exts.amount_after_discount) * wr4.work_maintain_discount) as discount_rate_exported'),

                // trước thuế
                DB::raw('(SUM(exts.amount_after_discount) - wr4.work_maintain_discount) as before_vat'),
                DB::raw('SUM(exts.assign_qty * exts.price_after_discount) - (SUM(exts.assign_qty * exts.price_after_discount) / SUM(exts.amount_after_discount) * wr4.work_maintain_discount) as before_vat_exported'),

            ])
            ->leftJoin('wr_service_contracts as wr4', 'wr4.id', '=', 'exts.wr_service_contract_id')
            ->where('wr4.type', '!=', 4)
            ->where('wr4.created_at', '>', '2023-07-01');

            $q = $this->filter($request, $q, 'wr4');
            $q->groupBy('exts.wr_service_contract_id');

        }, 'sub4', function ($join) {
            $join->on('sub4.wr_service_contract_id', '=', 'wr.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('product_export_details as ped')
            ->select([
                'pe1.wr_service_contract_id',
                DB::raw("SUM(ped.qty * wrsci.standard_price) as standard_amount"),
                // tinh đinh muc giam gia
                DB::raw('SUM(ped.qty * wrsci.price_list_after_discount * wrsci.sale_max_percent / 100) as discount_rate'),
                // trước thuế
                DB::raw('SUM(ped.qty * wrsci.price_after_discount) as before_vat'),
            ])
            ->leftJoin('product_exports as pe1', 'pe1.id', '=', 'ped.parent_id')
            ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'pe1.wr_service_contract_id')
            ->leftJoin('wr_service_contract_items as wrsci', function ($join) {
                $join->on('wrsci.id', '=', 'ped.wr_service_contract_item_id');
            })
            ->where('pe1.created_at', '>=', $request->date_from)
            ->where('pe1.created_at', '<=', $request->date_to)
            ->where('pe1.type', 17)
            ->where('pe1.status', 1)
            ->where('wr.created_at', '>=', '2023-07-01');
            $q = $this->filter($request, $q, 'wr');
            $q->groupBy('pe1.wr_service_contract_id');
        }, 'export', function ($join) {
            $join->on('export.wr_service_contract_id', '=', 'wr.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('borrow_sell_products as bsp1')
            ->select([
                'bs.contractable_id',
                DB::raw("SUM(bsp1.qty * wrsci.standard_price) as standard_amount"),
                // tinh đinh muc giam gia
                DB::raw('SUM(bsp1.qty * wrsci.price_list_after_discount * wrsci.sale_max_percent / 100) as discount_rate'),
                // trước thuế
                DB::raw('SUM(bsp1.qty * wrsci.price_after_discount) as before_vat'),
            ])
            ->leftJoin('borrow_sells as bs', 'bs.id', '=', 'bsp1.parent_id')
            ->leftJoin('wr_service_contracts as wr', function ($join) {
                $join->on('wr.id', '=', 'bs.contractable_id')->where('bs.contractable_type', WrServiceContract::class);
            })
            ->leftJoin('wr_service_contract_items as wrsci', function ($join) {
                $join->on('wrsci.id', '=', 'bsp1.objectable_id')->where('bsp1.objectable_type', WrServiceContractItem::class);
            })
            ->where('bs.created_at', '>=', $request->date_from)
            ->where('bs.created_at', '<=', $request->date_to)
            ->where('bs.status', 1)
            ->where('bs.contractable_type', WrServiceContract::class)
            ->where('wr.created_at', '>=', '2023-07-01');
            $q = $this->filter($request, $q, 'wr');
            $q->groupBy('bs.contractable_id');
        }, 'borrow', function ($join) {
            $join->on('borrow.contractable_id', '=', 'wr.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('product_import_details as pid')
            ->select([
                'pi.wr_service_contract_id',
                DB::raw("SUM(pid.qty * wrsci.standard_price) as standard_amount"),
                // tinh đinh muc giam gia
                DB::raw('SUM(pid.qty * wrsci.price_list_after_discount * wrsci.sale_max_percent / 100) as discount_rate'),
                // trước thuế
                DB::raw('SUM(pid.qty * wrsci.price_after_discount) as before_vat'),
            ])
            ->leftJoin('product_imports as pi', 'pi.id', '=', 'pid.parent_id')
            ->leftJoin('product_import_requests as pir', 'pir.id', '=', 'pi.product_import_request_id')
            ->leftJoin('product_export_request_details as perd', function ($join) {
                $join->on('perd.parent_id', '=', 'pir.product_export_request_id')->on('perd.product_id', '=', 'pid.product_id')->on('perd.detail_type', '=', 'pid.detail_type');
            })
            ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'pi.wr_service_contract_id')
            ->leftJoin('wr_service_contract_items as wrsci', 'wrsci.id', '=', 'perd.wr_service_contract_item_id')
            ->where('pi.created_at', '>=', $request->date_from)
            ->where('pi.created_at', '<=', $request->date_to)
            ->where('pi.status', 1)
            ->whereIn('pi.type', [4,9])
            ->whereNotNull('pi.wr_service_contract_id')
            ->where('wr.created_at', '>=', '2023-07-01');
            $q = $this->filter($request, $q, 'wr');
            $q->groupBy('pi.wr_service_contract_id');
        }, 'import', function ($join) {
            $join->on('import.wr_service_contract_id', '=', 'wr.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('wr_service_contract_costs as wrc')
            ->select([
                'wrc.wr_service_contract_id',
                DB::raw('SUM(wrc.discount_value_repair) as discount_cost'),
                DB::raw('SUM(COALESCE(((wrc.repair_price - wrc.repair_price_annex) / wrc.repair_price), 0) * wrc.discount_value_repair) as discount_cost_exported')
            ])
            ->leftJoin('wr_service_contracts as wr7', 'wr7.id', '=', 'wrc.wr_service_contract_id')
            ->where('wr7.type', '!=', 4)
            ->where('wr7.created_at', '>', '2023-07-01');

            $q = $this->filter($request, $q, 'wr7');
            $q->groupBy('wrc.wr_service_contract_id');
        }, 'sub7', function ($join) {
            $join->on('sub7.wr_service_contract_id', '=', 'wr.id');
        })
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('wr_service_contracts as wr_annex')
            ->select([
                'wr_annex.parent_id',
                DB::raw('SUM(wr_annex.total_after_vat) as total_after_vat')
            ])
            ->where('wr_annex.type', 4)
            ->where('wr_annex.status', 3)
            ->leftJoin('wr_service_contracts as wr8', 'wr8.id', '=', 'wr_annex.parent_id')
            ->where('wr8.created_at', '>', '2023-07-01');

            $q = $this->filter($request, $q, 'wr8');
            $q->groupBy('wr_annex.parent_id');
        }, 'annex', function ($join) {
            $join->on('annex.parent_id', '=', 'wr.id');
        })->leftJoinSub($wr_acc, 'wr_acc', function ($join) {
            $join->on('wr_acc.contractable_id', '=', 'wr.id');
        })->leftJoinSub(function ($q) use ($request) {
            $q->from('account_details as ac3')
            ->select([
                'ac3.contractable_id',
                DB::raw("SUM(CASE WHEN ac3.account_id = 22 AND ac3.type = 1 AND ac3.invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Customers\\\WrAccountingService', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN ac3.money_value_exchange ELSE 0 END )
                - SUM(CASE WHEN ac3.account_id = 22 AND ac3.type = 2 AND ac3.invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Customers\\\WrAccountingService', 'App\\\Model\\\Sale\\\ServiceAccountingApp\\Model\\Sale\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord') THEN ac3.money_value_exchange ELSE 0 END) as income"),
                DB::raw("SUM(CASE WHEN ac3.account_id = 22 AND ac3.type = 2 AND ac3.invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN ac3.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac3.account_id = 22 AND ac3.type = 1 AND ac3.invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN ac3.money_value_exchange ELSE 0 END) as incomed")
            ])
            ->where('ac3.account_id', 22)
            ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'ac3.contractable_id')
            ->where('wr.type', '!=', 4)
            ->where('ac3.contractable_type', WrServiceContract::class)
            ->where('wr.created_at', '>', '2023-07-01');
            $q = $this->filter($request, $q, 'wr');
            $q->groupBy('ac3.contractable_id');
        }, 'income_sub', function ($join) {
            $join->on('income_sub.contractable_id', '=', 'wr.id');
        })->leftJoinSub(function ($q) use ($request, $work_ids) {
            $q->from('account_details as ac3')
            ->select([
                'ac3.contractable_id',
                DB::raw("SUM(CASE WHEN ac3.account_id in (181, 182, 183, 184, 185, 186, 187, 191, 192) AND ac3.type = 2 THEN ac3.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac3.account_id in (181, 182, 183, 184, 185, 186, 187, 191, 192) AND ac3.type = 1 THEN ac3.money_value_exchange ELSE 0 END)
                + SUM(CASE WHEN ac3.account_id = 190 AND ac3.type = 2 AND ac3.work_id IN ('$work_ids') THEN ac3.money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN ac3.account_id = 190 AND ac3.type = 1 AND ac3.work_id IN ('$work_ids') THEN ac3.money_value_exchange ELSE 0 END) as revenue_contract"),
            ])
            ->whereIn('ac3.account_id', [181, 182, 183, 184, 185, 186, 187, 191, 192, 190])
            ->where('ac3.invoiceable_date_accounting', '>=', $request->date_from)
            ->where('ac3.invoiceable_date_accounting', '<=', $request->date_to)
            ->whereIn('ac3.invoiceable_type', [DeclareDebtBeginning::class, BillAdjustDept::class, BillIncome::class, BillIncomeReport::class])
            ->where('ac3.contractable_type', WrServiceContract::class)
            ->leftJoin('wr_service_contracts as wr', function ($join) {
                $join->on('wr.id', '=', 'ac3.contractable_id')->where('ac3.contractable_type', WrServiceContract::class);
            })
            ->where('wr.type', '!=', 4)
            ->where('wr.created_at', '>', '2023-07-01')
            ->groupBy('ac3.contractable_id');
        }, 'revenue', function ($join) {
            $join->on('revenue.contractable_id', '=', 'wr.id');
        });


        $final = DB::table($raw, 'final')
        ->select([
            'final.parent_contract_id as contract_id',
            'final.parent_contract_code as contract_code',
            'final.customer_id',
            'final.created_by',
            'final.department_id',
            'final.company_id',
            'final.revenue_contract',
            'final.income_money',
            'final.income',
            'final.incomed',
            DB::raw('"wr" as contract_type'),
            DB::raw('SUM(final.total_after_vat) as total_after_vat'),
            DB::raw('SUM(final.standard_amount + final.contingency_expense + LEAST(final.remaining_quota, 0)) as standard_amount'),
            DB::raw('SUM(final.standard_amount_export + final.contingency_expense_export + LEAST(final.remaining_quota_export, 0)) as standard_amount_export'),
            DB::raw('SUM(final.standard_amount_exported + final.contingency_expense_exported + LEAST(final.remaining_quota_exported, 0)) as standard_amount_exported'),
        ])
        ->groupBy('final.parent_contract_id')->orderBy('final.department_id')->orderBy('final.created_by');
        return $final;
    }

    public function filter ($request, $query, $prefix = '') {
        if ($this->permissions['is_all_company']) {

        } else if ($this->permissions['is_company']) {
            $query->where($prefix.'.company_id', auth()->user()->info->company_id);
        } else if ($this->permissions['is_department']) {
            $departmentManagement = array_unique(auth()->user()->manage_departments);
            $query->whereIn($prefix.'.department_id', $departmentManagement);
        } else if ($this->permissions['is_part']) {
            $query->where($prefix.'.part_id', auth()->user()->info->part_id);
        } else {
            $query->where($prefix.'.created_by', auth()->user()->id);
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
        if ($request->employee_id) {
            $query->where($prefix.'.created_by', $request->employee_id);
        }
        if ($request->customer_id) {
            $query->where($prefix.'.customer_id', $request->customer_id);
        }
        if ($request->contract_code) {
            $query->where($prefix.'.code', $request->contract_code);
        }
        return $query;
    }

    public function getData ($request) {
        $works = Work::getByCode();
        $work_ids = [];
        if (isset($works['CKHH'])) $work_ids[] = $works['CKHH'];
        if (isset($works['CKDV'])) $work_ids[] = $works['CKDV'];
        $work_ids = implode("','", $work_ids);
        $firm = $this->getFirmData($request, $work_ids);
        $wr = $this->getWrData($request, $work_ids);
        $result = $firm->unionAll($wr);
        $query = DB::table($result, 'result');
        $select = [
            'result.*',
            'result.created_by as employee_id',
            DB::raw('(result.income - result.incomed) as income_remain'),
            'c.code as customer_code',
            'c.fullname as customer_name',
            'em_info.code as employee_code',
            'em_info.fullname as employee_name',
            'dept.name as department_name',
        ];

        $query->leftJoin('customers as c', 'c.id', '=', 'result.customer_id')
        ->leftJoin('departments as dept', 'dept.id', '=', 'result.department_id')
        ->leftJoin('employees as e', 'e.id', '=', 'result.created_by')
        ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id');

        return $query->select($select)->orderBy('result.department_id')->orderBy('result.created_by')->get();
    }

    public function render($data)
    {
        $departments = [];
        foreach ($data as $item) {
            $department_id = $item->department_id;

            if ($department_id) {
                $arr = [
                    'total_after_vat',
                    'revenue_contract',
                    'standard_amount',
                    'standard_amount_export',
                    'standard_amount_exported',
                    'income_money',
                    'income',
                    'incomed',
                    'income_remain'
                ];

                if (isset($departments[$department_id])) {
                    foreach ($arr as $key) {
                        $departments[$department_id][$key] += $item->$key ?? 0;
                    }
                } else {
                    $departments[$department_id]['department_name'] = $item->department_name;
                    foreach ($arr as $key) {
                        $departments[$department_id][$key] = $item->$key ?? 0;
                    }
                    $departments[$department_id]['employees'] = [];
                }

                $employees = $departments[$department_id]['employees'];
                if (isset($employees[$item->employee_id])) {
                    foreach ($arr as $key) {
                        $employees[$item->employee_id][$key] += $item->$key ?? 0;
                    }
                } else {
                    $employees[$item->employee_id]['employee_code'] = $item->employee_code;
                    $employees[$item->employee_id]['employee_name'] = $item->employee_name;
                    foreach ($arr as $key) {
                        $employees[$item->employee_id][$key] = $item->$key ?? 0;
                    }
                    $employees[$item->employee_id]['contracts'] = [];
                }
                $departments[$department_id]['employees'] = $employees;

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
        foreach ($departments as $key => $item) {
            $departments[$key]['employees'] = array_values($departments[$key]['employees']);
        }
        return collect(array_values($departments));
    }

    public static function getTable($data, $type = 'print')
    {
        $rows = '';
        foreach ($data['data'] as $index => $department) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;" colspan="2"><b>'. str_replace('&', ' &amp; ', $department['department_name']). '</b></td>';
            if ($type == 'print') {
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['total_after_vat'] != 0 ? formatCurrency($department['total_after_vat']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['revenue_contract'] != 0 ? formatCurrency($department['revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['standard_amount_export'] != 0 ? formatCurrency($department['standard_amount_export']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['income_money'] != 0 ? formatCurrency($department['income_money']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['standard_amount'] != 0 ? formatCurrency($department['standard_amount']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['standard_amount_exported'] != 0 ? formatCurrency($department['standard_amount_exported']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['income'] != 0 ? formatCurrency($department['income']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['incomed'] != 0 ? formatCurrency($department['incomed']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['income_remain'] != 0 ? formatCurrency($department['income_remain']) : '-') .'</b></td>';
            } else {
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['total_after_vat'] != 0 ? ($department['total_after_vat']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['revenue_contract'] != 0 ? ($department['revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['standard_amount_export'] != 0 ? ($department['standard_amount_export']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['income_money'] != 0 ? ($department['income_money']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['standard_amount'] != 0 ? ($department['standard_amount']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['standard_amount_exported'] != 0 ? ($department['standard_amount_exported']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['income'] != 0 ? ($department['income']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['incomed'] != 0 ? ($department['incomed']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['income_remain'] != 0 ? ($department['income_remain']) : '-') .'</b></td>';
            }
            $rows .= '</tr>';
            foreach ($department['employees'] as $employeeIndex => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1).'.'. ($employeeIndex + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" colspan="2"><b>'. str_replace('&', ' &amp; ', $employee['employee_code'] ) .' - '. str_replace('&', ' &amp; ', $employee['employee_name'] ).'</b></td>';
                if ($type == 'print') {
                    $rows .= '<td style="border: 1px solid black; text-align: right;"><b>'. ($employee['total_after_vat'] != 0 ? formatCurrency($employee['total_after_vat']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;"><b>'. ($employee['revenue_contract'] != 0 ? formatCurrency($employee['revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;"><b>'. ($employee['standard_amount_export'] != 0 ? formatCurrency($employee['standard_amount_export']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['income_money'] != 0 ? formatCurrency($employee['income_money']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['standard_amount'] != 0 ? formatCurrency($employee['standard_amount']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['standard_amount_exported'] != 0 ? formatCurrency($employee['standard_amount_exported']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['income'] != 0 ? formatCurrency($employee['income']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['incomed'] != 0 ? formatCurrency($employee['incomed']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['income_remain'] != 0 ? formatCurrency($employee['income_remain']) : '-') .'</b></td>';
                } else {
                    $rows .= '<td style="border: 1px solid black; text-align: right;"><b>'. ($employee['total_after_vat'] != 0 ? ($employee['total_after_vat']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;"><b>'. ($employee['revenue_contract'] != 0 ? ($employee['revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;"><b>'. ($employee['standard_amount_export'] != 0 ? ($employee['standard_amount_export']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['income_money'] != 0 ? ($employee['income_money']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['standard_amount'] != 0 ? ($employee['standard_amount']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['standard_amount_exported'] != 0 ? ($employee['standard_amount_exported']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['income'] != 0 ? ($employee['income']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['incomed'] != 0 ? ($employee['incomed']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['income_remain'] != 0 ? ($employee['income_remain']) : '-') .'</b></td>';
                }
                $rows .= '</tr>';
                foreach ($employee['contracts'] as $contractIndex => $contract) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1) .'.'. ($contractIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left; color: #007bff;">'. str_replace('&', ' &amp; ', $contract['contract_code'] ) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $contract['customer_code'] ) .' - '. str_replace('&', ' &amp; ', $contract['customer_name'] ).'</td>';
                    if ($type == 'print') {
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($contract['total_after_vat'] != 0 ? formatCurrency($contract['total_after_vat']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($contract['revenue_contract'] != 0 ? formatCurrency($contract['revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($contract['standard_amount_export'] != 0 ? formatCurrency($contract['standard_amount_export']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['income_money'] != 0 ? formatCurrency($contract['income_money']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['standard_amount'] != 0 ? formatCurrency($contract['standard_amount']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['standard_amount_exported'] != 0 ? formatCurrency($contract['standard_amount_exported']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['income'] != 0 ? formatCurrency($contract['income']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['incomed'] != 0 ? formatCurrency($contract['incomed']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['income_remain'] != 0 ? formatCurrency($contract['income_remain']) : '-') .'</td>';
                    } else {
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($contract['total_after_vat'] != 0 ? ($contract['total_after_vat']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($contract['revenue_contract'] != 0 ? ($contract['revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($contract['standard_amount_export'] != 0 ? ($contract['standard_amount_export']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['income_money'] != 0 ? ($contract['income_money']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['standard_amount'] != 0 ? ($contract['standard_amount']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['standard_amount_exported'] != 0 ? ($contract['standard_amount_exported']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['income'] != 0 ? ($contract['income']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['incomed'] != 0 ? ($contract['incomed']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($contract['income_remain'] != 0 ? ($contract['income_remain']) : '-') .'</td>';
                    }
                    $rows .= '</tr>';
                }
            }
        }

        $total = '';
        if ($type == 'print') {
            $total .= '<td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['total_after_vat']) != 0 ? formatCurrency($data['summary']['total_after_vat']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['revenue_contract']) != 0 ? formatCurrency($data['summary']['revenue_contract']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['standard_amount_export']) != 0 ? formatCurrency($data['summary']['standard_amount_export']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['income_money']) != 0 ? formatCurrency($data['summary']['income_money']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['standard_amount']) != 0 ? formatCurrency($data['summary']['standard_amount']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['standard_amount_exported']) != 0 ? formatCurrency($data['summary']['standard_amount_exported']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['income']) != 0 ? formatCurrency($data['summary']['income']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['incomed']) != 0 ? formatCurrency($data['summary']['incomed']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['income_remain']) != 0 ? formatCurrency($data['summary']['income_remain']) : '-') .'</b></td>';
        } else {
            $total .= '<td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['total_after_vat']) != 0 ? ($data['summary']['total_after_vat']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['revenue_contract']) != 0 ? ($data['summary']['revenue_contract']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['standard_amount_export']) != 0 ? ($data['summary']['standard_amount_export']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['income_money']) != 0 ? ($data['summary']['income_money']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['standard_amount']) != 0 ? ($data['summary']['standard_amount']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['standard_amount_exported']) != 0 ? ($data['summary']['standard_amount_exported']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['income']) != 0 ? ($data['summary']['income']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['incomed']) != 0 ? ($data['summary']['incomed']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. (($data['summary']['income_remain']) != 0 ? ($data['summary']['income_remain']) : '-') .'</b></td>';
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 13px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 320px" rowspan="2"><b>Hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 320px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>Giá trị hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px" colspan="2"><b>Doanh số thực xuất trong kì</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>Số tiền thực thu trong kì</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px" colspan="2"><b>Tổng doanh số tiêu chuẩn hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 270px" colspan="3"><b>Công nợ</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 90px"><b>Theo HĐ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px"><b>Tiêu chuẩn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px"><b>Tiêu chuẩn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px"><b>Thực xuất</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px"><b>Phải thu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px"><b>Đã thu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px"><b>Còn nợ</b></td>
                </tr>
                <tr style="font-size: 14px;">
                    <td style="border: 1px solid black; text-align: center" colspan="3"><b>TỔNG CỘNG</b></td>
                    '.$total.'
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
