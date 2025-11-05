<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr class="no-border">
                <td colspan="15" style="text-align: center; font-weight: bold; font-size: 25px">Danh sách hạch toán</td>
            </tr>
            <tr>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">STT</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Số hợp đồng</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Khách hàng(Mã - tên)</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Ngày hiệu lực </td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Người lập </td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Người duyệt hiệu lực</td>

                <td style="text-align: center; font-weight: bold; border: 1px solid black">Giá trị hợp đồng trước thuế</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Giá nét</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Tổng KD phải trả KH</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Thưởng NVKD</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Tổng HĐ thu về</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Doanh số tính hoa hồng</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Chênh lệch</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Hoa hồng được thưởng</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Quỹ thưởng cuối năm</td>
            </tr>
            @foreach($data as $index => $record)
            <tr>
                <td style="text-align: center; border: 1px solid black">{{ $index + 1}}</td>
                <td style="border: 1px solid black">{{ $record->contract->code }}</td>
                <td style="border: 1px solid black">{{ $record->contract->customer->code .' - '. $record->contract->customer_name }}</td>
                <td style="border: 1px solid black">{{ \Carbon\Carbon::parse($record->created_at)->format("d/m/Y") ?? ''  }}</td>
                <td style="border: 1px solid black">{{ $record->contract->employee_create ? ($record->contract->employee_create->info->code .' - '. $record->contract->employee_create->info->fullname) : null }}</td>
                <td style="border: 1px solid black">{{ $record->contract->valid_approver->info->fullname ?? null }}</td>

                <td style="border: 1px solid black">{{ formatCurrency($record->cost_before_vat) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($record->net_price) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($record->customer_cost) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($record->market_development_tax) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($record->gain_from_contract) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($record->sale_commission) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($record->employee_get) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($record->commission_get) }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($record->risk_fund_amountformatCurrency) }}</td>
            </tr>
            @endforeach
        </table>
    </body>
</html>
