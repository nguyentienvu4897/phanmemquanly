<?php


namespace App\Services\Sale\Firm\Contract;

use App\Model\Accounting\AccountDetail;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Product;
use Illuminate\Support\Facades\DB;

class FirmContractBorrowSellService extends FirmContractExportService
{
    /**
     * @param $contract
     * @param $tab_ids
     * @return mixed
     */
    public function getDataForBorrowSell($contract, $tab_ids)
    {
        $products = FirmContractTabProduct::query()
            ->select([
                'parent_id',
                'firm_contract_id',
                'product_name',
                'model_name',
                'brand_id',
                'unit_id',
                'unit_name',
                'code',
                'avatar',
                'product_id',
                'price',
                'allocated_price',
                'price_with_extra'
            ])
            ->selectRaw(DB::raw('SUM(quantity) as quantity, SUM(exported_qty) as exported_qty'))
            ->with(['brand'])
            ->where('firm_contract_id', $contract->id)
            ->whereIn('parent_id', $tab_ids)
            ->groupBy([
                'firm_contract_id',
                'product_name',
                'model_name',
                'brand_id',
                'unit_id',
                'unit_name',
                'code',
                'avatar',
                'product_id',
                'price',
                'allocated_price',
                'price_with_extra'
            ])
            ->get();
        foreach ($products as $p) {
            $p->firm_contract_tab_product_id = $p->id;
            $p->extra_price = $p->price_with_extra - $p->price;
            $p->append('exporting_qty');
            $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
            $p->qty = $p->qty - $p->exported_qty - $p->exporting_qty;
            $p->total_amount = $p->price * $p->qty;
            $p->extra_cost = $p->price_extra * $p->qty;
        }
        $support_accounting = $contract->support_accounting->toArray();
        $contract->customer;

        $query = FirmContractTab::query()->with('products');
        if ($tab_ids) {
            $query->whereIn('id', $tab_ids);
        }
        if (!empty($type)) {
            $query->where('tab_combo_product', $type);
        }
        $tabs = $query->get();
        foreach ($tabs as $tab) {
            $tab->firm_contract_tab_id = $tab->id;
            foreach ($tab->products as $product) {
                $product->firm_contract_tab_product_id = $product->id;
                $product->qty = $product->quantity;
                $product->contract_qty = $product->quantity;
            }
        }

        $firm_contract_tab = FirmContractTab::query()->find($tab_ids[0]);
        $contract->vat_percent = $firm_contract_tab->vat_percent;
        $contract->sale_invoice = $firm_contract_tab->total_discount;
        $contract->cost_after_commission = $firm_contract_tab->total_cost + $firm_contract_tab->total_extra;
        $contract->sale_invoice_percent = $contract->cost_after_commission > 0 ? $firm_contract_tab->total_discount / $contract->cost_after_commission * 100 : 0;
        $contract = $contract->toArray();
        $contract['tabs'] = $tabs;
        $contract['products'] = $products->toArray();
        $contract['vat_cost'] = $contract['total_vat'];

        $support_accounting['commission_cost'] = $support_accounting['total_market_costs'];
        $support_accounting['commission_cost_percent'] = $support_accounting['market_costs_percent'];
        $contract['support_accounting'] = $support_accounting;
        return $contract;
    }

    /**
     * @param $borrow_sell
     * @return array
     */
    public function getDataBorrowSellAccounting($borrow_sell): array
    {
        $accounts = [];
        $group = 1;
        $contract = $borrow_sell->contractable;

        [
            $sale_invoice,
            $sale_invoice_vat,
            $support_accounting,
            $percent_export_without_delivery,
            $percent_export_without_cost
        ] = $this->prepareData($borrow_sell, $contract);

        // 1. Hạch toán doanh thu
        $this->revenueAccounting($borrow_sell->sum_amount_after_extra, $borrow_sell->sum_amount_after_extra_vat,
            $contract, $accounts, $group);
        // 2. Hạch toán giảm trừ doanh thu
        $this->revenueDeductionAccounting($sale_invoice, $sale_invoice_vat, $contract, $accounts, $group);
        // 3. Hạch toán giá vốn
        $this->costAccounting($borrow_sell, $accounts, $group);
        // 4. Hạch toán Thưởng thực hiện hợp đồng
        $this->bonusContractAccounting($percent_export_without_delivery, $support_accounting, $contract, $accounts,
            $group);
        // 5. Hạch toán thuế TNCN tạm tính
        $this->vatExtraCostAccounting($percent_export_without_delivery, $support_accounting, $contract, $accounts,
            $group);
        // 6 + 7: Hạch toán thưởng năng suất tháng + quý
        $this->monthlyAndQuarterlyCommissionAccounting($percent_export_without_cost, $support_accounting, $accounts,
            $group);
        // 8. Quỹ quản lý rủi ro phòng
        $this->riskFundAccounting($percent_export_without_cost, $support_accounting, $accounts, $group);

        return [true, $accounts];
    }

    /**
     * @param $borrow_sell
     * @param $contract
     * @return array
     */
    private function prepareData($borrow_sell, $contract): array
    {
        $firm_contract = $borrow_sell->contractable;
        $firm_contract_tab = count($borrow_sell->tabs) ? $borrow_sell->tabs[0]->firm_contract_tab : $borrow_sell->firm_contract_tab;
        $vat_percent = $firm_contract_tab->vat_percent;
        $sale_invoice = $firm_contract->total_product_discount / ($firm_contract->total_product_cost + $firm_contract->total_product_extra) * $borrow_sell->sum_amount_after_extra;
        $sale_invoice_vat = $vat_percent * $sale_invoice / 100;

        $support_accounting = $contract->support_accounting;
        // tính phần trăm giá trị lần xuất hàng trên tổng giá trị HD
        // (thành tiền bán - giảm giá bán)
        $amount = $borrow_sell->sum_amount_after_extra - $sale_invoice;
        // Giá trị hợp đồng trước thuế (Không bao gồm tiền vận chuyển)
        $before_vat_not_include_delivery = $support_accounting->before_vat_total - $support_accounting->before_vat_delivery_cost;
        $percent_export_without_delivery = intval($before_vat_not_include_delivery) ? $amount / $before_vat_not_include_delivery : 0;
        // Giá trị hợp đồng trước thuế (Hàng hóa + Dịch vụ sửa chữa)
        $before_vat = $support_accounting->before_vat_product + $support_accounting->before_vat_repair_service;
        $percent_export_without_cost = intval($before_vat) ? $amount / $before_vat : 0;

        return [
            $sale_invoice,
            $sale_invoice_vat,
            $support_accounting,
            $percent_export_without_delivery,
            $percent_export_without_cost
        ];
    }

    /**
     * @param $borrow_sell
     * @param $accounts
     * @param $group
     * @return void
     */
    private function costAccounting($borrow_sell, &$accounts, &$group)
    {
        $sum_export_price = 0;
        $group = $group + 1;
        foreach ($borrow_sell->products as $product) {
            $total = $product->export_price * $product->qty;
            $sum_export_price += $total;
            AccountDetail::createDataSaveDept($accounts, 157, $total, AccountDetail::TYPE_HAS, [632],
                [Product::class => $product->product_id, 'group' => $group]);
        }
        AccountDetail::createDataSaveDept($accounts, 632, $sum_export_price,
            AccountDetail::TYPE_DEPT, [157], ['group' => $group]);
    }
}
