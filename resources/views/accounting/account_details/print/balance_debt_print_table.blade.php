<style>
    table
    {
        /*table-layout:fixed;*/
        width:100%
    }
     tr td, th {
        word-break: break-word;
    }
</style>
<div style="">
    <table style="width:100%;">
        <thead>
        @if($request->currency == 1)
            <tr>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" rowspan="2">STT</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" rowspan="2">Mã khách hàng</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" rowspan="2">Tên khách hàng</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" colspan="2">Số dư đầu kỳ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" colspan="2">Phát sinh trong kỳ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" colspan="2">Số dư cuối kỳ</td>
            </tr>
            <tr>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Nợ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Có</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Nợ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Có</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Nợ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Có</td>
            </tr>
        @else
            <tr>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" rowspan="3">STT</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" rowspan="3">Mã khách hàng</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" rowspan="3">Tên khách hàng</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" rowspan="3">Loại tiền</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" colspan="6">Nguyên tệ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" colspan="6">VNĐ</td>
            </tr>
            <tr>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" colspan="2">Số dư đầu kỳ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" colspan="2">Phát sinh trong kỳ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" colspan="2 ">Số dư cuối kỳ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" colspan="2">Số dư đầu kỳ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" colspan="2">Phát sinh trong kỳ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;" colspan="2 ">Số dư cuối kỳ</td>
            </tr>
            <tr>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Nợ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Có</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Nợ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Có</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Nợ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Có</td>

                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Nợ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Có</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Nợ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Có</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Nợ</td>
                <td style="text-align: center; word-break: inherit; font-weight: bold; ;">Có</td>
            </tr>

        @endif

        </thead>
        <tbody>

        @if($request->currency == 1)

            @foreach($data['data'] as $index => $item)
                <tr>
                    <td style="text-align: center; word-break: inherit; ;">{{ ($index + 1) }}</td>
                    <td style="text-align: left; word-break: inherit; ;">{{$item->customer->code ?? '' }}</td>
                    <td style="text-align: left; word-break: inherit; ;">{{$item->customer->fullname ?? '' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin_exchange > 0 ? number_format($item->remain_debt_begin_exchange) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin_exchange < 0  ? number_format(abs($item->remain_debt_begin_exchange)) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->debt_in_exchange != 0 ? number_format($item->debt_in_exchange) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->has_in_exchange != 0 ? number_format($item->has_in_exchange) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_exchange > 0 ? number_format($item->remain_debt_exchange) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_exchange < 0 ? number_format(abs($item->remain_debt_exchange)) : '-' }}</td>
                </tr>
            @endforeach
            <tr>
                <td></td>
                <td></td>
                <td style="text-align: center; word-break: inherit; ;font-weight: bold">Tổng cộng</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtBeginExchange_a'] != 0 ? number_format(abs($data['sumHasDebt']['sumDebtBeginExchange_a'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtBeginExchange_b'] != 0 ? number_format(abs($data['sumHasDebt']['sumDebtBeginExchange_b'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtInExchange'] != 0 ? number_format(abs($data['sumHasDebt']['sumDebtInExchange'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumHasInExchange'] != 0 ? number_format(abs($data['sumHasDebt']['sumHasInExchange'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtExchange_a'] != 0 ? number_format(abs($data['sumHasDebt']['sumDebtExchange_a'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtExchange_b'] != 0 ? number_format(abs($data['sumHasDebt']['sumDebtExchange_b'])) : '-'}}</td>
            </tr>



        @else
            @foreach($data['data'] as $index => $item)
                <tr>
                    <td style="text-align: center; word-break: inherit; ;">{{ ($index + 1) }}</td>
                    <td style="text-align: left; word-break: inherit; ;">{{$item->customer->code ?? '' }}</td>
                    <td style="text-align: left; word-break: inherit; ;">{{$item->customer->fullname ?? '' }}</td>
                    <td style="text-align: center; word-break: inherit; ;">{{$item->currency->name}}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin > 0 ? number_format($item->remain_debt_begin) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin < 0  ? number_format(abs($item->remain_debt_begin)) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_in > 0 ? number_format($item->remain_debt_in) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_in < 0 ? number_format(abs($item->remain_debt_in)) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt > 0 ? number_format($item->remain_debt) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt < 0 ? number_format(abs($item->remain_debt)) : '-' }}</td>

                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin_exchange > 0 ? number_format($item->remain_debt_begin_exchange) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_begin_exchange < 0  ? number_format(abs($item->remain_debt_begin_exchange)) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->debt_in_exchange != 0 ? number_format($item->debt_in_exchange) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->has_in_exchange != 0 ? number_format(abs($item->has_in_exchange)) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_exchange > 0 ? number_format($item->remain_debt_exchange) : '-' }}</td>
                    <td style="text-align: right; word-break: inherit ;">{{ $item->remain_debt_exchange < 0 ? number_format(abs($item->remain_debt_exchange)) : '-' }}</td>
                </tr>

            @endforeach
            <tr>
                <td></td>
                <td></td>
                <td style="text-align: center; word-break: inherit; ; font-weight: bold">Tổng cộng</td>
                <td></td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtBegin'] > 0 ? number_format($data['sumHasDebt']['sumDebtBegin']) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtBegin'] < 0 ? number_format(abs($data['sumHasDebt']['sumDebtBegin'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtIn'] > 0 ? number_format($data['sumHasDebt']['sumDebtIn']) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtIn'] < 0 ? number_format(abs($data['sumHasDebt']['sumDebtIn'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebt'] > 0 ? number_format($data['sumHasDebt']['sumDebt']) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebt'] < 0 ? number_format(abs($data['sumHasDebt']['sumDebt'])) : '-'}}</td>

                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtBeginExchange_a'] != 0 ? number_format(abs($data['sumHasDebt']['sumDebtBeginExchange_a'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtBeginExchange_b'] != 0 ? number_format(abs($data['sumHasDebt']['sumDebtBeginExchange_b'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtInExchange'] != 0 ? number_format(abs($data['sumHasDebt']['sumDebtInExchange'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumHasInExchange'] != 0 ? number_format(abs($data['sumHasDebt']['sumHasInExchange'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtExchange_a'] != 0 ? number_format(abs($data['sumHasDebt']['sumDebtExchange_a'])) : '-'}}</td>
                <td style="text-align: right; word-break: inherit ;font-weight: bold">{{$data['sumHasDebt']['sumDebtExchange_b'] != 0 ? number_format(abs($data['sumHasDebt']['sumDebtExchange_b'])) : '-'}}</td>
            </tr>
        @endif

        </tbody>
    </table>
</div>

