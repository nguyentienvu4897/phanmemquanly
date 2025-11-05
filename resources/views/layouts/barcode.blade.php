<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ asset('css/pdf.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('css/paper.css') }}" rel="stylesheet" type="text/css" />
        <script type="text/javascript" src="{{ asset('lib/jquery/js/jquery.min.js') }}"></script>
        @yield('css')
        <style>
            body {
                position: relative;
                background-color: #eee;
            }
            #print {
                position: fixed;
            }
            #content {
                /* width: 80mm;
                height: 120mm; */
                border: 1px #D3D3D3 solid;
                border-radius: 5px;
                background: white;
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            }
            .sheet {
                margin-top: 10px;
            }
        </style>
        <script>
            function printPDF() {
                var printWindow = window.open('', 'Tân Phát', 'height=1600,width=920');
                printWindow.document.write('<!DOCTYPE html><html><head>');
                printWindow.document.write(`<title></title>`);
                printWindow.document.write(`<link href="{{ asset('css/paper.css') }}" rel="stylesheet" type="text/css" />`);
                printWindow.document.write('</head><body class="BC">');
                printWindow.document.write(document.getElementById('content').outerHTML);
                printWindow.document.write('</body></html>');
                printWindow.document.close();
                printWindow.onload = function() {
                    printWindow.print();
                }
            }
        </script>
    </head>
    <body class="BC">
        <button onclick="printPDF()" style="padding: 5px 10px" class="d-print-none" id="print">In</button>
        <div style="display: flex; justify-content: center">
            <div id="content">
                @yield('content')
            </div>
        </div>
        
        @yield('script')
    </body>
</html>