<?php

use App\Contract;
use App\CustomClasses\Report;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Currency;
use App\Model\Accounting\Work;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WrImportResult;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProductService;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceContractItem;
use App\Model\Customers\WrServiceContractMerchandise;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\InlandOrderNotificationNew;
use App\Model\Order\InlandOrderRequestNew;
use App\Model\Order\InlandOrderSummaryNew;
use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\InlandPurchaseInvoiceProductDeliveryCustomer;
use App\Model\Order\Invoice2;
use App\Model\Order\InvoiceProduct2;
use App\Model\Order\InvoiceProductDetail2;
use App\Model\Order\OrderNotification2;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderRequestDetailHistory;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\OrderSummary2;
use App\Model\Order\OrderSummaryProductCustomerDetail2;
use App\Model\Order\OrderSummaryProductDetail2;
use App\Model\Order\ProductArrivedNotify2;
use App\Model\Order\ProductArrivedNotifyProduct2;
use App\Model\Order\ProductArrivedNotifyProductDetail2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\PurchaseInvoiceProduct;
use App\Model\Order\PurchaseInvoiceProductDeliveryCustomer;
use App\Model\Order\RootOrderRequest;
use App\Model\Order\RootOrderRequestProduct;
use App\Model\Order\RootOrderRequestProductDetail;
use App\Model\Product\Manufacture;
use App\Model\Product\ProductUnit;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCombo;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\AccountingStock;
use App\Model\Warehouse\BeginningAccountingStock;
use App\Model\Warehouse\BeginningStock;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\OrderImportRequestProductDetail;
use App\Model\Warehouse\PrepickDetail;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductImportRequestDetail;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseImportRequest;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\WarehouseExportLotDetail;
use App\Model\Warehouse\StockPositionLog;
// use App\Model\Warehouse\WarehouseExportLotDetail;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ImportCost;
use App\Model\Warehouse\InventoryExportDetail;
use App\Model\Warehouse\InventoryExportDetailAccWarehouse;
use App\Model\Warehouse\OrderImportRequestProduct;
use App\Model\Warehouse\PositionTransferDetail;
use App\Model\Warehouse\PrepickExtendRequestDetail;
use App\Model\Warehouse\PrepickTransfer2;
use App\Model\Warehouse\ProductImportDetailCustomer;
use App\Model\Warehouse\ProductTransferDetail;
use App\Model\Warehouse\StockPositionDetailLog;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseImportLot;
use App\Product;
use App\Services\RootOrderRequests\RootOrderRequestService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

use function GuzzleHttp\json_encode;

