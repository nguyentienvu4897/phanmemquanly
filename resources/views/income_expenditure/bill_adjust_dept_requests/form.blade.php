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
    .border-none tr td{
        border: none;
        padding: 0 5px;
    }
    .v-table th, v-table td {
        min-width: 200px;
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
                    <div class="col-md-6" ng-if="form.bill_income_report_id">
                        <div class="form-group custom-group">
                            <label>Phiếu báo có</label>
                            <input type="text" class="form-control"
                                    ng-model="form.bill_income_report_code" disabled>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.id">
                        <div class="form-group custom-group">
                            <label>Mã phiếu</label>
                            <input class="form-control" ng-model="form.code" disabled/>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Người tạo</label>
                            <input class="form-control" disabled ng-model="form.created_by_name"/>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng ban</label>
                            <input class="form-control" disabled ng-model="form.department_name"/>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Diễn giải</label>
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
    <div class="col-md-12">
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
                                        <th colspan="5">Điều chỉnh từ</th>
                                        <th colspan="6">Điều chỉnh đến <span class="text-danger">*</span></th>
                                        <th rowspan="2" ng-if="!form.bill_income_report_id">
                                            <i class="fa fa-plus text-primary" style="cursor: pointer;"
                                               ng-click="form.addDetail()"></i>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Khách hàng</th>
                                        <th>Hợp đồng/Đơn hàng</th>
                                        <th>Số phiếu yc xuất hàng</th>
                                        <th>NVKD</th>
                                        <th>Số tiền <span class="text-danger">*</span></th>
                                        <th>Khách hàng</th>
                                        <th>Hợp đồng/Đơn hàng</th>
                                        <th>Số phiếu yc xuất hàng</th>
                                        <th>NVKD</th>
                                        <th>Số tiền <span class="text-danger">*</span></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat-start="detail in form.details track by $index">
                                        <td rowspan="<% detail.items.length + 2 %>" class="text-left v-align-middle">
                                            <span ng-if="form.bill_income_report_id"><% detail.customer_old_name %></span>
                                            <div class="input-group mb-0" ng-if="!form.bill_income_report_id" title="<% detail.customer_old_name %>">
                                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                                       ng-model="detail.customer_old_name" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseCustomer()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.customer_old_id'][0] %></strong>
                                            </span>

                                        </td>
                                        <td rowspan="<% detail.items.length + 2 %>" class="text-left v-align-middle">
                                            <span ng-if="form.bill_income_report_id"><% detail.contract_old_code %></span>
                                            <div class="input-group mb-0" ng-if="!form.bill_income_report_id" title="<% detail.contract_old_code %>">
                                                <input type="text" class="form-control"
                                                       placeholder="Hợp đồng/Đơn hàng..."
                                                       ng-model="detail.contract_old_code" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseContract()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <div class="border-checkbox-section mt-1" ng-if="detail.has_exportable">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.is_begin" ng-disabled="form.bill_income_report_id">
                                                    <label class="border-checkbox-label m-0" for="detail<% $index %>">Số dư có đầu kì: <% detail.has_begin | number:0 %></label>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.contractable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% detail.items.length + 2 %>" class="text-left v-align-middle">
                                            <div class="input-group mb-0" ng-if="detail.has_exportable && !detail.is_begin" title="<% detail.exportable_code %>">
                                                <input type="text" class="form-control"
                                                       placeholder="Phiếu YCXH..."
                                                       ng-model="detail.exportable_code" disabled>
                                                <span class="input-group-btn" ng-if="!form.bill_income_report_id">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.showModalProductExportRequest()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.exportable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% detail.items.length + 2 %>" class="text-left v-align-middle"><% detail.contract_old_created_by %></td>
                                        <td rowspan="<% detail.items.length + 2 %>" class="text-right v-align-middle" style="width: 200px;">
                                            <span ng-if="form.bill_income_report_id"><% detail.money_old %></span>
                                            <input ng-if="!form.bill_income_report_id" type="text"
                                                   class="form-control text-right" ng-model="detail.money_old"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.money_old'][0] %></strong>
                                            </span>
                                        </td>
                                        <td colspan="6" style="padding: 0;"></td>
                                        <td rowspan="<% detail.items.length + 2 %>" class="text-center v-align-middle" ng-if="!form.bill_income_report_id">
                                            <i class="text-danger fa fa-trash" style="cursor: pointer;" ng-click="form.removeDetail($index)"></i>
                                        </td>
                                    </tr>
                                    <tr ng-repeat="item in detail.items track by $index">
                                        <td class="text-left v-align-middle">
                                            <div class="input-group mb-0" title="<% item.customer_new_name %>">
                                                <input type="text" class="form-control"
                                                       placeholder="Khách hàng..."
                                                       ng-model="item.customer_new_name" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="item.chooseCustomer()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $parent.$index + '.items.' + $index + '.customer_new_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <div class="input-group mb-0"  title="<% item.contract_new_code %>">
                                                <input type="text" class="form-control"
                                                       placeholder="Hợp đồng/Đơn hàng..."
                                                       ng-model="item.contract_new_code" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="item.chooseContract()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <div class="border-checkbox-section mt-1" ng-if="item.has_exportable">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="item<% $index %>" ng-model="item.is_begin">
                                                    <label class="border-checkbox-label m-0" for="item<% $index %>">Số dư nợ đầu kì: <% item.debt_begin | number:0 %></label>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $parent.$index + '.items.' + $index + '.contract_new_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <div class="input-group mb-0" ng-if="item.has_exportable && !item.is_begin" title="<% item.exportable_code %>">
                                                <input type="text" class="form-control"
                                                       placeholder="Phiếu YCXH..."
                                                       ng-model="item.exportable_code"
                                                       disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="item.showModalProductExportRequest()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span ng-if="!item.has_exportable" style="color: #b7bec5">Số phiếu yc xuất</span>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $parent.$index + '.items.' + $index + '.exportable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <span ng-if="item.contract_new_created_by"><% item.contract_new_created_by %></span>
                                            <span ng-if="!item.contract_new_created_by" style="color: #b7bec5">NVKD</span>
                                            <span class="invalid-feedback d-block" role="alert"></span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control text-right"
                                                   placeholder="Nhập số tiền" ng-model="item.money_new"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $parent.$index + '.items.' + $index + '.money_new'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <i class="text-danger fa fa-trash" style="cursor: pointer;"
                                               ng-click="detail.removeItem($index)"></i>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end>
                                        <td colspan="6">
                                            <button class="btn btn-link" type="button" ng-click="detail.addItem()">
                                                <i class="fa fa-plus"></i> Thêm điều chỉnh
                                            </button>
                                            <button class="btn btn-link" type="button" ng-click="detail.chooseFastContract($index)">
                                                <i class="fa fa-plus"></i> Chọn nhanh hợp đồng
                                            </button>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.items'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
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
</div>
