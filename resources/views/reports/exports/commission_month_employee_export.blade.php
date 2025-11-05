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
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">BÁO CÁO HOA HỒNG THÁNG THEO NHÂN VIÊN</td>

    </tr>
    @if($request['date_from'] || $request['date_to'])
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 15px">Từ ngày: {{ $request['date_from']  }}, Đến ngày: {{ $request['date_from'] }}</td>
    </tr>
    @endif
    @if($request['month'])
        <tr class="no-border">
            <td colspan="15" style="text-align: center; font-weight: bold; font-size: 15px">Tháng: {{$request['month'] }}</td>
        </tr>
    @endif
    </thead>
</table>


{!! $data['CHI_TIET'] !!}

</body>
</html>
