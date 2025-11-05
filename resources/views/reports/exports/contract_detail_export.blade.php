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
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">Báo cáo chi tiết thực hiện hợp đồng

        </td>
    </tr>
    <tr>
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 12px">Hợp đồng/Đơn hàng: {{$contract->code}}
        </td>
    </tr>
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

</body>
</html>
