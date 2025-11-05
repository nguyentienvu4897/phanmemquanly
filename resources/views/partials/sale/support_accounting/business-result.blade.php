<table class="table table-bordered no-more-tables table-head-border">
    <tbody>
    <tr class="font-weight-bold">
        <td></td>
        <td colspan="3">DỰ KIẾN KẾT QUẢ KINH DOANH</td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% {{ $form }}.stt + 22 %></td>
        <td>Tổng công ty thu về</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $form }}.gain_from_contract | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% {{ $form }}.stt + 23 %></td>
        <td>Giá vốn</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $form }}.capital_cost | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% {{ $form }}.stt + 24 %></td>
        <td>Chi phí thực hiện HĐ</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $form }}.total_contract_execution_costs | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 24 %>.1</td>
        <td>Chi phí vận chuyển</td>
        <td class="text-right"></td>
        <td class="text-right">
            <div class="input-group mb-0">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="{{ $form }}.delivery_cost"
                       type="text">
                <span class="input-group-addon">VNĐ</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 24 %>.2</td>
        <td>Chi phí bốc xếp</td>
        <td class="text-right"></td>
        <td class="text-right">
            <div class="input-group mb-0">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="{{ $form }}.loading_cost"
                       type="text">
                <span class="input-group-addon">VNĐ</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 24 %>.3</td>
        <td>Chi phí lắp đặt</td>
        <td class="text-right"></td>
        <td class="text-right">
            <div class="input-group mb-0">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="{{ $form }}.install_cost"
                       type="text">
                <span class="input-group-addon">VNĐ</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 24 %>.4</td>
        <td>Chi phí chuyển giao</td>
        <td class="text-right"></td>
        <td class="text-right">
            <div class="input-group mb-0">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="{{ $form }}.transfer_cost"
                       type="text">
                <span class="input-group-addon">VNĐ</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 24 %>.5</td>
        <td>Chi phí chuyển tiền</td>
        <td class="text-right"></td>
        <td class="text-right">
            <div class="input-group mb-0">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="{{ $form }}.money_transfer_cost"
                       type="text">
                <span class="input-group-addon">VNĐ</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 24 %>.6</td>
        <td>Lãi vay tồn kho</td>
        <td class="text-right"></td>
        <td class="text-right">
            <div class="input-group mb-0">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="{{ $form }}.stock_interest_cost"
                       type="text">
                <span class="input-group-addon">VNĐ</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 24 %>.7</td>
        <td>Chi phí khác</td>
        <td class="text-right"></td>
        <td class="text-right">
            <div class="input-group mb-0">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="{{ $form }}.other_cost"
                       type="text">
                <span class="input-group-addon">VNĐ</span>
            </div>
        </td>
    </tr>

    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 25 %></td>
        <td>Lợi nhuận gộp XĐKQKD <br>(= <% {{ $form }}.stt + 22 %> - <% {{ $form }}.stt + 23 %> - <% {{ $form }}.stt + 24 %> - <% {{ $form }}.commission_str %> - 8.1 - 14)</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $form }}.gross_profit | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 26 %></td>
        <td>Lợi nhuận gộp tính thuế <br>(=4 - <% {{ $form }}.stt + 23 %> - <% {{ $form }}.stt + 24 %> - 2)</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $form }}.gross_profit_tax | number:0 %></td>
    </tr>

    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 27 %></td>
        <td>Thuế TNCN tạm tính (hợp đồng) <br>(=<% {{ $form }}.stt + 26 %> * % thuế - 8.1)</td>
        <td class="text-right" style="color: #c70808"><% {{ $form }}.tndn_tax | my_number %>%</td>
        <td class="text-right" style="color: #c70808"><% {{ $form }}.contract_tndn | number:0 %></td>
    </tr>

    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 28 %></td>
        <td>Lãi sau thuế XĐ KQKD <br>(= <% {{ $form }}.stt + 25 %> - <% {{ $form }}.stt + 27 %> - <% {{ $form }}.commission_str %>)</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $form }}.interest_after_tax | number:0 %></td>
    </tr>

    <tr>
        <td class="text-center w-10"><% {{ $form }}.stt + 29 %></td>
        <td>Hiệu quả thực hiện hợp đồng <br>(= <% {{ $form }}.stt + 28 %>/6) (%)</td>
        <td class="text-right"><% {{ $form }}.effective_performance_of_contract | my_number %>%</td>
        <td class="text-right"></td>
    </tr>
    </tbody>
</table>
