<table class="table table-condensed table-bordered table-head-border table-striped">
    <thead class="sticky-thead">
    <tr>
        <th rowspan="2">STT</th>
        <th class="space-normal" rowspan="2">Phòng ban</th>
        <th class="space-normal" rowspan="2">Chỉ tiêu</th>
        <th class="space-normal" rowspan="2" >
            SL khách
        </th>
        <th class="space-normal" rowspan="2" ng-click="sortTable('number_customer_following')">
            KH đang theo dõi
            <i ng-if="sortColumn == 'number_customer_following'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'number_customer_following'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" rowspan="2" ng-click="sortTable('number_customer_common')">
            KH chung
            <i ng-if="sortColumn == 'number_customer_common'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'number_customer_common'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" rowspan="2" ng-click="sortTable('number_customer_new')">
            KH mới khai thác
            <i ng-if="sortColumn == 'number_customer_new'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'number_customer_new'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" rowspan="2" ng-click="sortTable('settlement_standard_value')">
            DSTC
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
        <th class="space-normal" ng-click="sortTable('standard_sale')">DSTC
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
        <th class="space-normal" ng-click="sortTable('service_standard_sale')">DSTC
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
        <th class="space-normal" ng-click="sortTable('total_standard_sale')">DSTC
            <i ng-if="sortColumn == 'total_standard_sale'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_standard_sale'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
    </tr>
    <tr class="text-bold-small">
        <th rowspan="3" colspan="2" class="text-center v-align-middle">Tổng cộng</th>
        <th class="v-align-middle text-left">Kế hoạch</th>
        <th class="v-align-middle text-right"><% summary.total_number_customer | my_number %></th>
        <th class="v-align-middle text-right"><% summary.number_customer_following | my_number %></th>
        <th class="v-align-middle text-right"><% summary.number_customer_common | my_number %></th>
        <th class="v-align-middle text-right"><% summary.number_customer_new | my_number %></th>
        <th class="v-align-middle text-right"><% summary.settlement_standard_value | my_number %></th>
        <th class="v-align-middle text-right"><% summary.order_quantity | my_number %></th>
        <th class="v-align-middle text-right"><% summary.order_quantity_value | my_number %></th>
        <th class="v-align-middle text-right"><% summary.standard_sale | my_number %></th>
        <th class="v-align-middle text-right"><% summary.service_quantity | my_number %></th>
        <th class="v-align-middle text-right"><% summary.service_quantity_value | my_number %></th>
        <th class="v-align-middle text-right"><% summary.service_standard_sale | my_number %></th>
        <th class="v-align-middle text-right"><% summary.total_quantity | my_number %></th>
        <th class="v-align-middle text-right"><% summary.total_quantity_value | my_number %></th>
        <th class="v-align-middle text-right"><% summary.total_standard_sale | my_number %></th>
    </tr>
    <tr class="text-bold-small">
        <th class="v-align-middle text-left">Thực hiện</th>
        <th class="v-align-middle text-right"><% summary.e_total_number_customer | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_number_customer_following | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_number_customer_common | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_number_customer_new | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_commission_sale_settlement | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_number_contract | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_revenue_contract | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_commission_sale | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_number_wr_contract | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_wr_revenue_contract | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_wr_commission_sale | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_total_contract_quantity | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_total_revenue_contract | my_number %></th>
        <th class="v-align-middle text-right"><% summary.e_total_commission_sale_value | my_number %></th>
    </tr>
    <tr>
        <th class="v-align-middle text-left">Tỷ lệ hoàn thành</th>
        <th class="v-align-middle text-right"><% summary.per_total_number_customer | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_number_customer_following | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_number_customer_common | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_number_customer_new | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_settlement_standard_value | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_order_quantity | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_order_quantity_value | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_standard_sale | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_service_quantity | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_service_quantity_value | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_service_standard_sale | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_total_quantity | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_total_quantity_value | my_number %>%</th>
        <th class="v-align-middle text-right"><% summary.per_total_standard_sale | my_number %>%</th>
    </tr>
    </thead>
    <tbody>
    <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(d, data) in datas track by $index">
        <td class="text-left v-align-middle" rowspan="3"><b><% (current.page - 1) * per_page + $index + 1 %></b></td>
        <td class="text-left v-align-middle text-bold" style="text-transform: uppercase" rowspan="3"><b><% data.province_name %></b></td>
        <td class="v-align-middle text-bold">Kế hoạch</td>
        <td class="v-align-middle text-right text-bold "><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(data.number_customer_following_ary, data.number_customer_common_ary, data.number_customer_new_ary,'','','','planTotal')"><b><% data.total_number_customer %></b></span></td>
        <td class="v-align-middle text-right text-bold"><b><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(data.number_customer_following_ary,'', '','','','','following')"><% data.number_customer_following  %></b></span></td>
        <td class="v-align-middle text-right text-bold"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('',data.number_customer_common_ary, '','','','','common')"><b><% data.number_customer_common  %></b></span></td>
        <td class="v-align-middle text-right text-bold"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('','', data.number_customer_new_ary,'','','','new')"><b><% data.number_customer_new  %></b></span></td>
        <td class="v-align-middle text-right text-bold"><% data.settlement_standard_value  %></td>
        <td class="v-align-middle text-right text-bold"><% data.order_quantity  %></td>
        <td class="v-align-middle text-right text-bold"><% data.order_quantity_value  %></td>
        <td class="v-align-middle text-right text-bold"><% data.standard_sale  %></td>
        <td class="v-align-middle text-right text-bold"><% data.service_quantity  %></td>
        <td class="v-align-middle text-right text-bold"><% data.service_quantity_value  %></td>
        <td class="v-align-middle text-right text-bold"><% data.service_standard_sale  %></td>
        <td class="v-align-middle text-right text-bold"><% data.total_quantity  %></td>
        <td class="v-align-middle text-right text-bold"><% data.total_quantity_value  %></td>
        <td class="v-align-middle text-right text-bold"><% data.total_standard_sale  %></td>
    </tr>
    <tr>
        <td class="v-align-middle text-bold">Thực hiện</td>
        <td class="v-align-middle text-right text-bold"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',data.e_number_customer_following_ary,data.e_number_customer_common_ary,data.e_number_customer_new_ary,'serviceTotal')"><b><% data.e_total_number_customer %></b></span></td>
        <td class="v-align-middle text-right text-bold"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',data.e_number_customer_following_ary,'','','following')"><b><% data.e_number_customer_following %></b></span></td>
        <td class="v-align-middle text-right text-bold"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','',data.e_number_customer_common_ary,'','common')"><b><% data.e_number_customer_common  %></b></span></td>
        <td class="v-align-middle text-right text-bold"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','','',data.e_number_customer_new_ary,'new')"><b><% data.e_number_customer_new  %></b><span></span></td>
        <td class="v-align-middle text-right text-bold"><span class="text-info cursor-pointer" ng-click="openSettlement(data.e_settlement_contract_ary)"><b><% data.e_commission_sale_settlement  %></b></td>
        <td class="v-align-middle text-right text-bold"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(data.e_number_contract_ary)"><b><% data.e_number_contract  %></b></span></td>
        <td class="v-align-middle text-right text-bold"><b><% data.e_revenue_contract  %></b></td>
        <td class="v-align-middle text-right text-bold"><b><% data.e_commission_sale  %></b></td>

        <td class="v-align-middle text-right text-bold"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',data.e_number_wr_contract_ary)"><b><% data.e_number_wr_contract  %></b></span></td>
        <td class="v-align-middle text-right text-bold"><b><% data.e_wr_revenue_contract  %></b></td>
        <td class="v-align-middle text-right text-bold"><b><% data.e_wr_commission_sale   %></b></td>

        <td class="v-align-middle text-right text-bold"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(data.e_number_contract_ary,data.e_number_wr_contract_ary)"><b><% data.e_total_contract_quantity  %></b></span></td>
        <td class="v-align-middle text-right text-bold"><b><% data.e_total_revenue_contract  %></b></td>
        <td class="v-align-middle text-right text-bold"><b><% data.e_total_commission_sale_value   %></b></td>
    </tr>
    <tr>
        <td class="v-align-middle text-bold">Tỷ lệ hoàn thành</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_total_number_customer < 100) ? 'color-red' : 'color-black' %>"><% data.per_total_number_customer | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_number_customer_following < 100) ? 'color-red' : 'color-black' %>"><% data.per_number_customer_following | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_number_customer_common < 100) ? 'color-red' : 'color-black' %>"><% data.per_number_customer_common | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_number_customer_new < 100) ? 'color-red' : 'color-black' %>"><% data.per_number_customer_new | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_settlement_standard_value < 100) ? 'color-red' : 'color-black' %>"><% data.per_settlement_standard_value | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_order_quantity < 100) ? 'color-red' : 'color-black' %>"><% data.per_order_quantity | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% data.per_order_quantity_value | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% data.per_standard_sale | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_service_quantity < 100) ? 'color-red' : 'color-black' %>"><% data.per_service_quantity | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_service_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% data.per_service_quantity_value | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_service_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% data.per_service_standard_sale | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_total_quantity < 100) ? 'color-red' : 'color-black' %>"><% data.per_total_quantity | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_total_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% data.per_total_quantity_value | my_number %>%</td>
        <td class="v-align-middle text-right  text-bold <% (data.per_total_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% data.per_total_standard_sale | my_number %>%</td>
    </tr>
        <tr style="color:blue" ng-if="!loading.search && datas && datas.length" ng-repeat-start="(mk, m) in data.month">
            <td class="text-left v-align-middle" rowspan="3"><b>
                    <% (current.page - 1) * per_page + ($parent.$parent.$index + 1) +'.'+ ($index + 1) %>
                </b></td>
            <td class="text-left v-align-middle" rowspan="3">
                <b>Tháng <% m.month %></b>
            </td>
            <td class="v-align-middle"><b>Kế hoạch</b></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(m.number_customer_following_ary, m.number_customer_common_ary, m.number_customer_new_ary,'','','','planTotal')"><b><% m.total_number_customer%></b></span></td>
            <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(m.number_customer_following_ary,'', '','','','','following')"><% m.number_customer_following %></b></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('',m.number_customer_common_ary, '','','','','common')"><b><% m.number_customer_common %></b></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('','', m.number_customer_new_ary,'','','','new')"><b><% m.number_customer_new %></b></span></td>
            <td class="v-align-middle text-right"><% m.settlement_standard_value %></td>
            <td class="v-align-middle text-right"><% m.order_quantity %></td>
            <td class="v-align-middle text-right"><% m.order_quantity_value %></td>
            <td class="v-align-middle text-right"><% m.standard_sale %></td>
            <td class="v-align-middle text-right"><% m.service_quantity %></td>
            <td class="v-align-middle text-right"><% m.service_quantity_value %></td>
            <td class="v-align-middle text-right"><% m.service_standard_sale %></td>
            <td class="v-align-middle text-right"><% m.total_quantity %></td>
            <td class="v-align-middle text-right"><% m.total_quantity_value %></td>
            <td class="v-align-middle text-right"><% m.total_standard_sale %></td>
        </tr>
        <tr style="color:blue">
            <td class="v-align-middle"><b>Thực hiện</b></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',m.e_number_customer_following_ary,m.e_number_customer_common_ary,m.e_number_customer_new_ary,'serviceTotal')"><b><% m.e_total_number_customer %></b></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',m.e_number_customer_following_ary,'','','following')"><b><% m.e_number_customer_following %></b></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','',m.e_number_customer_common_ary,'','common')"><b><% m.e_number_customer_common  %></b></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','','',m.e_number_customer_new_ary,'new')"><b><% m.e_number_customer_new  %></b><span></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openSettlement(m.e_settlement_contract_ary)"><b><% m.e_commission_sale_settlement  %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(m.e_number_contract_ary)"><b><% m.e_number_contract  %></b></span></td>
            <td class="v-align-middle text-right"><b><% m.e_revenue_contract  %></b></td>
            <td class="v-align-middle text-right"><b><% m.e_commission_sale  %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',m.e_number_wr_contract_ary)"><b><% m.e_number_wr_contract  %></b></span></td>
            <td class="v-align-middle text-right"><b><% m.e_wr_revenue_contract  %></b></td>
            <td class="v-align-middle text-right"><b><% m.e_wr_commission_sale   %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(m.e_number_contract_ary,m.e_number_wr_contract_ary)"><b><% m.e_total_contract_quantity  %></b></span></td>
            <td class="v-align-middle text-right"><b><% m.e_total_revenue_contract  %></b></td>
            <td class="v-align-middle text-right"><b><% m.e_total_commission_sale_value   %></b></td>
        </tr>
        <tr style="color:blue">
            <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
            <td class="v-align-middle text-right <% (m.per_total_number_customer < 100) ? 'color-red' : 'color-black' %>"><% m.per_total_number_customer | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_number_customer_following < 100) ? 'color-red' : 'color-black' %>"><% m.per_number_customer_following | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_number_customer_common < 100) ? 'color-red' : 'color-black' %>"><% m.per_number_customer_common | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_number_customer_new < 100) ? 'color-red' : 'color-black' %>"><% m.per_number_customer_new | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_settlement_standard_value < 100) ? 'color-red' : 'color-black' %>"><% m.per_settlement_standard_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_order_quantity < 100) ? 'color-red' : 'color-black' %>"><% m.per_order_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% m.per_order_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% m.per_standard_sale | my_number %></td>
            <td class="v-align-middle text-right <% (m.per_service_quantity < 100) ? 'color-red' : 'color-black' %>"><% m.per_service_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_service_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% m.per_service_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_service_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% m.per_service_standard_sale | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_total_quantity < 100) ? 'color-red' : 'color-black' %>"><% m.per_total_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_total_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% m.per_total_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (m.per_total_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% m.per_total_standard_sale | my_number %>%</td>
        </tr>

        <tr  ng-if="!loading.search && datas && datas.length && form.expand" ng-repeat-start="(dk,de) in m.department">
            <td class="text-left v-align-middle" rowspan="3"><b>
                    <% (current.page - 1) * per_page + ($parent.$parent.$parent.$index + 1) +'.'+ ($parent.$parent.$index + 1) + '.' + ($index + 1) %>
                </b></td>
            <td class="text-left v-align-middle" rowspan="3">
                <b><% de.name %></b>
            </td>
            <td class="v-align-middle"><b>Kế hoạch</b></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(de.number_customer_following_ary, de.number_customer_common_ary, de.number_customer_new_ary,'','','','planTotal')"><b><% de.total_number_customer%></b></span></td>
            <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(de.number_customer_following_ary,'', '','','','','following')"><% de.number_customer_following %></b></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('',de.number_customer_common_ary, '','','','','common')"><b><% de.number_customer_common %></b></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('','', de.number_customer_new_ary,'','','','new')"><b><% de.number_customer_new %></b></span></td>
            <td class="v-align-middle text-right"><% de.settlement_standard_value %></td>
            <td class="v-align-middle text-right"><% de.order_quantity %></td>
            <td class="v-align-middle text-right"><% de.order_quantity_value %></td>
            <td class="v-align-middle text-right"><% de.standard_sale %></td>
            <td class="v-align-middle text-right"><% de.service_quantity %></td>
            <td class="v-align-middle text-right"><% de.service_quantity_value %></td>
            <td class="v-align-middle text-right"><% de.service_standard_sale %></td>
            <td class="v-align-middle text-right"><% de.total_quantity %></td>
            <td class="v-align-middle text-right"><% de.total_quantity_value %></td>
            <td class="v-align-middle text-right"><% de.total_standard_sale %></td>
        </tr>
        <tr ng-if="!loading.search && datas && datas.length && form.expand">
            <td class="v-align-middle"><b>Thực hiện</b></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',de.e_number_customer_following_ary,de.e_number_customer_common_ary,de.e_number_customer_new_ary,'serviceTotal')"><b><% de.e_total_number_customer %></b></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',de.e_number_customer_following_ary,'','','following')"><b><% de.e_number_customer_following %></b></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','',de.e_number_customer_common_ary,'','common')"><b><% de.e_number_customer_common  %></b></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','','',de.e_number_customer_new_ary,'new')"><b><% de.e_number_customer_new  %></b><span></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openSettlement(de.e_settlement_contract_ary)"><b><% de.e_commission_sale_settlement  %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(de.e_number_contract_ary)"><b><% de.e_number_contract  %></b></span></td>
            <td class="v-align-middle text-right"><b><% de.e_revenue_contract  %></b></td>
            <td class="v-align-middle text-right"><b><% de.e_commission_sale  %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',de.e_number_wr_contract_ary)"><b><% de.e_number_wr_contract  %></b></span></td>
            <td class="v-align-middle text-right"><b><% de.e_wr_revenue_contract  %></b></td>
            <td class="v-align-middle text-right"><b><% de.e_wr_commission_sale   %></b></td>

            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(de.e_number_contract_ary,de.e_number_wr_contract_ary)"><b><% de.e_total_contract_quantity  %></b></span></td>
            <td class="v-align-middle text-right"><b><% de.e_total_revenue_contract  %></b></td>
            <td class="v-align-middle text-right"><b><% de.e_total_commission_sale_value   %></b></td>
        </tr>
        <tr ng-if="!loading.search && datas && datas.length && form.expand">
            <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
            <td class="v-align-middle text-right <% (de.per_total_number_customer < 100) ? 'color-red' : 'color-black' %>"><% de.per_total_number_customer | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_number_customer_following < 100) ? 'color-red' : 'color-black' %>"><% de.per_number_customer_following | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_number_customer_common < 100) ? 'color-red' : 'color-black' %>"><% de.per_number_customer_common | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_number_customer_new < 100) ? 'color-red' : 'color-black' %>"><% de.per_number_customer_new | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_settlement_standard_value < 100) ? 'color-red' : 'color-black' %>"><% de.per_settlement_standard_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_order_quantity < 100) ? 'color-red' : 'color-black' %>"><% de.per_order_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% de.per_order_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% de.per_standard_sale | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_service_quantity < 100) ? 'color-red' : 'color-black' %>"><% de.per_service_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_service_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% de.per_service_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_service_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% de.per_service_standard_sale | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_total_quantity < 100) ? 'color-red' : 'color-black' %>"><% de.per_total_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_total_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% de.per_total_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (de.per_total_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% de.per_total_standard_sale | my_number %>%</td>
        </tr>
            <tr ng-if="!loading.search && datas && datas.length && form.expand" ng-repeat-start="(ek, e) in de.employee">
                <td class="text-left v-align-middle" rowspan="3">
                    <% (current.page - 1) * per_page + ($parent.$parent.$parent.$parent.$index + 1) +'.'+ ($parent.$parent.$parent.$index + 1) + '.' + ($parent.$parent.$index + 1) + '.' +($index + 1) %>
                </td>
                <td class="text-left v-align-middle" rowspan="3">
                    <% e.fullname %>
                </td>
                <td class="v-align-middle"><b>Kế hoạch</b></td>
                <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(e.number_customer_following_ary, e.number_customer_common_ary, e.number_customer_new_ary,'','','','planTotal')"><b><% e.total_number_customer %></b></span></td>
                <td class="v-align-middle text-right"><b><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(e.number_customer_following_ary,'', '','','','','following')"><% e.number_customer_following  %></b></span></td>
                <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('',e.number_customer_common_ary, '','','','','common')"><b><% e.number_customer_common  %></b></span></td>
                <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('','', e.number_customer_new_ary,'','','','new')"><b><% e.number_customer_new  %></b></span></td>
                <td class="v-align-middle text-right"><% e.settlement_standard_value  %></td>
                <td class="v-align-middle text-right"><% e.order_quantity  %></td>
                <td class="v-align-middle text-right"><% e.order_quantity_value  %></td>
                <td class="v-align-middle text-right"><% e.standard_sale  %></td>
                <td class="v-align-middle text-right"><% e.service_quantity  %></td>
                <td class="v-align-middle text-right"><% e.service_quantity_value  %></td>
                <td class="v-align-middle text-right"><% e.service_standard_sale  %></td>
                <td class="v-align-middle text-right"><% e.total_quantity  %></td>
                <td class="v-align-middle text-right"><% e.total_quantity_value  %></td>
                <td class="v-align-middle text-right"><% e.total_standard_sale  %></td>
            </tr>
            <tr ng-if="!loading.search && datas && datas.length && form.expand">
                <td class="v-align-middle"><b>Thực hiện</b></td>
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
                <td class="v-align-middle"><b>Tỷ lệ hoàn thành</b></td>
                <td class="v-align-middle text-right <% (e.per_total_number_customer < 100) ? 'color-red' : 'color-black' %>"><% e.per_total_number_customer | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_number_customer_following < 100) ? 'color-red' : 'color-black' %>"><% e.per_number_customer_following | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_number_customer_common < 100) ? 'color-red' : 'color-black' %>"><% e.per_number_customer_common | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_number_customer_new < 100) ? 'color-red' : 'color-black' %>"><% e.per_number_customer_new | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_settlement_standard_value < 100) ? 'color-red' : 'color-black' %>"><% e.per_settlement_standard_value | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_order_quantity < 100) ? 'color-red' : 'color-black' %>"><% e.per_order_quantity | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_order_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% e.per_order_quantity_value | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% e.per_standard_sale | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_service_quantity < 100) ? 'color-red' : 'color-black' %>"><% e.per_service_quantity | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_service_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% e.per_service_quantity_value | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_service_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% e.per_service_standard_sale | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_total_quantity < 100) ? 'color-red' : 'color-black' %>"><% e.per_total_quantity | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_total_quantity_value < 100) ? 'color-red' : 'color-black' %>"><% e.per_total_quantity_value | my_number %>%</td>
                <td class="v-align-middle text-right <% (e.per_total_standard_sale < 100) ? 'color-red' : 'color-black' %>"><% e.per_total_standard_sale | my_number %>%</td>
            </tr>
            <tr ng-repeat-end></tr>
        <tr ng-repeat-end></tr>
    <tr ng-repeat-end></tr>
    <tr ng-repeat-end></tr>

    <tr ng-if="loading.search">
        <td colspan="17"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
    </tr>
    <tr ng-if="!loading.search && (!datas || !datas.length)">
        <td colspan="17">Chưa có dữ liệu</td>
    </tr>
    </tbody>
</table>
