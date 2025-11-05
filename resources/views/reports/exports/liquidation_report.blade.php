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
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 25px">Báo cáo hàng thúc đẩy bán
        </td>
    </tr>

    <tr>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 47px">Tên hàng hóa</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 42px">Mã hàng</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 42px">Model</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 16px">Đơn vị</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 18px">Thương hiệu</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 18px">Số lượng</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 25px">Đơn giá</th>
    </tr>

    </thead>

    <tbody>
    @foreach($data as $item)
        <tr>
            <td style="border: 1px solid black">{{$item->product_name}}</td>
            <td style="border: 1px solid black">{{$item->product_code}}</td>
            <td style="border: 1px solid black; text-align: left">{{$item->model}}</td>
            <td style="border: 1px solid black">{{$item->units()->count() ? $item->units->first()->name : ''}}</td>
            <td style="border: 1px solid black">{{$item->brand}}</td>
            <td style="text-align: center; border: 1px solid black">{{$item->total_qty}}</td>
            <td style="text-align: right; border: 1px solid black">
                <?php
                $price = 0;
                if ($item->units()->count()) {
                    $price_type = $item->units->first()->prices()->where('price_type_id', 1)->first();
                    if (!$price_type) $price = 0;
                    $price = $price_type->price * (100 - $item->rate_liquidation) / 100;
                }
                ?>
                {{number_format($price)}}
            </td>
        </tr>
    @endforeach
    </tbody>

</table>
</body>
</html>
