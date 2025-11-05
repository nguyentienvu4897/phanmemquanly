<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<div>
    <table style="width:100%">
        <tr>
            <td colspan="8" style="text-align: center"><img alt="" width="1260" src="{{safeImage($data['HEADER'])}}"/></td>
        </tr>
        <tr>
            <td colspan="8" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">{{ $data['TITLE'] }}
            </td>
        </tr>
    </table>
</div>


{!! $data['CHI_TIET'] !!}

</body>
</html>
