<table class="table table-bordered no-more-tables table-head-border" ng-repeat="ds in {{ $support_accounting }}.departments_support">
    <thead>
    <tr class="font-weight-bold">
        <td colspan="2">Phòng hỗ trợ: <% ds.objectable_name || ds.department_name %></td>
        <th class="w-125" colspan="2">DỰ TOÁN</th>
        <th class="w-125">PHỤ LỤC GIẢM</th>
        <th class="w-125">XUẤT HÀNG</th>
        <th class="w-125" colspan="2">QUYẾT TOÁN</th>
        <th class="w-125">CHÊNH LỆCH</th>
    </tr>
    <tr>
        <th></th>
        <th style="min-width: 150px"></th>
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
        <td class="text-center w-10"><% $index * 4 + 22 %></td>
        <td>Doanh số tính Thưởng năng suất được ghi nhận</td>
        <td class="text-right w-80"><% ds.commission_sale_percent | my_number %>%</td>
        <td class="text-right w-125"><% ds.commission_sale | number:0 %></td>
        <td class="text-right w-125"><% ds.annex.commission_sale | number:0 %></td>
        <td class="text-right w-125"><% ds.export.commission_sale | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% ds.settlement.commission_sale | number:0 %></td>
        <td class="text-right w-125"><% (ds.export.commission_sale - ds.commission_sale + str2Number(ds.annex.commission_sale)) | number:0 %></td>
    </tr>
    <tr ng-repeat="e in ds.employees">
        <td class="text-center w-10"><% $parent.$index * 4 + 22 %>,<% $index+1 %></td>
        <td><% e.employee_name %></td>
        <td class="text-right"><% e.commission_sale_percent | my_number %>%</td>
        <td class="text-right"><% e.commission_sale | number:0 %></td>
        <td class="text-right w-125"><% e.annex_commission_sale | number:0 %></td>
        <td class="text-right w-125"><% e.export_commission_sale | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% e.settlement_commission_sale | number:0 %></td>
        <td class="text-right w-125"><% (e.export_commission_sale - e.commission_sale + str2Number(e.annex_commission_sale)) | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 23 %></td>
        <td>Thưởng năng suất (Theo quy chế CT) = 19 *%</td>
        <td class="text-right"><% (ds.commission_get_percent) | my_number %>%</td>
        <td class="text-right"><% ds.commission_get | number:0 %></td>
        <td class="text-right w-125"><% ds.annex_commission_get | number:0 %></td>
        <td class="text-right w-125"><% ds.export_commission_get | number:0 %></td>
        <td class="text-right w-80"><% (ds.settlement_commission_get_percent) | my_number %>%</td>
        <td class="text-right w-125"><% ds.settlement_commission_get | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_commission_get - ds.commission_get + str2Number(ds.annex_commission_get)) | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 23 %>,1</td>
        <td>Theo tháng</td>
        <td class="text-right"><% ds.month_percent | my_number %>%</td>
        <td class="text-right"><% ds.month_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.annex_month_amount | number:0 %></td>
        <td class="text-right w-80"><% (ds.settlement_month_percent) | my_number %>%</td>
        <td class="text-right w-125"><% ds.settlement_month_amount | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_month_amount - ds.month_amount + str2Number(ds.annex_month_amount)) | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 23 %>,2</td>
        <td>Sau quyết toán</td>
        <td class="text-right"><% ds.after_commission_percent | my_number %>%</td>
        <td class="text-right"><% ds.after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.annex_after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.export_after_commission_amount | number:0 %></td>
        <td class="text-right w-80"><% (ds.settlement_after_commission_percent) | my_number %>%</td>
        <td class="text-right w-125"><% ds.settlement_after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_after_commission_amount - ds.after_commission_amount + str2Number(ds.annex_after_commission_amount)) | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 24 %></td>
        <td>Phân chia Thưởng năng suất</td>
        <td class="text-right"></td>
        <td class="text-right"><% ds.commission_get | number:0 %></td>
        <td class="text-right w-125"><% ds.annex_commission_get | number:0 %></td>
        <td class="text-right w-125"><% ds.export_commission_get | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% ds.settlement_commission_get | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_commission_get - ds.commission_get + str2Number(ds.annex_commission_get)) | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 24 %>.1</td>
        <td>Theo tháng</td>
        <td class="text-right"><% ds.month_percent | my_number %>%</td>
        <td class="text-right"><% ds.month_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.annex_month_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.export_month_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% ds.settlement_month_amount | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_month_amount - ds.month_amount + str2Number(ds.annex_month_amount)) | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 24 %>.1.1</td>
        <td>- Nhân viên</td>
        <td class="text-right">
            <% ds.month_employee_percent | my_number %>%
        </td>
        <td class="text-right">
            <% ds.month_employee_amount | number:0 %>
        </td>
        <td class="text-right w-125"><% ds.annex_month_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.export_month_employee_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% ds.settlement_month_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_month_employee_amount - ds.month_employee_amount + str2Number(ds.annex_month_employee_amount)) | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 24 %>.1.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right">
            <% ds.month_part_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% ds.month_part_lead_amount | number:0 %>
        </td>
        <td class="text-right w-125"><% ds.annex_month_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.export_month_part_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% ds.settlement_month_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_month_part_lead_amount - ds.month_part_lead_amount + str2Number(ds.annex_month_part_lead_amount)) | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 24 %>.1.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right">
            <% ds.month_department_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% ds.month_department_lead_amount | number:0 %>
        </td>
        <td class="text-right w-125"><% ds.annex_month_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.export_month_department_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% ds.settlement_month_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_month_department_lead_amount - ds.month_department_lead_amount + str2Number(ds.annex_month_department_lead_amount)) | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10"><% $index * 4 + 24 %>.2</td>
        <td>Sau quyết toán</td>
        <td class="text-right"><% ds.after_commission_percent | my_number %>%</td>
        <td class="text-right"><% ds.after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.annex_after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.export_after_commission_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% ds.settlement_after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_after_commission_amount - ds.after_commission_amount + str2Number(ds.annex_after_commission_amount)) | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 24 %>.2.1</td>
        <td>- Nhân viên</td>
        <td class="text-right">
            <% ds.after_settlement_employee_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% ds.after_settlement_employee_amount | number:0 %>
        </td>
        <td class="text-right w-125"><% ds.annex_after_settlement_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.export_after_settlement_employee_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% ds.settlement_after_settlement_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_after_settlement_employee_amount - ds.after_settlement_employee_amount + str2Number(ds.annex_after_settlement_employee_amount)) | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 24 %>.2.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right">
            <% ds.after_settlement_part_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% ds.after_settlement_part_lead_amount | number:0 %>
        </td>
        <td class="text-right w-125"><% ds.annex_after_settlement_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.export_after_settlement_part_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% ds.settlement_after_settlement_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_after_settlement_part_lead_amount - ds.after_settlement_part_lead_amount + str2Number(ds.annex_after_settlement_part_lead_amount)) | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 24 %>.2.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right">
            <% ds.after_settlement_department_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% ds.after_settlement_department_lead_amount | number:0 %>
        </td>
        <td class="text-right w-125"><% ds.annex_after_settlement_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.export_after_settlement_department_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% ds.settlement_after_settlement_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% (ds.export_after_settlement_department_lead_amount - ds.after_settlement_department_lead_amount + str2Number(ds.annex_after_settlement_department_lead_amount)) | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10"><% $index * 4 + 25 %></td>
        <td>Quỹ thưởng cuối năm (=%*<% {{ $support_accounting }}.stt + 18 %>)</td>
        <td class="text-right"><% ds.risk_fund_percent  | my_number %>%</td>
        <td class="text-right"><% ds.risk_fund_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.annex.risk_fund_amount | number:0 %></td>
        <td class="text-right w-125"><% ds.export.risk_fund_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% ds.settlement.risk_fund_amount | number:0 %></td>
        <td class="text-right w-125"><% (ds.export.risk_fund_amount - ds.risk_fund_amount + str2Number(ds.annex.risk_fund_amount)) | number:0 %></td>
    </tr>
    </tbody>
</table>
