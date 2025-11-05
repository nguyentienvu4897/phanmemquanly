<?php

use Illuminate\Database\Seeder;

class AddDataWorkTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::table('works')->insert(
            [
                [
                    'code' => 'CLX',
                    'name' => 'Công lái xe',
                    'status' => 1
                ],
                [
                    'code' => 'XXE',
                    'name' => 'Xăng xe',
                    'status' => 1
                ],
                [
                    'code' => 'CPK',
                    'name' => 'Chi phí khác',
                    'status' => 1
                ],
                [
                    'code' => 'VCD',
                    'name' => 'Vé cầu đường',
                    'status' => 1
                ],
                [
                    'code' => 'CTP',
                    'name' => 'Công tác phí',
                    'status' => 1
                ]
            ]

        );


    }
}
