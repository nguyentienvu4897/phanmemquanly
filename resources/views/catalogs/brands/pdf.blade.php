<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <div class="text-center">
            <h3>Danh sách thương hiệu</h3>
        </div>
        <table class="table table-bordered pdf">
            <thead>
            <tr>
                <th>ID</th>
                <th>Tên thương hiệu</th>
                <th>Vị trí</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Người tạo</th>
            </tr>
            </thead>
            <tbody>
            @foreach($brands as $brand)
                <tr>
                    <td>{{ $brand->id }}</td>
                    <td>{{ $brand->name }}</td>
                    <td>{{ $brand->position }}</td>
                    <td>@if($brand->status == 1) Hoạt động @else Khóa @endif</td>
                    <td>{{ \Carbon\Carbon::parse($brand->created_at)->format("d/m/Y") }}</td>
                    <td>@if($brand->created_by){{ $brand->employee->name }}@else Admin @endif</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </body>
</html>
