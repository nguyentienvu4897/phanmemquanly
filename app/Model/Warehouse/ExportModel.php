<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use DB;

class ExportModel extends BaseModel
{
    public CONST XUAT_HANG_THUONG = 1;
    public CONST XUAT_HANG_KM = 2;
    public CONST XUAT_MUON = 3;
    public CONST XUAT_TRA_NCC = 4;
    public CONST XUAT_DIEU_CHUYEN_CUNG_THU_KHO = 5;
    public CONST XUAT_DIEU_KHO_NOI_BO = 6;
    public CONST XUAT_DIEU_CHUYEN_KHO_CHI_NHANH = 7;
    public CONST XUAT_KM_HOP_DONG_NGUYEN_TAC = 8;
    public CONST XUAT_GHEP = 9;
    public CONST XUAT_TACH = 10;
    public CONST XUAT_BAN_DICH_VU = 11;
	public CONST XUAT_GUI = 12;
    public CONST XUAT_BAN_DU_AN = 13;
    public CONST XUAT_BAN_HD_HANG = 14;
    public CONST XUAT_KM_HD_HANG = 15;
    public CONST XUAT_BAO_HANH = 16;
    public CONST XUAT_BD_SC = 17;
    public CONST XUAT_SAN_XUAT = 18;
    public CONST KHAC = 99;

    public CONST TU_VAN_CHUYEN = 1;
    public CONST CONG_TY_VAN_CHUYEN = 2;
    public CONST KH_VAN_CHUYEN = 3;

    public CONST CHUA_THANH_TOAN = 1;
    public CONST DA_THANH_TOAN = 2;

    public CONST TRANSITION_TYPES = [
        self::TU_VAN_CHUYEN => "Tự vận chuyển",
        self::CONG_TY_VAN_CHUYEN => "Công ty vận chuyển",
        self::KH_VAN_CHUYEN => "Khách hàng vận chuyển",
    ];

    public CONST TYPES = [
        self::XUAT_HANG_THUONG => "Xuất hàng thường",
        self::XUAT_HANG_KM => "Xuất hàng khuyến mại",
        self::XUAT_MUON => "Xuất mượn",
        self::XUAT_TRA_NCC => "Xuất trả nhà cung cấp",
        self::XUAT_DIEU_CHUYEN_CUNG_THU_KHO => "Xuất điều chuyển cùng thủ kho",
        self::XUAT_DIEU_KHO_NOI_BO => "Xuất điều chuyển kho nội bộ",
        self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH => "Xuất điều chuyển kho chi nhánh",
        self::KHAC => "Xuất khác",
        self::XUAT_KM_HOP_DONG_NGUYEN_TAC => "Xuất khuyến mại hợp đồng nguyên tắc",
        self::XUAT_GHEP => "Xuất ghép",
        self::XUAT_TACH => "Xuất tách",
		self::XUAT_GUI => "Xuất hàng gửi",
        self::XUAT_BAN_DICH_VU => "Xuất bán (HĐDV)",
        self::XUAT_BAN_DU_AN => "Xuất bán (HĐDA)",
        self::XUAT_BAN_HD_HANG => "Xuất bán (HĐH)",
        self::XUAT_KM_HD_HANG => "Xuất khuyến mại (HĐ hãng)",
        self::XUAT_BAO_HANH => "Xuất bảo hành",
        self::XUAT_BD_SC => "Xuất bảo dưỡng - sửa chữa",
        self::XUAT_SAN_XUAT => "Xuất sản xuất",
    ];

    public static function getHasDeliveryTypes() {
        return [
            self::XUAT_HANG_THUONG,
            self::XUAT_HANG_KM,
            self::XUAT_MUON,
            self::XUAT_KM_HOP_DONG_NGUYEN_TAC,
            self::XUAT_BAN_DICH_VU,
            self::XUAT_BAN_DU_AN,
            self::KHAC,
            self::XUAT_TRA_NCC,
            // self::XUAT_DIEU_CHUYEN_CUNG_THU_KHO,
            self::XUAT_DIEU_KHO_NOI_BO,
            self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH,
            self::XUAT_BAN_HD_HANG,
            self::XUAT_KM_HD_HANG,
            self::XUAT_BD_SC,
            self::XUAT_GUI,
            self::XUAT_SAN_XUAT,
        ];
    }

    protected $dates = ['created_at', 'updated_at', 'approved_time'];
}
