
<style>
    .basic-table .head-col-1 {
        position: sticky;
        left: 0;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .basic-table .head-col-2 {
        position: sticky;
        left: 50px;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .basic-table .head-col-3 {
        position: sticky;
        left: 200px;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .basic-table .head-col-4 {
        position: sticky;
        left: 300px;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .basic-table .head-col-5 {
        position: sticky;
        left: 400px;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .text-primary-row {
        color: #1abc9c!important;
    }
    .text-primary-row a {
        color: #1abc9c!important;
    }
    .handle {
        cursor: move;
    }
</style>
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
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chọn Invoice</label>
                            <div class="input-group mb-0">
                                <div class="form-control">
                                    <a class="p-0" href="/admin/orders/invoice2/<% form.invoice2_id ? form.invoice2_id : 0 %>/show"
                                        target="_blank">
                                        <% form.invoice2_code | stringOrHyphen %>
                                    </a>
                                </div>
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchInvoice2.open()" ng-disabled="form.id || disabled">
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
                                    <% form.buy_contract2_code | stringOrHyphen %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Nhà cung cấp</label>
                            <div class="form-control">
                                <% form.supplier_name | stringOrHyphen %>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Số tờ khai</label>
                            <input type="text" class="form-control" ng-model="form.numbers" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['numbers']">
                                <strong><% errors['numbers'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Ngày tờ khai</label>
                            <input type="text" class="form-control date" ng-model="form.date" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['date'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Số TK đầu tiên</label>
                            <input type="text" class="form-control" ng-model="form.number_first" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['number_first'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Số TK tạm nhập tái xuất</label>
                            <input type="text" class="form-control" ng-model="form.tmp_number" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['tmp_number'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Chi cục hải quan</label>
                            <select class="form-control select2 revenue_unit" ng-model="form.revenue_unit_id" ng-change="changeRevenueUnit()" ng-disabled="show || disabled">
                                <option value="">Chọn chi cục hải quan</option>
                                <option value="<% r.id %>" ng-repeat="r in revenue_units" ng-selected="form.revenue_unit_id == r.id">
                                    <% r.revenue_unit_code %> - <% r.revenue_unit_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['revenue_unit_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Kho bạc</label>
                            <select class="form-control select2" ng-model="form.treasury_id" ng-disabled="show || disabled">
                                <option value="">Chọn kho bạc</option>
                                <option ng-value="r.id" ng-repeat="r in treasuries" ng-selected="form.treasury_id == r.id">
                                    <% r.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['treasury_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Mã loại hình</label>
                            <select class="form-control select2" ng-model="form.import_export_type_id" ng-disabled="show || disabled">
                                <option value="">Chọn mã loại hình</option>
                                <option value="<% r.id %>" ng-repeat="r in import_export_types" ng-selected="form.import_export_type_id == r.id">
                                    <% r.code %> - <% r.type_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['import_export_type_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">CO</label>
                            <select class="form-control" ng-model="form.CO" ng-change="form.calculateTax()" ng-disabled="show || disabled">
                                <option value="">Chọn CO</option>
                                <option value="1" ng-selected="form.CO == 1">Có CO</option>
                                <option value="2" ng-selected="form.CO == 2">Nợ CO</option>
                                <option value="3" ng-selected="form.CO == 3">Không có CO</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['CO'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show || disabled">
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
                                <div class="document-item" ng-repeat="d in addition_attachments" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}" ng-if="!show">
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
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi_quoc_te')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí quốc tế
                        </a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" data-toggle="tab" href="#phan_bo"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('phan_bo')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('phan_bo')" title="Vui lòng kiểm tra lại mục này"></i> Phân bổ chi phí tính thuế <span class="text-danger">(*)</span>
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
                                        <th>Phương thức giao</th>
                                        <th>Nhóm cảng đến</th>
                                        <th>Ngày DK giao</th>
                                        <th>SL</th>
                                        <th>Đơn giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền (<% form.currency.name %>)</th>
                                        <th>Đơn giá sau giảm giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền sau giảm giá (<% form.currency.name %>)</th>
                                        <th>Bảo hành</th>
                                        <th>Dự kiến về cảng</th>
                                        <th>Dự kiến về kho</th>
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
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="td-width-300 v-align-middle">
                                            <div><b><% product.product_name %></b></div>
                                            <div><b>Tên TV:</b> <% product.product.name %></div>
                                            <div><b>Mã hàng:</b> <% product.product.code %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.unit.name %></td>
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
                                            <div><b>Hợp đồng: </b> <% product.contract_qty | number %></div>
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
                                        <th>Phương thức giao</th>
                                        <th>Nhóm cảng đến</th>
                                        <th>Ngày DK giao</th>
                                        <th>Đơn giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền (<% form.currency.name %>)</th>
                                        <th>Đơn giá sau giảm giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền sau giảm giá (<% form.currency.name %>)</th>
                                        <th>Bảo hành</th>
                                        <th>Dự kiến về cảng</th>
                                        <th>Dự kiến về kho</th>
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
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="td-width-300 v-align-middle">
                                            <div><b><% product.product_name %></b></div>
                                            <div><b>Tên TV:</b> <% product.product.name %></div>
                                            <div><b>Mã hàng:</b> <% product.product.code %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.unit.name %></td>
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
                                            <div><b>Hợp đồng: </b> <% product.contract_qty | number %></div>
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
                                        <th>Phương thức giao</th>
                                        <th>Nhóm cảng đến</th>
                                        <th>Ngày DK giao</th>
                                        <th>Đơn giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền (<% form.currency.name %>)</th>
                                        <th>Đơn giá sau giảm giá (<% form.currency.name %>)</th>
                                        <th>Thành tiền sau giảm giá (<% form.currency.name %>)</th>
                                        <th>Bảo hành</th>
                                        <th>Dự kiến về cảng</th>
                                        <th>Dự kiến về kho</th>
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
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="td-width-300 v-align-middle">
                                            <div><b><% product.product_name %></b></div>
                                            <div><b>Tên TV:</b> <% product.product.name %></div>
                                            <div><b>Mã hàng:</b> <% product.product.code %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.unit.name %></td>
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
                                            <div><b>Hợp đồng: </b> <% product.contract_qty | number %></div>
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
                                        <th>STT</th>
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
                                <th class="space-normal">Giá trị <span class="text-danger">(*)</span></th>
                                <th class="td-width-150">Đơn vị tiền <span class="text-danger">(*)</span></th>
                                <th class="space-normal">Tỉ giá <span class="text-danger">(*)</span></th>
                                <th>Giá trị (VNĐ)</th>
                                <th class="td-width-200">Nhà cung cấp <span class="text-danger">(*)</span></th>
                                <th>File đính kèm <span class="text-danger">(*)</span></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.foreign_costs">
                                    <td><% $index + 1 %></td>
                                    <td class="td-width-200">
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id" ng-disabled="show || disabled">
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in foreign_costs" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.cost_id']">
                                            <strong><% errors['foreign_costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control text-right" type="text" ng-model="cost.amount" ng-disabled="show || disabled">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.amount']">
                                            <strong><% errors['foreign_costs.' + $index + '.amount'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="td-width-150">
                                        <select class="form-control select2-dynamic" ng-model="cost.currency_id" ng-disabled="show || disabled">
                                            <option value="">Chọn đơn vị tiền</option>
                                            <option ng-repeat="c in currencies" ng-value="c.id" ng-selected="cost.currency_id == c.id">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.currency_id']">
                                            <strong><% errors['foreign_costs.' + $index + '.currency_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control text-right" type="text" ng-model="cost.exchange_rate" ng-disabled="show || disabled">

                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs.' + $index + '.exchange_rate']">
                                            <strong><% errors['foreign_costs.' + $index + '.exchange_rate'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-right"><% cost.amount_exchange | number %></td>
                                    <td class="td-width-200">
                                        <select class="form-control select2-dynamic" ng-model="cost.supplier_id" ng-disabled="show || disabled">
                                            <option value="">Chọn NCC</option>
                                            <option ng-repeat="t in suppliers" ng-value="t.id" ng-selected="cost.supplier_id == t.id">
                                                <% t.fullname %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['foreign_costs.' + $index + '.supplier_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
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
                                    <td class="text-center v-align-middle" ng-if="!show && !disabled">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeForeignCost($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.foreign_costs.length">
                                    <td colspan="10">Không có chi phí</td>
                                </tr>
                                <tr ng-if="!show && !disabled">
                                    <td colspan="10" class="text-center">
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

                    <div class="tab-pane p-0 active" id="phan_bo">
                        <div ng-if="form.invoice2 && form.invoice2.id">
                            <div class="d-flex mt-3">
                                <div class="col-md-3 pl-0">
                                    <div class="form-group custom-group">
                                        <label class="required-label">Tỉ giá tính thuế</label>
                                        <input class="form-control" type="text" ng-model="form.exchange_rate" ng-disabled="show || disabled">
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
                                <div class="col-md-3 text-right" ng-if="!show">
                                    <button type="button" class="btn btn-success btn-cons" ng-click="form.calculateTax()" ng-disabled="loading.submit">
                                        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                                        Tính lại thuế
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive basic-table">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="td-width-50 head-col-1">STT</th>
                                            <th rowspan="2" class="td-width-150 head-col-2">PI</th>
                                            <th rowspan="2" class="td-width-100 head-col-3">Model</th>
                                            <th rowspan="2" class="td-width-100 head-col-4">Code đặt hàng</th>
                                            <th rowspan="2" class="td-width-300 head-col-5">Hàng hóa</th>
                                            <th rowspan="2" class="space-normal">ĐVT</th>
                                            <th rowspan="2" class="space-normal">SL</th>
                                            <th rowspan="2" class="space-normal">Đơn giá (<% form.currency.name %>)</th>
                                            <th rowspan="2" class="space-normal">Thành tiền (<% form.currency.name %>)</th>
                                            <th rowspan="2" class="space-normal">Đơn giá (VNĐ)</th>
                                            <th rowspan="2" class="space-normal">Thành tiền (VNĐ)</th>
                                            <th rowspan="2" class="space-normal">Chi phí NCC (VNĐ)</th>
                                            <th rowspan="2" class="space-normal">Chi phí quốc tế </th>
                                            <th rowspan="2" class="space-normal">Giá trị tính thuế (VNĐ)</th>
                                            <th rowspan="2" class="space-normal">Giá trị tính thuế thực tế</th>
                                            <th colspan="2">Thuế NK</th>
                                            <th colspan="2">Thuế BVMT</th>
                                            <th colspan="2">Thuế chống bán phá giá</th>
                                            <th rowspan="2">Giá trị sau thuế nhập khẩu</th>
                                            <th colspan="2">VAT hàng NK</th>
                                        </tr>
                                        <tr>
                                            <th class="space-normal">%</th>
                                            <th class="td-width-125">Giá trị</th>
                                            <th class="space-normal">Hệ số</th>
                                            <th class="td-width-125">Giá trị</th>
                                            <th class="space-normal">%</th>
                                            <th class="td-width-125">Giá trị</th>
                                            <th class="space-normal">%</th>
                                            <th class="td-width-125">Giá trị</th>
                                        </tr>
                                    </thead>
                                    <tbody ui-sortable="sortableOptions" ng-model="form._products">
                                        <tr ng-repeat="product in form.products track by $index">
                                            <td class="text-center v-align-middle td-width-50 head-col-1 handle"><% $index + 1 %></td>
                                            <td class="v-align-middle td-width-150 head-col-2">
                                                <div ng-if="product.pi_number"><b>Số PI:</b> <% product.pi_number %></div>
                                                <div ng-if="product.pi_date"><b>Ngày PI:</b> <% product.pi_date %></div>
                                            </td>
                                            <td class="v-align-middle td-width-100 head-col-3">
                                                <% product.model_name %>
                                            </td>
                                            <td class="v-align-middle td-width-100 head-col-4">
                                                <% product.all_barcodes %>
                                            </td>
                                            <td class="td-width-300 head-col-5">
                                                {{-- <div><b><% product.product_name %></b></div> --}}
                                                <div><b>Tên TV:</b> <% product.product_name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            </td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-center"><% product.qty | my_number %></td>
                                            <td class="text-right"><% product.price | numberDecimal4 %></td>
                                            <td class="text-right"><% product.amount | my_number %></td>
                                            <td class="text-right"><% product.exchanged_price | numberDecimal4 %></td>
                                            <td class="text-right"><% product.amount_exchange | my_number %></td>
                                            <td class="text-right"><% product.cost_supplier | numberDecimal4 %></td>
                                            <td class="text-right"><% product.cost_foreign | numberDecimal4 %></td>
                                            <td class="text-right"><% product.amount_for_tax_tmp | numberDecimal4 %></td>
                                            <td class="text-right td-width-150">
                                                <input type="text" class="form-control text-right" ng-model="product.amount_for_tax" ng-disabled="show" />
                                            </td>
                                            <td class="text-center"><% product.import_tax %></td>
                                            <td class="text-right">
                                                <input type="text" class="form-control text-right" ng-model="product.amount_import_tax" ng-disabled="show" />
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.amount_import_tax'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right"><% product.environment_tax_coefficient | my_number %></td>
                                            <td class="text-right">
                                                <input type="text" class="form-control text-right" ng-model="product.amount_environment_tax" ng-disabled="show" />
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.amount_environment_tax'][0] %></strong>
                                                </span>
                                            </td>

                                            <td class="text-right"><% product.anti_dumping_duty | my_number %></td>
                                            <td class="text-right">
                                                <input type="text" class="form-control text-right" ng-model="product.amount_anti_dumping_duty" ng-disabled="show" />
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.amount_anti_dumping_duty'][0] %></strong>
                                                </span>
                                            </td>

                                            <td class="text-right"><% product.amount_after_vat | numberDecimal4 %></td>

                                            <td class="text-right"><% product.vat_percent | my_number %></td>
                                            <td class="text-right">
                                                <input type="text" class="form-control text-right" ng-model="product.vat_cost" ng-disabled="show" />
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.vat_cost'][0] %></strong>
                                                </span>
                                            </td>
                                        </tr>


                                        <tr ng-if="form.products.length">
                                            <td colspan="5" class="text-center head-col-1"><b>Tổng cộng</b></td>
                                            <td></td>
                                            <td class="text-right"><b><% form.total.qty | my_number %></b></td>
                                            <td></td>
                                            <td class="text-right"><b><% form.total.amount | my_number %></b></td>
                                            <td></td>
                                            <td class="text-right"><b><% form.total.amount_exchange | my_number %></b></td>
                                            <td class="text-right"><b><% form.total.cost_supplier | my_number %></b></td>
                                            <td class="text-right"><b><% form.total.cost_foreign | my_number %></b></td>
                                            <td class="text-right"><b><% form.total.amount_for_tax_tmp | my_number %></b></td>
                                            <td class="text-right"><b><% form.total.amount_for_tax | numberDecimal4 %></b></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><b><% form.total.amount_import_tax | numberDecimal4 %></b></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><b><% form.total.amount_environment_tax | numberDecimal4 %></b></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><b><% form.total.amount_anti_dumping_duty | numberDecimal4 %></b></td>
                                            <td class="text-right"><b><% form.total.amount_after_vat | numberDecimal4 %></b></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><b><% form.total.vat_cost | numberDecimal4 %></b></td>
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
                </div>
            </div>
        </div>
    </div>
</div>
