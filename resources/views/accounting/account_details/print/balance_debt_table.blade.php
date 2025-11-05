<table style="width:100%">
    <thead>

    @if($request->currency == 1)
        <tr>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px" rowspan="2">STT</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 200px" rowspan="2">Mã khách hàng</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 400px" rowspan="2">Tên khách hàng</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px" colspan="2">Số dư đầu kỳ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px" colspan="2">Phát sinh trong kỳ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px" colspan="2">Số dư cuối kỳ</td>
        </tr>
        <tr>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px">Nợ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px">Có</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px">Nợ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px">Có</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px">Nợ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px">Có</td>
        </tr>
    @else
        <tr>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px" rowspan="3">STT</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 200px" rowspan="3">Mã khách hàng</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 400px" rowspan="3">Tên khách hàng</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px" rowspan="3">Loại tiền</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px" colspan="6">Nguyên tệ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 125px" colspan="6">VNĐ</td>
        </tr>
        <tr>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px" colspan="2">Số dư đầu kỳ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px" colspan="2">Phát sinh trong kỳ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px" colspan="2 ">Số dư cuối kỳ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px" colspan="2">Số dư đầu kỳ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px" colspan="2">Phát sinh trong kỳ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px" colspan="2 ">Số dư cuối kỳ</td>
        </tr>
        <tr>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Nợ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Có</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Nợ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Có</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Nợ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Có</td>

            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Nợ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Có</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Nợ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Có</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Nợ</td>
            <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 100px">Có</td>
        </tr>

    @endif

    </thead>
    <tbody>

    @if($request->currency == 1)

        @foreach($data['data']['data'] as $index => $item)
            <tr>
                <td style="text-align: center; word-break: inherit; ;">{{ ($index + 1) }}</td>
                <td style="text-align: left; word-break: inherit; ;">{{$item->customer->code ?? '' }}</td>
                <td style="text-align: left; word-break: inherit; ;">{{$item->customer->fullname ?? '' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin_exchange > 0 ? ($item->remain_debt_begin_exchange) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin_exchange < 0  ? abs($item->remain_debt_begin_exchange) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->debt_in_exchange != 0 ? ($item->debt_in_exchange) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->has_in_exchange != 0 ? abs($item->has_in_exchange) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_exchange > 0 ? ($item->remain_debt_exchange) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_exchange < 0 ? abs($item->remain_debt_exchange) : '-' }}</td>
            </tr>
        @endforeach
        <tr>
            <td></td>
            <td></td>
            <td style="text-align: center; word-break: inherit; ;font-weight: bold">Tổng cộng</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtBeginExchange_a'] != 0 ? abs($data['data']['sumHasDebt']['sumDebtBeginExchange_a']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtBeginExchange_b'] != 0 ? abs($data['data']['sumHasDebt']['sumDebtBeginExchange_b']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtInExchange'] != 0 ? abs($data['data']['sumHasDebt']['sumDebtInExchange']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumHasInExchange'] != 0 ? abs($data['data']['sumHasDebt']['sumHasInExchange']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtExchange_a'] != 0 ? abs($data['data']['sumHasDebt']['sumDebtExchange_a']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtExchange_b'] != 0 ? abs($data['data']['sumHasDebt']['sumDebtExchange_b']) : '-'}}</td>
        </tr>
    @else
        @foreach($data['data']['data'] as $index => $item)
            <tr>
                <td style="text-align: center; word-break: inherit; ;">{{ ($index + 1) }}</td>
                <td style="text-align: left; word-break: inherit; ;">{{$item->customer->code ?? '' }}</td>
                <td style="text-align: left; word-break: inherit; ;">{{$item->customer->fullname ?? '' }}</td>
                <td style="text-align: center; word-break: inherit; ;">{{$item->currency->name}}</td>

                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin > 0 ? ($item->remain_debt_begin) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin < 0  ? abs($item->remain_debt_begin) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_in > 0 ? ($item->remain_debt_in) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_in < 0 ? abs($item->remain_debt_in) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt > 0 ? ($item->remain_debt) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt < 0 ? abs($item->remain_debt) : '-' }}</td>

                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin_exchange > 0 ? ($item->remain_debt_begin_exchange) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin_exchange < 0  ? abs($item->remain_debt_begin_exchange) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->debt_in_exchange != 0 ? ($item->debt_in_exchange) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->has_in_exchange != 0 ? abs($item->has_in_exchange) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_exchange > 0 ? ($item->remain_debt_exchange) : '-' }}</td>
                <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_exchange < 0 ? abs($item->remain_debt_exchange) : '-' }}</td>
            </tr>

        @endforeach
        <tr>
            <td></td>
            <td></td>
            <td style="text-align: center; word-break: inherit; ; font-weight: bold">Tổng cộng</td>
            <td></td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtBegin'] > 0 ? ($data['data']['sumHasDebt']['sumDebtBegin']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtBegin'] < 0 ? abs($data['data']['sumHasDebt']['sumDebtBegin']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtIn'] > 0 ? ($data['data']['sumHasDebt']['sumDebtIn']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtIn'] < 0 ? abs($data['data']['sumHasDebt']['sumDebtIn']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebt'] > 0 ? ($data['data']['sumHasDebt']['sumDebt']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebt'] < 0 ? abs($data['data']['sumHasDebt']['sumDebt']) : '-'}}</td>

            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtBeginExchange_a'] != 0 ? abs($data['data']['sumHasDebt']['sumDebtBeginExchange_a']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtBeginExchange_b'] != 0 ? abs($data['data']['sumHasDebt']['sumDebtBeginExchange_b']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtInExchange'] != 0 ? abs($data['data']['sumHasDebt']['sumDebtInExchange']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumHasInExchange'] != 0 ? abs($data['data']['sumHasDebt']['sumHasInExchange']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtExchange_a'] != 0 ? abs($data['data']['sumHasDebt']['sumDebtExchange_a']) : '-'}}</td>
            <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['data']['sumHasDebt']['sumDebtExchange_b'] != 0 ? abs($data['data']['sumHasDebt']['sumDebtExchange_b']) : '-'}}</td>
        </tr>
    @endif

    </tbody>
</table>
