<table class="table table-bordered no-more-tables table-head-border" ng-repeat="ds in {{ $support_accounting }}.departments_support" ng-if="{{ $support_accounting }}.departments_support.length > 0">
    <thead>
    <tr class="font-weight-bold">
        <th colspan="2">Phòng hỗ trợ: <% ds.objectable_name || ds.department_name %></td>
        <th class="w-125" colspan="2">DỰ TOÁN</th>
        <th class="w-125">PHỤ LỤC GIẢM</th>
        <th class="w-125">XUẤT HÀNG</th>
        <th class="w-125" colspan="2">QUYẾT TOÁN</th>
        <th class="w-125">CHÊNH LỆCH</th>
    </tr>
    <tr>
        <th></th>
        <th></th>
        <th class="text-center w-80">%</th>
        <th class="text-center w-125">Số tiền</th>
        <th class="text-center w-125">Số tiền</th>
        <th class="text-center w-125">Số tiền</th>
        <th class="text-center w-80">%</th>
        <th class="text-center w-125">Số tiền</th>
        <th class="text-center w-125"></th>
    </tr>
    </thead>
    <tbody>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 23 %></td>
        <td>Doanh số tính thưởng năng suất (=19 * %)</td>
        <td class="text-right w-125"><% ds.commission_sale_percent | my_number %>%</td>
        <td class="text-right w-125"><% ds.commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].commission_sale | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].commission_sale | number:0 %></td>
    </tr>
    <tr ng-repeat="e in ds.employees">
        <td class="text-center w-10"><% $parent.$index * 4 + 23 %>,<% $index+1 %></td>
        <td><% e.employee_name %></td>
        <td class="text-right w-125"><% e.commission_sale_percent | my_number %>%</td>
        <td class="text-right w-125"><% e.commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$parent.$index].employees[$index].commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$parent.$index].employees[$index].commission_sale | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$parent.$index].employees[$index].commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$parent.$index].employees[$index].commission_sale | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 24 %></td>
        <td>Thưởng năng suất</td>
        <td class="text-right w-125"><% (ds.commission_get_percent) | my_number %>%</td>
        <td class="text-right w-125"><% ds.commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].commission_get | number:0 %></td>
        <td class="text-right w-80"><% ds.settlement_commission_get_percent |my_number %>%</td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].commission_get | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 24 %>.1</td>
        <td>Theo tháng (= 24 * %) </td>
        <td class="text-right w-125"><% ds.month_percent | my_number %>%</td>
        <td class="text-right w-125"><% ds.month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].month_amount | number:0 %></td>
        <td class="text-right w-80"><% ds.settlement_month_percent | my_number %>%</td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].month_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.2</td>
        <td>Theo quý (= 24 * %)</td>
        <td class="text-right w-125"><% ds.after_commission_percent | my_number %>%</td>
        <td class="text-right w-125"><% ds.after_settlement_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].after_commission_amount | number:0 %></td>
        <td class="text-right w-80"><% ds.settlement_after_commission_percent | my_number %>%</td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].after_commission_amount | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 25 %></td>
        <td>Phân chia thưởng năng suất</td>
        <td class="text-right w-125"></td>
        <td class="text-right w-125"><% ds.commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].commission_get | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].commission_get | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 25 %>.1</td>
        <td>Theo tháng (=25.1)</td>
        <td class="text-right w-125"><% ds.month_percent | my_number %>%</td>
        <td class="text-right w-125"><% ds.month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].month_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].month_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.1.1</td>
        <td>- Nhân viên</td>
        <td class="text-right w-125"><% ds.month_employee_percent  | my_number %>%</td>
        <td class="text-right w-125"><% ds.month_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].month_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].month_employee_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].month_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].month_employee_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.1.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right w-125"><% ds.month_part_lead_percent  | my_number %>%</td>
        <td class="text-right w-125"><% ds.month_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].month_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].month_part_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].month_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].month_part_lead_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.1.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right w-125"><% ds.month_department_lead_percent  | my_number %>%</td>
        <td class="text-right w-125"><% ds.month_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].month_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].month_department_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].month_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].month_department_lead_amount | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 25 %>.2</td>
        <td>Theo quý (=25.2)</td>
        <td class="text-right w-125"><% ds.after_commission_percent | my_number %>%</td>
        <td class="text-right w-125"><% ds.after_settlement_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].after_commission_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].after_commission_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.2.1</td>
        <td>- Nhân viên</td>
        <td class="text-right w-125"><% ds.after_settlement_employee_percent  | my_number %>%</td>
        <td class="text-right w-125"><% ds.after_settlement_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].after_settlement_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].after_settlement_employee_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].after_settlement_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].after_settlement_employee_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.2.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right w-125"><% ds.after_settlement_part_lead_percent  | my_number %>%</td>
        <td class="text-right"><% ds.after_settlement_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].after_settlement_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].after_settlement_part_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].after_settlement_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].after_settlement_part_lead_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.2.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right w-125"><% ds.after_settlement_department_lead_percent  | my_number %>%</td>
        <td class="text-right w-125"><% ds.after_settlement_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].after_settlement_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].after_settlement_department_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].after_settlement_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].after_settlement_department_lead_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 26 %></td>
        <td>Quỹ phòng tạm tính (=%*23)</td>
        <td class="text-right w-125"><% ds.risk_fund_percent  | my_number %>%</td>
        <td class="text-right w-125"><% ds.risk_fund_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.departments_support[$index].risk_fund_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.departments_support[$index].risk_fund_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.departments_support[$index].risk_fund_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.departments_support[$index].risk_fund_amount | number:0 %></td>
    </tr>
    </tbody>
</table>
