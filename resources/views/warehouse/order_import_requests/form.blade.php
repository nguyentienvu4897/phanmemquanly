<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_at %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3" ng-if="form.product_arrived_notify">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chọn phiếu báo hàng về</label>
                            <div class="input-group mb-0">
                                <div class="form-control">
                                    <a class="p-0" href="/admin/orders/product_arrived_notify2/<% form.product_arrived_notify.id ? form.product_arrived_notify.id : 0 %>/show"
                                        target="_blank">
                                        <% form.product_arrived_notify.code ? form.product_arrived_notify.code : '-' %>
                                    </a>
                                </div>
                                <span class="input-group-btn" ng-if="!show">
                                    <button class="btn btn-info" type="button" ng-click="searchInvoice2.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['invoice2_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="!form.product_arrived_notify">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chọn Invoice</label>
                            <div class="input-group mb-0">
                                <div class="form-control">
                                    <a class="p-0" href="/admin/orders/invoice2/<% form.invoice2.id ? form.invoice2.id : 0 %>/show"
                                        target="_blank">
                                        <% form.invoice2.code ? form.invoice2.code : '-' %>
                                    </a>
                                </div>
                                <span class="input-group-btn" ng-if="!show">
                                    <button class="btn btn-info" type="button" ng-click="searchInvoice2.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['invoice2_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                <input class="border-checkbox" type="checkbox" id="nhap_thang" ng-model="form.is_import_direct" ng-disabled="show">
                                <label class="border-checkbox-label" for="nhap_thang">Nhập thẳng</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.product_arrived_notify">
                        <div class="form-group custom-group">
                            <label>Số Invoice</label>
                            <div class="form-control">
                                <a href="/admin/orders/invoice2/<% form.invoice2_id ? form.invoice2_id : 0 %>/show"
                                    target="_blank">
                                    <% form.invoice2_code ? form.invoice2_code : '-' %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Ngày Invoice</label>
                            <input type="text" class="form-control" value="<% form.invoice2_date | toDate | date:'dd/MM/yyyy' %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Số hợp đồng</label>
                            <div class="form-control">
                                <a href="/admin/orders/buy_contract2/<% form.buy_contract2_id ? form.buy_contract2_id : 0 %>/show" target="_blank">
                                    <% form.buy_contract2_code ? form.buy_contract2_code : '-' %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Nhà cung cấp</label>
                            <input type="text" class="form-control" value="<% form.supplier_name %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.invoice2.need_custom_declaration">
                        <div class="form-group custom-group">
                            <label class="required-label">Ngày tờ khai</label>
                            <input type="text" class="form-control date" ng-model="form.declaration_date" disabled>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['declaration_date'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6" ng-if="form.invoice2.need_custom_declaration">
                        <div class="form-group custom-group">
                            <label class="required-label">Số tờ khai</label>
                            <div class="form-control">
                                <span ng-repeat="d in form.customs_declarations" class="btn btn-primary mr-2">
                                    <a class="text-white" target="_blank" href="/admin/orders/custom_declarations/<% d.declaration_number %>/showByNumber">
                                        <% d.declaration_number %>
                                    </a>
                                </span>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-3" ng-if="!form.is_import_direct">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Kho nhập</label>
                            <select class="form-control select2-dynamic" ng-model="form.warehouse_id" ng-disabled="show">
                                <option value="">Chọn kho nhập</option>
                                <option ng-repeat="s in form.warehouses" value="<% s.id %>" ng-selected="s.id == form.warehouse_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['warehouse_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    @if (isset($object) && $object->canApprove())
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tk chi phí sản xuất KD dỡ dang</label>
                            <select class="form-control select2" ng-model="form.account_cost_id">
                                <option value="" ng-selected="!form.account_cost_id">Chọn tài khoản</option>
                                <option ng-repeat="s in accounts" value="<% s.id %>" ng-selected="s.id == form.account_cost_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['account_cost_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    @else
                    <div class="col-md-3" ng-if="form.status == 1">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tk chi phí sản xuất KD dỡ dang</label>
                            <select class="form-control select2" ng-model="form.account_cost_id" disabled>
                                <option value="" ng-selected="!form.account_cost_id">Chọn tài khoản</option>
                                <option ng-repeat="s in accounts" value="<% s.id %>" ng-selected="s.id == form.account_cost_id">
                                    <% s.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>



                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm (PDF): </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.invoice2.documents" ng-if="!form.id">
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)" ng-if="!show">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div ng-if="!show" class="document-item" ng-repeat="d in addition_attachments" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item" ng-if="!show">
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
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#hang_hoa"
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa - Chi phí
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi_quoc_te"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi_quoc_te')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi_quoc_te')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí quốc tế có tính thuế nhập khẩu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi_quoc_te_khong_tinh_thue"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi_quoc_te_khong_tinh_thue')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi_quoc_te_khong_tinh_thue')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí quốc tế không tính thuế nhập khẩu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi_noi_dia"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi_noi_dia')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi_noi_dia')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí giao nhận hàng nội địa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#phan_bo"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('phan_bo')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('phan_bo')" title="Vui lòng kiểm tra lại mục này"></i> Phân bổ chi phí tính thuế <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-if="form.status == 1">
                        <a class="nav-link" data-toggle="tab" href="#hach_toan" role="tab" aria-expanded="false">
                            Hạch toán
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0" id="hang_hoa" >
                        <div class="card-header d-flex">
                            <h4>1. Hàng hóa</h4>
                        </div>
                        <div class="table-responsive basic-table mb-5" style="max-height: 700px;">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="space-normal">PI</th>
                                        <th class="space-normal">Model</th>
                                        <th class="space-normal">Code đặt hàng</th>
                                        <th class="td-width-300">Hàng hóa</th>
                                        <th class="space-normal">ĐVT</th>
                                        <th class="space-normal">Tổng SL</th>
                                        <th class="space-normal">Đơn giá (<% form.currency.name %>)</th>
                                        <th class="space-normal">Thành tiền (<% form.currency.name %>)</th>
                                        <th>Khách hàng</th>
                                        <th class="space-normal">SL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.invoice2.products">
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
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit.name %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                            <% product.qty | number %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat="c in product.details">
                                        <td rowspan="<% c.rowspan %>" class="text-right v-align-middle">
                                            <% c.price %>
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
                                                <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                    - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                </div>
                                                <b>Tồn kho</b>
                                            </div>
                                        </td>
                                        <td class="v-align-middle"><% c.qty %></td>
                                    </tr>
                                    <tr ng-repeat-end class="p-0 border-none"></tr>
                                    <tr ng-if="!form.invoice2.products.length">
                                        <td colspan="11">Không có hàng hóa</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header d-flex">
                            <h4>2. Khuyến mại</h4>
                        </div>
                        <div class="mb-5">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-300">Hàng hóa</th>
                                        <th>ĐVT</th>
                                        <th>SL</th>
                                        <th>Đơn giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền (<% form.currency.name %>)</th>
                                        <th>Đơn giá sau giảm giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền sau giảm giá (<% form.currency.name %>)</th>
                                        <th>
                                            <p class="mb-1"> Khai hải quan </p>
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="check_all_customs_declaration" ng-model="form.invoice2.check_all_customs_declaration" disabled>
                                                    <label class="border-checkbox-label m-0" for="check_all_customs_declaration"></label>
                                                </div>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.invoice2.promotions">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td class="td-width-300">
                                            <div><b><% product.product_name %></b></div>
                                            <div><b>Tên TV:</b> <% product.product.name %></div>
                                            <div><b>Mã hàng:</b> <% product.product.code %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.unit.name %></td>
                                        <td class="v-align-middle">
                                            <% product.qty %>
                                            <div><b>Hợp đồng: </b> <% product.contract_qty | number %></div>
                                            <div ng-repeat="p in product.annex_addition_json">
                                                <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                            </div>
                                        </td>
                                        <td class="v-align-middle text-right"> <% product.price %> </td>
                                        <td class="v-align-middle text-right"><% product.amount | number:0 %></td>
                                        <td class="v-align-middle text-right"><% product.price_after_discount %></td>
                                        <td class="v-align-middle text-right"><% product.amount_after_discount | number:0 %></td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_<% $index %>" ng-model="product.customs_declaration" disabled>
                                                    <label class="border-checkbox-label m-0" for="customs_declaration<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.invoice2.promotions.length">
                                        <td colspan="9">Không có hàng khuyến mại</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header d-flex">
                            <h4>3. Hàng bảo hành</h4>
                        </div>
                        <div class="mb-5">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-300">Hàng hóa</th>
                                        <th>ĐVT</th>
                                        <th>SL</th>
                                        <th>Đơn giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền (<% form.currency.name %>)</th>
                                        <th>Đơn giá sau giảm giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền sau giảm giá (<% form.currency.name %>)</th>
                                        <th>
                                            <p class="mb-1">Khai hải quan</p>
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="form.invoice2.check_all_customs_declaration_guarantee" disabled>
                                                    <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                </div>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.invoice2.product_guarantees">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td class="td-width-300">
                                            <div><b><% product.product_name %></b></div>
                                            <div><b>Tên TV:</b> <% product.product.name %></div>
                                            <div><b>Mã hàng:</b> <% product.product.code %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.unit.name %></td>
                                        <td class="v-align-middle">
                                            <% product.qty %>
                                            <div><b>Hợp đồng: </b> <% product.contract_qty | number %></div>
                                            <div ng-repeat="p in product.annex_addition_json">
                                                <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                            </div>
                                        </td>
                                        <td class="v-align-middle text-right"><% product.price %></td>
                                        <td class="v-align-middle text-right"><% product.amount | number:0 %></td>
                                        <td class="v-align-middle text-right"><% product.price_after_discount %></td>
                                        <td class="v-align-middle text-right"><% product.amount_after_discount | number:0 %></td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="product.customs_declaration" disabled>
                                                    <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.invoice2.product_guarantees.length">
                                        <td colspan="9">Không có hàng bảo hành</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header d-flex">
                            <h4>4. Hàng thừa thiếu</h4>
                        </div>
                        <div class="mb-5">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-300">Hàng hóa</th>
                                        <th>ĐVT</th>
                                        <th>SL</th>
                                        <th>Đơn giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền (<% form.currency.name %>)</th>
                                        <th>Đơn giá sau giảm giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền sau giảm giá (<% form.currency.name %>)</th>
                                        <th>
                                            <p class="mb-1">Khai hải quan</p>
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="form.invoice2.check_all_customs_declaration_guarantee" disabled>
                                                    <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                </div>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.invoice2.product_discrepancies">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td class="td-width-300">
                                            <div><b><% product.product_name %></b></div>
                                            <div><b>Tên TV:</b> <% product.product.name %></div>
                                            <div><b>Mã hàng:</b> <% product.product.code %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.unit.name %></td>
                                        <td class="v-align-middle">
                                            <% product.qty %>
                                            <div><b>Hợp đồng: </b> <% product.contract_qty | number %></div>
                                            <div ng-repeat="p in product.annex_addition_json">
                                                <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                            </div>
                                        </td>
                                        <td class="v-align-middle text-right"><% product.price %></td>
                                        <td class="v-align-middle text-right"><% product.amount | number:0 %></td>
                                        <td class="v-align-middle text-right"><% product.price_after_discount %></td>
                                        <td class="v-align-middle text-right"><% product.amount_after_discount | number:0 %></td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section" title="Khai hải quan">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="product.customs_declaration" disabled>
                                                    <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.invoice2.product_discrepancies.length">
                                        <td colspan="9">Không có hàng thừa thiếu</td>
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
                                        <th style="width:100px">STT</th>
                                        <th>Tên chi phí</th>
                                        <th>Giá trị</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.invoice2.costs">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td>
                                            <% cost.value %>
                                            <div><b>Hợp đồng: </b> <% cost.contract_value | number %></div>
                                            <div ng-repeat="p in cost.annex_addition_json">
                                                <b>Phụ lục <% p.code %>:</b><% p.value | number %>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.invoice2.costs.length">
                                        <td colspan="4">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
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
                                    <input class="form-control text-right disable-color" value="<% form.invoice2.total_product_cost | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tổng chi phí
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.invoice2.sum_cost | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tổng giảm giá
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" ng-model="form.invoice2.sale_invoice" type="text" disabled/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tổng giá trị Invoice
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.invoice2.amount_invoice | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tiền đã thanh toán theo HĐ
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.invoice2.payed_contract %>" type="text"
                                            disabled />
                                </div>
                            </div>

                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tiền đã thanh toán theo Invoice
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" ng-model="form.invoice2.payed_invoice" type="text" disabled />
                                </div>
                            </div>

                            <div class="row">
                                <div class="offset-md-6 col-md-3 text-right">
                                    Tiền phải thanh toán theo Invoice
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right disable-color" value="<% form.invoice2.payment_invoice | number %>" type="text"
                                            disabled />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0 basic-table" id="chi_phi_quoc_te">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th class="td-width-200">Tên chi phí <span class="text-danger">(*)</span></th>
                                <th class="td-width-150">Giá trị <span class="text-danger">(*)</span></th>
                                <th class="td-width-150">Đơn vị tiền <span class="text-danger">(*)</span></th>
                                <th class="space-normal">Tỉ giá <span class="text-danger">(*)</span></th>
                                <th>Giá trị (VNĐ)</th>
                                <th class="td-width-250">Nhà cung cấp <span class="text-danger">(*)</span></th>
                                <th>File đính kèm <span class="text-danger">(*)</span></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.foreign_costs">
                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td class="td-width-200 v-align-middle">
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id" disabled>
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.cost_id']">
                                            <strong><% errors['foreign_costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle td-width-150">
                                        <input class="form-control text-right" type="text" ng-model="cost.value" disabled>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.value']">
                                            <strong><% errors['foreign_costs.' + $index + '.value'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="td-width-150 v-align-middle">
                                        <select class="form-control select2-dynamic" ng-model="cost.currency_id" disabled>
                                            <option value="">Chọn đơn vị tiền</option>
                                            <option ng-repeat="c in currencies" ng-value="c.id" ng-selected="cost.currency_id == c.id">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.currency_id']">
                                            <strong><% errors['foreign_costs.' + $index + '.currency_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control text-right" type="text" ng-model="cost.exchange_rate" ng-disabled="cost.exchange_rate">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.exchange_rate']">
                                            <strong><% errors['foreign_costs.' + $index + '.exchange_rate'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-right v-align-middle"><% cost.exchanged_value | number %></td>
                                    <td class="td-width-250 v-align-middle">
                                        <select ng-if="!show" class="form-control select2-dynamic" ng-model="cost.supplier_id" disabled>
                                            <option value="">Chọn NCC</option>
                                            <option ng-repeat="t in form.suppliers" ng-value="t.id" ng-selected="cost.supplier_id == t.id" title="<% t.fullname %>">
                                                <% t.fullname %>
                                            </option>
                                        </select>
                                        <span ng-if="show"><% cost.supplier_name %></span>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['foreign_costs.' + $index + '.supplier_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="document-item m-0"
                                                title="<% cost.file_name ? cost.file_name : 'Chọn file' %>">
                                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="foreign_document<% $index %>" ng-if="!cost.file_name" title="Chọn file"></label>
                                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="foreign_document<% $index %>" ng-if="cost.file_name" title="Chọn file"></label>
                                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="foreign_document<% $index %>"><% cost.file_name ? cost.file_name : 'Chọn file' %></label>
                                                <input class="d-none foreign_attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="foreign_document<% $index %>" disabled>
                                            </div>
                                            <a href="<% cost.attachment %>" target="_blank" ng-if="cost.attachment && !cost._file_name"><small>Xem file</small></a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.attachment']">
                                            <strong><% errors['foreign_costs.' + $index + '.attachment'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                <tr ng-if="!form.foreign_costs.length">
                                    <td colspan="10">Không có chi phí</td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['foreign_costs']">
                            <strong><% errors['foreign_costs'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0 basic-table" id="chi_phi_quoc_te_khong_tinh_thue">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2" class="td-width-200">Tên chi phí <span class="text-danger">(*)</span></th>
                                <th rowspan="2" class="td-width-150">Giá trị <span class="text-danger">(*)</span></th>
                                <th rowspan="2" class="td-width-150">Đơn vị tiền <span class="text-danger">(*)</span></th>
                                <th rowspan="2" class="space-normal">Tỉ giá <span class="text-danger">(*)</span></th>
                                <th rowspan="2">Giá trị (VNĐ)</th>
                                <th colspan="2">VAT</th>
                                <th rowspan="2">Giá trị sau VAT (VNĐ)</th>
                                <th rowspan="2" class="td-width-250">Nhà cung cấp <span class="text-danger">(*)</span></th>
                                <th rowspan="2">File đính kèm <span class="text-danger">(*)</span></th>
                                <th rowspan="2"></th>
                            </tr>
                            <tr>
                                <th class="td-width-75">%</th>
                                <th>Số tiền</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.foreign_costs_not_tax">
                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td class="td-width-200 v-align-middle">
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id" ng-disabled="show">
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.cost_id']">
                                            <strong><% errors['foreign_costs_not_tax.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle td-width-150">
                                        <input class="form-control text-right" type="text" ng-model="cost.value_before_vat" ng-disabled="show">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.value_before_vat']">
                                            <strong><% errors['foreign_costs_not_tax.' + $index + '.value_before_vat'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="td-width-150 v-align-middle">
                                        <select class="form-control select2-dynamic" ng-model="cost.currency_id" ng-disabled="show">
                                            <option value="">Chọn đơn vị tiền</option>
                                            <option ng-repeat="c in currencies" ng-value="c.id" ng-selected="cost.currency_id == c.id">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.currency_id']">
                                            <strong><% errors['foreign_costs_not_tax.' + $index + '.currency_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control text-right" type="text" ng-model="cost.exchange_rate" ng-disabled="cost.exchange_rate == 1 || show">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.exchange_rate']">
                                            <strong><% errors['foreign_costs_not_tax.' + $index + '.exchange_rate'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-right v-align-middle"><% cost.exchanged_value | number %></td>
                                    <td class="text-right v-align-middle td-width-75">
                                        <input class="form-control text-right" ng-model="cost.vat_percent" ng-disabled="show" />
                                    </td>
                                    <td class="text-right v-align-middle"><% cost.vat_cost | number %></td>
                                    <td class="text-right v-align-middle"><% cost.value | number %></td>
                                    <td class="td-width-250 v-align-middle">
                                        <select ng-if="!show" class="form-control select2-dynamic" ng-model="cost.supplier_id" ng-disabled="show">
                                            <option value="">Chọn NCC</option>
                                            <option ng-repeat="t in form.suppliers" ng-value="t.id" ng-selected="cost.supplier_id == t.id" title="<% t.fullname %>">
                                                <% t.fullname %>
                                            </option>
                                        </select>
                                        <span ng-if="show"><% cost.supplier_name %></span>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['foreign_costs_not_tax.' + $index + '.supplier_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="document-item m-0"
                                                title="<% cost.file_name ? cost.file_name : 'Chọn file' %>">
                                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="foreign_not_tax_document<% $index %>" ng-if="!cost.file_name" title="Chọn file"></label>
                                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="foreign_not_tax_document<% $index %>" ng-if="cost.file_name" title="Chọn file"></label>
                                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="foreign_not_tax_document<% $index %>"><% cost.file_name ? cost.file_name : 'Chọn file' %></label>
                                                <input ng-disabled="show" class="d-none foreign_not_tax_attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="foreign_not_tax_document<% $index %>">
                                            </div>
                                            <a href="<% cost.attachment %>" target="_blank" ng-if="cost.attachment && !cost._file_name"><small>Xem file</small></a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.attachment']">
                                            <strong><% errors['foreign_costs_not_tax.' + $index + '.attachment'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle" ng-if="!show">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeForeignCostNotTax($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.foreign_costs_not_tax.length">
                                    <td colspan="11">Không có chi phí</td>
                                </tr>
                                <tr>
                                    <td colspan="11" class="text-center" ng-if="!show">
                                        <button class="btn btn-link p-0" ng-click="form.addForeignCostNotTax()">
                                            <i class="fa fa-plus"></i> Thêm chi phí
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['foreign_costs_not_tax']">
                            <strong><% errors['foreign_costs_not_tax'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0 basic-table" id="chi_phi_noi_dia">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" class="td-width-200">Tên chi phí</th>
                                    <th rowspan="2" class="td-width-150">Giá trị trước VAT (VNĐ) <span class="text-danger">(*)</span></th>
                                    <th colspan="2">VAT</th>
                                    <th rowspan="2">Giá trị sau VAT (VNĐ)</th>
                                    <th rowspan="2" class="td-width-350">Nhà cung cấp <span class="text-danger">(*)</span></th>
                                    <th rowspan="2">Ghi chú</th>
                                    <th rowspan="2">File đính kèm <span class="text-danger">(*)</span></th>
                                    <th rowspan="2"></th>
                                </tr>
                                <tr>
                                    <th>%</th>
                                    <th>Giá trị</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.inland_costs">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td class="td-width-200">
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id" ng-disabled="show">
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['inland_costs.' + $index + '.cost_id']">
                                            <strong><% errors['inland_costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="td-width-150">
                                        <input class="form-control text-right" type="text" ng-model="cost.value_before_vat" ng-disabled="show">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['inland_costs.' + $index + '.value_before_vat']">
                                            <strong><% errors['inland_costs.' + $index + '.value_before_vat'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="td-width-100">
                                        <input class="form-control" type="text" ng-model="cost.vat_percent" ng-disabled="show">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['inland_costs.' + $index + '.vat_percent']">
                                            <strong><% errors['inland_costs.' + $index + '.vat_percent'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-right"><% cost.vat_cost | number %></td>
                                    <td class="text-right"><% cost.value | number %></td>
                                    <td class="td-width-350">
                                        <select ng-if="!show" class="form-control select2-dynamic supplier-chooser" ng-model="cost.supplier_id" ng-disabled="show" >
                                            <option value="">Chọn NCC</option>
                                            <option ng-repeat="t in form.suppliers" ng-value="t.id" ng-selected="cost.supplier_id == t.id" title="<% t.fullname %>">
                                                <% t.fullname %>
                                            </option>
                                        </select>
                                        <span ng-if="show"><% cost.supplier_name %></span>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['inland_costs.' + $index + '.supplier_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.note" ng-disabled="show">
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
                                                <input ng-disabled="show" class="d-none inland_attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="inland_document<% $index %>">
                                            </div>
                                            <a href="<% cost.attachment %>" target="_blank" ng-if="cost.attachment && !cost._file_name"><small>Xem file</small></a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['inland_costs.' + $index + '.attachment']">
                                            <strong><% errors['inland_costs.' + $index + '.attachment'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button" ng-if="!show"
                                            ng-click="form.removeInlandCost($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.inland_costs.length">
                                    <td colspan="9">Không có chi phí</td>
                                </tr>
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <button class="btn btn-link p-0" ng-click="form.addInlandCost()" ng-if="!show">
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
                    <div class="tab-pane p-0 active" id="phan_bo">
                        <div ng-if="form.invoice2 && form.invoice2.id">
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="required-label">Tỉ giá tính thuế</label>
                                        <input class="form-control" type="text" ng-model="form.exchange_rate" disabled>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['exchange_rate']">
                                            <strong><% errors['exchange_rate'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Tổng chi phí NCC (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.sum_supplier_cost | my_number" disabled>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Tổng chi phí quốc tế tính thuế (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.sum_foreign_cost_with_tax | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Tổng chi phí quốc tế không tính thuế (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.sum_foreign_cost_not_tax | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Chi phí giao nhận hàng nội địa (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.sum_inland_cost | my_number" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive basic-table">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" class="space-normal">PI</th>
                                            <th rowspan="2" class="space-normal">Model</th>
                                            <th rowspan="2" class="space-normal">Code đặt hàng</th>
                                            <th rowspan="2" class="td-width-300">Hàng hóa</th>
                                            <th rowspan="2" class="space-normal">ĐVT</th>
                                            <th rowspan="2" class="space-normal">SL</th>
                                            <th rowspan="2" class="space-normal">Giá trị sau thuế nhập khẩu</th>
                                            <th colspan="2" class="space-normal">VAT hàng NK</th>
                                            <th rowspan="2" class="space-normal">Chi phí quốc tế không tính thuế NK</th>
                                            <th rowspan="2" class="space-normal">Chi phí giao nhận hàng nội địa</th>
                                        </tr>
                                        <tr>
                                            <th class="space-normal">%</th>
                                            <th class="td-width-125">Giá trị</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products | filter: {val_customs_declaration: 2} track by $index">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td class="v-align-middle">
                                                <div ng-if="product.pi_number"><b>Số PI:</b> <a target="_blank" href="/admin/orders/purchase_invoice/<% product.purchase_invoice.id %>/show"><% product.pi_number %></a></div>
                                                <div ng-if="product.pi_date"><b>Ngày PI:</b> <% product.pi_date | toDate | date:'dd/MM/yyyy' %></div>
                                            </td>
                                            <td class="v-align-middle">
                                                <% product.model_name %>
                                            </td>
                                            <td class="v-align-middle">
                                                <% product.all_barcodes %>
                                            </td>
                                            <td class="td-width-300">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            </td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-center"><% product.qty | my_number %></td>
                                            <td class="text-right"><% product.amount_after_vat | numberDecimal4 %></td>
                                            <td class="text-right"><% product.vat_percent | my_number %></td>
                                            <td class="text-right"><% product.vat_cost | numberDecimal4 %></td>
                                            <td class="text-right"><% product.foreign_cost_not_tax | my_number %></td>
                                            <td class="text-right"><% product.inland_cost | my_number %></td>
                                        </tr>

                                        <tr ng-if="form.products.length">
                                            <td colspan="6" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-right"><b><% form.total.qty | my_number %></b></td>
                                            <td class="text-right"><b><% form.total.amount_after_vat | numberDecimal4 %></b></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><b><% form.total.vat_cost | numberDecimal4 %></b></td>
                                            <td class="text-right"><b><% form.total.foreign_cost_not_tax | my_number %></b></td>
                                            <td class="text-right"><b><% form.total.inland_cost | my_number %></b></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['products']">
                                    <strong><% errors['products'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div ng-if="!form.invoice2 || !form.invoice2.id">
                            Chưa chọn Invoice
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['products']">
                            <strong><% errors['products'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0" id="hach_toan">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="v-align-middle">Tên tài khoản</th>
                                    <th class="v-align-middle">Số tài khoản</th>
                                    <th class="v-align-middle">Nợ nguyên tệ</th>
                                    <th class="v-align-middle">Có nguyên tệ</th>
                                    <th class="v-align-middle">ĐVT</th>
                                    <th class="v-align-middle">Nợ</th>
                                    <th class="v-align-middle">Có</th>
                                    <th class="v-align-middle">Mã đối tượng</th>
                                    <th class="v-align-middle">Tên đối tượng</th>
                                    <th class="v-align-middle">Mã phí</th>
                                    <th class="v-align-middle">Mã vụ việc</th>
                                    <th class="v-align-middle">Tên vụ việc</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="a in form.accounting track by $index">
                                    <td class="text-left"><% a.account.name %></td>
                                    <td class="text-left"><% a.account.identify_number %></td>
                                    <td class="text-right v-align-middle"><% a.type == 1 ?  (a.money_value | numberOrHyphen) : '' %></td>
                                    <td class="text-right v-align-middle"><% a.type == 2 ?  (a.money_value | numberOrHyphen) : '' %></td>
                                    <td class="text-right v-align-middle"><% a.currency.code %></td>
                                    <td class="text-right v-align-middle"><% a.type == 1 ?  (a.money_value_exchange | numberOrHyphen) : '' %></td>
                                    <td class="text-right v-align-middle"><% a.type == 2 ? (a.money_value_exchange  | numberOrHyphen)  : '' %></td>

                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.customer_id && a.customer.code"><% a.customer.code %></span>
                                        <span ng-if="a.employee_id"><% a.employee.info.code %></span>
                                        <span ng-if="a.product_id"><% a.product.code %></span>
                                        <span ng-if="a.customer_id && !a.customer.code"><% a.supplier.code %></span>
                                        <span ng-if="a.obj_department_id"><% a.obj_department.code %></span>
                                    </td>
                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.customer_id && a.customer.fullname"><% a.customer.fullname %></span>
                                        <span ng-if="a.employee_id"><% a.employee.info.fullname %></span>
                                        <span ng-if="a.product_id"><% a.product.name %></span>
                                        <span ng-if="a.customer_id && !a.customer.fullname"><% a.supplier.fullname %></span>
                                        <span ng-if="a.obj_department_id"><% a.obj_department.name %></span>
                                        <span ng-if="a.obj_part_id"><% a.obj_part.name %></span>
                                    </td>
                                    <td class="text-left v-align-middle" >
                                        <span ng-if="a.cost_debt_id"><% a.cost_debt.code %></span>
                                    </td>
                                    <td class="text-left v-align-middle" >
                                        <span ng-if="a.work_id"><% a.work.code %></span>
                                    </td>
                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.work_id"><% a.work.name %></span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
        @if (isset($object) && $object->canApprove())
        <div class="card">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="form-control" rows="3" ng-model="form.comment"></textarea>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['comment'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
        @else
        <div class="card" ng-if="form.comment">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                </div>
            </div>
        </div>
        @endIf
    </div>

</div>

