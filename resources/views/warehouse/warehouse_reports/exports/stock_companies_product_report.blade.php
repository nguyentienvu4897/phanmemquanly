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
            <td colspan="16"><img alt="" width="640" height="100" src="{{ ($user) ? safeImage($user->info->company->header) : '' }}"/></td>
        </tr>
        <tr class="">
            <td colspan="16" style="text-align: center; font-weight: bold; font-size: 20px">TRA CỨU TỒN KHO THEO CÔNG TY</td>
        </tr>
        <tr class="no-border">
            <td colspan="16" style="text-align: center; font-size: 10px"><i>Kho: {{$warehouses}}</i> </td>
        </tr>
        <tr>
            <td style="vertical-align: center;border: 1px solid black; width: 60px;text-align: center;" rowspan="3"><b>STT</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 200px;text-align: center;" rowspan="3"><b>Tên hàng hóa</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="3"><b>Model</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px;text-align: center;" rowspan="3"><b>Mã hàng</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="3"><b>Thương hiệu</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="3"><b>ĐVT</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="3"><b>SL tồn có thể bán</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="3"><b>SL KM có thể xuất</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="3"><b>Tổng tồn</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="3"><b>SL KM</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="3"><b>Tổng gửi</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="3"><b>Tổng giữ</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" colspan="2"><b>Tổng đang xuất</b></td>
            @foreach ($warehouse as $c)
                @php
                    $sum =  $summary['sum_warehouse_' . $c->id ] + $summary['sum_warehouse_km_' . $c->id ] + $summary['sum_hold_detail_' . $c->id ] + $summary['sum_wer_sale_' . $c->id ] + $summary['sum_wer_km_' . $c->id ];
                @endphp
                @if ($sum > 0)
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" colspan="5"><b>{{ $c->code }}</b></td>
                @endif
            @endforeach
        </tr>
        <tr>
            <td style="vertical-align: center;border: 1px solid black;text-align: center;" rowspan="2"><b>Hàng bán</b></td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="2"><b>Hàng KM</b></td>
            @foreach ($warehouse as $c)
                @php
                    $sum =  $summary['sum_warehouse_' . $c->id ] + $summary['sum_warehouse_km_' . $c->id ] + $summary['sum_hold_detail_' . $c->id ] + $summary['sum_wer_sale_' . $c->id ] + $summary['sum_wer_km_' . $c->id ];
                @endphp
                @if ($sum > 0)
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="2"><b>SL tồn</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="2"><b>SL KM</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" rowspan="2"><b>SL Gửi</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;" colspan="2"><b>Đang xuất</b></td>
                @endif
            @endforeach
        </tr>
        <tr>
            @foreach ($warehouse as $c)
                @php
                    $sum =  $summary['sum_warehouse_' . $c->id ] + $summary['sum_warehouse_km_' . $c->id ] + $summary['sum_hold_detail_' . $c->id ] + $summary['sum_wer_sale_' . $c->id ] + $summary['sum_wer_km_' . $c->id ];
                @endphp
                @if ($sum > 0)
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;"><b>Hàng bán</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;"><b>Hàng KM</b></td>
                @endif
            @endforeach
        </tr>
        <tr>
            <td colspan="6" style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;"><b>Tổng cộng</b></td>
            <td style="vertical-align: center;text-align: right;word-wrap: break-word;border: 1px solid black"><b> {{ $summary['summary_stock_sale'] }}</b></td>
            <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black"><b>{{ $summary['summary_stock_km_export'] }}</b></td>
            <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black"><b>{{ $summary['sum_stock_total'] }}</b></td>
            <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black"><b>{{ $summary['sum_stock_total_km'] }}</b></td>
            <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black"><b>{{ $summary['sum_stock_hold'] }}</b></td>
            <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black"><b>{{ $summary['sum_total_prepick'] }}</b></td>
            <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black"><b>{{ $summary['sum_wer_sale_total'] }}</b></td>
            <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black"><b>{{ $summary['sum_wer_km_total'] }}</b></td>
            @foreach ($warehouse as $c)
                @php
                    $sum =  $summary['sum_warehouse_' . $c->id ] + $summary['sum_warehouse_km_' . $c->id ] + $summary['sum_hold_detail_' . $c->id ] + $summary['sum_wer_sale_' . $c->id ] + $summary['sum_wer_km_' . $c->id ];
                @endphp
                @if ($sum > 0)
                    <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black">
                        <b>{{ $summary['sum_warehouse_' . $c->id ] }}</b>
                    </td>
                    <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black">
                        <b>{{ $summary['sum_warehouse_km_' . $c->id ] }}</b>
                    </td>
                    <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black">
                        <b>{{ $summary['sum_hold_detail_' . $c->id ] }}</b>
                    </td>
                    <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black">
                        <b>{{ $summary['sum_wer_sale_' . $c->id ] }}</b>
                    </td>
                    <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black">
                        <b>{{ $summary['sum_wer_km_' . $c->id ] }}</b>
                    </td>
                @endif
            @endforeach
        </tr>
        @foreach($data as $index => $product)
            <tr>
                <td style="vertical-align: center;border: 1px solid black;text-align: center;">{{$index + 1}}</td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 110px;text-align: left;">{{ $product['product_name'] }}</td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;">{{ $product['model'] }}</td>
                <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word">{{ $product['product_code'] }}</td>
                <td style="vertical-align: center; border: 1px solid black; width: 100px; word-wrap: break-word">{{  $product['brand'] }}</td>
                <td style="vertical-align: center; border: 1px solid black;">{{ $product->units[0]->name }}</td>
                <td style="vertical-align: center; border: 1px solid black;text-align: right;word-wrap: break-word;">{{ $product['stock_can_sale'] }}</td>
                <td style="vertical-align: center; border: 1px solid black;text-align: right;word-wrap: break-word;">{{ $product['stock_can_export'] }}</td>
                <td style="vertical-align: center; border: 1px solid black;text-align: right;word-wrap: break-word;">{{ $product['warehouse_stock_total'] }}</td>
                <td style="vertical-align: center; border: 1px solid black;text-align: right;word-wrap: break-word;">{{ $product['warehouse_km_stock_total'] }}</td>
                <td style="vertical-align: center; border: 1px solid black;text-align: right;word-wrap: break-word;">{{ $product['warehouse_hold_total'] }}</td>
                <td style="vertical-align: center; border: 1px solid black;text-align: right;word-wrap: break-word;">{{ $product['total_prepick'] }}</td>
                <td style="vertical-align: center; border: 1px solid black;text-align: right;word-wrap: break-word;">{{ $product['wer_sale_total'] }}</td>
                <td style="vertical-align: center; border: 1px solid black;text-align: right;word-wrap: break-word;">{{ $product['wer_km_total'] }}</td>
                @foreach ($warehouse as $c)
                    @php
                        $sum =  $summary['sum_warehouse_' . $c->id ] + $summary['sum_warehouse_km_' . $c->id ] + $summary['sum_hold_detail_' . $c->id ] + $summary['sum_wer_sale_' . $c->id ] + $summary['sum_wer_km_' . $c->id ];
                    @endphp
                    @if ($sum > 0)
                        <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black;">
                        {{ $product['warehouse_' . $c->id] }}
                        </td>
                        <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black;">
                            {{ $product['warehouse_km_' . $c->id] }}
                        </td>
                        <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black;">
                            {{ $product['hold_detail_' . $c->id] }}
                        </td>
                        <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black;">
                            {{ $product['wer_sale_' . $c->id] }}
                        </td>
                        <td style="vertical-align: center; text-align: right;word-wrap: break-word;border: 1px solid black;">
                            {{ $product['wer_km_' . $c->id] }}
                        </td>
                    @endif
                @endforeach
            </tr>
        @endforeach
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="3" style="vertical-align: center; text-align: center;">Ngày {{ date('d') }} Tháng {{ date('m') }} Năm {{ date('Y') }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="3" style="vertical-align: center; text-align: center;"><b>Người lập</b></td>
        </tr>
    </thead>
</table>

</body>
</html>
