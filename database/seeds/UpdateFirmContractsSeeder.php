<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateFirmContractsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Update the 'until_date' column for rows where 'type' is 7
        DB::table('firm_contracts')
            ->where('type', 7)
            ->update(['until_date' => '2024-05-31']);
    }
}
