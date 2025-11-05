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
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">Sổ chi tiết vật tư

        </td>
    </tr>

    <?php
    $product = \App\Product::query()->findOrFail($request->product_id);
    $warehouse = \App\Model\Warehouse\AccountingWarehouse::query()->whereIn('id', $request->accounting_warehouse_ids)->get();
    $unit_request_id = $request->product_unit_id;
    $unit = \App\Model\Product\Unit::query()->find($unit_request_id)->name;
    ?>

    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 10px">Hàng hóa: {{$product->code. ' - ' .$product->name . ' - ' . $unit}} </td>
    </tr>
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 10px">Kho: {{$warehouse->implode('name', ', ')}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 10px">Từ ngày: {{$request->from_date ? \Carbon\Carbon::parse($request->from_date)->format('d/m/Y') : ""}}  Đến ngày: {{$request->to_date ? \Illuminate\Support\Carbon::parse($request->to_date)->format('d/m/Y') : ""}}</td>
    </tr>
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

</body>
</html>
