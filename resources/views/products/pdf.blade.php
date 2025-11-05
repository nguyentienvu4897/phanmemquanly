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
                <th>Tên hàng hóa</th>
                <th>Model</th>
                <th>Mã hàng hóa</th>
                <th>Thương hiệu</th>
                <th>Nhóm</th>
            </tr>
            </thead>
            <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->model->name }}</td>
                    <td>{{ $product->code }}</td>
                    <td>{{ $product->brand_id ? $product->brand->name : 'Chưa xác định' }}</td>
                    <td>{{ $product->group_id ? $product->group->name : 'Chưa xác định' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </body>
</html>
