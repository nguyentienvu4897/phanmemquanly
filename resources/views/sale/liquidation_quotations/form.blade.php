<style>
    #search-product-table_wrapper .row:first-child {
        display: none;
    }
    #search-product-table tbody .product-name {
        color: #007bff;
        text-decoration: underline;
        background-color: transparent;
        cursor: pointer;
    }
    .sticky-product-button {
        position: fixed;
        top: 55px;
        z-index: 1000;
        right: 50px;
    }
</style>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto" ng-if="isEdit && quotation">
                    Ngày tạo: {{ \Carbon\Carbon::parse($quotation->created_at)->format("d/m/Y - H:i") }}
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn báo giá đã có</label>
                            <div id="search-product" class="input-group margin-bottom-10">
                                <span class="input-group-addon text-dark" ng-click="chooseQuotationModal.open()" ng-disabled="isEdit">
                                    <i class="fa fa-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Báo giá gốc"
                                    value="<% quotation.parent.code %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="quotation.removeParent()">
                                        <i class="fa fa-remove"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Mẫu báo giá</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="quotation.type">
                                <option ng-repeat="t in types" ng-value="t.id" ng-selected="quotation.type == t.id"><% t.name %></option>
                            </select>
                        </div>
                    </div>
					<div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Số ngày hiệu lực <span class="text-danger">(*)</span></label>
                            <input class="form-control" type="text"
                                ng-model="quotation.date_of_entering" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="hasErr && errors['date_of_entering']">
                                <strong><% errors['date_of_entering'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Giá áp dụng</label>
                            <select class="form-control btn-blank"
                                ng-model="quotation.price_type" ng-disabled="isEdit">
                                <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="quotation.price_type == p.id"><% p.name %></option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin khách hàng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Khách hàng <span class="text-danger">(*)</span></label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                    ng-value="quotation.customer.fullname" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="addCustomers()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="hasErr && errors['customer_id']">
                                <strong><% errors['customer_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="quotation.customer.customer_type != 1">
                        <label class="form-label">Người liên hệ <span class="text-danger">(*)</span></label>
                        <div class="input-group mb-0">
                            <input type="text" class="form-control" placeholder="Người liên hệ..."
                                ng-value="quotation.contact.fullname" disabled>
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button" ng-disabled="!quotation.customer || !quotation.customer.id"
                                    ng-click="addCustomerContact(quotation.customer.id, quotation)">
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="hasErr && errors['customer_contact_id']">
                            <strong><% errors['customer_contact_id'][0] %></strong>
                        </span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" type="text"
                                ng-value="quotation.customer.address" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="hasErr && errors['customer_address']">
                                <strong><% errors['customer_address'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="quotation.customer.customer_type != 1">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại người liên hệ</label>
                            <input class="form-control" type="text"
                                ng-value="quotation.contact.phones" disabled>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input class="form-control telephone-input" type="text"
                                ng-value="quotation.customer.mobile" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="hasErr && errors['customer_mobile']">
                                <strong><% errors['customer_mobile'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Địa chỉ giao hàng <span class="text-danger">(*)</span></label>
                        <input type="text" class="form-control" placeholder="Địa chỉ giao hàng..." ng-disabled="!quotation.customer || !quotation.customer.id"
                            ng-value="quotation.delivery_place" ng-keydown="$event.preventDefault()" popover-delivery>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="hasErr && (errors['delivery_place'] || errors['delivery_place_id'])">
                            <strong><% errors['delivery_place'][0] || errors['delivery_place_id'][0] %></strong>
                        </span>
                    </div>

                    <div class="col-md-6" ng-if="quotation.customer.customer_type == 1">
                        <div class="form-group">
                            <label class="form-label">Tên gara</label>
                            <input type="text" class="form-control"
                                ng-value="quotation.customer.gara_name" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="hasErr && (errors['gara_name'] || errors['gara_name'])">
                                <strong><% errors['gara_name'][0] || errors['gara_name'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <!-- <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Diễn giải</label>
                            <input class="form-control" type="text"
                                ng-model="quotation.note">
                            <span class="invalid-feedback d-block" role="alert" ng-if="hasErr && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết</h4>
                <div style="width:180px" class="ml-auto mr-2">
                    <select class="form-control" ng-model="quotation.stock_query" ng-change="updateStock(quotation)">
                        <option value="">Xem tồn</option>
                        <option ng-repeat="w in quotation.warehouses" value="<% w.id %>" ng-selected="w.id == quotation.stock_query">
                            <% w.name %>
                        </option>
                    </select>
                </div>
                <div id="product_button">
                    <button type="button" class="btn btn-primary" ng-click="searchProduct(quotation)"><i
                            class="fa fa-search"></i> Hàng hóa</button>
                </div>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                            Hàng hóa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" ng-class="{'text-danger': tabHasError('dich_vu_sua_chua')}"
                           role="tab" aria-expanded="true">
                            Dịch vụ đi kèm
                        </a>
                    </li>
					<li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="true">
                            Chi phí
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="row">
                            <div class="col-md-12 p-b-15">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="width: 60px">STT</th>
                                            <th rowspan="2" style="width: 350px">Tên hàng</th>
                                            <th rowspan="2">Mã hàng hóa</th>
                                            <th rowspan="2">Model</th>
                                            <th rowspan="2">ĐVT</th>
                                            <th colspan="3">Số lượng</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th rowspan="2">Thành tiền</th>
											<th rowspan="2">Giảm giá</th>
											<th rowspan="2">Thành tiền sau giảm giá</th>
                                            <th rowspan="2">Ảnh</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center v-align-middle">Tồn dự kiến</th>
                                            <th class="text-center v-align-middle">Đang giữ cho khách hàng</th>
                                            <th class="text-center v-align-middle" style="min-width: 80px">Báo giá</th>
                                        </tr>
                                    </thead>
                                    <!--  ui-sortable ng-model="quotation.quotation_products"> -->
                                    <tbody ui-sortable ng-model="quotation.quotation_products">
                                        <tr ng-repeat="product in quotation.quotation_products" ng-class="{'odd-row': $index % 2 == 0}">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td style="width: 350px; max-width: 350px">
                                                <% product.product_name %>
                                                <button type="button" class="btn btn-link btn-mini d-block product-note"
                                                    ng-click="product.showNote = !product.showNote" title="<% product.note %>"><i
                                                        class="fa fa-pencil"></i> <% product.note || "Thêm ghi chú" %>
                                                </button>
                                                <input class="form-control" type="text" ng-if="product.showNote"
                                                    ng-model="product.note" ng-blur="product.showNote = false">
                                                <button type="button" class="btn btn-link btn-mini d-block" ng-if="product.has_accessories"
                                                    ng-click="addAccessoriesModal(product)" title="Thêm phụ kiện">
                                                    Thêm phụ kiện
                                                </button>
                                                <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="hasErr && errors['quotation_products.' + $index + '.price']">
                                                    <strong><% errors['quotation_products.' + $index + '.price'][0] %></strong>
                                                </span>
                                            </td>
                                            <td><% product.code %></td>
                                            <td><% product.model.name %></td>
                                            <td>
                                                <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                                    <option value="">Chọn đơn vị</option>
                                                    <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                        <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="hasErr && errors['quotation_products.' + $index + '.unit_id']">
                                                    <strong><% errors['quotation_products.' + $index + '.unit_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <% product.display_in_stock || '-' %>
                                            </td>
                                            <td class="text-center">
                                                <% product.display_prepick_qty || '-' %>
                                            </td>
                                            <td>
                                                <input class="form-control is-number text-right"
                                                    type="text" ng-model="product.quantity">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="hasErr && errors['quotation_products.' + $index + '.quantity']">
                                                    <strong><% errors['quotation_products.' + $index + '.quantity'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right no-wrap">
                                                <div><% product.price_before_liquidation | number %></div>
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="product.warning_price_date">
                                                    <strong>Giá này sẽ thay đổi vào ngày <% product.warning_price_date | date:'dd/MM/yyyy' %></strong>
                                                </span>
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="hasErr && errors['quotation_products.' + $index + '.price']">
                                                    <strong><% errors['quotation_products.' + $index + '.price'][0] %></strong>
                                                </span>
                                            </td>
											<td class="text-right">
                                                <% product.total_amount_before_liquidation | number %>
                                            </td>
											<td class="text-right">
                                                <% product.total_liquidation_sale | number %>
                                            </td>
                                            <td class="text-right">
                                                <% product.total_amount | number %>
                                                <i class="fa fa-times text-danger cursor-pointer" ng-click="removeProduct($index)"></i>
                                            </td>
                                            <td class="product-fancy text-center" ng-bind-html="trustAsHtml(product.fancy_gallery)">
                                            </td>
                                        </tr>
                                        <tr ng-if="!quotation.quotation_products || !quotation.quotation_products.length">
                                            <td colspan="13">
                                                <div class="no-item text-center">
                                                    <img src="{{ asset('images/no-product.svg') }}">
                                                    <p>Chưa có hàng hóa nào</p>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="dich_vu_sua_chua">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Dịch vụ đi kèm</th>
                                <th>Giá trị <span class="text-danger">(*)</span></th>
                                <th>Ghi chú</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="cost in form.revenue_costs">
                                <td><% $index + 1 %></td>
                                <td>
                                    <select class="form-control select2-dynamic" ng-model="cost.cost_id">
                                        <option value="">Chọn chi phí</option>
                                        <option ng-repeat="t in cost.available_types_revenue" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['revenue_costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                </td>
                                <td>
                                    <input class="form-control only-number" type="text" ng-model="cost.value">
                                    <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['revenue_costs.' + $index + '.value'][0] %></strong>
                                        </span>
                                </td>
                                <td>
                                    <input class="form-control" type="text" ng-model="cost.note">
                                    <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['revenue_costs.' + $index + '.note'][0] %></strong>
                                        </span>
                                </td>
                                <td class="text-center v-align-middle">
                                    <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeRevenueCost($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-if="!form.revenue_costs.length">
                                <td colspan="5">Không có dịch vụ đi kèm</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-center">
                                    <button class="btn btn-link p-0" ng-click="form.addRevenueCost()">
                                        <i class="fa fa-plus"></i> Thêm chi phí
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['costs'][0] %></strong>
                        </span>
                    </div>
					<div class="tab-pane p-0" id="chi_phi">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Chi phí</th>
                                    <th>Giá trị <span class="text-danger">(*)</span></th>
                                    <th>Ghi chú</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.costs">
                                    <td><% $index + 1 %></td>
                                    <td>
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id">
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control only-number" type="text" ng-model="cost.value">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.value'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.note">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeCost($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.costs.length">
                                    <td colspan="5">Không có chi phí</td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <button class="btn btn-link p-0" ng-click="form.addCost()">
                                            <i class="fa fa-plus"></i> Thêm chi phí
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['costs'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Điều khoản báo giá</h4>
                        <div class="card-header-right">
                            <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                        </div>
                    </div>
                    <div class="card-block" id="footer">
                        <div class="form-group">
                            <label class="form-label">Mẫu điều khoản báo giá</label>
                            <select class="form-control select2" ng-model="form.quotation_term">
                                <option ng-value="''">Chọn mẫu điều khoản báo giá</option>
                                <option ng-repeat="quotation_term in form.quotation_terms" ng-selected="form.quotation_term == quotation_term.id"
                                        ng-value="quotation_term.id">
                                    <% quotation_term.title %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                    <textarea class="text-editor form-control" rows="10"
                              ng-model="quotation.footer" ck-editor>
                    </textarea>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.footer">
                        <strong><% errors.footer[0] %></strong>
                    </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin thanh toán</h4>
                    </div>
                    <div class="card-block" ng-cloak>
                        <div class="row mb-2">
                            <div class="col-md-5 text-right">
                                Chi phí vận chuyển
                            </div>
                            <div class="col-md-7">
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control text-right"
                                           ng-model="quotation.delivery_cost" ng-class="{'is-invalid': hasErr && errors['delivery_cost']}">
                                    <span class="input-group-addon tip"
                                          data-toggle="tooltip" title=""
                                          data-original-title="Dự tính chi phí vận chuyển"
                                          ng-click="showModalCalculateDeliveryCost()">
                                <i class="fa fa-calculator"></i>
                            </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="hasErr && errors['delivery_cost']">
                            <strong><% errors['delivery_cost'][0] %></strong>
                            </span>
                            </div>

                        </div>
                        <div class="row mb-2">
                            <div class="col-md-5 text-right">
                                Tổng tiền hàng hóa
                            </div>
                            <div class="col-md-7">
                                <input class="form-control text-right" value="<% quotation.total_cost | number %>"
                                       type="text" disabled>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng tiền dịch vụ đi kèm
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.total_revenue_cost | number %>" type="text"
                                       disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng tiền chi phí
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.sum_cost | number %>" type="text"
                                       disabled>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-5 text-right">
                                Tổng thành tiền
                            </div>
                            <div class="col-md-7">
                                <input class="form-control text-right" value="<% quotation.cost_before_vat | number %>" type="text" disabled>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-5 text-right">
                                VAT
                            </div>
                            <div class="col-md-7">
                                <div class="input-group mb-0">
                                    <input class="form-control text-right" type="text" ng-model="quotation.vat_percent"><span class="help-block"></span>
                                    <span class="input-group-addon">%</span>
                                    <input class="form-control text-right" type="text" value="<% quotation.vat_cost | number %>"
                                           disabled><span class="help-block"></span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="hasErr && errors['vat_percent']">
                                    <strong><% errors['vat_percent'][0] %></strong>
                                </span>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng thanh toán
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% quotation.payed_cost | number %>"
                                       type="text" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" ng-if="quotation.approve_comment">
            <div class="card-header">
                <h4>Ghi chú của người duyệt</h4>
            </div>
            <div class="card-block" ng-cloak>
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="10"
                            ng-model="quotation.approve_comment" disabled>
                    </textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>

@include('partials.modals.searchEmployee')

@include('partials.modals.searchCustomer')

@include('partials.modals.searchContact')

@include('partials.modals.deliveryPlace')

@include('partials.modals.createHamlet')

@include('partials.modals.searchProductQuotation')

<div class="modal fade" id="accessoriesModal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Phụ kiện</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <div ng-if="loadingAccessories">
                    <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                </div>
                <table class="table table-bordered no-more-tables table-head-border" ng-if="!loadingAccessories">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng</th>
                            <th>Mã hàng</th>
                            <th>Đơn vị</th>
                            <th>Số lượng</th>
                            <th>Số lượng cần báo giá</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="a in accessory_product.accessories">
                            <td class="text-center"><% $index + 1 %></td>
                            <td><% a.product_name %></td>
                            <td><% a.code %></td>
                            <td><% a.accessory_unit %></td>
                            <td class="text-center"><% a.qty | number %></td>
                            <td>
                                <input class="form-control short-quantity" type="number" ng-model="a.quotation_qty">
                            </td>
                            <td class="text-center">
                                <button class="btn btn-success" ng-click="addAccessories(a)" ng-disabled="!a.quotation_qty">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </td>
                        </tr>
                        <tr ng-if="!accessory_product.accessories.length">
                            <td colspan="7">Không có phụ kiện</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="modal-footer">
                <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Đóng
                </a>
            </div>
		</div>
	</div>
</div>

<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3)" ng-disabled="loading">
        <i ng-if="!loading" class="fa fa-save"></i>
        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3, true)" ng-disabled="loading">
        <i ng-if="!loading" class="fa fa-save"></i>
        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
        Lưu & Làm tiếp
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(1)" ng-disabled="loading">
        <i ng-if="!loading" class="fa fa-save"></i>
        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
        Duyệt
    </button>
    <a href="{{ route('liquidationQuotationIndex') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

@include('partials.sale.models.modalCalculateDeliveryCost')
@include('partials.sale.models.createModel')

<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>

<script>
var table;
var product_button = document.getElementById("product_button");
if (product_button) {
    let button_top = $(product_button).offset().top
    $(window).on('scroll', function() {
        if (window.pageYOffset > button_top - 55) {
            product_button.classList.add("sticky-product-button");
        } else {
            product_button.classList.remove("sticky-product-button");
        }
    });
}
</script>
