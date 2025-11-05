<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;

class ReportTemplate extends BaseModel
{
    public const BAO_GIA_THIET_BI = 2;
    public const HOP_DONG_TO_CHUC = 3;
    public const HOP_DONG_CA_NHAN = 4;
    public const PHU_LUC_BAO_GIA = 5;
    public const HOP_DONG_TO_CHUC_DON_GIAN = 6;
    public const HOP_DONG_CA_NHAN_DON_GIAN = 7;
    public const HOP_DONG_HANG = 8;
    public const DE_NGHI_THANH_TOAN = 9;
    public const PHU_LUC_TSKT = 10;
    public const PHU_LUC_KM = 11;
    public const PHU_LUC_HH = 12;
    public const YEU_CAU_XUAT_HANG = 13;
    public const DE_NGHI_XUAT_KHO = 14;
    public const HACH_TOAN = 15;
    public const YEU_CAU_XUAT_GIU = 16;
    public const DE_NGHI_XUAT_GIU = 17;
    public const DON_HANG = 18;
    public const HOP_DONG_MUA_TIENG_VIET = 19;
    public const HOP_DONG_MUA_TIENG_ANH = 20;
    public const YCBG_NCC_EN = 21;
    public const YCBG_NCC_VI = 22;
    public const PLBS_MUA_HANG_VI = 23;
    public const PLBS_MUA_HANG_EN = 24;
    public const PLHD_MUA_HANG_VI = 25;
    public const PLHD_MUA_HANG_EN = 26;
    public const DE_XUAT_DAT_HANG = 27;
    public const HOP_DONG_MUA_TRONG_NUOC = 28;
    public const PHU_LUC_MUA_TRONG_NUOC = 29;
    public const PHIEU_XEP_HANG = 30;
    public const BAO_GIA_VAT_TU = 31;
    public const HDNT_HANG_HOA = 32;
    public const HDNT_DAU_MO = 33;
    public const HDNT_DAI_LY = 34;
    public const PLHDNT_HANG_HOA = 35;
    public const PLHDNT_DAU_MO = 36;
    public const PLHDNT_DAI_LY = 37;
    public const HOP_DONG_DAU = 38;
    public const HOP_DONG_MUA_JX = 39;
    public const HOP_DONG_MUA_CALTEX = 40;
    public const YCDH_TRONG_NUOC = 41;
    public const PHIEU_LAY_HANG = 42;
    public const PHIEU_XUAT_KHO = 43;
    public const YEU_CAU_NHAP_HANG = 44;
    public const DE_NGHI_NHAP_KHO = 45;
    public const PHIEU_NHAP_KHO = 46;
    public const PHIEU_NHAP_HANG = 47;
    public const PHIEU_XUAT_HANG = 48;
    public const YEU_CAU_XUAT_BAN_HANG_MUON = 49;
    public const KIEM_KE_KHO = 50;
    public const KIEM_KE_KHO_THEO_VI_TRI = 51;
    public const CHUONG_TRINH_KHUYEN_MAI = 52;
    public const CHUONG_TRINH_KHUYEN_MAI_COMBO = 53;
    public const DU_KIEN_ĐCVT = 54;
    public const LENH_DIEU_DONG = 55;
    public const BC_VAN_CHUYEN_THEO_HOP_DONG = 56;
    public const BC_VAN_CHUYEN_THEO_NCC = 57;
    public const BC_VAN_CHUYEN_THEO_NV = 58;
    public const PHIEU_XUAT_KHO_DI_DUONG = 59;
    public const HDNT_MUA_HANG_THIEN_MA = 60;
    public const HDNT_MUA_HANG_DO_LUONG = 61;
    public const HDNT_MUA_HANG_VAT_LIEU_HAN = 62;
    public const HOP_DONG_DICH_VU = 63;
    public const BAO_GIA_DICH_VU = 64;
    public const PL_HDNT_MUA_HANG = 65;
    public const BAO_CAO_HANG_TON_LAU = 66;
    public const DNTT_CPVC = 67;
    public const HOP_DONG_THANH_LY_TO_CHUC = 68;
    public const HOP_DONG_THANH_LY_CA_NHAN = 69;
    public const HOP_DONG_THANH_LY_TO_CHUC_DON_GIAN = 70;
    public const HOP_DONG_THANH_LY_CA_NHAN_DON_GIAN = 71;
    public const DNTT_CPVC_LAI_XE = 72;
    public const DNTT_CPVC_NHAN_VIEN = 73;
    public const DNTT_CPVC_KHAC = 74;
    public const DNTT_CPVC_LAI_XE_KHAC = 75;
    public const YCDH_TRONG_NUOC_MOI = 76;
    public const YCDH_NHAP_KHAU = 77;
    public const HOP_DONG_VAN_CHUYEN = 78;
    public const PHU_LUC_HOP_DONG_VAN_CHUYEN = 79;
    public const BPBG_NTTB = 80;
    public const YEU_CAU_LAP_DAT = 81;
    public const HOP_DONG_MUA_TRONG_NUOC_MOI = 82;
    public const YEU_CAU_BG_CALTEXT = 83;
    public const YEU_CAU_BG_JX = 84;
    public const BIEN_BAN_SUA_CHUA_BAO_HANH = 85;
    public const HDNT_DAI_LY_THIET_BI = 86;
    public const YEU_CAU_CHUYEN_HANG = 87;
    public const HOP_DONG_MUA_AUTORPO = 88;
    public const BAO_GIA_DU_AN = 89;
    public const BAO_GIA_MAU = 90;
    public const PHU_LUC_GIAM_HOP_DONG_BAN = 91;
    public const PHU_LUC_BO_SUNG_HOP_DONG_BAN = 92;
    public const DNTTCPBH = 93;
    public const HOP_DONG_VAN_CHUYEN_TO_CHUC = 94;
    public const BANG_KE_GIA_CUOC_VAN_CHUYEN = 95;
    public const PHU_LUC_GIAM_HOP_DONG_BAN_TO_CHUC = 96;
    public const PHU_LUC_BO_SUNG_HOP_DONG_BAN_TO_CHUC = 97;
    public const YC_HOI_GIA = 98;
    public const YC_TINH_GIA = 99;
    public const TINH_GIA = 100;
    public const YC_HOI_GIA_VC = 101;
    public const YC_DUYET_HANG_TAM = 102;
    public const HACH_TOAN_RUT_GON = 103;
    public const PHAN_TICH_HD_DU_AN_CHI_TIET = 104;
    public const PHAN_TICH_HD_DU_AN = 105;
    public const HD_DU_AN_IN_HANG_HOA_VAT = 106;
    public const HD_DU_AN_IN_DICH_VU_VAT = 107;
    public const HD_DU_AN_IN_TONG_HOP = 108;
    public const BIEN_BAN_GIAO_NHAN = 109;
    public const BIEN_BAN_BAN_GIAO_THIET_BI_SO_BO = 110;

