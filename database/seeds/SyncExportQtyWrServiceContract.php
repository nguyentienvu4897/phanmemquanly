<?php

use App\Model\Customers\WrAssignTask;
use App\Model\Customers\WrAssignTaskExtendProduct;
use App\Model\Customers\WrAssignTaskExtendProductService;
use App\Model\Customers\WrAssignTaskExtendProductServiceItem;
use App\Model\Customers\WrAssignTaskMerchandise;
use App\Model\Customers\WrAssignTaskProduct;
use App\Model\Customers\WrAssignTaskProductItem;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProductService;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceContractItem;
use App\Model\Customers\WrServiceContractMerchandise;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\Customers\WrServiceContractProductService;
use Illuminate\Database\Seeder;

class SyncExportQtyWrServiceContract extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // chạy ghi nhận lại số lượng đã xuất vào hợp đồng
        $wr_contract_items = WrServiceContractItem::query()->get();

        foreach ($wr_contract_items as $contract_item) {
            $qty = $contract_item->exported_qty;
            $wr_item = WrServiceContractProductItem::query()->from('wr_service_contract_product_items as wr_item')
            ->select([
                'wr_item.id',
                'wr_item.quantity',
                'wr_item.annex_qty',
                'wr_item.exported_qty',
                'wr_item.returned_qty',
                ])
            ->leftJoin('wr_service_contract_products as wr_product', 'wr_item.wr_service_contract_product_id', '=', 'wr_product.id')
            ->where('wr_item.product_id', $contract_item->product_id)->where('wr_product.handle_type', $contract_item->type)
            ->where('wr_item.sell_price', $contract_item->price)
            ->where('wr_item.wr_service_contract_id', $contract_item->wr_service_contract_id)
            ->first();


            if ($wr_item &&  $qty >= 0) {
                $available_qty = $wr_item->quantity - $wr_item->annex_qty - $wr_item->exported_qty;
                if ($available_qty >= $qty) {
                    $wr_item->exported_qty += $qty;
                } else {
                    $wr_item->exported_qty += $available_qty;
                    $qty -= $available_qty;
                }
                $wr_item->save();
            }

            $wr_service_item = WrServiceContractExtendProductServiceItem::query()->where('product_id', $contract_item->product_id)
            ->where('wr_service_contract_id', $contract_item->wr_service_contract_id)->first();
            if ($wr_service_item && $qty >= 0) {
                $available_qty = $wr_service_item->qty - $wr_service_item->annex_qty - $wr_service_item->exported_qty;
                if ($available_qty >= $qty) {
                    $wr_service_item->exported_qty += $qty;
                } else {
                    $wr_service_item->exported_qty += $available_qty;
                    $qty -= $available_qty;
                }
                $wr_service_item->save();
            }

            $wr_merchandise = WrServiceContractMerchandise::query()->where('product_id', $contract_item->product_id)
            ->where('wr_service_contract_id', $contract_item->wr_service_contract_id)->first();
            if ($wr_merchandise && $qty >= 0) {
                $available_qty = $wr_merchandise->qty - $wr_merchandise->annex_qty - $wr_merchandise->exported_qty;
                if ($available_qty >= $qty) {
                    $wr_merchandise->exported_qty += $qty;
                } else {
                    $wr_merchandise->exported_qty += $available_qty;
                    $qty -= $available_qty;
                }
                $wr_merchandise->save();
            }
        }

        // Chạy ghi nhận lại số lượng đã giao việc của hàng hóa
        // Chạy trước 20/6/2023 thì đc
        // Nhưng bị TH cho hàng hóa đang vị sai
        // $wr_contract_items = WrServiceContractProductItem::query()->get();
        // foreach ($wr_contract_items as $wr_contract_item) {
        //     $wr_contract_item->assign_qty = $wr_contract_item->quantity - $wr_contract_item->available_qty;
        //     $wr_contract_item->save();
        // }
        // $wr_contract_products = WrServiceContractProduct::query()->get();
        // foreach ($wr_contract_products as $wr_contract_product) {
        //     $wr_contract_product->assign_qty = $wr_contract_product->engineering_work_qty - $wr_contract_product->available_qty;
        //     $wr_contract_product->save();
        // }

        // $wr_service_contract_product_services = WrServiceContractProductService::query()->get();
        // foreach ($wr_service_contract_product_services as $wr_contract_service) {
        //     $wr_contract_service->assign_qty = $wr_contract_service->quantity - $wr_contract_service->available_qty;
        //     $wr_contract_service->save();
        // }

        // $wr_merchandises = WrServiceContractMerchandise::query()->get();
        // foreach ($wr_merchandises as $wr_merchandise) {
        //     $wr_merchandise->assign_qty = $wr_merchandise->qty - $wr_merchandise->available_qty;
        //     $wr_merchandise->save();
        // }

        // $wr_extend_services = WrServiceContractExtendProductService::query()->get();
        // foreach ($wr_extend_services as $wr_extend_service) {
        //     $wr_extend_service->assign_qty = $wr_extend_service->quantity - $wr_extend_service->available_qty;
        //     $wr_extend_service->save();
        // }

        // $wr_extend_service_items = WrServiceContractExtendProductServiceItem::query()->get();
        // foreach ($wr_extend_service_items as $wr_extend_service_item) {
        //     $wr_extend_service_item->assign_qty = $wr_extend_service_item->qty - $wr_extend_service_item->available_qty;
        //     $wr_extend_service_item->save();
        // }

        // chạy ghi nhận lại lượng đã giao việc cho hàng hóa vào hợp đồng
        // $wr_approve_results = WrAssignTask::query()->with([
        //     'product_repairs.services',
        //     'product_repairs.items',
        //     'extend_products.services.products',
        //     'merchandises'
        //     ])->where('status', '!=', WrAssignTask::KQ_DANG_TAO)->get();
        // foreach ($wr_approve_results as $wr_approve_result) {
        //     foreach ($wr_approve_result->product_repairs as $product_repair) {
        //         foreach ($product_repair->items as $item) {
        //             $item_contract = WrServiceContractProductItem::query()
        //             ->from('wr_service_contract_product_items as wr_item')
        //             ->select(['wr_item.*'])
        //             ->leftJoin('wr_service_contract_products as wr_product', 'wr_product.id', '=', 'wr_item.wr_service_contract_product_id')
        //             ->where('wr_item.wr_service_contract_id', $wr_approve_result->wr_service_contract_id)
        //             ->where('wr_item.product_id', $item->product_id)
        //             ->where('wr_product.product_id', $product_repair->product_id)
        //             ->first();
        //             $item_contract->assign_qty += $item->qty;
        //             $item_contract->save();
        //         }
        //     }

        //     foreach ($wr_approve_result->extend_products as $extend) {
        //         foreach ($extend->services as $service) {
        //             foreach ($service->products as $item) {
        //                 $item_approve = WrServiceContractExtendProductServiceItem::query()
        //                 ->from('wr_service_contract_extend_product_service_items as wr_item')
        //                 ->leftJoin('wr_service_contract_extend_product_services as wr_service', 'wr_service.id', '=', 'wr_item.wr_service_contract_extend_product_service_id')
        //                 ->leftJoin('wr_service_contract_extend_products as wr_extend', 'wr_extend.id', '=', 'wr_service.wr_service_contract_extend_product_id')
        //                 ->select(['wr_item.*'])
        //                 ->where('wr_item.wr_service_contract_id', $wr_approve_result->wr_service_contract_id)
        //                 ->where('wr_item.product_id', $item->product_id)
        //                 ->where('wr_service.service_id', $service->service_id)
        //                 ->where('wr_extend.product_id', $extend->product_id)
        //                 ->first();
        //                 $item_approve->assign_qty += $item->qty;
        //                 $item_approve->save();
        //             }
        //         }
        //     }

        //     foreach ($wr_approve_result->merchandises as $merchandise) {
        //         $merchandise_approve = WrServiceContractMerchandise::query()->where('product_id', $merchandise->product_id)
        //         ->where('wr_service_contract_id', $wr_approve_result->wr_service_contract_id)
        //         ->first();
        //         $merchandise_approve->assign_qty += $merchandise->qty;
        //         $merchandise_approve->save();
        //     }
        // }
    }
}
