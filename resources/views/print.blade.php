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
            .no-border-top {
                border-top: none;
            }
            .page-break {
                position: relative;
            }
            .page-break::after {
                content: "→";
                position: absolute;
                cursor: pointer;
                top: -13px;
                left: -25px;
            }
            .page-break.active::after {
                color: red;
            }
            
        </style>
        <script type="text/javascript" src="/lib/jquery/js/jquery.min.js"></script>

        <script>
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
                        margin-right: 0 !important;
                    }
                    div.page-break.active  { display: block; page-break-before: always; }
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
            $(document).on('click', '.page-break', function () {
                $(this).toggleClass('active');
            })

        </script>
    </head>
    <body>
        <button onclick="printPDF()" style="padding: 5px 10px" class="d-print-none" id="print">In</button>
        <div style="display: flex; justify-content: center">
            <div id="content">
                <div style="width: 100%">{!! $template !!}</div>
            </div>
        </div>
    </body>
</html>
