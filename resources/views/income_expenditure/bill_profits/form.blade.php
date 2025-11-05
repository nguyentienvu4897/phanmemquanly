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
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3" ng-if="form.id">
                        <div class="form-group custom-group">
                            <label>Mã phiếu</label>
                            <input class="form-control" ng-model="form.code" disabled/>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                       value="<% form.customer_code %> - <% form.customer_name %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="form.chooseCustomer()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.customer_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">NVKD</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="NVKD..."
                                       value="<% form.employee_code %> - <% form.employee_name %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="form.chooseEmployee()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.employee_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tính đến ngày</label>
                            <input class="form-control date" ng-model="form.to_date"/>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.to_date[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Lãi suất</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Nhập lãi suất"
                                       ng-model="form.interest_rate">
                                <span class="input-group-btn">
                                    <button class="btn btn-primary" type="button">%</button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.interest_rate[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Tài khoản nợ</label>
                            <select class="form-control select2" ng-model="form.account_dept">
                                <option value="">Tài khoản nợ</option>
                                <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == form.account_dept">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.account_dept[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Tài khoản có</label>
                            <select class="form-control select2" ng-model="form.account_has">
                                <option value="">Tài khoản nợ</option>
                                <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == form.account_has">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.account_has[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày hạch toán</label>
                            <input class="form-control date" ng-model="form.date_accounting"/>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.date_accounting[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.id">
                        <div class="form-group custom-group">
                            <label class="form-label">Người tạo</label>
                            <input type="text" class="form-control" disabled ng-model="form.created_by_name"/>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng ban</label>
                            <input type="text" class="form-control" disabled ng-model="form.department_name"/>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Cách tính lãi</label>
                            <input type="text" class="form-control" disabled ng-model="form.type_calculate_interest_name"/>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type_calculate_interest[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Hạn mức công nợ khách hàng</label>
                            <input type="text" class="form-control" disabled value="<% form.limit_interest_bearing_debt | number %>"/>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải</label>
                            <input type="text" class="form-control" ng-model="form.description" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.description[0] %></strong>
                            </span>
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
                <div class="d-flex">
                    <select class="form-control mr-3" ng-model="form.only_show_interest">
                        <option value="">Tất cả</option>
                        <option value="1">Hiển thị có lãi</option>
                    </select>
                    <button class="btn btn-info btn-add" ng-click="form.calculateInterest()" ng-disabled="form.loading_calculate">
                        <i  ng-if="!form.loading_calculate" class="fa fa-plus" style="cursor: pointer;"></i>
                        <i ng-if="form.loading_calculate" class="fa fa-spin fa-spinner"></i>
                        Tính lãi
                    </button>
                </div>
            </div>
            <div class="card-block" >
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive basic-table">
                                <table class="table table-bordered no-more-tables table-head-border table-striped">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Thời gian</th>
                                        <th>Số chứng từ</th>
                                        <th>Phát sinh nợ</th>
                                        <th>Phát sinh có</th>
                                        <th>Số dư tính lãi</th>
                                        <th>Tiền lãi</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr class="text-bold-small">
                                        <td colspan="5" class="text-center v-align-middle">Số dư đầu kỳ</td>
                                        <td class="text-right v-align-middle"><% form.money_calculate_interest_begin | number %></td>
                                        <td class="text-right v-align-middle"><% form.money_interest_begin | number %></td>
                                    </tr>
                                    <tr ng-repeat="detail in form.details" ng-if="form.only_show_interest ? (detail._money_interest > 0) : true">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="text-right v-align-middle"><% detail.date %></td>
                                        <td class="text-right v-align-middle">
                                            <span ng-bind-html="trustAsHtml(detail.link)"></span>
                                        </td>
                                        <td class="text-right v-align-middle"><% detail.money_debt | number %></td>
                                        <td class="text-right v-align-middle"><% detail.money_has | number %></td>
                                        <td class="text-right v-align-middle"><% detail.money_calculate_interest | number %></td>
                                        <td class="text-right v-align-middle"><% detail.money_interest %></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-center v-align-middle"><b>Tổng cộng</b></td>
                                        <td class="text-right v-align-middle"><b><% form.sum_money_debt | number %></b></td>
                                        <td class="text-right v-align-middle"><b><% form.sum_money_has | number %></b></td>
                                        <td class="text-right v-align-middle"></td>
                                        <td class="text-right v-align-middle"><b><% form.sum_money_interest %></b></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.details[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
