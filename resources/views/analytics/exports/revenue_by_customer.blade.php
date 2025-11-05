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
                    <b>Báo cáo doanh thu theo khách hàng</b>
                </td>
            </tr>
            <tr class="no-border">
                <td colspan="3">Từ ngày: {{ $startDate ? $startDate : '' }}</td>
                <td colspan="3">Đến ngày: {{ $endDate ? $endDate : '' }}</td>
            </tr>
            <tr class="no-border">
                <td colspan="3">Đối tượng: {{ $type == 1 ? 'Cá nhân' : ($type == 2 ? 'Tổ chức' : '') }}</td>
                <td colspan="3">Theo nhóm: {{ $group ? $group->name : '' }}</td>
            </tr>
            <tr class="no-border" style="height: 25px">
                <td></td>
            </tr>
            <tr>
                <td style="border: 1px solid black"><b>Tên khách hàng</b></td>
                <td style="border: 1px solid black"><b>Mã khách hàng</b></td>
                <td style="border: 1px solid black"><b>Email</b></td>
                <td style="border: 1px solid black"><b>Số điện thoại</b></td>
                <td style="border: 1px solid black"><b>SL báo giá</b></td>
                <td style="border: 1px solid black"><b>Tổng giá trị báo giá</b></td>
                <td style="border: 1px solid black"><b>Tổng giảm giá</b></td>
                <td style="border: 1px solid black"><b>Tổng Doanh số vượt trội</b></td>
            </tr>
            @foreach($customers as $customer)
            <tr>
                <td style="border: 1px solid black">{{ $customer->name }}</td>
                <td style="border: 1px solid black">{{ $customer->code }}</td>
                <td style="border: 1px solid black">{{ $customer->email }}</td>
                <td style="border: 1px solid black">{{ $customer->mobile }}</td>
                <td style="border: 1px solid black">{{ $customer->sl_bao_gia }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($customer->tong_gt_bao_gia) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($customer->tong_giam_gia) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($customer->tong_gui_gia) }}</td>
            </tr>
            @endforeach
        </table>
    </body>
</html>
