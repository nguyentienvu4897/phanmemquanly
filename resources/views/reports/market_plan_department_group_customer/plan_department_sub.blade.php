<table class="table table-condensed table-bordered table-head-border table-striped">
    <thead class="sticky-thead">
    <tr>
        <th rowspan="2">STT</th>
        <th class="space-normal" rowspan="2">Khách hàng</th>
        <th class="space-normal" rowspan="2">Chỉ tiêu</th>
        <th class="space-normal" colspan="2">Báo giá hàng hóa</th>
        <th class="space-normal" colspan="2">Báo giá dịch vụ</th>
        <th class="space-normal" colspan="2">Tổng cộng</th>
    </tr>
    <tr>
        <th class="space-normal" ng-click="sortTable('product_order_quantity')">SL
            <i ng-if="sortColumn == 'product_order_quantity'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'product_order_quantity'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('product_order_quantity_value')">Giá trị
            <i ng-if="sortColumn == 'product_order_quantity_value'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'product_order_quantity_value'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('service_order_quantity')">SL
            <i ng-if="sortColumn == 'service_order_quantity'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'service_order_quantity'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('service_order_quantity_value')">Giá Trị
            <i ng-if="sortColumn == 'service_order_quantity_value'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'service_order_quantity_value'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('total_order_quantity')">SL
            <i ng-if="sortColumn == 'total_order_quantity'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_order_quantity'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('total_order_quantity_value')">Giá Trị
            <i ng-if="sortColumn == 'total_order_quantity'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_order_quantity'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
    </tr>
    <tr class="text-bold-small">
        <th rowspan="3" colspan="2" class="text-center v-align-middle">Tổng cộng <span style="color:blue">(<% summary.number_customer | my_number %> khách)</span></th>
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
    <tr class="font-size-lg" ng-if="!loading.search && datas && datas.length" ng-repeat-start="(d, data) in datas track by $index">
        <td class="text-left v-align-middle" rowspan="3"><b><% d + 1 %></b></td>
        <td class="text-left v-align-middle" rowspan="3"><b><% data.name %> <span style="color:blue">(<% data.number_customer %> khách)</span></b></td>
        <td class="v-align-middle"><b>Kế hoạch</b></td>
        <td class="v-align-middle text-right"><b><% data.product_order_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% data.product_order_quantity_value  %></b></td>
        <td class="v-align-middle text-right"><b><% data.service_order_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% data.service_order_quantity_value  %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_order_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_order_quantity_value   %></b></td>
    </tr>
    <tr class="font-size-lg" ng-if="!loading.search && datas && datas.length">
        <td class="v-align-middle"><b>Thực hiện</b></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(data.quotations_id)"><b><% data.e_product_order_quantity %></b></span></td>
        <td class="v-align-middle text-right"><b><% data.e_product_order_quantity_value %></b></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',data.wr_id)"><b><% data.e_service_order_quantity %></b></span></td>
        <td class="v-align-middle text-right"><b><% data.e_service_order_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(data.quotations_id,data.wr_id)"><% data.e_total_order_quantity %></b></span></td>
        <td class="v-align-middle text-right"><b><% data.e_total_order_quantity_value %></b></td>
    </tr>
    <tr class="font-size-lg" ng-if="!loading.search && datas && datas.length">
        <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
        <td class="v-align-middle text-right <% (data.per_product_order_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_product_order_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_product_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_product_order_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_service_order_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_service_order_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_service_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_service_order_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_total_order_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_total_order_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_total_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_total_order_quantity_value | my_number %>%</b></td>
    </tr>
        <tr style="color:blue" ng-if="!loading.search && datas && datas.length" ng-repeat-start="(dk, dp) in data.department">
            <td class="text-left v-align-middle" rowspan="3"><b><% d + 1 %>.<% dk + 1 %></b></td>
            <td class="text-left v-align-middle" rowspan="3">
                <b><% dp.name %> <span style="color:blue">(<% dp.number_customer %> khách)</span></b>
            </td>
            <td class="v-align-middle"><b>Kế hoạch</b></td>
            <td class="v-align-middle text-right"><b><% dp.product_order_quantity  %></b></td>
            <td class="v-align-middle text-right"><b><% dp.product_order_quantity_value  %></b></td>
            <td class="v-align-middle text-right"><b><% dp.service_order_quantity  %></b></td>
            <td class="v-align-middle text-right"><b><% dp.service_order_quantity_value  %></b></td>
            <td class="v-align-middle text-right"><b><% dp.total_order_quantity  %></b></td>
            <td class="v-align-middle text-right"><b><% dp.total_order_quantity_value   %></b></td>
        </tr>
        <tr style="color:blue" ng-if="!loading.search && datas && datas.length">
            <td class="v-align-middle"><b>Thực hiện</b></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(dp.quotations_id)"><b><% dp.e_product_order_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% dp.e_product_order_quantity_value  %></b></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',dp.wr_id)"><b><% dp.e_service_order_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% dp.e_service_order_quantity_value  %></b></td>
            <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(dp.quotations_id,dp.wr_id)"><% dp.e_total_order_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% dp.e_total_order_quantity_value  %></b></td>
        </tr>
        <tr style="color:blue" ng-if="!loading.search && datas && datas.length">
            <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
            <td class="v-align-middle text-right <% (dp.per_product_order_quantity < 100) ? 'color-red' : '' %>"><b><% dp.per_product_order_quantity | my_number %>%</b></td>
            <td class="v-align-middle text-right <% (dp.per_product_order_quantity_value < 100) ? 'color-red' : '' %>"><b><% dp.per_product_order_quantity_value | my_number %>%</b></td>
            <td class="v-align-middle text-right <% (dp.per_service_order_quantity < 100) ? 'color-red' : '' %>"><b><% dp.per_service_order_quantity | my_number %>%</b></td>
            <td class="v-align-middle text-right <% (dp.per_service_order_quantity_value < 100) ? 'color-red' : '' %>"><b><% dp.per_service_order_quantity_value | my_number %>%</b></td>
            <td class="v-align-middle text-right <% (dp.per_total_order_quantity < 100) ? 'color-red' : '' %>"><b><% dp.per_total_order_quantity | my_number %>%</b></td>
            <td class="v-align-middle text-right <% (dp.per_total_order_quantity_value < 100) ? 'color-red' : '' %>"><b><% dp.per_total_order_quantity_value | my_number %>%</b></td>
        </tr>
            <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(ek, e) in dp.employee">
                <td class="text-left v-align-middle" rowspan="3"><b><% d + 1 %>.<% dk + 1 %>.<% ek + 1 %></b></td>
                <td class="text-left v-align-middle" rowspan="3">
                    <b><% e.fullname %> <span style="color:blue">(<% e.number_customer %> khách)</span></b>
                </td>
                <td class="v-align-middle"><b>Kế hoạch</b></td>
                <td class="v-align-middle text-right"><b><% e.product_order_quantity  %></b></td>
                <td class="v-align-middle text-right"><b><% e.product_order_quantity_value  %></b></td>
                <td class="v-align-middle text-right"><b><% e.service_order_quantity  %></b></td>
                <td class="v-align-middle text-right"><b><% e.service_order_quantity_value  %></b></td>
                <td class="v-align-middle text-right"><b><% e.total_order_quantity  %></b></td>
                <td class="v-align-middle text-right"><b><% e.total_order_quantity_value  %></b></td>
            </tr>
            <tr ng-if="!loading.search && datas && datas.length">
                <td class="v-align-middle"><b>Thực hiện</b></td>
                <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(e.quotations_id)"><% e.e_product_order_quantity %></span></td>
                    <td class="v-align-middle text-right"><% e.e_product_order_quantity_value  %></td>
                    <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',e.wr_id)"><% e.e_service_order_quantity %></span></td>
                    <td class="v-align-middle text-right"><% e.e_service_order_quantity_value  %></td>
                    <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(e.quotations_id,e.wr_id)"><% e.e_total_order_quantity %></span></td>
                    <td class="v-align-middle text-right"><% e.e_total_order_quantity_value  %></td>
            </tr>
            <tr ng-if="!loading.search && datas && datas.length">
                <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
                <td class="v-align-middle text-right <% (e.per_product_order_quantity < 100) ? 'color-red' : '' %>"><b><% e.per_product_order_quantity | my_number %>%</b></td>
                <td class="v-align-middle text-right <% (e.per_product_order_quantity_value < 100) ? 'color-red' : '' %>"><b><% e.per_product_order_quantity_value | my_number %>%</b></td>
                <td class="v-align-middle text-right <% (e.per_service_order_quantity < 100) ? 'color-red' : '' %>"><b><% e.per_service_order_quantity | my_number %>%</b></td>
                <td class="v-align-middle text-right <% (e.per_service_order_quantity_value < 100) ? 'color-red' : '' %>"><b><% e.per_service_order_quantity_value | my_number %>%</b></td>
                <td class="v-align-middle text-right <% (e.per_total_order_quantity < 100) ? 'color-red' : '' %>"><b><% e.per_total_order_quantity | my_number %>%</b></td>
                <td class="v-align-middle text-right <% (e.per_total_order_quantity_value < 100) ? 'color-red' : '' %>"><b><% e.per_total_order_quantity_value | my_number %>%</b></td>
            </tr>
                <tr ng-if="!loading.search && datas && datas.length && form.expand" ng-repeat-start="(ck, c) in e.customer">
                    <td class="text-left v-align-middle" rowspan="3"><% d + 1 %>.<% dk + 1 %>.<% ek + 1 %>.<% ck + 1 %></td>
                    <td class="text-left v-align-middle" rowspan="3">
                        <% c.customer_code ? c.customer_code + '-' +  c.customer_name : c.customer_name  %>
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
                    <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(c.quotations_id)"><% c.e_product_order_quantity %></span></td>
                    <td class="v-align-middle text-right"><% c.e_product_order_quantity_value  %></td>
                    <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',c.wr_id)"><% c.e_service_order_quantity %></span></td>
                    <td class="v-align-middle text-right"><% c.e_service_order_quantity_value  %></td>
                    <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(c.quotations_id,c.wr_id)"><% c.e_total_order_quantity %></span></td>
                    <td class="v-align-middle text-right"><% c.e_total_order_quantity_value  %></td>
                </tr>
                <tr ng-if="!loading.search && datas && datas.length && form.expand">
                    <td class="v-align-middle">Hoàn thành</td>
                    <td class="v-align-middle text-right <% (c.per_product_order_quantity < 100) ? 'color-red' : '' %>"><% c.per_product_order_quantity | my_number %>%</td>
                    <td class="v-align-middle text-right <% (c.per_product_order_quantity_value < 100) ? 'color-red' : '' %>"><% c.per_product_order_quantity_value | my_number %>%</td>
                    <td class="v-align-middle text-right <% (c.per_service_order_quantity < 100) ? 'color-red' : '' %>"><% c.per_service_order_quantity | my_number %>%</td>
                    <td class="v-align-middle text-right <% (c.per_service_order_quantity_value < 100) ? 'color-red' : '' %>"><% c.per_service_order_quantity_value | my_number %>%</td>
                    <td class="v-align-middle text-right <% (c.per_total_order_quantity < 100) ? 'color-red' : '' %>"><% c.per_total_order_quantity | my_number %>%</td>
                    <td class="v-align-middle text-right <% (c.per_total_order_quantity_value < 100) ? 'color-red' : '' %>"><% c.per_total_order_quantity_value | my_number %>%</td>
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
