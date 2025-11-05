<table class="table table-condensed table-bordered table-head-border table-striped">
    <thead class="sticky-thead">
    <tr>
        <th rowspan="2">STT</th>
        <th class="space-normal" rowspan="2" ng-click="sortTable('province_name')">
            Tỉnh/TP
            <i ng-if="sortColumn == 'province_name'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'province_name'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" rowspan="2">Chỉ tiêu</th>
        <th class="space-normal" rowspan="2" ng-click="sortTable('total_number_customer')">
            SL khách hàng
            <i ng-if="sortColumn == 'total_number_customer'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_customer'" class="fa fa-sort" aria-hidden="true"></i>
        </th>

        <th class="space-normal" rowspan="2" ng-click="sortTable('number_customer_following')">
            KH đang theo dõi
            <i ng-if="sortColumn == 'number_customer_following'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'number_customer_following'" class="fa fa-sort" aria-hidden="true"></i>
        </th>

        <th class="space-normal" rowspan="2" ng-click="sortTable('number_customer_common')">
            KH chung
            <i ng-if="sortColumn == 'number_customer_common'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'number_customer_common'" class="fa fa-sort" aria-hidden="true"></i>
        </th>

        <th class="space-normal" rowspan="2" ng-click="sortTable('number_customer_new')">
            KH mới khai thác
            <i ng-if="sortColumn == 'number_customer_new'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'number_customer_new'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" rowspan="2" ng-click="sortTable('settlement_standard_value')">
            Doanh số tiêu chuẩn quyết toán
            <i ng-if="sortColumn == 'number_customer_new'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'number_customer_new'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
        <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
        <th class="space-normal" colspan="3">Tổng cộng</th>
    </tr>
    <tr>
        <th class="space-normal" ng-click="sortTable('order_quantity')">
            SL
            <i ng-if="sortColumn == 'total_number_customer'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_customer'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('order_quantity_value')">
            DS theo HĐ
            <i ng-if="sortColumn == 'total_number_customer'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_customer'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('standard_sale')">
            DS tiêu chuẩn
            <i ng-if="sortColumn == 'total_number_customer'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_customer'" class="fa fa-sort" aria-hidden="true"></i>
        </th>

        <th class="space-normal" ng-click="sortTable('service_quantity')">
            SL
            <i ng-if="sortColumn == 'total_number_customer'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_customer'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('service_quantity_value')">
            DS theo HĐ
            <i ng-if="sortColumn == 'total_number_customer'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_customer'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('service_standard_sale')">
            DS tiêu chuẩn
            <i ng-if="sortColumn == 'total_number_customer'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_customer'" class="fa fa-sort" aria-hidden="true"></i>
        </th>

        <th class="space-normal" ng-click="sortTable('total_quantity')">
            SL
            <i ng-if="sortColumn == 'total_number_customer'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_customer'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('total_quantity_value')">
            DS theo HĐ
            <i ng-if="sortColumn == 'total_number_customer'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_customer'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" ng-click="sortTable('total_standard_sale')">
            DS tiêu chuẩn
            <i ng-if="sortColumn == 'total_number_customer'" class="fa"
               ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_customer'" class="fa fa-sort" aria-hidden="true"></i>
        </th>

    </tr>
    <tr class="text-bold-small">
        <th rowspan="3" colspan="2" class="text-center v-align-middle">Tổng cộng</th>
        <th class="v-align-middle text-left">Kế hoạch</th>
        <th class="v-align-middle text-right"><b><% summary.total_number_customer | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.number_customer_following | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.number_customer_common | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.number_customer_new | my_number %></b></th>

        <th class="v-align-middle text-right"><b><% summary.settlement_standard_value | numberOrHyphen %></b></th>
        <th class="v-align-middle text-right"><b><% summary.order_quantity | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.order_quantity_value | numberOrHyphen %></b></th>
        <th class="v-align-middle text-right"><b><% summary.standard_sale | numberOrHyphen %></b></th>

        <th class="v-align-middle text-right"><b><% summary.service_quantity | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.service_quantity_value | numberOrHyphen %></b></th>
        <th class="v-align-middle text-right"><b><% summary.service_standard_sale  | numberOrHyphen %></b></th>

        <th class="v-align-middle text-right"><b><% summary.total_quantity | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.total_quantity_value | numberOrHyphen %></b></th>
        <th class="v-align-middle text-right"><b><% summary.total_standard_sale  | numberOrHyphen %></b></th>

    </tr>
    <tr class="text-bold-small">
        <th class="v-align-middle text-left">Thực hiện</th>
        <th class="v-align-middle text-right"><b><% summary.e_total_number_customer | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_number_customer_following | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_number_customer_common | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_number_customer_new | my_number %></b></th>

        <th class="v-align-middle text-right"><b><% summary.e_commission_sale_settlement | numberOrHyphen %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_number_contract | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_revenue_contract | numberOrHyphen %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_commission_sale | numberOrHyphen %></b></th>

        <th class="v-align-middle text-right"><b><% summary.e_number_wr_contract | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_wr_revenue_contract | numberOrHyphen %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_wr_commission_sale  | numberOrHyphen %></b></th>

        <th class="v-align-middle text-right"><b><% summary.e_total_contract_quantity | my_number %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_total_revenue_contract | numberOrHyphen %></b></th>
        <th class="v-align-middle text-right"><b><% summary.e_total_commission_sale_value  | numberOrHyphen %></b></th>
    </tr>
    <tr>
        <th class="v-align-middle text-left">Tỷ lệ hoàn thành</th>
        <th class="v-align-middle text-right <% (summary.per_total_number_customer < 100) ? 'color-red' : 'color-black' %>"><b><% summaryper_total_number_customer | my_number %>%</b></th>
        <th class="v-align-middle text-right <% (summary.per_number_customer_following < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_number_customer_following | my_number %>%</b></th>
        <th class="v-align-middle text-right <% (summary.per_number_customer_common < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_number_customer_common | my_number %>%</b></th>
        <th class="v-align-middle text-right <% (summary.per_number_customer_new < 100) ? 'color-red' : 'color-black' %>"><b><% summary.per_number_customer_new | my_number %>%</b></th>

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
        <td class="text-left v-align-middle" rowspan="3"><b><% data.province_name %></b></td>
        <td class="v-align-middle"><b>Kế hoạch</b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(data.number_customer_following_ary, data.number_customer_common_ary, data.number_customer_new_ary,'','','','planTotal')"><b><% data.total_number_customer %></b></span></td>
        <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(data.number_customer_following_ary,'', '','','','','following')"><% data.number_customer_following  %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('',data.number_customer_common_ary, '','','','','common')"><b><% data.number_customer_common  %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('','', data.number_customer_new_ary,'','','','new')"><b><% data.number_customer_new  %></b></span></td>
        <td class="v-align-middle text-right"><b><% data.settlement_standard_value %></b></td>

        <td class="v-align-middle text-right"><b><% data.order_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% data.order_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% data.standard_sale %></b></td>

        <td class="v-align-middle text-right"><b><% data.service_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% data.service_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% data.service_standard_sale  %></b></td>

        <td class="v-align-middle text-right"><b><% data.total_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_quantity_value %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_standard_sale  %></b></td>
    </tr>
    <tr>
        <td class="v-align-middle"><b>Thực hiện</b></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',data.e_number_customer_following_ary,data.e_number_customer_common_ary,data.e_number_customer_new_ary,'serviceTotal')"><b><% data.e_total_number_customer %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',data.e_number_customer_following_ary,'','','following')"><b><% data.e_number_customer_following %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','',data.e_number_customer_common_ary,'','common')"><b><% data.e_number_customer_common  %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','','',data.e_number_customer_new_ary,'new')"><b><% data.e_number_customer_new  %></b><span></span></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openSettlement(data.e_settlement_contract_ary)"><b><% data.e_commission_sale_settlement  %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(data.e_number_contract_ary)"><b><% data.e_number_contract  %></b></span></td>
        <td class="v-align-middle text-right"><b><% data.e_revenue_contract  %></b></td>
        <td class="v-align-middle text-right"><b><% data.e_commission_sale  %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',data.e_number_wr_contract_ary)"><b><% data.e_number_wr_contract  %></b></span></td>
        <td class="v-align-middle text-right"><b><% data.e_wr_revenue_contract  %></b></td>
        <td class="v-align-middle text-right"><b><% data.e_wr_commission_sale   %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(data.e_number_contract_ary,data.e_number_wr_contract_ary)"><b><% data.e_total_contract_quantity  %></b></span></td>
        <td class="v-align-middle text-right"><b><% data.e_total_revenue_contract  %></b></td>
        <td class="v-align-middle text-right"><b><% data.e_total_commission_sale_value   %></b></td>
    </tr>
    <tr>
        <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
        <td class="v-align-middle text-right <% (data.per_total_number_customer < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_total_number_customer | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_number_customer_following < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_number_customer_following | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_number_customer_common < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_number_customer_common | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (data.per_number_customer_new < 100) ? 'color-red' : 'color-black' %>"><b><% data.per_number_customer_new | my_number %>%</b></td>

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

    <tr style="color:blue" ng-if="!loading.search && datas && datas.length" ng-repeat-start="(ck, c) in data.company">
        <td class="text-left v-align-middle" rowspan="3"><b><% ((current.page - 1) * per_page) + d + 1 %>.<% ck + 1 %></b></td>
        <td class="text-left v-align-middle" rowspan="3">
            <b><% c.name %></b>
        </td>
        <td class="v-align-middle"><b>Kế hoạch</b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(c.number_customer_following_ary, c.number_customer_common_ary, c.number_customer_new_ary,'','','','planTotal')"><b><% c.total_number_customer %></b></span></td>
        <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(c.number_customer_following_ary,'', '','','','','following')"><% c.number_customer_following  %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('',c.number_customer_common_ary, '','','','','common')"><b><% c.number_customer_common  %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('','', c.number_customer_new_ary,'','','','new')"><b><% c.number_customer_new  %></b></span></td>
        <td class="v-align-middle text-right"><b><% c.settlement_standard_value  %></b></td>
        <td class="v-align-middle text-right"><b><% c.order_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% c.order_quantity_value  %></b></td>
        <td class="v-align-middle text-right"><b><% c.standard_sale  %></b></td>

        <td class="v-align-middle text-right"><b><% c.service_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% c.service_quantity_value  %></b></td>
        <td class="v-align-middle text-right"><b><% c.service_standard_sale   %></b></td>

        <td class="v-align-middle text-right"><b><% c.total_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% c.total_quantity_value  %></b></td>
        <td class="v-align-middle text-right"><b><% c.total_standard_sale   %></b></td>
    </tr>
    <tr style="color:blue">
        <td class="v-align-middle"><b>Thực hiện</b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',c.e_number_customer_following_ary,c.e_number_customer_common_ary,c.e_number_customer_new_ary,'serviceTotal')"><b><% c.e_total_number_customer %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',c.e_number_customer_following_ary,'','','following')"><b><% c.e_number_customer_following %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','',c.e_number_customer_common_ary,'','common')"><b><% c.e_number_customer_common  %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','','',c.e_number_customer_new_ary,'new')"><b><% c.e_number_customer_new  %></b><span></span></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openSettlement(c.e_settlement_contract_ary)"><b><% c.e_commission_sale_settlement  %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(c.e_number_contract_ary)"><b><% c.e_number_contract  %></b></span></td>
        <td class="v-align-middle text-right"><b><% c.e_revenue_contract  %></b></td>
        <td class="v-align-middle text-right"><b><% c.e_commission_sale  %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',c.e_number_wr_contract_ary)"><b><% c.e_number_wr_contract  %></b></span></td>
        <td class="v-align-middle text-right"><b><% c.e_wr_revenue_contract  %></b></td>
        <td class="v-align-middle text-right"><b><% c.e_wr_commission_sale   %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(c.e_number_contract_ary,c.e_number_wr_contract_ary)"><b><% c.e_total_contract_quantity  %></b></span></td>
        <td class="v-align-middle text-right"><b><% c.e_total_revenue_contract  %></b></td>
        <td class="v-align-middle text-right"><b><% c.e_total_commission_sale_value   %></b></td>
    </tr>
    <tr style="color:blue">
        <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
        <td class="v-align-middle text-right <% (c.per_total_number_customer < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_total_number_customer | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (c.per_number_customer_following < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_number_customer_following | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (c.per_number_customer_common < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_number_customer_common | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (c.per_number_customer_new < 100) ? 'color-red' : 'color-black' %>"><b><% c.per_number_customer_new | my_number %>%</b></td>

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


    <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(dk, dp) in c.department">
        <td class="text-left v-align-middle" rowspan="3"><b><% ((current.page - 1) * per_page) + d + 1 %>.<% ck + 1 %>.<% dk + 1 %></b></td>
        <td class="text-left v-align-middle" rowspan="3">
            <b><% dp.name %></b>
        </td>
        <td class="v-align-middle"><b>Kế hoạch</b></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(dp.number_customer_following_ary, dp.number_customer_common_ary, dp.number_customer_new_ary,'','','','planTotal')"><b><% dp.total_number_customer %></b></span></td>
        <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(dp.number_customer_following_ary,'', '','','','','following')"><% dp.number_customer_following  %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('',dp.number_customer_common_ary, '','','','','common')"><b><% dp.number_customer_common  %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('','', dp.number_customer_new_ary,'','','','new')"><b><% dp.number_customer_new  %></b></span></td>

        <td class="v-align-middle text-right"><b><% dp.settlement_standard_value  %></b></td>
        <td class="v-align-middle text-right"><b><% dp.order_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% dp.order_quantity_value  %></b></td>
        <td class="v-align-middle text-right"><b><% dp.standard_sale  %></b></td>

        <td class="v-align-middle text-right"><b><% dp.service_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% dp.service_quantity_value  %></b></td>
        <td class="v-align-middle text-right"><b><% dp.service_standard_sale   %></b></td>

        <td class="v-align-middle text-right"><b><% dp.total_quantity  %></b></td>
        <td class="v-align-middle text-right"><b><% dp.total_quantity_value  %></b></td>
        <td class="v-align-middle text-right"><b><% dp.total_standard_sale   %></b></td>
    </tr>
    <tr>
        <td class="v-align-middle"><b>Thực hiện</b></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',dp.e_number_customer_following_ary,dp.e_number_customer_common_ary,dp.e_number_customer_new_ary,'serviceTotal')"><b><% dp.e_total_number_customer%></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',dp.e_number_customer_following_ary,'','','following')"><b><% dp.e_number_customer_following %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','',dp.e_number_customer_common_ary,'','common')"><b><% dp.e_number_customer_common %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','','',dp.e_number_customer_new_ary,'new')"><b><% dp.e_number_customer_new %></b><span></span></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openSettlement(dp.e_settlement_contract_ary)"><b><% dp.e_commission_sale_settlement %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(dp.e_number_contract_ary)"><b><% dp.e_number_contract %></b></span></td>
        <td class="v-align-middle text-right"><b><% dp.e_revenue_contract %></b></td>
        <td class="v-align-middle text-right"><b><% dp.e_commission_sale %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',dp.e_number_wr_contract_ary)"><b><% dp.e_number_wr_contract %></b></span></td>
        <td class="v-align-middle text-right"><b><% dp.e_wr_revenue_contract %></b></td>
        <td class="v-align-middle text-right"><b><% dp.e_wr_commission_sale  %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(dp.e_number_contract_ary,dp.e_number_wr_contract_ary)"><b><% dp.e_total_contract_quantity %></b></span></td>
        <td class="v-align-middle text-right"><b><% dp.e_total_revenue_contract %></b></td>
        <td class="v-align-middle text-right"><b><% dp.e_total_commission_sale_value  %></b></td>
    </tr>
    <tr>
        <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
        <td class="v-align-middle text-right <% (dp.per_total_number_customer < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_total_number_customer | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (dp.per_number_customer_following < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_number_customer_following | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (dp.per_number_customer_common < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_number_customer_common | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (dp.per_number_customer_new < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_number_customer_new | my_number %>%</b></td>

        <td class="v-align-middle text-right <% (dp.per_settlement_standard_value < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_settlement_standard_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (dp.per_order_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_order_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (dp.per_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_order_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (dp.per_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_standard_sale | my_number %>%</b></td>

        <td class="v-align-middle text-right <% (dp.per_service_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_service_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (dp.per_service_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_service_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (dp.per_service_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_service_standard_sale | my_number %>%</b></td>

        <td class="v-align-middle text-right <% (dp.per_total_quantity < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_total_quantity | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (dp.per_total_quantity_value < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_total_quantity_value | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (dp.per_total_standard_sale < 100) ? 'color-red' : 'color-black' %>"><b><% dp.per_total_standard_sale | my_number %>%</b></td>
    </tr>

    <tr style="font-weight: bold" ng-if="!loading.search && datas && datas.length && form.expand" ng-repeat-start="(ek, e) in dp.employee">
        <td class="text-left v-align-middle" rowspan="3"><% ((current.page - 1) * per_page) + d + 1 %>.<% ck + 1 %>.<% dk + 1 %>.<% ek + 1 %></td>
        <td class="text-left v-align-middle" rowspan="3">
            <% e.fullname %>
        </td>
        <td class="v-align-middle">Kế hoạch</td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(e.number_customer_following_ary, e.number_customer_common_ary, e.number_customer_new_ary,'','','','planTotal')"><b><% e.total_number_customer%></b></span></td>
        <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(e.number_customer_following_ary,'', '','','','','following')"><% e.number_customer_following %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('',e.number_customer_common_ary, '','','','','common')"><b><% e.number_customer_common %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('','', e.number_customer_new_ary,'','','','new')"><b><% e.number_customer_new %></b></span></td>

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

    <tr ng-if="!loading.search && datas && datas.length && form.expand">
        <td class="v-align-middle">Thực hiện</td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',e.e_number_customer_following_ary,e.e_number_customer_common_ary,e.e_number_customer_new_ary,'serviceTotal')"><b><% e.e_total_number_customer %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',e.e_number_customer_following_ary,'','','following')"><b><% e.e_number_customer_following %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','',e.e_number_customer_common_ary,'','common')"><b><% e.e_number_customer_common  %></b></span></td>
        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','','',e.e_number_customer_new_ary,'new')"><b><% e.e_number_customer_new  %></b><span></span></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openSettlement(e.e_settlement_contract_ary)"><b><% e.e_commission_sale_settlement %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(e.e_number_contract_ary)"><b><% e.e_number_contract  %></b></span></td>
        <td class="v-align-middle text-right"><b><% e.e_revenue_contract %></b></td>
        <td class="v-align-middle text-right"><b><% e.e_commission_sale %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',e.e_number_wr_contract_ary)"><b><% e.e_number_wr_contract  %></b></span></td>
        <td class="v-align-middle text-right"><b><% e.e_wr_revenue_contract %></b></td>
        <td class="v-align-middle text-right"><b><% e.e_wr_commission_sale  %></b></td>

        <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(e.e_number_contract_ary,e.e_number_wr_contract_ary)"><b><% e.e_total_contract_quantity  %></b></span></td>
        <td class="v-align-middle text-right"><b><% e.e_total_revenue_contract %></b></td>
        <td class="v-align-middle text-right"><b><% e.e_total_commission_sale_value  %></b></td>
    </tr>
    <tr ng-if="!loading.search && datas && datas.length && form.expand">
        <td class="v-align-middle">Hoàn thành</td>
        <td class="v-align-middle text-right <% (e.per_total_number_customer < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_total_number_customer | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (e.per_number_customer_following < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_number_customer_following | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (e.per_number_customer_common < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_number_customer_common | my_number %>%</b></td>
        <td class="v-align-middle text-right <% (e.per_number_customer_new < 100) ? 'color-red' : 'color-black' %>"><b><% e.per_number_customer_new | my_number %>%</b></td>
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