    public const BAO_GIA_HANG_HOA_THIET_BI_MAU_1 = 111;
    public const BAO_GIA_HANG_HOA_THIET_BI_MAU_2 = 112;
    public const BAO_GIA_HANG_HOA_THIET_BI_MO_RONG_MAU_1 = 113;
    public const BAO_GIA_HANG_HOA_THIET_BI_MO_RONG_MAU_2 = 114;
    public const BAO_GIA_VAT_TU_HANG_HOA_MAU_1 = 115;
    public const BAO_GIA_VAT_TU_HANG_HOA_MAU_2 = 116;
    public const BAO_GIA_THONG_SO_KY_THUAT = 117;

    public const HOP_DONG_HH_TB_DON_GIAN = 118;
    public const HOP_DONG_HH_TB_MAU_THUONG = 119;

    public const DON_HANG_HANG_HOA_THIET_BI_MAU_1 = 120;
    public const DON_HANG_HANG_HOA_THIET_BI_MAU_2 = 121;
    public const DON_HANG_VAT_TU_HANG_HOA = 122;
    public const DON_HANG_THONG_SO_KY_THUAT = 123;

    public const HOP_DONG_HH_TB_VT_THUC_DAY_DON_GIAN = 124;
    public const HOP_DONG_HH_TB_VT_THUC_DAY_THONG_THUONG = 125;
    public const HOP_DONG_HH_TB_VT_THUC_DAY_PL = 126;

    public const BIEN_BAN_BAN_GIAO_SO_BO = 127;

    public const BAO_GIA_HANG_THUC_DAY_BAN_MAU_1 = 128;
    public const BAO_GIA_HANG_THUC_DAY_BAN_MAU_2 = 129;

    public const BAO_GIA_DU_AN_TONG_HOP_MAU_1 = 130;
    public const BAO_GIA_DU_AN_TONG_HOP_MAU_2 = 131;

    public const DON_HANG_THUC_DAY_BAN_MAU_1 = 132;
    public const DON_HANG_THUC_DAY_BAN_MAU_2 = 133;
    public const BAO_GIA_DICH_VU_BAO_DUONG_SUA_CHUA_MAU_1 = 134;
    public const BAO_GIA_DICH_VU_BAO_DUONG_SUA_CHUA_MAU_2 = 135;

    public const BAO_GIA_VAT_TU_CONG_SUA_CHUA = 136;
    public const BAO_GIA_GIA0_NHAN_HANG_HOA_VAT_TU = 137;


    public const BEIJING_JINTAIHANDA = 138;
    public const CHANGSHU_TONGRUN = 139;
    public const DECAR_AUTOMOTIVE = 140;
    public const GUANGZHOU_JINGJIA = 141;
    public const GZ_GUANGLI_EFE = 142;
    public const HANGZHOU_HOTA = 143;
    public const JONNESWAY = 144;
    public const KINGDA_IMPORT_EXPORT = 145;
    public const LUTIAN_MACHINERY = 146;
    public const MITEC_WELDING = 147;
    public const NAN_NING_NEW_PHOENIX = 148;
    public const QINGDAO_MUTRADE = 149;
    public const RIZHAO_DOOCAR = 150;
    public const SUNRISEWEILDING = 151;
    public const TAIZHOU_HENGKE = 152;
    public const TAIZHOU_MINGYU = 153;
    public const TIANJIN_WODON = 154;
    public const WUHU_GAOCHANG = 155;
    public const YANCHENG_ZHONGDA_SANKYO = 156;


    public const AUTORPO_0221 = 157;
    public const AVL = 158;
    public const BETAG_0421_01 = 159;
    public const BGS_0920_RV = 160;
    public const CARDIV_0321_CF = 161;
    public const COMEC_0321 = 162;
    public const DEASUNG_0221 = 163;
    public const ECOTECNICS_1020_HCM_AGGIORNATO = 164;
    public const ENVIROCLEAN_OPUS_STENHOJ = 165;
    public const EZDS_0121 = 166;
    public const GL_DE_0920_HCM_RV = 167;
    public const GROZ0321 = 168;
    public const HAZET_0221 = 169;
    public const KOENG_0221 = 170;
    public const KOWA_TL_0321 = 171;
    public const MULLER_0321_RV = 172;
    public const SAMOA_0319 = 173;
    public const SHINWA_TL_0221 = 174;
    public const SNAPON_SINGAPORES = 175;
    public const SPANESI_0421_01 = 176;
    public const THAISENG_0421 = 177;

    public const BANZAI = 178;
    public const CALS_0421_HP = 179;
    public const CORGHI_0421_HP = 180;
    public const MAFRA_1120 = 181;
    public const NICOTRA = 182;
    public const RAV_1120_HCM = 183;
    public const REKEN_0121_HP = 184;
    public const SAIMA_0321_HP = 185;
    public const SANHESHENG_0121_HP = 186;
    public const SP_AIR_0221_1 = 187;
    public const SPIN = 188;
    public const TECNA_0320 = 189;
    public const TELWIN_0121 = 190;

    public const DANH_MUC_KIEM_TRA_BAO_DUONG = 191;

    public const HOP_DONG_MUA_BAN_HANG_HOA_DAI_LY_CAP_3 = 192;
    public const HOP_DONG_MUA_BAN_HANG_HOA_DAI_LY_CAP_1_2 = 193;

    public const PHU_LUC_HOP_DONG_DAI_LY = 194;
    public const DE_NGHI_THU_TIEN = 195;
    public const IN_TONG_HOP_BAO_GIA = 196;

    public const BAO_GIA_DU_AN_MAU_TONG_HOP_MAU_1 = 197;
    public const BAO_GIA_DU_AN_MAU_TONG_HOP_MAU_2 = 198;

    public const PHIEU_DE_NGHI_THU_TIEN_BAN_HANG = 199;
    public const PHIEU_DE_NGHI_THU_TIEN_BAN_HANG_NGOAI_TE = 200;
    public const PHIEU_DE_NGHI_THU_TIEN_NHA_CUNG_CAP = 201;
    public const PHIEU_DE_NGHI_THU_TIEN_NHA_CUNG_CAP_NGOAI_TE = 202;

