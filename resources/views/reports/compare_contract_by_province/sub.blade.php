<table class="table table-condensed table-bordered table-head-border table-striped">
    <thead class="sticky-thead">
    <tr>
        <th rowspan="2">STT</th>
        <th class="space-normal" rowspan="2">Tỉnh/TP</th>
        <th class="space-normal" colspan="3"><% getNameProvince1(form.province_id_1) %></th>
        <th class="space-normal" colspan="3"><% getNameProvince2(form.province_id_2) %></th>
        <th class="space-normal" colspan="3">Chênh lệch giá trị</th>
        <th class="space-normal" colspan="3">Tỉ lệ chênh lệch</th>
    </tr>
    <tr>
        <th class="space-normal">SL khách hàng</th>
        <th class="space-normal">SL hợp đồng</th>
        <th class="space-normal">Giá trị hợp đồng</th>

        <th class="space-normal">SL khách hàng</th>
        <th class="space-normal">SL hợp đồng</th>
        <th class="space-normal">Giá trị hợp đồng</th>

        <th class="space-normal">SL khách hàng</th>
        <th class="space-normal">SL hợp đồng</th>
        <th class="space-normal">Giá trị hợp đồng</th>

        <th class="space-normal">SL khách hàng</th>
        <th class="space-normal">SL hợp đồng</th>
        <th class="space-normal">Giá trị hợp đồng</th>
    </tr>
    <tr class="text-bold-small">
        <th colspan="2" class="text-center v-align-middle">Tổng cộng</th>
        <th class="v-align-middle text-right"><% summary.total_number_customer | my_number %></th>
        <th class="v-align-middle text-right"><% summary.total_order_quantity | my_number %></th>
        <th class="v-align-middle text-right"><% summary.total_order_quantity_value | my_number %></th>
        <th class="v-align-middle text-right"><% summary.total_number_customer_ | my_number %></th>
        <th class="v-align-middle text-right"><% summary.total_order_quantity_ | my_number %></th>
        <th class="v-align-middle text-right"><% summary.total_order_quantity_value_ | my_number %></th>
        <th class="v-align-middle text-right"><% summary.diff_total_number_customer | my_number %></th>
        <th class="v-align-middle text-right"><% summary.diff_total_order_quantity | my_number %></th>
        <th class="v-align-middle text-right"><% summary.diff_total_order_quantity_value | my_number %></th>
        <th class="v-align-middle text-right"><% summary.diff_total_number_customer_percent | my_number %> %</th>
        <th class="v-align-middle text-right"><% summary.diff_total_order_quantity_percent | my_number %> %</th>
        <th class="v-align-middle text-right"><% summary.diff_total_order_quantity_value_percent | my_number %> %</th>
    </tr>
    </thead>
    <tbody>
    <tr ng-if="!loading.search && datas && datas.length" ng-repeat="(d, data) in datas track by $index">
        <td class="text-left v-align-middle"><b><% d + 1 %></b></td>
        <td class="text-left v-align-middle"><b>Tháng <% data.month %></b></td>
        <td class="v-align-middle text-right"><b><% data.number_customer | my_number %></b></td>
        <td class="v-align-middle text-right"><b><% data.number_quotation | my_number %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_after_vat | my_number %></b></td>
        <td class="v-align-middle text-right"><b><% data.number_customer_ | my_number %></b></td>
        <td class="v-align-middle text-right"><b><% data.number_quotation_ | my_number %></b></td>
        <td class="v-align-middle text-right"><b><% data.total_after_vat_  | my_number %></b></td>

        <td class="v-align-middle text-right"><b><% data.diff_total_number_customer | my_number %></b></td>
        <td class="v-align-middle text-right"><b><% data.diff_total_order_quantity | my_number %></b></td>
        <td class="v-align-middle text-right"><b><% data.diff_total_order_quantity_value | my_number %></b></td>
        <td class="v-align-middle text-right"><b><% data.diff_total_number_customer_percent | my_number %> %</b></td>
        <td class="v-align-middle text-right"><b><% data.diff_total_order_quantity_percent | my_number %> %</b></td>
        <td class="v-align-middle text-right"><b><% data.diff_total_order_quantity_value_percent  | my_number %> %</b></td>

    </tr>

    <tr ng-if="loading.search">
        <td colspan="16"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
    </tr>
    <tr ng-if="!loading.search && (!datas || !datas.length)">
        <td colspan="16">Chưa có dữ liệu</td>
    </tr>
    </tbody>
</table>
