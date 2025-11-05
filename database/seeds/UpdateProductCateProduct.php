<?php

use Illuminate\Database\Seeder;

class UpdateProductCateProduct extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $hangMuaNgoai = \App\Product::query()->where('product_cate', 'hang_mua_ngoai')->get();
        foreach ($hangMuaNgoai as $item1) {
            $item1->product_cate = 'hang_nhap_theo_yeu_cau';
            $item1->save();
        }

        $hangThanhLy = \App\Product::query()->where('product_cate', 'hang_thanh_ly')->get();

        foreach ($hangThanhLy as $item2) {
            $item2->product_cate = 'hang_ban_not_ton_kho';
            $item2->save();
        }

        $hangKhongBanDuoc = \App\Product::query()->where('product_cate', 'hang_khong_ban_duoc')->get();

        foreach ($hangKhongBanDuoc as $item3) {
            $item3->product_cate = 'hang_ban_not_ton_kho';
            $item3->save();
        }
    }
}
