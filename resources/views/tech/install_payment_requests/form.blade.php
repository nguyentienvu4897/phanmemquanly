<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
					<div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chọn tổng hợp</label>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchInstallSummary.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Tổng hợp..."
                                    value="<% form.install_summary.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['install_summary_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
					<div class="col-md-6">
						<div class="form-group custom-group">
							<label>Số hợp đồng</label>
							<input type="text" class="form-control" ng-model="form.install_summary.req_contract.code" disabled>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group custom-group">
							<label>Khách hàng</label>
							<input type="text" class="form-control" ng-model="form.install_summary.req_contract.customer_name" disabled>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group custom-group">
							<label>Địa chỉ lắp đặt</label>
							<input type="text" class="form-control" ng-model="form.install_summary.delivery_place" disabled>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group custom-group">
							<label>Ngày bắt đầu</label>
							<input type="text" class="form-control date" ng-model="form.install_summary.start_date" disabled>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group custom-group">
							<label>Ngày kết thúc</label>
							<input type="text" class="form-control date" ng-model="form.install_summary.end_date" disabled>
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group custom-group">
							<label>Theo lịch</label>
							<div class="p-2 form-control d-flex flex-wrap align-items-center">
								<div ng-if="form.install_summary.install_plans" ng-repeat="item in form.install_summary.install_plans"
									class="m-1 px-2 py-1 btn btn-info">
									<a class="text-light" target="_blank" href="/admin/tech/install_plans/<% item.id %>/show"><% item.code %></a>
								</div>
							</div>
						</div>
					</div>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ghi chú</label>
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
			<div class="card-header">
				<h4>I. Chi phí công đi lại, vé xe</h4>
			</div>
			<div class="card-block">
				<table class="table table-bordered no-more-tables table-head-border">
					<thead>
						<tr>
							<th>STT</th>
							<th>Nhân sự</th>
							<th>Cung đường</th>
							<th>Phương tiện</th>
							<th>SL</th>
							<th>Đơn giá</th>
							<th>Thành tiền</th>
							<th>Công đi lại(giờ)</th>
							<th>Chứng từ/Đính kèm</th>
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat-start="e in form.install_summary.employees">
							<td rowspan="<% e.rowspan %>" class="text-center"><% $index + 1 %></td>
							<td rowspan="<% e.rowspan %>">
								<% e.employee.info.fullname %>
							</td>
							<td colspan="7" class="p-0 border-none"></td>
						</tr>
						<tr ng-repeat="r in e.roads">
							<td><% r.road_name %></td>
							<td><% r.transport_type.name %></td>
							<td class="text-center"><% r.qty %></td>
							<td class="text-right"><% r.real_price %></td>
							<td class="text-right"><% r.total_price | number %></td>
							<td class="text-center"><% r.norm_hour %></td>
							<td><% r.has_ticket ? 'Có vé' : 'Không vé' %></td>
						</tr>
						<tr>
							<td colspan="7" ng-class="{'p-0 border-none': e.roads.length}">
								<div ng-if="!e.roads.length">Chưa có dữ liệu</div>
							</td>
						</tr>
						<tr ng-repeat-end></tr>
						<tr ng-if="!form.install_summary.employees.length">
							<td colspan="9">Chưa có dữ liệu</td>
						</tr>
						<tr ng-if="form.install_summary.employees.length">
							<td colspan="4" class="text-center"><b>Tổng</b></td>
							<td class="text-center"><b><% form.install_summary.sum_road_qty | number %></b></td>
							<td></td>
							<td class="text-right"><b><% form.install_summary.sum_road_price | number %></b></td>
							<td class="text-center"><b><% form.install_summary.sum_road_hour | number %></b></td>
							<td></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h4>II. Chi phí sinh hoạt, lưu trú</h4>
			</div>
			<div class="card-block">
				<div class="table-responsive mb-1">
					<table class="table table-bordered no-more-tables table-head-border">
						<thead>
							<tr>
								<th>STT</th>
								<th>Nhân sự</th>
								<th>Nội dung</th>
								<th>Số lượng</th>
								<th>Đơn giá</th>
								<th>Thành tiền</th>
								<th>Chứng từ</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-repeat-start="e in form.install_summary.stays">
								<td rowspan="2" class="text-center"><% $index + 1 %></td>
								<td rowspan="2"><% e.employee.info.fullname %></td>
								<td>Hỗ trợ chi phí lưu trú từ <% e.from_date | date:'dd/MM/yyyy' %> - <% e.to_date | date:'dd/MM/yyyy' %></td>
								<td class="text-center"><% e.qty %></td>
								<td class="text-right"><% e.price | number %></td>
								<td class="text-right"><% e.total_price | number %></td>
								<td><% e.has_ticket ? 'Có vé NN' : 'Không vé NN' %></td>
							</tr>
							<tr>
								<td>Hỗ trợ chi phí sinh hoạt từ <% e.from_date | date:'dd/MM/yyyy' %> - <% e.to_date | date:'dd/MM/yyyy' %></td>
								<td class="text-center"><% e.qty %></td>
								<td class="text-right"><% e.living_price | number %></td>
								<td class="text-right"><% e.total_living_price | number %></td>
								<td></td>
							</tr>
							<tr ng-repeat-end></tr>
							<tr ng-if="!form.install_summary.stays.length">
								<td colspan="9">Không có dữ liệu</td>
							</tr>
							<tr ng-if="form.install_summary.stays.length">
								<td colspan="3" class="text-center"><b>Tổng</b></td>
								<td class="text-center"><b><% form.install_summary.sum_stay_qty | number %></b></td>
								<td></td>
								<td class="text-right"><b><% form.install_summary.sum_stay_price | number %></b></td>
								<td></td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h4>III. Chi phí khác: 3G, 4G, Gửi ảnh, gửi/nhận tài liệu, hỗ trợ khác</h4>
			</div>
			<div class="card-block">
				<table class="table table-bordered no-more-tables table-head-border">
					<thead>
						<tr>
							<th>STT</th>
							<th>Ngày phát sinh</th>
							<th>Nội dung</th>
							<th>Số lượng</th>
							<th>Đơn giá</th>
							<th>Thành tiền</th>
							<th>Người thực hiện</th>
							<th>Ghi chú</th>
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="cost in form.install_summary.other_costs">
							<td class="text-center"><% $index + 1 %></td>
							<td><% cost.created_date %></td>
							<td><% cost.name %></td>
							<td class="text-center"><% cost.qty %></td>
							<td class="text-right"><% cost.price %></td>
							<td class="text-right"><% cost.total_price | number %></td>
							<td><% cost.employee.info.fullname %></td>
							<td><% cost.note %></td>
						</tr>
						<tr ng-if="!form.install_summary.other_costs.length">
							<td colspan="8">Không có chi phí</td>
						</tr>
						<tr ng-if="form.install_summary.other_costs.length">
							<td colspan="3" class="text-center"><b>Tổng</b></td>
							<td class="text-center"><b><% form.install_summary.sum_other_cost_qty | number %></b></td>
							<td></td>
							<td class="text-right"><b><% form.install_summary.sum_other_cost_price | number %></b></td>
							<td></td>
							<td></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h4>IV. Công phát sinh khác</h4>
			</div>
			<div class="card-block">
				<table class="table table-bordered no-more-tables table-head-border">
					<thead>
						<tr>
							<th>STT</th>
							<th>Nội dung</th>
							<th>Số công</th>
							<th>Chi phí</th>
							<th>Ghi chú</th>
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="i in form.install_summary.incurred_works">
							<td class="text-center"><% $index + 1 %></td>
							<td><% i.content %></td>
							<td class="text-center"><% i.work %></td>
							<td class="text-right"><% i.price %></td>
							<td><% i.note %></td>
						</tr>
						<tr ng-if="!form.install_summary.incurred_works.length">
							<td colspan="5">Không có phát sinh</td>
						</tr>
						<tr ng-if="form.install_summary.other_costs.length">
							<td colspan="2" class="text-center"><b>Tổng</b></td>
							<td class="text-center"><b><% form.install_summary.sum_incurred_work_qty | number %></b></td>
							<td class="text-right"><b><% form.install_summary.sum_incurred_work_price | number %></b></td>
							<td></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h4>V. Công định mức lắp đặt hàng hóa thiết bị</h4>
			</div>
			<div class="card-block">
				<div class="table-responsive">
					<table class="table table-bordered no-more-tables table-head-border">
						<thead>
							<tr>
								<th>STT</th>
								<th>Mã thiết bị</th>
								<th>Tên thiết bị</th>
								<th>Đơn vị tính</th>
								<th>Số lượng</th>
								<th>Công tiêu chuẩn</th>
								<th>Công thực tế</th>
								<th>Hiệu suất</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-repeat="product in form.install_summary.products">
								<td class="text-center"><% $index + 1 %></td>
								<td><% product.code %></td>
								<td><% product.product_name %></td>
								<td><% product.unit_name %></td>
								<td class="text-center"><% product.completed_qty %></td>
								<td class="text-center"><% product.real_total_work_norm | number %></td>
								<td class="text-center"><% product.real_work | number %></td>
								<td><% product.effect %>%</td>
							</tr>
							<tr ng-if="form.install_summary.products.length">
								<td colspan="4" class="text-center"><b>Tổng</b></td>
								<td class="text-center"><b><% form.install_summary.sum_completed_qty | number %></b></td>
								<td class="text-center"><b><% form.install_summary.sum_product_work_norm | number %></b></td>
								<td class="text-center"><b><% form.install_summary.sum_product_real_work | number %></b></td>
								<td></td>
							</tr>
							<tr ng-if="!form.install_summary.products.length">
								<td colspan="8">Không có hàng hóa</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h4>VI. Tổng hợp công khoán, điểm của nhân viên</h4>
			</div>
			<div class="card-block">
				<table class="table table-bordered no-more-tables table-head-border">
					<thead>
						<tr>
							<th>STT</th>
							<th>Nhân sự</th>
							<th>Hệ số tính công</th>
							<th>Công khoán</th>
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="e in form.install_summary.members">
							<td class="text-center"><% $index + 1 %></td>
							<td><% e.employee.info.fullname %></td>
							<td class="text-center"><% e.work_coefficient %></td>
							<td class="text-center"><% e.contract_work %></td>
						</tr>
						<tr ng-if="!form.install_summary.members.length">
							<td colspan="4">Chưa có dữ liệu</td>
						</tr>
						<tr ng-if="form.install_summary.members.length">
							<td colspan="3" class="text-center"><b>Tổng</b></td>
							<td class="text-center"><b><% form.install_summary.sum_product_work_norm | number %></b></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h4>VII. Tổng hợp công</h4>
			</div>
			<div class="card-block">
				<table class="table table-bordered no-more-tables table-head-border">
					<thead>
						<tr>
							<th>STT</th>
							<th>Nội dung</th>
							<th>Số lượng</th>
							<th>Đơn giá công</th>
							<th>Thành tiền</th>
							<th>Ghi chú</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td class="text-center">1</td>
							<td>Công đi lại</td>
							<td class="text-center"><% form.install_summary.sum_move_work %></td>
							<td class="text-right"><% form.work_price | number %></td>
							<td class="text-right"><% form.sum_move_work_price | number %></td>
							<td>
								<input class="form-control" ng-model="form.moving_note">
							</td>
						</tr>
						<tr>
							<td class="text-center">2</td>
							<td>Công phát sinh khác</td>
							<td class="text-center"><% form.install_summary.sum_incurred_work_qty %></td>
							<td class="text-right"><% form.work_price | number %></td>
							<td class="text-right"><% form.sum_incurred_work_price | number %></td>
							<td>
								<input class="form-control" ng-model="form.other_note">
							</td>
						</tr>
						<tr>
							<td class="text-center">3</td>
							<td>Công theo định mức thiết bị</td>
							<td class="text-center"><% form.install_summary.sum_product_work_norm | number %></td>
							<td class="text-right"><% form.work_price | number %></td>
							<td class="text-right"><% form.sum_product_work_price | number %></td>
							<td>
								<input class="form-control" ng-model="form.product_note">
							</td>
						</tr>
						<tr>
							<td colspan="2" class="text-center"><b>Tổng</b></td>
							<td class="text-center"><b><% form.sum_work | number %></b></td>
							<td></td>
							<td class="text-right"><b><% form.sum_work_price | number %></b></td>
							<td></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h4>VIII. Tổng hợp chi phí đã tạm ứng</h4>
			</div>
			<div class="card-block">
				<div class="table-responsive">
					<table class="table table-bordered no-more-tables table-head-border">
						<thead>
							<tr>
								<th>STT</th>
								<th>Số phiếu</th>
								<th>Nội dung</th>
								<th>Ngày lập</th>
								<th>Ngày duyệt</th>
								<th>Người tạm ứng</th>
								<th>Giá trị tạm ứng</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-repeat="e in form.install_summary.advances">
								<td class="text-center"><% $index + 1 %></td>
								<td><% e.code %></td>
								<td><% e.note %></td>
								<td><% e.created_at | toDate | date:'dd/MM/yyyy' %></td>
								<td><% e.approved_time | toDate | date:'dd/MM/yyyy' %></td>
								<td><% e.approver.info.fullname %></td>
								<td class="text-right"><% e.money | number %></td>
							</tr>
							<tr ng-if="form.install_summary.products.length">
								<td colspan="6" class="text-center"><b>Tổng</b></td>
								<td class="text-right"><b><% form.install_summary.sum_advances | number %></b></td>
							</tr>
							<tr ng-if="!form.install_summary.advances.length">
								<td colspan="7">Không có dữ liệu</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h4>IX. Tổng cộng</h4>
			</div>
			<div class="card-block">
				<table class="table table-bordered no-more-tables table-head-border">
					<thead>
						<tr>
							<th>STT</th>
							<th>Nội dung</th>
							<th>Số tiền</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td class="text-center">1</td>
							<td>Chi phí đi lại, vé xe</td>
							<td class="text-right"><% form.install_summary.sum_road_price | number %></td>
						</tr>
						<tr>
							<td class="text-center">2</td>
							<td>Chi phí sinh hoạt, lưu trú</td>
							<td class="text-right"><% form.install_summary.sum_stay_price | number %></td>
						</tr>
						<tr>
							<td class="text-center">3</td>
							<td>Chi phí khác</td>
							<td class="text-right"><% form.install_summary.sum_other_cost_price | number %></td>
						</tr>
						<tr>
							<td class="text-center">4</td>
							<td>Chi phí công phát sinh khác</td>
							<td class="text-right"><% form.install_summary.sum_incurred_work_price | number %></td>
						</tr>
						<tr>
							<td class="text-center">5</td>
							<td>Chi phí công theo đơn giá định mức</td>
							<td class="text-right"><% form.sum_work_price | number %></td>
						</tr>
						<tr>
							<td class="text-center">6</td>
							<td>Tổng giá trị thanh toán</td>
							<td class="text-right"><% form.total_payment | number %></td>
						</tr>
						<tr>
							<td class="text-center">7</td>
							<td>Giá trị đã tạm ứng</td>
							<td class="text-right"><% form.install_summary.sum_advances | number %></td>
						</tr>
						<tr>
							<td></td>
							<td><b>Tổng giá trị thanh toán còn lại</b></td>
							<td class="text-right"><b><% form.remain_payment | number %></b></td>
						</tr>
					</tbody>
				</table>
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
    <a href="{{ route('InstallPaymentRequest.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
