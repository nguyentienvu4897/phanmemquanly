<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
<table style="width:100%">
    <tr class="no-border">
        <td colspan="8" style="text-align: center; font-weight: bold; font-size: 25px">Danh sách dịch vụ</td>
    </tr>
    <tr>
        <td style="text-align: center; font-weight: bold; border: 1px solid black">STT</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black">Tên dịch vụ</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black">Mã dịch vụ</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black">Giá dịch vụ</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black">Công ty quản lý dịch vụ</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black">Trạng thái</td>
    </tr>
    @foreach($data as $index => $service)
        <?php
        $companyWorkPrice = $service->company->work_price ?? 0;
        $coefficient_cost_price_service = $service->coefficient_cost_price_service;

        $service_level = $service->service_levels;
        $str = [];
        foreach ($service_level as $item) {
            $str[] = $item->level->name. ': '.  formatCurrency(floor($companyWorkPrice * $item->quota_work * $coefficient_cost_price_service));
        }
        ?>
        <tr>
            <td style="text-align: center; border: 1px solid black">{{ $index + 1}}</td>
            <td style="border: 1px solid black">{{ $service->name }}</td>
            <td style="border: 1px solid black">{{ $service->code }}</td>
            <td style="border: 1px solid black">{{ implode(', ', $str) }}</td>
            <td style="border: 1px solid black">{{ $service->company->name ?? '' }}</td>
            <td style="border: 1px solid black">
                @if ($service->status == 1)
                   Hoạt động
                @else
                   Khóa
                @endif
            </td>
        </tr>
    @endforeach
</table>
</body>
</html>
