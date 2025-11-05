<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
                <td colspan="{{ $colspan }}" style="font-size: 15px; font-weight: bold; vertical-align: center; text-align: center">
                    Báo cáo tồn theo kho
                </td>
            </tr>
            <tr>
                <td colspan="{{ $colspan }}" style="text-align: left; font-weight: bold;">
                    Bộ lọc
                </td>
            </tr>
            <tr>
                <td colspan="{{ $colspan / 2}}" style="text-align: left;">
                    Tính đến ngày: {{ $filter['to_date'] }}
                </td>
                <td colspan="{{ $colspan / 2}}" style="text-align: left;">
                    Model: {{ $filter['model'] }}
                </td>
            </tr>
            <tr>
                <td colspan="{{ $colspan / 2}}" style="text-align: left;">
                    Tên hàng: {{ $filter['product_name'] }}
                </td>
                <td colspan="{{ $colspan / 2}}" style="text-align: left;">
                    Mã hàng: {{ $filter['product_code'] }}
                </td>
            </tr>
            <tr>
                <td colspan="{{ $colspan / 2}}" style="text-align: left;">
                    Thương hiệu: {{ $filter['brand'] }}
                </td>
                <td colspan="{{ $colspan / 2}}" style="text-align: left;">
                    Nhóm hàng hóa: {{ $filter['group'] }}
                </td>
            </tr>
            <tr>
                <td colspan="{{ $colspan / 2}}" style="text-align: left;">
                    Loại hàng hóa: {{ $filter['product_type'] }}
                </td>
            </tr>
            <tr>
                <td colspan="{{ $colspan }}" style="text-align: left;">
                    Kho: {{ implode(', ', $filter['warehouse_names']) }}
                </td>
            </tr>
            <tr>
                <td colspan="{{ $colspan }}" style="text-align: left; font-weight: bold;">
                </td>
            </tr>
            <tr>
                <td colspan="{{ $colspan }}" style="text-align: left; font-weight: bold;">
                    Chi tiết
                </td>
            </tr>
            <tr>
                <td style="vertical-align: center;text-align: center"><b>STT</b></td>
                <td style="vertical-align: center;text-align: center; word-wrap: break-word">
                    <b>Tên hàng hóa</b>
                </td>
                <td style="vertical-align: center;text-align: center; word-wrap: break-word">
                    <b>Mã hàng</b>
                </td>
                <td style="vertical-align: center;text-align: center; word-wrap: break-word">
                    <b>Model</b>
                </td>
                <td style="vertical-align: center;text-align: center; word-wrap: break-word">
                    <b>Thương hiệu</b>
                </td>
                <td style="vertical-align: center;text-align: center; word-wrap: break-word">
                    <b>Đơn vị</b>
                </td>
                @foreach($warehouses as $id => $name)
                <td style="vertical-align: center;text-align: center; word-wrap: break-word">
                    <b>{{ $name }}</b>
                </td>
                @endforeach
                <td style="vertical-align: center;text-align: center; word-wrap: break-word">
                    <b>Tổng cộng</b>
                </td>
            </tr>
            @foreach($products as $index => $product)
            <tr>
                <td style="vertical-align: center; width: 95px">{{$index + 1}}</td>
                <td style="vertical-align: center; width: 220px; word-wrap: break-word">
                     {{$product['product_name']}}
                </td>
                <td style="vertical-align: center; width: 220px">
                    {{$product['product_code']}}
                </td>
                <td style="vertical-align: center; width: 220px">{{ $product['model'] }}</td>
                <td style="vertical-align: center; width: 220px">{{$product['brand']}}</td>
                <td style="vertical-align: center; width: 220px">{{$product['units'][0]['name']}}</td>
                @foreach($warehouses as $id => $name)
                <td style="vertical-align: center;text-align: center; width: 220px">
                    {{formatCurrency($product['warehouse_'.$id])}}
                </td>
                @endforeach
                <td style="vertical-align: center; text-align: right; width: 220px">{{formatCurrency($product['total_qty'])}}</td>
            </tr>
            @endforeach
        </table>

    </body>
</html>
