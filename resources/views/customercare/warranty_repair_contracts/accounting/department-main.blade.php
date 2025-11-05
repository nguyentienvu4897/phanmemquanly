<table class="table table-bordered no-more-tables table-head-border">
    <tbody>
    <tr class="font-weight-bold">
        <td colspan="4">Phòng thực hiện: <% form.department_main.department_name || form.department_main.objectable_name %>  </td>
    </tr>
    <tr ng-if="isPreview || !form.departments_support.length" class="font-weight-bold">
        <td class="text-center w-10">19</td>
        <td>Doanh số tính thưởng năng suất được ghi nhận(=19*%)</td>
        <td class="text-right"><% form.department_main.commission_sale_percent | my_number %>%</td>
        <td class="text-right"><% form.department_main.commission_sale | number:0 %></td>
    </tr>
    <tr class="p-0" ng-if="!isPreview && form.departments_support.length">
        <td colspan="4" class="p-0">
            <table class="table no-more-tables table-head-border mb-0">
                <thead>
                <tr>
                    <th></th>
                    <th></th>
                    <th>Quy chế</th>
                    <th>Đề xuất</th>
                    <th ng-if="form.status == 1">Duyệt</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="align-middle text-center font-weight-bold" style="width: 70px">19</td>
                    <td class="align-middle font-weight-bold">Doanh số tính Thưởng năng suất được ghi nhận</td>
                    <td class="text-right w-50 align-middle"><% form.department_main.regulation.commission_sale_percent | my_number %>%</td>

                    <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                        <span ng-if="form.status == 1"><% form.department_main.request.commission_sale_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="form.status != 1"
                               ng-model="form.department_main.commission_sale_percent"
                               ng-change="form.onChangeCommissionSalePercent()"
                               only-number decimal-upto="2" max-value="100">
                    </td>

                    <td class="text-right w-80 align-middle" ng-if="form.status == 1">
                        <input class="form-control text-right"
                               ng-model="form.department_main.commission_sale_percent"
                               ng-change="form.onChangeCommissionSalePercent()"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% form.department_main.commission_sale | number:0 %></td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>

    <tr ng-repeat="e in form.department_main.employees">
        <td class="text-center w-10">19.<% $index+1 %></td>
        <td><% e.employee_name %></td>
        <td class="text-right"><% e.commission_sale_percent | my_number %>%</td>
        <td class="text-right"><% (e.commission_sale_percent * form.department_main.commission_sale / 100) | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">20</td>
        <td>Thưởng năng suất</td>
        <td class="text-right w-80" ng-class="{'color-red': !form.department_main.commission_get_percent}"><% (form.department_main.commission_get_percent) | my_number %>%</td>
        <td class="text-right w-125" ng-class="{'color-red': !form.department_main.commission_get}"><% form.department_main.commission_get | number:0 %></td>
    </tr>

    <tr ng-if="isPreview">
        <td class="text-center w-10">20.1</td>
        <td>Theo tháng</td>
        <td class="text-right w-80" ng-class="{'color-red': form.department_main.month_percent == 0}"><% (form.department_main.month_percent) | my_number %>%</td>
        <td class="text-right w-125" ng-class="{'color-red': !form.department_main.month_amount}"><% form.department_main.month_amount | number:0 %></td>
    </tr>

    <tr ng-if="isPreview">
        <td class="text-center w-10">20.2</td>
        <td>Theo quý</td>
        <td class="text-right w-80" ng-class="{'color-red': form.department_main.after_commission_percent == 0}"><% form.department_main.after_commission_percent | my_number %>%</td>
        <td class="text-right w-125" ng-class="{'color-red': !form.department_main.after_settlement_amount}"><% form.department_main.after_settlement_amount | number:0 %></td>
    </tr>

    <tr class="p-0" ng-if="!isPreview">
        <td colspan="4" class="p-0">
            <table class="table no-more-tables table-head-border mb-0">
                <tbody>
                <tr>
                    <td style="text-align:right;"></td>
                    <td style="text-align:right;"></td>
                    <td style="text-align: center">Quy chế</td>
                    <td style="text-align: center">Đề xuất</td>
                    <td style="text-align: center">Duyệt</td>
                </tr>

                <tr>
                    <td class="align-middle text-center" style="width: 70px">20.1</td>
                    <td class="align-middle">Theo tháng </td>
                    <td class="text-right w-50 align-middle " ng-class="{'color-red': form.department_main.regulation.month_percent == 0}"><% form.department_main.regulation.month_percent | my_number %>%</td>
                    <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                        <span ng-if="form.status == 1"><% form.department_main.request.month_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="form.status != 1"
                               ng-model="form.department_main.month_percent"
                               ng-change="form.onChangeMonthPercent(form.department_main.month_percent)"
                               ng-class="{'input-error': form.errors && form.errors.month_percent_empty, 'color-red': form.department_main.month_percent == 0}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle" ng-if="form.status == 1">
                        <input class="form-control text-right" ng-class="{'color-red': form.department_approved.month_percent == 0}"
                               ng-model="form.department_main.month_percent"
                               ng-change="form.onChangeMonthPercent(form.department_main.month_percent)"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125" ng-class="{'color-red': form.department_main.month_amount == 0}"><% form.department_main.month_amount | number:0 %></td>
                </tr>
                <tr>
                    <td class="align-middle text-center">20.2</td>
                    <td class="align-middle">Theo quý</td>
                    <td class="text-right w-50 align-middle" ng-class="{'color-red': form.department_main.regulation.after_commission_percent == 0}"><% form.department_main.regulation.after_commission_percent | my_number %>%</td>
                    <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                        <span ng-if="form.status == 1"><% form.department_main.request.after_commission_percent | my_number %>%</span>
                        <input class="form-control text-right"  ng-if="form.status != 1"
                               ng-model="form.department_main.after_commission_percent"
                               ng-change="form.onChangeAfterCommissionPercent(form.department_main.after_commission_percent)"
                               ng-class="{'input-error': form.errors && form.errors.after_commission_percent_empty, 'color-red': form.department_main.after_commission_percent == 0 }"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle"  ng-if="form.status == 1">
                        <input class="form-control text-right"
                               ng-class="{'color-red': form.department_main.after_commission_percent == 0}"
                               ng-model="form.department_main.after_commission_percent"
                               ng-change="form.onChangeAfterCommissionPercent(form.department_main.after_commission_percent)"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125" ng-class="{'color-red': form.department_main.after_settlement_amount == 0}"><% form.department_main.after_settlement_amount | number:0 %></td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>

    {{--    ///--}}

    <tr class="font-weight-bold">
        <td class="text-center w-10">21</td>
        <td>Phân chia tỷ lệ thưởng năng suất</td>
        <td class="text-right"></td>
        <td class="text-right"><% (form.department_main.commission_get + form.department_main.diff) > 0 ? ((form.department_main.commission_get + form.department_main.diff) | number:0) : 0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">21.1</td>
        <td>Thưởng thực hiện hợp đồng</td>
        <td class="text-right"></td>
        <td class="text-right"><% form.department_main.diff > 0 ? (form.department_main.diff  | number:0) : 0 %></td>
    </tr>
    <tr class="p-0" ng-if="!isPreview">
        <td colspan="4" class="p-0">
            <table class="table no-more-tables table-head-border mb-0">
                <tbody>
                <tr>
                    <td class="align-middle text-center" style="width: 70px">21.1.1</td>
                    <td class="align-middle">- Nhân viên</td>
                    <td class="text-right w-50 align-middle">
                        <% (form.department_main.regulation.employee_bonus_contract_percent || form.department_main.regulation.diff_employee_percent) | my_number %>%
                    </td>
                    <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                        <span ng-if="form.status == 1"><% form.department_main.request.diff_employee_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="form.status !== 1"
                               ng-model="form.department_main.diff_employee_percent"
                               ng-class="{'input-error': form.errors && form.errors.diff_employee_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle" ng-if="form.status == 1">
                        <input class="form-control text-right"
                               ng-model="form.department_main.diff_employee_percent"
                               ng-class="{'input-error': form.errors && form.errors.diff_employee_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% form.department_main.diff_employee_amount > 0 ? (form.department_main.diff_employee_amount | number:0) : 0 %></td>
                </tr>
                <tr>
                    <td class="align-middle text-center" style="width: 70px">21.1.2</td>
                    <td class="align-middle">- Trưởng bộ phận</td>
                    <td class="text-right w-50 align-middle">
                        <% (form.department_main.regulation.part_bonus_contract_percent || form.department_main.regulation.diff_part_lead_percent) | my_number %>%
                    </td>
                    <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                        <span ng-if="form.status == 1"><% form.department_main.request.diff_part_lead_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="form.status != 1"
                               ng-model="form.department_main.diff_part_lead_percent"
                               ng-class="{'input-error': form.errors && form.errors.diff_part_lead_percent }"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle" ng-if="form.status == 1">
                        <input class="form-control text-right"
                               ng-model="form.department_main.diff_part_lead_percent"
                               ng-class="{'input-error': form.errors && form.errors.diff_part_lead_percent }"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% form.department_main.diff_part_amount > 0 ? (form.department_main.diff_part_amount | number:0) : 0 %></td>
                </tr>
                <tr>
                    <td class="align-middle text-center" style="width: 70px">21.1.3</td>
                    <td class="align-middle">- Trưởng phòng</td>
                    <td class="text-right w-50 align-middle">
                        <% (form.department_main.regulation.department_bonus_contract_percent || form.department_main.regulation.diff_department_lead_percent) | my_number %>%
                    </td>
                    <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                        <span ng-if="form.status == 1"><% form.department_main.request.diff_department_lead_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="form.status != 1"
                               ng-model="form.department_main.diff_department_lead_percent"
                               ng-class="{'input-error': form.errors && form.errors.diff_department_lead_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle" ng-if="form.status == 1">
                        <input class="form-control text-right"
                               ng-model="form.department_main.diff_department_lead_percent"
                               ng-class="{'input-error': form.errors && form.errors.diff_department_lead_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% form.department_main.diff_department_amount > 0 ? (form.department_main.diff_department_amount | number:0) : 0 %></td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>

    <tr ng-if="isPreview">
        <td class="text-center w-10">21.1.1</td>
        <td>- Nhân viên</td>
        <td class="text-right">
            <% form.department_main.diff_employee_percent  | number:0 %>%
        </td>
        <td class="text-right"><% form.department_main.diff_employee_amount > 0 ? (form.department_main.diff_employee_amount | number:0) : 0 %></td>
    </tr>
    <tr ng-if="isPreview">
        <td class="text-center w-10">21.1.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right">
            <% form.department_main.diff_part_lead_percent  | number:0 %>%
        </td>
        <td class="text-right"><% form.department_main.diff_part_amount > 0 ? (form.department_main.diff_part_amount | number:0) : 0 %></td>
    </tr>
    <tr ng-if="isPreview">
        <td class="text-center w-10">21.1.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right">
            <% form.department_main.diff_department_lead_percent  | number:0 %>%
        </td>
        <td class="text-right"><% form.department_main.diff_department_amount > 0 ? (form.department_main.diff_department_amount | number:0) : 0 %></td>
    </tr>

    {{--    ///--}}
    <tr class="font-weight-bold">
        <td class="text-center w-10">21.2</td>
        <td>Thưởng năng suất</td>
        <td class="text-right"></td>
        <td class="text-right"><% form.department_main.commission_get  | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">21.2.1</td>
        <td>Theo tháng (=20.1)</td>
        <td class="text-right" ng-class="{'color-red': form.department_main.month_percent == 0}"><% form.department_main.month_percent | my_number %>%</td>
        <td class="text-right" ng-class="{'color-red': form.department_main.month_amount == 0}"><% form.department_main.month_amount | number:0 %></td>
    </tr>
    <tr class="p-0" ng-if="!isPreview">
        <td colspan="4" class="p-0">
            <table class="table no-more-tables table-head-border mb-0">
                <tbody>
                <tr>
                    <td class="align-middle text-center" style="width: 70px">21.2.1.1</td>
                    <td class="align-middle">- Nhân viên</td>
                    <td class="text-right w-50 align-middle">
                        <% (form.department_main.regulation.employee_percent || form.department_main.regulation.month_employee_percent) | my_number %>%
                    </td>
                    <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                        <span ng-if="form.status == 1"><% form.department_main.request.month_employee_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="form.status !== 1"
                               ng-model="form.department_main.month_employee_percent"
                               ng-class="{'input-error': form.errors && form.errors.month_employee_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle" ng-if="form.status == 1">
                        <input class="form-control text-right"
                               ng-model="form.department_main.month_employee_percent"
                               ng-class="{'input-error': form.errors && form.errors.month_employee_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% form.department_main.month_employee_amount | number:0 %></td>
                </tr>
                <tr>
                    <td class="align-middle text-center" style="width: 70px">21.2.1.2</td>
                    <td class="align-middle">- Trưởng bộ phận</td>
                    <td class="text-right w-50 align-middle">
                        <% (form.department_main.regulation.month_part_lead_percent || form.department_main.regulation.part_percent) | my_number %>%
                    </td>
                    <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                        <span ng-if="form.status == 1"><% form.department_main.request.month_part_lead_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="form.status != 1"
                               ng-model="form.department_main.month_part_lead_percent"
                               ng-class="{'input-error': form.errors && form.errors.month_part_lead_percent }"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle" ng-if="form.status == 1">
                        <input class="form-control text-right"
                               ng-model="form.department_main.month_part_lead_percent"
                               ng-class="{'input-error': form.errors && form.errors.month_part_lead_percent }"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% form.department_main.month_part_amount | number:0 %></td>
                </tr>
                <tr>
                    <td class="align-middle text-center" style="width: 70px">21.2.1.3</td>
                    <td class="align-middle">- Trưởng phòng</td>
                    <td class="text-right w-50 align-middle">
                        <% (form.department_main.regulation.department_percent || form.department_main.regulation.month_department_lead_percent) | my_number %>%
                    </td>
                    <td class="text-right align-middle" ng-class="{'w-80': form.status != 1, 'w-50': form.status == 1}">
                        <span ng-if="form.status == 1"><% form.department_main.request.month_department_lead_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="form.status != 1"
                               ng-model="form.department_main.month_department_lead_percent"
                               ng-class="{'input-error': form.errors && form.errors.month_department_lead_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle" ng-if="form.status == 1">
                        <input class="form-control text-right"
                               ng-model="form.department_main.month_department_lead_percent"
                               ng-class="{'input-error': form.errors && form.errors.month_department_lead_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% form.department_main.month_department_amount | number:0 %></td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>

    <tr ng-if="isPreview">
        <td class="text-center w-10">21.2.1.1</td>
        <td>- Nhân viên</td>
        <td class="text-right">
            <% form.department_main.month_employee_percent  | number:0 %>%
        </td>
        <td class="text-right"><% form.department_main.month_employee_amount | number:0 %></td>
    </tr>
    <tr ng-if="isPreview">
        <td class="text-center w-10">21.2.1.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right">
            <% form.department_main.month_part_lead_percent  | number:0 %>%
        </td>
        <td class="text-right"><% form.department_main.month_part_amount | number:0 %></td>
    </tr>
    <tr ng-if="isPreview">
        <td class="text-center w-10">21.2.1.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right">
            <% form.department_main.month_department_lead_percent  | number:0 %>%
        </td>
        <td class="text-right"><% form.department_main.month_department_amount | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">21.2.2</td>
        <td>Theo quý (=20.2)</td>
        <td class="text-right" ng-class="{'color-red': form.department_main.after_commission_percent == 0}"><% form.department_main.after_commission_percent | my_number %>%</td>
        <td class="text-right" ng-class="{'color-red': form.department_main.after_settlement_amount == 0}"><% form.department_main.after_settlement_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">21.2.2.1</td>
        <td>- Nhân viên</td>
        <td class="text-right">
            <% form.department_main.month_employee_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% (form.department_main.month_employee_percent * form.department_main.after_settlement_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">21.2.2.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right">
            <% form.department_main.month_part_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% (form.department_main.month_part_lead_percent * form.department_main.after_settlement_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">21.2.2.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right">
            <% form.department_main.month_department_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% (form.department_main.month_department_lead_percent * form.department_main.after_settlement_amount / 100) | number:0 %>
        </td>
    </tr>






    <tr class="font-weight-bold">
        <td class="text-center w-10">22</td>
        <td>Qũy phòng tạm tính</td>
        <td class="text-right"><% (form.department_main.risk_fund || form.department_main.risk_fund_percent)  | my_number %>%</td>
        <td class="text-right"><% form.department_main.risk_fund_amount  | number:0 %></td>
    </tr>
    </tbody>
</table>
