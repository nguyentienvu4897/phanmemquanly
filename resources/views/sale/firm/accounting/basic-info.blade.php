<div class="table-responsive">
    <table class="table table-bordered no-more-tables table-head-border support-account-table">
        <tbody>
        <tr class="font-weight-bold">
            <td>I</td>
            <td colspan="3">DỰ TOÁN THỰC HIỆN HỢP ĐỒNG</td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">1</td>
            <td>Nguồn vốn</td>
            <td class="text-center" colspan="2">
                <select class="form-control select2-dynamic" ng-model="form.source_of_capital" ng-disabled="form.isDisabled">
                    <option value="">Chọn nguồn vốn</option>
                    <option ng-repeat="source_of_capital in form.source_of_capitals" ng-value="source_of_capital.id"
                            ng-selected="form.source_of_capital == source_of_capital.id">
                        <% source_of_capital.name %>
                    </option>
                </select>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['source_of_capital'][0] %></strong>
                </span>
            </td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">2</td>
            <td class="font-weight-bold">Hiệu quả quy định tối thiểu của HĐ</td>
            <td class="text-right ">
                <% form.minimum_effective_performance_of_contract %>%
            </td>
            <td class="text-right"></td>
        </tr>
        <!-- Giá công ty công bố -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#price">
            <td class="text-center w-10">3</td>
            <td>
                Giá công bố <i class="fa fa-angle-double-down cursor-pointer"></i>
            </td>
            <td class="text-right w-125"></td>
            <td class="text-right w-125"><% form.price.total | number:0 %></td>
        </tr>
        <tr class="p-0">
            <td colspan="4" class="p-0">
                <div class="collapse" id="price">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0">
                            <td class="text-center w-10">3.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.price.product | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.price.repair_service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.price.other_cost | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.price.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Doanh số vượt trội -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#extra">
            <td class="text-center w-10">4</td>
            <td>Doanh số vượt trội <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.extra.percent | my_number %>%</td>
            <td class="text-right"><% form.extra.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="extra">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">4.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.extra.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.extra.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.extra.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.extra.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Sau Doanh số vượt trội -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#after_extra">
            <td class="text-center w-10">5</td>
            <td>Giá bán (=3+4) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.after_extra.percent | my_number %>%</td>
            <td class="text-right"><% form.after_extra.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="after_extra">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">5.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_extra.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_extra.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_extra.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_extra.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giảm giá -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#discount">
            <td class="text-center w-10">6</td>
            <td>Giảm giá trên hợp đồng <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.discount.percent | my_number %>%</td>
            <td class="text-right"><% form.discount.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="discount">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">6.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right"><% form.discount.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giá trị hợp đồng trước thuế -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#before_vat">
            <td class="text-center w-10">7</td>
            <td>Giá trị hợp đồng trước thuế <br>(=5 - 6) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.before_vat.percent | my_number %>%</td>
            <td class="text-right"><% form.before_vat.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="before_vat">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>

                        <tr>
                            <td class="text-center w-10">7.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.before_vat.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">7.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.before_vat.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">7.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.before_vat.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">7.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.before_vat.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">8</td>
            <td>Thuế VAT </td>
            <td class="text-right"></td>
            <td class="text-right"><% form.total_vat | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">9</td>
            <td>Giá trị hợp đồng sau thuế <br>(=7 + 8)</td>
            <td class="text-right"></td>
            <td class="text-right"><% form.total_after_vat | number:0 %></td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#discount_rate">
            <td class="text-center w-10">10</td>
            <td>ĐM đàm phán giá <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.discount_rate.total / form.price.total * 100 | my_number %>%</td>
            <td class="text-right"><% form.discount_rate.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="discount_rate">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>

                        <tr>
                            <td class="text-center w-10">10.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_rate.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">10.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_rate.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">10.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_rate.other_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#net_price">
            <td class="text-center w-10">11</td>
            <td>Giá net thu về (=3-10 - 10.4) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.net_price.percent | my_number %>%</td>
            <td class="text-right"><% form.net_price.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="net_price">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>

                        <tr>
                            <td class="text-center w-10">11.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.net_price.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">11.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.net_price.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">11.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.net_price.other_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#market_costs">
            <td class="text-center w-10">12</td>
            <td>Thưởng NVKD <i class="fa fa-angle-double-down cursor-pointer" ng-if="form.market_costs.length"></i></td>
            <td class="text-right"><% form.market_costs_percent | my_number %>%</td>
            <td class="text-right"><% form.total_market_costs | number:0 %></td>
        </tr>
        <tr ng-if="form.market_costs.length">
            <td colspan="4" class="p-0">
                <div class="collapse" id="market_costs">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr ng-repeat="market_cost in form.market_costs">
                            <td class="text-center w-10">12.<% $index + 1 %></td>
                            <td>Thưởng NVKD <% $index + 1 %></td>
                            <td class="text-right w-125"><% (market_cost.amount / form.cost_for_market_cost * 100) | my_number %>%</td>
                            <td class="text-right w-125"><% market_cost.amount | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">13</td>
            <td>Còn lại sau đàm phán theo ĐM (=10 - (6.1+6.2+6.3) - 12)</td>
            <td class="text-right"><% form.discount_rate_before_vat_percent | my_number %>%</td>
            <td class="text-right"><% form.discount_rate_before_vat | number:0 %></td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#extra_price_final">
            <td class="text-center w-10">14</td>
            <td>Thưởng thực hiện hợp đồng <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"></td>
            <td class="text-right" ng-class="{'color-red': check_bonus_contract_before_vat}">
                <% form.bonus_contract > 0 ? (form.bonus_contract | number:0) : 0%>
            </td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="extra_price_final">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">14.1</td>
                            <td>Thưởng thực hiện hợp đồng trước thuế</td>
                            <td class="text-right w-125"></td>
                            {{-- <td class="text-right w-125" ng-if="! form.additional_cost_contract && ! isBigBoss"><% form._bonus_contract_before_vat > 0 ? (form._bonus_contract_before_vat | number:0) : 0 %></td> --}}
                            <td class="text-right w-125" >
                                <input class="form-control text-right" ng-class="{'color-red': check_bonus_contract_before_vat}"
                                       ng-model="form.bonus_contract_before_vat" ng-disabled="(isPreview && !canEdit)" ng-change="changeBonusContract()"
                                       type="text">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">14.2</td>
                            <td>Thuế TNCN tạm tính</td>
                            <td class="text-right w-125"><% form.discount_tndn_percent | my_number %>%</td>
                            <td class="text-right w-125"><% form.tndn_vat > 0 ? ( form.tndn_vat | number:0 ) : 0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">14.3</td>
                            <td>Thưởng thưc hiện hợp đồng sau thuế</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.bonus_contract > 0 ? ((form._bonus_contract_before_vat - form.tndn_vat) | number:0) : 0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">15</td>
            <td>Chi phí phát sinh thực hiện hợp đồng (Ngoài định mức) (= 4 - 4.4 + 12 + 13 - 14.1)</td>
            <td class="text-right"></td>
            <td class="text-right"><% form.additional_cost_contract | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">16</td>
            <td>Chi phí dự phòng</td>
            <td class="text-right">
                <% form.redundancy_cost_percent | my_number %>%
            </td>
            <td class="text-right">
                <input class="form-control text-right ng-pristine ng-valid ng-touched"
                       ng-model="form.redundancy_cost" ng-disabled="isPreview"
                       type="text">
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">17</td>
            <td>
                Tổng hợp đồng thu về<br>
                <span ng-if="form.discount_rate_before_vat <= 0">= (7.1 + 7.2 + 7.3) - 4- 12 - 16</span>
                <span ng-if="form.discount_rate_before_vat > 0">= (7.1 + 7.2 + 7.3) - 14 - 15 - 16</span>
            </td>
            <td class="text-right" style="width: 100px">
                <% (form.total_contract_received / form.price.total * 100) | my_number %>%
            </td>
            <td class="text-right"><% form.total_contract_received | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">18</td>
            <td>
                Doanh số tiêu chuẩn
            </td>
            <td class="text-right"></td>
            <td class="text-right"><% form.commission_sale | number:0 %></td>
        </tr>

        </tbody>
    </table>
</div>
