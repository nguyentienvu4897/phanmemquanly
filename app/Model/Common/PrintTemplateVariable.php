<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\Self_;

class PrintTemplateVariable extends Model
{
    public const HOP_DONG_BAN_HANG = 1;
    public const HOP_DONG_NHAP_KHAU = 3;
    public const HOP_DONG_TRONG_NUOC_THEO_HANG = 4;
    public const HOP_DONG_TRONG_NUOC_TU_DO = 5;
    public const HOP_DONG_DICH_VU = 6;

    public const HOP_DONG_NGUYEN_TAC = 7;
    public const BIEN_BAN_GIAO_NHAN_HANG = 12;


    public const GROUP_THONG_TIN_CHUNG = 1;
    public const GROUP_CAC_BEN_LIEN_QUAN = 2;
    public const GROUP_NOI_DUNG_HOP_DONG = 3;
    public const GROUP_PHUONG_THUC_GIAO_HANG = 4;
    public const GROUP_THANH_TOAN = 5;

    public const GROUP = [
        1 => 'THÔNG TIN CHUNG',
        2 => 'THÔNG TIN ĐỐI TÁC',
        3 => 'HÀNG HÓA GIÁ CẢ',
        4 => 'GIAO HÀNG - VẬN CHUYỂN',
        5 => 'THANH TOÁN'
    ];

    public const NCC = 1;
    public const CONG_TY = 2;
    public const KHACH_HANG = 6;

    public const DIA_CHI_GIAO_HANG = 3;
    public const THOI_GIAN_GIAO_HANG = 4;
    public const DIA_CHI_NHAN = 5;


