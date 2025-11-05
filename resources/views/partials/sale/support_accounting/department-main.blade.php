<table class="table table-bordered no-more-tables table-head-border">
    <tbody>
    <tr class="font-weight-bold" ng-if="{{ $form }}.is_rule_contract && {{ $form }}.product_minimum_under_net_price && {{ $form }}.product_minimum_under_net_price.percent < 0">
        <td colspan="4">Hàng bán dưới giá net thấp nhất</td>
    </tr>
    <tr class="font-weight-bold" ng-if="{{ $form }}.is_rule_contract && {{ $form }}.product_minimum_under_net_price && {{ $form }}.product_minimum_under_net_price.percent < 0">
        <td class="text-center w-10"></td>
        <td><% {{ $form }}.product_minimum_under_net_price.name %></td>
        <td class="text-right"><% {{ $form }}.product_minimum_under_net_price.percent | my_number %>%</td>
        <td class="text-right"><% {{ $form }}.product_minimum_under_net_price.price | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td colspan="4">Phòng thực hiện: <% {{ $form }}.department_main.department_name || {{ $form }}.department_main.objectable_name %>  </td>
    </tr>
    <tr ng-if="isPreview || !{{ $form }}.departments_support.length" class="font-weight-bold">
        <td class="text-center w-10">18</td>
        <td>Doanh số tính Thưởng năng suất được ghi nhận</td>
        <td class="text-right"><% ({{ $form }}.department_main_value.commission_sale_percent) | my_number %>%</td>
        <td class="text-right"><% {{ $form }}.department_main_value.commission_sale | number:0 %></td>
    </tr>
    <tr class="p-0" ng-if="!isPreview && {{ $form }}.departments_support.length">
        <td colspan="4" class="p-0">
            <table class="table no-more-tables table-head-border mb-0">
                <thead>
                <tr>
                    <th></th>
                    <th></th>
                    <th>Quy chế</th>
                    <th>Đề xuất</th>
                    <th ng-if="{{ $form }}.status == 1">Duyệt</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="align-middle text-center font-weight-bold" style="width: 70px">18</td>
                    <td class="align-middle font-weight-bold">Doanh số tính Thưởng năng suất được ghi nhận</td>
                    <td class="text-right w-50 align-middle"><% {{ $form }}.department_main.commissions_percent | my_number %>%</td>

                    <td class="text-right align-middle" ng-class="{'w-80': {{ $form }}.status != 1, 'w-50': {{ $form }}.status == 1}">
                        <span ng-if="{{ $form }}.status == 1"><% {{ $form }}.department_request.commission_sale_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="{{ $form }}.status != 1"
                               ng-model="{{ $form }}.department_request.commission_sale_percent"
                               ng-class="{'input-error': errors && errors.department_request && errors.commission_sale_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>

                    <td class="text-right w-80 align-middle" ng-if="{{ $form }}.status == 1">
                        <input class="form-control text-right"
                               ng-model="{{ $form }}.department_approved.commission_sale_percent"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% {{ $form }}.department_main_value.commission_sale | number:0 %></td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>

    <tr ng-repeat="e in {{ $form }}.department_main.employees">
        <td class="text-center w-10">18.<% $index+1 %></td>
        <td><% e.employee_name %></td>
        <td class="text-right"><% e.contribution_rate | my_number %>%</td>
        <td class="text-right"><% (e.contribution_rate * {{ $form }}.department_main_value.commission_sale / 100) | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">19</td>
        <td>Thưởng năng suất (Theo quy chế CT) = 18 *%</td>
        <td class="text-right w-80" ng-class="{'color-red': !{{ $form }}.department_main_value.commission_get_percent}"><% ({{ $form }}.department_main_value.commission_get_percent) | my_number %>%</td>
        <td class="text-right w-125" ng-class="{'color-red': !{{ $form }}.department_main_value.commission_get}"><% {{ $form }}.department_main_value.commission_get | number:0 %></td>
    </tr>
    <tr ng-if="isPreview">
        <td class="text-center w-10">19.1</td>
        <td>Theo tháng</td>
        <td class="text-right w-80" ng-class="{'color-red': {{ $form }}.department_main_value.month_percent == 0}"><% ({{ $form }}.department_main_value.month_percent) | my_number %>%</td>
        <td class="text-right w-125" ng-class="{'color-red': !{{ $form }}.department_main_value.month_amount}"><% {{ $form }}.department_main_value.month_amount | number:0 %></td>
    </tr>
    <tr ng-if="isPreview">
        <td class="text-center w-10">19.2</td>
        <td>Theo quý</td>
        <td class="text-right w-80" ng-class="{'color-red': {{ $form }}.department_main_value.after_commission_percent == 0}"><% ({{ $form }}.department_main_value.after_commission_percent) | my_number %>%</td>
        <td class="text-right w-125" ng-class="{'color-red': !{{ $form }}.department_main_value.after_settlement_amount}"><% {{ $form }}.department_main_value.after_settlement_amount | number:0 %></td>
    </tr>
    <tr class="p-0" ng-if="!isPreview">
        <td colspan="4" class="p-0">
            <table class="table no-more-tables table-head-border mb-0">
                <thead ng-if="isPreview || !{{ $form }}.departments_support.length">
                <tr>
                    <th></th>
                    <th></th>
                    <th>Quy chế</th>
                    <th>Đề xuất</th>
                    <th ng-if="{{ $form }}.status == 1">Duyệt</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="align-middle text-center" style="width: 70px">19.1</td>
                    <td class="align-middle">Theo tháng </td>
                    <td class="text-right w-50 align-middle " ng-class="{'color-red': {{ $form }}.department_main_regulation.month_percent == 0}"><% {{ $form }}.department_main_regulation.month_percent | my_number %>%</td>
                    <td class="text-right align-middle" ng-class="{'w-80': {{ $form }}.status != 1, 'w-50': {{ $form }}.status == 1}">
                        <span ng-if="{{ $form }}.status == 1"><% {{ $form }}.department_request.month_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="{{ $form }}.status != 1"
                               ng-model="{{ $form }}.department_request.month_percent"
                               ng-class="{'input-error': errors && errors.department_request && errors.department_request.month_percent, 'color-red': {{ $form }}.department_request.month_percent == 0}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle" ng-if="{{ $form }}.status == 1">
                        <input class="form-control text-right" ng-class="{'color-red': {{ $form }}.department_approved.month_percent == 0}"
                               ng-model="{{ $form }}.department_approved.month_percent"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125" ng-class="{'color-red': {{ $form }}.department_main_value.month_amount == 0}"><% {{ $form }}.department_main_value.month_amount | number:0 %></td>
                </tr>
                <tr>
                    <td class="align-middle text-center">19.2</td>
                    <td class="align-middle">Theo quý</td>
                    <td class="text-right w-50 align-middle" ng-class="{'color-red': {{ $form }}.department_main_regulation.after_commission_percent == 0}"><% {{ $form }}.department_main_regulation.after_commission_percent | my_number %>%</td>
                    <td class="text-right align-middle" ng-class="{'w-80': {{ $form }}.status != 1, 'w-50': {{ $form }}.status == 1}">
                        <span ng-if="{{ $form }}.status == 1"><% {{ $form }}.department_request.after_commission_percent | my_number %>%</span>
                        <input class="form-control text-right"  ng-if="{{ $form }}.status != 1"
                               ng-model="{{ $form }}.department_request.after_commission_percent"
                               ng-class="{'input-error': errors && errors.department_request && errors.department_request.after_commission_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle"  ng-if="{{ $form }}.status == 1">
                        <input class="form-control text-right"
                               ng-class="{'color-red': {{ $form }}.department_approved.after_commission_percent == 0}"
                               ng-model="{{ $form }}.department_approved.after_commission_percent"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125" ng-class="{'color-red': {{ $form }}.department_main_value.after_settlement_amount == 0}"><% {{ $form }}.department_main_value.after_settlement_amount | number:0 %></td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">20</td>
        <td>Phân chia tỷ lệ thưởng</td>
        <td class="text-right"></td>
        <td class="text-right"><% ({{ $form }}.department_main_value.commission_get + {{ $form }}.diff) | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">20.1</td>
        <td>Chênh lệch</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $form }}.diff  | number:0 %></td>
    </tr>
    <tr class="p-0" ng-if="!isPreview">
        <td colspan="4" class="p-0">
            <table class="table no-more-tables table-head-border mb-0">
                <tbody>
                <tr>
                    <td class="align-middle text-center" style="width: 70px">20.1.1</td>
                    <td class="align-middle">- Nhân viên</td>
                    <td class="text-right w-50 align-middle"><% {{ $form }}.department_main_regulation.employee_percent | my_number %>%</td>
                    <td class="text-right align-middle" ng-class="{'w-80': {{ $form }}.status != 1, 'w-50': {{ $form }}.status == 1}">
                        <span ng-if="{{ $form }}.status == 1"><% {{ $form }}.department_request.diff_employee_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="{{ $form }}.status !== 1"
                               ng-model="{{ $form }}.department_request.diff_employee_percent"
                               ng-class="{'input-error': errors && errors.department_request && errors.department_request.diff_employee_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle" ng-if="{{ $form }}.status == 1">
                        <input class="form-control text-right"
                               ng-model="{{ $form }}.department_approved.diff_employee_percent"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% {{ $form }}.department_main_value.diff_employee_amount | number:0 %></td>
                </tr>
                <tr>
                    <td class="align-middle text-center" style="width: 70px">20.1.2</td>
                    <td class="align-middle">- Trưởng bộ phận</td>
                    <td class="text-right w-50 align-middle"><% {{ $form }}.department_main_regulation.part_percent | my_number %>%</td>
                    <td class="text-right align-middle" ng-class="{'w-80': {{ $form }}.status != 1, 'w-50': {{ $form }}.status == 1}">
                        <span ng-if="{{ $form }}.status == 1"><% {{ $form }}.department_request.diff_part_lead_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="{{ $form }}.status != 1"
                               ng-model="{{ $form }}.department_request.diff_part_lead_percent"
                               ng-class="{'input-error': errors && errors.department_request && errors.department_request.diff_part_lead_percent }"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle" ng-if="{{ $form }}.status == 1">
                        <input class="form-control text-right"
                               ng-model="{{ $form }}.department_approved.diff_part_lead_percent"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% {{ $form }}.department_main_value.diff_part_amount | number:0 %></td>
                </tr>
                <tr>
                    <td class="align-middle text-center" style="width: 70px">20.1.3</td>
                    <td class="align-middle">- Trưởng phòng</td>
                    <td class="text-right w-50 align-middle"><% {{ $form }}.department_main_regulation.department_percent | my_number %>%</td>
                    <td class="text-right align-middle" ng-class="{'w-80': {{ $form }}.status != 1, 'w-50': {{ $form }}.status == 1}">
                        <span ng-if="{{ $form }}.status == 1"><% {{ $form }}.department_request.diff_department_lead_percent | my_number %>%</span>
                        <input class="form-control text-right" ng-if="{{ $form }}.status != 1"
                               ng-model="{{ $form }}.department_request.diff_department_lead_percent"
                               ng-class="{'input-error': errors && errors.department_request && errors.department_request.diff_department_lead_percent}"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right w-80 align-middle" ng-if="{{ $form }}.status == 1">
                        <input class="form-control text-right"
                               ng-model="{{ $form }}.department_approved.diff_department_lead_percent"
                               only-number decimal-upto="2" max-value="100">
                    </td>
                    <td class="text-right align-middle w-125"><% {{ $form }}.department_main_value.diff_department_amount | number:0 %></td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>

    <tr ng-if="isPreview">
        <td class="text-center w-10">20.1.1</td>
        <td>- Nhân viên</td>
        <td class="text-right">
            <% {{ $form }}.department_main_value.diff_employee_percent  | number:0 %>%
        </td>
        <td class="text-right"><% ({{ $form }}.department_main_value.diff_employee_percent * {{ $form }}.diff / 100)  | number:0 %></td>
    </tr>
    <tr ng-if="isPreview">
        <td class="text-center w-10">20.1.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right">
            <% {{ $form }}.department_main_value.diff_part_lead_percent  | number:0 %>%
        </td>
        <td class="text-right"><% ({{ $form }}.department_main_value.diff_part_lead_percent * {{ $form }}.diff / 100) | number:0 %></td>
    </tr>
    <tr ng-if="isPreview">
        <td class="text-center w-10">20.1.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right">
            <% {{ $form }}.department_main_value.diff_department_lead_percent  | number:0 %>%
        </td>
        <td class="text-right"><% ({{ $form }}.department_main_value.diff_department_lead_percent * {{ $form }}.diff / 100) | number:0 %></td>
    </tr>


    <tr class="font-weight-bold">
        <td class="text-center w-10">20.2</td>
        <td>Thưởng năng suất</td>
        <td class="text-right"></td>
{{--        <td class="text-right"><% {{ $form }}.commission_get | number:0 %></td>--}}
        <td class="text-right" ng-class="{'color-red': {{ $form }}.department_main_value.commission_get == 0}"><% ({{ $form }}.department_main_value.commission_get) | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">20.2.1</td>
        <td>Theo tháng</td>
        <td class="text-right" ng-class="{'color-red': {{ $form }}.department_main_value.month_percent == 0}"><% {{ $form }}.department_main_value.month_percent | my_number %>%</td>
        <td class="text-right" ng-class="{'color-red': {{ $form }}.department_main_value.month_amount == 0}"><% {{ $form }}.department_main_value.month_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">20.2.1.1</td>
        <td>- Nhân viên</td>
        <td class="text-right">
            <% {{ $form }}.department_main_value.diff_employee_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% ({{ $form }}.department_main_value.diff_employee_percent * {{ $form }}.department_main_value.month_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">20.2.1.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right">
            <% {{ $form }}.department_main_value.diff_part_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% ({{ $form }}.department_main_value.diff_part_lead_percent * {{ $form }}.department_main_value.month_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">20.2.1.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right">
            <% {{ $form }}.department_main_value.diff_department_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% ({{ $form }}.department_main_value.diff_department_lead_percent * {{ $form }}.department_main_value.month_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">20.2.2</td>
        <td>Sau quyết toán</td>
        <td class="text-right" ng-class="{'color-red': {{ $form }}.department_main_value.after_commission_percent == 0}"><% {{ $form }}.department_main_value.after_commission_percent | my_number %>%</td>
        <td class="text-right" ng-class="{'color-red': {{ $form }}.department_main_value.after_settlement_amount == 0}"><% {{ $form }}.department_main_value.after_settlement_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">20.2.2.1</td>
        <td>- Nhân viên</td>
        <td class="text-right">
            <% {{ $form }}.department_main_value.diff_employee_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% ({{ $form }}.department_main_value.diff_employee_percent * {{ $form }}.department_main_value.after_settlement_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">20.2.2.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right">
            <% {{ $form }}.department_main_value.diff_part_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% ({{ $form }}.department_main_value.diff_part_lead_percent * {{ $form }}.department_main_value.after_settlement_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr>
        <td class="text-center w-10">20.2.2.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right">
            <% {{ $form }}.department_main_value.diff_department_lead_percent  | my_number %>%
        </td>
        <td class="text-right">
            <% ({{ $form }}.department_main_value.diff_department_lead_percent * {{ $form }}.department_main_value.after_settlement_amount / 100) | number:0 %>
        </td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">21</td>
        <td>Quỹ thưởng cuối năm (=%*18)</td>
        <td class="text-right"><% {{ $form }}.department_main_value.risk_fund_percent  | my_number %>%</td>
        <td class="text-right"><% {{ $form }}.department_main_value.risk_fund_amount  | number:0 %></td>
    </tr>
    </tbody>
</table>
