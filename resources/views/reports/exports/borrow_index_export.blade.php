<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>

<table style="width:100%">
    <tr>
        <td colspan="15"><img alt="" width="640" height="100" src="{{safeImage($data['HEADER'])}}"/></td>
    </tr>
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">{{$data['title']}}</td>
    </tr>
</table>
{!! $data['CHI_TIET'] !!}
</body>
</html>