    // HỢP ĐỒNG BÁN HÀNG
    public static function variablesType1() {
        $thong_tin_chung = [
            [
                'name' => 'SO_HOP_DONG',
                'description' => 'số hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 1
            ],
            [
                'name' => 'CHI_TIET_HOP_DONG_HANG_HOA_THIET_BI',
                'description' => 'chi tiết hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 1
            ],
            [
                'name' => 'CHI_TIET_HOP_DONG',
                'description' => 'chi tiết hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 1
            ],
            [
                'name' => 'CHI_TIET_DON_HANG_MAU_1',
                'description' => 'chi tiết hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 1
            ],
            [
                'name' => 'CHI_TIET_DON_HANG_MAU_2',
                'description' => 'chi tiết hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 1
            ],
            [
                'name' => 'CHI_PHI',
                'description' => 'chi phí',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 1
            ],
            [
                'name' => 'GIA_TRI_HOP_DONG_OPTION',
                'description' => 'giá trị hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 1
            ],
        ];

        $khach_hang = [
            [
                'name' => 'KHACH_HANG',
                'description' => 'tên khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'DIA_CHI_KHACH_HANG',
                'description' => 'địa chỉ khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'DIA_CHI_KH',
                'description' => 'địa chỉ khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'DIEN_THOAI_KHACH_HANG',
                'description' => 'điện thoại khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'DIEN_THOAI_KH',
                'description' => 'điện thoại khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'EMAIL_KHACH_HANG',
                'description' => 'email khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'STK_KHACH_HANG',
                'description' => 'số tài khoản khách hàng (gồm ngân hàng, chi nhánh)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'TK_KH',
                'description' => 'số tài khoản khách hàng (không gồm ngân hàng, chi nhánh)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'SO_TK',
                'description' => 'số tài khoản khách hàng (không gồm ngân hàng, chi nhánh)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'TEN_TK_KH',
                'description' => 'tên tài khoản khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'NGAN_HANG_KH',
                'description' => 'tên ngân hàng tài khoản khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'TEN_NH',
                'description' => 'tên ngân hàng tài khoản khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'MST_KHACH_HANG',
                'description' => 'mã số thuế khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'NGUOI_DAI_DIEN_IN_HOA',
                'description' => 'người đại diện (in hoa)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'NGUOI_DAI_DIEN',
                'description' => 'người đại diện',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'NGUOI_LH',
                'description' => 'người đại diện',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'CHUC_VU_NGUOI_DAI_DIEN',
                'description' => 'chức vụ người đại diện',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'SO_CCCD_OPTION',
                'description' => 'số cccd khách hàng(bao gồm ngày cấp, nơi cấp)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'CCCD_KHACH_HANG',
                'description' => 'số cccd khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'NGAY_CAP_CCCD',
                'description' => 'ngày cấp cccd',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'NOI_CAP_CCCD',
                'description' => 'nơi cấp cccd',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'NGUOI_THEO_DOI_BEN_A',
                'description' => 'người theo dõi bên A',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
            [
                'name' => 'CHUC_VU_NGUOI_THEO_DOI_BEN_A',
                'description' => 'chức vụ người theo dõi bên A',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 1
            ],
        ];

        $cong_ty = [
            [
                'name' => 'TEN_CONG_TY_IN_HOA',
                'description' => 'tên công ty (in hoa)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'TEN_CONG_TY',
                'description' => 'tên công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'DIA_CHI_CONG_TY',
                'description' => 'địa chỉ công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'SDT_CONG_TY',
                'description' => 'điện thoại công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'EMAIL_CONG_TY',
                'description' => 'email công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'STK_CONG_TY',
                'description' => 'số tài khoản công ty (gồm ngân hàng, chi nhánh)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'STK_B',
                'description' => 'số tài khoản công ty (gồm ngân hàng, chi nhánh)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'TK_CONG_TY',
                'description' => 'số tài khoản công ty (không gồm ngân hàng, chi nhánh)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'CHU_TK',
                'description' => 'chủ tài khoản',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'NGAN_HANG_CONG_TY',
                'description' => 'tên ngân hàng tài khoản công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'MST_CONG_TY',
                'description' => 'mã số thuế công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'NGUOI_DAI_DIEN_CONG_TY_IN_HOA',
                'description' => 'người đại diện (in hoa)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'NGUOI_DAI_DIEN_CONG_TY',
                'description' => 'người đại diện',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'CHUC_VU_NGUOI_DAI_DIEN_CONG_TY',
                'description' => 'chức vụ người đại diện công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
            [
                'name' => 'NVKD',
                'description' => 'người theo dõi hợp đồng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 1
            ],
        ];

        $giao_hang = [
            [
                'name' => 'DIA_CHI_GIAO_HANG',
                'description' => 'địa chỉ giao hàng',
                'group' => self::GROUP_PHUONG_THUC_GIAO_HANG,
                'type' => self::DIA_CHI_GIAO_HANG,
                'template_type_id' => 1
            ],
        ];

        $thanh_toan = [
            [
                'name' => 'THANH_TOAN',
                'description' => 'chi tiết thanh toán',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 1
            ],
            [
                'name' => 'THANH_TIEN',
                'description' => 'thành tiền',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 1
            ],
            [
                'name' => 'THANH_TIEN_BANG_CHU',
                'description' => 'thành tiền bằng chữ',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 1
            ],
        ];

        $newArray = array_merge($thong_tin_chung, $khach_hang, $cong_ty, $giao_hang, $thanh_toan);

        return $newArray;
    }

    // HỢP ĐỒNG NHẬP KHẨU
    public static function variablesType3() {
        $thong_tin_chung = [
            [
                'name' => 'SO_HOP_DONG',
                'description' => 'số hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'NGAY_HOP_DONG',
                'description' => 'ngày lập hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 3
            ],
        ];

        $ncc = [
            [
                'name' => 'NHA_CUNG_CAP',
                'description' => 'tên nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
            [
                'name' => 'DIA_CHI_NCC',
                'description' => 'địa chỉ nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
            [
                'name' => 'DIEN_THOAI_NCC',
                'description' => 'điện thoại nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
            [
                'name' => 'MAIL_NCC',
                'description' => 'email nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
            [
                'name' => 'DAI_DIEN_NCC',
                'description' => 'đại diện nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
            [
                'name' => 'CHUC_VU_DAI_DIEN_NCC',
                'description' => 'chức vụ đại diện nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
            [
                'name' => 'NGUOI_LIEN_HE_NCC',
                'description' => 'người liên hệ nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
            [
                'name' => 'CHUC_VU_NGUOI_LIEN_HE_NCC',
                'description' => 'chức vụ người liên hệ nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
            [
                'name' => 'SDT_NGUOI_LIEN_HE_NCC',
                'description' => 'số điện thoại người liên hệ nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
            [
                'name' => 'MST_NCC',
                'description' => 'mã số thuế nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
            [
                'name' => 'STK_NCC',
                'description' => 'số tài khoản nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
            [
                'name' => 'NGAN_HANG_NCC',
                'description' => 'ngân hàng nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 3
            ],
        ];

        $cong_ty = [
            [
                'name' => 'TEN_CONG_TY',
                'description' => 'tên công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'DIA_CHI_CONG_TY',
                'description' => 'địa chỉ công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'DIEN_THOAI_CONG_TY',
                'description' => 'điện thoại công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'EMAIL_CONG_TY',
                'description' => 'email công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'NGUOI_KY',
                'description' => 'người ký hợp đồng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'CHUC_VU_NGUOI_KY',
                'description' => 'chức vụ người ký hợp đồng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'NGUOI_MUA_HANG',
                'description' => 'người mua hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'CHUC_VU_NGUOI_MUA_HANG',
                'description' => 'chức vụ người mua hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'DIEN_THOAI_NGUOI_MUA_HANG',
                'description' => 'điện thoại người mua hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'DAI_DIEN_CONG_TY',
                'description' => 'đại diện công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'CHUC_VU_DAI_DIEN_CONG_TY',
                'description' => 'chức vụ đại diện công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'MST_CONG_TY',
                'description' => 'mã số thuế công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'STK_CONG_TY',
                'description' => 'số tài khoản công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
            [
                'name' => 'NGAN_HANG_CONG_TY',
                'description' => 'ngân hàng công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 3
            ],
        ];

        $hang_hoa = [
            [
                'name' => 'CHI_TIET_HOP_DONG',
                'description' => 'chi tiết hợp đồng đầy đủ',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'CHI_TIET_HOP_DONG_THU_GON',
                'description' => 'chi tiết hợp đồng không có cột thương hiệu',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'GIA_TRI_HOP_DONG',
                'description' => 'tổng giá trị hợp đồng',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'BANG_CHU',
                'description' => 'tổng giá trị hợp đồng bằng chữ',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'BANG_CHU_TIENG_ANH',
                'description' => 'tổng giá trị hợp đồng bằng chữ (tiếng Anh)',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'DON_VI_TIEN',
                'description' => 'đơn vị tiền',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'DIEU_KIEN_GIAO_HANG',
                'description' => 'điều kiện giao hàng',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 3
            ],
        ];

        $giao_hang = [
            [
                'name' => 'CANG_DI',
                'description' => 'cảng đi',
                'group' => self::GROUP_PHUONG_THUC_GIAO_HANG,
                'type' => self::DIA_CHI_GIAO_HANG,
                'template_type_id' => 3
            ],
            [
                'name' => 'CANG_DEN',
                'description' => 'cảng đến',
                'group' => self::GROUP_PHUONG_THUC_GIAO_HANG,
                'type' => self::DIA_CHI_GIAO_HANG,
                'template_type_id' => 3
            ],
            [
                'name' => 'THOI_GIAN_GIAO_HANG',
                'description' => 'thời gian giao hàng',
                'group' => self::GROUP_PHUONG_THUC_GIAO_HANG,
                'type' => self::THOI_GIAN_GIAO_HANG,
                'template_type_id' => 3
            ],
            [
                'name' => 'DIA_CHI_NHAN',
                'description' => 'địa chỉ nhận',
                'group' => self::GROUP_PHUONG_THUC_GIAO_HANG,
                'type' => self::DIA_CHI_NHAN,
                'template_type_id' => 3
            ],
        ];

        $thanh_toan = [
            [
                'name' => 'PAYMENT',
                'description' => 'hình thức thanh toán',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'THOI_DIEM_THANH_TOAN',
                'description' => 'thời điểm thanh toán',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'STK_NCC',
                'description' => 'số tài khoản nhà cung cấp',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'NGAN_HANG_NCC',
                'description' => 'ngân hàng nhà cung cấp',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'DIA_CHI_NGAN_HANG_NCC',
                'description' => 'địa chỉ ngân hàng nhà cung cấp',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'SWIFT_CODE',
                'description' => 'Swift Code',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'BIC_CODE',
                'description' => 'BIC Code',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 3
            ],
            [
                'name' => 'IBAN_NUMBER',
                'description' => 'IBAN NUMBER',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 3
            ],
        ];

        $newArray = array_merge($thong_tin_chung, $ncc, $cong_ty, $hang_hoa, $giao_hang, $thanh_toan);

        return $newArray;
    }
    // HỢP ĐỒNG TRONG NƯỚC THEO HÃNG
    public static function variablesType4() {
        $thong_tin_chung = [
            [
                'name' => 'SO_HOP_DONG',
                'description' => 'số hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 4
            ],
            [
                'name' => 'HOP_DONG_GOC',
                'description' => 'hợp đồng gốc',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 4
            ],
        ];

        $ncc = [
            [
                'name' => 'NHA_CUNG_CAP',
                'description' => 'tên nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 4
            ],
            [
                'name' => 'DIA_CHI_NCC',
                'description' => 'địa chỉ nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 4
            ],
            [
                'name' => 'DIEN_THOAI_NCC',
                'description' => 'điện thoại nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 4
            ],
            [
                'name' => 'FAX_NCC',
                'description' => 'fax nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 4
            ],
            [
                'name' => 'DAI_DIEN_NCC',
                'description' => 'đại diện nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 4
            ],
            [
                'name' => 'DAI_DIEN_NCC',
                'description' => 'người đại diện nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 4
            ],
            [
                'name' => 'CHUC_VU_DAI_DIEN_NCC',
                'description' => 'chức vụ đại diện nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 4
            ],
            [
                'name' => 'MST_NCC',
                'description' => 'mã số thuế nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 4
            ],
            [
                'name' => 'STK_NCC',
                'description' => 'số tài khoản nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 4
            ],
            [
                'name' => 'NGAN_HANG_NCC',
                'description' => 'ngân hàng nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 4
            ],
        ];

        $cong_ty = [
            [
                'name' => 'TEN_CONG_TY',
                'description' => 'tên công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 4
            ],
            [
                'name' => 'DIA_CHI_CONG_TY',
                'description' => 'địa chỉ công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 4
            ],
            [
                'name' => 'DIEN_THOAI_CONG_TY',
                'description' => 'điện thoại công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 4
            ],
            [
                'name' => 'DAI_DIEN_CONG_TY',
                'description' => 'người đại diện công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 4
            ],
            [
                'name' => 'CHUC_VU_DAI_DIEN_CONG_TY',
                'description' => 'chức vụ người đại diện công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 4
            ],

            [
                'name' => 'MST_CONG_TY',
                'description' => 'mã số thuế công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 4
            ],
            [
                'name' => 'STK_CONG_TY',
                'description' => 'số tài khoản công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 4
            ],
            [
                'name' => 'NGAN_HANG_CONG_TY',
                'description' => 'ngân hàng công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 4
            ],
        ];

        $hang_hoa = [
            [
                'name' => 'CHI_TIET_HOP_DONG',
                'description' => 'chi tiết hợp đồng',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 4
            ],
            [
                'name' => 'GIA_TRI_HOP_DONG',
                'description' => 'tổng giá trị hợp đồng',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 4
            ],
            [
                'name' => 'BANG_CHU',
                'description' => 'tổng giá trị hợp đồng bằng chữ',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 4
            ],
            [
                'name' => 'BANG_CHU_TIENG_ANH',
                'description' => 'tổng giá trị hợp đồng bằng chữ (tiếng Anh)',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 4
            ],
            [
                'name' => 'DON_VI_TIEN',
                'description' => 'đơn vị tiền',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 4
            ],
        ];

        $giao_hang = [
        ];

        $thanh_toan = [
            [
                'name' => 'PAYMENT',
                'description' => 'hình thức thanh toán',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 4
            ],
            [
                'name' => 'STK_NCC',
                'description' => 'số tài khoản nhà cung cấp',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 4
            ],
            [
                'name' => 'NGAN_HANG_NCC',
                'description' => 'ngân hàng nhà cung cấp',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 4
            ],
        ];

        $newArray = array_merge($thong_tin_chung, $ncc, $cong_ty, $hang_hoa,$giao_hang, $thanh_toan);

        return $newArray;
    }

    // HỢP ĐỒNG TRONG NƯỚC TỰ DO
    public static function variablesType5() {
        $thong_tin_chung = [
            [
                'name' => 'SO_HOP_DONG',
                'description' => 'số hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 5
            ],
            [
                'name' => 'HOP_DONG_GOC',
                'description' => 'hợp đồng gốc',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 5
            ],
        ];

        $ncc = [
            [
                'name' => 'NHA_CUNG_CAP',
                'description' => 'tên nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 5
            ],
            [
                'name' => 'DIA_CHI_NCC',
                'description' => 'địa chỉ nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 5
            ],
            [
                'name' => 'DIEN_THOAI_NCC',
                'description' => 'điện thoại nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 5
            ],
            [
                'name' => 'FAX_NCC',
                'description' => 'fax nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 5
            ],
            [
                'name' => 'DAI_DIEN_NCC',
                'description' => 'đại diện nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 5
            ],
            [
                'name' => 'DAI_DIEN_NCC',
                'description' => 'người đại diện nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 5
            ],
            [
                'name' => 'CHUC_VU_DAI_DIEN_NCC',
                'description' => 'chức vụ đại diện nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 5
            ],
            [
                'name' => 'MST_NCC',
                'description' => 'mã số thuế nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 5
            ],
            [
                'name' => 'STK_NCC',
                'description' => 'số tài khoản nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 5
            ],
            [
                'name' => 'NGAN_HANG_NCC',
                'description' => 'ngân hàng nhà cung cấp',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::NCC,
                'template_type_id' => 5
            ],
        ];

        $cong_ty = [
            [
                'name' => 'TEN_CONG_TY',
                'description' => 'tên công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 5
            ],
            [
                'name' => 'DIA_CHI_CONG_TY',
                'description' => 'địa chỉ công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 5
            ],
            [
                'name' => 'DIEN_THOAI_CONG_TY',
                'description' => 'điện thoại công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 5
            ],
            [
                'name' => 'DAI_DIEN_CONG_TY',
                'description' => 'người đại diện công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 5
            ],
            [
                'name' => 'CHUC_VU_DAI_DIEN_CONG_TY',
                'description' => 'chức vụ người đại diện công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 5
            ],

            [
                'name' => 'MST_CONG_TY',
                'description' => 'mã số thuế công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 5
            ],
            [
                'name' => 'STK_CONG_TY',
                'description' => 'số tài khoản công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 5
            ],
            [
                'name' => 'NGAN_HANG_CONG_TY',
                'description' => 'ngân hàng công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 5
            ],
        ];

        $hang_hoa = [
            [
                'name' => 'CHI_TIET_HOP_DONG',
                'description' => 'chi tiết hợp đồng',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 5
            ],
            [
                'name' => 'GIA_TRI_HOP_DONG',
                'description' => 'tổng giá trị hợp đồng',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 5
            ],
            [
                'name' => 'BANG_CHU',
                'description' => 'tổng giá trị hợp đồng bằng chữ',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 5
            ],
            [
                'name' => 'BANG_CHU_TIENG_ANH',
                'description' => 'tổng giá trị hợp đồng bằng chữ (tiếng Anh)',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 5
            ],
            [
                'name' => 'DON_VI_TIEN',
                'description' => 'đơn vị tiền',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 5
            ],
        ];

        $giao_hang = [
        ];

        $thanh_toan = [
            [
                'name' => 'PAYMENT',
                'description' => 'hình thức thanh toán',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 5
            ],
            [
                'name' => 'STK_NCC',
                'description' => 'số tài khoản nhà cung cấp',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 5
            ],
            [
                'name' => 'NGAN_HANG_NCC',
                'description' => 'ngân hàng nhà cung cấp',
                'group' => self::GROUP_THANH_TOAN,
                'type' => null,
                'template_type_id' => 5
            ],
        ];

        $newArray = array_merge($thong_tin_chung, $ncc, $cong_ty, $hang_hoa,$giao_hang, $thanh_toan);

        return $newArray;
    }

    // HỢP ĐỒNG HÃNG
    public static function variablesType6() {
        $thong_tin_chung = [
            [
                'name' => 'SO_HOP_DONG',
                'description' => 'số hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 6
            ],
            [
                'name' => 'SO_BAO_GIA',
                'description' => 'số báo giá',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 6
            ],
            [
                'name' => 'NGUOI_LAP',
                'description' => 'người lập',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 6
            ],
            [
                'name' => 'SDT_NGUOI_LAP',
                'description' => 'sdt người lập',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 6
            ],
            [
                'name' => 'EMAIL_NGUOI_LAP',
                'description' => 'email người lập',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 6
            ],
            [
                'name' => 'NGUOI_DAI_DIEN_CTY',
                'description' => 'người đại diện công ty',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 6
            ],
            [
                'name' => 'CHUC_VU_NGUOI_DAI_DIEN_CTY',
                'description' => 'chức vụ người đại diện công ty',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 6
            ],
        ];

        $kh = [
            [
                'name' => 'KHACH_HANG',
                'description' => 'tên khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'DON_VI',
                'description' => 'tên đơn vi',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'SDT',
                'description' => 'điện thoại khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'DIA_CHI',
                'description' => 'địa chỉ khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'DIA_CHI_SUA_CHUA',
                'description' => 'địa chỉ sửa chữa',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'NGUOI_DAI_DIEN',
                'description' => 'người đại diện',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'DON_VI',
                'description' => 'tên đơn vị',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'STK_KHACH_HANG',
                'description' => 'số tài khoản khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'TEN_TAI_KHOAN_KHACH_HANG',
                'description' => 'tên tài khoản khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'NGAN_HANG_KHACH_HANG',
                'description' => 'ngân hàng khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'DIA_CHI_NGAN_HANG',
                'description' => 'địa chỉ ngân hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'CHI_NHANH_NGAN_HANG_KHACH_HANG',
                'description' => 'chi nhánh ngân hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'CMND_KHACH_HANG',
                'description' => 'căn cước/cmnd',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],
            [
                'name' => 'MST_KHACH_HANG',
                'description' => 'mã số thuế',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 6
            ],

        ];

        $cong_ty = [

        ];

        $hang_hoa = [
            [
                'name' => 'CHI_TIET',
                'description' => 'chi tiết hợp đồng',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 6
            ],
        ];

        $giao_hang = [
        ];

        $thanh_toan = [
        ];

        $newArray = array_merge($thong_tin_chung, $kh, $cong_ty, $hang_hoa,$giao_hang, $thanh_toan);

        return $newArray;
    }


    // HỢP ĐỒNG NGUYÊN TẮC MUA HÀNG
    public static function variablesType7() {
        $thong_tin_chung = [
            [
                'name' => 'SO_HOP_DONG',
                'description' => 'số hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 7
            ],
            [
                'name' => 'SO_BAO_GIA',
                'description' => 'số báo giá',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 7
            ],
            [
                'name' => 'NGUOI_LAP',
                'description' => 'người lập',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 7
            ],
            [
                'name' => 'SDT_NGUOI_LAP',
                'description' => 'sdt người lập',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 7
            ],
            [
                'name' => 'EMAIL_NGUOI_LAP',
                'description' => 'email người lập',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 7
            ],
            [
                'name' => 'NGUOI_DAI_DIEN_CTY',
                'description' => 'người đại diện công ty',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 7
            ],
            [
                'name' => 'CHUC_VU_NGUOI_DAI_DIEN_CTY',
                'description' => 'chức vụ người đại diện công ty',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 7
            ],
        ];

        $kh = [
            [
                'name' => 'KHACH_HANG',
                'description' => 'tên khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'DON_VI',
                'description' => 'tên đơn vi',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'SDT',
                'description' => 'điện thoại khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'DIA_CHI',
                'description' => 'địa chỉ khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'DIA_CHI_SUA_CHUA',
                'description' => 'địa chỉ sửa chữa',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'NGUOI_DAI_DIEN',
                'description' => 'người đại diện',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'DON_VI',
                'description' => 'tên đơn vị',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'STK_KHACH_HANG',
                'description' => 'số tài khoản khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'TEN_TAI_KHOAN_KHACH_HANG',
                'description' => 'tên tài khoản khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'NGAN_HANG_KHACH_HANG',
                'description' => 'ngân hàng khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'DIA_CHI_NGAN_HANG',
                'description' => 'địa chỉ ngân hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'CHI_NHANH_NGAN_HANG_KHACH_HANG',
                'description' => 'chi nhánh ngân hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'CMND_KHACH_HANG',
                'description' => 'căn cước/cmnd',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],
            [
                'name' => 'MST_KHACH_HANG',
                'description' => 'mã số thuế',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 7
            ],

        ];

        $cong_ty = [

        ];

        $hang_hoa = [
            [
                'name' => 'CHI_TIET',
                'description' => 'chi tiết hợp đồng',
                'group' => self::GROUP_NOI_DUNG_HOP_DONG,
                'type' => null,
                'template_type_id' => 7
            ],
        ];

        $giao_hang = [
        ];

        $thanh_toan = [
        ];

        $newArray = array_merge($thong_tin_chung, $kh, $cong_ty, $hang_hoa,$giao_hang, $thanh_toan);

        return $newArray;
    }

    // Biên bản giao nhận hàng hóa
    public static function variablesType12() {
        $thong_tin_chung = [
            [
                'name' => 'SO_HOP_DONG',
                'description' => 'số hợp đồng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 12
            ],
            [
                'name' => 'CHI_TIET_CO_GIA',
                'description' => 'chi tiết có giá',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 12
            ],
            [
                'name' => 'CHI_TIET_KHONG_CO_GIA',
                'description' => 'chi tiết không có giá',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 12
            ],
            [
                'name' => 'CHI_TIET_CO_GIA_CO_SERIAL',
                'description' => 'chi tiết có giá có serial',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 12
            ],
            [
                'name' => 'CHI_TIET_KHONG_CO_GIA_CO_SERIAL',
                'description' => 'chi tiết không có giá có serial',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 12
            ],
            [
                'name' => 'NGAY',
                'description' => 'ngày',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 12
            ],
            [
                'name' => 'THANG',
                'description' => 'tháng',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 12
            ],
            [
                'name' => 'NAM',
                'description' => 'năm',
                'group' => self::GROUP_THONG_TIN_CHUNG,
                'type' => null,
                'template_type_id' => 12
            ],
        ];

        $khach_hang = [
            [
                'name' => 'KHACH_HANG',
                'description' => 'tên khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 12
            ],
            [
                'name' => 'DIA_CHI',
                'description' => 'địa chỉ khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 12
            ],
            [
                'name' => 'DIEN_THOAI',
                'description' => 'điện thoại khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 12
            ],
            [
                'name' => 'EMAIL',
                'description' => 'email khách hàng',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 12
            ],
            [
                'name' => 'NGUOI_NHAN_IN_HOA',
                'description' => 'người nhận (in hoa)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 12
            ],
            [
                'name' => 'NGUOI_NHAN',
                'description' => 'người nhận',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 12
            ],
            [
                'name' => 'CHUC_VU_NGUOI_NHAN',
                'description' => 'chức vụ người nhận',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 12
            ],
            [
                'name' => 'DIEN_THOAI_NGUOI_NHAN',
                'description' => 'điện thoại người nhận',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::KHACH_HANG,
                'template_type_id' => 12
            ],
        ];

        $cong_ty = [
            [
                'name' => 'CONG_TY_IN_HOA',
                'description' => 'tên công ty (in hoa)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 12
            ],
            [
                'name' => 'CONG_TY',
                'description' => 'tên công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 12
            ],
            [
                'name' => 'DIA_CHI_CONG_TY',
                'description' => 'địa chỉ công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 12
            ],
            [
                'name' => 'DIEN_THOAI_CONG_TY',
                'description' => 'điện thoại công ty',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 12
            ],
            [
                'name' => 'NVKD_IN_HOA',
                'description' => 'nhân viên kinh doanh (in hoa)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 12
            ],
            [
                'name' => 'NVKD',
                'description' => 'nhân viên kinh doanh',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 12
            ],
            [
                'name' => 'SDT_NVKD',
                'description' => 'số điện thoại nhân viên kinh doanh',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 12
            ],
            [
                'name' => 'DAI_DIEN_NGUOI_GIAO_IN_HOA',
                'description' => 'đại diện người giao (in hoa)',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 12
            ],
            [
                'name' => 'DAI_DIEN_NGUOI_GIAO',
                'description' => 'đại diện người giao',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 12
            ],
            [
                'name' => 'SDT_DAI_DIEN_NGUOI_GIAO',
                'description' => 'số điện thoại đại diện người giao',
                'group' => self::GROUP_CAC_BEN_LIEN_QUAN,
                'type' => self::CONG_TY,
                'template_type_id' => 12
            ],
        ];

        $giao_hang = [
            [
                'name' => 'DIA_CHI_GIAO_HANG',
                'description' => 'địa chỉ giao hàng',
                'group' => self::GROUP_PHUONG_THUC_GIAO_HANG,
                'type' => self::DIA_CHI_GIAO_HANG,
                'template_type_id' => 12
            ],
        ];

        $newArray = array_merge($thong_tin_chung, $khach_hang, $cong_ty, $giao_hang);

        return $newArray;
    }
}
