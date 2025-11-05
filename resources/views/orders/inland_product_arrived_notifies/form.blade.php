
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_at %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn hợp đồng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchInlandBuyContract2.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                    value="<% form.contract.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['inland_buy_contract2_id']">
                                <strong><% errors['inland_buy_contract2_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <select class="form-control" ng-model="form.supplier_id" disabled>
                                <option value="">Nhà cung cấp</option>
                                <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="form.supplier_id == s.id">
                                    <% s.fullname %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn kho nhận</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.warehouse_id">
                                <option value="">Chọn kho</option>
                                <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
                                    <% w.code %> - <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['warehouse_id']">
                                <strong><% errors['warehouse_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div ng-if="loading.search">
                    <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                </div>
                <div ng-if="!loading.search && !form.contract">
                    Chưa có dữ liệu
                </div>
                <div ng-if="!loading.search && form.contract" class="table-responsive">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2" style="width: 300px">Tên hàng hóa</th>
                                <th rowspan="2">Mã</th>
                                <th rowspan="2">Model</th>
                                <th rowspan="2">ĐVT</th>
                                <th rowspan="2">SL</th>
                                <th rowspan="2">Dự kiến hàng về</th>
                                <th colspan="4">Chi tiết</th>
                            </tr>
                            <tr>
                                <th>Yêu cầu</th>
                                <th>Khách hàng</th>
                                <th>SL trên HĐ</th>
                                <th>SL về</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.products track by $index">
                                <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>">
                                    <div><% product.product_name %></div>
                                </td>
                                <td rowspan="<% product.rowspan %>"><% product.code %></td>
                                <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty | number %></td>
                                <td rowspan="<% product.rowspan %>" class="cost-cell">
                                    <input class="form-control date" ng-model="product.expected_time" ng-disabled="!product.qty">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $index + '.expected_time'][0] %></strong>
                                    </span>
                                </td>
                                <td colspan="4" class="p-0 border-none"></td>
                            </tr>
                            <tr ng-repeat="d in product.details" ng-class="{'invalid': !d.is_valid}">
                                <td>
                                    <div ng-if="d.type == 1">
                                        <a target="_blank" href="/admin/orders/inland_order_request2/<% d.order_request.id %>/show"><% d.order_request.code %></a>
                                        - <% d.order_request.employee_create.info.fullname %> - <% d.order_request.employee_create.info.department.code %>
                                    </div>
                                    <div ng-if="d.type == 2">
                                        Tồn kho công ty
                                    </div>
                                </td>
                                <td><% d.customer_name %></td>
                                <td class="text-center"><% d.contract_qty | number %></td>
                                <td class="text-center">
                                    <input class="form-control short-quantity" ng-model="d.qty">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-if="!form.products || !form.products.length">
                                <td colspan="11">
                                    Chưa có hàng hóa
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
