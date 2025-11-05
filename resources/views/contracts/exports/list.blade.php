<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr class="no-border">
                <td colspan="8" style="text-align: center; font-weight: bold; font-size: 25px">Danh sách hợp đồng</td>
            </tr>
            <tr>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">STT</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Ngày lập</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Số hợp đồng</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Khách hàng</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Tổng thanh toán</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Ngày duyệt</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Người duyệt</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Trạng thái</td>
            </tr>
            @foreach($data as $index => $contract)
            <tr>
                <td style="text-align: center; border: 1px solid black">{{ $index + 1}}</td>
                <td style="border: 1px solid black">{{ \Carbon\Carbon::parse($contract->created_at)->format("d/m/Y - H:i") }}</td>
                <td style="border: 1px solid black">{{ $contract->code }}</td>
                <td style="border: 1px solid black">{{ $contract->customer->fullname }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($contract->payed_cost) }}</td>
                <td style="border: 1px solid black">{{ $contract->approved_date ? \Carbon\Carbon::parse($contract->approved_date)->format("d/m/Y") : '' }}</td>
                <td style="border: 1px solid black">{{ $contract->approver->fullname }}</td>
                <td style="border: 1px solid black">
                    @if ($contract->status == 1)
                        Đã duyệt
                    @elseif ($contract->status == 2)
                        Chờ duyệt
                    @elseif ($contract->status == 3)
                        Đang tạo
                    @elseif ($contract->status == 4)
                        Hoàn thành
                    @elseif ($contract->status == 5)
                        Không duyệt
                    @endif
                </td>
            </tr>
            @endforeach
        </table>
    </body>
</html>
