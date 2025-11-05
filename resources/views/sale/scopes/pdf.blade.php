<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <style>
            #table {
                border-collapse: collapse;
                width: 100%;
            }

            #table td, #table th {
                border: 1px solid #ddd;
                padding: 8px;
            }

            #table tr:nth-child(even){background-color: #f2f2f2;}

            #table tr:hover {background-color: #ddd;}

            #table th {
                padding-top: 12px;
                padding-bottom: 12px;
                text-align: left;
                background-color: #4CAF50;
                color: white;
            }
        </style>
    </head>
    <body>
        <table class="table table-bordered" id="table">
            <thead>
            <tr>
                <th>Id</th>
                <th>Mã phòng ban</th>
                <th>Tên phòng ban</th>
                <th>Trạng thái</th>
            </tr>
            </thead>
            <tbody>
            @foreach($departments as $department)
                <tr>
                    <td>{{ $department->id }}</td>
                    <td>{{ $department->code }}</td>
                    <td>{{ $department->name }}</td>
                    <td>@if($department->status == 1) Hoạt động @else Khóa @endif</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </body>
</html>
