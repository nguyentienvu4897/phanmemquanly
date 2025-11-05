<?php


namespace App\Services\Sale\Firm\Contract;

use App\Model\Accounting\AccountDetail;
use App\Model\Sale\Firm\Contract\FirmContractComboGroupOptionProduct;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ProductExportRequestTabProduct;
use App\Model\Warehouse\WarehouseExportRequestTabProduct;
use App\Product;
use Illuminate\Support\Facades\DB;

class FirmContractProductExportService extends FirmContractExportService
{
    /**
     * @param $contract
     * @param $tab_ids
     * @param $type
     * @return array
     */
    public function getDataForWarehouseExport($contract, $tab_ids, $type): array
    {
        if ($type == 1) {
            $combo_compaign_ids = FirmContractTab::query()->whereIn('id', $tab_ids)->pluck('combo_campaign_id');
            $tmp_products = FirmContractComboGroupOptionProduct::query()
                ->with(['product'])
                ->select([
                    'id',
                    'firm_contract_id',
                    'product_name',
                    'model_name',
                    'unit_id',
                    'unit_name',
                    'code',
                    'product_id',
                    'take_qty as qty',
                    'take_qty as contract_qty',
                    'exported_qty'
                ])
                ->whereIn('combo_campaign_id', $combo_compaign_ids)
                ->where('firm_contract_id', $contract->id)
                ->where('take_qty', '>', 0)
                ->get();
            $products = [];
            foreach ($tmp_products as $p) {
                $p->brand_id = $p->product->brand_id;
                $p->avatar = $p->product->avatar;
                $p->price = 0;
                $p->allocated_price = 0;
                $p->price_with_extra = 0;
                $p->append('exporting_qty');
                $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
                $p->qty = $p->qty - $p->exported_qty - $p->exporting_qty;
                $p->extra_price = 0;
                $p->total_amount = 0;
                $p->extra_cost = 0;
                $key = $p->product_id . '-' . $p->unit_id . '-' . $p->model_name;
                if (isset($products[$key])) {
                    $products[$key]['qty'] += $p->qty;
                    $products[$key]['contract_qty'] += $p->contract_qty;
                    $products[$key]['exported_qty'] += $p->exported_qty;
                    $products[$key]['exporting_qty'] += $p->exporting_qty;
                } else {
                    $products[$key] = $p->toArray();
                }
            }
        } else {
            $product_request = ProductExportRequestTabProduct::from('product_export_request_tab_products as perd')
            ->select([
                'per.firm_contract_id',
                'perd.firm_contract_tab_id',
                'perd.product_id',
                DB::raw('COALESCE(SUM(perd.qty), 0) as qty')
            ])
            ->leftJoin('product_export_requests as per', 'perd.product_export_request_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.type', ExportModel::XUAT_BAN_HD_HANG)
            ->where('per.is_completed', false)
            ->whereIn('per.status', [7, 2])
            ->where(function ($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.need_export', true)

            ->groupBy('per.firm_contract_id', 'perd.firm_contract_tab_id', 'perd.product_id');

            $warehouse_request = WarehouseExportRequestTabProduct::from('warehouse_export_request_tab_products as werd')
            ->select([
                'wer.firm_contract_id as firm_contract_id',
                'werd.firm_contract_tab_id as firm_contract_tab_id',
                'werd.product_id as product_id',
                DB::raw('COALESCE(SUM(werd.qty), 0) as qty')
            ])
            ->leftJoin('warehouse_export_requests as wer', 'werd.warehouse_export_request_id', '=', 'wer.id')
            ->where('wer.type', ExportModel::XUAT_BAN_HD_HANG)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)

            ->where('werd.need_export', true)
            ->groupBy('wer.firm_contract_id', 'werd.firm_contract_tab_id', 'werd.product_id');

            $products = FirmContractTabProduct::query()->from('firm_contract_tab_products as fctp')
                ->select([
                    'fctp.parent_id',
                    'fctp.firm_contract_id',
                    'fctp.product_name',
                    'fctp.model_name',
                    'fctp.brand_id',
                    'fctp.unit_id',
                    'fctp.unit_name',
                    'fctp.code',
                    'fctp.avatar',
                    'fctp.product_id',
                    'fctp.price',
                    'fctp.allocated_price',
                    'fctp.price_with_extra',
                    'pu.unit_coefficient',
                    'b.name as brand_name',
                    DB::raw('(COALESCE(SUM(wr.qty), 0) + COALESCE(SUM(pr.qty), 0)) as join_exporting_qty'),
                ])
                ->selectRaw(DB::raw('SUM(fctp.quantity) as qty, SUM(fctp.quantity) as contract_qty, SUM(fctp.exported_qty) as exported_qty'))
                ->where('fctp.firm_contract_id', $contract->id)
                ->whereIn('fctp.parent_id', $tab_ids)
                ->leftJoin('brands as b', 'b.id', '=', 'fctp.brand_id')
                ->leftJoin('product_units as pu', function ($join) {
                    $join->on('pu.product_id', '=', 'fctp.product_id')->on('pu.unit_id', '=', 'fctp.unit_id');
                })
                ->leftJoinSub($product_request, 'pr', function ($join) {
                    $join->on('fctp.product_id', '=', 'pr.product_id')->on('fctp.firm_contract_id', '=', 'pr.firm_contract_id')->on('fctp.parent_id', '=', 'pr.firm_contract_tab_id');
                })
                ->leftJoinSub($warehouse_request, 'wr', function ($join) {
                    $join->on('fctp.product_id', '=', 'wr.product_id')->on('fctp.firm_contract_id', '=', 'wr.firm_contract_id')->on('fctp.parent_id', '=', 'wr.firm_contract_tab_id');
                })
                ->groupBy([
                    'fctp.firm_contract_id',
                    'fctp.brand_id',
                    'fctp.unit_id',
                    'fctp.product_id',
                ])
                ->get();
            foreach ($products as $p) {
                $p->extra_price = $p->price_with_extra - $p->price;
                $p->qty = $p->qty - $p->exported_qty - $p->join_exporting_qty;
                $p->total_amount = $p->price * $p->qty;
                $p->extra_cost = $p->price_extra * $p->qty;
            }
        }

        $firm_contract_tab = FirmContractTab::query()->find($tab_ids[0]);
        $contract->vat_percent = $firm_contract_tab->vat_percent;
        $contract->sale_invoice = $contract->total_product_discount;
        $total_after_extra = $contract->total_product_cost + $contract->total_product_extra;
        $contract->sale_invoice_percent = $total_after_extra > 0 ? ($contract->sale_invoice / $total_after_extra * 100) : 0;
        $contract->cost_after_commission = $total_after_extra;
        return $this->formatWarehouseExportData($contract, $products, $tab_ids, $type);
    }

    /**
     * @param $contract
     * @return array
     */
    public function getDataForWarehousePrepick($contract): array
    {
        $all_products = FirmContractTabProduct::query()
            ->select(['*', 'quantity as contract_qty'])
            ->with('brand')
            ->where('firm_contract_id', $contract->id)
            ->get();
        $products = [];
        foreach ($all_products as $p) {
            $exist = array_find_index($products, function ($el) use ($p) {
                return $el['product_id'] == $p['product_id'];
            });
            if ($exist != -1) {
                $products[$exist]['qty'] += $p->quantity;
                $products[$exist]['contract_qty'] += $p->quantity;
                $products[$exist]['exported_qty'] += $p->exported_qty;
            } else {
                $products[] = $p;
            }
        }

        return $this->formatWarehouseExportData($contract, $products);
    }

    /**
     * @param $contract
     * @param $products
     * @param array $tab_ids
     * @param $type
     * @return array
     */
    private function formatWarehouseExportData($contract, $products, array $tab_ids = [], $type = null): array
    {
        $query = FirmContractTab::query()->with('products')
            ->where('firm_contract_id', $contract->id);
        if ($tab_ids) {
            $query->whereIn('id', $tab_ids);
        }
        if (!empty($type)) {
            $query->where('tab_combo_product', $type);
        }
        $tabs = $query->get();
        if ($type == 1) {
            $products = array_values($products);
            $tabs = $tabs->toArray();
            foreach ($tabs as $key => $tab) {
                $tabs[$key]['firm_contract_tab_id'] = $tab['id'];
                $tab_products = FirmContractComboGroupOptionProduct::query()
                    ->with(['product'])
                    ->select([
                        'id',
                        'firm_contract_id',
                        'product_name',
                        'model_name',
                        'unit_id',
                        'unit_name',
                        'code',
                        'product_id',
                        'take_qty as qty',
                        'take_qty as contract_qty',
                        'exported_qty'
                    ])
                    ->where('combo_campaign_id', $tab['combo_campaign_id'])
                    ->where('firm_contract_id', $contract->id)
                    ->where('take_qty', '>', 0)
                    ->get();
                foreach ($tab_products as $p) {
                    $p->firm_contract_tab_combo_product_id = $p->id;
                    $p->brand_id = $p->product->brand_id;
                    $p->avatar = $p->product->avatar;
                    $p->price = 0;
                    $p->allocated_price = 0;
                    $p->price_with_extra = 0;
                    $p->append('exporting_qty');
                    $p->qty = $p->qty - $p->exporting_qty - $p->exported_qty;
                }
                $tabs[$key]['products'] = $tab_products;
            }

        } else {
            foreach ($tabs as $tab) {
                $tab->firm_contract_tab_id = $tab->id;
                foreach ($tab->products as $product) {
                    if(!is_array($products)) {
                        $products = $products->toArray();
                    }

                    $targetData = current(array_filter($products, function ($item) use ($product) {
                        return $item['product_id'] == $product['product_id'];
                    }));

                    $product->firm_contract_tab_product_id = $product->id;
                    $product->qty = $product->quantity - $product->exported_qty - ($targetData['join_exporting_qty'] ?? 0);
                    $product->contract_qty = $product->quantity;
                }
            }
        }
        return [
            'parent' => [
                'id' => $contract->id,
                'code' => $contract->code,
                'type' => $contract->type,
                'customer_type' => $contract->customer_type,
                'customer_name' => $contract->customer_name,
                'customer_address' => $contract->invoice_export_address ?: $contract->customer_address,
                'customer_contact_phone' => $contract->customer_contact_phone,
                'delivery_place' => $contract->delivery_place,
                'customer_mobile' => $contract->customer_mobile,
                'customer_short_name' => $contract->customer_short_name,
                'gara_name' => $contract->gara_name,
                'identity_card_number' => $contract->identity_card_number,
                'customer_contact_name' => $contract->customer_contact_name,
                'contact_address' => $contract->contact_address,
                'customer_id' => $contract->customer_id,
                'vat_percent' => $contract->vat_percent,
                'sale_invoice' => $contract->sale_invoice,
                'sale_invoice_percent' => $contract->sale_invoice_percent,
                'cost_after_commission' => $contract->cost_after_commission,
                'customer' => [
                    'code' => $contract->customer->code
                ],
                'tabs' => $tabs
            ],
            'products' => $products
        ];
    }

    /**
     * @param $product_export
     * @return array
     */
    public function getDataProductExportAccounting($product_export): array
    {
        $accounts = [];
        $group = 1;
        $contract = $product_export->firm_contract;
        if ($product_export->type == ExportModel::XUAT_KM_HD_HANG) {
            // 3. Hạch toán giá vốn
            $this->costAccounting($product_export, $accounts, $group);
        } else {
            [
                $sale_invoice,
                $sale_invoice_vat,
                $support_accounting,
                $percent_export_without_delivery,
                $percent_export_without_cost
            ] = $this->prepareData($product_export, $contract);

            // 1. Hạch toán doanh thu
            $this->revenueAccounting($product_export->sum_amount_after_extra,
                $product_export->sum_amount_after_extra_vat, $contract, $accounts, $group);
            // 2. Hạch toán giảm trừ doanh thu
            $this->revenueDeductionAccounting($sale_invoice, $sale_invoice_vat, $contract, $accounts, $group);
            // 3. Hạch toán giá vốn
            $this->costAccounting($product_export, $accounts, $group);
            // 4. Hạch toán thưởng thực hiện hợp đồng
            $this->bonusContractAccounting($percent_export_without_delivery, $support_accounting, $contract, $accounts, $group);
            // 5. Hạch toán thuế TNCN tạm tính
            $this->vatExtraCostAccounting($percent_export_without_delivery, $support_accounting, $contract, $accounts, $group);
            // 6 + 7: Hạch toán thưởng năng suất tháng + quý
            $this->monthlyAndQuarterlyCommissionAccounting($percent_export_without_cost, $support_accounting, $accounts, $group);
            // 8. Quỹ quản lý rủi ro phòng
            $this->riskFundAccounting($percent_export_without_cost, $support_accounting, $accounts, $group);
        }


        return [true, $accounts];
    }

    /**
     * @param $product_export
     * @param $contract
     * @return array
     */
    private function prepareData($product_export, $contract): array
    {
        $firm_contract = $product_export->firm_contract;
        $firm_contract_tab = count($product_export->tabs) ? $product_export->tabs[0]->firm_contract_tab : $product_export->firm_contract_tab;
        if ($firm_contract_tab) {
            $vat_percent = $firm_contract_tab->vat_percent;
        } else {
            $vat_percent = $product_export->vat_percent;
        }
        if (($firm_contract->total_product_cost + $firm_contract->total_product_extra) * $product_export->sum_amount_after_extra) {
            $sale_invoice = round($firm_contract->total_product_discount / ($firm_contract->total_product_cost + $firm_contract->total_product_extra) * $product_export->sum_amount_after_extra);
        } else {
            $sale_invoice = 0;
        }
        $sale_invoice_vat = round($vat_percent * $sale_invoice / 100);

        $support_accounting = $contract->support_accounting;
        // tính phần trăm giá trị lần xuất hàng trên tổng giá trị HD
        // (thành tiền bán - giảm giá bán)
        $amount = $product_export->sum_amount_after_extra - $sale_invoice;
        // Giá trị hợp đồng trước thuế (Không bao gồm tiền vận chuyển)

        $subtraction = $support_accounting->before_vat_total - $support_accounting->before_vat_delivery_cost;
        $percent_export_without_delivery = ($subtraction > 0) ? ($amount / $subtraction) : 0;
        // Giá trị hợp đồng trước thuế (Hàng hóa + Dịch vụ sửa chữa)
        $summation = $support_accounting->before_vat_product + $support_accounting->before_vat_repair_service;
        $percent_export_without_cost = ($summation > 0) ? ($amount / $summation) : 0;

        return [
            $sale_invoice,
            $sale_invoice_vat,
            $support_accounting,
            $percent_export_without_delivery,
            $percent_export_without_cost
        ];
    }

    /**
     * @param $product_export
     * @param $accounts
     * @param $group
     * @return void
     */
    private function costAccounting($product_export, &$accounts, &$group)
    {
        $sum_export_price = 0;
        $group = $group + 1;
        foreach ($product_export->products as $product) {
            $qty = $product_export->is_export_direct ? $product->qty : $product->lot->qty;
            $total = $product->export_price * $qty * $product->unit_coefficient;
            $sum_export_price += $total;
            AccountDetail::createDataSaveDept($accounts, 1561, $total, AccountDetail::TYPE_HAS, [632],
                [Product::class => $product->product_id, 'group' => $group]);
        }
        AccountDetail::createDataSaveDept($accounts, 632, $sum_export_price,
            AccountDetail::TYPE_DEPT, [1561], ['group' => $group]);
    }
}
