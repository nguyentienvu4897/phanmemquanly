<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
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
                            <label class="form-label">Dựa trên đề xuất </label>
                            <div class="form-control">
                                <a href="/admin/orders/buy_requests/<% form.parent.id %>/show"><% form.parent.code %></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <input class="form-control" value="<% form.supplier.fullname %>" type="text" disabled>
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
                </div>
                <div class="row" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                    <div class="col-md-4">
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
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Chức vụ</label>
                            <input class="form-control" ng-model="form.deputy_role" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">MST</label>
                            <input class="form-control" value="<% form.supplier.tax_code %>" type="text" disabled>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Loại</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.type">
                                <option value="1" ng-selected="form.type == 1">Hợp đồng</option>
                                <option value="2" ng-selected="form.type == 2">Phụ lục bổ sung</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['type']">
                                <strong><% errors['type'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.type == 2">
                        <div class="form-group">
                            <label class="form-label">Hợp đồng gốc</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.parent_id">
                                <option value="">Chọn hợp đồng gốc</option>
                                <option ng-repeat="c in form.parents" ng-value="c.id" ng-selected="c.id == form.parent_id">
                                    <% c.code %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['parent_id']">
                                <strong><% errors['parent_id'][0] %></strong>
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
                        <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct"
                        role="tab" aria-expanded="true">Hàng hóa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi"
                        role="tab" aria-expanded="false">Chi phí</a>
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
                    <div class="tab-pane p-0 active" id="tab1ListProduct">
                        <table class="table table-hover table-condensed table-bordered table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th style="width: 300px">Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Code đặt hàng</th>
                                <th>HS Code</th>
                                <th>ĐVT</th>
                                <th>SL lập hợp đồng</th>
                                <th>Đơn giá (<% form.currency %>)</th>
                                <th>Thành tiền</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="product in form.products track by $index">
                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td><% product.product_name %></td>
                                    <td><% product.model_name %></td>
                                    <td><% product.all_barcodes %></td>
                                    <td><% product.hs_code %></td>
                                    <td><% product.unit_name %></td>
                                    <td><% product.qty | number %></td>
                                    <td><% product.supplier_price %></td>
                                    <td><% product.total_amount | number %></td>
                                </tr>
                                <tr ng-if="!form.products || !form.products.length">
                                    <td colspan="7">
                                        Chưa có hàng hóa
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane p-0" id="chi_phi">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Chi phí</th>
                                <th>Giá trị</th>
                                <th>File đính kèm</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.costs">
                                    <td><% $index + 1 %></td>
                                    <td><% cost.name %></td>
                                    <td><% cost.value %></td>
                                    <td style="width: 150px">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="document-item">
                                                <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr ng-if="!form.costs.length">
                                    <td colspan="4">Không có chi phí</td>
                                </tr>
                            </tbody>
                        </table>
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
                                    Hình thức thanh toán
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
                            <label class="form-label">Ngôn ngữ hợp đồng</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2"
                                    ng-model="form.lang" ng-disabled="form.type == 2">
                                <option value="" ng-selected="!form.lang">Ngôn ngữ</option>
                                <option ng-repeat="lang in languages"
                                        ng-value="lang.id"
                                        ng-selected="form.lang == lang.id">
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
                        Thành tiền <% form.currency ? '(' + form.currency + ')' : '' %>
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% form.total_product_cost | number %>" type="text"
                            disabled>
                    </div>
                </div>
                <div class="row" ng-repeat="cost in form.costs">
                    <div class="offset-md-6 col-md-3 text-right">
                        <% cost.name %> <% form.currency ? '(' + form.currency + ')' : '' %>
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% cost.value | number %>" type="text"
                            disabled>
                    </div>
                </div>
                <div class="row">
                    <div class="offset-md-6 col-md-3 text-right">
                        Tổng thanh toán <% form.currency ? '(' + form.currency + ')' : '' %>
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% form.payed_cost | number %>"
                            type="text" disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Tài khoản nhà cung cấp</h4>
            </div>
            <div class="card-block" ng-if="form.supplier.type != 3">
                <div class="form-group">
                    <label class="form-label">Số tài khoản</label>
                    <input class="form-control" ng-model="form.account_number" type="text">
                </div>
                <div class="form-group">
                    <label class="form-label">Tên tài khoản</label>
                    <input class="form-control" ng-model="form.account_name" type="text">
                </div>
                <div class="form-group">
                    <label class="form-label">Ngân hàng</label>
                    <input class="form-control" ng-model="form.bank_name" type="text">
                </div>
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
                <div class="form-group">
                    <label class="form-label">Chi nhánh</label>
                    <input class="form-control" ng-model="form.bank_branch" type="text">
                </div>
            </div>
            <div class="card-block" ng-if="form.supplier.type == 3">
                <div class="form-group">
                    <label class="form-label">Tài khoản</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="form.supplier_bank_id">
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
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Tài khoản công ty</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <label class="form-label">Tài khoản</label>
                    <select class="form-control select2" ng-model="form.company_account_id" ng-disabled="form.type == 2">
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
