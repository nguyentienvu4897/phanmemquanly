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
            <th class="space-normal">SL báo giá</th>
            <th class="space-normal">Giá trị báo giá</th>
            <th class="space-normal">SL Khách hàng</th>
            <th class="space-normal">SL báo giá</th>
            <th class="space-normal">Giá trị báo giá</th>
            <th class="space-normal">SL Khách hàng</th>
            <th class="space-normal">SL báo giá</th>
            <th class="space-normal">Giá trị báo giá</th>
            <th class="space-normal">SL Khách hàng</th>
            <th class="space-normal">SL báo giá</th>
            <th class="space-normal">Giá trị báo giá</th>
        </tr>
        <tr class="text-bold-small">
            <th colspan="2" class="text-center v-align-middle">Tổng cộng </th>
            <th class="v-align-middle text-right"><% summary.number_customer | my_number %></th>
            <th class="v-align-middle text-right"><% summary.number_quotation | my_number %></th>
            <th class="v-align-middle text-right"><% summary.total_after_vat | my_number %></th>
            <th class="v-align-middle text-right"><% summary.c_number_customer | my_number %></th>
            <th class="v-align-middle text-right"><% summary.c_number_quotation | my_number %></th>
            <th class="v-align-middle text-right"><% summary.c_total_after_vat | my_number %></th>
            <th class="v-align-middle text-right"><% summary.number_customer_diff | my_number %></th>
            <th class="v-align-middle text-right"><% summary.number_quotation_diff | my_number %></th>
            <th class="v-align-middle text-right"><% summary.total_after_vat_diff | my_number %></th>
            <th class="v-align-middle text-right"><% summary.per_number_customer | my_number %>%</th>
            <th class="v-align-middle text-right"><% summary.per_number_quotation | my_number %>%</th>
            <th class="v-align-middle text-right"><% summary.per_total_after_vat | my_number %>%</th>
        </tr>
    </thead>
    <tbody>
        <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(d, data) in datas track by $index">
            <td class="text-left v-align-middle"><% ((current.page - 1) * per_page) + d + 1 %></td>
            <td class="text-left v-align-middle"><% data.name %></td>
            <td class="v-align-middle text-right"><% data.number_customer  %></td>
            <td class="v-align-middle text-right"><% data.number_quotation  %></td>
            <td class="v-align-middle text-right"><% data.total_after_vat  %></td>
            <td class="v-align-middle text-right"><% data.c_number_customer  %></td>
            <td class="v-align-middle text-right"><% data.c_number_quotation  %></td>
            <td class="v-align-middle text-right"><% data.c_total_after_vat  %></td>
            <td class="v-align-middle text-right"><% data.number_customer_diff  %></td>
            <td class="v-align-middle text-right"><% data.number_quotation_diff  %></td>
            <td class="v-align-middle text-right"><% data.total_after_vat_diff  %></td>
            <td class="v-align-middle text-right"><% data.per_number_customer | my_number %>%</td>
            <td class="v-align-middle text-right"><% data.per_number_quotation | my_number %>%</td>
            <td class="v-align-middle text-right"><% data.per_total_after_vat | my_number %>%</td>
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
