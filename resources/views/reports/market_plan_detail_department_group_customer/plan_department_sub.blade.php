<table class="table table-condensed table-bordered table-head-border table-striped">
    <thead class="sticky-thead">
        <tr>
            <th rowspan="2">STT</th>
            <th class="space-normal" rowspan="2">Phòng ban/Bộ phận</th>
            <th class="space-normal" rowspan="2">Chỉ tiêu</th>
            <th class="space-normal" colspan="2">Báo giá hàng hóa</th>
            <th class="space-normal" colspan="2">Báo giá dịch vụ</th>
            <th class="space-normal" colspan="2">Tổng cộng</th>
        </tr>
        <tr>
            <th class="space-normal">SL</th>
            <th class="space-normal">Giá trị</th>
            <th class="space-normal">SL</th>
            <th class="space-normal">Giá Trị</th>
            <th class="space-normal">SL</th>
            <th class="space-normal">Giá Trị</th>
        </tr>
        <tr class="text-bold-small">
            <th rowspan="3" colspan="2" class="text-center v-align-middle">Tổng cộng <span
                ng-if="!loading.search && datas && datas.length"
                style="color:blue"> ( <% summary.total_number_customers %> khách )</span></th>
            <th class="v-align-middle text-left">Kế hoạch</th>
            <th class="v-align-middle text-right"><% summary.product_order_quantity | my_number %></th>
            <th class="v-align-middle text-right"><% summary.product_order_quantity_value | my_number %></th>
            <th class="v-align-middle text-right"><% summary.service_order_quantity | my_number %></th>
            <th class="v-align-middle text-right"><% summary.service_order_quantity_value | my_number %></th>
            <th class="v-align-middle text-right"><% summary.total_order_quantity | my_number %></th>
            <th class="v-align-middle text-right"><% summary.total_order_quantity_value | my_number %></th>
        </tr>
        <tr class="text-bold-small">
            <th class="v-align-middle text-left">Thực hiện</th>
            <th class="v-align-middle text-right"><% summary.e_product_order_quantity | my_number %></th>
            <th class="v-align-middle text-right"><% summary.e_product_order_quantity_value | my_number %></th>
            <th class="v-align-middle text-right"><% summary.e_service_order_quantity | my_number %></th>
            <th class="v-align-middle text-right"><% summary.e_service_order_quantity_value | my_number %></th>
            <th class="v-align-middle text-right"><% summary.e_total_order_quantity | my_number %></th>
            <th class="v-align-middle text-right"><% summary.e_total_order_quantity_value | my_number %></th>
        </tr>
        <tr>
            <th class="v-align-middle text-left">Tỷ lệ hoàn thành</th>
            <th class="v-align-middle text-right"><% summary.per_product_order_quantity | my_number %>%</th>
            <th class="v-align-middle text-right"><% summary.per_product_order_quantity_value | my_number %>%</th>
            <th class="v-align-middle text-right"><% summary.per_service_order_quantity | my_number %>%</th>
            <th class="v-align-middle text-right"><% summary.per_service_order_quantity_value | my_number %>%</th>
            <th class="v-align-middle text-right"><% summary.per_total_order_quantity | my_number %>%</th>
            <th class="v-align-middle text-right"><% summary.per_total_order_quantity_value | my_number %>%</th>
        </tr>
    </thead>
    <tbody>
        <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(d, data) in datas track by $index">
            <td class="text-left v-align-middle" rowspan="3"><b><% ((current.page - 1) * per_page) + d + 1 %></b></td>
            <td class="text-left v-align-middle" rowspan="3"><b><% data.name %><span
                ng-if="!loading.search && datas && datas.length"
                style="color:blue"> ( <% data.number_customer %> khách )</span></b></td>
            <td class="v-align-middle"><b>Kế hoạch</b></td>
            <td class="v-align-middle text-right"><b><% data.product_order_quantity  %></b></td>
            <td class="v-align-middle text-right"><b><% data.product_order_quantity_value  %></b></td>
            <td class="v-align-middle text-right"><b><% data.service_order_quantity  %></b></td>
            <td class="v-align-middle text-right"><b><% data.service_order_quantity_value  %></b></td>
            <td class="v-align-middle text-right"><b><% data.total_order_quantity  %></b></td>
            <td class="v-align-middle text-right"><b><% data.total_order_quantity_value   %></b></td>
        </tr>
        <tr>
            <td class="v-align-middle"><b>Thực hiện</b></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(data.quotations_id)"><b><% data.e_product_order_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% data.e_product_order_quantity_value %></b></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',data.wr_id)"><b><% data.e_service_order_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% data.e_service_order_quantity_value %></b></td>
            <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(data.quotations_id,data.wr_id)"><% data.e_total_order_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% data.e_total_order_quantity_value %></b></td>
        </tr>
        <tr>
            <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
            <td
                class="v-align-middle text-right <% (data.per_product_order_quantity < 100) ? 'color-red' : 'color-black' %>">
                <b><% data.per_product_order_quantity | my_number %>%</b></td>
            <td
                class="v-align-middle text-right <% (data.per_product_order_quantity_value < 100) ? 'color-red' : 'color-black' %>">
                <b><% data.per_product_order_quantity_value | my_number %>%</b></td>
            <td
                class="v-align-middle text-right <% (data.per_service_order_quantity < 100) ? 'color-red' : 'color-black' %>">
                <b><% data.per_service_order_quantity | my_number %>%</b></td>
            <td
                class="v-align-middle text-right <% (data.per_service_order_quantity_value < 100) ? 'color-red' : 'color-black' %>">
                <b><% data.per_service_order_quantity_value | my_number %>%</b></td>
            <td
                class="v-align-middle text-right <% (data.per_total_order_quantity < 100) ? 'color-red' : 'color-black' %>">
                <b><% data.per_total_order_quantity | my_number %>%</b></td>
            <td
                class="v-align-middle text-right <% (data.per_total_order_quantity_value < 100) ? 'color-red' : 'color-black' %>">
                <b><% data.per_total_order_quantity_value | my_number %>%</b></td>
        </tr>
        <tr style="color:blue" ng-if="!loading.search && datas && datas.length"
            ng-repeat-start="(ek, e) in data.employee">
            <td class="text-left v-align-middle" rowspan="3"><b><% ((current.page - 1) * per_page) + d + 1 %>.<% ek + 1 %></b></td>
            <td class="text-left v-align-middle" rowspan="3">
                <b><% e.fullname %>
                    <span
                    ng-if="!loading.search && datas && datas.length"
                    style="color:blue"> ( <% e.number_customer %> khách )</span></b>
            </td>
            <td class="v-align-middle"><b>Kế hoạch</b></td>
            <td class="v-align-middle text-right"><b><% e.product_order_quantity  %></b></td>
            <td class="v-align-middle text-right"><b><% e.product_order_quantity_value  %></b></td>
            <td class="v-align-middle text-right"><b><% e.service_order_quantity  %></b></td>
            <td class="v-align-middle text-right"><b><% e.service_order_quantity_value  %></b></td>
            <td class="v-align-middle text-right"><b><% e.total_order_quantity  %></b></td>
            <td class="v-align-middle text-right"><b><% e.total_order_quantity_value  %></b></td>
        </tr>
        <tr style="color:blue">
            <td class="v-align-middle"><b>Thực hiện</b></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(e.quotations_id)"><b><% e.e_product_order_quantity %></b></span></td>
        <td class="v-align-middle text-right"><b><% e.e_product_order_quantity_value %></b></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',e.wr_id)"><b><% e.e_service_order_quantity %></b></span></td>
        <td class="v-align-middle text-right"><b><% e.e_service_order_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(e.quotations_id,e.wr_id)"><% e.e_total_order_quantity %></b></span></td>
        <td class="v-align-middle text-right"><b><% e.e_total_order_quantity_value %></b></td>
        </tr>
        <tr style="color:blue">
            <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
            <td class="v-align-middle text-right <% (e.per_product_order_quantity < 100) ? 'color-red' : '' %>">
                <b><% e.per_product_order_quantity | my_number %>%</b></td>
            <td class="v-align-middle text-right <% (e.per_product_order_quantity_value < 100) ? 'color-red' : '' %>">
                <b><% e.per_product_order_quantity_value | my_number %>%</b></td>
            <td class="v-align-middle text-right <% (e.per_service_order_quantity < 100) ? 'color-red' : '' %>">
                <b><% e.per_service_order_quantity | my_number %>%</b></td>
            <td class="v-align-middle text-right <% (e.per_service_order_quantity_value < 100) ? 'color-red' : '' %>">
                <b><% e.per_service_order_quantity_value | my_number %>%</b></td>
            <td class="v-align-middle text-right <% (e.per_total_order_quantity < 100) ? 'color-red' : '' %>">
                <b><% e.per_total_order_quantity | my_number %>%</b></td>
            <td class="v-align-middle text-right <% (e.per_total_order_quantity_value < 100) ? 'color-red' : '' %>">
                <b><% e.per_total_order_quantity_value | my_number %>%</b></td>
        </tr>

        <tr ng-if="!loading.search && datas && datas.length && form.expand"
            ng-repeat-start="(gck, gc) in e.group_customer">
            <td class="text-left v-align-middle" rowspan="3"><% ((current.page - 1) * per_page) + d + 1 %>.<% ek + 1 %>.<% gck + 1 %></td>
            <td class="text-left v-align-middle" rowspan="3">
               <b> <% gc.name %> <span
                ng-if="!loading.search && datas && datas.length"
                style="color:blue"> ( <% gc.number_customer %> khách )</span></b>
            </td>
            <td class="v-align-middle">Kế hoạch</td>
            <td class="v-align-middle text-right"><% gc.product_order_quantity  %></td>
            <td class="v-align-middle text-right"><% gc.product_order_quantity_value  %></td>
            <td class="v-align-middle text-right"><% gc.service_order_quantity  %></td>
            <td class="v-align-middle text-right"><% gc.service_order_quantity_value  %></td>
            <td class="v-align-middle text-right"><% gc.total_order_quantity  %></td>
            <td class="v-align-middle text-right"><% gc.total_order_quantity_value  %></td>
        </tr>
        <tr ng-if="!loading.search && datas && datas.length && form.expand">
            <td class="v-align-middle">Thực hiện</td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(gc.quotations_id)"><b><% gc.e_product_order_quantity %></b></span></td>
        <td class="v-align-middle text-right"><b><% gc.e_product_order_quantity_value %></b></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',gc.wr_id)"><b><% gc.e_service_order_quantity %></b></span></td>
        <td class="v-align-middle text-right"><b><% gc.e_service_order_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(gc.quotations_id,gc.wr_id)"><% gc.e_total_order_quantity %></b></span></td>
        <td class="v-align-middle text-right"><b><% gc.e_total_order_quantity_value %></b></td>
        </tr>
        <tr ng-if="!loading.search && datas && datas.length && form.expand">
            <td class="v-align-middle">Hoàn thành</td>
            <td class="v-align-middle text-right <% (gc.per_product_order_quantity < 100) ? 'color-red' : '' %>">
                <% gc.per_product_order_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (gc.per_product_order_quantity_value < 100) ? 'color-red' : '' %>">
                <% gc.per_product_order_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (gc.per_service_order_quantity < 100) ? 'color-red' : '' %>">
                <% gc.per_service_order_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (gc.per_service_order_quantity_value < 100) ? 'color-red' : '' %>">
                <% gc.per_service_order_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (gc.per_total_order_quantity < 100) ? 'color-red' : '' %>">
                <% gc.per_total_order_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (gc.per_total_order_quantity_value < 100) ? 'color-red' : '' %>">
                <% gc.per_total_order_quantity_value | my_number %>%</td>
        </tr>
        <tr ng-if="!loading.search && datas && datas.length && form.expand" ng-repeat-start="(ck, c) in gc.customer">
            <td class="text-left v-align-middle" rowspan="3"><% ((current.page - 1) * per_page) + d + 1 %>.<% ek + 1 %>.<% gck + 1 %>.<% ck + 1 %>
            </td>
            <td class="text-left v-align-middle" rowspan="3">
               <% c.customer_code  ? c.customer_code + ' - ' + c.customer_name : '' %>
            </td>
            <td class="v-align-middle">Kế hoạch</td>
            <td class="v-align-middle text-right"><% c.product_order_quantity  %></td>
            <td class="v-align-middle text-right"><% c.product_order_quantity_value  %></td>
            <td class="v-align-middle text-right"><% c.service_order_quantity  %></td>
            <td class="v-align-middle text-right"><% c.service_order_quantity_value  %></td>
            <td class="v-align-middle text-right"><% c.total_order_quantity  %></td>
            <td class="v-align-middle text-right"><% c.total_order_quantity_value  %></td>
        </tr>
        <tr ng-if="!loading.search && datas && datas.length && form.expand">
            <td class="v-align-middle">Thực hiện</td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(c.quotations_id)"><b><% c.e_product_order_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% c.e_product_order_quantity_value %></b></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',c.wr_id)"><b><% c.e_service_order_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% c.e_service_order_quantity_value %></b></td>
            <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(c.quotations_id,c.wr_id)"><% c.e_total_order_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% c.e_total_order_quantity_value %></b></td>
        </tr>
        <tr ng-if="!loading.search && datas && datas.length && form.expand">
            <td class="v-align-middle">Hoàn thành</td>
            <td class="v-align-middle text-right <% (c.per_product_order_quantity < 100) ? 'color-red' : '' %>">
                <% c.per_product_order_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (c.per_product_order_quantity_value < 100) ? 'color-red' : '' %>">
                <% c.per_product_order_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (c.per_service_order_quantity < 100) ? 'color-red' : '' %>">
                <% c.per_service_order_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (c.per_service_order_quantity_value < 100) ? 'color-red' : '' %>">
                <% c.per_service_order_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (c.per_total_order_quantity < 100) ? 'color-red' : '' %>">
                <% c.per_total_order_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (c.per_total_order_quantity_value < 100) ? 'color-red' : '' %>">
                <% c.per_total_order_quantity_value | my_number %>%</td>
        </tr>
        <tr ng-repeat-end></tr>
        <tr ng-repeat-end></tr>
        <tr ng-repeat-end></tr>
        <tr ng-repeat-end></tr>

        <tr ng-if="loading.search">
            <td colspan="16"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
        </tr>
        <tr ng-if="!loading.search && (!datas || !datas.length)">
            <td colspan="16">Chưa có dữ liệu</td>
        </tr>
    </tbody>
</table>
