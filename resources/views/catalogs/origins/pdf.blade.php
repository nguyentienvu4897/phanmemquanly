<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <div class="text-center">
            <h3>Danh sách xuất xứ hàng hóa</h3>
        </div>
        <table class="table table-bordered pdf">
            <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Vị trí</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Người tạo</th>
            </tr>
            </thead>
            <tbody>
            @foreach($origins as $origin)
                <tr>
                    <td>{{ $origin->id }}</td>
                    <td>{{ $origin->name }}</td>
                    <td>{{ $origin->position }}</td>
                    <td>@if($origin->status == 1) Hoạt động @else Khóa @endif</td>
                    <td>{{ \Carbon\Carbon::parse($origin->created_at)->format("d/m/Y") }}</td>
                    <td>@if($origin->created_by){{ $origin->employee->fullname }}@else Admin @endif</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </body>
</html>
