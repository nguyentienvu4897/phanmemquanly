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
                                    <button class="btn btn-default" type="button" ng-click="chooseQuotationModal.open()"
                                            ng-disabled="form.id">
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
                            <input class="form-control" value="<% form.customer_name %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control" ng-value="form.price_type" disabled>
                                <option ng-repeat="p in price_types" ng-value="p.id"
                                        ng-selected="form.price_type == p.id">
                                    <% p.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control"
                                   value="<% form.invoice_export_address || form.customer_address %>" type="text"
                                   disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại</label>
                            <input class="form-control" value="<% form.quotation.customer_mobile %>" type="text"
                                   disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.customer_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Fax</label>
                            <input class="form-control" value="<% form.quotation.customer_fax %>" type="text" disabled>
                        </div>
                    </div>

                    <div class="col-md-4" ng-if="form.customer_type == 1 || !form.customer_type">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải </label>
                            <input class="form-control" ng-model="form.note" type="text">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>


                </div>
                <div class="row" ng-cloak>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">CMND/MST</label>
                            <input class="form-control" ng-model="form.identity_card_number" type="text">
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
                            <select class="form-control select2" ng-model="form.customer_deputy_id">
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
                            <input class="form-control" type="text" ng-value="form.deputy_role" disabled>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['deputy_role']">
                                <strong><% errors['deputy_role'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải </label>
                            <input class="form-control" ng-model="form.note" type="text">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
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
                                <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct" role="tab"
                                   aria-expanded="true">Hàng hóa</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab1KhuyenMai"
                                   ng-if="form.products && form.products.length" role="tab" aria-expanded="false"
                                   ng-class="{'text-danger': tabHasError('tab1KhuyenMai')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('tab1KhuyenMai')"
                                       title="Vui lòng kiểm tra lại mục này"></i> Khuyến mại
                                </a>
                            </li>
                            <li class="nav-item" ng-if="form.all_combos && form.all_combos.length">
                                <a class="nav-link" data-toggle="tab" href="#tong_hop_km" role="tab"
                                   aria-expanded="false">
                                    Tổng hợp hàng khuyến mại
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab"
                                   aria-expanded="true"
                                   ng-class="{'text-danger': tabHasError('dich_vu_sua_chua')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('dich_vu_sua_chua')"
                                       title="Vui lòng kiểm tra lại mục này"></i> Dịch vụ đi kèm <span
                                        class="text-danger">(*)</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="true"
                                   ng-class="{'text-danger': tabHasError('chi_phi')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi')"
                                       title="Vui lòng kiểm tra lại mục này"></i> Chi phí <span
                                        class="text-danger">(*)</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#template" ng-if="form.quotation"
                                   role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('template')"
                                       title="Vui lòng kiểm tra lại mục này"></i> Mẫu in <span
                                        class="text-danger">(*)</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0 active" id="tab1ListProduct">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th class="text-center v-align-middle" rowspan="2">STT</th>
                                        <th class="text-center v-align-middle" rowspan="2">Ảnh</th>
                                        <th class="text-center v-align-middle" rowspan="2">Tên
                                            hàng
                                        </th>
                                        <th class="text-center v-align-middle" rowspan="2">
                                            Model
                                        </th>
                                        <th class="text-center v-align-middle" rowspan="2" style="width: 150px;">Thông
                                            số kỹ thuật
                                        </th>
                                        <th class="text-center v-align-middle" rowspan="2">ĐVT</th>
                                        <th class="text-center v-align-middle" rowspan="2">Số
                                            lượng
                                        </th>
                                        <th class="text-center v-align-middle" rowspan="2">Đơn giá
                                        </th>
                                        <th class="text-center v-align-middle" rowspan="2">Thành
                                            tiền
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                    <tr ng-repeat="product in form.products"
                                        ng-class="{'odd-row': $index % 2 == 0, 'disabled': product.quantity == 0}">
                                        <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                        <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px"></td>
                                        <td>
                                            <% product.product_name %>
                                            <div ng-if="product.note"><i><% product.note %></i></div>
                                        </td>
                                        <td><% product.model_name %></td>
                                        <td ng-bind-html="trustAsHtml(product.getAttribute())"></td>
                                        <td><% product.unit_name %></td>
                                        <td class="text-center">
                                            <div><% product.quantity %>
                                                <b><% product.in_combo ? '(Báo giá ' + product._quantity + ')' : ''
                                                    %></b></div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.quantity'][0] %></strong>
                                                </span>
                                        </td>
                                        <td class="text-right no-wrap"><% product.price | number %></td>
                                        <td class="text-right"><% product.total_amount | number %></td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="no-item text-center" ng-if="form.products.length == 0">
                                    <img src="{{ asset('images/no-product.svg') }}">
                                    <p>Chưa có hàng hóa nào</p>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="tab1KhuyenMai">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th style="min-width: 200px">Chương trình</th>
                                            <th style="min-width: 250px">Hàng hóa</th>
                                            <th>Đơn vị tính</th>
                                            <th>SL</th>
                                            <th style="min-width: 600px">Được khuyến mãi</th>
                                            <th class="text-center v-align-middle">
                                            </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat-start="c in form.combo_campaigns">
                                            <td rowspan="<% c.rowspan %>" class="text-center v-align-middle">
                                                <% $index + 1 %>
                                            </td>
                                            <td rowspan="<% c.rowspan %>" class="v-align-middle">
                                                <a href="/admin/sale/combo_campaigns/<% c.id %>/show"
                                                   target="_blank"><% c.code %></a>
                                            </td>
                                            <td colspan="3" class="p-0"></td>
                                            <td rowspan="<% c.rowspan %>" class="v-align-middle">
                                                <div class="border mb-2 promo-group p-2"
                                                     ng-repeat="g in c.calculated_combo">
                                                    <b><% g.options.length > 1 ? 'Được tặng 1 trong ' + g.options.length : 'Được tặng'
                                                        %>:</b>
                                                    <div ng-repeat="o in g.options">
                                                        <div class="d-flex promo-group-item m-1 align-items-center">
                                                            <div class="radio radio-inline radio-inverse">
                                                                <label class="mt-2">
                                                                    <input type="radio" ng-model="g.selected_option"
                                                                           value="<% o.combo_option_id %>" class="mr-2">
                                                                </label>
                                                            </div>
                                                            <div class="border mb-2 p-2">
                                                                <div class="d-flex p-2" ng-repeat="p in o.products">
                                                                    <div class="promo-group-item-name ml-2">-
                                                                        <b><% p.code %></b> - <% p.product_name %>
                                                                    </div>
                                                                    <div class="ml-2"><% p.qty %></div>
                                                                    <div class="ml-2"><% p.unit_name %></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div ng-if="!c.calculated_combo || !c.calculated_combo.length">
                                                    Chưa đủ điều kiện nhận khuyến mại
                                                </div>
                                            </td>
                                            <td rowspan="<% c.rowspan %>" class="text-center v-align-middle">
                                                <button class="btn btn-link text-danger p-0" type="button"
                                                        ng-click="form.removeComboCampaign($index)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr ng-repeat="p in c.valid_products">
                                            <td><% p.product_name %></td>
                                            <td><% p.contract_product.unit_name %></td>
                                            <td>
                                                <input class="form-control short-quantity" ng-model="p.qty">
                                                <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['combo_campaigns.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                    </span>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="!form.combo_campaigns.length">
                                            <td colspan="7">Chưa chọn chương trình</td>
                                        </tr>
                                        <tr>
                                            <td colspan="7">
                                                <button class="btn btn-link text-success p-0" type="button"
                                                        ng-click="searchComboCampaign.open()">
                                                    <i class="fa fa-plus"></i> Thêm chương trình
                                                </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="tong_hop_km">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th style="min-width: 250px">Tên hàng hóa</th>
                                            <th>Mã hàng hóa</th>
                                            <th>Đơn vị tính</th>
                                            <th>SL</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="p in form.all_combos">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% p.product_name || p.product.name %></td>
                                            <td><% p.code || p.product.code %></td>
                                            <td><% p.unit_name %></td>
                                            <td class="text-center"><% p.qty | number %></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="dich_vu_sua_chua">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Dịch vụ đi kèm</th>
                                        <th>Báo giá</th>
                                        <th>Tổng</th>
                                        <th>Đơn hàng <span class="text-danger">(*)</span></th>
                                        <th>Giảm giá</th>
                                        <th>Giá trị sau giảm giá</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="cost in form.revenue_costs">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td>
                                            <div ng-repeat="c in cost.quotation_revenue_costs">
                                                <b><% c.parent.code %>:</b> <% c.value | number %>
                                                <p>Ghi chú: <% c.note ? c.note : '___' %></p>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <% cost.total_quotation_revenue_costs | my_number %>
                                        </td>
                                        <td>
                                            <input class="form-control" type="text" ng-model="cost.price">
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['revenue_costs.' + $index + '.price'][0] %></strong>
                                                </span>
                                        </td>
                                        <td>
                                            <div class="input-group mb-0">
                                                <input class="form-control" type="text" ng-model="cost.value_discount">
                                                <button class="input-group-addon discount_percent"
                                                        ng-click="openDiscountPercent(cost)"> %
                                                </button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['revenue_costs.' + $index + '.value_discount'][0] %></strong>
                                                </span>
                                        </td>
                                        <td class="text-right"><% cost.total_price | number %></td>
                                    </tr>
                                    <tr ng-if="!form.revenue_costs.length">
                                        <td colspan="7">Không có dịch vụ đi kèm</td>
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
                                        <th>Báo giá</th>
                                        <th>Tổng</th>
                                        <th>Đơn hàng <span class="text-danger">(*)</span></th>
                                        <th>Giảm giá</th>
                                        <th>Giá trị sau giảm giá</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="cost in form.costs">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td>
                                            <div ng-repeat="c in cost.quotation_costs">
                                                <b><% c.parent.code %>:</b> <% c.value | number %>
                                                <p>Ghi chú: <% c.note ? c.note : '___' %></p>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <% cost.total_quotation_costs | my_number %>
                                        </td>
                                        <td>
                                            <input class="form-control" type="text" ng-model="cost.price">
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['costs.' + $index + '.price'][0] %></strong>
                                                </span>
                                        </td>
                                        <td>
                                            <div class="input-group mb-0">
                                                <input class="form-control" type="text" ng-model="cost.value_discount">
                                                <button class="input-group-addon discount_percent"
                                                        ng-click="openDiscountPercent(cost)"> %
                                                </button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['costs.' + $index + '.value_discount'][0] %></strong>
                                                </span>
                                        </td>
                                        <td class="text-right"><% cost.total_price | number %></td>
                                    </tr>
                                    <tr ng-if="!form.costs.length">
                                        <td colspan="7">Không có chi phí</td>
                                    </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['costs'][0] %></strong>
                                </span>
                            </div>
                            <div class="tab-pane p-0" id="template">
                                <div class="form-group">
                                    <label class="form-label">Loại mẫu in
                                        <span class="text-danger">(*)</span>
                                    </label>
                                    <select class="form-control select2"
                                            ng-model="form.contract_template_id">
                                        <option ng-value="''" ng-selected="!form.contract_template_id">Chọn mẫu in
                                        </option>
                                        <option ng-repeat="contract_template in form.contract_templates"
                                                ng-value="contract_template.id"
                                                ng-selected="form.contract_template_id == type.id">
                                            <% contract_template.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['contract_type']">
                                        <strong><% errors['contract_type'][0] %></strong>
                                    </span>
                                </div>
                                <div class="form-group">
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
                <table class="table table-hover table-condensed table-bordered table-head-border">
                    <thead>
                    <tr>
                        <td></td>
                        <th>Thành tiền</th>
                        <th>Giảm giá</th>
                        <th>Thành tiền sau giảm giá</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="text-center align-middle">Hàng hóa</td>
                        <td class="text-right align-middle"><% (form.total_cost - form.discount) | number %></td>
                        <td class="text-right" style="width: 300px">
                            <input-group-percent percent="form.sale_invoice_percent"
                                                 value="form.cost_after_commission"
                                                 amount="form.sale_invoice"></input-group-percent>
                        </td>
                        <td class="text-right"><% form.cost_after_sale | number %></td>
                    </tr>
                    <tr>
                        <td class="text-center align-middle">Dịch vụ đi kèm</td>
                        <td class="text-right align-middle"><% form.sum_revenue_cost_before_discount | number:0 %></td>
                        <td class="text-right">
                            <% (form.sum_revenue_cost_before_discount - form.sum_revenue_cost_after_discount) | number:0%>
                        </td>
                        <td class="text-right"><% form.sum_revenue_cost_after_discount | number:0 %></td>
                    </tr>
                    <tr>
                        <td class="text-center align-middle">Chi phí khác</td>
                        <td class="text-right align-middle"><% form.sum_cost_before_discount | number:0 %></td>
                        <td class="text-right"><% (form.sum_cost_before_discount - form.sum_cost_after_discount) | number:0
                            %>
                        </td>
                        <td class="text-right"><% form.sum_cost_after_discount | number:0 %></td>
                    </tr>
                    <tr>
                        <td class="text-center align-middle">Vận chuyển</td>
                        <td class="text-right align-middle"><% form.delivery_cost | number:0  %></td>
                        <td class="text-right" style="width: 300px">
                            <input-group-percent percent="form.delivery_cost_discount_percent"
                                                 value="form.delivery_cost"
                                                 amount="form.delivery_cost_discount"></input-group-percent>
                        </td>
                        <td class="text-right"><% form.delivery_cost_after_discount | number:0 %></td>
{{--                        <td class="text-right">0</td>--}}
{{--                        <td class="text-right"><% form.delivery_cost | number%></td>--}}
                    </tr>
                    <tr class="text-bold">
                        <td class="text-center align-middle">Tổng cộng</td>
                        <td class="text-right align-middle"><% form.total_amount | number:0  %></td>
                        <td class="text-right"><% form.total_discount_amount | number:0  %></td>
                        <td class="text-right"><% form.cost_before_vat | number:0  %></td>
                    </tr>
                    <tr>
                        <td class="text-center align-middle"></td>
                        <td class="text-right align-middle">
                        </td>
                        <td class="text-center align-middle text-bold">Tổng trước thuế</td>
                        <td class="text-right align-middle text-bold"><% form.cost_before_vat | number:0 %></td>
                    </tr>
                    <tr>
                        <td class="text-center align-middle">Thưởng NVKD</td>
                        <td class="text-right align-middle">
                            <input-group-percent percent="form.commission_cost_percent"
                                                 value="form.cost_for_commission"
                                                 amount="form.commission_cost"></input-group-percent>
                        </td>
                        <td class="text-center align-middle text-bold">
                            VAT (<% form.vat_percent | number:0 %>%)
                        </td>
                        <td class="text-right text-bold">
                            <% form.vat_cost | number:0 %>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center align-middle"></td>
                        <td class="text-right align-middle"></td>
                        <td class="text-center text-bold align-middle">Tổng sau thuế</td>
                        <td class="text-right text-bold align-middle"><% form.payed_cost | number:0 %></td>
                    </tr>
                    </tbody>
                </table>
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
                            <input class="form-control" ng-model="form.account_number" type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-model="form.account_name" type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.bank_name" type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control select2"
                                    ng-class="{'is-invalid': errors && errors.bank_province_id}"
                                    ng-model="form.bank_province_id">
                                <option value="" ng-selected="!form.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in provinces track by $index"
                                        ng-selected="form.bank_province_id == province.id" ng-value="province.id">
                                    <% province.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.bank_branch" type="text">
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
                            <input class="form-control" ng-model="form.customer_contact_name" type="text">
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['customer_contact_name']">
                            <strong><% errors['customer_contact_name'][0] %></strong>
                        </span>
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ liên hệ</label>
                            <input class="form-control" ng-model="form.contact_address" type="text">
                        </div>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['contact_address']">
                            <strong><% errors['contact_address'][0] %></strong>
                        </span>
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại </label>
                            <input class="form-control" ng-model="form.customer_contact_phone" type="text">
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
                        <option ng-repeat="acc in accounts" value="<% acc.id %>"
                                ng-selected="form.company_account_id == acc.id">
                            <% acc.account_number %> - <% acc.currency.name %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %> - <% acc.account_name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['company_account_id']">
                        <strong><% errors['company_account_id'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Duyệt đơn hàng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Gửi duyệt</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người duyệt hợp đồng..."
                                       value="<% form.approver.name || form.approver.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchEmployeeModal()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['approver_id']">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group custom-group" ng-if="form.approver && form.approver.id">
                            <label class="form-label required-label">Chức vụ</label>
                            <select class="form-control select2-dynamic" ng-model="form.approver_role_id">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.approver.roles" ng-value="role.id"
                                        ng-selected="form.approver_role_id == role.id">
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
                <div class="form-group custom-group">
                    <textarea class="text-editor form-control" rows="10" ng-model="form.approve_comment" disabled>
                    </textarea>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
@include('partials.modals.searchEmployee')

<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3)" ng-disabled="loading.submit || loading.submited">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(2)" ng-disabled="loading.submit || loading.submited">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & gửi duyệt
    </button>
    <a href="zz" class="btn btn-danger btn-cons btn-prev">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

<div class="modal fade" modal="showModal" id="showModalDiscountPercent">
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
