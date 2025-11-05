<table class="table table-bordered no-more-tables table-head-border">
    <thead>
    <tr>
        <th>STT</th>
        <th>Chỉ tiêu</th>
        <th>%</th>
        <th>Số tiền</th>
    </tr>
    </thead>
    <tbody>
    <tr class="font-weight-bold">
        <td class="text-center">II</td>
        <td>HẠCH TOÁN GIÁ THÀNH (=II.1+II.4)</td>
        <td></td>
        <td class="text-right"><% ({{ $form }}.cost_price + {{ $form }}.total_contract_execution_costs) | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">1</td>
        <td class="font-weight-bold">Giá vốn trước thuế
            <i class="more-help fa fa-info tip" data-toggle="tooltip" title=""
               data-original-title="= Giá trị xuất kho"></i>
        </td>
        <td class="text-right"></td>
        <td class="text-right">
            <% {{ $form }}.cost_price | number:0%>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">2</td>
        <td>Thuế VAT (trên giá vốn)</td>
        <td class="text-right"></td>
        <td class="text-right">
            <% {{ $form }}.vat_cost_price | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">3</td>
        <td>Giá vốn sau thuế</td>
        <td class="text-right"></td>
        <td class="text-right">
            <% {{ $form }}.cost_price_after_vat | number:0  %>
        </td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10 font-weight-bold">4</td>
        <td class="font-weight-bold">Chi phí thực hiện HĐ dự kiến
        </td>
        <td class="text-right"></td>
        <td class="text-right">
            <% {{ $form }}.total_contract_execution_costs | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">4.1</td>
        <td>Hoa hồng nhân viên dự án</td>
        <td class="text-right"></td>
        <td class="text-right">
            <div class="input-group mb-0">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="{{ $form }}.employee_commission" ng-disabled="isPreview"
                       type="text">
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
                       ng-model="{{ $form }}.delivery_cost" ng-disabled="isPreview"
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
                       ng-model="{{ $form }}.loading_cost" ng-disabled="isPreview"
                       type="text">
                <span class="input-group-addon">VNĐ</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">4.4</td>
        <td>Chi phí lắp đặt</td>
        <td class="text-right"></td>
        <td class="text-right">
            <div class="input-group mb-0">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="{{ $form }}.install_cost" ng-disabled="isPreview"
                       type="text">
                <span class="input-group-addon">VNĐ</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">4.5</td>
        <td>Chi phí chuyển giao</td>
        <td class="text-right"></td>
        <td class="text-right">
            <div class="input-group mb-0">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="{{ $form }}.transfer_cost" ng-disabled="isPreview"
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
                       ng-model="{{ $form }}.money_transfer_cost" ng-disabled="isPreview"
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
                       ng-model="{{ $form }}.stock_interest_cost" ng-disabled="isPreview"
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
                       ng-model="{{ $form }}.receiving_guests" ng-disabled="isPreview"
                       type="text">
                <span class="input-group-addon">VNĐ</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">4.9</td>
        <td>Chi phí khác (Thẩm định giá, nghiệm thu, chi phí phát sinh thêm ...)</td>
        <td class="text-right"></td>
        <td class="text-right">
            <div class="input-group mb-0">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="{{ $form }}.other_cost" ng-disabled="isPreview"
                       type="text">
                <span class="input-group-addon">VNĐ</span>
            </div>
        </td>
    </tr>
    </tbody>
</table>