    public const PHIEU_THU_TIEN_BAN_HANG_1_KHACH_HANG = 203;
    public const PHIEU_THU_TIEN_BAN_HANG_NHIEU_KHACH_HANG = 204;
    public const PHIEU_THU_TIEN_NHA_CUNG_CAP_1_NHA_CUNG_CAP = 205;
    public const PHIEU_THU_TIEN_NHA_CUNG_CAP_NHIEU_NHA_CUNG_CAP = 206;

    public const CHI_TIET_CONG_NO_KHACH_HANG = 207;

    public const PHIEU_DIEU_CHINH_CONG_NO = 208;
    public const PHIEU_YEU_CAU_DIEU_CHINH_CONG_NO = 209;

    public const PHIEU_DE_NGHI_THANH_TOAN = 210;
    public const PHIEU_CHI_TIEN = 211;

    public const IN_BAO_CAO_HANG_THUC_DAY_BAN = 212;
    public const PHIEU_BAO_HANG_VE = 213;
    public const BAO_CAO_DOI_SOAT_CONG_NO_KHACH_HANG = 215;

    public const HDDV_HACH_TOAN_RUT_GON = 214;
    public const HDDV_HACH_TOAN = 216;
    public const PHIEU_CHI_TIEN_NHIEU_KHACH_HANG = 217;
    public const BAO_CAO_KHACH_HANG_LIEN_HE_CHAM_SOC = 218;

    public const DON_HANG_DICH_VU_04A = 219;
    public const BANG_CAN_DOI_PHAT_SINH_CONG_NO = 220;
    public const PHIEU_TINH_LAI = 221;

    public const HACH_TOAN_2 = 222;
    public const HACH_TOAN_2_RUT_GON = 223;

    public const BIEN_BAN_THANH_LY_HOP_DONG_MAU_1 = 224;
    public const SO_CHI_TIET_VAT_TU = 225;

    public const BAO_CAO_TON_KHO = 226;
    public const BAO_CAO_HANG_TON_THEO_VI_TRI = 227;
    public const BAO_CAO_TON_THEO_KHO = 228;
    public const BAO_CAO_TON_THEO_KE_TOAN = 229;
    public const BAO_CAO_TON_THEO_KHO_KE_TOAN = 230;

    public const DANH_SACH_CHO_QUYET_TOAN_HOP_DONG = 231;
    public const DANH_SACH_DU_DIEU_KIEN_HACH_TOAN_HOA_HONG_THANG = 232;

    public const YEU_CAU_HACH_TOAN_HOA_HONG_THANG = 233;

    public const PHU_LUC_HOP_DONG_NGUYEN_TAC_MAU_1 = 234;

    public const TONG_HOP_QUYET_TOAN_HOA_HONG_QUY = 235;

    public const PHIEU_CHI_THU_NHAP_NHAN_VIEN = 236;

    public const SO_CHI_TIET_CONG_NO_NHAN_VIEN = 237;

    public const PHIEU_BAO_HANH = 238;

    public const HOP_DONG_DAO_TAO_NGHE = 239;

    public const HOA_HONG_THANG_THEO_NHAN_VIEN = 240;

    public const BAO_CAO_DOANH_THU_TINH_HOA_HONG = 241;
    public const BAO_CAO_DOANH_THU_HOP_DONG_HIEU_LUC = 242;

    public const BAO_CAO_DANH_SACH_HANG_MUON = 243;
    public const BAO_CAO_HANG_XUAT_GIU = 244;
    public const BAO_CAO_DANH_SACH_HANG_SAP_HET_HAN_MUON = 245;

    public const BAO_CAO_THEO_DOI_CHI_TIEU_KINH_DOANH = 246;
    public const BAO_CAO_TONG_HOP_XUAT_NHAP_TON_KE_TOAN = 247;

    public const HD_HANG_IN_TONG_HOP = 248;
    public const HOA_HONG_THANG_THEO_NHAN_VIEN_CHI_TIET = 249;
    public const DANH_SACH_BAO_GIA_MAU = 250;
    public const BAO_CAO_THE_KHO = 251;
    public const QUYET_TOAN_QUY_NHAN_VIEN = 252;

    public const SOLARY_0922_HP = 253;
    public const RICHSOU_1222_HP = 254;
    public const UE_1222_HP = 255;
    public const KOLODALE_0622_HP = 256;
    public const SALE_CONTRACT_0922 = 257;
    public const CE = 258;
    public const BOLLHOFF = 259;
    public const AIRWATER = 260;
    public const ATLAS = 261;
    public const FORM_686 = 262;
    public const ABB_FORM = 263;
    public const VLH_FORM = 264;
    public const CHUONG_TRINH_KHUYEN_MAI_MOI = 265;
    public const TAN_TIEN_GOM_FORM = 266;

    public const GYS_1022_HP = 267;
    public const FILCAR_1122_HP = 268;
    public const PHIEU_BAO_HANG_VE_TRONG_NUOC = 269;

    public const CHI_TIET_QUYET_TOAN_HOA_HONG_THANG = 270;
    public const YCBG_NCC_SONG_NGU = 271;
    public const BAO_GIA_DICH_VU_BH_SC = 272;
    public const PHIEU_XU_LY_YEU_CAU_KIEM_TRA_BH_SC = 273;
    public const PHIEU_CUNG_CAP_THONG_TIN_LAM_BAO_GIA_DICH_VU = 274;
    public const DANH_SACH_PHIEU_CUNG_CAP_THONG_TIN_LAM_BAO_GIA_DICH_VU = 275;
    public const DANH_SACH_PHIEU_XU_LY_YEU_CAU_KIEM_TRA_BH_SC = 276;
    public const PHIEU_YEU_CAU_KIEM_TRA_BH_SC = 277;
    public const DANH_SACH_PHIEU_YEU_CAU_KIEM_TRA_SC_BH = 278;
    public const DANH_SACH_LOI_THIET_BI = 279;
    public const CHI_TIET_LOI_THIET_BI = 280;
    public const CHI_TIET_PI = 281;
    public const CHI_TIET_PHIEU_BAO_HANG_VE = 282;
    public const HOP_DONG_DICH_VU_BH_SC = 283;


    public const CHI_TIET_HACH_TOAN_CHUYEN_XE_CHO_HANG = 286;
    public const CHI_TIET_HACH_TOAN_CHUYEN_XE_KHAC = 287;

