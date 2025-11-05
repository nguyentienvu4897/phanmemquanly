<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width: 100%">
            <tr class="no-border">
                <td colspan="6" style="text-align: center; font-size: 25px">
                    <b>Báo cáo doanh thu theo hàng hóa</b>
                </td>
            </tr>
            <tr class="no-border">
                <td colspan="3">Từ ngày: {{ $startDate ? $startDate : '' }}</td>
                <td colspan="3">Đến ngày: {{ $endDate ? $endDate : '' }}</td>
            </tr>
            <tr class="no-border">
                <td colspan="3">Nhóm: {{ $group ? $group->name : '' }}</td>
            </tr>
            <tr class="no-border" style="height: 25px">
                <td></td>
            </tr>
            <tr>
                <td style="border: 1px solid black"><b>Tên hàng hóa</b></td>
                <td style="border: 1px solid black"><b>Mã hàng hóa</b></td>
                <td style="border: 1px solid black"><b>Nhóm</b></td>
                <td style="border: 1px solid black"><b>SL đã bán</b></td>
                <td style="border: 1px solid black"><b>Tổng giá trị báo giá</b></td>
            </tr>
            @foreach($products as $product)
            <tr>
                <td style="border: 1px solid black">{{ $product->name }}</td>
                <td style="border: 1px solid black">{{ $product->code }}</td>
                <td style="border: 1px solid black">{{ $product->group->name }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($product->sl_bao_gia) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($product->tong_gt_bao_gia) }}</td>
            </tr>
            @endforeach
        </table>
    </body>
</html>
