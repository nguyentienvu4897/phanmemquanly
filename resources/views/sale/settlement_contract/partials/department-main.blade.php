<table class="table table-bordered no-more-tables table-head-border">
    <thead>
    <tr>
        <th colspan="2">Phòng thực hiện: <% {{ $support_accounting }}.department_main.objectable_name %></th>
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
        <td class="text-center w-10">19</td>
        <td>Doanh số tính thưởng năng suất được ghi nhận (=18 * %)</td>
        <td class="text-right w-125"><% {{ $support_accounting }}.department_main.commission_sale_percent | my_number %>%</td>
        <td class="text-right w-125"><% {{ $support_accounting }}.department_main.commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.commission_sale | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.commission_sale | number:0 %></td>
    </tr>

    <tr ng-repeat="e in {{ $support_accounting }}.department_main.employees">
        <td class="text-center w-10">19.<% $index+1 %></td>
        <td><% e.employee_name %></td>
        <td class="text-right w-125"><% e.commission_sale_percent | my_number %>%</td>
        <td class="text-right w-125"><% e.commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.employees[$index].commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.employees[$index].commission_sale | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.employees[$index].commission_sale | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.employees[$index].commission_sale | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">20</td>
        <td>Thưởng năng suất</td>
        <td class="text-right w-80"><% {{ $support_accounting }}.department_main.commission_get_percent | number %>%</td>
        <td class="text-right w-125"><% {{ $support_accounting }}.department_main.commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.commission_get | number:0 %></td>
        <td class="text-right w-80">
            <div class="input-group mb-0 align-middle" ng-if="form.status == 4 && {{ $support_accounting }}.department_main.month_percent != 0 && {{ $support_accounting }}.department_main.after_commission_percent != 0 ">
                <input class="form-control text-right" style="width: 50px"
                       ng-model="form.receive_percent"
                       ng-class="{'input-error': errors && errors.receive_percent}"
                       only-number decimal-upto="2" max-value="100">
                <div class="input-group-append">
                    <span class="input-group-text pl-1 pr-1">
                        <% ({{ $support_accounting }}.department_main.settlement_commission_get_percent) | my_number %>%
                    </span>
                </div>
            </div>
            <span ng-if="form.status != 4 || {{ $support_accounting }}.department_main.month_percent == 0 || {{ $support_accounting }}.department_main.after_commission_percent == 0">
                <% ({{ $support_accounting }}.department_main.settlement_commission_get_percent) | my_number %>%
            </span>
        </td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.commission_get | number:0 %></td>
    </tr>

    <tr>
        <td class="text-center w-10">20.1</td>
        <td>Theo tháng</td>
        <td class="text-right w-80"><% {{ $support_accounting }}.department_main.month_percent | my_number %>%</td>
        <td class="text-right w-125"><% {{ $support_accounting }}.department_main.month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.month_amount | number:0 %></td>
        <td class="text-right w-80">
            <div class="input-group mb-0 align-middle" ng-if="form.status == 4 && {{ $support_accounting }}.department_main.month_percent == 0">
                <input class="form-control text-right" style="width: 50px"
                       ng-model="form.settlement_month_percent"
                       ng-class="{'input-error': errors && errors.settlement_month_percent}"
                       only-number decimal-upto="2" max-value="100">
                <div class="input-group-append">
                    <span class="input-group-text pl-1 pr-1">%</span>
                </div>
            </div>
            <span ng-if="form.status != 4 || {{ $support_accounting }}.department_main.month_percent != 0">
                <% ({{ $support_accounting }}.department_main.settlement_month_percent) | my_number %>%
            </span>
        </td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.month_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">20.2</td>
        <td>Theo quý</td>
        <td class="text-right w-80"><% {{ $support_accounting }}.department_main.after_commission_percent | my_number %>%</td>
        <td class="text-right w-125"><% {{ $support_accounting }}.department_main.after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.after_commission_amount | number:0 %></td>
        <td class="text-right w-80">
            <div class="input-group mb-0 align-middle" ng-if="form.status == 4 && {{ $support_accounting }}.department_main.after_commission_percent == 0">
                <input class="form-control text-right" style="width: 50px"
                       ng-model="form.settlement_after_commission_percent"
                       ng-class="{'input-error': errors && errors.settlement_after_commission_percent}"
                       only-number decimal-upto="2" max-value="100">
                <div class="input-group-append">
                    <span class="input-group-text pl-1 pr-1">%</span>
                </div>
            </div>
            <span ng-if="form.status != 4 || {{ $support_accounting }}.department_main.after_commission_percent != 0">
            <% ({{ $support_accounting }}.department_main.settlement_after_commission_percent) | my_number %>%
            </span>
        </td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.after_commission_amount | number:0 %></td>
    </tr>

    <tr class="font-weight-bold">
        <td class="text-center w-10">21</td>
        <td>Phân chia tỷ lệ thưởng năng suất</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.total_commission_get_diff | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.total_commission_get_diff | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.total_commission_get_diff | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.total_commission_get_diff | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.total_commission_get_diff | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">21.1</td>
        <td>Thưởng thực hiện hợp đồng</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.month_percent | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.diff | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.diff | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.diff | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.diff | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.diff | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">21.1.1</td>
        <td>- Nhân viên</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.diff_employee_percent  | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.diff_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.diff_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.diff_employee_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.diff_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.diff_employee_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">21.1.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.diff_part_lead_percent  | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.diff_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.diff_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.diff_part_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.diff_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.diff_part_lead_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">21.1.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.diff_department_lead_percent  | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.diff_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.diff_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.diff_department_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.diff_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.diff_department_lead_amount | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">21.2</td>
        <td>Thưởng năng suất</td>
        <td class="text-right"></td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.commission_get | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.commission_get | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.commission_get | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">21.2.1</td>
        <td>Theo tháng (=20.1)</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.month_percent | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.month_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.month_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.month_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">21.2.1.1</td>
        <td>- Nhân viên</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.month_employee_percent  | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.month_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.month_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.month_employee_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.month_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.month_employee_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">21.2.1.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.month_part_lead_percent  | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.month_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.month_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.month_part_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.month_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.month_part_lead_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">21.2.1.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.month_department_lead_percent  | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.month_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.month_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.month_department_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.month_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.month_department_lead_amount | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">21.2.1</td>
        <td>Theo quý (=20.2)</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.after_commission_percent | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.after_commission_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.after_commission_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.after_commission_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">21.2.2.1</td>
        <td>- Nhân viên</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.after_settlement_employee_percent  | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.after_settlement_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.after_settlement_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.after_settlement_employee_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.after_settlement_employee_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.after_settlement_employee_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">21.2.2.2</td>
        <td>- Trưởng bộ phận</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.after_settlement_part_lead_percent  | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.after_settlement_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.after_settlement_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.after_settlement_part_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.after_settlement_part_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.after_settlement_part_lead_amount | number:0 %></td>
    </tr>
    <tr>
        <td class="text-center w-10">21.2.2.3</td>
        <td>- Trưởng phòng</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.after_settlement_department_lead_percent  | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.after_settlement_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.after_settlement_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.after_settlement_department_lead_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.after_settlement_department_lead_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.after_settlement_department_lead_amount | number:0 %></td>
    </tr>
    <tr class="font-weight-bold">
        <td class="text-center w-10">22</td>
        <td>Qũy phòng tạm tính</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.risk_fund_percent  | my_number %>%</td>
        <td class="text-right"><% {{ $support_accounting }}.department_main.risk_fund_amount  | number:0 %></td>
        <td class="text-right w-125"><% {{ $annex }}.department_main.risk_fund_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $export }}.department_main.risk_fund_amount | number:0 %></td>
        <td class="text-right w-80"></td>
        <td class="text-right w-125"><% {{ $settlement }}.department_main.risk_fund_amount | number:0 %></td>
        <td class="text-right w-125"><% {{ $diff }}.department_main.risk_fund_amount | number:0 %></td>
    </tr>
    </tbody>
</table>
