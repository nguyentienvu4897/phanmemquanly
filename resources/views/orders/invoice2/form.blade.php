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
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nhà cung cấp</label>
                            <select class="form-control select2 select-supplier" ng-model="form.supplier_id" ng-disabled="isEdit">
                                <option value="">Chọn nhà cung cấp</option>
                                <option ng-repeat="s in suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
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
                            <label class="form-label required-label">Số hợp đồng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Số hợp đồng..."
                                       ng-model="form.buy_contract2_code" disabled>
                                <span class="input-group-btn" ng-if="form.supplier_id && !isEdit">
                                    <button class="btn btn-default" type="button" ng-click="form.buyContract2Modal()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.buy_contract2_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số Invoice</label>
                            <input class="form-control" ng-model="form.code" type="text" ng-disabled="form.disabled_check_all">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ngày Invoice</label>
                            <input class="form-control date" type="text" ng-model="form.invoice_date">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['invoice_date'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nước xuất khẩu</label>
                            <select class="form-control select2" ng-model="form.nation_id">
                                <option value="">Chọn nước xuất khẩu</option>
                                <option ng-repeat="s in nations" value="<% s.id %>" ng-selected="s.id == form.nation_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['nation_id']">
                                <strong><% errors['nation_id'][0] %></strong>
                            </span>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Điều kiện giao hàng</label>
                            <select class="form-control select2" ng-model="form.delivery_condition_id">
                                <option value="">Điều kiện giao hàng</option>
                                <option ng-repeat="s in form.delivery_conditions" value="<% s.id %>" ng-selected="s.id == form.delivery_condition_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" >
                                <strong><% errors['delivery_condition_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ lấy hàng</label>
                            <select class="form-control select2" ng-model="form.address">
                                <option value="">Địa chỉ</option>
                                <option ng-repeat="s in form.addresses" value="<% s.address %>" ng-selected="s.address == form.address">
                                    <% s.address %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" >
                                <strong><% errors['address'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Cảng đi</label>
                            <select class="form-control select2" ng-model="form.start_port_id">
                                <option value="">Cảng đi</option>
                                <option ng-repeat="s in form.start_ports" value="<% s.id %>" ng-selected="s.id == form.start_port_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" >
                                <strong><% errors['start_port_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Cảng đến</label>
                            <select class="form-control select2 select-currency" ng-model="form.end_port_id">
                                <option value="">Cảng đến</option>
                                <option ng-repeat="s in ports" value="<% s.id %>" ng-selected="s.id == form.end_port_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" >
                                <strong><% errors['end_port_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ngày giao hàng thực tế</label>
                            <input class="form-control date" type="text" ng-model="form.actual_delivery_date">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['actual_delivery_date'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Lý do giao chậm</label>
                            <input type="text" class="form-control" ng-model="form.slow_reason" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['slow_reason'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
							<input type="text" class="form-control" ng-model="form.note" />
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm (PDF): </label>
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
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
									<label class="fa fa-plus fa-2x text-secondary cursor-pointer mb-0" for="attachments-chooser"></label>
                                    <input class="d-none" type="file" accept=".pdf" id="attachments-chooser" multiple>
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
                <ul class="nav nav-tabs  tabs nav-quotation tab-sticky" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hop_dong"
                        role="tab" aria-expanded="true">Chọn hàng hóa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#invoice" role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('invoice')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('invoice')" title="Vui lòng kiểm tra lại mục này"></i> Invoice <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hop_dong">
                        <div ng-if="loading.search">
                            <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!loading.search && !form.contract_products.length">
                            Chưa có dữ liệu
                        </div>
                        <div ng-if="!loading.search && form.contract_products.length" class="table-responsive basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2" class="space-normal">PI</th>
                                        <th rowspan="2" class="space-normal">Model</th>
                                        <th rowspan="2" class="space-normal">Code đặt hàng</th>
                                        <th class="td-width-250" rowspan="2">Hàng hóa</th>
                                        <th rowspan="2">ĐVT</th>
                                        <th colspan="8">Chi tiết</th>
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th rowspan="2" class="space-normal">DK giao hàng </th>
                                        <th class="td-width-150" rowspan="2">Phương thức giao</th>
                                        <th class="td-width-150" rowspan="2">Nhóm cảng đến</th>
                                        <th class="td-width-250" rowspan="2">Khách hàng</th>
                                        <th rowspan="2" class="space-normal">SL HĐ</th>
                                        <th rowspan="2" class="space-normal">SL đã Invoice</th>
                                        <th rowspan="2" class="td-width-75">SL Invoice <span class="text-danger">(*)</span></th>
                                        <th class="space-normal">
                                            <div class="border-checkbox-section" title="Thêm Invoice">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all" ng-change="form.calculateProducts();" ng-disabled="form.disabled_check_all">
                                                    <label class="border-checkbox-label m-0" for="checkAll"></label>
                                                </div>
                                            </div>
                                        </th>
                                        <th rowspan="2">Phụ lục</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.contract_products track by $index" ng-if="product.isShow">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <div ng-if="product.pi_number"><b>Số PI:</b> <% product.pi_number %></div>
                                            <div ng-if="product.pi_date"><b>Ngày PI:</b> <% product.pi_date %></div>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.all_barcodes %></td>
                                        <td rowspan="<% product.rowspan %>" class="td-width-250 v-align-middle">
                                            <div><b><% product.product_name %></b></div>
											<div><b>Tên TV:</b> <% product.product.name %></div>
											<div><b>Mã hàng:</b> <% product.product.code %></div>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                    </tr>
                                    <tr ng-repeat="c in product.details" ng-if="product.isShow">
                                        <td class="v-align-middle"><% c.delivery_expected_time %></td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.method" disabled>
                                                <option value="">Chọn phương thức giao</option>
                                                <option ng-repeat="m in c.shipping_methods" ng-value="m.id" ng-selected="c.method == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.method" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="m in c.group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-250">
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
                                        <td class="v-align-middle text-center">
                                            <% c.invoice_qty | number:0 %>
                                        </td>
                                        <td class="v-align-middle text-center">
                                            <input type="text" class="form-control" ng-model="c.available_qty" ng-change="form.calculateProducts();" ng-disabled="c.invoice_stock_entry"/>
                                        </td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section" title="Thêm Invoice">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="need_create_invoice<% $parent.$parent.$index %><% $index %>" ng-model="c.need_create_invoice" ng-change="form.calculateProducts();" ng-disabled="c.invoice_stock_entry">
                                                    <label class="border-checkbox-label m-0" for="need_create_invoice<% $parent.$parent.$index %><% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="v-align-middle text-center">
                                            <% c.annex_addition_code %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="invoice">
                        <div class="card-header d-flex">
                            <h4>1. Hàng hóa</h4>
                        </div>
                        <div class="mb-5 basic-table" style="max-height: 700px;">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="space-normal">PI</th>
                                        <th class="space-normal">Model</th>
                                        <th class="space-normal">Code đặt hàng</th>
                                        <th class="td-width-350">Hàng hóa</th>
                                        <th>ĐVT</th>
                                        <th class="space-normal">Tổng SL</th>
                                        <th class="space-normal">Đơn giá (<% form.currency.name || form.currency %>)</th>
                                        <th class="space-normal">Thành tiền (<% form.currency.name || form.currency %>)</th>
                                        <th class="td-width-350">Khách hàng</th>
                                        <th class="space-normal">SL</th>
                                        <th class="space-normal">Phụ lục</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <div ng-if="product.pi_number"><b>Số PI:</b> <% product.pi_number %></div>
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
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                            <% product.qty | number %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat="c in product.details">
                                        <td rowspan="<% c.rowspan %>" class="text-right v-align-middle">
                                            <% c.price | numberDecimal4 %>
                                        </td>
                                        <td rowspan="<% c.rowspan %>" class="text-right v-align-middle">
                                            <% c.amount | number %>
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
                                        <td class="v-align-middle">
                                            <% c.qty %>
                                        </td>
                                        <td class="v-align-middle"><% c.annex_addition_code %></td>
                                    </tr>
                                    <tr ng-repeat-end class="p-0 border-none"></tr>
                                    <tr ng-if="!form.products.length">
                                        <td colspan="11">Không có hàng hóa</td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['products'][0] %></strong>
                            </span>
                        </div>

                        <div class="card-header d-flex">
                            <h4>2. Khuyến mại</h4>
                        </div>
                        <div class="mb-5 basic-table">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-300">Hàng hóa</th>
                                        <th>ĐVT</th>
                                        <th>Phương thức giao</th>
                                        <th>Nhóm cảng đến</th>
                                        <th>Ngày DK giao</th>
                                        <th>SL</th>
                                        <th>Đơn giá (<% form.currency.name || form.currency %>)</th>
                                        <th>Thành tiền (<% form.currency.name || form.currency %>)</th>
                                        <th>Đơn giá sau giảm giá (<% form.currency.name || form.currency %>)</th>
                                        <th>Thành tiền sau giảm giá (<% form.currency.name || form.currency %>)</th>
                                        <th>Bảo hành</th>
                                        <th>Dự kiến về cảng</th>
                                        <th>Dự kiến về kho</th>
                                        <th>
                                            <p class="mb-1"> Khai hải quan </p>
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="check_all_customs_declaration" ng-model="form.check_all_customs_declaration" disabled>
                                                    <label class="border-checkbox-label m-0" for="check_all_customs_declaration"></label>
                                                </div>
                                            </div>
                                        </th>
                                        {{-- <th></th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.promotions">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="td-width-300 v-align-middle">
                                            <div><b><% product.product_name %></b></div>
                                            <div><b>Tên TV:</b> <% product.product.name %></div>
                                            <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            <div><b>Model:</b> <% product.model_name %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.unit_name %></td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.method" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="td-width-150 v-align-middle"><% product.delivery_expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                        <td class="v-align-middle">
                                            <% product.qty %>
                                            <div>Hợp đồng: <% product.contract_qty | number %></div>
                                            <div ng-repeat="p in product.annex_addition_json">
                                                <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                            </div>
                                        </td>
                                        <td class="text-right v-align-middle"> <% product.price | numberDecimal4 %> </td>
                                        <td class="text-right v-align-middle"><% product.amount | number %></td>
                                        <td class="text-right v-align-middle"><% product.price_after_discount | numberDecimal4 %></td>
                                        <td class="text-right v-align-middle"><% product.amount_after_discount | number %></td>
                                        <td class="text-right v-align-middle"><% product.guarantee %></td>
                                        <td class="text-right v-align-middle"><% product.expected_port | toDate | date:'dd/MM/yyyy' %></td>
                                        <td class="text-right v-align-middle"><% product.expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                        <td class="text-center v-align-middle">
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_<% $index %>" ng-model="product.customs_declaration" disabled>
                                                    <label class="border-checkbox-label m-0" for="customs_declaration<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                        {{-- <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removePromotion($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td> --}}
                                    </tr>
                                    <tr ng-if="!form.promotions.length">
                                        <td colspan="10">Không có hàng khuyến mại</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header d-flex">
                            <h4>3. Hàng bảo hành</h4>
                        </div>
                        <div class="mb-5 basic-table">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-300">Hàng hóa</th>
                                        <th>ĐVT</th>
                                        <th>Phương thức giao</th>
                                        <th>Nhóm cảng đến</th>
                                        <th>Ngày DK giao</th>
                                        <th>SL</th>
                                        <th>Đơn giá (<% form.currency.name || form.currency %>)</th>
                                        <th>Thành tiền (<% form.currency.name || form.currency %>)</th>
                                        <th>Đơn giá sau giảm giá (<% form.currency.name || form.currency %>)</th>
                                        <th>Thành tiền sau giảm giá (<% form.currency.name || form.currency %>)</th>
                                        <th>Bảo hành</th>
                                        <th>Dự kiến về cảng</th>
                                        <th>Dự kiến về kho</th>
                                        <th>
                                            <p class="mb-1">Khai hải quan</p>
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="form.check_all_customs_declaration_guarantee" disabled>
                                                    <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                </div>
                                            </div>
                                        </th>
                                        {{-- <th></th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.product_guarantees">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="td-width-300 v-align-middle">
                                            <div><b><% product.product_name %></b></div>
                                            <div><b>Tên TV:</b> <% product.product.name %></div>
                                            <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            <div><b>Model:</b> <% product.model_name %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.unit_name %></td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.method" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="td-width-150 v-align-middle"><% product.delivery_expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                        <td class="v-align-middle">
                                            <% product.qty %>
                                            <div>Hợp đồng: <% product.contract_qty | number %></div>
                                            <div ng-repeat="p in product.annex_addition_json">
                                                <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                            </div>
                                        </td>
                                        <td class="text-right v-align-middle"><% product.price | numberDecimal4 %></td>
                                        <td class="text-right v-align-middle"><% product.amount | number %></td>
                                        <td class="text-right v-align-middle"><% product.price_after_discount | numberDecimal4 %></td>
                                        <td class="text-right v-align-middle"><% product.amount_after_discount | number %></td>
                                        <td class="text-right v-align-middle"><% product.guarantee %></td>
                                        <td class="text-right v-align-middle"><% product.expected_port | toDate | date:'dd/MM/yyyy' %></td>
                                        <td class="text-right v-align-middle"><% product.expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="product.customs_declaration" disabled>
                                                    <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                        {{-- <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeProductGuarantees($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td> --}}
                                    </tr>
                                    <tr ng-if="!form.product_guarantees.length">
                                        <td colspan="10">Không có hàng bảo hành</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header d-flex">
                            <h4>4. Hàng thừa thiếu</h4>
                        </div>
                        <div class="mb-5 basic-table">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-300">Hàng hóa</th>
                                        <th>ĐVT</th>
                                        <th>Phương thức giao</th>
                                        <th>Nhóm cảng đến</th>
                                        <th>Ngày DK giao</th>
                                        <th>SL</th>
                                        <th>Đơn giá (<% form.currency.name || form.currency %>)</th>
                                        <th>Thành tiền (<% form.currency.name || form.currency %>)</th>
                                        <th>Đơn giá sau giảm giá (<% form.currency.name || form.currency %>)</th>
                                        <th>Thành tiền sau giảm giá (<% form.currency.name || form.currency %>)</th>
                                        <th>Bảo hành</th>
                                        <th>Dự kiến về cảng</th>
                                        <th>Dự kiến về kho</th>
                                        <th>
                                            <p class="mb-1">Khai hải quan</p>
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="form.check_all_customs_declaration_guarantee" disabled>
                                                    <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                </div>
                                            </div>
                                        </th>
                                        {{-- <th></th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.product_discrepancies">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="td-width-300 v-align-middle">
                                            <div><b><% product.product_name %></b></div>
                                            <div><b>Tên TV:</b> <% product.product.name %></div>
                                            <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            <div><b>Model:</b> <% product.model_name %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.unit_name %></td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.method" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="td-width-150 v-align-middle"><% product.delivery_expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                        <td class="v-align-middle">
                                            <% product.qty %>
                                            <div>Hợp đồng: <% product.contract_qty | number %></div>
                                            <div ng-repeat="p in product.annex_addition_json">
                                                <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                            </div>
                                        </td>
                                        <td class="text-right v-align-middle"><% product.price | numberDecimal4 %></td>
                                        <td class="text-right v-align-middle"><% product.amount | number %></td>
                                        <td class="text-right v-align-middle"><% product.price_after_discount | numberDecimal4 %></td>
                                        <td class="text-right v-align-middle"><% product.amount_after_discount | number %></td>
                                        <td class="text-right v-align-middle"><% product.guarantee %></td>
                                        <td class="text-right v-align-middle"><% product.expected_port | toDate | date:'dd/MM/yyyy' %></td>
                                        <td class="text-right v-align-middle"><% product.expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="product.customs_declaration" disabled>
                                                    <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.product_discrepancies.length">
                                        <td colspan="10">Không có hàng thừa thiếu</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header d-flex">
                            <h4>5. Chi phí</h4>
                        </div>
                        <div class="mb-5">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên chi phí</th>
                                        <th>Giá trị <span class="text-danger">(*)</span></th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.costs">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
                                            <select class="form-control select2-dynamic" ng-model="cost.cost_id">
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
                                            <input class="form-control text-right" type="text" ng-model="cost.value">
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeCost($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.costs.length">
                                        <td colspan="4">Không có chi phí</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-center">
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
                            <h4>5. Thông tin thanh toán</h4>
                        </div>
                        <div class="card-block">
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tổng tiền hàng
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.total_product_cost | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tổng chi phí
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.sum_cost | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tổng giảm giá
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right" ng-model="form.sale_invoice" type="text" />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tổng giá trị Invoice
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.amount_invoice | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tiền đã thanh toán theo HĐ
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right" ng-model="form.payed_contract" type="text" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tiền đã thanh toán theo Invoice <span class="text-danger">(*)</span>
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right" ng-model="form.payed_invoice" type="text" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tiền phải thanh toán theo Invoice
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.payment_invoice | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                        </div>
                        <div class="card-header d-flex">
                            <h4>6. Thanh toán</h4>
                        </div>
                        <div class="mb-5">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>% thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Số tiền thanh toán</th>
                                    <th>Hình thức thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Ngày thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Ghi chú thanh toán</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="item in form.payments">
                                    <td class="v-align-middle text-center"><% $index + 1 %></td>
                                    <td class="v-align-middle">
                                        <input class="form-control is-number"
                                            ng-model="item.percent" type="text" ng-blur="form.checkPayment()">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.percent']">
                                            <strong><% errors['payments.' + $index + '.percent'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control is-number"
                                            ng-model="item.amount" type="text" ng-blur="form.checkPayment()">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.amount']">
                                            <strong><% errors['payments.' + $index + '.amount'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <select class="form-control" ng-model="item.payment_method">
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
                                        <input class="form-control date" ng-model="item.payment_time" type="text">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.payment_time']">
                                            <strong><% errors['payments.' + $index + '.payment_time'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="item.note" type="text">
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
                </div>
            </div>
        </div>
    </div>

</div>
<hr>
<div class="text-right">
	<button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
		<i ng-if="!loading.submit" class="fa fa-save"></i>
		<i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
		Lưu
	</button>
	{{-- <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(1)">
		<i ng-if="!loading.submit" class="fa fa-save"></i>
		<i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
		Lưu và duyệt
	</button> --}}
	<a href="{{ route('invoice2.index') }}?_type=all" class="btn btn-danger btn-cons">
		<i class="fa fa-remove"></i> Quay lại
	</a>
</div>
