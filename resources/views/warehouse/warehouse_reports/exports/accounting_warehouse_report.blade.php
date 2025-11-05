<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
                <td colspan="8" style="font-size: 15px; font-weight: bold; vertical-align: center; text-align: center">Báo cáo tồn kho kế toán
                </td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: left; font-weight: bold;">
                    Bộ lọc
                </td>
            </tr>
            <tr>
                <td colspan="4" style="text-align: left;">
                    Tính đến ngày: {{ $filter['to_date'] }}
                </td>
                <td colspan="4" style="text-align: left;">
                    Model: {{ $filter['model'] }}
                </td>
            </tr>
            <tr>
                <td colspan="4" style="text-align: left;">
                    Tên hàng: {{ $filter['product_name'] }}
                </td>
                <td colspan="4" style="text-align: left;">
                    Mã hàng: {{ $filter['product_code'] }}
                </td>
            </tr>
            <tr>
                <td colspan="4" style="text-align: left;">
                    Thương hiệu: {{ $filter['brand'] }}
                </td>
                <td colspan="4" style="text-align: left;">
                    Nhóm hàng hóa: {{ $filter['group'] }}
                </td>
            </tr>
            <tr>
                <td colspan="4" style="text-align: left;">
                    Loại hàng hóa: {{ $filter['product_type'] }}
                </td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: left;">
                    Kho: {{ implode(', ', $filter['warehouses']) }}
                </td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: left; font-weight: bold;">
                </td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: left; font-weight: bold;">
                    Chi tiết
                </td>
            </tr>
            <tr>
                <td style="vertical-align: center;border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Tên hàng hóa</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Mã hàng</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Model</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Thương hiệu</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Đơn vị</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Tồn cuối</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Dư cuối</b></td>
            </tr>
            @foreach($data['HANG_HOA'] as $index => $product)
            <tr>
                <td style="vertical-align: center; border: 1px solid black; width: 95px">{{$index + 1}}</td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px; word-wrap: break-word">
                    {{$product->product_name}}
                </td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px">
                    {{$product->product_code}}
                </td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px">{{$product->model}}</td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px">{{$product->brand}}</td>
            <td style="vertical-align: center; border: 1px solid black; width: 220px">{{$product->units[0]->name}}</td>
                <td style="vertical-align: center; text-align: right; border: 1px solid black; width: 220px">{{formatCurrency($product->total_qty)}}</td>
                <td style="vertical-align: center; text-align: right; border: 1px solid black; width: 220px">{{formatCurrency($product->value_after)}}</td>
            </tr>
            @endforeach
        </table>
    </body>
</html>
