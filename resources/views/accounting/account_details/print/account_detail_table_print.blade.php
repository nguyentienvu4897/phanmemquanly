<table style="width:100%; font-size: 12px;">
    <thead>

    @if($data['currency_id'] == 1)
        <tr>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 250px" rowspan="2">Đơn hàng/Hợp đồng</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">Ngày hạch toán</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">Số chứng từ</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">NVKD</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 160px" rowspan="2">Phòng ban</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">Ghi chú</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">Phát sinh nợ</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">Phát sinh có</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 275px" colspan="2">Tài khoản đối ứng
            </td>
        </tr>
        <tr>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 110px;border: 1px solid black;"><b>Tài khoản</b></td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 200px;border: 1px solid black;"><b>Tên tài khoản</b></td>
        </tr>
    @else
        <tr>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black;  width: 250px" rowspan="2">Đơn hàng/Hợp đồng</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">Ngày hạch toán</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">Số chứng từ</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px " rowspan="2">Nhân viên</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">Phòng ban</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">Ghi chú</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">Loại tiền</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" colspan="2">Số phát sinh ngoại tệ</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="2">Tỷ giá</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 125px" colspan="2">Số phát sinh VNĐ</td>
            <td style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 275px" colspan="2">Tài khoản đối ứng</td>
        </tr>
        <tr>
            <td style="vertical-align: center; word-wrap: break-word; width: 90px; text-align: center">Nợ</td>
            <td style="vertical-align: center; word-wrap: break-word; width: 90px; text-align: center">Có</td>

            <td style="vertical-align: center; word-wrap: break-word; width: 90px; text-align: center">Nợ</td>
            <td style="vertical-align: center; word-wrap: break-word; width: 90px; text-align: center">Có</td>

            <td style="vertical-align: center; word-wrap: break-word; width:110px; text-align: center"><b>Tài khoản</b></td>
            <td style="vertical-align: center; word-wrap: break-word; width:200px; text-align: center"><b>Tên tài khoản</b></td>

        </tr>
    @endif
    </thead>
    <tbody>
    @if($data['currency_id'] == 1)
        @foreach($data['collections'] as $index => $record)
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;">{{$record->contractable ? $record->contractable->code : ''}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ date('d-m-Y H:m:i', strtotime($record->invoiceable_date_accounting))}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ $record->invoiceable->code}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ $record->contractable ? $record->contractable->employee_create->info->fullname : ''}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ $record->contractable ? $record->contractable->employee_create->info->department->name : ''}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ $record->invoiceable ? $record->invoiceable->note : ''}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">{{ $record->type == 1 ? (formatCurrency($record->money_value_exchange))  : '_' }}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">{{ $record->type == 2 ? (formatCurrency($record->money_value_exchange)) : '_' }}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{$record->refs->implode('identify_number', ', ')}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{$record->refs->implode('name', ', ')}}</td>
            </tr>
        @endforeach
    @else
        @foreach($data['collections']  as $index => $record)
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;">{{$record->contractable ? $record->contractable->code : '' }}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ date('d-m-Y H:m:i', strtotime($record->invoiceable_date_accounting))}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ $record->invoiceable->code}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ $record->contractable ? $record->contractable->employee_create->info->fullname : ''}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ $record->contractable ? $record->contractable->employee_create->info->department->name : ''}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ $record->invoiceable ? $record->invoiceable->note : ''}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{$record->currency->name}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">{{ ($record->type == 1 && $record->currency_id != 1) ? ($record->money_value) : '-'}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">{{($record->type == 2 && $record->currency_id != 1) ? ($record->money_value) : '-'}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{($record->exchange_rate)}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"> {{ $record->type == 1 ? (formatCurrency($record->money_value_exchange)) : '-' }}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">{{ $record->type == 2 ? (formatCurrency($record->money_value_exchange)) : '-' }}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{$record->refs->implode('identify_number', ', ')}}</td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{$record->refs->implode('name', ', ')}}</td>
            </tr>

        @endforeach
    @endif

    <tr>
        <td colspan="6" style="text-align: right; border: 1px solid black;"><b>Công nợ đầu kì</b></td>
        @if($data['currency_id'] != 1)
            <td style="border: 1px solid black;" colspan="4"></td>
        @endif
        <td style="border: 1px solid black; text-align: right">
            <b>{{$data['dept_begin'] > 0 ? (formatCurrency(abs($data['dept_begin']))) : '-'}}</b></td>
        <td style="border: 1px solid black; text-align: right" colspan="1">
            <b>{{$data['dept_begin'] < 0 ? (formatCurrency(abs($data['dept_begin']))) : '-'}}</b></td>
    </tr>


    @if($data['currency_id'] == 1)
        <tr>
            <td colspan="6" style="text-align: right; border: 1px solid black;">
                <b>Tổng phát sinh nợ</b>
            </td>

            <td style="border: 1px solid black; text-align: right"><b>{{$data['total_dept_amount'] ? (formatCurrency($data['total_dept_amount'])) : '-'}}</b></td>
            <td style="border: 1px solid black;" colspan="1">-</td>
        </tr>

        <tr>
            <td colspan="6" style="text-align: right; border: 1px solid black">
                <b>Tổng phát sinh có</b>
            </td>
            <td style="border: 1px solid black;">-</td>
            <td style="border: 1px solid black; text-align: right" colspan="1"><b>{{$data['total_has_amount'] ? (formatCurrency($data['total_has_amount'])) : '-'}}</b></td>
        </tr>
    @endif

    @if($data['currency_id'] != 1)
        @foreach($data['total_deft'] as $d)
            <tr>
                <td colspan="6" style="text-align: right; border: 1px solid black;">
                    <b>Tổng phát sinh nợ</b>
                </td>
                @if($data['currency_id'] != 1)
                    <td style="border: 1px solid black;">{{$d['currency_name']}}</td>
                    <td style="border: 1px solid black; text-align: right"><b>{{($d['total_money'] && $d['currency_id'] != 1 ) ? formatCurrency($d['total_money']) : '-'}}</b></td>
                    <td style="border: 1px solid black;"></td>
                    <td style="border: 1px solid black;"></td>
                @endif
                <td style="border: 1px solid black; text-align: right"><b>{{($d['total_money_exchange']) ? formatCurrency($d['total_money_exchange']) : '-'}}</b></td>
                <td style="border: 1px solid black;" colspan="1"></td>
            </tr>
        @endforeach

        @foreach($data['total_has'] as $d)
            <tr>
                <td colspan="6" style="text-align: right; border: 1px solid black">
                    <b>Tổng phát sinh có</b>
                </td>
                @if($data['currency_id'] != 1)
                    <td style="border: 1px solid black;">{{$d['currency_name']}}</td>
                    <td style="border: 1px solid black;"></td>
                    <td style="border: 1px solid black; text-align: right"><b>{{($d['total_money'] && $d['currency_id'] != 1 ) ? formatCurrency($d['total_money']) : '-'}}</b></td>
                    <td style="border: 1px solid black;"></td>
                @endif
                <td style="border: 1px solid black;"></td>
                <td style="border: 1px solid black; text-align: right" colspan="1"><b>{{formatCurrency($d['total_money_exchange'])}}</b></td>
            </tr>
        @endforeach
    @endif

    <tr>
        <td colspan="6" style="text-align: right; border: 1px solid black"><b>Công nợ cuối kì</b></td>
        @if($data['currency_id'] != 1)
            <td colspan="4" style="border: 1px solid black;"></td>
        @endif
        @php
            $dept_finish = $data['dept_begin'] + $data['total_deft']->sum('total_money_exchange') - $data['total_has']->sum('total_money_exchange');
        @endphp
        <td style="border: 1px solid black; text-align: right"><b>{{$dept_finish > 0 ? (formatCurrency(abs($dept_finish))) : '-'}}</b></td>
        <td style="border: 1px solid black; text-align: right" colspan="1"><b>{{$dept_finish < 0 ? (formatCurrency(abs($dept_finish))) : '-'}}</b></td>
    </tr>

    </tbody>
</table>
