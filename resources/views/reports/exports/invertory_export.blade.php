<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table class="table" style="width:100%">
    <thead>
    <tr>
        <td colspan="6"><img alt="" width="640" height="100" src="{{safeImage($data['HEADER'])}}"/></td>
    </tr>
    <tr class="">
        <td colspan="6" style="text-align: center; font-weight: bold; font-size: 25px">Kiểm kê kho theo hàng hóa
        </td>
    </tr>
    <tr class="no-border">
        <td colspan="3">Số phiếu: {{ $data['CODE'] }}</td>
        <td colspan="3">Ngày kiểm kê: {{ $data['NGAY_KIEM_KE'] }}</td>
    </tr>
    <tr class="no-border">
        <td colspan="3">Kho: {{  $data['KHO'] }}</td>
        <td colspan="3">Ghi chú: {{ $data['NGAY_KIEM_KE'] }}</td>
    </tr>
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

</body>
</html>
