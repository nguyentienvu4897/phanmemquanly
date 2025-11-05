<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Hợp đồng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                    ng-model="form.parent_contract.code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['parent_contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
					<div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Số phụ lục</label>
							<span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.code" type="text" ng-disabled="form.id">
							<span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.parent_contract.customer_name %>" type="text" disabled>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">CMND/MST</label>
                            <input class="form-control" ng-model="form.parent_contract.identity_card_number" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Ngày cấp</label>
                            <input class="form-control" type="text" disabled
                                    value="<% form.parent_contract.identity_card_date ? (form.parent_contract.identity_card_date | toDate | date:'dd/MM/yyyy') : '' %>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Nơi cấp</label>
                            <select class="form-control" ng-model="form.parent_contract.identity_card_place" disabled>
                                <option value="" ng-selected="!form.parent_contract.identity_card_place">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in form.provinces" ng-value="province.id"
                                        ng-selected="form.parent_contract.identity_card_place == province.id">
                                    <% province.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.parent_contract.customer_type == 2">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Người đại diện</label>
                            <input class="form-control" type="text" ng-value="form.parent_contract.deputy_name" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Chức vụ</label>
                            <input class="form-control" type="text" ng-value="form.parent_contract.deputy_role" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Diễn giải </label>
                            <input class="form-control" ng-model="form.note" type="text">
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
                <div class="row">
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
                                <a class="nav-link" data-toggle="tab" href="#tab1KhuyenMai" ng-if="form.products && form.products.length"
                                role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tab1KhuyenMai')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('tab1KhuyenMai')" title="Vui lòng kiểm tra lại mục này"></i> Khuyến mại
                                </a>
                            </li>
                            <li class="nav-item" ng-if="form.all_combos && form.all_combos.length">
                                <a class="nav-link" data-toggle="tab" href="#tong_hop_km" role="tab" aria-expanded="false">
                                    Tổng hợp hàng khuyến mại
                                </a>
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
                                            <th>STT</th>
                                            <th>Ảnh</th>
                                            <th>Tên hàng</th>
                                            <th>Mã hàng</th>
											<th>Model</th>
                                        	<th style="width: 150px;">Thông số kỹ thuật</th>
                                            <th>ĐVT</th>
                                            <th>Số lượng</th>
                                            <th>Đơn giá</th>
                                            <th>Thành tiền</th>
                                            <th>
                                                <button class="btn btn-link text-success p-0"
                                                    ng-click="searchProduct({is_liquidation_product: [4].indexOf(form.parent_contract.type) !== -1})" ng-disabled="!form.parent_contract">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                        <tr ng-repeat="product in form.products">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px"></td>
                                            <td>
                                                <% product.product_name %>
                                                <button type="button" class="btn btn-link btn-mini d-block product-note"
                                                    ng-click="product.showNote = !product.showNote" title="<% product.note %>"><i
                                                        class="fa fa-pencil"></i> <% product.note || "Thêm ghi chú" %>
                                                </button>
                                                <input class="form-control" type="text" ng-if="product.showNote"
                                                    ng-model="product.note" ng-blur="product.showNote = false">
                                            </td>
                                            <td><% product.code %></td>
											<td><% product.model_name %></td>
                                        	<td ng-bind-html="trustAsHtml(product.getAttribute())"></td>
                                            <td>
												<select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                                    <option value="">Chọn đơn vị</option>
                                                    <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                        <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <input class="form-control is-number text-right"
                                                    type="text" ng-model="product.quantity">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.quantity'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right no-wrap"><% product.price | number %></td>
                                            <td class="text-right"><% product.total_amount | number %></td>
                                            <td class="text-center">
                                                <button class="btn btn-link text-danger p-0" ng-click="form.removeProduct($index)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="no-item text-center" ng-if="form.products.length == 0">
                                    <img src="{{ asset('images/no-product.svg') }}">
                                    <p>Chưa có hàng hóa nào</p>
                                </div>
								<span class="invalid-feedback d-block" role="alert">
									<strong><% errors['products'][0] %></strong>
								</span>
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
                                                <td rowspan="<% c.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                                <td rowspan="<% c.rowspan %>" class="v-align-middle">
                                                    <a href="/admin/sale/combo_campaigns/<% c.id %>/show" target="_blank"><% c.code %></a>
                                                </td>
                                                <td colspan="3" class="p-0"></td>
                                                <td rowspan="<% c.rowspan %>" class="v-align-middle">
                                                    <div class="border mb-2 promo-group p-2" ng-repeat="g in c.calculated_combo">
                                                        <b><% g.options.length > 1 ? 'Được tặng 1 trong ' + g.options.length : 'Được tặng' %>:</b>
                                                        <div ng-repeat="o in g.options">
                                                            <div class="d-flex promo-group-item m-1 align-items-center">
                                                                <div class="radio radio-inline radio-inverse">
                                                                    <label class="mt-2">
                                                                        <input type="radio" ng-model="g.selected_option" value="<% o.combo_option_id %>" class="mr-2">
                                                                    </label>
                                                                </div>
                                                                <div class="border mb-2 p-2">
                                                                    <div class="d-flex p-2" ng-repeat="p in o.products">
                                                                        <div class="promo-group-item-name ml-2">- <b><% p.code %></b> - <% p.product_name %></div>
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
											<th>Đơn giá</th>
                                            <th>Thành tiền</th>
                                            <th>Doanh số vượt trội</th>
                                            <th>Thành tiền sau điều chỉnh</th>
                                        </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                        <tr ng-repeat="product in form.products">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td>
												<img ng-src="<% product.avatar %>" alt="" style="max-width: 50px">
                                            </td>
                                            <td><% product.product_name %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-center"><% product.quantity %></td>
											<td class="text-right"><% product.price | number %></td>
                                            <td class="text-right"><% product.total_amount | number %></td>
                                            <td>
                                                <input class="form-control text-right" type="text" ng-model="product.extra_cost">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.extra_cost'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right"><% product.amount_after_extra | number %></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="no-item text-center">
                                    <div ng-if="!form.products">
                                        <img src="{{ asset('images/no-product.svg') }}">
                                        <p>Chưa có hàng hóa nào</p>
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
                                        <th>Doanh số vượt trội</th>
                                        <th>Giá trị sau điều chỉnh</th>
                                        <th>Giảm giá</th>
                                        <th>Giá trị sau giảm giá</th>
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
                                        <td colspan="8">Không có dịch vụ đi kèm</td>
                                    </tr>
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <button class="btn btn-link p-0" ng-click="form.addRevenueCost()">
                                                <i class="fa fa-plus"></i> Thêm dịch vụ đi kèm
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
                                        <th>Doanh số vượt trội</th>
                                        <th>Giá trị sau điều chỉnh</th>
                                        <th>Giảm giá</th>
                                        <th>Giá trị sau giảm giá</th>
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
                                                <input class="form-control only-number" type="text" ng-model="cost.value_discount">
                                                <button class="input-group-addon discount_percent" ng-click="openDiscountPercent(cost)"> %</button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
														<strong><% errors['costs.' + $index + '.value_discount'][0] %></strong>
													</span>
                                        </td>
                                        <td class="text-right"><% cost.total_price | number %></td>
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
							<div class="tab-pane p-0" id="template">
                                <div class="form-group">
                                    <label class="form-label">Mẫu in</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control select2" ng-model="form.contract_type">
                                        <option value="">Chọn mẫu in</option>
                                        <option ng-repeat="t in form.templates" ng-value="t.id" ng-selected="t.id == form.contract_type">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['contract_type'][0] %></strong>
                                    </span>
                                </div>
                                <div class="form-group" ng-if="form.contract_type">
                                    <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
                                    <span class="invalid-feedback d-block" role="alert">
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
                        <th style="width: 250px">Thành tiền</th>
                        <th style="width: 150px">Doanh số vượt trội</th>
                        <th colspan="2">Giảm giá</th>
                        <th style="width: 300px">Thành tiền sau giảm giá</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="text-center align-middle">Hàng hóa</td>
                        <td class="text-right align-middle"><% form.total_cost | number %></td>
                        <td class="text-right align-middle"><% form.product_extra | number %></td>
                        <td class="text-right align-middle" colspan="2">
                            <input-group-percent percent="form.sale_invoice_percent"
                                                 value="form.cost_after_commission"
                                                 disabled="form.mode == 'show'"
                                                 amount="form.sale_invoice"></input-group-percent>
                        </td>
                        <td class="text-right align-middle"><% form.cost_after_sale | number %></td>
                    </tr>
                    <tr>
                        <td class="text-center">Dịch vụ đi kèm</td>
                        <td class="text-right"><% form.sum_revenue_cost | number  %></td>
                        <td class="text-right"><% form.revenue_cost_extra | number  %></td>
                        <td class="text-right" style="width: 130px"><% ((form.sum_revenue_cost_after_extra - form.sum_revenue_cost_after_discount) / form.sum_revenue_cost_after_extra * 100) | my_number %>%</td>
                        <td class="text-right" style="width: 130px"><% (form.sum_revenue_cost_after_extra - form.sum_revenue_cost_after_discount) | number %></td>
                        <td class="text-right"><% form.sum_revenue_cost_after_discount | number  %></td>
                    </tr>
                    <tr>
                        <td class="text-center">Chi phí khác</td>
                        <td class="text-right"><% form.sum_cost | number  %></td>
                        <td class="text-right"><% form.cost_extra | number  %></td>
                        <td class="text-right"><% ((form.sum_cost_after_extra - form.sum_cost_after_discount) / form.sum_cost_after_extra * 100)  | my_number %>%</td>
                        <td class="text-right"><% (form.sum_cost_after_extra - form.sum_cost_after_discount)  | number%></td>
                        <td class="text-right"><% form.sum_cost_after_discount | number  %></td>
                    </tr>
                    <tr>
                        <td class="text-center align-middle">Vận chuyển</td>
                        <td class="text-right align-middle">
                            <input class="form-control text-right" ng-disabled="form.mode == 'show'"
                                   ng-model="form.delivery_cost" type="text">
                        </td>
                        <td class="text-right align-middle"></td>
                        <td class="text-right align-middle" colspan="2"></td>
                        <td class="text-right align-middle"><% form.delivery_cost %></td>
                    </tr>
                    <tr class="text-bold">
                        <td class="text-center align-middle">Tổng cộng</td>
                        <td class="text-right align-middle"><% form.total_amount | number %></td>
                        <td class="text-right align-middle"><% form.total_extra_cost | number %> (<% (form.total_extra_cost / form.total_amount * 100) | number:2 %>%)</td>
                        <td class="text-right align-middle" colspan="2"><% form.total_discount_amount | number %></td>
                        <td class="text-right align-middle"><% form.cost_before_vat | number %></td>
                    </tr>
                    <tr>
                        <td colspan="3"></td>
                        <td colspan="2" class="text-center text-bold">Giá trị trước điều chỉnh</td>
                        <td class="text-right text-bold align-middle"><% form.contract_value_before_annex | number %></td>
                    </tr>
                    <tr class="text-bold">
                        <td colspan="3"></td>
                        <td class="text-center align-middle" colspan="2">Tổng trước thuế</td>
                        <td class="text-right align-middle"><% form.cost_before_vat | number %></td>
                    </tr>
                    <tr>
                        <td class="text-center align-middle">Thuế Doanh số vượt trội</td>
                        <td class="text-right align-middle">
                            <input-group-percent percent="form.vat_extra_cost_percent"
                                                 value="form.total_extra_cost" disabled="form.mode == 'show'"
                                                 amount="form.vat_extra_cost"></input-group-percent>
                        </td>
                        <td></td>
                        <td class="text-center align-middle text-bold" colspan="2">VAT (<% form.vat_percent | my_number %>%)</td>
                        <td class="text-right text-bold">
                            <% form.vat_cost | my_number %>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center align-middle">Thưởng NVKD</td>
                        <td class="text-right align-middle">
                            <input-group-percent percent="form.commission_cost_percent"
                                                 value="form.cost_for_commission" disabled="form.mode == 'show'"
                                                 amount="form.commission_cost"></input-group-percent>
                        </td>
                        <td></td>
                        <td class="text-center text-bold align-middle" colspan="2">Tổng sau thuế</td>
                        <td class="text-right text-bold align-middle"><% form.payed_cost | number %></td>
                    </tr>
                    <tr>
                        <td colspan="3"></td>
                        <td colspan="2" class="text-center text-bold">Giá trị sau điều chỉnh</td>
                        <td class="text-right text-bold align-middle"><% form.contract_value_after_annex | number %></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
		<div class="card" ng-if="form.approve_comment">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.approve_comment" disabled>
                    </textarea>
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
                        <div class="form-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-model="form.parent_contract.account_number" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-model="form.parent_contract.account_name" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.parent_contract.bank_name" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control" ng-model="form.parent_contract.bank_province_id" disabled>
                                <option value="" ng-selected="!form.parent_contract.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in form.provinces track by $index"
                                        ng-selected="form.parent_contract.bank_province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.parent_contract.bank_branch" type="text" disabled>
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
                        <div class="form-group">
                            <label class="form-label">Tên liên hệ</label>
                            <input class="form-control" ng-model="form.parent_contract.customer_contact_name" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Địa chỉ liên hệ</label>
                            <input class="form-control" ng-model="form.parent_contract.contact_address" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Điện thoại </label>
                            <input class="form-control" ng-model="form.parent_contract.customer_contact_phone" type="text" disabled>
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
                <div class="row" ng-cloak>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-value="form.parent_contract.company_account_number" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-value="form.parent_contract.company_account_name" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-value="form.parent_contract.company_bank_name" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-value="form.parent_contract.company_bank_branch" type="text" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Duyệt</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Gửi duyệt</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control"
                                    placeholder="Người duyệt hợp đồng..."
                                    value="<% form.approver.name || form.approver.info.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="searchEmployee.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group" ng-if="form.approver && form.approver.id">
                            <label class="form-label">Chức vụ</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.approver_role_id">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.approver.roles" ng-value="role.id" ng-selected="form.approver_role_id == role.id">
                                    <% role.display_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['approver_role_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>

<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)"
            ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)"
            ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & gửi duyệt
    </button>
    <a href="{{ route('ContractAdditionAnnex.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
@include('partials.modals.searchProduct')

<div class="modal fade" modal="showModal"  id="showModalDiscountPercent">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Nhập % giá trị</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <input class="form-control only-number" type="text" ng-model="modalDiscountPercent.value_discount_percent">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" ng-click="confirmDiscountPercent()">Chấp nhận</button>
            </div>
        </div>
    </div>
</div>
