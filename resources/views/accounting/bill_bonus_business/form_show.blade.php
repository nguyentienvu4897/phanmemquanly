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

    .blur-color {
        color: #e9e9e9 !important;
    }
    .blur-color a{
        color: #e9e9e9 !important;
    }
    .blur-color input{
        display: none;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header  d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Lấy doanh số theo</label>
                            <select class="form-control type" ng-model="form.type" ng-change="form.changeDateTo()" ng-disabled="show">
                                <option value="1" ng-selected="form.type == 1">Nhân viên</option>
                                <option value="2" ng-selected="form.type == 2">Phòng ban</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type[0] %></strong>
                            </span>
                        </div>

                    </div>
                    <div class="col-md-3" ng-if="form.type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nhân viên</label>
                            <select class="form-control select2 employee_id" ng-select2 ng-model="form.employee_id" ng-change="form.contractSettlement()" ng-disabled="show">
                                <option value="">Chọn nhân viên</option>
                                <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="e.id == form.employee_id"><% e.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.employee_id[0] %></strong>
                            </span>
                        </div>

                    </div>

                    <div class="col-md-3" ng-if="form.type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng ban</label>
                            <select class="form-control select2" ng-select2 ng-model="form.department_settlement_id" ng-change="form.contractSettlement()" ng-disabled="show">
                                <option value="">Chọn phòng ban</option>
                                <option ng-repeat="t in departments track by $index" ng-value="t.id" ng-selected="t.id == form.department_settlement_id">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.department_settlement_id[0] %></strong>
                            </span>
                        </div>

                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Đến ngày</label>
                            <input class="form-control date" ng-model="form.date_to" take-pastdate  ng-disabled="show" ng-change="form.changeDateTo()" ng-disabled="show"/>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.date_to[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ngày hạch toán</label>
                            <input class="form-control date" ng-model="form.accounting_date" ng-disabled="show"/>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.accounting_date[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">% Thưởng tháng</label>
                            <input type="text" class="form-control text-right" only-number decimal-upto="2" max-value="100"
                           ng-model="form.month_percent" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.month_percent[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">% Thưởng quý</label>
                            <input type="text" class="form-control text-right" only-number decimal-upto="2" max-value="100"
                           ng-model="form.quarterly_percent" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.quarterly_percent[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Vụ việc thưởng tháng</label>
                            <select class="form-control" ng-select2 ng-model="form.month_work_id" ng-disabled="show">
                                <option value="">Chọn vụ việc</option>
                                <option ng-repeat="t in works track by $index" value="<% t.id %>" ng-selected="t.id == form.month_work_id">
                                    <% t.code %> - <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.month_work_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Vụ việc thưởng quý</label>
                            <select class="form-control" ng-select2 ng-model="form.quarterly_work_id" ng-disabled="show">
                                <option value="">Chọn vụ việc</option>
                                <option ng-repeat="t in works track by $index" value="<% t.id %>" ng-selected="t.id == form.quarterly_work_id">
                                    <% t.code %> - <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.quarterly_work_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tài khoản nợ</label>
                            <select class="form-control ng-select2" ng-select2 ng-model="form.debt_account" ng-disabled="show">
                                <option value="">Chọn tài khoản nợ</option>
                                <option ng-repeat="t in accounts track by $index" ng-value="t.id"
                                        ng-selected="t.id == form.debt_account">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.debt_account[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tài khoản có</label>
                            <select class="form-control select2" id="has_account" ng-model="form.has_account" ng-disabled="show">
                                    <option value="">Chọn tài khoản có</option>
                                    <option ng-repeat="t in account_has track by $index" ng-value="t.id"
                                            ng-selected="t.id == form.has_account">
                                        <% t.name %>
                                    </option>
                                </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.has_account[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Đối tượng hạch toán</label>
                            <select class="form-control" ng-select2 ng-model="form.accounting_obj_id" ng-disabled="show">
                                <option value="">Chọn đối tượng hạch toán</option>
                                <option ng-repeat="t in type_objects track by $index" ng-value="t.id" ng-selected="t.id == form.accounting_obj_id">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.accounting_obj_id[0] %></strong>
                            </span>
                        </div>

                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Mã phí</label>
                            <select class="form-control" ng-select2 ng-model="form.cost_debt" ng-disabled="show">
                                <option value="">Chọn mã phí</option>
                                <option ng-repeat="c in cost_debts" ng-value="c.id" ng-selected="c.id == form.cost_debt">
                                    <% c.code + ' - ' + c.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.cost_debt[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show"/>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-block" >
                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tab1" role="tab"
                        aria-expanded="true">Thông tin chi tiết</a>
                    </li>
                    <li class="nav-item" ng-if="form.accounting && form.accounting.length">
                        <a class="nav-link" data-toggle="tab" href="#hach_toan" role="tab" aria-expanded="false">
                            Hạch toán
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="tab1">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="table-responsive basic-table">
                                        <table class="table table-bordered no-more-tables table-head-border table-hover">
                                            <thead>
                                            <tr>
                                                <th rowspan="2" class="space-normal">STT</th>
                                                <th rowspan="2" class="space-normal">Số hợp đồng</th>
                                                <th ng-if="form.type == 2" rowspan="2" class="space-normal">NVKD</th>
                                                <th rowspan="2" class="space-normal td-width-500">Khách hàng</th>
                                                <th rowspan="2" class="space-normal">DSTC quyết toán HĐ</th>
                                                <th rowspan="2" class="space-normal">Thưởng tháng</th>
                                                <th colspan="2" class="space-normal">Thưởng quý</th>
                                                <th rowspan="2" class="space-normal">Tổng thưởng năng suất</th>
                                            </tr>
                                            <tr>
                                                <th>%</th>
                                                <th>Số tiền</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                    <tr style="font-size: 13px" ng-repeat="b in form.bill_contracts track by $index">
                                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                                        <td class="text-left v-align-middle"> <div ng-bind-html="trustAsHtml(b.getContractLink(b))"></div></td>
                                                        <td ng-if="form.type == 2" class="text-left v-align-middle"><% b.employee_code %> - <% b.employee_name %> </td>
                                                        <td class="text-left v-align-middle"><% b.customer_name %></td>
                                                        <td class="text-right v-align-middle"><% b.settlement_number %></td>
                                                        <td class="text-right v-align-middle"><% b.month_bonus_number %></td>
                                                        <td class="text-right v-align-middle"><% b.quarterly_bonus_percent %></td>
                                                        <td class="text-right v-align-middle"><% b.quarterly_bonus_number %></td>
                                                        <td class="text-right v-align-middle"><% b.total_bonus %></td>
                                                    </tr>
                                                    <tr ng-if="form.bill_contracts.length > 0">
                                                        <td ng-if="form.type == 1" colspan="3" class="text-center v-align-middle"><b>Tổng cộng</b></td>
                                                        <td ng-if="form.type == 2" colspan="4" class="text-center v-align-middle"><b>Tổng cộng</b></td>
                                                        <td class="text-right v-align-middle"><b><% form.settlement_number | numberOrHyphenNotCommas %></b></td>
                                                        <td class="text-right v-align-middle"><b><% form.month_bonus_number | numberOrHyphenNotCommas %></b></td>
                                                        <td class="text-right v-align-middle"></td>
                                                        <td class="text-right v-align-middle"><b><% form.quarterly_bonus_number | numberOrHyphenNotCommas %></b></td>
                                                        <td class="text-right v-align-middle"><b><% form.total_bonus | numberOrHyphenNotCommas %></b></td>
                                                    </tr>
                                                    <tr ng-if="form.bill_contracts.length == 0">
                                                        <td colspan="8">Không có dữ liệu</td>
                                                    </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.bill_contracts[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="hach_toan" ng-if="form.accounting && form.accounting.length">
                        <table class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th class="v-align-middle">Tên tài khoản</th>
                                <th class="v-align-middle">Số tài khoản</th>
                                <th class="v-align-middle">Nợ</th>
                                <th class="v-align-middle">Có</th>
                                <th class="v-align-middle">Hợp đồng</th>
                                <th class="v-align-middle">Khách hàng</th>
                                <th class="v-align-middle">Tên đối tượng</th>
                                <th class="v-align-middle">Mã vụ việc</th>
                                <th class="v-align-middle">Tên vụ việc</th>
                                <th class="v-align-middle">Mã phí</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="a in form.accounting track by $index">
                                <td class="text-left"><% a.account.name %></td>
                                <td class="text-left"><% a.account.identify_number %></td>
                                <td class="text-right v-align-middle">
                                    <% a.type == 1 ? (a.money_value_exchange | number:0.0 - 0) : '' %>
                                </td>
                                <td class="text-right v-align-middle">
                                    <% a.type == 2 ? (a.money_value_exchange | number:0.0 - 0) : '' %>
                                </td>
                                <td class="text-left v-align-middle">
                                    <span ><% a.contractable.code %></span>
                                </td>

                                <td class="text-left v-align-middle">
                                    <span ng-if="a.customer_id"><% a.customer.code + ' - ' + a.customer.fullname %></span>
                                </td>
                                <td class="text-left v-align-middle">
                                    <span ng-if="a.employee_id"><% a.employee.info.code + ' - ' + a.employee.info.fullname %></span>
                                    <span ng-if="a.obj_department_id"><% a.obj_department.code + ' - ' + a.obj_department.name %></span>
                                    <span ng-if="a.obj_part_id"><% a.obj_part.name %></span>
                                </td>

                                <td class="text-left v-align-middle">
                                    <span ng-if="a.work_id"><% a.work.code %></span>
                                </td>
                                <td class="text-left v-align-middle">
                                    <span ng-if="a.work_id"><% a.work.name %></span>
                                </td>
                                <td class="text-left v-align-middle" >
                                    <span ng-if="a.cost_debt_id"><% a.cost_debt.code + ' - ' + a.cost_debt.name %></span>
                                </td>
                            </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
