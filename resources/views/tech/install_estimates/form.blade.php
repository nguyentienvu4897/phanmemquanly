<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
					<div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chọn hợp đồng</label>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                    value="<% form.contract.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
					<div class="col-md-4">
                        <div class="form-group custom-group">
							<label class="form-label">Mã khách hàng</label>
                            <input class="form-control" ng-model="form.customer.code" disabled>
                        </div>
                    </div>
					<div class="col-md-4">
                        <div class="form-group custom-group">
							<label class="form-label">Khách hàng</label>
                            <input class="form-control" ng-model="form.customer.fullname" disabled>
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
				<ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
					<li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#lap_dat" role="tab">
							Dự toán chi phí lắp đặt
                        </a>
                    </li>
					<li class="nav-item" ng-if="form.ground_design_time_amount">
                        <a class="nav-link" data-toggle="tab" href="#ground_design" role="tab">
							Dự toán chi phí khảo sát thiết kế
                        </a>
                    </li>
					<li class="nav-item" ng-if="form.construction_supervision_time_amount">
                        <a class="nav-link" data-toggle="tab" href="#construction_supervision" role="tab">
							Dự toán chi phí giảm sát thi công
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
					<div class="tab-pane p-0 active" id="lap_dat">
						<ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
							<li class="nav-item">
								<a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab">
									Hàng hóa
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" data-toggle="tab" href="#luu_tru"
									role="tab" aria-expanded="false">
									Dự toán lưu trú, sinh hoạt
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" data-toggle="tab" href="#other_costs"
									role="tab" aria-expanded="false">
									Chi phí khác
								</a>
							</li>
						</ul>
						<div class="tab-content tab-custom">
							<div class="tab-pane p-0 active" id="hang_hoa">
								<div class="table-responsive">
									<table class="table table-bordered no-more-tables table-head-border">
										<thead>
											<tr>
												<th>STT</th>
												<th style="min-width: 250px">Tên hàng hóa</th>
												<th>Model</th>
												<th>Mã hàng hóa</th>
												<th>Đơn vị tính</th>
												<th>Số lượng</th>
												<th>Công định mức</th>
												<th>Tổng công định mức</th>
												<th>Đơn giá công</th>
												<th>Thành tiền</th>
											</tr>
										</thead>
										<tbody>
											<tr ng-repeat="product in form.products">
												<td class="v-align-middle text-center"><% $index + 1 %></td>
												<td><% product.product_name %></td>
												<td><% product.model_name %></td>
												<td><% product.code %></td>
												<td><% product.unit_name %></td>
												<td class="text-center"><% product.qty %></td>
												<td class="text-center"><% product.recipe_work_norm | number %></td>
												<td class="text-center"><% product.recipe_total_work_norm | number %></td>
												<td class="text-right"><% form.work_price | number %></td>
												<td class="text-right"><% product.total_work_norm_price | number %></td>
											</tr>
											<tr ng-if="form.products.length">
												<td colspan="5" class="text-center"><b>Tổng cộng</b></td>
												<td class="text-center"><b><% form.sum_product_qty | number %></b></td>
												<td></td>
												<td class="text-center"><b><% form.sum_product_work_norm | number %></b></td>
												<td></td>
												<td class="text-right"><b><% form.sum_product_work_price | number %></b></td>
											</tr>
											<tr ng-if="!form.products.length">
												<td colspan="10">Không có hàng hóa</td>
											</tr>
										</tbody>
									</table>
								</div>
								<span class="invalid-feedback d-block" role="alert">
									<strong><% errors['products'][0] %></strong>
								</span>
							</div>
							<div class="tab-pane p-0" id="luu_tru">
								<div class="row">
									<div class="col-md-6">
										<div class="form-group custom-group">
											<label class="form-label required-label">Số nhân sự dự kiến</label>
											<input class="form-control" ng-model="form.expected_employee_qty">
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors['expected_employee_qty'][0] %></strong>
											</span>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group custom-group">
											<label class="form-label required-label">Số ngày hỗ trợ lưu trú</label>
											<input class="form-control" ng-model="form.expected_stay_qty">
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors['expected_stay_qty'][0] %></strong>
											</span>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group custom-group">
											<label class="form-label">Tổng chi phí hỗ trợ lưu trú</label>
											<input class="form-control" ng-value="form.total_stay_price | number" disabled>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group custom-group">
											<label class="form-label">Tổng chi phí hỗ trợ sinh hoạt</label>
											<input class="form-control" ng-value="form.total_living_price | number" disabled>
										</div>
									</div>
								</div>
							</div>
							<div class="tab-pane p-0" id="other_costs">
								<div class="table-responsive mb-1">
									<table class="table table-bordered no-more-tables table-head-border">
										<thead>
											<tr>
												<th>STT</th>
												<th style="min-width: 230px">Chi phí <span class="text-danger">(*)</span></th>
												<th class="cost-cell">Số lượng <span class="text-danger">(*)</span></th>
												<th class="cost-cell">Đơn giá <span class="text-danger">(*)</span></th>
												<th class="cost-cell">Thành tiền</th>
												<th style="min-width: 200px">Ghi chú</th>
												<th></th>
											</tr>
										</thead>
										<tbody>
											<tr ng-repeat="cost in form.other_costs">
												<td class="text-center"><% $index + 1 %></td>
												<td>
													<input class="form-control" type="text" ng-model="cost.name">
													<span class="invalid-feedback d-block" role="alert">
														<strong><% errors['other_costs.' + $index + '.name'][0] %></strong>
													</span>
												</td>
												<td>
													<input class="form-control" type="text" ng-model="cost.qty">
													<span class="invalid-feedback d-block" role="alert">
														<strong><% errors['other_costs.' + $index + '.qty'][0] %></strong>
													</span>
												</td>
												<td>
													<input class="form-control" type="text" ng-model="cost.price">
													<span class="invalid-feedback d-block" role="alert">
														<strong><% errors['other_costs.' + $index + '.price'][0] %></strong>
													</span>
												</td>
												<td class="text-right">
													<% cost.total_price | number %>
												</td>
												<td>
													<input class="form-control" type="text" ng-model="cost.note">
													<span class="invalid-feedback d-block" role="alert">
														<strong><% errors['other_costs.' + $index + '.note'][0] %></strong>
													</span>
												</td>
												<td class="text-center v-align-middle">
													<button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeOtherCost($index)">
														<i class="fa fa-minus"></i>
													</button>
												</td>
											</tr>
											<tr ng-if="!form.other_costs.length">
												<td colspan="7">Không có chi phí</td>
											</tr>
											<tr ng-if="form.other_costs.length">
												<td colspan="2" class="text-center"><b>Tổng cộng</b></td>
												<td class="text-center"><b><% form.sum_other_cost_qty | number %></b></td>
												<td></td>
												<td class="text-right"><b><% form.sum_other_cost_price | number %></b></td>
												<td></td>
												<td></td>
											</tr>
											<tr>
												<td colspan="7" class="text-center">
													<button class="btn btn-link p-0" ng-click="form.addOtherCost()">
														<i class="fa fa-plus"></i> Thêm chi phí
													</button>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								<span class="invalid-feedback d-block" role="alert">
									<strong><% errors['other_costs'][0] %></strong>
								</span>
							</div>
						</div>
					</div>

					<div class="tab-pane p-0" id="ground_design">
						<div class="row">
							<div class="col-md-12 mb-3"><b>1. Công khảo sát, thiết kế</b></div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Số công</label>
									<input class="form-control" ng-model="form.ground_design_work" disabled>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Đơn giá công</label>
									<input class="form-control" ng-value="form.work_price | number" disabled>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Thành tiền công</label>
									<input class="form-control" ng-value="form.total_ground_design_work_price | number" disabled>
								</div>
							</div>
							<div class="col-md-12 mb-3"><b>2. Công đi lại, lưu trú</b></div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label required-label">Số lượng nhân sự</label>
									<input class="form-control" ng-model="form.ground_design_employee_qty">
									<span class="invalid-feedback d-block" role="alert">
										<strong><% errors['ground_design_employee_qty'][0] %></strong>
									</span>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Thời gian dự kiến bắt đầu</label>
									<input class="form-control" ng-value="form.ground_design_date | date:'dd/MM/yyyy'" disabled>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Thời gian dự kiến hoàn thành</label>
									<input class="form-control" ng-value="form.ground_design_complete_date | date:'dd/MM/yyyy'" disabled>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label required-label">Chi phí đi lại</label>
									<input class="form-control" ng-model="form.ground_design_moving_price">
									<span class="invalid-feedback d-block" role="alert">
										<strong><% errors['ground_design_moving_price'][0] %></strong>
									</span>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Chi phí hỗ trợ lưu trú</label>
									<input class="form-control" ng-value="form.total_ground_design_stay_price | number" disabled>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Chi phí hỗ trợ sinh hoạt</label>
									<input class="form-control" ng-value="form.total_ground_design_living_price | number" disabled>
								</div>
							</div>
							<div class="col-md-12"><hr></div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Tổng chi phí khảo sát thiết kế</label>
									<input class="form-control" ng-value="form.total_ground_design_price | number" disabled>
								</div>
							</div>
						</div>
					</div>
					<div class="tab-pane p-0" id="construction_supervision">
						<div class="row">
							<div class="col-md-12 mb-3"><b>1. Công giám sát thi công</b></div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Số công</label>
									<input class="form-control" ng-model="form.construction_supervision_work" disabled>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Đơn giá công</label>
									<input class="form-control" ng-value="form.work_price | number" disabled>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Thành tiền công</label>
									<input class="form-control" ng-value="form.total_construction_supervision_work_price | number" disabled>
								</div>
							</div>
							<div class="col-md-12 mb-3"><b>2. Công đi lại, lưu trú</b></div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label required-label">Số lượng nhân sự</label>
									<input class="form-control" ng-model="form.construction_supervision_employee_qty">
									<span class="invalid-feedback d-block" role="alert">
										<strong><% errors['construction_supervision_employee_qty'][0] %></strong>
									</span>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Thời gian dự kiến bắt đầu</label>
									<input class="form-control" ng-value="form.construction_supervision_date | date:'dd/MM/yyyy'" disabled>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Thời gian dự kiến hoàn thành</label>
									<input class="form-control" ng-value="form.construction_supervision_complete_date | date:'dd/MM/yyyy'" disabled>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label required-label">Chi phí đi lại</label>
									<input class="form-control" ng-model="form.construction_supervision_moving_price">
									<span class="invalid-feedback d-block" role="alert">
										<strong><% errors['construction_supervision_moving_price'][0] %></strong>
									</span>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Chi phí hỗ trợ lưu trú</label>
									<input class="form-control" ng-value="form.total_construction_supervision_stay_price | number" disabled>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Chi phí hỗ trợ sinh hoạt</label>
									<input class="form-control" ng-value="form.total_construction_supervision_living_price | number" disabled>
								</div>
							</div>
							<div class="col-md-12"><hr></div>
							<div class="col-md-4">
								<div class="form-group custom-group">
									<label class="form-label">Tổng chi phí giám sát thi công</label>
									<input class="form-control" ng-value="form.total_construction_supervision_price | number" disabled>
								</div>
							</div>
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
    <a href="{{ route('InstallEstimate.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
