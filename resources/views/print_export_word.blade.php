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
    <script src="{{ asset('js/jquery.googoose.js') }}"></script>

    <script>
        $(document).on('click', '.page-break', function () {
            $(this).toggleClass('active');
        })

        $(document).ready(function() {
            $(document).googoose({
                area: '#content2',
                display:'Print',

            });
        })
    </script>
</head>
<body style="background-color: white" >
<div id="content2">
    <div>
        <div style="width: 100%">{!! $template !!}</div>
    </div>
</div>
</body>
</html>
