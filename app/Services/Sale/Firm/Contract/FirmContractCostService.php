<?php


namespace App\Services\Sale\Firm\Contract;


use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Cost;
use App\Model\Accounting\Work;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceAccountingCost;

class FirmContractCostService extends FirmContractExportService
{
    /**
     * @param $contract
     * @param $delivery_cost
     * @return array
     */
    public function getDataForServiceExport($contract, $delivery_cost): array
    {
        if ($delivery_cost) {
            $cost = Cost::query()->where('name', 'Chi phí vận chuyển')->first();
            if (!$cost) {
                $cost = new Cost();
                $cost->name = 'Chi phí vận chuyển';
                $cost->status = 0;
                $cost->kind_of = 1;
                $cost->save();
            }
            $item = FirmContractCost::query()->where([
                'firm_contract_id' => $contract->id,
                'cost_id' => $cost->id
            ])->first();
            if (!$item) {
                $item = new FirmContractCost();
                $item->firm_contract_id = $contract->id;
                $item->cost_id = $cost->id;
                $item->name = $cost->name;
            }
            if (floatval($contract->delivery_decrease_annex)) {
                $decrease_annexes = $contract->decrease_annexes;
                $price = $value_extra = $value_discount = $delivery_decrease_annex = 0;
                foreach ($decrease_annexes as $decrease_annex) {
                    $price += $decrease_annex->delivery_cost;
                    $value_extra += $decrease_annex->delivery_extra;
                    $value_discount += $decrease_annex->delivery_discount;
                    $delivery_decrease_annex += $decrease_annex->delivery_decrease_annex;
                }
                $item->price = $price >= $contract->delivery_cost ? 0 : $contract->delivery_cost - $price;
                $item->value_extra = $contract->delivery_extra - $value_extra;
                $item->value_discount = $contract->delivery_discount - $value_discount;
                $item->value_before_vat = $contract->delivery_before_vat - $delivery_decrease_annex;
            } else {
                $item->price = $contract->delivery_cost;
                $item->value_extra = $contract->delivery_extra;
                $item->value_discount = $contract->delivery_discount;
                $item->value_before_vat = $item->price + $item->value_extra - $item->value_discount;
            }
            $item->vat_percent = $contract->delivery_vat_percent;
            $item->vat_cost = round($item->value_before_vat * $item->vat_percent / 100);
            $item->value_after_vat = $item->value_before_vat + $item->vat_cost;
            $item->coefficient_cost_price = 0;
            $item->save();
            $item->need_export = true;
            $item = $item->toArray();
            $item['total_price'] = $item['value_before_vat'];
            $contract->customer;
            $contract->costs = [$item];
            $contract->vat_percent = $item['vat_percent'];
            return $contract->toArray();
        } else {
            $contract = FirmContract::query()
                ->where('id', $contract->id)
                ->with([
                    'customer' => function ($q) {
                        $q->with([
                            'deputies' => function ($query) {
                                $query->select(['name', 'role', 'id', 'customer_id']);
                            }
                        ]);
                    },
                    'revenue_costs' => function ($q) {
                        $q->select('*', 'value_before_vat as total_price')->where('is_decrease', false)->with(['cost']);
                    },
                    'costs' => function ($q) {
                        $q->select('*', 'value_before_vat as total_price')->where('is_decrease', false)->with(['cost']);
                    },
                ])
                ->first();

            $result = $contract->toArray();
            $type = request()->get('type', 1);

            if ($type == 2) {
                $result['vat_percent'] = $contract->costs[0]['vat_percent'] ?? 0;
            } else {
                $result['vat_percent'] = $contract->revenue_costs[0]['vat_percent'] ?? 0;
            }
            return $result;
        }
    }

    /**
     * @param $service_accounting
     * @return array
     */
    public function getDataCostAccounting($service_accounting): array
    {
        $accounts = [];
        $group = 1;
        $contract = $service_accounting->contractable;

        [
            $total_price,
            $vat_cost,
            $sale_invoice,
            $sale_invoice_vat,
            $support_accounting,
            $percent_export_without_delivery,
            $percent_export_without_cost
        ] = $this->prepareData($service_accounting, $contract);

        // 1. Hạch toán doanh thu
        $this->revenueAccounting($total_price, $vat_cost, $contract, $accounts, $group);
        // 2. Hạch toán giảm trừ doanh thu
        $this->revenueDeductionAccounting($sale_invoice, $sale_invoice_vat, $contract, $accounts, $group);
        // 3. Hạch toán giá vốn
        if ($service_accounting->type != ServiceAccounting::VAN_CHUYEN) {
            $this->costAccounting($service_accounting, $accounts, $group);
        }
        if ($service_accounting->type == ServiceAccounting::DICH_VU) {
            // 4. Hạch toán thưởng thực hiện hợp đồng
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
        }
        return [true, $accounts];
    }

