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
            <td colspan="{{ $data['COLSPAN'] }}" style="text-align: center; align-item: center;"><img alt="" width="1280" src="{{safeImage($data['HEADER'])}}"/></td>
        </tr>
        <tr class="">
            <td colspan="{{ $data['COLSPAN'] }}" style="text-align: center; font-weight: bold; font-size: 20px; text-transform: uppercase;">{{ $data['TITLE']}}
            </td>
        </tr>
        @if (isset($data['detail']) && $data['detail'])
        <tr class="no-border">
            <td colspan="{{ $data['COLSPAN'] }}" style="text-align: center;">Số phiếu: {{ $data['SO_PHIEU'] }}</td>
        </tr>
        <tr class="no-border">
            <td colspan="1" style="font-weight: bold;">Kho vật lý: </td>
            <td colspan="3">{{  $data['KHO_VAT_LY'] }}</td>
            <td colspan="2" style="font-weight: bold;">Kho xuất: </td>
            <td colspan="3">{{  $data['KHO_XUAT'] }}</td>
        </tr>
        <tr class="no-border">
            <td colspan="1" style="font-weight: bold;">Kho nhập: </td>
            <td colspan="3">{{  $data['KHO_NHAP'] }}</td>
            <td colspan="2" style="font-weight: bold;">Ghi chú: </td>
            <td colspan="3">{{  $data['GHI_CHU'] }}</td>
        </tr>
        @endif
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

<table class="table" style="width:100%">
    <thead>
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
            <td colspan="{{ $colspan }}" style="text-align: center;"><b></b></td>
            <td colspan="{{ $colspan }}" style="text-align: center; font-weight: bold;"><b>Người lập</b></td>
        </tr>
        <tr>
            <td colspan="{{ $colspan }}" style="text-align: center;"></td>
            <td colspan="{{ $colspan }}" style="text-align: center;">(Ký, họ tên)</td>
        </tr>
    </thead>
</table>

</body>
</html>
