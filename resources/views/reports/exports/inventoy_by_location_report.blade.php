<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table class="table" style="width:100%">
    <thead>
    <tr class="">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 25px">Báo cáo hàng tồn theo vị trí
        </td>
    </tr>

    <tr>
        <th style="text-align: center; font-weight: bold; border: 1px solid black;">STT</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 220px">Tên hàng hóa</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 220px">Model</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 220px">Mã hàng hóa</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 220px">Đơn vị tính</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; ">Kho</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; ">Vị trí</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 220px">Lô</th>
        <th style="text-align: center; font-weight: bold; border: 1px solid black; width: 220px">Số lượng tồn trên số
        </th>
    </tr>
    </thead>

    <tbody>
    <?php

    $dataGroupBy = $data->groupBy('product_id');

    $dataMap = $dataGroupBy->map(function ($items) {
        $rowSpan = 0;

        foreach ($items as $item) {
            $rowSpan += count($item->details);
        }

        return [
            'id' => $items->pluck('id')->toArray(),
            'product_name' => $items->first()->product->name,
            'product_model' => $items->first()->product->model_name,
            'product_code' => $items->first()->product->code,
            'product_unit' => $items->first()->product->unit_name,
            'rowspan' => $rowSpan,
            'positions' => $items->map(function ($item) {
                $item->position->rowspan = count($item->details);
                return [
                    $item->position->toArray()
                ];
            })->flatten(1)->all(),
            'details' => $items->map(function ($item) {
                return [
                    $item->position->id => $item->details
                ];
            })->flatten()->all()
        ];
    })->values()->all();
    ?>
    <?php
    $total_qty = 0;
    foreach ($dataGroupBy as $d) {
        $total_qty += $d->sum('qty');
    }
    ?>



    <tr>
        <td style="text-align: right; font-weight: bold" colspan="8">Tổng</td>
        <td style="text-align: center">{{number_format($total_qty)}}</td>
    </tr>

    @foreach($dataMap as $index => $record)
        @if(count($record['positions']) == 1)
            @if(count($record['details'] ) == 1)
                <tr>
                    <td style="text-align: center; border: 1px solid black;">{{$index + 1 }}</td>
                    <td style="text-align: center; border: 1px solid black;">{{ $record['product_name']}}</td>
                    <td style="text-align: center; border: 1px solid black;">{{ $record['product_model']}}</td>
                    <td style="text-align: center; border: 1px solid black;">{{ $record['product_code']}}</td>
                    <td style="text-align: center; border: 1px solid black;">{{ $record['product_unit']}}</td>
                    @foreach($record['positions'] as $position)

                        <td style="text-align: center; border: 1px solid black;"
                        >{{$position['warehouse']['code']}}</td>
                        <td style="text-align: center; border: 1px solid black;"
                        >{{$position['code']}}</td>

                        @foreach($record['details'] as $detail)
                            @if($detail['position_id'] == $position['id'])

                                <td style="text-align: center; border: 1px solid black;">{{$detail['lot']['lot_number']}}</td>
                                <td style="text-align: center; border: 1px solid black;">{{$detail['qty']}}</td>

                            @endif
                        @endforeach

                    @endforeach
                </tr>
            @else
                <tr>
                    <td style="text-align: center; border: 1px solid black;"
                        rowspan="{{$record['rowspan']}}">{{$index + 1 }}</td>
                    <td style="text-align: center; border: 1px solid black;"
                        rowspan="{{$record['rowspan']}}">{{ $record['product_name']}}</td>
                    <td style="text-align: center; border: 1px solid black;"
                        rowspan="{{$record['rowspan']}}">{{ $record['product_model']}}</td>
                    <td style="text-align: center; border: 1px solid black;"
                        rowspan="{{$record['rowspan']}}">{{ $record['product_code']}}</td>
                    <td style="text-align: center; border: 1px solid black;"
                        rowspan="{{$record['rowspan']}}">{{ $record['product_unit']}}</td>
                    @foreach($record['positions'] as $position)

                        <td style="text-align: center; border: 1px solid black;" rowspan="{{$record['rowspan']}}"
                        >{{$position['warehouse']['code']}}</td>
                        <td style="text-align: center; border: 1px solid black;" rowspan="{{$record['rowspan']}}"
                        >{{$position['code']}}</td>
                        <?php
                        $detailShift = array_shift($record['details']);
                        ?>
                        <td style="text-align: center; border: 1px solid black;">{{$detailShift['lot']['lot_number']}}</td>
                        <td style="text-align: center; border: 1px solid black;">{{$detailShift['qty']}}</td>
                </tr>
                @foreach($record['details'] as $detail)
                    @if($detail['position_id'] == $position['id'])
                        <tr>
                            <td style="text-align: center; border: 1px solid black;">{{$detail['lot']['lot_number']}}</td>
                            <td style="text-align: center; border: 1px solid black;">{{$detail['qty']}}</td>
                        </tr>
                    @endif
                @endforeach
                @endforeach

            @endif
        @else
            <tr>
                <td style="text-align: center; border: 1px solid black;"
                    rowspan="{{$record['rowspan']}}">{{$index + 1 }}</td>
                <td style="text-align: center; border: 1px solid black;"
                    rowspan="{{$record['rowspan']}}">{{ $record['product_name']}}</td>
                <td style="text-align: center; border: 1px solid black;"
                    rowspan="{{$record['rowspan']}}">{{ $record['product_model']}}</td>
                <td style="text-align: center; border: 1px solid black;"
                    rowspan="{{$record['rowspan']}}">{{ $record['product_code']}}</td>
                <td style="text-align: center; border: 1px solid black;"
                    rowspan="{{$record['rowspan']}}">{{ $record['product_unit']}}</td>

                <?php
                $positionShift = array_shift($record['positions']);
                ?>
                <td style="text-align: center; border: 1px solid black;"
                    rowspan="{{$positionShift['rowspan']}}">{{$positionShift['warehouse']['code']}}</td>
                <td style="text-align: center; border: 1px solid black;"
                    rowspan="{{$positionShift['rowspan']}}">{{$positionShift['code']}}</td>

                <?php
                $detailShift = array_shift($record['details']);
                ?>
                <td style="text-align: center; border: 1px solid black;">{{$detailShift['lot']['lot_number']}}</td>
                <td style="text-align: center; border: 1px solid black;">{{$detailShift['qty']}}</td>

            </tr>

            @foreach($record['details'] as $detail)
                @if($detail['position_id'] == $positionShift['id'])
                    <tr>
                        <td style="text-align: center; border: 1px solid black;">{{$detail['lot']['lot_number']}}</td>
                        <td style="text-align: center; border: 1px solid black;">{{$detail['qty']}}</td>
                    </tr>
                @endif
            @endforeach


            @foreach($record['positions'] as $position)
                <tr>
                    <td style="text-align: center; border: 1px solid black;"
                        rowspan="{{$position['rowspan']}}">{{$position['warehouse']['code']}}</td>
                    <td style="text-align: center; border: 1px solid black;"
                        rowspan="{{$position['rowspan']}}">{{$position['code']}}</td>

                    <?php
                    $array = [];
                    foreach ($record['details'] as $detail) {
                        if ($detail['position_id'] == $position['id']) {
                            $array[] = $detail;
                        }
                    }
                    $detailShift = array_shift($array);
                    ?>
                    <td style="text-align: center; border: 1px solid black;">{{$detailShift['lot']['lot_number']}}</td>
                    <td style="text-align: center; border: 1px solid black;">{{$detailShift['qty']}}</td>
                </tr>

                @foreach($array as $detail)
                    @if($detail['position_id'] == $position['id'])
                        <tr>
                            <td style="text-align: center; border: 1px solid black;">{{$detail['lot']['lot_number']}}</td>
                            <td style="text-align: center; border: 1px solid black;">{{$detail['qty']}}</td>
                        </tr>
                    @endif
                @endforeach

            @endforeach
        @endif

    @endforeach
    </tbody>

</table>
</body>
</html>
