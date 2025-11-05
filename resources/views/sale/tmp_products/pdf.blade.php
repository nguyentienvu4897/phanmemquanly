<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table class="table table-bordered pdf">
            <thead>
            <tr>
                <th>Ảnh</th>
                <th>Tên hàng hóa</th>
                <th>Model</th>
                <th>Loại sản phẩm</th>
                <th>Nhóm</th>
                <th>Thương hiệu</th>
                <th>Người tạo</th>
            </tr>
            </thead>
            <tbody>
            @foreach($products as $product)
                <tr>
                    <td>
                        <img src="{{ $product->avatar ? $product->avatar : '/images/noimage.png' }}"
                            style="max-width: 50px">
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->model->name }}</td>
                    <td>{{ $product->product_type }}</td>
                    <td>{{ $product->group_id ? $product->group->name : 'Chưa xác định' }}</td>
                    <td>{{ $product->brand_id ? $product->brand->name : 'Chưa xác định' }}</td>
                    <td>@if($product->created_by){{ $product->employee->fullname }}@else Admin @endif</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </body>
</html>
