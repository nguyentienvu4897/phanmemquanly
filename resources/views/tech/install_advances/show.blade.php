@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết đề nghị tạm ứng chi phí lắp đặt {{ $object->code }}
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
								<label class="form-label">Tổng hợp</label>
								<input type="text" class="form-control" placeholder="Tổng hợp..."
									value="<% form.install_summary.code %>" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group custom-group">
								<label class="form-label">Số tiền</label>
								<input class="form-control" type="text" ng-model="form.money" disabled>
								<span class="invalid-feedback d-block" role="alert">
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group custom-group">
								<label class="form-label">Thời hạn thanh toán</label>
								<input class="form-control" type="text" date-form ng-model="form.deadline" disabled>
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group custom-group">
								<label class="form-label">Ghi chú</label>
								<input class="form-control" type="text" ng-model="form.note" disabled>
							</div>
						</div>
					</div>
					<hr>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<b>Số hợp đồng: </b><% form.install_summary.req_contract.code || '_____' %>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<b>Mã khách hàng: </b><% form.install_summary.customer.code || '_____' %>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<b>Khách hàng: </b><% form.install_summary.req_contract.customer_name || '_____' %>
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
		<a href="{{ route('InstallAdvance.index') }}" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
	</div>

</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.tech.InstallAdvance')
<script>
	app.controller('Tech', function($scope, $http, $sce) {
		$scope.form = new InstallAdvance(@json($data), {mode: 'show'});
		$scope.loading = {};

		$scope.approve = function() {
			$scope.loading.submit = true;
			let data = {
				comment: $scope.form.comment
			};
			$.ajax({
				type: 'POST',
				url: "{{ route('InstallAdvance.approve', $object->id) }}",
				headers: {
					'X-CSRF-TOKEN': CSRF_TOKEN
				},
				data: data,
				success: function(response) {
					if (response.success) {
						toastr.success(response.message);
						window.location.href = "{{ route('InstallAdvance.index') }}?type=approve";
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
				url: "{{ route('InstallAdvance.reject', $object->id) }}",
				headers: {
					'X-CSRF-TOKEN': CSRF_TOKEN
				},
				data: data,
				success: function(response) {
					if (response.success) {
						toastr.success(response.message);
						window.location.href = "{{ route('InstallAdvance.index') }}?type=approve";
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
