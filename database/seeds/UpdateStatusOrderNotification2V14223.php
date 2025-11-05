<?php

use Illuminate\Database\Seeder;

class UpdateStatusOrderNotification2V14223 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // update luồng cho tài khoản Tùng Ngọc
        \App\Model\Order\OrderNotification2::query()->whereDate('expired_date', '<=', '2023-03-21')
            ->where(['created_by' => 510, 'status' => 2])
            ->update(['status' => 1]);

//        \App\Model\Order\OrderNotification2::query()->where('id', 1701)->update(['status' => 2]);

    }
}