    public const DANH_SACH_KIEM_KE_KHO_THEO_VI_TRI = 284;
    public const DANH_SACH_PHIEU_KIEM_KE_THEO_VI_TRI = 285;
    public const KIEM_KE_THEO_VI_TRI = 286;
    public const DANH_SACH_KE_HOACH_KIEM_KE_THEO_HANG_HOA = 287;
    public const KE_HOACH_KIEM_KE_THEO_MAT_HANG = 288;
    public const DANH_SACH_KE_HOACH_TONG_KIEM_KE_HANG_HOA = 289;
    public const KE_HOACH_TONG_KIEM_KE_HANG_HOA = 290;
    public const DANH_SACH_PHIEU_KIEM_KE_THEO_HANG_HOA = 291;
    public const PHIEU_KIEM_KE_THEO_MAT_HANG = 292;
    public const DANH_SACH_PHIEU_NHAP_KHO_DIEU_CHINH_KIEM_KE = 293;
    public const PHIEU_NHAP_KHO_DIEU_CHINH_KIEM_KE = 294;
    public const DANH_SACH_PHIEU_NHAP_HANG_DIEU_CHINH_KIEM_KE = 295;
    public const PHIEU_NHAP_HANG_DIEU_CHINH_KIEM_KE = 296;
    public const DANH_SACH_PHIEU_XUAT_KHO_DIEU_CHINH_KIEM_KE = 297;
    public const PHIEU_XUAT_KHO_DIEU_CHINH_KIEM_KE = 298;
    public const DANH_SACH_PHIEU_XUAT_HANG_DIEU_CHINH_KIEM_KE = 299;
    public const PHIEU_XUAT_HANG_DIEU_CHINH_KIEM_KE = 300;
    public const BAO_CAO_TON_KHO_CHI_TIET_MAT_HANG = 301;
    public const DANH_SACH_BIEN_BAN_XU_LY_HANG_THUA_THIEU_SAU_KIEM_KE = 303;
    public const BIEN_BAN_XU_LY_HANG_THUA_THIEU_SAU_KIEM_KE = 304;

    public const BAO_CAO_HANG_GUI = 302;
    public const BAO_CAO_BOC_XEP_THEO_NHA_CC = 305;
    public const BAO_CAO_BOC_XEP_THEO_NHAN_VIEN = 306;
    public const BAO_CAO_CHI_TIET_BOC_XEP_THEO_NHAN_VIEN = 307;

    public const BANG_GIA_VAN_CHUYEN_HIEU_LUC = 308;
    public const BAO_CAO_THUONG_THEO_NHAN_VIEN = 309;
    public const BAO_CAO_THUONG_THEO_HOP_DONG = 310;
    public const BAO_CAO_THUONG_NANG_SUAT_THANG = 311;
    public const BAO_CAO_PHAT_TRIEN_THI_TRUONG_THEO_HANG_HOA = 312;
    public const BANG_TONG_HOP_THU_NHAP_TU_BAN_HANG = 313;
    public const BANG_TONG_HOP_THU_NHAP_TU_BAN_HANG_CHI_TIET_NHAN_VIEN = 314;
    public const BAO_CAO_XU_LY_NO_XAU = 315;
    public const CANH_BAO_CONG_NO_DEN_HAN = 316;
    public const BAO_CAO_CONG_NO_QUA_HAN = 317;
    public const BAO_CAO_BAN_HANG_THEO_HANG_HOA = 318;
    public const BAO_CAO_THUC_HIEN_KE_HOACH_PHAT_TRIEN_THI_TRUONG_THEO_NHAN_VIEN_PHONG_BAN = 319;
    public const BAO_CAO_THUC_HIEN_KE_HOACH_PHAT_TRIEN_THI_TRUONG_TUNG_KHU_VUC_THEO_NHAN_VIEN_PHONG_BAN = 320;
    public const BAO_CAO_THUC_HIEN_KE_HOACH_PHAT_TRIEN_THI_TRUONG_TUNG_KHU_VUC_THEO_THOI_GIAN = 321;
    public const BAO_CAO_THUC_HIEN_KE_HOACH_PTTT_THEO_NHOM_KHACH_HANG_CHI_TIET_THEO_KHACH = 322;
    public const BAO_CAO_THUC_HIEN_KE_HOACH_PTTT_THEO_NHOM_KHACH_HANG_CHI_TIET_THEO_PHONG_BAN = 323;
    public const BAO_CAO_THUC_HIEN_KE_HOACH_PTTT_CUA_PHONG_BAN_THEO_NHOM_KHACH = 324;
    public const BAO_CAO_THUC_HIEN_KE_HOACH_PTTT_CUA_PHONG_BAN_THEO_KHACH_HANG = 325;
    public const BAO_CAO_SO_SANH_THUC_HIEN_KE_HOACH_PTTT_THEO_TINH_TP_CHI_TIET_THEO_THOI_GIAN = 326;
    public const BAO_CAO_SO_SANH_THUC_HIEN_KE_HOACH_PTTT_THEO_THOI_GIAN_CHI_TIET_THEO_TINH_TP = 327;
    public const CHI_TIET_CHUYEN_XE_CHO_HANG = 328;
    public const CHI_TIET_CHUYEN_XE_KHAC = 329;
    public const DANH_SACH_KE_HOACH_PTTT_CUA_NHAN_VIEN = 330;
    public const CHI_TIET_KE_HOACH_PTTT_CUA_NHAN_VIEN = 331;
    public const DANH_SACH_KE_HOACH_PTTT_CUA_PHONG_BAN = 332;
    public const CHI_TIET_KE_HOACH_PTTT_CUA_PHONG_BAN = 333;
    public const DANH_SACH_KE_HOACH_PTTT_CUA_CONG_TY = 334;
    public const CHI_TIET_KE_HOACH_PTTT_CUA_CONG_TY = 335;
    public const BAO_CAO_DICH_VU_BAO_HANH_SUA_CHUA_BAO_DUONG = 336;
    public const BAO_CAO_SO_LUOT_SUA_CHUA_BAO_DUONG_CHO_KHACH_HANG = 337;
    public const BAO_CAO_SO_SANH_SO_LIEU_BAN_HANG_TUNG_KHU_VUC_THEO_THOI_GIAN = 338;
    public const BAO_CAO_SO_SANH_SO_LIEU_BAN_HANG_TUNG_THOI_GIAN_THEO_KHU_VUC = 339;
    public const DANH_SACH_KE_HOACH_BAN_HANG_CUA_NHAN_VIEN = 340;
    public const CHI_TIET_KE_HOACH_BAN_HANG_CUA_NHAN_VIEN = 341;
    public const DANH_SACH_KE_HOACH_BAN_HANG_CUA_PHONG_BAN = 342;
    public const CHI_TIET_KE_HOACH_BAN_HANG_CUA_PHONG_BAN = 343;
    public const DANH_SACH_KE_HOACH_BAN_HANG_CUA_CONG_TY = 344;
    public const CHI_TIET_KE_HOACH_BAN_HANG_CUA_CONG_TY = 345;
    public const BAO_CAO_THUC_HIEN_KE_HOACH_BAN_HANG_THEO_NHAN_VIEN_PHONG_BAN = 346;
    public const BAO_CAO_THUC_HIEN_KE_HOACH_BAN_HANG_TUNG_KHU_VUC_THEO_NHAN_VIEN_PHONG_BAN = 347;
    public const BAO_CAO_THUC_HIEN_KE_HOACH_BAN_HANG_TUNG_KHU_VUC_THEO_THOI_GIAN = 348;
    public const BAO_CAO_THUC_HIEN_KHBH_THEO_NHOM_KHACH_HANG_CHI_TIET_THEO_KHACH = 349;
    public const BAO_CAO_THUC_HIEN_KHBH_THEO_NHOM_KHACH_HANG_CHI_TIET_THEO_PHONG_BAN = 350;
    public const BAO_CAO_THUC_HIEN_KHBH_CUA_PHONG_BAN_THEO_NHOM_KHACH = 351;
    public const BAO_CAO_THUC_HIEN_KHBH_CUA_PHONG_BAN_THEO_KHACH_HANG = 352;