<table class="table table-bordered no-more-tables table-head-border">
    <thead>
    <tr>
        <th>STT</th>
        <th>Chỉ tiêu</th>
        <th>%</th>
        <th>Số tiền</th>
    </tr>
    </thead>
    <tbody>
    <tr class="font-weight-bold">
        <td class="text-center">III</td>
        <td colspan="3">KẾT QUẢ KINH DOANH</td>
    </tr>

    <tr>
        <td class="text-center w-10">1</td>
        <td>Lợi nhuận gộp XĐKQKD(=I.6 - II)</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $form }}.gross_profit | number:0 %></td>
    </tr>

    <tr>
        <td class="text-center w-10">2</td>
        <td>Thuế TNCN tạm tính dự kiến (=III.1 * %)</td>
        <td class="text-right"><% {{ $form }}.tndn_tax | my_number %>%</td>
        <td class="text-right"><% {{ $form }}.contract_tndn | number:0 %></td>
    </tr>

    <tr>
        <td class="text-center w-10">3</td>
        <td>Lợi nhuận gộp sau thuế (=III.1 -III.2)</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $form }}.gross_profit_after_tax | number:0 %></td>
    </tr>

    <tr>
        <td class="text-center w-10">4</td>
        <td>Lợi nhuận còn lại của hợp đồng(=III.3 - I.12 - I.13)</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $form }}.gross_profit_final | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">5</td>
        <td>Tỷ lệ phân chia lợi nhuận sau quy chế</td>
        <td class="text-right"></td>
        <td class="text-right"></td>
    </tr>

    <tr class="font-weight-bold" ng-if="isPreview">
        <td class="text-center w-10">5.1</td>
        <td>Phòng</td>
        <td class="text-right w-50"><% {{ $form }}.profit_after_regulation_department_percent | my_number %>%</td>
        <td class="text-right"><% {{ $form }}.profit_after_regulation_department_amount | number:0 %></td>
    </tr>

    <tr class="font-weight-bold" ng-if="!isPreview">
        <td colspan="4" class="p-0">
            <table class="table no-more-tables table-head-border mb-0">
                <tbody>
                <tr>
                    <td class="align-middle text-center font-weight-bold" style="width: 51px !important;">5.1</td>
                    <td class="align-middle">Phòng</td>
                    <td class="text-right w-50 align-middle"><% {{ $form }}.profit_after_regulation_department_percent_regulation | my_number %>%</td>
                    <td class="text-right align-middle w-50" style="padding: .75rem 5px;">
                        <span ng-if="{{ $form }}.status == 1"><% {{ $form }}.profit_after_regulation_department_percent_requested | my_number %>%</span>
                        <input class="form-control text-right" ng-if="{{ $form }}.status != 1" style="padding: .5rem;"
                               ng-model="{{ $form }}.profit_after_regulation_department_percent_requested"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-50 align-middle" style="padding: .75rem 5px;" ng-if="{{ $form }}.status == 1">
                        <input class="form-control text-right" style="padding: .5rem;"
                               ng-model="{{ $form }}.profit_after_regulation_department_percent_approved"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% {{ $form }}.profit_after_regulation_department_amount | number:0 %></td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>

    <tr ng-if="isPreview">
        <td class="align-middle text-center font-weight-bold" style="width: 55px !important;">5.1.1</td>
        <td class="align-middle"><% {{ $form }}.department_main.objectable_name %></td>
        <td class="text-right w-50"><% {{ $form }}.department_main_value.profit_after_regulation_percent | my_number %>%</td>
        <td class="text-right"><% {{ $form }}.department_main_value.profit_after_regulation_amount | number:0 %></td>
    </tr>

    <tr class="p-0" ng-if="!isPreview && {{ $form }}.departments_support.length">
        <td colspan="4" class="p-0">
            <table class="table no-more-tables table-head-border mb-0">
                <tbody>
                <tr>
                    <td class="align-middle text-center font-weight-bold" style="width: 55px !important;">5.1.1</td>
                    <td class="align-middle"><% {{ $form }}.department_main.objectable_name %></td>
                    <td class="text-right w-50 align-middle"><% {{ $form }}.department_main.profit_after_regulation_percent | my_number %>%</td>
                    <td class="text-right align-middle w-50" style="padding: .75rem 5px;">
                        <span ng-if="{{ $form }}.status == 1"><% {{ $form }}.department_request.profit_after_regulation_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="{{ $form }}.status != 1" style="padding: .5rem;"
                               ng-model="{{ $form }}.department_request.profit_after_regulation_percent"
                               ng-class="{'input-error': errors && errors.department_request && errors.profit_after_regulation_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-50 align-middle" style="padding: .75rem 5px;" ng-if="{{ $form }}.status == 1">
                        <input class="form-control text-right" style="padding: .5rem;"
                               ng-model="{{ $form }}.department_approved.profit_after_regulation_percent"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% {{ $form }}.department_main_value.profit_after_regulation_amount | number:0 %></td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>

    <tr ng-repeat="ds in {{ $form }}.departments_support track by $index">
        <td class="align-middle text-center font-weight-bold">5.1.<% $index+2 %></td>
        <td class="align-middle"><% ds.objectable_name || ds.department_name %></td>
        <td class="text-right w-50"><% ds.profit_after_regulation_percent | my_number %>%</td>
        <td class="text-right align-middle w-125"><% ds.profit_after_regulation_amount | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">5.2</td>
        <td>Công ty</td>
        <td class="text-right w-50"><% {{ $form }}.project_company_percent %>%</td>
        <td class="text-right"><% {{ $form }}.project_company_commission | number %></td>
    </tr>

    <tr>
        <td class="text-center w-10">6</td>
        <td>Hiệu quả thực hiện hợp đồng dự kiến</td>
        <td class="text-right w-50"><% {{ $form }}.effective_performance_of_contract | my_number %>%</td>
        <td class="text-right"></td>
    </tr>

    </tbody>
</table>
