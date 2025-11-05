<?php

use App\Model\Sale\ContractAdditionAnnex;
use Illuminate\Database\Seeder;

class ContractProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /**
         * chạy lại dữ liệu cho phụ lục => yc xuất hàng => xuất hàng => chạy lại hạch toán xuất hàng
         */
        $contracts = ContractAdditionAnnex::query()
            ->with(['products', 'final_products', 'product_export_requests.products', 'product_exports.products.lot'])
            ->whereHas('product_export_requests', function ($sql) {
                $sql->whereDate('created_at', '>=',  '2022-01-01');
            })
            ->get();
        foreach ($contracts as $contract) {
            var_dump("PLBS: " . $contract->id);
            $cost_after_commission = 0;
            foreach ($contract->products as $product) {
                $cost_after_commission += ($product->extra_cost + ($product->price * $product->quantity));
            }
            $rate = $contract->sale_invoice / $cost_after_commission;

            $contract->cost_after_commission = $cost_after_commission;
            $contract->sale_invoice_percent = $rate * 100;
            $contract->save();

            $product_extra_price = [];
            $product_allocated_price = [];
            foreach ($contract->products as $product) {
                $product->extra_price = $product->extra_cost / $product->quantity;
                $product->allocated_price = ($product->adjusted_price + $product->extra_price) * (1 - $rate);
                $product->save();
                $product_extra_price[$product->product_id] = $product->extra_price;
                $product_allocated_price[$product->product_id] = $product->allocated_price;
            }

            foreach ($contract->final_products as $product) {
                $product->extra_price = $product->extra_cost / $product->quantity;
                $product->allocated_price = ($product->adjusted_price + $product->extra_price) * (1 - $rate);
                $product->save();
            }
            $vat_percent = $contract->vat_percent;
            foreach ($contract->product_export_requests as $product_export_request) {
                var_dump("PYCXH: " . $product_export_request->id);
                $sum_amount_allocated = 0;
                $sum_amount_after_extra = 0;
                $sum_amount = 0;
                foreach ($product_export_request->products as $detail) {
                    $detail->extra_price = $product_extra_price[$detail->product_id];
                    $detail->allocated_price = $product_allocated_price[$detail->product_id];
                    $detail->save();
                    $sum_amount_allocated += $detail->allocated_price;
                    $sum_amount_after_extra += $detail->qty * ($detail->price + $detail->extra_price);
                    $sum_amount += $detail->qty * $detail->price;
                }
                $vat_cost_allocated = $sum_amount_allocated * $vat_percent / 100;
                $sum_amount_allocated_after_vat = $sum_amount_allocated + $vat_cost_allocated;
                $sum_amount_after_extra_vat = $sum_amount_after_extra * $vat_percent / 100;
                $sum_amount_after_extra_after_vat = $sum_amount_after_extra_vat + $sum_amount_after_extra;

                $product_export_request->vat_percent = $vat_percent;
                $product_export_request->vat_cost_allocated = $vat_cost_allocated;
                $product_export_request->sum_amount_allocated = $sum_amount_allocated;
                $product_export_request->sum_amount_allocated_after_vat = $sum_amount_allocated_after_vat;
                $product_export_request->sum_amount_after_extra = $sum_amount_after_extra;
                $product_export_request->sum_amount_after_extra_vat = $sum_amount_after_extra_vat;
                $product_export_request->sum_amount_after_extra_after_vat = $sum_amount_after_extra_after_vat;
                $product_export_request->sum_amount = $sum_amount;
                $product_export_request->save();
            }

            foreach ($contract->product_exports as $product_export) {
                $sum_amount_allocated = 0;
                $sum_amount_after_extra = 0;
                $sum_amount = 0;
                foreach ($product_export->products as $detail) {
                    $detail->extra_price = $product_extra_price[$detail->product_id];
                    $detail->allocated_price = $product_allocated_price[$detail->product_id];
                    $detail->save();
                    $sum_amount_allocated += $detail->allocated_price;
                    $qty = $detail->lot->qty;
                    $sum_amount_after_extra += $qty * ($detail->price + $detail->extra_price);
                    $sum_amount += $qty * $detail->price;
                }
                $vat_cost_allocated = $sum_amount_allocated * $vat_percent / 100;
                $sum_amount_allocated_after_vat = $sum_amount_allocated + $vat_cost_allocated;
                $sum_amount_after_extra_vat = $sum_amount_after_extra * $vat_percent / 100;
                $sum_amount_after_extra_after_vat = $sum_amount_after_extra_vat + $sum_amount_after_extra;

                $product_export->vat_percent = $vat_percent;
                $product_export->vat_cost_allocated = $vat_cost_allocated;
                $product_export->sum_amount_allocated = $sum_amount_allocated;
                $product_export->sum_amount_allocated_after_vat = $sum_amount_allocated_after_vat;
                $product_export->sum_amount_after_extra = $sum_amount_after_extra;
                $product_export->sum_amount_after_extra_vat = $sum_amount_after_extra_vat;
                $product_export->sum_amount_after_extra_after_vat = $sum_amount_after_extra_after_vat;
                $product_export->sum_amount = $sum_amount;
                var_dump("PXH: " . $product_export->id);
                var_dump("sum_amount_after_extra: " . $sum_amount_after_extra);
                var_dump("sum_amount_after_extra_after_vat: " . $sum_amount_after_extra_after_vat);
                $product_export->save();
            }
        }
    }
}
