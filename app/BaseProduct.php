<?php

namespace App;

use App\BaseModel;

class BaseProduct extends BaseModel
{
    public CONST PRODUCT_TYPES = [
        'product' => 'Máy móc, thiết bị',
        'tool_and_device' => 'Dụng cụ và thiết bị chuyên dùng',
        'tool' => 'Dụng cụ cầm tay',
        'accessories' => 'Phụ tùng, phụ kiện cho thiết bị',
        'automotive_parts' => 'Phụ tùng ô tô',
        'supplies' => 'Vật tư',
        'tire_making_materials' => 'Vật tư làm lốp',
        'lubricant' => 'Dầu nhờn',
        'cleaning_chemicals' => 'Hóa chất làm sạch',
//        'no_sale' => 'Không bán được',
        'service_product' => 'Hàng hoá làm dịch vụ',
        'weld_materials' => 'Vật tư hàn',
        'product_wait_build' => 'Chờ sửa chữa, lắp ghép',
        'product_tooth_and_accessories' => 'Răng và phụ kiện',
        'product_dental_equipment_and_accessories' => 'Chỉnh nha và phụ kiện',
    ];

    public CONST PRODUCT_CATES = [
        'hang_tieu_chuan' => 'Hàng tiêu chuẩn',
        'hang_nhap_thuong_xuyen' => 'Nhập thường xuyên',
        'hang_nhap_theo_yeu_cau' => 'Nhập theo yêu cầu',
        'hang_du_an_trong_diem' => 'Hàng dự án trọng điểm',
        'hang_nhap_mau' => 'Nhập mẫu',
//        'hang_mua_ngoai' => 'Hàng mua ngoài',
        'hang_bao_hanh' => 'Bảo hành, sửa chữa',
        'hang_ban_not_ton_kho' => 'Hàng tồn kho giảm giá cao thúc đẩy bán',
        'hang_trung_bay_thanh_ly' => 'Hàng trưng bày và cần thanh lý',
//        'hang_thanh_ly' => 'Hàng thanh lý',
//        'hang_khong_ban_duoc' => 'Hàng không bán được',
        'service_product' => 'Hàng hoá làm dịch vụ',
        'san_pham_ngung_kinh_doanh' => 'Sản phẩm ngừng kinh doanh',
        'hang_cho_thue' => 'Hàng cho thuê',

    ];

    public function group() {
        return $this->belongsTo( 'App\Model\Product\Group', 'group_id', 'id' );
    }
//
    public function brand() {
        return $this->belongsTo( 'App\Model\Product\Brand', 'brand_id', 'id' );
    }

    public function manufacture() {
        return $this->belongsTo( 'App\Model\Product\Manufacture', 'manufacture_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function origin() {
        return $this->belongsTo( 'App\Model\Product\Origin', 'origin_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public function getThumbnailAttribute($value) {
        if ($this->avatar) return pathinfo($this->avatar, PATHINFO_DIRNAME)."/".pathinfo($this->avatar, PATHINFO_FILENAME)."-thumbnail.".pathinfo($this->avatar, PATHINFO_EXTENSION);
        return '/images/noimage.png';
    }

    public function getThumbnailPrintAttribute($value) {
        if ($this->avatar) return pathinfo($this->avatar, PATHINFO_DIRNAME)."/".pathinfo($this->avatar, PATHINFO_FILENAME)."-thumbnail.".pathinfo($this->avatar, PATHINFO_EXTENSION);
        return '';
    }

    public static function isRequiredSeri($productId) {
        $product = Product::query()->find($productId);

        return $product->group->must_serial;
    }
}
