<?php

use App\Model\Common\District;
use App\Model\Common\Hamlet;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\Ward;
use Illuminate\Database\Seeder;

class NormalizeWardNamesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Lấy tất cả các ward có tên chứa ký tự kết hợp NFD (dựa trên mã hex chứa "CC")
        $wards = Ward::whereRaw('HEX(name) LIKE "%CC%"')->get();

        foreach ($wards as $ward) {
            $originalName = $ward->name;

            // Chuẩn hóa tên sang NFC
            $normalizedName = \Normalizer::normalize($originalName, \Normalizer::FORM_C);

            // Kiểm tra nếu tên đã được chuẩn hóa khác với tên gốc
            if ($normalizedName !== $originalName) {
                $ward->name = $normalizedName;
                $ward->save();
            }
        }


        // district
        $districts = District::whereRaw('HEX(name) LIKE "%CC%"')->get();

        foreach ($districts as $district) {
            $originalName = $district->name;

            // Chuẩn hóa tên sang NFC
            $normalizedName = \Normalizer::normalize($originalName, \Normalizer::FORM_C);

            // Kiểm tra nếu tên đã được chuẩn hóa khác với tên gốc
            if ($normalizedName !== $originalName) {
                $district->name = $normalizedName;
                $district->save();
            }
        }


        // province
        $provinces = Province::whereRaw('HEX(name) LIKE "%CC%"')->get();

        foreach ($provinces as $province) {
            $originalName = $province->name;

            // Chuẩn hóa tên sang NFC
            $normalizedName = \Normalizer::normalize($originalName, \Normalizer::FORM_C);

            // Kiểm tra nếu tên đã được chuẩn hóa khác với tên gốc
            if ($normalizedName !== $originalName) {
                $province->name = $normalizedName;
                $province->save();
            }
        }


        // nation
        $nations = Nation::whereRaw('HEX(name) LIKE "%CC%"')->get();

        foreach ($nations as $nation) {
            $originalName = $nation->name;

            // Chuẩn hóa tên sang NFC
            $normalizedName = \Normalizer::normalize($originalName, \Normalizer::FORM_C);

            // Kiểm tra nếu tên đã được chuẩn hóa khác với tên gốc
            if ($normalizedName !== $originalName) {
                $nation->name = $normalizedName;
                $nation->save();
            }
        }


        // hamlet
        $hamlets = Hamlet::whereRaw('HEX(name) LIKE "%CC%"')->get();

        foreach ($hamlets as $hamlet) {
            $originalName = $hamlet->name;

            // Chuẩn hóa tên sang NFC
            $normalizedName = \Normalizer::normalize($originalName, \Normalizer::FORM_C);

            // Kiểm tra nếu tên đã được chuẩn hóa khác với tên gốc
            if ($normalizedName !== $originalName) {
                $hamlet->name = $normalizedName;
                $hamlet->save();
            }
        }
    }
}
