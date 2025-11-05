<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Chọn đơn hàng hãng</label>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchInlandOrderSummary2.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Đơn hàng hãng..."
                                    value="<% form.summary.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['inland_order_summary2_id']">
                                <strong><% errors['inland_order_summary2_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Ngày tạo</label>
                            <input class="form-control" value="<% form.created_at %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Người tạo</label>
                            <input class="form-control" ng-value="form.creator" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.supplier_id" ng-change="checkRuleContract();getSupplier()" ng-disabled="form.id">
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
                    <div class="col-md-4" ng-if="form.supplier.type == 1">
                        <div class="form-group">
                            <label class="form-label">CMT</label>
                            <input class="form-control" value="<% form.supplier.identity_card_number %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">MST</label>
                            <input class="form-control" value="<% form.supplier.tax_code %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input class="form-control" value="<% form.supplier.mobile %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Fax</label>
                            <input class="form-control" value="<% form.supplier.fax %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">Người đại diện</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.deputy_id">
                                <option value="">Chọn người đại diện</option>
                                <option ng-repeat="d in form.supplier.deputies" ng-value="d.id" ng-selected="form.deputy_id == d.id"><% d.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['deputy_id']">
                                <strong><% errors['deputy_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">Chức vụ</label>
                            <input class="form-control" ng-model="form.deputy_role" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <div class="form-group">
                            <label>File đính kèm (PDF): </label>
                            <span class="text-danger">(*)</span>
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
                <h4>Tài khoản</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4" ng-if="form.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-model="form.account_number" type="text">
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control" ng-model="form.account_name" type="text">
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.bank_name" type="text">
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control select2" ng-model="form.bank_province_id">
                                <option value="" ng-selected="!form.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in provinces track by $index"
                                        ng-selected="form.bank_province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.bank_branch" type="text">
                        </div>
                    </div>
                    <div ng-if="form.supplier.type == 3" class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Tài khoản NCC</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.supplier_bank_id">
                                <option value="" ng-selected="!form.supplier_bank_id">Chọn tài khoản</option>
                                <option ng-repeat="b in form.supplier_banks"
                                        ng-selected="form.supplier_bank_id == b.id"
                                        value="<% b.id %>">
                                    <% b.account_name %> - <% b.account_number %> - <% b.bank_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['supplier_bank_id']">
                                <strong><% errors['supplier_bank_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Tài khoản công ty</label>
                            <select class="form-control select2" ng-model="form.company_account_id" >
                                <option value="" ng-selected="!form.company_account_id">Chọn tài khoản</option>
                                <option ng-repeat="acc in accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                                    <% acc.account_number %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['company_account_id']">
                                <strong><% errors['company_account_id'][0] %></strong>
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
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Chi tiết hợp đồng <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab1ThanhToan"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tab1ThanhToan')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('tab1ThanhToan')" title="Vui lòng kiểm tra lại mục này"></i> Điều khoản thanh toán <span class="text-danger">(*)</span>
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
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2" style="width: 300px">Tên hàng hóa</th>
                                        <th rowspan="2">Mã</th>
                                        <th rowspan="2">Model</th>
                                        <th rowspan="2">Code đặt hàng</th>
                                        <!-- <th>HS Code</th> -->
                                        <th rowspan="2">ĐVT</th>
                                        <th rowspan="2">SL đặt</th>
										<th rowspan="2">Giá niêm yết</th>
                                        <th rowspan="2">Đơn giá</th>
                                        <th rowspan="2">Thành tiền</th>
                                        <th rowspan="2">Dự kiến hàng về</th>
                                        <th colspan="3">Chi tiết</th>
                                    </tr>
                                    <tr>
                                        <th>Yêu cầu</th>
                                        <th>Khách hàng</th>
                                        <th>SL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products track by $index">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>">
                                            <div><b><% product.product_name %></b></div>
                                            <button type="button" class="btn btn-link btn-mini d-block"
                                                ng-click="product.showNote = !product.showNote" title="<% product.note %>">
                                                <i class="fa fa-pencil"></i> <% product.note || "Ghi chú" %>
                                            </button>
                                            <input class="form-control" type="text" ng-if="product.showNote"
                                                ng-model="product.note" ng-blur="product.showNote = false">
                                        </td>
                                        <td rowspan="<% product.rowspan %>"><% product.code %></td>
                                        <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                        <td rowspan="<% product.rowspan %>"><% product.all_barcodes %></td>
                                        <!-- <td><% product.hs_code %></td> -->
                                        <td rowspan="<% product.rowspan %>">
                                            <% product.unit_name %>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty | number %></td>
										<td rowspan="<% product.rowspan %>" class="text-right"><% product.price | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="cost-cell">
                                            <input class="form-control" ng-model="product.supplier_price">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $index + '.supplier_price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="text-right"><% product.total_amount | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="cost-cell">
                                            <input class="form-control date" ng-model="product.expected_time">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $index + '.expected_time'][0] %></strong>
                                            </span>
                                        </td>
                                        <td colspan="3" class="p-0 border-none"></td>
                                    </tr>
                                    <tr ng-repeat="d in product.details">
                                        <td>
                                            <div ng-if="d.type == 1">
                                                <a target="_blank" href="/admin/orders/inland_order_request2/<% d.order_request.id %>/show"><% d.order_request.code %></a>
                                                - <% d.order_request.employee_create.info.fullname %> - <% d.order_request.employee_create.info.department.code %>
                                            </div>
                                            <div ng-if="d.type == 2">
                                                Tồn kho công ty
                                            </div>
                                        </td>
                                        <td><% d.customer_name %></td>
                                        <td class="text-center"><% d.qty %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['products'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tab1ThanhToan">
                        <table
                            class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="text-center v-align-middle">STT</th>
                                <th class="text-center v-align-middle">
                                    % thanh toán
                                </th>
                                <th class="text-center v-align-middle">
                                    Số tiền thanh toán
                                </th>
                                <th class="text-center v-align-middle">
                                    Ghi chú
                                </th>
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
                    <div class="tab-pane p-0" id="template">
                        <div class="form-group">
                            <label class="form-label">Loại hợp đồng
                                <span class="text-danger">(*)</span>
                            </label>
                            <select class="form-control select2" ng-model="form.contract_type">
                                <option value="" ng-selected="!form.contract_type">Loại hợp đồng</option>
                                <option ng-repeat="type in form.templates"
                                        ng-value="type.id"
                                        ng-selected="form.contract_type == type.id">
                                    <% type.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['contract_type'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group" ng-if="form.contract_type">
                            <label class="form-label">Mẫu in
                                <span class="text-danger">(*)</span>
                            </label>
                            <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['template']">
                                <strong><% errors['template'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Thông tin thanh toán</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="offset-md-6 col-md-3 text-right">
                        Thành tiền
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% form.total_cost | number %>" type="text"
                            disabled>
                    </div>
                </div>

                <div class="row">
                    <div class="offset-md-6 col-md-3 text-right">
                        VAT
                    </div>
                    <div class="col-md-3 p-b-10">
                        <div class="input-group mb-0">
                            <input class="form-control text-right" type="text" ng-model="form.vat_percent">
                            <span class="input-group-addon">
                                %
                            </span>
                            <input class="form-control text-right" type="text" value="<% form.vat_cost | number %>"
                                disabled><span class="help-block"></span>
                        </div>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['vat_percent'][0] %></strong>
                        </span>
                    </div>
                </div>

                <div class="row">
                    <div class="offset-md-6 col-md-3 text-right">
                        Tổng thanh toán
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% form.payed_cost | number %>"
                            type="text" disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
