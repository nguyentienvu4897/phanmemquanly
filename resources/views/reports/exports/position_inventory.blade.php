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
            <td colspan="{{ $data['COLSPAN'] }}" style="text-align: center; align-item: center;"><img alt="" width="1460" src="{{safeImage($data['HEADER'])}}"/></td>
        </tr>
        <tr class="">
            <td colspan="{{ $data['COLSPAN'] }}" style="text-align: center; font-weight: bold; font-size: 20px; text-transform: uppercase;">{{ $data['TITLE']}}
            </td>
        </tr>
        <tr class="no-border">
            <td colspan="{{ $data['COLSPAN'] }}" style="text-align: center;">Số phiếu: {{ $data['SO_PHIEU'] }}</td>
        </tr>
        <tr class="no-border">
            <td colspan="{{ $data['COLSPAN'] }}" style="text-align: center;">Ngày kiểm kê: {{ $data['NGAY_KIEM_KE'] }}</td>
        </tr>
        <tr class="no-border">
            @if (isset($data['KE_HOACH_KIEM_KE']))
            <td colspan="4">Kế hoạch kiểm kê: {{  $data['KE_HOACH_KIEM_KE'] }}</td>
            <td colspan="3">Kho vật lý: {{  $data['KHO'] }}</td>
            <td colspan="4">Hội đồng kiểm kê: {!! $data['HOI_DONG_KIEM_KE'] !!}</td>
            @else
            <td colspan="4">Kho vật lý: {{  $data['KHO'] }}</td>
            <td colspan="7">Hội đồng kiểm kê: {!! $data['HOI_DONG_KIEM_KE'] !!}</td>
            @endif
        </tr>
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

<table class="table" style="width:100%">
    <thead>
        <tr>
            <td colspan="2">
                <b>Nhận xét, đánh giá:</b>
            </td>
            @if (isset($data['NHAN_XET']))
            <td colspan="{{ $data['COLSPAN'] }}">
                {{ $data['NHAN_XET'] }}
            </td>
            @endif
        </tr>
        <tr></tr>
        <tr></tr>
        <tr></tr>
        @php
            $colspan = $data['COLSPAN'] / 2;
        @endphp
        <tr>
            <td colspan="{{ $colspan }}" style="text-align: center;"></td>
            <td colspan="{{ $colspan }}" style="text-align: center;">Ngày...Tháng...Năm...</td>
        </tr>
        <tr>
            <td colspan="{{ $colspan }}" style="text-align: center;"><b>Hội đồng kiểm kê</b></td>
            <td colspan="{{ $colspan }}" style="text-align: center;"><b>Trưởng bộ phận kho</b></td>
        </tr>
        <tr>
            <td colspan="{{ $colspan }}" style="text-align: center;">(Ký, họ tên)</td>
            <td colspan="{{ $colspan }}" style="text-align: center;">(Ký, họ tên)</td>
        </tr>
    </thead>
</table>

</body>
</html>
