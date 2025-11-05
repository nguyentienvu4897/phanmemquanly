<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <div class="text-center">
            <h3>Danh sách hãng sản xuất</h3>
        </div>
        <table class="table table-bordered pdf">
            <thead>
            <tr>
                <th>ID</th>
                <th>Tên hãng sản xuất</th>
                <th>Mã</th>
                <th>Người mua</th>
                <th>Đại diện hãng</th>
            </tr>
            </thead>
            <tbody>
            @foreach($manufactures as $manufacture)
                <tr>
                    <td>{{ $manufacture->id }}</td>
                    <td>{{ $manufacture->name }}</td>
                    <td>{{ $manufacture->code }}</td>
                    <td>{{ $manufacture->buyer ? $manufacture->buyer->info->fullname : '' }}</td>
                    <td>{{ $manufacture->deputy ? $manufacture->deputy->info->fullname : '' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </body>
</html>
