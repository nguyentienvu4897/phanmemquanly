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
                    <div class="col-md-6" ng-if="form.id">
                        <div class="form-group custom-group">
                            <label>Mã phiếu</label>
                            <input class="form-control" ng-model="form.code" disabled />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="required-label">Loại thu</label>
                            <select class="form-control" ng-model="form.type" ng-change="form.changeType()">
                                <option value="">Chọn loại thu</option>
                                <option ng-repeat="l in types track by $index" ng-value="l.id" ng-selected="l.id == form.type">
                                    <% l.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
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
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group" >
                                    <label class="form-label required-label">Loại tiền</label>
                                    <select class="form-control" ng-model="form.type_money_id">
                                        <option value="">Loại tiền</option>
                                        <option ng-repeat="t in type_moneys track by $index" ng-value="t.id" ng-selected="t.id == form.type_money_id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.type_money_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group" >
                                    <label class="form-label required-label">Tỷ giá</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Tỷ giá"
                                               ng-model="form.exchange_rate" ng-disabled="form.type_money_id == 1">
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
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ngày hạch toán</label>
                            <input class="form-control date" ng-model="form.date_accounting" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.date_accounting[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.id">
                        <div class="form-group custom-group">
                            <label class="form-label">Người đề nghị</label>
                            <input class="form-control" disabled ng-model="form.created_by_name" />
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.id">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng ban</label>
                            <input class="form-control" disabled ng-model="form.department_name" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải</label>
                            <input class="form-control" ng-model="form.note" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group" >
                            <label class="form-label required-label">Ngân hàng</label>
                            <select class="form-control" ng-select2 ng-model="form.bank_id" ng-change="form.changeBank()">
                                <option value="">Chọn ngân hàng</option>
                                <option ng-repeat="t in banks track by $index" value="<% t.bank_id %>" ng-selected="t.bank_id == form.bank_id">
                                    <% t.bank_code %> - <% t.bank_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.bank_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tài khoản</label>
                            <select class="form-control" ng-model="form.account_number" ng-change="form.changeCompanyAccount()">
                                <option value="">Chọn tài khoản</option>
                                <option ng-repeat="t in form.company_accounts track by $index" value="<% t.account_number %>" ng-selected="t.account_number == form.account_number">
                                    <% t.account_number %> - <% t.currency.name %> - <% t.account_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.account_number[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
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
{{--                <div id="product_button" ng-if="form.type">--}}
{{--                    <button type="button" class="btn btn-primary" ng-click="openModalSearchContract()"><i--}}
{{--                            class="fa fa-search"></i> Đơn hàng/Hợp đồng</button>--}}
{{--                </div>--}}
            </div>
            <div class="card-block" ng-if="form.type">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="basic-table">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" style="width: 60px">STT</th>
                                        <th rowspan="2" class="td-width-125">Số tài khoản có <span class="text-danger">*</span></th>
                                        <th rowspan="2" class="td-width-150">Tên tài khoản</th>
                                        <th rowspan="2" class="td-width-200" ng-if="form.type_customer || form.type_other">Khách hàng <span class="text-danger">*</span></th>
                                        <th rowspan="2" class="td-width-100" ng-if="form.type_customer || form.type_other">Tên khách hàng</th>
                                        <th rowspan="2" class="td-width-100" ng-if="form.type_supplier">Nhà cung cấp </th>
                                        <th rowspan="2" class="td-width-100" ng-if="form.type_supplier">Tên nhà cung cấp</th>
                                        <th rowspan="2" class="td-width-200" ng-if="form.type_customer">Số đơn hàng/Hợp đồng</th>
                                        <th rowspan="2" ng-if="form.type_customer">Phiếu yc xuất hàng</th>
                                        <th rowspan="2" ng-if="form.type_supplier">Phiếu xuất hàng</th>
                                        <th rowspan="2" class="td-width-75" ng-if="form.type_customer || form.type_supplier">NVKD</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>" >Số tiền <span class="text-danger">*</span></th>
                                        <th rowspan="2" class="td-width-250">Diễn giải <span class="text-danger">*</span></th>
                                        <th rowspan="2"><span class="text-danger" style="cursor: pointer;" ng-click="form.addDetail()"><i class="fa fa-plus"></i></span></th>
                                    </tr>
                                    <tr>
                                        <th class="td-width-150" ng-if="form.is_foreign"><% form.type_money_name %></th>
                                        <th class="td-width-150">VND</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="text-left v-align-middle">
                                            <select class="form-control" ng-select2 ng-model="detail.account_has">
                                                <option value="">Số tài khoản có</option>
                                                <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == detail.account_has">
                                                    <% t.identify_number %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.account_has'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle td-width-150"><% detail.account_name %></td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer || form.type_other">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                                       ng-model="detail.customer_code" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button" ng-click="detail.chooseCustomer()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.customer_id'][0]  %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer || form.type_other"><% detail.customer_name %></td>

                                        <td class="text-left v-align-middle" ng-if="form.type_supplier">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Nhà cung cấp..."
                                                       ng-model="detail.supplier_code" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button" ng-click="detail.chooseSupplier()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.supplier_id'][0]  %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_supplier"><% detail.supplier_name %></td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer || form.type_supplier">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="<% form.type_customer  ? 'hợp đồng' : 'Phiếu xuất hàng' %>..."
                                                       ng-model="detail.object_code" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button" ng-click="form.type_customer ? detail.showModalChooseContract() : detail.chooseProductExport()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <div class="border-checkbox-section mt-1" ng-if="form.type_customer && detail.is_rule_contract">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.is_begin">
                                                    <label class="border-checkbox-label m-0" for="detail<% $index %>">Số dư nợ đầu kì: <% detail.debt_begin | number %></label>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                 <strong><% errors['details.' + $index + '.object_id'][0]  %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <div class="input-group mb-0" ng-if="!detail.is_begin && form.type_customer && detail.is_rule_contract" title="<% detail.export_requestable_code %>">
                                                <input type="text" class="form-control"
                                                       placeholder="Phiếu YCXH..."
                                                       ng-model="detail.export_requestable_code" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.showModalProductExportRequest()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.export_requestable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer || form.type_supplier"><% detail.contract_created_by %></td>
                                        <td class="text-right v-align-middle" style="width: 200px;">
                                            <input type="text" class="form-control text-right" ng-model="detail.money" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.money'][0]  %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle" style="width: 200px;" ng-if="form.is_foreign">
                                            <% detail.money_exchange %>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <input type="text" class="form-control" ng-model="detail.note" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.note'][0]  %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <a href="javascript:void(0)" class="text-danger ml-1" ng-click="form.removeDetail($index)">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-center"><b>Tổng cộng</b></td>
                                        <td ng-if="form.type_customer || form.type_supplier || form.type_other"></td>
                                        <td ng-if="form.type_customer || form.type_supplier || form.type_other"></td>
                                        <td ng-if="form.type_customer || form.type_supplier"></td>
                                        <td ng-if="form.type_customer || form.type_supplier"></td>
                                        <td class="text-right v-align-middle"><b><% form.total_money %></b></td>
                                        <td ng-if="form.is_foreign" class="text-right v-align-middle"><b><% form.total_money_exchange %></b></td>
                                        <td></td>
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
            <div class="card-block" ng-if="!form.type">
                Chưa chọn loại thu
            </div>
        </div>
    </div>
</div>
