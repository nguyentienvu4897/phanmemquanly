<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CreateDataWork extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('works')->truncate();
        $data = [
            [
                'code' => 'CPTT',
                'name' => 'Hoa hồng khách hàng'
            ],
            [
                'code' => 'DCTG',
                'name' => 'Doanh số vượt trội'
            ],
            [
                'code' => 'CLNVKD',
                'name' => 'Chênh lệch NVKD'
            ],
            [
                'code' => 'TNST',
                'name' => 'Hoa hồng nhân viên theo tháng'
            ],
            [
                'code' => 'TNSQ',
                'name' => 'Hoa hồng nhân viên theo quý'
            ],
            [
                'code' => 'RRP',
                'name' => 'Rủi ro theo phòng'
            ],
            [
                'code' => 'PVPHD',
                'name' => 'Phạt vi phạm hợp đồng'
            ],
            [
                'code' => 'CPBH',
                'name' => 'Chi phí bán hàng'
            ],
            [
                'code' => 'HHTQ',
                'name' => 'Hoa hồng thưởng quý'
            ],
            [
                'code' => 'TVC',
                'name' => 'Tiền vận chuyển'
            ],
            [
                'code' => 'CPTTKD',
                'name' => 'Thưởng NVKD cho kinh doanh'
            ],
            [
                'code' => 'TTHHD',
                'name' => 'Thưởng thực hiện hợp đồng'
            ],
            [
                'code' => 'TNST',
                'name' => 'Thưởng năng suất tháng'
            ],
            [
                'code' => 'TNSQ',
                'name' => 'Thưởng năng suất quý'
            ],
            [
                'code' => 'DTHH',
                'name' => 'Doanh thu hàng hóa'
            ],
            [
                'code' => 'GGHH',
                'name' => 'Giảm giá hàng hóa'
            ],
            [
                'code' => 'HBTL',
                'name' => 'Hàng bán trả lại'
            ],
            [
                'code' => 'DTDV',
                'name' => 'Doanh thu dịch vu'
            ],
            [
                'code' => 'GGDV',
                'name' => 'Giảm giá dịch vụ'
            ]
        ];

        DB::table('works')->insert($data);
    }
}
