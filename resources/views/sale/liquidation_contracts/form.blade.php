<style>
    .quotation-area {
        border: 1px dashed green!important;
        border-radius: 4px;
    }
    .quotation-item {
        background-color: #2ecc71!important;
        color: white;
        border-radius: 4px;
    }
</style>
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
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Báo giá</label>
                            <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                <div ng-if="!form.quotations || !form.quotations.length">Chưa chọn báo giá</div>
                                <div ng-if="form.quotations" ng-repeat="quotation in form.quotations"
                                    class="m-1 quotation-item px-2 py-1">
                                    <a class="text-light" href="/admin/sale/liquidation_quotations/<% quotation.id %>/showData"><% quotation.code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeQuotation($index)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 quotation-item px-2 py-1">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm báo giá" ng-click="chooseQuotationModal.open()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['quotation_ids']">
                                <strong><% errors['quotation_ids'][0] %></strong>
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
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Số hợp đồng <span
                                    class="text-danger">(*)</span></label>
                            <input class="form-control" ng-model="form.code_input" type="text" ng-disabled="isEdit">
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && (errors['code'] || errors['code_input'])">
                                        <strong><% errors['code'][0] || errors['code_input'][0] %></strong>
                                    </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải </label>
                            <input class="form-control" ng-model="form.note" type="text">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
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
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chọn kho thanh lý</label>
                            <select class="form-control" ng-change="form.updateStock()"
                                    ng-model="form.warehouse_liquidation_id">
                                <option value="">Chọn kho thanh lý</option>
                                <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="form.warehouse_liquidation_id == w.id">
                                    <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['warehouse_liquidation_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12 p-b-15">
                        <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct"
                                role="tab" aria-expanded="true">Hàng hóa</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab1GuiGia" role="tab"
                                aria-expanded="false">Chi phí
                                    khách hàng</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="true"
                                   ng-class="{'text-danger': tabHasError('dich_vu_sua_chua')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('dich_vu_sua_chua')" title="Vui lòng kiểm tra lại mục này"></i> Dịch vụ đi kèm <span class="text-danger">(*)</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="true"
                                   ng-class="{'text-danger': tabHasError('chi_phi')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí <span class="text-danger">(*)</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab1ThanhToan"
                                    role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tab1ThanhToan')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('tab1ThanhToan')" title="Vui lòng kiểm tra lại mục này"></i> Điều khoản thanh toán <span class="text-danger">(*)</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#template" ng-if="form.quotations && form.quotations.length"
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
                                        <th class="text-center v-align-middle">STT</th>
                                        <th class="text-center v-align-middle">Tên hàng </th>
                                        <th class="text-center v-align-middle">Mã hàng </th>
                                        <th class="text-center v-align-middle">Model</th>
                                        <th class="text-center v-align-middle"
                                            style="width: 150px;">Thông số kỹ thuật
                                        </th>
                                        <th class="text-center v-align-middle">ĐVT</th>
                                        <th class="text-center v-align-middle">Tồn dự kiến</th>
                                        <th class="text-center v-align-middle">Số lượng</th>
                                        <th class="text-center v-align-middle">Đơn giá</th>
                                        <th class="text-center v-align-middle">Giá thúc đẩy</th>
                                        <th class="text-center v-align-middle">Thành tiền</th>
                                    </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                    <tr ng-repeat="product in form.products"
                                        ng-class="{'disabled': product.quantity == 0, 'invalid': form.warehouse_liquidation_id && product.in_stock < product.quantity}">
                                        <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                        <td>
                                            <% product.product_name %>
                                            <div ng-if="product.note"><i><% product.note %></i></div>
                                        </td>
                                        <td><% product.code %></td>
                                        <td><% product.model_name %></td>
                                        <td ng-bind-html="trustAsHtml(product.getAttribute())"></td>
                                        <td><% product.unit_name %></td>
                                        <td class="text-center"><% product.in_stock %></td>
                                        <td class="text-center">
                                            <div><% product.quantity %> <b><% product.in_combo ? '(Báo giá ' + product._quantity + ')' : '' %></b></div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $index + '.quantity'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right no-wrap">
                                            <div><% product.price_before_liquidation | number:0 %></div>
                                        </td>
                                        <td class="text-right">
                                            <% product.price | number:0 %>
                                        </td>

                                        <td class="text-right">
                                            <% product.total_amount | number:0 %>
                                            <i class="fa fa-times text-danger cursor-pointer" ng-click="removeProduct($index)"></i>
                                        </td>
                                        <td class="product-fancy text-center" ng-bind-html="trustAsHtml(product.fancy_gallery)">
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="no-item text-center" ng-if="form.products.length == 0">
                                    <img src="{{ asset('images/no-product.svg') }}">
                                    <p>Chưa có hàng hóa nào</p>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="tab1GuiGia">
                                <div class="row p-b-10">
                                    <div class="col-md-4 p-t-5">
                                        <input class="form-control text-right" ng-model="form.input_extra_cost"
                                            placeholder="Số tiền phân bổ" type="text">
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-radio mt-2">
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="form.extra_cost_type" value="1">
                                                    <i class="helper"></i>Số lượng
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="form.extra_cost_type" value="2">
                                                    <i class="helper"></i>Giá trị
                                                </label>
                                            </div>
                                            <button type="button" class="btn btn-white btn-sm btn-small"
                                                ng-click="form.allocationExtraCost()">
                                                <i class="fa fa-list"></i> Phân bổ
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Ảnh</th>
                                            <th style="width: 350px">Tên hàng</th>
                                            <th>ĐVT</th>
                                            <th>Số lượng</th>
                                            <th>Doanh số vượt trội</th>
											<th>Đơn giá sau Doanh số vượt trội</th>
                                            <th>Thành tiền sau Doanh số vượt trội</th>
                                        </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                        <tr ng-repeat="product in form.products">
                                            <td><% $index + 1 %></td>
                                            <td><img ng-src="<% product.avatar %>" alt=""
                                                    style="max-width: 50px">
                                            </td>

                                            <td><% product.product_name %></td>
                                            <td><% product.unit_name %></td>
                                            <td>
                                                <% product.quantity %>
                                            </td>
                                            <td>
                                                <input class="form-control text-right"
                                                    type="text" ng-model="product.extra_cost">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="hasErr && errors['quotation_products.' + $index + '.extra_cost']">
                                                    <strong><% errors['products.' + $index + '.extra_cost'][0] %></strong>
                                                </span>
                                            </td>
											<td class="text-right"><% product.price_after_extra | number:0 %></td>
                                            <td class="text-right"><% product.amount_after_extra | my_number %></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="no-item text-center">
                                    <div ng-if="!form.products || !form.products">
                                        <img src="{{ asset('images/no-product.svg') }}">
                                        <p>Chưa có hàng hóa nào</p>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="dich_vu_sua_chua">
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <input class="form-control text-right" ng-model="form.input_revenue_extra_value"
                                               placeholder="Số tiền phân bổ" type="text">
                                    </div>
                                    <div class="col-md-3 my-1">
                                        <div class="form-radio">
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="form.extra_revenue_value_type" value="1">
                                                    <i class="helper"></i>Số lượng
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="form.extra_revenue_value_type" value="2">
                                                    <i class="helper"></i>Giá trị
                                                </label>
                                            </div>
                                            <button type="button" class="btn btn-white"
                                                    ng-click="form.allocationExtraRevenueValue()">
                                                <i class="fa fa-list"></i> Phân bổ
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Chi phí</th>
                                            <th>Báo giá</th>
                                            <th>Tổng</th>
                                            <th>Hợp đồng <span class="text-danger">(*)</span></th>
                                            <th>Doanh số vượt trội</th>
                                            <th>Giá trị sau Doanh số vượt trội</th>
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
                                                <input class="form-control only-number" type="text" ng-model="cost.price">
                                                <span class="invalid-feedback d-block" role="alert">
														<strong><% errors['revenue_costs.' + $index + '.price'][0] %></strong>
													</span>
                                            </td>
                                            <td>
                                                <input class="form-control only-number" type="text" ng-model="cost.value_extra">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['revenue_costs.' + $index + '.value_extra'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right"><% cost.value_after_extra | number %></td>
                                            <td>
                                                <div class="input-group mb-0">
                                                    <input class="form-control only-number" type="text" ng-model="cost.value_discount">
                                                    <button class="input-group-addon discount_percent" ng-click="openDiscountPercent(cost)"> %</button>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert">
														<strong><% errors['revenue_costs.' + $index + '.value_discount'][0] %></strong>
													</span>
                                            </td>
                                            <td class="text-right"><% cost.total_price | number %></td>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="9">Không có chi phí</td>
                                        </tr>
                                        </tbody>
                                    </table>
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
													<input type="radio" ng-model="form.extra_value_type" value="1">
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
								<div class="table-responsive">
									<table class="table table-bordered no-more-tables table-head-border">
										<thead>
											<tr>
												<th>STT</th>
												<th>Chi phí</th>
												<th>Báo giá</th>
												<th>Tổng</th>
                                                <th>Hợp đồng <span class="text-danger">(*)</span></th>
                                                <th>Doanh số vượt trội</th>
                                                <th>Giá trị sau Doanh số vượt trội</th>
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
                                                    <input class="form-control only-number" type="text" ng-model="cost.price">
                                                    <span class="invalid-feedback d-block" role="alert">
														<strong><% errors['costs.' + $index + '.price'][0] %></strong>
													</span>
                                                </td>
                                                <td>
                                                    <input class="form-control only-number" type="text" ng-model="cost.value_extra">
                                                    <span class="invalid-feedback d-block" role="alert">
														<strong><% errors['costs.' + $index + '.value_extra'][0] %></strong>
													</span>
                                                </td>
                                                <td class="text-right"><% cost.value_after_extra | number %></td>
                                                <td>
                                                    <div class="input-group mb-0">
                                                        <input class="form-control" type="text" ng-model="cost.value_discount">
                                                        <button class="input-group-addon discount_percent" ng-click="openDiscountPercent(cost)"> %</button>
                                                    </div>
                                                    <span class="invalid-feedback d-block" role="alert">
														<strong><% errors['costs.' + $index + '.value_discount'][0] %></strong>
													</span>
                                                </td>
                                                <td class="text-right"><% cost.total_price | number %></td>
											</tr>
											<tr ng-if="!form.costs.length">
												<td colspan="9">Không có chi phí</td>
											</tr>
										</tbody>
									</table>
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
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat-start="item in form.payments">
                                        <td class="v-align-middle text-center" rowspan="2"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <input class="form-control is-number"
                                                ng-model="item.percent" type="text" ng-blur="form.checkPayment()">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['contract_process_payments.' + $index + '.percent']">
                                                <strong><% errors['contract_process_payments.' + $index + '.percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control is-number"
                                                ng-model="item.amount" type="text" ng-blur="form.checkPayment()">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['contract_process_payments.' + $index + '.amount']">
                                                <strong><% errors['contract_process_payments.' + $index + '.amount'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end>
                                        <td colspan="2">
                                            <input type="text" class="form-control" ng-model="item.addition_content" placeholder="Nội dung bổ sung...">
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
                                    <select class="form-control select2"
                                            ng-model="form.contract_type">
                                        <option value="" ng-selected="!form.contract_type">Loại hợp đồng</option>
                                        <option ng-repeat="type in form.contract_types"
                                                ng-value="type.id"
                                                ng-selected="form.contract_type == type.id">
                                            <% type.name %>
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
                @include('sale.liquidation_contracts.payment_info');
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
    <a href="{{ route('contractIndex') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

<div class="modal fade" modal="showModal"  id="showModalDiscountPercent">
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
