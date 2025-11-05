<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
                <td colspan="7" style="font-size: 15px; font-weight: bold; vertical-align: center; text-align: center">Báo cáo bán hàng
                </td>
            </tr>
            <tr>
                <td colspan="7" style="text-align: left; font-weight: bold;">
                    Bộ lọc
                </td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: left;">
                    Tính đến ngày: {{ $filter['to_date'] }}
                </td>
                <td colspan="4" style="text-align: left;">
                    Model: {{ $filter['model'] }}
                </td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: left;">
                    Tên hàng: {{ $filter['product_name'] }}
                </td>
                <td colspan="4" style="text-align: left;">
                    Mã hàng: {{ $filter['product_code'] }}
                </td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: left;">
                    Thương hiệu: {{ $filter['brand'] }}
                </td>
                <td colspan="4" style="text-align: left;">
                    Nhóm hàng hóa: {{ $filter['group'] }}
                </td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: left;">
                    Loại hàng hóa: {{ $filter['product_type'] }}
                </td>
                <td colspan="4" style="text-align: left;">
                    Nhà cung cấp: {{ $filter['supplier'] }}
                </td>
            </tr>
            <tr>
                <td colspan="7" style="text-align: left;">
                    Kho: {{ implode(', ', $filter['warehouses']) }}
                </td>
            </tr>
            <tr>
                <td colspan="7" style="text-align: left; font-weight: bold;">
                </td>
            </tr>
            <tr>
                <td colspan="7" style="text-align: left; font-weight: bold;">
                    Chi tiết
                </td>
            </tr>
            <tr>
                <td style="vertical-align: center;border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Tên hàng hóa</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Mã hàng</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Đơn vị</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Số lượng</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Đơn giá vốn</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Tiền vốn</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Đơn giá bán</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Tiền bán</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Thuế</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Tổng thu</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Lãi</b></td>
            </tr>
            <tr>
                <th style="vertical-align: center;border: 1px solid black"></th>
                <th style="vertical-align: center;border: 1px solid black; width: 150px"></th>
                <th style="vertical-align: center;border: 1px solid black"></th>
                <th style="vertical-align: center;border: 1px solid black"></th>
                <th style="vertical-align: center;border: 1px solid black">{{ $data['TOTAL']['export_qtys'] }}</th>
                <th style="vertical-align: center;border: 1px solid black"></th>
                <th style="vertical-align: center;border: 1px solid black">{{ $data['TOTAL']['total_export_prices'] }}</th>
                <th style="vertical-align: center;border: 1px solid black"></th>
                <th style="vertical-align: center;border: 1px solid black">{{ $data['TOTAL']['total_prices'] }}</th>
                <th style="vertical-align: center;border: 1px solid black">{{ $data['TOTAL']['total_taxs'] }}</th>
                <th style="vertical-align: center;border: 1px solid black">{{ $data['TOTAL']['total'] }}</th>
                <th style="vertical-align: center;border: 1px solid black">{{ $data['TOTAL']['total_interest'] }}</th>
            </tr>
            @foreach($data['HANG_HOA'] as $index => $product)
                @php($coefficient = $product->units && $product->units[0]->coefficient ? $product->units[0]->coefficient : 1)
                <tr>
                    <td style="vertical-align: center; border: 1px solid black; width: 5px">{{$index + 1}}</td>
                    <td style="vertical-align: center; border: 1px solid black; width: 35px; word-wrap: break-word">
                        {{$product->product_name}}
                    </td>
                    <td style="vertical-align: center; border: 1px solid black; width: 25px">
                        {{$product->product_code}}
                    </td>
                    <td style="vertical-align: center; border: 1px solid black; width: 10px">{{$product->units[0]->name}}</td>
                    <td style="vertical-align: center; border: 1px solid black; width: 20px">{{$product->export_qty/$coefficient}}</td>
                    <td style="vertical-align: center; border: 1px solid black; width: 20px">{{formatCurrency($product->export_price/$coefficient)}}</td>
                    <td style="vertical-align: center; border: 1px solid black; width: 10px">{{formatCurrency($product->total_export_price)}}</td>
                    <td style="vertical-align: center; text-align: right; border: 1px solid black; width: 11px">{{formatCurrency($product->price/$coefficient)}}</td>
                    <td style="vertical-align: center; text-align: right; border: 1px solid black; width: 11px">{{formatCurrency($product->total_price)}}</td>
                    <td style="vertical-align: center; text-align: right; border: 1px solid black; width: 11px">{{formatCurrency($product->total_tax)}}</td>
                    <td style="vertical-align: center; text-align: right; border: 1px solid black; width: 11px">{{formatCurrency($product->total)}}</td>
                    <td style="vertical-align: center; text-align: right; border: 1px solid black; width: 11px">{{formatCurrency($product->interest)}}</td>
                </tr>
            @endforeach
        </table>
    </body>
</html>
