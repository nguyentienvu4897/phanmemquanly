<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table class="table" style="width:100%">
    <thead>
    <tr class="">
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] : 9 }}" style="text-align: center"><img alt="" width="1300" src="{{safeImage($data['HEADER'])}}"/>
        </td>
    </tr>
    <tr class="">
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] : 9 }}" style="text-align: center; font-weight: bold; font-size: 20px">{{ $data['TITLE'] }}
        </td>
    </tr>
    @if (isset($data['TU_NGAY']) && isset($data['DEN_NGAY']))
    <tr class="no-border">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: left; font-weight: bold; font-size: 10px">Từ ngày: {{$data['TU_NGAY']}} Đến ngày: {{$data['DEN_NGAY']}}</td>
    </tr>
    @endif
    @if (isset($data['type']) && ($data['type'] == 'delivery_international_general'))
    <tr class="no-border">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-size: 10px">Số phiếu: {{$data['SO_PHIEU']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-size: 10px">Ngày lập: {{$data['NGAY_LAP']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>YCBG vận chuyển:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['YCBG']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Nhà cung cấp đề xuất:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['NHA_CUNG_CAP']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Đơn vị tiền:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['DON_VI_TIEN']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Hợp đồng nhập khẩu:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['HOP_DONG']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Invoice:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['INVOICE']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Cảng xuất:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['CANG_XUAT']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Cảng nhập:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['CANG_NHAP']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Thời gian giao:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['DELIVERY_TIME']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Điều khoản giao hàng:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['DIEU_KHOAN']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Địa chỉ lấy hàng:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['DELIVERY_ADDRESS']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Phương thức giao:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['PHUONG_THUC']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Hạn báo giá:</b></td>
        <td colspan="{{($data['COLSPAN'] / 3 / 2)}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['HAN_BAO_GIA']}}</td>
    </tr>
    <tr class="no-border">
        <td style="vertical-align: center; word-wrap: break-word; text-align: left;"><b>Ghi chú:</b></td>
        <td colspan="{{$data['COLSPAN'] - 1}}" style="vertical-align: center; word-wrap: break-word; text-align: left;">{{$data['GHI_CHU']}}</td>
    </tr>
    @endif
    @if (isset($data['type']) && ($data['type'] == 'delivery_international_order'))
    <tr class="no-border">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-size: 10px">Số phiếu: {{$data['SO_PHIEU']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-size: 10px">Ngày lập: {{$data['NGAY_LAP']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{($data['COLSPAN'] / 3)}}" style="text-align: left;">Tổng hợp giá vận chuyển: {{$data['TONG_HOP_GVC']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3)}}" style="text-align: left;">NCC vận chuyển: {{$data['NHA_CUNG_CAP']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3)}}" style="text-align: left;">Đơn vị tiền: {{$data['DON_VI_TIEN']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{($data['COLSPAN'] / 3)}}" style="text-align: left;">Hợp đồng nhập khẩu: {{$data['HOP_DONG']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3)}}" style="text-align: left;">Invoice: {{$data['INVOICE']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3)}}" style="text-align: left;">Cảng xuất: {{$data['CANG_XUAT']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{($data['COLSPAN'] / 3)}}" style="text-align: left;">Cảng nhập: {{$data['CANG_NHAP']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3)}}" style="text-align: left;">Thời gian giao: {{$data['DELIVERY_TIME']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3)}}" style="text-align: left;">Điều khoản giao hàng: {{$data['DIEU_KHOAN']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{($data['COLSPAN'] / 3)}}" style="text-align: left;">Địa chỉ lấy hàng: {{$data['DELIVERY_ADDRESS']}}</td>
        <td colspan="{{($data['COLSPAN'] / 3)}}" style="text-align: left;">Phương thức giao: {{$data['PHUONG_THUC']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: left;">Ghi chú: {{$data['GHI_CHU']}}</td>
    </tr>
    @endif
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

<table class="table" style="width:100%">
    <thead>
        <tr>
            <td colspan="2"><b>BAN KIỂM SOÁT</b></td>
            <td colspan="2" style="text-align: center"><b>TRƯỞNG PHÒNG</b></td>
            <td colspan="2" style="text-align: center"><b>NGƯỜI ĐỀ NGHỊ</b></td>
        </tr>
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr>
            <td colspan="2">{{$data['BAN_KIEM_SOAT']}}</td>
            <td colspan="2" style="text-align: center"><b>{{$data['TRUONG_PHONG']}}</b></td>
            <td colspan="2" style="text-align: center"><b>{{$data['NGUOI_DE_NGHI']}}</b></td>
        </tr>
    </thead>
</table>
</body>
</html>
