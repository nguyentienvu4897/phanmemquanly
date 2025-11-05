<div class="table-responsive">
    <table class="table table-bordered no-more-tables table-head-border support-account-table">
        <tbody>
        <tr class="font-weight-bold">
            <td></td>
            <td colspan="3">DỰ TOÁN THỰC HIỆN HỢP ĐỒNG</td>
        </tr>
        <!-- Giá công ty công bố -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#price">
            <td class="text-center w-10">1</td>
            <td>
                Giá công ty công bố <i class="fa fa-angle-double-down cursor-pointer"></i>
            </td>
            <td class="text-right w-125"></td>
            <td class="text-right w-125"><% {{ $form }}.price.total | number:0 %></td>
        </tr>
        <tr class="p-0">
            <td colspan="4" class="p-0">
                <div class="collapse" id="price">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0">
                            <td class="text-center w-10">1.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.price.product | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.2</td>
                            <td>Gói dịch vụ</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.price.service_pack | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.3</td>
                            <td>Dịch vụ đi kèm</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.price.repair_service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.4</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.price.other_cost | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.5</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.price.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Doanh số vượt trội -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#extra">
            <td class="text-center w-10">2</td>
            <td>Doanh số vượt trội <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% ({{ $form }}.extra.total / {{ $form }}.price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.extra.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="extra">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">2.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.extra.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">2.2</td>
                            <td>Gói dịch vụ</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.extra.service_pack | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">2.3</td>
                            <td>Dịch vụ đi kèm</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.extra.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">2.4</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.extra.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">2.5</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.extra.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giảm giá -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#discount">
            <td class="text-center w-10">3</td>
            <td>Giảm giá <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% ({{ $form }}.discount.total / ({{ $form }}.price.total + {{ $form }}.extra.total) * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.discount.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="discount">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">3.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right"><% {{ $form }}.discount.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">3.2</td>
                            <td>Gói dịch vụ</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount.service_pack | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">3.3</td>
                            <td>Dịch vụ đi kèm</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">3.4</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">3.5</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giá trị hợp đồng trước thuế -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#before_vat">
            <td class="text-center w-10">4</td>
            <td>Giá trị hợp đồng trước thuế <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% {{ $form }}.before_vat.percent | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.before_vat.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="before_vat">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>

                        <tr>
                            <td class="text-center w-10">4.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.before_vat.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.2</td>
                            <td>Gói dịch vụ</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.before_vat.service_pack | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.3</td>
                            <td>Dịch vụ đi kèm</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.before_vat.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.4</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.before_vat.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.5</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.before_vat.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Định mức đàm phán giá -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#discount_rate">
            <td class="text-center w-10">5</td>
            <td>ĐM đàm phán giá <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% ({{ $form }}.discount_rate.total / {{ $form }}.price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.discount_rate.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="discount_rate">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">5.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount_rate.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.2</td>
                            <td>Gói dịch vụ</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount_rate.service_pack | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.2</td>
                            <td>Dịch vụ đi kèm</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount_rate.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.2</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount_rate.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.5</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount_rate.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giá net thu về -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#net_price">
            <td class="text-center w-10">6</td>
            <td>Giá net thu về(=1-5) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% ({{ $form }}.net_price.total / {{ $form }}.price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.net_price.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="net_price">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">6.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.net_price.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.2</td>
                            <td>Gói dịch vụ</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.net_price.service_pack | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.3</td>
                            <td>Dịch vụ đi kèm</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.net_price.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.4</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.net_price.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.5</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.net_price.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>


        <tr class="font-weight-bold">
            <td class="text-center w-10">7</td>
            <td>Thưởng NVKD</td>
            <td class="text-right"><% {{ $form }}.commission_cost_percent | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.commission_cost | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">8</td>
            <td>Các khoản phải thu phần Doanh số vượt trội</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.take_from_extra | number:0 %></td>
        </tr>
        <tr>
            <td class="text-center w-10">8.1</td>
            <td>Thuế TNCN tạm tính (=2 x %)</td>
            <td class="text-right"><% {{ $form }}.vat_extra_cost_percent | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.vat_extra_cost | number:0 %></td>
        </tr>
        <tr>
            <td class="text-center w-10">8.2</td>
            <td>Thưởng NVKD khấu trừ Doanh số vượt trội (= 2 x 7)</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.commission_cost_reduce | number:0 %></td>
        </tr>
        <tr>
            <td class="text-center w-10">9</td>
            <td>Thưởng NVKD do Doanh số vượt trội (=2-8)</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.customer_extra_cost | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">10</td>
            <td>Tổng Thưởng NVKD cho kinh doanh (=7+9)</td>
            <td class="text-right"><% ({{ $form }}.customer_cost / {{ $form }}.price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.customer_cost | number:0 %></td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">11</td>
            <td>Thưởng NVKD phát sinh thêm<span class="text-danger">(*)</span></td>
            <td class="text-right" style="width: 100px">
                <div class="input-group mb-0" style="width: 100px">
                    <input class="form-control text-right"
                           only-number decimal-upto="2"
                           ng-disabled="isPreview"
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
                       ng-disabled="isPreview"
                       ng-keypress="{{ $form }}.setInputType('market_development_cost')"
                       ng-model="{{ $form }}.market_development_cost">
            </td>
        </tr>

        <tr>
            <td class="text-center w-10">12</td>
            <td>Thuế Thưởng NVKD phát sinh thêm</td>
            <td class="text-right" style="width: 100px">
                <div class="input-group mb-0" style="width: 100px">
                    <input class="form-control text-right"
                           disabled
                           ng-model="{{ $form }}.cptt_tax">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['cptt_tax'][0] %></strong>
                </span>
            </td>
            <td class="text-right"><% {{ $form }}.market_development_tax  | number:0 %></td>
        </tr>

        <tr>
            <td class="text-center w-10">13</td>
            <td>Chi phí NVKD được hưởng (=4-2-6-7-11+8.2)</td>
            <td class="text-right"><% ({{ $form }}.employee_get_before_tndn / {{ $form }}.net_price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.employee_get_before_tndn | number:0 %></td>
        </tr>

        <tr>
            <td class="text-center w-10">14</td>
            <td>Thuế TNCN tạm tính = (4-2-6)x %</td>
            <td class="text-right" style="width: 100px">
                <div class="input-group mb-0" style="width: 100px">
                    <input class="form-control text-right" style="color: #c70808"
                           ng-disabled="isPreview"
                           only-number decimal-upto="2" max-value="100" style="color: #c70808"
                           ng-model="{{ $form }}.tndn_tax">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['tndn_tax'][0] %></strong>
                </span>
            </td>
            <td class="text-right" style="color: #c70808"><% {{ $form }}.tndn  | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">15</td>
            <td>Thưởng định mức (=13-14)</td>
            <td class="text-right"><% ({{ $form }}.employee_get / {{ $form }}.net_price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.employee_get | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">16</td>
            <td>
                Tổng hợp đồng thu về<br>
                - Nếu 15 < 0: = 4-10-11<br>
                - Nếu 15 >= 0: = 4-10-11-15
            </td>
            <td class="text-right"><% ({{ $form }}.gain_from_contract / {{ $form }}.price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.gain_from_contract | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">17</td>
            <td>Doanh số tính thưởng năng suất</td>
            <td class="text-right">100%</td>
            <td class="text-right"><% {{ $form }}.sale_commission | number:0 %></td>
        </tr>
        </tbody>
    </table>
</div>
