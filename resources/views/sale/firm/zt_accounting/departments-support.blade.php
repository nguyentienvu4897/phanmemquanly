<table class="table table-bordered no-more-tables table-head-border" ng-repeat="ds in form.departments_support">
    <tbody>
    <tr class="font-weight-bold">
        <td colspan="4">Phòng hỗ trợ: <% ds.objectable_name || ds.department_name %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 23 %></td>
        <td>Doanh số tính thưởng năng suất (=19 * %)</td>
        <td class="text-right w-80"><% ds.commission_sale_percent | my_number %>%</td>
        <td class="text-right w-125"><% ds.commission_sale | number:0 %></td>
    </tr>
    <tr ng-repeat="e in ds.employees">
        <td class="text-center w-10"><% $parent.$index * 4 + 23 %>.<% $index+1 %></td>
        <td><% e.employee_name %></td>
        <td class="text-right"><% e.contribution_rate | my_number %>%</td>
        <td class="text-right"><% (e.contribution_rate * ds.commission_sale / 100) | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 24 %></td>
        <td>Thưởng năng suất *%</td>
        <td class="text-right"  ng-class="{'color-red': ds.commission_get_percent == 0}"><% (ds.commission_get_percent) | my_number %>%</td>
        <td class="text-right"  ng-class="{'color-red': ds.commission_get == 0}"><% ds.commission_get | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 24 %>.1</td>
        <td>Theo tháng (=24 * %)</td>
        <td class="text-right"><% ds.month_percent | my_number %>%</td>
        <td class="text-right"><% ds.month_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 24 %>.2</td>
        <td>Sau quyết toán (=24 * %)</td>
        <td class="text-right"><% ds.after_commission_percent | my_number %>%</td>
        <td class="text-right"><% ds.after_settlement_amount | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 25 %></td>
        <td>Phân chia thưởng năng suất</td>
        <td class="text-right"></td>
        <td class="text-right" ng-class="{'color-red': ds.commission_get == 0}"><% ds.commission_get | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 25 %>.1</td>
        <td>Theo tháng = (25.1)</td>
        <td class="text-right" ng-class="{'color-red': ds.month_percent == 0}"><% ds.month_percent | my_number %>%</td>
        <td class="text-right" ng-class="{'color-red': ds.month_amount == 0}"><% ds.month_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.1.1</td>
        <td>- Nhân viên</td>
        <td class="text-right">
            <% ds.month_employee_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% (ds.month_employee_percent * ds.month_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.1.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right">
            <% ds.month_part_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% (ds.month_part_lead_percent * ds.month_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.1.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right">
            <% ds.month_department_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% (ds.month_department_lead_percent * ds.month_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 25 %>.2</td>
        <td>Theo quý = (25.2)</td>
        <td class="text-right"><% ds.after_commission_percent | my_number %>%</td>
        <td class="text-right"><% ds.after_settlement_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.2.1</td>
        <td>- Nhân viên</td>
        <td class="text-right">
            <% ds.month_employee_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% (ds.month_employee_percent * ds.after_settlement_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.2.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right">
            <% ds.month_part_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% (ds.month_part_lead_percent * ds.after_settlement_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %>.2.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right">
            <% ds.month_department_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% (ds.month_department_lead_percent * ds.after_settlement_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 26 %></td>
        <td>Qũy phòng tạm tính (=%*<% form.stt + 23 %>)</td>
        <td class="text-right"><% ds.risk_fund || ds.risk_fund_percent | my_number %>%</td>
        <td class="text-right"><% ds.risk_fund_amount | number:0 %></td>
    </tr>
    </tbody>
</table>
