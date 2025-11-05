@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết kết quả tính giá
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
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Yêu cầu hỏi giá</label>
								<input type="text" class="form-control"
									value="<% form.price_asking_request.code %>" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Yêu cầu tính giá</label>
								<input type="text" class="form-control"
									value="<% form.price_calculate_request.code %>" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Phiếu tính giá</label>
								<input type="text" class="form-control"
									value="<% form.price_calculate.code %>" disabled>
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
									<th rowspan="2">STT</th>
									<th rowspan="2">Tên hàng hóa</th>
									<th rowspan="2">Mã hàng</th>
									<th rowspan="2">ĐVT</th>
									<th colspan="5">Giá bán</th>
								</tr>
								<tr>
									<th>Loại</th>
									<th>Hệ số</th>
									<th>Giá mới</th>
									<th>Định mức đàm phán giá</th>
									<th style="min-width: 175px">Ngày hiệu lực</th>
								</tr>
							</thead>
							<tbody>
								<tr ng-repeat-start="product in form.chosen_products" ng-init="i = $index">
									<td rowspan="<% product.cost_rowspan %>" class="text-center"><% $index + 1 %></td>
									<td rowspan="<% product.cost_rowspan %>"><% product.product_name %></td>
									<td rowspan="<% product.cost_rowspan %>"><% product.code %></td>
									<td rowspan="<% product.cost_rowspan %>"><% product.unit_name %></td>
								</tr>
								<tr ng-repeat-start="p in product.prices" ng-init="ip = $index">
									<td rowspan="<% p.rowspan %>" style="min-width: 100px">
										<% getNamePrice(p.price_type_id) %>
									</td>
									<td class="text-center"><% p.coefficient %></td>
									<td class="text-right"><% p.price %></td>
									<td class="text-center"><% p.sale_max_percent %></td>
									<td><b class="text-success">Đang áp dụng</b></td>
								</tr>
								<tr ng-repeat="ep in p.expected_prices" ng-init="ie = $index">
									<td class="text-center"><% ep.coefficient %></td>
									<td class="text-right"><% ep.price %></td>
									<td class="text-center"><% ep.sale_max_percent %></td>
									<td><% ep.effect_date %></td>
								</tr>
								<tr ng-repeat-end></tr>
								<tr ng-repeat-end></tr>
								<tr ng-if="!form.chosen_products || !form.chosen_products.length">
									<td colspan="9">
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
	<hr>
	<div class="text-right">
		<a href="{{ route('PriceCalculateResult.index') }}" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
	</div>

</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.PriceCalculate')
<script>
	app.controller('Order', function($scope, $http, $sce) {
		$scope.form = new PriceCalculate(@json($data), {mode: 'show'});
		$scope.loading = {};
		$scope.getNamePrice = getNamePrice;
	});
</script>
@endsection
