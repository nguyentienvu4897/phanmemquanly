<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table class="table" style="width:100%">
    <thead>
        <tr >
            <td colspan="6" style="text-align: right"><img alt="" width="1460" src="{{safeImage($data['HEADER'])}}" /></td>
        </tr>
        <tr class="">
            <td colspan="6" style="text-align: center; font-weight: bold; font-size: 20px">Danh sách chờ quyết toán hợp đồng
            </td>
        </tr>
        <tr class="no-border">
            <td colspan="6" style="text-align: center">Ngày {{ $data['NGAY'] }} Tháng {{ $data['THANG'] }} Năm {{ $data['NAM'] }}</td>
        </tr>
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

</body>
</html>
