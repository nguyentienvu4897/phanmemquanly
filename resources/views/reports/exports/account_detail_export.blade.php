<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>

<table style="width:100%">
    <thead>
    <tr class="no-border">
        <td colspan="10" style="text-align: center; font-weight: bold; font-size: 20px">Chi tiết công nợ khách hàng</td>
    </tr>
    </thead>
</table>
@include('accounting.account_details.account_detail_table', ['data' => $data])
</body>
</html>
