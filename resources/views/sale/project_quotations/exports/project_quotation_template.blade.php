<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
<table style="width:100%">
    <tr>
        <td colspan="15" style="font-size: 15px; font-weight: bold; vertical-align: center; text-align: center">
            Danh sách báo giá mẫu tổng hợp
        </td>
    </tr>
    <br>
    <tr>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 30px" >STT</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 200px" >Tên mẫu báo giá</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 200px" >Số báo giá</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Tổng thanh toán</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Ngày lập</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Người lập</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Ngày sửa</th>
    </tr>

    @foreach($data as $index => $item)
        <tr>
            <td style="border: 1px solid black">{{ $index + 1 }}</td>
            <td style="border: 1px solid black">{{ $item->template_quotation_name }}</td>
            <td style="border: 1px solid black">{{ $item->code }}</td>
            <td style="border: 1px solid black">{{ formatCurrency($item->payed_cost) }}</td>
            <td style="border: 1px solid black">{{ $item->created_at->format('d/m/Y') }}</td>
            <td style="border: 1px solid black">{{ $item->employee_create->fullname }}</td>
            <td style="border: 1px solid black">{{ $item->updated_at->format('d/m/Y') }}</td>
        </tr>
    @endforeach
</table>
</body>
</html>
