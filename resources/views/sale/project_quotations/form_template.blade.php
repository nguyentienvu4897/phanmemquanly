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
    <div ng-class="{'col-md-6': !form.is_template, 'col-md-12': form.is_template}">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="form-label">Tên mẫu báo giá <span class="text-danger">(*)</span></label>
                            <input class="form-control" type="text"
                                   ng-model="form.template_quotation_name">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['template_quotation_name'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text"
                                   ng-model="form.note">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>File đính kèm: </label>
                            @include('partials.upload_files.v2.form', ['object_name' => 'form', 'field_name' => 'template_attachments', 'validate_name' => 'template_attachments'])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6" ng-if="!form.is_template">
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
                                    <button class="btn btn-default" type="button" ng-click="addCustomers()" ng-disabled="form.customer_id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['customer_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.customer.customer_type != 1">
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
                    <div class="col-md-6" ng-if="form.customer.customer_type != 1">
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

                    <div class="col-md-6" ng-if="form.customer.customer_type == 1">
                        <div class="form-group">
                            <label class="form-label">Tên gara</label>
                            <input type="text" class="form-control"
                                ng-value="form.customer.gara_name" disabled>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['gara_name'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <!-- <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Diễn giải</label>
                            <input class="form-control" type="text"
                                ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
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
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tabs" ng-click="form.active_tab = 0"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tabs')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('tabs')" title="Vui lòng kiểm tra lại mục này"></i> Nhóm <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#gui_gia" ng-click="form.active_group = 0"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('gui_gia')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('gui_gia')" title="Vui lòng kiểm tra lại mục này"></i> Tổng hợp theo VAT
                        </a>
                    </li>
{{--                    <li class="nav-item">--}}
{{--                        <a class="nav-link" data-toggle="tab" href="#chi_phi"--}}
{{--                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi')}">--}}
{{--                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí khác--}}
{{--                        </a>--}}
{{--                    </li>--}}
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tong_hop"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tong_hop')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('tong_hop')" title="Vui lòng kiểm tra lại mục này"></i> Tổng hợp
                        </a>
                    </li>
                </ul>
                <div class="tab-content p-2 border">
                    <div class="tab-pane p-0 active" id="tabs">
                        <ul ui-sortable class="nav nav-tabs tabs nav-quotation" role="tablist" ng-model="form.tabs">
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
								<div ng-if="tab.quotation_template && tab.quotation_template.attachments && tab.quotation_template.attachments.length">
									@include('partials.upload_files.v2.show', ['title' => 'Tài liệu đính kèm', 'object_name' => 'tab.quotation_template', 'field_name' => 'attachments'])
                                </div>
								<div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive group-table">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 60px">STT</th>
                                                        <th style="width: 350px">Tên hàng</th>
                                                        <th style="width: 100px">ĐVT</th>
                                                        <th style="width: 80px">Báo giá</th>
                                                        <th>Đơn giá</th>
                                                        <th>Thành tiền</th>
                                                        <th rowspan="2">Ảnh</th>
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
                                                        <td class="text-right">
                                                            <% product.total_cost | number %>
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
                                        VAT
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <div class="input-group mb-0">
                                            <input class="form-control text-right" type="text" ng-model="tab.vat_percent">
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
                    <div class="tab-pane p-0" id="gui_gia">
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
                                        VAT
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <div class="input-group mb-0">
                                            <input class="form-control text-right" type="text" value="<% group.vat_percent %>" disabled>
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
                                                <th>Model</th>
                                                <th>ĐVT</th>
                                                <th>Số lượng</th>
                                                <th>Đơn giá niêm yết</th>
                                                <th>Thành tiền</th>
                                                <th>Ảnh</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat="product in form.products" ng-class="{'invalid': !form.checkValidGroupProduct(product)}">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td style="width: 350px"><% product.product_name %></td>
                                                <td><% product.code %></td>
                                                <td><% product.base_product.model.name %></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-center"><% product.qty %></td>
                                                <td class="text-right"><% product.price | number %></td>
                                                <td class="text-right"><% product.cost_after_extra | number %></td>
                                                <td class="product-fancy text-center" ng-bind-html="trustAsHtml(product.base_product.fancy_gallery)"></td>
                                            </tr>
                                            <tr ng-if="form.products.length">
                                                <td colspan="4" class="text-center" style="font-weight: bold">
                                                   Tổng cộng
                                                </td>
                                                <td></td>
                                                <td class="text-right" style="font-weight: bold"><% form.total_qty_product  %></td>
                                                <td></td>
                                                <td class="text-right" style="font-weight: bold"><% form.total_cost | number %></td>
                                                <td></td>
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
                        <div class="row" ng-if="! form.is_template">
                            <div class="col-md-6 text-right">
                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">Chi phí vận chuyển</label>
                                    <div class="col-sm-6">
                                        <input class="form-control text-right" ng-model="form.delivery_cost" type="text">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['delivery_cost'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">
                                        VAT vận chuyển
                                    </label>
                                    <div class="col-sm-6">
                                        <div class="input-group mb-0">
                                            <input class="form-control text-right" type="text" ng-model="form.delivery_vat_percent">
                                            <span class="input-group-addon">%</span>
                                            <input class="form-control text-right" type="text" value="<% form.delivery_vat_cost | number %>"disabled>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['delivery_vat_percent'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">Hoa hồng</label>
                                    <div class="col-sm-6">
                                        <div class="input-group mb-0">
                                            <input class="form-control text-right" type="text"
                                                   ng-model="form.commission_cost_percent">
                                            <span class="input-group-addon">%</span>
                                            <input class="form-control text-right" type="text"
                                                   ng-model="form.commission_cost">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 text-right">
                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">
                                        Thành tiền hàng hóa
                                    </label>
                                    <div class="col-sm-6">
                                        <input class="form-control text-right" value="<% form.total_cost | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">
                                        VAT hàng hóa
                                    </label>
                                    <div class="col-sm-6">
                                        <input class="form-control text-right" value="<% form.vat_cost | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">
                                        Thành tiền hàng hóa sau thuế
                                    </label>
                                    <div class="col-sm-6">
                                        <input class="form-control text-right" value="<% form.cost_after_vat | number %>" type="text" disabled>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">
                                        Thành tiền chi phí
                                    </label>
                                    <div class="col-sm-6">
                                        <input class="form-control text-right" value="<% form.total_other_cost_before_discount | number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">
                                        VAT chi phí
                                    </label>
                                    <div class="col-sm-6">
                                        <input class="form-control text-right" value="<% form.total_other_cost_vat| number %>" type="text" disabled>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">
                                        Thành tiền chi phí sau VAT
                                    </label>
                                    <div class="col-sm-6">
                                        <input class="form-control text-right" value="<% form.total_other_cost_after_vat | number %>" type="text" disabled>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">
                                        Tổng giá trị hđ trước thuế
                                    </label>
                                    <div class="col-sm-6">
                                        <input class="form-control text-right" value="<% form.total_without_vat | number %>" type="text" disabled>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">
                                        Tổng thuế
                                    </label>
                                    <div class="col-sm-6">
                                        <input class="form-control text-right" value="<% form.total_vat_cost | number %>" type="text" disabled>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="staticEmail" class="col-sm-6 col-form-label">
                                        Tổng thanh toán
                                    </label>
                                    <div class="col-sm-6">
                                        <input class="form-control text-right" value="<% form.payed_cost | number %>" type="text" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="chi_phi">
                        <div class="row">

                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Chi phí</th>
                                        <th rowspan="2">Đơn giá</th>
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
                                            <input class="form-control text-right" type="text" ng-model="cost.value_before_discount">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['costs.' + $index + '.value_before_discount'][0] %></strong>
                                            </span>
                                        </td>
                                        <td >
                                            <input class="form-control text-right" type="text" ng-model="cost.vat_percent">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['costs.' + $index + '.vat_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right"><% cost.vat_cost | number %></td>
                                        <td class="text-right"><% cost.value | number %></td>
                                        <td class="text-right">
                                            <input class="form-control" type="text" ng-model="cost.note">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['inland_costs.' + $index + '.note'][0] %></strong>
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
                </div>
            </div>
        </div>
    </div>
</div>
<hr>

@include('partials.tmpProduct.createTmpProductForm')

@include('partials.modals.searchEmployee')

@include('partials.modals.searchCustomer')

@include('partials.modals.searchContact')

@include('partials.modals.deliveryPlace')

@include('partials.modals.createHamlet')

@include('partials.modals.searchProductQuotation')

<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3)" ng-disabled="loading.submit || !form.checkValid()">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>

    @if(@$data)
            <button type="button" class="btn btn-success btn-cons print-project-quotation" data-id="{{$data['id']}}">
                In
            </button>

        <a href="{{route('ProjectQuotation.create')}}?copy={{$data['id']}}" target="_blank">
            <button type="button" class="btn btn-success btn-cons">
                Sao chép
            </button>
        </a>

        <button type="button" class="btn btn-danger btn-cons" ng-click="delete()">
            Xóa
        </button>

    @endif

    <a href="{{ route('ProjectQuotation.index') }}" class="btn btn-danger btn-cons">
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
                <input class="form-control" type="text" ng-model="modalDiscountPercent.value_discount_percent">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" ng-click="confirmDiscountPercent()">Chấp nhận</button>
            </div>
        </div>
    </div>
</div>
<!-- End of Confirmation Dialog -->

{{-- modal in bao gia --}}
<div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">In báo giá</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Mẫu in</label>
                    <select class="form-control" id="select2-print-template" ng-model="template_id">
                        <option value="">Chọn mẫu in</option>
                        <option ng-value="t.id" ng-repeat="t in templateOptions"><% t.name %></option>
                    </select>
                </div>

                <div class="form-group">
                    <div class="border-checkbox-section">
                        <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                            <input class="border-checkbox" type="checkbox" id="extend">
                            <label class="border-checkbox-label m-0" for="extend">In thông số mở rộng</label>
                        </div>
                        <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                            <input class="border-checkbox" type="checkbox" id="print_specifications">
                            <label class="border-checkbox-label m-0" for="print_specifications">In kèm bản thông số kỹ thuật</label>
                        </div>
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="print_landscape" ng-model="print_landscape">
                            <label class="border-checkbox-label m-0" for="print_landscape">In khổ ngang</label>
                        </div>
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="print_group" ng-model="print_group">
                            <label class="border-checkbox-label m-0" for="print_group">In theo nhóm</label>
                        </div>
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="print_short" ng-model="print_short">
                            <label class="border-checkbox-label m-0" for="print_short">In rút gọn</label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                        <i class="fa fa-print"></i> IN
                    </button>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
{{-- end modal in bao gia --}}
