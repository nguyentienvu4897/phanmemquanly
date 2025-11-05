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
            <td colspan="9"></td>
        </tr>
        <tr>
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">PHIẾU BÁO HÀNG VỀ</td>
        </tr>
        <tr>
            <td colspan="9" style="vertical-align: center; text-align: center"><i>Ngày {{$data['NGAY']}} Tháng {{$data['THANG']}} Năm {{$data['NAM']}}</i></td>
        </tr>
        <tr>
            <td  colspan="2" style="font-weight: bold">Số hợp đồng: </td>
            <td colspan="3">{{$data['SO_HOP_DONG']}}</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Kho nhập:</td>
            <td colspan="3">{{$data['KHO_NHAP']}}</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Ngày về:</td>
            <td colspan="3">{{$data['NGAY_VE']}}</td>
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
            <td style="text-align:center" colspan="4">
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
