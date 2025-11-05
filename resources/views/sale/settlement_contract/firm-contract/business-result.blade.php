<table class="table table-bordered no-more-tables table-head-border">
    <thead>
    <tr>
        <th class="w-10"></th>
        <th>DỰ KIẾN KẾT QUẢ KINH DOANH</th>
        <th class="w-125" colspan="2">DỰ TOÁN</th>
        <th class="w-125">PHỤ LỤC GIẢM</th>
        <th class="w-125">XUẤT HÀNG</th>
        <th class="w-125" colspan="2">QUYẾT TOÁN</th>
        <th class="w-125">CHÊNH LỆCH</th>
    </tr>
    <tr>
        <th></th>
        <th style="min-width: 150px"></th>
        <th class="text-center w-80">%</th>
        <th class="text-center w-125">Số tiền</th>
        <th class="text-center w-125">Số tiền</th>
        <th class="text-center w-125">Số tiền</th>
        <th class="text-center w-80">%</th>
        <th class="text-center w-125">Số tiền</th>
        <th class="text-center w-125"></th>
    </tr>
    </thead>
    <tbody>
    <tr class="font-weight-bold">
        <td class="text-center">II</td>
        <td>HẠCH TOÁN GIÁ THÀNH (=II.1+II.4)</td>
        <td></td>
        <td class="text-right w-125"><% {{ $support_accounting }}.total_contract_execution_costs_and_cost_price | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.total_contract_execution_costs_and_cost_price | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.total_contract_execution_costs_and_cost_price | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.total_contract_execution_costs_and_cost_price | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.total_contract_execution_costs_and_cost_price | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">1</td>
        <td class="font-weight-bold">Giá vốn trước thuế</td>
        <td class="text-right w-125"></td>
        <td class="text-right w-125"><% {{ $support_accounting }}.cost_price | number:0%></td>
        <td class="text-right w-125"><% {{ $annex }}.cost_price | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.cost_price | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.cost_price | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.cost_price | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">2</td>
        <td>Thuế VAT (trên giá vốn)</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $support_accounting }}.cost_price_vat | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.cost_price_vat | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.cost_price_vat | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.cost_price_vat | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.cost_price_vat | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">3</td>
        <td>Giá vốn sau thuế</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $support_accounting }}.cost_price_after_vat | number:0  %></td>
        <td class="text-right w-125"><% {{ $annex }}.cost_price_after_vat | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.cost_price_after_vat | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.cost_price_after_vat | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.cost_price_after_vat | number:0 %></td>
    </tr>

    <!-- Doanh số vượt trội -->
    <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#execution_costs">
        <td class="text-center w-10">4</td>
        <td>Chi phí thực hiện HĐ dự kiến <i class="fa fa-angle-double-down cursor-pointer"></i></td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $support_accounting }}.total_contract_execution_costs | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.total_contract_execution_costs | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.total_contract_execution_costs | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.total_contract_execution_costs | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.total_contract_execution_costs | number:0 %></td>
    </tr>
    <tr>
        <td colspan="9" class="p-0">
            <div class="collapse" id="execution_costs">
                <table class="table no-more-tables table-head-border mb-0">
                    <tbody>
                    <tr>
                        <td class="text-center w-10">4.1</td>
                        <td>Thưởng năng suất</td>
                        <td class="text-right w-125"></td>
                        <td class="text-right w-125"><% {{ $support_accounting }}.employee_commission | number:0 %></td>
                        <td class="text-right w-125"><% {{ $annex }}.employee_commission | number:0 %></td>
                        <td class="text-right w-125"><% {{ $export }}.employee_commission | number:0 %></td>
                        <td class="text-right w-80"></td>
                        <td class="text-right w-125"><% {{ $settlement }}.employee_commission | number:0 %></td>
                        <td class="text-right w-125"><% {{ $diff }}.employee_commission | number:0 %></td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.2</td>
                        <td>Chi phí vận chuyển</td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.3</td>
                        <td>Chi phí bốc xếp, cầu, hạ hàng </td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.4</td>
                        <td>Chi phí lắp đặt, chuyển giao</td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.5</td>
                        <td>Chi phí quản lý</td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.6</td>
                        <td>Chi phí ngân hàng (Bảo lãnh, dự thầu, chuyển tiền,...)</td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.7</td>
                        <td>Lãi vay (Tồn kho, công nợ chưa thu hồi,….)</td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.8</td>
                        <td>Tiếp khách, xăng xe theo quy chế từng phòng</td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.9</td>
                        <td>Chi phí khác (Thẩm định giá, nghiệm thu, chi phí phát sinh thêm, vật tư phụ….)</td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center">III</td>
        <td colspan="3">DỰ KIẾN KẾT QUẢ KINH DOANH</td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">1</td>
        <td>Tổng hợp đồng thu về (=I.17)</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $support_accounting }}.total_contract_received | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.total_contract_received | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.total_contract_received | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.total_contract_received | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.total_contract_received | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">2</td>
        <td>Giá vốn (=II.1)</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $support_accounting }}.cost_price | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.cost_price | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.cost_price | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.cost_price | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.cost_price | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">3</td>
        <td>Chi phí thực hiện HĐ (=II.4)</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $support_accounting }}.total_contract_execution_costs | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.total_contract_execution_costs | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.total_contract_execution_costs | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.total_contract_execution_costs | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.total_contract_execution_costs | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">4</td>
        <td>Lợi nhuận gộp XĐKQKD  (=I7.1+I7.2+I7.3 - II - I.14.1 - I.15 -I.16)</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $support_accounting }}.gross_profit | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.gross_profit | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.gross_profit | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.gross_profit | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.gross_profit | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">5</td>
        <td>Thuế TNDN Dự kiến  (=4*%)</td>
        <td class="text-right"><% {{ $support_accounting }}.tndn_percent_config | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.contract_tndn | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.contract_tndn | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.contract_tndn | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.contract_tndn | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.contract_tndn | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">6</td>
        <td>Lãi sau thuế XĐKQKD  (=4-5)</td>
        <td class="text-right w-50"></td>
        <td class="text-right"><% {{ $support_accounting }}.gross_profit_final | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.gross_profit_final | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.gross_profit_final | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.gross_profit_final | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.gross_profit_final | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">7</td>
        <td>Hiệu quả thực hiện hợp đồng (%)  (= III.6/I.11)</td>
        <td class="text-right w-50"><% {{ $support_accounting }}.actual_effective_performance_of_contract | my_number %>%</td>
        <td class="text-right" colspan="3"></td>
        <td class="text-right w-50"><% {{ $settlement }}.actual_effective_performance_of_contract | my_number %>%</td>
    </tr>
    </tbody>
</table>

