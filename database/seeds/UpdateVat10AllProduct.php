<?php

use Illuminate\Database\Seeder;

class UpdateVat10AllProduct extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::table('products')->update(['vat_percent' => 10]);
    }
}
