<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="required-label">Phiếu xuất kho</label>
                            <div class="form-control">
                                <a target="_blank" href="/admin/warehouse/warehouse_inventory_exports/<% form.warehouse_inventory_export_id %>/show">
                                    <% form.warehouse_inventory_export_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Phiếu kiểm kê</label>
                            <div class="form-control">
                                <a target="_blank" href="/admin/warehouse/self_inventories/<% form.self_inventory.id %>/show">
                                    <% form.self_inventory.code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Kho</label>
                            <input class="form-control" value='<% form.warehouse.code %> - <% form.warehouse.name %>' disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Thủ kho</label>
                            <input class="form-control" value='<% form.employee_created_request.info.code %> - <% form.employee_created_request.info.fullname %>' disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="required-label">Nhân viên</label>
                            <select class="form-control select2-dynamic" ng-model="form.employee_id" ng-disabled="show">
                                <option value="">Nhân viên</option>
                                <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="form.employee_id == e.id">
                                    <% e.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['employee_id'][0] %></strong>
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
                    <div class="col-md-12">
                        <hr>
                        <div class="form-group custom-group">
                            <label>File đính kèm (PDF): </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments"
                                    title="<% d.name ? d.name : 'Chọn file' %>"
                                    ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                                            class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                        for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file"
                                        accept=".pdf" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item" ng-if="!show">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                        ng-click="addFile()"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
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
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-hover table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng</th>
                            <th>Model</th>
                            <th>Mã hàng</th>
                            <th>ĐVT</th>
                            <th>SL xuất</th>
                            <th>Đơn giá xuất</th>
                            <th>Thành tiền xuất</th>
                            <th ng-if="show">Đơn giá vốn</th>
                            <th ng-if="show">Thành tiền vốn</th>
                            <th>Kho kế toán</th>
                            <th ng-if="!show">SL được xuất</th>
                            <th>Số lượng</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="d in form.details">
                                <td rowspan="<% d.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                <td rowspan="<% d.rowspan %>" class="v-align-middle"><% d.product_name %></td>
                                <td rowspan="<% d.rowspan %>" class="v-align-middle"><% d.model_name %></td>
                                <td rowspan="<% d.rowspan %>" class="v-align-middle"><% d.product_code || d.code %></td>
                                <td rowspan="<% d.rowspan %>" class="v-align-middle"><% d.unit_name %></td>
                                <td rowspan="<% d.rowspan %>" class="text-right v-align-middle"><% d.qty %></td>
                                <td rowspan="<% d.rowspan %>" class="text-right v-align-middle">
                                    <input class="form-control" ng-model="d.price" ng-disabled="show" />
                                </td>
                                <td class="text-right v-align-middle" rowspan="<% d.rowspan %>">
                                    <% d.amount_price | number %>
                                    <div ng-if="d.qty > 0">
                                        <span class="btn-link cursor-pointer" ng-click="d.addAccWarehouse()" ng-if="!show"><i class="fa fa-plus"></i>Thêm kho</span>
                                    </div>
                                </td>
                                <td rowspan="<% d.rowspan %>" class="text-right v-align-middle" ng-if="show"><% d.export_price | number %></td>
                                <td rowspan="<% d.rowspan %>" class="text-right v-align-middle" ng-if="show"><% d.amount_export_price | number %></td>
                            </tr>
                            <tr ng-repeat="acc in d.acc_warehouses">
                                <td class="v-align-middle td-width-200">
                                    <div class="d-flex align-items-center">
                                        <select class="form-control acc-warehouse-<% $index %>" ng-select2 ng-model="acc.accounting_warehouse_id" ng-change="acc.accountingWarehouseChange(); acc.autoFillAccWarehouse($parent.$index, $index);" ng-disabled="show">
                                            <option value="">Chọn kho kế toán</option>
                                            <option ng-repeat="a in acc.accounting_warehouses" ng-value="a.id" ng-selected="acc.accounting_warehouse_id == a.id" title="<% a.name %>">
                                                <% a.code %>
                                            </option>
                                        </select>
                                        <span class="text-danger cursor-pointer ml-1" ng-if="$index != 0" ng-click="d.removeAccWarehouse($index)"><i class="fa fa-remove"></i></span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['details.' + $parent.$index + '.acc_warehouses.' + $index + '.accounting_warehouse_id'][0] %></strong>
                                    </span>
                                </td>
                                <td class="v-align-middle" ng-if="!show">
                                    <% acc.in_stock | number %>
                                </td>
                                <td class="v-align-middle">
                                    <input class="form-control short-quantity" ng-model="acc.qty" ng-disabled="show">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['details.' + $index + '.qty'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>
                        </tbody>
                    </table>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['details'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
