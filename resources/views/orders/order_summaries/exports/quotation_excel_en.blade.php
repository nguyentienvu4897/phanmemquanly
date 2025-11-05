<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
                <td colspan="8"><img alt="" width="640" src="{{safeImage($data['HEADER'])}}"/></td>
            </tr>
            <tr>
                <td colspan="9" style="text-align: center"><b>No: {{ $data['SO_DON_HANG'] }}</b></td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center">{{ $data['NGAY'] }}</td>
            </tr>
            <tr>
                <td colspan="8"></td>
            </tr>
            <tr>
                <td colspan="8">Dear {{$data['LIEN_HE']}}</td>
            </tr>
            <tr>
                <td colspan="8">Supplier {{$data['TEN_NCC']}}</td>
            </tr>
            <tr>
                <td colspan="8">Would you please send us the pro-forma invoice for the following models and inform us the leading time to ship.</td>
            </tr>
            <tr>
                <td style="text-align: center; border: 1px solid black"><b>No</b></td>
                <td style="text-align: center; border: 1px solid black"><b>Description</b></td>
                <td style="text-align: center; border: 1px solid black"><b>Model</b></td>
                <td style="text-align: center; border: 1px solid black"><b>Order Code</b></td>
                <td style="text-align: center; border: 1px solid black"><b>Q.ty</b></td>
                <td style="text-align: center; border: 1px solid black"><b>Unit</b></td>
                <td style="text-align: center; border: 1px solid black"><b>Brand</b></td>
                <td style="text-align: center; border: 1px solid black"><b>Manufacturer</b></td>
            </tr>
            @foreach($data['DS_HANG'] as $index => $product)
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 95px">{{ $index + 1 }}</td>
                    <td style="border: 1px solid black; width: 320px">{{ excelSafe($product->product->english_name) }}</td>
                    <td style="border: 1px solid black; width: 220px">{{ excelSafe($product->model_name) }}</td>
                    <td style="border: 1px solid black; width: 220px">{{ excelSafe($product->all_barcodes) }}</td>
                    <td style="border: 1px solid black; width: 220px">{{ formatCurrency($product->total_qty) }}</td>
                    <td style="border: 1px solid black; width: 220px">{{ excelSafe($product->unit->english_name) }}</td>
                    <td style="border: 1px solid black; width: 220px">{{ excelSafe($product->product->brand->name) }}</td>
                    <td style="border: 1px solid black; width: 220px">{{ excelSafe($product->product->manufacture->name) }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="8">Thanks and best regards,</td>
            </tr>
            <tr>
                <td colspan="8">{{$data['TEN_CONG_TY']}}</td>
            </tr>
        </table>
    </body>
</html>
