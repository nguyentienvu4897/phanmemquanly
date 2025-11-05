<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
                <td colspan="9"><img alt="" width="640" src="{{safeImage($data['HEADER'])}}"/></td>
            </tr>
            <tr>
                <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">BÁO GIÁ THIẾT BỊ</td>
            </tr>
            <tr>
                <td colspan="9" style="vertical-align: center; text-align: center"><i>No: {{$data['SO_BAO_GIA']}}</i></td>
            </tr>
            <tr>
                <td colspan="2" style="font-weight: bold">Kính gửi (Ông/Bà):</td>
                <td colspan="2">{{$data['TEN_KHACH_HANG']}}</td>
                <td colspan="2" style="font-weight: bold">Ngày báo giá: </td>
                <td colspan="3">{{$data['NGAY_BAO_GIA']}}</td>
            </tr>
            <tr>
                <td colspan="2" style="font-weight: bold">Tên đơn vị:</td>
                <td colspan="2">{{$data['TEN_DON_VI']}}</td>
                <td colspan="2" style="font-weight: bold">Người báo giá:</td>
                <td colspan="3">{{$data['NGUOI_BAO_GIA']}}</td>
            </tr>
            <tr>
                <td rowspan="2" colspan="2" style="font-weight: bold; vertical-align: center;">Địa chỉ:</td>
                <td rowspan="2" colspan="2" style="vertical-align: center; word-wrap: break-word">{{$data['DIA_CHI']}}</td>
                <td colspan="2" style="font-weight: bold">Điện thoại:</td>
                <td colspan="3">{{$data['DIEN_THOAI_NGUOI_BAO_GIA']}}</td>
            </tr>
            <tr>
                <td colspan="2" style="font-weight: bold">Email:</td>
                <td colspan="3">{{$data['EMAIL_NGUOI_BAO_GIA']}}</td>
            </tr>
            <tr>
                <td colspan="2" style="font-weight: bold">ĐT/Email:</td>
                <td colspan="2">{{$data['LIEN_HE']}}</td>
                <td colspan="2" style="font-weight: bold">Hiệu lực báo giá:</td>
                <td colspan="3">{{$data['HIEU_LUC_BAO_GIA']}}</td>
            </tr>
            <tr>
                <td colspan="9" style="height: 35px; vertical-align: center;">
                    <strong><i>Như đã trao đổi với quý khách, chúng tôi xin gửi tới quý ngài báo giá thiết bị và dịch vụ như sau:</i></strong>
                </td>
            </tr>
            <tr>
                <td style="text-align: center; width: 94px"><b>No</b></td>
                <td colspan="2" style="text-align: center; width: 220px"><b>Tên sản phẩm</b></td>
                <td style="text-align: center; width: 220px"><b>Model (Code)</b></td>
                <td style="text-align: center; width: 220px"><b>SL</b></td>
                <td style="text-align: center; width: 220px"><b>Đơn giá</b></td>
                <td style="text-align: center; width: 220px"><b>Thành tiền</b></td>
                <td style="text-align: center; width: 220px; word-wrap: break-word"><b>Bảo hành</b></td>
                <td style="text-align: center; width: 220px"><b>Hình ảnh</b></td>
            </tr>
            {!! $data['CHI_TIET_BAO_GIA'] !!}
            <tr>
                <td></td>
                <td style="width: 220px"></td>
                <td style="width: 220px"></td>
            </tr>
            <tr>
                <td colspan="4"></td>
                <td colspan="2"><strong>Chi phí vận chuyển:</strong></td>
                <td colspan="3" style="text-align: right">{{$data['CHI_PHI_VAN_CHUYEN']}}</td>
            </tr>
            <tr>
                <td colspan="4"></td>
                <td colspan="2"><strong>Thành tiền:</strong></td>
                <td colspan="3" style="text-align: right">{{$data['THANH_TIEN']}}</td>
            </tr>
			@if ($data['TONG_CHI_PHI'] > 0)
            <tr>
                <td colspan="4"></td>
                <td colspan="2"><strong>Tổng chi phí:</strong></td>
                <td colspan="3" style="text-align: right">{{$data['TONG_CHI_PHI']}}</td>
            </tr>
            @endIf
            <tr>
                <td colspan="4"></td>
                <td colspan="2"><strong>Tổng trước thuế:</strong></td>
                <td colspan="3" style="text-align: right">{{$data['TONG_TRUOC_THUE']}}</td>
            </tr>
            @if ($data['VAT'])
            <tr>
                <td colspan="4"></td>
                <td colspan="2"><strong>Thuế VAT ({{$data['VAT']}}%):</strong></td>
                <td colspan="3" style="text-align: right">{{$data['THUE_VAT']}}</td>
            </tr>
            @endIf
            <tr>
                <td colspan="4"></td>
                <td colspan="2"><strong>Tổng cộng:</strong></td>
                <td colspan="3" style="text-align: right">{{$data['TONG_CONG']}}</td>
            </tr>
            <tr>
                <td colspan="4"></td>
                <td colspan="2"><strong>Bằng chữ:</strong></td>
                <td colspan="3" rowspan="2" style="text-align: right; word-wrap: break-word; vertical-align: top">{{$data['BANG_CHU']}} đồng</td>
            </tr>
            <tr>
                <td colspan="6">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <u><strong>Địa chỉ giao hàng:</strong></u>
                </td>
                <td colspan="5">
                    {{ $data['DIA_CHI_GIAO_HANG'] }}
                </td>
            </tr>
            <tr>
                <td colspan="9">

                </td>
            </tr>
            <tr>
                <td colspan="9">Quý khách cần biết thêm chi tiết hoặc để được tư vấn kỹ hơn xin đừng ngần ngại liên hệ với tôi.</td>
            </tr>
            <tr>
                <td></td>
                <td style="text-align:center" colspan="2">
                    <strong>Đại diện kinh doanh</strong>
                </td>
                <td colspan="3"></td>
                <td style="text-align:center" colspan="3">
                </td>
            </tr>
            <tr>
                <td></td>
                <td colspan="2"></td>
                <td colspan="3"></td>
                <td style="height: 35px" colspan="3">
                </td>
            </tr>
            <tr>
                <td></td>
                <td style="text-align:center; font-weight: bold" colspan="2">
                    {{ $data['NGUOI_BAO_GIA'] }}
                </td>
                <td colspan="3"></td>
                <td style="text-align:center; font-weight: bold" colspan="3">
                </td>
            </tr>
            <tr>
                <td></td>
                <td style="text-align:center; font-weight: bold" colspan="2">
                    {{$data['DIEN_THOAI_NGUOI_BAO_GIA']}}
                </td>
                <td colspan="3"></td>
                <td style="text-align:center" colspan="3">
                </td>
            </tr>
        </table>
    </body>
</html>
