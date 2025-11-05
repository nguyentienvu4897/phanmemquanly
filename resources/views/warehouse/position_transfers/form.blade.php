<style>
    .invalid {
        background-color: #ecc8c8;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn kho</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.warehouse_id" ng-disabled="form.id || form.disabled_position">
                                <option value="">Chọn kho</option>
                                <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.warehouse_id">
                                    <% w.name %>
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
                            <label>Ghi chú</label>
                            <span class="text-danger">(*)</span>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <div class="form-group">
                            <label>File đính kèm (PDF): </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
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
                                <div class="document-item">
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
                            <th>Tên hàng hóa</th>
                            <th>Model</th>
                            <th>Mã hàng hóa</th>
                            <th>Đơn vị tính</th>
                            <th>Vị trí xuất</th>
                            <th>Lô xuất</th>
                            <th>SL tồn</th>
                            <th>Vị trí nhập</th>
                            <th>SL</th>
                            <th class="text-center v-align-middle">
                                <button class="btn btn-link text-success p-0" type="button"
                                    ng-click="searchProduct(getOptions())" ng-disabled="!form.warehouse_id">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products" ng-class="{'invalid': product.is_invalid}">
                                <td><% $index + 1 %></td>
                                <td><% product.product_name || product.product.name %></td>
                                <td><% product.model.name || product.product.model.name %></td>
                                <td><% product.code || product.product.code %></td>
                                <td>
                                    <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id" ng-disabled="form.disabled_position">
                                        <option value="">Chọn đơn vị</option>
                                        <option ng-repeat="u in product.units" ng-value="u.unit_id" ng-selected="product.unit_id == u.unit_id">
                                            <% u.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['products.' + $index + '.unit_id']">
                                        <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control position-input" placeholder="Chọn vị trí..."
                                            value="<% product.from_position.code %>" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-secondary" ng-disabled="form.disabled_position" type="button"  ng-click="selectPosition(product, product.product_id, product.unit_id, form.warehouse_id, 'export')">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $index + '.from_position_id'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control position-input" placeholder="Chọn lô..."
                                            value="<% product.import_lot.lot_number %>" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-secondary" type="button" ng-disabled="!product.from_position || !product.from_position.id || form.disabled_position"
                                                ng-click="selectImportLot(product, product.product_id, product.unit_id, product.from_position.id)">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $index + '.from_lot_id'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span ng-class="{'text-danger font-weight-bold': product.is_invalid}">
                                        <% product.unit_display_qty || '-' %>
                                    </span>
                                </td>
                                <td>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control position-input" placeholder="Chọn vị trí..."
                                            value="<% product.to_position.code %>" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-secondary" type="button" ng-disabled="!product.from_position || !product.from_position.id"
                                                ng-click="selectPosition(product, product.product_id, product.unit_id, form.warehouse_id, 'import')">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $index + '.to_position_id'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control" ng-model="product.qty" ng-disabled="form.disabled_position">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-center v-align-middle">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeProduct($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-if="!form.products.length">
                                <td colspan="11">
                                    Chưa có hàng hóa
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
@include('partials.modals.selectPositionModal')
@include('partials.modals.selectImportLotModal')
