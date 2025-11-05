<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3" ng-if="form.self_inventory_id">
                        <div class="form-group custom-group">
                            <label class="required-label">Phiếu kiểm kho</label>
                            <div class="form-control">
                                <a target="_blank" href="/admin/warehouse/self_inventories/<% form.self_inventory_id %>/show">
                                    <% form.self_inventory_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Kho</label>
                            <select class="form-control select2" ng-model="form.warehouse_id" ng-disabled="show" ng-change="getSelfInventory()">
                                <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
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
                            <label class="required-label">Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm (PDF): </label>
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
                            <th>Tên hàng hóa</th>
                            <th>Model</th>
                            <th>Mã hàng hóa</th>
                            <th>ĐVT</th>
                            <th>Vị trí</th>
                            <th>Lô</th>
                            <th>SL xuất</th>
                            <th>Đơn giá bán</th>
                            <th>Thành tiền bán</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="d in form.details">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle"><% d.product_name || d.product.product_name %></td>
                                <td class="v-align-middle"><% d.model_name || d.product.model_name %></td>
                                <td class="v-align-middle"><% d.code || d.product_code %></td>
                                <td class="v-align-middle"><% d.unit_name  %></td>
                                <td class="v-align-middle"><% d.position_code || d.position.code %></td>
                                <td class="v-align-middle"><% d.import_lot.lot_number || d.lot_number %></td>
                                <td class="v-align-middle"><% d.qty %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="d.price" disabled />
                                </td>
                                <td class="v-align-middle"><% d.amount_price | number %></td>
                            </tr>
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
