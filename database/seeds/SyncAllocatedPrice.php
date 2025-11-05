<?php

use App\Contract;
use App\Model\Sale\ContractProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SyncAllocatedPrice extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ContractProduct::query()->whereNull('allocated_price')->whereHas('contract', function ($sql) {
            $sql->where('type', Contract::HOP_DONG_NGUYEN_TAC);
        })->update(['allocated_price' => DB::raw('adjusted_price')]);
    }
}