class UpdateDataOrder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // $ac_511 = AccountDetail::getAccountChild(511, true);
        // $string_ac_511 = implode(',', $ac_511);

        // $ac_521 = AccountDetail::getAccountChild(521, true);
        // $string_ac_521 = implode(',', $ac_521);

        // $data = AccountDetail::query()->from('account_details as ac')
        // ->select([
        //     DB::raw("SUM(CASE WHEN ac.account_id IN (".$string_ac_511.",".$string_ac_521.") AND ac.type = 2 THEN ac.money_value_exchange ELSE (0 - ac.money_value_exchange) END) as actual_sale"),
        // ])
        // ->whereNotNull('ac.contractable_id')
        // ->whereIn('ac.account_id', array_merge($ac_511, $ac_521))
        // ->leftJoin('settlement_contracts as sc', function ($join) {
        //     $join->on('sc.contractable_id', '=', 'ac.contractable_id')->on('sc.contractable_type', '=', 'ac.contractable_type');
        // })
        // ->where('sc.approved_time', '>=', '01-01-2023')
        // ->where('sc.approved_time', '<=', '31-03-2023')
        // ->groupBy('ac.department_id');

        // $data = AccountDetail::query()->from('account_details as ac')
        // ->select([
        //     'ac.department_id',
        //     'd.name as department_name',
        //     DB::raw("SUM(CASE WHEN ac.account_id IN (".$string_ac_511.",".$string_ac_521.") AND ac.type = 2 THEN ac.money_value_exchange ELSE (0 - ac.money_value_exchange) END) as actual_sale"),
        // ])
        // ->where('ac.contract_type', 3)
        // ->whereNotNull('ac.contractable_id')
        // ->leftJoin('settlement_contracts as sc', function ($join) {
        //     $join->on('sc.product_export_id', '=', 'ac.invoiceable_id')->where('ac.invoiceable_type', ProductExport::class);
        // })
        // ->leftJoin('settlement_contracts as sc1', function ($join) {
        //     $join->on('sc1.borrow_sell_id', '=', 'ac.invoiceable_id')->where('ac.invoiceable_type', BorrowSell::class);
        // })
        // ->leftJoin('settlement_contracts as sc2', function ($join) {
        //     $join->on('sc2.product_export_id', '=', 'ac.billable_id')->where('ac.billable_type', ProductExport::class);
        // })
        // ->leftJoin('settlement_contracts as sc3', function ($join) {
        //     $join->on('sc3.borrow_sell_id', '=', 'ac.billable_id')->where('ac.billable_type', BorrowSell::class);
        // })
        // ->leftJoin('departments as d', 'd.id', '=', 'ac.department_id')
        // ->whereRaw("COALESCE(sc.approved_time, sc1.approved_time, sc2.approved_time, sc3.approved_time) >= '2023-01-01 00:00:00'")
        // ->whereRaw("COALESCE(sc.approved_time, sc1.approved_time, sc2.approved_time, sc3.approved_time) <= '2023-03-31 23:59:59'")
        // ->whereIn('ac.account_id', array_merge($ac_511, $ac_521))
        // ->groupBy('ac.department_id');


        // dd($data->toSql());

        // $data = AccountDetail::query()->get();

        // $invoiceable_type = '';
        // $invoiceable_id = '';
        // $update = [];
        // $count = 0;
        // foreach ($data as $item) {
        //     if ($item->invoiceable_type != $invoiceable_type || $item->invoiceable_id != $invoiceable_id) {
        //         $group = 1;
        //         $count = 0;
        //         $type = $item->type;
        //         $invoiceable_type = $item->invoiceable_type;
        //         $invoiceable_id = $item->invoiceable_id;
        //     } else {
        //         if ($type != $item->type) {
        //             $type = $item->type;
        //             $count += 1;
        //         }
        //         if ($count == 2) {
        //             $group += 1;
        //             $count = 0;
        //         }
        //     }

        //     if (isset($update[$group])) {
        //         $update[$group][] = $item->id;
        //     } else {
        //         $update[$group] = [$item->id];
        //     }
        // }
        // foreach ($update as $group => $ids) {
        //     foreach (array_chunk($ids, 1000) as $ids_chuck) {
        //         DB::table('account_details')->whereIn('id', $ids_chuck)->update([
        //             'group' => $group
        //         ]);
        //     }$2y$10$Kwl86oE6rSEn42nYnCTFRuVL6JHxyHsBl8bDR519eAZuflNRANsPC

        // }

        // chay lai cho Nguyen Canh Linh

        // $qoutations = FirmQuotation::where('created_by', 98)->where('company_id',3)->get();
        // $contracts = FirmContract::where('created_by', 98)->where('company_id',3)->get();
        // $product_export_request = ProductExportRequest::where('created_by', 98)->where('company_id',3)->get();
        // xử lý bảng accountDetail
        // $acc = AccountDetail::where('invoiceable_code','TPE.QTHD.10915')->where('contractable_id', 31062)->get();
        // foreach ($acc as $q) {
        //     $q->company_id = 1;
        //     $q->employee_company_id = 1;
        //     $q->department_id = 47;
        //     $q->created_by = 98;
        //     $q->contract_created_by = 98;
        //     $q->save();
        // }
        // xử lý bảng accountDetail Cảnh Lính ngày 29/10/2024
        // $acc = AccountDetail::where('contract_created_by',890)->where('employee_id', 98)->get();
        // foreach ($acc as $q) {
        //     $q->employee_id = 890;
        //     $q->save();
        // }
        // foreach ($qoutations as $q) {
        //     $q->created_by = 890;
        //     $q->updated_by = 890;
        //     $q->save();
        // }
        
        // foreach ($contracts as $q) {
        //     $q->created_by = 890;
        //     $q->updated_by = 890;
        //     $q->save();
        // }
        
        // foreach ($product_export_request as $q) {
        //     $q->created_by = 890;
        //     $q->updated_by = 890;
        //     $q->save();
        //     WarehouseExportRequest::where('product_export_request_id', $q->id)->update(['employee_created_request_id' => 890]);
        //     WarehouseExport::where('product_export_request_id', $q->id)->update(['employee_created_request_id' => 890]);
        //     ProductExport::where('product_export_request_id', $q->id)->update(['employee_created_request_id' => 890]);
        // }

        // foreach (ReportTemplate::all() as $rp) {
        //     $rp->created_by = 13;
        //     $rp->updated_by = 13;
        //     $rp->save();
        // }

        // Chạy lại cho Cảnh Lính ngày 23/1/2025 do sai employee_company_id các hợp đồng quý 3
        $obj = AccountDetail::where('employee_id', 890)->where('company_id', 3)->where('employee_company_id', 1)->get();
        foreach($obj as $item) {
            $item->employee_company_id = 3;
            $item->save();
        }
    }
}
