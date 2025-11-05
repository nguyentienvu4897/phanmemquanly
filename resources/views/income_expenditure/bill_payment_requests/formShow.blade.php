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
    background: -webkit-linear-gradient(top,#e4e4e4 0,#e4e4e4 47%,#e4e4e4 100%)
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
                            <label>Mã phiếu</label>
                            <input class="form-control" ng-value="form.code" disabled />
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Loại chi</label>
                            <select class="form-control" ng-model="form.type" disabled>
                                <option ng-repeat="l in type_alls track by $index" ng-value="l.id" ng-selected="l.id == form.type">
                                    <% l.name %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group" >
                                    <label class="form-label">Loại tiền</label>
                                    <select class="form-control" ng-model="form.type_money_id" disabled>
                                        <option ng-repeat="t in type_moneys track by $index" ng-value="t.id" ng-selected="t.id == form.type_money_id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group" >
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
                            <label>Hình thức thanh toán</label>
                            <select class="form-control" ng-model="form.type_payment" disabled>
                                <option ng-repeat="l in type_payments track by $index" ng-value="l.id" ng-selected="l.id == form.type_payment">
                                    <% l.name %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type_delivery && form.type_payment">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Đến ngày</label>
                            <input class="form-control date" ng-model="form.to_date" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Người tạo</label>
                            <input type="text" class="form-control" disabled ng-value="form.created_by_name" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng ban</label>
                            <input type="text" class="form-control" disabled ng-value="form.department_name" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Lý do chi</label>
                            <input type="text" class="form-control" ng-model="form.reason" disabled />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú duyệt TP</label>
                            <input type="text" class="form-control" ng-model="form.note"
                              @if (!(auth()->user()->can('Trưởng phòng duyệt đề nghị thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE)) disabled @endif
                            />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú duyệt KT công nợ</label>
                            <input type="text" class="form-control" ng-model="form.note_accountant_dept"
                            @if (!(auth()->user()->can('Kế toán công nợ duyệt đề nghị thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE)) disabled @endif
                            />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note_accountant_dept[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú duyệt KT trưởng</label>
                            <input type="text" class="form-control" ng-model="form.note_chief_accountant"
                            @if (!(auth()->user()->can('Kế toán trưởng duyệt đề nghi thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE)) disabled @endif
                            />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note_chief_accountant[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú duyệt BGĐ</label>
                            <input type="text" class="form-control" ng-model="form.note_board_of_manager"
                             @if (!(auth()->user()->can('Ban giám đốc duyệt đề nghi thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE)) disabled @endif
                            />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note_board_of_manager[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày lập</label>
                            <input class="form-control" ng-value="form.created_time" disabled>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type == 10">
                        <div class="form-group custom-group">
                            <label class="form-label">Loại đối tượng</label>
                            <select class="form-control" ng-model="form.type_object" disabled>
                                <option value="">Chọn loại đối tượng</option>
                                <option ng-value="1" ng-selected="form.type_object == 1">Khách hàng</option>
                                <option ng-value="2" ng-selected="form.type_object == 2">Nhân viên</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type_customer_transfer">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                      value="<% form.customer_code %> - <% form.customer_name %>" disabled>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type_employee_transfer">
                        <div class="form-group custom-group">
                            <label class="form-label">Nhân viên</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Nhân viên..."
                                       value="<% form.employee_code %> - <% form.employee_name %>" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type_supplier_transfer || form.type_delivery">
                        <div class="form-group custom-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Nhà cung cấp..."
                                       value="<% form.supplier_code %> - <% form.supplier_name %>" disabled>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type_supplier_transfer_foreign">
                        <div class="form-group custom-group">
                            <label class="form-label">Phí</label>
                            <select class="form-control" ng-model="form.cost" disabled>
                                <option value="" ng-repeat="t in costs track by $index" ng-value="t.id" ng-selected="t.id == form.cost">
                                    <% t.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label">Kiểu hợp đồng</label>
                            <select class="form-control" ng-model="form.has_contract" disabled>
                                <option ng-value="1" ng-selected="form.has_contract == 1">Có hợp đồng</option>
                                <option ng-value="0" ng-selected="form.has_contract == 0">Không có hợp đồng</option>
                            </select>
                        </div>
                    </div>

                </div>
                <div class="row" ng-if="form.type_supplier_transfer_foreign">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ngân hàng</label>
                                    <select class="form-control" ng-model="form.bank_id" disabled>
                                        <option ng-repeat="t in form.banks track by $index" value="<% t.id %>"
                                                ng-selected="t.id == form.bank_id">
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
                                    <b class="form-label">Số tài khoản: </b><% form.account_number || '____'  %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.account_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tài khoản: </b><% form.account_name || '____'  %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.account_name[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tên ngân hàng: </b><% form.bank_name || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.bank_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Swift Code: </b><% form.swift_code || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.swift_code[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">IBAN Number: </b><% form.iban_number || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.iban_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Địa chỉ: </b><% form.bank_address || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.bank_address[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ngân hàng trung gian</label>
                                    <select class="form-control" ng-model="form.mid_bank_id" disabled>
                                        <option ng-repeat="t in form.mid_banks track by $index" value="<% t.id %>"
                                                ng-selected="t.id == form.mid_bank_id">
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
                                    <b class="form-label">Số tài khoản: </b><% form.mid_account_number || '____'  %>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tài khoản: </b><% form.mid_account_name || '____'  %>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tên ngân hàng: </b><% form.mid_bank_name || '____' %>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Swift Code: </b><% form.mid_swift_code || '____' %>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">IBAN Number: </b><% form.mid_iban_number || '____' %>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Địa chỉ: </b><% form.mid_bank_address || '____' %>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.type_supplier_transfer_inland || form.type_customer_transfer || form.type_employee_transfer || form.type_employee_has_contract_transfer || form.type_delivery_transfer">
                    <div class="col-md-12" >
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Số tài khoản: </b><% form.account_number || '____'  %>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tên tài khoản: </b><% form.account_name || '____' %>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tên ngân hàng: </b><% form.bank_name || '____' %>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Chi nhánh: </b><% form.bank_branch || '____' %>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Thành phố: </b><% form.bank_province_name || '____' %>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label>File đính kèm: </label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents track by $index">
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12" >
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block" ng-if="form.type_payment && form.type">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive basic-table">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" style="width: 60px">STT</th>

                                        <th rowspan="2" ng-if="form.type_delivery">Số chuyến xe</th>
                                        <th rowspan="2" ng-if="form.type_delivery">Hạch toán</th>

                                        <th rowspan="2" ng-if="form.type_customer_cash">Khách hàng</th>
                                        <th rowspan="2" ng-if="form.type_employee_cash">Nhân viên</th>
                                        <th rowspan="2" ng-if="form.type_supplier_cash">Nhà cung cấp</th>
                                        <th rowspan="2" ng-if="form.type == 3">
                                            Vụ việc
                                        </th>
                                        <th rowspan="2" ng-if="form.type_supplier_has_contract || form.type_customer_has_contract || form.type_employee_has_contract">
                                            <span ng-if="form.type_supplier_has_contract">Số hợp đồng nhập mua</span>
                                            <span ng-if="form.type_customer_has_contract || form.type_employee_has_contract">Số đơn hàng/Hợp đồng</span>
                                        </th>

                                        <th rowspan="2" ng-if="form.type_has_debt">
                                            <span ng-if="form.type == 1">Số tiền còn nợ</span>
                                            <span ng-if="form.type == 2">Công nợ còn lại</span>
                                            <span ng-if="form.type == 3">Số dư còn nợ</span>
                                            <span ng-if="form.type == 6 || form.type == 12">Số tiền còn lại</span>
                                        </th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">Số tiền đề nghị chi</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">TP duyệt</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">KT công nợ duyệt</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">KT trưởng/BGD</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">Số tiền chi</th>
                                        <th rowspan="2">Ghi chú</th>

                                    </tr>
                                    <tr>
                                        <th ng-if="form.is_foreign">
                                            <% form.type_money_name %>
                                        </th>
                                        <th>VND</th>
                                        <th ng-if="form.is_foreign">
                                            <% form.type_money_name %>
                                        </th>
                                        <th>VND</th>
                                        <th ng-if="form.is_foreign">
                                            <% form.type_money_name %>
                                        </th>
                                        <th>VND</th>
                                        <th ng-if="form.is_foreign">
                                            <% form.type_money_name %>
                                        </th>
                                        <th>VND</th>
                                        <th ng-if="form.is_foreign">
                                            <% form.type_money_name %>
                                        </th>
                                        <th>VND</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="text-left v-align-middle td-width-300" ng-if="form.type_customer_cash">
                                            <% detail.customer_code %> - <% detail.customer_name %>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_supplier_cash">
                                            <% detail.supplier_code %> - <% detail.supplier_name %>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_employee_cash">
                                            <% detail.employee_code %> - <% detail.employee_name %>
                                        </td>

                                        <td class="text-left v-align-middle td-width-200" ng-if="form.type == 3">
                                            <select class="form-control" ng-model="detail.work_id" ng-disabled="form.disabled_work">
                                                <option value="">Chọn vụ việc</option>
                                                <option ng-repeat="w in works" value="<% w.id %>" ng-selected="detail.work_id == w.id"><% w.name %></option>
                                            </select>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_supplier_has_contract || form.type_customer_has_contract || form.type_employee_has_contract">
                                            <span ng-bind-html="trustAsHtml(detail.link_contract)"></span>

                                            <div class="border-checkbox-section" ng-if="(form.type == 2 || form.type == 3) && detail.contract_type == 3">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.is_payment_begin" disabled />
                                                    <label class="border-checkbox-label m-0" for="detail<% $index %>">Chi đầu kỳ</label>
                                                </div>
                                            </div>

                                            <table class="table table-bordered no-more-tables table-head-border" ng-if="(form.type == 2 || form.type == 3) && detail.contract_type == 3 && !detail.is_payment_begin">
                                                <thead>
                                                <tr>
                                                    <th>Số phiếu</th>
                                                    <th>Công nợ còn lại</th>
                                                    <th>Số tiền</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="bill in detail.product_export_requests">
                                                    <td class="text-left v-align-middle" style="width: 200px">
                                                        <div class="input-group mb-0"><% bill.product_export_request_code %></div>
                                                    </td>
                                                    <td class="text-right v-align-middle"><% bill.can_payment_money %></td>
                                                    <td class="v-align-middle text-right">
                                                        @if (((auth()->user()->can('Trưởng phòng duyệt đề nghị thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE))
                                                            || (auth()->user()->can('Kế toán công nợ duyệt đề nghị thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE)
                                                            || (auth()->user()->can('Kế toán trưởng duyệt đề nghi thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE)
                                                            || (auth()->user()->can('Ban giám đốc duyệt đề nghi thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE)
                                                        )
                                                        <input type="text" class="form-control text-right" ng-model="bill.allocated_value" />
                                                        @else
                                                        <span><% bill.allocated_value %></span>
                                                        @endif
                                                        <span class="d-block text-primary text-right" ng-if="form.is_foreign">
                                                            <% bill.allocated_value_exchange %> VND
                                                        </span>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </td>

                                        <td ng-if="form.type_delivery">
                                            <span ng-bind-html="trustAsHtml(detail.link_delivery_trip)"></span>
                                        </td>

                                        <td ng-if="form.type_delivery" ng-click="showDeliveryTrip(detail)" class="cursor-pointer" title="xem chi tiết hạch toán"><% detail.other_delivery_trip_accounting_code ||  detail.delivery_trip_accounting_code%></td>

                                        <td class="text-right v-align-middle" ng-if="form.type_has_debt"><% detail.payment_money %></td>

                                        <td class="text-right v-align-middle"><% detail.payment_money_request %> </td>
                                        <td class="text-right v-align-middle" ng-if="form.is_foreign">
                                            <% detail.payment_money_request_exchange %>
                                        </td>

                                        {{-- tp duyet --}}
                                        <td class="text-right v-align-middle">
                                            @if (auth()->user()->can('Trưởng phòng duyệt đề nghị thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE)
                                                <input type="text" class="form-control text-right" ng-model="detail.payment_money_manage" />
                                            @else
                                                {{-- @if ($data['status'] != \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE) --}}
                                                    <% detail.payment_money_manage %>
                                                {{-- @else
                                                    0
                                                @endif --}}
                                            @endif
                                        </td>
                                        <td class="text-right v-align-middle" ng-if="form.is_foreign">
                                            {{-- @if ($data['status'] != \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE) --}}
                                                <% detail.payment_money_manage_exchange %>
                                            {{-- @else
                                                0
                                            @endif --}}
                                        </td>

                                        {{-- ke toan cong no duyet--}}
                                        <td class="text-right v-align-middle">
                                            @if (auth()->user()->can('Kế toán công nợ duyệt đề nghị thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE)
                                                <input type="text" class="form-control text-right" ng-model="detail.payment_money_accountant_debt" />
                                            @else
                                                {{-- @if ($data['status'] != \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE) --}}
                                                <% detail.payment_money_accountant_debt %>
                                                {{-- @else
                                                0
                                                @endif --}}
                                            @endif
                                        </td>
                                        <td class="text-right v-align-middle" ng-if="form.is_foreign">
                                            {{-- @if ($data['status'] != \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE) --}}
                                                <% detail.payment_money_accountant_debt_exchange %>
                                            {{-- @else
                                                0
                                            @endif --}}
                                        </td>

                                        {{-- ke toan truong/bgd duyet--}}
                                        <td class="text-right v-align-middle">
                                            @if ((auth()->user()->can('Kế toán trưởng duyệt đề nghi thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE)
                                                || (auth()->user()->can('Ban giám đốc duyệt đề nghi thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE))
                                            <input type="text" class="form-control text-right" ng-model="detail.payment_money_chief_accountant" />
                                            @else
                                                {{-- @if ($data['status'] != \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE
                                                    && $data['status'] != \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE) --}}
                                                <% detail.payment_money_chief_accountant %>
                                                {{-- @else
                                                    0
                                                @endif --}}
                                            @endif
                                        </td>
                                        <td class="text-right v-align-middle" ng-if="form.is_foreign">
                                            {{-- @if ($data['status'] != \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE
                                                    && $data['status'] != \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE) --}}
                                                <% detail.payment_money_chief_accountant_exchange %>
                                            {{-- @else
                                                0
                                            @endif --}}
                                        </td>


                                        <td class="text-right v-align-middle"><% detail.money_approve ? (detail.money_approve | number) : '_' %> </td>
                                        <td class="text-right v-align-middle" ng-if="form.is_foreign">
                                            <% detail.money_approve_exchange ? (detail.money_approve_exchange | number) : '_' %>
                                        </td>

                                        <td class="v-align-middle"><% detail.note %></td>
                                    </tr>
                                    <tr ng-if="form.type && form.type == 12">
                                        <td colspan="3" class="text-bold text-center">Tổng cộng</td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money | number %></td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money_request | number %></td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money_manage | number %></td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money_accountant_debt | number %></td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money_chief_accountant | number %></td>
                                        <td class="text-bold text-right"><% form.total_details.total_money_approve ? (form.total_details.total_money_approve | number) : '_' %></td>
                                        <td></td>
                                    </tr>
                                    <tr ng-if="form.type && (form.type == 1 || form.type == 2 || form.type == 6)">
                                        <td colspan="3" class="text-bold text-center" ng-if="form.type_payment == 1 && (form.type == 1 || form.type == 2)">Tổng cộng</td>
                                        <td colspan="2" class="text-bold text-center" ng-if="form.type == 6 || form.type_payment != 1 && (form.type == 1 || form.type == 2)">Tổng cộng</td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money | number %></td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money_request | number %></td>
                                        <td class="text-bold text-right" ng-if="form.is_foreign"><% form.total_details.total_payment_money_request_exchange | number %></td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money_manage | number %></td>
                                        <td class="text-bold text-right" ng-if="form.is_foreign"><% form.total_details.total_payment_money_manage_exchange | number %></td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money_accountant_debt | number %></td>
                                        <td class="text-bold text-right" ng-if="form.is_foreign"><% form.total_details.total_payment_money_accountant_debt_exchange | number %></td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money_chief_accountant | number %></td>
                                        <td class="text-bold text-right" ng-if="form.is_foreign"><% form.total_details.total_payment_money_chief_accountant_exchange | number %></td>
                                        <td class="text-bold text-right"><% form.total_details.total_money_approve > 0 ? (form.total_details.total_money_approve | number) : '_'%></td>
                                        <td class="text-bold text-right" ng-if="form.is_foreign"><% form.total_details.total_money_approve_exchange > 0 ? (form.total_details.total_money_approve_exchange | number) : '_' %></td>
                                        <td class="text-bold text-right"></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if(\App\Model\IncomeExpenditure\BillPaymentRequest::canCancel($data['status']))
        <div class="card">
            <div class="card-header">
                <h4>Ghi chú không duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.reject_comment">
                    </textarea>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['reject_comment'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
        @else
        <div class="card" ng-if="form.reject_comment">
            <div class="card-header">
                <h4>Ghi chú không duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.reject_comment" disabled>
                    </textarea>
                </div>
            </div>
        </div>
        @endIf
    </div>
</div>
