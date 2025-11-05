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
            <td colspan="14"><img alt="" width="640" height="100" src="{{safeImage($data['HEADER'])}}"/></td>
        </tr>
        <tr class="">
            <td colspan="14" style="text-align: center; font-weight: bold; font-size: 20px; text-transform: uppercase;">{{ $data['TITLE']}}
            </td>
        </tr>
        <tr class="no-border">
            <td colspan="14" style="text-align: center;">Số phiếu: {{ $data['SO_PHIEU'] }}</td>
        </tr>
        <tr class="no-border">
            <td colspan="14" style="text-align: center;">Ngày lập: {{ $data['NGAY_LAP'] }}</td>
        </tr>
        <tr class="no-border">
            <td colspan="5">Từ ngày: {{  $data['TU_NGAY'] }}</td>
            <td colspan="4">Đến ngày: {{ $data['DEN_NGAY'] }}</td>
            <td colspan="5">Kho vật lý: {{ $data['KHO'] }}</td>
        </tr>
        <tr class="no-border">
            <td colspan="14">Phiếu kiểm kê: {{  $data['PHIEU_KIEM_KE'] }}</td>
        </tr>
        <tr class="no-border">
            <td colspan="14">Ghi chú: {{  $data['GHI_CHU'] }}</td>
        </tr>
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

</body>
</html>
