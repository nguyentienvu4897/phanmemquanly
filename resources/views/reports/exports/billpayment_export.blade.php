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
            <td colspan="9"></td>
        </tr>
        <tr>
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">PHIẾU CHI TIỀN
            </td>
        </tr>
        <tr>
            <td colspan="9" style="vertical-align: center; text-align: center"><i>Ngày {{$data['NGAY']}}
                    Tháng {{$data['THANG']}} Năm {{$data['NAM']}}</i></td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Số phiếu đề nghị:</td>
            <td colspan="2">{{$data['SO_PHIEU_DE_NGHI']}}</td>

            <td colspan="2" style="font-weight: bold">Người đề nghị:</td>
            <td colspan="2">{{$data['NGUOI_DE_NGHI']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Loại thanh toán:</td>
            <td colspan="2">{{$data['LOAI_THANH_TOAN']}}</td>

            <td colspan="2" style="font-weight: bold">Phòng ban:</td>
            <td colspan="2">{{ $data['PHONG_BAN']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Người nhận tiền:</td>
            <td colspan="2">{{$data['NGUOI_NHAN_TIEN']}}</td>

            <td colspan="2" style="font-weight: bold">Ngày lập:</td>
            <td colspan="2">{{$data['NGAY_LAP']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Lý do chi:</td>
            <td colspan="2">{{$data['LY_DO_CHI']}}</td>

            <td colspan="2" style="font-weight: bold">Ngày hạch toán:</td>
            <td colspan="2">{{$data['NGAY_HACH_TOAN']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Tài khoản có:</td>
            <td colspan="2">{{$data['TAI_KHOAN_CO'] ?? ''}}</td>

            <td colspan="2" style="font-weight: bold">Tỷ giá:</td>
            <td colspan="2">{{$data['TY_GIA']}}</td>
        </tr>

    </table>
</div>

<div>

    {!! $data['CHI_TIET'] !!}

</div>
</body>
</html>
