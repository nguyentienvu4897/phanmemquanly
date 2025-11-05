<?php

use Illuminate\Database\Seeder;
use App\Model\Order\OrderRequest;
use App\Model\Order\OrderRequestProduct;
use App\Model\Order\OrderRequestProductDetail;
use App\Model\Order\OrderSummary;
use App\Model\Order\OrderSummaryProduct;
use App\Model\Order\OrderSummaryProductDetail;
use App\Model\Order\OrderSummaryProductCustomerDetail;
use App\Model\Order\OrderNotification;
use App\Model\Order\BuyRequest;
use App\Model\Order\BuyRequestCost;
use App\Model\Order\BuyRequestProduct;
use App\Model\Order\BuyContract;
use App\Model\Order\BuyContractAnnex;
use App\Model\Order\BuyContractPayment;
use App\Model\Order\BuyContractProduct;
use App\Model\Order\InlandOrderRequest;
use App\Model\Order\InlandOrderRequestProduct;
use App\Model\Order\InlandOrderRequestProductBuyer;
use App\Model\Order\InlandOrderRequestProductBuyerGroup;
use App\Model\Order\InlandOrderRequestProductDetail;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContractPayment;
use App\Model\Order\InlandBuyContractProduct;
use App\Model\Order\InlandBuyContractProductDetail;
use App\Model\Order\InlandContractHasBuyerGroup;
use App\Model\Order\SummaryAnnex;
use App\Model\Order\SummaryAnnexProduct;
use App\Model\Order\SummaryAnnexProductDetail;
use App\Model\Order\SummaryAnnexProductCustomerDetail;
use App\Model\Order\ProductArrivedNotify;
use App\Model\Order\ProductArrivedNotifyDetail;

class CleanOrder extends Seeder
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
            ProductArrivedNotifyDetail::query()->delete();
            ProductArrivedNotify::query()->delete();

            SummaryAnnexProductCustomerDetail::query()->delete();
            SummaryAnnexProductDetail::query()->delete();
            SummaryAnnexProduct::query()->delete();
            BuyContractAnnex::query()->delete();
            SummaryAnnex::query()->delete();

            BuyContractProduct::query()->delete();
            BuyContractPayment::query()->delete();
            BuyContract::query()->delete();

            BuyRequestProduct::query()->delete();
            BuyRequestCost::query()->delete();
            BuyRequest::query()->delete();

            OrderSummaryProductCustomerDetail::query()->delete();
            OrderSummaryProductDetail::query()->delete();
            OrderSummaryProduct::query()->delete();
            OrderSummary::where('parent_id', '!=', null)->delete();
            OrderSummary::query()->delete();


            OrderRequestProductDetail::query()->delete();
            OrderRequestProduct::query()->delete();
            OrderRequest::query()->delete();

            OrderNotification::query()->delete();

            InlandBuyContractPayment::query()->delete();
            InlandBuyContractProductDetail::query()->delete();
            InlandBuyContractProduct::query()->delete();
            InlandContractHasBuyerGroup::query()->delete();
            InlandBuyContract::query()->delete();

            InlandOrderRequestProductBuyer::query()->delete();
            InlandOrderRequestProductBuyerGroup::query()->delete();
            InlandOrderRequestProductDetail::query()->delete();
            InlandOrderRequestProduct::query()->delete();
            InlandOrderRequest::query()->delete();

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
