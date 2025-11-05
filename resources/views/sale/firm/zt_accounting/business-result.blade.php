<table class="table table-bordered no-more-tables table-head-border">
    <tbody>
    <tr class="font-weight-bold">
        <td class="text-center">II</td>
        <td>HẠCH TOÁN GIÁ THÀNH (=II.1+II.4)</td>
        <td></td>
        <td class="text-right"><% (form.cost_price + form.total_contract_execution_costs) | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">1</td>
        <td class="font-weight-bold">Giá vốn trước thuế</td>
        <td class="text-right"></td>
        <td class="text-right">
            <% form.cost_price | number:0%>
        </td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">2</td>
        <td>Thuế VAT (trên giá vốn)</td>
        <td class="text-right"></td>
        <td class="text-right">
            <% form.cost_price_vat | number:0 %>
        </td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">3</td>
        <td>Giá vốn sau thuế</td>
        <td class="text-right"></td>
        <td class="text-right">
            <% form.cost_price_after_vat | number:0  %>
        </td>
    </tr>

    <!-- Doanh số vượt trội -->
    <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#execution_costs">
        <td class="text-center w-10">4</td>
        <td>Chi phí thực hiện HĐ dự kiến <i class="fa fa-angle-double-down cursor-pointer"></i></td>
        <td class="text-right"></td>
        <td class="text-right"><% form.total_contract_execution_costs | number:0 %></td>
    </tr>
    <tr>
        <td colspan="4" class="p-0">
            <div class="collapse" id="execution_costs">
                <table class="table no-more-tables table-head-border mb-0">
                    <tbody>
                    <tr>
                        <td class="text-center w-10">4.1</td>
                        <td>Thưởng năng suất</td>
                        <td class="text-right"></td>
                        <td class="text-right">
                            <div class="input-group mb-0">
                                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                                       ng-value="form.employee_commission | number:0"
                                       type="text" disabled>
                                <span class="input-group-addon">VNĐ</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.2</td>
                        <td>Chi phí vận chuyển</td>
                        <td class="text-right"></td>
                        <td class="text-right">
                            <div class="input-group mb-0">
                                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                                       ng-model="form.delivery_cost" ng-disabled="form.isDisabled"
                                       type="text">
                                <span class="input-group-addon">VNĐ</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.3</td>
                        <td>Chi phí bốc xếp, cầu, hạ hàng </td>
                        <td class="text-right"></td>
                        <td class="text-right">
                            <div class="input-group mb-0">
                                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                                       ng-model="form.loading_cost" ng-disabled="form.isDisabled"
                                       type="text">
                                <span class="input-group-addon">VNĐ</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.4</td>
                        <td>Chi phí lắp đặt, chuyển giao</td>
                        <td class="text-right"></td>
                        <td class="text-right">
                            <div class="input-group mb-0">
                                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                                       ng-model="form.install_cost" ng-disabled="form.isDisabled"
                                       type="text">
                                <span class="input-group-addon">VNĐ</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.5</td>
                        <td>Chi phí quản lý</td>
                        <td class="text-right"></td>
                        <td class="text-right">
                            <div class="input-group mb-0">
                                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                                       ng-model="form.transfer_cost" ng-disabled="form.isDisabled"
                                       type="text">
                                <span class="input-group-addon">VNĐ</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.6</td>
                        <td>Chi phí ngân hàng (Bảo lãnh, dự thầu, chuyển tiền,...)</td>
                        <td class="text-right"></td>
                        <td class="text-right">
                            <div class="input-group mb-0">
                                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                                       ng-model="form.money_transfer_cost" ng-disabled="form.isDisabled"
                                       type="text">
                                <span class="input-group-addon">VNĐ</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.7</td>
                        <td>Lãi vay</td>
                        <td class="text-right"></td>
                        <td class="text-right">
                            <div class="input-group mb-0">
                                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                                       ng-model="form.stock_interest_cost" ng-disabled="form.isDisabled"
                                       type="text">
                                <span class="input-group-addon">VNĐ</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.8</td>
                        <td>Tiếp khách, xăng xe theo quy chế từng phòng</td>
                        <td class="text-right"></td>
                        <td class="text-right">
                            <div class="input-group mb-0">
                                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                                       ng-model="form.receiving_guests" ng-disabled="form.isDisabled"
                                       type="text">
                                <span class="input-group-addon">VNĐ</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center w-10">4.9</td>
                        <td>Chi phí khác (Thẩm định giá, nghiệm thu, chi phí phát sinh thêm, vật tư phụ….)</td>
                        <td class="text-right"></td>
                        <td class="text-right">
                            <div class="input-group mb-0">
                                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                                       ng-model="form.other_cost" ng-disabled="form.isDisabled"
                                       type="text">
                                <span class="input-group-addon">VNĐ</span>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </td>
    </tr>

    </tbody>
</table>

<table class="table table-bordered no-more-tables table-head-border">
    <tbody>
    <tr class="font-weight-bold">
        <td class="text-center">III</td>
        <td colspan="3">DỰ KIẾN KẾT QUẢ KINH DOANH</td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">1</td>
        <td>Tổng hợp đồng thu về (=I.17)</td>
        <td class="text-right"></td>
        <td class="text-right"><% form.total_contract_received | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">2</td>
        <td>Giá vốn (=II.1)</td>
        <td class="text-right"></td>
        <td class="text-right"><% form.cost_price | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">3</td>
        <td>Chi phí thực hiện HĐ (=II.4)</td>
        <td class="text-right"></td>
        <td class="text-right"><% form.total_contract_execution_costs | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">4</td>
        <td>Lợi nhuận gộp XĐKQKD  (=I7.1+I7.2+I7.3 - II - I.14.1 - I.15 -I.16)</td>
        <td class="text-right"></td>
        <td class="text-right"><% form.gross_profit | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">5</td>
        <td>Thuế TNDN Dự kiến (=4*%)</td>
        <td class="text-right"><% form.tndn_percent_config | my_number %>%</td>
        <td class="text-right"><% form.contract_tndn | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">6</td>
        <td>Lãi sau thuế XĐKQKD  (=4-5)</td>
        <td class="text-right w-50"></td>
        <td class="text-right"><% form.gross_profit_final | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">7</td>
        <td>Hiệu quả thực hiện hợp đồng (%)  (= III.6/I.11)</td>
        <td class="text-right w-50"><% form.effective_performance_of_contract | my_number %>%</td>
        <td class="text-right"></td>
    </tr>

    </tbody>
</table>
