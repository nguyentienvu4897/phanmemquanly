<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
<div>
    <table style="width:100%">
        <tr>
            <td colspan="9"><img alt="" width="640" src="{{safeImage($data['HEADER'])}}"/></td>
        </tr>
        <tr>
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">PHIẾU BÁO HÀNG VỀ</td>
        </tr>
        <tr>
            <td colspan="9" style="vertical-align: center; text-align: center"><i>Ngày {{$data['NGAY']}} Tháng {{$data['THANG']}} Năm {{$data['NAM']}}</i></td>
        </tr>
        <tr>
            <td style="font-weight: bold">Số phiếu: </td>
            <td>{{$data['SO_PHIEU']}}</td>
            <td style="font-weight: bold">Kho nhập:</td>
            <td>{{$data['KHO_NHAP']}}</td>
            <td style="font-weight: bold">Dự kiến về kho:</td>
            <td>{{$data['NGAY_DU_KIEN_VE_KHO']}}</td>
            <td style="font-weight: bold">Số Hợp dồng:</td>
            <td>{{$data['SO_HOP_DONG']}}</td>
        </tr>
        <tr>
            <td style="font-weight: bold">Người lập: </td>
            <td>{{$data['NGUOI_TAO']}}</td>
            <td style="font-weight: bold">Ngày lập:</td>
            <td>{{$data['NGAY_TAO']}}</td>
            <td style="font-weight: bold">Ghi chú:</td>
            <td>{{$data['GHI_CHU']}}</td>
        </tr>

    </table>
</div>

<div>

    {!! $data['CHI_TIET'] !!}

    <table style="width:100%">
        <tr>
            <td style="text-align:center" colspan="2">

            </td>
            <td style="text-align:center" colspan="2">

            </td>
            <td style="text-align:center" colspan="2">

            </td>
            <td style="text-align:center" colspan="2">

            </td>
            <td style="text-align:center" colspan="2">
                <strong>Người lập phiếu</strong>
            </td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="2"></td>
            <td colspan="2"></td>
            <td colspan="2"></td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td></td>
            <td style="text-align:center; font-weight: bold" colspan="2">

            </td>
            <td colspan="3"></td>
            <td style="text-align:center; font-weight: bold" colspan="3">
            </td>
        </tr>
        <tr>
            <td></td>
            <td style="text-align:center; font-weight: bold" colspan="2">

            </td>
            <td colspan="3"></td>
            <td style="text-align:center" colspan="3">
            </td>
        </tr>
    </table>

</div>
</body>
</html>
