<?php

use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractItem;
use Illuminate\Database\Seeder;

class UpdateAllocatePriceWr extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $contracts = WrServiceContract::query()->get();
        foreach ($contracts as $contract) {
            $product_repairs = $contract->product_repairs;
            $total = 0;
            foreach ($product_repairs as $product) {
                $items = $product->items;
                foreach ($items as $item1) {
                    $total += $item1['amount_after_discount'];
                }
            }

            foreach ($product_repairs as $product) {
                $items = $product->items;

                foreach ($items as $item) {
                    $summary = WrServiceContractItem::query()->where('product_id', $item['product_id'])->where('price', $item['sell_price'])
                    ->where('price_after_extra', $item['price_after_extra'])->where('type', 1)
                    ->where('wr_service_contract_id', $contract->id)
                    ->first();

                    if ($summary) {
                        // tính tỉ lệ giá trị vật tư đó / tổng tiền
                        $rate_allocated = $total ? ($item['amount_after_discount'] / $total) : 1;
                        $amount = $item['quantity'] != 0 ? ($rate_allocated * $contract->item_repair_discount / $item['quantity']) : 0;
                        $summary->allocated_price = $summary->price_after_discount - $amount;
                        $summary->price_list_after_discount = $item->sell_price - ($item->sell_price * $item->sale_percent / 100) - $amount;
                        $summary->standard_price = $item->standard_price;
                        $summary->net_price = $item->net_price;
                        $summary->sale_max_percent = $item->sale_max_percent;
                        $summary->save();

                        $item->allocated_price = $summary->allocated_price;
                        $item->save();
                    }

                }
            }

            $extend_products = $contract->extend_products;
            $total = 0;
            foreach ($extend_products as $extend_product) {
                foreach ($extend_product->services as $service) {
                    $items = $service->products;
                    foreach ($items as $item1) {
                        $total += $item1['amount_after_discount'];
                    }
                }
            }
            foreach ($extend_products as $extend_product) {
                foreach ($extend_product->services as $service) {
                    $items = $service->products;
                    foreach ($items as $item) {
                        $summary = WrServiceContractItem::query()->where('product_id', $item['product_id'])->where('price', $item['price'])
                        ->where('price_after_extra', $item['price_after_extra'])->where('type', 1)
                        ->where('wr_service_contract_id', $contract->id)
                        ->first();
                        if ( $summary) {
                            $rate_allocated = $total ? ($item['amount_after_discount'] / $total) : 1;
                            $amount = $item['qty'] != 0 ? ($rate_allocated * $contract->item_maintain_discount / $item['qty']) : 0;
                            $summary->allocated_price = $summary->price_after_discount - $amount;
                            $summary->price_list_after_discount = $item->price - ($item->price * $item->sale_percent / 100) - $amount;
                            $summary->standard_price = $item->standard_price;
                            $summary->net_price = $item->net_price;
                            $summary->sale_max_percent = $item->sale_max_percent;
                            $summary->save();

                            $item->allocated_price = $summary->allocated_price;
                            $item->save();
                        }

                    }
                }
            }

            $merchandises = $contract->merchandises;
            $total = 0;
            foreach ($merchandises as $merchandise1) {
                $total += $merchandise1['amount_after_extra'];
            }
            foreach ($merchandises as $merchandise) {
                $summary = WrServiceContractItem::query()->where('product_id', $merchandise['product_id'])->where('price', $merchandise['price'])
                    ->where('price_after_extra', $merchandise['price_after_extra'])->where('type', 1)
                    ->where('wr_service_contract_id', $contract->id)
                    ->first();
                if ($summary) {
                    // tính tỉ lệ giá trị vật tư đó / tổng tiền
                    $rate_allocated = $total ? ($merchandise['amount_after_extra'] / $total) : 1;
                    $amount = $merchandise['qty'] != 0 ? ($rate_allocated * $contract->merchandise_discount / $merchandise['qty']) : 0;
                    $summary->allocated_price = $summary->price_after_discount - $amount;
                    $summary->price_list_after_discount = $merchandise->price - $amount;
                    $summary->standard_price = $merchandise->standard_price;
                    $summary->net_price = $merchandise->net_price;
                    $summary->sale_max_percent = $merchandise->sale_max_percent;
                    $summary->save();

                    $merchandise->allocated_price = $summary->allocated_price;
                    $merchandise->save();
                }

            }
        }
    }
}
