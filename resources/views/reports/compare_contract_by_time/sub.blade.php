<table class="table table-condensed table-bordered table-head-border table-striped">
    <thead class="sticky-thead">
    <tr>
        <th rowspan="2">STT</th>
        <th class="space-normal" rowspan="2">Tỉnh/TP</th>
        <th class="space-normal" colspan="3"> <% table_title.title_p %></th>
        <th class="space-normal" colspan="3"><% table_title.title_c %></th>
        <th class="space-normal" colspan="3">Chênh lệch giá trị</th>
        <th class="space-normal" colspan="3">Tỷ lệ chênh lệch</th>
    </tr>
    <tr>
        <th class="space-normal">SL Khách hàng</th>
        <th class="space-normal">SL hợp đồng</th>
        <th class="space-normal">Giá trị hợp đồng</th>
        <th class="space-normal">SL Khách hàng</th>
        <th class="space-normal">SL hợp đồng</th>
        <th class="space-normal">Giá trị hợp đồng</th>
        <th class="space-normal">SL Khách hàng</th>
        <th class="space-normal">SL hợp đồng</th>
        <th class="space-normal">Giá trị hợp đồng</th>
        <th class="space-normal">SL Khách hàng</th>
        <th class="space-normal">SL hợp đồng</th>
        <th class="space-normal">Giá trị hợp đồng</th>
    </tr>
    <tr class="text-bold-small">
        <th colspan="2" class="text-center v-align-middle">Khu vực báo cáo </th>
        <th class="v-align-middle text-right"><% summary.number_customer | my_number %></th>
        <th class="v-align-middle text-right"><% summary.number_contract | my_number %></th>
        <th class="v-align-middle text-right"><% summary.total_after_vat | numberOrHyphen %></th>
        <th class="v-align-middle text-right"><% summary.c_number_customer | my_number %></th>
        <th class="v-align-middle text-right"><% summary.c_number_contract | my_number %></th>
        <th class="v-align-middle text-right"><% summary.c_total_after_vat | numberOrHyphen %></th>
        <th class="v-align-middle text-right"><% summary.number_customer_diff | my_number %></th>
        <th class="v-align-middle text-right"><% summary.number_contract_diff | my_number %></th>
        <th class="v-align-middle text-right"><% summary.total_after_vat_diff | numberOrHyphen %></th>
        <th class="v-align-middle text-right"><% summary.per_number_customer %>%</th>
        <th class="v-align-middle text-right"><% summary.per_number_contract %>%</th>
        <th class="v-align-middle text-right"><% summary.per_total_after_vat %>%</th>
    </tr>
    </thead>
    <tbody>
    <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(d, data) in datas track by $index">
        <td class="text-left v-align-middle"><% d + 1 %></td>
        <td class="text-left v-align-middle"><% data.name %></td>
        <td class="v-align-middle text-right"><% data.number_customer %></td>
        <td class="v-align-middle text-right"><% data.number_contract ? (data.number_contract | my_number) : '-' %></td>
        <td class="v-align-middle text-right"><% data.total_after_vat | numberOrHyphen %></td>
        <td class="v-align-middle text-right"><% data.c_number_customer %></td>
        <td class="v-align-middle text-right"><% data.c_number_contract ? (data.c_number_contract | my_number) : '-' %></td>
        <td class="v-align-middle text-right"><% data.c_total_after_vat | numberOrHyphen %></td>
        <td class="v-align-middle text-right"><% data.number_customer_diff | my_number %></td>
        <td class="v-align-middle text-right"><% data.number_contract_diff | my_number %></td>
        <td class="v-align-middle text-right"><% data.total_after_vat_diff | numberOrHyphen %></td>
        <td class="v-align-middle text-right"><% data.per_number_customer %>%</td>
        <td class="v-align-middle text-right"><% data.per_number_contract %>%</td>
        <td class="v-align-middle text-right"><% data.per_total_after_vat %>%</td>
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
