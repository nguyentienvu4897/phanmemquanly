<?php

use Illuminate\Database\Seeder;
use App\Model\Sale\ServiceContract;
use App\Contract;

class AddCustomerToContractSeeder extends Seeder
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
            foreach (Contract::all() as $c) {
				if (count($c->quotations) && $c->quotations[0]) {
					$c->gara_name = $c->quotations[0]->gara_name;
					$c->customer_mobile = $c->quotations[0]->customer_mobile;
					$c->customer_short_name = $c->quotations[0]->customer_short_name;
					$c->customer_fax = $c->quotations[0]->customer_fax;
					$c->save();
				}
			}
			foreach (ServiceContract::all() as $c) {
				if (count($c->quotations) && $c->quotations[0]) {
					$c->gara_name = $c->quotations[0]->gara_name;
					$c->customer_mobile = $c->quotations[0]->customer_mobile;
					$c->customer_short_name = $c->quotations[0]->customer_short_name;
					$c->customer_fax = $c->quotations[0]->customer_fax;
					$c->save();
				}
			}
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
