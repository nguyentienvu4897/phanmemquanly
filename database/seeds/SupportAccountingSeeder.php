<?php

use App\Contract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SupportAccounting;
use Illuminate\Database\Seeder;

class SupportAccountingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SupportAccounting::query()
            ->whereNotIn('contractable_type', [Contract::class, ServiceContract::class, ProjectContract::class])
            ->update(['contractable_type' => Contract::class]);
    }
}
