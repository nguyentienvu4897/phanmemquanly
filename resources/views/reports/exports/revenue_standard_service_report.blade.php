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
        <td colspan="{{$data['COLSPAN']}}" style="text-align: center"><img alt="" width="{{$data['WIDTH'] ?? 1460}}" src="{{safeImage($data['HEADER'])}}"/>
        </td>
    </tr>
    <tr class="">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-weight: bold; font-size: 20px;">{{$data['TITLE']}}
        </td>
    </tr>
    @if (isset($data['TU_NGAY']) && isset($data['DEN_NGAY']))
    <tr class="">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-weight: bold; font-size: 10px">Từ ngày {{ $data['TU_NGAY'] }} Đến ngày {{ $data['DEN_NGAY'] }}
        </td>
    </tr>
    @endif
    @if (isset($data['HOP_DONG']))
    <tr class="">
        <td colspan="{{$data['COLSPAN']}}" style="text-align: center; font-weight: bold; font-size: 10px">Hợp đồng: {{ $data['HOP_DONG'] }}
        </td>
    </tr>
    @endif
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

</body>
</html>
