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
                    <th>STT</th>
                    <th>Nhóm</th>
                    <th>Thành tiền</th>
                    <th>Thuế VAT</th>
                    <th>Thành tiền sau thuế</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="text-center">I</td>
                    <td><strong>Hàng hóa</strong></td>
                    <td class="text-right"><% form.total_product_before_vat | number %></td>
                    <td class="text-right"><% form.total_product_vat | number %></td>
                    <td class="text-right"><% form.total_product_after_vat | number %></td>
                </tr>
                <tr>
                    <td class="text-center">II</td>
                    <td><strong>Dịch vụ đi kèm</strong></td>
                    <td class="text-right"><% form.total_revenue_before_vat | number %></td>
                    <td class="text-right"><% form.total_revenue_vat | number %></td>
                    <td class="text-right"><% form.total_revenue_after_vat | number %></td>
                </tr>
                <tr class="align-middle" ng-if="!form.isShow">
                    <td class="text-center align-middle">III</td>
                    <td class="align-middle"><strong>Vận chuyển</strong></td>
                    <td class="text-right">
                        <div class="input-group mb-0">
                            <input type="text" class="form-control text-right"
                                   ng-model="form.delivery_cost" ng-class="{'is-invalid': hasErr && errors['delivery_cost']}">
                            <span class="input-group-addon tip"
                                  data-toggle="tooltip" title=""
                                  data-original-title="Dự tính chi phí vận chuyển"
                                  ng-click="showModalCalculateDeliveryCost()">
                                <i class="fa fa-calculator"></i>
                            </span>
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="hasErr && errors['delivery_cost']">
                            <strong><% errors['delivery_cost'][0] %></strong>
                        </span>
                    </td>
                    <td class="text-right" style="width: 300px">
                        <input-group-percent percent="form.delivery_vat_percent"
                                             value="form._delivery_cost"
                                             disabled="form.mode == 'show'"
                                             amount="form.delivery_vat"></input-group-percent>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['delivery_vat_percent'][0] %></strong>
                        </span>
                    </td>
                    <td class="text-right align-middle"><% form.delivery_after_vat | number %></td>
                </tr>
                <tr class="align-middle" ng-if="form.isShow">
                    <td class="text-center align-middle">III</td>
                    <td class="align-middle"><strong>Vận chuyển</strong></td>
                    <td class="text-right align-middle"><% form.delivery_before_vat | number %></td>
                    <td class="text-right align-middle"><% form.delivery_vat | number %></td>
                    <td class="text-right align-middle"><% form.delivery_after_vat | number %></td>
                </tr>
                <tr class="text-bold">
                    <td colspan="2" class="text-center"><b>Tổng cộng</b></td>
                    <td class="text-right"><% form.total_before_vat | number %></td>
                    <td class="text-right"><% form.total_vat | number %></td>
                    <td class="text-right"><% form.total_after_vat | number %></td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center"></td>
                    <td colspan="1" class="text-center text-bold">Chi phí thị trường</td>
                    <td class="text-right text-bold"><% form.total_market_costs_percent | my_number %>%</td>
                    <td class="text-right text-bold"><% form.total_market_costs | number %></td>
                </tr>
                <tr ng-repeat="market_cost in form.market_costs track by $index">
                    <td colspan="2" class="text-center"></td>
                    <td colspan="1">Chi phí thị trường <% $index+1 %></td>
                    <td class="text-right"><% (market_cost._amount ? market_cost._amount : market_cost.amount) / form.cost_for_commission * 100 | my_number %>%</td>
                    <td class="text-right">
                        <span ng-if="form.isShow"><% market_cost.amount %></span>
                        <input class="form-control text-right" type="text" ng-if="!form.isShow"
                               ng-model="market_cost.amount">
                    </td>
                </tr>
                <tr ng-if="!form.isShow">
                    <td colspan="2" class="text-center"></td>
                    <td colspan="" class="text-right" ng-click="form.addMarketCost()"><button class="btn btn-sm btn-primary"><i class="fa fa-plus-circle"></i></button></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
