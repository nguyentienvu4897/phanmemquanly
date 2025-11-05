<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <style>
            #customers {
                border-collapse: collapse;
                width: 100%;
            }

            #customers td, #customers th {
                border: 1px solid #ddd;
                padding: 8px;
            }

            #customers tr:nth-child(even){background-color: #f2f2f2;}

            #customers tr:hover {background-color: #ddd;}

            #customers th {
                padding-top: 12px;
                padding-bottom: 12px;
                text-align: left;
                background-color: #4CAF50;
                color: white;
            }
        </style>
    </head>
    <body>
        <table class="table table-bordered" id="customers">
            <thead>
            <tr>
                <th>Id</th>
                <th>Tên thương hiệu</th>
                <th>Vị trí</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Người tạo</th>
            </tr>
            </thead>
            <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->position }}</td>
                    <td>@if($category->status == 1) Hoạt động @else Khóa @endif</td>
                    <td>{{ $category->created_at->format("d/m/Y") }}</td>
                    <td>@if($category->created_by){{ $category->employee->fullname }}@else Admin @endif</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </body>
</html>
