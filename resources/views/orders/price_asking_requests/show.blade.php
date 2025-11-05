@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết yêu cầu hỏi giá {{ $object->code }}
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
					<div class="table-responsive">
						<table class="table table-hover table-condensed table-bordered table-head-border">
							<thead>
							<tr>
								<th>STT</th>
								<th>Tên hàng hóa</th>
								<th>Mã hàng</th>
								<th>Model</th>
								<th>Thương hiệu</th>
								<th>ĐVT</th>
								<th>SL</th>
								<th>Giá niêm yết</th>
								<th>Trọng lượng(kg)</th>
								<th>Kích thước(cm)</th>
							</tr>
							</thead>
							<tbody>
								<tr ng-repeat="product in form.products">
									<td class="text-center"><% $index + 1 %></td>
									<td><% product.product_name %></td>
									<td><% product.code %></td>
									<td><% product.product.model.name %></td>
									<td><% product.product.brand.name %></td>
									<td><% product.unit_name %></td>
									<td class="text-center">1</td>
									<td class="text-right"><% product.price | number:0.0-0 %></td>
									<td class="text-center"><% product.product.weight %></td>
									<td class="text-center"><% product.product.size %></td>
								</tr>
							</tbody>
						</table>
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
		<a href="{{ route('PriceAskingRequest.index') }}" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
	</div>

</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.PriceAskingRequest')
<script>
	app.controller('Order', function($scope, $http, $sce) {
		$scope.form = new PriceAskingRequest(@json($data), {mode: 'show'});
		$scope.loading = {};

		$scope.approve = function() {
			$scope.loading.submit = true;
			let data = {
				comment: $scope.form.comment
			};
			$.ajax({
				type: 'POST',
				url: "{{ route('PriceAskingRequest.approve', $object->id) }}",
				headers: {
					'X-CSRF-TOKEN': CSRF_TOKEN
				},
				data: data,
				success: function(response) {
					if (response.success) {
						toastr.success(response.message);
						window.location.href = "{{ route('PriceAskingRequest.index') }}?type=approve";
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
				url: "{{ route('PriceAskingRequest.reject', $object->id) }}",
				headers: {
					'X-CSRF-TOKEN': CSRF_TOKEN
				},
				data: data,
				success: function(response) {
					if (response.success) {
						toastr.success(response.message);
						window.location.href = "{{ route('PriceAskingRequest.index') }}?type=approve";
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

		$scope.updatePrice = function(form) {
			if (!form.products || !form.products.length) return;
			sendRequest({
				type: 'POST',
				url: "{{ route('product.getPriceOfProducts') }}",
				data: {
					products: form.products.map(val => ({
						product_id: val.product_id,
						unit_id: val.unit_id,
					}))
				},
				success: function(response) {
					if (response.success) {
						form.updatePrice(response.data);
					} else {
						toastr.warning(response.message);
					}
				}
			}, $scope);
		}
		$scope.updatePrice($scope.form);
	});
</script>
@endsection
