<?php

use App\Model\Warehouse\BeginningStock;
use Illuminate\Database\Seeder;

class UpdateCompanyBeginningStock extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BeginningStock::query()->whereNull('company_id')->update(['company_id' => 1]);
    }
}
