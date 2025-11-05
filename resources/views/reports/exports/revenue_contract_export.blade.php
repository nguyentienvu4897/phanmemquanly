<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table class="table" style="width:100%">

    <tr>
        <td colspan="15"><img alt="" width="870"    src="{{safeImage($data['HEADER'])}}"/></td>
    </tr>

    <tr class="">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">Báo cáo theo dõi chỉ tiêu KD theo thời gian
        </td>
    </tr>

    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 10px">Từ ngày: {{$request->date_from ?? '' }}  Đến ngày: {{$request->date_to ?? ""}}</td>
    </tr>

</table>

{!! $data['CHI_TIET'] !!}

</body>
</html>
