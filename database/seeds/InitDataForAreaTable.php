<?php

use Illuminate\Database\Seeder;

class InitDataForAreaTable extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::table('areas')->truncate();
        $data = [
            [
                'name' => 'Bắc Bộ',
                'code' => 'BB',
                'province_id' => 2,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now(),
            ],
            [
                'name' => 'Trung Bộ',
                'code' => 'TB',
                'province_id' => 3,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now(),
            ],
            [
                'name' => 'Nam Bộ',
                'code' => 'NB',
                'province_id' => 5,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now(),
            ],
        ];

        \Illuminate\Support\Facades\DB::table('areas')->insert($data);
    }
}
