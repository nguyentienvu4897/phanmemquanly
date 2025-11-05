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
                    <div class="col-md-6" ng-if="form.id">
                        <div class="form-group custom-group">
                            <label>Mã phiếu</label>
                            <input class="form-control" ng-model="form.code" disabled/>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="required-label">Loại thu</label>
                            <select class="form-control" ng-model="form.type" ng-change="form.changeType()">
                                <option value="">Chọn loại thu</option>
                                <option ng-repeat="l in types track by $index" ng-value="l.id"
                                        ng-selected="l.id == form.type">
                                    <% l.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type[0] %></strong>
                            </span>
                        </div>
                    </div>



                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Loại tiền</label>
                                    <select class="form-control" ng-model="form.type_money_id">
                                        <option value="">Loại tiền</option>
                                        <option ng-repeat="t in type_moneys track by $index" ng-value="t.id"
                                                ng-selected="t.id == form.type_money_id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.type_money_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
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
                    <div class="col-md-6" ng-if="form.id">
                        <div class="form-group custom-group">
                            <label class="form-label">Người tạo</label>
                            <input type="text" class="form-control" disabled ng-model="form.created_by_name"/>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.id">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng ban</label>
                            <input type="text" class="form-control" disabled ng-model="form.department_name"/>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Lý do thu</label>
                            <input type="text" class="form-control" ng-model="form.reason" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.reason[0] %></strong>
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
            </div>
            <div class="card-block" ng-if="form.type">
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
                                            <select class="form-control text-center" ng-model="form.type_object">
                                                <option ng-value="1" ng-selected="form.type_object == 1">Khách hàng</option>
                                                <option ng-value="2" ng-selected="form.type_object == 2">Nhân viên</option>
                                            </select>
                                        </th>
                                        <th rowspan="2" ng-if="form.type != 3"><% form.type == 1 ? 'Số đơn hàng/Hợp đồng' : 'Hợp đồng mua' %></th>
                                        <th rowspan="2" ng-if="form.type != 3">Số tiền còn nợ</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">Số
                                            tiền đề nghị thu <span class="text-danger">*</span></th>
                                        <th rowspan="2">Ghi chú</th>
                                        <th rowspan="2">
                                            <span class="text-primary" style="cursor: pointer;" ng-click="form.addDetail()">
                                                <i class="fa fa-plus"></i>
                                            </span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th ng-if="form.is_foreign">
                                            <% form.type_money_name %>
                                        </th>
                                        <th>VND</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                                       value="<% detail.customer_code %> - <% detail.customer_name %>" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseCustomer()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+$index+'.customer_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_supplier">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Nhà cung cấp..."
                                                       value="<% detail.supplier_code %> - <% detail.supplier_name %>" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseSupplier()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.supplier_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_employee">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Nhân viên..."
                                                       value="<% detail.employee_code %> - <% detail.employee_name %>" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseEmployee()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.employee_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type != 3">
                                            <div class="d-flex">
                                                <div class="border-checkbox-section" ng-if="form.type == 1 && detail.contract_type == 3">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.is_income_begin" ng-change="detail.changeTypeIncomeBegin()">
                                                        <label class="border-checkbox-label m-0" for="detail<% $index %>">Thu dư nợ đầu kỳ</label>
                                                    </div>
                                                </div>
                                                <div class="input-group mb-0">
                                                    <input type="text" class="form-control"
                                                           placeholder="Hợp đồng"
                                                           ng-model="detail.object_code" disabled>
                                                    <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="form.type == 1 ? detail.showModalChooseContract() : detail.chooseModalChooseBuyContract()">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.object_id'][0]  %></strong>
                                            </span>
                                            <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 1 && detail.contract_type == 3 && !detail.is_income_begin">
                                                <thead>
                                                <tr>
                                                    <th>Số phiếu</th>
                                                    <th>Giá trị</th>
                                                    <th>Đã thu</th>
                                                    <th>Cần thu</th>
                                                    <th>Số tiền thu
                                                        <button ng-click="detail.handAllocated()" class="ml-2 btn btn-default btn-small" title="Phân bổ">
                                                            <i class="fa fa-list"></i>
                                                        </button>
                                                    </th>
                                                    <th class="text-center v-align-middle">
                                                        <span class="text-primary" style="cursor: pointer;" ng-click="detail.addProductExportRequest()"><i class="fa fa-plus"></i></span>
                                                    </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="bill in detail.product_export_requests">
                                                    <td class="text-left v-align-middle" style="width: 200px">
                                                        <div class="input-group mb-0">
                                                            <input type="text" class="form-control"
                                                                   placeholder="Phiếu YCXH..." ng-model="bill.objectable_code" disabled>
                                                            <span class="input-group-btn">
                                                                <button class="btn btn-default" type="button" ng-click="bill.showModalProductExportRequest()">
                                                                    <i class="fa fa-search"></i>
                                                                </button>
                                                            </span>
                                                        </div>

                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['details.'+ $parent.$index +'.product_export_requests.'+$index+'.objectable_id'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td class="text-right v-align-middle"><% bill.sum_amount_allocated_after_vat %></td>
                                                    <td class="text-right v-align-middle"><% bill.total_income_money %></td>
                                                    <td class="text-right v-align-middle"><% bill.can_income_money | number %></td>
                                                    <td class="v-align-middle">
                                                        <input type="text" class="form-control text-right" ng-model="bill.allocated_value" ng-disabled="bill.parent.income_money_request == 0"/>
                                                        <span class="d-block text-primary text-right" ng-if="form.type_money_id && form.type_money_id != 1">
                                                            <% bill.allocated_value_exchange %> VND
                                                        </span>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['details.'+ $parent.$index +'.product_export_requests.'+$index+'.allocated_value'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td class="text-center v-align-middle">
                                                        <span class="text-danger" style="cursor: pointer;" ng-click="detail.removeProductExportRequest($index)"><i class="fa fa-trash"></i></span>
                                                    </td>
                                                </tr>
                                                <tr ng-if="detail.product_export_requests.length == 0">
                                                    <td colspan="6">Không có dữ liệu</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.product_export_requests'][0]  %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle" ng-if="form.type != 3"><% detail.dept_after_income_money %></td>
                                        <td class="text-right v-align-middle">
                                            <input type="text" class="form-control text-right" ng-model="detail.income_money_request"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.income_money_request'][0]  %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle" ng-if="form.type_money_id && form.type_money_id != 1">
                                            <% detail.income_money_request_exchange %>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="detail.note" />
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <a href="javascript:void(0)" class="text-danger ml-1"
                                               ng-click="form.removeDetail($index)">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td class="text-center"><b>Tổng cộng</b></td>
                                        <td ng-if="form.type != 3"></td>
                                        <td class="text-right v-align-middle" ng-if="form.type != 3"><b><% form.total_dept_after_income_money %></b></td>
                                        <td class="text-right v-align-middle"><b><% form.total_income_money_request %></b></td>
                                        <td ng-if="form.type_money_id && form.type_money_id != 1"
                                            class="text-right v-align-middle">
                                            <b><% form.total_income_money_request_exchange %></b>
                                        </td>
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
