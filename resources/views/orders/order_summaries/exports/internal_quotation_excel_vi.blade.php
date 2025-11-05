<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
                <td colspan="8"><img alt="" width="1180" src="{{safeImage($data['HEADER'])}}"/></td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center"><b>Số: {{ $data['SO_DON_HANG'] }}</b></td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center">{{ $data['NGAY'] }}</td>
            </tr>
            <tr>
                <td colspan="8"></td>
            </tr>
            <tr>
                <td colspan="8">Kính gửi {{$data['LIEN_HE']}}</td>
            </tr>
            <tr>
                <td colspan="8">Bạn vui lòng gửi cho chúng tôi báo giá chi tiết cho các mẫu sau và thông báo cho chúng tôi thời gian giao hàng sớm nhất.</td>
            </tr>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Hàng hóa</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Model</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Code đặt hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>SL</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Thương hiệu</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Hãng sản xuất</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Chi tiết</b></td>
            </tr>
            @foreach($data['DS_HANG'] as $index => $product)
            @php
                $product_addition = $product->details->reduce(function($acc, $cur) {
                    if ($cur->type == 2) {
                        return $acc + $cur->adjust_qty;
                    } else {
                        return $acc;
                    }
                }, 0);
            @endphp
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 50px">{{ $index + 1 }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{{ excelSafe($product->product->name) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 120px">{{ excelSafe($product->model_name) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 120px">{{ excelSafe($product->all_barcodes) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 100px">{{ formatCurrency($product->total_qty)." ".(excelSafe($product->unit->name)) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 120px">{{ excelSafe($product->product->brand->name) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{{ excelSafe($product->product->manufacture->name) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{!! excelSafe( ($product->customers_except_move ? join('<br>', $product->customers_except_move) : '') .'<br>'.'SL đặt bổ sung:'. formatCurrency($product_addition)) !!}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="8">Trân trọng cảm ơn</td>
            </tr>
            <tr>
                <td colspan="8">{{$data['TEN_CONG_TY']}}</td>
            </tr>
        </table>
    </body>
</html>
