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
            <td colspan="{{ $data['COLSPAN'] }}" style="text-align: center"><img alt="" width="{{$data['WIDTH'] ?? 1460}}" src="{{safeImage($data['HEADER'])}}"/>
            </td>
        </tr>
        <tr class="">
            <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-weight: bold; font-size: 20px">{{$data['TITLE']}}</td>
        </tr>
        <tr class="no-border">
            <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-weight: bold; font-size: 10px">Từ ngày {{date('d/m/Y', strtotime($request->startDate))}} đến ngày {{date('d/m/Y', strtotime($request->endDate))}}</td>
        </tr>
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

<table class="table" style="width:100%">
    <thead>
        <tr></tr>
        @php
            $colspan = $data['COLSPAN'] / 2;
        @endphp
        <tr>
            <td colspan="{{ $colspan }}" style="text-align: center;"></td>
            <td colspan="{{ $colspan }}" style="text-align: center;">Ngày.....Tháng.....Năm.....</td>
        </tr>
        <tr>
            <td colspan="{{ $colspan }}" style="text-align: center;"></td>
            <td colspan="{{ $colspan }}" style="text-align: center;"><b>Người lập</b></td>
        </tr>
        <tr>
            <td colspan="{{ $colspan }}" style="text-align: center;"></td>
            <td colspan="{{ $colspan }}" style="text-align: center;">(Ký, họ tên)</td>
        </tr>
    </thead>
</table>

</body>
</html>
