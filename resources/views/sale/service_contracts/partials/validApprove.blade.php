@php
    $form = $object_name ?? 'form';
    $no_comment = $no_comment ?? false;
@endphp

<div class="col-md-12">
    <hr>
    <strong>Hạch toán</strong>
</div>
<div class="col-md-6">
    <div class="table-responsive">
        <table class="table table-bordered no-more-tables table-head-border">
            <tbody>
            <tr class="font-weight-bold">
                <td class="text-center w-10">1</td>
                <td>Giá công ty công bố</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.price.total | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">1.1</td>
                <td>Hàng hóa</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.price.product | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">1.2</td>
                <td>Gói dịch vụ</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.price.service_pack | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">1.3</td>
                <td>Dịch vụ đi kèm</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.price.repair_service | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">1.4</td>
                <td>Chi phí khác</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.price.other_cost | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">1.5</td>
                <td>Vận chuyển</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.price.delivery_cost | my_number %></td>
            </tr>

            <tr class="font-weight-bold">
                <td class="text-center w-10">2</td>
                <td>Giảm giá</td>
                <td class="text-right"><% ({{ $form }}.discount.total / {{ $form }}.price.total * 100) | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.discount.total | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">2.1</td>
                <td>Hàng hóa</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.discount.product | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">2.2</td>
                <td>Gói dịch vụ</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.discount.service_pack | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">2.3</td>
                <td>Dịch vụ đi kèm</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.discount.repair_service | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">2.4</td>
                <td>Chi phí khác</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.discount.other_cost | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">2.5</td>
                <td>Vận chuyển</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.discount.delivery_cost | my_number %></td>
            </tr>

            <!-- Giá trị hợp đồng sau giảm giá -->
            <tr class="font-weight-bold">
                <td class="text-center w-10">3</td>
                <td>Giá trị hợp đồng sau giảm giá (=1-2)</td>
                <td class="text-right"><% {{ $form }}.after_discount.percent | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.after_discount.total | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">3.1</td>
                <td>Hàng hóa</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.after_discount.product | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">3.2</td>
                <td>Gói dịch vụ</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.after_discount.service_pack | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">3.3</td>
                <td>Dịch vụ đi kèm</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.after_discount.repair_service | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">3.4</td>
                <td>Chi phí khác</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.after_discount.other_cost | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">3.5</td>
                <td>Vận chuyển</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.after_discount.delivery_cost | my_number %></td>
            </tr>
            <!-- Giá trị hợp đồng trước thuế -->
            <tr class="font-weight-bold">
                <td class="text-center w-10">4</td>
                <td>Giá trị hợp đồng trước thuế</td>
                <td class="text-right"><% {{ $form }}.before_vat.percent | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.before_vat.total | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">4.1</td>
                <td>Hàng hóa</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.before_vat.product | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">4.2</td>
                <td>Gói dịch vụ</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.before_vat.service_pack | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">4.3</td>
                <td>Dịch vụ đi kèm</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.before_vat.repair_service | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">4.4</td>
                <td>Chi phí khác</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.before_vat.other_cost | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">4.5</td>
                <td>Vận chuyển</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.before_vat.delivery_cost | my_number %></td>
            </tr>

            <!-- Định mức đàm phán giá -->
            <tr class="font-weight-bold">
                <td class="text-center w-10">5</td>
                <td>ĐM đàm phán giá</td>
                <td class="text-right"><% ({{ $form }}.discount_rate.total / {{ $form }}.price.total * 100) | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.discount_rate.total | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">5.1</td>
                <td>Hàng hóa</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.discount_rate.product | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">5.2</td>
                <td>Gói dịch vụ</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.discount_rate.service_pack | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">5.2</td>
                <td>Dịch vụ đi kèm</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.discount_rate.repair_service | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">5.2</td>
                <td>Chi phí khác</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.discount_rate.other_cost | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">5.5</td>
                <td>Vận chuyển</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.discount_rate.delivery_cost | my_number %></td>
            </tr>

            <tr class="font-weight-bold">
                <td class="text-center w-10">6</td>
                <td>Giá net thu về(=1-5)</td>
                <td class="text-right"><% ({{ $form }}.net_price.total / {{ $form }}.price.total * 100) | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.net_price.total | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">6.1</td>
                <td>Hàng hóa</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.net_price.product | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">6.2</td>
                <td>Gói dịch vụ</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.net_price.service_pack | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">6.3</td>
                <td>Dịch vụ đi kèm</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.net_price.repair_service | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">6.4</td>
                <td>Chi phí khác</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.net_price.other_cost | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">6.5</td>
                <td>Vận chuyển</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.net_price.delivery_cost | my_number %></td>
            </tr>

            <tr class="font-weight-bold">
                <td class="text-center w-10">7</td>
                <td>Thưởng NVKD</td>
                <td class="text-right"><% {{ $form }}.commission_cost_percent | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.commission_cost | my_number %></td>
            </tr>

            <tr class="font-weight-bold">
                <td class="text-center w-10">8</td>
                <td>Doanh số vượt trội</td>
                <td class="text-right"><% ({{ $form }}.extra.total / {{ $form }}.price.total * 100) | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.extra.total | my_number %></td>
            </tr>
            <tr class="font-weight-bold">
                <td class="text-center w-10">9</td>
                <td>Các khoản thu phần Doanh số vượt trội</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.take_from_extra | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">9.1</td>
                <td>Thuế Doanh số vượt trội (=2 x %)</td>
                <td class="text-right"><% {{ $form }}.vat_extra_cost_percent | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.vat_extra_cost | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">9.2</td>
                <td>Hoa hồng khấu trừ phần gửi (=2 x %hoa hồng)</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.commission_cost_reduce | my_number %></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="col-md-6">
    <table class="table table-bordered no-more-tables table-head-border">
        <tbody>
        <tr>
            <td class="text-center w-10">10</td>
            <td>Trả Doanh số vượt trội (=8-9)</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.customer_extra_cost | my_number %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">11</td>
            <td>Tổng KD phải trả khách hàng (=7+10)</td>
            <td class="text-right"><% ({{ $form }}.customer_cost / {{ $form }}.price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.customer_cost | my_number %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">12</td>
            <td>Thưởng NVKD<span class="text-danger">(*)</span></td>
            <td class="text-right">
                <div class="input-group mb-0">
                    <input class="form-control text-right"
                           only-number decimal-upto="2"
                           ng-keypress="{{ $form }}.setInputType('market_development_percent')"
                           ng-model="{{ $form }}._market_development_percent">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['market_development_percent'][0] %></strong>
                </span>
            </td>
            <td class="text-right">
                <input class="form-control text-right" type="text"
                       ng-keypress="{{ $form }}.setInputType('market_development_cost')"
                       ng-model="{{ $form }}.market_development_cost">
            </td>
        </tr>

        <tr>
            <td class="text-center w-10">13</td>
            <td>Thuế Thưởng NVKD</td>
            <td class="text-right">
                <div class="input-group mb-0">
                    <input class="form-control text-right"
                           only-number decimal-upto="2"
                           ng-model="{{ $form }}.cptt_tax">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['cptt_tax'][0] %></strong>
                </span>
            </td>
            <td class="text-right"><% {{ $form }}.market_development_tax  | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">14</td>
            <td>Chi phí NVKD được hưởng (=4-6-7-8-12)</td>
            <td class="text-right"><% ({{ $form }}.employee_get_before_tndn / {{ $form }}.net_price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.employee_get_before_tndn | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">15</td>
            <td>Thuế TNCN tạm tính (=%*14)</td>
            <td class="text-right">
                <div class="input-group mb-0">
                    <input class="form-control text-right"
                           only-number decimal-upto="2"
                           ng-model="{{ $form }}.tndn_tax" ng-disabled="!{{ $form }}.enable_tndn">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['tndn_tax'][0] %></strong>
                </span>
            </td>
            <td class="text-right"><% {{ $form }}.tndn  | my_number %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">16</td>
            <td>Thưởng định mức (=14-15)</td>
            <td class="text-right"><% ({{ $form }}.employee_get / {{ $form }}.net_price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.employee_get | my_number %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">17</td>
            <td>
                Tổng hợp đồng thu về<br>
                - Nếu 16 < 0: = 4-11-12<br>
                - Nếu 16 >= 0: = 4-11-12-16
            </td>
            <td class="text-right"><% ({{ $form }}.gain_from_contract / {{ $form }}.price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.gain_from_contract | my_number %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">18</td>
            <td>Doanh số tính Thưởng năng suất</td>
            <td class="text-right"><% ({{ $form }}.sale_commission / {{ $form }}.net_price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.sale_commission | my_number %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">19</td>
            <td>Thưởng năng suất (=%*18) (<% {{ $form }}.price_name %>) <span class="text-danger">(*)</span></td>
            <td class="text-right">
                <div class="input-group mb-0">
                    <input class="form-control text-right"
                           only-number decimal-upto="2"
                           ng-model="{{ $form }}._commission_get_percent">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['commission_get_percent'][0] %></strong>
                </span>
            </td>
            <td class="text-right"><% {{ $form }}.commission_get  | my_number %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">20</td>
            <td>Phân chia tỷ lệ thưởng</td>
            <td class="text-right"></td>
            <td class="text-right"><% ({{ $form }}.diff + {{ $form }}.commission_get)  | my_number %></td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">20.1</td>
            <td>Chênh lệch</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.diff  | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.1.1</td>
            <td>- Nhân viên</td>
            <td class="text-right">
                <% {{ $form }}.diff_employee_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.diff_employee_amount  | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.1.2</td>
            <td>- Trưởng phòng</td>
            <td class="text-right">
                <% {{ $form }}.diff_department_lead_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.diff_department_lead_amount  | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.1.3</td>
            <td>- Trưởng bộ phận</td>
            <td class="text-right">
                <% {{ $form }}.diff_part_lead_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.diff_part_lead_amount  | my_number %></td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">20.2</td>
            <td>Hoa hồng</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.commission_get | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.2.1</td>
            <td>- Nhân viên</td>
            <td class="text-right">
                <% {{ $form }}.commission_employee_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.commission_employee_amount  | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.2.2</td>
            <td>- Trưởng phòng</td>
            <td class="text-right">
                <% {{ $form }}.commission_department_lead_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.commission_department_lead_amount  | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.2.3</td>
            <td>- Trưởng bộ phận</td>
            <td class="text-right">
                <% {{ $form }}.commission_part_lead_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.commission_part_lead_amount  | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">21</td>
            <td>Quỹ thưởng cuối năm (=%*18)</td>
            <td class="text-right"><% {{ $form }}.risk_fund  | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.risk_fund_amount  | my_number %></td>
        </tr>
        @if(\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban giám đốc'))
            <tr class="font-weight-bold">
                <td></td>
                <td colspan="3">DỰ KIẾN KẾT QUẢ KINH DOANH</td>
            </tr>
            <tr class="font-weight-bold">
                <td class="text-center w-10">22</td>
                <td>Tổng công ty thu về</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.gain_from_contract | my_number %></td>
            </tr>
            <tr class="font-weight-bold">
                <td class="text-center w-10">23</td>
                <td>Giá vốn</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.capital_cost | my_number %></td>
            </tr>
            <tr class="font-weight-bold">
                <td class="text-center w-10">24</td>
                <td>Chi phí thực hiện HĐ</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.total_contract_execution_costs | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">24.1</td>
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
                <td class="text-center w-10">24.2</td>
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
                <td class="text-center w-10">24.3</td>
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
                <td class="text-center w-10">24.4</td>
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
                <td class="text-center w-10">24.5</td>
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
                <td class="text-center w-10">24.6</td>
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
                <td class="text-center w-10">24.7</td>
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
                <td class="text-center w-10">25</td>
                <td>Lợi nhuận gộp XĐKQKD (= 22-23-24-20-9.1-15)</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.gross_profit | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">26</td>
                <td>Lợi nhuận gộp tính thuế (=3-23-24)</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.gross_profit_tax | my_number %></td>
            </tr>

            <tr>
                <td class="text-center w-10">27</td>
                <td>Thuế TNCN tạm tính (hợp đồng) (=26 *% thuế - 9.1)</td>
                <td class="text-right"><% {{ $form }}.tndn_tax | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.contract_tndn | my_number %></td>
            </tr>

            <tr>
                <td class="text-center w-10">28</td>
                <td>Lãi sau thuế XĐ KQKD (= 25-27-21.2)</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.interest_after_tax | my_number %></td>
            </tr>

            <tr>
                <td class="text-center w-10">29</td>
                <td>Hiệu quả thực hiện hợp đồng (= 28/6) (%)</td>
                <td class="text-right"><% {{ $form }}.effective_performance_of_contract | my_number %>%</td>
                <td class="text-right"></td>
            </tr>
        @endif
        </tbody>
    </table>
</div>
