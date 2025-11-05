<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
<table style="width:100%">
    <tr>
        <td colspan="10" style="font-size: 15px; font-weight: bold; vertical-align: center; text-align: center">
            Danh sách hàng hóa
        </td>
    </tr>
    <br>
    <tr>
        <th @if($price == 1) rowspan="2" @endif  style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 30px" >STT</th>
        @foreach ($titles as $title)
            @if ($title == 'Giá vốn')
                @foreach ($column_prices as $unit)
                    <th @if($price == 1) rowspan="2" @endif style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 250px" >{{ $columnsTitlePrices['price_' . $unit] }}</th>
                @endforeach

            @elseif ($title == 'Giá bán lẻ')
                @foreach ($column_prices as $unit)
                    <th colspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 250px" >{{ $columnsTitlePrices['price_giabanle_' . $unit] ?? '' }}</th>
                @endforeach
            @elseif ($title == 'Giá bán lô')
                @foreach ($column_prices as $unit)
                    <th colspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 250px" >{{ $columnsTitlePrices['price_giabanlo_' . $unit] ?? '' }}</th>
                @endforeach
            @elseif ($title == 'Giá đaị lý 1')
                @foreach ($column_prices as $unit)
                    <th colspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 250px" >{{ $columnsTitlePrices['price_giabuon_' . $unit] ?? '' }}</th>
                @endforeach
            @elseif ($title == 'Giá đaị lý 2')
                @foreach ($column_prices as $unit)
                    <th colspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 250px" >{{ $columnsTitlePrices['price_daily_' . $unit] ?? '' }}</th>
                @endforeach
            @elseif ($title == 'Giá đaị lý 3')
                @foreach ($column_prices as $unit)
                    <th colspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 250px" >{{ $columnsTitlePrices['price_giakhac_' . $unit] ?? '' }}</th>
                @endforeach
            @else
                <th @if($price == 1) rowspan="2" @endif style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 250px" >{{ $title }}</th>
            @endif
        @endforeach
    </tr>
    @if ($price === 1)
        <tr>
            @foreach ($titles as $title)
                @if ($title == 'Giá bán lẻ')
                    @foreach ($column_prices as $unit)
                        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Giá</th>
                        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 100px" >DMGG</th>
                    @endforeach
                @elseif ($title == 'Giá bán lô')
                    @foreach ($column_prices as $unit)
                        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Giá</th>
                        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 100px" >DMGG</th>
                    @endforeach
                @elseif ($title == 'Giá đaị lý 1')
                    @foreach ($column_prices as $unit)
                        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Giá</th>
                        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 100px" >DMGG</th>
                    @endforeach
                @elseif ($title == 'Giá đaị lý 2')
                    @foreach ($column_prices as $unit)
                        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Giá</th>
                        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 100px" >DMGG</th>
                    @endforeach
                @elseif ($title == 'Giá đaị lý 3')
                    @foreach ($column_prices as $unit)
                        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Giá</th>
                        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 100px" >DMGG</th>
                    @endforeach
                @endif
            @endforeach
        </tr>
    @endif

    @foreach($data as $index => $product)
        @php
            $maxRows = max(
                    count($product['attributes'] ?? []),
                    count($product['accessories'] ?? []),
                    count($product['repair_accessories'] ?? []),
                    count($product['install_accessories'] ?? []),
                    count($product['recipe_products'] ?? []),
                    count($product['company_coefficients'] ?? [])
            );
            $maxRows = $maxRows > 0 ? $maxRows : 1;
        @endphp
        @for($row = 0; $row < $maxRows; $row++)
            <tr>
                @if($row === 0)
                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $index + 1 }}</td>
                @endif
                @foreach ($column as $c)
                    @if ($c == 'attributes' || $c == 'accessories' || $c == 'repair_accessories' || $c == 'install_accessories' || $c == 'recipe_products' || $c == 'company_coefficients')
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product[$c][$row] ?? '' }}</td>
                    @else
                        @if($row === 0)
                            @if ($c == 'price')
                                @foreach ($column_prices as $unit)
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ $product['price_' . $unit] ?? '' }}</td>
                                @endforeach
                            @elseif ($c == 'giabanle')
                                @foreach ($column_prices as $unit)
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ $product['price_giabanle_' . $unit] ?? '' }}</td>
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ $product['price_giabanle_dm_' . $unit] ?? '' }}</td>
                                @endforeach
                            @elseif ($c == 'giabanlo')
                                @foreach ($column_prices as $unit)
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ $product['price_giabanlo_' . $unit] ?? '' }}</td>
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ $product['price_giabanlo_dm_' . $unit] ?? '' }}</td>
                                @endforeach
                            @elseif ($c == 'giabuon')
                                @foreach ($column_prices as $unit)
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ $product['price_giabuon_' . $unit] ?? '' }}</td>
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ $product['price_giabuon_dm_' . $unit] ?? '' }}</td>
                                @endforeach
                            @elseif ($c == 'daily')
                                @foreach ($column_prices as $unit)
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ $product['price_daily_' . $unit] ?? '' }}</td>
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ $product['price_daily_dm_' . $unit] ?? '' }}</td>
                                @endforeach
                            @elseif ($c == 'giakhac')
                                @foreach ($column_prices as $unit)
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ $product['price_giakhac_' . $unit] ?? '' }}</td>
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ $product['price_giakhac_dm_' . $unit] ?? '' }}</td>
                                @endforeach
                            @else
                                @if ($c == 'avatar')
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{!! $product[$c] !!}</td>
                                @else
                                    <td @if($maxRows > 1) rowspan="{{ $maxRows }}" @endif style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product[$c] }}</td>
                                @endif
                            @endif
                        @endif
                    @endif
                @endforeach
            </tr>
        @endfor
    @endforeach
</table>
</body>
</html>
