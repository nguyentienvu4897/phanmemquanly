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
                            <label class="form-label">Số phiếu đề nghị</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Số phiếu đề nghị..."
                                       ng-model="form.warranty_payment_request_code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="chooseWarrantyPaymentRequest.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.warranty_payment_request_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="row">
                        <div class="col-md-3" ng-if="form.id">
                            <div class="form-group custom-group">
                                <label>Mã phiếu</label>
                                <input class="form-control" ng-model="form.code" disabled/>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Tài khoản có</label>
                                <select class="form-control select2" id="account_has" ng-model="form.account_has">
                                    <option value="">Chọn tài khoản có</option>
                                    <option ng-repeat="t in accounts track by $index" ng-value="t.id"
                                            ng-selected="t.id == form.account_has">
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
                                <label>Loại chi</label>
                                <select class="form-control" ng-model="form.type" ng-disabled="form.warranty_payment_request_id" ng-change="changeType()">
                                    <option value="">Chọn loại chi</option>
                                    <option ng-repeat="l in types track by $index" ng-value="l.id"
                                            ng-selected="l.id == form.type">
                                        <% l.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hình thức thanh toán</label>
                                <select class="form-control" ng-model="form.type_payment" ng-disabled="form.warranty_payment_request_id">
                                    <option value="">Chọn loại chi</option>
                                    <option ng-repeat="l in type_payments track by $index" ng-value="l.id"
                                            ng-selected="l.id == form.type_payment">
                                        <% l.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Người nhận tiền</label>
                                <select class="form-control select2" id="receiver_id" ng-model="form.receiver_id" disabled>
                                    <option value="">Chọn người nhận tiền</option>
                                    <option ng-repeat="t in employees track by $index" ng-value="t.id"
                                            ng-selected="t.id == form.receiver_id">
                                        <% t.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.receiver_id[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Loại tiền</label>
                                        <select class="form-control" ng-model="form.type_money_id"
                                                ng-disabled="form.warranty_payment_request_id">
                                            <option value="">Loại tiền</option>
                                            <option ng-repeat="t in type_moneys track by $index" ng-value="t.id"
                                                    ng-selected="t.id == form.type_money_id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Tỷ giá</label>
                                        <div class="input-group mb-0">
                                            <input type="text" class="form-control" placeholder="Tỷ giá"
                                                   ng-model="form.exchange_rate" disabled>
                                            <span class="input-group-btn">
                                        <button class="btn btn-primary" type="button">VND</button>
                                    </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người đề nghị</label>
                                <input type="text" class="form-control" ng-disabled="form.warranty_payment_request_id"
                                       ng-model="form.created_by_name"/>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Phòng ban</label>
                                <input type="text" class="form-control" ng-disabled="form.warranty_payment_request_id"
                                       ng-model="form.department_name"/>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Lý do chi</label>
                                <input type="text" class="form-control" ng-model="form.reason"
                                       ng-disabled="form.warranty_payment_request_id"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
                <div class="text-right">
                    <button class="btn btn-primary" ng-if="form.type_payment_employee"
                            ng-click="form.fetchDataEmployee()">Lấy nhân viên
                    </button>
                </div>
            </div>
            <div class="card-block" ng-if="form.details.length > 0">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th style="width: 60px">STT</th>
                                            <th>Số tài khoản nợ <span class="text-danger">(*)</span></th>
                                            <th>Tên tài khoản</th>
                                            <th>Diễn giải</th>
                                            <th>Số tiền đề nghị chi</th>
                                            <th>Số tiền (VNĐ)</th>
                                            <th>Số tiền duyệt chi</th>
                                            <th>Số biên bản</th>
                                            <th>Khách hàng</th>
                                            <th style="width: 200px;">Mã phí</th>
                                            <th style="width: 200px;">Mã vụ việc</th>
                                            <th>Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details" ng-if="detail._payment_money_request > 0">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-select2 ng-model="detail.account_dept" disabled>
                                                <option value="">Chọn tài khoản nợ</option>
                                                <option ng-repeat="t in accounts track by $index" ng-value="t.id"
                                                        ng-selected="t.id == detail.account_dept">
                                                    <% t.identify_number %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.account_dept'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle"><% detail.account_name %></td>
                                        <td class="text-left v-align-middle">
                                            <% detail.description %>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <% detail.payment_money_request %>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <% detail.payment_money %>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            @if(auth()->user()->can('Thủ quỹ duyệt phiếu chi') && $data->status == \App\Model\Customers\WarrantyPayment::STATUS_AWAITING_APPROVE)
                                            <input type="text" class="form-control text-right"
                                                   ng-model="detail.payment_money_approve" />
                                            @else
                                            <span><% detail.payment_money_approve %></span>
                                            @endif
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <% detail.warranty_report_code %>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <% detail.customer_code %> - <% detail.customer_name %>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-select2 ng-model="detail.cost_debt_id" disabled>
                                                <option value="">Chọn mã phí</option>
                                                <option ng-repeat="t in cost_debts track by $index" ng-value="t.id"
                                                        ng-selected="t.id == detail.cost_debt_id">
                                                    <% t.code %> - <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.cost_debt_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-select2 ng-model="detail.work_id" disabled>
                                                <option value="">Chọn mã vụ việc</option>
                                                <option ng-repeat="t in works track by $index" ng-value="t.id"
                                                        ng-selected="t.id == detail.work_id">
                                                    <% t.code %> - <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.account_dept'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <% detail.note %>
                                        </td>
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
            <div class="card-block" ng-if="form.details.length == 0">
                Không có dữ liệu
            </div>
        </div>
    </div>
</div>
