<?php

use App\Contract;
use Illuminate\Database\Seeder;

class UpdateAllocatedPriceSeeder extends Seeder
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
            $contracts = Contract::query()
                ->with(['products', 'final_products'])
                ->where('type', '=', Contract::HOP_DONG)
                ->where('created_at', '<', '2022-01-01 00:00:00')
                ->get();

            foreach ($contracts as $contract) {
                var_dump($contract->code);
                if ($contract->cost_after_commission == 0) {
                    continue;
                }
                $rate = $contract->sale_invoice / $contract->cost_after_commission; // giảm giá / thành tiền hàng hóa sau gửi
                $products = $contract->products;
                foreach ($products as $product) {
                    $product->allocated_price = ($product->adjusted_price + $product->extra_price) * (1 - $rate);
                    $product->save();
                }

                $final_products = $contract->final_products;
                foreach ($final_products as $product) {
                    $product->allocated_price = ($product->adjusted_price + $product->extra_price) * (1 - $rate);
                    $product->save();
                }
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
