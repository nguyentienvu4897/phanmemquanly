<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
                <td colspan="7" style="font-size: 15px; font-weight: bold; vertical-align: center; text-align: center">Phụ lục hợp đồng</td>
            </tr>
            <tr>
                <td colspan="7" style="vertical-align: center; text-align: center">
                    <i>(Kèm theo và là một phần không thể tách rời của HĐKT số {{$data['SO_HOP_DONG']}} ký ngày ... tháng ... năm ...)</i>
                </td>
            </tr>
            <tr>
                <td style="vertical-align: center;border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Tên sản phẩm</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Thông số kỹ thuật</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Model</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>SL</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Đơn giá (VNĐ)</b></td>
                <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Thành tiền (VNĐ)</b></td>
            </tr>
            @foreach($data['HANG_HOA'] as $index => $product)
            <tr>
                <td style="vertical-align: center; border: 1px solid black; width: 95px">{{$index + 1}}</td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px; word-wrap: break-word">
                    {{$product->product_name}}
                </td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px">
                    {!! excelSafe($product->attribute) !!}
                </td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px">{{$product->model_name}}</td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px">{{formatCurrency($product->quantity)}} {{$product->unit->name}}</td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px">{{formatCurrency($product->price + $product->extra_cost / $product->quantity)}}</td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px">{{formatCurrency($product->total_amount + $product->extra_cost)}}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="7">*Ghi chú</td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: center"><b>ĐẠI DIỆN BÊN MUA</b></td>
                <td></td>
                <td colspan="3" style="text-align: center"><b>ĐẠI DIỆN BÊN BÁN</b></td>
            </tr>
        </table>
    </body>
</html>
