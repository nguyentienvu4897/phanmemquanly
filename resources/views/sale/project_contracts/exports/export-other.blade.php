<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
<table style="width:100%">
    <tr>
        <td colspan="7" style="font-size: 15px; font-weight: bold; vertical-align: center; text-align: center">Phụ lục hợp đồng</td>
    </tr>
    <tr>
        <td colspan="7" style="vertical-align: center; text-align: center">
            <i>(Kèm theo và là một phần không thể tách rời của HĐKT số {{$contract->code}} ký ngày ... tháng ... năm ...)</i>
        </td>
    </tr>
    <tr>
        <td style="vertical-align: center;border: 1px solid black"><b>STT</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Chi phí</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Giảm giá</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Thành tiền</b></td>
    </tr>
    @foreach($costs as $index => $cost)
        <tr>
            <td style="vertical-align: center; border: 1px solid black; width: 5px">{{$index + 1}}</td>
            <td style="vertical-align: center; border: 1px solid black; width: 15px; word-wrap: break-word">
                {{$cost->name}}
            </td>
            <td style="vertical-align: center; border: 1px solid black; width: 9px">{{formatCurrency($cost->value_discount)}}</td>
            <td style="vertical-align: center; border: 1px solid black; width: 11px">{{formatCurrency($cost->value_before_vat)}}</td>
        </tr>
    @endforeach
    <tr>
        <td colspan="4">*Ghi chú</td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: center"><b>ĐẠI DIỆN BÊN MUA</b></td>
        <td></td>
        <td colspan="2" style="text-align: center"><b>ĐẠI DIỆN BÊN BÁN</b></td>
    </tr>
</table>
</body>
</html>
