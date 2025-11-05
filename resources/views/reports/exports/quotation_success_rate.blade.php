<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table style="width: 100%">
    <tr>
        <td style="border: 1px solid black"><b>STT</b></td>
        <td style="border: 1px solid black"><b>Mã NV</b></td>
        <td style="border: 1px solid black"><b>Tên NV</b></td>
        <td style="border: 1px solid black"><b>SL báo giá</b></td>
        <td style="border: 1px solid black"><b>SL hợp đồng</b></td>
        <td style="border: 1px solid black"><b>Tỉ lệ thành công</b></td>
    </tr>
    @foreach($data as $index => $val)
        <tr>
            <td style="border: 1px solid black">{{ $index + 1 }}</td>
            <td style="border: 1px solid black; width: 230px">{{ $val->employee_code }}</td>
            <td style="border: 1px solid black; width: 230px">{{ $val->employee_name }}</td>
            <td style="border: 1px solid black">{{ number_format($val->quotation_qty) }}</td>
            <td style="border: 1px solid black">{{ number_format($val->contract_qty) }}</td>
            <td style="border: 1px solid black">{{ formatCurrency($val->rate, 2) }} %</td>

        </tr>
    @endforeach
</table>


</body>
</html>
