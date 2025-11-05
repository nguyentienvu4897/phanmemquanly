<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <div class="text-center">
            <h3>Danh sách nhóm hàng hóa</h3>
        </div>
        <table class="table table-bordered pdf">
            <thead>
            <tr>
                <th>ID</th>
                <th>Tên nhóm</th>
                <th>Vị trí</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Người tạo</th>
            </tr>
            </thead>
            <tbody>
            @foreach($groups as $group)
                <tr>
                    <td>{{ $group->id }}</td>
                    <td>{{ $group->name }}</td>
                    <td>{{ $group->sort_order }}</td>
                    <td>@if($group->status == 1) Hoạt động @else Khóa @endif</td>
                    <td>{{ \Carbon\Carbon::parse($group->created_at)->format("d/m/Y") }}</td>
                    <td>@if($group->created_by){{ $group->employee->fullname }}@else Admin @endif</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </body>
</html>
