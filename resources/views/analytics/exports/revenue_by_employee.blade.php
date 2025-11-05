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
                    <b>Báo cáo doanh thu theo nhân viên</b>
                </td>
            </tr>
            <tr class="no-border">
                <td colspan="3">Từ ngày: {{ $startDate ? $startDate : '' }}</td>
                <td colspan="3">Đến ngày: {{ $endDate ? $endDate : '' }}</td>
            </tr>
            <tr class="no-border">
                <td colspan="3">Phòng ban: {{ $department ? $department->name : '' }}</td>
                <td colspan="3">Theo chức vụ: {{ $role ? $role->name : '' }}</td>
            </tr>
            <tr class="no-border" style="height: 25px">
                <td></td>
            </tr>
            <tr>
                <td style="border: 1px solid black"><b>Tên nhân viên</b></td>
                <td style="border: 1px solid black"><b>Email</b></td>
                <td style="border: 1px solid black"><b>SL báo giá</b></td>
                <td style="border: 1px solid black"><b>Tổng giá trị báo giá</b></td>
                <td style="border: 1px solid black"><b>Tổng giảm giá</b></td>
                <td style="border: 1px solid black"><b>Tổng Doanh số vượt trội</b></td>
            </tr>
            @foreach($employees as $employee)
            <tr>
                <td style="border: 1px solid black">{{ $employee->name }}</td>
                <td style="border: 1px solid black">{{ $employee->email }}</td>
                <td style="border: 1px solid black">{{ $employee->sl_bao_gia }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($employee->tong_gt_bao_gia) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($employee->tong_giam_gia) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($employee->tong_gui_gia) }}</td>
            </tr>
            @endforeach
        </table>
    </body>
</html>
