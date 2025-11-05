@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết yêu cầu duyệt hàng tạm {{ $object->code }}
@endsection
@section('content')
<div ng-controller="Sale">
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
								<th>Model</th>
								<th>Thương hiệu</th>
								<th>Trạng thái</th>
								<th>Ghi chú duyệt</th>
							</tr>
							</thead>
							<tbody>
								<tr ng-repeat="product in form.products">
									<td class="text-center"><% $index + 1 %></td>
									<td>
										<span ng-if="product.status != 2"><% product.name %></span>
										<a ng-if="product.status == 2" target="_blank" href="/admin/tmp_products/<% product.id %>/edit">
											<% product.name %>
										</a>
									</td>
									<td><% product.model.name %></td>
									<td><% product.brand.name %></td>
									<td>
										<span ng-if="product.status == 0">Đã từ chối</span>
										<span ng-if="product.status == 1">Đã duyệt</span>
										<span ng-if="product.status == 2">Chờ duyệt</span>
									</td>
									<td><% product.comment %></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<hr>
	<div class="text-right">
		<a href="{{ route('TmpProductRequest.index') }}?type=all" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
	</div>

</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.sale.TmpProductRequest')
<script>
	app.controller('Sale', function($scope, $http, $sce) {
		$scope.form = new TmpProductRequest(@json($data), {mode: 'show'});
	});
</script>
@endsection
