<table class="table table-hover table-condensed table-bordered table-head-border">
    <thead>
    <tr>
        <td></td>
        <th >Thành tiền</th>
        <th colspan="2">Giảm giá</th>
        <th >Thành tiền sau giảm giá</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td class="text-center align-middle">Hàng hóa</td>
        <td class="text-right align-middle"><% (form.total_cost - form.discount) | number:0 %></td>
        <td class="text-right" style="width: 300px" colspan="2">
            <input-group-percent percent="form.sale_invoice_percent"
                                 value="form.cost_after_commission"
                                 disabled="form.mode == 'show'"
                                 amount="form.sale_invoice"></input-group-percent>
        </td>
        <td class="text-right align-middle"><% form.cost_after_sale | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center">Dịch vụ đi kèm</td>
        <td class="text-right"><% form.sum_revenue_cost_before_discount | number  %></td>
        <td class="text-right" style="width: 130px"><% ((form.sum_revenue_cost_before_discount - form.sum_revenue_cost_after_discount) / form.sum_revenue_cost_before_discount * 100) | my_number %>%</td>
        <td class="text-right" style="width: 130px"><% (form.sum_revenue_cost_before_discount - form.sum_revenue_cost_after_discount) | number%></td>
        <td class="text-right"><% form.sum_revenue_cost_after_discount | number  %></td>
    </tr>
    <tr>
        <td class="text-center">Chi phí khác</td>
        <td class="text-right"><% form.sum_cost_before_discount | number  %></td>
        <td class="text-right"><% ((form.sum_cost_before_discount - form.sum_cost_after_discount) / form.sum_cost_before_discount * 100)  | my_number %>%</td>
        <td class="text-right"><% ((form.sum_cost_before_discount - form.sum_cost_after_discount)) | my_number
            %></td>
        <td class="text-right"><% form.sum_cost_after_discount | number  %></td>
    </tr>
    <tr>
        <td class="text-center align-middle">Vận chuyển</td>
        <td class="text-right align-middle"><% form.delivery_cost | number:0 %></td>
        <td class="text-right align-middle" style="width: 300px" colspan="2">
            <input-group-percent percent="form.delivery_cost_discount_percent"
                                 value="form.delivery_cost" disabled="form.mode == 'show'"
                                 amount="form.delivery_cost_discount"></input-group-percent>
        </td>
        <td class="text-right align-middle"><% form.delivery_cost_after_discount | number:0 %></td>
    </tr>
    <tr class="text-bold">
        <td class="text-center align-middle">Tổng cộng</td>
        <td class="text-right align-middle"><% form.total_amount | number:0 %></td>
        <td class="text-right align-middle" colspan="2"><% form.total_discount_amount | number:0 %></td>
        <td class="text-right align-middle"><% form.cost_before_vat | number:0 %></td>
    </tr>
    <tr class="text-bold">
        <td colspan="2"></td>
        <td class="text-center align-middle" colspan="2">Tổng trước thuế</td>
        <td class="text-right align-middle"><% form.cost_before_vat | number:0 %></td>
    </tr>

    <tr>
        <td class="text-center align-middle">Thưởng NVKD</td>
        <td class="text-right align-middle">
            <input-group-percent percent="form.commission_cost_percent"
                                 value="form.cost_for_commission" disabled="form.mode == 'show'"
                                 amount="form.commission_cost"></input-group-percent>
        </td>
        <td class="text-center align-middle text-bold" colspan="2">VAT (<% form.vat_percent | my_number %>%)</td>
        <td class="text-right text-bold">
            <% form.vat_cost | number:0 %>
        </td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td class="text-center text-bold align-middle" colspan="2">Tổng sau thuế</td>
        <td class="text-right text-bold align-middle"><% form.payed_cost | number:0 %></td>
    </tr>

    </tbody>
</table>

