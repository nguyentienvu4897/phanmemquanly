
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Ngày kiểm kê</label>
                            <input type="text" class="form-control date"
                                value="<% form.inventory_date %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Kho</label>
                            <select class="form-control select2" ng-model="form.warehouse_id" ng-disabled="show">
                                <option value="">Chọn kho vật lý</option>
                                <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="w.id == form.warehouse_id">
                                    <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['warehouse_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4>Chi tiết</h4>
                    <button class="nav-link btn btn-info ml-auto" href="javascript:void(0)" ng-click="updateStock(form)" ng-if="!show">
                       <i class="fa fa-refresh" title="Làm mới số liệu"></i>
                   </button>
                </div>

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
                        <a class="nav-link" data-toggle="tab" href="#thanh_vien"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('thanh_vien')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('thanh_vien')" title="Vui lòng kiểm tra lại mục này"></i> Hội đồng kiểm kê <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content tab-custom">
                    @if ($permission == 'stocker')
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-hover table-head-border" ng-if="!form.checked">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th class="td-width-250">Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Tổng SL</th>
                                    <th>Vị trí</th>
                                    <th>Tồn theo vị trí</th>
                                    <th>Thực kiểm theo vị trí <span class="text-danger">(*)</span></th>
                                    @if (isset($data) && $data->is_resulted)
                                    <th>Tổng SL thực kiểm <span class="text-danger">(*)</span></th>
                                    <th class="td-width-150">Chênh lệch tổng SL thực kiểm và thực kiểm theo vị trí</th>
                                    <th class="td-width-150">Chênh lệch giữa tổng thực kiểm và tổng tồn</th>
                                    <th class="td-width-200">Ghi chú</th>
                                    @endif
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products">
                                        <td rowspan="<% product.rowspanPos %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspanPos %>" class="v-align-middle"><% product.product_name %></td>
                                        <td rowspan="<% product.rowspanPos %>" class="v-align-middle"><% product.model_name %></td>
                                        <td rowspan="<% product.rowspanPos %>" class="v-align-middle"><% product.product_code %></td>
                                        <td rowspan="<% product.rowspanPos %>" class="v-align-middle"><% product.qty %></td>
                                        <td colspan="3" class="p-0"></td>
                                        @if (isset($data) && $data->is_resulted)
                                        <td rowspan="<% product.rowspanPos %>" class="v-align-middle text-center">
                                            <% product.real_inventory_qty | number %>
                                        </td>
                                        <td rowspan="<% product.rowspanPos %>" class="v-align-middle text-center" ng-class="{'text-danger': product.diff_inventory_position_qty != 0}">
                                            <% product.diff_inventory_position_qty | number %>
                                        </td>
                                        <td rowspan="<% product.rowspanPos %>" class="v-align-middle text-center" ng-class="{'text-danger': product.diff_stock_qty != 0}">
                                            <% product.diff_stock_qty | number %>
                                        </td>
                                        <td rowspan="<% product.rowspanPos %>">
                                            <% product.note %>
                                        </td>
                                        @endif
                                    </tr>
                                    <tr ng-repeat="pos in product.positions" ng-class="{'invalid': pos.invalid}">
                                        <td class="text-center v-align-middle"><% pos.position.code %></td>
                                        <td class="text-center v-align-middle"><% pos.qty %></td>
                                        <td class="text-center v-align-middle"><% pos.real_inventory_qty | number %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @else
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Đơn vị tính</th>
                                    <th>Kho kế toán</th>
                                    <th>SL tồn kho kế toán</th>
                                    <th>Tổng SL</th>
                                    <th class="text-center v-align-middle" ng-if="!show">
                                        <button class="btn btn-link text-success p-0" type="button"
                                            ng-click="searchProduct(getOptions())" ng-disabled="!form.warehouse_id">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products track by $index">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code || product.product_code %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                        <td colspan="2" class="p-0"></td>
                                        <td rowspan="<% product.rowspan %>">
                                            <% product.qty | number %>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle" ng-if="!show">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeProduct($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-repeat="acc in product.acc_warehouses">
                                        <td class="text-center v-align-middle"><% acc.accounting_warehouse.name %></td>
                                        <td class="text-center v-align-middle"><% acc.qty | number %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="!form.products.length">
                                        <td colspan="10">Chưa chọn hàng hóa</td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['products'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    @endif
                    <div class="tab-pane p-0" id="thanh_vien">
                        <table class="table table-bordered no-more-tables table-hover table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Thành viên</th>
                                <th class="text-center v-align-middle" ng-if="!show">
                                    <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="form.addEmployee()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="m in form.employees">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td>
                                        <select class="select2-dynamic form-control" ng-model="m.employee_id" ng-disabled="show">
                                            <option value="">Chọn thành viên</option>
                                            <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="m.employee_id == e.id">
                                                <% e.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['employees.' + $index + '.employee_id'][0] %></strong>
                                        </span>
                                    </td>

                                    <td class="text-center v-align-middle" ng-if="!show">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeEmployee($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.employees.length">
                                    <td colspan="4">Chưa có thành viên</td>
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

