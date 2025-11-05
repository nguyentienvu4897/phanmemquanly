@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết yêu cầu hỏi giá vận chuyển {{ $object->code }}
@endsection
@section('content')
<div ng-controller="Order">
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
								<label class="form-label">Hãng sản xuất</label>
								<select class="form-control select2" ng-model="form.manufacture_id" disabled>
									<option value="">Chọn hãng</option>
									<option ng-repeat="m in form.manufactures" value="<% m.id %>" ng-selected="m.id == form.manufacture_id">
										<% m.name %>
									</option>
								</select>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">Ghi chú</label>
								<input class="form-control" type="text" ng-model="form.note" disabled>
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
					<div class="table-responsive">
						@if ($object->canReply())
						<table class="table table-hover table-condensed table-bordered table-head-border">
							<thead>
							<tr>
								<th>STT</th>
								<th>Khách hàng</th>
								<th>Tên hàng hóa</th>
								<th>Mã hàng</th>
								<th>Model</th>
								<th>Thương hiệu</th>
								<th>ĐVT</th>
								<th>Trọng lượng (kg)</th>
								<th>Kích thước (cm)</th>
								<th>SL</th>
								<th>Phương thúc vận chuyển</th>
								<th>Chi phí vận chuyển</th>
							</tr>
							</thead>
							<tbody>
								<tr ng-repeat-start="c in form.customers" ng-init="ic = $index">
									<td rowspan="<% c.reply_rowspan %>" class="text-center"><% $index + 1 %></td>
									<td rowspan="<% c.reply_rowspan %>"><% c.customer.fullname %></td>
									<td colspan="8" class="p-0 border-none"></td>
									<td rowspan="<% c.reply_rowspan %>">
										<select class="form-control select2-dynamic" ng-model="c.shipping_method" disabled>
											<option value="">Chọn phương thức vận chuyển</option>
											<option ng-repeat="m in c.shipping_methods" value="<% m.id %>" ng-selected="c.shipping_method == m.id">
												<% m.name %>
											</option>
										</select>
									</td>
									<td class="cost-cell" rowspan="<% c.reply_rowspan %>">
										<input class="form-control" ng-model="c.cost">
										<span class="invalid-feedback d-block" role="alert">
											<strong><% errors['customers.' + ic + '.cost'][0] %></strong>
										</span>
									</td>
								</tr>
								<tr ng-repeat="product in c.products" ng-init="ip = $index">
									<td><% product.product.name %></div></td>
									<td><% product.product.code %></td>
									<td><% product.product.model.name %></td>
									<td><% product.product.brand.name %></td>
									<td><% product.unit.name %></td>
									<td class="text-center"><% product.product.weight %></td>
									<td class="text-center"><% product.product.size %></td>
									<td class="text-center"><% product.qty %></td>
								</tr>
								<tr ng-repeat-end></tr>
							</tbody>
						</table>
						@else
						<table class="table table-hover table-condensed table-bordered table-head-border">
							<thead>
							<tr>
								<th>STT</th>
								<th>Khách hàng</th>
								<th>Tên hàng hóa</th>
								<th>Mã hàng</th>
								<th>Model</th>
								<th>Thương hiệu</th>
								<th>ĐVT</th>
								<th>Trọng lượng (kg)</th>
								<th>Kích thước (cm)</th>
								<th>SL</th>
								<th>Phương thúc vận chuyển</th>
								<th>Chi phí vận chuyển</th>
							</tr>
							</thead>
							<tbody>
								<tr ng-repeat-start="c in form.customers" ng-init="ic = $index">
									<td rowspan="<% c.reply_rowspan %>" class="text-center"><% $index + 1 %></td>
									<td rowspan="<% c.reply_rowspan %>"><% c.customer.fullname %></td>
									<td colspan="8" class="p-0 border-none"></td>
									<td rowspan="<% c.reply_rowspan %>">
										<select class="form-control select2-dynamic" ng-model="c.shipping_method" disabled>
											<option value="">Chọn phương thức vận chuyển</option>
											<option ng-repeat="m in c.shipping_methods" value="<% m.id %>" ng-selected="c.shipping_method == m.id">
												<% m.name %>
											</option>
										</select>
									</td>
									<td class="text-right" rowspan="<% c.reply_rowspan %>">
										<span ng-if="form.status != 1">Chưa trả lời</span>
										<span ng-if="form.status == 1"><% c.cost %></span>
									</td>
								</tr>
								<tr ng-repeat="product in c.products" ng-init="ip = $index">
									<td><% product.product.name %></div></td>
									<td><% product.product.code %></td>
									<td><% product.product.model.name %></td>
									<td><% product.product.brand.name %></td>
									<td><% product.unit.name %></td>
									<td class="text-center"><% product.product.weight %></td>
									<td class="text-center"><% product.product.size %></td>
									<td class="text-center"><% product.qty %></td>
								</tr>
								<tr ng-repeat-end></tr>
							</tbody>
						</table>
						@endIf
					</div>
					<span class="invalid-feedback d-block" role="alert">
						<strong><% errors['customers'][0] %></strong>
					</span>
				</div>
			</div>
			<div class="card">
				<div class="card-header">
					<h4>Ghi chú duyệt</h4>
				</div>
				<div class="card-block">
					<div class="form-group">
						@if ($object->canReply())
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
		@if ($object->canReply())
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="reply(2)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
		<button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="reply(1)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
		<button class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="reply(4)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
		@endIf
		<a href="{{ route('DeliveryCostAskingRequest.index') }}" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
	</div>

</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.DeliveryCostAskingRequest')
<script>
	app.controller('Order', function($scope, $http, $sce) {
		$scope.form = new DeliveryCostAskingRequest(@json($data), {mode: 'show'});
		$scope.loading = {};

		$scope.reply = function(status) {
			$scope.loading.submit = true;
			let data = $scope.form.reply_data;
			data.status = status;
			$.ajax({
				type: 'POST',
				url: "{{ route('DeliveryCostAskingRequest.reply', $object->id) }}",
				data: data,
				success: function(response) {
					if (response.success) {
						toastr.success(response.message);
						window.location.href = "{{ route('DeliveryCostAskingRequest.index') }}?type=approve";
					} else {
						toastr.warning(response.message);
						$scope.errors = response.errors;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.submit = false;
					$scope.$applyAsync();
				}
			});
		}
	});
</script>
@endsection
