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
        <td colspan="{{ $data['COLSPAN'] }}" style="text-align: center"><img alt="" width="1460" src="{{safeImage($data['HEADER'])}}"/>
        </td>
    </tr>
    <tr class="">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-weight: bold; font-size: 20px">CHI TIẾT BẢNG TỔNG HỢP THU NHẬP TỪ BÁN HÀNG</td>
    </tr>
    <tr class="">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-weight: bold; font-size: 18px">NHÂN VIÊN: {{ $data['NHAN_VIEN'] }}</td>
    </tr>
    <tr class="no-border">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-weight: bold; font-size: 10px">Từ ngày: {{date('d/m/Y', strtotime($request->date_from))}} Đến ngày: {{date('d/m/Y', strtotime($request->date_to))}}</td>
    </tr>
    </thead>
</table>


{!! $data['CHI_TIET'] !!}

</body>
</html>
