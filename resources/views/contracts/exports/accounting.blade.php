<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table>
            <tr>
                <td colspan="4" style="vertical-align: center; text-align: center; font-weight: bold; font-size: 12px">
                    HỖ TRỢ HẠCH TOÁN KẾ TOÁN
                </td>
            </tr>
            <tr>
                <td colspan="4" style="vertical-align: center; text-align: center; font-size: 8px">
                    <i>Hợp đồng số {{$data['SO_HOP_DONG']}}</i>
                </td>
            </tr>
            <tr>
                <td colspan="4"></td>
            </tr>
            <tr>
                <td style="text-align:right;">1.</td>
                <td style="width:423px">Tên nhân viên: {{$data['NVKD']}}</td>
                <td></td>
                <td>Bộ phận: {{$data['PHONG_BAN']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">2.</td>
                <td colspan="3">Tên khách hàng: {{$data['KHACH_HANG']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">3.</td>
                <td>Hợp đồng ký do (công ty/nhân viên):</td>
                <td> </td>
                <td style="text-align:center;"> </td>
            </tr>
            <tr>
                <td style="text-align:right;">4.</td>
                <td>Gia công ty ban hành chưa có thuế VAT:</td>
                <td> </td>
                <td style="text-align:right;">{{$data['GIA_NET']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">5.</td>
                <td>Phần giảm giá cho khách(%):</td>
                <td> </td>
                <td style="text-align:right">{{$data['GIAM_GIA']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">6.</td>
                <td>Giá bán thực thu theo hợp đồng(chưa VAT):</td>
                <td> </td>
                <td style="text-align:right;">{{$data['THANH_TIEN_SAU_GIAM_GIA']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">7.</td>
                <td>Chi phí khách hàng:</td>
                <td> </td>
                <td style="text-align:right;">{{$data['CHI_PHI_KHACH_HANG']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">8.</td>
                <td>Giá bán hợp đồng chưa VAT(=6+7)</td>
                <td> </td>
                <td style="text-align:right;">{{$data['THANH_TIEN_SAU_GUI_GIA']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">9.</td>
                <td>Giá bán hợp đồng bao gồm VAT</td>
                <td> </td>
                <td style="text-align:right;">{{$data['TONG_CONG']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">10.</td>
                <td>Thưởng NVKD</td>
                <td> </td>
                <td style="text-align:right;">{{$data['HOA_HONG_KHACH_HANG']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">11.</td>
                <td>Thuế tạm tính(=7 x % thuế)</td>
                <td> </td>
                <td style="text-align:right;">{{$data['THUE_GUI_GIA']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">12.</td>
                <td>Tổng công ty thu về (=9-7+11-10)</td>
                <td> </td>
                <td style="text-align:right;">{{$data['CONG_TY_THU_VE']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">13.</td>
                <td>Hoa hồng phòng</td>
                <td> </td>
                <td style="text-align:right;">{{$data['HOA_HONG_PHONG']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;"></td>
                <td>13.1. Hoa hồng trưởng phòng({{$data['HOA_HONG_TRUONG_PHONG_%']}}%)</td>
                <td> </td>
                <td style="text-align:right;">{{$data['HOA_HONG_TRUONG_PHONG']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;"></td>
                <td>13.2. Hoa hồng nhân viên({{$data['HOA_HONG_NHAN_VIEN_%']}}%)</td>
                <td></td>
                <td style="text-align:right;">{{$data['HOA_HONG_NHAN_VIEN']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">14.</td>
                <td>Chi phí rủi ro</td>
                <td></td>
                <td style="text-align:right;">{{$data['CHI_PHI_RUI_RO']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">15.</td>
                <td>Doanh số lũy tiến</td>
                <td> </td>
                <td style="text-align:right;">{{$data['THUONG_NVKD']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">16.</td>
                <td>Thời hạn khách hàng nợ đến ngày</td>
                <td> </td>
                <td style="text-align:right;"> </td>
            </tr>
            <tr>
                <td style="text-align:right">17.</td>
                <td>Chi phí phải trả khách hàng(=7+10-11)</td>
                <td> </td>
                <td style="text-align:right;">{{$data['TRA_KH']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">18.</td>
                <td>Chi phí phát triển thị trường</td>
                <td> </td>
                <td style="text-align:right;">{{$data['PT_THI_TRUONG']}}</td>
            </tr>
            <tr>
                <td style="text-align:right;">19.</td>
                <td colspan="2">Tên đại diện giao dịch KH: {{$data['NGUOI_DAI_DIEN']}}</td>
                <td>Chức vụ: {{$data['CHUC_VU_NGUOI_DAI_DIEN']}}</td>
            </tr>
            <tr>
                <td colspan="4"></td>
            </tr>
            <tr>
                <td style="width: 105px"></td>
                <td style="text-align:center; width:140px"><strong>{{$data['CHUC_VU_NGUOI_DUYET']}}</strong></td>
                <td style="width: 110px"></td>
                <td style="text-align:center; width:135px"><strong>Ban Giám đốc</strong></td>
            </tr>
            <tr>
                <td style="height: 135px"></td>
                <td></td>
                <td> </td>
                <td> </td>
            </tr>
            <tr>
                <td></td>
                <td style="text-align:center;"><strong>{{$data['NGUOI_DUYET']}}</strong><br />
                Điện thoại: {{$data['DIEN_THOAI_NGUOI_DUYET']}}</td>
                <td></td>
                <td></td>
            </tr>
        </table>
    </body>
</html>
