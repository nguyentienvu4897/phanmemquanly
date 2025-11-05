<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table class="table" style="width:100%">
    <thead>
    <tr class="">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">Danh sách đủ điều kiện hạch toán hoa hồng tháng
        </td>
    </tr>
    <?php
    $company = \App\Model\Common\Company::find($filter['company']);
    $department = \App\Model\Common\Department::find($filter['department']);
    $contract_code = $filter['contractable_code'];
    $product_export_code = $filter['product_export_code'];
    $product_export_request_code = $filter['product_export_request_code'];
    $customer = \App\Model\Sale\Customer::find($filter['customer']);
    ?>

    <tr class="no-border">
        <td colspan="3" style="text-align: left; font-weight: bold; font-size: 10px">Công ty: {{$company->name ?? ''}} </td>
        <td colspan="3" style="text-align: left; font-weight: bold; font-size: 10px">Phòng ban: {{$department->name ?? ''}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="3" style="text-align: left; font-weight: bold; font-size: 10px">Khách hàng: {{$customer ? ($customer->code .'-'. str_replace('&', '&', $customer->fullname)) : ''}} </td>
        <td colspan="3" style="text-align: left; font-weight: bold; font-size: 10px">Số hợp đồng: {{$contract_code}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="3" style="text-align: left; font-weight: bold; font-size: 10px">Số phiếu xuất hàng: {{$product_export_code}}</td>
        <td colspan="3" style="text-align: left; font-weight: bold; font-size: 10px">Số phiếu yêu cầu xuất hàng: {{$product_export_request_code}}</td>
    </tr>
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

</body>
</html>
