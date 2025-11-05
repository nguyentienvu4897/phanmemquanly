<table class="table table-condensed table-bordered table-head-border table-striped">
    <thead class="sticky-thead">
    <tr>
        <th rowspan="2">STT</th>
        <th class="space-normal" rowspan="2">Phòng ban/Bộ phận</th>
        <th class="space-normal" rowspan="2">Chỉ tiêu</th>
        <th class="space-normal" rowspan="2" ng-click="sortTable('total_number_employee')">
            SL nhân sự
            <i ng-if="sortColumn == 'total_number_employee'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_employee'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" rowspan="2" ng-click="sortTable('number_employee_new')">
            SL nhân sự mới
            <i ng-if="sortColumn == 'number_employee_new'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'number_employee_new'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
        <th class="space-normal" rowspan="2" ng-click="sortTable('total_number_customer')">
            SL khách hàng
            <i ng-if="sortColumn == 'total_number_customer'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'total_number_customer'" class="fa fa-sort" aria-hidden="true"></i>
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
        <th class="space-normal" rowspan="2" ng-click="sortTable('number_province')">
            SL thị trường
            <i ng-if="sortColumn == 'number_province'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
            <i ng-if="sortColumn != 'number_province'" class="fa fa-sort" aria-hidden="true"></i>
        </th>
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
    </thead>
    <tbody>
        <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(ek, e) in datas track by $index">
            <td class="text-left v-align-middle" rowspan="3"><% ((current.page - 1) * per_page) + ek + 1 %></td>
            <td class="text-left v-align-middle" rowspan="3">
                <% e.fullname %>
            </td>
            <td class="v-align-middle">Kế hoạch</td>
            <td class="v-align-middle text-right">-</td>
            <td class="v-align-middle text-right">-</td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(e.number_customer_following_ary, e.number_customer_common_ary, e.number_customer_new_ary,'','','','planTotal')"><% e.total_number_customer %></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers(e.number_customer_following_ary,'', '','','','','following')"><% e.number_customer_following %></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('',e.number_customer_common_ary, '','','','','common')"><b><% e.number_customer_common %></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('','', e.number_customer_new_ary,'','','','new')"><% e.number_customer_new %></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityProvinces(e.number_province_ary)"><% e.number_province %></span></td>
            <td class="v-align-middle text-right"><% e.product_order_quantity %></td>
            <td class="v-align-middle text-right"><% e.product_order_quantity_value %></td>
            <td class="v-align-middle text-right"><% e.service_order_quantity %></td>
            <td class="v-align-middle text-right"><% e.service_order_quantity_value %></td>
            <td class="v-align-middle text-right"><% e.total_order_quantity %></td>
            <td class="v-align-middle text-right"><% e.total_order_quantity_value %></td>
        </tr>
        <tr>
            <td class="v-align-middle">Thực hiện</td>
            <td class="v-align-middle text-right">-</td>
            <td class="v-align-middle text-right">-</td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',e.e_number_customer_following_ary,e.e_number_customer_common_ary,e.e_number_customer_new_ary,'serviceTotal')"><% e.e_total_number_customer %></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '',e.e_number_customer_following_ary,'','','following')"><% e.e_number_customer_following %></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','',e.e_number_customer_common_ary,'','common')"><% e.e_number_customer_common %></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityCustomers('', '', '','','',data.e_number_customer_new_ary,'new')"><% e.e_number_customer_new %></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityProvinces('',e.e_number_province_ary)"><% e.e_number_province %></span></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(e.quotations_id)"><% e.e_product_order_quantity %></span></td>
            <td class="v-align-middle text-right"><% e.e_product_order_quantity_value %></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations('',e.wr_id)"><% e.e_service_order_quantity %></span></td>
            <td class="v-align-middle text-right"><% e.e_service_order_quantity_value %></td>
            <td class="v-align-middle text-right"><span class="text-info cursor-pointer" ng-click="openQuantityQuotations(e.quotations_id,e.wr_id)"><% e.e_total_order_quantity %></span></td>
            <td class="v-align-middle text-right"><% e.e_total_order_quantity_value %></td>
        </tr>
        <tr>
            <td class="v-align-middle">Hoàn thành</td>
            <td class="v-align-middle text-right">-</td>
            <td class="v-align-middle text-right">-</td>
            <td class="v-align-middle text-right <% (e.per_total_number_customer < 100) ? 'color-red' : '' %>"><% e.per_total_number_customer | my_number %>%</td>
            <td class="v-align-middle text-right <% (e.per_number_customer_following < 100) ? 'color-red' : '' %>"><% e.per_number_customer_following | my_number %>%</td>
            <td class="v-align-middle text-right <% (e.per_number_customer_common < 100) ? 'color-red' : '' %>"><% e.per_number_customer_common | my_number %>%</td>
            <td class="v-align-middle text-right <% (e.per_number_customer_new < 100) ? 'color-red' : '' %>"><% e.per_number_customer_new | my_number %>%</td>
            <td class="v-align-middle text-right <% (e.per_number_province < 100) ? 'color-red' : '' %>"><% e.per_number_province | my_number %>%</td>
            <td class="v-align-middle text-right <% (e.per_product_order_quantity < 100) ? 'color-red' : '' %>"><% e.per_product_order_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (e.per_product_order_quantity_value < 100) ? 'color-red' : '' %>"><% e.per_product_order_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (e.per_service_order_quantity < 100) ? 'color-red' : '' %>"><% e.per_service_order_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (e.per_service_order_quantity_value < 100) ? 'color-red' : '' %>"><% e.per_service_order_quantity_value | my_number %>%</td>
            <td class="v-align-middle text-right <% (e.per_total_order_quantity < 100) ? 'color-red' : '' %>"><% e.per_total_order_quantity | my_number %>%</td>
            <td class="v-align-middle text-right <% (e.per_total_order_quantity_value < 100) ? 'color-red' : '' %>"><% e.per_total_order_quantity_value | my_number %>%</td>
        </tr>
        <tr ng-repeat-end></tr>
        <tr ng-if="loading.search">
            <td colspan="16"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
        </tr>
        <tr ng-if="!loading.search && (!datas || !datas.length)">
            <td colspan="16">Chưa có dữ liệu</td>
        </tr>
    </tbody>
</table>
