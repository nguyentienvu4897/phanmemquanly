<table class="table table-condensed table-bordered table-head-border table-hover">
    <thead class="sticky-thead">
    <tr>
        <th rowspan="2">STT</th>
        <th class="space-normal" rowspan="2">Phòng ban</th>
        <th class="space-normal" colspan="2">Bán</th>
        <th class="space-normal" colspan="2">Nhập trả lại</th>
        <th class="space-normal" colspan="2">Thực bán</th>
    </tr>
    <tr>
        <th class="space-normal">SL</th>
        <th class="space-normal">Giá Trị hàng</th>
        <th class="space-normal">SL</th>
        <th class="space-normal">Giá Trị hàng</th>
        <th class="space-normal">SL</th>
        <th class="space-normal">Giá Trị hàng</th>
    </tr>
    <tr class="text-bold-small">
        <th colspan="2" class="text-center v-align-middle">Tổng cộng</th>
        <th class="text-right v-align-middle"><% summary.export_qty | numberOrHyphen %></th>
        <th class="text-right v-align-middle"><% summary.export_amount | numberOrHyphen %></th>
        <th class="text-right v-align-middle"><% summary.import_qty | numberOrHyphen %></th>
        <th class="text-right v-align-middle"><% summary.import_amount | numberOrHyphen %></th>
        <th class="text-right v-align-middle"><% summary.qty | numberOrHyphen %></th>
        <th class="text-right v-align-middle"><% summary.amount | numberOrHyphen %></th>
    </tr>
    </thead>
    <tbody>
    <tr class="text-bold" ng-if="!loading.search && datas && datas.length" ng-repeat-start="(d, data) in datas track by $index">
        <td class="text-left v-align-middle"><% d + 1 %></td>
        <td class="text-left v-align-middle"><% data.name %></td>
        <td class="text-right v-align-middle"><% data.export_qty | numberOrHyphen %></td>
        <td class="text-right v-align-middle"><% data.export_amount | numberOrHyphen %></td>
        <td class="text-right v-align-middle"><% data.import_qty | numberOrHyphen %></td>
        <td class="text-right v-align-middle"><% data.import_amount | numberOrHyphen %></td>
        <td class="text-right v-align-middle"><% data.qty | numberOrHyphen %></td>
        <td class="text-right v-align-middle"><% data.amount | numberOrHyphen %></td>
    </tr>
        <tr class="text-bold-small" ng-if="!loading.search && datas && datas.length" ng-repeat-start="(ck, c) in data.company">
            <td class="text-left v-align-middle"><% d + 1 %>.<% ck + 1 %></td>
            <td class="text-left v-align-middle"><% c.name %></td>
            <td class="text-right v-align-middle"><% c.export_qty | numberOrHyphen %></td>
            <td class="text-right v-align-middle"><% c.export_amount | numberOrHyphen %></td>
            <td class="text-right v-align-middle"><% c.import_qty | numberOrHyphen %></td>
            <td class="text-right v-align-middle"><% c.import_amount | numberOrHyphen %></td>
            <td class="text-right v-align-middle"><% c.qty | numberOrHyphen %></td>
            <td class="text-right v-align-middle"><% c.amount | numberOrHyphen %></td>
        </tr>
            <tr ng-if="!loading.search && datas && datas.length" ng-repeat-start="(dk, dp) in c.departments">
                <td class="text-left v-align-middle"><% d + 1 %>.<% ck + 1 %>.<% dk + 1 %></td>
                <td class="text-left v-align-middle"><% dp.name %> </td>
                <td class="text-right v-align-middle"><% dp.export_qty | numberOrHyphen %></td>
                <td class="text-right v-align-middle"><% dp.export_amount | numberOrHyphen %></td>
                <td class="text-right v-align-middle"><% dp.import_qty | numberOrHyphen %></td>
                <td class="text-right v-align-middle"><% dp.import_amount | numberOrHyphen %></td>
                <td class="text-right v-align-middle"><% dp.qty | numberOrHyphen %></td>
                <td class="text-right v-align-middle"><% dp.amount | numberOrHyphen %></td>
            </tr>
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
