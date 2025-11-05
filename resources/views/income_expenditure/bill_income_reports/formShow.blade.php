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
                            <input class="form-control" ng-value="form.code" disabled />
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
                        <div class="form-group custom-group">
                            <label class="">Tài khoản nợ</label>
                            <select class="form-control" ng-model="form.account_dept" disabled>
                                <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == form.account_dept">
                                    <% t.name %>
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
                            <label class="form-label">Ngày hạch toán</label>
                            <input class="form-control date" ng-model="form.date_accounting"  disabled/>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Người đề nghị</label>
                            <input class="form-control" disabled ng-value="form.created_by_name" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng ban</label>
                            <input class="form-control" disabled ng-value="form.department_name" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải</label>
                            <input class="form-control" disabled ng-model="form.note" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group" >
                            <label class="form-label">Ngân hàng</label>
                            <select class="form-control" ng-model="form.bank_id" disabled>
                                <option ng-repeat="t in banks track by $index" ng-value="t.bank_id" ng-selected="t.bank_id == form.bank_id">
                                    <% t.bank_name %>
                                </option>
                            </select>

                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group" >
                            <label class="form-label">Tài khoản</label>
                            <select class="form-control" ng-model="form.account_number" disabled>
                                <option ng-repeat="t in form.company_accounts track by $index" value="<% t.account_number %>" ng-selected="t.account_number == form.account_number">
                                    <% t.account_number %> - <% t.currency.name %> - <% t.account_name %>
                                </option>
                            </select>

                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group" >
                            <b class="form-label">Chi nhánh: </b><% form.bank_branch || '____' %>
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
                            <div class="table-responsive basic-table">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" style="width: 60px">STT</th>
                                        <th rowspan="2">Số tài khoản có</th>
                                        <th rowspan="2">Tên tài khoản</th>
                                        <th rowspan="2" ng-if="form.type_customer || form.type_other">Khách hàng</th>
                                        <th rowspan="2" ng-if="form.type_customer || form.type_other">Tên khách hàng</th>
                                        <th rowspan="2" ng-if="form.type_supplier">Nhà cung cấp</th>
                                        <th rowspan="2" ng-if="form.type_supplier">Tên nhà cung cấp</th>
                                        <th rowspan="2" ng-if="form.type_customer">Số đơn hàng/Hợp đồng</th>
                                        <th rowspan="2" ng-if="form.type_customer">Phiếu yc xuất hàng</th>
                                        <th rowspan="2" ng-if="form.type_supplier">Phiếu xuất hàng</th>
                                        <th rowspan="2" ng-if="form.type_customer || form.type_supplier">NVKD</th>
                                        <th rowspan="2">Diễn giải</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">Số tiền</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">Số tiền đã DCCN</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">Số tiền chưa DCCN</th>
                                        <th rowspan="2" ng-if="form.type_customer && form.status == 2">
                                            <div class="border-checkbox-section" title="Cần xuất">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                                    <label class="border-checkbox-label m-0" for="checkAll"></label>
                                                </div>
                                            </div>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th ng-if="form.is_foreign"><% form.type_money_name %></th>
                                        <th>VND</th>
                                        <th ng-if="form.is_foreign"><% form.type_money_name %></th>
                                        <th>VND</th>
                                        <th ng-if="form.is_foreign"><% form.type_money_name %></th>
                                        <th>VND</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="text-left v-align-middle">
                                            <select class="form-control" ng-select2 ng-model="detail.account_has" disabled>
                                                <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == detail.account_has">
                                                    <% t.identify_number %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="text-left v-align-middle"><% detail.account_name %></td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer || form.type_other"><% detail.customer_code %></td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer || form.type_other"><% detail.customer_name %></td>
                                        <td class="text-left v-align-middle" ng-if="form.type_supplier"><% detail.supplier_code %></td>
                                        <td class="text-left v-align-middle" ng-if="form.type_supplier"><% detail.supplier_name %></td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer || form.type_supplier">
                                            <% detail.object_code %>
                                            <div class="border-checkbox-section mt-1" ng-if="form.type_customer && detail.is_rule_contract">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="is_begin<% $index %>" ng-model="detail.is_begin" disabled>
                                                    <label class="border-checkbox-label m-0" for="is_begin<% $index %>">Số dư đầu kì</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer"><% detail.export_requestable_code %></td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer || form.type_supplier"><% detail.contract_created_by %></td>
                                        <td class="text-left v-align-middle"><% detail.note %></td>
                                        <td class="text-right v-align-middle" style="width: 200px;"><% detail.money %></td>
                                        <td class="text-right v-align-middle" style="width: 200px;" ng-if="form.is_foreign">
                                            <% detail.money_exchange %>
                                        </td>
                                        <td class="text-right v-align-middle" style="width: 200px;"><% detail.money_adjusted %></td>
                                        <td class="text-right v-align-middle" style="width: 200px;" ng-if="form.is_foreign">
                                            <% detail.money_adjusted_exchange %>
                                        </td>
                                        <td class="text-right v-align-middle" style="width: 200px;"><% detail.money_remain | number %></td>
                                        <td class="text-right v-align-middle" style="width: 200px;" ng-if="form.is_foreign">
                                            <% detail.money_remain_exchange | number %>
                                        </td>
                                        <td class="text-center v-align-middle" ng-if="form.type_customer && form.status == 2">
                                            <div class="border-checkbox-section" ng-if="detail.allow_checked">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.need_adjust_dept">
                                                    <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                        <td ng-if="form.type_customer || form.type_supplier || form.type_other"></td>
                                        <td ng-if="form.type_customer || form.type_supplier || form.type_other"></td>
                                        <td ng-if="form.type_customer || form.type_supplier"></td>
                                        <td ng-if="form.type_customer || form.type_supplier"></td>
                                        <td class="text-right v-align-middle"><b><% form.total_money %></b></td>
                                        <td ng-if="form.is_foreign" class="text-right v-align-middle"><b><% form.total_money_exchange %></b></td>
                                        <td class="text-right v-align-middle"><b><% form.total_money_adjusted %></b></td>
                                        <td ng-if="form.is_foreign" class="text-right v-align-middle"><b><% form.total_money_adjusted_exchange %></b></td>
                                        <td class="text-right v-align-middle"><b><% form.total_money_remain %></b></td>
                                        <td ng-if="form.is_foreign" class="text-right v-align-middle"><b><% form.total_money_remain_exchange %></b></td>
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
