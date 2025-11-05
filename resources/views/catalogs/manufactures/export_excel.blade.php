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
        <td rowspan="2" style="text-align: center; border: 1px solid black; word-wrap:break-word; vertical-align: center; font-weight:bold; width: 70px">ID</td>
        <td rowspan="2" style="text-align: center; border: 1px solid black; word-wrap:break-word; vertical-align: center; font-weight:bold; width: 360px">Tên hãng sản xuất</td>
        <td rowspan="2" style="text-align: center; border: 1px solid black; word-wrap:break-word; vertical-align: center; font-weight:bold; width: 100px">Mã</td>
        @foreach ($companies as $company)
        <td colspan="2" style="text-align: center; border: 1px solid black; word-wrap:break-word; vertical-align: center; font-weight:bold;">{{$company->name}}</td>
        @endforeach
    </tr>
    <tr>
        @foreach ($companies as $company)
        <td style="text-align: center; border: 1px solid black; word-wrap:break-word; vertical-align: center; font-weight:bold; width: 180px">Kế hoạch mua hàng</td>
        <td style="text-align: center; border: 1px solid black; word-wrap:break-word; vertical-align: center; font-weight:bold; width: 180px">Đại diện hãng</td>
        @endforeach
    </tr>
    </thead>
    <tbody>
        @foreach ($data as $index=>$item)
        <tr>
            <td style="border: 1px solid black; word-wrap:break-word; vertical-align: center; text-align: center">{{$index + 1}}</td>
            <td style="border: 1px solid black; word-wrap:break-word; vertical-align: center;">{{$item->name}}</td>
            <td style="border: 1px solid black; word-wrap:break-word; vertical-align: center;">{{$item->code}}</td>
            @foreach ($item->config_employees as $config)
            <td style="border: 1px solid black; word-wrap:break-word; vertical-align: center;">{{ $config->deputy ? $config->deputy->full_name : ''}}</td>
            <td style="border: 1px solid black; word-wrap:break-word; vertical-align: center;">{{ $config->represent ? $config->represent->full_name : ''}}</td>
            @endforeach
            @for ($i = 0; $i < (count($companies) - count($item->config_employees)); $i++)
            <td style="border: 1px solid black; word-wrap:break-word; vertical-align: center;"></td>
            <td style="border: 1px solid black; word-wrap:break-word; vertical-align: center;"></td>
            @endfor
        </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>
