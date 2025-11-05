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
                            <input class="form-control" ng-model="form.parent_contract.note" type="text">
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
                                <a class="nav-link active" data-toggle="tab" href="#goi_dich_vu"
                                   role="tab" aria-expanded="true">Gói dịch vụ</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#hang_hoa"
                                role="tab" aria-expanded="true">Hàng hóa</a>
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
                            <div class="tab-pane p-0 active" id="goi_dich_vu">
                                <div class="row">
                                    <div class="col-md-12 p-b-15 basic-table">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th class="text-center v-align-middle" style="width: 60px">STT</th>
                                                <th class="text-center v-align-middle" style="width: 350px; max-width: 350px">Tên thiết bị, dịch vụ</th>
                                                <th class="text-center v-align-middle">Cấp dịch vụ</th>
                                                <th class="text-center v-align-middle">Hàng hoá áp dụng</th>
                                                <th class="text-center v-align-middle">ĐVT</th>
                                                <th class="text-center v-align-middle">Số lượng</th>
                                                <th class="text-center v-align-middle">Đơn giá</th>
                                                <th class="text-center v-align-middle">Doanh số vượt trội</th>
                                                <th class="text-center v-align-middle">Giảm giá</th>
                                                <th class="text-center v-align-middle">Thành tiền</th>
                                                <th>
                                                    <button class="btn btn-link text-success p-0"
                                                            ng-click="searchService.open()" ng-disabled="!form.parent_contract">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat-start="i in form.items track by $index" class="odd-row">
                                                <td class="text-center"><b><% convertToRoman($index + 1)%></b></td>
                                                <td>
                                                    <b><% i.code %> - <% i.name %></b>
                                                    <button type="button" class="text-left btn-link btn-mini d-block product-note"
                                                            ng-click="i.showNote = !i.showNote" title="<% i.note %>"><i
                                                            class="fa fa-pencil"></i> <% i.note || "Thêm ghi chú" %>
                                                    </button>
                                                    <input class="form-control" type="text" ng-if="i.showNote"
                                                           ng-model="i.note" ng-blur="i.showNote = false">
                                                    <button type="button" class="btn btn-link btn-mini d-block" ng-click="setCurrentItem(i);searchProduct()">
                                                        <i class="fa fa-plus"></i> Thêm vật tư
                                                    </button>
                                                    <label class="d-block" ng-if="i.key_words.length">Gợi ý hàng hoá</label>
                                                    <button ng-repeat="key_word in i.key_words track by $index" type="button" class="btn btn-link btn-mini d-block" ng-click="setCurrentItem(i);searchProduct({name: key_word.text})">
                                                        <i class="fa fa-plus"></i> <% key_word.text %>
                                                    </button>
                                                </td>
                                                <td>
                                                    <select class="form-control select2-dynamic" ng-model="i.service_level_id" ng-change="i.onChangeLevel()">
                                                        <option value="" ng-selected="!i.service_level_id">Chọn cấp bảo dưỡng </option>
                                                        <option ng-repeat="s in i.service_levels" value="<% s.id %>" ng-selected="i.service_level_id == s.id"><% s.level.name %></option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['items.' + $index + '.service_level_id'][0] %></strong>
                                                </span>
                                                </td>
                                                <td>
                                                    <select class="form-control select2-dynamic" ng-model="i.product_id" ng-if="i.related_products && i.related_products.length">
                                                        <option value="" ng-selected="!i.product_id">Chọn hàng hóa liên quan</option>
                                                        <optgroup ng-repeat="g in i.related_products" label="<% g.name %>">
                                                            <option ng-repeat="p in g.products" value="<% p.id %>" ng-selected="i.product_id == p.id"><% p.code %> - <% p.name %></option>
                                                        </optgroup>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['items.' + $index + '.product_id'][0] %></strong>
                                                </span>
                                                </td>
                                                <td>Gói</td>
                                                <td class="text-center"><% i.qty %></td>
                                                <td class="text-right"><% i.price | number %></td>
                                                <td class="text-right"></td>
                                                <td class="text-right">
                                                    <input class="form-control text-right" type="text" ng-model="i.total_discount">
                                                </td>
                                                <td class="text-right"><% i.total_price | number %></td>
                                                <td class="text-center">
                                                    <button class="btn btn-link text-danger p-0" ng-click="i.removeItem()">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr ng-repeat="product in i.products">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td>
                                                    <% product.product_name %>
                                                    <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                </td>
                                                <td></td>
                                                <td></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-center"><% product.quantity %></td>
                                                <td class="text-right"><% product.price | number %></td>
                                                <td class="text-right">
                                                    <input class="form-control" type="text" ng-model="product.total_extra">
                                                </td>
                                                <td class="text-right">
                                                    <input class="form-control text-right"
                                                           type="text" ng-model="product.total_discount">
                                                </td>
                                                <td class="text-right"><% product.total_price | number %></td>
                                            </tr>
                                            <tr ng-repeat-end></tr>
                                            <tr ng-if="!form.items || !form.items.length">
                                                <td colspan="8">
                                                    Chưa có dữ liệu
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['items'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="hang_hoa">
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
                                        <th class="text-center v-align-middle">STT</th>
                                        <th class="text-center v-align-middle">Ảnh</th>
                                        <th class="text-center v-align-middle" style="width: 350px">Tên hàng</th>
                                        <th class="text-center v-align-middle">ĐVT</th>
                                        <th class="text-center v-align-middle">Số lượng</th>
                                        <th class="text-center v-align-middle">Đơn giá</th>
                                        <th class="text-center v-align-middle">Doanh số vượt trội</th>
                                        <th class="text-center v-align-middle">Giảm giá</th>
                                        <th class="text-center v-align-middle">Thành tiền</th>
                                        <th>
                                            <button class="btn btn-link text-success p-0"
                                                    ng-click="addProductService = false;searchProduct()" ng-disabled="!form.parent_contract">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="product in form.contract_products">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px"></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.unit_name %></td>
                                        <td class="text-center"><% product.quantity | number %></td>
                                        <td class="text-right"><% product.price | number %></td>
                                        <td class="text-right">
                                            <input class="form-control" type="text" ng-model="product.total_extra">
                                        </td>
                                        <td class="text-right">
                                            <input class="form-control text-right"
                                                   type="text" ng-model="product.total_discount">
                                        </td>
                                        <td class="text-right"><% product.total_price | number %></td>
                                        <td class="text-center">
                                            <button class="btn btn-link text-danger p-0" ng-click="form.removeContractProduct($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.products.length">
                                        <td colspan="7">Chưa có hàng hóa</td>
                                    </tr>
                                    </tbody>
                                </table>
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
                        <td class="text-center align-middle">Gói dịch vụ</td>
                        <td class="text-right align-middle"><% (form.work_price) | number:0 %></td>
                        <td class="text-right align-middle"></td>
                        <td class="text-right" style="width: 130px"><% ((form.service_item_discount) / form.work_price * 100) | my_number %>%</td>
                        <td class="text-right" style="width: 130px"><% form.service_item_discount | number %></td>
                        <td class="text-right align-middle"><% (form.work_price -  form.service_item_discount) | number %></td>
                    </tr>
                    <tr>
                        <td class="text-center">Hàng hóa</td>
                        <td class="text-right"><% form.product_price | number  %></td>
                        <td class="text-right"><% (form.products_extra) | number  %></td>
                        <td class="text-right" style="width: 130px"><% ((form.products_discount / (form.product_price + form.products_extra) * 100 )) | my_number %>%</td>
                        <td class="text-right" style="width: 130px"><% (form.products_discount) | number %></td>
                        <td class="text-right"><% form.products_after_discount | number  %></td>
                    </tr>
                    <tr>
                        <td class="text-center">Dịch vụ đi kèm</td>
                        <td class="text-right"><% form.revenue_cost_price | number  %></td>
                        <td class="text-right"><% (form.revenue_costs_extra) | number  %></td>
                        <td class="text-right" style="width: 130px"><% ((form.revenue_costs_discount / (form.revenue_cost_price + form.revenue_costs_extra) * 100 )) | my_number %>%</td>
                        <td class="text-right" style="width: 130px"><% (form.revenue_costs_discount) | number %></td>
                        <td class="text-right"><% form.revenue_costs_after_discount | number  %></td>
                    </tr>
                    <tr>
                        <td class="text-center">Chi phí khác</td>
                        <td class="text-right"><% form.cost_price | number  %></td>
                        <td class="text-right"><% (form.costs_extra) | number  %></td>
                        <td class="text-right"><% ((form.costs_discount / (form.cost_price + form.costs_extra) * 100 )) | my_number %>%</td>
                        <td class="text-right"><% (form.costs_discount)  | number%></td>
                        <td class="text-right"><% form.costs_after_discount | number  %></td>
                    </tr>
                    <tr>
                        <td class="text-center align-middle">Vận chuyển</td>
                        <td class="text-right align-middle"><input class="form-control text-right" ng-disabled="form.mode == 'show'"
                                                                   ng-model="form.delivery_cost" type="text"></td>
                        <td class="text-right align-middle">
                            <input class="form-control text-right" ng-disabled="form.mode == 'show'"
                                   ng-model="form.delivery_cost_extra" type="text">
                        </td>
                        <td class="text-right align-middle" colspan="2">
                            <input-group-percent percent="form.delivery_cost_discount_percent"
                                                 value="form.delivery_cost_after_extra" disabled="form.mode == 'show'"
                                                 amount="form.delivery_cost_discount"></input-group-percent>
                        </td>
                        <td class="text-right align-middle"><% form.delivery_cost_after_discount | number %></td>
                    </tr>
                    <tr class="text-bold">
                        <td class="text-center align-middle">Tổng cộng</td>
                        <td class="text-right align-middle"><% form.total_price | number:0 %></td>
                        <td class="text-right align-middle"><% form.total_extra_cost | number:0 %> (<% (form.total_extra_cost / form.total_price * 100) | number:2 %>%)</td>
                        <td class="text-right align-middle" colspan="2"><% form.total_sale_invoice | number %></td>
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
                                                 value="form.cost_after_commission" disabled="form.mode == 'show'"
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
