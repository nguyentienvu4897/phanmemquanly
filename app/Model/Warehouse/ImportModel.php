<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use DB;

class ImportModel extends BaseModel
{
    public CONST MUA_HANG_NUOC_NGOAI = 1;
    public CONST MUA_HANG_TRONG_NUOC = 2; // mua hang ngoai
    public CONST MUON_TRA_LAI = 3;
    public CONST BAN_TRA_LAI = 4;
    public CONST NHAP_DIEU_CHUYEN_CUNG_THU_KHO = 5;
    public CONST NHAP_DIEU_CHUYEN_KHO_NOI_BO = 6;
    public CONST NHAP_DIEU_CHUYEN_KHO_CHI_NHANH = 7;
    public CONST NHAP_GHEP = 8;
    public CONST NHAP_BAN_MUON_TRA_LAI = 9;
    public CONST NHAP_TACH = 10;
    public CONST MUA_HANG_NUOC_NGOAI_MOI = 11; // nhập khẩu
    public CONST MUA_HANG_TRONG_NUOC_MOI = 12;
    public CONST MUA_HANG_TRONG_NUOC_HDNT = 13;
	public CONST NHAP_GUI = 14;
	public CONST MUA_HANG_TRONG_NUOC_TU_DO = 15; // mua hang trong nuoc tự do, hãng
	public CONST NHAP_HANG_ZITEC = 16;
    public CONST KHAC = 99;

    public CONST TU_VAN_CHUYEN = 1;
    public CONST CONG_TY_VAN_CHUYEN = 2;
    public CONST KH_VAN_CHUYEN = 3;

    public CONST CHUA_THANH_TOAN = 1;
    public CONST DA_THANH_TOAN = 2;

    const TYPES = [
        self::MUA_HANG_NUOC_NGOAI =>"Nhập hàng mua nước ngoài",
        self::MUA_HANG_TRONG_NUOC => "Nhập hàng mua ngoài",
        self::MUON_TRA_LAI => "Nhập hàng mượn trả lại",
        self::BAN_TRA_LAI => "Nhập hàng bán trả lại",
        self::NHAP_DIEU_CHUYEN_CUNG_THU_KHO => "Nhập điều chuyển cùng thủ kho",
        self::NHAP_DIEU_CHUYEN_KHO_NOI_BO => "Nhập điều chuyển kho nội bộ",
        self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH => "Nhập điều chuyển kho chi nhánh",
        self::NHAP_BAN_MUON_TRA_LAI => "Nhập hàng bán(khi mượn) trả lại",
        self::MUA_HANG_NUOC_NGOAI_MOI => "Nhập hàng mua nước ngoài (mới)",
        self::MUA_HANG_TRONG_NUOC_MOI => "Nhập hàng mua trong nước",
        self::MUA_HANG_TRONG_NUOC_HDNT => "Nhập hàng mua trong nước (HĐNT)",
        self::MUA_HANG_TRONG_NUOC_TU_DO => "Nhập hàng mua trong nước (TỰ DO + HÃNG)",
        self::NHAP_HANG_ZITEC => "Nhập hàng zitec",
        self::NHAP_TACH => "Nhập tách",
        self::NHAP_GHEP => "Nhập ghép",
		self::NHAP_GUI => "Nhập hàng gửi",
        self::KHAC => "Nhập hàng khác"
    ];

    public static function getHasDeliveryTypes() {
        return [
            self::BAN_TRA_LAI,
            self::NHAP_BAN_MUON_TRA_LAI,
            self::MUA_HANG_TRONG_NUOC_MOI,
            self::MUA_HANG_TRONG_NUOC_HDNT,
            self::MUA_HANG_TRONG_NUOC_TU_DO,
            self::MUA_HANG_TRONG_NUOC,
            self::MUON_TRA_LAI,
            self::KHAC,
        ];
    }

    protected $dates = ['created_at', 'updated_at', 'approved_time'];
}
