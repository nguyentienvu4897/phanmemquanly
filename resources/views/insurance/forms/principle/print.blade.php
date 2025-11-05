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
                    <span><IMP></span>
                    <div class="row">
                        <div class="col-md-7">
                        </div>
                        <div class="col-md-5"> <h5 class="text-right">ĐƠN BẢO HIỂM HÀNG HOÁ</h5></div>
                    </div>
                    <p>&nbsp;</p>
                    <p>&nbsp;</p>
                    <div class="row">
                        <div class="col-md-7">
                            Trụ sở chính: {{ $object->business_address}} <br>
                            Telephone: / Fax: / E-mail:, {{ $object->customer_contact_email}}
                        </div>
                        <div class="col-md-3">
                            Đơn bảo hiểm số: {{ $object->form_code}}
                        </div>
                        <div class="col-md-2">
                            Hợp đồng bao số: <br />
                            {{ $object->contract_code}}
                        </div>
                    </div>
                    <hr/>
                    <div class="text-right"><h6>BẢN CHÍNH</h6></div>
                    <div class="row">
                        <table cellspacing="0" style="border-collapse:collapse; margin-left:7.08998pt; width:100%">
                            <tbody>
                                <tr>
                                    <td colspan="3">
                                        <b>
                                        Tên và địa chỉ người được bảo hiểm: Công Ty Cổ Phần Công Nghệ Thiết Bị Tân Phát <br/>
                                        Số 189, Đường Phan Trọng Tuệ, Xã Thanh Liệt, Huyện Thanh Trì, Hà Nội, Việt Nam
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3">
                                        ĐƠN BẢO HIỂM NÀY chứng nhận rằng trên cơ sở Người được bảo hiểm thanh toán phí bảo hiểm theo thỏa thuận cho Bảo Hiểm Bảo Việt vì lợi ích của mình hoặc người thừa hưởng hoặc những người khác, Bảo Hiểm Bảo Việt nhận bảo hiểm cho các hàng hóa được kê khai dưới đây theo Quy tắc chung bảo hiểm hàng hóa vận chuyển đường biển của Bảo Hiểm Bảo Việt và/hoặc theo điều kiện và/hoặc điều khoản được chỉ rõ trong đơn bảo hiểm hoặc phụ lục hoặc văn bản đính kèm theo đây được Người bảo hiểm đọc kỹ và hiểu rõ.
                                    </td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: bold">Tên tàu &/hoặc phương tiện vận chuyển:</span> {{ $object->vehicle_number_name ? $object->vehicle_number_name : 'Báo sau' }}</td>
                                    <td><b>Chuyến hành trình/ Đăng ký số:</b> {{ $object->vehicle_number_name ? $object->vehicle_number_name : 'Báo sau' }}</td>
                                    <td><b>B/L &/or AWB số hoặc HĐVC số:</b> {{ $object->waybill_number ? $object->waybill_number : 'Báo sau' }}</td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: bold">Nơi khởi hành:</span> {{ $object->nation->name}}</td>
                                    <td><span style="font-weight: bold">Nơi đến cuối cùng:</span> {{ $object->warehouse->name}} </td>
                                    <td><span style="font-weight: bold">Số hợp đồng/Hoá đơn số:</span> {{ $object->buy_contract2_code}}</td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: bold">Cảng xếp hàng:</span> {{$object->start_port->name}}</td>
                                    <td><span style="font-weight: bold">Cảng dở hàng:</span> {{$object->end_port->name}}</td>
                                    <td><span style="font-weight: bold">L/C số: {{$object->lc_number}}</span></td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: bold">Ngày khởi hành:</span> {{ $object->start_date ?  \Carbon\Carbon::parse($object['start_date'])->format('d/m/Y') : 'Báo sau'}}</td>
                                    <td><span style="font-weight: bold">Chuyển tải:</span> {{ $object->convey == 1 ? 'Cho phép' : 'Không cho phép' }}</td>
                                    <td><span style="font-weight: bold">Dự kiến ngày đến:</span> Báo sau</td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: bold">Tổng số tiền bảo hiểm (100%)</span></td>
                                    <td><span>{{ number_format($object->total_insurance_foreign_number) }} {{ $currency[$object['currency_id']]}} / {{ number_format($object->total_insurance_country_number) }} VNĐ </span> </td>
                                    <td width="40%" rowspan="8">
                                            <div class="text-center"><label class="font-weight">QUAN TRỌNG</label></div>
                                            Những thủ tục cần thiết trong trường hợp mất mát, tồn thá́t mà Người được bảo hiểm có thể phải chịu trách nhiệm cũng như trách nhiệm của Người chuyên chở, người nhận ủy thác hàng hóa hay các bên thứ ba có liên quan. <br/>
                                            Trong mọi trương hợp Người được bảo hiểm và đại lý của ḥọ phải có nghĩa vụ tiến hành mọi biện pháp được coi là hợp lý nhằm hạn chế và giàm thiểu đối với hàng hóa hoặc đảm bảo rằng mọi quyền khiếu nại đối với Người chuyên chở, người nhận ủy thác hàng hóa hay các bên có liên quan phải được bảo lưu. Đặc biệt Người được bảo hiểm hay đại lý của họ cần làm theo các yêu cầu sau đây: <br />
                                            1. Khiếu naỉ ngay lập tức đối với Người chuyên chở, chính quyền cảng hay người nhận ủy thác hàng hóa khác đối với bất cứ kiện hàng nảo bị mất.  <br />
                                            2. Trừ khi có thư kháng nghi, trong mọi trường hơp không được cấp giấy biên nhận hoàn chỉnh cho những hàng hóa có hiện tượng nghi vấn.  <br />
                                            3. Khi giao con-ten-nơ phải đảm bảo rằng con-ten-nơ phải còn nguyên vẹn và phải được các nhân viên có chức năng kiểm tra ngay. Nếu nhận con-ten-nơ bị tổn thất, niệm phong bi gẫy vỡ, mất mát hoặc khác với sư miêu tả trong chứng từ vận tải thì phải lập giấy giao nhận đúng như tinh trạng như vậy và giữ lại tất cả các niêm phong không bình thường và gãy vỡ đó để điều tra sau này.<br />
                                            4. Yêu cầu đại diện người chuyên chở hay người nhận ủy thác hàng hóa tham gia chứng kiến việc giám định ngay khi phát hiện hàng hóa có hiện tượng mất mát hoặc hư hỏng và qua giám định nếu thấy thực tế có tổn thất thì phải lập hồ sơ khiếu nại họ.<br />
                                            5. Gửi giấy báo cho dại diện người chuyên chở hay người nhận ủy thác hàng hóa trong vòng 3 ngày sau khi nhận hàng nếu tốn thất thuộc loại khó phát hiện vào thờ gian nhận hàng.  <br />
                                            6. Để dòi bồi thường, ngườ kiếu nại phải có quyền lợi trong đối tượng bảo hiểm vào thời gian xảy ra tổn thất đó và thực sư chiụ tổn thất thực tế đó.  <br />
                                            Ghi chú: Người nhận hàng hoặc đại lý của họ phải tuân theo đúng các qui định của chính quyền cảng tại cảng dỡ hàng.

                                    </td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: bold">Tỷ lệ phí bảo hiểm</span> </td>
                                    <td><span>{{ $object['premium_rate'] }}%</span> </td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: bold">Phí bảo hiểm</span></td>
                                    <td><span>{{ number_format($object['insurance_fee']) }} VNĐ</span> </td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: bold">VAT</span></td>
                                    <td><span>{{ number_format($object['insurance_vat_money']) }} VNĐ</span> </td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: bold"> Tổng số tiền thanh toán</span> </td>
                                    <td><span>{{ number_format($object['total_insurance_number']) }} VNĐ</span> </td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: bold">Tỷ giá ({{ $currency[$object['insurance_number_currency_id']]}}/ VNĐ)</span></td>
                                    <td><span>{{ number_format($object['currency_rate']) }}</span> </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <p><label style="font-weight: bold">Đối tượng được bảo hiểm/ Tên hàng hoá: {{ $object['product_name'] }}</label></p> 
                                        Thiết bị dùng trong gara ô tô chi tiết theo hợp đồng mua bán số: {{ $object['buy_contract2_code'] }} <br />
                                        Trọng lượng: {{ $object['weight'] }} <br />
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <p style="font-weight: bold">Điều kiện bảo hiểm:</p> 
                                        Quy tắc chung về bảo hiểm hàng hoá vận chuyển bằng đường biển ( A ) (QTCB2OO4)
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <p style="font-weight: bold">Những thoả thuận đặc biệt khác:</p> 
                                        THEO HĐNT SỐ: {{ $object['contract_code'] }}<br />
                                        - Các điều khoản loại trừ đặc biệt khác được in ở mặt sau đơn bảo hiểm.<br />
                                        - Với các chặng vận chuyển nội địa. Áp dụng quy tắc bảo hiểm hàng hoá vận chuyển nội địa - QTND2016+ Mở rộng rủi ro rơi trong
                                        quá trình xếp hàng lên và dở hàng xuống khỏi phương tiện vận chuyển, với điều kiện hàng mới 100% và được xếp bằng phương tiện
                                        chuyên dụng.<br />
                                    </td>
                                    <td>
                                        <div class="text-center"><label class="font-weight">CHỨNG TỪ KHIẾU NẠI</label></div>
                                            1. Bản gốc Hơp đồng bảo hiểm hoặc Giấy chứng nhận bảo hiểm. <br/>
                                            2. Bản gốc hoặc bản sao của Hoá đơn gửi hàng kèm tờ kê chi tiết hàng hóa và/ hoặc phiếu ghi trọng lượng. <br/>
                                            3. Bản gốc Vận tải đơn và/ hoặc Hợp đồng thuê tàu và/ hoặc hợp đồng vận chuyển khác. <br/>
                                            4. Bản gốc Biên Bản Giám Định và chứng từ, bằng chứng khác thể hiện rõ mức độ mất mát và tổn thất. <br/>
                                            5. Giấy biên nhận hoặc Giấy chứng nhận tàu giao hàng và phiếu ghi trọng lượng tại nơi nhận cuối cùng.
                                            6. Bản sao báo cáo hải sự và/ hoặc trích sao nhật ký hàng hải. <br/>
                                            7. Công văn trao đổi với Người vận chuyển và/hoăc những bên khác có liên quan về trách nhiệm của họ đối với mất mát hoặc tổn thất. <br/>
                                            8. Thư đòi bồi thường. <br/>
                                            9. Những chứng từ khác. <br/>
                                            Nếu Người được bảo hiểm thiếu một trong những chứng từ trên thì tùy theo từng trường hợp mà Người báo hiểm có thể chế tài một phần hoặc toàn bộ số tiền bồi thường. <br/>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3">
                                        <p><label class="font-weight">Trong trường hợp mất mát hay tổn thất đề nghị thông báo tới đại lý giám định:</label> {{ $object['inspection_agency'] }}</p> 
                                        Địa chỉ: 7 Lý Thường Kiệt, P. Phan Chu Trinh, Q. Hoàn Kiếm, Hà Nội <br />
                                        Điện thoại: (+84 24) 39368611 / E-mail: nguyenvanphat@baoviet.com.vn; dothihonghai@baoviet.com.vn, nguyen.honghanh@baoviet.com.vn<br />
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <p><label class="font-weight">Thanh toán bồi thường tại:</label> {{ $province[$object['address_province_id']] }}</p> 
                                        <label class="font-weight">Bởi:</label> {{ $object['compensation_agency'] }}
                                    </td>
                                    <td>
                                        <p><label class="font-weight">Phát hành:</label> {{ $object->release_time ? 'Ngày ' . \Carbon\Carbon::parse($object['release_time'])->format('d') . ' Tháng ' . \Carbon\Carbon::parse($object['release_time'])->format('m') . ' Năm ' . \Carbon\Carbon::parse($object['release_time'])->format('Y') : ''}}</p> 
                                        <label class="font-weight">Nơi phát hành:</label> {{ $object['release_address'] }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <label style="font-weight: bold">Lưu ý:</label> 
                                        Trong trường hợp mất mát hay tổn thất có thể gây ra khiếu nại theo đơn bảo hiểm này, thông báo ngay lâp tức phải được gửi tới đại lý giám định có tên ở trên hoặc Đai lý Lloyd's gần nhất tại cảng hoặc nơi mà tồn thất hay mất mát được phát hiện nhằm mục đích để họ có thể kiểm tra hàng hóa và phát hành một biên bản giám định. Nếu Người bảo hiểm không có đại lý giám định ở địa phương thì Người được bảo hiểm có thể yêu cầu một giám định viên có đăng ký đầy đủ tại nơi đó đến giám định. Trừ khi có thỏa thuận khác, Người bảo hiểm có quyền được từ chối giải quyết một vụ khiếu nại không được chứng minh trong biên bản giám định do đại lý được Người bảo hiểm chỉ định trên đơn phát hành. (Phi giám định thông thường được trả bởi người khiếu nại và được tính vào số tiền khiếu nại người bảo hiểm) <br/>
                                        <b>Người được bảo hiểm cũng được yêu cầu tham khảo đến điều khoản "QUAN TRỌNG" và hành động theo đó.</b>
                                    </td>
                                    <td>
                                        <div class="text-center"><h5 class="font-weight">{{ $object['release_address'] }}</h5></div>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                    </td>
                                </tr>
                                
                            </tbody>
                        </table>
                    </div>
                    <p>&nbsp;</p>
                    <p>&nbsp;</p>
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h5 class="font-weight">ĐIỀU KHOẢN LOẠI TRỪ BẮT BUỘC</h5>
                        </div>
                        <div class="col-md-6">
                        <h6 class="font-weight">ĐIỀU KHOẢN LOẠI TRỪ RỦI RO RÒ RỈ VÀ Ô NHIỄM </h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            1.1. Hợp đồng này loại trừ những khiếu nại liên quan đến tổn thất, trách nhiệm hay chi phí mà bất kỳ người được bảo hiểm trực tiếp nào phải gánh chịu phát sinh từ việc rò rỉ, ô nhiễm hay nhiễm bẩn: <br/>
                            1.1.1 trên, bên trên hay bên dưới mặt đất hay trên mặt nước trừ khi do một sự kiện bất ngờ hoặc được bảo hiểm trên cơ sở ngẫu nhiên và bất ngờ; hoặc <br/>
                            1.1.2. Gây ra bởi việc xử lý hoặc vứt bỏ rác thải có chủ ý hoặc cố ý <br/>
                            1.2. Tuy nhiên, điều khoản này không loại trừ các khiếu nại liên quan đến:  <br/>
                            1.2.1. việc kiểm soát các chính sách về nguồn nước mà do đó việc rò rỉ, ô nhiễm hay nhiễm bẩn xảy ra ngoài tầm kiểm soát trên mặt đất hoặc dưới nước;   <br/>
                            1.2.2. trách nhiệm bảo vệ môi trường biển của Người bảo hiểm trực tiếp theo quy định của bất kỳ một thể chế luật pháp nào, với điều kiện theo thể chế luật pháp hoặc công cụ pháp luật hoặc luật tương đương. Người được bảo hiểm có nghĩa vụ phải mua bảo hiểm đó   <br/>
                            1.2 3. trách nhiệm mà Người được bảo hiểm trực tiếp đã chấp nhận theo các điều khoản trong Thỏa thuận Trách nhiệm Ô nhiễm Vùng biển ngoài khơi (OPOL) hoặc tương dương;  <br/>
                            1.2.4. đối với rò rỉ, ô nhiễm hoặc nhiễm bẩn gây ra bởi tàu, thuyền hoặc hàng hóa trên tàu, thuyền đó;   <br/>
                            1.2.5. tổn thất chung;  <br/>
                            1.2.6. do các chính sách hàng không theo các điều khoản có phạm vi không hẹp hơn AVN46B. Theo mục đích của hợp đồng này, điều khoản AVN46B hoặc tương đương được coi như nằm trong tất cả các hợp đồng mà người nhận tái bảo hiểm đã chấp nhận.  <br/>
                            1.2.7. Các bên thỏa thuận thêm rằng đối với các hợp đồng bảo hiểm liên quan đến việc cấp, tái cấp, ngừng cấp nhiên liệu hàng không và trách nhiệm pháp lý với sản phẩm, phần 1(b) của điều khoản AVN465 hoặc tương đương được sửa đổi thành “sự ô nhiễm và nhiễm bẩn của một hay nhiều sản phẩm đã được bán hoặc phân phối  <br/>
                        </p>
                        <br/>
                        <h6 class="font-weight">ĐIỀU KHOẢN LOẠI TRỪ TRÁCH NHIỆM</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            1.1. Trừ khi có thỏa thuận khác, Hợp đồng này loại trừ các khiếu nại liên quan đến những khoản tiền mà bất kỳ Người được bảo hiểm trực tiếp nào có trách nhiệm phải trả cho một bên thứ ba khác, trừ khi phát sinh từ những hợp đồng đã được Người bảo hiểm trực tiếp chấp nhận trên cơ sở “khiếu nại được thực hiện". "sự cố được khai báo hoặc “tổn thất được phát hiện” và sau đó chỉ khi khiếu nại hoặc thông báo về sự kiện làm phát sinh khiếu nại được "thực hiện", - thông báo hoặc “phát hiện” - lần đầu tiên trong thời hạn của hợp đồng này. <br/>
                            1.2. Bất kể các quy định trước, Hợp đồng này sẽ không loại trừ các khiếu nại phát sinh từ: <br/>
                            1.2.1. việc sở hữu cung cấp tài chính, quản lý, điều hành, cho thuê, xây dựng, chuyển đổi, sửa chữa, lắp ráp hoặc phá hủy các tàu, thuyền hay các phương liệu đường biến hay đường thủy nội địa và tất cả các bộ phận cấu thành của chúng. <br/>
                            1.2.2. Các hoạt động liên quan đến các đê biển, khu vực cảng biển, cảng hàng hóa, các cảng, bến cảng, bến đỗ, cầu cảng, bến tàu, cầu tàu, cầu phao, bến du thuyền, trại nuôi cá, công nhân bốc vác, thợ lặn, dây cáp, nạp nhiên liệu hàng hải, đỗ hàng, các đại lý hàng hải, các nhà thầu hàng hải hoặc nhà buôn thuyền;<br/>
                            1.2.3. việc xây dựng trên bờ liên quan đến các hoạt động đã nêu trong Điều 1.2.2 và bất kỳ các hoạt động hoàn chỉnh nào sẽ được bảo hiểm theo đơn bảo hiểm này với điều kiện các đơn bảo hiểm có điều khoản phát hiện hoặc điều khoản tạm dừng kết thúc không quá 36 tháng kể từ thời điểm bảo hiểm hết hiệu lực;<br/>
                            1.2.4 Nổ khí hydrocarbon, hoạt động khoan, sản xuất và các hoạt động trực tiếp liên quan bao gồm xây dựng, chuyển đổi, sửa chữa, lắp ráp, vứt bỏ và phá hủy cần thiết
                            cho các hoạt động trên.<br/>
                            1.2.5. Các trạm gió ngoài khơi, các thiết bị năng lượng sóng ngoài khơi và các hoạt động liên quan trực tiếp bao gồm xây dựng, chuyển đổi, sửa chữa, lắp ráp, vứt bỏ và phá hủy cần thiết cho các hoạt động trên.<br/>
                            1.2.6 vận chuyển hàng hóa, tiền đồng và lưu kho trong quá trình vận chuyển thông thường, bằng phương tiện dường sông, đường hàng không hay nội địa hoặc đường ống nối;
                            12.7 Trách nhiệm nghề nghiệp và/hoặc sai sót nhầm lẫn nhưng chỉ khi phát sinh trực tiếp từ các hoạt động đã nêu trong Điều 1.2.1, 1.2.2 và 1.2.6 và từ các hoạt động của các tổ chức xếp hạng hoặc các nhà giám định năng lượng thăm dò hoặc giám định hàng hải; hoặc <br/>
                            1.2.8 các tổn thất vật chất hoặc các tổn thất hệ quả mà Người bảo hiểm trực tiếp đã gánh chịu thay cho một bên thứ ba khác trong trường hợp phát sinh từ các hoạt động được nêu trong Điều khoản 1.2.1 đến 1.2.7 <br/>
                            1.3. Dù bất kể điều nào trái ngược được nêu trên đây, Hợp đồng này loại trừ: <br/>
                            1.3.1. trách nhiệm đối với bất kỳ sản phẩm nào đã được sản xuất, tinh luyện, chế tạo hoặc phân phối; <br/>
                            1.3.2. các trách nhiệm phát sinh từ quyền sở hữu, huy động vốn, quản lý, điều hành, xây dựng hay sử dụng: <br/>
                            1.3.2.1. máy bay, máy bay không người lái, đường băng, nhà chứa máy bay hoặc cảng hàng không <br/>
                            1.3.2.2. cầu hoặc hầm; <br/>
                            1.3.2.3 đường ống trên bờ hoặc các hoạt động phân phối hoặc chuyển đổi năng lượng <br/>
                            1.3.2.4. lọc dầu, hoạt động về cát dầu (ngoài việc kiểm soát tốt các giếng khai thác bằng công nghệ dẫn lưu trọng lực sử dụng hơi như một phần của hoạt động đó), nâng cấp sản xuất, các nhà máy phát điện tự do trên bờ, trạm gió trên bờ, các cơ sở hóa chất, các cơ sở sản xuất hỏa dầu hay cơ sở sản xuất phân bón; 
                            Trừ khi phát sinh trực tiếp do các hoạt động trong Điều 1.2 <br/>
                            1.3.3. trách nhiệm của giám đốc và nhân viên, <br/>
                            1.3.4. trách nhiệm theo Quy tắc Giao dịch Chứng khoán <br/>
                            1.3.5. trách nhiệm nghề nghiệp và các sai xót nhầm lẫn như được bảo hiểm theo Điều khoản 1.2.7
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN LOẠI TRỪ CHIẾN TRANH </h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            1.1. Hợp đồng này loại trừ tổn thất, trách nhiệm và các chi phí phát sinh từ chiến tranh hoặc nội chiến <br/>
                            1.2. Bất kể các quy định trên đây, nếu được nêu rõ trong Chi tiết Rủi ro, Hợp đồng này sẽ được mở rộng để bảo hiểm cho các tổn thất, trách nhiệm hoặc chi phí phát sinh từ chiến tranh hoặc nội chiến đã được bảo hiểm trong các đơn bảo hiểm gốc với điều kiện tổn thất, trách nhiệm hay chi phí đó có thể được bồi thường: <br/>
                            1.2.1 Theo các điều kiện, điều khoản của Điều khoản Chiến tranh Đình công hoặc các điều khoản đường hàng không tương đương của London hoặc các điều khoản tương đương hoặc theo thỏa thuận của các nhà tái bảo hiểm vào thời điểm Hợp đồng này bắt đầu hiệu lực hoặc tại thời điểm bảo hiểm các rủi ro chiến tranh bắt đầu theo các đơn bảo hiểm trực tiếp theo các điều kiện của Điều khoản Chiến tranh Đình công đó, tùy theo trường hợp nào xảy ra trước;<br/>
                            1.2.2 theo các điều kiện và điều khoản của các đơn bảo hiểm chiến tranh và đình công hàng hải nhưng chỉ mở rộng với điều kiện các tổn thất đó được bảo hiểm bởi các điều khoản trong Điều 1.2.1 <br/>
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN LOẠI TRỪ RỦI RO KHỦNG BỐ  </h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            1.1. Hợp đồng này loại trừ bất kỳ tổn thất, trách nhiệm hoặc chi phí phát sinh từ: <br/>
                            1.1.1. khủng bố, và/hoặc <br/>
                            1.1.2. các biện pháp thực hiện để ngăn ngừa, ngăn chặn, kiểm soát hoặc giảm bớt hậu quả của bất kỳ hành động khủng bố nào cho dù là thực sự, âm mưu, dự kiến, đe dọa, nghi ngờ hay nhận thấy được. <br/>
                            1.2. Theo điều khoản này. "khủng bố" là bất kỳ hành động hoặc những hành động của bất kỳ người nào / những người nào, tổ chức nào liên quan đến: <br/>
                            1.2.1 gây ra, lấy lý do hoặc đe dọa gây tổn hại của bất cứ tình trạng tự nhiên nào và bằng bất cứ hình thức nào <br/>
                            1.2.2. gây sợ hãi hoảng loạn cho công chúng hoặc cho một bộ phận công chúng, trong trường hợp mà có thể kết luận hợp lý rằng mục đích của những người, những tổ chức có liên quan là toàn bộ hoặc một phần mang tính chất chính trị, tôn giáo, tư tưởng hoặc tương tự. <br/>
                            Nếu bất kỳ nhà tái bảo hiểm nào xác nhận rằng bất kỳ tổn thất, thiệt hại, trách nhiệm hoặc chi phí nào không được bảo hiểm bởi điều khoản này, thì người đuoẹc bảo hiểm phải chứng minh điều ngược lại.<br/>
                            1.3. Điều khoản 11 sẽ không áp dụng đối với những điều sau đây:<br/>
                            1.3.1. Bất kỳ tổn thất, trách nhiệm hoặc chi phí phát sinh từ quyền sở hữu, tài chính, quản lý, vận hành hoặc thuê:<br/>
                            1.3.1.1. tàu thuyền, xà lan và các bộ phận khi ở ngoài khơi, trôi nổi trên mặt nước, đang được xây dựng hoặc sửa chữa ở bến tàu hoặc trong kho trên bờ,<br/>
                            1.3.1.2. đập ngăn nước biển, cầu cảng, vùng tàu đậu, bến đậu, chỗ neo tàu, cầu phao, và tất cả các thiết bị cầu cảng liên quan khi ở trong phạm vi cảng, nhà ga, xưởng đóng tàu, bến cảng hoặc bến du thuyền,<br/>
                            1.3.1.3. thiết bị giàn khai thác dầu khí, các bộ phận và các thiết bị liên quan, khi ở ngoài khơi, hoặc khi ở trong, trên hoặc dưới bất kỳ vùng nước tàu thuyền có thể được đi lại, bao gồm tất cả các hoạt động xây dựng hoặc sửa chữa liên quan<br/>
                            1.3.1.4. đường ống và cáp khi ở ngoài khơi hoặc khi ở trong, trên hoặc dưới bất kỳ vùng nước tàu thuyền có thể được đi lại (trừ trong đường hầm) bao gồm tất cả các hoạt động xây dựng hoặc sửa chữa liên quan khi ở ngoài khơi, hoặc khi ở trong, trên hoặc dưới bất kỳ vùng nước tàu thuyền có thể được đi lại.<br/>
                            1.3.2 Bất kỳ tổn thất, trách nhiệm hoặc chi phí nào phát sinh từ việc chuyên chở, gửi hàng hoặc lưu kho của:<br/>
                            1.3.2.1. hàng hóa hoặc tiền đồng trong quá trình vận chuyển thông thường theo quy định của Điều khoản kết thúc hành trình hàng hóa (Khủng bố) JC2009/ 056;<br/>
                            1.3.2.2 hàng hoá hoặc tiền đồng mà nguyên nhân tổn thất gần nhất là do trộm cắp.<br/>
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN LOẠI TRỪ RỦI RO VỀ Ô NHIỄM PHÓNG XẠ, VŨ KHÍ HÓA HỌC, SINH HỌC, SINH HÓA, VŨ KHÍ ĐIỆN TỪ</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            Điều khoản này sẽ được ưu tiên và sẽ thay thế bất cứ điều nào có trong Hợp đồng bảo hiểm này không phù hợp với nó.<br/>
                            1.1. Trong mọi trường hợp Hợp đồng bảo hiểm này không bảo hiểm cho tổn thất thiệt hại trách nhiệm hoặc chi phí trực tiếp hoặc gián tiếp gây ra bởi, góp phần bởi hoặc phát sinh từ:<br/>
                            1.1.1. Bức xạ ion hóa hoặc nhiễm phóng xạ từ bất kỳ nhiên liệu hạt nhân nào hoặc chất thải hạt nhân nào hoặc từ quá trình đốt cháy nhiên liệu hạt nhân.<br/>
                            1.1.2. Các phóng xạ, chất độc hại, chất nổ hoặc các tài sản bị ô nhiễm và nguy hiểm khác của bất kỳ sự cài đặt hạt nhân nào, lò phản ứng hạt nhân hoặc bộ phận lắp ráp hạt nhân hoặc thành phần hạt nhân của chúng<br/>
                            1.1.3. Bất kỳ vũ khí hoặc thiết bị hạt nhân nào có sử dụng nguyên tử hạt nhân và/hoặc phản ứng hạt nhân, phóng xạ hoặc tương tự<br/>
                            1.1.4. Các phóng xạ, chất độc hại, chất nổ hoặc các tài sản bị ô nhiễm và nguy hiểm khác của bất kỳ trường hợp phóng xạ nào. Loại trừ trong điều khoản phụ này không mở rộng tới các chất đồng vị phóng xạ, trừ nhiên liệu hạt nhân, khi các chất đồng vị này đang được chuẩn bị, vận chuyển, lưu giữ, hoặc sử dụng cho mục đích thương mại, nông nghiệp, y tế, khoa học hoặc các mục đích hòa bình tương tự<br/>
                            1.1.5. Bất kỳ vũ khí điện tử, vũ khí hóa sinh, vũ khí sinh học, vũ khí hóa học nào.<br/>
                            1.2. Trong trường hợp các bên có ý định thực hiện điều 1.1 như luật pháp cho phép, nếu bất kỳ nội dung nào trong Điều 1.1 có thể được phát hiện không thể thi hành được toàn bộ hay một phần theo luật pháp của bất kỳ bang, khu vực, lãnh thổ hay thuộc địa của Hợp chủng quốc Hoa Kỳ hoặc bất kỳ tỉnh thành hoặc lãnh thổ nào của Canada, phần nội dung còn lại vẫn giữ nguyên hiệu lực theo luật pháp của bất kỳ bang, khu vực, lãnh thổ hay thuộc địa đó. Ngoài ra, phát hiện đó sẽ không thay đổi việc thực hiện điều khoản 1.1 theo luật pháp của bất kỳ bang, khu vực, lãnh thổ hay thuộc địa nào khác của Hợp chủng quốc Hoa Kỳ, hoặc bất kỳ tỉnh thành hoặc vùng lãnh thổ khác thuộc Canada, theo phạm vi tối đa mà pháp luật cho phép.<br/>
                            1.3. Điều khoản 1.1 trên sẽ không áp dụng đối với các trách nhiệm phát sinh theo:<br/>
                            1.3.1. Ủy ban Hàng hải Liên bang theo Khoản 2 của Luật công của Hợp chủng quốc Hoa kỳ 89-777<br/>
                            1.3.2. Công ước Quốc tế về Trách nhiệm Dân sự đối với Tổn thất do ổ nhiễm Dầu 1969 hoặc 1992;<br/>
                            1.3.3. Quỹ Bồi thường Dầu Quốc tế 1992 liên quan đến Thỏa thuận Bồi thường do Ô nhiễm Dầu chở bằng Thùng nhỏ (STOPIA), hoặc Thỏa thuận Bồi thường do Ô nhiễm Dầu chở bằng Thùng (TOPIA);<br/>
                            1.3.4. Công ước Quốc tế về Trách nhiệm Dân sự đối với Tổn thất do Ô nhiễm Dầu chở rời 2001;<br/>
                            1.3.5 Công ước Athens liên quan đến Vận chuyển Hành khách và Hành lý bằng đường biển 2002, và Hướng dẫn thực hiện hoặc Quy định (EC) số 392/2009 của Nghị viện Châu Âu của của Hồi đồng thực thi;<br/>
                            1.3.6. Công ước Quốc tế Nairobi về việc Vứt bỏ Tàn tích 2007;<br/>
                            1.3.7. Quy tắc về Ô nhiễm Dầu của Mỹ 1999;<br/>
                            1.3.8. Công ước Lao động Hàng hải 2006;<br/>
                            1.3.9. Bất kỳ Công ước và/hoặc Nghị định thư nào sau đó do Tổ chức Hàng hải Quốc tế (IMO) ban hành và có hiệu lực trong thời hạn của hợp đồng tái bảo hiểm này, tùy thuộc vào thỏa thuận trước của bên tái bảo hiểm; và bất kỳ sửa đổi ràng buộc nào khác<br/>
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN LOẠI TRỪ RỦI RO NĂNG LƯỢNG HẠT NHÂN</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            11.1 Hợp đồng này không bao gồm các rủi ro về Năng lượng Hạt nhân được bảo hiểm trực tiếp hoặc bằng cách tái bảo hiểm hoặc qua các hội hoặc hiệp hội. Theo Hợp đồng này, thuật ngữ "Rủi ro Năng lượng Hạt nhân" nghĩa là bất kỳ bảo hiểm nào của bên thứ nhất hoặc bên thứ ba (trừ bồi thường cho người lao động hoặc trách nhiệm của người sử dụng lao động) đối với: <br/>
                            1.1.1. lò phản ứng hạt nhân và nhà máy điện hạt nhân <br/>
                            1.1.2. bất kỳ cơ sở vật chất nào khác có liên quan đến: <br/>
                            1.1.2.1. sản xuất năng lượng hạt nhân, hoặc <br/>
                            1.1.2.2. sản xuất, lưu giữ hoặc xử lý nhiên liệu hạt nhân hoặc chất thải hạt nhân; <br/>
                            1.1.3. bất kỳ xưởng hoặc cơ sở nào khác được bảo hiểm bởi bất kỳ hội hoặc hiệp hội hạt nhân khu vực nào nhưng chỉ trong phạm vi các yêu cầu của các hội hoặc hiệp hội khu vực; <br/>
                            1.1.4. nhiên liệu hạt nhân hoặc phóng xạ, hoặc chất thải hạt nhân hoặc phóng xạ. <br/>
                            1.2. Tuy nhiên, việc loại trừ này sẽ không áp dụng: <br/>
                            1.2.1. cho bất kỳ bảo hiểm hoặc tái bảo hiểm nào đối với việc xây dựng, lắp đặt hoặc xây dựng các tòa nhà, nhà máy và các tài sản khác (bao gồm nhà máy và thiết bị của nhà thầu được sử dụng trong các hoạt động đó): <br/>
                            1.2.1.1. để lưu trữ nhiên liệu hạt nhân - trước khi bắt đầu lưu kho; <br/>
                            1.2.1.2. liên quan đến việc lắp đặt lò phản ứng - trước khi bắt đầu đưa nhiên liệu hạt nhân vào lò phản ứng, hoặc trước thời điểm phê duyệt ban đầu, tùy thuộc vào thời điểm bắt đầu bảo hiểm hoặc tái bảo hiểm của hội hoặc hiệp hội hạt nhân liên quan; <br/>
                            1.2.2. đối với bất kỳ sự cố máy móc hoặc bảo hiểm kỹ thuật khác hoặc tái bảo hiểm không thuộc phạm vi của Điều 1.2.1, cũng không được bảo hiểm trong khu vực phóng ха сaо; <br/>
                            1.2.3. đối với bất kỳ bảo hiểm hoặc tái bảo hiểm liên quan đến vỏ tàu, máy bay hoặc phương tiện vận tải khác; <br/>
                            1.2.4. đối với bất kỳ bảo hiểm hay tái bảo hiểm nào liên quan đến tổn thất đối với (bao gồm cả các chi phí phát sinh từ đó) nhiên liệu hạt nhân hoặc phóng xạ hoặc chất thải hạt nhân hoặc chất thải phóng xạ khi vận chuyển hoặc lưu kho dưới dạng hàng hoá, trừ khi đang được chế biến hoặc trong khi cất giữ tại trạm lắp đặt lò phản ứng hoặc bất kỳ điểm đến cuối cùng nào liên quan đến sản xuất, lưu giữ hoặc xử lý nhiên liệu hạt nhân hoặc chất thải hạt nhân. <br/>
                            1.2.5. Bất kể quy định trong Điều 1.2.4, Hợp đồng này được mở rộng để bảo hiểm cho nhiên liệu hạt nhân trong quá trình vận chuyển khi được tái bảo hiểm từ các Công ty bảo hiểm hoặc tái bảo hiểm của Nhật Bản (bao gồm bất cứ việc bảo vệ tiếp theo của những rủi ro đó) trong các thời hạn trước khi vận chuyển và tại điểm đến cuối cùng cho đến khi hết thời hạn của đơn bảo hiểm hàng hóa ban đầu, nhưng giới hạn sáu mươi ngày lưu kho tại các nhà máy điện hoặc nơi lắp đặt lò phản ứng. Phạm vi bảo hiểm theo điều khoản mở rộng này bao gồm các dịch vụ từ thị trường Nhật Bản được tái bảo hiểm bởi các công ty thuộc sở hữu hay hoạt động ở Nhật Bản nhưng không bao gồm các dịch vụ bảo hiểm gốc tại các thị trường khác và sau đó tái bảo hiểm vào thị trường Nhật Bản. <br/>
                            1.2.6. Các bên đồng ý rằng yellowcake U308 (triutaniumn octoxide) không phải là một nhiên liệu hạt nhân phục vụ mục đích thu hồi theo những hợp đồng đó, nhưng vẫn còn tùy thuộc vào quá trình loại trừ đang được thực hiện trong khi chuyển đổi. Các điều khoản của các đơn bảo hiểm gốc được hiểu là cung cấp cho đến khi hết thời hạn bảo hiểm khi hàng hóa được treo trên giá lưu kho giành cho các loại nhiên liệu hạt nhân, thông thường trong hai tuần kể từ khi hàng đến tại nhà máy điện hoặc lắp đặt lò phản ứng nhưng không quá sáu mươi ngày. <br/>
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN LOẠI TRỪ RỦI RO CHÍNH TRỊ, BẢO LÃNH TÀI CHÍNH & RỦI RO TÍN DỤNG</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            1.1. Trừ khi có thỏa thuận nào khác, bảo hiểm này loại trừ bất kì tổn thất, trách nhiệm và chi phí phát sinh từ các rủi ro chính trị, bảo lãnh tài chính và rủi ro tín dụng như: <br/>
                            1.1.1. bất kì hình thức nào dẫn đến thất bại nào trong kinh doanh thực hiện Hợp đồng bao gồm không trả tiền hoặc không thực hiện hợp đồng theo bất kì thỏa thuận hợp đồng hoặc văn bản tài chính; <br/>
                            1.1.2. bất kì hình thức tín dụng, bao gồm không trả tiền hoặc không thực hiện theo bất kì thỏa thuận hợp đồng hoặc văn bản tài chính; <br/>
                            1.1.3. bất kì hình thức bảo lãnh tài chính khác với các hình thức được ban hành để ngăn chặn việc bắt giữ hoặc đảm bảo việc thả tàu hoặc những hình thức ban hành cho hoặc thay mặt người được bảo hiểm trực tiếp theo quy định của luật cho phép tàu giao thương hoặc hoạt động trong bất kì khu vực chỉ định; <br/>
                            1.1.4. hình thức bảo lãnh khác không phải là Bảo lãnh cứu hộ, Bảo lãnh Tổn thất chung hoặc Bảo lãnh đâm va; <br/>
                            1.1.5. bất kỳ hình thức tịch thu, quốc hữu hóa, chiếm đoạt, tước đoạt nào, trừ khi được quy định bằng văn bản như là một phần của rủi ro chiến tranh của thân tàu, hàng hoá hoặc tiền tệ và sau đó chỉ mở rộng khôi phục bảo hiểm theo Điều kiện bảo hiểm Chiến tranh và Đình Công hoặc điều khoản tương đương hoặc theo thỏa thuận với nhà tái bảo hiểm tại thời điểm hợp đồng này bắt đầu hiệu lực bảo hiểm; <br/>
                            1.1.6 bắt buộc từ bỏ nếu nhân viên đã được chính phủ hoặc cơ quan quản lý của họ thông bảo về việc sơ tán khỏi lãnh thổ hoặc khu vực. <br/>
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN NGUY HẠI CÔNG NGHỆ THÔNG TIN</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            1.1. Tổn thất, trách nhiệm hoặc chi phí dù được bồi thường theo bảo hiểm này phát sinh từ tổn thất do hoặc biến đổi hoặc thay đổi chức năng hoặc hoạt động của Thiết bị Công nghệ Thông tin (dưới đây gọi là “Nguy hại CNTT”) sẽ không được coi là Nguy hại CNTT hoặc bất kỳ sự kiện trực tiếp hoặc gián tiếp gây ra nguy hại CNTT.<br/>
                            1.2. Các bên đồng ý rằng tổn thất, trách nhiệm hoặc chi phí dù được bồi thường theo bảo hiểm này phát sinh từ từng vụ tổn thất của bất kỳ thiệt hại vật chất nêu trong 1.3, hành động đơn lẻ hoặc kết hợp với nhau, dù sẽ được coi là nguy hại CNTT cũng là nguyên nhân chỉnh gây ra tổn thất.<br/>
                            1.3. Các thiệt hại vật chất được đề cập đến trong 1.2 là trộm cắp thiết bị, đâm va, chìm, tàu chở hàng mắc cạn, phương tiện vận chuyển đường bộ bị lật đổ hoặc trật bánh, vứt bỏ hoặc nước cuốn hàng xuống biển, hỏa hoạn, sét, nổ, máy bay hoặc phương tiện va chạm, hàng hóa bị rơi, bão lốc, mưa đá, lốc xoáy, bão, động đất, núi lửa, sóng thần, lũ lụt, đóng băng và rủi ro do trọng lượng tuyết.<br/>
                            1.4. Theo mục đích của khoản này, thiết bị công nghệ thông tin là bất kỳ hệ thống máy tính, phần cứng, phần mềm, chương trình, mã, dữ liệu, thao tác xử lý, vi rút, kho thông tin, vi mạch, mạch tích hợp hoặc thiết bị tương tự bên trong hoặc kết nối với thiết bị máy tính hoặc thiết bị phi-máy tính, dù có phải là tài sản của người được bảo hiểm trực tiếp hay không.<br/>
                        </p>
                        </div>
                        <div class="col-md-6">
                        <h6 class="font-weight">ĐIỀU KHOẢN LOẠI TRỪ PHI HÀNG HẢI (HÀNG HÓA)</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            Đối với rủi ro của hàng hóa, bảo hiểm này loại trừ:<br/>
                            E.1. Công trình xây dựng;<br/>
                            E.2. Tài sản cố định và máy móc của và tại tất cả các cơ sở trừ khi được bảo hiểm trong quá trình vận chuyển thông thường như đã định nghĩa trong các Điều khoản bảo hiểm hàng hóa;<br/>
                            E.3. Sự gián đoạn kinh doanh hoặc các rủi ro tiềm ẩn khác;<br/>
                            E.4. Tổn thất hậu quả trừ khi các tổn thất này là kết quả do rủi ro hàng hải được bảo hiểm gây ra;<br/>
                            E.5. Phần mềm và phần cứng máy tính trừ khi trước khi cài đặt;<br/>
                            E.6. Các rủi ro trong quá trình sản xuất hoặc xử lý, bao gồm cả thiệt hại về tài sản được bảo hiểm trong khi sử dụng hoặc đang hoạt động. Điều khoản này không áp dụng đối với các rủi ro từ hoạt động trước khi phóng vệ tinh hoặc khởi động xe.<br/>
                            E.7. Chuyển giao điện tử, trừ khi dẫn đến tổn thất hoặc thiệt hại vật chất;<br/>
                            E.8. Hàng hóa lưu kho hoặc hàng hóa tại các cơ sở bán lẻ khác được bảo hiểm theo đơn bảo hiểm Trang sức vàng bạc đá quý, tiền tệ hoặc sản phẩm nghệ thuật.<br/>
                        </p>
                        <h6 class="font-weight"> ĐIỀU KHOẢN KẾT THÚC HÀNH TRÌNH (KHỦNG BỐ) 2009 JC2009/056 (01/01/2009)</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            Điều khoản này là tối cao và sẽ thay thế cho bất kỳ điều nào có trong bảo hiểm này không nhất quán với nó.<br/>
                            1. Mặc dù có bất kỳ quy định nào trái với hợp đồng bảo hiểm hoặc các điều khoản được đề cập trong đó, được thống nhất rằng đến nay hợp đồng bảo hiểm bảo hiểm cho mất mát hoặc thiệt hại đối với đối tượng được bảo hiểm gây ra bởi bất kỳ hàng động khủng bố nào là hành động của bất kỳ người nào đại diện cho hoặc liên quan đến bất kỳ tổ chức nào tiến hành các hành động trực tiếp nhằm lật đổ hoặc ảnh hiuowrng bởi bạo lực hoặc vũ lực của bất kỳ chính phủ nào được thành lập dù là hợp pháp hay không hoặc bất kỳ người nào hành động vì động cơ chính trị, hệ tư tưởng hoặc tôn giáo mà đó là điều kiện ảnh hưởng đến đối tượng bảo hiểm được bảo hiểm trong hành trình vận chuyển thông thường và, trong bất kỳ trường hợp nào. SẼ KẾT THÚC, hoặc<br/>
                            1.1. theo điều khoản vận chuyển trong hợp đồng bảo hiểm hoặc<br/>
                            1.2. khi hoàn thành việc dỡ hàng khỏi phương tiện vận chuyển hoặc phương tiện khác tại kho cuối cùng hoặc nơi lưu giữ hàng hóa cuối cùng tại điểm đến có tên trong hợp đồng bảo hiểm,<br/>
                            1.3. khi hoàn thành dỡ hàng khỏi phương tiện vận chuyển hoặc phương tiện khác tại bất kỳ kho nào khác hoặc nơi lưu giữ hàng hóa dù trước đó hoặc tại nơi đến cuối cùng có tên trong hợp đồng bảo hiểm mà Người được bảo hiểm hoặc người làm công cho họ lựa chọn sử dụng hoặc là lưu giữ ngoài hành trình vận chuyển thông thường hoặc để phân bố hoặc phân phối, hoặc<br/>
                            1.4. khi Người được bảo hiểm hoặc người làm công cho họ lựa chọn sử dụng bất kỳ phương tiện chuyên chở nào hoặc phương tiện khác hoặc bất kỳ container nào để lưu giữ ngoài hành trình vận chuyển thông thường, hoặc<br/>
                            1.5. đối với vận chuyển đường biển, trong thời hạn 60 ngày sau hoàn thành việc dỡ đối tượng được bảo hiểm khỏi lan can tàu biển tại càng dỡ hàng cuối cùng<br/>
                            1.6. đối với vận chuyển hàng không, trong thời hạn 30 ngày sau khi dỡ đối tượng được bảo hiểm khỏi máy bay tại nơi dỡ hàng cuối cùng<br/>
                            Tùy trường hợp nào đến trước.<br/>
                            2. Nếu hợp đồng bảo hiểm hoặc các Điều khoản được đề cập trong đâu bảo hiểm cho hành trình nội địa hoặc vận chuyển tiếp sau khi lưu giữ, hoặc kết thúc như nói ở trên, bảo hiểm sẽ vẫn có hiệu lực và tiếp tục trong suốt hành trình vận chuyển thông thường của quá trình kết thúc đó một lần nữa theo điều 1 ở trên.<br/>
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN KẾT THÚC HÀNH TRÌNH (KHỦNG BỐ) JC2001/056 (SỬA ĐỔI)</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            Điều khoản này sẽ được ưu tiên và sẽ thay thế bất cứ điều nào có trong bảo hiểm này không phù hợp với nó.<br/>
                            1. Bất kể có điều nào trài ngược với các điều khoản của đơn bảo hiểm hoặc các quy định nêu ra ở đây, các bên thống nhất rằng trong mọi trường hợp đơn bảo hiểm này sẽ không bảo hiểm tổn thất hay hư hại cho đối tượng được bảo hiểm gây ra bởi khủng bố hoặc bất cứ người nào hành động vì động cơ chính trị, bảo hiểm này quy định hàng hóa đuoẹc vận chuyển trong một hành trình thông thường và trong mọi trường hợp, SẼ CHẤM DỨT nếu:
                            Hoặc<br/>
                            1.1. theo như điều khoản vận chuyển được nêu ra trong đơn bảo hiểm này, hoặc<br/>
                            1.2 giao hàng cho người nhận hàng hoặc kho hàng hoặc nơi lưu giữ hàng cuối cùng tại điểm đến ghi trên đơn bảo hiểm, giao tới bất cứ kho hoặc nơi lưu giữ hàng khác, cho dù trước hoặc tại điểm đến được ghi trên đơn baorh iểm mà Người được bảo hiểm sử dụng để lưu kho ngoài quá trình vận chuyển bình thường hoặc để phân chia hay phân phối hàng; hoặc<br/>
                            1.3 Đối với vận chuyển đường biển, sau thời hạn 60 ngày kể từ khi hoàn thành việc dỡ hàng khỏi phương tiện vận chuyển, hàng hóa được dỡ khỏi tàu biển tại cảng dỡ hàng cuối cùng.<br/>
                            1.4 Đối với vận chuyển đường hàng không, sau thời hạn 30 ngày kể từ khi dỡ hàng ra khỏi máy bay tại điểm dỡ hàng cuối cùng.<br/>
                            Tùy thuộc trường hợp nào xảy ra trước<br/>
                            2. Nếu đơn bảo hiểm này hoặc các điều khoản đước đề cập trong đơn bảo hiểm thêm một cách rõ ràng cho vận chuyển nội địa hoặc hành trình vận chuyển khác kể từ khi lưu kho, hoặc kết thúc như trên bảo hiểm vẫn có hiệu lục trong suốt quá trình vận chuyển thông thường và kết thúc như điều 1.<br/>
                        </p>
                        <h6 class="font-weight">SỬA ĐỔI BỔ SUNG NHẬN DIỆN NGÀY ĐIỆN TỬ - C (XLEDRC)</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            Cho dù có bất kỳ quy định nào khác được viết hoặc in trong hợp đồng trái ngược với những điều viết dưới đây, Sửa đổi bổ sung vẫn sẽ là căn cứ hiệu lực cuối cùng.<br/>
                            1. Hợp đồng này không bảo hiểm cho những tổn thất, hư hỏng, trách nhiệm hoặc chi phí phát sinh từ hoặc bằng cách nào đó liên quan trực tiếp hay gián tiếp đến:<br/>
                            a) Những hỏng hóc hoặc không có khả năng hoạt động thật sự hoặc dự đoán là có hỏng hóc, không có khả năng hoạt động của bất kỳ máy tính hoặc thiết bị điện tử hoặc linh kiện hoặc hệ thống hoặc phần mềm hay chương trình lắp đặt bên trong mà dù có hay không thuộc hoặc thuộc sở hữu tài sản của chính người được bảo hiểm;<br/>
                            i. Ấn định một cách chính xác và rõ ràng bất kỳ ngày nào đó thành đúng ngày, tuần, năm hoặc thế kỷ,<br/>
                            ii. Nhìn nhận chính xác một chuỗi ngày hay tính toán bất kỳ một ngày nào đó mà dự định vượt quá hoặc đúng lá vượt quá ngày 31/12/1998,<br/>
                            iii. Tiếp tục vận hành như bình thường dù ngày hiện tại, ngày thực sự hoặc bất kỳ ngày nào đó liên quan đến chức năng được vận hành bởi máy móc đó là trước 1/1/1999.<br/>
                            b) Việc sử dụng bất kỳ ngày định dạng nào tùy ý không rõ ràng không đầy đủ hoặc mã tương tự này nào đó trong bất kỳ dữ liệu, phần mềm hoặc chương trình lắp đặt bên trong;<br/>
                            c) Dù có hay không tiến hành biện pháp đề phòng, sửa chữa khắc phục hoặc biên pháp nào khác nhằm ngăn ngừa và giảm thiểu bất kỳ tình trạng nào nêu trên.<br/>
                            2. Mặc dù có những quy định tại mục 1.(a) và 1.(b) nêu trên, hợp đồng này mở rộng phạm vi bao gồm<br/>
                            a) Thiệt hại vật chất và hư hỏng vật chất đối với tài sản hữu hình<br/>
                            b) Trách nhiệm đối với những hỏng hóc thực tế hoặc được cho là thật sự xảy ra với phần thân thiết bị<br/>
                            c) Trách nhiệm với những tổn thất, hư hỏng vật chất xảy ra với tài sản hữu hình thuộc sở hữu của người khác và thiệt hại do việc sử dụng tài sản bị hư hỏng vật chất đó<br/>
                            Quy định rằng mất mát, tổn hại hoặc trách nhiệm nêu trên thuộc phạm vi điều kiện, điều khoản và loại trừ của đơn bảo hiểm và hợp đồng bảo hiểm gốc.<br/>
                            3. Vì mục đích cho 2 mục nêu trên, tài sản hữu hình sẽ không bao gồm:<br/>
                            a) Bất kỳ dữ liệu hoặc chương trình lắp đặt bên trong nào dù đang được lưu trữ hay đang được tải;<br/>
                            b) Bất kỳ thiết bị máy tính hay thiết bị máy tính hay thiết bị điện tử hoặc linh kiện hoặc hệ thống hoặc phần mềm nào, ngoại trừ trường những tài sản là một phần của hàng hóa được bảo hiểm hoặc máy móc của con taud, mà bằng cách nào đó trực tiếp hoặc gián tiếp liên quan đến tổn thất hoặc mất mát bị khiếu nại hoặc từ đí phát sinh những mất mát hoặc thiệt hại.<br/>
                            4. Sửa đổi bổ sung này sẽ không bao gồm tổn thất, mất mát, trách nhiệm hoặc chi phí nảy sinh từ bất kỳ hợp đồng đơn phương thiết lập để bảo hiểm cho tổn thất nảy sinh từ những vấn đề liên quan đến mục 1 trên đây.<br/>
                            Để tính toán tổn thất thực sự tỏng hợp đồng này, công ty bảo hiểm/người nhượng Tái bảo hiểm không được coi bất kỳ vấn đề gì liên quan đến sửa đổi bổ sung này như một căn cứ cho việc tính toán tích tụ hoặc coi nó như một sự kiện hoặc nguyên nhân cho mục đích tính toán tích tụ.<br/>
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN GIỚI HẠN & LỆNH TRỪNG PHẠT</h6>
                            <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                                Nhà bảo hiểm/nhà tái bảo hiểm không cấp bảo hiểm và không chịu trách nhiệm chi trả cho bất kỳ khiếu nại nào hoặc cấp bất kỳ lợi ích nào theo hợp đồng bảo hiểm này nếu việc cung cấp bảo hiểm, việc chi trả cho các khiếu nại hoặc cung cấp lợi ích như vậy sẽ khiến các nhà bảo hiểm (nhà tái bảo hiểm) đối mặt với bất kỳ lệnh trừng phạt, lệnh cấm hoặc sự hạn chế nào theo các nghị quyết của Liên Hợp Quốc hay theo lệnh trừng phạt kinh tế hoặc thương mại, các luật lệ hoặc các quy định của Liên Minh Châu Âu, Vương Quốc Anh, Thụy Sĩ hay Hợp Chủng Quốc Hoa Kỳ (với điều kiện quy định này không vi phạm bất kỳ quy định hoặc bất kỳ luật quốc gia cụ thể nào đang áp dụng đối với nhà tài bảo hiểm đa ký vào hợp đồng bảo hiểm) <br/>
                            </p>
                            <h6 class="font-weight">JELC ĐIỀU KHOẢN LOẠI TRỪ BỆNH TRUYỀN NHIỄM JX2020-009A (06/11/2020)</h6>
                            <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                                1. Dù có bất kỳ điều khoản nào trái ngược trong hợp đồng bảo hiểm/tái bảo hiểm này, các bên đồng ý rằng hợp đồng bảo hiểm/tái bảo hiểm này loại trừ một cách tuyệt đối mọi tổn thất do Bệnh Truyền Nhiễm, trừ những trường hợp đáp ứng các điều kiện của điều khoản Miễn trừ cá nhân bị nhiễm bệnh.<br/>
                                2.1. “Tổn thất do Bệnh Truyền Nhiễm” có nghĩa là tất cả những thiệt hại, trách nhiệm, hoặc bất kỳ loại chi phí nào, trực tiếp gây ra bởi hoặc chủ yếu gây ra bởi hoặc góp phần gây ra boiwrhoawcj là kết quartuwf hoặc phát sinh từ hoặc có liên quan đến bất kỳ Trường hợp Loại trừ nào dưới đây:<br/>
                                a) một bệnh Truyền Nhiễm, và / hoặc<br/>
                                b) nỗi lo sợ hoặc nguy cơ về một Bệnh Truyền Nhiễm, cho dù thực tế đã xảy ra hay nhận thức được, và / hoặc<br/>
                                c) bất kỳ khuyến cáo, quyết định hoặc biện pháp nào, được thực hiện hoặc đưa ra để hạn chế, ngăn ngừa, giảm bớt hoặc làm chậm lại sự lây nhiễm của một Bệnh Truyền Nhiễm hoặc để loại bỏ hoặc giảm thiểu trách nhiệm pháp lý đối với căn bệnh đó, cho dù khuyến cáo, quyết định hay biện pháp đó được thực hiện hoặc đưa ra bởi cơ quan công quyền hoặc một tổ chức tư nhân và / hoặc<br/>
                                d) bất kỳ khuyến cáo, quyết định hoặc biện pháp nào được đưa ra hoặc thực hiện để sửa đổi, thay đổi hoặc loại bỏ bất kỳ trường hợp nào thuộc mục © ở trên, cho dù được đưa ra hoặc thực hiện bởi một cơ quan công quyền hay một tổ chức tư nhân
                                bất kể nguyên nhân hoặc hoàn cảnh nào khác góp phần gây ra những thiệt hại, trách nhiệm, hoặc chi phí như đề cập ở trên một cách đồng thời hoặc theo bất kỳ trình tự nào khác.<br/>
                                2.2. Không phương hại đến hiệu lực của các mục 2.1 (a), (b) và (d), các khuyến cáo, quyết định và biện pháp mà bất kỳ ai thực hiện để trì hoãn, dừng hoạt động hoặc để giữ bất kỳ tàu, phương tiện vận chuyển hoặc giàn khoan nào tịa nơi neo đậu, tại cảng hoặc tại bất kỳ nơi nào khác đang chờ khôi phục lại việc đi lại, vận hành, buôn bán, xếp dỡ hàng hoặc hoặc đang chờ được đưa vào sử dụng trở lại theo cách thức thông thường nào khác sẽ không trở thành Các trường hợp loại trừ, mặc dù các khuyến cáo, quyết định và biện pháp đó hoặc bất kỳ khuyến cáo, quyết định và biện pháp nào trong số đó có thể đã được thực hiện vì những lý do nêu tỏng Mục 2.1 (c) nói trên.<br/>
                                2.3. Không phương hại đến hiệu lực của các Mục 2.1 (a), (b) và (d) trong phạm vi một sự kiện tổn thất lần đầu tiên tác động đến tàu, phương tiện chuyên chở hoặc giàn khoan trong quá tình hành trình là hậu quả của một sự chuyển hướng, bất kỳ khuyến cáo, quyết định hoặc biện pháp nào mà bất kỳ người nào thực hiện tuef trước để chhuyeenr hướng tàu đó khỏi điểm bốc hàng/ dỡ hàng hoặc điểm đến khác so với kế hoạch ban đầu sẽ không thuộc Trường hợp bị loại trừ chỉ bởi lý do là sự chuyển hướng đó đã được thực hiện vì các lý do nêu trong Mục 2.1 (c) nói trên.<br/>
                                2.4. Không phương hại đến hiệu lực của các Mục 2.1 (a), (b) và (d), khi thiệt hại hoặc trách nhiệm phát sinh đầu tiên trong các trường hợp không bị loại trừ bởi các Mục 2.1 (a) đến (d) nói trên, chi phí gia tăng hoặc trách nhiệm gia tăng đối với chi phí sẽ không bị loại trừ cho dù sự gia tăng đó có thể phát sinh bởi các lý do nêu trong Mục 2.1 (c) nói trên.<br/>
                                3. “Bệnh Truyền Nhiễm” có nghĩa là bất kỳ bệnh nào, đã được nhận biết hoặc chức được nhận biết, có thể lây truyền bằng bất kỳ chất hoặc tác nhân nào từ sinh vật này sang sinh vật khác nếu:<br/>
                                a) chất hoặc tác nhân đó bao gồm nhưng không giới hạn ở một loại vi rút, vi khuẩn, ký sinh trùng hoặc sinh vaajtnaof khác hoặc bất kỳ biến thể hoặc đột biến nào của bất kỳ thực thể nào nêu trên, cho dù được coi là sống hay không, và<br/>
                                b) phương thức lây truywwnf, dù là trực tiếp hay gián tiếp, bao gồm nhưng không giới hạn ở việc chạm vào hoặc tiếp xúc với người, lây truyền trong không khí, lây truyền qua dịch lỏng cơ thể, lây truyền đến hoặc từ hoặc qua bất kỳ bè mặt hay vật thể rắn naofhoawcj chất lỏng hoặc chất khí và<br/>
                                c) bệnh, chất hoặc tác nhân đó, bằng hoạt động đơn lẻ hay kết hợp với các bệnh đồng mắc, tình trạng, sự nhạy cảm di truyền, hoặc kết hợp với hệ thống miễn dịch của con người, có thể gây ra cái chết, bệnh tật hoặc tổn hại đến thân thể hoặc làm suy yếu tạm thời hoặc vĩnh viễn sức khỏe về thể chất hoặc sức khỏe về tinh thần của con người hoặc tác động có hại đến giá trị của bất kỳ loại tài sản nào hoặc đến việc sử dụng an toàn các loại tài sản đó.<br/>
                                4.1. Điều khoản Miễn trừ đối với cá nhân bị nhiễm bệnh sẽ được áp dụng khi (1) những hành động hoặc quyết định của bất kỳ cá nhân nào bị nhiễm hoặc được cho là bị nhiễm một Bệnh Truyền Nhiễm gây ra hoặc góp phần gây ra sự kiện được cho là tổn thất và (2) hành động hoặc quyết định đó cũng như nguyên nhân được cho là gây ra sự kiện tổn thất không phải là một khuyến cáo, quyết định hoặc biên pháp như được định nghĩa trong Mục 2.1 © hoặc 2.1 (d) nói trên.<br/>
                                4.2. Khi các điều kiện đó được đáp ứng, nếu thực tế là hoặc có khả năng là (các) hành động hoặc (các) quyết định cảu cá nhân đó bị làm suy yếu hoặc bị ảnh hưởng bởi, hoặc được tạo ra bởi việc cá nhân đó bị lây nhiễm trong thực tế hoặc được cho là bị lây nhiễm thì thực tế hay khả năng đó cũng sẽ không loại trừ việc bồi hoàn cho một Tổn thất mà mà bằng cách nào khác cũng vẫn được bồi hoàn theo hợp đồng bảo hiểm này, nhưng luôn với điều kiện là sẽ không có việc bảo hiểm cho thiệt hại, trách nhiệm hoặc chi phí phát sinh từ bất kỳ sự gia tăng nào về sự lây lan, tỷ lệ mắc, mức độ nghiêm trọng hoặc sự tái phát của một Bệnh Truyền Nhiễm nào hoặc từ bất kỳ Trường hợp nào như được định nghĩa tại Mục 2.1 (c) hoặc (d) do hậu quả phát sinh từ các hành động hoặc quyết định của cá nhân đó.<br/>
                                4.3. Trong phạm vi điều khoản Miễn trừ này, Cá nhân bị nhiễm không cần phải có sự hiện diễn trực tiếp đối với quyền lợi bị ảnh hưởng bởi sự kiện tổn thất đó, miễn là những hành động hoặc quyết định của các nhân đó gây ra hoặc góp phần gây ra sự kiện tổn thất và làm ảnh hưởng đến quyền lợi đó một cách trực tiếp hoặc gián tiếp là những hành động hoặc quyết định mà nếu không bị suy yếu hoặc bị ảnh hưởng, thì cũng thuộc phạm vi công việc bình thường của người đó.<br/>
                                5. Thiệt hại, trách nhiệm và chi phí chỉ phát sinh từ sự kiện tổn thất mà bằng cách nào khác cũng được tái bảo hiểm theo hợp đồng bảo hiểm/tái bảo hiểm bày và không bị loại trừ theo hợp đồng bảo hiểm/tái bảo hiểm này và cũng không bị loại trừ theo Điều khoản này thì vẫn được bảo hiểm theo các điều kiện và điều khoản bảo hiểm của hợp đồng này.<br/>
                            </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN SỬA ĐỔI TỔN THẤT CÔNG NGHỆ THÔNG TIN HÀNG HẢI (LMA5403)</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            1. Tùy thuộc vào khoản 3 dưới đây, trong bất kỳ trường hợp nào bảo hiểm này không bảo hiểm cho mất mát hư hỏng hoặc chi phí mà trực tiếp hay gián tiếp gây ra bởi hoặc góp phần bởi hoặc phát sinh từ việc sử dụng hoặc vận hành của bất kỳ máy tính, hệ thống máy tính, chương trình phần mềm máy tính, mã độc, virus máy tính hoặc quy trình hoặc bất kỳ hệ thống điện tử nào khác, như là một phương tiện để gây hại.<br/>
                            2. Tùy thuộc vào các điều kiện, giới hạn và loại trừ của đơn bảo hiểm mà điều khoản này đính kèm, khoản bối thường có thể thu hồi dưới đây sẽ không bị ảnh hưởng bởi việc sử dụng hoặc vận hành bất kỳ máy tính, hệ thống máy tính, chương trình phần mềm máy tính, quy trình máy tính hoặc bất kỳ hệ thống điện tử nào khác, nếu việc sử dụng hoặc vận hành như vậy không phải là phương tiện để gây hại.<br/>
                            3. Trường hợp điều khoản này được bổ sung trong đơn bảo hiểm cho rủi ro chiến tranh, nội chiến, cách mạng, nổi loạn, khởi nghĩa hoặc xung đột dân sự phát sinh từ những biến cố đó hoặc bất kỳ hành độngthù địch nào gây ra hoặc chống lại bên tham chiến hay chủ nghĩa khủng bố hoặc bất kỳ người nào hành động vì động cơ chính trị, khoản 1 sẽ không áp dụng để loại trừ những thiệt hại (nói cách khác là sẽ được bảo hiểm) phát sinh từ việc sử dụng của bất kỳ máy tính, hệ thống máy tính, chường trình phần mềm máy tính hoặc bất kỳ hệ thống điện tử nào khác trong việc khởi động và/hoặc hệ thống hướng dẫn và/hoặc cơ chế bắn của bất kỳ vũ khí hay tên lửa nào.<br/>
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN LOẠI TRỪ VÙNG LÃNH THỔ XÁC ĐỊNH</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            Bất kể điều gì trái ngược được quy định trong hợp đồng bảo hiêm, bảo hiểm này loại trừ tất cả các Rủi ro liên quan đến Vùng lãnh thổ xác định dù trực tiếp hay gián tiếp. Thuật ngữ Rủi ro liên quan đến Vùng lãnh thổ xác định bao gồm nhưng không giới hạn ở bất kỳ hoạt động, giao dịch, thủ tục pháp lý, hoạt động, thực thể, công ty con, trụ sở chính, chi nhánh, sản phẩm, hàng hóa, của cải, tài sản, các dịch vụ trong Vùng lãnh thổ xác định hoặc, nếu có, được chuyển đến, được đặt tại, có nguồn gốc từ, chuyển tiếp tự, đến hoặc thông qua một Vùng lãnh thổ xác định, cũng như bất kỳ người nào thường cư trú trong một Vùng lãnh thổ  xác định, chính phủ của một Vùng lãnh thổ xác định cũng như bất kỳ thực thể nào được sở hữu hoặc kiểm soát bởi một thực thể khác trong một Vùng lãnh thổ xác định bao gồm, nhưng không giới hạn, các chi nhánh bên ngoài một Vùng lãnh thổ xác định. Vùng lãnh thổ xác định được để cập ở đây bao gồm Cộng hòa Belarus, Ukraine, và/hoặc Liên Bang Nga.<br/>
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN CẦM GIỮ TÀU</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            Bất kể điều khoản nào khác trong bảo hiểm này, trường hợp Tàu hoặc các Tàu bị chiếm giữ, chiếm đoạt, bắt giữ, kìm hãm, cầm giữ, tịch thu hoặc trưng thu mà vì thế Người được bảo hiểm bị mất quyền tự do sử dụng hay bán Tàu hoặc các Tàu trong khoản thời gian 12 tháng liên tục thì khi đó để xác định Tàu có tổn thất toàn bộ ước tính hay không, Người được bảo hiểm sẽ được coi là đã mất quyền sở hữu Tàu mà không có khả năng lấy lại. Ngoài ra, bảo hiểm này loại trừ tất cả các tổn thất, trách nhiệm, chi phí hoặc phí tổn, hoặc bất kỳ khoản tiền naofkhasc phát sinh từ, bắt nguồn từ, xuất phát từ, gây ra bởi và/hoặc gây nên bởi việc tịch thu, trưng thu, quốc hữu hoặc, tước đoạt hoặc sự kìm hãm di chuyển của tàu và hàng hóa trong vùng lãnh thổ của Nga và Ukraine.<br/>
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN LOẠI TRỪ CHIẾN TRANH TRÊN ĐẤT LIỀN</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                         Bất kể các quy định trước đó, hợp đồng bảo hiểm này loại trừ bất kỳ tổn thất, hư hại, trách nhiệm và chi phí nào phát sinh từ chiến tranh trên đất liền đối với hàng hóa vận chuyển <br/>
                        </p>
                        <h6 class="font-weight">ĐIỀU KHOẢN THÔNG BÁO HỦY BỎ BẢY NGÀY</h6>
                        <p style="text-align: justify;line-height: 1.5;margin: 20px;">
                            Bảo hiểm này có thể được xem xét lại hoặc hủy bỏ khi một trong các bên đưa ra thông báo bằng văn bản như dưới đây; tuy nhiên việc hủy bỏ đó sẽ không phương hại đến bất kỳ rủi ri hoặc các rủi ro với hành trình vận chuyển bắt đầu vào thời điểm hủy bỏ có hiệu lực<br/>
                            - Rủi ro Chiến tranh: thông báo 7 ngày<br/>
                            - Rủi ro Đình công, Nổi loạn và Bạo loạn Dân sự: Thông báo 7 ngày, riêng đối với các rủi ro đi đến và từ Mỹ: thông báo 48 giờ<br/>
                            - Các rủi ro khác: Thông báo 60 ngày<br/>
                            Bất kể quy định nêu trên, những thay đổi của các Điều khoản quy định trong hợp đồng này sẽ tuân thủ theo thông báo hủy bỏ của thị trường bảo hiểm. <br/>
                            Thông báo hủy bỏ trong trường hợp không thanh toán phí bảo hiểm được nếu chi tiết tại “Điều khoản thanh toán” trong hợp đồng.<br/>
                        </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
