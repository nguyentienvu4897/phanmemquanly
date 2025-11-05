<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="required-label">Ngày kiểm kê từ</label>
                            <input type="text" class="form-control date" ng-model="form.inventory_date_from" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['inventory_date_from'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="required-label">Ngày kiểm kê đến</label>
                            <input type="text" class="form-control date" ng-model="form.inventory_date_to" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['inventory_date_to'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="required-label">Nội dung yêu cầu</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="required-label">Kho</label>
                            <select class="form-control select2" ng-model="form.warehouses" multiple ng-change="changeWarehouse()" ng-disabled="show">
                                <option value="">Chọn kho kiểm</option>
                                <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="arrayInclude(form.warehouses, w.id)">
                                    <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['warehouses'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="required-label">Công ty thuê kho</label>
                            <select class="form-control" ng-select2 ng-model="form.company_rentals" multiple ng-disabled="show || !form.warehouses || !form.warehouses.length">
                                <option value="">Chọn công ty</option>
                                <option ng-repeat="w in company_rentals" value="<% w.id %>" ng-selected="arrayInclude(form.company_rentals, w.id)">
                                    <% w.code %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['company_rentals'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="required-label">Thành phần tham gia</label>
                            <select class="form-control" ng-select2 ng-model="form.departments" multiple ng-disabled="show">
                                <option value="">Chọn phòng ban</option>
                                <option ng-repeat="w in departments" value="<% w.id %>" ng-selected="arrayInclude(form.departments, w.id)">
                                    <% w.code %> - <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['departments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
