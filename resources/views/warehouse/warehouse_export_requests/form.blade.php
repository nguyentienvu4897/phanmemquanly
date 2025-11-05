<div class="row" ng-if="form.type != 9 && form.type != 10">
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
                    <div class="col-md-3" ng-if="form.type == 18">
                        <div class="form-group">
                            <label class="form-label required-label">Loại xuất <span class="text-danger">(*)</span></label>
                            <select class="form-control select2" ng-model="form.type" disabled>
                                <option value="">Loại yêu cầu</option>
                                <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                    <% type.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.type[0] %></strong>
                        </span>
                        </div>
                    </div>
                    <div ng-class="{'col-md-3': form.type == 18, 'col-md-4': form.type != 18}">
                        <div class="form-group">
                            <label class="form-label">Chọn phiếu yêu cầu xuất hàng <span class="text-danger">(*)</span></label>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchProductExportRequest.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Yêu cầu xuất hàng..."
                                    value="<% form.parent.code %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="clearParent()" ng-disabled="form.id">
                                        <i class="fa fa-remove"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['product_export_request_id']">
                                <strong><% errors['product_export_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div ng-class="{'col-md-3': form.type == 18, 'col-md-4': form.type != 18}">
                        <div class="form-group">
                            <label>Người yêu cầu:</label>
                            <input type="text" class="form-control" value="<% form.parent.employee_create.info.fullname %>" disabled>
                        </div>
                    </div>
                    <div ng-if="form.type == 18" ng-class="{'col-md-3': form.type == 18, 'col-md-4': form.type != 18}">
                        <div class="form-group">
                            <label class="form-label">Kho xuất</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="form.warehouse_id" ng-change="updateStock(form)" ng-disabled="!form.can_change_warehouse">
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
                    <div class="col-md-6" ng-if="form.type == 18">
                        <div class="form-group">
                        <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type == 18">
                        <div class="form-group custom-group">

                            <label class="form-label">File đính kèm: </label>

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
                                           accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="document<% $index %>" name="attachments[]">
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
                    <!-- <div class="col-md-6">
                        <div class="form-group"><b>Ngày lập:</b> <% form.created_time %></div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group"><b>Người lập:</b> <% form.creator %></div>
                    </div> -->
                </div>
                <div class="row" ng-if="form.has_contract">
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Hợp đồng: </b> <span ng-if="form.parent.contract.link" ng-bind-html="trustAsHtml(form.parent.contract.link)"></span><span ng-if="form.parent.firm_contract.link" ng-bind-html="trustAsHtml(form.parent.firm_contract.link)"></span><span ng-if="form.parent.wr_service_contract.link" ng-bind-html="trustAsHtml(form.parent.wr_service_contract.link)"></span>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.has_customer">
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Mã khách hàng: </b><% form.parent.customer.code || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Khách hàng: </b><% form.customer_name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Số điện thoại: </b><% form.customer_mobile || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Địa chỉ: </b><% form.customer_address || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.customer_type == 2">
                        <div class="form-group">
                            <b>Người liên hệ: </b><% form.customer_contact_name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.customer_type == 2">
                        <div class="form-group">
                            <b>Điện thoại liên hệ: </b><% form.customer_contact_phone || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Điạ chỉ giao hàng: </b><% form.delivery_place || '_____' %>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row" ng-if="form.type != 18">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Kho xuất</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="form.warehouse_id" ng-change="updateStock(form)" ng-disabled="!form.can_change_warehouse">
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
                    <div class="col-md-6" ng-if="form.is_warehouse_transfer">
                        <div class="form-group">
                            <label class="form-label">Kho nhập</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="form.import_warehouse_id" disabled>
                                <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="form.import_warehouse_id == w.id">
                                    <% w.code %> - <% w.name %>
                                </option>
                            </select>
                        </div>
                    </div>
					<div class="col-md-6" ng-if="form.type == 12">
						<div class="form-group">
							<label class="form-label">Khách hàng</label>
							<input class="form-control" value="<% form.customer_name %>" disabled>
						</div>
					</div>

                    <div class="col-md-6" ng-if="form.type != 18">
                        <div class="form-group">
                            <label class="form-label"></label>
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" ng-checked="form.bear_the_shipping == 1"
                                           id="bear_the_shipping" ng-model="form.bear_the_shipping">
                                    <label class="border-checkbox-label m-0" for="bear_the_shipping">KD chịu vận chuyển</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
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
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                        <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                           ng-class="{'active': form.active_product == $index}" >
                            <% tab.name %>
                        </a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#phu_kien"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('phu_kien')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('phu_kien')" title="Vui lòng kiểm tra lại mục này"></i> Phụ kiện đi kèm <span class="text-danger">(*)</span>
                        </a>
                    </li> -->
                    <li class="nav-item" ng-if="form.type != 18">
                        <a class="nav-link" data-toggle="tab" href="#tong_hop" role="tab" aria-expanded="false">
                            Danh sách tổng hợp
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom" ng-if="form.parent.id">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Cần xuất</th>
                                    <th style="min-width: 250px">Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>SL được xuất</th>
                                    <th ng-if="form.can_export_prepick">SL đang giữ</th>
                                    <th>SL đề nghị</th>
                                    <th>Đơn vị tính</th>
                                    <th>Hình ảnh tham khảo</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products" ng-class="{'disabled': !product.need_export, 'invalid': (!product.can_export || product.invalidQty )}">
                                        <td class="v-align-middle text-center"><% $index + 1 %></td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="product<% $index %>" ng-model="product.need_export">
                                                    <label class="border-checkbox-label m-0" for="product<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="v-align-middle"><% product.product_name %></td>
                                        <td class="v-align-middle"><% product.model_name %></td>
                                        <td class="v-align-middle"><% product.code %></td>
                                        <td class="v-align-middle"><% product.brand_name %></td>
                                        <td class="v-align-middle text-center"><% product.can_export_qty | numberOrHyphen %></td>
                                        <td class="v-align-middle text-center" ng-if="form.can_export_prepick">
                                            <% product.prepick_qty | numberOrHyphen %>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control short-quantity" ng-model="product.qty" ng-disabled="!product.need_export">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                                <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                            </span>

                                        </td>
                                        <td class="v-align-middle"><% product.unit_name %></td>
                                        <td class="text-center">
                                            <img width="50" height="50" ng-src="<% product.avatar %>">
                                        </td>
                                    </tr>

                                    <tr ng-if="form.products.length">
                                        <td colspan="6" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-center"><b><% form.sum_can_export | numberOrHyphen %></b></td>
                                        <td class="text-center" ng-if="form.can_export_prepick"><b><% form.sum_prepick | numberOrHyphen %></b></td>
                                        <td class="text-center"><b><% form.sum_qty | numberOrHyphen %></b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Cần xuất</th>
                                    <th style="min-width: 250px">Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>SL được xuất</th>
                                    <th ng-if="form.can_export_prepick">SL đang giữ</th>
                                    <th>SL đề nghị</th>
                                    <th>Đơn vị tính</th>
                                    <th>Hình ảnh tham khảo</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="product in tab.products" ng-class="{'disabled': !product.need_export, 'invalid': (!product.can_export || product.contract_product.invalidQty)}">
                                    <td class="v-align-middle text-center"><% $index + 1 %></td>
                                    <td class="v-align-middle text-center">
                                        <div class="border-checkbox-section">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="tab_product_<% $parent.$index %>_<% $index %>"
                                                       ng-model="product.need_export">
                                                <label class="border-checkbox-label m-0" for="tab_product_<% $parent.$index %>_<% $index %>"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="v-align-middle"><% product.contract_product.product_name %></td>
                                    <td class="v-align-middle"><% product.contract_product.model_name %></td>
                                    <td class="v-align-middle"><% product.contract_product.code %></td>
                                    <td class="v-align-middle"><% product.contract_product.brand_name %></td>
                                    <td class="v-align-middle text-center"><% product.contract_product.can_export_qty | numberOrHyphen %></td>
                                    <td class="v-align-middle text-center" ng-if="form.can_export_prepick">
                                        <% product.contract_product.prepick_qty | numberOrHyphen %>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control short-quantity" type="text" only-number decimal-upto="2" ng-model="product.qty" ng-disabled="!product.need_export">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                                <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                            </span>
                                    </td>
                                    <td class="v-align-middle"><% product.contract_product.unit_name %></td>
                                    <td class="text-center">
                                        <img width="50" height="50" ng-src="<% product.contract_product.avatar %>">
                                    </td>
                                </tr>
                                <tr ng-if="form.products.length">
                                    <td colspan="6" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-center"><b><% tab.sum_can_export | numberOrHyphen %></b></td>
                                    <td class="text-center" ng-if="form.can_export_prepick"><b><% tab.sum_prepick | numberOrHyphen %></b></td>
                                    <td class="text-center"><b><% tab.sum_qty | numberOrHyphen %></b></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div ng-if="!form.parent.id">Chưa chọn phiếu yêu cầu</div>
                <div ng-if="form.parent.id && loading.product">
                    <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                </div>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="row" ng-if="form.type == 9">
    <div class="col-md-12">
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
                        <div class="form-group">
                            <label>Phiếu yêu cầu xuất ghép</label>
                            <span class="text-danger">(*)</span>
                            <div class="form-control">
                                <a target="_blank" href="/admin/warehouse/join_export_requests/<% form.join_export_request.id %>/show">
                                    <% form.join_export_request.code %>
                                </a>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.join_export_request_id">
                                <strong><% errors.join_export_request_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kho xuất</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="form.warehouse_id" ng-change="updateStock(form)">
                                <option value="">Chọn kho</option>
                                <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
                                    <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.warehouse_id">
                                <strong><% errors.warehouse_id[0] %></strong>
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
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                            Hàng hóa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tong_hop" role="tab" aria-expanded="false">
                            Danh sách tổng hợp
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Hàng cần ghép</th>
                                    <th rowspan="2">Cần</th>
                                    <th rowspan="2">Đơn vị tính</th>
                                    <th colspan="2">Công thức</th>
                                </tr>
                                <tr>
                                    <th>Nguyên vật liệu</th>
                                    <th>Số lượng</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.join_export_request.products">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <div><% product.product_name %></div>
                                            <b>Model: </b> <% product.model_name %><br>
                                            <b>Mã: </b> <% product.code %><br>
                                            <b>Thương hiệu: </b> <% product.brand_name %><br>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle text-center">
                                            <% product.qty | number %>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <% product.unit_name %>
                                        </td>
                                        <td colspan="2" class="p-0"></td>
                                    </tr>
                                    <tr ng-repeat="rp in product.recipe_products">
                                        <td>
                                            <div><% rp.product_name || rp.product.name %></div>
                                            <b>Model: </b> <% rp.model_name || rp.model.name %><br>
                                            <b>Mã: </b> <% rp.code %><br>
                                        </td>
                                        <td>
                                            <% rp.qty %>
                                            <% rp.unit_name %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tong_hop">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th style="min-width: 250px">Tên hàng hóa</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Đơn vị tính</th>
                                    <th>Tồn</th>
                                    <th>Yêu cầu xuất</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="p in form.products" ng-class="{'invalid': p.can_export_qty < p.qty}">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% p.product_name %></td>
                                        <td><% p.code %></td>
                                        <td><% p.unit_name %></td>
                                        <td class="text-center"><% p.can_export_qty | numberOrHyphen %></td>
                                        <td class="text-center"><% p.qty | numberOrHyphen %></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row" ng-if="form.type == 10">
    <div class="col-md-12">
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
                        <div class="form-group">
                            <label>Phiếu yêu cầu xuất tách</label>
                            <span class="text-danger">(*)</span>
                            <div class="form-control">
                                <a target="_blank" href="/admin/warehouse/split_export_requests/<% form.split_export_request.id %>/show">
                                    <% form.split_export_request.code %>
                                </a>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.split_export_request_id">
                                <strong><% errors.split_export_request_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kho xuất</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="form.warehouse_id" ng-change="updateStock(form)">
                                <option value="">Chọn kho</option>
                                <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
                                    <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.warehouse_id">
                                <strong><% errors.warehouse_id[0] %></strong>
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
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                            Hàng hóa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tong_hop" role="tab" aria-expanded="false">
                            Danh sách tổng hợp sau khi tách
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Hàng cần tách</th>
                                    <th rowspan="2">Đơn vị tính</th>
                                    <th rowspan="2">Cần</th>
                                    <th rowspan="2">Tồn</th>
                                    <th colspan="2">Công thức</th>
                                </tr>
                                <tr>
                                    <th>Nguyên vật liệu</th>
                                    <th>Số lượng</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.split_export_request.products" ng-class="{'invalid': product.qty > product.can_export_qty}">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <div><% product.product_name %></div>
                                            <b>Model: </b> <% product.model_name %><br>
                                            <b>Mã: </b> <% product.code %><br>
                                            <b>Thương hiệu: </b> <% product.brand_name %><br>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <% product.unit_name %>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle text-center">
                                            <% product.qty | numberOrHyphen %>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle text-center">
                                            <% product.can_export_qty | numberOrHyphen %>
                                        </td>
                                        <td colspan="2" class="p-0"></td>
                                    </tr>
                                    <tr ng-repeat="rp in product.recipe_products" ng-class="{'invalid': product.qty > product.can_export_qty}">
                                        <td>
                                            <div><% rp.product_name || rp.product.name %></div>
                                            <b>Model: </b> <% rp.model_name || rp.model.name %><br>
                                            <b>Mã: </b> <% rp.code %><br>
                                        </td>
                                        <td>
                                            <% rp.qty %>
                                            <% rp.unit_name %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tong_hop">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th style="min-width: 250px">Tên hàng hóa</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Đơn vị tính</th>
                                    <th>SL</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="p in form.split_export_request.all_products">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% p.product_name %></td>
                                        <td><% p.code %></td>
                                        <td><% p.unit_name %></td>
                                        <td class="text-center"><% p.qty | numberOrHyphen %></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
