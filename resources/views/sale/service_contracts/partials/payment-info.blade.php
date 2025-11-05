<table class="table table-hover table-condensed table-bordered table-head-border">
    <thead>
    <tr>
        <td></td>
        <th style="width: 250px">Thành tiền</th>
        <th style="width: 150px">Doanh số vượt trội</th>
        <th colspan="2" style="width: 300px">Giảm giá</th>
        <th style="width: 300px">Thành tiền sau giảm giá</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td class="text-center align-middle">Gói dịch vụ</td>
        <td class="text-right align-middle"><% (form.work_price) | number:0 %></td>
        <td class="text-right align-middle"></td>
        <td class="text-right" style="width: 130px"><% ((form.service_item_discount) / form.work_price * 100) | my_number %>%</td>
        <td class="text-right" style="width: 130px"><% form.service_item_discount | number %></td>
        <td class="text-right align-middle"><% (form.work_price -  form.service_item_discount) | number %></td>
    </tr>
    <tr>
        <td class="text-center">Hàng hóa</td>
        <td class="text-right"><% form.product_price | number  %></td>
        <td class="text-right"><% (form.products_extra) | number  %></td>
        <td class="text-right" style="width: 130px"><% ((form.products_discount / (form.product_price + form.products_extra) * 100 )) | my_number %>%</td>
        <td class="text-right" style="width: 130px"><% (form.products_discount) | number %></td>
        <td class="text-right"><% form.products_after_discount | number  %></td>
    </tr>
    <tr>
        <td class="text-center">Dịch vụ đi kèm</td>
        <td class="text-right"><% form.revenue_cost_price | number  %></td>
        <td class="text-right"><% (form.revenue_costs_extra) | number  %></td>
        <td class="text-right" style="width: 130px"><% ((form.revenue_costs_discount / (form.revenue_cost_price + form.revenue_costs_extra) * 100 )) | my_number %>%</td>
        <td class="text-right" style="width: 130px"><% (form.revenue_costs_discount) | number %></td>
        <td class="text-right"><% form.revenue_costs_after_discount | number  %></td>
    </tr>
    <tr>
        <td class="text-center">Chi phí khác</td>
        <td class="text-right"><% form.cost_price | number  %></td>
        <td class="text-right"><% (form.costs_extra) | number  %></td>
        <td class="text-right"><% ((form.costs_discount / (form.cost_price + form.costs_extra) * 100 )) | my_number %>%</td>
        <td class="text-right"><% (form.costs_discount)  | number%></td>
        <td class="text-right"><% form.costs_after_discount | number  %></td>
    </tr>
    <tr>
{{--        <td class="text-center align-middle">Vận chuyển</td>--}}
{{--        <td class="text-right align-middle"><input class="form-control text-right" ng-disabled="form.mode == 'show'"--}}
{{--                                                   ng-model="form.delivery_cost" type="text"></td>--}}
{{--        <td class="text-right align-middle">--}}
{{--            <input class="form-control text-right" ng-disabled="form.mode == 'show'"--}}
{{--                   ng-model="form.delivery_cost_extra" type="text">--}}
{{--        </td>--}}
{{--        <td class="text-right align-middle" colspan="2">--}}
{{--            <input-group-percent percent="form.delivery_cost_discount_percent"--}}
{{--                                 value="form.delivery_cost_after_extra" disabled="form.mode == 'show'"--}}
{{--                                 amount="form.delivery_cost_discount"></input-group-percent>--}}
{{--        </td>--}}
{{--        <td class="text-right align-middle"><% form.delivery_cost | number %></td>--}}

        <td class="text-center align-middle">Vận chuyển</td>
        <td class="text-right align-middle"><input class="form-control text-right" ng-disabled="form.mode == 'show'"
                                                   ng-model="form.delivery_cost" type="text"></td>
        <td class="text-right align-middle">
            <input class="form-control text-right" ng-disabled="form.mode == 'show'"
                   ng-model="form.delivery_cost_extra" type="text">
        </td>
        <td class="text-right align-middle" colspan="2">
            <input-group-percent percent="form.delivery_cost_discount_percent"
                                 value="form.delivery_cost_after_extra" disabled="form.mode == 'show'"
                                 amount="form.delivery_cost_discount"></input-group-percent>
        </td>
        <td class="text-right align-middle"><% form.delivery_cost_after_discount | number %></td>
    </tr>
    <tr class="text-bold">
        <td class="text-center align-middle">Tổng cộng</td>
        <td class="text-right align-middle"><% form.total_price | number:0 %></td>
        <td class="text-right align-middle"><% form.total_extra_cost | number:0 %> (<% (form.total_extra_cost / form.total_price * 100) | number:2 %>%)</td>
        <td class="text-right align-middle" colspan="2"><% form.total_sale_invoice | number %></td>
        <td class="text-right align-middle"><% form.cost_before_vat | number %></td>
    </tr>
    <tr class="text-bold">
        <td colspan="3"></td>
        <td class="text-center align-middle" colspan="2">Tổng trước thuế</td>
        <td class="text-right align-middle"><% form.cost_before_vat | number %></td>
    </tr>
    <tr>
        <td class="text-center align-middle">Thuế Doanh số vượt trội</td>
        <td class="text-right align-middle">
            <input-group-percent percent="form.vat_extra_cost_percent"
                                 value="form.total_extra_cost" disabled="form.mode == 'show'"
                                 amount="form.vat_extra_cost"></input-group-percent>
        </td>
        <td></td>
        <td class="text-center align-middle text-bold" colspan="2">VAT (<% form.vat_percent | my_number %>%)</td>
        <td class="text-right text-bold">
            <% form.vat_cost | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center align-middle">Thưởng NVKD</td>
        <td class="text-right align-middle">
            <input-group-percent percent="form.commission_cost_percent"
                                 value="form.cost_for_commission" disabled="form.mode == 'show'"
                                 amount="form.commission_cost"></input-group-percent>
        </td>
        <td></td>
        <td class="text-center text-bold align-middle" colspan="2">Tổng sau thuế</td>
        <td class="text-right text-bold align-middle"><% form.payed_cost | number %></td>
    </tr>
    </tbody>
</table>
