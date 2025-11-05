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
        <td colspan="15"><img alt="" width="1380" src="{{ ($user) ? safeImage($user->info->company->header) : '' }}"/></td>
    </tr>
    <tr class="">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">BÁO CÁO CHI TIẾT CHUYẾN XE</td>
    </tr>
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-size: 10px">Từ ngày: {{ $from_date }} đến ngày: {{ $to_date }}</td>
    </tr>
    <tr class="no-border">
    </tr>
    <tr>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; width: 60px; text-align: center;"><b>STT</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 100px;"><b>Ngày vận chuyển</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 120px;"><b>Phiếu hoạch toán</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 100px;"><b>Chuyến xe</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 200px;"><b>Tuyến đường</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 60px;"><b>KM</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 60px;"><b>KM phụ trội</b></td>
        <td colspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 200px;"><b>Cước tính toán</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 100px;"><b>Cước thực tế</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 100px; "><b>Thuế</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 100px;"><b>Cước sau thuế</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 100px;"><b>Vé cầu đường</b></td>
        <td colspan="5" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 560px;"><b>Chi tiết</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 120px;"><b>Xe tính cước</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 120px;"><b>Xe</b></td>
        <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center; width: 120px;"><b>Lái xe</b></td>
    </tr>
    <tr>
        <td style="vertical-align: center; text-align: center; word-wrap: break-word; border: 1px solid black; width: 100px;"><b>Chính</b></td>
        <td style="vertical-align: center; text-align: center; word-wrap: break-word; border: 1px solid black; width: 100px;"><b>Phụ trội</b></td>
        <td style="vertical-align: center; text-align: center; word-wrap: break-word; border: 1px solid black; width: 120px;"><b>NVKD</b></td>
        <td style="vertical-align: center; text-align: center; word-wrap: break-word; border: 1px solid black; width: 100px;"><b>Phiếu</b></td>
        <td style="vertical-align: center; text-align: center; word-wrap: break-word; border: 1px solid black; width: 220px;"><b>Khách hàng</b></td>
        <td style="vertical-align: center; text-align: center; word-wrap: break-word; border: 1px solid black; width: 60px;"><b>NV chịu</b></td>
        <td style="vertical-align: center; text-align: center; word-wrap: break-word; border: 1px solid black; width: 60px;"><b>Công ty chịu</b></td>
    </tr>
    @foreach($data as $index => $detail)
    @php
        $rowspan = count($detail->sub);
        $detail_sub = collect($detail->sub);
        $sub_shift = $detail_sub->shift();
    @endphp
        <tr>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center;border: 1px solid black; width: 60px;text-align: center;">{{ (string) $index + 1}}</td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">{{ \Carbon\Carbon::parse($detail['updated_at'])->format('d/m/Y') }} </td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">{{ $detail['dta_code'] }} </td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">{{ $detail['code'] }} </td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">{{ $detail['road_name'] }} </td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; text-align: right; word-wrap: break-word;">{{ $detail['total_km_actual'] ?? '-' }} </td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; text-align: right; word-wrap: break-word;">{{ $detail['km_additional'] ?? '-' }} </td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; text-align: right; word-wrap: break-word;">{{ $detail['delivery_recipe'] ?? '-' }} </td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: right;">{{ $detail['price_additional'] ?? '-'}}</td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: right;">{{ $detail['total_cost_transition'] ?? '-'}}</td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: right;">{{ $detail['delivery_tax'] ?? '-'}}</td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: right;">{{ $detail['after_delivery_tax'] ?? '-'}}</td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: right;">{{ $detail['toll_cost'] ?? '-'}}</td>
            <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: left;">{{ isset($sub_shift['fullname']) ? $sub_shift['fullname'] : $sub_shift['i_fullname']}}</td>
            @if (isset($sub_shift['code']))
            <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">{{ $sub_shift['code'] ?? '-'}}</td>
            @elseif (isset($sub_shift['i_code']))
            <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">{{ $sub_shift['i_code'] ?? '-'}}</td>
            @else
            <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">-</td>
            @endif
            @if (isset($sub_shift['customer_name']) || isset($sub_shift['i_customer_name']))
            <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: left;">{{ (isset($sub_shift['customer_name']) ? $sub_shift['customer_code'] . '-' .$sub_shift['customer_name'] : $sub_shift['i_customer_code']. '-' .$sub_shift['i_customer_name']) }}</td>
            @else
            <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: left;">-</td>
            @endif
            <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: left;">{{ $sub_shift['is_bulky'] == 1 ? 'Có' : '' }}</td>
            <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: left;">{{ $sub_shift['is_company_sp'] == 1 ? 'Có' : '' }}</td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">{{ $detail['vehicle_category_name'] ?? '-'}}</td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">{{ $detail['real_car'] ?? '-'}}</td>
            <td rowspan="{{ $rowspan }}" style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">{{ $detail['driver_staff'] ?? '-'}}</td>
        </tr>
        @foreach ($detail_sub as $item)
            <tr>
                <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: left;">{{ isset($item['fullname']) ? $item['fullname'] : $item['i_fullname']}}</td>
                @if (isset($item['code']))
                <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">{{ $item['code'] ?? '-'}}</td>
                @elseif (isset($item['i_code']))
                <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">{{ $item['i_code'] ?? '-'}}</td>
                @else
                <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">-</td>
                @endif
                @if (isset($item['customer_name']) || isset($item['i_customer_name']))
                <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: left;">{{ (isset($item['customer_name']) ? $item['customer_code'] . '-' .$item['customer_name'] : $item['i_customer_code']. '-' .$item['i_customer_name']) }}</td>
                @else
                <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: left;">-</td>
                @endif
                <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: left;">{{ $item['is_bulky'] == 1 ? 'Có' : '' }}</td>
                <td style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: left;">{{ $item['is_company_sp'] == 1 ? 'Có' : '' }}</td>
            </tr>
        @endforeach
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
