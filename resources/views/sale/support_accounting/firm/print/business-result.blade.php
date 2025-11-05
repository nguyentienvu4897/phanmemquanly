
    <tr class="font-weight-bold">

        <td style="text-align:right; width: 60px"><strong>{{convertToRoman($index)}}</strong></td>
        <td colspan="2"><strong>HẠCH TOÁN GIÁ THÀNH</strong></td>
        <td style="text-align: right; font-weight: bold">{{formatCurrency($accounting['cost_price'] + $accounting['total_contract_execution_costs'])}}</td>

    </tr>

    <tr class="font-weight-bold">
        <td style="text-align: right">1</td>
        <td class="font-weight-bold">Giá vốn trước thuế</td>
        <td style="text-align: right"></td>
        <td style="text-align: right">
           {{formatCurrency($accounting['cost_price'])}}
        </td>
    </tr>
    <tr>
        <td style="text-align: right">2</td>
        <td>Thuế VAT (trên giá vốn)</td>
        <td style="text-align: right"></td>
        <td style="text-align: right">
            {{formatCurrency($accounting['cost_price_vat'])}}
        </td>
    </tr>
    <tr>
        <td style="text-align: right">3</td>
        <td>Giá vốn sau thuế</td>
        <td style="text-align: right"></td>
        <td style="text-align: right">
            {{formatCurrency($accounting['cost_price_after_vat'])}}
        </td>
    </tr>

    <!-- Doanh số vượt trội -->
    <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#execution_costs">
        <td style="text-align: right">4</td>
        <td>Chi phí thực hiện HĐ dự kiến <i class="fa fa-angle-double-down cursor-pointer"></i></td>
        <td style="text-align: right"></td>
        <td style="text-align: right">
            {{formatCurrency($accounting['total_contract_execution_costs'])}}
        </td>
    </tr>

    @if(!$print_short)
        <tr>
            <td style="text-align:right;">4.1</td>
            <td style="">- Thưởng năng suất</td>
            <td style="text-align:right;"></td>
            <td style="text-align:right;"> {{formatCurrency($accounting['employee_commission'])}}</td>
        </tr>

        <tr>
            <td style="text-align:right;">4.2</td>
            <td style="">- Chi phí vận chuyển</td>
            <td style="text-align:right;"></td>
            <td style="text-align:right;"> {{formatCurrency($accounting['contract_execution_costs']['delivery_cost'])}}</td>
        </tr>

        <tr>
            <td style="text-align:right;">4.3</td>
            <td style="">- Chi phí bốc xếp, cầu, hạ hàng</td>
            <td style="text-align:right;"></td>
            <td style="text-align:right;"> {{formatCurrency($accounting['contract_execution_costs']['loading_cost'])}}</td>
        </tr>

        <tr>
            <td style="text-align:right;">4.4</td>
            <td style="">- Chi phí lắp đặt</td>
            <td style="text-align:right;"></td>
            <td style="text-align:right;"> {{formatCurrency($accounting['contract_execution_costs']['install_cost'])}}</td>
        </tr>

        <tr>
            <td style="text-align:right;">4.5</td>
            <td style="">- Chi phí chuyển giao</td>
            <td style="text-align:right;"></td>
            <td style="text-align:right;"> {{formatCurrency($accounting['contract_execution_costs']['transfer_cost'])}}</td>
        </tr>

        <tr>
            <td style="text-align:right;">4.6</td>
            <td style="">- Chi phí ngân hàng (Bảo lãnh, dự thầu, chuyển tiền,...)</td>
            <td style="text-align:right;"></td>
            <td style="text-align:right;"> {{formatCurrency($accounting['contract_execution_costs']['money_transfer_cost'])}}</td>
        </tr>

        <tr>
            <td style="text-align:right;">4.7</td>
            <td style="">- Lãi vay</td>
            <td style="text-align:right;"></td>
            <td style="text-align:right;"> {{formatCurrency($accounting['contract_execution_costs']['stock_interest_cost'])}}</td>
        </tr>

        <tr>
            <td style="text-align:right;">4.8</td>
            <td style="">- Tiếp khách, xăng xe theo quy chế từng phòng</td>
            <td style="text-align:right;"></td>
            <td style="text-align:right;"> {{formatCurrency($accounting['contract_execution_costs']['receiving_guests'])}}</td>
        </tr>

        <tr>
            <td style="text-align:right;">4.9</td>
            <td style="">- Chi phí khác (Thẩm định giá, nghiệm thu, chi phí phát sinh thêm ...)</td>
            <td style="text-align:right;"></td>
            <td style="text-align:right;"> {{formatCurrency($accounting['contract_execution_costs']['other_cost'])}}</td>
        </tr>
    @endif



    <tr class="font-weight-bold">
        <td style="text-align: right; font-weight: bold">{{convertToRoman($index + 1)}}</td>
        <td colspan="3" style="font-weight: bold">DỰ KIẾN KẾT QUẢ KINH DOANH</td>
    </tr>

    <tr>
        <td style="text-align: right">1</td>
        <td>Tổng hợp đồng thu về (=I.18)</td>
        <td style="text-align: right"></td>
        <td style="text-align: right"> {{formatCurrency($accounting['total_contract_received'])}}</td>
    </tr>

    <tr>
        <td style="text-align: right">2</td>
        <td>Giá vốn (=II.1)</td>
        <td style="text-align: right"></td>
        <td style="text-align: right">{{formatCurrency($accounting['cost_price'])}}</td>
    </tr>

    <tr>
        <td style="text-align: right">3</td>
        <td>Chi phí thực hiện HĐ (=II.4)</td>
        <td style="text-align: right"></td>
        <td style="text-align: right">{{formatCurrency($accounting['total_contract_execution_costs'])}}</td>
    </tr>

    <tr>
        <td style="text-align: right">4</td>
        <td>Lợi nhuận gộp XĐKQKD  (=I7.1+I7.2+I7.3 - II)</td>
        <td style="text-align: right"></td>
        <?php
        $gross_profit = $accounting['before_vat']['product'] + $accounting['before_vat']['repair_service']
            + $accounting['before_vat']['other_cost'] - $accounting['cost_price'] - $accounting['total_contract_execution_costs'];
        ?>
        <td style="text-align: right">{{formatCurrency($gross_profit)}}</td>
    </tr>

    <tr class="font-weight-bold">
        <td style="text-align: right">5</td>
        <td>Thuế TNCN tạm tính Dự kiến  (=4*%)</td>
        <?php
            $contract_tndn = $gross_profit * $accounting['tndn_percent'] / 100;
        ?>
        <td style="text-align: right">{{number_format($accounting['tndn_percent'])}}%</td>
        <td style="text-align: right">{{formatCurrency($contract_tndn)}}</td>

    </tr>

    <tr>
        <td style="text-align: right">6</td>
        <td>Lãi sau thuế XĐKQKD  (=4-5)</td>
        <td class="text-right w-50"></td>
        <?php
        $gross_profit_final = $gross_profit - $contract_tndn;
        ?>

        <td style="text-align: right">{{number_format($gross_profit_final)}}</td>
    </tr>

    <tr>
        <td style="text-align: right">7</td>
        <td>Hiệu quả thực hiện hợp đồng (%)  (= III.6/I.11)</td>
        <?php
        $effective_performance_of_contract = $accounting['net_price']['total'] ? $gross_profit_final / $accounting['net_price']['total'] * 100 : 0;
        ?>

        <td style="text-align: right">{{number_format($effective_performance_of_contract)}}%</td>
        <td style="text-align: right"></td>
    </tr>



