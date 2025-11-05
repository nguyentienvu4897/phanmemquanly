
<table class="table table-hover table-condensed table-bordered table-head-border">
    <thead>
    <tr>
        <td style="width: 20%"></td>
        <th style="width: 20%">Thành tiền</th>
        <th style="width: 20%">Doanh số vượt trội</th>
        <th style="width: 20%" colspan="2">Giảm giá</th>
        <th style="width: 20%">Thành tiền sau giảm giá</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td class="text-center align-middle">Hàng hóa</td>
        <td class="text-right align-middle"><% form.support_accounting.price_product | number:0 %></td>
        <td class="text-right align-middle"><% form.support_accounting.extra_product | number:0.0-0 %></td>
        <td class="text-right"><% (form.support_accounting.discount_product / (str2Number(form.support_accounting.price_product) + str2Number(form.support_accounting.extra_product)) * 100) | my_number %>%</td>
        <td class="text-right"><% form.support_accounting.discount_product | number:0 %></td>
        <td class="text-right align-middle"><% form.support_accounting.before_vat_product | number:0 %></td>
    </tr>
    <tr ng-if="form.support_accounting.price_service_pack">
        <td class="text-center">Gói dịch vụ</td>
        <td class="text-right align-middle"><% form.support_accounting.price_service_pack | number:0 %></td>
        <td class="text-right align-middle"><% form.support_accounting.extra_service_pack | number:0 %></td>
        <td class="text-right"><% (form.support_accounting.discount_service_pack / (str2Number(form.support_accounting.price_service_pack) + str2Number(form.support_accounting.extra_service_pack)) * 100) | my_number %>%</td>
        <td class="text-right"><% form.support_accounting.discount_service_pack | number:0 %></td>
        <td class="text-right"><% form.support_accounting.before_vat_service_pack | number  %></td>
    </tr>
    <tr>
        <td class="text-center">Dịch vụ đi kèm</td>
        <td class="text-right align-middle"><% form.support_accounting.price_repair_service | number:0 %></td>
        <td class="text-right align-middle"><% form.support_accounting.extra_repair_service | number:0 %></td>
        <td class="text-right"><% (form.support_accounting.discount_repair_service / (str2Number(form.support_accounting.price_repair_service) + str2Number(form.support_accounting.extra_repair_service)) * 100) | my_number %>%</td>
        <td class="text-right"><% form.support_accounting.discount_repair_service | number:0 %></td>
        <td class="text-right"><% form.support_accounting.before_vat_repair_service | number  %></td>
    </tr>
    <tr>
        <td class="text-center">Chi phí khác</td>
        <td class="text-right align-middle"><% form.support_accounting.price_other_cost | number:0 %></td>
        <td class="text-right align-middle"><% form.support_accounting.extra_other_cost | number:0 %></td>
        <td class="text-right"><% (form.support_accounting.discount_other_cost / (str2Number(form.support_accounting.price_other_cost) + str2Number(form.support_accounting.extra_other_cost)) * 100) | my_number %>%</td>
        <td class="text-right"><% form.support_accounting.discount_other_cost | number:0 %></td>
        <td class="text-right"><% form.support_accounting.before_vat_other_cost | number:0  %></td>
    </tr>
    <tr>
        <td class="text-center align-middle">Vận chuyển</td>
        <td class="text-right align-middle"><% form.support_accounting.price_delivery_cost | number:0 %></td>
        <td class="text-right align-middle"><% form.support_accounting.extra_delivery_cost | number:0 %></td>
        <td class="text-right"><% (form.support_accounting.discount_delivery_cost / (str2Number(form.support_accounting.price_delivery_cost) + str2Number(form.support_accounting.extra_delivery_cost)) * 100) | my_number %>%</td>
        <td class="text-right"><% form.support_accounting.discount_delivery_cost | number:0 %></td>
        <td class="text-right"><% form.support_accounting.before_vat_delivery_cost | number:0  %></td>
    </tr>
    <tr class="text-bold">
        <td class="text-center align-middle">Tổng cộng</td>
        <td class="text-right align-middle"><% (str2Number(form.support_accounting.price_product) + str2Number(form.support_accounting.price_repair_service) + str2Number(form.support_accounting.price_other_cost) + str2Number(form.support_accounting.price_delivery_cost))  | number:0 %></td>
        <td class="text-right align-middle"><% form.support_accounting.extra_total | number:0 %> (<% (form.support_accounting.extra_total / form.support_accounting.price_total * 100) | number:2 %>%)</td>
        <td class="text-right align-middle" colspan="2"><% form.support_accounting.discount_total | number:0 %></td>
        <td class="text-right align-middle"><% form.support_accounting.before_vat_total | number:0 %></td>
    </tr>
    <tr class="text-bold">
        <td colspan="3"></td>
        <td class="text-center align-middle" colspan="2">Tổng trước thuế</td>
        <td class="text-right align-middle"><% form.support_accounting.before_vat_total | number:0 %></td>
    </tr>
    <tr>
        <td colspan="3"></td>
        <td class="text-center align-middle text-bold" colspan="2">VAT (<% (form.contract.vat_percent || form.service_contract.vat_percent || form.firm_contract.vat_percent)  | my_number %>%)</td>
        <td class="text-right text-bold">
            <% (form.contract.vat_cost || form.service_contract.vat_cost || form.project_contract.total_vat_cost || form.firm_contract.total_vat ) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center align-middle">Thưởng NVKD</td>
        <td class="text-right align-middle">
            <input-group-percent percent="form.support_accounting.commission_cost_percent"
                                 disabled="true"
                                 amount="form.support_accounting.commission_cost"></input-group-percent>
        </td>
        <td></td>
        <td class="text-center text-bold align-middle" colspan="2">Tổng sau thuế</td>
        <td class="text-right text-bold align-middle"><% (form.contract.payed_cost || form.service_contract.payed_cost || form.project_contract.payed_cost || form.firm_contract.total_after_vat) | number:0 %></td>
    </tr>
    </tbody>
</table>
