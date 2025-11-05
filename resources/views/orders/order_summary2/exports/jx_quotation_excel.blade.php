<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
                <td colspan="8"><img alt="" width="1280" src="{{safeImage($data['HEADER'])}}"/></td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center"><b>PURCHASE ORDER</b></td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center"><b>ĐƠN HÀNG</b></td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center"></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: left; border-top: 1px solid black;">DATE/Ngày:</td>
                <td colspan="6" style="text-align: left; border-top: 1px solid black; border-right: 1px solid black;">{{ $data['DATE'] ?? '' }}</td>
            </tr>
            <tr >
                <td colspan="2" style="text-align: left"><b>PURCHASE ORDER NO/ Số PO:</b></td>
                <td colspan="6" style="text-align: left; border-right: 1px solid black;"><b>{{ $data['SO_DON_HANG'] }}</b></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: left; border-bottom: 1px solid black;"><b>DELIVERY TO/ Địa điểm giao hàng:</b></td>
                <td colspan="6" style="text-align: left; border-bottom: 1px solid black; border-right: 1px solid black;"><b>{{ excelSafe($data['DIA_CHI_CONG_TY']) }}</b></td>
            </tr>
            <tr>
                <td colspan="8"></td>
            </tr>
            <tr>
                <td colspan="3"><b>SUPPLIER/ NHÀ CUNG CẤP:</b></td>
                <td colspan="5"><b>DISTRIBUTOR/ NHÀ PHÂN PHỐI:</b></td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black; border-top: 1px solid black;"><b>{{excelSafe($data['TEN_NCC'])}}</b></td>
              <td colspan="5" style="border-right: 1px solid black; border-top: 1px solid black;"><b>{{excelSafe($data['TEN_CONG_TY'])}}</b></td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black;">{{excelSafe($data['DIA_CHI_NCC'])}}</td>
              <td colspan="5" style="border-right: 1px solid black;">{{excelSafe($data['DIA_CHI_CONG_TY'])}}</td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black;">Attn/Người liên hệ:{{excelSafe($data['LIEN_HE'])}}</td>
              <td colspan="5" style="border-right: 1px solid black;">Attn/Người liên hệ: Ms.Hương - GĐ phòng KD (0938490123)</td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black;">Tel: {{excelSafe($data['DIEN_THOAI_NCC'])}}</td>
              <td colspan="5" style="border-right: 1px solid black;">Tel: {{excelSafe($data['DIEN_THOAI_CONG_TY'])}}</td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black;">Fax: {{excelSafe($data['FAX'] ?? '')}}</td>
              <td colspan="5" style="border-right: 1px solid black;">Fax: {{excelSafe($data['COMPANY_FAX'] ?? '')}}</td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black;">Tax Code/ Mã số thuế: {{excelSafe($data['MST_NCC'])}}</td>
              <td colspan="5" style="border-right: 1px solid black;">Tax Code/ Mã số thuế: {{excelSafe($data['MST_CONG_TY'])}}</td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black;">Bank account/ Tài khoản: {{excelSafe($data['STK_NCC'])}}</td>
              <td colspan="5" style="border-right: 1px solid black;">Bank account/ Tài khoản:</td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black;">Account name/ Tên tài khoản: {{excelSafe($data['TEN_TK_NCC'])}}</td>
              <td colspan="5" style="border-right: 1px solid black;">Account name/ Tên tài khoản:</td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black; border-bottom: 1px solid black;">Bank name/ Tên ngân hàng: {{excelSafe($data['NGAN_HANG_NCC'])}}</td>
              <td colspan="5" style="border-right: 1px solid black; border-bottom: 1px solid black;">Bank name/ Tên ngân hàng:</td>
            </tr>
            <tr>
              <td colspan="8"></td>
            </tr>
            <tr>
              <td colspan="8">Dear Supplier/ Kính gửi Quý Công ty,</td>
            </tr>
            <tr>
              <td colspan="8">We would like to order the following goods/ Chúng tôi xin đặt lô hàng như sau :</td>
            </tr>
            <tr>
              <td colspan="8"></td>
            </tr>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>No<br>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>PRODUCT NAME<br>Tên sản phẩm</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>PRODUCT CODE<br>Mã sản phẩm</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>PACKAGE<br>Cung cách đóng gói</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>QUANTITY<br>Số lượng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>PRICE/CTN<br>Đơn giá(VNĐ)</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" colspan="2"><b>TOTAL AMOUNT<br>Thành tiền(VNĐ)</b></td>
            </tr>
            @php
              $total = 0;
              $qty_total = 0;
            @endphp

            @foreach($data['DS_HANG'] as $index => $product)
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px">{{ $index + 1 }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 280px">{{ excelSafe($product->product_name) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 280px">{{ excelSafe($product->code) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 150px">{{ excelSafe($product->unit_name) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 150px">{{ formatCurrency($product->total_qty) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black; width: 150px">{{ formatCurrency($product->price) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black; width: 150px" colspan="2">{{ formatCurrency($product->total_qty * $product->price) }}</td>
                </tr>
                @php
                  $total += $product->total_qty * $product->price;
                  $qty_total += $product->total_qty;
                @endphp
            @endforeach
            @php
              $vat_amount = ($data['vat'] ?? 0) * $total / 100;
              $total_amount = $total + $vat_amount;
            @endphp
            <tr>
              <td style="text-align: center; border: 1px solid black;" colspan="4">TOTAL/ TỔNG</td>
              <td style="text-align: center; border: 1px solid black;">{{ formatCurrency($qty_total) }}</td>
              <td style="text-align: center; border: 1px solid black;"></td>
              <td style="text-align: right; border: 1px solid black;" colspan="2">{{ formatCurrency($total) }}</td>
            </tr>
            <tr>
              <td style="text-align: center; border: 1px solid black;" colspan="4">VAT ({{ $data['vat'] ?? 0 }}%)</td>
              <td style="text-align: center; border: 1px solid black;"></td>
              <td style="text-align: center; border: 1px solid black;"></td>
              <td style="text-align: right; border: 1px solid black;" colspan="2">{{ formatCurrency($vat_amount) }}</td>
            </tr>
            <tr>
              <td style="text-align: center; border: 1px solid black;" colspan="4">Tổng số tiền phải thanh toán (VAT)</td>
              <td style="text-align: center; border: 1px solid black;"></td>
              <td style="text-align: center; border: 1px solid black;"></td>
              <td style="text-align: right; border: 1px solid black;" colspan="2">{{ formatCurrency($total_amount) }}</td>
            </tr>
            <tr>
              <td colspan="8"></td>
            </tr>
            <tr>
              <td colspan="8"><b>The above price is in VND,  included Environment tax and  excluded Value added tax/ Đơn giá trên tính theo VND, đã bao gồm thuế môi trường, chưa bao gồm thuế Giá trị gia tăng.</b></td>
            </tr>
            <tr>
              <td colspan="8">REMARK/ GHI CHÚ: {{excelSafe($data['NOTE'] ?? "")}}</td>
            </tr>
            <tr>
              <td colspan="8"></td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black; border-top: 1px solid black;">Distributor/ Nhà phân phối</td>
              <td colspan="5" style="border-right: 1px solid black; border-top: 1px solid black;"><b>{{ excelSafe('JX Nippon Oil & Energy Vietnam') }}</b></td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black;">Confirmed by/ Xác nhận:</td>
              <td colspan="5" style="border-right: 1px solid black;">Confirmed by/ Xác nhận:</td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black;"></td>
              <td colspan="2">Marketing PIC  </td>
              <td colspan="3" style="border-right: 1px solid black;">  Logistic PIC</td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black;"></td>
              <td colspan="2"></td>
              <td colspan="3" style="border-right: 1px solid black;">Delivery date/</td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black;">Distributor PIC</td>
              <td colspan="2"> </td>
              <td colspan="3" style="border-right: 1px solid black;"> Ngày giao hàng: </td>
            </tr>
            <tr>
              <td colspan="3" style="border-right: 1px solid black; border-bottom: 1px solid black;"> Date/ Ngày ký: </td>
              <td colspan="2" style="border-bottom: 1px solid black;">  Date/ Ngày ký:  </td>
              <td colspan="3" style="border-right: 1px solid black; border-bottom: 1px solid black;"> Date/ Ngày ký:    </td>
            </tr>
        </table>
    </body>
</html>
