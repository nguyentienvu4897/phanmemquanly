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
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">Thẻ kho

        </td>
    </tr>

    <?php
    $product = \App\Product::query()->find($request->product_id);
    $warehouseIds = @$request->filter['warehouses'] ?? [];
    $warehouse = \App\Model\Warehouse\Warehouse::query()->whereIn('id', $warehouseIds)
        ->select([DB::raw('CONCAT(code, " - ", name) as beutiname')])
        ->get()->implode('beutiname', ', ');
    $unit_request_id = $request->product_unit_id;
    $unit = \App\Model\Product\Unit::query()->find($unit_request_id)->name;
    ?>

    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 10px">Hàng hóa: {{$product ? ($product->code. ' - ' . $product->name . ' - ' .$unit) : ''}} </td>
    </tr>
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 10px">Kho: {{$warehouse}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 10px">Từ ngày: {{$request->from_date ? \Carbon\Carbon::parse($request->from_date)->format('d/m/Y') : ""}}  Đến ngày: {{$request->to_date ? \Illuminate\Support\Carbon::parse($request->to_date)->format('d/m/Y') : ""}}</td>
    </tr>
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

</body>
</html>
