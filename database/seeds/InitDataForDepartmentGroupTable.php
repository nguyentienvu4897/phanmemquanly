<?php

use Illuminate\Database\Seeder;

class InitDataForDepartmentGroupTable extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::table('department_groups')->truncate();
        $data = [
            [
                'id' => 1,
                'department_id' => 58,
                'company_id' => 1,
                'name' => 'Nghiệp vụ',
                'code' => 'NV',
                'created_by' => 13,
                'updated_by' => 13,
                'status' => 1,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now(),
            ],
            [
                'id' => 2,
                'department_id' => 58,
                'company_id' => 1,
                'name' => 'Kinh doanh',
                'code' => 'KD',
                'created_by' => 13,
                'updated_by' => 13,
                'status' => 1,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now(),
            ],
            [
                'id' => 3,
                'department_id' => 58,
                'company_id' => 1,
                'name' => 'Chi nhánh/Đơn vị thành viên',
                'code' => 'CN',
                'created_by' => 13,
                'updated_by' => 13,
                'status' => 1,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now(),
            ],
        ];

        \Illuminate\Support\Facades\DB::table('department_groups')->insert($data);
    }
}
