<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ asset('lib/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('css/pdf.css') }}" rel="stylesheet" type="text/css" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@500&family=Roboto:wght@500&display=swap" rel="stylesheet">
        <style media="print">
            @page {
                size: landscape;
            }
            #content {
                padding: 15mm;
            }
        </style>
        <style>
            body {
                background-color: #eee;
                font-family: 'Roboto', sans-serif;
            }
            .result {
                font-family: 'Roboto Slab', serif;
            }
            #print {
                position: fixed;
            }
            #content {
                width: 297mm;
                padding: 15mm;
                border: 1px #D3D3D3 solid;
                border-radius: 5px;
                background: white;
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            }
            hr {
                border-top: 1px solid rgba(0,0,0);
            }

        </style>
        <script>
            function printPDF() {
                var printWindow = window.open('', 'Tân Phát', 'height=1600,width=920');
                printWindow.document.write('<!DOCTYPE html><html><head>');
                printWindow.document.write(`<title></title>`);
                printWindow.document.write(`<link href="{{ asset('lib/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" /><link href="{{ asset('css/pdf.css') }}" rel="stylesheet" type="text/css" />`);
                printWindow.document.write(`
                <style>
                    @page {
                        size: landscape;
                    }

                    body {
                        margin: 0px;
                        font-family: 'Roboto', sans-serif;
                    }

                    table, tr, td, th, tbody, thead, tfoot {
                        page-break-inside: auto !important;
                    }

                    .MsoBodyTextIndent {
                        margin-right: 0!important;
                    }

                    hr {
                        border-top: 1px solid rgba(0,0,0);
                    }

                    .result {
                        font-family: 'Roboto Slab', serif;
                    }

                </style>
                `);
                printWindow.document.write('</head><body >');
                printWindow.document.write(document.getElementById('content').outerHTML);
                printWindow.document.write('</body></html>');
                printWindow.document.close();
                printWindow.onload = function() {
                    printWindow.print();
                }
            }
        </script>
    </head>
    <body>
        <button onclick="printPDF()" style="padding: 5px 10px; margin-top: 10px; margin-left: 10px" class="d-print-none" id="print">In</button>
        <div style="display: flex; justify-content: center">
            <div id="content">
                <div style="width: 100%; padding: 10px; font-size: 12px;">
                    <table cellpadding="1" cellspacing="1" class="block no-border" style="width:100%">
                        <tbody>
                            <tr>
                                <td colspan="4" style="text-align:center; width:788px">
                                <div><span style="font-size:20px"><strong>ĐƠN BẢO HIỂM H&Agrave;NG HO&Aacute;</strong></span><br />
                                <em>Số : {{ $object->form_code}}</em></div>

                                <div> </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div>
                    <p style="padding-left:12pt; padding-top:6pt; text-align:left; text-indent:0pt">Tr&ecirc;n cơ sở Giấy y&ecirc;u cầu của Người được bảo hiểm, TỔNG C&Ocirc;NG TY BẢO HIỂM BIDV (BIC) đồng &yacute; bảo hiểm cho c&aacute;c h&agrave;ng h&oacute;a được k&ecirc; khai dưới đ&acirc;y theo điều kiện/ điều khoản được chỉ r&otilde; trong Đơn bảo hiểm n&agrave;y v&agrave;/ hoặc Phụ lục đ&iacute;nh k&egrave;m hoặc Đơn sửa đổi bổ sung (nếu c&oacute;).</p>

                    <table cellspacing="0" style="border-collapse:collapse; margin-left:7.08998pt; width:100%">
                        <tbody>
                            <tr>
                                <td>Người được bảo hiểm:</td>
                                <td colspan="3">
                                    <p>CÔNG TY CỔ PHẦN CÔNG NGHỆ THIẾT BỊ TÂN PHÁT</p>
                                </td>
                            </tr>
                            <tr>
                                <td >
                                    <p>Địa chỉ:</p>
                                </td>
                                <td colspan="3">
                                    <p>SỐ 189 PHAN TRỌNG TUỆ , XÃ THANH LIỆT, HUYỆN THANH TRÌ, THÀNH PHỐ HÀ NỘI, VIỆT NAM</p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    <p>H&agrave;ng h&oacute;a được bảo hiểm:</p>
                                    Hàng hóa chi tiết theo hợp đồng mua bán số  {{ $object['buy_contract2_code'] }} ngày {{ $object->contract_signing_date ?  \Carbon\Carbon::parse($object['contract_signing_date'])->format('d/m/Y') : ''}}
                                </td>
                            </tr>
                            <tr>
                                <td width="210px">Phương thức đ&oacute;ng g&oacute;i:</td>
                                <td>{{ $object->packaging_label ? $object->packaging_label : 'Báo sau'}}</td>
                                <td width="210px">Số hợp đồng/h&oacute;a đơn:</td>
                                <td>{{ $object['buy_contract2_code'] ? $object['buy_contract2_code'] : 'Báo sau' }}</td>
                            </tr>
                            <tr>
                                <td width="210px">Phương tiện vận chuyển:</td>
                                <td>{{ $object['vehicle_number_name'] ? $object['vehicle_number_name'] : 'Báo sau' }}</td>
                                <td>Số L/C:</td>
                                <td>
                                    {{ $object->lc_number ? $object->lc_number : 'Báo sau' }}
                                </td>
                            </tr>
                            <tr>
                                <td>Đi từ:</td>
                                <td>{{ $object->nation->name ? $object->nation->name : 'Báo sau'}}</td>
                                <td>Đến:</td>
                                <td>{{ $object->warehouse->name ? $object->warehouse->name : 'Báo sau'}}</td>
                            </tr>
                            <tr>
                                <td>Chuyển tải:</td>
                                <td>{{ $object->convey == 1 ? 'Cho phép' : 'Không cho phép' }}</td>
                                <td>Ng&agrave;y khởi h&agrave;nh</td>
                                <td> {{ $object->start_date ?  \Carbon\Carbon::parse($object['start_date'])->format('d/m/Y') : 'Báo sau'}}</td>
                            </tr>
                            <tr>
                                <td>Vận đơn:</td>
                                <td>{{ $object->waybill_number ? $object->waybill_number : 'Báo sau' }}</td>
                                <td>Ng&agrave;y Vận đơn:</td>
                                <td>{{ $object->invoice2_date ?  \Carbon\Carbon::parse($object['invoice2_date'])->format('d/m/Y') : 'Báo sau'}} </td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                <p>Điều kiện bảo hiểm:</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- {{ $object['insurance_condition']}}</p>

                                <!-- <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- C&aacute;c điều kiện, điều khoản kh&aacute;c tham chiếu hợp đồng nguy&ecirc;n tắc/bao số 01/2023/BICTL-TANPHAT k&yacute; ng&agrave;y 08/05/2023</p> -->

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Loại trừ c&aacute;c tổn thất ph&aacute;t sinh trước thời điểm cấp đơn bảo hiểm</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Điều khoản loại trừ chất Amiang</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Điều khoản Sửa đổi bổ sung h&agrave;ng hải về tổn thất bởi thiết bị c&ocirc;ng nghệ th&ocirc;ng tin LMA5403</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Điều khoản loại trừ nhiễm xạ, vũ kh&iacute; h&oacute;a học, sinh học, h&oacute;a sinh v&agrave; điện từ CL370 - 10.11.2003 & Sửa đổi bổ sung tại Mỹ & Canada – USCAN B 29/1/04</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Điều khoản loại trừ rủi ro năng lượng hạt nh&acirc;n (h&agrave;ng hải) 01.01.89</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Điều khoản loại trừ rủi ro khủng bố 16/11/01 XL2001/002</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Điều khoản chấm dứt h&agrave;nh tr&igrave;nh (khủng bố) JC2009/056 01/01/2009</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Điều khoản loại trừ v&agrave; giới hạn theo c&aacute;c sắc lệnh quốc tế LMA 3100</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Điều khoản hủy bỏ chiến tranh, đ&igrave;nh c&ocirc;ng (h&agrave;ng h&oacute;a)</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Điều khoản loại trừ bệnh truyền nhiễm JX2020-009A</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Điều khoản loại trừ Nga v&agrave; Ucraina</p>

                                <p style="padding-left:9pt; text-align:left; text-indent:-4pt">- Điều khoản loại trừ chiến tranh giữa năm cường quốc JC2023-024</p>

                                <p> </p>

                                <p> </p>

                                <p> </p>

                                <p> </p>

                                <p> </p>
                                </td>
                            </tr>
                            <tr>
                                <td width="250px">Số tiền bảo hiểm:</td>
                                <td colspan="3">{{ number_format($object->total_insurance_country_number) }} VNĐ (110% Invoice (tương đương {{ number_format($object->total_insurance_foreign_number) }} {{ $currency[$object['currency_id']]}}))</td>
                            </tr>
                            <tr>
                                <td>Tỷ lệ ph&iacute; bảo hiểm:</td>
                                <td width="200px">{{ $object['premium_rate'] }}%</td>
                                <td>Ph&iacute; bảo hiểm:</td>
                                <td>{{ number_format($object['insurance_fee']) }} VNĐ</td>
                            </tr>
                            <tr>
                                <td>Tỷ gi&aacute; qui đổi:</td>
                                <td>{{ number_format($object['currency_rate']) }}</td>
                                <td>Thuế GTGT:</td>
                                <td>{{ number_format($object['insurance_vat_money']) }} VNĐ</td>
                            </tr>
                            <tr>
                                <td>Mức khấu trừ:</td>
                                <td>{{ $object['deductible_level'] != 0 ? number_format($object['deductible_level']) . ' VNĐ' : 'KHÔNG' }}</td>
                                <td>Tổng cộng:</td>
                                <td>{{ number_format($object['total_insurance_number']) }} VNĐ</td>
                            </tr>
                            <tr>
                                <td>Thời hạn thanh to&aacute;n:</td>
                                <td colspan="3">Theo hợp đồng nguy&ecirc;n tắc/bao số {{ $object['contract_code'] }} k&yacute; ng&agrave;y {{ $object->contract_signing_date ?  \Carbon\Carbon::parse($object['contract_signing_date'])->format('d/m/Y') : ''}}</td>
                            </tr>
                            <tr>
                                <td>Cơ quan gi&aacute;m định tổn thất:</td>
                                <td colspan="3">
                                    <p>{{ $object['inspection_agency'] }}</p>

                                    <p>Tầng 3, khu tổ hợp Văn ph&ograve;ng, TTTM v&agrave; CCCC Golden Palace, đường Mễ Tr&igrave;, quận Nam Từ Li&ecirc;m, TP H&agrave; Nội Tel: 0243.66641188/ 0979.503.103</p>
                                </td>
                            </tr>
                            <tr>
                                <td>Cơ quan bồi thường:</td>
                                <td width="300px">{{ $object['compensation_agency'] }}</td>
                                <td colspan="3" rowspan="5">
                                <p style="text-align:center">{{ $object->release_time ? 'Ngày ' . \Carbon\Carbon::parse($object['release_time'])->format('d') . ' Tháng ' . \Carbon\Carbon::parse($object['release_time'])->format('m') . ' Năm ' . \Carbon\Carbon::parse($object['release_time'])->format('Y') : ''}}</p>

                                <p style="text-align:center">{{ $object['release_address'] }}</p>

                                <p style="text-align:center"> </p>

                                <p style="text-align:center"> </p>

                                <p style="text-align:center"> </p>

                                <p style="text-align:center"> </p>

                                <p style="text-align:center"> </p>

                                <p style="text-align:center"> </p>

                                <p style="text-align:center"> </p>

                                <p style="text-align:center"> </p>

                                <p style="text-align:center"><span style="color:#d35400">LƯU &Yacute; QUAN TRỌNG TẠI TRANG SAU</span></p>
                                </td>
                            </tr>
                            <tr>
                                <td>Thanh to&aacute;n bồi thường tại:</td>
                                <td>{{ $province[$object['address_province_id']] }}</td>
                            </tr>
                            <tr>
                                <td>Cấp bởi:</td>
                                <td>{{ $object['compensation_agency'] }}</td>
                            </tr>
                            <tr>
                                <td>Cấp tại:</td>
                                @if ($object['bank_province_id'])
                                    <td>{{ $province[$object['bank_province_id']] }} - {{ $object->release_time ? \Carbon\Carbon::parse($object['release_time'])->format('H') . ' Giờ ' . \Carbon\Carbon::parse($object['release_time'])->format('i') . ' Phút ' : ''}}</td>
                                @else
                                    <td></td>
                                @endif
                            </tr>
                            <tr>
                                <td colspan="2">
                                <p>Th&ocirc;ng tin kh&aacute;c:</p>

                                <p>{{ $object['note'] }}</p>

                                <p> </p>

                                <p style="text-align:left; text-indent:0pt"> </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <p> </p>

                    <p> </p>

                    <p> </p>

                    <div style="background:#005b4d; border:0.5pt solid #000000; display:block; width:100%">
                    <p style="padding-left:7pt; padding-top:10px; text-align:center"><big><span style="color:#ffffff"><strong>NHỮNG ĐIỀU CẦN LƯU &Yacute;</strong></span></big></p>
                    </div>

                    <p style="padding-left:12pt; padding-top:3pt; text-align:justify; text-indent:0pt">Người được bảo hiểm cần đọc kỹ Đơn bảo hiểm n&agrave;y v&agrave; th&ocirc;ng b&aacute;o, gửi trả ngay lập tức cho BIC chỉnh sửa nếu c&oacute; sai s&oacute;t.</p>

                    <p style="padding-left:12pt; text-align:justify; text-indent:0pt">Trong mọi trường hợp, Người được bảo hiểm hay đại l&yacute; của họ phải &aacute;p dụng mọi biện ph&aacute;p hợp l&yacute; để ngăn ngừa v&agrave; giảm thiểu tổn thất v&agrave; tiến h&agrave;nh c&aacute;c thủ tục cần thiết để bảo lưu quyền khiếu nại đối với người vận chuyển, người đại diện của người vận chuyển hay người thứ ba kh&aacute;c. Cụ thể như sau:</p>

                    <p  style="padding-left:12pt; text-align:justify; text-indent:0pt">Ghi ch&uacute;: Người nhận h&agrave;ng hoặc đại l&yacute; của họ phải tu&acirc;n theo đ&uacute;ng c&aacute;c quy định của ch&iacute;nh quyền cảng tại cảng dỡ h&agrave;ng.</p>

                    <ol>
                        <li>Khiếu nại ngay người chuy&ecirc;n chở, ch&iacute;nh quyền cảng hay người nhận uỷ th&aacute;c h&agrave;ng ho&aacute; kh&aacute;c đối với bất cứ kiện h&agrave;ng n&agrave;o bị tổn thất hoặc mất m&aacute;t;</li>
                        <li>Trừ khi c&oacute; thư kh&aacute;ng nghị, kh&ocirc;ng được cấp giấy bi&ecirc;n nhận ho&agrave;n chỉnh cho h&agrave;ng ho&aacute; c&oacute; nghi ngờ tổn thất.</li>
                        <li>Khi giao container phải đảm bảo rằng container phải c&ograve;n nguy&ecirc;n vẹn v&agrave; phải được nh&acirc;n vi&ecirc;n c&oacute; chức năng kiểm tra ngay. Nếu nhận container bị tổn thất, ni&ecirc;m phong bị g&atilde;y vỡ, mất m&aacute;t hoặc kh&aacute;c với sự mi&ecirc;u tả trong chứng từ vận tải th&igrave; phải lập giấy giao nhận đ&uacute;ng t&igrave;nh trạng như vậy v&agrave; giữ lại tất cả c&aacute;c ni&ecirc;m phong kh&ocirc;ng b&igrave;nh thường v&agrave; g&atilde;y vỡ đ&oacute; để điều tra sau n&agrave;y.</li>
                        <li>Y&ecirc;u cầu đại diện người chuy&ecirc;n chở hay người nhận uỷ th&aacute;c h&agrave;ng tham gia việc chứng kiến gi&aacute;m định ngay khi ph&aacute;t hiện h&agrave;ng ho&aacute; c&oacute; hiện tượng mất m&aacute;t hoặc hư hỏng v&agrave; qua gi&aacute;m định nếu thấy thực tế c&oacute; tổn thất th&igrave; phải lập hồ sơ khiếu nại họ.</li>
                        <li>Gửi giấy b&aacute;o cho đại diện người chuy&ecirc;n chở hay người nhận uỷ th&aacute;c h&agrave;ng h&oacute;a trong v&ograve;ng 3 ng&agrave;y sau khi nhận h&agrave;ng nếu tổn thất thuộc loại kh&oacute; ph&aacute;t hiện v&agrave;o thời gian nhận h&agrave;ng.</li>
                        <li>Để đ&ograve;i bồi thường, người khiếu nại phải c&oacute; quyền lợi trong đối tượng bảo hiểm v&agrave;o thời gian xảy ra tổn thất đ&oacute; v&agrave; thực sự chịu tổn thất thực tế đ&oacute;.</li>
                    </ol>

                    <div style="background:#005b4d; border:0.5pt solid #000000; display:block; width:100%">
                    <p style="padding-left:7pt; padding-top:10px; text-align:center"><big><span style="color:#ffffff"><strong>HƯỚNG DẪN THU XẾP GI&Aacute;M ĐỊNH</strong></span></big></p>
                    </div>

                    <p style="line-height:114%; padding-left:12pt; padding-top:4pt; text-align:justify; text-indent:0pt">Trong trường hợp xảy ra tổn thất hay thiệt hại c&oacute; thể g&acirc;y ra khiếu nại theo đơn bảo hiểm n&agrave;y, Người được bảo hiểm phải th&ocirc;ng b&aacute;o ngay cho BIC hay đại l&yacute; được BIC chỉ định đến gi&aacute;m định. Trừ khi trước đ&oacute; đ&atilde; c&oacute; thỏa thuận kh&aacute;c, BIC c&oacute; quyền từ chối giải quyết vụ khiếu nại nếu kh&ocirc;ng được chứng minh trong bi&ecirc;n bản gi&aacute;m định được lập bởi đại l&yacute; do BIC chỉ định trong Đơn bảo hiểm. Ph&iacute; gi&aacute;m định th&ocirc;ng thường được trả bởi người khiếu nại v&agrave; được t&iacute;nh v&agrave;o số tiền khiếu nại BIC.</p>

                    <div style="background:#005b4d; border:0.5pt solid #000000; display:block; width:100%">
                    <p style="padding-left:7pt; padding-top:10px; text-align:center"><big><span style="color:#ffffff"><strong>CHỨNG TỪ KHIẾU NẠI</strong></span></big></p>
                    </div>

                    <p style="padding-left:12pt; padding-top:3pt; text-align:left; text-indent:0pt">Người được bảo hiểm v&agrave; đại l&yacute; của họ phải cung cấp ngay tất cả c&aacute;c chứng từ sau đ&acirc;y:</p>

                    <ol>
                        <li>Thư khiếu nại</li>
                        <li>Bản gốc Đơn bảo hiểm.</li>
                        <li>Bản gốc hoặc bản sao Phiếu đ&oacute;ng g&oacute;i v&agrave; H&oacute;a đơn thương mại.</li>
                        <li>Bản gốc Vận tải đơn v&agrave;/hoặc bản gốc Hợp đồng chuy&ecirc;n chở.</li>
                        <li>Bi&ecirc;n bản gi&aacute;m định v&agrave; chứng từ t&agrave;i liệu kh&aacute;c ghi r&otilde; mức độ tổn thất.</li>
                        <li>Giấy bi&ecirc;n nhận hoặc Giấy chứng nhận t&agrave;u giao h&agrave;ng v&agrave; phiếu ghi trọng lượng tại nơi nhận cuối c&ugrave;ng.</li>
                        <li>Th&ocirc;ng b&aacute;o tổn thất v&agrave; y&ecirc;u cầu bồi thường đối với đơn vị vận chuyển.</li>
                        <li>Những t&agrave;i liệu kh&aacute;c để xem x&eacute;t giải quyết bồi thường.</li>
                    </ol>
                    </div>

                </div>
            </div>
        </div>
    </body>
</html>
