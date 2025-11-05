<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>

<table style="width:100%">
    <tr>
        <td colspan="8"><img alt="" width="1120" src="{{safeImage($data['HEADER'])}}"/></td>
    </tr>
    <tr class="">
        <td colspan="8" style="text-align: center; font-weight: bold; font-size: 20px">BÁO CÁO DANH SÁCH HÀNG GIỮ</td>
    </tr>
</table>
{!! $data['CHI_TIET'] !!}
</body>
</html>