    public const DANH_SACH_LOAI_HINH_XNK = 353;
    public const DANH_SACH_DON_VI_THU_NGAN_SACH = 354;
    public const DANH_MUC_THU_NOP_NGAN_SACH = 355;
    public const DANH_SACH_QUY_CACH_VAN_CHUYEN = 356;

    public const BAO_CAO_DOANH_SO_TIEU_CHUAN_THEO_NHAN_VIEN = 357;
    public const BAO_CAO_CHI_TIET_DOANH_SO_TIEU_CHUAN_THEO_HOP_DONG = 358;
    public const BAO_CAO_THEO_DOI_THUC_HIEN_HOP_DONG = 359;
    public const BAO_CAO_THUONG_THEO_QUY = 360;
    public const BAO_GIA_DICH_VU_BH_SC_MAU_2 = 361;

    public const BANG_BAO_GIA_HANG_HOA_CUA_KHACH_HANG = 362;
    public const BANG_BAO_GIA_DICH_VU_CUA_KHACH_HANG = 363;
    public const BANG_HOP_DONG_HANG_HOA_CUA_KHACH_HANG = 364;
    public const BANG_HOP_DONG_DICH_VU_CUA_KHACH_HANG = 365;
    public const DANH_SACH_THIET_BI_CUA_KHACH_HANG = 366;

    public const DANH_SACH_PHIEU_YEU_CAU_LAP_DAT_BAN_GIAO = 367;
    public const CHI_TIET_PHIEU_YEU_CAU_LAP_DAT_BAN_GIAO = 368;

    public const IN_CHI_TIET_POPUP_BAO_CAO_THI_TRUONG = 369;
    public const DANH_SACH_KHU_VUC = 373;
    public const DANH_SACH_PHIEU_GIAO_CHI_TIEU_KINH_DOANH_THEO_PHONG_BAN = 374;
    public const PHIEU_GIAO_CHI_TIEU_KINH_DOANH_THEO_PHONG_BAN = 375;
    public const DANH_SACH_PHIEU_GIAO_CHI_TIEU_KINH_DOANH_THEO_NHAN_VIEN = 376;
    public const PHIEU_GIAO_CHI_TIEU_KINH_DOANH_THEO_NHAN_VIEN = 377;
    public const DANH_SACH_YEU_CAU_VAN_CHUYEN_QUOC_TE = 370;
    public const PHIEU_YEU_CAU_VAN_CHUYEN_QUOC_TE = 371;
    public const PHIEU_YEU_CAU_VAN_CHUYEN_QUOC_TE_TA = 372;
    public const DANH_SACH_TO_KHAI_HAI_QUAN_NHAP = 378;
    public const BAN_DICH_HANG_TO_KHAI_HAI_QUAN_NHAP = 379;

    public const DANH_SACH_TONG_HOP_GIA_VAN_CHUYEN_QUOC_TE = 380;
    public const TONG_HOP_GIA_VAN_CHUYEN_QUOC_TE = 381;

    public const BAO_CAO_KHACH_HANG_THEO_THOI_GIAN_CHAM_SOC = 382;
    public const BAO_CAO_KHACH_HANG_THEO_NHAN_VIEN_KINH_DOANH = 383;

    public const DANH_SACH_DON_HANG_VAN_CHUYEN_QUOC_TE = 384;
    public const DON_HANG_VAN_CHUYEN_QUOC_TE = 385;
    public const BAO_CAO_TON_HANG_NHAP_XUAT_THANG_THEO_NHAN_VIEN = 386;
    public const DANH_SACH_PHIEU_DIEU_CHUYEN_HANG = 387;
    public const PHIEU_DIEU_CHUYEN_HANG = 388;

    public const DANH_SACH_THU_YEU_CAU_NHA_CUNG_CAP_BAO_HANH = 389;
    public const THU_YEU_CAU_NHA_CUNG_CAP_BAO_HANH = 390;
    public const SO_CHI_TIET_TAI_KHOAN = 391;

    public const BAO_CAO_BAN_HANG_THEO_MAT_HANG = 392;
    public const BAO_CAO_HANG_THUA_THIEU_SAU_TONG_KIEM_KE_HANG_HOA = 393;

    public const THU_YEU_CAU_NHA_CUNG_CAP_BAO_HANH_TA = 394;
    public const BAO_CAO_DANH_SACH_HANG_HOA_THEO_HANG_SX = 395;
    public const DANH_SACH_PHIEU_GIAO_CHI_TIEU_PHAT_TRIEN_SAN_PHAM = 396;
    public const PHIEU_GIAO_CHI_TIEU_PHAT_TRIEN_SAN_PHAM = 397;
    public const BAO_CAO_DOANH_SO_THEO_NHAN_VIEN_KINH_DOANH = 398;
    public const BAO_CAO_DOANH_SO_THEO_NHAN_VIEN_KINH_DOANH_IN_CHI_TIET = 399;

    public const BAO_CAO_DANH_SACH_THUONG_HIEU_HANG_SAN_XUAT = 400;
    public const BAO_CAO_THUONG_HIEU_HANG_SAN_XUAT_THEO_NHAN_VIEN_PHONG_BAN_PHU_TRACH = 401;
    public const DANH_SACH_HOP_DONG_MUA_DAU_KY = 402;

