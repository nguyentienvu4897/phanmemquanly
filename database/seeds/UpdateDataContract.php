<?php

use App\Contract;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateDataContract extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Contract::query()->where('status', Contract::CO_HIEU_LUC)->update([
            'commission_customer_remain' => DB::raw('commission_cost + total_extra_cost - vat_extra_cost - (vat_extra_cost_percent * total_extra_cost / 100)')
        ]);
    }
}
