<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="<% form.type != 99 ? 'col-md-6' : 'col-md-4' %>">
                        <div class="form-group">
                            <label class="form-label">Loại yêu cầu</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.type" ng-disabled="form.id" ng-change="getParentInfo()">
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
                    <div class="col-md-6" ng-if="form.type == 1 || form.type == 2">
                        <div class="form-group">
                            <label class="form-label">Chọn hợp đồng</label>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                    value="<% form.parent.code %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="clearParent()" ng-disabled="form.id">
                                        <i class="fa fa-remove"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type == 3">
                        <div class="form-group">
                            <label class="form-label">Chọn hợp đồng dịch vụ</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchServiceContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Hợp đồng dịch vụ..."
                                    value="<% form.parent.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['service_contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type == 4">
                        <div class="form-group">
                            <label class="form-label">Chọn hợp đồng dự án</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchProjectContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Hợp đồng dự án..."
                                       value="<% form.parent.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['project_contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type == 5">
                        <div class="form-group">
                            <label class="form-label">Chọn hợp đồng hãng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchFirmContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Hợp đồng hãng..."
                                       value="<% form.parent.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['contractable_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
					{{-- <div class="col-md-4" ng-if="form.type == 99">
                        <div class="form-group">
                            <label class="form-label">Chọn khách hàng</label>
                            <span class="text-danger">(*)</span>
							<select class="form-control" ng-select2-customer ng-model="form.customer_id">
                                <option value="">Chọn khách hàng</option>
                                <option ng-repeat="customer in customers" value="<% customer.id %>" ng-selected="form.customer_id == customer.id" ng-if="form.customer_id">
                                    <% customer.name %>
                                </option>
							</select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['customer_id'][0] %></strong>
                            </span>
                        </div>
                    </div> --}}
                    <div class="col-md-4" ng-if="form.type == 99">
                        <div class="form-group">
                            <label class="form-label">Khách hàng <span class="text-danger">(*)</span></label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                       value="<% form.customer_code || form.customer.code %> - <% form.customer_name %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="addCustomers()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['customer_id']">
                                    <strong><% errors['customer_id'][0] %></strong>
                                </span>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.type == 99">
                        <div class="form-group">
                            <label>Giữ đến ngày <span class="text-danger">(*)</span></label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form.expire_date">
                                <span class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['expire_date']">
                                <strong><% errors['expire_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
				<div class="row" ng-if="form.type != 99">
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
                <hr ng-if="form.type != 99">
                <div class="row">
                    <div class="col-md-3" ng-if="form.type != 99">
                        <div class="form-group">
                            <label>Giữ đến ngày <span class="text-danger">(*)</span></label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form.expire_date">
                                <span class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['expire_date']">
                                <strong><% errors['expire_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="<% form.type != 99 ? 'col-md-3' : 'col-md-6' %>">
                        <div class="form-group">
                            <label>Ghi chú</label>
							<span class="text-danger" ng-if="form.type == 99">(*)</span>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="<% form.type != 99 ? 'col-md-3' : 'col-md-6' %>">
                        <div class="form-group">
                            <label>File đính kèm:</label>
							<span class="text-danger" ng-if="form.type == 99">(*)</span>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name && !errors['attachments.' + $index]"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name && !errors['attachments.' + $index]"></label>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name && errors && errors['attachments.' + $index]"  popover-error-file error-content="<% errors['attachments.' + $index][0] %>"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name && errors && errors['attachments.' + $index]"  popover-error-file error-content="<% errors['attachments.' + $index][0] %>"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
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
                <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type != 99 && form.parent.id && form.products">
                    <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">
                                <div class="border-checkbox-section" title="Cần xuất">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                        <label class="border-checkbox-label m-0" for="checkAll"></label>
                                    </div>
                                </div>
                            </th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Model</th>
                            <th rowspan="2">Mã hàng hóa</th>
                            <th rowspan="2">Thương hiệu</th>
                            <th colspan="<% form.parent.type == 3 ? 2 : 4 %>" class="text-center">Số lượng</th>
                            <th rowspan="2">Đơn giá</th>
                            <th rowspan="2">Thành tiền</th>
                            <th rowspan="2">Đơn vị tính</th>
                            <th rowspan="2">Hình ảnh tham khảo</th>
                        </tr>
                        <tr>
                            <th class="text-center">Có thể giữ</th>
                            <th class="text-center" ng-if="form.parent.type != 3">Hợp đồng</th>
                            <th class="text-center" ng-if="form.parent.type != 3">Đã xuất kho</th>
                            <th class="text-center td-width-125">Đề nghị</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.products" ng-class="{'disabled': !product.need_export, 'invalid': !product.is_valid}">
                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                            <td class="v-align-middle text-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="product<% $index %>" ng-model="product.need_export">
                                        <label class="border-checkbox-label m-0" for="product<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td class="v-align-middle">
                                <div><% product.product_name %></div>
                            </td>
                            <td><% product.model_name %></td>
                            <td><% product.code %></td>
                            <td><% product.brand.name %></td>
                            <td><% product.in_stock %></td>
                            <td ng-if="form.parent.type != 3"><% product.contract_qty | number %></td>
                            <td ng-if="form.parent.type != 3"><% product.exported_qty | number %></td>
                            <td class="td-width-125">
                                <input class="form-control text-right" ng-model="product.qty" ng-disabled="!product.need_export">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                    <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                </span>
                            </td>
                            <td><% product.price | number %></td>
                            <td><% product.total_amount | number %></td>
                            <td><% product.unit_name %></td>
                            <td class="text-center">
                                <img width="50" height="50" ng-src="<% product.avatar %>">
                            </td>
                        </tr>
                        <tr ng-if="form.products.length">
                            <td colspan="6" class="text-center"><b>Tổng cộng</b></td>
                            <td><b><% form.sum_stock %></b></td>
                            <td ng-if="form.parent.type != 3"><b><% form.sum_contract %></b></td>
                            <td ng-if="form.parent.type != 3"><b><% form.sum_exported %></b></td>
                            <td><b><% form.sum_qty %></b></td>
                            <td></td>
                            <td><b><% form.sum_amount | number %></b></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr ng-if="!form.products.length">
                            <td colspan="12">Không có hàng hóa</td>
                        </tr>
                    </tbody>
                </table>
				<table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 99">
                    <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Model</th>
                            <th rowspan="2">Mã hàng hóa</th>
                            <th rowspan="2">Thương hiệu</th>
                            <th colspan="2" class="text-center">Số lượng</th>
                            <th rowspan="2">Đơn vị tính</th>
                            <th rowspan="2">Đơn giá</th>
                            <th rowspan="2">Thành tiền</th>
							<th rowspan="2">
								<button class="btn btn-link text-success p-0" type="button"
                                    ng-click="searchProduct(getOptions())">
                                    <i class="fa fa-plus"></i>
                                </button>
							</th>
                        </tr>
                        <tr>
                            <th class="text-center">Có thể giữ</th>
                            <th class="text-center td-width-125">Đề nghị</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.products" ng-class="{'invalid': !product.is_valid}">
                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                            <td class="v-align-middle">
                                <div><% product.product_name %></div>
                            </td>
                            <td><% product.model_name || product.model.name %></td>
                            <td><% product.code %></td>
                            <td><% product.brand.name %></td>
                            <td class="text-center"><% product.in_stock %></td>
                            <td class="td-width-125">
                                <input class="form-control text-right" ng-model="product.qty">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                </span>
                            </td>
                            <td>
								<select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id" ng-change="updateStock(form)">
									<option value="">Chọn đơn vị</option>
									<option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
										<% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
									</option>
								</select>
								<span class="invalid-feedback d-block" role="alert">
									<strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
								</span>
							</td>
                            <td class="text-right"><% product.price | number %></td>
                            <td class="text-right"><% product.total_amount | number %></td>
							<td class="text-center v-align-middle">
								<button class="btn btn-link text-danger p-0" type="button"
									ng-click="form.removeProduct($index)">
									<i class="fa fa-minus"></i>
								</button>
							</td>
                        </tr>
                        <tr ng-if="form.products.length">
                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                            <td class="text-center"><b><% form.sum_stock %></b></td>
                            <td class="text-center"><b><% form.sum_qty %></b></td>
                            <td></td>
                            <td class="text-right"><b><% form.sum_amount | number %></b></td>
							<td></td>
                        </tr>
                        <tr ng-if="!form.products.length">
                            <td colspan="11">Không có hàng hóa</td>
                        </tr>
                    </tbody>
                </table>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchProduct')
@include('partials.modals.searchCustomer')