    public const BANG_DOI_CHIEU_CONG_NO_MOT_NCC_TRONG_NUOC = 403;
    public const BANG_DOI_CHIEU_CONG_NO_MOT_NCC_NUOC_NGOAI = 404;
    public const PHIEU_DE_NGHI_THANH_TOAN_CHI_TRA_NCC_TIEN_MAT = 405;
    public const PHIEU_DE_NGHI_THANH_TOAN_CHI_TRA_NCC_CHUYEN_KHOAN = 406;

    public const BAO_CAO_TIEN_DO_DAT_HANG_THEO_NHAN_VIEN = 407;
    public const BAO_CAO_GIAO_CHI_TIEU_KINH_DOANH_THEO_PHONG_BAN = 408;
    public const BAO_CAO_GIAO_CHI_TIEU_KINH_DOANH_THEO_NHAN_VIEN = 409;

    public const DANH_SACH_PHIEU_NHAP_KHO_CHO_BAO_THUA_THIEU = 410;
    public const DANH_SACH_PHIEU_BAO_HANG_THUA_THIEU_NHAP_KHO = 411;

    public const DANH_SACH_YEU_CAU_XUAT_GIU = 412;
    public const DANH_SACH_PHIEU_XUAT_GIU = 413;
    public const PHIEU_YEU_CAU_HANG_BAO_HANH = 414;
    public const DANH_SACH_PHIEU_YEU_CAU_HANG_BAO_HANH = 415;

    public const DANH_SACH_YEU_CAU_MUA_DICH_VU = 416;
    public const PHIEU_YEU_CAU_MUA_DICH_VU = 417;

    public const BAO_CAO_CHI_PHI_NHAP_HANG_THEO_HOP_DONG = 418;
    public const BAO_CAO_DOANH_SO_DAT_HANG_NHA_CUNG_CAP = 419;
    public const BAO_CAO_BIEN_DONG_GIA_NHAP_MUA = 420;
    public const CANH_BAO_HANG_CAN_GIAO = 421;
    public const BAO_CAO_HANG_HOA_DA_XAC_NHAN_BAO_HANH = 422;
    public const DANH_SACH_YEU_CAU_GIA_HAN_GIU = 423;
    public const PHIEU_YEU_CAU_GIA_HAN_GIU = 424;
    public const DANH_SACH_PHIEU_DIEU_CHUYEN_HANG_GIU = 425;
    public const PHIEU_DIEU_CHUYEN_HANG_GIU = 426;
    public const BAO_CAO_DOANH_SO_NHAP_MUA_HANG = 427;

    public const DANH_SACH_YEU_CAU_HACH_TOAN_MUA_DICH_VU = 428;
    public const PHIEU_YEU_CAU_HACH_TOAN_MUA_DICH_VU = 429;
    public const DANH_SACH_HACH_TOAN_MUA_DICH_VU = 430;
    public const PHIEU_HACH_TOAN_MUA_DICH_VU = 431;

    public const CHI_TIET_GIA_VAN_CHUYEN_QUOC_TE = 432;

    public const DON_BAO_HIEM_MAU_1 = 433;
    public const DON_BAO_HIEM_MAU_2 = 434;
    public const DANH_SACH_DON_BAO_HIEM = 435;
    public const PHIEU_BAO_SAU_BAO_HIEM = 436;
    public const DANH_SACH_PHIEU_BAO_SAU = 437;
    public const PHUC_LUC_BO_SUNG_BAO_HIEM = 438;
    public const DANH_SACH_BO_SUNG_BAO_HIEM = 439;
    public const DANH_SACH_PHIEU_GIAO_VIEC = 440;

    public const BAO_CAO_KE_HOACH_GIAO_CHI_TIEU_SP = 441;
    public const DANH_SACH_HANG_CANH_BAO_DAT_TON_KHO = 442;

    public const DANH_SACH_MA_MAU = 443;
    public const PHIEU_DAT_HANG_NHA_KHOA = 444;
    public const DANH_SACH_THIET_KE = 445;
    public const DANH_SACH_SAN_XUAT = 446;

    public const DANH_SACH_PHIEU_PHAN_CHIA_THI_TRUONG_PHONG_BAN = 447;
    public const DANH_SACH_PHIEU_PHAN_CHIA_THI_TRUONG_NHAN_VIEN = 448;

    public const PHIEU_PHAN_CHIA_THI_TRUONG_PHONG_BAN = 449;
    public const PHIEU_PHAN_CHIA_THI_TRUONG_NHAN_VIEN = 450;

    public const DANH_SACH_HONG_DONG_PHOI_THUC_HIEN = 451;

    public const DANH_SACH_DUONG_PHO_THON_XOM_TO = 452;

    public const BAO_CAO_TONG_HOP_DUYET_GIA_HANG_MUA_NGOAI = 453;
    public const BAO_CAO_CHI_TIET_DUYET_GIA_HANG_MUA_NGOAI = 454;

    public const HOP_DONG_DU_AN_MUA_BAN_VAT_TU_HANG_HOA = 455;

    public const YEU_CAU_BAO_HIEM_MAU_1 = 456;
    public const YEU_CAU_BAO_HIEM_MAU_2 = 457;

    public const BAO_CAO_PHAN_CHIA_THI_TRUONG = 458;

    public const DANH_SACH_TAI_KHOAN = 459;

    public const BAO_CAO_LUAN_CHUYEN_HANG_HOA = 460;
    public const BAO_CAO_HANG_DANG_VE= 461;

    public const BAO_CAO_HANG_DA_DAT= 462;

    public const BAO_CAO_HANG_GUI_CHI_TIET_NHAN_VIEN = 997;

    public const DANH_SACH_PHIEU_YEU_CAU_DAT_HANG = 998;
    public const PHIEU_YEU_CAU_DAT_HANG = 999;

    public static function getContractTemplates()
    {
        return [
            self::HOP_DONG_TO_CHUC,
            self::HOP_DONG_CA_NHAN,
            self::HOP_DONG_TO_CHUC_DON_GIAN,
            self::HOP_DONG_CA_NHAN_DON_GIAN,
            self::HOP_DONG_HANG,
            self::DON_HANG,
            self::HOP_DONG_DAU,
            self::HOP_DONG_HH_TB_DON_GIAN,
            self::HOP_DONG_HH_TB_MAU_THUONG,
            self::HOP_DONG_DAO_TAO_NGHE,
        ];
    }

    public static function getProjectContractTemplates()
    {
        return [
            self::HD_DU_AN_IN_TONG_HOP,
            self::HD_DU_AN_IN_HANG_HOA_VAT,
            self::HD_DU_AN_IN_DICH_VU_VAT
        ];
    }

