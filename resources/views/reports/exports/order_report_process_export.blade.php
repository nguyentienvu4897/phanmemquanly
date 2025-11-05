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
        <td colspan="15" style="text-align: center"><img alt="" width="1460px" src="{{safeImage($data['HEADER'])}}"/>
        </td>
    </tr>
    <tr class="">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">BÁO CÁO TIẾN ĐỘ ĐẶT HÀNG THEO NHÂN VIÊN</td>

    </tr>
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 10px">Từ ngày: {{$request->date_from}} Đến ngày: {{$request->date_to}}</td>
    </tr>
    </thead>
</table>


{!! $data['CHI_TIET'] !!}

<table style="width:100%">
    <tr></tr>
    <tr>
        <td colspan="11" style="font-weight: bold"></td>
        <td colspan="3">Ngày.....Tháng.....Năm.....</td>
    </tr>
    <tr></tr>
    <tr>
        <td></td>
        <td style="height: 50px;" colspan="2">BAN GIÁM ĐỐC <br> (ký, họ tên)</td>
        <td colspan="8" style="font-weight: bold"></td>
        <td style="height: 50px;" colspan="2">NGƯỜI LẬP PHIẾU <br>(ký, họ tên)</td>
    </tr>

</table>

</body>
</html>
