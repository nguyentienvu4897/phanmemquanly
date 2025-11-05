<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table class="table" style="width:100%">
    <thead>
        @if ($filter['template_id'] == 1)
            <tr>
                <td colspan="10"><img alt="" width="1380" src="{{ ($user) ? safeImage($user->info->company->header) : '' }}"/></td>
            </tr>
            <tr class="">
                <td colspan="10" style="text-align: center; font-weight: bold; font-size: 20px">BÁO CÁO TỒN KHO TỔNG HỢP THEO MẶT HÀNG</td>
            </tr>
            <tr class="no-border">
                <td colspan="10" style="text-align: center; font-size: 10px"><i>Tính đến ngày: {{$to_date}}</i> </td>
            </tr>
            <tr class="no-border">
                <td colspan="10" style="text-align: center; font-size: 10px"><i>Kho: {{$warehouses}}</i> </td>
            </tr>
        @else
            <tr>
                <td colspan="7"><img alt="" width="960" src="{{ ($user) ? safeImage($user->info->company->header) : '' }}"/></td>
            </tr>
            <tr class="">
                <td colspan="7" style="text-align: center; font-weight: bold; font-size: 20px">BÁO CÁO TỒN KHO TỔNG HỢP THEO MẶT HÀNG</td>
            </tr>
            <tr class="no-border">
                <td colspan="7" style="text-align: center; font-size: 10px"><i>Tính đến ngày: {{$to_date}}</i> </td>
            </tr>
            <tr class="no-border">
                <td colspan="7" style="text-align: center; font-size: 10px"><i>Kho: {{$warehouses}}</i> </td>
            </tr>
        @endif
    </thead>
</table>

{!! $detail !!}

<table class="table" style="width:100%">
    <thead>
        <tr>
            <td></td>
        </tr>
        @if ($filter['template_id'] == 1)
            <tr>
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
                <td colspan="2"><b>Trưởng kho</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="3" style="vertical-align: center; text-align: center;"><b>Người lập báo cáo</b></td>
            </tr>
        @else
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="3" style="vertical-align: center; text-align: center;">Ngày {{ date('d') }} Tháng {{ date('m') }} Năm {{ date('Y') }}</td>
            </tr>
            <tr>
                <td></td>
                <td colspan="2"><b>Trưởng kho</b></td>
                <td></td>
                <td colspan="3" style="vertical-align: center; text-align: center;"><b>Người lập báo cáo</b></td>
            </tr>
        @endif
    </thead>
</table>
</body>
</html>
