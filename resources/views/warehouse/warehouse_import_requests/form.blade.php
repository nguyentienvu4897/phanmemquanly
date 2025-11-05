<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4><% form.type_name %></h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group" ng-if="form.type != 10">
                            <label class="form-label">Chọn phiếu yêu cầu nhập hàng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchProductImportRequest.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Yêu cầu nhập hàng..."
                                    value="<% form.product_import_request.code %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="clearParent()" ng-disabled="form.id">
                                        <i class="fa fa-remove"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['product_import_request_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group" ng-if="form.type == 10">
                            <label class="form-label">Phiếu yêu cầu xuất tách</label>
                            <span class="text-danger">(*)</span>
                            <input type="text" class="form-control"
                                value="<% form.split_export_request.code %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.product_import_request.id">
                        <div class="form-group">
                            <label>Người yêu cầu</label>
                            <input class="form-control" ng-value="form.product_import_request.employee_create.info.fullname" disabled>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.split_export_request">
                        <div class="form-group">
                            <label>Người yêu cầu</label>
                            <input class="form-control" ng-value="form.split_export_request.employee_create.info.fullname" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn kho nhập</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.warehouse_id">
                                <option value="">Chọn kho</option>
                                <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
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
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                           role="tab" aria-expanded="true"> Hàng hóa
                        </a>
                    </li>
                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                        <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true">
                            <% tab.name %>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border" ng-if="(form.product_import_request || form.split_export_request).id && form.products">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>Đơn vị tính</th>
                                    <th>SL đề nghị</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="product in form.products">
                                    <td><% $index + 1 %></td>
                                    <td><% product.product_name %></td>
                                    <td><% product.model_name %></td>
                                    <td><% product.code %></td>
                                    <td><% product.brand_name %></td>
                                    <td><% product.unit_name %></td>
                                    <td class="text-center"><% product.qty %></td>
                                </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border" ng-if="(form.product_import_request || form.split_export_request).id && form.products">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>SL đề nghị</th>
                                    <th>Đơn vị tính</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="product in tab.products">
                                    <td><% $index + 1 %></td>
                                    <td><% product.contract_product.product_name %></td>
                                    <td><% product.contract_product.model_name %></td>
                                    <td><% product.contract_product.code %></td>
                                    <td><% product.contract_product.brand_name %></td>
                                    <td class="text-center"><% product.qty %></td>
                                    <td><% product.contract_product.unit_name %></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div ng-if="!form.product_import_request.id">Chưa chọn phiếu yêu cầu</div>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
