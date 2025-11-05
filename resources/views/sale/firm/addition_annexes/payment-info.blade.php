@php
    $is_create = $is_create ?? false;
    $is_show = $is_show ?? true;
@endphp
<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered no-more-tables table-head-border">
                <thead>
                <tr>
                    <th style="width: 60px">STT</th>
                    <th style="width: 15%">Nhóm</th>
                    <th style="width: 10%">Thành tiền</th>
                    <th style="width: 10%">Doanh số vượt trội</th>
                    <th colspan="2" style="width: 220px">Giảm giá</th>
                    <th style="width: 15%">Thành tiền trước thuế</th>
                    <th style="width: 10%">Thuế VAT</th>
                    <th>Thành tiền sau thuế</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="text-center">I</td>
                    <td><strong>Hàng hóa</strong></td>
                    <td class="text-right"><% form.total_product_cost %></td>
                    <td class="text-right"><% form.total_product_extra | number %></td>
                    <td class="text-right align-middle" colspan="2">
                        <input-group-percent percent="form.total_product_discount_percent"
                                             value="form._total_product_cost + form.total_product_extra"
                                             disabled="form.isShow"
                                             amount="form.total_product_discount"></input-group-percent>
                    </td>
                    <td class="text-right"><% form.total_product_before_vat | number:0 %></td>
                    <td class="text-right"><% form.total_product_vat | number:0 %></td>
                    <td class="text-right"><% form.total_product_after_vat | number:0 %></td>
                </tr>
                <tr>
                    <td class="text-center">II</td>
                    <td><strong>Dịch vụ đi kèm</strong></td>
                    <td class="text-right"><% form.total_revenue_cost %></td>
                    <td class="text-right"><% form.total_revenue_extra | number %></td>
                    <td class="text-right"><% form.total_revenue_discount_percent | my_number:0 %>%</td>
                    <td class="text-right"><% form.total_revenue_discount | number:0 %></td>
                    <td class="text-right"><% form.total_revenue_before_vat | number:0 %></td>
                    <td class="text-right"><% form.total_revenue_vat | number:0 %></td>
                    <td class="text-right"><% form.total_revenue_after_vat | number:0 %></td>
                </tr>
                <tr>
                    <td class="text-center">III</td>
                    <td><strong>Chi phí</strong></td>
                    <td class="text-right"><% form.total_other_cost %></td>
                    <td class="text-right"><% form.total_other_extra | number %></td>
                    <td class="text-right"><% form.total_other_discount_percent | my_number:0 %>%</td>
                    <td class="text-right"><% form.total_other_discount | number:0 %></td>
                    <td class="text-right"><% form.total_other_before_vat | number:0 %></td>
                    <td class="text-right"><% form.total_other_vat | number:0 %></td>
                    <td class="text-right"><% form.total_other_after_vat | number:0 %></td>
                </tr>
                <tr class="align-middle">
                    <td class="text-center align-middle">IV</td>
                    <td class="align-middle"><strong>Vận chuyển</strong></td>
                    <td class="text-right align-middle"><% form.delivery_cost %></td>
                    <td class="text-right" ng-if="!form.isShow">
                        <input class="form-control text-right" ng-model="form.delivery_extra" type="text">
                    </td>
                    <td class="text-right" colspan="2" ng-if="!form.isShow">
                        <input-group-percent percent="form.delivery_discount_percent"
                                             value="form._delivery_cost + form._delivery_extra"
                                             disabled="form.mode == 'show'"
                                             amount="form.delivery_discount"></input-group-percent>
                    </td>
                    <td class="text-right" ng-if="form.isShow"><% form.delivery_extra | my_number:0 %></td>
                    <td class="text-right" ng-if="form.isShow"><% form.delivery_discount_percent | my_number:0 %></td>
                    <td class="text-right" ng-if="form.isShow"><% form.delivery_discount | number:0 %></td>
                    <td class="text-right align-middle"><% form.delivery_before_vat | number:0 %></td>
                    <td class="text-right align-middle"><% form.delivery_vat | number:0 %></td>
                    <td class="text-right align-middle"><% form.delivery_after_vat | number:0 %></td>
                </tr>
                <tr class="text-bold">
                    <td colspan="2" class="text-center"><b>Tổng cộng</b></td>
                    <td class="text-right"><% form.total_cost %></td>
                    <td class="text-right"><% form.total_extra | number:0 %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% form.total_discount | number:0 %></td>
                    <td class="text-right"><% form.total_before_vat | number:0 %></td>
                    <td class="text-right"><% form.total_vat | number:0 %></td>
                    <td class="text-right"><% form.total_after_vat | number:0 %></td>
                </tr>
                <tr>
                    <td colspan="5" class="text-center"></td>
                    <td colspan="2" class="text-center text-bold">Giá trị trước điều chỉnh</td>
                    <td class="text-right text-bold" colspan="2"><% form.total_before_adjustment | number:0 %></td>
                </tr>
                <tr>
                    <td colspan="5" class="text-center"></td>
                    <td colspan="2" class="text-center text-bold">Giá trị sau điều chỉnh</td>
                    <td class="text-right text-bold" colspan="2"><% form.total_after_adjustment | number:0 %></td>
                </tr>
                <!-- <tr ng-if="form.has_vat">
                    <td colspan="5" class="text-center"></td>
                    <td colspan="2" class="text-center text-bold">Thuế TNCN tạm tính</td>
                    <td class="text-right text-bold" colspan="2">
                        <span ng-if="form.isShow">(<% form.vat_extra_cost_percent | my_number %>%) <% form.vat_extra_cost | number %></span>
                        <input-group-percent percent="form.vat_extra_cost_percent" ng-if="!form.isShow"
                                             value="form.adjustment_price_before_vat"
                                             amount="form.vat_extra_cost"></input-group-percent>
                    </td>
                </tr> -->
                <tr>
                    <td colspan="5" class="text-center"></td>
                    <td colspan="2" class="text-center text-bold">Thưởng NVKD</td>
                    <td class="text-right text-bold"><% form.total_market_costs_percent | my_number:0 %>%</td>
                    <td class="text-right text-bold"><% form.total_market_costs | number:0 %></td>
                </tr>
                <tr ng-repeat="market_cost in form.market_costs track by $index">
                    <td colspan="5" class="text-center"></td>
                    <td colspan="2">Thưởng NVKD <% $index+1 %></td>
                    <td class="text-right"><% (market_cost._amount ? market_cost._amount : market_cost.amount) / form.cost_for_commission * 100 | my_number %>%</td>
                    <td class="text-right">
                        <span ng-if="form.isShow"><% market_cost.amount | number:0 %></span>
                        <input class="form-control text-right" type="text" ng-if="!form.isShow"
                               ng-model="market_cost.amount">
                    </td>
                </tr>
                <tr ng-if="!form.isShow">
                    <td colspan="5" class="text-center"></td>
                    <td colspan="" class="text-right" ng-click="form.addMarketCost()"><button class="btn btn-sm btn-primary"><i class="fa fa-plus-circle"></i></button></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
