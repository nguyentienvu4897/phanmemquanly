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
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Số phiếu đề nghị</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Số phiếu đề nghị..."
                                       ng-model="form.bill_income_request.code" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Mã phiếu</label>
                            <input class="form-control" ng-model="form.code" disabled />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Tài khoản nợ</label>
                            <select class="form-control" ng-model="form.account_dept" disabled>
                                <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == form.account_dept">
                                    <% t.name %>
                                </option>
                            </select>
                        </div>
                    </div>


                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Loại thu</label>
                            <select class="form-control" ng-model="form.bill_income_request.type" disabled>
                                <option ng-repeat="l in types track by $index" ng-value="l.id" ng-selected="l.id == form.bill_income_request.type">
                                    <% l.name %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Người nộp</label>
                            <input class="form-control" ng-model="form.payer" disabled/>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group" >
                                    <label class="form-label">Loại tiền</label>
                                    <select class="form-control" ng-model="form.bill_income_request.type_money_id" disabled>
                                        <option ng-repeat="t in type_moneys track by $index" ng-value="t.id" ng-selected="t.id == form.bill_income_request.type_money_id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group" >
                                    <label class="form-label">Tỷ giá</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Tỷ giá" disabled
                                               ng-model="form.exchange_rate">
                                        <span class="input-group-btn">
                                        <button class="btn btn-primary" type="button">VND</button>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Người đề nghị</label>
                            <input class="form-control" disabled ng-model="form.bill_income_request.employee_create.info.fullname" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Người tạo</label>
                            <input class="form-control" disabled ng-model="form.employee_create.info.fullname" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng ban</label>
                            <input class="form-control" disabled ng-model="form.bill_income_request.employee_create.info.department.name" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Lý do thu</label>
                            <textarea class="form-control" ng-model="form.bill_income_request.reason" disabled></textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <textarea class="form-control" ng-model="form.note"></textarea>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12" >
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
                @if(auth()->user()->can('Thủ quỹ duyệt phiếu thu') && $data->status == \App\Model\IncomeExpenditure\BillIncome::STATUS_AWAITING_APPROVE)
                <div class="row p-b-10">
                    <div class="col-md-2 p-t-5">
                        <div class="input-group mb-0">
                            <input type="text" class="form-control text-right" ng-model="form.allocation_money" placeholder="Số tiền phân bổ" >
                            <span class="input-group-btn mt-0">
                                <button class="btn btn-primary" type="button"><% form.bill_income_request.type_money_name %></button>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-radio mt-2">
                            <button type="button" class="btn btn-white btn-sm btn-small" ng-click="form.allocated()">
                                <i class="fa fa-list"></i> Phân bổ
                            </button>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" style="width: 60px">STT</th>
                                        <th rowspan="2">Số tài khoản có</th>
                                        <th rowspan="2">Tài khoản có</th>
                                        <th rowspan="2" ng-if="form.bill_income_request.type_customer">Khách hàng</th>
                                        <th rowspan="2" ng-if="form.bill_income_request.type_supplier">Nhà cung cấp</th>
                                        <th rowspan="2" ng-if="form.bill_income_request.type_employee">Nhân viên</th>
                                        <th rowspan="2" ng-if="form.bill_income_request.type != 3"><% form.bill_income_request.type == 1 ? 'Số đơn hàng/Hợp đồng' : 'Hợp đồng mua' %></th>
                                        <th colspan="<% form.bill_income_request.type_money_id != 1 ? '2' : '' %>">Số tiền đề nghị thu</th>
                                        <th colspan="<% form.bill_income_request.type_money_id != 1 ? '2' : '' %>">Số tiền duyệt thu</th>
                                        <th colspan="<% form.bill_income_request.type_money_id != 1 ? '2' : '' %>">Số tiền thực nhận</th>
                                        <th rowspan="2">Ghi chú</th>
                                    </tr>
                                    <tr>
                                        <th ng-if="form.bill_income_request.is_foreign"><% form.bill_income_request.type_money_name %></th>
                                        <th>VND</th>
                                        <th ng-if="form.bill_income_request.is_foreign"><% form.bill_income_request.type_money_name %></th>
                                        <th>VND</th>
                                        <th ng-if="form.bill_income_request.is_foreign"><% form.bill_income_request.type_money_name %></th>
                                        <th>VND</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-select2 ng-model="detail.account_has" disabled>
                                                <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == detail.account_has">
                                                    <% t.identify_number %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle"><% detail.account_name %></td>
                                        <td class="text-left v-align-middle" ng-if="form.bill_income_request.type_customer">
                                            <% detail.customer.code %> - <% detail.customer.fullname %>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.bill_income_request.type_supplier">
                                            <% detail.supplier.code %> - <% detail.supplier.fullname %>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.bill_income_request.type_employee">
                                            <% detail.employee.info.code %> - <% detail.employee.info.fullname %>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.bill_income_request.type != 3">
                                            <div class="d-flex mb-1">
                                                <div class="border-checkbox-section" ng-if="detail.contract_type == 3 && detail.is_income_begin">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.is_income_begin" disabled />
                                                        <label class="border-checkbox-label m-0" for="detail<% $index %>">Thu dư nợ đầu kỳ</label>
                                                    </div>
                                                </div>
                                                <input type="text" class="form-control" ng-model="detail.object_code" disabled />
                                            </div>
                                            <table class="table table-bordered" ng-if="detail.contract_type == 3 && !detail.is_income_begin">
                                                <thead>
                                                <tr>
                                                    <th>Số phiếu</th>
                                                    <th>Giá trị</th>
                                                    <th>Đã thu</th>
                                                    <th>Số tiền thu
                                                        @if(auth()->user()->can('Thủ quỹ duyệt phiếu thu') && $data->status == \App\Model\IncomeExpenditure\BillIncome::STATUS_AWAITING_APPROVE)
                                                        <button ng-click="detail.handAllocatedReal()" class="ml-2 btn btn-default btn-small" title="Phân bổ">
                                                            <i class="fa fa-list"></i>
                                                        </button>
                                                        @endif
                                                    </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="bill in detail.product_export_requests">
                                                    <td><% bill.objectable_code %></td>
                                                    <td><% bill.sum_amount_allocated_after_vat %></td>
                                                    <td class="text-right"><% bill.total_income_money %></td>
                                                    <td class="text-right">
                                                        @if(auth()->user()->can('Thủ quỹ duyệt phiếu thu') && $data->status == \App\Model\IncomeExpenditure\BillIncome::STATUS_AWAITING_APPROVE)
                                                        <input type="text" class="form-control text-right" ng-model="bill.allocated_value" ng-disabled="bill.parent._income_money_approve == 0" />
                                                        @else
                                                            <span class="text-right"><% bill.allocated_value %></span>
                                                        @endif
                                                        <span class="d-block text-primary" ng-if="form.type_money_id && form.type_money_id != 1">
                                                            <% bill.allocated_value_exchange %> VND
                                                        </span>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td class="text-right v-align-middle"><% detail.income_money_request %></td>
                                        <td ng-if="form.bill_income_request.is_foreign" class="text-right v-align-middle">
                                            <% detail.income_money_request_exchange %>
                                        </td>
                                        <td class="text-right v-align-middle" ><% detail.income_money_approve %></td>
                                        <td ng-if="form.bill_income_request.is_foreign" class="text-right v-align-middle" >
                                            <% detail.income_money_approve_exchange %>
                                        </td>

                                        <td class="text-right v-align-middle">
                                            @if(auth()->user()->can('Thủ quỹ duyệt phiếu thu') && $data->status == \App\Model\IncomeExpenditure\BillIncome::STATUS_AWAITING_APPROVE)
                                            <input type="text" class="form-control text-right"
                                                   ng-model="detail.income_money_real" />
                                            @else
                                            <span><% detail.income_money_real %></span>
                                            @endif
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.income_money_real'][0]  %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle" ng-if="form.bill_income_request.is_foreign">
                                            <% detail.income_money_real_exchange %>
                                        </td>
                                        <td class="text-left v-align-middle"><% detail.note %></td>

                                    </tr>
                                    <tr ng-if="form.bill_income_request.type != 3">
                                        <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-right v-align-middle"><b><% form.total_income_money_request %></b></td>
                                        <td ng-if="form.bill_income_request.is_foreign" class="text-right v-align-middle"><b><% form.total_income_money_request_exchange %></b></td>
                                        <td class="text-right v-align-middle"><b><% form.total_income_money_approve %></b></td>
                                        <td ng-if="form.bill_income_request.is_foreign" class="text-right v-align-middle"><b><% form.total_income_money_approve_exchange %></b></td>
                                        <td class="text-right v-align-middle"><b><% form.total_income_money_real %></b></td>
                                        <td ng-if="form.bill_income_request.is_foreign" class="text-right v-align-middle"><b><% form.total_income_money_real_exchange %></b></td>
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