    public static function getFirmContractTemplates()
    {
        return [
            self::HD_HANG_IN_TONG_HOP,
            self::HD_DU_AN_IN_HANG_HOA_VAT,
            self::HD_DU_AN_IN_DICH_VU_VAT,
            self::HOP_DONG_TO_CHUC,
            self::HOP_DONG_CA_NHAN,
            self::HOP_DONG_TO_CHUC_DON_GIAN,
            self::HOP_DONG_CA_NHAN_DON_GIAN,
            self::HOP_DONG_HANG,
            self::DON_HANG,
            self::HOP_DONG_DAU,
            self::HOP_DONG_HH_TB_DON_GIAN,
            self::HOP_DONG_HH_TB_MAU_THUONG,
            self::HOP_DONG_DAO_TAO_NGHE,
            self::DON_HANG_HANG_HOA_THIET_BI_MAU_1,
            self::DON_HANG_HANG_HOA_THIET_BI_MAU_2,
            self::DON_HANG_VAT_TU_HANG_HOA,
            self::HOP_DONG_DU_AN_MUA_BAN_VAT_TU_HANG_HOA,
        ];
    }

    public static function getPersonalDecreaseContractAnnexTemplates()
    {
        return [
            self::PHU_LUC_GIAM_HOP_DONG_BAN,
        ];
    }

    public static function getOrganizationDecreaseContractAnnexTemplates()
    {
        return [
            self::PHU_LUC_GIAM_HOP_DONG_BAN_TO_CHUC,
        ];
    }

    public static function getPersonalContractAdditionAnnexTemplates()
    {
        return [
            self::PHU_LUC_BO_SUNG_HOP_DONG_BAN,
        ];
    }

    public static function getOrganizationContractAdditionAnnexTemplates()
    {
        return [
            self::PHU_LUC_BO_SUNG_HOP_DONG_BAN_TO_CHUC,
        ];
    }

    public static function getLiquidationContractTemplates()
    {
        return [
            self::HOP_DONG_HH_TB_VT_THUC_DAY_DON_GIAN,
            self::HOP_DONG_HH_TB_VT_THUC_DAY_THONG_THUONG
        ];
    }

    public static function getServiceContractTemplates()
    {
        return [
            self::HOP_DONG_DICH_VU,
            self::DON_HANG_DICH_VU_04A,
            self::HOP_DONG_DAO_TAO_NGHE,
        ];
    }

    public static function getServiceContractExtendTemplates()
    {
        $templatesNew = PrintTemplate::query()->whereIn('id', PrintTemplate::getTemplate(6))->get();

        return self::whereIn('id', [
            self::HOP_DONG_DICH_VU,
            self::DON_HANG_DICH_VU_04A,
            self::HOP_DONG_DAO_TAO_NGHE,
        ])->get()->merge($templatesNew);
    }

    public static function getRuleContractTemplates()
    {
        return [
            self::HDNT_HANG_HOA,
            self::HDNT_DAI_LY,
            self::HDNT_DAI_LY_THIET_BI,
            self::HDNT_DAU_MO,
            self::HOP_DONG_MUA_BAN_HANG_HOA_DAI_LY_CAP_3,
            self::HOP_DONG_MUA_BAN_HANG_HOA_DAI_LY_CAP_1_2,
            self::PHU_LUC_HOP_DONG_NGUYEN_TAC_MAU_1,
        ];
    }

    public static function getInlandBuyContractTemplates()
    {
        return [
            self::HOP_DONG_MUA_TRONG_NUOC,
        ];
    }

    public static function getRuleInlandBuyContractTemplates()
    {
        // mẫu in loại hđnt
        $templatesNew = PrintTemplate::query()->whereIn('id', PrintTemplate::getTemplate(7))->get();

        return $templatesNew;
//
//        return self::whereIn('id', [
//            self::HDNT_MUA_HANG_THIEN_MA,
//            self::HDNT_MUA_HANG_DO_LUONG,
//            self::HDNT_MUA_HANG_VAT_LIEU_HAN,
//        ])->get()->merge($templatesNew);
        return [
            self::HDNT_MUA_HANG_THIEN_MA,
            self::HDNT_MUA_HANG_DO_LUONG,
            self::HDNT_MUA_HANG_VAT_LIEU_HAN,
        ];
    }

    public static function printMerchandiseTemplates()
    {
        return [
            self::BAO_GIA_HANG_HOA_THIET_BI_MAU_1,
            self::BAO_GIA_HANG_HOA_THIET_BI_MAU_2,
            self::BAO_GIA_HANG_HOA_THIET_BI_MO_RONG_MAU_1,
            self::BAO_GIA_HANG_HOA_THIET_BI_MO_RONG_MAU_2,
            self::BAO_GIA_VAT_TU_HANG_HOA_MAU_1,
            self::BAO_GIA_VAT_TU_HANG_HOA_MAU_2,
            self::BAO_GIA_THONG_SO_KY_THUAT
        ];
    }

    public static function printMerchandiseTemplates2()
    {
        return [
            self::BAO_GIA_VAT_TU_CONG_SUA_CHUA,
        ];
    }

    public static function getSaleOrderTemplates()
    {
        return [
            self::DON_HANG_HANG_HOA_THIET_BI_MAU_1,
            self::DON_HANG_HANG_HOA_THIET_BI_MAU_2,
            self::DON_HANG_VAT_TU_HANG_HOA,
        ];
    }

    public static function getLiquidationOrderTemplates()
    {
        return [
            self::DON_HANG_THUC_DAY_BAN_MAU_1,
            self::DON_HANG_THUC_DAY_BAN_MAU_2
        ];
    }

