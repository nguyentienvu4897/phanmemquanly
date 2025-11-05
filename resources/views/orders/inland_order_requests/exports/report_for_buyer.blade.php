<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table class="table" style="width:100%">
    <thead>
    <tr>
            <td colspan="16"><img alt="" width="640" height="100" src="{{ ($user) ? safeImage($user->info->company->header) : '' }}"/></td>
    </tr>
    <tr class="">
        <td colspan="16" style="text-align: center; font-weight: bold; font-size: 20px">BÁO CÁO DUYỆT GIÁ HÀNG MUA NGOÀI THEO HÀNG HÓA</td>
    </tr>
    <tr class="no-border">
        <td colspan="16" style="text-align: center; font-size: 10px">Từ ngày: {{ $from_date }} đến ngày: {{ $to_date }}</td>
    </tr>
    <tr>
        <td style="vertical-align: center;border: 1px solid black; width: 60px"><b>STT</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;  width: 220px"><b>Tên hàng hóa</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;  width: 100px;"><b>Mã hàng hóa</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 110px"><b>Phiếu yêu cầu</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;width: 120px"><b>Ngày yêu cầu</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px"><b>Người yêu cầu</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px"><b>Phòng yêu cầu</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;width: 120px"><b>Người duyệt giá</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px"><b>Ngày duyệt giá</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Số Lượng</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Đơn giá đề xuất mua</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Thành tiền đề xuất mua</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Đơn giá duyệt mua</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Thành tiền duyệt mua</b></td>
        <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Chênh lệch</b></td>
    </tr>
    <tr>
        <td colspan="9" style="vertical-align: center; text-align: center; border: 1px solid black; font-weight: bold;">Tổng cộng</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 70px">{{ $data->sum_qty }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px"></td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px">{{ $data->sum_total_suggest_price }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px"></td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px">{{ $data->sum_total_supplier_price }}</td>
        <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px">{{ $data->sum_diff_price }}</td>
    </tr>
    @foreach($data as $index => $product)
        <tr>
            <td style="vertical-align: center;border: 1px solid black; width: 60px">{{$index + 1}}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;  width: 220px">{{ $product->p_name }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;  width: 100px;">{{ $product->p_code }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 110px;text-align: left;">{{ $product->code }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;width: 120px">{{ $product->created_at ? Carbon\Carbon::parse($product->created_at)->format('d/m/Y') : '' }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px">{{ $product->e_fullname }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px">{{ $product->d_code }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;width: 120px">{{ $product->ap_fullname }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px">{{ $product->approved_time ? Carbon\Carbon::parse($product->approved_time)->format('d/m/Y') : '' }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ $product->p_qty }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ $product->p_suggest_price }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ $product->total_suggest_price }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ $product->p_supplier_price }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ $product->total_supplier_price }}</td>
            <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">{{ $product->diff_price }}
            </td>
        </tr>
    @endforeach
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="3" style="vertical-align: center; text-align: center;">Ngày {{ date('d') }} Tháng {{ date('m') }} Năm {{ date('Y') }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="3" style="vertical-align: center; text-align: center;"><b>Người lập</b></td>
        </tr>
    </thead>
</table>

</body>
</html>
