<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
					<div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn yêu cầu hỏi giá</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchPriceAskingRequest.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Yêu cầu hỏi giá..."
                                    value="<% form.price_asking_request.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['price_asking_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
					<div class="col-md-6">
						<label class="form-label">Đơn vị tiền tệ</label>
						<span class="text-danger">(*)</span>
						<select class="form-control select2" ng-model="form.currency">
							<option value="">Chọn đơn vị tiền</option>
							<option ng-repeat="c in form.currencies" value="<% c %>" ng-selected="form.currency == c">
								<% c %>
							</option>
						</select>
						<span class="invalid-feedback d-block" role="alert">
							<strong><% errors['currency'][0] %></strong>
						</span>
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
                        <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="true">
                            Chi phí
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
									<th>Thương hiệu</th>
									<th>HS code</th>
									<th>Thuế NK</th>
									<th>ĐVT</th>
									<th>SL</th>
									<th>Giá NCC</th>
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
										<td><% product.product.brand.name %></td>
										<td><% product.product.hs_code %></td>
										<td class="text-center"><% product.product.import_tax || 0 %></td>
										<td><% product.unit_name %></td>
										<td class="text-center">1</td>
										<td>
											<input class="form-control" type="text" ng-model="product.supplier_price">
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors['products.' + $index + '.supplier_price'][0] %></strong>
											</span>
										</td>
									</tr>
									<tr ng-if="!form.products || !form.products.length">
										<td colspan="9">
											Chưa có hàng hóa
										</td>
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
									<th colspan="2">Chi phí</th>
								</tr>
								<tr>
									<th>Tên chi phí</th>
									<th>Tỉ lệ</th>
								</tr>
								</thead>
								<tbody>
									<tr ng-repeat-start="product in form.has_cost_products" ng-class="{'disabled': !product.chosen}">
										<td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
										<td rowspan="<% product.rowspan %>"><% product.product_name %></td>
										<td rowspan="<% product.rowspan %>"><% product.code %></td>
										<td colspan="2" class="p-0 border-none"></td>
									</tr>
									<tr ng-repeat="c in product.costs">
										<td><% c.cost_name || c.cost.name %></td>
										<td>
											<input class="form-control" type="text" ng-model="c.value">
										</td>
									</tr>
									<tr ng-repeat-end></tr>
									<tr ng-if="!form.has_cost_products || !form.has_cost_products.length">
										<td colspan="5">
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
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi
    </button>
    <a href="{{ route('PriceCalculateRequest.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
