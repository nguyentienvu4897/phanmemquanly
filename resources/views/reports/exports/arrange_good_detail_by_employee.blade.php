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
        <td colspan="9" style="text-align: right"><img alt="" width="1390" src="{{safeImage($data['HEADER'])}}" /></td>
    </tr>

    <tr class="">
        <td colspan="9" style="text-align: center; font-weight: bold; font-size: 20px">BÁO CÁO CHI TIẾT CẨU HÀNG - BỐC XẾP THEO NHÂN VIÊN</td>
    </tr>

    <tr class="no-border">
        <td colspan="9" style="text-align: center">Từ ngày: {{ $data['TU_NGAY'] }} Đến ngày: {{ $data['DEN_NGAY'] }}</td>
    </tr>
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

<table class="table" style="width:100%">
    <thead>
    <tr>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="3" style="vertical-align: center; text-align: center;">Ngày {{ date('d') }} Tháng {{ date('m') }} Năm {{ date('Y') }}</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="3" style="vertical-align: center; text-align: center;"><b>Người lập</b></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="3" style="vertical-align: center; text-align: center;"><b>(Ký, họ tên)</b></td>
    </tr>
    </thead>
</table>

</body>
</html>
