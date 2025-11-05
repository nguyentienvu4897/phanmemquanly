<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
                <td colspan="4" style="font-size: 15px; font-weight: bold; vertical-align: center; text-align: center">Phụ lục hợp đồng</td>
            </tr>
            <tr>
                <td colspan="4" style="vertical-align: center; text-align: center"><i>(Số: {{$data['SO_PHU_LUC']}})</i></td>
            </tr>
            <tr>
                <td colspan="4" style="vertical-align: center; text-align: center">
                    <i>(Kèm theo và là một phần không thể tách rời của HĐKT số {{$data['SO_HOP_DONG']}})</i>
                </td>
            </tr>
            <tr>
                <td style="border: 1px solid black"><b>STT</b></td>
                <td style="border: 1px solid black"><b>Tên sản phẩm và Thông số kỹ thuật</b></td>
                <td style="border: 1px solid black"><b>Model</b></td>
                <td style="border: 1px solid black"><b>Hình ảnh</b></td>
            </tr>
            @foreach($data['HANG_HOA'] as $index => $product)
            <tr>
                <td style="vertical-align: center; border: 1px solid black; width: 95px">{{$index + 1}}</td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px">
                    {{$product->product_name}}<br>
                    Thương hiệu: {{$product->brand->name}}<br>
                    Xuất xứ: {{$product->origin->name}}<br>
                    Thông số cơ bản:<br>
                    {!! excelSafe($product->attribute_extra_content) !!}
                    Đặc điểm:<br>
                    {!! excelSafe($product->extend_attributes) !!}
                </td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px">{{$product->model_name}}</td>
                <td style="vertical-align: center; border: 1px solid black; width: 220px">
                    {!!$product->avatar ? '<img width="50" height="50" src="'.safeImage($product->avatar).'">' : ''!!}
                </td>
            </tr>
            @endforeach
            <tr>
                <td colspan="4"></td>
            </tr>
            <tr>
                <td colspan="4">
                    Địa chỉ giao hàng: {{ $data['DIA_CHI_GIAO_HANG'] }}
                </td>
            </tr>
            <tr>
                <td colspan="4">Quý khách cần biết thêm chi tiết hoặc để được tư vấn kỹ hơn xin đừng ngần ngại liên hệ với tôi.</td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center"><b>Đại diện kinh doanh</b></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="2" style="height: 50px"></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center"><b>{{ $data['NGUOI_TAO'] }}</b></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center">{{ $data['DIEN_THOAI_NGUOI_TAO'] }}</td>
                <td colspan="2"></td>
            </tr>
        </table>
    </body>
</html>
