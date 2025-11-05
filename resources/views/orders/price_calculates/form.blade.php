<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
					<div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Chọn yêu cầu tính giá</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchPriceCalculateRequest.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Yêu cầu tính giá..."
                                    value="<% form.price_calculate_request.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['price_calculate_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
					<div class="col-md-4">
						<label class="form-label">Đơn vị tiền tệ</label>
						<input type="text" class="form-control" value="<% form.currency %>" disabled>
					</div>
					<div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Tỉ giá</label>
							<span class="text-danger">(*)</span>
                            <input class="form-control" type="text" ng-model="form.exchange_rate" ng-disabled="!form.is_foreign">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['exchange_rate'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
				<ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                            Hàng hóa
                        </a>
                    </li>
					<li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab">
                            Chi phí
                        </a>
                    </li>
					<li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tinh_gia" role="tab">
                            Tính giá
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
						<div class="table-responsive">
							<table class="table table-hover table-condensed table-bordered table-head-border">
								<thead>
								<tr>
									<th>STT</th>
									<th>
										<div class="border-checkbox-section" title="Cần tính">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                                <label class="border-checkbox-label m-0" for="checkAll"></label>
                                            </div>
                                        </div>
									</th>
									<th>Tên hàng hóa</th>
									<th>Mã hàng</th>
									<th>Model</th>
									<th>Code đặt hàng</th>
									<th>ĐVT</th>
									<th>Giá NCC (<% form.currency %>)</th>
									<th>Đơn giá VNĐ</th>
									<th>HS code</th>
									<th>Thuế NK</th>
									<th>Tiền thuế NK</th>
								</tr>
								</thead>
								<tbody>
									<tr ng-repeat="product in form.products" ng-class="{'disabled': !product.chosen}">
										<td class="text-center"><% $index + 1 %></td>
										<td class="v-align-middle text-center">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="product<% $index %>" ng-model="product.chosen">
                                                    <label class="border-checkbox-label m-0" for="product<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
										<td><% product.product_name %></td>
										<td><% product.code %></td>
										<td><% product.product.model.name %></td>
										<td><% product.product.order_code.name %></td>
										<td><% product.unit_name %></td>
										<td class="text-right"><% product.supplier_price %></td>
										<td class="text-right"><% product.exchanged_price | number %></td>
										<td><% product.product.hs_code %></td>
										<td><% product.import_tax_percent %></td>
										<td><% product.import_tax | number %></td>
									</tr>
								</tbody>
							</table>
						</div>
						<span class="invalid-feedback d-block" role="alert">
							<strong><% errors['products'][0] %></strong>
						</span>
					</div>
					<div class="tab-pane p-0" id="chi_phi">
						<div class="table-responsive">
							<table class="table table-hover table-condensed table-bordered table-head-border">
								<thead>
								<tr>
									<th rowspan="2">STT</th>
									<th rowspan="2">Tên hàng hóa</th>
									<th rowspan="2">Mã hàng</th>
									<th colspan="3">Chi phí</th>
								</tr>
								<tr>
									<th>Tên chi phí</th>
									<th>Tỉ lệ</th>
									<th>Tiền chi phí</th>
								</tr>
								</thead>
								<tbody>
									<tr ng-repeat-start="product in form.has_cost_products" ng-class="{'disabled': !product.chosen}" ng-init="i = $index">
										<td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
										<td rowspan="<% product.rowspan %>"><% product.product_name %></td>
										<td rowspan="<% product.rowspan %>"><% product.code %></td>
										<td colspan="3" class="p-0 border-none"></td>
									</tr>
									<tr ng-repeat="c in product.costs" ng-init="ic = $index">
										<td><% c.cost_name || c.cost.name %></td>
										<td>
											<input class="form-control" type="text" ng-model="c.value">
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors['products.' + i + '.costs.' + ic + '.value'][0] %></strong>
											</span>
										</td>
										<td class="text-right"><% c.cost_value | number %></td>
									</tr>
									<tr ng-repeat-end></tr>
									<tr ng-if="!form.has_cost_products || !form.has_cost_products.length">
										<td colspan="6">
											Chưa có dữ liệu
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
					<div class="tab-pane p-0" id="tinh_gia">
						<div class="table-responsive">
							<table class="table table-hover table-condensed table-bordered table-head-border">
								<thead>
									<tr>
										<th rowspan="2">STT</th>
										<th rowspan="2">Tên hàng hóa</th>
										<th rowspan="2">Mã hàng</th>
										<th rowspan="2">ĐVT</th>
										<th rowspan="2">Đơn giá VNĐ</th>
										<th rowspan="2">Tổng chi phí</th>
										<th rowspan="2">Chi phí khác</th>
										<th rowspan="2">Giá nhập kho</th>
										<th colspan="6">Giá bán</th>
									</tr>
									<tr>
										<th>Loại</th>
										<th>Hệ số</th>
										<th>Giá công thức</th>
										<th>Giá mới</th>
										<th>Định mức đàm phán giá</th>
										<th style="min-width: 175px">Ngày hiệu lực</th>
									</tr>
								</thead>
								<tbody>
									<tr ng-repeat-start="product in form.chosen_products" ng-init="i = $index">
										<td rowspan="<% product.cost_rowspan %>" class="text-center"><% $index + 1 %></td>
										<td rowspan="<% product.cost_rowspan %>"><% product.product_name %></td>
										<td rowspan="<% product.cost_rowspan %>"><% product.code %></td>
										<td rowspan="<% product.cost_rowspan %>"><% product.unit_name %></td>
										<td rowspan="<% product.cost_rowspan %>"><% product.exchanged_price | number %></td>
										<td rowspan="<% product.cost_rowspan %>"><% product.sum_cost | number %></td>
										<td rowspan="<% product.cost_rowspan %>" class="cost-cell">
											<input type="text" class="form-control" ng-model="product.other_cost">
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors['products.' + i + '.other_cost'][0] %></strong>
											</span>
										</td>
										<td rowspan="<% product.cost_rowspan %>"><% product.cost_price | number %></td>
									</tr>
									<tr ng-repeat-start="p in product.prices" ng-init="ip = $index">
										<td rowspan="<% p.rowspan %>" style="min-width: 100px">
											<% getNamePrice(p.price_type_id) %>
											<div ng-if="!p.expected_prices || !p.expected_prices.length">
												<a href="javascript:void(0)" ng-click="p.addExpectedPrice()">
													<small>Thêm giá hiệu lực</small>
												</a>
											</div>
										</td>
										<td>
											<input type="number" step="0.1" class="form-control short-quantity" ng-model="p.coefficient">
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors['products.' + i + '.prices.' + ip + '.coefficient'][0] %></strong>
											</span>
										</td>
										<td><% p.recipe_price | number:0 %></td>
										<td style="min-width: 100px">
											<input type="text" class="form-control" ng-model="p.price">
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors['products.' + i + '.prices.' + ip + '.price'][0] %></strong>
											</span>
										</td>
										<td>
											<input type="number" step="1" class="form-control short-quantity" ng-model="p.sale_max_percent">
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors['products.' + i + '.prices.' + ip + '.sale_max_percent'][0] %></strong>
											</span>
										</td>
										<td><b class="text-success">Đang áp dụng</b></td>
									</tr>
									<tr ng-repeat="ep in p.expected_prices" ng-init="ie = $index">
										<td>
											<input type="number" step="0.1" class="form-control short-quantity" ng-model="ep.coefficient">
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors['products.' + i + '.prices.' + ip + '.expected_prices.' + ie + '.coefficient'][0] %></strong>
											</span>
										</td>
										<td><% ep.recipe_price | number %></td>
										<td style="min-width: 100px">
											<input type="text" class="form-control" ng-model="ep.price">
											<span class="invalid-feedback d-block" role="alert">
											<strong><% errors['products.' + i + '.prices.' + ip + '.expected_prices.' + ie + '.price'][0] %></strong>
											</span>
										</td>
										<td>
											<input type="number" step="1" class="form-control short-quantity" ng-model="ep.sale_max_percent">
											<span class="invalid-feedback d-block" role="alert">
											<strong><% errors['products.' + i + '.prices.' + ip + '.expected_prices.' + ie + '.sale_max_percent'][0] %></strong>
											</span>
										</td>
										<td>
											<div class="d-flex">
												<input class="form-control date" style="height:38px" ng-model="ep.effect_date" type="text">
												<button class="btn btn-link ml-auto text-danger" ng-click="p.removeExpectedPrice($index)">
													<i class="fa fa-times"></i>
												</button>
											</div>
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors['products.' + i + '.prices.' + ip + '.expected_prices.' + ie + '.effect_date'][0] %></strong>
											</span>
										</td>
									</tr>
									<tr ng-repeat-end></tr>
									<tr ng-repeat-end></tr>
									<tr ng-if="!form.chosen_products || !form.chosen_products.length">
										<td colspan="14">
											Chưa có dữ liệu
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(1)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Duyệt
    </button>
    <a href="{{ route('PriceCalculate.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
