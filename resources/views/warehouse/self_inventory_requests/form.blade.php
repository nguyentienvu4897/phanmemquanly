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
                            <label class="required-label">Ngày kiểm kê</label>
                            <input type="text" class="form-control date"
                                value="<% form.inventory_time %>" disabled>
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
                       <a class="nav-link" data-toggle="tab" href="#thanh_vien"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('thanh_vien')}">
                           <i class="fa fa-exclamation-circle" ng-if="tabHasError('thanh_vien')" title="Vui lòng kiểm tra lại mục này"></i> Hội đồng kiểm kê <span class="text-danger">(*)</span>
                       </a>
                   </li>
                    <li class="nav-item ml-auto">
                        <a class="nav-link btn btn-info" href="javascript:void(0)" ng-click="updateStock(form)">
                            <i class="fa fa-refresh" title="Làm mới số liệu"></i>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                <tr>
                                    <th class="space-normal">STT</th>
                                    <th class="td-width-300">Tên hàng</th>
                                    <th class="space-normal">Model</th>
                                    <th class="space-normal">Mã hàng</th>
                                    <th class="space-normal">ĐVT</th>
                                    <th class="space-normal">Kho kế toán</th>
                                    <th class="space-normal">SL tồn kho kế toán</th>
                                    <th class="space-normal">Tổng SL</th>
                                    <th class="text-center v-align-middle" ng-if="!show">
                                        <button class="btn btn-link text-success p-0" type="button"
                                            ng-click="searchProduct(getOptions())" ng-disabled="!form.warehouses || !form.warehouses.length">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="(prodIndex, product) in form.products track by $index">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle td-width-300"><% product.product_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code || product.product_code %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                        <td colspan="2" class="p-0"></td>
                                        <td class="text-right" rowspan="<% product.rowspan %>">
                                            <% product.qty | number %>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" ng-if="!show" class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeProduct($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-repeat="(wIndex, warehouse) in product.acc_warehouses" >
                                        <td class="v-align-middle">
                                            <% warehouse.accounting_warehouse.code %> - <% warehouse.accounting_warehouse.name %>
                                        </td>
                                        <td class="text-right v-align-middle"><% warehouse.qty | number %></td>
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
                    <div class="tab-pane p-0" id="thanh_vien">
                        <table class="table table-bordered no-more-tables table-hover table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Thành viên</th>
                                <th>Chức vụ</th>
                                <th class="text-center v-align-middle" ng-if="!show">
                                    <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="form.addMember()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="m in form.members">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td style="width: 400px">
                                        <select class="select2-dynamic form-control" ng-model="m.employee_id" ng-disabled="show">
                                            <option value="">Chọn thành viên</option>
                                            <option ng-repeat="e in form.employees" value="<% e.id %>" ng-selected="m.employee_id == e.id">
                                                <% e.info.fullname %> - <% e.info.department.code %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['members.' + $index + '.employee_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <select class="form-control" ng-model="m.role_id" ng-disabled="show">
                                            <option value="">Chọn chức vụ</option>
                                            <option ng-repeat="r in m.roles" value="<% r.id %>" ng-selected="m.role_id == r.id">
                                                <% r.display_name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['members.' + $index + '.role_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle" ng-if="!show">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeMember($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.members.length">
                                    <td colspan="4">Chưa có thành viên</td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['members'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="messageError" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 id="searchProductLabel" class="semi-bold text-center">Cảnh báo phiếu chưa xử lí xong !</h4>
                {{-- <button type="button" class="close" data-dismiss="modal">&times;</button> --}}
            </div>
            <div class="modal-body modal-body-large">
                <div ng-if="results.import" class="d-flex justify-content-between" ng-repeat="i in results.import">
                    <p>Phiếu nhập kho</p>
                    <a href="/admin/warehouse/warehouse_imports/<% i.warehouse_import_id %>/show" target="_blank"><% i.warehouse_import_code %></a>
                </div>
                <div ng-if="results.export" class="d-flex justify-content-between" ng-repeat="e in results.export">
                    <p>Còn xuất kho</p>
                    <a href="/admin/warehouse/warehouse_exports/<% e.warehouse_export_id %>/show" target="_blank"><% e.warehouse_export_code %></a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
