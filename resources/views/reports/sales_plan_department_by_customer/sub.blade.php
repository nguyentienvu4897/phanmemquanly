<table class="table table-condensed table-bordered table-head-border table-striped">
    <thead class="sticky-thead">
    <tr>
        <th rowspan="2">STT</th>
        <th class="space-normal" rowspan="2">Khách hàng</th>
        <th class="space-normal" rowspan="2">Chỉ tiêu</th>
        <th class="space-normal" rowspan="2" ng-click="sortTable('settlement_standard_value')">
            DSTC quyết toán
            <i ng-if="sortColumn == 'settlement_standard_value'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'settlement_standard_value'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
        <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
        <th class="space-normal" colspan="3">Tổng cộng</th>
    </tr>
    <tr>
        <th class="space-normal" ng-click="sortTable('order_quantity')">SL
            <i ng-if="sortColumn == 'order_quantity'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'order_quantity'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('order_quantity_value')">DS theo HĐ
            <i ng-if="sortColumn == 'order_quantity_value'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'order_quantity_value'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('standard_sale')">DS tiêu chuẩn
            <i ng-if="sortColumn == 'standard_sale'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'standard_sale'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
         <th class="space-normal" ng-click="sortTable('service_quantity')">SL
            <i ng-if="sortColumn == 'service_quantity'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'service_quantity'" class="fa fa-sort" aria-hidden="true"></i>
         </th>
        <th class="space-normal" ng-click="sortTable('service_quantity_value')">DS theo HĐ
            <i ng-if="sortColumn == 'service_quantity_value'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'service_quantity_value'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('service_standard_sale')">DS tiêu chuẩn
            <i ng-if="sortColumn == 'service_standard_sale'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'service_standard_sale'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('total_quantity')">SL
            <i ng-if="sortColumn == 'total_quantity'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_quantity'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('total_quantity_value')">DS theo HĐ
            <i ng-if="sortColumn == 'total_quantity_value'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_quantity_value'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('total_standard_sale')">DS tiêu chuẩn
            <i ng-if="sortColumn == 'total_standard_sale'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_standard_sale'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
    </tr>
    <tr class="text-bold-small">
        <th rowspan="3" colspan="2" class="text-center v-align-middle">Tổng cộng</th>
        <th class="v-align-middle text-left">Kế hoạch</th>
        <th class="v-align-middle text-right"><b><% summary.settlement_standard_value | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.order_quantity | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.order_quantity_value | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.standard_sale | my_number %></b></th>

        <th class="v-align-middle text-right"><b><% summary.service_quantity | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.service_quantity_value | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.service_standard_sale  | my_number %></b></th>

        <th class="v-align-middle text-right"><b><% summary.total_quantity | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.total_quantity_value | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.total_standard_sale  | my_number %></b></th>

    </tr>
    <tr class="text-bold-small">
        <th class="v-align-middle text-left">Thực hiện</th>
        <th class="v-align-middle text-right"><b><% summary.e_commission_sale_settlement | numberOrHyphen %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_number_contract | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_revenue_contract | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_commission_sale | my_number %></b></th>

        <th class="v-align-middle text-right"><b><% summary.e_number_wr_contract | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_wr_revenue_contract | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_wr_commission_sale  | my_number %></b></th>

        <th class="v-align-middle text-right"><b><% summary.e_total_contract_quantity | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_total_revenue_contract | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_total_commission_sale_value  | my_number %></b></th>
    </tr>
    <tr>
        <th class="v-align-middle text-left">Tỷ lệ hoàn thành</th>
        <th class="v-align-middle text-right <% (summary.per_settlement_standard_value < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_settlement_standard_value | my_number %>%</b></th>
        <th class="v-align-middle text-right <% (summary.per_order_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_order_quantity | my_number %>%</b></th>
        <th class="v-align-middle text-right <% (summary.per_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_order_quantity_value | my_number %>%</b></th>
        <th class="v-align-middle text-right <% (summary.per_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_standard_sale | my_number %>%</b></th>

        <th class="v-align-middle text-right <% (summary.per_service_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_service_quantity | my_number %>%</b></th>
        <th class="v-align-middle text-right <% (summary.per_service_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_service_quantity_value | my_number %>%</b></th>
        <th class="v-align-middle text-right <% (summary.per_service_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_service_standard_sale | my_number %>%</b></th>

        <th class="v-align-middle text-right <% (summary.per_total_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_total_quantity | my_number %>%</b></th>
        <th class="v-align-middle text-right <% (summary.per_total_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_total_quantity_value | my_number %>%</b></th>
        <th class="v-align-middle text-right <% (summary.per_total_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_total_standard_sale | my_number %>%</b></th>
    </tr>
    </thead>
    <tbody>
    <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(d, data) in datas track by $index">
        <td class="text-left v-align-middle" rowspan="3"><b><% ((current.page - 1) * per_page) + d + 1 %></b></td>
        <td class="text-left v-align-middle" rowspan="3"><b><% data.name %></b></td>
        <td class="v-align-middle"><b>Kế hoạch</b></td>
        <td class="v-align-middle text-right"><b><% data.settlement_standard_value %></b></td>
        <td class="v-align-middle text-right"><b><% data.order_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% data.order_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% data.standard_sale %></b></td>

        <td class="v-align-middle text-right"><b><% data.service_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% data.service_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% data.service_standard_sale  %></b></td>

        <td class="v-align-middle text-right"><b><% data.total_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_standard_sale  %></b></td>
    </tr>
    <tr>
        <td class="v-align-middle"><b>Thực hiện</b></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openSettlement(data.e_settlement_contract_ary)"><b><% data.e_commission_sale_settlement %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(data.e_number_contract_ary)"><b><% data.e_number_contract %></b></span></td>
        <td class="v-align-middle text-right"><b><% data.e_revenue_contract %></b></td>
        <td class="v-align-middle text-right"><b><% data.e_commission_sale %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',data.e_number_wr_contract_ary)"><b><% data.e_number_wr_contract %></b></span></td>
        <td class="v-align-middle text-right"><b><% data.e_wr_revenue_contract %></b></td>
        <td class="v-align-middle text-right"><b><% data.e_wr_commission_sale  %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(data.e_number_contract_ary,data.e_number_wr_contract_ary)"><b><% data.e_total_contract_quantity %></b></span></td>
        <td class="v-align-middle text-right"><b><% data.e_total_revenue_contract %></b></td>
        <td class="v-align-middle text-right"><b><% data.e_total_commission_sale_value  %></b></td>
    </tr>
    <tr>
        <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
        <td class="v-align-middle text-right <% (data.per_settlement_standard_value < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_settlement_standard_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_order_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_order_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_order_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_standard_sale | my_number %>%</b></td>

        <td class="v-align-middle text-right <% (data.per_service_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_service_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_service_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_service_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_service_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_service_standard_sale | my_number %>%</b></td>

        <td class="v-align-middle text-right <% (data.per_total_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_total_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_total_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_total_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_total_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_total_standard_sale | my_number %>%</b></td>
    </tr>
    <tr style="font-weight: bold" ng-if="!loading.search && datas && datas.length " ng-repeat-start="(ek, e) in data.employee">
        <td class="text-left v-align-middle" rowspan="3"><% ((current.page - 1) * per_page) + d + 1 %>.<% ek + 1 %></td>
        <td class="text-left v-align-middle" rowspan="3">
            <% e.fullname %>
        </td>
        <td class="v-align-middle">Kế hoạch</td>
        <td class="v-align-middle text-right"><b><% e.settlement_standard_value %></b></td>
        <td class="v-align-middle text-right"><b><% e.order_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% e.order_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% e.standard_sale %></b></td>

        <td class="v-align-middle text-right"><b><% e.service_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% e.service_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% e.service_standard_sale  %></b></td>

        <td class="v-align-middle text-right"><b><% e.total_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% e.total_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% e.total_standard_sale  %></b></td>
    </tr>

    <tr ng-if="!loading.search && datas && datas.length ">
        <td class="v-align-middle">Thực hiện</td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openSettlement(e.e_settlement_contract_ary)"><b><% e.e_commission_sale_settlement %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(e.e_number_contract_ary)"><b><% e.e_number_contract %></b></span></td>
            <td class="v-align-middle text-right"><b><% e.e_revenue_contract %></b></td>
            <td class="v-align-middle text-right"><b><% e.e_commission_sale %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',e.e_number_wr_contract_ary)"><b><% e.e_number_wr_contract %></b></span></td>
            <td class="v-align-middle text-right"><b><% e.e_wr_revenue_contract %></b></td>
            <td class="v-align-middle text-right"><b><% e.e_wr_commission_sale  %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(e.e_number_contract_ary,e.e_number_wr_contract_ary)"><b><% e.e_total_contract_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% e.e_total_revenue_contract %></b></td>
            <td class="v-align-middle text-right"><b><% e.e_total_commission_sale_value  %></b></td>
    </tr>
    <tr ng-if="!loading.search && datas && datas.length ">
        <td class="v-align-middle">Hoàn thành</td>
        <td class="v-align-middle text-right <% (e.per_settlement_standard_value < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_settlement_standard_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (e.per_order_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_order_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (e.per_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_order_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (e.per_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_standard_sale | my_number %>%</b></td>

        <td class="v-align-middle text-right <% (e.per_service_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_service_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (e.per_service_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_service_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (e.per_service_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_service_standard_sale | my_number %>%</b></td>

        <td class="v-align-middle text-right <% (e.per_total_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_total_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (e.per_total_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_total_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (e.per_total_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_total_standard_sale | my_number %>%</b></td>
    </tr>
    <tr style="font-weight: bold" ng-if="!loading.search && datas && datas.length && form.expand" ng-repeat-start="(gk, g) in e.group_customer">
        <td class="text-left v-align-middle" rowspan="3"><% ((current.page - 1) * per_page) + d + 1 %>.<% ek + 1 %>.<% gk + 1 %></td>
        <td class="text-left v-align-middle" rowspan="3">
            <% g.name %>
        </td>
        <td class="v-align-middle">Kế hoạch</td>
        <td class="v-align-middle text-right"><b><% g.settlement_standard_value %></b></td>
        <td class="v-align-middle text-right"><b><% g.order_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% g.order_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% g.standard_sale %></b></td>

        <td class="v-align-middle text-right"><b><% g.service_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% g.service_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% g.service_standard_sale  %></b></td>

        <td class="v-align-middle text-right"><b><% g.total_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% g.total_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% g.total_standard_sale  %></b></td>
    </tr>

    <tr ng-if="!loading.search && datas && datas.length && form.expand">
        <td class="v-align-middle">Thực hiện</td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openSettlement(g.e_settlement_contract_ary)"><b><% g.e_commission_sale_settlement %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(g.e_number_contract_ary)"><b><% g.e_number_contract %></b></span></td>
            <td class="v-align-middle text-right"><b><% g.e_revenue_contract %></b></td>
            <td class="v-align-middle text-right"><b><% g.e_commission_sale %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',g.e_number_wr_contract_ary)"><b><% g.e_number_wr_contract %></b></span></td>
            <td class="v-align-middle text-right"><b><% g.e_wr_revenue_contract %></b></td>
            <td class="v-align-middle text-right"><b><% g.e_wr_commission_sale  %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(g.e_number_contract_ary,g.e_number_wr_contract_ary)"><b><% g.e_total_contract_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% g.e_total_revenue_contract %></b></td>
            <td class="v-align-middle text-right"><b><% g.e_total_commission_sale_value  %></b></td>
    </tr>
    <tr ng-if="!loading.search && datas && datas.length && form.expand">
        <td class="v-align-middle">Hoàn thành</td>
        <td class="v-align-middle text-right <% (g.per_settlement_standard_value < 100) ? 'color-red' : 'color-black' %>"><b><% g.per_settlement_standard_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (g.per_order_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% g.per_order_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (g.per_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% g.per_order_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (g.per_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% g.per_standard_sale | my_number %>%</b></td>

        <td class="v-align-middle text-right <% (g.per_service_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% g.per_service_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (g.per_service_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% g.per_service_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (g.per_service_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% g.per_service_standard_sale | my_number %>%</b></td>

        <td class="v-align-middle text-right <% (g.per_total_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% g.per_total_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (g.per_total_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% g.per_total_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (g.per_total_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% g.per_total_standard_sale | my_number %>%</b></td>
    </tr>

    <tr ng-if="!loading.search && datas && datas.length && form.expand" ng-repeat-start="(ck, c) in g.customer">
        <td class="text-left v-align-middle" rowspan="3"><% ((current.page - 1) * per_page) + d + 1 %>.<% ek + 1 %>.<% gk + 1 %>.<% ck + 1 %></td>
        <td class="text-left v-align-middle" rowspan="3">
            <% c.customer_code %> - <% c.customer_name %>
        </td>
        <td class="v-align-middle">Kế hoạch</td>
        <td class="v-align-middle text-right"><b><% c.settlement_standard_value %></b></td>
        <td class="v-align-middle text-right"><b><% c.order_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% c.order_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% c.standard_sale %></b></td>

        <td class="v-align-middle text-right"><b><% c.service_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% c.service_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% c.service_standard_sale  %></b></td>

        <td class="v-align-middle text-right"><b><% c.total_quantity %></b></td>
        <td class="v-align-middle text-right"><b><% c.total_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% c.total_standard_sale  %></b></td>
    </tr>

    <tr ng-if="!loading.search && datas && datas.length && form.expand">
        <td class="v-align-middle">Thực hiện</td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openSettlement(c.e_settlement_contract_ary)"><b><% c.e_commission_sale_settlement %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(c.e_number_contract_ary)"><b><% c.e_number_contract %></b></span></td>
            <td class="v-align-middle text-right"><b><% c.e_revenue_contract %></b></td>
            <td class="v-align-middle text-right"><b><% c.e_commission_sale %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',c.e_number_wr_contract_ary)"><b><% c.e_number_wr_contract %></b></span></td>
            <td class="v-align-middle text-right"><b><% c.e_wr_revenue_contract %></b></td>
            <td class="v-align-middle text-right"><b><% c.e_wr_commission_sale  %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(c.e_number_contract_ary,c.e_number_wr_contract_ary)"><b><% c.e_total_contract_quantity %></b></span></td>
            <td class="v-align-middle text-right"><b><% c.e_total_revenue_contract %></b></td>
            <td class="v-align-middle text-right"><b><% c.e_total_commission_sale_value  %></b></td>
    </tr>

    <tr ng-if="!loading.search && datas && datas.length && form.expand">
        <td class="v-align-middle">Hoàn thành</td>
        <td class="v-align-middle text-right <% (c.per_settlement_standard_value < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_settlement_standard_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (c.per_order_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_order_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (c.per_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_order_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (c.per_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_standard_sale | my_number %>%</b></td>

        <td class="v-align-middle text-right <% (c.per_service_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_service_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (c.per_service_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_service_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (c.per_service_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_service_standard_sale | my_number %>%</b></td>

        <td class="v-align-middle text-right <% (c.per_total_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_total_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (c.per_total_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_total_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (c.per_total_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_total_standard_sale | my_number %>%</b></td>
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
