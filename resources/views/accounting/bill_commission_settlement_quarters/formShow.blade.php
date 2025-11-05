<style>

    .icon-remove-column {
        position: absolute;
        top: -3px;
        right: 2px;
        cursor: pointer;
    }

    .form-tag .tags {
        border-radius: 5px;
    }

    .form-tag .tags .tag-list li {
        /* background-color: #e4e4e4;
        background: none; */
        background: -webkit-linear-gradient(top, #e4e4e4 0, #e4e4e4 47%, #e4e4e4 100%)
    }
    .basic-table {
        max-height: calc(100vh - 100px);
        width: 100%;
        overflow: scroll;
    }
    .basic-table .table {
        border-collapse: collapse;
        border-radius: 0.25em;
    }
    .basic-table th, .basic-table td {
        white-space: nowrap;
        padding: 0.25rem 0.5rem;
    }
    .basic-table thead{
        position: sticky;
        top: 0; /* Don't forget this, required for the stickiness */
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.4);
        z-index: 3;
    }

    .basic-table .head-col-1 {
        min-width: 50px;
        position: sticky;
        left: 0;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .basic-table .head-col-2 {
        position: sticky;
        left: 50px;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .basic-table .head-col-3 {
        position: sticky;
        left: 0;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>

            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Năm</label>
                            <select class="form-control" ng-model="form.year" disabled>
                                <option value="">Chọn năm</option>
                                <option ng-repeat="year in years" ng-selected="form.year == year.id" ng-value="year.id"><% year.name %></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Kì quyết toán</label>
                            <select class="form-control" ng-model="form.period" disabled>
                                <option value="">Chọn kì</option>
                                <option ng-repeat="p in periods" ng-selected="p.period == form.period" ng-value="p.period">Kì <% p.period %></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Từ ngày</label>
                            <input class="form-control date" ng-model="form.date_from" disabled/>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Đến ngày</label>
                            <input class="form-control date" ng-model="form.date_to" disabled/>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Phòng ban</label>
                            <select class="form-control" ng-model="form.department_id" disabled>
                                <option value="">Chọn phòng ban</option>
                                <option ng-repeat="t in departments track by $index" ng-value="t.id" ng-selected="t.id == form.department_id">
                                    <% t.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Bộ phận</label>
                            <select class="form-control" ng-model="form.part_id" disabled>
                                <option value="">Chọn phòng ban</option>
                                <option ng-repeat="t in parts track by $index" ng-value="t.id" ng-selected="t.id == form.part_id">
                                    <% t.name %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày hạch toán</label>
                            <input class="form-control date" ng-model="form.date_accounting" disabled/>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.date_accounting[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Đối tượng</label>
                            <select class="form-control" ng-model="form.type_object" disabled>
                                <option ng-repeat="t in type_objects track by $index" ng-value="t.id" ng-selected="t.id == form.type_object">
                                    <% t.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note"/>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12" ng-if="form.documents && form.documents.length">
                        <div class="form-group">
                            <label>File đính kèm: </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block" >
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive basic-table">
                                <table class="table table-bordered no-more-tables table-head-border table-hover table-condensed ">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" class="head-col-1">STT</th>
                                        <th rowspan="2" class="head-col-2">Nhân viên</th>
                                        <th rowspan="2" class="head-col-3" >Khách hàng</th>
                                        <th rowspan="2" ng-if="form.type_object == 1">DS tiêu chuẩn</th>
                                        <th rowspan="2">Thưởng thực hiện hợp đồng</th>
                                        <th colspan="2">Thưởng năng suất tháng</th>
                                        <th colspan="2">Thưởng năng suất quý</th>
                                        <th colspan="2">Tổng thưởng năng suất</th>
                                        <th colspan="3" ng-if="form.type_object == 1">Lũy tiến(%)</th>
                                        <th rowspan="2" ng-if="form.type_object == 2">Lũy tiến(%)</th>
                                        <th colspan="2">Thưởng thêm</th>
                                        <th rowspan="2">Tổng thu nhập từ bán hàng theo quý</th>
                                    </tr>
                                    <tr>
                                        <th>Theo HĐ</th>
                                        <th><% 'Theo nhân viên' %> </th>
                                        <th>Theo HĐ</th>
                                        <th><% 'Theo nhân viên' %></th>
                                        <th>Theo HĐ</th>
                                        <th><% 'Theo nhân viên' %></th>
                                        <th>Theo quy chế</th>
                                        <th ng-if="form.type_object == 1">Đề xuất</th>
                                        <th ng-if="form.type_object == 1">Duyệt</th>
                                        <th ng-if="form.type_object == 1">Theo HĐ</th>
                                        <th><% 'Theo nhân viên' %></th>
                                    </tr>
                                    </thead>
                                    <tbody ng-if="form.type_object == 1">
                                    <tr class="text-bold-small" style="font-size: 13px">
                                        <td colspan="1" class="head-col-1"></td>
                                        <td colspan="1" class="head-col-2"></td>
                                        <td colspan="1" class="text-center v-align-middle head-col-3">Tổng cộng</td>
                                        <td class="text-right v-align-middle"><% form.sum_actual_sale | number:0 %></td>
                                        <td class="text-right v-align-middle"><% form.sum_commission_cost | number:0 %></td>
                                        <td class="text-right v-align-middle"><% form.sum_commission_month_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% form.sum_commission_month_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% form.sum_commission_quarter_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% form.sum_commission_quarter_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% form.sum_commission_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% form.sum_commission_employee | number:0 %></td>
                                        <td colspan="3" class="text-right v-align-middle"></td>
                                        <td class="text-right v-align-middle"><% form.sum_commission_bonus_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% form.sum_commission_bonus_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% form.sum_income_quarter | number:0 %></td>
                                    </tr>
                                    <tr class="text-bold-small" style="font-size: 13px" ng-repeat-start="employee in form.employees track by $index" ng-if="employee.sum_commission_employee > 0">
                                        <td class="text-center v-align-middle head-col-1"><% $index + 1 %></td>
                                        <td class="text-left v-align-middle head-col-2"><% employee.employee_code %> - <% employee.employee_name %></td>
                                        <td class="head-col-3"></td>
                                        <td class="text-right v-align-middle"><% employee.sum_actual_sale | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_cost | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_month_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_month_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_quarter_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_quarter_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_employee | number:0 %></td>
                                        <td class="text-right v-align-middle" rowspan="<% employee.rowSpan %>"><% employee.progressive_rule_percent | number:0 %></td>
                                        <td class="text-right v-align-middle" rowspan="<% employee.rowSpan %>"><% employee.progressive_offer_percent | number:0 %></td>
                                        <td class="text-right v-align-middle" rowspan="<% employee.rowSpan %>">
                                            @if ($data->canApprove())
                                            <input style="width: 70px;" type="text" class="form-control" ng-model="employee.progressive_approval_percent">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['employees.'+ $index +'.progressive_approval_percent'][0] %></strong>
                                            </span>
                                            @else
                                                <span><% employee.progressive_approval_percent %></span>
                                            @endif
                                        </td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_bonus_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_bonus_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_income_quarter | number:0 %></td>
                                    </tr>
                                    <tr ng-repeat="contract in employee.contracts track by $index">
                                        <td class="text-center v-align-middle head-col-1"><% $parent.$index + 1 %>.<% $index + 1 %></td>
                                        <td class="text-left v-align-middle head-col-2">
                                            <span ng-bind-html="trustAsHtml(contract.link)"></span>
                                        </td>
                                        <td class="text-left v-align-middle head-col-3"><% contract.customer_code %> - <% contract.customer_name %></td>
                                        <td class="text-right v-align-middle"><% contract.actual_sale | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_cost | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_month_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_month_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_quarter_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_quarter_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.sum_commission_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.sum_commission_employee | number:0 %></td>

                                        <td class="text-right v-align-middle"><% contract.commission_bonus_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_bonus_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.sum_income_quarter | number:0 %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    </tbody>

                                    <tbody ng-if="form.type_object == 2">
                                    <tr class="text-bold-small" style="font-size: 13px" ng-repeat-start="employee in form.employees track by $index">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="text-left v-align-middle"><% employee.employee_code %> - <% employee.employee_name %>(Trưởng phòng)</td>
                                        <td></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_cost | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_month_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_month_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_quarter_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_quarter_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_bonus_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_bonus_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee.sum_income_quarter | number:0 %></td>
                                    </tr>
                                    <tr ng-repeat-start="employee_create_contract in employee.employee_create_contracts track by $index" class="text-bold-small" style="font-size: 13px">
                                        <td class="text-left v-align-middle"><% $parent.$index + 1 +'.'+ ($index + 1) %></td>
                                        <td class="text-left v-align-middle"><% employee_create_contract.employee_code %> - <% employee_create_contract.employee_name %></td>
                                        <td></td>
                                        <td class="text-right v-align-middle"><% employee_create_contract.sum_commission_cost | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee_create_contract.sum_commission_month_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee_create_contract.sum_commission_month_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee_create_contract.sum_commission_quarter_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee_create_contract.sum_commission_quarter_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee_create_contract.sum_commission_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee_create_contract.sum_commission_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee_create_contract.progressive_approval_percent | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee_create_contract.sum_commission_bonus_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee_create_contract.sum_commission_bonus_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% employee_create_contract.sum_income_quarter | number:0 %></td>
                                    </tr>
                                    <tr ng-repeat="contract in employee_create_contract.contracts track by $index">
                                        <td class="text-left v-align-middle"><% ($parent.$parent.$index + 1)+'.'+ ($parent.$index + 1 )+'.'+ ($index + 1)%></td>
                                        <td class="text-left v-align-middle">
                                            <span ng-bind-html="trustAsHtml(contract.link)"></span>
                                        </td>
                                        <td class="text-left v-align-middle head-col-1" ><% contract.customer_code %> - <% contract.customer_name %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_cost | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_month_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_month_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_quarter_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_quarter_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.sum_commission_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.sum_commission_employee | number:0 %></td>
                                        <td class="text-right v-align-middle"></td>
                                        <td class="text-right v-align-middle"><% contract.commission_bonus_contract | number:0 %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_bonus_employee | number:0 %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.employees[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
