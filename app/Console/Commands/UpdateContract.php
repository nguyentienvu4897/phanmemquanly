<?php

namespace App\Console\Commands;

use App\Contract;
use App\Model\Sale\ContractProduct;
use Illuminate\Console\Command;

class UpdateContract extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:contract {id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update contract by ID';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $id = $this->argument('id');
        if ($id) {
            $contract = Contract::query()->find($id);
            if ($contract) {
                $cost_after_commission = 0;
                $products = $contract->products;
                foreach ($products as $product) {
                    $cost_after_commission += ($product->total_amount + $product->extra_cost);
                }
                $contract->cost_after_commission = $cost_after_commission;
                $contract->save();
                $rate = $contract->sale_invoice / $contract->cost_after_commission;
                foreach ($products as $product) {
                    if (!$product->extra_price && $product->extr_cost) {
                        $product->extra_price = $product->extra_cost / $product->quantity;
                    }
                    $product->allocated_price = ($product->adjusted_price + $product->extra_price) * (1 - $rate);
                    $product->save();

                    ContractProduct::query()
                        ->where([
                            'contract_id' => $contract->id,
                            'product_id' => $product->product_id,
                        ])
                        ->update([
                            'extra_price' => $product->extra_price,
                            'allocated_price' => $product->allocated_price,
                        ]);
                }
            }
        }
    }
}
