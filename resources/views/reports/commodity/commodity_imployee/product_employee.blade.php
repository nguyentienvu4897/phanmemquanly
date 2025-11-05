<table class="table table-condensed table-bordered table-head-border table-striped">
    <thead class="sticky-thead">
    <tr>
        <th rowspan="2">STT</th>
        <th class="space-normal" rowspan="2">Nhân viên</th>
        <th class="space-normal" rowspan="2">SL khách hàng</th>
        <th class="space-normal" colspan="2">Báo giá</th>
    </tr>
    <tr>
        <th class="space-normal">SL</th>
        <th class="space-normal">Giá Trị</th>
    </tr>
    <tr class="text-bold-small">
        <th colspan="2" class="text-center v-align-middle">Tổng cộng</th>
        <th class="text-right v-align-middle"><% summary.customer_number | number:0 %></th>
        <th class="text-right v-align-middle"><% summary.quotation_quantity | number:0 %></th>
        <th class="text-right v-align-middle"><% summary.quotation_price | number:0 %></th>
    </tr>
    </thead>
    <tbody>
    <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(d, data) in datas track by $index">
        <td class="text-left v-align-middle"><b><% d + 1 %></b></td>
        <td class="text-left v-align-middle"><b><% data.type_name %></b></td>
        <td class="text-right v-align-middle">
        <span class="text-info cursor-pointer" ng-click="openCustomerDetail(data.customer_id)"><b><% data.customer_number %></b></span>
        </td>
        <td class="text-right v-align-middle">
            <span class="text-info cursor-pointer" ng-click="openQuotationsDetail(data.f_id, data.wsq_id, 'all', data)"><b><% data.quotation_quantity %></b></span></td>
        <td class="text-right v-align-middle"><b><% data.quotation_price %></b></td>
    </tr>
        <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(ck, c) in data.company">
            <td class="text-left v-align-middle"><b><% d + 1 %>.<% ck + 1 %></b></td>
            <td class="text-left v-align-middle">
                <b><% c.name %></b>
            </td>
            <td class="text-right v-align-middle">
            <span class="text-info cursor-pointer" ng-click="openCustomerDetail(c.customer_id)"><b><% c.customer_number %></b></span>
            </td>
            <td class="text-right v-align-middle">
                <span class="text-info cursor-pointer" ng-click="openQuotationsDetail(c.f_id, c.wsq_id, 'company', c)"><b><% c.quotation_quantity %></b></span>
            </td>
            <td class="text-right v-align-middle">
                <b><% c.quotation_price %></b>
            </td>
        </tr>
            <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(dk, dp) in c.department">
                <td class="text-left v-align-middle"><b><% d + 1 %>.<% ck + 1 %>.<% dk + 1 %></b></td>
                <td class="text-left v-align-middle">
                    <b><% dp.name %></b>
                </td>
                <td class="text-right v-align-middle">
                <span class="text-info cursor-pointer" ng-click="openCustomerDetail(dp.customer_id)"><b><% dp.customer_number %></b></span>
                </td>
                <td class="text-right v-align-middle">
                    <span class="text-info cursor-pointer" ng-click="openQuotationsDetail(dp.f_id, dp.wsq_id, 'department', dp)"><b><% dp.quotation_quantity %></b></span>
                </td>
                <td class="text-right v-align-middle">
                    <b><% dp.quotation_price %></b>
                </td>
            </tr>
                <tr ng-if="!loading.search && datas && datas.length && form.expand" ng-repeat-start="(ek, e) in dp.employee">
                    <td class="text-left v-align-middle"><% d + 1 %>.<% ck + 1 %>.<% dk + 1 %>.<% ek + 1 %></td>
                    <td class="text-left v-align-middle">
                        <% e.fullname %>
                    </td>
                    <td class="text-right v-align-middle">
                    <span class="text-info cursor-pointer" ng-click="openCustomerDetail(e.customer_id)"><% e.customer_number %></span>
                    </td>
                    <td class="text-right v-align-middle">
                        <span class="text-info cursor-pointer" ng-click="openQuotationsDetail(e.f_id, e.wsq_id, 'employee', e)"><% e.quotation_quantity %></span>
                    </td>
                    <td class="text-right v-align-middle">
                        <% e.quotation_price %>
                    </td>
                </tr>
                <tr ng-repeat-end></tr>
            <tr ng-repeat-end></tr>
        <tr ng-repeat-end></tr>
    <tr ng-repeat-end></tr>


    <tr ng-if="loading.search">
        <td colspan="10"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
    </tr>
    <tr ng-if="!loading.search && (!datas || !datas.length)">
        <td colspan="10">Chưa có dữ liệu</td>
    </tr>
    </tbody>
</table>