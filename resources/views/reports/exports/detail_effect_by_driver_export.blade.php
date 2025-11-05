<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table class="table" style="width:100%">
    <thead>
    <tr>
            <td colspan="15"><img alt="" width="840" height="100" src="{{ ($user) ? safeImage($user->info->company->header) : '' }}"/></td>
    </tr>
    <tr class="">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">BÁO CÁO CHI TIẾT HIỆU QUẢ GỘP THEO CHUYẾN XE</td>
    </tr>
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-size: 10px">Từ ngày: {{ $from_date }} đến ngày: {{ $to_date }}</td>
    </tr>
    <tr>
        <td style="vertical-align: center;border: 1px solid black; width: 60px; text-align: center"><b>STT</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;width: 100px;"><b>Thời gian</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center; width: 120px;"><b>Phiếu hoạch toán</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Tải trọng tính cước</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Dòng xe tính cước</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center; width: 150px;"><b>Xe chạy thực tế</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center; width: 150px;"><b>Tuyến đường</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;"><b>Lái xe</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>KM định mức</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px; text-align: center"><b>KM thực chạy</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Chênh lệch (KM)</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>% Chênh lệch</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center; width: 120px;"><b>Cước</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center;  width: 120px;"><b>Chi phí lái xe</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center; width: 120px;"><b>Lãi gộp</b></td>
    </tr>
    <tr>
        <td colspan="8" style="vertical-align: center; text-align: center; border: 1px solid black; font-weight: bold;">Tổng cộng</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;font-weight: bold;">{{ $total['summary_total_km'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;font-weight: bold;">{{ $total['summary_total_distance'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;font-weight: bold;">{{ $total['summary_total_diff_km'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;font-weight: bold;">{{ number_format($total['summary_total_diff_per_km'], 2) ?? 0 }}%</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;font-weight: bold;">{{ $total['summary_total_cost_need_allocation'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;font-weight: bold;">{{ $total['summary_total_transport'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;font-weight: bold;">{{ $total['summary_total_cost_need_allocation'] - $total['summary_total_transport'] }}</td>
    </tr>
    @foreach($data as $index => $detail)
        <tr>
            <td style="vertical-align: center;border: 1px solid black; width: 60px;text-align: center;">{{ (string) $index + 1}}</td>
            <td style="vertical-align: center; border: 1px solid black; text-align: left;word-wrap: break-word;">{{ \Carbon\Carbon::parse($detail['updated_at'])->format('d/m/Y') }} </td>
            <td style="vertical-align: center; border: 1px solid black; text-align: left;word-wrap: break-word;">{{ $detail['code'] }} </td>
            <td style="vertical-align: center; border: 1px solid black; text-align: left;word-wrap: break-word;">{{ $detail['vehicle_payload_name'] }} </td>
            <td style="vertical-align: center; border: 1px solid black; text-align: left;word-wrap: break-word;">{{ $detail['vehicle_category_name'] }} </td>
            <td style="vertical-align: center; border: 1px solid black; text-align: left;word-wrap: break-word;">{{ $detail['real_car'] }} </td>
            <td style="vertical-align: center; border: 1px solid black; text-align: left;word-wrap: break-word;">{{ $detail['name'] }} </td>
            <td style="vertical-align: center; border: 1px solid black; text-align: left;word-wrap: break-word;">{{ $detail['e_name'] }} </td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ $detail->total_km ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ $detail->total_distance ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ $detail->diff_km ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ number_format($detail->diff_per_km, 2) ?? 0 }}%</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ $detail->cost_need_allocation ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ $detail->total_transport ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ ($detail->cost_need_allocation - $detail->total_transport) ?? '-'}}</td>
        </tr>
    @endforeach
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="3" style="vertical-align: center; text-align: center;">Ngày {{ date('d') }} Tháng {{ date('m') }} Năm {{ date('Y') }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="3" style="vertical-align: center; text-align: center;"><b>Người lập</b></td>
        </tr>
    </thead>
</table>

</body>
</html>
