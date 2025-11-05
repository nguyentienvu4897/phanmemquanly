<?php

use Illuminate\Database\Seeder;
use App\Model\Common\Company;
use App\Model\Common\Department;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        Company::where('id', 1)->delete();
        Department::where('id', 1)->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        Company::create([
            'id' => 1,
            'logo' => '/images/logo/tanphat-logo.png',
            'header' => '/images/maubaogia.png',
            'name' => 'Công ty Cổ phần công nghệ thiết bị Tân Phát',
            'address' => '189 Phan Trọng Tuệ, Thanh Liệt, Thanh Trì, HN',
            'phone' => '02433916161',
            'tax_code' => '0100981927',
            'email' => 'namdangit@gmail.com',
            'job_descriptions' => 'Tân Phát',
            'status' => 1,
        ]);

        // Tạo phòng ban
        Department::create([
            'id' => 1,
            'name' => "admin",
            'code' => "ADMIN",
            'status' => 1,
            'company_id' => 1
        ]);
    }
}