    public static function getTemplatesUpdate()
    {
        return [
            self::BEIJING_JINTAIHANDA,
            self::CHANGSHU_TONGRUN,
            self::DECAR_AUTOMOTIVE,
            self::GUANGZHOU_JINGJIA,
            self::GZ_GUANGLI_EFE,
            self::HANGZHOU_HOTA,
            self::JONNESWAY,
            self::KINGDA_IMPORT_EXPORT,
            self::LUTIAN_MACHINERY,
            self::MITEC_WELDING,
            self::NAN_NING_NEW_PHOENIX,
            self::QINGDAO_MUTRADE,
            self::RIZHAO_DOOCAR,
            self::SUNRISEWEILDING,
            self::TAIZHOU_HENGKE,
            self::TAIZHOU_MINGYU,
            self::TIANJIN_WODON,
            self::WUHU_GAOCHANG,
            self::YANCHENG_ZHONGDA_SANKYO,

            self::AUTORPO_0221,
            self::AVL,
            self::BETAG_0421_01,
            self::BGS_0920_RV,
            self::CARDIV_0321_CF,
            self::COMEC_0321,
            self::DEASUNG_0221,
            self::ECOTECNICS_1020_HCM_AGGIORNATO,
            self::ENVIROCLEAN_OPUS_STENHOJ,
            self::EZDS_0121,
            self::GL_DE_0920_HCM_RV,
            self::GROZ0321,
            self::HAZET_0221,
            self::KOENG_0221,
            self::KOWA_TL_0321,
            self::MULLER_0321_RV,
            self::SAMOA_0319,
            self::SHINWA_TL_0221,
            self::SNAPON_SINGAPORES,
            self::SPANESI_0421_01,
            self::THAISENG_0421,

            self::BANZAI,
            self::CALS_0421_HP,
            self::CORGHI_0421_HP,
            self::MAFRA_1120,
            self::NICOTRA,
            self::RAV_1120_HCM,
            self::REKEN_0121_HP,
            self::SAIMA_0321_HP,
            self::SANHESHENG_0121_HP,
            self::SP_AIR_0221_1,
            self::SPIN,
            self::TECNA_0320,
            self::TELWIN_0121,
        ];
    }

    public static function getInlandBuyContract2FirmTemplates()
    {
        $templatesNew = PrintTemplate::query()->whereIn('id', PrintTemplate::getTemplate(4))->get();

        return self::whereIn('id', [
            self::HOP_DONG_MUA_TRONG_NUOC_MOI,
        ])->get()->merge($templatesNew);
    }

    public static function getInlandBuyContract2FreeTemplates()
    {
        $templatesNew = PrintTemplate::query()->whereIn('id', PrintTemplate::getTemplate(5))->get();

        return self::whereIn('id', [
            self::HOP_DONG_MUA_TRONG_NUOC_MOI,
        ])->get()->merge($templatesNew);
    }

    public static function getTemplateLiquidationRecords()
    {
        return [
            self::BIEN_BAN_THANH_LY_HOP_DONG_MAU_1,
        ];
    }

    public static function getBuyContract2Templates()
    {
        $templateIds = array_merge(range(138, 190), [19,20,88, 253, 254, 255, 256, 257, 258,259,260,261,262,263,264,266,267]);
        $templates = self::whereIn('id', $templateIds)->select('id', 'name', 'code', 'template')->get();

        $templatesNew = PrintTemplate::query()->whereIn('id', PrintTemplate::getTemplate(3))->get();

        $templates =  $templates->map(function ($item) {
           if($item->id == 19 ) {
               $item->name = "Hợp đồng mua hàng (tiếng Việt)";
               $item->code = 'vi';
           } elseif ($item->id == 20) {
               $item->name = "Hợp đồng mua hàng (tiếng Anh)";
               $item->code = 'en';
           } elseif ($item->id == 88) {
               $item->name = "Hợp đồng mua hàng AUTORPO";
               $item->code = 'autorpo_en';
           }

           return $item;
        });

        return $templates->merge($templatesNew);

    }

    public static function getSupplierTemplates()
    {
        $templateIds = array_merge([253, 254]);
        $templates = self::whereIn('id', $templateIds)->select('id', 'name', 'code', 'template')->get();

        $templatesNew = PrintTemplate::query()->whereIn('id', PrintTemplate::getTemplate(3))->get();

        $templates =  $templates->map(function ($item) {
           if($item->id == 253 ) {
               $item->name = "Báo cáo số lượng chênh lệch (tiếng Việt)";
               $item->code = 'vi';
           } elseif ($item->id == 254) {
               $item->name = "Báo cáo số lượng chênh lệch (tiếng Anh)";
               $item->code = 'en';
           }

           return $item;
        });

        return $templates->merge($templatesNew);

    }

    public static function getInsuranceTemplates()
    {
        $templateIds = array_merge([19,20]);
        $templates = self::whereIn('id', $templateIds)->select('id', 'name', 'code', 'template')->get();

        $templatesNew = PrintTemplate::query()->whereIn('id', PrintTemplate::getTemplate(3))->get();

        $templates =  $templates->map(function ($item) {
           if($item->id == 19 ) {
               $item->name = "Báo cáo số lượng chênh lệch (tiếng Việt)";
               $item->code = 'vi';
           } elseif ($item->id == 20) {
               $item->name = "Báo cáo số lượng chênh lệch (tiếng Anh)";
               $item->code = 'en';
           }

           return $item;
        });

        return $templates->merge($templatesNew);

    }

    public static function printAcceptanceDeliveryTemplates()
    {
        return self::query()
            ->select(['id', 'template', 'name'])
            ->whereIn('id', [
                self::BPBG_NTTB,
                self::BIEN_BAN_GIAO_NHAN,
                self::BIEN_BAN_BAN_GIAO_THIET_BI_SO_BO,
                self::BIEN_BAN_BAN_GIAO_SO_BO,
                self::BAO_GIA_GIA0_NHAN_HANG_HOA_VAT_TU,
            ])->get();
    }

    public static function printServiceQuotationTemplates()
    {
        return [
            self::BAO_GIA_DICH_VU_BAO_DUONG_SUA_CHUA_MAU_1,
            self::BAO_GIA_DICH_VU_BAO_DUONG_SUA_CHUA_MAU_2
        ];
    }

    public static function getMerchandisePromoteSale()
    {
        return [
            self::BAO_GIA_HANG_THUC_DAY_BAN_MAU_1,
            self::BAO_GIA_HANG_THUC_DAY_BAN_MAU_2,
        ];
    }

    public static function printProjectQuotationTemplates()
    {
        return [
            'template' => [
                self::BAO_GIA_DU_AN_MAU_TONG_HOP_MAU_1,
                self::BAO_GIA_DU_AN_MAU_TONG_HOP_MAU_2,
            ],
            'index' => [
                self::BAO_GIA_DU_AN_TONG_HOP_MAU_1,
                self::BAO_GIA_DU_AN_TONG_HOP_MAU_2,
            ],
            'all' => [
                self::BAO_GIA_DU_AN_TONG_HOP_MAU_1,
                self::BAO_GIA_DU_AN_TONG_HOP_MAU_2,
            ],
            'forApprover' => [
                self::BAO_GIA_DU_AN_TONG_HOP_MAU_1,
                self::BAO_GIA_DU_AN_TONG_HOP_MAU_2,
            ],

        ];
    }

    public static function getInlandBuyContract2Templates()
    {
        return self::whereIn('id', [
            self::HOP_DONG_MUA_TRONG_NUOC_MOI,
        ])->get();
    }
}
