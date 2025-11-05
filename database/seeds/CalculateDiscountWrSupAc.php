<?php

use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrSupportAccounting\WrSupportAccounting;
use Illuminate\Database\Seeder;

class CalculateDiscountWrSupAc extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $contracts = WrServiceContract::query()->with(['support_accounting'])
        ->where('status', WrServiceContract::CO_HIEU_LUC)->get();
        foreach ($contracts as $contract) {
            $discount = $this->getDiscount($contract);
            $wr_support_accounting = $contract->support_accounting;
            if ($wr_support_accounting) {
                $wr_support_accounting->discount_repair_total = $discount['repair']['total'];
                $wr_support_accounting->discount_repair_work = $discount['repair']['work'];
                $wr_support_accounting->discount_repair_service = $discount['repair']['service'];
                $wr_support_accounting->discount_repair_product = $discount['repair']['product'];
                $wr_support_accounting->save();
            }

        }
    }

    /**
     * @return array
     */
    public function getDiscount($contract): array
    {
        $repair_work = 0;
        $repair_service = 0;
        $repair_product = 0;
        foreach ($contract->product_repairs as $product_repair) {
            $repair_work += $product_repair->amount_discount;
            foreach ($product_repair->services as $service) {
                $repair_service += $service->amount_discount;
            }

            foreach ($product_repair->items as $item) {
                $repair_product += $item->amount_discount;
            }
        }

        foreach ($contract->extend_products as $extend_product) {
            foreach ($extend_product->services as $service) {
                $repair_work += $service->amount_discount;
                foreach ($service->products as $item) {
                    $repair_product += $item->amount_discount;
                }
            }

        }

        $other_cost = 0;
        $delivery_cost = 0;
        foreach ($contract->costs as $cost) {
            if ($cost->cost_id != 5) {
                $other_cost += $cost->discount_value_repair;
            } else {
                $delivery_cost += $cost->discount_value_repair;
            }
        }


        return [
            'total' => $repair_work + $repair_service + $repair_product,
            'repair' => [
                'total' => $repair_work + $repair_service + $repair_product,
                'work' => $repair_work,
                'service' => $repair_service,
                'product' => $repair_product,
            ],
            'product' => 0,
            'other_cost' => $other_cost,
            'delivery_cost' => $delivery_cost,
        ];
    }


}
