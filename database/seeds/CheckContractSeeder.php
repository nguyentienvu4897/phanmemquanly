<?php

use Illuminate\Database\Seeder;
use App\Contract;
use App\Product;

class CheckContractSeeder extends Seeder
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
            $contract_products = [];
            $cs = [];
            $contracts = Contract::where('created_at', '>=', '2020-08-31')->where('status', '!=', 3)->get();
            foreach($contracts as $c) {
                foreach($c->products as $p) {
                    if ($p->sale_max_percent != Product::getPriceByUnitAndType($p->product_id, $p->unit_id, $c->price_type)->sale_max_percent) {
                        array_push($cs, $c->id);
                        array_push($contract_products, $p);
                    }
                }
            }
            dd($cs, $contract_products);
            foreach($contract_products as $p) {
                $p->sale_max_percent = Product::getPriceByUnitAndType($p->product_id, $p->unit_id, $c->price_type)->sale_max_percent;
                $p->save();
            }
            foreach(array_unique($cs) as $c) {
                $contract = Contract::find($c);
                if ($contract->status == 6) {
                    $contract->department_commission = $contract->department_commission_percent / 100 * $contract->remain_commission;
                    $contract->part_commission = $contract->part_commission_percent / 100 * $contract->remain_commission;
                    $contract->employee_commission = $contract->remain_commission - $contract->department_commission - $contract->part_commission;
                    $contract->company_gained = $contract->calculated_company_gained;
                    $contract->net_price = $contract->calculated_net_price;
                    $contract->progressive_revenue_amount = $contract->progressive_revenue_percent * $contract->net_price / 100;
                    $contract->gross_profit = $contract->company_gained - $contract->net_price - $contract->employee_commission - $contract->commission_cost - $contract->market_development_cost - $contract->delivery_cost;
                    $contract->save();
                }
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
