@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết dự toán chi phí lắp đặt {{ $object->code }}
@endsection
@section('content')
<div ng-controller="Tech">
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
								<label class="form-label">Hợp đồng</label>
								<input type="text" class="form-control" placeholder="Hợp đồng..."
									value="<% form.contract.code %>" disabled>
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
								</div>
								<div class="tab-pane p-0" id="luu_tru">
									<div class="row">
										<div class="col-md-6">
											<div class="form-group custom-group">
												<label class="form-label">Số nhân sự dự kiến</label>
												<input class="form-control" ng-model="form.expected_employee_qty" disabled>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group custom-group">
												<label class="form-label">Số ngày hỗ trợ lưu trú</label>
												<input class="form-control" ng-model="form.expected_stay_qty" disabled>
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
													<th style="min-width: 230px">Chi phí</th>
													<th class="cost-cell">Số lượng</th>
													<th class="cost-cell">Đơn giá</th>
													<th class="cost-cell">Thành tiền</th>
													<th style="min-width: 200px">Ghi chú</th>
												</tr>
											</thead>
											<tbody>
												<tr ng-repeat="cost in form.other_costs">
													<td class="text-center"><% $index + 1 %></td>
													<td><% cost.name %></td>
													<td class="text-center"><% cost.qty %></td>
													<td class="text-right"><% cost.price %></td>
													<td class="text-right"><% cost.total_price | number %></td>
													<td><% cost.note %></td>
												</tr>
												<tr ng-if="!form.other_costs.length">
													<td colspan="6">Không có chi phí</td>
												</tr>
												<tr ng-if="form.other_costs.length">
													<td colspan="2" class="text-center"><b>Tổng cộng</b></td>
													<td class="text-center"><b><% form.sum_other_cost_qty | number %></b></td>
													<td></td>
													<td class="text-right"><b><% form.sum_other_cost_price | number %></b></td>
													<td></td>
												</tr>
											</tbody>
										</table>
									</div>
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
										<input class="form-control" ng-model="form.ground_design_employee_qty" disabled>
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
										<input class="form-control" ng-model="form.ground_design_moving_price" disabled>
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
										<input class="form-control" ng-model="form.construction_supervision_employee_qty" disabled>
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
										<input class="form-control" ng-model="form.construction_supervision_moving_price" disabled>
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
			<div class="card">
				<div class="card-header">
					<h4>Ghi chú duyệt</h4>
				</div>
				<div class="card-block">
					<div class="form-group">
						@if ($object->canApprove() || $object->canReject())
						<textarea class="form-control" rows="3" ng-model="form.comment"></textarea>
						<span class="invalid-feedback d-block" role="alert">
							<strong><% errors['comment'][0] %></strong>
						</span>
						@else
						<textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
						@endIf
					</div>
				</div>
			</div>
		</div>
	</div>
	<hr>
	<div class="text-right">
		@if ($object->canApprove())
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="approve()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
           	Duyệt
        </button>
		@endIf
		@if ($object->canReject())
        <button class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="reject()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
		@endIf
		<a href="{{ route('InstallEstimate.index') }}" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
	</div>

</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.tech.InstallEstimate')
<script>
	app.controller('Tech', function($scope, $http, $sce) {
		$scope.form = new InstallEstimate(@json($data), {mode: 'show'});
		$scope.loading = {};

		$scope.approve = function() {
			$scope.loading.submit = true;
			let data = {
				comment: $scope.form.comment
			};
			$.ajax({
				type: 'POST',
				url: "{{ route('InstallEstimate.approve', $object->id) }}",
				headers: {
					'X-CSRF-TOKEN': CSRF_TOKEN
				},
				data: data,
				success: function(response) {
					if (response.success) {
						toastr.success(response.message);
						window.location.href = "{{ route('InstallEstimate.index') }}?type=approve";
					} else {
						toastr.warning(response.message);
						$scope.errors = response.errors;
                        $scope.loading.submit = false;

                    }
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
                    $scope.loading.submit = false;

                },
				complete: function() {
					$scope.$applyAsync();
				}
			});
		}

		$scope.reject = function() {
			$scope.loading.submit = true;
			let data = {
				comment: $scope.form.comment
			};
			$.ajax({
				type: 'POST',
				url: "{{ route('InstallEstimate.reject', $object->id) }}",
				headers: {
					'X-CSRF-TOKEN': CSRF_TOKEN
				},
				data: data,
				success: function(response) {
					if (response.success) {
						toastr.success(response.message);
						window.location.href = "{{ route('InstallEstimate.index') }}?type=approve";
					} else {
						toastr.warning(response.message);
						$scope.errors = response.errors;
                        $scope.loading.submit = false;

                    }
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
                    $scope.loading.submit = false;

                },
				complete: function() {
					$scope.$applyAsync();
				}
			});
		}
	});
</script>
@endsection
