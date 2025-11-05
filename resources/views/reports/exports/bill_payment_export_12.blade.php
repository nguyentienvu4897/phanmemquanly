<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<div>

    <table style="width:100%">
        <tr>
            <td colspan="7"><img alt="" width="840" src="{{safeImage($data['HEADER'])}}"/></td>
        </tr>
        <tr>
            <td colspan="4" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">PHIẾU CHI TIỀN</td>

        </tr>
        <tr>
            <td colspan="4" style="vertical-align: center; text-align: center"><i>Ngày {{$data['NGAY']}}
                    Tháng {{$data['THANG']}} Năm {{$data['NAM']}}</i></td>
            <td colspan="3">{!!$data['LIEN']!!}</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Họ và tên người nhận tiền:</td>
            <td colspan="5">{{$data['NGUOI_NHAN_TIEN']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Đơn vị:</td>
            <td colspan="5">{{$data['KHACH_HANG']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Địa chỉ:</td>
            <td colspan="5">{{$data['DIA_CHI']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Lý do chi:</td>
            <td colspan="5">{{$data['LY_DO_CHI']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Số tiền thực chi:</td>
            <td colspan="5">{{ $data['SO_TIEN_THUC_CHI']}} </td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Bằng chữ:</td>
            <td colspan="5">{{$data['BANG_CHU']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Kèm theo 01 Chứng từ gốc:</td>
            <td colspan="5">{{$data['SO_PHIEU_DNTT']}} - {{$data['NGAY_LAP_DNTT']}}</td>
        </tr>

    </table>
</div>

<div>

    {!! $data['CHI_TIET'] !!}

</div>

<table style="width:100%">
    <tr></tr>
    <tr>
        <td colspan="4" style="font-weight: bold"></td>
        <td colspan="3">Ngày {{$data['NGAY']}} Tháng {{$data['THANG']}} Năm {{$data['NAM']}}</td>
    </tr>
    <tr></tr>
    <tr>
        <td style="height: 50px;" colspan="2">BAN GIÁM ĐỐC <br> (ký, họ tên đóng dấu)</td>
        <td style="height: 50px;" colspan="1">KẾ TOÁN TRƯỞNG <br>(ký, họ tên)</td>
        <td style="height: 50px;" colspan="1">NGƯỜI NHẬN TIỀN <br>(ký, họ tên)</td>
        <td style="height: 50px;" colspan="2">NGƯỜI LẬP PHIẾU <br>(ký, họ tên)</td>
        <td style="height: 50px;" colspan="1">THỦ QUỸ <br>(ký, họ tên)</td>
    </tr>
!!  <tr>
        <td style="height: 50px;" colspan="2">{!! $data['BAN_GIAM_DOC'] ?? '' !!}</td>
        <td style="height: 50px;" colspan="1">{!! $data['KE_TOAN_TRUONG'] ?? '' !!}</td>
        <td style="height: 50px;" colspan="1">{!! $data['NGUOI_NHAN_TIEN'] ?? '' !!}</td>
        <td style="height: 50px;" colspan="2">{!! $data['NGUOI_LAP_PHIEU'] ?? '' !!}</td>
        <td style="height: 50px;" colspan="1">{!! $data['THU_QUY'] ?? '' !!}</td>
    </tr>

</table>
</body>
</html>
