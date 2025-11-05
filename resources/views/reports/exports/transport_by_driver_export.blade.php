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
            <td colspan="11"><img alt="" width="640" height="100" src="{{ ($user) ? safeImage($user->info->company->header) : '' }}"/></td>
    </tr>
    <tr class="">
        <td colspan="11" style="text-align: center; font-weight: bold; font-size: 20px">BÁO CÁO TỔNG HỢP CHI PHÍ VẬN CHUYỂN THEO LÁI XE</td>
    </tr>
    <tr class="no-border">
        <td colspan="11" style="text-align: center; font-size: 10px">Từ ngày: {{ $from_date }} đến ngày: {{ $to_date }}</td>
    </tr>
    <tr>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; width: 60px; text-align: center"><b>STT</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 110px;text-align: center"><b>Nhân viên lái xe</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px;text-align: center"><b>Công lái xe</b></td>
        <td colspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word;width: 120px;text-align: center"><b>Chi phí</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px;text-align: center"><b>Công tác phí</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px;text-align: center"><b>Vé cầu đường</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px; text-align: center"><b>Cộng</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word;width: 120px; text-align: center"><b>KM định mức</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px; text-align: center"><b>KM thực chạy</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Chênh lệch (KM)</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>% Chênh lệch</b></td>
    </tr>
    <tr>
        <td style="vertical-align: center;border: 1px solid black;text-align: center"><b>Xăng xe</b></td>
        <td tyle="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Khác</b></td>
    </tr>
    <tr>
        <td colspan="2" style="vertical-align: center; text-align: center; border: 1px solid black; font-weight: bold;">Tổng cộng</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 120px">{{ $total['summary_total_clx'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;">{{ $total['summary_total_xxe'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;">{{ $total['summary_total_cpk'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;">{{ $total['summary_total_ctp'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;">{{ $total['summary_total_vcd'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;">{{ $total['summary_phi_total'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;">{{ $total['summary_total_km'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;">{{ $total['summary_total_distance'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;">{{ $total['summary_total_diff_km'] }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right;">{{ number_format($total['summary_total_diff_per_km'], 2) ?? 0  }}%</td>
    </tr>
    @foreach($data as $index => $detail)
        <tr>
            <td style="vertical-align: center;border: 1px solid black; width: 60px;text-align: center;">{{$index + 1}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px;text-align: left;">{{ $detail->name }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right">{{ (int) $detail->work_CLX ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right">{{ (int) $detail->work_XXE ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right">{{ (int) $detail->work_CPK ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right">{{ (int) $detail->work_CTP ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right">{{ (int) $detail->work_VCD ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right">{{ (int) ($detail->work_CLX + $detail->work_XXE + $detail->work_CPK + $detail->work_VCD) ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right">{{ $detail->total_km ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right">{{ $detail->total_distance ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right">{{ $detail->diff_km ?? '-'}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right; width: 150px">{{ number_format($detail->diff_per_km, 2) ?? 0 }}%</td>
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
            <td colspan="3" style="vertical-align: center; text-align: center;"><b>Người lập</b></td>
        </tr>
    </thead>
</table>

</body>
</html>
