<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
<table style="width:100%">
    <tr>
        <td colspan="8"><img alt="" width="640" src="{{safeImage($data['HEADER'])}}"/></td>
    </tr>
    <tr>
        <td colspan="8" style="text-align: center"><b>Số (No): {{ $data['SO_DON_HANG'] }}</b></td>
    </tr>
    <tr>
        <td colspan="8" style="text-align: center">{{ $data['NGAY'] }}</td>
    </tr>
    <tr>
        <td colspan="8"></td>
    </tr>
    <tr>
        <td colspan="8">Kính gửi (Dear) {{$data['LIEN_HE']}}</td>
    </tr>
    <tr>
        <td colspan="8">Bạn vui lòng gửi cho chúng tôi báo giá chi tiết cho các mẫu sau và thông báo cho chúng tôi thời gian giao hàng sớm nhất.
            (Would you please send us the pro-forma invoice for the following models and inform us the leading time to ship. )
        </td>
    </tr>
    <tr>
        <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>STT (No)</b></td>
        <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Hàng hóa (Description)</b></td>
        <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Model (Model)</b></td>
        <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Code đặt hàng (Order Code)</b></td>
        <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>SL (Q.ty)</b></td>
        <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Thương hiệu (Brand)</b></td>
        <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Hãng sản xuất (Manufacturer)</b></td>
        <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Chi tiết (Details)</b></td>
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
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 95px">{{ $index + 1 }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{{ $product->product->name. ' ('.$product->product->english_name.')' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{{ $product->model_name }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{{ $product->all_barcodes }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{{ formatCurrency($product->total_qty)." ".($product->unit->name). ' ('.$product->unit->english_name.')' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{{ $product->product->brand->name }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{{ $product->product->manufacture->name }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{!! excelSafe( ($product->customers_except_move ? join('<br>', $product->customers_except_move) : '') .'<br>'.'SL đặt bổ sung (Quantity additional):'. formatCurrency($product_addition)) !!}</td>
        </tr>
    @endforeach
    <tr>
        <td colspan="7">Trân trọng cảm ơn (Thanks and best regards)</td>
    </tr>
    <tr>
        <td colspan="7">{{$data['TEN_CONG_TY']}}</td>
    </tr>
</table>
</body>
</html>
