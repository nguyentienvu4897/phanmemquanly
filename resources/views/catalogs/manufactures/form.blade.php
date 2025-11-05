<div ng-controller="Sale">
	<div class="row">
		<div class="col-md-9">
			<div class="card">
				<div class="card-header">
					<h4>Nhập thông tin</h4>
				</div>
				<div class="card-block">
					<div class="form-group">
						<label class="form-label">Tên Hãng</label>
						<span class="text-danger">(*)</span>
						<input class="form-control" type="text" ng-model="form.name">
						<span class="invalid-feedback d-block" role="alert">
							<strong><% errors.name[0] %></strong>
						</span>
					</div>
					<div class="form-group">
						<label class="form-label">Mã Hãng</label> <span class="text-danger">(*)</span>
						<input class="form-control uppercase" ng-model="form.code">
						<span class="invalid-feedback d-block" role="alert">
							<strong><% errors.code[0] %></strong>
						</span>
					</div>
				</div>
			</div>
			<div class="card">
				<div class="card-header">
					<h4>Chi phí tính giá hàng hóa</h4>
				</div>
				<div class="card-block">
					<table class="table table-bordered no-more-tables table-head-border">
						<thead>
							<tr>
								<th>STT</th>
								<th>Chi phí</th>
								<th>Giá trị <span class="text-danger">(*)</span></th>
								<th></th>
							</tr>
						</thead>
						<tbody>
							<tr ng-repeat="cost in form.costs">
								<td class="text-center"><% $index + 1 %></td>
								<td>
									<select class="form-control select2-dynamic" ng-model="cost.cost_id">
										<option value="">Chọn chi phí</option>
										<option ng-repeat="t in cost.all_costs" ng-value="t.id" ng-selected="cost.cost_id == t.id">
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
								<td class="text-center v-align-middle">
									<button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeCost($index)">
										<i class="fa fa-minus"></i>
									</button>
								</td>
							</tr>
							<tr ng-if="!form.costs.length">
								<td colspan="4">Không có chi phí</td>
							</tr>
							<tr>
								<td colspan="4" class="text-center">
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
			<div class="card" ng-if="form.id">
				<div class="card-header">
					<h4>Hệ số giá theo công ty</h4>
				</div>
				<div class="card-block">
					<div class="table-responsive">
						<table class="table table-hover table-condensed table-bordered table-head-border">
							<thead>
							<tr>
								<th>STT</th>
								<th>Công ty</th>
								<th>Hệ số</th>
								<th class="text-center v-align-middle">
									<button class="btn btn-link text-success p-0" type="button"
										ng-click="form.addCompanyCoefficient()">
										<i class="fa fa-plus"></i>
									</button>
								</th>
							</tr>
							</thead>
							<tbody>
								<tr ng-repeat="p in form.company_coefficients">
									<td class="text-center"><% $index + 1 %></td>
									<td>
										<select class="form-control select2-dynamic" ng-model="p.company_id">
											<option value="">Chọn công ty</option>
											<option ng-repeat="c in p.companies" value="<% c.id %>" ng-selected="c.id == p.company_id">
												<% c.name %>
											</option>
										</select>
										<span class="invalid-feedback d-block" role="alert">
											<strong><% errors['company_coefficients.' + $index + '.company_id'][0] %></strong>
										</span>
									</td>
									<td>
										<input class="form-control" ng-model="p.coefficient">
										<span class="invalid-feedback d-block" role="alert">
											<strong><% errors['company_coefficients.' + $index + '.coefficient'][0] %></strong>
										</span>
									</td>
									<td class="text-center v-align-middle">
										<button class="btn btn-link text-danger p-0" type="button"
											ng-click="form.removeCompanyCoefficient($index)">
											<i class="fa fa-minus"></i>
										</button>
									</td>
								</tr>
								<tr ng-if="!form.company_coefficients || !form.company_coefficients.length">
									<td colspan="4">
										Không dữ liệu
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<span class="invalid-feedback d-block" role="alert">
						<strong><% errors['company_coefficients'][0] %></strong>
					</span>
				</div>
			</div>

		</div>

		<div class="col-md-3">
			<div class="card">
				<div class="card-header">
					<h4>Cấu hình</h4>
				</div>
				<div class="card-block">
                    
					<div class="form-group">
						<label class="form-label">Vị trí</label>
						<input type="text" ng-model="form.position" class="form-control">
					</div>
					<div class="form-group">
						<label class="form-label">Trạng thái</label>
						<select class="select2 form-control" ng-model="form.status">
							<option value="1" ng-selected="form.status == 1">Đang hoạt động</option>
							<option value="0" ng-selected="form.status == 0">Đang khóa</option>
						</select>
					</div>

					<div class="border-checkbox-section">
						<div class="border-checkbox-group border-checkbox-group-primary">
							<input class="border-checkbox" type="checkbox" id="has_vat" ng-model="form.has_vat">
							<label class="border-checkbox-label m-0" for="has_vat">Hãng phải có VAT khi báo giá</label>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<hr>
	<div class="text-right">
		<button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit()">
			<i class="fa fa-save"></i> Lưu
		</button>
		<a href="{{ route('manufacIndex') }}" class="btn btn-danger btn-cons">Hủy</a>
	</div>
</div>
