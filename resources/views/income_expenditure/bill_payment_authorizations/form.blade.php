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
                <div class="row" ng-if="form.has_bill_payment_request">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số phiếu đề nghị</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Số phiếu đề nghị..."
                                    ng-model="form.bill_payment_request.code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                        ng-click="chooseBillPaymentRequest.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.bill_payment_request_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div ng-if="form.has_bill_payment_request">
                    <div class="row">
                        <div class="col-md-3" ng-if="form.id">
                            <div class="form-group custom-group">
                                <label>Mã phiếu</label>
                                <input class="form-control" ng-model="form.code" disabled />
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

                        <div class="col-md-3" ng-if="form.bill_payment_request.type != 6">
                            <div class="form-group custom-group">
                                <label class="required-label">Tài khoản nợ</label>
                                <select class="form-control select2" id="account_dept" ng-model="form.account_dept">
                                    <option value="">Chọn tài khoản nợ</option>
                                    <option ng-repeat="t in accounts track by $index" ng-value="t.id"
                                        ng-selected="t.id == form.account_dept">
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
                                <label class="required-label">Ngày hạch toán</label>
                                <input class="form-control date" ng-model="form.date_accounting" />
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.date_accounting[0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Loại chi</label>
                                <select class="form-control" ng-model="form.type"
                                    ng-disabled="form.bill_payment_request_id" ng-change="changeType()">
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
                                <select class="form-control" ng-model="form.bill_payment_request.type_payment" disabled>
                                    <option value="">Chọn hình thức thanh toán</option>
                                    <option ng-repeat="l in type_payments track by $index" ng-value="l.id"
                                        ng-selected="l.id == form.bill_payment_request.type_payment">
                                        <% l.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người nhận tiền <span class="text-danger">*</span></label>
                                <input class="form-control" ng-model="form.receiver" />
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.receiver[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Loại tiền</label>
                                        <select class="form-control" ng-model="form.bill_payment_request.type_money_id"
                                            disabled>
                                            <option value="">Loại tiền</option>
                                            <option ng-repeat="t in type_moneys track by $index" ng-value="t.id"
                                                ng-selected="t.id == form.bill_payment_request.type_money_id">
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
                                                ng-model="form.exchange_rate"
                                                ng-disabled="!form.bill_payment_request.is_foreign">
                                            <span class="input-group-btn">
                                                <button class="btn btn-primary" type="button">VND</button>
                                            </span>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.exchange_rate[0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người người đề nghị</label>
                                <input type="text" class="form-control" disabled
                                    ng-model="form.bill_payment_request.created_by_name" />
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Phòng ban</label>
                                <input type="text" class="form-control" disabled
                                    ng-model="form.bill_payment_request.department_name" />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Lý do chi</label>
                                <input type="text" class="form-control"
                                    ng-model="form.bill_payment_request.reason" disabled />
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.bill_payment_request.type_customer_transfer">
                            <div class="form-group custom-group">
                                <label class="form-label">Khách hàng</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Khách hàng..."
                                        ng-model="form.bill_payment_request.customer_code" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.bill_payment_request.type == 10">
                            <div class="form-group custom-group">
                                <label class="form-label">Loại đối tượng</label>
                                <select class="form-control" ng-model="form.bill_payment_request.type_object"
                                    disabled>
                                    <option ng-value="1" ng-selected="form.bill_payment_request.type_object == 1">
                                        Khách hàng</option>
                                    <option ng-value="2" ng-selected="form.bill_payment_request.type_object == 2">
                                        Nhân viên</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.bill_payment_request.type_employee_transfer">
                            <div class="form-group custom-group">
                                <label class="form-label">Nhân viên</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Nhân viên..."
                                        ng-model="form.bill_payment_request.employee_code" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3"
                            ng-if="form.bill_payment_request.type_supplier_transfer || form.bill_payment_request.type_delivery">
                            <div class="form-group custom-group">
                                <label class="form-label">Nhà cung cấp</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Nhà cung cấp..."
                                        ng-model="form.bill_payment_request.supplier_name" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.bill_payment_request.type_supplier_transfer_foreign">
                            <div class="form-group custom-group">
                                <label class="form-label">Phí</label>
                                <select class="form-control" ng-model="form.bill_payment_request.cost" disabled>
                                    <option value="" ng-repeat="t in costs track by $index" ng-value="t.id"
                                        ng-selected="t.id == form.bill_payment_request.cost">
                                        <% t.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        {{--
                        <div class="col-md-3" ng-if="form.bill_payment_request.type == 1">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Kiểu hợp đồng</label>
                                <select class="form-control" ng-model="form.bill_payment_request.has_contract">
                                    <option ng-value="1" ng-selected="form.bill_payment_request.has_contract == 1">Có hợp đồng</option>
                                    <option ng-value="0" ng-selected="form.bill_payment_request.has_contract == 0">Không có hợp đồng</option>
                                </select>
                            </div>
                        </div> --}}

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Phương thức thanh toán</label>
                                <select class="form-control" ng-model="form.source_money">
                                    <option value="">Chọn phương thức thanh toán</option>
                                    <option value="" ng-repeat="t in source_moneys track by $index"
                                        ng-value="t.id" ng-selected="t.id == form.source_money">
                                        <% t.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.source_money[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Ngân hàng chuyển</label>
                                <select class="form-control select2" ng-model="form.bank_from"
                                    ng-change="form.changeBankForm()">
                                    <option value="">Chọn ngân hàng chuyển</option>
                                    <option ng-repeat="t in banks" value="<% t.id %>"
                                        ng-selected="t.id == form.bank_from">
                                        <% t.code %> - <% t.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.bank_from[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Số tài khoản chuyển khoản</label>
                                <select class="form-control select2 account_from" ng-model="form.account_from"
                                    ng-change="form.changeAccountFrom()">
                                    <option value="">Chọn số tài khoản chuyển</option>
                                    <option ng-repeat="t in account_froms" value="<% t.id %>"
                                        ng-selected="t.id == form.account_from">
                                        <% t.account_number %> - <% t.currency.name %> - <% t.account_name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.account_from[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.bill_payment_request.type_employee_has_contract_transfer">
                            <div class="form-group custom-group">
                                <b class="form-label">Vụ việc: </b><% work_tthhd.codename %>
                            </div>
                        </div>
                    </div>
                    <div class="row" ng-if="form.bill_payment_request.type_supplier_transfer_foreign">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Ngân hàng</label>
                                        <select class="form-control" ng-model="form.bill_payment_request.bank_id">
                                            <option value="">Chọn ngân hàng</option>
                                            <option ng-repeat="t in form.bill_payment_request.banks track by $index"
                                                value="<% t.id %>"
                                                ng-selected="t.id == form.bill_payment_request.bank_id">
                                                <% t.account_name %> - <% t.account_number %>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            {{-- thông tin tài khoản ngân hàng --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Số tài khoản:
                                        </b><% form.bill_payment_request.account_number || '____'  %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tài khoản:
                                        </b><% form.bill_payment_request.account_name || '____'  %>

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tên ngân hàng:
                                        </b><% form.bill_payment_request.bank_name || '____' %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Swift Code:
                                        </b><% form.bill_payment_request.swift_code || '____' %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">IBAN Number:
                                        </b><% form.bill_payment_request.iban_number || '____' %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Địa chỉ:
                                        </b><% form.bill_payment_request.bank_address || '____' %>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Ngân hàng trung gian</label>
                                        <select class="form-control" ng-model="form.bill_payment_request.mid_bank_id"
                                            disabled>
                                            <option value="">Chọn ngân hàng</option>
                                            <option
                                                ng-repeat="t in form.bill_payment_request.mid_banks track by $index"
                                                value="<% t.id %>"
                                                ng-selected="t.id == form.bill_payment_request.mid_bank_id">
                                                <% t.account_name %> - <% t.account_number %>
                                            </option>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            {{-- thông tin tài khoản ngân hàng trung gian --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Số tài khoản:
                                        </b><% form.bill_payment_request.mid_account_number || '____'  %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tài khoản:
                                        </b><% form.bill_payment_request.mid_account_name || '____'  %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tên ngân hàng:
                                        </b><% form.bill_payment_request.mid_bank_name || '____' %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Swift Code:
                                        </b><% form.bill_payment_request.mid_swift_code || '____' %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">IBAN Number:
                                        </b><% form.bill_payment_request.mid_iban_number || '____' %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Địa chỉ:
                                        </b><% form.bill_payment_request.mid_bank_address || '____' %>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row"
                        ng-if="form.bill_payment_request.type_supplier_transfer_inland || form.bill_payment_request.type_customer_transfer || form.bill_payment_request.type_employee_transfer || form.bill_payment_request.type_employee_has_contract_transfer || form.bill_payment_request.type_delivery_transfer">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Số tài khoản:
                                        </b><% form.bill_payment_request.account_number || '____'  %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tên tài khoản:
                                        </b><% form.bill_payment_request.account_name || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tên ngân hàng:
                                        </b><% form.bill_payment_request.bank_name || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Chi nhánh:
                                        </b><% form.bill_payment_request.bank_branch || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Thành phố:
                                        </b><% form.bill_payment_request.bank_province_name || '____' %>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div ng-if="form.type_payment_employee">
                    <div class="row">
                        <div class="col-md-3" ng-if="form.id">
                            <div class="form-group custom-group">
                                <label>Mã phiếu</label>
                                <input class="form-control" ng-model="form.code" disabled />
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Tài khoản có</label>
                                <select class="form-control select2" id="account_has" ng-model="form.account_has"
                                    ng-disabled="form.type_payment_employee">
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
                                <label class="required-label">Loại chi</label>
                                <select class="form-control" ng-model="form.type" ng-change="changeType()">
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
                                <select class="form-control" ng-model="form.type_payment" disabled>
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
                                <label class="form-label">Người nhận tiền <span class="text-danger">*</span></label>
                                <input class="form-control" ng-model="form.receiver" />
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.receiver[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Loại tiền</label>
                                        <select class="form-control" ng-model="form.type_money_id"
                                            ng-disabled="form.type_payment_employee"
                                            ng-change="form.changeTypeMoney()">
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
                                                ng-model="form.exchange_rate" ng-disabled="!form.is_foreign">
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
                                <input type="text" class="form-control" disabled
                                    ng-model="form.created_by_name" />
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Phòng ban</label>
                                <select class="form-control" ng-select2 ng-model="form.payment_department_id"
                                    ng-change="form.changeDepartment()">
                                    <option value="">Phòng ban</option>
                                    <option ng-repeat="t in departments track by $index" ng-value="t.id"
                                        ng-selected="t.id == form.payment_department_id">
                                        <% t.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Lý do chi</label>
                                <input type="text" class="form-control" ng-model="form.reason" />
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.reason[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Ngân hàng chuyển</label>
                                <select class="form-control select2" ng-model="form.bank_from"
                                    ng-change="form.changeBankForm()">
                                    <option value="">Chọn ngân hàng chuyển</option>
                                    <option ng-repeat="t in banks" value="<% t.id %>"
                                        ng-selected="t.id == form.bank_from">
                                        <% t.code %> - <% t.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.bank_from[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Số tài khoản chuyển khoản</label>
                                <select class="form-control select2 account_from" ng-model="form.account_from"
                                    ng-change="form.changeAccountFrom()">
                                    <option value="">Chọn số tài khoản chuyển</option>
                                    <option ng-repeat="t in account_froms" value="<% t.id %>"
                                        ng-selected="t.id == form.account_from">
                                        <% t.account_number %> - <% t.currency.name %> - <% t.account_name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.account_from[0] %></strong>
                                </span>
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
            <div class="card-block" ng-if="form.has_bill_payment_request && form.details.length > 0">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="width: 60px">STT</th>
                                            <th rowspan="2" style="width: 200px" ng-if="form.bill_payment_request.type == 6">Số tài khoản nợ <span class="text-danger">(*)</span></th>
                                            <th rowspan="2">Tên tài khoản nợ</th>
                                            <th rowspan="2" ng-if="form.bill_payment_request.type_delivery">Phiếu hạch toán</th>
                                            <th rowspan="2"
                                                ng-if="form.bill_payment_request.type_supplier_has_contract || form.bill_payment_request.type_customer_has_contract || form.bill_payment_request.type_employee_has_contract">
                                                Số đơn hàng/Hợp đồng
                                            </th>
                                            <th colspan="<% form.bill_payment_request.is_foreign ? '2' : '' %>">Số tiền
                                                đề nghị chi</th>
                                            <th colspan="<% form.bill_payment_request.is_foreign ? '2' : '' %>">Số tiền
                                                duyệt chi</th>
                                            <th rowspan="2">Ghi chú</th>
                                        </tr>
                                        <tr>
                                            <th ng-if="form.bill_payment_request.is_foreign">
                                                <% form.bill_payment_request.type_money_name %></th>
                                            <th>VND</th>
                                            <th ng-if="form.bill_payment_request.is_foreign">
                                                <% form.bill_payment_request.type_money_name %></th>
                                            <th>VND</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="detail in form.details">
                                            <td class="text-left v-align-middle"><% $index + 1 %></td>
                                            <td class="text-left v-align-middle" ng-if="form.bill_payment_request.type == 6">
                                                <select class="form-control" ng-select2 ng-model="detail.account_dept">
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
                                            <td class="v-align-middle" ng-if="form.bill_payment_request.type == 6"><% detail.account_name %></td>
                                            <td class="text-left v-align-middle"
                                                ng-if="form.bill_payment_request.type_delivery">
                                                <% detail.other_delivery_trip_accounting_code ||  detail.delivery_trip_accounting_code %>
                                            </td>
                                            <td class="text-left v-align-middle"
                                                ng-if="form.bill_payment_request.type_supplier_has_contract || form.bill_payment_request.type_customer_has_contract || form.bill_payment_request.type_employee_has_contract">
                                                <% detail.contract_code %>
                                                <table class="table table-bordered no-more-tables table-head-border"
                                                    ng-if="(form.bill_payment_request.type == 2 || form.bill_payment_request.type == 3) && detail.contract_type == 3">
                                                    <thead>
                                                        <tr>
                                                            <th>Số phiếu</th>
                                                            <th>Công nợ còn lại</th>
                                                            <th>Số tiền</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr ng-repeat="bill in detail.product_export_requests">
                                                            <td class="text-left v-align-middle">
                                                                <div class="input-group mb-0">
                                                                    <% bill.product_export_request_code %></div>
                                                            </td>
                                                            <td class="text-right v-align-middle">
                                                                <% bill.can_payment_money %></td>
                                                            <td class="v-align-middle text-right">
                                                                <span><% bill.allocated_value %></span>
                                                                <span class="d-block text-primary text-right"
                                                                    ng-if="form.bill_payment_request.is_foreign">
                                                                    <% bill.allocated_value_exchange %> VND
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td class="text-right v-align-middle"><% detail.payment_money_request %>
                                            </td>
                                            <td ng-if="form.bill_payment_request.is_foreign"
                                                class="text-right v-align-middle">
                                                <% detail.payment_money_request_exchange %>
                                            </td>
                                            <td class="text-right v-align-middle">
                                                <input type="text" class="form-control text-right"
                                                    ng-model="detail.payment_money_approve" />
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['details.' + $index + '.payment_money_approve'][0]  %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right v-align-middle"
                                                ng-if="form.bill_payment_request.is_foreign">
                                                <% detail.payment_money_approve_exchange %>
                                            </td>
                                            <td><input class="form-control" ng-model="detail.note" /></td>
                                        </tr>
                                        <tr ng-if="form.details.length == 0">
                                            <td colspan="7">Không có dữ liệu</td>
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
            <div class="card-block" ng-if="form.type_payment_employee && form.details.length > 0">
                <div class="row">
                    <div class="col-md-12">
                        <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#chi_tiet" role="tab"
                                    aria-expanded="true">Chi tiết</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#chi_tiet_vu_viec" role="tab"
                                    aria-expanded="false">
                                    Chi tiết vụ việc
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0 active" id="chi_tiet" ng-if="form.details.length > 0">
                                @include('income_expenditure.bill_payments.table_payment_employee', [
                                    'data' => 'details',
                                    'type' => 'bill_payment_authorization',
                                ])
                            </div>
                            <div class="tab-pane p-0 " id="chi_tiet_vu_viec" ng-if="form.details.length > 0">
                                @include('income_expenditure.bill_payments.table_payment_employee_detail', [
                                    'data' => 'details',
                                    'type' => 'bill_payment_authorization',
                                ])
                            </div>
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
