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
	.group-table {
		max-height: 1000px;
	}
	.group-table thead tr:nth-child(1) th {
		position: sticky;
		top: 0;
	}
	.group-table thead tr:nth-child(2) th {
		position: sticky;
		top: 44px;
	}
</style>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn báo giá đã có</label>
                            <div id="search-product" class="input-group margin-bottom-10">
                                <span class="input-group-addon text-dark" ng-click="chooseQuotationModal.open()" ng-disabled="form.id">
                                    <i class="fa fa-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Báo giá gốc"
                                    value="<% form.parent.code %>" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Số ngày hiệu lực <span class="text-danger">(*)</span></label>
                            <input class="form-control" type="text"
                                ng-model="form.date_of_entering" disabled>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['date_of_entering'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" >
                        <div class="form-group">
                            <label class="form-label">Giá áp dụng</label>
                            <select class="form-control btn-blank"
                                ng-model="form.price_type" ng-disabled="form.id">
                                <option ng-repeat="p in form.price_types" ng-value="p.id" ng-selected="form.price_type == p.id"><% p.name %></option>
                            </select>
                        </div>
                    </div>
                    @if($quotation_type == 5)
                    <div class="col-md-6" >
                        <div class="form-group">
                            <label class="form-label">Gửi duyệt</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control"
                                    placeholder="Người duyệt..."
                                    value="<% form.approver.name || form.approver.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchEmployee.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" >
                        <div class="form-group">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" ng-checked="form.has_invoice == 1"
                                           id="is_order" ng-model="form.has_invoice">
                                    <label class="border-checkbox-label m-0" for="is_order">Xuất hóa đơn </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-12" ng-if="form.template_attachments">
                        <div class="form-group">
                            <label>File đính kèm: </label>
                            @include('partials.upload_files.v2.show', ['object_name' => 'form', 'field_name' => 'template_attachments', 'validate_name' => 'template_attachments'])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6" >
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
                                    value="<% form.customer.code %> - <% form.customer.fullname %>" disabled>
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
                    <div class="col-md-6" ng-if="form.customer.customer_type != 'Cá nhân'">
                        <label class="form-label">Người liên hệ <span class="text-danger">(*)</span></label>
                        <div class="input-group mb-0">
                            <input type="text" class="form-control" placeholder="Người liên hệ..."
                                ng-value="form.contact.fullname" disabled>
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button" ng-disabled="!form.customer || !form.customer.id"
                                    ng-click="addCustomerContact(form.customer.id, form)">
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
                        </div>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['customer_contact_id'][0] %></strong>
                        </span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" type="text"
                                ng-value="form.customer.address || form.customer_address" disabled>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['customer_address'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.customer.customer_type != 'Cá nhân'">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại người liên hệ</label>
                            <input class="form-control" type="text"
                                ng-value="form.contact.phones" disabled>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input class="form-control telephone-input" type="text"
                                ng-value="form.customer.mobile" disabled>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['customer_mobile'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Địa chỉ giao hàng <span class="text-danger">(*)</span></label>
                        <input type="text" class="form-control" placeholder="Địa chỉ giao hàng..." ng-disabled="!form.customer || !form.customer.id"
                            ng-value="form.delivery_place" ng-keydown="$event.preventDefault()" popover-delivery>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['delivery_place'][0] || errors['delivery_place_id'][0] %></strong>
                        </span>
                    </div>

                    <div class="col-md-6" ng-if="form.customer.customer_type == 'Cá nhân'">
                        <div class="form-group">
                            <label class="form-label">Tên gara</label>
                            <input type="text" class="form-control"
                                ng-value="form.customer.gara_name" disabled>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['gara_name'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text"
                                ng-model="form.note">
                        </div>
                    </div>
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
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tabs" ng-click="form.active_tab = 0"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tabs')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('tabs')" title="Vui lòng kiểm tra lại mục này"></i> Nhóm <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tong_hop_theo_vat" ng-click="form.active_group = 0"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tong_hop_theo_vat')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('tong_hop_theo_vat')" title="Vui lòng kiểm tra lại mục này"></i> Tổng hợp theo VAT
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('dich_vu_sua_chua')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('dich_vu_sua_chua')" title="Vui lòng kiểm tra lại mục này"></i> Dịch vụ đi kèm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí khác
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tong_hop"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tong_hop')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('tong_hop')" title="Vui lòng kiểm tra lại mục này"></i> Tổng hợp
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#implement_employees" ng-if="form.customer.id"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('implement_employees')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('implement_employees')" title="Vui lòng kiểm tra lại mục này"></i> Nhân sự tham gia<span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content p-2 border">
                    <div class="tab-pane p-0 active" id="tabs">
                        <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                            <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                                <a class="nav-link d-flex" data-toggle="tab" href="#tab<% $index %>" role="tab" aria-expanded="true"
                                    ng-class="{'active': form.active_tab == $index}" ng-click="form.active_tab = $index">
                                    <button class="btn btn-link p-0 mr-1" ng-if="!tab.edit_name" ng-dblclick="tab.showEditName()"  ng-class="{'text-danger': tab.invalid}">
                                        <% tab.name %>
                                    </button>
                                    <input class="form-control mr-1" id="<% tab.input_id %>" ng-model="tab.name" ng-if="tab.edit_name" ng-blur="tab.hideEditName()">
                                    <button class="btn btn-link text-danger p-0" ng-click="form.removeTab($index)" ng-if="form.tabs.length > 1">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link no-nav" href="javascript:void(0)" ng-click="form.addTab()">
                                    <i class="fa fa-plus"></i>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0" ng-repeat="tab in form.tabs track by $index" id="tab<% $index %>"
                                ng-class="{'active': form.active_tab == $index}">
                                <div class="row mb-2">
                                    <div class="col-md-3">
                                        <select class="form-control select2-dynamic" ng-model="tab.stock_query" ng-change="updateStock(tab)">
                                            <option value="">Xem tồn</option>
                                            <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == tab.stock_query">
                                                <% w.name %>
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select class="form-control select2-dynamic" ng-model="tab.quotation_template_id" ng-change="chooseQuotationTemplate(tab)">
                                            <option value="">Dữ liệu mẫu</option>
                                            <option ng-repeat="t in form.templates" value="<% t.id %>" ng-selected="t.id == tab.quotation_template_id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="button" class="btn btn-primary" ng-click="searchProductForTab(tab)">
                                            <i class="fa fa-plus"></i> Hàng hóa
                                        </button>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <input class="form-control text-right" ng-model="tab.input_extra_cost"
                                            placeholder="Số tiền phân bổ" type="text">
                                    </div>
                                    <div class="col-md-3 my-1">
                                        <div class="form-radio">
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="tab.extra_cost_type" value="1">
                                                    <i class="helper"></i>Số lượng
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="tab.extra_cost_type" value="2">
                                                    <i class="helper"></i>Giá trị
                                                </label>
                                            </div>
                                            <button type="button" class="btn btn-white"
                                                ng-click="tab.allocationExtraCost()">
                                                <i class="fa fa-list"></i> Phân bổ
                                            </button>
                                        </div>
                                    </div>
                                </div>
								<div ng-if="tab.quotation_template && tab.quotation_template.attachments && tab.quotation_template.attachments.length">
									@include('partials.upload_files.v2.show', ['title' => 'Tài liệu đính kèm', 'object_name' => 'tab.quotation_template', 'field_name' => 'attachments'])
                                </div>
								<div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive group-table">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                    <tr>
                                                        <th rowspan="2" style="width: 60px">STT</th>
                                                        <th rowspan="2" style="width: 350px">Tên hàng</th>
                                                        <th rowspan="2">ĐVT</th>
                                                        <th colspan="4">Số lượng</th>
                                                        <th rowspan="2">Đơn giá</th>
                                                        <th rowspan="2">Thành tiền</th>
                                                        <th rowspan="2">Doanh số vượt trội</th>
                                                        <th rowspan="2">Đơn giá bán</th>
                                                        <th rowspan="2">Thành tiền bán</th>
                                                        <th rowspan="2">Ảnh</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Tồn dự kiến</th>
                                                        <th>Đang giữ cho khách hàng</th>
                                                        <th>Có thể lắp ráp được</th>
                                                        <th style="min-width: 80px">Báo giá</th>
                                                    </tr>
                                                </thead>
                                                <tbody ui-sortable ng-model="tab._products">
                                                    <tr ng-repeat="product in tab.products" ng-class="{'odd-row': $index % 2 == 0, 'invalid': !form.checkValidTabProduct(product)}">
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
                                                            <div><b>Mã: </b><% product.code %></div>
                                                            <div><b>Model: </b><% product.model.name %></div>
                                                            <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.price'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                                                <option value="">Chọn đơn vị</option>
                                                                <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                                    <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                                </option>
                                                            </select>
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <% product.display_in_stock || '-' %>
                                                        </td>
                                                        <td class="text-center">
                                                            <% product.display_prepick_qty || '-' %>
                                                        </td>
                                                        <td class="text-center">
                                                            <% product.display_join_qty || '-' %>
                                                        </td>
                                                        <td class="cost-cell">
                                                            <input class="form-control is-number text-right"
                                                                type="text" ng-model="product.qty">
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td class="text-right no-wrap">
                                                            <div><% product.price | number %></div>
                                                            <span class="invalid-feedback d-block" role="alert" ng-if="product.warning_price_date">
                                                                <strong>Giá này sẽ thay đổi vào ngày <% product.warning_price_date | date:'dd/MM/yyyy' %></strong>
                                                            </span>
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.price'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td class="text-right"><% product.total_cost | number %></td>
                                                        <td class="cost-cell">
                                                            <input class="form-control text-right only-number" type="text" ng-model="product.extra_cost">
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.extra_cost'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td class="text-right">
															<div><% product.price_with_extra | number %></div>
															<span class="invalid-feedback d-block" role="alert">
																<strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.price_with_extra'][0] %></strong>
															</span>
														</td>
                                                        <td class="text-right">
                                                            <% product.cost_after_extra | number %>
                                                            <i class="fa fa-times text-danger cursor-pointer" ng-click="tab.removeProduct($index)"></i>
                                                        </td>
                                                        <td class="product-fancy text-center" ng-bind-html="trustAsHtml(product.fancy_gallery)"></td>
                                                    </tr>
                                                    <tr ng-if="!tab.products.length">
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
                                <hr>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% tab.total_cost | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Doanh số vượt trội
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% tab.total_extra_cost | number %>" type="text" disabled>
                                        <span class="invalid-feedback d-block" role="alert">
											<strong><% errors['tabs.' + $index + '.total_extra_cost'][0] %></strong>
										</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền sau điều chỉnh
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% tab.cost_after_extra | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Giảm giá đơn hàng
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" ng-model="tab.sale_invoice" type="text">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền sau giảm giá
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% tab.cost_after_sale | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        VAT
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <div class="input-group mb-0">
                                            <input class="form-control text-right" type="text" only-number decimal-upto="2" ng-model="tab.vat_percent">
                                            <span class="input-group-addon">
                                                %
                                            </span>
                                            <input class="form-control text-right" type="text" value="<% tab.vat_cost | number %>"disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền sau VAT
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% tab.cost_after_vat | number %>" type="text" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tong_hop_theo_vat">
                        <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                            <li class="nav-item" ng-repeat="group in form.groups track by $index">
                                <a class="nav-link" data-toggle="tab" href="#group<% $index %>" role="tab" aria-expanded="true"
                                    ng-class="{'active': form.active_group == $index}" ng-click="form.active_group = $index">
                                    <% group.name %>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0" ng-repeat="group in form.groups track by $index" id="group<% $index %>"
                                ng-class="{'active': form.active_group == $index}">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 60px">STT</th>
                                                        <th style="min-width: 350px">Tên hàng</th>
                                                        <th>Mã hàng</th>
                                                        <th>ĐVT</th>
                                                        <th>Số lượng</th>
                                                        <th>Đơn giá</th>
                                                        <th>Thành tiền</th>
                                                        <th>Doanh số vượt trội</th>
                                                        <th>Đơn giá bán</th>
                                                        <th>Thành tiền bán</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr ng-repeat="product in group.products" ng-class="{'invalid': !form.checkValidGroupProduct(product)}">
                                                        <td class="text-center"><% $index + 1 %></td>
                                                        <td style="width: 350px">
                                                            <% product.product_name %>
                                                        </td>
                                                        <td><% product.code %></td>
                                                        <td><% product.unit_name %></td>
                                                        <td class="text-center"><% product.qty %></td>
                                                        <td class="text-right"><% product.price | number %></td>
                                                        <td class="text-right"><% product.total_cost | number %></td>
                                                        <td class="text-right"><% product.extra_cost | number %></td>
                                                        <td class="text-right"><% product.price_with_extra | number %></td>
                                                        <td class="text-right"><% product.cost_after_extra | number %></td>
                                                    </tr>
                                                    <tr ng-if="!group.products.length">
                                                        <td colspan="10">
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
                                <hr>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% group.total_cost | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Doanh số vượt trội
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% group.total_extra_cost | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền sau điều chỉnh
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% group.cost_after_extra | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Giảm giá đơn hàng
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% group.sale_invoice | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền sau giảm giá
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% group.cost_after_sale | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        VAT
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <div class="input-group mb-0">
                                            <input class="form-control text-right" type="text" value="<% group.vat_percent | my_number %>" disabled>
                                            <span class="input-group-addon">
                                                %
                                            </span>
                                            <input class="form-control text-right" type="text" value="<% group.vat_cost | number %>"disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Thành tiền sau VAT
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" value="<% group.cost_after_vat | number %>" type="text" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="dich_vu_sua_chua">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <input class="form-control text-right" ng-model="form.input_extra_value_revenue"
                                       placeholder="Số tiền phân bổ" type="text">
                            </div>
                            <div class="col-md-3 my-1">
                                <div class="form-radio">
                                    <div class="radio radio-inline radio-inverse">
                                        <label>
                                            <input type="radio" ng-model="form.extra_value_type_revenue" value="1" ng-value="true">
                                            <i class="helper"></i>Số lượng
                                        </label>
                                    </div>
                                    <div class="radio radio-inline radio-inverse">
                                        <label>
                                            <input type="radio" ng-model="form.extra_value_type_revenue" value="2">
                                            <i class="helper"></i>Giá trị
                                        </label>
                                    </div>
                                    <button type="button" class="btn btn-white"
                                            ng-click="form.allocationExtraValueRevenue()">
                                        <i class="fa fa-list"></i> Phân bổ
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="row">

                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Chi phí</th>
                                    <th rowspan="2">Đơn giá</th>
                                    <th rowspan="2">Doanh số vượt trội</th>
                                    <th rowspan="2">TT sau điều chỉnh</th>
                                    <th rowspan="2">Giảm giá</th>
                                    <th rowspan="2" class="cost-cell">Giá trị trước VAT (thành tiền sau giảm) <span class="text-danger">(*)</span></th>
                                    <th colspan="2">VAT</th>
                                    <th rowspan="2" class="cost-cell">Giá trị sau VAT</th>
                                    <th rowspan="2">Ghi chú</th>
                                    <th rowspan="2"></th>
                                </tr>
                                <tr>
                                    <th class="cost-cell">%</th>
                                    <th class="cost-cell">Giá trị</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="cost in form.revenue_costs">
                                    <td class="text-center"><% $index + 1 %></td>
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
                                        <input class="form-control text-right only-number" type="text" ng-model="cost.price">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['revenue_costs.' + $index + '.price'][0] %></strong>
                                        </span>
                                    </td>

                                    <td>
                                        <input class="form-control text-right only-number" type="text" ng-model="cost.value_extra">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['revenue_costs.' + $index + '.value_extra'][0] %></strong>
                                        </span>
                                    </td>

                                    <td>
                                        <% cost.value_after_extra | number %>
                                    </td>

                                    <td>
                                        <div class="input-group mb-0">
                                            <input class="form-control text-right only-number" type="text" ng-model="cost.value_discount">
                                            <button class="input-group-addon discount_percent" ng-click="open(cost)"> %</button>
                                        </div>
                                    </td>

                                    <td class="text-right">
                                        <span class="form-control"><% cost.value_before_vat | number %> </span>
                                    </td>

                                    <td >
                                        <input class="form-control text-right" type="text"
                                               only-number decimal-upto="2"
                                               ng-model="cost.vat_percent">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['revenue_costs.' + $index + '.vat_percent'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                    <td class="text-right"><% cost.value_after_vat | number:0 %></td>
                                    <td class="text-right">
                                        <input class="form-control" type="text" ng-model="cost.note">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['revenue_costs.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeRevenueCost($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.revenue_costs.length">
                                    <td colspan="8">Không có dịch vụ</td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <button class="btn btn-link p-0" ng-click="form.addRevenueCost()">
                                            <i class="fa fa-plus"></i> Thêm dịch vụ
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
                    <div class="tab-pane p-0" id="chi_phi">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <input class="form-control text-right" ng-model="form.input_extra_value"
                                    placeholder="Số tiền phân bổ" type="text">
                            </div>
                            <div class="col-md-3 my-1">
                                <div class="form-radio">
                                    <div class="radio radio-inline radio-inverse">
                                        <label>
                                            <input type="radio" ng-model="form.extra_value_type" value="1" ng-value="true">
                                            <i class="helper"></i>Số lượng
                                        </label>
                                    </div>
                                    <div class="radio radio-inline radio-inverse">
                                        <label>
                                            <input type="radio" ng-model="form.extra_value_type" value="2">
                                            <i class="helper"></i>Giá trị
                                        </label>
                                    </div>
                                    <button type="button" class="btn btn-white"
                                        ng-click="form.allocationExtraValue()">
                                        <i class="fa fa-list"></i> Phân bổ
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="row">

                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Chi phí</th>
                                        <th rowspan="2">Đơn giá</th>
                                        <th rowspan="2">Doanh số vượt trội</th>
                                        <th rowspan="2">TT sau điều chỉnh</th>
                                        <th rowspan="2">Giảm giá</th>
                                        <th rowspan="2" class="cost-cell">Giá trị trước VAT (thành tiền sau giảm) <span class="text-danger">(*)</span></th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2" class="cost-cell">Giá trị sau VAT</th>
                                        <th rowspan="2">Ghi chú</th>
                                        <th rowspan="2"></th>
                                    </tr>
                                    <tr>
                                        <th class="cost-cell">%</th>
                                        <th class="cost-cell">Giá trị</th>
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
                                            <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                        </td>

                                        <td>
                                            <input class="form-control text-right only-number" type="text" ng-model="cost.price">
                                            <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.price'][0] %></strong>
                                        </span>
                                        </td>

                                        <td>
                                            <input class="form-control text-right only-number" type="text" ng-model="cost.value_extra">
                                            <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.value_extra'][0] %></strong>
                                        </span>
                                        </td>

                                        <td>
                                            <% cost.value_after_extra | number %>
                                        </td>

                                        <td>
                                            <div class="input-group mb-0">
                                                <input class="form-control text-right only-number" type="text" ng-model="cost.value_discount">
                                                <button class="input-group-addon discount_percent" ng-click="open(cost)"> %</button>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <span class="form-control"><% cost.value_before_vat | number %> </span>
                                        </td>

                                        <td >
                                            <input class="form-control text-right" type="text"
                                                   only-number decimal-upto="2"
                                                   ng-model="cost.vat_percent">
                                            <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.vat_percent'][0] %></strong>
                                        </span>
                                        </td>
                                        <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                        <td class="text-right"><% cost.value_after_vat | number:0 %></td>
                                        <td class="text-right">
                                            <input class="form-control" type="text" ng-model="cost.note">
                                            <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['costs.' + $index + '.note'][0] %></strong>
                                        </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                    ng-click="form.removeCost($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.costs.length">
                                        <td colspan="8">Không có chi phí</td>
                                    </tr>
                                    <tr>
                                        <td colspan="8" class="text-center">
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
                    <div class="tab-pane p-0" id="tong_hop">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th style="width: 60px">STT</th>
                                            <th style="min-width: 350px">Tên hàng</th>
                                            <th>Mã hàng</th>
                                            <th>ĐVT</th>
                                            <th>Số lượng</th>
                                            <th>Đơn giá niêm yết</th>
                                            <th>Đơn giá bán</th>
                                            <th>Thành tiền bán</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="product in form.products" ng-class="{'invalid': !form.checkValidGroupProduct(product)}">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td style="width: 350px"><% product.product_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-center"><% product.qty %></td>
                                            <td class="text-right"><% product.price | number %></td>
                                            <td class="text-right"><% product.price_with_extra | number %></td>
                                            <td class="text-right"><% product.cost_after_extra | number %></td>
                                        </tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="8">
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
                        <hr>
                        <div class="card-header">
                            <h4>Thông tin thanh toán</h4>
                        </div>
                        @include('sale.project_quotations.payment-info', ['is_create_quotation' => true, 'is_show' => false])
                    </div>

                    <div class="tab-pane p-0" id="implement_employees">
                        <implement-employees departments="departments"
                                             department="form.department_main"
                                             departments-support="form.departments_support"></implement-employees>
                    </div>

                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Điều khoản báo giá</h4>
                <div class="card-header-right">
                    <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                </div>
            </div>
            <div class="card-block collapse show" aria-expanded="true" id="footer">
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
                              ng-model="form.footer" ck-editor>
                    </textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.footer">
                        <strong><% errors.footer[0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card" ng-if="form.approve_comment">
            <div class="card-header">
                <h4>Ghi chú của người duyệt</h4>
            </div>
            <div class="card-block" ng-cloak>
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3"
                        ng-model="form.approve_comment" disabled>
                    </textarea>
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
                                <input class="form-control short-qty" type="number" ng-model="a.quotation_qty">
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
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3)" ng-disabled="loading.submit || !form.checkValid()">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3, true)"
            ng-disabled="loading.submit || !form.checkValid()">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Làm tiếp
    </button>
    @if($quotation_type == 5)
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(4)"
            ng-disabled="loading.submit || !form.checkValid()">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu và gửi duyệt
    </button>
    @else
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"
            ng-disabled="loading.submit || !form.checkValid()">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Duyệt
    </button>
    @endif
    <a href="{{ route('ProjectQuotation.index') }}?type={{$type}}&quotation_type={{$quotation_type}}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

<div class="modal" modal="showModal"  id="showModalDiscountPercent">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Nhập % giá trị</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <input class="form-control" type="text" ng-model="modalDiscountPercent.discount_percent">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" ng-click="confirmDiscountPercent()">Chấp nhận</button>
            </div>
        </div>
    </div>
</div>
<!-- End of Confirmation Dialog -->
