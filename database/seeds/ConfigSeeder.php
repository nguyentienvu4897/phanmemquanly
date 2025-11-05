<?php

use Illuminate\Database\Seeder;
use App\Model\Common\Config;

class ConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::table('configs')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        Config::create([
            'id' => 1,
            'logo' => '/images/logo/tanphat-logo.png',
            'title' => 'Tân Phát',
            'description' => 'Tân Phát',
            'customer_register_expiry' => 30,
            'quotation_footer' => '<strong><u>Ghi ch&uacute;:</u></strong><br /> - Chưa bao gồm vận chuyển v&agrave; thuế VAT 10%<br /> <strong><u>Thanh to&aacute;n:</u></strong><br /> - Lần 1: Đặt cọc 30%  tổng gi&aacute; trị hợp đồng ngay khi k&yacute; kết hợp đồng kinh tế<br /> - Lần 2: Thanh to&aacute;n 70% gi&aacute; trị hợp đồng c&ograve;n lại trước khi giao h&agrave;ng<br /> - Thanh to&aacute;n bằng tiền mặt, sec hoặc chuyển khoản qua ng&acirc;n h&agrave;ng'
        ]);
    }
}
