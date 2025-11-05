<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
@if (!isset($data['HEADER_FILE_IMPORT_INVOICE']))
<table class="table" style="width:100%">
    <thead>
        <tr class="">
            <td colspan="{{$data['COLSPAN'] ?? 15}}" style="text-align: center; font-weight: bold; font-size: 25px">{{$data['TILTLE'] ?? 'Báo cáo danh sách khách hàng cần liên hệ chăm sóc'}}
            </td>
        </tr>
    </thead>
</table>
@endif

{!! $data['CHI_TIET'] !!}

</body>
</html>
