<?php

use Illuminate\Database\Seeder;
use App\Model\Product\PriceType;

class PriceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::table('price_types')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        PriceType::create(['id' => 1, 'name' => 'Bán lẻ']);
        PriceType::create(['id' => 2, 'name' => 'Đại lý cấp 1']);
        PriceType::create(['id' => 3, 'name' => 'Đại lý cấp 2']);
        PriceType::create(['id' => 4, 'name' => 'Đại lý cấp 3']);
        PriceType::create(['id' => 5, 'name' => 'Giá bán theo lô']);

    }
}