    /**
     * @param $service_accounting
     * @param $contract
     * @return array
     */
    private function prepareData($service_accounting, $contract): array
    {
        $support_accounting = $contract->support_accounting;

        $costs = $service_accounting->costs;
        $total_price = 0;
        $total_extra = 0;
        $sale_invoice = 0;
        foreach ($costs as $cost) {
            $total_price += ($cost->price + $cost->value_extra);
            $total_extra += $cost->value_extra;
            $sale_invoice += $cost->value_discount;
        }
        if ($service_accounting->type == 1) {
            $vat_percent = $contract->revenue_costs[0]->vat_percent ?? 0;
        } elseif ($service_accounting->type == 2) {
            $vat_percent = $contract->costs[0]->vat_percent ?? 0;
        } else {
            $vat_percent = $contract->delivery_vat_percent ?: 0;
        }
        $vat_cost = round($total_price * $vat_percent / 100);
        $sale_invoice_vat = round($sale_invoice * $vat_percent / 100);

        // tính phần trăm giá trị lần xuất hàng trên tổng giá trị HD
        // (thành tiền bán - giảm giá bán)
        $amount = $total_price - $sale_invoice;
        // Giá trị hợp đồng trước thuế (Không bao gồm tiền vận chuyển)
        if ($support_accounting->before_vat_total - $support_accounting->before_vat_delivery_cost > 0) {
            $percent_export_without_delivery = $amount / ($support_accounting->before_vat_total - $support_accounting->before_vat_delivery_cost);
        } else {
            $percent_export_without_delivery = 0;
        }

        // Giá trị hợp đồng trước thuế (Hàng hóa + Dịch vụ sửa chữa)
        if ($support_accounting->before_vat_product + $support_accounting->before_vat_repair_service > 0) {
            $percent_export_without_cost = $amount / ($support_accounting->before_vat_product + $support_accounting->before_vat_repair_service);
        } else {
            $percent_export_without_cost = 0;
        }


        return [
            $total_price,
            $vat_cost,
            $sale_invoice,
            $sale_invoice_vat,
            $support_accounting,
            $percent_export_without_delivery,
            $percent_export_without_cost
        ];
    }

    /**
     * Hạch toán doanh thu
     * @param $total_price
     * @param $vat_cost
     * @param $contract
     * @param $accounts
     * @param $group
     * @return void
     */
    protected function revenueAccounting($total_price, $vat_cost, $contract, &$accounts, &$group)
    {
        $group += 1;
        AccountDetail::createDataSaveDept($accounts, 1311, $total_price + $vat_cost, AccountDetail::TYPE_DEPT,
            [5113, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 5113, $total_price, AccountDetail::TYPE_HAS, [1311],
            [Employee::class => $contract->created_by, 'group' => $group, Work::class => 18]);
        AccountDetail::createDataSaveDept($accounts, 33311, $vat_cost, AccountDetail::TYPE_HAS, [1311],
            ['group' => $group]);
    }

    /**
     * Hạch toán giảm trừ doanh thu
     * @param $sale_invoice
     * @param $sale_invoice_vat
     * @param $contract
     * @param $accounts
     * @param $group
     * @return void
     */
    protected function revenueDeductionAccounting($sale_invoice, $sale_invoice_vat, $contract, &$accounts, &$group)
    {
        $group += 1;
        AccountDetail::createDataSaveDept($accounts, 5213, $sale_invoice,
            AccountDetail::TYPE_DEPT, [1311], [Employee::class => $contract->created_by, Work::class => 19, 'group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 33311, $sale_invoice_vat,
            AccountDetail::TYPE_DEPT, [1311], ['group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 1311, ($sale_invoice + $sale_invoice_vat),
            AccountDetail::TYPE_HAS, [5213, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);
    }

    /**
     * @param $service_accounting
     * @param $accounts
     * @param $group
     * @return void
     */
    private function costAccounting($service_accounting, &$accounts, &$group)
    {
        $total_cost_price = 0;
        $group = $group + 1;
        $costs = $service_accounting->costs;
        $cost_accounts = [];
        foreach ($costs as $cost) {
            $cost_price = $cost->price * $cost->coefficient_cost_price / 100;
            $total_cost_price += $cost_price;
            AccountDetail::createDataSaveDept($cost_accounts, 1541, $cost_price, AccountDetail::TYPE_HAS, [632],
                [ServiceAccountingCost::class => $cost->id, 'group' => $group]);
        }
        AccountDetail::createDataSaveDept($accounts, 632, $total_cost_price, AccountDetail::TYPE_DEPT, [1541],
            ['group' => $group]);
        array_push($accounts, ...$cost_accounts);
    }

}
