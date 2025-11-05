<?php

namespace App\Model\ProductInfo;


use App\BaseModel;
use App\Model\ProductI\Unit2;
use App\ProductInfo;

class BaseProduct extends BaseModel
{
    public CONST PRODUCT_TYPES = [
        'product' => 'Thiết bị',
        'tool' => 'Dụng cụ',
        'accessories' => 'Phụ tùng, phụ kiện',
        'automotive_parts' => 'Phụ tùng ô tô',
        'supplies' => 'Vật tư',
        'tire_making_materials' => 'Vật tư làm lốp',
        'lubricant' => 'Dầu nhờn',
        'cleaning_chemicals' => 'Hóa chất làm sạch',
//        'no_sale' => 'Không bán được',
        'service_product' => 'Hàng hoá làm dịch vụ'
    ];

    public CONST PRODUCT_CATES = [
        'hang_nhap_thuong_xuyen' => 'Hàng nhập thường xuyên',
        'hang_nhap_theo_yeu_cau' => 'Hàng nhập theo yêu cầu',
        'hang_nhap_mau' => 'Hàng nhập mẫu',
        'hang_mua_ngoai' => 'Hàng mua ngoài',
        'hang_bao_hanh' => 'Hàng bảo hành, sửa chữa',
        'hang_thanh_ly' => 'Hàng thanh lý',
        'hang_khong_ban_duoc' => 'Hàng không bán được',
        'service_product' => 'Hàng hoá làm dịch vụ',
        'hang_ban_not_ton_kho' => 'Hàng tồn kho giảm giá cao thúc đẩy bán',
        'hang_trung_bay_thanh_ly' => 'Hàng trưng bày và cần thanh lý',
        'san_pham_ngung_kinh_doanh' => 'Sản phẩm ngừng kinh doanh',
        'hang_cho_thue' => 'Hàng cho thuê',
    ];

    public function group() {
        return $this->belongsTo( PIGroup::class, 'group_id', 'id' );
    }
//
    public function brand() {
        return $this->belongsTo( PIBrand::class, 'brand_id', 'id' );
    }

    public function manufacture() {
        return $this->belongsTo( PIManufacture::class, 'manufacture_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( PIUnit::class, 'unit_id', 'id' );
    }

    public function origin() {
        return $this->belongsTo( PIOrigin::class, 'origin_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( PIModel::class, 'model_id', 'id' );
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
