<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
<table style="width:100%">
    <tr>
        <td colspan="27" style="font-size: 15px; font-weight: bold; vertical-align: center; text-align: center">
            Danh sách hàng hóa
        </td>
    </tr>
    <br>
    <tr>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 30px" >STT</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 30px" >ID</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Thương hiệu</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Hãng sản xuất</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px" >Mã hàng hóa</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Model</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Tên hàng hóa</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Code đặt hàng</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Giá niêm yết</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Xuất xứ</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Tên tiếng Anh</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Loại hàng hóa</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Loại hàng hóa</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Nhóm hàng hóa</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 250px">Thông số cơ bản</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 350px">Đặc điểm</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 250px">Công ty</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Tên khai báo hải quan</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">HS code</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">% VAT</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Thuế nhập khẩu không có CO</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Thuế nhập khẩu có CO</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Thuế chống bán phá giá</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">SL tối thiểu nhập mua</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Hệ số tính thuế bảo vệ môi trường</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">SL tồn kho tối thiểu</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Bảo hành</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Hình ảnh</th>

    </tr>

    @foreach($data['CHI_TIET'] as $index => $product)
        <tr>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $index + 1 }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->id }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->brand ? excelSafe($product->brand->name)  : 'chưa xác định' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->manufacture ? excelSafe($product->manufacture->name) : 'chưa xác định' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ excelSafe($product->code)}}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->model ? excelSafe($product->model->name) : '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ excelSafe($product->name) }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->order_code ? excelSafe($product->order_code->name) : '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ number_format($product->base_price) .'/'. $product->base_unit->name }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{  $product->origin ? excelSafe($product->origin->name) : '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{\App\Model\Warehouse\ProductExportRequest::clean($product->english_name)}}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ \App\Product::PRODUCT_TYPES[$product->product_type] ?? '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ \App\Product::PRODUCT_CATES[$product->product_cate] ?? '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->group ? excelSafe($product->group->name) : '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->attributes_for_excel }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{!! excelSafe($product->product_attributes, "", false) !!}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->company_id ? \App\Model\Common\Company::findOrFail($product->company_id)->name : '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->customs_name ?? '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->hs_code ?? '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->vat_percent ?? '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->import_tax ?? '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->import_tax_has_co ?? '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->antidump_duty ?? '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->min_buy_qty ?? '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->environment_tax_coefficient ?? '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->min_stock_qty ?? '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->guarantee_data }}</td>
            @if ($product->avatar && !file_exists(public_path($product->avatar)))
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black"></td>
            @elseif (!$product->avatar)
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black"></td>
            @else
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black"></td>
            @endif
        </tr>
    @endforeach
</table>
</body>
</html>
