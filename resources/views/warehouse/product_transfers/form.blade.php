<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Kho vật lý</label>
                            <select class="form-control select2" ng-model="form.warehouse_id" ng-change="changeWarehouse()" ng-disabled="show">
                                <option value="">Chọn kho</option>
                                <option value="<% w.id %>" ng-repeat="w in warehouses" ng-selected="w.id == form.warehouse_id">
                                    <% w.code %> - <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['warehouse_id']">
                                <strong><% errors['warehouse_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Kho xuất</label>
                            <select class="form-control select2 acc_warehouse" ng-model="form.acc_warehouse_export_id" ng-disabled="!form.warehouse_id || show" ng-change="updateStock(form)">
                                <option value="">Chọn kho</option>
                                <option value="<% w.id %>" ng-repeat="w in acc_warehouses" ng-selected="w.id == form.acc_warehouse_export_id">
                                    <% w.code %> - <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['acc_warehouse_export_id']">
                                <strong><% errors['acc_warehouse_export_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Kho nhập</label>
                            <select class="form-control select2 acc_warehouse" ng-model="form.acc_warehouse_import_id" ng-disabled="!form.warehouse_id || show">
                                <option value="">Chọn kho</option>
                                <option value="<% w.id %>" ng-repeat="w in acc_warehouses" ng-selected="w.id == form.acc_warehouse_import_id">
                                    <% w.code %> - <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['acc_warehouse_import_id']">
                                <strong><% errors['acc_warehouse_import_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label>File đính kèm: </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1">File <% $index + 1 %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments" ng-if="!show"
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
                    <table class="table table-bordered no-more-tables table-head-border table-hover">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th style="min-width: 200px">Tên hàng hóa <span class="text-danger">(*)</span></th>
                            <th>Model</th>
                            <th>Mã hàng</th>
                            <th ng-if="!show">SL tồn</th>
                            <th>SL chuyển <span class="text-danger">(*)</span></th>
                            <th>ĐVT</th>
                            <th ng-if="show">Đơn giá vốn</th>
                            <th ng-if="show">Thành tiền vốn</th>
                            <th>TK nợ</th>
                            <th>TK có</th>
                            <th ng-if="!show">
                                <button class="btn btn-link text-success p-0" type="button"
                                    ng-click="searchProduct()" ng-disabled="form.invalid">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products">
                                <td><% $index + 1 %></td>
                                <td class="v-align-middle"><% product.product_name %></td>
                                <td class="v-align-middle"><% product.model_name %></td>
                                <td class="v-align-middle"><% product.code %></td>
                                <td class="v-align-middle" ng-if="!show"><% product.in_stock %></td>
                                <td class="v-align-middle">
                                    <input class="form-control text-right" ng-model="product.qty" ng-disabled="show" />
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.'+ $index +'.qty'][0] %></strong>
                                    </span>
                                </td>
                                <td class="v-align-middle">
                                    <select class="form-control"  ng-model="product.unit_id" ng-change="product.changeUnit();updateStock(form)" ng-disabled="show">
                                        <option value="">Chọn đơn vị</option>
                                        <option ng-value="u.unit_id" ng-repeat="u in product.units" ng-selected="u.unit_id == product.unit_id">
                                            <% u.name %>
                                        </option>
                                    </select>
                                </td>
                                <td class="v-align-middle text-center" ng-if="show"><% product.export_price | number %></td>
                                <td class="v-align-middle text-center" ng-if="show"><% product.amount_export_price | number %></td>
                                <td class="v-align-middle">156</td>
                                <td class="v-align-middle">156</td>
                                <td class="v-align-middle text-center" ng-if="!show">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="removeProduct(product)">
                                        <i class="fa fa-remove"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="12" ng-if="form.products.length == 0">
                                    Không có dữ liệu
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchProduct')
