@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết yêu cầu tính giá {{ $object->code }}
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
								<label class="form-label">Yêu cầu hỏi giá</label>
								<input type="text" class="form-control" placeholder="Yêu cầu hỏi giá..."
									value="<% form.price_asking_request.code %>" disabled>
							</div>
						</div>
						<div class="col-md-6">
							<label class="form-label">Đơn vị tiền tệ</label>
							<input type="text" class="form-control" value="<% form.currency %>" disabled>
						</div>
						<div class="col-md-12">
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
										<tr ng-repeat="product in form.chosen_products">
											<td class="text-center"><% $index + 1 %></td>
											<td><% product.product_name %></td>
											<td><% product.code %></td>
											<td><% product.product.model.name %></td>
											<td><% product.product.brand.name %></td>
											<td><% product.product.hs_code %></td>
											<td class="text-center"><% product.product.import_tax || 0 %></td>
											<td><% product.unit_name %></td>
											<td class="text-center">1</td>
											<td class="text-right"><% product.supplier_price %></td>
										</tr>
										<tr ng-if="!form.chosen_products || !form.chosen_products.length">
											<td colspan="8">
												Chưa có hàng hóa
											</td>
										</tr>
									</tbody>
								</table>
							</div>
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
											<td><% c.cost_name %></td>
											<td class="text-right"><% c.value %></td>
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
			<div class="card">
				<div class="card-header">
					<h4>Ghi chú duyệt</h4>
				</div>
				<div class="card-block">
					<div class="form-group">
						@if ($object->canReject())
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
        <a href="{{ route('PriceCalculate.create') }}?price_calculate_request_id={{$object->id}}" class="btn btn-success btn-cons">
			<i class="fa fa-check"></i> Tính giá
		</a>
		@endIf
		@if ($object->canReject())
        <button class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="reject()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
		@endIf
		<a href="{{ route('PriceCalculateRequest.index') }}" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
	</div>

</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.PriceCalculateRequest')
<script>
	app.controller('Order', function($scope, $http, $sce) {
		$scope.form = new PriceCalculateRequest(@json($data), {mode: 'show'});
		$scope.loading = {};

		$scope.reject = function() {
			$scope.loading.submit = true;
			let data = {
				comment: $scope.form.comment
			};
			$.ajax({
				type: 'POST',
				url: "{{ route('PriceCalculateRequest.reject', $object->id) }}",
				headers: {
					'X-CSRF-TOKEN': CSRF_TOKEN
				},
				data: data,
				success: function(response) {
					if (response.success) {
						toastr.success(response.message);
						window.location.href = "{{ route('PriceCalculateRequest.index') }}?type=approve";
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
