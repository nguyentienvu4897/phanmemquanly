<table class="table table-condensed table-bordered table-head-border table-striped">
    <thead class="sticky-thead">
    <tr>
        <th rowspan="3">STT</th>
        <th class="space-normal" rowspan="3">Nhân viên</th>
        <th class="space-normal" colspan="4">Khách hãng</th>
        <th class="space-normal" colspan="4">Khách khác</th>
        <th class="space-normal" colspan="6">Tổng cộng</th>
    </tr>
    <tr>
        <th class="space-normal" colspan="2">Hàng hóa</th>
        <th class="space-normal" colspan="2">Dịch vụ</th>
        <th class="space-normal" colspan="2">Hàng hóa</th>
        <th class="space-normal" colspan="2">Dịch vụ</th>
        <th class="space-normal" colspan="2">Hàng hóa</th>
        <th class="space-normal" colspan="2">Dịch vụ</th>
        <th class="space-normal" colspan="2">Tổng cộng</th>
    </tr>
    <tr>
        <th class="space-normal">SL khách</th>
        <th class="space-normal">Doanh số</th>
        <th class="space-normal">SL khách</th>
        <th class="space-normal">Doanh số</th>
        <th class="space-normal">SL khách</th>
        <th class="space-normal">Doanh số</th>
        <th class="space-normal">SL khách</th>
        <th class="space-normal">Doanh số</th>
        <th class="space-normal">SL khách</th>
        <th class="space-normal">Doanh số</th>
        <th class="space-normal">SL khách</th>
        <th class="space-normal">Doanh số</th>
        <th class="space-normal">SL khách</th>
        <th class="space-normal">Doanh số</th>
    </tr>
    </thead>
    <tbody>
    <tr class="font-size-lg" ng-if="!loading.search && datas && datas.length" ng-repeat-start="(d, data) in datas track by $index">
        <td class="text-left v-align-middle"><b><% ((current.page - 1) * per_page) + d + 1 %></b></td>
        <td class="text-left v-align-middle"><b><% data.plan_department_name %></b></td>
        <td class="v-align-middle text-right" ng-click="openQuantityCustomers(data.p_customer_id)"><b><span class="text-info cursor-pointer"><b><% data.corporate_product_customer_number == 0 ? '-' : (data.corporate_product_customer_number | my_number)  %></b></span></td>
        <td class="v-align-middle text-right"><b><span><% data.corporate_product_quantity_value == 0 ? '-' : (data.corporate_product_quantity_value | my_number) %></b></span></td>
        <td class="v-align-middle text-right" ng-click="openQuantityCustomers(data.s_customer_id)"><b><span class="text-info cursor-pointer"><b><% data.corporate_service_customer_number == 0 ? '-' : (data.corporate_service_customer_number | my_number)  %></b></span></td>
        <td class="v-align-middle text-right"><b><span><b><% data.corporate_service_quantity_value == 0 ? '-' : (data.corporate_service_quantity_value | my_number)  %></b></span></td>
        <td class="v-align-middle text-right"><b><span><b><% data.external_product_customer_number == 0 ? '-' : (data.external_product_customer_number | my_number)  %></b></span></td>
        <td class="v-align-middle text-right"><b><span><% data.external_product_quantity_value == 0 ? '-' : (data.external_product_quantity_value | my_number) %></b></span></td>
        <td class="v-align-middle text-right"><b><span><b><% data.external_service_customer_number == 0 ? '-' : (data.external_service_customer_number | my_number)  %></b></span></td>
        <td class="v-align-middle text-right"><b><span><b><% data.external_service_quantity_value == 0 ? '-' : (data.external_service_quantity_value | my_number)  %></b></span></td>
        <td class="v-align-middle text-right"><b><% data.total_product_customer_number == 0 ? '-' : (data.total_product_customer_number | my_number)  %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_product_quantity_value == 0 ? '-' : (data.total_product_quantity_value | my_number)  %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_service_customer_number == 0 ? '-' : (data.total_service_customer_number | my_number)  %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_service_quantity_value == 0 ? '-' : (data.total_service_quantity_value | my_number)  %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_customer_number == 0 ? '-' : (data.total_customer_number | my_number)  %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_quantity_value == 0 ? '-' : (data.total_quantity_value | my_number)   %></b></td>
    </tr>
        <tr style="color:blue" ng-if="!loading.search && datas && datas.length" ng-repeat-start="(sk1, s1) in data.sub1">
            <td class="text-left v-align-middle"><b><% ((current.page - 1) * per_page) + d + 1 %>.<% sk1 + 1 %></b></td>
            <td class="text-left v-align-middle"><b><% s1.name %></b></td>
            <td class="v-align-middle text-right" ng-click="openQuantityCustomers(s1.p_customer_id)"><b><span class="text-info cursor-pointer"><b><% s1.corporate_product_customer_number == 0 ? '-' : (s1.corporate_product_customer_number | my_number)  %></b></span></td>
            <td class="v-align-middle text-right"><b><span><% s1.corporate_product_quantity_value == 0 ? '-' : (s1.corporate_product_quantity_value | my_number) %></b></span></td>
            <td class="v-align-middle text-right" ng-click="openQuantityCustomers(s1.s_customer_id)"><b><span class="text-info cursor-pointer"><b><% s1.corporate_service_customer_number == 0 ? '-' : (s1.corporate_service_customer_number | my_number)  %></b></span></td>
            <td class="v-align-middle text-right"><b><span><b><% s1.corporate_service_quantity_value == 0 ? '-' : (s1.corporate_service_quantity_value | my_number)  %></b></span></td>
            <td class="v-align-middle text-right"><b><span><b><% s1.external_product_customer_number == 0 ? '-' : (s1.external_product_customer_number | my_number)  %></b></span></td>
            <td class="v-align-middle text-right"><b><span><% s1.external_product_quantity_value == 0 ? '-' : (s1.external_product_quantity_value | my_number) %></b></span></td>
            <td class="v-align-middle text-right"><b><span><b><% s1.external_service_customer_number == 0 ? '-' : (s1.external_service_customer_number | my_number)  %></b></span></td>
            <td class="v-align-middle text-right"><b><span><b><% s1.external_service_quantity_value == 0 ? '-' : (s1.external_service_quantity_value | my_number)  %></b></span></td>
            <td class="v-align-middle text-right"><b><% s1.total_product_customer_number == 0 ? '-' : (s1.total_product_customer_number | my_number)  %></b></td>
            <td class="v-align-middle text-right"><b><% s1.total_product_quantity_value == 0 ? '-' : (s1.total_product_quantity_value | my_number)  %></b></td>
            <td class="v-align-middle text-right"><b><% s1.total_service_customer_number == 0 ? '-' : (s1.total_service_customer_number | my_number)  %></b></td>
            <td class="v-align-middle text-right"><b><% s1.total_service_quantity_value == 0 ? '-' : (s1.total_service_quantity_value | my_number)  %></b></td>
            <td class="v-align-middle text-right"><b><% s1.total_customer_number == 0 ? '-' : (s1.total_customer_number | my_number)  %></b></td>
            <td class="v-align-middle text-right"><b><% s1.total_quantity_value == 0 ? '-' : (s1.total_quantity_value | my_number)   %></b></td>
        </tr>
            <tr ng-if="!loading.search && datas && datas.length && form.expand" ng-repeat-start="(sk2, s2) in s1.sub2">
                <td class="text-left v-align-middle"><% ((current.page - 1) * 20) + d + 1 %>.<% sk1 + 1 %>.<% sk2 + 1 %></b></td>
                <td class="text-left v-align-middle"><% s2.name %></td>
                <td class="v-align-middle text-right" ng-click="openQuantityCustomers(s2.p_customer_id)"><span class="text-info cursor-pointer"><% s2.corporate_product_customer_number == 0 ? '-' : (s2.corporate_product_customer_number | my_number)  %></span></td>
                <td class="v-align-middle text-right"><span><% s2.corporate_product_quantity_value == 0 ? '-' : (s2.corporate_product_quantity_value | my_number) %></span></td>
                <td class="v-align-middle text-right" ng-click="openQuantityCustomers(s2.s_customer_id)"><span class="text-info cursor-pointer"><% s2.corporate_service_customer_number == 0 ? '-' : (s2.corporate_service_customer_number | my_number)  %></span></td>
                <td class="v-align-middle text-right"><span><% s2.corporate_service_quantity_value == 0 ? '-' : (s2.corporate_service_quantity_value | my_number)  %></span></td>
                <td class="v-align-middle text-right"><span><% s2.external_product_customer_number == 0 ? '-' : (s2.external_product_customer_number | my_number)  %></span></td>
                <td class="v-align-middle text-right"><span><% s2.external_product_quantity_value == 0 ? '-' : (s2.external_product_quantity_value | my_number) %></span></td>
                <td class="v-align-middle text-right"><span><% s2.external_service_customer_number == 0 ? '-' : (s2.external_service_customer_number | my_number)  %></span></td>
                <td class="v-align-middle text-right"><span><% s2.external_service_quantity_value == 0 ? '-' : (s2.external_service_quantity_value | my_number)  %></span></td>
                <td class="v-align-middle text-right"><% s2.total_product_customer_number == 0 ? '-' : (s2.total_product_customer_number | my_number)  %></td>
                <td class="v-align-middle text-right"><% s2.total_product_quantity_value == 0 ? '-' : (s2.total_product_quantity_value | my_number)  %></td>
                <td class="v-align-middle text-right"><% s2.total_service_customer_number == 0 ? '-' : (s2.total_service_customer_number | my_number)  %></td>
                <td class="v-align-middle text-right"><% s2.total_service_quantity_value == 0 ? '-' : (s2.total_service_quantity_value | my_number)  %></td>
                <td class="v-align-middle text-right"><% s2.total_customer_number == 0 ? '-' : (s2.total_customer_number | my_number)  %></td>
                <td class="v-align-middle text-right"><% s2.total_quantity_value == 0 ? '-' : (s2.total_quantity_value | my_number)   %></td>
            </tr>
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
