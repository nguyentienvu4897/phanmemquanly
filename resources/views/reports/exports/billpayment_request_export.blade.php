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
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">PHIẾU
                ĐỀ NGHỊ THANH TOÁN
            </td>
        </tr>
        <tr>
            <td colspan="9" style="vertical-align: center; text-align: center"><i>Ngày {{$data['NGAY']}}
                    Tháng {{$data['THANG']}} Năm {{$data['NAM']}}</i></td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Hình thức thanh toán:</td>
            <td colspan="2">{{$data['HINH_THUC_THANH_TOAN']}}</td>

            <td colspan="2" style="font-weight: bold">Ngày lập:</td>
            <td colspan="2">{{$data['NGAY_LAP']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Loại thanh toán:</td>
            <td colspan="2">{{$data['LOAI_THANH_TOAN']}}</td>

            <td colspan="2" style="font-weight: bold">Người lập:</td>
            <td colspan="2">{{ $data['NGUOI_LAP']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Lý do chi:</td>
            <td colspan="2">{{$data['LY_DO_CHI']}}</td>

            <td colspan="2" style="font-weight: bold">Phòng ban:</td>
            <td colspan="2">{{$data['PHONG_BAN']}}</td>
        </tr>


            <tr>
                <td colspan="2" style="font-weight: bold">Tỷ giá:</td>
                <td colspan="2" style="text-align: left">{{($data['TY_GIA'])}}</td>
            </tr>


    </table>
</div>

<div>

    {!! $data['CHI_TIET'] !!}

</div>
<table class="table" style="width:100%">
    <thead>
        <tr></tr>
        <tr></tr>
        <tr>
            <td colspan="2" style="text-align: center;"><b>BAN GIAM ĐỐC</b></td>
            <td colspan="2" style="text-align: center;"><b>KẾ TOÁN TRƯỞNG</b></td>
            <td colspan="2" style="text-align: center;"><b>KT CÔNG NỢ</b></td>
            <td colspan="2" style="text-align: center;"><b>TRƯỞNG PHÒNG</b></td>
            <td colspan="2" style="text-align: center;"><b>NGƯỜI LẬP PHIẾU</b></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: center;">(Ký, họ tên đóng dấu)</td>
            <td colspan="2" style="text-align: center;">(Ký, họ tên)</td>
            <td colspan="2" style="text-align: center;">(Ký, họ tên)</td>
            <td colspan="2" style="text-align: center;">(Ký, họ tên)</td>
            <td colspan="2" style="text-align: center;">(Ký, họ tên)</td>
        </tr>
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr>
            <td colspan="2" style="text-align: center; word-wrap: break-word; vertical-align: center; height: 40px">{!! $data['BAN_GIAM_DOC'] !!}</td>
            <td colspan="2" style="text-align: center; word-wrap: break-word; vertical-align: center; height: 40px">{!! $data['KE_TOAN_TRUONG'] !!}</td>
            <td colspan="2" style="text-align: center; word-wrap: break-word; vertical-align: center; height: 40px">{!! $data['NGUOI_NHAN_TIEN'] !!}</td>
            <td colspan="2" style="text-align: center; word-wrap: break-word; vertical-align: center; height: 40px">{!! $data['TRUONG_PHONG'] !!}</td>
            <td colspan="2" style="text-align: center; word-wrap: break-word; vertical-align: center; height: 40px">{!! $data['NGUOI_LAP_PHIEU'] !!}</td>
        </tr>
    </thead>
</table>
</body>
</html>
