<style>
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Chọn hàng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Hàng hóa..."
                                    value="<% form.product ? form.product.code + ' - ' + form.product.product_name : '' %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchProduct()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['product_id']">
                                <strong><% errors['product_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn kho</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.warehouse_id">
                                <option value="">Chọn kho</option>
                                <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="w.id == form.warehouse_id">
                                    <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['warehouse_id']">
                                <strong><% errors['warehouse_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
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
                <div class="row">
                    <div class="col-md-6 px-2">
                        <div class="border h-100 px-3 py-2">
                            <div class="form-group">
                                <label>Từ xuất giữ</label>
                                <span class="text-danger">(*)</span>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Từ xuất giữ..."
                                        value="<% form.prepick_detail_name %>"
                                        disabled>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" ng-disabled="!form.can_choose_prepick"
                                            type="button" ng-click="choosePrepickDetail()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['from_prepick_stock_detail_id']">
                                    <strong><% errors['from_prepick_stock_detail_id'][0] %></strong>
                                </span>
                            </div>
                            <div class="form-group" ng-if="form.prepick_detail_name">
                                <label>Khách hàng</label>
                                <input type="text" class="form-control" disabled
                                    value="<% form.prepick_stock_detail.customer.code %> - <% form.prepick_stock_detail.customer.fullname %>">
                            </div>
                            <div class="form-group" ng-if="form.prepick_detail_name">
                                <label>Thời hạn</label>
                                <input type="text" class="form-control" disabled
                                    value="<% form.prepick_stock_detail.expire_date | date:'dd/MM/yyyy' %>">
                            </div>
                            <div class="form-group" ng-if="form.prepick_detail_name">
                                <label>Số lượng giữ</label>
                                <input type="text" class="form-control" disabled
                                    value="<% form.prepick_stock_detail.qty | number %>">
                            </div>
                            <div class="form-group" ng-if="form.prepick_detail_name">
                                <label>Số lượng chuyển</label>
                                <span class="text-danger">(*)</span>
                                <div class="input-group mb-0">
                                    <input type="number" min="0" class="form-control" ng-model="form.qty">
                                    <span class="input-group-addon"><% form.unit_name %></span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['qty']">
                                    <strong><% errors['qty'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 px-2">
                        <div class="border h-100 px-3 py-2">
                            <div class="form-group">
                                <label>Chuyển đến</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.to_employee_id">
                                    <option value="">Chọn nhân viên</option>
                                    <option ng-repeat="e in employees" value="<% e.id %>">
                                        <% e.name %> - <% e.department_code %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['to_employee_id']">
                                    <strong><% errors['to_employee_id'][0] %></strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label>Khách hàng</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2-customers" ng-model="form.to_customer_id">
                                    <option value="">Chọn khách hàng</option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['to_customer_id']">
                                    <strong><% errors['to_customer_id'][0] %></strong>
                                </span>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="form.same_transfer">
                                    <strong>Vui lòng dùng chức năng gia hạn</strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label>Thời hạn giữ</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control date" type="text" ng-model="form.expire_date">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['expire_date']">
                                    <strong><% errors['expire_date'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
