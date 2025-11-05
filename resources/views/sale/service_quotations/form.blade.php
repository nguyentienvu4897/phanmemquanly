<style>
    .sticky-service-button {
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
                    Ngày tạo: <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6" ng-if="!isEdit">
                        <div class="form-group">
                            <label class="form-label">Sao chép báo giá</label>
                            <div id="search-product" class="input-group margin-bottom-10">
                                <span class="input-group-addon text-dark" ng-click="chooseQuotationModal.open()">
                                    <i class="fa fa-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Báo giá gốc"
                                    value="<% form.code %>" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Số ngày hiệu lực <span class="text-danger">(*)</span></label>
                            <input class="form-control" type="text" disabled
                                ng-model="form.date_of_entering">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['date_of_entering'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Giá áp dụng</label>
                            <select class="form-control btn-blank"
                                ng-model="form.price_type" ng-disabled="isEdit">
                                <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id"><% p.name %></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text"
                                ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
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
                                ng-value="form.customer.address" disabled>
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
                    <select class="form-control" ng-model="form.stock_query" ng-change="updateStock(form)">
                        <option value="">Xem tồn</option>
                        <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                            <% w.name %>
                        </option>
                    </select>
                </div>
                <div id="service_button">
                    <button type="button" class="btn btn-primary" ng-click="searchService.open()"><i
                            class="fa fa-search"></i> Dịch vụ</button>
                    <button type="button" class="btn btn-primary" ng-click="addToQuotationProducts = true; add_to_service = false;searchProduct(form)"><i
                            class="fa fa-search"></i> Hàng hóa</button>
                </div>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#goi_dich_vu" role="tab" aria-expanded="true">
                            Gói dịch vụ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                            Hàng hóa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="true">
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
                    <div class="tab-pane p-0 active" id="goi_dich_vu">
                        <div class="row">
                            <div class="col-md-12 p-b-15">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                            <tr>
                                                <th rowspan="2" class="text-center v-align-middle" style="width: 60px">STT</th>
                                                <th rowspan="2" class="text-center v-align-middle" style="width: 350px; max-width: 350px">Tên thiết bị, dịch vụ</th>
                                                <th rowspan="2" class="text-center v-align-middle">Cấp dịch vụ</th>
                                                <th rowspan="2" class="text-center v-align-middle">Hàng hoá áp dụng</th>
                                                <th rowspan="2" class="text-center v-align-middle">ĐVT</th>
                                                <th colspan="3" class="text-center v-align-middle">Số lượng</th>
                                                <th rowspan="2" class="text-center v-align-middle">Đơn giá</th>
                                                <th rowspan="2" class="text-center v-align-middle">Thành tiền</th>
                                                <th rowspan="2" class="text-center v-align-middle">Giảm giá</th>
                                                <th rowspan="2" class="text-center v-align-middle">Thành tiền sau giảm</th>
                                                <th rowspan="2" class="text-center v-align-middle">Ảnh</th>
                                            </tr>
                                            <tr>
                                                <th class="text-center v-align-middle">Tồn dự kiến</th>
                                                <th class="text-center v-align-middle">Đang giữ cho khách hàng</th>
                                                <th class="text-center v-align-middle" style="min-width: 80px">Báo giá</th>
                                            </tr>
                                        </thead>
                                        <!--  ui-sortable ng-model="form.quotation_products"> -->
                                        <tbody>
                                            <tr ng-repeat-start="i in form.items" class="odd-row">
                                                <td class="text-center"><b><% convertToRoman($index + 1) %></b></td>
                                                <td>
                                                    <b><% i.name %></b>
                                                    <button type="button" class="text-left btn-link btn-mini d-block product-note"
                                                        ng-click="i.showNote = !i.showNote" title="<% i.note %>"><i
                                                            class="fa fa-pencil"></i> <% i.note || "Thêm ghi chú" %>
                                                    </button>
                                                    <input class="form-control" type="text" ng-if="i.showNote"
                                                        ng-model="i.note" ng-blur="i.showNote = false">
                                                    <button type="button" class="btn btn-link btn-mini d-block" ng-click="setCurrentItem(i);add_to_service=false;searchProduct(form)">
                                                        <i class="fa fa-plus"></i> Thêm vật tư
                                                    </button>
                                                    <label class="d-block" ng-if="i.key_words.length">Gợi ý hàng hoá</label>
                                                    <button ng-repeat="key_word in i.key_words track by $index" type="button" class="btn btn-link btn-mini d-block" ng-click="setCurrentItem(i);add_to_service=false;searchProduct(form, {name: key_word.text})">
                                                        <i class="fa fa-plus"></i> <% key_word.text %>
                                                    </button>
                                                    
                                                </td>
                                                <td>
                                                    <select class="form-control select2-dynamic" ng-model="i.service_level_id" ng-change="i.onChangeLevel()">
                                                        <option value="" ng-selected="!i.level">Chọn cấp bảo dưỡng </option>
                                                        <option ng-repeat="s in i.service_levels" value="<% s.id %>" ng-selected="i.service_level_id == s.id"><% s.level.name %></option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['items.' + $index + '.service_level_id'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-0">
                                                        <select class="form-control select2-dynamic" ng-model="i.product_id" ng-if="i.related_products && i.related_products.length" ng-change="i.onChangeTpProduct()">
                                                            <option value="" ng-selected="!i.product_id">Chọn hàng hóa liên quan</option>
                                                            <optgroup ng-repeat="g in i.related_products" label="<% g.name %>">
                                                                <option ng-repeat="p in g.products" value="<% p.id %>" ng-selected="i.product_id == p.id"><% p.code %> - <% p.name %></option>
                                                            </optgroup>
                                                        </select>
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-addon" type="button" ng-click="addNewServiceProduct(i)"><i class="fa fa-plus"></i></button>
                                                        </span>
                                                    </div>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['items.' + $index + '.product_id'][0] %></strong>
                                                        <strong><% errors['items.' + $index + '.is_not_tp_product'][0] %></strong>
                                                    </span>
                                                    <div ng-if="i.product_id">
                                                        <input ng-change="i.onChangeTpProduct()" class="mt-1 pt-2 border-checkbox" type="checkbox" id="dvhhtp" ng-model="i.is_tp_product" value="true">
                                                        <label class="border-checkbox-label m-0">Sản phẩm Tân Phát</label>
                                                    </div>
                                                </td>
                                                <td>Gói</td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td>
                                                    <input class="form-control is-number text-right"
                                                        type="text" ng-model="i.qty">
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['items.' + $index + '.qty'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td><% i.origin_price | number %></td>
                                                <td class="text-right">
                                                    <% i.total_price_before_discount | number %>
                                                </td>
                                                <td class="text-right no-wrap">
                                                    <div><% i.discount | number %></div>
                                                </td>
                                                <td>
                                                    <% i.total_price | number %>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['items.' + $index + '.total_price'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="text-center v-align-middle">
                                                    <a href="javascript:void(0)" class="text-danger" ng-click="form.removeItem($index)">
                                                        <i class="fa fa-minus"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr ng-repeat="product in i.products">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td>
                                                    <% product.product_name %>
                                                    <button type="button" class="btn btn-link btn-mini d-block product-note"
                                                        ng-click="product.showNote = !product.showNote" title="<% product.note %>"><i
                                                            class="fa fa-pencil"></i> <% product.note || "Thêm ghi chú" %>
                                                    </button>
                                                    <input class="form-control" type="text" ng-if="product.showNote"
                                                        ng-model="product.note" ng-blur="product.showNote = false">
                                                    <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                </td>
                                                <td></td>
                                                <td></td>
                                                <td>
                                                    <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                                        <option value="">Chọn đơn vị</option>
                                                        <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                        </option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['items.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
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
                                                        type="text" ng-model="product.qty">
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['items.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="text-right no-wrap">
                                                    <div><% product.origin_price | number %></div>
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="product.warning_price_date">
                                                        <strong>Giá này sẽ thay đổi vào ngày <% product.warning_price_date | date:'dd/MM/yyyy' %></strong>
                                                    </span>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['items.' + $parent.$index + '.products.' + $index + '.price'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <% product.total_price_before_discount | number %>
                                                </td>
                                                <td class="text-right no-wrap">
                                                    <div><% product.discount | number %></div>
                                                </td>
                                                <td class="text-right">
                                                    <% product.total_price | number %>
                                                    <i class="fa fa-times text-danger cursor-pointer" ng-click="i.removeProduct($index)"></i>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['items.' + $parent.$index + '.products.' + $index + '.total_price'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="product-fancy text-center" ng-bind-html="trustAsHtml(product.fancy_gallery)">
                                                </td>
                                            </tr>
                                            <tr ng-repeat-end>

                                            </tr>
                                            <tr ng-if="!form.items || !form.items.length">
                                                <td colspan="9">
                                                    Chưa có dữ liệu
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['items'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="hang_hoa">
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
                                        <th rowspan="2">Ảnh</th>
                                    </tr>
                                    <tr>
                                        <th>Tồn dự kiến</th>
                                        <th>Đang giữ cho khách hàng</th>
                                        <th style="min-width: 80px">Báo giá</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="product in form.quotation_products" ng-class="{'odd-row': $index % 2 == 0}">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
                                            <% product.product_name %>
                                            <button type="button" class="btn btn-link btn-mini d-block product-note"
                                                    ng-click="product.showNote = !product.showNote" title="<% product.note %>"><i
                                                    class="fa fa-pencil"></i> <% product.note || "Thêm ghi chú" %>
                                            </button>
                                            <input class="form-control" type="text" ng-if="product.showNote"
                                                   ng-model="product.note" ng-blur="product.showNote = false">
                                            <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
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
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['items.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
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
                                                   type="text" ng-model="product.qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['items.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                </span>
                                        </td>
                                        <td class="text-right no-wrap">
                                            <div><% product.price | number %></div>
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="product.warning_price_date">
                                                    <strong>Giá này sẽ thay đổi vào ngày <% product.warning_price_date | date:'dd/MM/yyyy' %></strong>
                                                </span>
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['items.' + $parent.$index + '.products.' + $index + '.price'][0] %></strong>
                                                </span>
                                        </td>
                                        <td class="text-right">
                                            <% product.total_price | number %>
                                            <i class="fa fa-times text-danger cursor-pointer" ng-click="form.removeProduct($index)"></i>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['quotation_products.' + $index + '.total_price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="product-fancy text-center" ng-bind-html="trustAsHtml(product.fancy_gallery)">
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.quotation_products || !form.quotation_products.length">
                                        <td colspan="12">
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
                                    <input class="form-control" type="text" ng-model="cost.value">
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
                                <td colspan="5">Không có chi phí</td>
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
                                        <input class="form-control" type="text" ng-model="cost.value">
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
                    <div class="card-header d-flex align-items-center">
                        <h4>Điều khoản báo giá</h4>
                        <div style="width:250px" class="ml-2">
                            <select class="form-control select2" ng-model="form.quotation_term">
                                <option ng-value="''">Chọn mẫu điều khoản báo giá</option>
                                <option ng-repeat="quotation_term in form.quotation_terms" ng-selected="form.quotation_term == quotation_term.id"
                                        ng-value="quotation_term.id">
                                    <% quotation_term.title %>
                                </option>
                            </select>
                        </div>
                        <div class="card-header-right">
                            <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                        </div>
                    </div>
                    <div class="card-block" id="footer">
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
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin thanh toán</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-5 text-right">
                                Chi phí vận chuyển
                            </div>
                            <div class="col-md-7 p-b-10">
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control text-right"
                                           ng-model="form.delivery_cost" ng-class="{'is-invalid': hasErr && errors['delivery_cost']}">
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

                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng tiền gói dịch vụ
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.work_price | number %>" type="text"
                                       disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng tiền hàng hóa
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.product_price | number %>" type="text"
                                       disabled>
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
                                <input class="form-control text-right" value="<% form.total_cost | number %>" type="text"
                                       disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng thành tiền
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.total_price | number %>"
                                       type="text" disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5 text-right">
                                VAT
                            </div>
                            <div class="col-md-7 p-b-10">
                                <div class="input-group mb-0">
                                    <input class="form-control text-right" type="text" ng-model="form.vat_percent">
                                    <span class="input-group-addon">%</span>
                                    <input class="form-control text-right" type="text" value="<% form.vat_cost | number %>"
                                           disabled>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['vat_percent'][0] %></strong>
                        </span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng thanh toán
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.payed_cost | number %>"
                                       type="text" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>

<div class="modal fade" id="equipment" role="dialog" aria-labelledby="equipment"
        aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 id="searchProductLabel" class="semi-bold">Thêm mới trang thiết bị</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Loại hàng hóa <span class="text-danger">(*)</span></label>
                    <select class="form-control select2-in-modal" ng-model="form2.service_product_type">
                        <option value="">Chọn loại hàng hóa</option>
                        <option ng-repeat="type in service_product_types" ng-value="type.id" ng-selected="form2.service_product_type == type.id">
                            <% type.name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors2 && errors2.service_product_type">
                        <strong><% errors2.service_product_type[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Trang thiết bị</label>
                    <span class="text-danger">(*)</span>
                    <div class="input-group mb-0">
                        <input type="text" class="form-control" placeholder="Trang thiết bị"
                                ng-value="selectedProduct.name" disabled>
                        <span class="input-group-btn">
                            <button class="btn btn-default" type="button" ng-click="searchServiceProduct()">
                                <i class="fa fa-search"></i>
                            </button>
                        </span>
                        <span class="input-group-btn">
                            <button class="btn btn-default" type="button" ng-click="openNewProductForm()">
                                <i class="fa fa-plus"></i>
                            </button>
                        </span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors2 && errors2['product_id']">
                        <strong><% errors2['product_id'][0] %></strong>
                    </span>
                </div>

                <div ng-if="form2.service_product_type == 'old_product'">
                    <div class="form-group">
                        <label class="form-label">Ngày xuất hàng</label>
                        <div class="input-group mb-0">
                            <input class="form-control date" type="text" ng-model="form2.product_export_date">
                            <span class="input-group-btn">
                                    <button class="btn btn-default" type="button">
                                        <i class="fa fa-calendar"></i>
                                    </button>
                                </span>
                        </div>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors2 && errors2.product_export_date">
                                <strong><% errors2.product_export_date[0] %></strong>
                            </span>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Số lượng</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" ng-model="form2.qty" type="number">
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors2 && errors2['qty']">
                            <strong><% errors2['qty'][0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Địa điểm sử dụng</label>
                        <span class="text-danger">(*)</span>
                        <textarea class="form-control" ng-model="form2.used_place"></textarea>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors2 && errors2['used_place']">
                            <strong><% errors2['used_place'][0] %></strong>
                        </span>
                    </div>
                </div>
                <div ng-if="form2.service_product_type != 'old_product'">
                    <div class="form-group">
                        <label class="form-label">Số lượng</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" ng-model="form2.qty" type="number">
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors2 && errors2['qty']">
                            <strong><% errors2['qty'][0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nhà cung cấp</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2" ng-model="form2.supplier_id">
                            <option value="">Chọn NCC</option>
                            <option ng-repeat="s in suppliers" value="<% s.id %>" ng-selected="s.id == form2.supplier_id">
                                <% s.fullname %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors2 && errors2['supplier_id']">
                            <strong><% errors2['supplier_id'][0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Địa điểm sử dụng</label>
                        <span class="text-danger">(*)</span>
                        <textarea class="form-control" ng-model="form2.used_place"></textarea>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors2 && errors2['used_place']">
                            <strong><% errors2['used_place'][0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tình trạng thiết bị</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control" ng-model="form2.status">
                            <option value="">Chọn tình trạng</option>
                            <option value="<% o.value %>" ng-repeat="o in statusOptions"><% o.title %></option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors2 && errors2['status']">
                            <strong><% errors2['status'][0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Thời gian sử dụng</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" ng-model="form2.used_time" type="number">
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors2 && errors2['used_time']">
                            <strong><% errors2['used_time'][0] %></strong>
                        </span>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
                <button type="button" class="btn btn-success" ng-click="submitOldEquipment()" ng-disabled="loadingAll">
                    <i ng-if="!loadingAll" class="fa fa-save"></i>
                    <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                    Lưu lại</button>
            </div>
        </div>
    </div>
</div>

@include('partials.modals.searchContact')

@include('partials.modals.searchCustomer')

@include('partials.modals.searchContact')

@include('partials.modals.deliveryPlace')

@include('partials.modals.createHamlet')

@include('partials.modals.searchProductQuotation')

@include('partials.serviceProduct.createServiceProductForm')


<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3)" ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3, true)" ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Làm tiếp
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(1)" ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Duyệt
    </button>
    <a href="{{ route('serviceQuotation.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

@include('partials.sale.models.modalCalculateDeliveryCost')

@include('partials.sale.models.createModel')
<script>
var table;
var service_button = document.getElementById("service_button");
if (service_button) {
    let button_top = $(service_button).offset().top
    $(window).on('scroll', function() {
        if (window.pageYOffset > button_top - 55) {
            service_button.classList.add("sticky-service-button");
        } else {
            service_button.classList.remove("sticky-service-button");
        }
    });
}
</script>
