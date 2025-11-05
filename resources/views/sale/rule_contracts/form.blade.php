<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin Báo giá - Khách hàng</h4>
                <div class="ml-auto">
                    Ngày tạo: <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Báo giá</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Báo giá..."
                                    ng-model="form.quotation.code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="chooseQuotationModal.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['quotation_id']">
                                <strong><% errors['quotation_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.customer_name %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" value="<% form.invoice_export_address || form.customer_address %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại</label>
                            <input class="form-control" value="<% form.quotation.customer_mobile %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.customer_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Fax</label>
                            <input class="form-control" value="<% form.quotation.customer_fax %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>

                    <div class="col-md-4" ng-if="form.customer_type == 1 || !form.customer_type">
                        <div class="form-group custom-group">
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control" ng-value="form.price_type" disabled>
                                <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id">
                                    <% p.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row" ng-cloak>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">CMND/MST</label>
                            <input class="form-control" ng-model="form.identity_card_number"
                                    type="text">
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['identity_card_number']">
                                <strong><% errors['identity_card_number'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày cấp</label>
                            <div class="input-group">
                                <div class="input-group mb-0">
                                    <input class="form-control date-model date" type="text"
                                            ng-model="form.identity_card_date">
                                    <span class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['identity_card_date']">
                                    <strong><% errors['identity_card_date'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Nơi cấp</label>
                            <select class="form-control select2"
                                    ng-class="{'is-invalid': errors && errors.identity_card_place}"
                                    ng-model="form.identity_card_place">
                                <option value="" ng-selected="!form.identity_card_place">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in provinces" ng-value="province.id"
                                        ng-selected="form.identity_card_place == province.id">
                                    <% province.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['indentity_card_place']">
                                <strong><% errors['indentity_card_place'][0] %></strong>
                            </span>
                        </div>
                    </div>

                </div>
                <div class="row" ng-if="form.customer_type == 2">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người đại diện
                            </label>
                            <select class="form-control select2"
                                    ng-model="form.customer_deputy_id">
                                <option value="">Chọn người đại diện</option>
                                <option ng-repeat="customer_deputy in form.customer.deputies"
                                        ng-value="customer_deputy.id"
                                        ng-selected="form.customer_deputy_id == customer_deputy.id">
                                    <% customer_deputy.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['customer_deputy_id']">
                                        <strong><% errors['customer_deputy_id'][0] %></strong>
                                    </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chức vụ
                            </label>
                            <input class="form-control" type="text"
                                    ng-value="form.deputy_role" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['deputy_role']">
                                <strong><% errors['deputy_role'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control" ng-value="form.price_type" disabled>
                                <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id">
                                    <% p.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Thời gian bảo hành</label>
                            <div class="input-group mb-0">
                                <input class="form-control" type="number" min="1" ng-model="form.guarantee">
                                <span class="input-group-addon ng-binding">Tháng</span>
                            </div>
                            <!-- ngIf: errors && errors.min_buy_qty -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Thông tin hàng hóa</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12 p-b-15">
                        <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct"
                                role="tab" aria-expanded="true">Hàng hóa trên báo giá</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dieu_chinh"
                                    role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('dieu_chinh')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('dieu_chinh')" title="Vui lòng kiểm tra lại mục này"></i> Doanh số vượt trội <span class="text-danger">(*)</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#thanh_toan"
                                    role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('thanh_toan')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('thanh_toan')" title="Vui lòng kiểm tra lại mục này"></i> Thanh toán <span class="text-danger">(*)</span>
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
                                <table
                                    class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th class="text-center v-align-middle" rowspan="2">STT</th>
                                        <th class="text-center v-align-middle" rowspan="2">Ảnh</th>
                                        <th class="text-center v-align-middle" rowspan="2">Tên hàng</th>
                                        <th class="text-center v-align-middle" rowspan="2">Model</th>
                                        <th class="text-center v-align-middle" rowspan="2" style="width: 150px;">
                                            Thông số kỹ thuật
                                        </th>
                                        <th class="text-center v-align-middle" rowspan="2">ĐVT</th>
                                        <th class="text-center v-align-middle" rowspan="2">Số lượng</th>
                                        <th class="text-center v-align-middle" rowspan="2">Đơn giá</th>
                                        <th class="text-center v-align-middle" rowspan="2">Thành tiền</th>
                                    </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                    <tr ng-repeat="product in form.products">
                                        <td><% $index + 1 %></td>
                                        <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px"></td>
                                        <td>
                                            <% product.product_name %>
                                            <div ng-if="product.note"><i><% product.note %></i></div>
                                        </td>
                                        <td><% product.model_name %></td>
                                        <td ng-bind-html="trustAsHtml(product.getAttribute())"></td>
                                        <td><% product.unit_name %></td>
                                        <td><% product.quantity %></td>
                                        <td class="text-right no-wrap"><% product.price | number %></td>
                                        <td class="text-right"><% product.quotation_total_amount | number %></td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="no-item text-center" ng-if="!form.products.length">
                                    <img src="{{ asset('images/no-product.svg') }}">
                                    <p>Chưa có hàng hóa nào</p>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="dieu_chinh">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Ảnh</th>
                                            <th style="width: 350px">Tên hàng</th>
                                            <th>ĐVT</th>
                                            <th>Số lượng</th>
                                            <th>Giá niêm yết</th>
                                            <th>Giá điều chỉnh</th>
                                            <th>Chênh lệch</th>
                                            <th>Thành tiền sau điều chỉnh</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products">
                                            <td><% $index + 1 %></td>
                                            <td>
                                                <img ng-src="<% product.avatar %>" alt="" style="max-width: 50px">
                                            </td>
                                            <td><% product.product_name %></td>
                                            <td><% product.unit_name %></td>
                                            <td><% product.quantity %></td>
                                            <td class="text-right"><% product.price | number %></td>
                                            <td>
                                                <input class="form-control text-right"
                                                    type="text" ng-model="product.adjusted_price">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.adjusted_price'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right"><% product.adjust_value | number %></td>
                                            <td class="text-right"><% product.total_amount | number %></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="row" ng-if="form.products.length">
                                    <div class="col-md-6"></div>
                                    <div class="col-md-3 text-right">
                                        Tổng điều chỉnh
                                    </div>
                                    <div class="col-md-3 p-b-5">
                                        <input class="form-control text-right"
                                            ng-value="form.sum_adjusted | number" type="text" disabled>
                                    </div>
                                </div>
                                <div class="no-item text-center">
                                    <div ng-if="!form.products.length">
                                        <img src="{{ asset('images/no-product.svg') }}">
                                        <p>Chưa có hàng hóa nào</p>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="thanh_toan">
                                <div class="row">
                                    <div class="col-md-<%form.payment_method == 2 ? 4 : 3%>">
                                        <div class="form-group">
                                            <label class="form-label">Hạn mức tín dụng</label>
                                            <input class="form-control" type="text" ng-model="form.credit_limit">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['credit_limit']">
                                                <strong><% errors['credit_limit'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-<%form.payment_method == 2 ? 4 : 3%>">
                                        <div class="form-group">
                                            <label class="form-label">Thời gian thanh toán</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="form-control select2" ng-model="form.payment_method" ng-change="change(form.payment_method)">
                                                <option value="">Chọn thời gian thanh toán</option>
                                                <option ng-repeat="p in form.payment_methods" ng-value="p.id"
                                                        ng-selected="p.id == form.payment_method">
                                                    <% p.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['payment_method']">
                                                <strong><% errors['payment_method'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3" ng-if="form.payment_method == 1">
                                        <div class="form-group">
                                            <label class="form-label">Hạn thanh toán</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="number" class="form-control" ng-model="form.duration_payment_day">
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['duration_payment_day']">
                                                <strong><% errors['duration_payment_day'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3" ng-if="form.payment_method == 4">
                                        <div class="form-group">
                                            <label class="form-label">Hạn thanh toán</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="number" class="form-control" ng-model="form.duration_payment_day">
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['duration_payment_day']">
                                                <strong><% errors['duration_payment_day'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4" ng-if="form.payment_method == 2">
                                        <div class="form-group">
                                            <label class="form-label">Hạn thanh toán</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="number" class="form-control" ng-model="form.duration_payment_day">
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['duration_payment_day']">
                                                <strong><% errors['duration_payment_day'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3" ng-if="form.pay_next_time">
                                        <div class="form-group">
                                            <label class="form-label">Được phép thanh toán chậm</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="form-control select2" ng-model="form.payment_slow_limit">
                                                <option value="">Chọn số lần</option>
                                                <option value="0" ng-selected="form.payment_slow_limit == 0">Không cho phép</option>
                                                <option ng-repeat="i in [1, 2, 3, 4, 5]" value="<% i %>" ng-selected="i == form.payment_slow_limit">
                                                    <% i %> lần
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['payment_slow_limit']">
                                                <strong><% errors['payment_slow_limit'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Điều khoản thanh toán</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="form-control select2" ng-model="form.payment_method_term">
                                                <option value="">Chọn điều khoản thanh toán</option>
                                                <option ng-repeat="p in form.payment_method_terms" ng-value="p.id">
                                                    <% p.title %>
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12" ng-if="form.payment_method">
                                        <div class="form-group" >
                                            <textarea rows="3" ng-model="form.payment_method_content" ck-editor-print></textarea>
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['payment_method_content']">
                                                <strong><% errors['payment_method_content'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="template">
                                <div class="form-group">
                                    <label class="form-label">Loại hợp đồng</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control select2" ng-model="form.contract_type">
                                        <option value="">Chọn mẫu in</option>
                                        <option ng-repeat="t in form.templates" ng-value="t.id" ng-selected="t.id == form.contract_type">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contract_type']">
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
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Thông tin thanh toán</h4>
            </div>
            <div class="card-block" ng-cloak>
                <div class="row">
                    <div class="col-md-6"></div>

                    <div class="col-md-3 text-right">
                        Tổng thành tiền
                    </div>
                    <div class="col-md-3 p-b-5">
                        <input class="form-control text-right" ng-value="(form.total_cost - form.discount) | number "
                            type="text" disabled>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6"></div>
                    <div class="col-md-3 text-right">
                        Chi phí vận chuyển
                    </div>
                    <div class="col-md-3 p-b-5">
                        <input class="form-control text-right" ng-value="form.delivery_cost | number"
                            type="text" disabled>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6"></div>
                    <div class="col-md-3 text-right">
                        Tổng trước thuế
                    </div>
                    <div class="col-md-3 p-b-5">
                        <input class="form-control text-right"
                            ng-value="form.cost_before_vat | number" type="text" disabled>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6"></div>

                    <div class="col-md-3 text-right">
                        VAT
                    </div>
                    <div class="col-md-3 p-b-5">
                        <div class="input-group mb-0">
                            <input class="form-control text-right" type="text"
                                ng-value="form.vat_percent" disabled>
                            <span class="input-group-addon">
                                %
                            </span>
                            <input class="form-control text-right" type="text"
                                ng-value="form.vat_cost | number" disabled>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-6"></div>

                    <div class="col-md-3 text-right">
                        Tổng thanh toán
                    </div>
                    <div class="col-md-3 p-b-5">
                        <input class="form-control text-right" ng-value="form.payed_cost | number"
                            type="text" disabled >
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Tài khoản ngân hàng</h4>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-model="form.account_number"
                                type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-model="form.account_name"
                                type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.bank_name"
                                type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control select2"
                                    ng-class="{'is-invalid': errors && errors.bank_province_id}"
                                    ng-model="form.bank_province_id">
                                <option value="" ng-selected="!form.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in provinces track by $index"
                                        ng-selected="form.bank_province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.bank_branch"
                                type="text">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Liên hệ</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên liên hệ</label>
                            <input class="form-control" ng-model="form.customer_contact_name"
                                type="text">
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['customer_contact_name']">
                            <strong><% errors['customer_contact_name'][0] %></strong>
                        </span>
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ liên hệ</label>
                            <input class="form-control" ng-model="form.contact_address"
                                type="text">
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['contact_address']">
                            <strong><% errors['contact_address'][0] %></strong>
                        </span>
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại </label>
                            <input class="form-control" ng-model="form.customer_contact_phone"
                                type="text">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['customer_contact_phone']">
                                <strong><% errors['customer_contact_phone'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Tài khoản công ty</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label">Tài khoản <span class="text-danger">(*)</span></label>
                    <select class="form-control select2" ng-model="form.company_account_id">
                        <option value="">Chọn tài khoản</option>
                        <option ng-repeat="acc in accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                            <% acc.account_number %> - <% acc.currency.name %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %> - <% acc.account_name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['company_account_id']">
                        <strong><% errors['company_account_id'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Duyệt hợp đồng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Gửi duyệt</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control"
                                    placeholder="Người duyệt hợp đồng..."
                                    value="<% form.approver.name || form.approver.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="searchEmployeeModal()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['approver_id']">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group custom-group" ng-if="form.approver && form.approver.id">
                            <label class="form-label required-label">Chức vụ</label>
                            <select class="form-control select2-dynamic" ng-model="form.approver_role_id">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.approver.roles" ng-value="role.id" ng-selected="form.approver_role_id == role.id">
                                    <% role.display_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['approver_role_id']">
                                <strong><% errors['approver_role_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card" ng-if="form.approve_comment">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="10" ng-model="form.approve_comment" disabled>
                    </textarea>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
@include('partials.modals.searchEmployee')

<div class="modal fade" id="previewPrint" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 class="semi-bold">Xem trước mẫu in hợp đồng</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large" id="printPreview">
                <div class="d-flex justify-content-center" ng-if="!loadingPreview && previewData.template">
                    <div class="preview-print">
                        <div class="w-100" ng-bind-html="trustAsHtml(previewData.template)"></div>
                    </div>
                </div>
                <div ng-if="loadingPreview">
                    <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                </div>
                <div ng-if="!loadingPreview && !previewData.template">
                    Không có dữ liệu
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-cons" data-dismiss="modal">
                    <i class="fa fa-remove"></i> Đóng
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="text-right">
    <button class="btn btn-info btn-cons" ng-click="preview()" type="button">
        <i class="fa fa-eye"></i> Xem trước mẫu in
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3)"
            ng-disabled="loading.submited">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(2)"
            ng-disabled="loading.submited">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & gửi duyệt
    </button>
    <a href="{{ route('saleOrder.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
