<?php

use App\Model\Common\Nation;
use Illuminate\Database\Seeder;
use App\Model\Common\Province;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // tạo Nation
        Nation::create([
            'name' => 'Việt Nam',
            'status' => 1
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::table('provinces')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        Province::create(['id' => 1, 'name' => 'Hồ Chí Minh', 'nation_id' => 1, 'license_plate' => 50]);
        Province::create(['id' => 2, 'name' => 'Hà Nội', 'nation_id' => 1, 'license_plate' => 29]);
        Province::create(['id' => 3, 'name' => 'Đà Nẵng', 'nation_id' => 1, 'license_plate' => 43]);
        Province::create(['id' => 4, 'name' => 'Bình Dương', 'nation_id' => 1, 'license_plate' => 61]);
        Province::create(['id' => 5, 'name' => 'Đồng Nai', 'nation_id' => 1, 'license_plate' => 39]);
        Province::create(['id' => 6, 'name' => 'Khánh Hòa', 'nation_id' => 1, 'license_plate' => 79]);
        Province::create(['id' => 7, 'name' => 'Hải Phòng', 'nation_id' => 1, 'license_plate' => 15]);
        Province::create(['id' => 8, 'name' => 'Long An', 'nation_id' => 1, 'license_plate' => 62]);
        Province::create(['id' => 9, 'name' => 'Quảng Nam', 'nation_id' => 1, 'license_plate' => 92]);
        Province::create(['id' => 10, 'name' => 'Bà Rịa Vũng Tàu', 'nation_id' => 1, 'license_plate' => 72]);
        Province::create(['id' => 11, 'name' => 'Đắk Lắk', 'nation_id' => 1, 'license_plate' => 47]);
        Province::create(['id' => 12, 'name' => 'Cần Thơ', 'nation_id' => 1, 'license_plate' => 65]);
        Province::create(['id' => 13, 'name' => 'Bình Thuận  ', 'nation_id' => 1, 'license_plate' => 86]);
        Province::create(['id' => 14, 'name' => 'Lâm Đồng', 'nation_id' => 1, 'license_plate' => 49]);
        Province::create(['id' => 15, 'name' => 'Thừa Thiên Huế', 'nation_id' => 1, 'license_plate' => 75]);
        Province::create(['id' => 16, 'name' => 'Kiên Giang', 'nation_id' => 1, 'license_plate' => 68]);
        Province::create(['id' => 17, 'name' => 'Bắc Ninh', 'nation_id' => 1, 'license_plate' => 99]);
        Province::create(['id' => 18, 'name' => 'Quảng Ninh', 'nation_id' => 1, 'license_plate' => 14]);
        Province::create(['id' => 19, 'name' => 'Thanh Hóa', 'nation_id' => 1, 'license_plate' => 36]);
        Province::create(['id' => 20, 'name' => 'Nghệ An', 'nation_id' => 1, 'license_plate' => 37]);
        Province::create(['id' => 21, 'name' => 'Hải Dương', 'nation_id' => 1, 'license_plate' => 34]);
        Province::create(['id' => 22, 'name' => 'Gia Lai', 'nation_id' => 1, 'license_plate' => 81]);
        Province::create(['id' => 23, 'name' => 'Bình Phước', 'nation_id' => 1, 'license_plate' => 93]);
        Province::create(['id' => 24, 'name' => 'Hưng Yên', 'nation_id' => 1, 'license_plate' => 89]);
        Province::create(['id' => 25, 'name' => 'Bình Định', 'nation_id' => 1, 'license_plate' => 77]);
        Province::create(['id' => 26, 'name' => 'Tiền Giang', 'nation_id' => 1, 'license_plate' => 63]);
        Province::create(['id' => 27, 'name' => 'Thái Bình', 'nation_id' => 1, 'license_plate' => 17]);
        Province::create(['id' => 28, 'name' => 'Bắc Giang', 'nation_id' => 1, 'license_plate' => 13]);
        Province::create(['id' => 29, 'name' => 'Hòa Bình', 'nation_id' => 1, 'license_plate' => 28]);
        Province::create(['id' => 30, 'name' => 'An Giang', 'nation_id' => 1, 'license_plate' => 67]);
        Province::create(['id' => 31, 'name' => 'Vĩnh Phúc', 'nation_id' => 1, 'license_plate' => 88]);
        Province::create(['id' => 32, 'name' => 'Tây Ninh', 'nation_id' => 1, 'license_plate' => 70]);
        Province::create(['id' => 33, 'name' => 'Thái Nguyên', 'nation_id' => 1, 'license_plate' => 20]);
        Province::create(['id' => 34, 'name' => 'Lào Cai', 'nation_id' => 1, 'license_plate' => 24]);
        Province::create(['id' => 35, 'name' => 'Nam Định', 'nation_id' => 1, 'license_plate' => 18]);
        Province::create(['id' => 36, 'name' => 'Quảng Ngãi', 'nation_id' => 1, 'license_plate' => 76]);
        Province::create(['id' => 37, 'name' => 'Bến Tre', 'nation_id' => 1, 'license_plate' => 71]);
        Province::create(['id' => 38, 'name' => 'Đắk Nông', 'nation_id' => 1, 'license_plate' => 48]);
        Province::create(['id' => 39, 'name' => 'Cà Mau', 'nation_id' => 1, 'license_plate' => 69]);
        Province::create(['id' => 40, 'name' => 'Vĩnh Long', 'nation_id' => 1, 'license_plate' => 64]);
        Province::create(['id' => 41, 'name' => 'Ninh Bình', 'nation_id' => 1, 'license_plate' => 35]);
        Province::create(['id' => 42, 'name' => 'Phú Thọ', 'nation_id' => 1, 'license_plate' => 19]);
        Province::create(['id' => 43, 'name' => 'Ninh Thuận', 'nation_id' => 1, 'license_plate' => 85]);
        Province::create(['id' => 44, 'name' => 'Phú Yên', 'nation_id' => 1, 'license_plate' => 78]);
        Province::create(['id' => 45, 'name' => 'Hà Nam', 'nation_id' => 1, 'license_plate' => 90]);
        Province::create(['id' => 46, 'name' => 'Hà Tĩnh', 'nation_id' => 1, 'license_plate' => 38]);
        Province::create(['id' => 47, 'name' => 'Đồng Tháp', 'nation_id' => 1, 'license_plate' => 66]);
        Province::create(['id' => 48, 'name' => 'Sóc Trăng', 'nation_id' => 1, 'license_plate' => 83]);
        Province::create(['id' => 49, 'name' => 'Kon Tum', 'nation_id' => 1, 'license_plate' => 82]);
        Province::create(['id' => 50, 'name' => 'Quảng Bình', 'nation_id' => 1, 'license_plate' => 73]);
        Province::create(['id' => 51, 'name' => 'Quảng Trị', 'nation_id' => 1, 'license_plate' => 74]);
        Province::create(['id' => 52, 'name' => 'Trà Vinh', 'nation_id' => 1, 'license_plate' => 84]);
        Province::create(['id' => 53, 'name' => 'Hậu Giang', 'nation_id' => 1, 'license_plate' => 95]);
        Province::create(['id' => 54, 'name' => 'Sơn La', 'nation_id' => 1, 'license_plate' => 26]);
        Province::create(['id' => 55, 'name' => 'Bạc Liêu', 'nation_id' => 1, 'license_plate' => 94]);
        Province::create(['id' => 56, 'name' => 'Yên Bái', 'nation_id' => 1, 'license_plate' => 21]);
        Province::create(['id' => 57, 'name' => 'Tuyên Quang', 'nation_id' => 1, 'license_plate' => 22]);
        Province::create(['id' => 58, 'name' => 'Điện Biên', 'nation_id' => 1, 'license_plate' => 27]);
        Province::create(['id' => 59, 'name' => 'Lai Châu', 'nation_id' => 1, 'license_plate' => 25]);
        Province::create(['id' => 60, 'name' => 'Lạng Sơn', 'nation_id' => 1, 'license_plate' => 12]);
        Province::create(['id' => 61, 'name' => 'Hà Giang', 'nation_id' => 1, 'license_plate' => 23]);
        Province::create(['id' => 62, 'name' => 'Bắc Kạn', 'nation_id' => 1, 'license_plate' => 97]);
        Province::create(['id' => 63, 'name' => 'Cao Bằng', 'nation_id' => 1, 'license_plate' => 11]);
    }
}
