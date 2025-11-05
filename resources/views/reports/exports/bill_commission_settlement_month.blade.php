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
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">CHI TIẾT QUYẾT TOÁN HOA HỒNG THÁNG {{$data['SO_PHIEU']}}</td>

    </tr>
    <tr>
        <td colspan="2" style="font-weight: bold">Đến ngày:</td>
        <td colspan="2">{{$data['DEN_NGAY']}}</td>
        <td colspan="2" style="font-weight: bold">Phòng ban:</td>
        <td colspan="2">{{$data['PHONG_BAN']}}</td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight: bold">Ngày hạch toán:</td>
        <td colspan="2">{{$data['NGAY_HACH_TOAN']}}</td>

        <td colspan="2" style="font-weight: bold">Bộ phận:</td>
        <td colspan="2">{{$data['BO_PHAN']}}</td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight: bold">Ghi chú:</td>
        <td colspan="2">{{$data['GHI_CHU']}}</td>
    </tr>
    </thead>
</table>


{!! $data['CHI_TIET'] !!}

</body>
</html>
