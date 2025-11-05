<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr class="no-border">
                <td colspan="8" style="text-align: center; font-weight: bold; font-size: 25px">Danh sách báo giá</td>
            </tr>
            <tr>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">STT</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Ngày lập</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Số báo giá</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Khách hàng</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Tổng thanh toán</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Trạng thái</td>
            </tr>
            @foreach($data as $index => $quotation)
            <tr>
                <td style="text-align: center; border: 1px solid black">{{ $index + 1}}</td>
                <td style="border: 1px solid black">{{ \Carbon\Carbon::parse($quotation->created_at)->format("d/m/Y - H:i") }}</td>
                <td style="border: 1px solid black">{{ $quotation->code }}</td>
                <td style="border: 1px solid black">{{ $quotation->customer->fullname }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($quotation->payed_cost) }}</td>
                <td style="border: 1px solid black">
                    @if ($quotation->status == 1)
                        Đã duyệt
                    @elseif ($quotation->status == 2)
                        Chờ duyệt
                    @elseif ($quotation->status == 3)
                        Đang tạo
                    @elseif ($quotation->status == 4)
                        Hoàn thành
                    @elseif ($quotation->status == 5)
                        Không duyệt
                    @endif
                </td>
            </tr>
            @endforeach
        </table>
    </body>
</html>
