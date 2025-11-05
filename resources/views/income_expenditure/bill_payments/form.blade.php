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
                            <label class="form-label">Số phiếu đề nghị</label>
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
                                <select class="form-control" ng-model="form.type" ng-disabled="form.bill_payment_request_id" ng-change="changeType()">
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
                                <select class="form-control" ng-model="form.bill_payment_request.type_payment" ng-disabled="form.bill_payment_request_id">
                                    <option value="">Chọn loại chi</option>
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
                                <input class="form-control" ng-model="form.receiver"  />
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
                                                ng-disabled="form.bill_payment_request_id">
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
                                <input type="text" class="form-control" ng-disabled="form.bill_payment_request_id"
                                       ng-model="form.bill_payment_request.created_by_name"/>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Phòng ban</label>
                                <input type="text" class="form-control" ng-disabled="form.bill_payment_request_id"
                                       ng-model="form.bill_payment_request.department_name"/>
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Lý do chi</label>
                                <input type="text" class="form-control" ng-model="form.bill_payment_request.reason"
                                       ng-disabled="form.bill_payment_request_id"/>
                            </div>
                        </div>

                        <div class="col-md-3" ng-if="form.bill_payment_request.type == 10">
                            <div class="form-group custom-group">
                                <label class="form-label">Loại đối tượng</label>
                                <select class="form-control" ng-model="form.bill_payment_request.type_object" ng-disabled="form.bill_payment_request_id">
                                    <option value="">Chọn loại đối tượng</option>
                                    <option ng-value="1" ng-selected="form.bill_payment_request.type_object == 1">Khách
                                        hàng
                                    </option>
                                    <option ng-value="2" ng-selected="form.bill_payment_request.type_object == 2">Nhân
                                        viên
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3" ng-if="form.bill_payment_request.type_customer_transfer">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Khách hàng</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Khách hàng..."
                                           ng-model="form.bill_payment_request.customer_code" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type_employee_transfer">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Nhân viên</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Nhân viên..."
                                           ng-model="form.bill_payment_request.employee_code" disabled>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.bill_payment_request.type_supplier_transfer || form.bill_payment_request.type_delivery">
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
                        {{-- <div class="col-md-3" ng-if="form.bill_payment_request.type == 1">
                            <div class="form-group custom-group">
                                <label class="form-label">Kiểu hợp đồng</label>
                                <select class="form-control" ng-model="form.bill_payment_request.has_contract" disabled>
                                    <option ng-value="1" ng-selected="form.bill_payment_request.has_contract == 1">Có
                                        hợp đồng
                                    </option>
                                    <option ng-value="0" ng-selected="form.bill_payment_request.has_contract == 0">Không
                                        có hợp đồng
                                    </option>
                                </select>
                            </div>
                        </div> --}}
                    </div>
                    <div class="row" ng-if="form.bill_payment_request.type_supplier_transfer_foreign">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Ngân hàng</label>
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
                                        <b class="form-label">Số tài
                                            khoản: </b><% form.bill_payment_request.account_number || '____' %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tài
                                            khoản: </b><% form.bill_payment_request.account_name || '____' %>

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tên ngân
                                            hàng: </b><% form.bill_payment_request.bank_name || '____' %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Swift
                                            Code: </b><% form.bill_payment_request.swift_code || '____' %>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">IBAN
                                            Number: </b><% form.bill_payment_request.iban_number || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Địa
                                            chỉ: </b><% form.bill_payment_request.bank_address || '____' %>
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
                                            <option ng-repeat="t in form.bill_payment_request.mid_banks track by $index"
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
                                        <b class="form-label">Số tài
                                            khoản: </b><% form.bill_payment_request.mid_account_number || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tài
                                            khoản: </b><% form.bill_payment_request.mid_account_name || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tên ngân
                                            hàng: </b><% form.bill_payment_request.mid_bank_name || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Swift
                                            Code: </b><% form.bill_payment_request.mid_swift_code || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">IBAN
                                            Number: </b><% form.bill_payment_request.mid_iban_number || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Địa
                                            chỉ: </b><% form.bill_payment_request.mid_bank_address || '____' %>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" ng-if="form.bill_payment_request.type_supplier_transfer_inland || form.bill_payment_request.type_customer_transfer || form.bill_payment_request.type_employee_has_contract_transfer">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Số tài
                                            khoản: </b><% form.bill_payment_request.account_number || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tên tài
                                            khoản: </b><% form.bill_payment_request.account_name || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Tên ngân
                                            hàng: </b><% form.bill_payment_request.bank_name || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Chi
                                            nhánh: </b><% form.bill_payment_request.bank_branch || '____' %>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <b class="form-label">Thành
                                            phố: </b><% form.bill_payment_request.bank_province_name || '____' %>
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
                                <input class="form-control" ng-model="form.code" disabled/>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Tài khoản có</label>
                                <select class="form-control select2" id="account_has" ng-model="form.account_has" ng-disabled="form.type_payment_employee">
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
                                <input class="form-control" ng-model="form.receiver"/>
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
                                        <select class="form-control" ng-model="form.type_money_id" ng-disabled="form.type_payment_employee"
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
                                <input type="text" class="form-control" disabled ng-model="form.created_by_name"/>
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
                                <input type="text" class="form-control" ng-model="form.reason"/>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.reason[0] %></strong>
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
                                        <th rowspan="2">Số tài khoản nợ <span class="text-danger">(*)</span></th>
                                        <th rowspan="2">Tên tài khoản</th>
                                        <th rowspan="2" ng-if="form.bill_payment_request.type_delivery">Phiếu hạch toán</th>
                                        <th rowspan="2" ng-if="form.bill_payment_request.type_customer_cash">Khách hàng</th>
                                        <th rowspan="2" ng-if="form.bill_payment_request.type_employee_cash">Nhân viên</th>
                                        <th rowspan="2" ng-if="form.bill_payment_request.type_supplier_cash">Nhà cung cấp</th>
                                        <th rowspan="2" class="td-width-200" ng-if="form.bill_payment_request.type == 3">
                                            Vụ việc
                                        </th>
                                        <th rowspan="2"
                                            ng-if="form.bill_payment_request.type_supplier_has_contract || form.bill_payment_request.type_customer_has_contract || form.bill_payment_request.type_employee_has_contract">
                                            <span ng-if="form.bill_payment_request.type_supplier_has_contract">Số hợp đồng nhập mua</span>
                                            <span ng-if="form.bill_payment_request.type_customer_has_contract || form.bill_payment_request.type_employee_has_contract">Số đơn hàng/Hợp đồng</span>
                                        </th>
                                        <th colspan="<% form.bill_payment_request.is_foreign ? '2' : '' %>">Số tiền đề nghị chi</th>
                                        <th colspan="<% form.bill_payment_request.is_foreign ? '2' : '' %>">Số tiền</th>
                                        <th rowspan="2">Ghi chú</th>
                                    </tr>
                                    <tr>
                                        <th ng-if="form.bill_payment_request.is_foreign">
                                            <% form.bill_payment_request.type_money_name %>
                                        </th>
                                        <th>VND</th>

                                        <th ng-if="form.bill_payment_request.is_foreign">
                                            <% form.bill_payment_request.type_money_name %>
                                        </th>
                                        <th>VND</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details" >
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle">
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
                                        <td class="v-align-middle"><% detail.account_name %></td>
                                        <td class="text-left v-align-middle"
                                            ng-if="form.bill_payment_request.type_delivery">
                                            <% detail.other_delivery_trip_accounting_code ||  detail.delivery_trip_accounting_code %>
                                        </td>
                                        <td class="text-left v-align-middle"
                                            ng-if="form.bill_payment_request.type_customer_cash">
                                            <% detail.customer_code %> - <% detail.customer_name %>
                                        </td>
                                        <td class="text-left v-align-middle"
                                            ng-if="form.bill_payment_request.type_supplier_cash">
                                            <% detail.supplier_code %> - <% detail.supplier_name %>
                                        </td>
                                        <td class="text-left v-align-middle"
                                            ng-if="form.bill_payment_request.type_employee_cash">
                                            <% detail.employee_code %> - <% detail.employee_name %>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type == 3">
                                            <select class="form-control" ng-model="detail.work_id" disabled>
                                                <option value="">Chọn vụ việc</option>
                                                <option ng-repeat="w in work_for_customers" value="<% w.id %>" ng-selected="detail.work_id == w.id"><% w.name %></option>
                                            </select>
                                        </td>
                                        <td class="text-left v-align-middle"
                                            ng-if="form.bill_payment_request.type_supplier_has_contract || form.bill_payment_request.type_customer_has_contract || form.bill_payment_request.type_employee_has_contract">
                                            <span><% detail.contract_code %></span>
                                            <div class="border-checkbox-section"
                                                 ng-if=" (form.bill_payment_request.type == 2 || form.bill_payment_request.type == 3) && detail.contract_type == 3">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox"
                                                           id="detail<% $index %>" ng-model="detail.is_payment_begin"
                                                           disabled/>
                                                    <label class="border-checkbox-label m-0" for="detail<% $index %>">Chi
                                                        đầu kỳ</label>
                                                </div>
                                            </div>
                                            <table class="table table-bordered no-more-tables table-head-border"
                                                   ng-if="(form.bill_payment_request.type == 2 || form.bill_payment_request.type == 3) && detail.contract_type == 3 && !detail.is_payment_begin">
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
                                                            <% bill.product_export_request_code %>
                                                        </div>
                                                    </td>
                                                    <td class="text-right v-align-middle"><% bill.can_payment_money%>
                                                    </td>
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
                                        <td class="text-right v-align-middle"><% detail.payment_money_request %></td>
                                        <td class="text-right v-align-middle"
                                            ng-if="form.bill_payment_request.is_foreign">
                                            <% detail.payment_money_request_exchange %>
                                        </td>


                                        <td class="text-right v-align-middle">
                                            <input class="form-control only-number text-right" type="text" ng-model="detail.payment_money_approve">
                                        </td>
                                        <td class="text-right v-align-middle"
                                            ng-if="form.bill_payment_request.is_foreign">
                                            <% detail.payment_money_approve_exchange %>
                                        </td>

                                        <td class="v-align-middle">
                                            <input class="form-control" ng-model="detail.note"/>
                                        </td>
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
                                <a class="nav-link active" data-toggle="tab" href="#chi_tiet"
                                   role="tab" aria-expanded="true">Chi tiết</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#chi_tiet_vu_viec" role="tab"
                                   aria-expanded="false">
                                    Chi tiết vụ việc
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0 active" id="chi_tiet" ng-if="form.details.length > 0" >
                                @include('income_expenditure.bill_payments.table_payment_employee', ['data' => 'details'])
                            </div>
                            <div class="tab-pane p-0 " id="chi_tiet_vu_viec" ng-if="form.details.length > 0" >
                                @include('income_expenditure.bill_payments.table_payment_employee_detail', ['data' => 'details'])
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
