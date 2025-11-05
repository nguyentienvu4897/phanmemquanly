<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
{{--<table class="table" style="width:100%">--}}
{{--    <thead>--}}
{{--    <tr class="">--}}
{{--        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">Chi tiết hợp đồng vận chuyển</td>--}}
{{--    </tr>--}}
{{--    <tr class="no-border">--}}
{{--        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 10px">Khách hàng: {{$customers->implode('name', ', ')}}</td>--}}
{{--    </tr>--}}
{{--    <tr class="no-border">--}}
{{--        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 10px">Thời gian: {{\Carbon\Carbon::parse($request->startDate)->format('d/m/Y')}} - {{\Carbon\Carbon::parse($request->endDate)->format('d/m/Y')}} </td>--}}
{{--    </tr>--}}
{{--    </thead>--}}
{{--</table>--}}


{!! $data['CHI_TIET'] !!}

</body>
</html>
