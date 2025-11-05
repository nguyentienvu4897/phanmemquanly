<?php

use App\Jobs\calcExportPrice;
use App\Jobs\calcValueAccountingStockLog;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\BillCommissionSettlementQuarter;
use App\Model\Accounting\BillCommissionSettlementQuarterContract;
use App\Model\Common\CompanyRuleCommission;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WarrantyRepairHandleRequestProduct;
use App\Model\Customers\WarrantyRepairHandleRequestProductManageDeviceError;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractItem;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Customers\WrSettlement\WrSettlementContractDetail;
use App\Model\Order\InlandProductArrivedNew;
use App\Model\Order\InlandProductArrivedNewProductDetail;
use App\Model\Order\InlandPurchaseInvoiceProductDeliveryCustomer;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\IncomeExpenditure\BillPaymentDetail;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\InlandBuyContractNewProduct;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\InvoiceProductDetail2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Sale\DeliveryPlace;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingDepartment;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractDepartment;
use App\Model\Sale\SettlementContractEmployee;
use App\Model\Sale\SettlementContractTab;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\AccountingStock;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\InventoryImportDetailAccWarehouse;
use App\Model\Warehouse\JoinExportRequest;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\PositionTransferDetail;
use App\Model\Warehouse\PrepickLog;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductExportDetailAccounting;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\ProductImportDetailCustomer;
use App\Model\Warehouse\ProductImportExportArrangeDelivery;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductImportRequestDetail;
use App\Model\Warehouse\ProductImportRequestDetailCustomer;
use App\Model\Warehouse\StockLog;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Product;
use App\Services\Sale\Firm\Contract\FirmContractBorrowSellService;
use App\Services\Sale\Firm\Contract\FirmContractProductImportService;
use App\Services\Sale\WarrantyRepair\Settlement\WrSettlementContractAccountingService;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;


class UpdateDB extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            // $stocks = StockLog::query()->where('stock_id', 6607)->get();
            // foreach ($stocks as $key => $stock) {
            //     $key_pre = $key - 1;
            //     if ($key_pre < 0) continue;
            //     $qty_before_pre = $stocks[$key_pre]->qty_before;
            //     if ($qty_before_pre == $stock->qty_before) {
            //         dd($stock->id);
            //     }
            // }


            // $acs = DB::table('account_detail_refs')
            //     ->join('accounts', 'account_detail_refs.account_ref_id', '=', 'accounts.id')
            //     ->join('account_details', 'account_detail_refs.account_detail_id', '=', 'account_details.id')
            //     ->where('account_details.invoiceable_type', OrderImportRequest::class)
            //     ->where('accounts.id', 22)
            //     ->select('account_detail_refs.id')
            //     ->get();

            // foreach ($acs as $ac) {
            //     DB::table('account_detail_refs')
            //         ->where('id', $ac->id)
            //         ->update(['account_ref_id' => 25]);
            // }

            // $product_import_details = ProductImportDetail::query()->from('product_import_details as pid')
            // ->select(['pid.*'])
            // ->leftJoin('product_imports as pi', 'pi.id', '=', 'pid.parent_id')
            // ->where('pi.type', 11)->where('pid.created_at', '>=', '2023-12-01')
            // ->get();


            // foreach ($product_import_details as $detail) {
            //     $detail->total = $detail->amount_after_vat + ($detail->amount_after_vat * $detail->vat_percent / 100) + $detail->foreign_cost_not_tax + $detail->inland_allocation + $detail->pick_up_cost;

            //     $detail->import_price = $detail->qty > 0 ? ($detail->total / $detail->qty) : 0;
            //     $detail->vat_cost = $detail->amount_after_vat * $detail->vat_percent / 100;
            //     $detail->save();
            // }





            // $product_imports = ProductImport::query()->where('type', 11)->where('created_at', '>=', '2023-12-01')->with(['product_import_request.order_import_request'])->get();
            // foreach($product_imports as $product_import) {
            //     $this->deleteAccountDetailOld($product_import);
            //     list($status, $data) = $product_import->getDataCreateDept();
            //     if ($status) {
            //         $product_import_request = $product_import->product_import_request;
            //         $order_import_request = $product_import_request->order_import_request;
            //         list($status, $message) = AccountDetail::saveAccountDetail($data, $product_import->id, ProductImport::class, $order_import_request->buy_contract2_id, BuyContract2::class);
            //     }
            // }



            // $companys = CompanyRuleCommission::query()->pluck('company_id')->unique();
            // foreach ($companys as $company_id) {
            //     CompanyRuleCommission::create([
            //         'company_id' => $company_id,
            //         'room_qty' => 2,
            //         'delivery_address' => 3,
            //         'customer_address' => 3,
            //         'department_main_percent' => 0,
            //         'department_support_percent_1' => 0,
            //         'department_support_percent_2' => 0
            //     ]);
            // }
//             $ids = [];
//             $accs = InventoryImportDetailAccWarehouse::query()->with([
//                 'inventory_import',
//                 'accounting_warehouse'
//             ])->get();
//             foreach ($accs as $acc) {
//                 if ($acc->accounting_warehouse->warehouse_id != $acc->inventory_import->warehouse_id) {
//                     $ids[] = $acc->inventory_import_id;
//                 }
//             }

//             $ids = array_unique($ids);
// dd($ids);

                // $invalidRows = Product::query()->select(['id', 'product_cate'])->whereRaw('JSON_VALID(product_cate) = 0')->get();
                // foreach ($invalidRows as $item) {
                //     $item->product_cate = json_encode([$item->product_cate]);
                //     $item->save();
                // }

                // $joins = JoinExportRequest::query()->where('created_at', '<', '2025-02-26')->where('status', JoinExportRequest::DA_XUAT_KHO)->get();
                // foreach ($joins as $join) {
                //     $join->status = 10;
                //     $join->save();
                // }

                // calcValueAccountingStockLog::dispatch();
                // calcExportPrice::dispatch();

                // $products = ProductExportDetail::query()->where('parent_id', 20363)->get();
                // foreach ($products as $p) {
                //     /** @var ProductExportDetail $p */
                //     $p->calculateExportPrice();

                // }

                // xóa phiếu unc
                $bills = BillPaymentAuthorization::query()->whereIn('id', [1271, 1272])->get();
                foreach ($bills as $bill) {
                    $bill->details()->delete();
                    AccountDetail::query()->where('invoiceable_id', $bill->id)->where('invoiceable_type', BillPaymentAuthorization::class)->delete();
                    $bill->delete();
                }
            DB::commit();

        } catch (Exception $e) {
            DB::rollback();
            dd($e);
        }


    }

    public function deleteAccountDetailOld($exportable)
    {
        // delete bản ghi account_detail cũ
        $account_detail_olds = AccountDetail::query()->where('invoiceable_id', $exportable->id)
            ->where('invoiceable_type', get_class($exportable))->pluck('id')->toArray();

        AccountDetailRef::query()->whereIn('account_detail_id', $account_detail_olds)->delete();

        AccountDetail::query()->where('invoiceable_id', $exportable->id)
            ->where('invoiceable_type', get_class($exportable))->delete();
    }



}
