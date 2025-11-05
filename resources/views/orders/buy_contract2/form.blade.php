<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_at %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3" ng-if="form.type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hợp đồng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Số hợp đồng..."
                                    ng-model="form.parent_code" disabled>
                                <span class="input-group-btn" ng-if="!form.id">
                                    <button class="btn btn-default" type="button" ng-click="form.buyContract2Search()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.parent_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">
                                <span ng-if="form.type == 1">Số hợp đồng</span>
                                <span ng-if="form.type == 2">Số phụ lục</span>
                            </label>
                            <input class="form-control" ng-model="form.code" type="text">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ngày HĐ</label>
                            <input class="form-control date" ng-model="form.date" type="text">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nhà cung cấp</label>
                            <select class="form-control select2" ng-model="form.supplier_id" ng-change="getSupplier();getDetails()" >
                                <option value="">Chọn nhà cung cấp</option>
                                <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                                    <% s.fullname %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['supplier_id']">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Điện thoại</label>
							<input class="form-control" ng-model="form.supplier_phone"  disabled />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người đại diện</label>
                            <select class="form-control select2" ng-model="form.deputy_id">
                                <option value="">Chọn người đại diện</option>
                                <option ng-repeat="s in form.supplier.deputies" value="<% s.id %>" ng-selected="s.id == form.deputy_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['deputy_id']">
                                <strong><% errors['deputy_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Chức vụ</label>
							<input class="form-control" ng-model="form.deputy_role" disabled/>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['deputy_role']">
                                <strong><% errors['deputy_role'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Đơn vị tiền</label>
                            <select class="form-control select2 currency" ng-model="form.currency_id" ng-change="form.changeCurrency()">
                                <option value="">Chọn tiền tệ</option>
                                <option ng-value="s.id" ng-repeat="s in form.currencies" ng-selected="form.currency_id == s.id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" >
                                <strong><% errors.currency_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
							<input class="form-control" ng-model="form.note" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ký duyệt</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control"
                                       placeholder="Người ký hợp đồng..."
                                       value="<% form.signer.name || form.signer.fullname || form.signer.info.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchEmployee.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['signer_id']">
                                <strong><% errors['signer_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group" ng-if="form.signer && form.signer.id">
                            <label class="form-label required-label">Chức vụ</label>
                            <select class="form-control select2-dynamic" ng-model="form.signer_role_id">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.signer.roles" ng-value="role.id" ng-selected="form.signer_role_id == role.id">
                                    <% role.display_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['signer_role_id']">
                                <strong><% errors['signer_role_id'][0] %></strong>
                            </span>
                        </div>
                    </div>



                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm: </label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents track by $index">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments track by $index" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
									<label class="fa fa-plus fa-2x text-secondary cursor-pointer mb-0" for="attachments-chooser"></label>
                                    <input class="d-none" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip" id="attachments-chooser" multiple>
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
            <div class="card-header d-flex justify-content-between">
                <h4>Chi tiết</h4>
                <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                    <div class="border-checkbox-group border-checkbox-group-primary">
                        <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                        <label class="border-checkbox-label m-0" for="expand">Chi tiết</label>
                    </div>
                </div>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation tab-sticky" role="tablist">
                    <li class="nav-item" ng-if="!form.only_promotion">
                        <a class="nav-link" ng-class="{'active': !form.only_promotion}" data-toggle="tab" href="#pi"
                        role="tab" aria-expanded="true">Tổng hợp PI</a>
                    </li>
                    <li class="nav-item" ng-if="!form.only_promotion">
                        <a class="nav-link" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa theo hợp đồng <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" ng-class="{'active': form.only_promotion, 'text-danger': tabHasError('chi_phi')}" data-toggle="tab" href="#chi_phi"
                            role="tab" aria-expanded="false">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa - Chi phí
                        </a>
                    </li>
					<li class="nav-item">
						<a class="nav-link" data-toggle="tab" href="#giao_hang" role="tab" aria-expanded="false"
                            ng-class="{'text-danger': tabHasError('giao_hang')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('giao_hang')" title="Vui lòng kiểm tra lại mục này"></i> Giao hàng - Thanh toán
						</a>
					</li>
                    <li class="nav-item">
						<a class="nav-link" data-toggle="tab" href="#giao_hang_nhanh" role="tab" aria-expanded="false"
                            ng-class="{'text-danger': tabHasError('giao_hang_nhanh')}" >
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('giao_hang_nhanh')" title="Vui lòng kiểm tra lại mục này"></i> Phân bố chi phí vận chuyển nhanh
						</a>
					</li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#template"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('template')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0" ng-class="{'active': !form.only_promotion}" id="pi" ng-if="!form.only_promotion">
                        <div ng-if="loading.search">
                            <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!loading.search && !form.items.length">
                            Chưa có dữ liệu
                        </div>
                        <div ng-if="!loading.search && form.items.length" class="table-responsive basic-table">
                            <table class="table table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th class="td-width-150" rowspan="2">PI</th>
                                        <th class="space-normal" rowspan="2">Model</th>
                                        <th class="space-normal" rowspan="2">Code đặt hàng</th>
                                        <th class="td-width-300" rowspan="2">Hàng hóa</th>
                                        <th class="space-normal" rowspan="2">ĐVT</th>
                                        <th colspan="8">Chi tiết</th>
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th class="space-normal">Dự kiến giao hàng</th>
                                        <th class="td-width-150">Phương thức giao</th>
                                        <th class="td-width-150">Nhóm cảng đến</th>
                                        <th class="td-width-300">Khách hàng</th>
                                        <th class="space-normal">SL PI</th>
                                        <th class="space-normal">Đã lập HĐ</th>
                                        <th class="space-normal">Chưa lập HĐ</th>
                                        <th class="td-width-75">SL lập HĐ</th>
                                        <th class="space-normal">
                                            <div class="border-checkbox-section" title="Thêm hợp đồng">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all_pi" ng-change="form.calculateProducts();">
                                                    <label class="border-checkbox-label m-0" for="checkAll"></label>
                                                </div>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="i in form.items">
                                        <td class="text-center v-align-middle" rowspan="<% i.rowspan %>"><% $index + 1 %></td>
                                        <td rowspan="<% i.rowspan %>" class="v-align-middle">
                                            <div ng-if="i.pi_number"><b>Số PI:</b> <a href="/admin/orders/purchase_invoice/<% i.id %>/show" target="_blank"><% i.pi_number %></a></div>
                                            <div ng-if="i.pi_date"><b>Ngày PI:</b> <% i.pi_date %></div>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="product in i.products">
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <% product.model_name %>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <% product.all_barcodes %>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle td-width-300">
                                            <div><b><% product.product_name %></b></div>
											<div><b>Tên TV: </b><% product.product.name %></div>
											<div><b>Mã hàng: </b><% product.product.code %></div>
                                            <div ng-if="product.note"><b>Ghi chú: </b><% product.note %></div>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <% product.unit_name %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="d in product.deliveries" ng-init="c = d.customers[0]">
                                        <td class="v-align-middle">
                                            <% c.delivery_expected_time %>
                                        </td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.method" disabled>
                                                <option value="">Chọn phương thức giao</option>
                                                <option ng-repeat="m in c.shipping_methods" ng-value="m.id" ng-selected="c.method == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.group_end_port_id" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="m in c.group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-300">
                                            <div ng-if="c.type == 1">
                                                <% c.customer.code %>
                                                <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                    - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                </div>

                                                <div ng-if="form.expand">
                                                    <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                    <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                    <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                </div>
                                            </div>

                                            <div ng-if="c.type == 2">
                                                <div ng-if="c.order_request">
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                    </div>
                                                    <b>Tồn kho</b>
                                                </div>
                                                <div ng-if="!c.order_request"><b>Tồn kho bổ sung</b></div>
                                            </div>
                                        </td>
                                        <td class="v-align-middle"><% c.qty %></td>
                                        <td class="v-align-middle"><% c.contracted_qty %></td>
                                        <td class="v-align-middle"><% c.qty - c.contracted_qty %></td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="c.contract_qty" ng-change="form.calculateProducts()" ng-disabled="!c.need_create_contract"/>
                                        </td>
                                        <td class="v-align-middle">
                                            <div class="border-checkbox-section" title="Thêm hợp đồng">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="need_create_contract<% c.id %>" ng-model="c.need_create_contract" ng-change="form.calculateProducts();">
                                                    <label class="border-checkbox-label m-0" for="need_create_contract<% c.id %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-repeat="c in d.customers track by $index" ng-if="$index > 0">
                                        <td class="v-align-middle">
                                            <% c.delivery_expected_time %>
                                        </td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.method" disabled>
                                                <option value="">Chọn phương thức giao</option>
                                                <option ng-repeat="m in c.shipping_methods" ng-value="m.id" ng-selected="c.method == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.group_end_port_id" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="m in c.group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-300">
                                            <div ng-if="c.type == 1">
                                                <% c.customer.code %>
                                                <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                    - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                </div>

                                                <div ng-if="form.expand">
                                                    <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                    <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                    <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                </div>
                                            </div>

                                            <div ng-if="c.type == 2">
                                                <div ng-if="c.order_request">
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                    </div>
                                                    <b>Tồn kho</b>
                                                </div>
                                                <div ng-if="!c.order_request"><b>Tồn kho bổ sung</b></div>
                                            </div>
                                        </td>
                                        <td class="v-align-middle"><% c.qty %></td>
                                        <td class="v-align-middle"><% c.contracted_qty %></td>
                                        <td class="v-align-middle"><% c.qty - c.contracted_qty %></td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="c.contract_qty" ng-change="form.calculateProducts()" ng-disabled="!c.need_create_contract"/>
                                        </td>
                                        <td class="v-align-middle">
                                            <div class="border-checkbox-section" title="Thêm hợp đồng">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="need_create_contract<% c.id %>" ng-model="c.need_create_contract" ng-change="form.calculateProducts();">
                                                    <label class="border-checkbox-label m-0" for="need_create_contract<% c.id %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr ng-repeat-end class="p-0 border-none"></tr>
                                    <tr ng-repeat-end class="p-0 border-none"></tr>
                                    <tr ng-repeat-end class="p-0 border-none"></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="hang_hoa" ng-if="!form.only_promotion">
                        <div class="table-responsive basic-table">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">PI</th>
                                        <th rowspan="2">Model</th>
                                        <th rowspan="2" class="space-normal">Code đặt hàng</th>
                                        <th class="td-width-300" rowspan="2">Hàng hóa</th>
                                        <th rowspan="2">ĐVT</th>
                                        <th colspan="6">Chi tiết</th>
                                        <th rowspan="2" class="space-normal">SL HĐ</th>
                                        <th rowspan="2" class="space-normal">Đơn giá PI (<% form.currency %>)</th>
                                        <th rowspan="2" class="td-width-150">Đơn giá HĐ <span class="text-danger">(*)</span>(<% form.currency %>)</th>
										<th rowspan="2" class="space-normal">Thành tiền (<% form.currency %>)</th>
                                        <th rowspan="2" class="space-normal">Dự kiến về cảng</th>
                                        <th rowspan="2" class="space-normal">Dự kiến về kho</th>
                                        <th rowspan="2" class="space-normal">Bảo hành</th>
                                    </tr>
                                    <tr>
                                        <th rowspan="2" class="space-normal">DK giao hàng PI</th>
                                        <th rowspan="2" class="td-width-125">DK giao hàng HĐ <span class="text-danger">(*)</span></th>
                                        <th class="td-width-125" rowspan="2">Phương thức giao<span class="text-danger">(*)</span></th>
                                        <th class="td-width-125" rowspan="2">Nhóm cảng đến<span class="text-danger">(*)</span></th>
                                        <th class="td-width-300" rowspan="2">Khách hàng</th>
                                        <th rowspan="2">SL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products track by $index">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <div ng-if="product.pi_number"><b>Số PI:</b> <a href="/admin/orders/purchase_invoice/<% product.pi_id %>/show" target="_blank"><% product.pi_number %></a></div>
                                            <div ng-if="product.pi_date"><b>Ngày PI:</b> <% product.pi_date %></div>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.all_barcodes %></td>
                                        <td rowspan="<% product.rowspan %>" class="td-width-300 v-align-middle">
                                            <div><b><% product.product_name %></b></div>
											<div><b>Tên TV:</b> <% product.product.name %></div>
											<div><b>Mã hàng:</b> <% product.product.code %></div>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                        <td colspan="6" class="p-0 border-none"></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.qty %></td>
                                        <td colspan="5" class="p-0 border-none"></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.guarantee %></td>
                                    </tr>
                                    <tr ng-repeat="c in product.details">
                                        <td class="v-align-middle"><% c.delivery_expected_time_pi %></td>
                                        <td class="v-align-middle">
                                            <input class="form-control date" type="text" ng-model="c.delivery_expected_time" ng-change="c.autoFillDelivery($parent.$index, $index);form.syncShippings();form.calculateSummaryProducts();"/>
                                        </td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.method" ng-change="form.syncShippings();c.calculateExpectedPort();c.calculateExpectedTime();">
                                                <option value="">Chọn phương thức giao</option>
                                                <option ng-repeat="m in c.shipping_methods" ng-value="m.id" ng-selected="c.method == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.group_end_port_id" ng-change="form.syncShippings();c.calculateExpectedPort();c.calculateExpectedTime();">
                                                <option value="">Chọn</option>
                                                <option ng-repeat="m in c.group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-300">
                                            <div ng-if="c.type == 1">
                                                <% c.customer.code %>
                                                <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                    - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                </div>

                                                <div ng-if="form.expand">
                                                    <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                    <div><b>Ngày cần:</b> <% c.date_needed %></div>
                                                    <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                </div>
                                            </div>

                                            <div ng-if="c.type == 2">
                                                <div ng-if="c.order_request">
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                    </div>
                                                    <b>Tồn kho</b>
                                                </div>
                                                <div ng-if="!c.order_request"><b>Tồn kho bổ sung</b></div>
                                            </div>
                                        </td>
                                        <td class="v-align-middle text-center">
                                            <% c.qty %>
                                        </td>

                                        <td class="v-align-middle text-right">
                                            <% c.price_pi | numberDecimal4 %>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="c.price" ng-change="form.calculateSummaryProducts()"/>
                                        </td>
                                        <td class="v-align-middle text-right">
                                            <% c.amount | number %>
                                        </td>
                                        <td class="v-align-middle">
                                            <% c.expected_port %>
                                        </td>
                                        <td class="v-align-middle">
                                            <% c.expected_time %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['products'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="tab-pane p-0" ng-class="{'active': form.only_promotion}" id="chi_phi">
                        <div class="card-header d-flex">
                            <h4>1. Hàng hóa</h4>
                        </div>
                        <div class="mb-5 basic-table" style="max-height: 700px; overflow: scroll;">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">PI</th>
                                        <th rowspan="2">Model</th>
                                        <th rowspan="2" class="space-normal">Code đặt hàng</th>
                                        <th class="td-width-300" rowspan="2">Hàng hóa</th>
                                        <th rowspan="2">ĐVT</th>
                                        <th rowspan="2" class="space-normal">SL</th>
                                        <th rowspan="2" class="space-normal">Đơn giá (<% form.currency %>)</th>
                                        <th rowspan="2" class="space-normal">Thành tiền (<% form.currency %>)</th>
                                        <th rowspan="2" class="space-normal">Bảo hành</th>
                                        <th rowspan="2" class="space-normal">Dự kiến giao hàng</th>
                                        <th rowspan="2" class="space-normal">Dự kiến về cảng</th>
                                        <th rowspan="2" class="space-normal">Dự kiến về kho</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.summary_products track by $index">
                                        <td class="v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <div><b>Số PI:</b> <a href="/admin/orders/purchase_invoice/<% product.pi_id %>/show" target="_blank"><% product.pi_number %></a></div>
                                            <div><b>Ngày PI:</b> <% product.pi_date %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.model_name %></td>
                                        <td class="v-align-middle"><% product.all_barcodes %></td>
                                        <td class="td-width-300 v-align-middle">
                                            <div><b><% product.product_name %></b></div>
                                            <div><b>Tên TV:</b> <% product.product.name %></div>
                                            <div><b>Mã hàng:</b> <% product.product.code %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.unit_name %></td>
                                        <td class="v-align-middle"><% product.qty %></td>
                                        <td class="v-align-middle"><% product.price | numberDecimal4 %></td>
                                        <td class="v-align-middle"><% product.amount | number %></td>
                                        <td class="v-align-middle"><% product.guarantee %></td>
                                        <td class="v-align-middle"><% product.delivery_expected_time %></td>
                                        <td class="v-align-middle"><% product.expected_port %></td>
                                        <td class="v-align-middle"><% product.expected_time %></td>
                                    </tr>
                                    <tr ng-if="!form.summary_products.length">
                                        <td colspan="13">Không có hàng hóa</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header">
                            <div class="d-flex justify-content-between">
                                <h4>2. Khuyến mại
                                    <button class="btn btn-link p-0" ng-click="openSearchPromotionModal()" >
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </h4>

                                <button class="btn btn-link p-0 text-right" ng-click="searchProduct();form.type_add_product='promotion'">
                                    <i class="fa fa-plus"></i> Thêm hàng ngoài
                                </button>
                            </div>

                        </div>
                        <div class="mb-5 basic-table">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>PI</th>
                                        <th class="td-width-300">Hàng hóa</th>
                                        <th>ĐVT</th>
                                        <th>Phương thức giao</th>
                                        <th>Nhóm cảng đến</th>
                                        <th>Ngày DK giao</th>
                                        <th >Chưa lập HĐ</th>
                                        <th>SL</th>
                                        <th>Đơn giá (<% form.currency %>)</th>
                                        <th>Thành tiền (<% form.currency %>)</th>
                                        <th class="td-width-125">Đơn giá sau giảm giá (<% form.currency %>)</th>
                                        <th class="td-width-125">Thành tiền sau giảm giá (<% form.currency %>)</th>
                                        <th>Bảo hành</th>
                                        <th>Dự kiến về cảng</th>
                                        <th>Dự kiến về kho</th>
                                        <th>
                                            <p class="mb-1"> Khai hải quan </p>
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration" ng-model="form.check_all_customs_declaration" >
                                                    <label class="border-checkbox-label m-0" for="customs_declaration"></label>
                                                </div>
                                            </div>
                                        </th>
                                        <th ></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.promotions track by $index">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <div ng-if="product.pi_number"><b>Số PI: </b><a href="/admin/orders/purchase_invoice/<% product.pi_id %>/show"><% product.pi_number %></a></div>
                                            <div ng-if="product.pi_date"><b>Ngày PI: </b> <% product.pi_date | toDate | date:'dd/MM/yyyy' %></div>
                                        </td>
                                        <td class="td-width-300 v-align-middle">
                                            <div ng-if="!product.english_name && !product.update_product" class="btn-link p-0 text-danger cursor-pointer"
                                                ng-click="product.update_product = !product.update_product">
                                                <% product.product_name %>
                                            </div>
                                            <input class="form-control" ng-model="product.update_english_name"
                                                ng-if="!product.english_name && product.update_product"
                                                placeholder="Tên hàng tiếng Anh" ng-blur="updateEnglishProduct(product)">
                                            <div ng-if="product.english_name"><b><% product.english_name %></b></div>
                                            <div><b>Tên TV: </b><% product.product.name || product.name || product.product_name %></div>
                                            <div><b>Mã hàng: </b><span><% product.product.code || product.code || product.product_name %></span></div>
                                            <div><b>Model: </b><span><% product.model_name || product.model.name %></span></div>
                                        </td>
                                        <td class="v-align-middle"><% product.unit_name %></td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.method" ng-change="form.syncShippings();" >
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.method'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" ng-change="form.syncShippings();" >
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.group_end_port_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <input type="text" class="form-control date" ng-model="product.delivery_expected_time" ng-change="form.syncShippings();"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.delivery_expected_time'][0] %></strong>
                                            </span>
                                        </td>

                                        <td class="text-right v-align-middle" ><% product.available_qty | number:0 %></td>
                                        <td class="td-width-75 v-align-middle">
                                            <input class="form-control" type="text" ng-model="product.qty"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="product.price"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle"><% product.amount %></td>
                                        <td class="text-right v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="product.price_after_discount"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.price_after_discount'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle"><% product.amount_after_discount %></td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="product.guarantee"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.guarantee'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <input type="text" class="form-control date" ng-model="product.expected_port"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.expected_port'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <input type="text" class="form-control date" ng-model="product.expected_time"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['promotions.' + $index + '.expected_time'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration<% $index %>" ng-model="product.customs_declaration"  >
                                                    <label class="border-checkbox-label m-0" for="customs_declaration<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center v-align-middle" >
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removePromotion($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.promotions.length">
                                        <td colspan="17">Không có hàng khuyến mại</td>
                                    </tr>

                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['promotions']">
                                <strong><% errors['promotions'][0] %></strong>
                            </span>
                        </div>
                        <div class="card-header d-flex justify-content-between">
                            <h4>3. Hàng bảo hành
                                <button class="btn btn-link p-0" ng-click="openSearchGuaranteeModal()" >
                                    <i class="fa fa-plus"></i>
                                </button>
                            </h4>
                            <button class="btn btn-link p-0 text-right" ng-click="searchProduct();form.type_add_product='product_guarantee'">
                                <i class="fa fa-plus"></i> Thêm hàng ngoài
                            </button>
                        </div>
                        <div class="mb-5 basic-table">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-300">Hàng hóa</th>
                                        <th>ĐVT</th>
                                        <th>Phương thức giao</th>
                                        <th>Nhóm cảng đến</th>
                                        <th>Ngày DK giao</th>
                                        <th >Chưa lập HĐ</th>
                                        <th>SL</th>
                                        <th>Đơn giá (<% form.currency %>)</th>
                                        <th>Thành tiền (<% form.currency %>)</th>
                                        <th>Đơn giá sau giảm giá (<% form.currency %>)</th>
                                        <th>Thành tiền sau giảm giá (<% form.currency %>)</th>
                                        <th>Bảo hành</th>
                                        <th>Dự kiến về cảng</th>
                                        <th>Dự kiến về kho</th>
                                        <th>
                                            <p class="mb-1">Khai hải quan</p>
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee" ng-model="form.check_all_customs_declaration_product_guarantee" >
                                                    <label class="border-checkbox-label m-0" for="customs_declaration_guarantee"></label>
                                                </div>
                                            </div>
                                        </th>
                                        <th ></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.product_guarantees">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="td-width-300 v-align-middle">
                                            <div ng-if="!product.english_name && !product.update_product" class="btn-link p-0 text-danger cursor-pointer"
                                                ng-click="product.update_product = !product.update_product">
                                                <% product.product_name %>
                                            </div>
                                            <input class="form-control" ng-model="product.update_english_name"
                                                ng-if="!product.english_name && product.update_product"
                                                placeholder="Tên hàng tiếng Anh" ng-blur="updateEnglishProduct(product)">

                                            <div ng-if="product.english_name"><b><% product.english_name %></b></div>
                                            <div><b>Tên TV: </b><% product.product.name || product.name %></div>
                                            <div><b>Mã hàng: </b><span><% product.product.code || product.code %></span></div>
                                            <div><b>Model: </b><span><% product.model_name || product.model.name %></span></div>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.unit_id" >
                                                <option value="">Chọn đơn vị</option>
                                                <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                    <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_guarantees.' + $index + '.unit_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.method" ng-change="product.autoFillShippingMethod($index);form.syncShippings();product.calculateExpectedPort();product.calculateExpectedTime();"
                                                >
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_guarantees.' + $index + '.method'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" ng-change="product.autoFillGroupEndPort($index);form.syncShippings();product.calculateExpectedPort();product.calculateExpectedTime();" >
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_guarantees.' + $index + '.group_end_port_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <input type="text" class="form-control date" ng-model="product.delivery_expected_time" ng-change="product.autoFillDelivery($index);form.syncShippings();product.calculateExpectedPort();product.calculateExpectedTime(); "  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_guarantees.' + $index + '.delivery_expected_time'][0] %></strong>
                                            </span>
                                        </td>

                                        <td class="text-right v-align-middle" ><% product.available_qty | number:0 %></td>

                                        <td class="td-width-100 v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="product.qty" >
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_guarantees.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="product.price">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_guarantees.' + $index + '.price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle"><% product.amount %></td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="product.price_after_discount" >
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_guarantees.' + $index + '.price_after_discount'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle"><% product.amount_after_discount %></td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="product.guarantee" ng-change="product.autoFillGuarantee($index)"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_guarantees.' + $index + '.guarantee'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <input type="text" class="form-control date" ng-model="product.expected_port" ng-change="product.autoFillExpectedPort($index);"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_guarantees.' + $index + '.expected_port'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <input type="text" class="form-control date" ng-model="product.expected_time" ng-change="product.autoFillExpectedTime($index);"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_guarantees.' + $index + '.expected_time'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section" title="Khai hải quan" >
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="product.customs_declaration">
                                                    <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center v-align-middle" >
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeProductGuarantee($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.product_guarantees.length">
                                        <td colspan="16">Không có hàng bảo hành</td>
                                    </tr>

                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_guarantees']">
                                <strong><% errors['product_guarantees'][0] %></strong>
                            </span>
                        </div>
                        <div class="card-header d-flex justify-content-between">
                            <h4>4. Hàng thừa thiếu
                                <button class="btn btn-link p-0" ng-click="openSearchDiscrepancyModal()" >
                                    <i class="fa fa-plus"></i>
                                </button>
                            </h4>
                            {{-- <button class="btn btn-link p-0 text-right" ng-click="searchProduct();form.type_add_product='product_guarantee'">
                                <i class="fa fa-plus"></i> Thêm hàng ngoài
                            </button> --}}
                        </div>
                        <div class="mb-5 basic-table">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-300">Hàng hóa</th>
                                        <th>ĐVT</th>
                                        <th>Phương thức giao</th>
                                        <th>Nhóm cảng đến</th>
                                        <th>Ngày DK giao</th>
                                        <th >Chưa lập HĐ</th>
                                        <th>SL</th>
                                        <th>Đơn giá (<% form.currency %>)</th>
                                        <th>Thành tiền (<% form.currency %>)</th>
                                        <th>Đơn giá sau giảm giá (<% form.currency %>)</th>
                                        <th>Thành tiền sau giảm giá (<% form.currency %>)</th>
                                        <th>Bảo hành</th>
                                        <th>Dự kiến về cảng</th>
                                        <th>Dự kiến về kho</th>
                                        <th>
                                            <p class="mb-1">Khai hải quan</p>
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_discrepancy" ng-model="form.check_all_customs_declaration_product_discrepancy" >
                                                    <label class="border-checkbox-label m-0" for="customs_discrepancy"></label>
                                                </div>
                                            </div>
                                        </th>
                                        <th ></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.product_discrepancies">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="td-width-300 v-align-middle">
                                            <div ng-if="!product.english_name && !product.update_product" class="btn-link p-0 text-danger cursor-pointer"
                                                ng-click="product.update_product = !product.update_product">
                                                <% product.product_name %>
                                            </div>
                                            <input class="form-control" ng-model="product.update_english_name"
                                                ng-if="!product.english_name && product.update_product"
                                                placeholder="Tên hàng tiếng Anh" ng-blur="updateEnglishProduct(product)">

                                            <div ng-if="product.english_name"><b><% product.english_name %></b></div>
                                            <div><b>Tên TV: </b><% product.product.name || product.product_name %></div>
                                            <div><b>Mã hàng: </b><span><% product.product.code || product.product_code %></span></div>
                                            <div><b>Model: </b><span><% product.model_name || product.model.name %></span></div>
                                        </td>
                                        <td class="v-align-middle">
                                            <% product.unit_name %>
                                            {{-- <select class="form-control select2-dynamic" ng-model="product.unit_id" >
                                                <option value="">Chọn đơn vị</option>
                                                <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                    <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_discrepancies.' + $index + '.unit_id'][0] %></strong>
                                            </span> --}}
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.method" ng-change="product.autoFillShippingMethod($index);form.syncShippings();product.calculateExpectedPort();product.calculateExpectedTime();"
                                                >
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_discrepancies.' + $index + '.method'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" ng-change="product.autoFillGroupEndPort($index);form.syncShippings();product.calculateExpectedPort();product.calculateExpectedTime();" >
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_discrepancies.' + $index + '.group_end_port_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <input type="text" class="form-control date" ng-model="product.delivery_expected_time" ng-change="product.autoFillDelivery($index);form.syncShippings();product.calculateExpectedPort();product.calculateExpectedTime(); "  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_discrepancies.' + $index + '.delivery_expected_time'][0] %></strong>
                                            </span>
                                        </td>

                                        <td class="text-right v-align-middle" ><% product.available_qty | number:0 %></td>

                                        <td class="td-width-100 v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="product.qty" >
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_discrepancies.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="product.price">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_discrepancies.' + $index + '.price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle"><% product.amount %></td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="product.price_after_discount" >
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_discrepancies.' + $index + '.price_after_discount'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle"><% product.amount_after_discount %></td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="product.guarantee" ng-change="product.autoFillGuarantee($index)"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_discrepancies.' + $index + '.guarantee'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <input type="text" class="form-control date" ng-model="product.expected_port" ng-change="product.autoFillExpectedPort($index);"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_discrepancies.' + $index + '.expected_port'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <input type="text" class="form-control date" ng-model="product.expected_time" ng-change="product.autoFillExpectedTime($index);"  />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_discrepancies.' + $index + '.expected_time'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section" title="Khai hải quan" >
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_discrepancy<% $index %>" ng-model="product.customs_declaration">
                                                    <label class="border-checkbox-label m-0" for="customs_discrepancy<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center v-align-middle" >
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeProductDiscrepancy($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.product_discrepancies.length">
                                        <td colspan="16">Không có hàng thừa thiếu</td>
                                    </tr>

                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['product_discrepancies']">
                                <strong><% errors['product_discrepancies'][0] %></strong>
                            </span>
                        </div>
                        <div class="card-header d-flex">
                            <h4>5. Chi phí</h4>
                        </div>
                        <div class="mb-5">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-400">Tên chi phí <span class="text-danger">(*)</span></th>
                                        <th>Giá trị (<% form.currency %>) <span class="text-danger">(*)</span></th>
                                        <th>Giảm giá (<% form.currency %>)</th>
                                        <th>Giá trị sau giảm giá (<% form.currency %>)</th>
                                        <th ></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.costs">
                                        <td><% $index + 1 %></td>
                                        <td>
                                            <select class="form-control select2-dynamic" ng-model="cost.cost_id" >
                                                <option value="">Chọn chi phí</option>
                                                <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.cost_id']">
                                                <strong><% errors['costs.' + $index + '.cost_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control text-right" type="text" ng-model="cost.value"  />
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.value']">
                                                <strong><% errors['costs.' + $index + '.value'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control text-right" type="text" ng-model="cost.discount_value"  />
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.discount_value']">
                                                <strong><% errors['costs.' + $index + '.discount_value'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <% cost.value_after_discount | number %>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.value_after_discount']">
                                                <strong><% errors['costs.' + $index + '.value_after_discount'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle" >
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeCost($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.costs.length">
                                        <td colspan="5">Không có chi phí</td>
                                    </tr>
                                    <tr >
                                        <td colspan="5" class="text-center">
                                            <button class="btn btn-link p-0" ng-click="form.addCost()">
                                                <i class="fa fa-plus"></i> Thêm chi phí
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs']">
                                <strong><% errors['costs'][0] %></strong>
                            </span>
                        </div>


                        <div class="card-header">
                            <h4>6. Thông tin thanh toán</h4>
                        </div>
                        <div class="card-block">
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    <b>Tổng tiền hàng</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.total_product_cost | number %>" type="text" disabled />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right ">
                                    <b>Tổng chi phí</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.sum_cost | number %>" type="text" disabled />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    <b>Tổng giảm giá</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right" ng-model="form.sale_invoice" type="text" />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    <b>Tổng giá trị hợp đồng</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.payed_cost | number %>" type="text" disabled />

                                </div>
                            </div>
                        </div>

                    </div>
					<div class="tab-pane p-0" id="giao_hang">
                        <div class="card-header d-flex">
                            <h4>1. Giao hàng</h4>
                        </div>
                        <div class="mb-5">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Thời gian giao</th>
                                        <th>Điều kiện giao hàng <span class="text-danger">(*)</span></th>
                                        <th class="td-width-350">Địa chỉ lấy hàng <span class="text-danger">(*)</span></th>
                                        <th>Cảng đi <span class="text-danger">(*)</span></th>
                                        <th>Phương thức giao hàng <span class="text-danger">(*)</span></th>
                                        <th>Nhóm cảng đến <span class="text-danger">(*)</span></th>
                                        <th>List hàng</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="e in form.shippings">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
                                            <input class="form-control date" type="text" ng-model="e.time" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['shippings.' + $index + '.time'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <select class="form-control select2-dynamic" ng-model="e.condition_id" ng-change="e.changeCondition();" >
                                                <option value="">Chọn điều kiện</option>
                                                <option ng-repeat="t in e.available_conditions" value="<% t.condition_id %>" ng-selected="e.condition_id == t.condition_id">
                                                    <% t.condition.code %> - <% t.condition.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['shippings.' + $index + '.condition_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-350">
                                            <select class="form-control select2-dynamic" ng-model="e.address" >
                                                <option value="">Chọn địa chỉ lấy hàng</option>
                                                <option ng-repeat="t in e.available_addresses" value="<% t.address %>" ng-selected="e.address == t.address">
                                                    <% t.address %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['shippings.' + $index + '.address'][0] %></strong>
                                            </span>
                                        </td>

                                        <td>
                                            <select class="form-control select2-dynamic" ng-model="e.start_port_id" >
                                                <option value="">Chọn cảng</option>
                                                <option ng-repeat="t in e.available_ports" value="<% t.start_port_id %>" ng-selected="e.start_port_id == t.start_port_id">
                                                    <% t.start_port.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['shippings.' + $index + '.start_port_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <select class="form-control" ng-model="e.method" disabled>
                                                <option value="">Chọn phương thức</option>
                                                <option ng-repeat="t in e.shipping_methods" value="<% t.id %>" ng-selected="e.method == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['shippings.' + $index + '.method'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <select class="form-control" ng-model="e.group_end_port_id" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in e.group_end_ports" value="<% t.id %>" ng-selected="e.group_end_port_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['shippings.' + $index + '.group_end_port_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <a href="#" ng-click="showListProducts(e)">Xem list hàng</a>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.shippings.length">
                                        <td colspan="8">Không có lần giao hàng</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header d-flex">
                            <h4>2. Thanh toán</h4>
                        </div>
                        <div class="mb-5">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>% thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Số tiền thanh toán</th>
                                    <th>Hình thức thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Thời điểm thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Ghi chú</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="item in form.payments">
                                    <td class="v-align-middle text-center"><% $index + 1 %></td>
                                    <td class="v-align-middle">
                                        <input class="form-control is-number"
                                            ng-model="item.percent" type="text" ng-blur="form.checkPayment()" >
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.percent']">
                                            <strong><% errors['payments.' + $index + '.percent'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control is-number"
                                            ng-model="item.amount" type="text" ng-blur="form.checkPayment()" >
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.amount']">
                                            <strong><% errors['payments.' + $index + '.amount'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <select class="form-control" ng-model="item.payment_method" >
                                            <option value="">Chọn hình thức</option>
                                            <option ng-repeat="m in form.payment_methods" ng-value="m" ng-selected="m == item.payment_method">
                                                <% m %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.payment_method']">
                                            <strong><% errors['payments.' + $index + '.payment_method'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="item.payment_time" type="text" >
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.payment_time']">
                                            <strong><% errors['payments.' + $index + '.payment_time'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="item.note" type="text" >
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.note']">
                                            <strong><% errors['payments.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
					</div>

                    <div class="tab-pane p-0" id="giao_hang_nhanh">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th class="td-width-150">Người chịu phí <span class="text-danger">(*)</span></th>
                                    <th class="td-width-350">Khách hàng <span class="text-danger">(*)</span></th>
                                    <th class="td-width-100">Chi phí theo khách hàng <span class="text-danger">(*)</span></th>
                                    <th>File đính kèm <span class="text-danger">(*)</span></th>
                                    <th class="td-width-350">Hàng hóa <span class="text-danger">(*)</span></th>
                                    <th class="td-width-200">Phương thức giao hàng </th>
                                    <th>Tổng chi phí (<% form.currency %>)</th>
                                    <th ></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="f in form.fast_deliveries">
                                    <td rowspan="<% f.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td rowspan="<% f.rowspan %>" class="v-align-middle td-width-200">
                                        <select class="form-control select2-dynamic" ng-model="f.employee_id" ng-change="f.changeEmployee()" >
                                            <option value="">Chọn người chịu phí</option>
                                            <option ng-repeat="e in f.available_employees track by $index" value="<% e.employee_id %>" ng-selected="f.employee_id == e.employee_id">
                                                <% e.employee_code %> - <% e.employee_name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['fast_deliveries.' + $index + '.employee_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td colspan="5" class="p-0"></td>
                                    <td rowspan="<% f.rowspan %>" class="v-align-middle text-right">
                                        <% f.amount | number:0 %>
                                    </td>
                                    <td rowspan="<% f.rowspan %>" class="text-center v-align-middle" >
                                        <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeFastDelivery($index)">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-repeat-start="c in f.customers">
                                    <td rowspan="<% c.rowspan %>" class="v-align-middle td-width-350">
                                        <div class="d-flex">
                                            <div style="width: 95%;">
                                                <select class="form-control select2-dynamic" ng-model="c.customer_id" ng-change="c.changeCustomer()" >
                                                    <option value="">Chọn khách hàng</option>
                                                    <option ng-repeat="avaliable in c.available_customers" value="<% avaliable.customer_id %>" ng-selected="c.customer_id == avaliable.customer_id">
                                                        <% avaliable.customer_code %> - <% avaliable.customer_name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['fast_deliveries.' + $parent.$index + '.customers.' + $index +'.customer_id'][0] %></strong>
                                                </span>
                                            </div>

                                            <button style="width: 5%;" class="btn btn-link text-danger p-0" type="button" ng-click="f.removeCustomer($index)">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td rowspan="<% c.rowspan %>" class="v-align-middle text-right" >
                                        <input class="form-control" type="text" ng-model="c.amount"  />
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['fast_deliveries.' + $parent.$index + '.customers.' + $index +'.amount'][0] %></strong>
                                        </span>
                                    </td>
                                    <td rowspan="<% c.rowspan %>" class="v-align-middle" >
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="document-item m-0" title="<% c.file_name ? c.file_name : 'Chọn file' %>">
                                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="fast_delivery_document<% $parent.$parent.$index %><% $index %>" ng-if="!c.file_name" title="Chọn file"></label>
                                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="fast_delivery_document<% $parent.$parent.$index %><% $index %>" ng-if="c.file_name" title="Chọn file"></label>
                                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="fast_delivery_document<% $parent.$index %><% $index %>"><% c.file_name ? c.file_name : 'Chọn file' %></label>
                                                <input class="d-none fast_delivery_attachments" data-parent_index="<% $parent.$index %>" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.zip" id="fast_delivery_document<% $parent.$index %><% $index %>">
                                            </div>
                                            <a href="<% c.attachment %>" target="_blank" ng-if="c.attachment && !c._file_name"><small>Xem file</small></a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['fast_deliveries.' + $parent.$index + '.customers.' + $index +'.attachment'][0] %></strong>
                                        </span>
                                    </td>
                                    <td colspan="2" class="p-0"></td>
                                </tr>
                                <tr ng-repeat="p in c.products">
                                    <td class="v-align-middle td-width-350">
                                        <div class="d-flex">
                                            <div style="width: 95%;">
                                                <select class="form-control select2-dynamic" ng-model="p.product_id" ng-change="p.changeProduct()" >
                                                    <option value="">Chọn hàng hóa</option>
                                                    <option ng-repeat="item in p.available_products" value="<% item.product_id %>" ng-selected="p.product_id == item.product_id">
                                                        <% item.product_code %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['fast_deliveries.' + $parent.$parent.$index + '.customers.' + $parent.$index + '.products.' + $index + '.product_id'][0] %></strong>
                                                </span>
                                            </div>
                                            <button style="width: 5%;" class="btn btn-link text-danger p-0" type="button" ng-click="c.removeProduct($index)">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="v-align-middle td-width-200">
                                        <select class="form-control" ng-model="p.method" >
                                            <option value="">Chọn phương thức</option>
                                            <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="p.method == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['fast_deliveries.' + $parent.$parent.$index + '.customers.' + $parent.$index + '.products.' + $index + '.method'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>

                                <tr ng-repeat-end>
                                    <td colspan="2" >
                                        <button class="btn btn-link p-0" ng-click="c.addProduct()">
                                            <i class="fa fa-plus"></i> Thêm hàng hóa
                                        </button>
                                    </td>
                                </tr>

                                <tr ng-repeat-end>
                                    <td colspan="3" >
                                        <button class="btn btn-link p-0" ng-click="f.addCustomer()">
                                            <i class="fa fa-plus"></i> Thêm khách hàng
                                        </button>
                                    </td>
                                </tr>

                                <tr ng-if="!form.fast_deliveries.length">
                                    <td colspan="9">Không có chi phí</td>
                                </tr>
                                <tr>
                                    <td colspan="9" class="text-center" >
                                        <button class="btn btn-link p-0" ng-click="form.addFastDelivery()">
                                            <i class="fa fa-plus"></i> Thêm chi phí
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['fast_deliveries'][0] %></strong>
                        </span>
					</div>

                    <div class="tab-pane p-0" id="template">
                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.lang" >
                                <option value="" ng-selected="!form.lang">Chọn mẫu in</option>
                                <option ng-repeat="lang in form.buy_templates2"
                                        ng-value="lang.code"
                                        ng-selected="form.lang == lang.code">
                                    <% lang.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['lang']">
                                <strong><% errors['lang'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group" ng-if="form.lang">
                            <label class="form-label">Mẫu in
                                <span class="text-danger">(*)</span>
                            </label>
                            <textarea rows="3" ng-model="form.template"  ck-editor-print></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['template']">
                                <strong><% errors['template'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" ng-if="form.comment">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.comment" disabled>
                    </textarea>
                </div>
            </div>
        </div>

    </div>
</div>

@include('partials.modals.searchProduct')
<style>
	#select-position-table_filter {
		display: none;
	}
</style>


<div class="modal fade" id="delivery_list_products" tabindex="-1" role="dialog" aria-labelledby="listProductLable" aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 id="listProductLable" class="semi-bold">Danh sách hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                        <tr>
                            <th class="text-center v-align-middle">STT</th>
                            <th class="text-center v-align-middle td-width-300">Tên hàng hóa</th>
                            <th class="text-center v-align-middle">Mã</th>
                            <th class="text-center v-align-middle">Model</th>
                            <th class="text-center v-align-middle">Code đặt hàng</th>
                            <th class="text-center v-align-middle">Xuất xứ</th>
                            <th class="text-center v-align-middle">Đơn vị</th>

                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in delivery_list_products">
                            <td class="text-center"><% $index + 1 %></td>
                            <td class="td-width-300">
                                <span><% product.english_name %></span>
                                <div><b>Tên TV: </b><span class="text-danger"><% product.product_name %></span></div>
                            </td>
                            <td><% product.product_code %></td>
                            <td><% product.model_name %></td>
                            <td><% product.all_barcodes %></td>
                            <td><% product.origin_name %></td>
                            <td><% product.unit_name %></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>


@include('orders.buy_contract2.search_promotion_modal')
@include('orders.buy_contract2.search_guarantee_modal')
@include('orders.buy_contract2.search_discrepancy_modal')
@include('partials.modals.searchCustomer')

