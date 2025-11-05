<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<div>

    <table style="width:100%">
        <tr>
            <td colspan="9"></td>
        </tr>
        <tr>
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">DANH SÁCH PHIẾU CUNG CẤP THÔNG TIN LÀM BÁO GIÁ
            </td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Thời gian:</td>
            <td colspan="2">{{$data['THOI_GIAN']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Phòng yêu cầu:</td>
            <td colspan="2">{{$data['PHONG_YEU_CAU']}}</td>
        </tr>
    </table>

</div>


    {!! $data['CHI_TIET'] !!}

</body>
</html>
