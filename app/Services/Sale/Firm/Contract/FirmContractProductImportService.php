<?php


namespace App\Services\Sale\Firm\Contract;

use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Sale\Customer;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Product;

class FirmContractProductImportService extends FirmContractImportService
{
    /**
     * @param $product_import
     * @param bool $not_paying_bill
     * @return array
     */
    public function getDataProductImportAccounting($product_import, bool $not_paying_bill = false, $group = 0): array
    {
        $accounts = [];
        $contract = $product_import->firm_contract;
        if (!$product_import->is_import_direct) {
            $product_export_request = $product_import->warehouse_import->warehouse_import_request->product_import_request->product_export_request ?? null;
        } else {
            $product_export_request = $product_import->product_import_request->product_export_request;
        }
        if (!$product_export_request) {
            return [false, 'Không tìm thấy PYCXH'];
        }

        list(
            $sale_invoice,
            $sale_invoice_vat,
            $support_accounting,
            $percent_export_without_delivery,
            $percent_export_without_cost,
            $product_export,
            $settlement
            ) = $this->prepareData($product_import, $contract, $product_export_request);
            
        if (!$settlement) {
            // 1. Hạch toán doanh thu
            $this->revenueAccounting($product_import, $contract, $accounts, $group, $not_paying_bill);
            // 2. Hạch toán giảm trừ doanh thu
            $this->revenueDeductionAccounting($sale_invoice, $sale_invoice_vat, $contract, $product_export, $accounts,
                $group, $not_paying_bill);
        } else {
            // 1. Hạch toán doanh thu
            AccountDetail::createDataSaveDept($accounts, 5212, $product_import->sum_amount_price_buy,
                AccountDetail::TYPE_DEPT, [1311], [Employee::class => $contract->created_by, 'group' => $group]);
            if (!$not_paying_bill) {
                AccountDetail::createDataSaveDept($accounts, 33311, $product_import->sum_amount_price_buy_vat,
                    AccountDetail::TYPE_DEPT, [1311], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 1311, $product_import->sum_amount_price_buy_after_vat,
                    AccountDetail::TYPE_HAS, [5212, 33311],
                    [Customer::class => $contract->customer_id, 'group' => $group]);
            } else {
                AccountDetail::createDataSaveDept($accounts, 1311, $product_import->sum_amount_price_buy,
                    AccountDetail::TYPE_HAS, [5212], [Customer::class => $contract->customer_id, 'group' => $group]);
            }
        }

        // 3. Hạch toán giá vốn
        $this->costAccounting($product_import, $accounts, $group);

        if (!$settlement) {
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
        // 9. hạch toán chi phí nội địa
        $this->inlandCostAccounting($product_import, $accounts, $group);

        return [true, $accounts];
    }

    /**
     * @param $product_import
     * @param $contract
     * @param $object_request
     * @return array
     */
    protected function prepareData($product_import, $contract, $object_request): array
    {
        if (!$object_request->is_export_direct) {
            $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id',
                $object_request->id)->first();
            $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id',
                $warehouseExportRequest->id)->latest()->first();
            $object_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->first();
        } else {
            $object_export = ProductExport::query()->where('product_export_request_id', $object_request->id)->first();
        }

        $product_import_request = $product_import->product_import_request;
        $settlement_contract = $product_import->firm_contract->settlement_contract;
        $settlement = $settlement_contract && $settlement_contract->status == 5 && $settlement_contract->approved_time && $settlement_contract->approved_time <= $product_import_request->created_at;

        $firm_contract = $product_import->firm_contract;
        $vat_percent = count($product_import->tabs) ? $product_import->tabs[0]->firm_contract_tab->vat_percent : ($product_import->firm_contract_tab->vat_percent ?? 1);
        $sale_invoice = round($firm_contract->total_product_discount / ($firm_contract->total_product_cost + $firm_contract->total_product_extra) * $product_import->sum_amount_after_extra);
        $sale_invoice_vat = round($vat_percent * $sale_invoice / 100);

        $support_accounting = $contract->support_accounting;
        // tính phần trăm giá trị lần nhập hàng trên tổng giá trị HD
        // (thành tiền bán - giảm giá bán)
        $amount = $product_import->sum_amount_after_extra - $sale_invoice;
        // Giá trị hợp đồng trước thuế (Không bao gồm tiền vận chuyển)

        $percent_export_without_delivery = ($support_accounting->before_vat_total - $support_accounting->before_vat_delivery_cost > 0 ) ? $amount / ($support_accounting->before_vat_total - $support_accounting->before_vat_delivery_cost) : 0;
        // Giá trị hợp đồng trước thuế (Hàng hóa + Dịch vụ sửa chữa)

        $percent_export_without_cost = ($support_accounting->before_vat_product + $support_accounting->before_vat_repair_service) > 0 ? $amount / ($support_accounting->before_vat_product + $support_accounting->before_vat_repair_service) : 0;
        
        return [
            $sale_invoice,
            $sale_invoice_vat,
            $support_accounting,
            $percent_export_without_delivery,
            $percent_export_without_cost,
            $object_export,
            $settlement
        ];
    }

    /**
     * @param $sale_invoice
     * @param $sale_invoice_vat
     * @param $contract
     * @param $object_export
     * @param $accounts
     * @param $group
     * @param bool $not_paying_bill
     * @return void
     */
    protected function revenueDeductionAccounting(
        $sale_invoice,
        $sale_invoice_vat,
        $contract,
        $object_export,
        &$accounts,
        &$group,
        bool $not_paying_bill = false
    ) {
        $group += 1;
        if (!$not_paying_bill) {
            AccountDetail::createDataSaveDept($accounts, 1311, ($sale_invoice + $sale_invoice_vat),
                AccountDetail::TYPE_DEPT, [5211, 33311], [
                    Customer::class => $contract->customer_id,
                    ProductExport::class => $object_export->id ?? null,
                    'group' => $group
                ]);
            AccountDetail::createDataSaveDept($accounts, 5213, $sale_invoice, AccountDetail::TYPE_HAS, [1311],
                [Employee::class => $contract->created_by, 'group' => $group, Work::class => 16]);
            AccountDetail::createDataSaveDept($accounts, 33311, $sale_invoice_vat, AccountDetail::TYPE_HAS, [1311],
                ['group' => $group]);
        } else {
            AccountDetail::createDataSaveDept($accounts, 1311, $sale_invoice, AccountDetail::TYPE_DEPT, [5211],
                [
                    Customer::class => $contract->customer_id,
                    ProductExport::class => $object_export->id ?? null,
                    'group' => $group
                ]);
            AccountDetail::createDataSaveDept($accounts, 5213, $sale_invoice, AccountDetail::TYPE_HAS, [1311],
                [Employee::class => $contract->created_by, 'group' => $group, Work::class => 16]);
        }

    }

    /**
     * @param $product_import
     * @param $accounts
     * @param $group
     * @return void
     */
    private function costAccounting($product_import, &$accounts, &$group)
    {
        $group += 1;
        $total_import_price = 0;
        foreach ($product_import->products as $product) {
            $total = $product->supplier_price * $product->qty;
            $total_import_price += $total;
            AccountDetail::createDataSaveDept($accounts, 1561, $total, AccountDetail::TYPE_DEPT, [632],
                [Product::class => $product->product_id, 'group' => $group]);
        }
        AccountDetail::createDataSaveDept($accounts, 632, $total_import_price,
            AccountDetail::TYPE_HAS, [1561], ['group' => $group]);
    }

}
