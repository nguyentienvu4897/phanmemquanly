<style>
    .invalid {
        background-color: #ecc8c8;
    }
    .basic-table {
        max-height: calc(100vh - 50px);
        width: 100%;
        overflow-x: scroll;
    }
    .basic-table .table {
        border-collapse: collapse;
        border-radius: 0.25em;
        margin-bottom: 0;
    }
    .basic-table th, .basic-table td {
        white-space: nowrap;
    }
    .basic-table thead{
        position: sticky;
        top: 0; /* Don't forget this, required for the stickiness */
        box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
        z-index: 3;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">

                    <div><% form.creator %> - <% form.created_time %></div>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại yêu cầu</label>
                            <select class="form-control" ng-model="form.type" ng-disabled="form.id">
                                <option value="">Loại yêu cầu</option>
                                <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                    <% type.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.type">
                                <strong><% errors.type[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                <input class="border-checkbox" type="checkbox" id="nhap_thang" ng-model="form.is_import_direct">
                                <label class="border-checkbox-label" for="nhap_thang">Nhập thẳng</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type == 99">
                        <div class="form-group custom-group">
                            <label class="form-label">Chọn nhà cung cấp</label>
                            <select class="form-control select2-dynamic" ng-model="form.supplier_id">
                                <option value="">Chọn nhà cung cấp</option>
                                <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                                    <% s.code %> - <% s.fullname %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type == 99">
                        <div class="form-group custom-group">
                            <label class="form-label">Chọn nhân viên</label>
                            <select class="form-control select2-dynamic" ng-model="form.employee_id">
                                <option value="">Chọn nhân viên</option>
                                <option ng-repeat="s in form.employees" ng-value="s.id" ng-selected="s.id == form.employee_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['employee_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 1 || form.type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chọn phiếu báo hàng về</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Phiếu báo hàng về..."
                                    value="<% form.product_arrived_notify.code %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchProductArrivedNotify.open()" ng-disabled="mode">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['product_arrived_notify_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Hợp đồng</label>
                            <div class="form-control" ng-if="form.product_arrived_notify.inland_code">
                                <a target="_blank" href="/admin/orders/inland_buy_contracts/<% form.product_arrived_notify.inland_id %>/show">
                                    <% form.product_arrived_notify.inland_code  %>
                                </a>
                            </div>
                            <input class="form-control" ng-if="!form.product_arrived_notify.inland_code" value="" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <input class="form-control" value="<% form.product_arrived_notify.supplier_code %> - <% form.product_arrived_notify.supplier_name %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type == 12">
                        <div class="form-group custom-group">
                            <label class="form-label required-label" style="left: 40px;">Chọn phiếu báo hàng về</label>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchInlandProductArrivedNotify.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Phiếu báo hàng về..."
                                    value="<% form.inland_product_arrived_notify.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['inland_product_arrived_notify_id']">
                                <strong><% errors['inland_product_arrived_notify_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type == 13">
                        <div class="form-group custom-group">
                            <label class="form-label required-label" style="left: 40px;">Chọn phiếu báo hàng về</label>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchRuleInlandProductArrivedNotify.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Phiếu báo hàng về..."
                                    value="<% form.rule_inland_product_arrived_notify.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['rule_inland_product_arrived_notify_id']">
                                <strong><% errors['rule_inland_product_arrived_notify_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 15">
                        <div class="form-group custom-group">
                            <label class="form-label required-label" style="left: 40px;">Chọn phiếu báo hàng về</label>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchInlandProductArrivedNew.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <div class="form-control p-1">
                                    <a target="_blank" href="/admin/orders/inland_product_arrived_news/<% form.inland_product_arrived_new.id %>/show">
                                        <% form.inland_product_arrived_new.code %>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['inland_product_arrived_new_id']">
                                <strong><% errors['inland_product_arrived_new_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 15">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hợp đồng mua</label>
                            <div class="form-control">
                                <a target="_blank" href="/admin/orders/inland_buy_contract_new/<% form.inland_product_arrived_new.inland_buy_contract_new_id %>/show">
                                    <% form.inland_product_arrived_new.inland_buy_contract_new_code %>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type == 16">
                        <div class="form-group custom-group">
                            <label class="form-label required-label" style="left: 40px;">Chọn yêu cầu sản xuất</label>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchManufactureRequirement.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <div class="form-control p-1">
                                    <a target="_blank" href="/admin/sale/zt-manufacture-requirements/<% form.ztec_manufacture_requirement.id %>">
                                        <% form.ztec_manufacture_requirement.code %>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['ztec_manufacture_requirement_id']">
                                <strong><% errors['ztec_manufacture_requirement_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 16">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hợp đồng</label>
                            <div class="form-control">
                                <a target="_blank" href="/admin/sale/zt-principle-orders/<% form.ztec_manufacture_requirement.firm_contract_id %>">
                                    <% form.ztec_manufacture_requirement.firm_contract_code | stringOrHyphen %>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" ng-if="form.type == 9">
                        <div class="form-group custom-group">
                            <label class="form-label required-label" style="left: 40px;">Chọn phiếu yêu cầu xuất bán hàng mượn</label>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchBorrowSellRequest.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Phiếu yêu cầu xuất bán hàng mượn..."
                                    value="<% form.borrow_sell_request.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['borrow_sell_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type == 3 || form.type == 4 || form.type == 14 || form.type == 99">
                        <div class="form-group custom-group">
                            <label class="form-label required-label" style="left: 40px">Chọn phiếu yêu cầu xuất hàng</label>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchProductExportRequest.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Yêu cầu xuất hàng..."
                                    value="<% form.product_export_request.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['product_export_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="(form.type == 4 || form.type == 9)">
                        <div class="form-group custom-group">
                            <label class="form-label">Hợp đồng</label>
                            <div class="input-group margin-bottom-10">
                                <input ng-if="form.type == 4" type="text" class="form-control" value="<% form.product_export_request.contract_code %>" disabled>
                                <input ng-if="form.type == 9" type="text" class="form-control" value="<% form.borrow_sell_request.contract_code %>" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="(form.type == 4 || form.type == 9)">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày xuất</label>
                            <div class="input-group margin-bottom-10">
                                <input ng-if="form.type == 4" type="text" class="form-control" value="<% form.product_export_request.date_accounting %>" disabled>
                                <input ng-if="form.type == 9" type="text" class="form-control" value="<% form.borrow_sell_request.date_accounting %>" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.supplier_id && form.type != 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <select class="form-control select2-dynamic" ng-model="form.supplier_id" disabled>
                                <option value="">Chọn nhà cung cấp</option>
                                <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                                    <% s.code %> - <% s.fullname %>
                                </option>
                            </select>
                        </div>
                    </div>
					<div class="col-md-6" ng-if="form.type == 14">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <div class="input-group mb-0">
								<input type="text" class="form-control" placeholder="Khách hàng"
									ng-value="form.customer.fullname" disabled>
								<span class="input-group-btn">
									<button class="btn btn-default" type="button" ng-click="addCustomers()">
										<i class="fa fa-search"></i>
									</button>
								</span>
							</div>
							<span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['customer_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.customer && form.type != 14">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.customer.code %> - <% form.customer.fullname %>" disabled>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="!form.is_import_direct">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chọn kho nhập</label>
                            <select class="form-control select2-dynamic" ng-model="form.warehouse_id">
                                <option value="">Chọn kho</option>
                                <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.warehouse_id">
                                    <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['warehouse_id'][0] %></strong>
                            </span>
                        </div>
                    </div>


                    <div class="col-md-3" ng-if="form.has_delivery && !form.is_import_direct">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Vận chuyển</label>
                            <select class="form-control" ng-model="form.transition_type">
                                <option value="">Chọn đối tượng vận chuyển</option>
                                <option ng-repeat="t in transition_types" value="<% t.id %>" ng-selected="t.id == form.transition_type">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.transition_type">
                                <strong><% errors.transition_type[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.has_delivery && form.transition_type == 2 && !form.is_import_direct">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số km dự kiến</label>
                            <input type="number" class="form-control" ng-model="form.total_km_expected" min="1">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['total_km_expected']">
                                <strong><% errors['total_km_expected'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                        <label class="form-label">Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <hr>
                        <div class="form-group custom-group">
                            <label>File đính kèm: </label>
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
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa
                        </a>
                    </li>
                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                        <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                           ng-class="{'active': form.active_product == $index}" >
                            <% tab.name %>
                        </a>
                    </li>
                    <li class="nav-item" ng-if="form.is_foreign">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi_ncc"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi_ncc')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi_ncc')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí NCC <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-if="form.is_foreign">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi_quoc_te"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi_quoc_te')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi_quoc_te')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí quốc tế
                        </a>
                    </li>

                    <li class="nav-item" ng-if="form.is_foreign">
                        <a class="nav-link" data-toggle="tab" href="#phan_bo"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('phan_bo')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('phan_bo')" title="Vui lòng kiểm tra lại mục này"></i> Phân bổ chi phí tính thuế <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-if="form.type == 2 || form.type == 16 || form.type == 15">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi_hop_dong"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi_hop_dong')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi_hop_dong')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí HĐ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi_noi_dia" ng-if="form.has_inland_cost"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi_noi_dia')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi_noi_dia')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí nội địa
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div ng-if="form.type == 2">
                            <div ng-if="form.product_arrived_notify && form.product_arrived_notify.id">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" style="width: 250px">Tên hàng hóa</th>
                                            <th rowspan="2">Mã hàng</th>
                                            <th rowspan="2">Model</th>
                                            <th rowspan="2">DVT</th>
                                            <th rowspan="2">SL</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th rowspan="2">Thành tiền</th>
                                            <th colspan="2">VAT</th>
                                        </tr>
                                        <tr>
                                            <th>%</th>
                                            <th>Số tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products" ng-class="{'disabled': product.qty == 0}">
                                            <td><% $index + 1 %></td>
                                            <td><% product.product_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.model_name %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-right"><% product.qty | number %></td>
                                            <td class="text-right"><% product.supplier_price | number:0 %></td>
                                            <td class="text-right"><% product.total_exchanged_price | number:0%></td>
                                            <td class="text-right"><% product.vat_percent | number:0 %></td>
                                            <td class="text-right"><% product.vat_cost | number:0 %></td>
                                        </tr>
                                        <tr ng-if="form.products.length">
                                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-right"><b><% form.sum_qty %></b></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><b><% form.sum_amount | number:0 %></b></td>
                                            <td></td>
                                            <td class="text-right"><b><% form.vat_cost | number:0 %></b></td>
                                        </tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="10">Không có hàng hóa</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div ng-if="!form.product_arrived_notify || !form.product_arrived_notify.id">
                                Chưa chọn phiếu báo hàng về
                            </div>
                            <div class="card-block" ng-if="form.product_arrived_notify && form.product_arrived_notify.id">
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng chi phí trước thuế</b>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.sum_amount | number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right ">
                                        <b>VAT</b>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.vat_cost | number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng sau thuế</b>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.sum_amount_after_vat | number %>" type="text" disabled/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div ng-if="form.type == 13">
                            <div ng-if="form.rule_inland_product_arrived_notify_id">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Thương hiệu</th>
                                        <th>Số lượng</th>
                                        <th>Đơn vị tính</th>
                                        <th>Giá NCC</th>
                                        <th>Thành tiền</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products" ng-class="{'disabled': product.qty == 0}">
                                            <td><% $index + 1 %></td>
                                            <td><% product.product_name %></td>
                                            <td><% product.model_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.brand_name %></td>
                                            <td>
                                                <input class="form-control short-quantity" type="number" ng-model="product.qty">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                                    <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                                </span>
                                            </td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-right"><% product.supplier_price | number %></td>
                                            <td class="text-right"><% product.total_exchanged_price | number %></td>
                                        </tr>
                                        <tr ng-if="form.products.length">
                                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-center"><b><% form.sum_qty %></b></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"></td>
                                            <td class="text-right"><b><% form.sum_amount | number %></b></td>
                                        </tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="9">Không có hàng hóa</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div ng-if="!form.rule_inland_product_arrived_notify_id">
                                Chưa chọn phiếu báo hàng về
                            </div>
                        </div>
                        <div ng-if="form.type == 15">
                            <div ng-if="form.inland_product_arrived_new_id">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Tên hàng hóa</th>
                                        <th rowspan="2">Model</th>
                                        <th rowspan="2">Mã hàng hóa</th>
                                        <th rowspan="2">ĐVT</th>
                                        <th rowspan="2">SL về</th>
                                        <th rowspan="2">SL</th>
                                        <th rowspan="2">Đơn giá</th>
                                        <th rowspan="2">Thành tiền</th>
                                        <th colspan="2">VAT</th>
                                    </tr>
                                    <tr>
                                        <th>%</th>
                                        <th>Số tiền</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products" ng-class="{'disabled': product.qty == 0}">
                                            <td><% $index + 1 %></td>
                                            <td><% product.product_name %></td>
                                            <td><% product.model_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.unit_name %></td>
                                            <td><% product.arrived_qty %></td>
                                            <td>
                                                <input class="form-control short-quantity" type="number" ng-model="product.qty">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                                    <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right"><% product.supplier_price | number:0 %></td>
                                            <td class="text-right"><% product.total_exchanged_price | number:0 %></td>
                                            <td class="text-right"><% product.vat_percent | number:0 %></td>
                                            <td class="text-right"><% product.vat_cost | number:0 %></td>
                                        </tr>
                                        <tr ng-if="form.products.length">
                                            <td colspan="6" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-center"><b><% form.sum_qty %></b></td>
                                            <td class="text-center"></td>
                                            <td class="text-right"><b><% form.sum_amount | number:0 %></b></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr ng-if="form.products.length">
                                            <td colspan="6" class="text-center"><b>VAT</b></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"></td>
                                            <td class="text-right"><b><% form.vat_cost | number:0 %></b></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr ng-if="form.products.length">
                                            <td colspan="6" class="text-center"><b>Tổng sau thuế</b></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"></td>
                                            <td class="text-right"><b><% form.sum_amount_after_vat | number:0 %></b></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="10">Không có hàng hóa</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div ng-if="!form.inland_product_arrived_new_id">
                                Chưa chọn phiếu báo hàng về
                            </div>
                        </div>
                        <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 4">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Thương hiệu</th>
                                <th>SL xuất</th>
                                <th>Đã trả</th>
                                <th>SL trả</th>
                                <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Giá niêm yết</th>

                                <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Đơn giá bán</th>
                                <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Thành tiền</th>
                                <th ng-if="form.has_rebate_price">Chiết khấu</th>
                                <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Giảm giá</th>
                                <th ng-if="form.is_settlement">Đơn giá mua đề xuất</th>
                                <th ng-if="form.is_settlement">Thành tiền mua đề xuất</th>
                                <th>Đơn vị tính</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="product in form.products" ng-class="{'disabled': product.qty == 0}">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td><% product.product_name %></td>
                                    <td><% product.model_name %></td>
                                    <td><% product.code %></td>
                                    <td><% product.brand_name %></td>
                                    <td class="text-center"><% product.exported_qty | number %></td>
                                    <td class="text-center"><% product.returned_qty | number %></td>
                                    <td style="width: 100px">
                                        <input class="form-control text-center" type="number" ng-model="product.qty" ng-disabled="form.tabs.length">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                            <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.price | number:0 %></td>

                                    <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.price_after_extra | number:0 %></td>
                                    <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.total_amount_after_extra | number:0 %></td>
                                    <td class="text-center" ng-if="form.has_rebate_price"><% product.rebate_price | number:0 %></td>
                                    <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% (product.discount_price) | number:0 %></td>
                                    <td class="text-center" ng-if="form.is_settlement">
                                        <input type="text" class="form-control text-right" ng-model="product.price_buy" />
                                    </td>
                                    <td class="text-center" ng-if="form.is_settlement">
                                        <% product.amount_price_buy | number:0 %>
                                    </td>
                                    <td><% product.unit_name %></td>
                                </tr>
                                <tr ng-if="form.vat_percent > 0 && form.product_export_request.type != 2 && form.product_export_request.type != 8">
                                    <td class="text-center" colspan="5"><b>Thành tiền</b></td>
                                    <td colspan="3"></td>
                                    <td colspan="2"></td>
                                    <td class="text-center"><b><% form.sum_amount_after_extra | number %></b></td>
                                    <td class="text-center" colspan="2"></td>
                                    <td class="text-center" ng-if="form.is_settlement"></td>
                                    <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.vat_percent > 0 && form.product_export_request.type != 2 && form.product_export_request.type != 8">
                                    <td class="text-center" colspan="5"><b>VAT(<% form.vat_percent %>%)</b></td>
                                    <td colspan="3"></td>
                                    <td colspan="2"></td>
                                    <td class="text-center"><b><% form.sum_amount_after_extra_vat | number %></b></td>
                                    <td class="text-center" colspan="2"></td>
                                    <td class="text-center" ng-if="form.is_settlement"></td>
                                    <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_vat | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.products.length && form.product_export_request.type != 2 && form.product_export_request.type != 8">
                                    <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-center"><b><% form.sum_exported %></b></td>
                                    <td class="text-center"><b><% form.sum_returned %></b></td>
                                    <td class="text-center"><b><% form.sum_qty %></b></td>
                                    <td class="text-center" colspan="2"></td>
                                    <td class="text-center"><b><% form.sum_amount_after_extra_after_vat | number %></b></td>
                                    <td class="text-center" colspan="2"></td>
                                    <td class="text-center" ng-if="form.is_settlement"></td>
                                    <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_after_vat | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.sale_invoice > 0 && form.product_export_request.type != 2 && form.product_export_request.type != 8 && !form.has_rebate_price">
                                    <td colspan="5" class="text-center"><b>Giảm giá (<% form.sale_invoice_percent | numberOrHyphen %>%)</b></td>
                                    <td colspan="3"></td>
                                    <td colspan="3"></td>
                                    <td class="text-center"><b><% (form.sum_amount_after_extra * form.sale_invoice / form.cost_after_commission) | number:0 %></b></td>
                                </tr>

                                <tr ng-if="form.has_rebate_price && form.rebate_price > 0">
                                    <td colspan="5" class="text-center"><b>Chiết khấu</b></td>
                                    <td colspan="3"></td>
                                    <td colspan="2"></td>
                                    <td class="text-center"><b><% form.rebate_price | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.has_rebate_price && form.sale_invoice > 0">
                                    <td colspan="5" class="text-center"><b>Giảm giá</b></td>
                                    <td colspan="3"></td>
                                    <td colspan="2"></td>
                                    <td class="text-center"><b><% form.sale_invoice | number:0 %></b></td>
                                </tr>

                                <tr ng-if="!form.products.length">
                                    <td colspan="9">Không có hàng hóa</td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 3">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Thương hiệu</th>
                                <th>SL mượn</th>
                                <th>Đã trả</th>
                                <th>SL trả</th>
                                <th>Đơn vị tính</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="product in form.products" ng-class="{'disabled': product.qty == 0, 'invalid': product.borrow_invalid}">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td><% product.product_name %></td>
                                    <td><% product.model_name %></td>
                                    <td><% product.code %></td>
                                    <td><% product.brand_name %></td>
                                    <td class="text-center"><% product.display_exported_qty | number %></td>
                                    <td class="text-center"><% product.display_returned_qty | number %></td>
                                    <td style="width: 150px">
                                        <input class="form-control" type="number" ng-model="product.qty">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                            <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                        </span>
                                    </td>
                                    <td style="width: 150px">
                                        <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                            <option value="">Chọn đơn vị</option>
                                            <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['products.' + $index + '.unit_id']">
                                            <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                <tr ng-if="!form.products.length">
                                    <td colspan="9">Không có hàng hóa</td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 9">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Thương hiệu</th>
                                <th>SL xuất</th>
                                <th>Đã trả</th>
                                <th>SL trả</th>
                                <th>Giá niêm yết</th>
                                <th ng-if="form.has_rebate_price">Chiết khấu</th>
                                <th>Giảm giá</th>
                                <th>Đơn giá bán</th>
                                <th>Thành tiền</th>
                                <th ng-if="form.is_settlement">Đơn giá mua</th>
                                <th ng-if="form.is_settlement">Thành tiền mua</th>
                                <th>Đơn vị tính</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="product in form.products" ng-class="{'disabled': product.qty == 0, 'invalid': product.borrow_sell_invalid}">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td><% product.product_name %></td>
                                    <td><% product.model_name %></td>
                                    <td><% product.code %></td>
                                    <td><% product.brand_name %></td>
                                    <td class="text-center"><% product.exported_qty | number %></td>
                                    <td class="text-center"><% product.returned_qty | number %></td>
                                    <td style="width: 100px">
                                        <input class="form-control" type="number" ng-model="product.qty" ng-disabled="form.tabs.length">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                            <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center"><% product.price | number:0 %></td>
                                    <td class="text-center" ng-if="form.has_rebate_price"><% product.rebate_price | number:0 %></td>
                                    <td class="text-center"><% (product.discount_price) | number:0 %></td>
                                    <td class="text-center"><% product.price_after_extra | number:0 %></td>
                                    <td class="text-center"><% product.total_amount_after_extra | number:0 %></td>
                                    <td class="text-center" ng-if="form.is_settlement">
                                        <input type="text" class="form-control text-right" ng-model="product.price_buy" />
                                    </td>
                                    <td class="text-center" ng-if="form.is_settlement">
                                        <% product.amount_price_buy | number:0 %>
                                    </td>
                                    <td><% product.unit_name %></td>
                                </tr>
                                <tr ng-if="form.vat_percent > 0">
                                    <td class="text-center" colspan="5"><b>Thành tiền</b></td>
                                    <td colspan="3"></td>
                                    <td colspan="3"></td>
                                    <td class="text-center"><b><% form.sum_amount_after_extra | number %></b></td>
                                    <td class="text-center" ng-if="form.is_settlement"></td>
                                    <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.vat_percent > 0">
                                    <td class="text-center" colspan="5"><b>VAT(<% form.vat_percent %>%)</b></td>
                                    <td colspan="3"></td>
                                    <td colspan="3"></td>
                                    <td class="text-center"><b><% form.sum_amount_after_extra_vat | number %></b></td>
                                    <td class="text-center" ng-if="form.is_settlement"></td>
                                    <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_vat | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.products.length">
                                    <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-center"><b><% form.sum_exported %></b></td>
                                    <td class="text-center"><b><% form.sum_returned %></b></td>
                                    <td class="text-center"><b><% form.sum_qty %></b></td>
                                    <td class="text-center"></td>
                                    <td class="text-center"></td>
                                    <td class="text-center"></td>
                                    <td class="text-center"><b><% form.sum_amount_after_extra_after_vat | number %></b></td>
                                    <td class="text-center" ng-if="form.is_settlement"></td>
                                    <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_after_vat| number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.sale_invoice_percent">
                                    <td colspan="5" class="text-center"><b>Giảm giá (<% form.sale_invoice_percent | numberOrHyphen %>%)</b></td>
                                    <td colspan="3"></td>
                                    <td colspan="3"></td>
                                    <td class="text-center"><b><% (form.sum_amount_after_extra * form.sale_invoice / form.cost_after_commission) | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.has_rebate_price && form.rebate_price > 0">
                                    <td colspan="5" class="text-center"><b>Chiết khấu</b></td>
                                    <td colspan="3"></td>
                                    <td colspan="3"></td>
                                    <td class="text-center"><b><% form.rebate_price | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.has_rebate_price && form.sale_invoice > 0">
                                    <td colspan="5" class="text-center"><b>Giảm giá</b></td>
                                    <td colspan="3"></td>
                                    <td colspan="3"></td>
                                    <td class="text-center"><b><% form.sale_invoice | number:0 %></b></td>
                                </tr>
                                <tr ng-if="!form.products.length">
                                    <td colspan="9">Không có hàng hóa</td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 14 || form.type == 99">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Thương hiệu</th>
                                <th>Số lượng</th>
                                <th>Đơn vị tính</th>
                                <th>Giá NCC</th>
                                <th>Thành tiền</th>
                                <th class="text-center v-align-middle">
                                    <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="searchProduct()" ng-disabled="!form.type" ng-if="form.type != 16">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="product in form.products">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td><% product.product_name %></td>
                                    <td><% product.model.name || product.model_name %></td>
                                    <td><% product.code %></td>
                                    <td><% product.brand.name || product.brand_name %></td>
                                    <td style="width: 150px">
                                        <input class="form-control" type="number" ng-model="product.qty">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                        </span>
                                    </td>
                                    <td style="width: 150px">
                                        <select class="form-control select2-dynamic" ng-model="product.unit_id">
                                            <option value="">Chọn đơn vị</option>
                                            <option ng-repeat="u in product.units" ng-value="u.unit_id" ng-selected="product.unit_id == u.unit_id">
                                                <% u.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-right"><% product.supplier_price | number %></td>
                                    <td class="text-right"><% product.total_price | number %></td>
                                    <td class="text-center v-align-middle" ng-if="form.type != 16">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeProduct($index)" ng-disabled="!form.type">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="form.products.length">
                                    <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-center"><b><% form.sum_qty %></b></td>
                                    <td class="text-center"></td>
                                    <td><b>Tổng tiền</b></td>
                                    <td class="text-right"><% form.total_supplier_price | number %></td>
                                </tr>
                                <tr ng-if="!form.products.length">
                                    <td colspan="8">Không có hàng hóa</td>
                                </tr>
                            </tbody>
                        </table>
                        <div ng-if="form.type == 16">
                            <div ng-if="form.ztec_manufacture_requirement">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" style="width: 250px">Tên hàng hóa</th>
                                            <th rowspan="2">Mã hàng</th>
                                            <th rowspan="2">Model</th>
                                            <th rowspan="2">DVT</th>
                                            <th rowspan="2">SL</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th rowspan="2">Thành tiền</th>
                                            <th colspan="2">VAT</th>
                                        </tr>
                                        <tr>
                                            <th>%</th>
                                            <th>Số tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products" ng-class="{'disabled': product.qty == 0}">
                                            <td><% $index + 1 %></td>
                                            <td><% product.product_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.model_name %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-right"><% product.qty | number %></td>
                                            <td class="text-right"><% product.supplier_price | number:0 %></td>
                                            <td class="text-right"><% product.total_exchanged_price | number:0%></td>
                                            <td class="text-right"><% product.vat_percent | number:0 %></td>
                                            <td class="text-right"><% product.vat_cost | number:0 %></td>
                                        </tr>
                                        <tr ng-if="form.products.length">
                                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-right"><b><% form.sum_qty %></b></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><b><% form.sum_amount | number:0 %></b></td>
                                            <td></td>
                                            <td class="text-right"><b><% form.vat_cost | number:0 %></b></td>
                                        </tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="10">Không có hàng hóa</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div ng-if="!form.ztec_manufacture_requirement">
                                Chưa chọn yêu cầu sản xuất
                            </div>
                            <div class="card-block" ng-if="form.ztec_manufacture_requirement">
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng chi phí trước thuế</b>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.sum_amount | number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right ">
                                        <b>VAT</b>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.vat_cost | number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng sau thuế</b>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.sum_amount_after_vat | number %>" type="text" disabled/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['products'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                        <table class="table table-bordered no-more-tables table-head-border" ng-if="tab.products.length">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Thương hiệu</th>
                                <th>SL xuất</th>
                                <th>Đã trả</th>
                                <th>SL trả</th>
                                <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Giá niêm yết</th>
                                <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Giảm giá</th>
                                <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Đơn giá bán</th>
                                <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Thành tiền</th>
                                <th ng-if="form.is_settlement">Đơn giá mua đề xuất</th>
                                <th ng-if="form.is_settlement">Thành tiền mua đề xuất</th>
                                <th>Đơn vị tính</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="product in tab.products" ng-class="{'disabled': product.qty == 0, 'invalid': product.borrow_sell_invalid}">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% product.contract_product.product_name %></td>
                                <td><% product.contract_product.model_name %></td>
                                <td><% product.contract_product.code %></td>
                                <td><% product.contract_product.brand_name %></td>
                                <td class="text-center"><% product.exported_qty | number %></td>
                                <td class="text-center"><% product.returned_qty | number %></td>
                                <td style="width: 100px">
                                    <input class="form-control text-center" type="number" ng-model="product.qty">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                            <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                        </span>
                                </td>
                                <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.contract_product.price | number:0 %></td>
                                <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% (product.discount_price) | number:0 %></td>
                                <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.price_after_extra | number:0 %></td>
                                <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.total_amount_after_extra | number:0 %></td>
                                <td class="text-center" ng-if="form.is_settlement">
                                    <input type="text" class="form-control text-right" ng-model="product.contract_product.price_buy" />
                                </td>
                                <td class="text-center" ng-if="form.is_settlement">
                                    <% product.contract_product.amount_price_buy | number:0 %>
                                </td>
                                <td><% product.contract_product.unit_name %></td>
                            </tr>
                            <tr ng-if="!form.products.length">
                                <td colspan="9">Không có hàng hóa</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane p-0" id="chi_phi_ncc" ng-if="form.is_foreign">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Chi phí</th>
                                <th>Tổng giá trị (<% form.currency %>)</th>
                                <th>Đã phân bổ (<% form.currency %>)</th>
                                <th>Giá trị lần nhập này (<% form.currency %>)</th>
                                <th>File đính kèm</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.supplier_costs" ng-class="{'invalid': cost.is_invalid}">
                                    <td><% $index + 1 %></td>
                                    <td><% cost.name %></td>
                                    <td><% cost.total_value | number %></td>
                                    <td><% cost.allocated_value | number %></td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.value">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['supplier_costs.' + $index + '.value']">
                                            <strong><% errors['supplier_costs.' + $index + '.value'][0] %></strong>
                                        </span>
                                    </td>
                                    <td style="width: 150px">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="document-item">
                                                <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr ng-if="!form.supplier_costs.length">
                                    <td colspan="6">Không có chi phí</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane p-0" id="chi_phi_quoc_te" ng-if="form.is_foreign">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Chi phí <span class="text-danger">(*)</span></th>
                                <th>Giá trị <span class="text-danger">(*)</span></th>
                                <th>Đơn vị tiền <span class="text-danger">(*)</span></th>
                                <th>Tỉ giá <span class="text-danger">(*)</span></th>
                                <th>Giá trị (VNĐ)</th>
                                <th>File đính kèm <span class="text-danger">(*)</span></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.foreign_costs">
                                    <td><% $index + 1 %></td>
                                    <td>
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id">
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.cost_id']">
                                            <strong><% errors['foreign_costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.value">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.value']">
                                            <strong><% errors['foreign_costs.' + $index + '.value'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <select class="form-control select2-dynamic" ng-model="cost.currency">
                                            <option value="">Chọn đơn vị tiền</option>
                                            <option ng-repeat="c in currencies" ng-value="c" ng-selected="cost.currency == c">
                                                <% c %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.currency']">
                                            <strong><% errors['foreign_costs.' + $index + '.currency'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.exchange_rate" ng-if="cost.can_set_exchange_rate">
                                        <input class="form-control" type="text" value="1" disabled ng-if="!cost.can_set_exchange_rate">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.exchange_rate']">
                                            <strong><% errors['foreign_costs.' + $index + '.exchange_rate'][0] %></strong>
                                        </span>
                                    </td>
                                    <td><% cost.exchanged_value | number %></td>
                                    <td style="width: 150px">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="document-item m-0"
                                                title="<% cost.file_name ? cost.file_name : 'Chọn file' %>">
                                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="foreign_document<% $index %>" ng-if="!cost.file_name" title="Chọn file"></label>
                                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="foreign_document<% $index %>" ng-if="cost.file_name" title="Chọn file"></label>
                                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="foreign_document<% $index %>"><% cost.file_name ? cost.file_name : 'Chọn file' %></label>
                                                <input class="d-none foreign_attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="foreign_document<% $index %>">
                                            </div>
                                            <a href="<% cost.attachment %>" target="_blank" ng-if="cost.attachment && !cost._file_name"><small>Xem file</small></a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.attachment']">
                                            <strong><% errors['foreign_costs.' + $index + '.attachment'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeForeignCost($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.foreign_costs.length">
                                    <td colspan="8">Không có chi phí</td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <button class="btn btn-link p-0" ng-click="form.addForeignCost()">
                                            <i class="fa fa-plus"></i> Thêm chi phí
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['foreign_costs']">
                            <strong><% errors['foreign_costs'][0] %></strong>
                        </span>
                    </div>

                    <div class="tab-pane p-0 basic-table" id="chi_phi_noi_dia">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" style="min-width: 200px">Chi phí</th>
                                    <th rowspan="2" style="min-width: 200px" class="cost-cell">Giá trị trước VAT (VNĐ) <span class="text-danger">(*)</span></th>
                                    <th colspan="2">VAT</th>
                                    <th rowspan="2" class="cost-cell">Giá trị sau VAT (VNĐ)</th>
                                    <th rowspan="2" style="min-width: 350px">Nhà cung cấp <span class="text-danger">(*)</span></th>
                                    <th rowspan="2" style="min-width: 200px">Ghi chú</th>
                                    <th rowspan="2" style="min-width: 150px">File đính kèm <span class="text-danger">(*)</span></th>
                                    <th rowspan="2"></th>
                                </tr>
                                <tr>
                                    <th style="min-width: 100px">%</th>
                                    <th style="min-width: 100px">Giá trị</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.inland_costs">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td>
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id">
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['inland_costs.' + $index + '.cost_id']">
                                            <strong><% errors['inland_costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.value_before_vat">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['inland_costs.' + $index + '.value_before_vat']">
                                            <strong><% errors['inland_costs.' + $index + '.value_before_vat'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.vat_percent">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['inland_costs.' + $index + '.vat_percent']">
                                            <strong><% errors['inland_costs.' + $index + '.vat_percent'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-right"><% cost.vat_cost | number %></td>
                                    <td class="text-right"><% cost.value | number %></td>
                                    <td>
                                        <select class="form-control select2-dynamic supplier-chooser" ng-model="cost.supplier_id">
                                            <option value="">Chọn NCC</option>
                                            <option ng-repeat="t in form.suppliers" ng-value="t.id" ng-selected="cost.supplier_id == t.id">
                                                <% t.fullname %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['inland_costs.' + $index + '.supplier_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.note">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['inland_costs.' + $index + '.note']">
                                            <strong><% errors['inland_costs.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="document-item m-0"
                                                title="<% cost.file_name ? cost.file_name : 'Chọn file' %>">
                                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="inland_document<% $index %>" ng-if="!cost.file_name" title="Chọn file"></label>
                                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="inland_document<% $index %>" ng-if="cost.file_name" title="Chọn file"></label>
                                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="inland_document<% $index %>"><% cost.file_name ? cost.file_name : 'Chọn file' %></label>
                                                <input class="d-none inland_attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="inland_document<% $index %>">
                                            </div>
                                            <a href="<% cost.attachment %>" target="_blank" ng-if="cost.attachment && !cost._file_name"><small>Xem file</small></a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['inland_costs.' + $index + '.attachment']">
                                            <strong><% errors['inland_costs.' + $index + '.attachment'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeInlandCost($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.inland_costs.length">
                                    <td colspan="10">Không có chi phí</td>
                                </tr>
                                <tr>
                                    <td colspan="10" class="text-center">
                                        <button class="btn btn-link p-0" ng-click="form.addInlandCost()">
                                            <i class="fa fa-plus"></i> Thêm chi phí
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['inland_costs']">
                            <strong><% errors['inland_costs'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0 basic-table" id="chi_phi_hop_dong" ng-if="form.type == 15">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" style="min-width: 200px">Tên chi phí</th>
                                    <th rowspan="2" style="min-width: 200px" class="cost-cell">Giá trị <span class="text-danger">(*)</span></th>
                                    <th colspan="2">VAT</th>
                                    <th rowspan="2" class="cost-cell">Giá trị sau VAT (VNĐ)</th>
                                    <th rowspan="2"></th>
                                </tr>
                                <tr>
                                    <th style="min-width: 100px">%</th>
                                    <th style="min-width: 100px">Số tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.contract_costs">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td>
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id">
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['contract_costs.' + $index + '.cost_id']">
                                            <strong><% errors['contract_costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.value_before_vat">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['contract_costs.' + $index + '.value_before_vat']">
                                            <strong><% errors['contract_costs.' + $index + '.root_value'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.vat_percent">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['contract_costs.' + $index + '.vat_percent']">
                                            <strong><% errors['contract_costs.' + $index + '.vat_percent'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-right"><% cost.vat_cost | number %></td>
                                    <td class="text-right"><% cost.value | number %></td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeContractCost($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.contract_costs.length">
                                    <td colspan="8">Không có chi phí</td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <button class="btn btn-link p-0" ng-click="form.addContractCost()">
                                            <i class="fa fa-plus"></i> Thêm chi phí
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['inland_costs']">
                            <strong><% errors['inland_costs'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0 basic-table" id="chi_phi_hop_dong" ng-if="form.type == 2">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" style="min-width: 200px">Tên chi phí</th>
                                    <th rowspan="2" style="min-width: 200px" class="cost-cell">Giá trị <span class="text-danger">(*)</span></th>
                                    <th colspan="2">VAT</th>
                                    <th rowspan="2" class="cost-cell">Giá trị sau VAT (VNĐ)</th>
                                    <th rowspan="2"></th>
                                </tr>
                                <tr>
                                    <th style="min-width: 100px">%</th>
                                    <th style="min-width: 100px">Số tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.contract_costs">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td>
                                        <% cost.name %>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.value_before_vat">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['contract_costs.' + $index + '.value_before_vat']">
                                            <strong><% errors['contract_costs.' + $index + '.root_value'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.vat_percent">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['contract_costs.' + $index + '.vat_percent']">
                                            <strong><% errors['contract_costs.' + $index + '.vat_percent'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-right"><% cost.vat_cost | number %></td>
                                    <td class="text-right"><% cost.value | number %></td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeContractCost($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.contract_costs.length">
                                    <td colspan="8">Không có chi phí</td>
                                </tr>
                            </tbody>
                            </table>
                    </div>
                    <div class="tab-pane p-0" id="phan_bo" ng-if="form.is_foreign">
                        <div ng-if="form.product_arrived_notify && form.product_arrived_notify.id">
                            <div class="row">
                                <div class="col-md-4" ng-if="form.is_foreign_currency">
                                    <div class="form-group">
                                        <label>Tỉ giá tính thuế <span class="text-danger">(*)</span></label>
                                        <input class="form-control" type="text" ng-model="form.exchange_rate">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['exchange_rate']">
                                            <strong><% errors['exchange_rate'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tổng chi phí NCC (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.sum_supplier_cost | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tổng chi phí quốc tế (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.sum_foreign_cost | my_number" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 1">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Số lượng</th>
                                        <th>Đơn vị tính</th>
                                        <th>Giá NCC (<% form.currency %>)</th>
                                        <th>Giá NCC (VNĐ)</th>
                                        <th>Tổng giá (VNĐ)</th>
                                        <th>Phân bổ chi phí NCC (VNĐ)</th>
                                        <th>Phân bổ chi phí quốc tế (VNĐ)</th>
                                        <th>Tổng giá trị tính thuế (VNĐ)</th>
                                        <th>Thuế nhập khẩu (%)</th>
                                        <th>Tiền thuế nhập khẩu (VNĐ)</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products">
                                            <td><% $index + 1 %></td>
                                            <td><% product.product_name %></td>
                                            <td><% product.model_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.qty %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-right"><% product.supplier_price | my_number %></td>
                                            <td class="text-right"><% product.exchanged_price | my_number %></td>
                                            <td class="text-right"><% product.total_exchanged_price | my_number %></td>
                                            <td class="text-right"><% product.supplier_allocation | my_number %></td>
                                            <td class="text-right"><% product.foreign_allocation | my_number %></td>
                                            <td class="text-right"><% product.total_price_for_tax | my_number %></td>
                                            <td class="text-center"><% product.import_tax_percent %></td>
                                            <td class="text-right"><% product.import_tax | my_number %></td>
                                        </tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="14">Không có hàng hóa</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div ng-if="!form.product_arrived_notify || !form.product_arrived_notify.id">
                            Chưa chọn phiếu báo hàng về
                        </div>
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
@include('partials.modals.searchProduct')
@include('partials.modals.searchCustomer')
