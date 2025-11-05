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
        <td class="text-right"><% (e.contribution_rate || e.commission_sale_percent) | my_number %>%</td>
        <td class="text-right"><% ((e.contribution_rate || e.commission_sale_percent) * ds.commission_sale / 100) | number:0 %></td>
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
    <tr class="p-0" ng-if="!isPreview">
        <td colspan="4" class="p-0">
            <table class="table no-more-tables table-head-border mb-0">
                <tbody>
                    <tr>
                        <td class="text-center" style="width: 70px"><% $index * 4 + 25 %>.1.1</td>
                        <td>- Nhân viên</td>
                        <td class="text-right w-50">
                            <% (ds.regulation.employee_percent || ds.regulation.month_employee_percent)  | my_number %>%
                        </td>
                        <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                            <span ng-if="form.status == 1"><% ds.request.month_employee_percent | my_number %>%</span>
                            <input class="form-control text-right" ng-if="form.status !== 1"
                                ng-model="ds.month_employee_percent"
                                ng-class="{'input-error': form.errors && form.errors.month_employee_percent}"
                                only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right w-80 align-middle" ng-if="form.status == 1">
                            <input class="form-control text-right"
                                ng-model="ds.month_employee_percent"
                                ng-class="{'input-error': form.errors && form.errors.month_employee_percent}"
                                only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right w-125">
                            <% (ds.month_employee_percent * ds.month_amount / 100) | number:0 %>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center" style="width: 70px"><% $index * 4 + 25 %>.1.2</td>
                        <td>- Trưởng bộ phận</td>
                        <td class="text-right w-50">
                            <% (ds.regulation.month_part_lead_percent || ds.regulation.part_percent)  | my_number %>%
                        </td>
                        <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                            <span ng-if="form.status == 1"><% ds.request.month_part_lead_percent | my_number %>%</span>
                            <input class="form-control text-right" ng-if="form.status != 1"
                                   ng-model="ds.month_part_lead_percent"
                                   ng-class="{'input-error': form.errors && form.errors.month_part_lead_percent }"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right w-80 align-middle" ng-if="form.status == 1">
                            <input class="form-control text-right"
                                   ng-model="ds.month_part_lead_percent"
                                   ng-class="{'input-error': form.errors && form.errors.month_part_lead_percent }"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right w-125">
                            <% (ds.month_part_lead_percent * ds.month_amount / 100) | number:0 %>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center" style="width: 70px"><% $index * 4 + 25 %>.1.3</td>
                        <td>- Trưởng phòng</td>
                        <td class="text-right w-50">
                            <% (ds.regulation.department_percent || ds.regulation.month_department_lead_percent)  | my_number %>%
                        </td>
                        <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                            <span ng-if="form.status == 1"><% ds.request.month_department_lead_percent | my_number %>%</span>
                            <input class="form-control text-right" ng-if="form.status != 1"
                                   ng-model="ds.month_department_lead_percent"
                                   ng-class="{'input-error': form.errors && form.errors.month_department_lead_percent}"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right w-80 align-middle" ng-if="form.status == 1">
                            <input class="form-control text-right"
                                   ng-model="ds.month_department_lead_percent"
                                   ng-class="{'input-error': form.errors && form.errors.month_department_lead_percent}"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right w-125">
                            <% (ds.month_department_lead_percent * ds.month_amount / 100) | number:0 %>
                        </td>
                    </tr>
                </tbody>
            </table>
        </td>

    </tr>

    <tr ng-if="isPreview">
        <td class="text-center w-10"><% $index * 4 + 25 %>.1.1</td>
        <td>- Nhân viên</td>
        <td class="text-right">
            <% ds.month_employee_percent  | number:0 %>%
        </td>
        <td class="text-right"><% ds.month_employee_amount | number:0 %></td>
    </tr>
    <tr ng-if="isPreview">
        <td class="text-center w-10"><% $index * 4 + 25 %>.1.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right">
            <% ds.month_part_lead_percent  | number:0 %>%
        </td>
        <td class="text-right"><% ds.month_part_amount | number:0 %></td>
    </tr>
    <tr ng-if="isPreview">
        <td class="text-center w-10"><% $index * 4 + 25 %>.1.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right">
            <% ds.month_department_lead_percent  | number:0 %>%
        </td>
        <td class="text-right"><% ds.month_department_amount | number:0 %></td>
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
