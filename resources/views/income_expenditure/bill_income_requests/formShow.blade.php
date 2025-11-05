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
                            <label>Mã phiếu</label>
                            <input type="text" class="form-control" ng-value="form.code" disabled />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Loại thu</label>
                            <select class="form-control" ng-model="form.type" disabled>
                                <option ng-repeat="l in types track by $index" ng-value="l.id" ng-selected="l.id == form.type">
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
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Người tạo</label>
                            <input type="text" class="form-control" disabled ng-value="form.created_by_name" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng ban</label>
                            <input type="text" class="form-control" disabled ng-value="form.department_name" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Lý do thu</label>
                            <input type="text" class="form-control" ng-model="form.reason" disabled />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày lập</label>
                            <input class="form-control" ng-value="form.created_time" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú duyệt</label>
                            <input type="text" class="form-control" ng-model="form.note"
                            @if (!(auth()->user()->can('Kế toán thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillIncome::STATUS_AWAITING_APPROVE)) disabled @endif
                            />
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
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Chi tiết</h4>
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
                                        <th rowspan="2" ng-if="form.type != 3"><% form.type == 1 ? 'Khách hàng' : 'Nhà cung cấp' %></th>
                                        <th rowspan="2" ng-if="form.type == 3">
                                            <select class="form-control text-center" ng-model="form.type_object" disabled>
                                                <option ng-value="1" ng-selected="form.type_object == 1">Khách hàng</option>
                                                <option ng-value="2" ng-selected="form.type_object == 2">Nhân viên</option>
                                            </select>
                                        </th>
                                        <th rowspan="2" ng-if="form.type != 3"><% form.type == 1 ? 'Số đơn hàng/Hợp đồng' : 'Hợp đồng mua' %></th>
                                        <th rowspan="2" ng-if="form.type != 3">Số tiền còn nợ</th>
                                        <th colspan="<% form.type_money_id && form.type_money_id != 1 ? '2' : '' %>">Số tiền đề nghị thu</th>
                                        <th colspan="<% form.type_money_id && form.type_money_id != 1 ? '2' : '' %>">Số tiền thực thu</th>
                                        <th rowspan="2">Ghi chú</th>
                                    </tr>
                                    <tr>
                                        <th ng-if="form.type_money_id && form.type_money_id != 1"><% form.type_money_name %></th>
                                        <th>VND</th>
                                        <th ng-if="form.type_money_id && form.type_money_id != 1"><% form.type_money_name %></th>
                                        <th>VND</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer">
                                            <% detail.customer_code %> - <% detail.customer_name %>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_supplier">
                                            <% detail.supplier_name %>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_employee">
                                            <% detail.employee_name %>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type != 3">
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
                                                        <th>Số tiền thu</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr ng-repeat="bill in detail.product_export_requests">
                                                        <td><% bill.objectable_code %></td>
                                                        <td class="text-right"><% bill.sum_amount_allocated_after_vat %></td>
                                                        <td class="text-right"><% bill.total_income_money %></td>
                                                        <td class="text-right">
                                                            <% bill.allocated_value %>
                                                            <span class="d-block text-primary" ng-if="form.type_money_id && form.type_money_id != 1">
                                                                <% bill.allocated_value_exchange %> VND
                                                            </span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td class="text-right v-align-middle" ng-if="form.type != 3"><% detail.dept_after_income_money %></td>
                                        <td class="text-right v-align-middle"><% detail.income_money_request %></td>
                                        <td class="text-right v-align-middle" ng-if="form.type_money_id && form.type_money_id !== 1">
                                            <% detail.income_money_request_exchange %>
                                        </td>
                                        <td class="text-right v-align-middle"><% detail.income_money_real %></td>
                                        <td class="text-right v-align-middle" ng-if="form.type_money_id && form.type_money_id !== 1"><% detail.income_money_real_exchange %></td>
                                        <td class="text-left v-align-middle"><% detail.note %></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td class="text-center"><b>Tổng cộng</b></td>
                                        <td ng-if="form.type != 3"></td>
                                        <td class="text-right v-align-middle" ng-if="form.type != 3"><b><% form.total_dept_after_income_money %></b></td>
                                        <td class="text-right v-align-middle"><b><% form.total_income_money_request %></b></td>
                                        <td ng-if="form.type_money_id && form.type_money_id != 1" class="text-right v-align-middle"><b><% form.total_income_money_request_exchange %></b></td>
                                        <td class="text-right v-align-middle"><b><% form.total_income_money_real %></b></td>
                                        <td ng-if="form.type_money_id && form.type_money_id != 1" class="text-right v-align-middle"><b><% form.total_income_money_real_exchange %></b></td>
                                    </tr>
                                    </tbody>
                                </table>
                                                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
