<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ asset('css/pdf.css') }}" rel="stylesheet" type="text/css" />
        <style>
            body {
                position: relative;
                background-color: #eee;
            }
            #print {
                position: fixed;
            }
            #content {
                width: 210mm;
                padding: 20mm 15mm 20mm 30mm;
                border: 1px #D3D3D3 solid;
                border-radius: 5px;
                background: white;
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            }
            #pdf {
                width: 210mm;
                padding: 20mm 15mm 20mm 30mm;
                border: 1px #D3D3D3 solid;
                border-radius: 5px;
                background: white;
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            }
            .subContent {
              border-bottom: 1px #D3D3D3 solid;
            }
        </style>
        <script>
            function printFilePDF() {
                var doc = document.getElementById('filePdf');
                console.log(doc);
                //Wait until PDF is ready to print
                if (typeof doc.print === 'undefined') {
                    setTimeout(function(){printFilePDF();}, 1000);
                } else {
                    doc.print();
                }
            }
            function printPDF() {
                var printWindow = window.open('', 'Tân Phát', 'height=1600,width=920');
                printWindow.document.write('<!DOCTYPE html><html><head>');
                printWindow.document.write(`<title></title>`);
                printWindow.document.write(`<link href="{{ asset('css/pdf.css') }}" rel="stylesheet" type="text/css" />`);
                printWindow.document.write(`
                <style>
                    @page {
                        size: auto;
                        margin: 20mm 15mm 20mm 30mm;
                    }

                    body {
                        margin: 0px;
                    }

                    .MsoBodyTextIndent {
                        margin-right: 0!important;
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
        <button onclick="printPDF()" style="padding: 5px 10px" class="d-print-none" id="print">In</button>
        <a href="{{$url_pdf ?? '/pdf/giay_chung_nhan_2.pdf'}}" target="_blank" style="padding: 5px 10px; margin-left: 50px; border: 1px solid; text-decoration: none; color: black" class="d-print-none" id="print">In file pdf</a>
        <div style="display: flex; justify-content: center; flex-flow: row wrap;">
          <?php
            $count=count($templates);
          ?>
          <div id="content">
            @foreach ($templates as $key=>$template)
              @if ($key == $count - 1)
                <div class="subContent" style="width: 100%; page-break-after: always;">{!! $template !!}</div>
              @else
                <div class="subContent" style="width: 100%; page-break-after: always;">{!! $template !!}</div>
              @endif
            @endforeach
          </div>
          <div id="pdf">
            <div class="subContent" style="width: 100%; page-break-after: always;">
              {{-- <embed src="/pdf/giay_chung_nhan_2.pdf" id="filePdf" width="800px" height="1000px" /> --}}
              <embed src="{{$url_pdf ?? '/pdf/giay_chung_nhan_2.pdf'}}" id="filePdf" width="800px" height="1000px" />
            </div>
          </div>
        </div>
    </body>
</html>
