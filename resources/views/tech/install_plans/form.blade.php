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
                        <div class="form-group">
                            <label class="form-label">Chọn phiếu yêu cầu lắp đặt</label>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="selectInstallRequest.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Yêu cầu lắp đặt..."
                                    value="<% form.install_request.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['install_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Người yêu cầu:</label>
                            <input type="text" class="form-control" value="<% form.install_request.employee_create.info.fullname %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Thời gian hỗ trợ</label>
                            <span class="text-danger">(*)</span>
                            <input type="text" class="form-control datetime" ng-model="form.support_time">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['support_time'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Thời gian dự kiến</label>
                            <span class="text-danger">(*)</span>
                            <input type="text" class="form-control datetime" ng-model="form.expect_time">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['expect_time'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nội dung công việc</label>
                            <input type="text" class="form-control" ng-value="form.install_request.work_content" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Mã khách hàng: </b><% form.install_request.customer.code || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Khách hàng: </b><% form.install_request.contract.customer_name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>CMT/MST: </b><% form.install_request.contract.identity_card_number || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Số điện thoại: </b><% form.install_request.customer.mobile || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Địa chỉ: </b><% form.install_request.contract.customer_address || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.install_request.contract.customer_type == 2">
                        <div class="form-group">
                            <b>Người liên hệ: </b><% form.install_request.contract.customer_contact_name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.install_request.contract.customer_type == 2">
                        <div class="form-group">
                            <b>Điện thoại liên hệ: </b><% form.install_request.contract.customer_contact_phone || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Địa chỉ giao hàng: </b><% form.install_request.delivery_place || '_____' %>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#nhan_su"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('nhan_su')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('nhan_su')" title="Vui lòng kiểm tra lại mục này"></i> Nhân sự <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th style="min-width: 250px">Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Đơn vị tính</th>
                                        <th>Số lượng</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.install_request.products">
                                        <td class="v-align-middle text-center"><% $index + 1 %></td>
                                        <td>
                                            <div><b><% product.product_name %></b></div>
                                        </td>
                                        <td><% product.model_name %></td>
                                        <td><% product.code %></td>
                                        <td><% product.unit_name %></td>
                                        <td class="text-center"><% product.qty | number %></td>
                                    </tr>
                                    <tr ng-if="form.install_request.products.length">
                                        <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-center"><b><% form.install_request.sum_qty %></b></td>
                                    </tr>
                                    <tr ng-if="!form.install_request.products.length">
                                        <td colspan="6">Không có hàng hóa</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="nhan_su">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Nhân viên</th>
                                    <th>Trưởng nhóm</th>
                                    <th>
                                        <button class="btn btn-link text-success" ng-click="form.addEmployee()">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="e in form.employees">
                                    <td class="v-align-middle text-center"><% $index + 1 %></td>
                                    <td>
                                        <select class="form-control select2-dynamic" ng-model="e.employee_id">
                                            <option value="">Chọn nhân viên</option>
                                            <option ng-repeat="i in e.available_employees" value="<% i.id %>" ng-selected="e.employee_id == i.id">
                                                <% i.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['employees.' + $index + '.employee_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle text-center">
                                        <div class="border-checkbox-section">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="employee<% $index %>" ng-model="e.is_leader">
                                                <label class="border-checkbox-label m-0" for="employee<% $index %>"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-link text-danger" ng-click="form.removeEmployee($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.employees.length">
                                    <td colspan="4">Chưa có dữ liệu</td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['employees'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
