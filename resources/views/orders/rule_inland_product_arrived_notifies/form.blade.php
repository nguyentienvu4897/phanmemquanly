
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
                            <label class="form-label">Chọn đơn hàng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchInlandOrderSummary2.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Đơn hàng..."
                                    value="<% form.summary.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['inland_order_summary2_id']">
                                <strong><% errors['inland_order_summary2_id'][0] %></strong>
                            </span>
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
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#chi_tiet"
                        role="tab" aria-expanded="true">Đơn hàng</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Chi tiết <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="chi_tiet">
                        <div ng-if="loading.search">
                            <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!loading.search && !form.summary">
                            Chưa có dữ liệu
                        </div>
                        <div ng-if="!loading.search && form.summary" class="table-responsive">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th colspan="5">Hàng hóa</th>
                                        <th rowspan="2">Kinh doanh</th>
                                        <th colspan="2">Khách hàng</th>
                                        <th rowspan="2"></th>
                                    </tr>
                                    <tr>
                                        <th>Tên</th>
                                        <th>Mã</th>
                                        <th>Model</th>
                                        <th>ĐVT</th>
                                        <th>SL</th>
                                        <th>Tên KH</th>
                                        <th>SL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.summary.products">
                                        <td class="text-center v-align-middle" rowspan="<% product.arrived_rowspan %>"><% $index + 1 %></td>
                                        <td rowspan="<% product.arrived_rowspan %>" class="v-align-middle">
                                            <div><% product.product_name %></div>
                                            <div ng-if="product.note"><b>Ghi chú: </b><% product.note %></div>
                                        </td>
                                        <td rowspan="<% product.arrived_rowspan %>" class="v-align-middle">
                                            <% product.code %>
                                        </td>
                                        <td rowspan="<% product.arrived_rowspan %>" class="v-align-middle">
                                            <% product.model_name %>
                                        </td>
                                        <td rowspan="<% product.arrived_rowspan %>" class="v-align-middle">
                                            <% product.unit_name %>
                                        </td>
                                        <td rowspan="<% product.arrived_rowspan %>" class="text-center v-align-middle">
                                            <% product.total_qty | my_number %>
                                        </td>
                                        <td colspan="4" class="p-0 border-none"></td>
                                    </tr>
                                    <tr ng-repeat-start="d in product.details">
                                        <td rowspan="<% d.arrived_rowspan %>" class="v-align-middle">
                                            <a target="_blank" href="/admin/orders/inland_order_request2/<% d.order_request.id %>/show"><% d.order_request.code %></a>
                                            - <% d.order_request.employee_create.info.fullname %> - <% d.order_request.employee_create.info.department.code %>
                                        </td>
                                        <td colspan="3" class="p-0 border-none"></td>
                                    </tr>
                                    <tr ng-repeat="c in d.customers" ng-class="{'disabled': c.detail.adjusted_qty == 0}">
                                        <td class="v-align-middle">
                                            <% c.customer_name %>
                                            <div ng-if="c.detail.note"><b>Ghi chú: </b><% c.detail.note %></div>
                                        </td>
                                        <td class="text-center v-align-middle"><% c.detail.adjusted_qty | my_number %></td>
                                        <td class="v-align-middle" ng-if="c.detail.adjusted_qty != 0">
                                            <a href="javascript:void(0)" ng-click="addDetail('detail', c)">Chọn</a>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end class="p-0 border-none"></tr>
                                    <tr ng-if="product.addition > 0">
                                        <td class="v-align-middle">Tồn kho công ty</td>
                                        <td></td>
                                        <td class="text-center v-align-middle"><% product.addition | my_number %></td>
                                        <td class="v-align-middle">
                                            <a href="javascript:void(0)" ng-click="addDetail('product', product)">Chọn</a>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end class="p-0 border-none"></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="hang_hoa">
                        <div class="table-responsive">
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
                                        <th colspan="5">Chi tiết</th>
                                    </tr>
                                    <tr>
                                        <th>Yêu cầu</th>
                                        <th>Khách hàng</th>
                                        <th>SL đặt</th>
                                        <th>SL về</th>
                                        <th></th>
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
                                            <input class="form-control date" ng-model="product.expected_time">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $index + '.expected_time'][0] %></strong>
                                            </span>
                                        </td>
                                        <td colspan="4" class="p-0 border-none"></td>
                                    </tr>
                                    <tr ng-repeat="d in product.details">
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
                                        <td class="text-center"><% d.order_qty | number %></td>
                                        <td class="text-center">
                                            <input class="form-control short-quantity" ng-model="d.qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <a href="javascript:void(0)" class="text-danger" ng-click="product.removeDetail($index)"><i class="fa fa-times"></i></a>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="!form.products || !form.products.length">
                                        <td colspan="12">
                                            Chưa có hàng hóa
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['products']">
                                <strong><% errors['products'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
