<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
<table style="width:100%">
    <tr class="no-border">
        <td colspan="8" style="text-align: center; font-weight: bold; font-size: 25px">Báo cáo hàng đang về</td>
    </tr>
    <tr>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" rowspan="2">STT</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" rowspan="2">Tên hàng hóa</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" rowspan="2">Mã hàng</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" rowspan="2">Model</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" rowspan="2">Thương hiệu</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" rowspan="2">Đơn vị</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" rowspan="2">Tồn được bán</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" rowspan="2">Tồn đang giữ</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" colspan="2">Hàng đang về (nhập khẩu)</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" colspan="2">Hàng đang về (trong nước)</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" rowspan="2">Hàng đang về (mua ngoài)</th>
    </tr>
    <tr>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" >KD đặt</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" >Tồn kho</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black" >KD đặt</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black">Tồn kho</th>
    </tr>
    @foreach($data as $index => $product)
        <tr>
            <td style="text-align: center; border: 1px solid black">{{ $index + 1}}</td>
            <td style="border: 1px solid black">{{ $product->name }}</td>
            <td style="border: 1px solid black">{{ $product->code }}</td>
            <td style="border: 1px solid black">{{ $product->model }}</td>
            <td style="border: 1px solid black">{{ $product->brand }}</td>
            <td style="border: 1px solid black">{{$product->units->implode('name', ', ')}}</td>
            <td style="border: 1px solid black">{{ $product->display_in_stock ?: '-' }}</td>
            <td style="border: 1px solid black">{{ $product->display_prepick_qty ?: '-'}}</td>
            <td style="border: 1px solid black">{{ $product->display_employee_order ?: '-'}}</td>
            <td style="border: 1px solid black">{{ $product->display_stock_order ?: '-'}}</td>
            <td style="border: 1px solid black">{{ $product->display_inland_employee_order ?: '-'}}</td>
            <td style="border: 1px solid black">{{ $product->display_inland_stock_order ?: '-'}}</td>
            <td style="border: 1px solid black">{{ $product->display_other_employee_order ?: '-'}}</td>

        </tr>
    @endforeach
</table>
</body>
</html>
