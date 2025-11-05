<?php

use App\Model\Common\DueConfigs;
use Illuminate\Database\Seeder;

class DueConfigsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::table('due_configs')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        // Hàng mượn quá hạn
        DueConfigs::create(['id' => 1, 'name' => 'Lập báo giá', 'display_name' => 'Lập báo giá', 'group' => 'Hàng mượn quá hạn']);
        DueConfigs::create(['id' => 2, 'name' => 'Lập hợp đồng', 'display_name' => 'Lập hợp đồng', 'group' => 'Hàng mượn quá hạn']);
        DueConfigs::create(['id' => 3, 'name' => 'Lập yêu cầu xuất hàng', 'display_name' => 'Lập yêu cầu xuất hàng', 'group' => 'Hàng mượn quá hạn']);
        DueConfigs::create(['id' => 4, 'name' => 'Lập yêu cầu nhập hàng', 'display_name' => 'Lập yêu cầu nhập hàng', 'group' => 'Hàng mượn quá hạn']);
        DueConfigs::create(['id' => 5, 'name' => 'Sửa hàng hóa', 'display_name' => 'Sửa hàng hóa', 'group' => 'Hàng mượn quá hạn']);
        DueConfigs::create(['id' => 6, 'name' => 'Duyệt hàng tạm', 'display_name' => 'Duyệt hàng tạm', 'group' => 'Hàng mượn quá hạn']);

        // Hàng giữ quá hạn
        DueConfigs::create(['id' => 7, 'name' => 'Lập báo giá', 'display_name' => 'Lập báo giá', 'group' => 'Hàng giữ quá hạn']);
        DueConfigs::create(['id' => 8, 'name' => 'Lập hợp đồng', 'display_name' => 'Lập hợp đồng', 'group' => 'Hàng giữ quá hạn']);
        DueConfigs::create(['id' => 9, 'name' => 'Lập yêu cầu xuất hàng', 'display_name' => 'Lập yêu cầu xuất hàng', 'group' => 'Hàng giữ quá hạn']);
        DueConfigs::create(['id' => 10, 'name' => 'Lập yêu cầu nhập hàng', 'display_name' => 'Lập yêu cầu nhập hàng', 'group' => 'Hàng giữ quá hạn']);
        DueConfigs::create(['id' => 11, 'name' => 'Sửa hàng hóa', 'display_name' => 'Sửa hàng hóa', 'group' => 'Hàng giữ quá hạn']);
        DueConfigs::create(['id' => 12, 'name' => 'Duyệt hàng tạm', 'display_name' => 'Duyệt hàng tạm', 'group' => 'Hàng giữ quá hạn']);

        // Hàng nhập thẳng quá hạn
        DueConfigs::create(['id' => 13, 'name' => 'Lập báo giá', 'display_name' => 'Lập báo giá', 'group' => 'Hàng nhập thẳng quá hạn']);
        DueConfigs::create(['id' => 14, 'name' => 'Lập hợp đồng', 'display_name' => 'Lập hợp đồng', 'group' => 'Hàng nhập thẳng quá hạn']);
        DueConfigs::create(['id' => 15, 'name' => 'Lập yêu cầu xuất hàng', 'display_name' => 'Lập yêu cầu xuất hàng', 'group' => 'Hàng nhập thẳng quá hạn']);
        DueConfigs::create(['id' => 16, 'name' => 'Lập yêu cầu nhập hàng', 'display_name' => 'Lập yêu cầu nhập hàng', 'group' => 'Hàng nhập thẳng quá hạn']);
        DueConfigs::create(['id' => 17, 'name' => 'Lập yêu cầu xuất giữ', 'display_name' => 'Lập yêu cầu xuất giữ', 'group' => 'Hàng nhập thẳng quá hạn']);
        DueConfigs::create(['id' => 18, 'name' => 'Gia hạn hàng giữ', 'display_name' => 'Gia hạn hàng giữ', 'group' => 'Hàng nhập thẳng quá hạn']);
        DueConfigs::create(['id' => 19, 'name' => 'Điều chuyển hàng giữ', 'display_name' => 'Điều chuyển hàng giữ', 'group' => 'Hàng nhập thẳng quá hạn']);
        DueConfigs::create(['id' => 20, 'name' => 'Sửa hàng hóa', 'display_name' => 'Sửa hàng hóa', 'group' => 'Hàng nhập thẳng quá hạn']);
        DueConfigs::create(['id' => 21, 'name' => 'Duyệt hàng tạm', 'display_name' => 'Duyệt hàng tạm', 'group' => 'Hàng nhập thẳng quá hạn']);

        // Thêm hàng mượn quá hạn
        DueConfigs::create(['id' => 22, 'name' => 'Lập yêu cầu xuất giữ', 'display_name' => 'Lập yêu cầu xuất giữ', 'group' => 'Hàng mượn quá hạn']);
        DueConfigs::create(['id' => 23, 'name' => 'Gia hạn hàng giữ', 'display_name' => 'Gia hạn hàng giữ', 'group' => 'Hàng mượn quá hạn']);
        DueConfigs::create(['id' => 24, 'name' => 'Điều chuyển hàng giữ', 'display_name' => 'Điều chuyển hàng giữ', 'group' => 'Hàng mượn quá hạn']);

        // Thêm hàng giữ quá hạn
        DueConfigs::create(['id' => 25, 'name' => 'Lập yêu cầu xuất giữ', 'display_name' => 'Lập yêu cầu xuất giữ', 'group' => 'Hàng giữ quá hạn']);
    }
}
